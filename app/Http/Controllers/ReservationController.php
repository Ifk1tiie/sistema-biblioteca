<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Reservation;
use App\Models\Student;
use App\Services\ReservationService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use RuntimeException;

class ReservationController extends Controller
{
    public function __construct(private ReservationService $reservationService)
    {
    }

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
        return view('reservations.create', [
            'students' => Student::orderBy('last_name')->get(),
            'books' => Book::where('available_copies', '>', 0)->orderBy('title')->get(),
        ]);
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
            $student = Student::findOrFail($data['student_id']);
            $this->reservationService->createForStudent($student, $data);
        } catch (RuntimeException $e) {
            return back()->withInput()->withErrors(['book_id' => $e->getMessage()]);
        }

        return redirect()->route('reservations.index')->with('success', 'Reserva registrada. Queda pendiente de aprobación.');
    }

    public function updateStatus(Request $request, Reservation $reservation)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(['aprobada', 'rechazada', 'activa', 'devuelta', 'cancelada'])],
        ]);

        try {
            $this->reservationService->updateStatus($reservation, $data['status']);
        } catch (RuntimeException $e) {
            return back()->withErrors(['status' => $e->getMessage()]);
        }

        return back()->with('success', 'Estado de la reserva actualizado.');
    }

    public function destroy(Reservation $reservation)
    {
        $this->reservationService->delete($reservation);

        return redirect()->route('reservations.index')->with('success', 'Reserva eliminada.');
    }
}
