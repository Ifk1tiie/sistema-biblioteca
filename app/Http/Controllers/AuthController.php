<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    // Muestra la vista del formulario de inicio de sesión.
    public function showLogin()
    {
        return view('auth.login');
    }

    // Procesa el inicio de sesión del usuario.
    public function login(Request $request)
    {
        // Normaliza el correo eliminando espacios y convirtiéndolo a minúsculas.
        $request->merge([
            'email' => strtolower(trim((string) $request->input('email', ''))),
        ]);

        // Valida que el correo y la contraseña tengan un formato permitido.
        $credentials = $request->validate([
            'email' => ['required', 'string', 'max:191', 'email:rfc', 'not_regex:/\x00/'],
            'password' => ['required', 'string', 'max:255', 'not_regex:/\x00/'],
        ]);

        // Comprueba las credenciales y permite mantener la sesión si se seleccionó recordar.
        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            // Devuelve un mensaje de error cuando las credenciales son incorrectas.
            throw ValidationException::withMessages([
                'email' => 'Las credenciales ingresadas no son correctas.',
            ]);
        }

        // Regenera la sesión para protegerla después de iniciar sesión.
        $request->session()->regenerate();

        // Redirige al usuario a la página que intentaba visitar o al panel principal.
        return redirect()->intended('/dashboard');
    }

    // Muestra el formulario de registro de usuarios.
    public function showRegister()
    {
        return view('auth.register');
    }

    // Procesa el registro de un nuevo usuario.
    public function register(Request $request)
    {
        // Limpia los espacios adicionales del nombre y normaliza el correo electrónico.
        $request->merge([
            'name' => trim(preg_replace('/\s+/', ' ', (string) $request->input('name', ''))),
            'email' => strtolower(trim((string) $request->input('email', ''))),
        ]);

        // Valida los datos ingresados antes de crear la cuenta.
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:120', 'not_regex:/\x00/'],
            'email' => ['required', 'string', 'max:191', 'email:rfc', 'unique:users,email', 'not_regex:/\x00/'],
            'password' => ['required', 'string', 'min:8', 'max:255', 'confirmed', 'not_regex:/\x00/'],
        ]);

        // Crea el nuevo usuario con su nombre, correo y contraseña.
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        // Busca un rol existente que corresponda a un usuario lector.
        $defaultRole = Role::whereIn('name', ['Lector', 'lector', 'usuario', 'user', 'reader'])->first();

        // Si no existe un rol de lector, crea uno nuevo.
        if (!$defaultRole) {
            $defaultRole = Role::firstOrCreate(
                ['name' => 'Lector'],
                ['description' => 'Usuario estándar de consulta del catálogo']
            );
        }

        // Busca o crea el permiso para consultar el catálogo de libros.
        $viewPermission = Permission::firstOrCreate(
            ['name' => 'ver_libros'],
            ['description' => 'Consultar y buscar libros, ver detalles y exportar a Excel']
        );

        // Asigna el permiso al rol y relaciona el rol con el nuevo usuario.
        $defaultRole->permissions()->syncWithoutDetaching([$viewPermission->id]);
        $user->roles()->syncWithoutDetaching([$defaultRole->id]);

        // Inicia sesión automáticamente después de completar el registro.
        Auth::login($user);

        // Regenera la sesión para mejorar la seguridad.
        $request->session()->regenerate();

        // Redirige al catálogo de libros y muestra un mensaje de confirmación.
        return redirect()->route('books.index')
            ->with('success', '¡Cuenta creada! Ya puedes explorar el catálogo.');
    }

    // Cierra la sesión del usuario actual.
    public function logout(Request $request)
    {
        // Finaliza la sesión autenticada.
        Auth::logout();

        // Invalida la sesión actual y genera un nuevo token CSRF.
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Redirige al usuario a la página principal.
        return redirect('/');
    }
}