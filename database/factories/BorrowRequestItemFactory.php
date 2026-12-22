<?php

namespace Database\Factories;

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
        return [
            "borrow_request_id" => fake()->numberBetween(1, 5),
            "book_id" => fake()->numberBetween(1, 5),
            "quantity" => fake()->numberBetween(1, 5),
            "return_date" => now()->addDays(7),
        ];
    }
}
