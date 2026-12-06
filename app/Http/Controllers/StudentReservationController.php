<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Reservation;
use App\Models\Student;
use App\Services\ReservationService;
use Illuminate\Http\Request;
use RuntimeException;

class StudentReservationController extends Controller
{
    public function __construct(private ReservationService $reservationService)
    {
    }

    public function index(Request $request)
    {
        $student = $this->currentStudent($request);
        $reservations = Reservation::with('book')
            ->where('student_id', $student->id)
            ->latest()
            ->paginate(12);

        return view('student_reservations.index', compact('student', 'reservations'));
    }

    public function create(Request $request)
    {
        $student = $this->currentStudent($request);
        $books = Book::with('category')
            ->where('available_copies', '>', 0)
            ->orderBy('title')
            ->get();

        return view('student_reservations.create', compact('student', 'books'));
    }

    public function store(Request $request)
    {
        $student = $this->currentStudent($request);

        $data = $request->validate([
            'book_id' => ['required', 'integer', 'exists:books,id'],
            'days_reserved' => ['required', 'integer', 'min:1', 'max:30'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        try {
            $this->reservationService->createForStudent($student, $data);
        } catch (RuntimeException $e) {
            return back()->withInput()->withErrors(['book_id' => $e->getMessage()]);
        }

        return redirect()->route('student.reservations.index')
            ->with('success', 'Tu solicitud de reserva fue enviada y está pendiente de aprobación.');
    }

    private function currentStudent(Request $request): Student
    {
        $student = $request->user()->student;

        abort_unless($student, 403, 'Tu cuenta todavía no está vinculada a un registro de estudiante. Contacta al administrador.');

        return $student;
    }
}
