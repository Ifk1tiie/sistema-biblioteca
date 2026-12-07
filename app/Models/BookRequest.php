<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Modelo que representa las solicitudes de libros realizadas por los usuarios.
class BookRequest extends Model
{
    // Define los campos que pueden asignarse de manera masiva.
    protected $fillable = ['user_id', 'title', 'author', 'subject', 'reason', 'status', 'admin_notes'];

    // Define la relación: cada solicitud de libro pertenece a un usuario.
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}