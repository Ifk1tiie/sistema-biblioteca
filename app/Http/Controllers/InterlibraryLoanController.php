<?php

namespace App\Http\Controllers;

use App\Models\ExternalLibrary;
use App\Models\InterlibraryLoan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class InterlibraryLoanController extends Controller
{
    public function index(Request $request)
    {
        $query = InterlibraryLoan::with(['user', 'externalLibrary'])->latest();

        $isAdmin = $request->user()->roles()
            ->whereRaw('LOWER(name) IN (?, ?)', ['admin', 'administrador'])
            ->exists();

        if (!$isAdmin) {
            $query->where('user_id', $request->user()->id);
        }

        $loans = $query->paginate(15);

        return view('interlibrary_loans.index', compact('loans', 'isAdmin'));
    }

    public function create()
    {
        $libraries = ExternalLibrary::where('active', true)
            ->orderBy('name')
            ->get();

        return view('interlibrary_loans.create', compact('libraries'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'external_library_id' => [
                'required',
                'exists:external_libraries,id',
            ],
            'book_title' => ['required', 'string', 'max:200'],
            'author' => ['nullable', 'string', 'max:150'],
            'isbn' => ['nullable', 'string', 'max:30'],
            'reason' => ['nullable', 'string', 'max:2000'],
        ]);

        $libraryIsActive = ExternalLibrary::whereKey($data['external_library_id'])
            ->where('active', true)
            ->exists();

        if (!$libraryIsActive) {
            return back()
                ->withErrors(['external_library_id' => 'La biblioteca seleccionada no está activa.'])
                ->withInput();
        }

        $data['user_id'] = $request->user()->id;
        $data['request_date'] = now()->toDateString();
        $data['status'] = 'pendiente';

        InterlibraryLoan::create($data);

        return redirect()
            ->route('interlibrary-loans.index')
            ->with('success', 'Solicitud de préstamo interbibliotecario enviada correctamente.');
    }

    public function update(Request $request, InterlibraryLoan $interlibraryLoan)
    {
        $data = $request->validate([
            'status' => [
                'required',
                Rule::in(['pendiente', 'aprobada', 'rechazada', 'recibida', 'devuelta']),
            ],
            'loan_date' => ['nullable', 'date'],
            'return_date' => ['nullable', 'date', 'after_or_equal:loan_date'],
            'admin_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $interlibraryLoan->update($data);

        return back()->with('success', 'Solicitud de préstamo actualizada correctamente.');
    }
}
