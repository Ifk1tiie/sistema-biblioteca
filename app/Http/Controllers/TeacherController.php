<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TeacherController extends Controller
{
    public function index(Request $request)
    {
        $teachers = Teacher::with('user')->when($request->filled('q'), function ($q) use ($request) {
            $term = '%'.$request->q.'%';
            $q->where(fn ($w) => $w->where('employee_code', 'like', $term)->orWhere('first_name', 'like', $term)->orWhere('last_name', 'like', $term)->orWhere('specialty', 'like', $term));
        })->orderBy('last_name')->paginate(12)->withQueryString();
        return view('teachers.index', compact('teachers'));
    }

    public function create() { return view('teachers.create', ['teacher' => new Teacher(), 'users' => User::orderBy('name')->get()]); }
    public function store(Request $request) { Teacher::create($this->validated($request)); return redirect()->route('teachers.index')->with('success', 'Docente registrado correctamente.'); }
    public function show(Teacher $teacher) { $teacher->load('user'); return view('teachers.show', compact('teacher')); }
    public function edit(Teacher $teacher) { return view('teachers.edit', ['teacher' => $teacher, 'users' => User::orderBy('name')->get()]); }
    public function update(Request $request, Teacher $teacher) { $teacher->update($this->validated($request, $teacher)); return redirect()->route('teachers.index')->with('success', 'Docente actualizado correctamente.'); }
    public function destroy(Teacher $teacher) { $teacher->delete(); return redirect()->route('teachers.index')->with('success', 'Docente eliminado correctamente.'); }

    private function validated(Request $request, ?Teacher $teacher = null): array
    {
        $request->merge([
            'employee_code' => strtoupper(trim((string) $request->input('employee_code', ''))),
        ]);

        return $request->validate([
            'employee_code' => ['required', 'string', 'max:30', Rule::unique('teachers', 'employee_code')->ignore($teacher?->id)],
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'specialty' => ['nullable', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:191', Rule::unique('teachers', 'email')->ignore($teacher?->id), Rule::unique('users', 'email')->ignore($teacher?->user_id)],
            'user_id' => ['nullable', 'integer', Rule::exists('users', 'id'), Rule::unique('teachers', 'user_id')->ignore($teacher?->id)],
        ]);
    }
}
