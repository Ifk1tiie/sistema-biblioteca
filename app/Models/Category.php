<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

// Modelo que representa las categorías utilizadas para clasificar los libros.
class Category extends Model
{
    // Define los campos que pueden asignarse de manera masiva.
    protected $fillable = [
        'name',
        'description',
    ];

    // Define la relación: una categoría puede contener varios libros.
    public function books(): HasMany
    {
        return $this->hasMany(Book::class);
    }
}