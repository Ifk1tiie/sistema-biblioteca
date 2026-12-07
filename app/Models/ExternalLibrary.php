<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

// Modelo que representa las bibliotecas externas con las que se pueden gestionar préstamos interbibliotecarios.
class ExternalLibrary extends Model
{
    // Define los campos que pueden asignarse de manera masiva.
    protected $fillable = [
        'name',
        'institution',
        'contact_person',
        'email',
        'phone',
        'address',
        'notes',
        'active',
    ];

    // Establece la conversión de tipos de los atributos del modelo.
    protected function casts(): array
    {
        return [
            'active' => 'boolean', // Convierte el estado de la biblioteca a un valor booleano.
        ];
    }

    // Define la relación: una biblioteca externa puede tener varios préstamos interbibliotecarios.
    public function interlibraryLoans(): HasMany
    {
        return $this->hasMany(InterlibraryLoan::class);
    }
}