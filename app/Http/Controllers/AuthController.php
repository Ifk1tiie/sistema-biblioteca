<?php

namespace App\Http\Controllers;

use App\Contracts\PasswordHasher;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Services\ApplicationDatabase;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function __construct(private PasswordHasher $passwords, private ApplicationDatabase $database) {}

    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $this->normalizeEmail($request);
        $credentials = $request->validate([
            'email' => ['required', 'string', 'max:191', 'email:rfc', 'not_regex:/\x00/'],
            'password' => ['required', 'string', 'max:255', 'not_regex:/\x00/'],
        ]);
        $ipKey = 'login:ip:'.hash('sha256', (string) $request->ip());
        $accountKey = 'login:account:'.hash('sha256', $credentials['email'].'|'.$request->ip());

        if (RateLimiter::tooManyAttempts($accountKey, 5) || RateLimiter::tooManyAttempts($ipKey, 30)) {
            throw ValidationException::withMessages([
                'email' => 'Demasiados intentos de iniciar sesión. Espera un minuto y vuelve a intentarlo.',
            ])->status(429);
        }

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            RateLimiter::hit($accountKey, 60);
            RateLimiter::hit($ipKey, 60);

            throw ValidationException::withMessages(['email' => 'Las credenciales ingresadas no son correctas.']);
        }

        RateLimiter::clear($accountKey);
        $request->session()->regenerate();

        return redirect()->intended('/dashboard');
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $this->normalizeEmail($request);
        $name = $request->input('name');
        if (is_string($name)) {
            $request->merge(['name' => trim(preg_replace('/\s+/', ' ', $name))]);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:120', 'not_regex:/\x00/'],
            'email' => ['required', 'string', 'max:191', 'email:rfc', 'unique:users,email', 'not_regex:/\x00/'],
            'password' => ['bail', 'required', 'string', 'min:8', 'confirmed', 'regex:/\A[^\x00]{1,72}\z/'],
        ], ['password.regex' => 'Usa una contraseña de hasta 72 bytes, sin caracteres nulos.']);
        $hash = $this->passwords->hash($validated['password']);

        try {
            $user = $this->database->transaction(function () use ($validated, $hash): User {
                $user = User::create(['name' => $validated['name'], 'email' => $validated['email'], 'password' => $hash]);

                $defaultRole = Role::whereIn('name', ['Lector', 'lector', 'usuario', 'user', 'reader'])->first()
                    ?? Role::firstOrCreate(['name' => 'Lector'], ['description' => 'Usuario de consulta del catálogo']);
                $viewPermission = Permission::firstOrCreate(
                    ['name' => 'ver_libros'],
                    ['description' => 'Consultar y buscar libros, ver detalles y exportar a Excel'],
                );

                $defaultRole->permissions()->syncWithoutDetaching([$viewPermission->id]);
                $user->roles()->syncWithoutDetaching([$defaultRole->id]);

                return $user;
            }, 5);
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['email' => 'No se pudo registrar la cuenta con ese correo.']);
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('books.index')->with('success', '¡Cuenta creada! Ya puedes explorar el catálogo.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    private function normalizeEmail(Request $request): void
    {
        $email = $request->input('email');
        if (is_string($email)) {
            $request->merge(['email' => strtolower(trim($email))]);
        }
    }
}
