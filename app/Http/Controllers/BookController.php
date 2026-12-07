<?php

namespace App\Http\Controllers;

use App\Http\Requests\BookRequest;
use App\Models\Book;
use App\Models\Category;
use App\Services\BookExportService;
use App\Services\ImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class BookController extends Controller
{
    // Inicializa el servicio encargado de almacenar y eliminar las imágenes de los libros.
    public function __construct(private ImageService $images)
    {
    }

    /** Listado con búsqueda (título, autor, tema) y filtros por categoría y disponibilidad. */
    public function index(Request $request): View
    {
        // Obtiene los libros junto con sus categorías, aplicando los filtros y ordenándolos por título.
        $books = Book::with('category')
            ->filter($this->filters($request))
            ->orderBy('title')
            ->paginate(10)
            ->withQueryString();

        // Envía los libros, categorías y estadísticas generales a la vista del catálogo.
        return view('books.index', [
            'books'      => $books,
            'categories' => Category::orderBy('name')->get(),
            'totalTitles' => Book::count(),
            'totalAvailable' => (int) Book::sum('available_copies'),
        ]);
    }

    // Muestra los detalles de un libro seleccionado.
    public function show(Book $book): View
    {
        // Carga la categoría relacionada con el libro.
        $book->load('category');

        return view('books.show', compact('book'));
    }

    // Muestra el formulario para registrar un nuevo libro.
    public function create(): View
    {
        // Obtiene las categorías disponibles para mostrarlas en el formulario.
        return view('books.create', ['categories' => Category::orderBy('name')->get()]);
    }

    // Procesa y almacena un nuevo libro en el catálogo.
    public function store(BookRequest $request): RedirectResponse
    {
        // Obtiene los datos validados, excluyendo la imagen para procesarla por separado.
        $data = $request->safe()->except('image');

        // Inicialmente, todos los ejemplares registrados estarán disponibles.
        $data['available_copies'] = $data['total_copies'];

        $imageData = [];

        // Comprueba si el usuario adjuntó una imagen para el libro.
        if ($request->hasFile('image')) {
            try {
                // Almacena la imagen y obtiene las rutas de la imagen original y su miniatura.
                $imageData = $this->images->store($request->file('image'));
            } catch (RuntimeException $e) {
                // Regresa al formulario mostrando el error ocurrido al procesar la imagen.
                return back()->withInput()->withErrors(['image' => $e->getMessage()]);
            }
        }

        try {
            // Registra el libro en la base de datos junto con sus datos de imagen.
            Book::create($data + $imageData);
        } catch (Throwable $e) {
            // Elimina las imágenes almacenadas si ocurre un error al registrar el libro.
            $this->images->delete($imageData['image_path'] ?? null, $imageData['thumbnail_path'] ?? null);
            report($e);

            return back()->withInput()->with('error', 'No se pudo registrar el libro. Intenta nuevamente.');
        }

        // Redirige al catálogo mostrando un mensaje de confirmación.
        return redirect()->route('books.index')->with('success', 'Libro registrado correctamente.');
    }

    // Muestra el formulario para editar la información de un libro existente.
    public function edit(Book $book): View
    {
        // Envía el libro seleccionado y las categorías disponibles a la vista de edición.
        return view('books.edit', [
            'book'       => $book,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    // Actualiza la información de un libro existente.
    public function update(BookRequest $request, Book $book): RedirectResponse
    {
        // Obtiene los datos validados, excluyendo la imagen para manejarla por separado.
        $data = $request->safe()->except('image');

        // Los ejemplares ya prestados no desaparecen: el total no puede ser menor a ellos.
        $loaned = $book->loaned_copies;

        // Evita establecer una cantidad total inferior a los ejemplares prestados o reservados.
        if ($data['total_copies'] < $loaned) {
            return back()->withInput()->withErrors([
                'total_copies' => "No puedes poner menos de {$loaned} ejemplares: hay {$loaned} en préstamo/reserva.",
            ]);
        }

        // Calcula la cantidad disponible restando los ejemplares prestados del total.
        $data['available_copies'] = $data['total_copies'] - $loaned;

        $imageData = [];

        // Guarda las rutas de las imágenes anteriores para eliminarlas después de una actualización exitosa.
        $oldPaths = [$book->image_path, $book->thumbnail_path];

        // Comprueba si se adjuntó una nueva imagen.
        if ($request->hasFile('image')) {
            try {
                // Almacena la nueva imagen y genera su miniatura.
                $imageData = $this->images->store($request->file('image'));
            } catch (RuntimeException $e) {
                // Regresa al formulario si ocurre un error al procesar la nueva imagen.
                return back()->withInput()->withErrors(['image' => $e->getMessage()]);
            }
        }

        try {
            // Actualiza los datos del libro y sus imágenes, si se proporcionó una nueva.
            $book->update($data + $imageData);
        } catch (Throwable $e) {
            // Elimina las nuevas imágenes si falla la actualización.
            $this->images->delete($imageData['image_path'] ?? null, $imageData['thumbnail_path'] ?? null);
            report($e);

            return back()->withInput()->with('error', 'No se pudo actualizar el libro. Intenta nuevamente.');
        }

        // Se borra la imagen anterior solo si ya se guardó la nueva.
        if ($imageData) {
            $this->images->delete(...$oldPaths);
        }

        // Regresa al catálogo mostrando un mensaje de actualización exitosa.
        return redirect()->route('books.index')->with('success', 'Libro actualizado correctamente.');
    }

    /** "Baja" lógica del libro (SoftDelete): se conserva el historial de reservas. */
    public function destroy(Book $book): RedirectResponse
    {
        // Impide eliminar un libro que tenga ejemplares prestados o reservados.
        if ($book->loaned_copies > 0) {
            return redirect()->route('books.index')
                ->with('error', 'No se puede dar de baja el libro: tiene ejemplares reservados o prestados.');
        }

        // Realiza una eliminación lógica del libro sin borrar permanentemente su registro.
        $book->delete();

        return redirect()->route('books.index')->with('success', 'Libro dado de baja correctamente.');
    }

    /** Excel con el resultado de la consulta actual (respeta búsqueda y filtros). */
    public function export(Request $request, BookExportService $export): StreamedResponse|RedirectResponse
    {
        try {
            // Obtiene los libros aplicando los mismos filtros utilizados en el catálogo.
            $books = Book::with('category')
                ->filter($this->filters($request))
                ->orderBy('title')
                ->get();

            // Genera y descarga el archivo Excel con los resultados obtenidos.
            return $export->download($books, 'libros_'.now()->format('Ymd_His').'.xlsx');
        } catch (Throwable $e) {
            // Registra el error si ocurre un problema durante la generación del archivo.
            report($e);

            return redirect()->route('books.index')
                ->with('error', 'No se pudo generar el archivo Excel.');
        }
    }

    // Valida y obtiene los filtros enviados desde el formulario de búsqueda del catálogo.
    private function filters(Request $request): array
    {
        return $request->validate([
            'q'            => ['nullable', 'string', 'max:100'],
            'field'        => ['nullable', 'in:todos,titulo,autor,tema'],
            'category_id'  => ['nullable', 'integer'],
            'availability' => ['nullable', 'in:disponible,no_disponible'],
        ]);
    }
}