<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

// Modelo que representa la información académica y personal de los estudiantes.
class Student extends Model
{
    // Define los campos que pueden asignarse de manera masiva.
    protected $fillable = [
        'cip',
        'document_type',
        'document_number',
        'document_verified_at',
        'first_name',
        'middle_name',
        'last_name',
        'second_last_name',
        'birth_date',
        'career',
        'faculty_id',
        'career_id',
        'email',
        'user_id',
    ];

    // Establece la conversión de tipos para los atributos de fecha.
    protected function casts(): array
    {
        return [
            'birth_date' => 'date', // Convierte la fecha de nacimiento a un objeto de fecha.
            'document_verified_at' => 'datetime', // Convierte la fecha de verificación a fecha y hora.
        ];
    }

    // Devuelve los tipos de documentos de identidad permitidos en el sistema.
    public static function documentTypes(): array
    {
        return [
            'panamanian_id' => 'Cédula panameña',
            'cedula_e' => 'Cédula E',
            'foreign_id' => 'Documento de identidad extranjero',
            'passport' => 'Pasaporte',
            'residence_card' => 'Carné de residencia',
        ];
    }

    // Normaliza el número de documento eliminando espacios y convirtiendo las letras a mayúsculas.
    public static function normalizeDocumentNumber(string $value): string
    {
        return strtoupper(preg_replace('/\s+/', '', trim($value)) ?? '');
    }

    // Devuelve la regla de validación correspondiente al tipo de documento seleccionado.
    public static function documentNumberFormatRule(?string $type): string
    {
        return match ($type) {
            // Valida los formatos de cédula panameña y otros documentos especiales.
            'panamanian_id' => 'regex:/^(?:[0-9]{1,2}-[0-9]{1,4}-[0-9]{1,6}|(?:PE|N|PI|AV|NT|OP)-[A-Z0-9-]{4,25})$/',

            // Valida los números de cédula tipo E.
            'cedula_e' => 'regex:/^E-[A-Z0-9-]{4,25}$/',

            // Valida el formato de documentos de identidad extranjeros.
            'foreign_id' => 'regex:/^[A-Z0-9][A-Z0-9-]{4,29}$/',

            // Valida el formato de los números de pasaporte.
            'passport' => 'regex:/^[A-Z0-9][A-Z0-9-]{4,29}$/',

            // Valida el formato de los carnés de residencia.
            'residence_card' => 'regex:/^[A-Z0-9][A-Z0-9-]{4,29}$/',

            // Aplica una validación general si el tipo de documento no coincide con los anteriores.
            default => 'regex:/^.{1,40}$/',
        };
    }

    // Define la relación: cada estudiante pertenece a un usuario del sistema.
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Define la relación: cada estudiante pertenece a una facultad.
    public function faculty(): BelongsTo
    {
        return $this->belongsTo(Faculty::class);
    }

    // Define la relación: cada estudiante pertenece a un registro de carrera.
    public function careerRecord(): BelongsTo
    {
        return $this->belongsTo(Career::class, 'career_id');
    }

    // Define la relación: un estudiante puede tener varias reservas de libros.
    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    // Construye y devuelve el nombre completo del estudiante.
    public function getFullNameAttribute(): string
    {
        return trim(implode(' ', array_filter([
            $this->first_name,
            $this->middle_name,
            $this->last_name,
            $this->second_last_name,
        ])));
    }

    // Devuelve el nombre descriptivo del tipo de documento del estudiante.
    public function getDocumentTypeLabelAttribute(): string
    {
        // Si el tipo de documento no está registrado, devuelve la etiqueta general "Documento".
        return self::documentTypes()[$this->document_type] ?? 'Documento';
    }
}