<?php

namespace App\\Models;

use Illuminate\\Database\\Eloquent\\Model;
use Illuminate\\Database\\Eloquent\\Relations\\BelongsTo;

class Reservation extends Model
{
    protected $fillable = ['student_id', 'book_id', 'reservation_date', 'days_reserved', 'return_date', 'status', 'notes'];

    protected function casts(): array
    {
        return ['reservation_date' => 'date', 'return_date' => 'date'];
    }

    public function student(): BelongsTo { return $this->belongsTo(Student::class); }
    public function book(): BelongsTo { return $this->belongsTo(Book::class); }
}
