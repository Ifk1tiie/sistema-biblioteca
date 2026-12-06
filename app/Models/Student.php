<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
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

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'document_verified_at' => 'datetime',
        ];
    }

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

    public static function normalizeDocumentNumber(string $value): string
    {
        return strtoupper(preg_replace('/\s+/', '', trim($value)) ?? '');
    }

    public static function documentNumberFormatRule(?string $type): string
    {
        return match ($type) {
            'panamanian_id' => 'regex:/^(?:[0-9]{1,2}-[0-9]{1,4}-[0-9]{1,6}|(?:PE|N|PI|AV|NT|OP)-[A-Z0-9-]{4,25})$/',
            'cedula_e' => 'regex:/^E-[A-Z0-9-]{4,25}$/',
            'foreign_id' => 'regex:/^[A-Z0-9][A-Z0-9-]{4,29}$/',
            'passport' => 'regex:/^[A-Z0-9][A-Z0-9-]{4,29}$/',
            'residence_card' => 'regex:/^[A-Z0-9][A-Z0-9-]{4,29}$/',
            default => 'regex:/^.{1,40}$/',
        };
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function faculty(): BelongsTo
    {
        return $this->belongsTo(Faculty::class);
    }

    public function careerRecord(): BelongsTo
    {
        return $this->belongsTo(Career::class, 'career_id');
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    public function getFullNameAttribute(): string
    {
        return trim(implode(' ', array_filter([
            $this->first_name,
            $this->middle_name,
            $this->last_name,
            $this->second_last_name,
        ])));
    }

    public function getDocumentTypeLabelAttribute(): string
    {
        return self::documentTypes()[$this->document_type] ?? 'Documento';
    }
}
