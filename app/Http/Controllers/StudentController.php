<?php

namespace App\Http\Controllers;

use App\Models\Career;
use App\Models\Faculty;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    // Muestra el listado de estudiantes y permite buscar por sus datos personales, documento, carrera o facultad.
    public function index(Request $request)
    {
        // Obtiene los estudiantes junto con sus usuarios, facultades y registros de carrera.
        $students = Student::with(['user', 'faculty', 'careerRecord'])
            // Aplica el filtro de búsqueda únicamente cuando se proporciona un término.
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = '%'.$request->q.'%';

                // Busca coincidencias en los datos personales, documento, carrera o facultad del estudiante.
                $query->where(function ($where) use ($term) {
                    $where->where('document_number', 'like', $term)
                        ->orWhere('cip', 'like', $term)
                        ->orWhere('first_name', 'like', $term)
                        ->orWhere('middle_name', 'like', $term)
                        ->orWhere('last_name', 'like', $term)
                        ->orWhere('second_last_name', 'like', $term)
                        ->orWhere('career', 'like', $term)
                        ->orWhereHas('faculty', fn ($faculty) => $faculty->where('name', 'like', $term));
                });
            })
            // Ordena los estudiantes por apellido y muestra 12 registros por página.
            ->orderBy('last_name')
            ->orderBy('second_last_name')
            ->paginate(12)
            ->withQueryString();

        // Envía el listado de estudiantes a la vista.
        return view('students.index', compact('students'));
    }

    // Muestra el formulario para registrar un nuevo estudiante.
    public function create()
    {
        return view('students.create', [
            // Proporciona un modelo vacío para el formulario.
            'student' => new Student(),
            // Obtiene los usuarios disponibles ordenados por nombre.
            'users' => User::orderBy('name')->get(),
            // Obtiene las facultades junto con sus carreras, ordenadas por nombre.
            'faculties' => Faculty::with('careers')->orderBy('name')->get(),
            // Obtiene los tipos de documentos permitidos en el sistema.
            'documentTypes' => Student::documentTypes(),
        ]);
    }

    // Valida y registra un nuevo estudiante en la base de datos.
    public function store(Request $request)
    {
        Student::create($this->validated($request));

        // Redirige al listado de estudiantes y muestra un mensaje de confirmación.
        return redirect()
            ->route('students.index')
            ->with('success', 'Estudiante registrado correctamente.');
    }

    // Muestra los detalles de un estudiante específico.
    public function show(Student $student)
    {
        // Carga la información del usuario, las reservas con sus libros, la facultad y la carrera.
        $student->load('user', 'reservations.book', 'faculty', 'careerRecord');

        return view('students.show', compact('student'));
    }

    // Muestra el formulario para editar la información de un estudiante.
    public function edit(Student $student)
    {
        return view('students.edit', [
            // Envía el estudiante seleccionado a la vista.
            'student' => $student,
            // Obtiene los usuarios disponibles ordenados por nombre.
            'users' => User::orderBy('name')->get(),
            // Obtiene las facultades junto con sus carreras.
            'faculties' => Faculty::with('careers')->orderBy('name')->get(),
            // Proporciona los tipos de documentos permitidos.
            'documentTypes' => Student::documentTypes(),
        ]);
    }

    // Valida y actualiza los datos de un estudiante existente.
    public function update(Request $request, Student $student)
    {
        $student->update($this->validated($request, $student));

        // Redirige al listado y muestra un mensaje de confirmación.
        return redirect()
            ->route('students.index')
            ->with('success', 'Estudiante actualizado correctamente.');
    }

    // Elimina un estudiante siempre que no tenga reservas asociadas.
    public function destroy(Student $student)
    {
        // Comprueba si el estudiante tiene historial de reservas.
        if ($student->reservations()->exists()) {
            return back()->with(
                'error',
                'No se puede eliminar: el estudiante tiene historial de reservas asociado.'
            );
        }

        // Elimina al estudiante cuando no tiene reservas relacionadas.
        $student->delete();

        return redirect()
            ->route('students.index')
            ->with('success', 'Estudiante eliminado correctamente.');
    }

    // Centraliza la validación y preparación de los datos para crear o actualizar un estudiante.
    private function validated(Request $request, ?Student $student = null): array
    {
        // Obtiene el tipo de documento seleccionado en el formulario.
        $documentType = $request->input('document_type');

        // Normaliza el número de documento para mantener un formato uniforme.
        $documentNumber = Student::normalizeDocumentNumber(
            (string) $request->input('document_number', '')
        );

        // Actualiza los datos de la solicitud para utilizar el documento normalizado como CIP.
        $request->merge([
            'document_number' => $documentNumber,
            'cip' => $documentNumber,
        ]);

        // Valida los campos personales, académicos y de vinculación del estudiante.
        $data = $request->validate([
            'document_type' => [
                // Exige un tipo de documento válido dentro de los disponibles.
                'required',
                Rule::in(array_keys(Student::documentTypes())),
            ],

            'document_number' => [
                // Valida que el documento sea obligatorio, tenga un formato permitido y no esté duplicado.
                'required',
                'string',
                'max:40',
                Student::documentNumberFormatRule($documentType),
                Rule::unique('students', 'document_number')->ignore($student?->id),
            ],

            // Valida los nombres y apellidos del estudiante.
            'first_name' => ['required', 'string', 'max:100'],
            'middle_name' => ['nullable', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'second_last_name' => ['nullable', 'string', 'max:100'],

            // Permite una fecha de nacimiento válida que no sea posterior al día actual.
            'birth_date' => ['nullable', 'date', 'before_or_equal:today'],

            // Acepta el indicador de verificación del documento como un valor booleano.
            'document_verified' => ['nullable', 'boolean'],

            // Comprueba que la facultad seleccionada exista.
            'faculty_id' => [
                'required',
                'integer',
                'exists:faculties,id',
            ],

            // Comprueba que la carrera exista y pertenezca a la facultad seleccionada.
            'career_id' => [
                'required',
                'integer',
                Rule::exists('careers', 'id')
                    ->where('faculty_id', $request->input('faculty_id')),
            ],

            // Valida el correo electrónico y evita duplicados entre estudiantes, docentes y usuarios.
            'email' => [
                'required',
                'email',
                'max:191',
                Rule::unique('students', 'email')->ignore($student?->id),
                Rule::unique('teachers', 'email'),
                Rule::unique('users', 'email')->ignore($student?->user_id),
            ],

            // Valida que el usuario asociado exista y no esté vinculado a otro estudiante.
            'user_id' => [
                'nullable',
                'integer',
                Rule::exists('users', 'id'),
                Rule::unique('students', 'user_id')->ignore($student?->id),
            ],
        ], [
            // Define mensajes personalizados para los errores de validación.
            'document_number.required' => 'El número de documento es obligatorio.',
            'document_number.regex' => 'El formato del documento no coincide con el tipo seleccionado.',
            'document_number.unique' => 'Ya existe un estudiante registrado con ese número de documento.',
            'faculty_id.required' => 'Selecciona una facultad.',
            'career_id.required' => 'Selecciona una carrera.',
            'career_id.exists' => 'La carrera seleccionada no pertenece a la facultad indicada.',
            'email.unique' => 'Este correo ya está registrado en otro estudiante, docente o usuario.',
        ]);

        // Busca la carrera y verifica nuevamente que pertenezca a la facultad seleccionada.
        $career = Career::whereKey($data['career_id'])
            ->where('faculty_id', $data['faculty_id'])
            ->firstOrFail();

        // Guarda el nombre de la carrera y utiliza el número de documento como CIP.
        $data['career'] = $career->name;
        $data['cip'] = $data['document_number'];

        // Registra la fecha y hora de verificación si el documento fue marcado como verificado.
        $data['document_verified_at'] = $request->boolean('document_verified')
            ? now()
            : null;

        // Elimina el indicador temporal de verificación para no incluirlo entre los datos del estudiante.
        unset($data['document_verified']);

        // Devuelve los datos validados y preparados para guardar o actualizar el estudiante.
        return $data;
    }
}