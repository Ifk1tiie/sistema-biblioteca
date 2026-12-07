<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBookSubmissionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->hasPermission('solicitar_libros');
    }

    public function rules(): array
    {
        return [
            'book_id' => ['nullable', 'integer', Rule::exists('books', 'id')->whereNull('deleted_at')],
            'title' => ['required_without:book_id', 'nullable', 'string', 'max:191'],
            'author' => ['required_without:book_id', 'nullable', 'string', 'max:191'],
            'reason' => ['required', 'string', 'max:1500'],
        ];
    }

    public function messages(): array
    {
        return [
            'book_id.exists' => 'El libro seleccionado ya no está en el catálogo.',
            'required_without' => 'Indica el :attribute o selecciona un libro del catálogo.',
            'required' => 'El campo :attribute es obligatorio.',
            'string' => 'El campo :attribute debe ser texto.',
            'max.string' => 'El campo :attribute admite hasta :max caracteres.',
        ];
    }

    public function attributes(): array
    {
        return ['title' => 'título', 'author' => 'autor', 'reason' => 'motivo'];
    }
}
