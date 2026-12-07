<?php

namespace App\Services;

use App\Models\Book;
use App\Models\Reservation;
use App\Models\Student;
use Illuminate\Support\Facades\DB;
use RuntimeException;

// Servicio encargado de gestionar la creación, actualización y eliminación de reservas de libros.
class ReservationService
{
    // Crea una reserva para un estudiante y actualiza la disponibilidad del libro.
    public function createForStudent(Student $student, array $data): Reservation
    {
        // Ejecuta las operaciones dentro de una transacción para mantener la integridad de los datos.
        return DB::transaction(function () use ($student, $data) {

            // Busca el libro seleccionado y bloquea su registro para evitar modificaciones simultáneas.
            $book = Book::whereKey($data['book_id'])->lockForUpdate()->firstOrFail();

            // Comprueba que el libro tenga al menos un ejemplar disponible.
            if ($book->available_copies < 1) {
                throw new RuntimeException('El libro ya no tiene ejemplares disponibles.');
            }

            // Obtiene la fecha actual como fecha de inicio de la reserva.
            $start = today();

            // Convierte la cantidad de días reservados a un número entero.
            $daysReserved = (int) $data['days_reserved'];

            // Crea el registro de la reserva con los datos del estudiante y del libro.
            $reservation = Reservation::create([
                'student_id' => $student->id,
                'book_id' => $book->id,
                'reservation_date' => $start,
                'days_reserved' => $daysReserved,
                'return_date' => $start->copy()->addDays($daysReserved),
                'status' => 'solicitada',
                'notes' => $data['notes'] ?? null,
            ]);

            // Disminuye en uno la cantidad de ejemplares disponibles del libro.
            $book->decrement('available_copies');

            // Devuelve la reserva creada.
            return $reservation;
        });
    }

    // Actualiza el estado de una reserva y ajusta la disponibilidad del libro cuando corresponde.
    public function updateStatus(Reservation $reservation, string $next): void
    {
        // Ejecuta los cambios dentro de una transacción para evitar inconsistencias.
        DB::transaction(function () use ($reservation, $next) {

            // Recupera la reserva y bloquea su registro durante la operación.
            $reservation = Reservation::whereKey($reservation->id)->lockForUpdate()->firstOrFail();

            // Guarda el estado actual de la reserva antes de modificarlo.
            $previous = $reservation->status;

            // Comprueba si la reserva pasa de un estado activo a uno que libera el ejemplar.
            if (in_array($previous, ['solicitada', 'aprobada', 'activa'], true)
                && in_array($next, ['rechazada', 'devuelta', 'cancelada'], true)) {

                // Busca y bloquea el libro relacionado con la reserva.
                $book = Book::whereKey($reservation->book_id)->lockForUpdate()->firstOrFail();

                // Aumenta en uno la cantidad de ejemplares disponibles.
                $book->increment('available_copies');
            }

            // Comprueba si la reserva pasa de un estado finalizado a uno que vuelve a ocupar un ejemplar.
            if (in_array($previous, ['devuelta', 'cancelada', 'rechazada'], true)
                && in_array($next, ['aprobada', 'activa'], true)) {

                // Busca y bloquea el libro relacionado con la reserva.
                $book = Book::whereKey($reservation->book_id)->lockForUpdate()->firstOrFail();

                // Verifica que exista un ejemplar disponible para reactivar la reserva.
                if ($book->available_copies < 1) {
                    throw new RuntimeException('No hay ejemplares disponibles para reactivar esta reserva.');
                }

                // Disminuye en uno la cantidad de ejemplares disponibles.
                $book->decrement('available_copies');
            }

            // Guarda el nuevo estado de la reserva en la base de datos.
            $reservation->update(['status' => $next]);
        });
    }

    // Elimina una reserva y devuelve el ejemplar al inventario cuando corresponde.
    public function delete(Reservation $reservation): void
    {
        // Ejecuta la eliminación y los ajustes de disponibilidad dentro de una transacción.
        DB::transaction(function () use ($reservation) {

            // Recupera la reserva y bloquea su registro para evitar modificaciones simultáneas.
            $reservation = Reservation::whereKey($reservation->id)->lockForUpdate()->firstOrFail();

            // Comprueba si la reserva se encuentra en un estado que ocupa un ejemplar.
            if (in_array($reservation->status, ['solicitada', 'aprobada', 'activa'], true)) {

                // Busca y bloquea el libro asociado a la reserva.
                $book = Book::whereKey($reservation->book_id)->lockForUpdate()->firstOrFail();

                // Devuelve el ejemplar al inventario aumentando la disponibilidad en uno.
                $book->increment('available_copies');
            }

            // Elimina el registro de la reserva.
            $reservation->delete();
        });
    }
}