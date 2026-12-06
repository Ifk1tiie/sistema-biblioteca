<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Reservation;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ReservationController extends Controller
{
    public function index(Request $request)
    {
        $reservations = Reservation::with(['student', 'book'])
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%'.$request->q.'%';
                $q->where(function ($search) use ($term) {
                    $search->whereHas('student', fn ($s) => $s->where('cip', 'like', $term)->orWhere('first_name', 'like', $term)->orWhere('last_name', 'like', $term))
                        ->orWhereHas('book', fn ($b) => $b->where('title', 'like', $term));
                });
            })->latest()->paginate(15)->withQueryString();
        return view('reservations.index', compact('reservations'));
    }

    public function create()
    {
        return view('reservations.create', ['students' => Student::orderBy('last_name')->get(), 'books' => Book::where('available_copies', '>', 0)->orderBy('title')->get()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'student_id' => ['required', 'exists:students,id'],
            'book_id' => ['required', 'exists:books,id'],
            'days_reserved' => ['required', 'integer', 'min:1', 'max:30'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        try {
            DB::transaction(function () use ($data) {
            $book = Book::whereKey($data['book_id'])->lockForUpdate()->firstOrFail();
            if ($book->available_copies < 1) {
                throw new \RuntimeException('El libro ya no tiene ejemplares disponibles.');
            }
            $start = today();
            Reservation::create([
                'student_id' => $data['student_id'],
                'book_id' => $book->id,
                'reservation_date' => $start,
                'days_reserved' => $data['days_reserved'],
                'return_date' => $start->copy()->addDays($data['days_reserved']),
                'status' => 'solicitada',
                'notes' => $data['notes'] ?? null,
            ]);
            $book->decrement('available_copies');
            });
        } catch (\\RuntimeException $e) {
            return back()->withInput()->withErrors(['book_id' => $e->getMessage()]);
        }

        return redirect()->route('reservations.index')->with('success', 'Reserva registrada. Queda pendiente de aprobación.');
    }

    public function updateStatus(Request $request, Reservation $reservation)
    {
        $data = $request->validate(['status' => ['required', Rule::in(['aprobada', 'rechazada', 'activa', 'devuelta', 'cancelada'])]]);
        try {
            DB::transaction(function () use ($reservation, $data) {
            $reservation = Reservation::whereKey($reservation->id)->lockForUpdate()->firstOrFail();
            $previous = $reservation->status;
            $next = $data['status'];
            if (in_array($previous, ['solicitada', 'aprobada', 'activa'], true) && in_array($next, ['rechazada', 'devuelta', 'cancelada'], true)) {
                $book = Book::whereKey($reservation->book_id)->lockForUpdate()->firstOrFail();
                $book->increment('available_copies');
            }
            if (in_array($previous, ['devuelta', 'cancelada', 'rechazada'], true) && in_array($next, ['aprobada', 'activa'], true)) {
                $book = Book::whereKey($reservation->book_id)->lockForUpdate()->firstOrFail();
                if ($book->available_copies < 1) throw new \RuntimeException('No hay ejemplares disponibles para reactivar esta reserva.');
                $book->decrement('available_copies');
            }
            $reservation->update(['status' => $next]);
            });
        } catch (\\RuntimeException $e) {
            return back()->withErrors(['status' => $e->getMessage()]);
        }
        return back()->with('success', 'Estado de la reserva actualizado.');
    }

    public function destroy(Reservation $reservation)
    {
        if (in_array($reservation->status, ['solicitada', 'aprobada', 'activa'], true)) {
            DB::transaction(function () use ($reservation) {
                $book = Book::whereKey($reservation->book_id)->lockForUpdate()->firstOrFail();
                $book->increment('available_copies');
                $reservation->delete();
            });
        } else {
            $reservation->delete();
        }
        return redirect()->route('reservations.index')->with('success', 'Reserva eliminada.');
    }
}
