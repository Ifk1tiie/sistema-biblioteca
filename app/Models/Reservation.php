<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Modelo que representa las reservas de libros realizadas por los estudiantes.
class Reservation extends Model
{
    // Define los campos que pueden asignarse de manera masiva.
    protected $fillable = ['student_id', 'book_id', 'reservation_date', 'days_reserved', 'return_date', 'status', 'notes'];

    // Establece la conversión de los atributos de fecha.
    protected function casts(): array
    {
        return ['reservation_date' => 'date', 'return_date' => 'date'];
    }

    // Define la relación: cada reserva pertenece a un estudiante.
    public function student(): BelongsTo { return $this->belongsTo(Student::class); }

    // Define la relación: cada reserva corresponde a un libro.
    public function book(): BelongsTo { return $this->belongsTo(Book::class); }
}