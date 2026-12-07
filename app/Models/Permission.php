<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

// Modelo que representa los permisos disponibles dentro del sistema.
class Permission extends Model
{
    // Define los campos que pueden asignarse de manera masiva.
    protected $fillable = [
        'name',
        'description',
    ];

    // Define la relación: un permiso puede estar asociado a varios roles.
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class);
    }
}