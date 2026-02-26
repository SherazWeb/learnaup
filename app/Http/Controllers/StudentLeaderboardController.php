<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\QuizLeaderboard;
use App\Models\User;

class StudentLeaderboardController extends Controller
{
    public function index()
    {
        // Fetch top scores and rank them
        $leaderboard = QuizLeaderboard::with('user', 'quiz')
            ->orderByDesc('score')
            ->orderBy('created_at') // optional: older attempts first if scores are same
            ->get();

        // Assign ranks dynamically
        $rank = 1;
        $prevScore = null;
        foreach ($leaderboard as $key => $entry) {
            if ($prevScore !== $entry->score) {
                $rank = $key + 1;
                $prevScore = $entry->score;
            }
            $entry->rank = $rank;
        }

        return view('students.leaderboard', compact('leaderboard'));
    }
}
