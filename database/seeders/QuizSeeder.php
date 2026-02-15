<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Quiz;
use App\Models\QuizQuestion;
use App\Models\QuizQuestionOption;

class QuizSeeder extends Seeder
{
    public function run(): void
    {
        // 🔹 Create 3 quizzes (you can change the number)
        Quiz::factory(3)->create()->each(function ($quiz) {
            // 5 questions per quiz
            $questions = QuizQuestion::factory(5)->create(['quiz_id' => $quiz->id]);

            foreach ($questions as $question) {
                // 4 options per question (A, B, C, D)
                $options = collect(['A', 'B', 'C', 'D'])->map(function ($key) use ($question) {
                    return QuizQuestionOption::factory()->create([
                        'question_id' => $question->id,
                        'option_key' => $key,
                    ]);
                });

                // randomly mark one option as correct
                $options->random()->update(['is_correct' => true]);
            }
        });
    }
}
