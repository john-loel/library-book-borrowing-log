<?php

namespace Database\Factories;

use App\Models\Book;
use Illuminate\Database\Eloquent\Factories\Factory;

class BorrowingFactory extends Factory
{
    public function definition(): array
    {
        return [
            'book_id' => Book::factory(),
            'borrower_name' => fake()->name(),
            'borrower_id_number' => fake()->unique()->numerify('STU-#####'),
            'borrowed_at' => fake()->dateTimeBetween('-30 days', '-10 days')->format('Y-m-d'),
            'due_date' => fake()->dateTimeBetween('today', '+30 days')->format('Y-m-d'),
            'returned_at' => null,
        ];
    }
}