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
    // Inicializa el controlador e inyecta el servicio encargado de gestionar las reservas.
    public function __construct(private ReservationService $reservationService)
    {
    }

    // Muestra el listado de reservas y permite filtrarlas por estado o por término de búsqueda.
    public function index(Request $request)
    {
        // Obtiene las reservas junto con la información relacionada del estudiante y del libro.
        $reservations = Reservation::with(['student', 'book'])
            // Filtra por estado únicamente cuando se proporciona este parámetro.
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            // Busca coincidencias en los datos del estudiante o en el título del libro.
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%'.$request->q.'%';
                $q->where(function ($search) use ($term) {
                    $search->whereHas('student', fn ($s) => $s->where('cip', 'like', $term)->orWhere('first_name', 'like', $term)->orWhere('last_name', 'like', $term))
                        ->orWhereHas('book', fn ($b) => $b->where('title', 'like', $term));
                });
            })->latest()->paginate(15)->withQueryString();

        // Envía las reservas a la vista, conservando los filtros aplicados en la paginación.
        return view('reservations.index', compact('reservations'));
    }

    // Muestra el formulario para registrar una nueva reserva.
    public function create()
    {
        return view('reservations.create', [
            // Obtiene los estudiantes ordenados alfabéticamente por apellido.
            'students' => Student::orderBy('last_name')->get(),
            // Obtiene únicamente los libros que tienen copias disponibles.
            'books' => Book::where('available_copies', '>', 0)->orderBy('title')->get(),
        ]);
    }

    // Valida y registra una nueva reserva mediante el servicio correspondiente.
    public function store(Request $request)
    {
        // Comprueba que los datos recibidos cumplan con las reglas establecidas.
        $data = $request->validate([
            'student_id' => ['required', 'exists:students,id'],
            'book_id' => ['required', 'exists:books,id'],
            'days_reserved' => ['required', 'integer', 'min:1', 'max:30'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        try {
            // Busca al estudiante y solicita al servicio crear la reserva.
            $student = Student::findOrFail($data['student_id']);
            $this->reservationService->createForStudent($student, $data);
        } catch (RuntimeException $e) {
            // Si ocurre un error durante el registro, regresa al formulario conservando los datos ingresados.
            return back()->withInput()->withErrors(['book_id' => $e->getMessage()]);
        }

        // Redirige al listado e informa que la reserva quedó pendiente de aprobación.
        return redirect()->route('reservations.index')->with('success', 'Reserva registrada. Queda pendiente de aprobación.');
    }

    // Valida y actualiza el estado de una reserva existente.
    public function updateStatus(Request $request, Reservation $reservation)
    {
        // Permite únicamente los estados definidos para las reservas.
        $data = $request->validate([
            'status' => ['required', Rule::in(['aprobada', 'rechazada', 'activa', 'devuelta', 'cancelada'])],
        ]);

        try {
            // Delega al servicio la actualización del estado de la reserva.
            $this->reservationService->updateStatus($reservation, $data['status']);
        } catch (RuntimeException $e) {
            // Si la actualización no puede realizarse, devuelve el mensaje de error.
            return back()->withErrors(['status' => $e->getMessage()]);
        }

        // Regresa a la página anterior mostrando un mensaje de confirmación.
        return back()->with('success', 'Estado de la reserva actualizado.');
    }

    // Elimina una reserva utilizando el servicio de gestión de reservas.
    public function destroy(Reservation $reservation)
    {
        $this->reservationService->delete($reservation);

        // Redirige al listado de reservas e informa que fue eliminada.
        return redirect()->route('reservations.index')->with('success', 'Reserva eliminada.');
    }
}