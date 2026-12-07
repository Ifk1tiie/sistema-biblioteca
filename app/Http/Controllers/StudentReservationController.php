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
    // Inicializa el controlador e inyecta el servicio encargado de gestionar las reservas.
    public function __construct(private ReservationService $reservationService)
    {
    }

    // Muestra al estudiante sus solicitudes y reservas registradas.
    public function index(Request $request)
    {
        // Obtiene el registro del estudiante asociado a la cuenta que inició sesión.
        $student = $this->currentStudent($request);

        // Recupera las reservas del estudiante junto con la información de los libros.
        $reservations = Reservation::with('book')
            ->where('student_id', $student->id)
            ->latest()
            ->paginate(12);

        // Envía los datos del estudiante y sus reservas a la vista.
        return view('student_reservations.index', compact('student', 'reservations'));
    }

    // Muestra el formulario para que el estudiante pueda solicitar una reserva.
    public function create(Request $request)
    {
        // Obtiene el estudiante asociado a la cuenta autenticada.
        $student = $this->currentStudent($request);

        // Obtiene los libros que tienen copias disponibles, incluyendo su categoría.
        $books = Book::with('category')
            ->where('available_copies', '>', 0)
            ->orderBy('title')
            ->get();

        // Envía el estudiante y los libros disponibles a la vista.
        return view('student_reservations.create', compact('student', 'books'));
    }

    // Valida y registra una solicitud de reserva realizada por el estudiante.
    public function store(Request $request)
    {
        // Identifica al estudiante que inició sesión.
        $student = $this->currentStudent($request);

        // Comprueba que los datos de la solicitud cumplan con las reglas establecidas.
        $data = $request->validate([
            'book_id' => ['required', 'integer', 'exists:books,id'],
            'days_reserved' => ['required', 'integer', 'min:1', 'max:30'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        try {
            // Delega al servicio la creación de la reserva para el estudiante.
            $this->reservationService->createForStudent($student, $data);
        } catch (RuntimeException $e) {
            // Si ocurre un error, regresa al formulario conservando los datos y muestra el mensaje correspondiente.
            return back()->withInput()->withErrors(['book_id' => $e->getMessage()]);
        }

        // Redirige al listado de reservas e informa que la solicitud está pendiente de aprobación.
        return redirect()->route('student.reservations.index')
            ->with('success', 'Tu solicitud de reserva fue enviada y está pendiente de aprobación.');
    }

    // Obtiene el registro de estudiante vinculado a la cuenta autenticada.
    private function currentStudent(Request $request): Student
    {
        $student = $request->user()->student;

        // Impide continuar si la cuenta no tiene un registro de estudiante asociado.
        abort_unless($student, 403, 'Tu cuenta todavía no está vinculada a un registro de estudiante. Contacta al administrador.');

        // Devuelve el registro del estudiante correspondiente al usuario autenticado.
        return $student;
    }
}