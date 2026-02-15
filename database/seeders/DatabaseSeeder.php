<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Quiz;
use App\Models\QuizQuestion;
use App\Models\QuizQuestionOption;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Test user
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Create quizzes with questions + options
        Quiz::factory(3)->create()->each(function ($quiz) {
            $questions = QuizQuestion::factory(5)->create(['quiz_id' => $quiz->id]);

            foreach ($questions as $question) {
                $options = collect(['A', 'B', 'C', 'D'])->map(function ($key) use ($question) {
                    return QuizQuestionOption::factory()->create([
                        'question_id' => $question->id,
                        'option_key' => $key,
                    ]);
                });

                // Randomly mark one option as correct
                $options->random()->update(['is_correct' => true]);
            }
        });
    }
}
