<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

// Modelo que representa a los usuarios registrados y autenticados en el sistema.
#[Fillable(['name', 'email', 'password'])] // Define los campos que pueden asignarse de manera masiva.
#[Hidden(['password', 'remember_token'])] // Oculta los datos sensibles al convertir el modelo en un arreglo o JSON.
class User extends Authenticatable
{
    // Habilita la creación de usuarios mediante factories y el envío de notificaciones.
    use HasFactory, Notifiable;

    // Define las conversiones de tipo para los atributos del usuario.
    protected function casts(): array
    {
        return ['email_verified_at' => 'datetime', 'password' => 'hashed'];
    }

    // Define la relación: un usuario puede tener varios roles asignados.
    public function roles(): BelongsToMany { return $this->belongsToMany(Role::class); }

    // Define la relación: un usuario puede tener un perfil de estudiante.
    public function student() { return $this->hasOne(Student::class); }

    // Define la relación: un usuario puede tener un perfil de docente.
    public function teacher() { return $this->hasOne(Teacher::class); }

    // Define la relación: un usuario puede realizar varias solicitudes de libros.
    public function bookRequests(): HasMany { return $this->hasMany(BookRequest::class); }
}