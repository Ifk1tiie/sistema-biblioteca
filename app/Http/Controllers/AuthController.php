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
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->merge([
            'email' => strtolower(trim((string) $request->input('email', ''))),
        ]);

        $credentials = $request->validate([
            'email' => ['required', 'string', 'max:191', 'email:rfc', 'not_regex:/\x00/'],
            'password' => ['required', 'string', 'max:255', 'not_regex:/\x00/'],
        ]);

        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'email' => 'Las credenciales ingresadas no son correctas.',
            ]);
        }

        $request->session()->regenerate();

        return redirect()->intended('/dashboard');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->merge([
            'name' => trim(preg_replace('/\s+/', ' ', (string) $request->input('name', ''))),
            'email' => strtolower(trim((string) $request->input('email', ''))),
        ]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:120', 'not_regex:/\x00/'],
            'email' => ['required', 'string', 'max:191', 'email:rfc', 'unique:users,email', 'not_regex:/\x00/'],
            'password' => ['required', 'string', 'min:8', 'max:255', 'confirmed', 'not_regex:/\x00/'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        $defaultRole = Role::whereIn('name', ['Lector', 'lector', 'usuario', 'user', 'reader'])->first();

        if (!$defaultRole) {
            $defaultRole = Role::firstOrCreate(
                ['name' => 'Lector'],
                ['description' => 'Usuario estándar de consulta del catálogo']
            );
        }

        $viewPermission = Permission::firstOrCreate(
            ['name' => 'ver_libros'],
            ['description' => 'Consultar y buscar libros, ver detalles y exportar a Excel']
        );

        $defaultRole->permissions()->syncWithoutDetaching([$viewPermission->id]);
        $user->roles()->syncWithoutDetaching([$defaultRole->id]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('books.index')
            ->with('success', '¡Cuenta creada! Ya puedes explorar el catálogo.');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}