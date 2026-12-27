<?php

namespace Database\Factories;

use App\Models\Book;
use App\Models\BorrowRequestItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BorrowRequestItem>
 */
class BorrowRequestItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {


        ///// for a valid data (testing)
 $book = Book::find(fake()->numberBetween(1, 5));

        return [
            "borrow_request_id" => fake()->numberBetween(1, 5),
            "book_id" => $book->id,
            "quantity" => fake()->numberBetween(1, $book->available_quantity),
            "return_date" => now()->addDays(7),
        ];
    }
}
