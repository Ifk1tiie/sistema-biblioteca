<?php

namespace App\Http\Controllers;

use App\Http\Requests\InterlibraryLoanRequest;
use App\Models\InterlibraryLoan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class InterlibraryLoanController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->validate(['status' => ['nullable', Rule::in(array_keys(InterlibraryLoan::STATUSES))]])['status'] ?? null;

        return view('interlibrary.index', [
            'loans' => InterlibraryLoan::query()->when($status, fn ($query) => $query->where('status', $status))
                ->latest('requested_on')->orderByDesc('id')->paginate(15)->withQueryString(),
            'status' => $status,
        ]);
    }

    public function create(): View
    {
        return view('interlibrary.form', ['loan' => new InterlibraryLoan]);
    }

    public function store(InterlibraryLoanRequest $request): RedirectResponse
    {
        $loan = InterlibraryLoan::create($request->validated());

        return redirect()->route('interlibrary.show', $loan)->with('success', 'Solicitud registrada.');
    }

    public function show(InterlibraryLoan $interlibrary): View
    {
        return view('interlibrary.show', ['loan' => $interlibrary]);
    }

    public function edit(InterlibraryLoan $interlibrary): View
    {
        abort_unless($interlibrary->status === 'pending', 403);

        return view('interlibrary.form', ['loan' => $interlibrary]);
    }

    public function update(InterlibraryLoanRequest $request, InterlibraryLoan $interlibrary): RedirectResponse
    {
        $pending = InterlibraryLoan::whereKey($interlibrary->id)->where('status', 'pending');

        if ($pending->update($request->validated()) !== 1 && ! $pending->exists()) {
            throw ValidationException::withMessages(['status' => 'Solo se pueden editar solicitudes pendientes.']);
        }

        return redirect()->route('interlibrary.show', $interlibrary)->with('success', 'Solicitud actualizada.');
    }

    public function transition(Request $request, InterlibraryLoan $interlibrary): RedirectResponse
    {
        $transitions = [
            'loaned' => ['pending', 'loaned_on'],
            'returned' => ['loaned', 'returned_on'],
            'cancelled' => ['pending', 'cancelled_on'],
        ];
        $status = $request->validate(['status' => ['required', Rule::in(array_keys($transitions))]])['status'];
        [$previous, $dateColumn] = $transitions[$status];

        $changed = InterlibraryLoan::whereKey($interlibrary->id)->where('status', $previous)->update([
            'status' => $status,
            $dateColumn => today('America/Panama')->toDateString(),
        ]);

        if ($changed !== 1) {
            throw ValidationException::withMessages(['status' => 'El estado actual no permite esta operación.']);
        }

        return redirect()->route('interlibrary.show', $interlibrary)->with('success', 'Estado actualizado.');
    }
}
