<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\Permission;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    // Muestra el listado de roles junto con los permisos asociados a cada uno.
    public function index()
    {
        $roles = Role::with('permissions')->orderBy('id', 'asc')->paginate(10);

        return view('roles.index', compact('roles'));
    }

    // Muestra el formulario para crear un nuevo rol y obtiene todos los permisos disponibles.
    public function create()
    {
        $permissions = Permission::all();

        return view('roles.create', compact('permissions'));
    }

    // Valida los datos recibidos y registra un nuevo rol en la base de datos.
    public function store(Request $request)
    {
        // Comprueba que el nombre, la descripción y los permisos cumplan con las reglas establecidas.
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:roles,name'],
            'description' => ['nullable', 'string'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['exists:permissions,id'],
        ]);

        // Crea el rol con su nombre y descripción.
        $role = Role::create([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
        ]);

        // Asocia al rol los permisos seleccionados.
        $role->permissions()->sync($validated['permissions'] ?? []);

        // Redirige al listado de roles y muestra un mensaje de confirmación.
        return redirect()
            ->route('roles.index')
            ->with('success', 'Rol creado correctamente.');
    }

    // Muestra el formulario para editar un rol existente.
    public function edit(Role $role)
    {
        // Obtiene todos los permisos disponibles para mostrarlos en el formulario.
        $permissions = Permission::all();

        // Carga los permisos que actualmente están asociados al rol.
        $role->load('permissions');

        return view('roles.edit', compact('role', 'permissions'));
    }

    // Valida y actualiza la información de un rol y sus permisos asociados.
    public function update(Request $request, Role $role)
    {
        // Verifica los datos recibidos y permite conservar el nombre actual del rol.
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:roles,name,' . $role->id],
            'description' => ['nullable', 'string'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['exists:permissions,id'],
        ]);

        // Actualiza el nombre y la descripción del rol.
        $role->update([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
        ]);

        // Sincroniza los permisos del rol con los seleccionados en el formulario.
        $role->permissions()->sync($validated['permissions'] ?? []);

        // Redirige al listado y muestra un mensaje de confirmación.
        return redirect()
            ->route('roles.index')
            ->with('success', 'Rol actualizado correctamente.');
    }

    // Elimina el rol seleccionado de la base de datos.
    public function destroy(Role $role)
    {
        $role->delete();

        return redirect()
            ->route('roles.index')
            ->with('success', 'Rol eliminado correctamente.');
    }
}