<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Modelo que representa la información de los docentes registrados en el sistema.
class Teacher extends Model
{
    // Define los campos que pueden asignarse de manera masiva.
    protected $fillable = ['employee_code', 'first_name', 'last_name', 'specialty', 'email', 'user_id'];

    // Define la relación: cada docente pertenece a un usuario del sistema.
    public function user(): BelongsTo { return $this->belongsTo(User::class); }

    // Construye y devuelve el nombre completo del docente.
    public function getFullNameAttribute(): string { return trim($this->first_name.' '.$this->last_name); }
}