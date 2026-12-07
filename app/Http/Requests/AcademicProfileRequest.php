<?php

namespace App\Http\Requests;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

abstract class AcademicProfileRequest extends FormRequest
{
    abstract protected function profile(): Model;

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $cip = $this->input('cip');

        if (is_string($cip)) {
            $this->merge(['cip' => strtoupper(trim($cip))]);
        }
    }

    public function rules(): array
    {
        $profile = $this->profile();
        $uniqueCip = Rule::unique($profile->getTable(), 'cip');
        $uniqueUser = Rule::unique($profile->getTable(), 'user_id');

        if ($profile->exists) {
            $uniqueCip->ignore($profile);
            $uniqueUser->ignore($profile);
        }

        return [
            'user_id' => ['required', 'integer', Rule::exists('users', 'id'), $uniqueUser],
            'cip' => ['required', 'string', 'max:40', 'regex:/^[A-Z0-9]+(?:-[A-Z0-9]+)*$/D', $uniqueCip],
            'first_name' => ['required', 'string', 'max:100'],
            'middle_name' => ['nullable', 'string', 'max:100'],
            'first_surname' => ['required', 'string', 'max:100'],
            'second_surname' => ['nullable', 'string', 'max:100'],
            'birth_date' => ['required', 'date_format:Y-m-d', 'before:today'],
        ];
    }

    public function attributes(): array
    {
        return [
            'user_id' => 'cuenta de usuario',
            'cip' => 'CIP',
            'first_name' => 'primer nombre',
            'middle_name' => 'segundo nombre',
            'first_surname' => 'primer apellido',
            'second_surname' => 'segundo apellido',
            'birth_date' => 'fecha de nacimiento',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'El campo :attribute es obligatorio.',
            'string' => 'El campo :attribute debe ser texto.',
            'max.string' => 'El campo :attribute admite hasta :max caracteres.',
            'user_id.integer' => 'Selecciona una cuenta de usuario válida.',
            'user_id.exists' => 'La cuenta seleccionada ya no existe.',
            'cip.regex' => 'Escribe el CIP con letras, números y guiones entre segmentos.',
            'birth_date.date_format' => 'Ingresa una fecha de nacimiento válida.',
            'birth_date.before' => 'La fecha de nacimiento debe ser anterior a hoy.',
        ];
    }
}
