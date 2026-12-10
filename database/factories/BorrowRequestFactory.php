<?php

namespace Database\Factories;

use App\Models\BorrowRequest;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BorrowRequest>
 */
class BorrowRequestFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            "user_id"=>User::factory(),
            'status'=>fake()->randomElement(['preparing', 'cancelled', 'sent', 'received']),
            'total_price'=>fake()->randomFloat(2, 10, 100),
            'order_date'=>fake()->date(),
            'address'=>fake()->address(),
            'payment_method'=>fake()->randomElement(['cash', 'ecash']),
            'payment_status'=>fake()->randomElement(['paid', 'unpaid']),
        ];
    }
}
