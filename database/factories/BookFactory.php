<?php

namespace Database\Factories;

use App\Models\Book;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Book>
 */
class BookFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            "title" => fake()->sentence(3),
            "author" => fake()->name(),
            "category_id" => fake()->numberBetween(1, 5),
            "quantity" => fake()->numberBetween(1, 200),
            "available_quantity" => fake()->numberBetween(1, 200),
            "price" => fake()->randomFloat(2, 1, 100),
            "description" => fake()->text(),
            "image_path" => null
        ];
    }
}
