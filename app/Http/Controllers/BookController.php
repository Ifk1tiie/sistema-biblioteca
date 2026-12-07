<?php

namespace App\Http\Controllers;

use App\Http\Requests\BookRequest;
use App\Models\Book;
use App\Models\Category;
use App\Services\BookExportService;
use App\Services\ImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class BookController extends Controller
{
    public function __construct(private ImageService $images) {}

    /** Listado con búsqueda (título, autor, tema) y filtros por categoría y disponibilidad. */
    public function index(Request $request): View
    {
        $books = Book::with('category')
            ->filter($this->filters($request))
            ->orderBy('title')
            ->paginate(10)
            ->withQueryString();

        return view('books.index', [
            'books' => $books,
            'categories' => Category::orderBy('name')->get(),
            'totalTitles' => Book::count(),
            'totalAvailable' => (int) Book::sum('available_copies'),
        ]);
    }

    public function show(Book $book): View
    {
        $book->load('category');

        return view('books.show', compact('book'));
    }

    public function create(): View
    {
        return view('books.create', ['categories' => Category::orderBy('name')->get()]);
    }

    public function store(BookRequest $request): RedirectResponse
    {
        $data = $request->safe()->except('image');
        $data['available_copies'] = $data['total_copies'];

        $imageData = [];

        if ($request->hasFile('image')) {
            try {
                $imageData = $this->images->store($request->file('image'));
            } catch (RuntimeException $e) {
                return back()->withInput()->withErrors(['image' => $e->getMessage()]);
            }
        }

        try {
            Book::create($data + $imageData);
        } catch (Throwable $e) {
            $this->images->delete($imageData['image_path'] ?? null, $imageData['thumbnail_path'] ?? null);
            report($e);

            return back()->withInput()->with('error', 'No se pudo registrar el libro. Intenta nuevamente.');
        }

        return redirect()->route('books.index')->with('success', 'Libro registrado correctamente.');
    }

    public function edit(Book $book): View
    {
        return view('books.edit', [
            'book' => $book,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(BookRequest $request, Book $book): RedirectResponse
    {
        $data = $request->safe()->except('image');

        $newTotal = (int) $data['total_copies'];

        $imageData = [];
        $oldPaths = [$book->image_path, $book->thumbnail_path];

        if ($request->hasFile('image')) {
            try {
                $imageData = $this->images->store($request->file('image'));
            } catch (RuntimeException $e) {
                return back()->withInput()->withErrors(['image' => $e->getMessage()]);
            }
        }

        try {
            $updated = DB::transaction(function () use ($book, $data, $newTotal, $imageData): bool {
                $query = Book::whereKey($book->id)->whereRaw('total_copies - available_copies <= ?', [$newTotal]);
                $changed = $query->update([
                    'available_copies' => DB::raw('available_copies + '.$newTotal.' - total_copies'),
                ] + $data + $imageData);

                return $changed === 1 || $query->exists();
            }, 5);
        } catch (Throwable $e) {
            $this->images->delete($imageData['image_path'] ?? null, $imageData['thumbnail_path'] ?? null);
            report($e);

            return back()->withInput()->with('error', 'No se pudo actualizar el libro. Intenta nuevamente.');
        }

        if (! $updated) {
            $this->images->delete($imageData['image_path'] ?? null, $imageData['thumbnail_path'] ?? null);

            return back()->withInput()->withErrors([
                'total_copies' => 'El total no puede ser menor que la cantidad de ejemplares no disponibles.',
            ]);
        }

        // Se borra la imagen anterior solo si ya se guardó la nueva.
        if ($imageData) {
            $this->images->delete(...$oldPaths);
        }

        return redirect()->route('books.index')->with('success', 'Libro actualizado correctamente.');
    }

    /** "Baja" lógica del libro (SoftDelete): se conserva el historial de reservas. */
    public function destroy(Book $book): RedirectResponse
    {
        if (Book::whereKey($book->id)->whereColumn('available_copies', 'total_copies')->delete() !== 1) {
            return redirect()->route('books.index')
                ->with('error', 'No se puede dar de baja el libro: tiene ejemplares reservados o prestados.');
        }

        return redirect()->route('books.index')->with('success', 'Libro dado de baja correctamente.');
    }

    /** Excel con el resultado de la consulta actual (respeta búsqueda y filtros). */
    public function export(Request $request, BookExportService $export): StreamedResponse|RedirectResponse
    {
        try {
            $books = Book::with('category')
                ->filter($this->filters($request))
                ->orderBy('title')
                ->get();

            return $export->download($books, 'libros_'.now()->format('Ymd_His').'.xlsx');
        } catch (Throwable $e) {
            report($e);

            return redirect()->route('books.index')
                ->with('error', 'No se pudo generar el archivo Excel.');
        }
    }

    private function filters(Request $request): array
    {
        return $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'field' => ['nullable', 'in:todos,titulo,autor,tema'],
            'category_id' => ['nullable', 'integer'],
            'availability' => ['nullable', 'in:disponible,no_disponible'],
        ]);
    }
}
