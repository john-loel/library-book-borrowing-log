<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class BookFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(3),
            'author' => fake()->name(),
            'isbn' => fake()->unique()->numerify('978##########'),
            'category' => fake()->randomElement([
                'Fiction',
                'Science',
                'IT',
                'History',
                'Mathematics',
                'Technology'
            ]),
            'copies_available' => 5,
        ];
    }
}