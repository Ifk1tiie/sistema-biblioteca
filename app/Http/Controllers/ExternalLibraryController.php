<?php

namespace App\Http\Controllers;

use App\Models\ExternalLibrary;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ExternalLibraryController extends Controller
{
    // Muestra el listado de bibliotecas externas registradas.
    public function index()
    {
        // Obtiene las bibliotecas ordenadas desde la más reciente y muestra 15 por página.
        $libraries = ExternalLibrary::latest()->paginate(15);

        // Envía los registros a la vista del listado.
        return view('external_libraries.index', compact('libraries'));
    }

    // Muestra el formulario para registrar una biblioteca externa.
    public function create()
    {
        return view('external_libraries.create');
    }

    // Procesa y almacena una nueva biblioteca externa.
    public function store(Request $request)
    {
        // Valida los datos ingresados en el formulario.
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

        // Convierte el valor del campo activo en un valor booleano.
        $data['active'] = $request->boolean('active');

        // Crea el registro de la biblioteca externa en la base de datos.
        ExternalLibrary::create($data);

        // Redirige al listado mostrando un mensaje de confirmación.
        return redirect()
            ->route('external-libraries.index')
            ->with('success', 'Biblioteca externa registrada correctamente.');
    }

    // Muestra el formulario para editar una biblioteca externa existente.
    public function edit(ExternalLibrary $externalLibrary)
    {
        // Envía los datos de la biblioteca seleccionada a la vista de edición.
        return view('external_libraries.edit', compact('externalLibrary'));
    }

    // Actualiza la información de una biblioteca externa.
    public function update(Request $request, ExternalLibrary $externalLibrary)
    {
        // Valida los datos recibidos antes de actualizar el registro.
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

        // Actualiza el valor del campo activo según la información recibida.
        $data['active'] = $request->boolean('active');

        // Guarda los cambios realizados en la biblioteca externa.
        $externalLibrary->update($data);

        // Redirige al listado mostrando un mensaje de actualización exitosa.
        return redirect()
            ->route('external-libraries.index')
            ->with('success', 'Biblioteca externa actualizada correctamente.');
    }

    // Elimina una biblioteca externa del sistema.
    public function destroy(ExternalLibrary $externalLibrary)
    {
        // Comprueba si existen préstamos interbibliotecarios relacionados con esta biblioteca.
        if ($externalLibrary->interlibraryLoans()->exists()) {
            // Impide eliminar el registro si tiene préstamos asociados.
            return back()->with('error', 'No se puede eliminar porque tiene préstamos asociados.');
        }

        // Elimina la biblioteca externa cuando no tiene préstamos relacionados.
        $externalLibrary->delete();

        // Redirige al listado mostrando un mensaje de confirmación.
        return redirect()
            ->route('external-libraries.index')
            ->with('success', 'Biblioteca externa eliminada correctamente.');
    }
}