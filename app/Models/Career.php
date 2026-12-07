<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

// Modelo que representa las carreras académicas de la institución.
class Career extends Model
{
    // Define los campos que pueden asignarse de manera masiva.
    protected $fillable = ['faculty_id', 'name'];

    // Define la relación: cada carrera pertenece a una facultad.
    public function faculty(): BelongsTo
    {
        return $this->belongsTo(Faculty::class);
    }

    // Define la relación: una carrera puede tener varios estudiantes.
    public function students(): HasMany
    {
        return $this->hasMany(Student::class);
    }
}