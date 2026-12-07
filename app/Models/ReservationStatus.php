<?php

namespace App\Models;

enum ReservationStatus: string
{
    case Active = 'active';
    case Loaned = 'loaned';
    case Returned = 'returned';
    case Cancelled = 'cancelled';
    case Expired = 'expired';

    public function label(): string
    {
        return match ($this) {
            self::Active => 'Reserva activa',
            self::Loaned => 'En préstamo',
            self::Returned => 'Devuelto',
            self::Cancelled => 'Cancelado',
            self::Expired => 'Reserva vencida',
        };
    }
}
