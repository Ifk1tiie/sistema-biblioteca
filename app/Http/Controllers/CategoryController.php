<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class CategoryController extends Controller
{
    public function index(): View
    {
        $categories = Category::withCount('books')
            ->orderBy('name')
            ->paginate(10);

        return view('categories.index', compact('categories'));
    }

    public function create(): View
    {
        return view('categories.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge([
            'name' => trim(preg_replace('/\s+/', ' ', (string) $request->input('name', ''))),
        ]);

        $data = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:100', 'unique:categories,name', 'not_regex:/\x00/'],
            'description' => ['nullable', 'string', 'max:255', 'not_regex:/\x00/'],
        ]);

        Category::create($data);

        return redirect()->route('categories.index')
            ->with('success', 'Categoría creada correctamente.');
    }

    public function edit(Category $category): View
    {
        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $request->merge([
            'name' => trim(preg_replace('/\s+/', ' ', (string) $request->input('name', ''))),
        ]);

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

        $category->update($data);

        return redirect()->route('categories.index')
            ->with('success', 'Categoría actualizada correctamente.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->books()->count() > 0) {
            return redirect()->route('categories.index')
                ->with('error', 'No se puede eliminar la categoría porque tiene libros asociados.');
        }

        try {
            $category->delete();
        } catch (Throwable $e) {
            report($e);

            return redirect()->route('categories.index')
                ->with('error', 'No se pudo eliminar la categoría.');
        }

        return redirect()->route('categories.index')
            ->with('success', 'Categoría eliminada correctamente.');
    }
}