<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Database\Seeder;

class BorrowingSeeder extends Seeder
{
    public function run(): void
    {
        $books = Book::take(10)->get();

        for ($i = 0; $i < 4; $i++) {
            Borrowing::create([
                'book_id' => $books[$i]->id,
                'borrower_name' => fake()->name(),
                'borrower_id_number' => 'STU-1000' . $i,
                'borrowed_at' => now()->subDays(20)->toDateString(),
                'due_date' => now()->subDays(10)->toDateString(),
                'returned_at' => now()->subDays(8)->toDateString(),
            ]);
        }
        for ($i = 4; $i < 7; $i++) {
            Borrowing::create([
                'book_id' => $books[$i]->id,
                'borrower_name' => fake()->name(),
                'borrower_id_number' => 'STU-2000' . $i,
                'borrowed_at' => now()->subDays(3)->toDateString(),
                'due_date' => now()->addDays(7)->toDateString(),
                'returned_at' => null,
            ]);

            $books[$i]->decrement('copies_available');
        }

        for ($i = 7; $i < 10; $i++) {
            Borrowing::create([
                'book_id' => $books[$i]->id,
                'borrower_name' => fake()->name(),
                'borrower_id_number' => 'STU-3000' . $i,
                'borrowed_at' => now()->subDays(20)->toDateString(),
                'due_date' => now()->subDays(5)->toDateString(),
                'returned_at' => null,
            ]);

            $books[$i]->decrement('copies_available');
        }
    }
}