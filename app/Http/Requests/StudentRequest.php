<?php

namespace App\Http\Requests;

use App\Models\Student;

class StudentRequest extends AcademicProfileRequest
{
    protected function profile(): Student
    {
        return $this->route('student') ?? new Student;
    }

    public function rules(): array
    {
        return parent::rules() + ['career' => ['required', 'string', 'max:150']];
    }

    public function attributes(): array
    {
        return parent::attributes() + ['career' => 'carrera'];
    }

    public function messages(): array
    {
        return parent::messages() + [
            'user_id.unique' => 'La cuenta ya está vinculada a otro estudiante.',
            'cip.unique' => 'Ya existe un estudiante con ese CIP.',
        ];
    }
}
