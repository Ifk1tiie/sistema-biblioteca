<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['book_id', 'user_id', 'borrower_type', 'status', 'duration_days', 'reserved_at', 'pickup_expires_at', 'due_at'])]
class Reservation extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'status' => ReservationStatus::class,
            'duration_days' => 'integer',
            'reserved_at' => 'immutable_datetime',
            'pickup_expires_at' => 'immutable_datetime',
            'due_at' => 'immutable_datetime',
            'loaned_at' => 'immutable_datetime',
            'returned_at' => 'immutable_datetime',
            'cancelled_at' => 'immutable_datetime',
            'expired_at' => 'immutable_datetime',
        ];
    }

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class)->withTrashed();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function signature(): HasOne
    {
        return $this->hasOne(LoanSignature::class);
    }
}
