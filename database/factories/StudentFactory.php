<?php

namespace Database\Factories;

use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Student> */
class StudentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'cip' => fake()->unique()->numerify('8-###-####'),
            'first_name' => fake()->firstName(),
            'first_surname' => fake()->lastName(),
            'birth_date' => '2002-05-15',
            'career' => 'Ingeniería de Sistemas',
        ];
    }
}
