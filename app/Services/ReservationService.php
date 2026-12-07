<?php

namespace App\Services;

use App\Models\Book;
use App\Models\Reservation;
use App\Models\ReservationStatus;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Validation\ValidationException;
use Throwable;

class ReservationService
{
    public const PICKUP_HOURS = 48;

    public function __construct(private ApplicationDatabase $database, private LoanSignatureService $signatures) {}

    public function reserve(User $user, int $bookId, int $days): Reservation
    {
        $this->expireDue($bookId);
        $roleNames = $user->roles()->pluck('name');
        $borrowerType = match (true) {
            $user->professor()->exists(), $roleNames->contains('Profesor') => 'profesor',
            $user->student()->exists(), $roleNames->contains('Estudiante') => 'estudiante',
            $user->hasPermission('gestionar_reservas') => 'administrativo',
            default => 'usuario',
        };

        try {
            return $this->database->transaction(function () use ($user, $bookId, $days, $borrowerType): Reservation {
                $reservedAt = now()->toImmutable();
                $allocated = Book::whereKey($bookId)->where('available_copies', '>', 0)->decrement('available_copies');

                if ($allocated !== 1) {
                    throw ValidationException::withMessages(['book_id' => 'No quedan ejemplares disponibles para reservar.']);
                }

                return Reservation::create([
                    'book_id' => $bookId,
                    'user_id' => $user->id,
                    'borrower_type' => $borrowerType,
                    'status' => ReservationStatus::Active,
                    'duration_days' => $days,
                    'reserved_at' => $reservedAt,
                    'pickup_expires_at' => $reservedAt->addHours(self::PICKUP_HOURS),
                    'due_at' => $reservedAt->addDays($days),
                ]);
            }, 5);
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['book_id' => 'Ya tienes una reserva activa o un préstamo de este libro.']);
        }
    }

    public function lend(Reservation $reservation): void
    {
        $now = now()->toImmutable();

        $this->database->transaction(function () use ($reservation, $now): void {
            $changed = $this->pendingPickup($reservation)
                ->where('pickup_expires_at', '>', $now)
                ->update([
                    'status' => ReservationStatus::Loaned->value,
                    'loaned_at' => $now,
                    'due_at' => $now->addDays($reservation->duration_days),
                ]);

            if ($changed !== 1) {
                throw ValidationException::withMessages(['status' => 'Solo se pueden entregar reservas activas dentro del plazo de retiro.']);
            }

            try {
                $this->signatures->sign($reservation->refresh());
            } catch (Throwable $exception) {
                report($exception);

                throw ValidationException::withMessages(['status' => 'No se registró la entrega porque no se pudo firmar el préstamo.']);
            }
        }, 5);
    }

    public function cancel(Reservation $reservation): void
    {
        $now = now();
        $query = $this->pendingPickup($reservation)->where('pickup_expires_at', '>', $now);

        if (! $this->close($reservation, $query, ReservationStatus::Cancelled, 'cancelled_at')) {
            throw ValidationException::withMessages(['status' => 'Solo se pueden cancelar reservas activas dentro del plazo de retiro.']);
        }
    }

    public function returnBook(Reservation $reservation): void
    {
        $query = Reservation::whereKey($reservation->id)->where('status', ReservationStatus::Loaned->value);

        if (! $this->close($reservation, $query, ReservationStatus::Returned, 'returned_at')) {
            throw ValidationException::withMessages(['status' => 'Solo se pueden devolver ejemplares que estén en préstamo.']);
        }
    }

    public function expireDue(?int $bookId = null): int
    {
        $cutoff = now();
        $expired = 0;

        Reservation::where('status', ReservationStatus::Active->value)
            ->where('pickup_expires_at', '<=', $cutoff)
            ->when($bookId !== null, fn (Builder $query) => $query->where('book_id', $bookId))
            ->select(['id', 'book_id'])
            ->chunkById(100, function ($reservations) use ($cutoff, &$expired): void {
                foreach ($reservations as $reservation) {
                    $query = $this->pendingPickup($reservation)->where('pickup_expires_at', '<=', $cutoff);

                    if ($this->close($reservation, $query, ReservationStatus::Expired, 'expired_at')) {
                        $expired++;
                    }
                }
            });

        return $expired;
    }

    private function pendingPickup(Reservation $reservation): Builder
    {
        return Reservation::whereKey($reservation->id)->where('status', ReservationStatus::Active->value);
    }

    private function close(Reservation $reservation, Builder $query, ReservationStatus $status, string $dateColumn): bool
    {
        return $this->database->transaction(function () use ($reservation, $query, $status, $dateColumn): bool {
            if ($query->update(['status' => $status->value, $dateColumn => now()]) !== 1) {
                return false;
            }

            $restored = Book::withTrashed()->whereKey($reservation->book_id)
                ->whereColumn('available_copies', '<', 'total_copies')
                ->increment('available_copies');

            if ($restored !== 1) {
                throw ValidationException::withMessages(['status' => 'No se pudo liberar el ejemplar. Revisa las existencias del libro.']);
            }

            return true;
        }, 5);
    }
}
