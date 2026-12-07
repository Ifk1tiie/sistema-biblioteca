<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['book_title', 'book_author', 'institution', 'requester_name', 'requester_email', 'direction', 'requested_on', 'due_on'])]
class InterlibraryLoan extends Model
{
    public const DIRECTIONS = ['incoming' => 'Recibido de otra institución', 'outgoing' => 'Enviado a otra institución'];

    public const STATUSES = ['pending' => 'Pendiente', 'loaned' => 'En préstamo', 'returned' => 'Devuelto', 'cancelled' => 'Cancelado'];

    protected $attributes = ['status' => 'pending'];

    protected function casts(): array
    {
        return [
            'requested_on' => 'date',
            'due_on' => 'date',
            'loaned_on' => 'date',
            'returned_on' => 'date',
            'cancelled_on' => 'date',
        ];
    }
}
