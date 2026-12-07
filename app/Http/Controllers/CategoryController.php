<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class CategoryController extends Controller
{
    // Muestra el listado de categorías registradas en el sistema.
    public function index(): View
    {
        // Obtiene las categorías junto con la cantidad de libros asociados, ordenadas alfabéticamente.
        $categories = Category::withCount('books')
            ->orderBy('name')
            ->paginate(10);

        // Envía las categorías a la vista con paginación.
        return view('categories.index', compact('categories'));
    }

    // Muestra el formulario para registrar una nueva categoría.
    public function create(): View
    {
        return view('categories.create');
    }

    // Procesa y almacena una nueva categoría.
    public function store(Request $request): RedirectResponse
    {
        // Elimina espacios innecesarios del nombre y normaliza su formato.
        $request->merge([
            'name' => trim(preg_replace('/\s+/', ' ', (string) $request->input('name', ''))),
        ]);

        // Valida que el nombre sea obligatorio, tenga una longitud permitida y no esté registrado.
        $data = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:100', 'unique:categories,name', 'not_regex:/\x00/'],
            'description' => ['nullable', 'string', 'max:255', 'not_regex:/\x00/'],
        ]);

        // Crea el registro de la categoría con los datos validados.
        Category::create($data);

        // Redirige al listado mostrando un mensaje de confirmación.
        return redirect()->route('categories.index')
            ->with('success', 'Categoría creada correctamente.');
    }

    // Muestra el formulario para editar una categoría existente.
    public function edit(Category $category): View
    {
        // Envía la categoría seleccionada a la vista de edición.
        return view('categories.edit', compact('category'));
    }

    // Actualiza los datos de una categoría existente.
    public function update(Request $request, Category $category): RedirectResponse
    {
        // Normaliza el nombre eliminando espacios repetidos y espacios al inicio y al final.
        $request->merge([
            'name' => trim(preg_replace('/\s+/', ' ', (string) $request->input('name', ''))),
        ]);

        // Valida los datos y permite conservar el nombre actual de la categoría sin generar un error de duplicado.
        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'min:2',
                'max:100',
                'unique:categories,name,' . $category->id,
                'not_regex:/\x00/',
            ],
            'description' => ['nullable', 'string', 'max:255', 'not_regex:/\x00/'],
        ]);

        // Guarda los cambios realizados en la categoría.
        $category->update($data);

        // Redirige al listado mostrando un mensaje de actualización exitosa.
        return redirect()->route('categories.index')
            ->with('success', 'Categoría actualizada correctamente.');
    }

    // Elimina una categoría del sistema.
    public function destroy(Category $category): RedirectResponse
    {
        // Comprueba que la categoría no tenga libros asociados antes de permitir su eliminación.
        if ($category->books()->count() > 0) {
            return redirect()->route('categories.index')
                ->with('error', 'No se puede eliminar la categoría porque tiene libros asociados.');
        }

        try {
            // Elimina la categoría de la base de datos.
            $category->delete();
        } catch (Throwable $e) {
            // Registra el error si ocurre un problema durante la eliminación.
            report($e);

            return redirect()->route('categories.index')
                ->with('error', 'No se pudo eliminar la categoría.');
        }

        // Redirige al listado mostrando un mensaje de eliminación exitosa.
        return redirect()->route('categories.index')
            ->with('success', 'Categoría eliminada correctamente.');
    }
}