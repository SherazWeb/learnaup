<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Task>
 */
class TaskFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::inRandomOrder()->first()->id,
            'name' => $this->faker->sentence(3),
            'time_due' => $this->faker->time('H:i:s'),
            'date_due' => $this->faker->dateTimeBetween('-2 weeks', '+2 weeks'),
            'status' => $this->faker->randomElement(['pending', 'completed', 'cancelled', 'overdue']),
        ];
    }
}
