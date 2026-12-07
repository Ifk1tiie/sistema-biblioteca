<?php

namespace App\Http\Controllers;

use App\Models\ExternalLibrary;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ExternalLibraryController extends Controller
{
    public function index()
    {
        $libraries = ExternalLibrary::latest()->paginate(15);

        return view('external_libraries.index', compact('libraries'));
    }

    public function create()
    {
        return view('external_libraries.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'institution' => ['nullable', 'string', 'max:150'],
            'contact_person' => ['nullable', 'string', 'max:150'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'active' => ['nullable', 'boolean'],
        ]);

        $data['active'] = $request->boolean('active');

        ExternalLibrary::create($data);

        return redirect()
            ->route('external-libraries.index')
            ->with('success', 'Biblioteca externa registrada correctamente.');
    }

    public function edit(ExternalLibrary $externalLibrary)
    {
        return view('external_libraries.edit', compact('externalLibrary'));
    }

    public function update(Request $request, ExternalLibrary $externalLibrary)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'institution' => ['nullable', 'string', 'max:150'],
            'contact_person' => ['nullable', 'string', 'max:150'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'active' => ['nullable', 'boolean'],
        ]);

        $data['active'] = $request->boolean('active');

        $externalLibrary->update($data);

        return redirect()
            ->route('external-libraries.index')
            ->with('success', 'Biblioteca externa actualizada correctamente.');
    }

    public function destroy(ExternalLibrary $externalLibrary)
    {
        if ($externalLibrary->interlibraryLoans()->exists()) {
            return back()->with('error', 'No se puede eliminar porque tiene préstamos asociados.');
        }

        $externalLibrary->delete();

        return redirect()
            ->route('external-libraries.index')
            ->with('success', 'Biblioteca externa eliminada correctamente.');
    }
}
