<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

// Modelo que representa las facultades de la institución.
class Faculty extends Model
{
    // Define los campos que pueden asignarse de manera masiva.
    protected $fillable = ['name'];

    // Define la relación: una facultad puede tener varias carreras.
    // Ordena las carreras alfabéticamente por su nombre.
    public function careers(): HasMany
    {
        return $this->hasMany(Career::class)->orderBy('name');
    }
}