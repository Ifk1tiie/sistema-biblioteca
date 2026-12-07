<?php

namespace App\Policies;

use App\Models\Reservation;
use App\Models\User;

class ReservationPolicy
{
    public function viewAny(User $user): bool
    {
        return $this->create($user) || $this->manage($user);
    }

    public function view(User $user, Reservation $reservation): bool
    {
        return $this->manage($user) || ((int) $reservation->user_id === (int) $user->id && $this->create($user));
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('reservar_libros');
    }

    public function manage(User $user): bool
    {
        return $user->hasPermission('gestionar_reservas');
    }
}
