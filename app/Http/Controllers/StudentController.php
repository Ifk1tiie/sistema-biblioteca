<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $students = Student::with('user')->when($request->filled('q'), function ($q) use ($request) {
            $term = '%'.$request->q.'%';
            $q->where(fn ($w) => $w->where('cip', 'like', $term)->orWhere('first_name', 'like', $term)->orWhere('last_name', 'like', $term)->orWhere('career', 'like', $term));
        })->orderBy('last_name')->paginate(12)->withQueryString();
        return view('students.index', compact('students'));
    }

    public function create() { return view('students.create', ['student' => new Student(), 'users' => User::orderBy('name')->get()]); }

    public function store(Request $request)
    {
        Student::create($this->validated($request));
        return redirect()->route('students.index')->with('success', 'Estudiante registrado correctamente.');
    }

    public function show(Student $student) { $student->load('user', 'reservations.book'); return view('students.show', compact('student')); }

    public function edit(Student $student) { return view('students.edit', ['student' => $student, 'users' => User::orderBy('name')->get()]); }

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
        return $request->validate([
            'cip' => ['required', 'string', 'max:30', Rule::unique('students', 'cip')->ignore($student?->id)],
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'birth_date' => ['nullable', 'date', 'before_or_equal:today'],
            'career' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:191', Rule::unique('students', 'email')->ignore($student?->id), Rule::unique('users', 'email')->ignore($student?->user_id)],
            'user_id' => ['nullable', 'integer', Rule::exists('users', 'id'), Rule::unique('students', 'user_id')->ignore($student?->id)],
        ]);
    }
}
