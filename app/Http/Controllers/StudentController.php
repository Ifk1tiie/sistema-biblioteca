<?php

namespace App\Http\Controllers;

use App\Http\Requests\StudentRequest;
use App\Models\Student;
use App\Services\AcademicProfileService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function __construct(private AcademicProfileService $profiles) {}

    public function index(): View
    {
        return view('students.index', [
            'students' => Student::with('user')->orderBy('first_surname')->orderBy('first_name')->orderBy('id')->paginate(15),
        ]);
    }

    public function create(): View
    {
        return $this->form(new Student);
    }

    public function store(StudentRequest $request): RedirectResponse
    {
        return $this->save($request, new Student);
    }

    public function show(Student $student): View
    {
        return view('students.show', ['student' => $student->load('user')]);
    }

    public function edit(Student $student): View
    {
        return $this->form($student);
    }

    public function update(StudentRequest $request, Student $student): RedirectResponse
    {
        return $this->save($request, $student);
    }

    public function destroy(Student $student): RedirectResponse
    {
        try {
            $this->profiles->delete($student, 'Estudiante');
        } catch (QueryException $exception) {
            report($exception);

            return back()->with('error', 'No se pudo eliminar la ficha. Comprueba si tiene registros relacionados.');
        }

        return redirect()->route('students.index')->with('success', 'Ficha eliminada. La cuenta de usuario se conserva.');
    }

    private function form(Student $student): View
    {
        $accounts = $this->profiles->availableAccounts('student', $student->user_id);

        return view('students.form', compact('student', 'accounts'));
    }

    private function save(StudentRequest $request, Student $student): RedirectResponse
    {
        $editing = $student->exists;

        try {
            $this->profiles->save($student, $request->validated(), 'Estudiante');
        } catch (ModelNotFoundException|QueryException $exception) {
            report($exception);

            return back()->withInput()->with('error', 'No se pudo guardar la ficha. Verifica que el CIP y la cuenta sigan disponibles.');
        }

        return redirect()->route('students.index')->with('success', $editing ? 'Ficha actualizada.' : 'Estudiante registrado.');
    }
}
