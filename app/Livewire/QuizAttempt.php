<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Quiz;
use App\Models\QuizAttempt as QA;
use Illuminate\Support\Facades\Auth;

class QuizAttempt extends Component
{
    public $quiz;
    public $questions;
    public $quizCompleted = false;
    public $totalQuestions = 0;
    public $attempt;

    protected $listeners = ['quizCompleted' => 'completeQuiz'];

    public function mount(Quiz $quiz)
    {
        $this->quiz = $quiz->load(['questions.options' => function ($query) {
            $query->orderBy('id'); // Ensure consistent ordering
        }]);

        $this->questions = $this->quiz->questions;
        $this->totalQuestions = $this->questions->count();

        // Check for existing incomplete attempt
        $this->attempt = QA::where('user_id', Auth::id())
            ->where('quiz_id', $this->quiz->id)
            ->where('completed', false)
            ->first();

        if (!$this->attempt) {
            $this->attempt = QA::create([
                'user_id' => Auth::id(),
                'quiz_id' => $this->quiz->id,
                'score' => 0,
                'completed' => false,
            ]);
        }
    }

    public function completeQuiz($score)
    {
        if ($this->attempt && !$this->attempt->completed) {
            $this->attempt->update([
                'completed' => true,
                'score' => $score,
            ]);

            $this->quizCompleted = true;

            dd('done');

            // Dispatch event for any post-completion logic
            $this->dispatch('quiz-finished', [
                'score' => $score,
                'total' => $this->totalQuestions * 1000,
                'percentage' => round(($score / ($this->totalQuestions * 1000)) * 100, 2)
            ]);
        }
    }

    public function render()
    {
        return view('livewire.quiz-attempt', [
            'quizStartTime' => $this->quiz->start_at,
        ]);
    }
}
