<?php

namespace App\Http\Controllers;

use App\Contracts\PasswordHasher;
use App\Models\Role;
use App\Models\User;
use App\Services\ApplicationDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function __construct(private ApplicationDatabase $database, private PasswordHasher $passwords) {}

    public function index()
    {
        $users = User::with('roles')->latest()->paginate(10);

        return view('users.index', compact('users'));
    }

    public function create()
    {
        $roles = Role::all();

        return view('users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:191', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'regex:/\A[^\x00]{1,72}\z/'],
            'roles' => ['nullable', 'array'],
            'roles.*' => ['exists:roles,id'],
        ], ['password.regex' => 'Usa una contraseña de hasta 72 bytes, sin caracteres nulos.']);

        $this->database->transaction(function () use ($validated): void {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => $this->passwords->hash($validated['password']),
            ]);
            $user->roles()->sync($validated['roles'] ?? []);
        });

        return redirect()
            ->route('users.index')
            ->with('success', 'Usuario registrado correctamente.');
    }

    public function edit(User $user)
    {
        $roles = Role::all();

        $user->load('roles');

        return view('users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:191',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'password' => ['nullable', 'string', 'min:8', 'regex:/\A[^\x00]{1,72}\z/'],
            'roles' => ['nullable', 'array'],
            'roles.*' => ['exists:roles,id'],
        ], ['password.regex' => 'Usa una contraseña de hasta 72 bytes, sin caracteres nulos.']);

        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        $this->database->transaction(function () use ($user, $validated): void {
            $user->update([
                'name' => $validated['name'],
                'email' => $validated['email'],
                ...(isset($validated['password'])
                    ? ['password' => $this->passwords->hash($validated['password'])]
                    : []),
            ]);
            $user->roles()->sync($validated['roles'] ?? []);
        });

        return redirect()
            ->route('users.index')
            ->with('success', 'Usuario actualizado correctamente.');
    }

    public function destroy(User $user)
    {
        if (Auth::id() === $user->id) {
            return redirect()
                ->route('users.index')
                ->with('error', 'No puedes eliminar tu propia cuenta.');
        }

        if ($user->student()->exists()) {
            return redirect()
                ->route('users.index')
                ->with('error', 'La cuenta está vinculada a una ficha de estudiante. Cambia primero la cuenta desde Estudiantes.');
        }

        if ($user->professor()->exists()) {
            return redirect()
                ->route('users.index')
                ->with('error', 'La cuenta está vinculada a una ficha de profesor. Cambia primero la cuenta desde Profesores.');
        }

        if ($user->reservations()->exists()) {
            return redirect()
                ->route('users.index')
                ->with('error', 'La cuenta tiene historial de reservas o préstamos y debe conservarse.');
        }

        if ($user->bookSubmissions()->exists()) {
            return redirect()
                ->route('users.index')
                ->with('error', 'La cuenta tiene solicitudes de libros registradas y debe conservarse.');
        }

        $user->delete();

        return redirect()
            ->route('users.index')
            ->with('success', 'Usuario eliminado correctamente.');
    }
}
