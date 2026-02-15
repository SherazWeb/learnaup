<?php

namespace App\Livewire;

use App\Models\LiveSession as LiveSessionModel;
use Livewire\Component;

class LiveSession extends Component
{
    public $activeSession;

    public function mount()
    {
        // Eager load the expert relationship to avoid the N+1 query problem
        $this->activeSession = LiveSessionModel::with('expert') // Load the expert
                            ->where('is_active', true)
                            ->where('scheduled_for', '<=', now())
                            ->first();
    }

    public function render()
    {
        // Eager load the expert for all queries
        $upcomingSessions = LiveSessionModel::with('expert')
                            ->where('scheduled_for', '>', now())
                            ->orderBy('scheduled_for', 'asc')
                            ->get();

        $pastSessions = LiveSessionModel::with('expert')
                            ->where('scheduled_for', '<', now())
                            ->orderBy('scheduled_for', 'desc')
                            ->get();

        return view('livewire.live-session', [
            'upcomingSessions' => $upcomingSessions,
            'pastSessions' => $pastSessions,
        ]);
    }
}