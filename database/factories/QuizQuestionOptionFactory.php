<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\QuizQuestion;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\QuizQuestionOption>
 */
class QuizQuestionOptionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'question_id' => QuizQuestion::factory(),
            'option_key' => $this->faker->randomElement(['A', 'B', 'C', 'D']),
            'option_text' => $this->faker->sentence(4),
            'is_correct' => false,
        ];
    }
}
