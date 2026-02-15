<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class QuizFactory extends Factory
{
    public function definition(): array
    {
        $startTime = now()->addMinutes(rand(1, 10));

        return [
            'title' => $this->faker->sentence(3),
            'description' => $this->faker->paragraph(),
            'category' => $this->faker->randomElement(['Programming', 'Networking', 'Databases', 'AI', 'Web Development']),
            'duration_minutes' => $this->faker->randomElement([5, 10, 15]),
            'start_time' => $startTime,
            'start_at' => $startTime->clone()->addMinute(),
        ];
    }
}
