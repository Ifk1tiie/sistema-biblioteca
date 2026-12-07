<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Modelo que representa las solicitudes de préstamos de libros entre bibliotecas.
class InterlibraryLoan extends Model
{
    // Define los campos que pueden asignarse de manera masiva.
    protected $fillable = [
        'user_id',
        'external_library_id',
        'book_title',
        'author',
        'isbn',
        'reason',
        'request_date',
        'loan_date',
        'return_date',
        'status',
        'admin_notes',
    ];

    // Establece la conversión de los atributos de fecha.
    protected function casts(): array
    {
        return [
            'request_date' => 'date', // Convierte la fecha de solicitud a un objeto de fecha.
            'loan_date' => 'date', // Convierte la fecha del préstamo a un objeto de fecha.
            'return_date' => 'date', // Convierte la fecha de devolución a un objeto de fecha.
        ];
    }

    // Define la relación: cada préstamo interbibliotecario pertenece a un usuario.
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Define la relación: cada préstamo interbibliotecario pertenece a una biblioteca externa.
    public function externalLibrary(): BelongsTo
    {
        return $this->belongsTo(ExternalLibrary::class);
    }
}