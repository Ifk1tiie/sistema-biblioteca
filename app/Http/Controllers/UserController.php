<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    // Muestra el listado de usuarios junto con los roles que tiene asignados cada uno.
    public function index()
    {
        $users = User::with('roles')->latest()->paginate(10);
        return view('users.index', compact('users'));
    }

    // Muestra el formulario para registrar un nuevo usuario y obtiene los roles disponibles.
    public function create()
    {
        $roles = Role::all();
        return view('users.create', compact('roles'));
    }

    // Valida y registra un nuevo usuario en la base de datos.
    public function store(Request $request)
    {
        // Comprueba que los datos del usuario y los roles seleccionados cumplan con las reglas establecidas.
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:191', 'unique:users,email'],
            // Exige una contraseña de al menos 8 caracteres, con mayúsculas, minúsculas, números y símbolos.
            'password' => ['required', Password::min(8)->mixedCase()->numbers()->symbols()],
            'roles' => ['nullable', 'array'],
            'roles.*' => ['exists:roles,id'],
        ]);

        // Crea el usuario con su nombre, correo electrónico y contraseña.
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
        ]);

        // Asocia al usuario los roles seleccionados.
        $user->roles()->sync($validated['roles'] ?? []);

        // Redirige al listado de usuarios y muestra un mensaje de confirmación.
        return redirect()->route('users.index')->with('success', 'Usuario registrado correctamente.');
    }

    // Muestra el formulario para editar un usuario existente.
    public function edit(User $user)
    {
        // Obtiene todos los roles disponibles para mostrarlos en el formulario.
        $roles = Role::all();

        // Carga los roles que actualmente tiene asignados el usuario.
        $user->load('roles');
        return view('users.edit', compact('user', 'roles'));
    }

    // Valida y actualiza la información de un usuario existente.
    public function update(Request $request, User $user)
    {
        // Comprueba los datos recibidos y permite conservar el correo actual del usuario.
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:191', Rule::unique('users', 'email')->ignore($user->id)],
            // La contraseña es opcional al actualizar el usuario.
            'password' => ['nullable', Password::min(8)->mixedCase()->numbers()->symbols()],
            'roles' => ['nullable', 'array'],
            'roles.*' => ['exists:roles,id'],
        ]);

        // Actualiza los datos del usuario y modifica la contraseña únicamente si se proporcionó una nueva.
        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            ...(filled($validated['password'] ?? null) ? ['password' => $validated['password']] : []),
        ]);

        // Sincroniza los roles del usuario con los seleccionados en el formulario.
        $user->roles()->sync($validated['roles'] ?? []);

        // Redirige al listado y muestra un mensaje de confirmación.
        return redirect()->route('users.index')->with('success', 'Usuario actualizado correctamente.');
    }

    // Elimina un usuario, siempre que no sea la cuenta que inició sesión.
    public function destroy(User $user)
    {
        // Comprueba que el usuario autenticado no intente eliminar su propia cuenta.
        if (Auth::id() === $user->id) {
            return redirect()->route('users.index')->with('error', 'No puedes eliminar tu propia cuenta.');
        }

        // Elimina el usuario seleccionado.
        $user->delete();
        return redirect()->route('users.index')->with('success', 'Usuario eliminado correctamente.');
    }
}