<?php

namespace App\Services;

use App\Models\Book;
use App\Models\Reservation;
use App\Models\Student;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class ReservationService
{
    public function createForStudent(Student $student, array $data): Reservation
    {
        return DB::transaction(function () use ($student, $data) {
            $book = Book::whereKey($data['book_id'])->lockForUpdate()->firstOrFail();

            if ($book->available_copies < 1) {
                throw new RuntimeException('El libro ya no tiene ejemplares disponibles.');
            }

            $start = today();
            $daysReserved = (int) $data['days_reserved'];

            $reservation = Reservation::create([
                'student_id' => $student->id,
                'book_id' => $book->id,
                'reservation_date' => $start,
                'days_reserved' => $daysReserved,
                'return_date' => $start->copy()->addDays($daysReserved),
                'status' => 'solicitada',
                'notes' => $data['notes'] ?? null,
            ]);

            $book->decrement('available_copies');

            return $reservation;
        });
    }

    public function updateStatus(Reservation $reservation, string $next): void
    {
        DB::transaction(function () use ($reservation, $next) {
            $reservation = Reservation::whereKey($reservation->id)->lockForUpdate()->firstOrFail();
            $previous = $reservation->status;

            if (in_array($previous, ['solicitada', 'aprobada', 'activa'], true)
                && in_array($next, ['rechazada', 'devuelta', 'cancelada'], true)) {
                $book = Book::whereKey($reservation->book_id)->lockForUpdate()->firstOrFail();
                $book->increment('available_copies');
            }

            if (in_array($previous, ['devuelta', 'cancelada', 'rechazada'], true)
                && in_array($next, ['aprobada', 'activa'], true)) {
                $book = Book::whereKey($reservation->book_id)->lockForUpdate()->firstOrFail();

                if ($book->available_copies < 1) {
                    throw new RuntimeException('No hay ejemplares disponibles para reactivar esta reserva.');
                }

                $book->decrement('available_copies');
            }

            $reservation->update(['status' => $next]);
        });
    }

    public function delete(Reservation $reservation): void
    {
        DB::transaction(function () use ($reservation) {
            $reservation = Reservation::whereKey($reservation->id)->lockForUpdate()->firstOrFail();

            if (in_array($reservation->status, ['solicitada', 'aprobada', 'activa'], true)) {
                $book = Book::whereKey($reservation->book_id)->lockForUpdate()->firstOrFail();
                $book->increment('available_copies');
            }

            $reservation->delete();
        });
    }
}
