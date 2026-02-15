<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Quiz;
use Carbon\Carbon;

class QuizPage extends Component
{
    public $quizzes = [];
    public $loading = false;

    public function mount()
    {
        $this->loadQuizzes();
    }

    public function loadQuizzes()
    {
        try {
            $this->loading = true;
            $now = Carbon::now();

            // SIMPLE FIX: Show ALL quizzes, just filter by status
            $this->quizzes = Quiz::withCount(['questions'])
                ->orderBy('start_time', 'desc') // Show newest first
                ->get()
                ->map(function ($quiz) use ($now) {
                    return $this->formatQuizData($quiz, $now);
                })
                ->values()
                ->toArray();
        } catch (\Exception $e) {
            logger()->error('Quiz loading error: ' . $e->getMessage());
            $this->quizzes = [];
        } finally {
            $this->loading = false;
        }
    }

    private function formatQuizData(Quiz $quiz, Carbon $now): array
    {
        $startTime = Carbon::parse($quiz->start_time);

        // Calculate end time dynamically
        $totalSeconds = ($quiz->questions_count * 20) + 60;
        $endTime = $startTime->copy()->addSeconds($totalSeconds);

        return [
            'id' => $quiz->id,
            'title' => $quiz->title,
            'description' => $quiz->description,
            'category' => $quiz->category ?? 'General',
            'questions_count' => $quiz->questions_count,
            'duration_minutes' => ceil($totalSeconds / 60), // Approx for UI
            'participants_count' => $quiz->participants_count,
            'start_time' => $startTime->toISOString(),
            'end_time' => $endTime->toISOString(),
            'status' => $this->calculateStatus($now, $startTime, $endTime),
            'remaining_seconds' => $this->calculateRemainingSeconds($now, $startTime, $endTime),
            'max_score' => $quiz->questions_count * 10,
        ];
    }


    private function calculateStatus(Carbon $now, Carbon $start, Carbon $end): string
    {
        $joinWindowEnd = $start->copy()->addMinute();

        if ($now->lessThan($start)) return 'upcoming';
        if ($now->between($start, $joinWindowEnd)) return 'joining'; // 👈 new state
        if ($now->between($joinWindowEnd, $end)) return 'live';
        return 'completed';
    }


    private function calculateRemainingSeconds(Carbon $now, Carbon $start, Carbon $end): int
    {
        $joinWindowEnd = $start->copy()->addMinute();

        if ($now->lessThan($start)) {
            return max(0, $now->diffInSeconds($start, false));
        }

        if ($now->between($start, $joinWindowEnd)) {
            return max(0, $now->diffInSeconds($joinWindowEnd, false));
        }

        if ($now->between($joinWindowEnd, $end)) {
            return max(0, $now->diffInSeconds($end, false));
        }

        return 0;
    }


    public function refreshQuizzes()
    {
        $this->loadQuizzes();
    }

    public function joinQuiz($quizId)
    {
        $quiz = Quiz::find($quizId);

        if (!$quiz) {
            $this->dispatch('error', 'Quiz not found!');
            return;
        }

        $now = Carbon::now();
        $startTime = Carbon::parse($quiz->start_time);
        $endTime = Carbon::parse($quiz->end_time);

        if ($now->lessThan($startTime)) {
            $this->dispatch('error', 'Quiz has not started yet!');
            return;
        }

        if ($now->greaterThan($endTime)) {
            $this->dispatch('error', 'Quiz has already ended!');
            return;
        }

        return redirect()->route('quiz.attempt', ['quiz' => $quizId]);
    }

    public function render()
    {
        return view('livewire.quiz-page');
    }
}
