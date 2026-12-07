<?php

namespace App\Http\Requests;

use App\Models\InterlibraryLoan;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class InterlibraryLoanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->hasPermission('gestionar_interbibliotecarios');
    }

    public function rules(): array
    {
        return [
            'book_title' => ['required', 'string', 'max:191'],
            'book_author' => ['nullable', 'string', 'max:191'],
            'institution' => ['required', 'string', 'max:191'],
            'requester_name' => ['required', 'string', 'max:191'],
            'requester_email' => ['nullable', 'email', 'max:191'],
            'direction' => ['required', Rule::in(array_keys(InterlibraryLoan::DIRECTIONS))],
            'requested_on' => ['required', 'date_format:Y-m-d', 'before_or_equal:'.today('America/Panama')->toDateString()],
            'due_on' => ['required', 'date_format:Y-m-d', 'after_or_equal:requested_on'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'El campo :attribute es obligatorio.',
            'string' => 'El campo :attribute debe ser texto.',
            'max.string' => 'El campo :attribute admite hasta :max caracteres.',
            'requester_email.email' => 'Indica un correo válido.',
            'direction.in' => 'Selecciona un sentido de préstamo válido.',
            'date_format' => 'Indica una fecha válida para :attribute.',
            'requested_on.before_or_equal' => 'La fecha de solicitud no puede ser futura.',
            'due_on.after_or_equal' => 'La devolución prevista debe ser igual o posterior a la solicitud.',
        ];
    }

    public function attributes(): array
    {
        return [
            'book_title' => 'título del libro',
            'book_author' => 'autor',
            'institution' => 'institución',
            'requester_name' => 'solicitante',
            'requester_email' => 'correo',
            'direction' => 'sentido del préstamo',
            'requested_on' => 'fecha de solicitud',
            'due_on' => 'devolución prevista',
        ];
    }
}
