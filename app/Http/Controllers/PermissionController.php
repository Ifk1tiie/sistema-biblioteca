<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PermissionController extends Controller
{
    // Muestra el listado de permisos junto con los roles asociados.
    public function index()
    {
        $permissions = Permission::with('roles')->orderBy('id', 'asc')->paginate(10);

        return view('permissions.index', compact('permissions'));
    }

    // Muestra el formulario para registrar un nuevo permiso.
    public function create()
    {
        return view('permissions.create');
    }

    // Valida y guarda un nuevo permiso en la base de datos.
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:permissions,name'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        Permission::create($validated);

        return redirect()
            ->route('permissions.index')
            ->with('success', 'Permiso creado correctamente.');
    }

    // Muestra el formulario para editar un permiso existente.
    public function edit(Permission $permission)
    {
        return view('permissions.edit', compact('permission'));
    }

    // Valida y actualiza la información de un permiso existente.
    public function update(Request $request, Permission $permission)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('permissions', 'name')->ignore($permission->id),
            ],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        $permission->update($validated);

        return redirect()
            ->route('permissions.index')
            ->with('success', 'Permiso actualizado correctamente.');
    }

    // Elimina el permiso seleccionado de la base de datos.
    public function destroy(Permission $permission)
    {
        $permission->delete();

        return redirect()
            ->route('permissions.index')
            ->with('success', 'Permiso eliminado correctamente.');
    }
}