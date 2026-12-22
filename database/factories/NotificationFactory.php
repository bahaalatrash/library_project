<?php

namespace Database\Factories;
use Illuminate\Support\Str;
use App\Models\Model;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Model>
 */
class NotificationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'id' => (string) Str::uuid(),
            'type' => 'App\\Notifications\\SystemNotification',
            'notifiable_type'=>User::class,
            'notifiable_id'=>1,
            'data' => [
                'title' => fake()->sentence(3),
                'message' => fake()->sentence(10),
            ],
            'read_at' => fake()->boolean(40) ? now()->subHours(fake()->numberBetween(1, 72)) : null,
        ];
    }



    public function unread(): static
    {
        return $this->state(fn () => ['read_at' => null]);
    }

    public function read(): static
    {
        return $this->state(fn () => ['read_at' => now()->subHours(fake()->numberBetween(1, 48))]);
    }
}
