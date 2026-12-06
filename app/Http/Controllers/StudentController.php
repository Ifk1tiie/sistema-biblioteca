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
    public function index(Request $request)
    {
        $students = Student::with(['user', 'faculty', 'careerRecord'])
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = '%'.$request->q.'%';
                $query->where(function ($where) use ($term) {
                    $where->where('document_number', 'like', $term)
                        ->orWhere('cip', 'like', $term)
                        ->orWhere('first_name', 'like', $term)
                        ->orWhere('last_name', 'like', $term)
                        ->orWhere('career', 'like', $term)
                        ->orWhereHas('faculty', fn ($faculty) => $faculty->where('name', 'like', $term));
                });
            })
            ->orderBy('last_name')
            ->paginate(12)
            ->withQueryString();

        return view('students.index', compact('students'));
    }

    public function create()
    {
        return view('students.create', [
            'student' => new Student(),
            'users' => User::orderBy('name')->get(),
            'faculties' => Faculty::with('careers')->orderBy('name')->get(),
            'documentTypes' => Student::documentTypes(),
        ]);
    }

    public function store(Request $request)
    {
        Student::create($this->validated($request));

        return redirect()->route('students.index')->with('success', 'Estudiante registrado correctamente.');
    }

    public function show(Student $student)
    {
        $student->load('user', 'reservations.book', 'faculty', 'careerRecord');

        return view('students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        return view('students.edit', [
            'student' => $student,
            'users' => User::orderBy('name')->get(),
            'faculties' => Faculty::with('careers')->orderBy('name')->get(),
            'documentTypes' => Student::documentTypes(),
        ]);
    }

    public function update(Request $request, Student $student)
    {
        $student->update($this->validated($request, $student));

        return redirect()->route('students.index')->with('success', 'Estudiante actualizado correctamente.');
    }

    public function destroy(Student $student)
    {
        if ($student->reservations()->exists()) {
            return back()->with('error', 'No se puede eliminar: el estudiante tiene historial de reservas asociado.');
        }

        $student->delete();

        return redirect()->route('students.index')->with('success', 'Estudiante eliminado correctamente.');
    }

    private function validated(Request $request, ?Student $student = null): array
    {
        $documentType = $request->input('document_type');
        $documentNumber = Student::normalizeDocumentNumber((string) $request->input('document_number', ''));

        $request->merge([
            'document_number' => $documentNumber,
            // cip se conserva como campo legado para reservas e informes existentes.
            'cip' => $documentNumber,
        ]);

        $data = $request->validate([
            'document_type' => ['required', Rule::in(array_keys(Student::documentTypes()))],
            'document_number' => [
                'required',
                'string',
                'max:40',
                Student::documentNumberFormatRule($documentType),
                Rule::unique('students', 'document_number')->ignore($student?->id),
            ],
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'birth_date' => ['nullable', 'date', 'before_or_equal:today'],
            'document_verified' => ['nullable', 'boolean'],
            'faculty_id' => ['required', 'integer', 'exists:faculties,id'],
            'career_id' => [
                'required',
                'integer',
                Rule::exists('careers', 'id')->where('faculty_id', $request->input('faculty_id')),
            ],
            'email' => [
                'required',
                'email',
                'max:191',
                Rule::unique('students', 'email')->ignore($student?->id),
                Rule::unique('users', 'email')->ignore($student?->user_id),
            ],
            'user_id' => [
                'nullable',
                'integer',
                Rule::exists('users', 'id'),
                Rule::unique('students', 'user_id')->ignore($student?->id),
            ],
        ], [
            'document_number.required' => 'El número de documento es obligatorio.',
            'document_number.regex' => 'El formato del documento no coincide con el tipo seleccionado.',
            'document_number.unique' => 'Ya existe un estudiante registrado con ese número de documento.',
            'faculty_id.required' => 'Selecciona una facultad.',
            'career_id.required' => 'Selecciona una carrera.',
            'career_id.exists' => 'La carrera seleccionada no pertenece a la facultad indicada.',
        ]);

        $career = Career::whereKey($data['career_id'])
            ->where('faculty_id', $data['faculty_id'])
            ->firstOrFail();

        $data['career'] = $career->name;
        $data['cip'] = $data['document_number'];
        $data['document_verified_at'] = $request->boolean('document_verified') ? now() : null;
        unset($data['document_verified']);

        return $data;
    }
}
