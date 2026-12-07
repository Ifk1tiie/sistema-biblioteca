<?php

namespace Database\Factories;

use App\Models\Book;
use App\Models\Category;
use App\Models\Reservation;
use App\Models\ReservationStatus;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Reservation> */
class ReservationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'book_id' => fn () => Book::create([
                'title' => fake()->sentence(3),
                'author' => fake()->name(),
                'category_id' => Category::firstOrCreate(['name' => 'Catálogo de prueba'])->id,
                'cost' => 0,
                'total_copies' => 1,
                'available_copies' => 1,
            ])->id,
            'borrower_type' => 'estudiante',
            'status' => ReservationStatus::Cancelled,
            'duration_days' => 7,
            'reserved_at' => now()->subDay(),
            'pickup_expires_at' => now()->addDay(),
            'due_at' => now()->addDays(6),
        ];
    }
}
