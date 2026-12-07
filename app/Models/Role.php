<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

// Modelo que representa los roles de usuario dentro del sistema.
class Role extends Model
{
    // Define los campos que pueden asignarse de manera masiva.
    protected $fillable = [
        'name',
        'description',
    ];

    // Define la relación: un rol puede tener varios permisos asociados.
    public function permissions(): BelongsToMany
    {
        return $this->belongsToMany(Permission::class);
    }
}