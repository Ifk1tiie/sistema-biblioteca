<?php

namespace App\Http\Requests;

use App\Models\Professor;

class ProfessorRequest extends AcademicProfileRequest
{
    protected function profile(): Professor
    {
        return $this->route('professor') ?? new Professor;
    }

    public function rules(): array
    {
        return parent::rules() + [
            'department' => ['required', 'string', 'max:150'],
            'specialty' => ['required', 'string', 'max:150'],
        ];
    }

    public function attributes(): array
    {
        return parent::attributes() + [
            'department' => 'departamento o facultad',
            'specialty' => 'especialidad',
        ];
    }

    public function messages(): array
    {
        return parent::messages() + [
            'user_id.unique' => 'La cuenta ya está vinculada a otro profesor.',
            'cip.unique' => 'Ya existe un profesor con ese CIP.',
        ];
    }
}
