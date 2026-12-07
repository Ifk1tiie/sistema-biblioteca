<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfessorRequest;
use App\Models\Professor;
use App\Services\AcademicProfileService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProfessorController extends Controller
{
    public function __construct(private AcademicProfileService $profiles) {}

    public function index(): View
    {
        return view('professors.index', [
            'professors' => Professor::with('user')->orderBy('first_surname')->orderBy('first_name')->orderBy('id')->paginate(15),
        ]);
    }

    public function create(): View
    {
        return $this->form(new Professor);
    }

    public function store(ProfessorRequest $request): RedirectResponse
    {
        return $this->save($request, new Professor);
    }

    public function show(Professor $professor): View
    {
        return view('professors.show', ['professor' => $professor->load('user')]);
    }

    public function edit(Professor $professor): View
    {
        return $this->form($professor);
    }

    public function update(ProfessorRequest $request, Professor $professor): RedirectResponse
    {
        return $this->save($request, $professor);
    }

    public function destroy(Professor $professor): RedirectResponse
    {
        try {
            $this->profiles->delete($professor, 'Profesor');
        } catch (QueryException $exception) {
            report($exception);

            return back()->with('error', 'No se pudo eliminar la ficha. Comprueba si tiene registros relacionados.');
        }

        return redirect()->route('professors.index')->with('success', 'Ficha eliminada. La cuenta de usuario se conserva.');
    }

    private function form(Professor $professor): View
    {
        $accounts = $this->profiles->availableAccounts('professor', $professor->user_id);

        return view('professors.form', compact('professor', 'accounts'));
    }

    private function save(ProfessorRequest $request, Professor $professor): RedirectResponse
    {
        $editing = $professor->exists;

        try {
            $this->profiles->save($professor, $request->validated(), 'Profesor');
        } catch (ModelNotFoundException|QueryException $exception) {
            report($exception);

            return back()->withInput()->with('error', 'No se pudo guardar la ficha. Verifica que el CIP y la cuenta sigan disponibles.');
        }

        return redirect()->route('professors.index')->with('success', $editing ? 'Ficha actualizada.' : 'Profesor registrado.');
    }
}
