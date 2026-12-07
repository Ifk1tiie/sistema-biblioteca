<?php

namespace App\Http\Requests;

use App\Models\Reservation;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreReservationRequest extends FormRequest
{
    public const MAX_DAYS = 30;

    public function authorize(): bool
    {
        return $this->user()->can('create', Reservation::class);
    }

    public function rules(): array
    {
        return [
            'book_id' => ['required', 'integer', Rule::exists('books', 'id')->whereNull('deleted_at')],
            'duration_days' => ['required', 'integer', 'between:1,'.self::MAX_DAYS],
        ];
    }

    public function messages(): array
    {
        return [
            'book_id.required' => 'Selecciona un libro.',
            'book_id.integer' => 'Selecciona un libro válido.',
            'book_id.exists' => 'El libro seleccionado ya no está en el catálogo.',
            'duration_days.required' => 'Indica la cantidad de días.',
            'duration_days.integer' => 'La cantidad de días debe ser un número entero.',
            'duration_days.between' => 'La duración debe ser de 1 a :max días.',
        ];
    }
}
