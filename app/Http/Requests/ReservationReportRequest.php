<?php

namespace App\Http\Requests;

use App\Models\ReservationStatus;
use Illuminate\Validation\Rule;

class ReservationReportRequest extends LoanPeriodRequest
{
    public const BORROWER_TYPES = [
        'estudiante' => 'Estudiante',
        'profesor' => 'Docente',
        'administrativo' => 'Administrativo',
        'usuario' => 'Otro usuario',
    ];

    public function rules(): array
    {
        return parent::rules() + [
            'book_id' => ['nullable', 'integer', 'exists:books,id'],
            'duration_days' => ['nullable', 'integer', 'min:1', 'max:65535'],
            'user_id' => ['nullable', 'integer', 'exists:users,id'],
            'borrower_type' => ['nullable', Rule::in(array_keys(self::BORROWER_TYPES))],
            'status' => ['nullable', Rule::enum(ReservationStatus::class)],
        ];
    }

    public function messages(): array
    {
        return parent::messages() + [
            'book_id.exists' => 'Selecciona un libro del catálogo.',
            'user_id.exists' => 'Selecciona una cuenta válida.',
            'duration_days.integer' => 'Indica la cantidad exacta de días como un número entero.',
            'duration_days.min' => 'La cantidad de días debe ser positiva.',
            'duration_days.max' => 'La cantidad de días indicada está fuera del rango admitido.',
            'borrower_type.in' => 'Selecciona un tipo de usuario válido.',
            'status.enum' => 'Selecciona un estado válido.',
        ];
    }
}
