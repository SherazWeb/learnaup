<?php

namespace App\Livewire;

use App\Models\Task;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class TaskProgress extends Component
{
    public $completedTasks;
    public $pendingTasks;
    public $cancelledTasks;
    public $overdueTasks;
    public $totalTasks;
    public $progress;
    public $completionRate;
    public $productivityScore;

    public function mount()
    {
        $user = Auth::user(); 

        $this->completedTasks = $user->tasks()->where('status', 'completed')->count();
        $this->pendingTasks = $user->tasks()->where('status', 'pending')->count();
        $this->cancelledTasks = $user->tasks()->where('status', 'cancelled')->count();
        $this->overdueTasks = $user->tasks()->where('status', 'overdue')->count();
        $this->totalTasks = $user->tasks()->count();

        $this->progress = $this->totalTasks > 0 ? ($this->completedTasks / $this->totalTasks) * 100 : 0;
        
        // Additional metrics
        $this->completionRate = $this->calculateCompletionRate();
        $this->productivityScore = $this->calculateProductivityScore();
    }

    private function calculateCompletionRate()
    {
        if ($this->totalTasks === 0) {
            return 0;
        }
        
        $effectiveTasks = $this->totalTasks - $this->cancelledTasks;
        if ($effectiveTasks === 0) {
            return 0;
        }
        
        return ($this->completedTasks / $effectiveTasks) * 100;
    }

    private function calculateProductivityScore()
    {
        $baseScore = $this->progress;
        
        // Penalize for overdue tasks
        if ($this->totalTasks > 0) {
            $overduePenalty = ($this->overdueTasks / $this->totalTasks) * 30;
            $baseScore -= $overduePenalty;
        }
        
        // Bonus for high completion rate
        if ($this->progress > 80) {
            $baseScore += 10;
        } elseif ($this->progress > 50) {
            $baseScore += 5;
        }
        
        return max(0, min(100, $baseScore));
    }

    public function render()
    {
        return view('livewire.task-progress');
    }
}