<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TeacherController extends Controller
{
    // Muestra el listado de docentes y permite buscar por código, nombre, apellido o especialidad.
    public function index(Request $request)
    {
        // Obtiene los docentes junto con la información de sus usuarios asociados.
        $teachers = Teacher::with('user')->when($request->filled('q'), function ($q) use ($request) {
            // Prepara el término de búsqueda para encontrar coincidencias parciales.
            $term = '%'.$request->q.'%';
            $q->where(fn ($w) => $w->where('employee_code', 'like', $term)
                ->orWhere('first_name', 'like', $term)
                ->orWhere('last_name', 'like', $term)
                ->orWhere('specialty', 'like', $term));
        })->orderBy('last_name')->paginate(12)->withQueryString();

        // Envía el listado de docentes a la vista.
        return view('teachers.index', compact('teachers'));
    }

    // Muestra el formulario para registrar un nuevo docente.
    public function create()
    {
        return view('teachers.create', [
            // Proporciona un modelo vacío para el formulario.
            'teacher' => new Teacher(),
            // Obtiene los usuarios disponibles ordenados por nombre.
            'users' => User::orderBy('name')->get()
        ]);
    }

    // Valida y registra un nuevo docente en la base de datos.
    public function store(Request $request)
    {
        Teacher::create($this->validated($request));

        // Redirige al listado de docentes y muestra un mensaje de confirmación.
        return redirect()->route('teachers.index')
            ->with('success', 'Docente registrado correctamente.');
    }

    // Muestra los detalles de un docente específico.
    public function show(Teacher $teacher)
    {
        // Carga la información del usuario asociado al docente.
        $teacher->load('user');

        return view('teachers.show', compact('teacher'));
    }

    // Muestra el formulario para editar la información de un docente.
    public function edit(Teacher $teacher)
    {
        return view('teachers.edit', [
            // Envía el docente seleccionado a la vista.
            'teacher' => $teacher,
            // Obtiene los usuarios disponibles para establecer una asociación.
            'users' => User::orderBy('name')->get()
        ]);
    }

    // Valida y actualiza la información de un docente existente.
    public function update(Request $request, Teacher $teacher)
    {
        $teacher->update($this->validated($request, $teacher));

        // Redirige al listado y muestra un mensaje de confirmación.
        return redirect()->route('teachers.index')
            ->with('success', 'Docente actualizado correctamente.');
    }

    // Elimina el registro del docente seleccionado.
    public function destroy(Teacher $teacher)
    {
        $teacher->delete();

        return redirect()->route('teachers.index')
            ->with('success', 'Docente eliminado correctamente.');
    }

    // Centraliza la validación y preparación de los datos para crear o actualizar un docente.
    private function validated(Request $request, ?Teacher $teacher = null): array
    {
        // Normaliza el código del empleado eliminando espacios y convirtiéndolo a mayúsculas.
        $request->merge([
            'employee_code' => strtoupper(trim((string) $request->input('employee_code', ''))),
        ]);

        // Valida los datos personales, profesionales y de vinculación del docente.
        return $request->validate([
            'employee_code' => [
                // Exige un código válido y evita que se repita entre los docentes.
                'required',
                'string',
                'max:30',
                Rule::unique('teachers', 'employee_code')->ignore($teacher?->id)
            ],
            // Valida los nombres y apellidos del docente.
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            // La especialidad es opcional y tiene una longitud máxima permitida.
            'specialty' => ['nullable', 'string', 'max:150'],
            'email' => [
                // Exige un correo válido y evita duplicados entre docentes, estudiantes y usuarios.
                'required',
                'email',
                'max:191',
                Rule::unique('teachers', 'email')->ignore($teacher?->id),
                Rule::unique('students', 'email'),
                Rule::unique('users', 'email')->ignore($teacher?->user_id),
            ],
            'user_id' => [
                // Comprueba que el usuario asociado exista y no esté vinculado a otro docente.
                'nullable',
                'integer',
                Rule::exists('users', 'id'),
                Rule::unique('teachers', 'user_id')->ignore($teacher?->id)
            ],
        ], [
            // Define un mensaje personalizado cuando el correo ya está registrado.
            'email.unique' => 'Este correo ya está registrado en otro docente, estudiante o usuario.',
        ]);
    }
}