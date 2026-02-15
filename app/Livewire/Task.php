<?php

namespace App\Livewire;

use App\Models\Task as TaskMd;
use Livewire\Component;

class Task extends Component
{
    public $task_name;
    public $time_due;
    public $date_due;
    public $isModalOpen = false;

    public function addTask()
    {
        TaskMd::create([
            'user_id' => auth()->id(),
            'name' => $this->task_name,
            'time_due' => $this->time_due,
            'date_due' => $this->date_due,
        ]);

        $this->reset();

        session()->flash('flash', "Task Created Successfully");
        $this->isModalOpen = false;
    }

    public function completeTask(TaskMd $task)
    {
        if ($task->status === 'completed') {
            session()->flash('flash', "Task already completed.");
            return;
        }

        $task->update(['status' => 'completed']);

        // ✅ Award points for completing the task
        if (function_exists('awardPoints')) {
            awardPoints(
                auth()->user(),
                2, // +2 points
                'task_completed',
                'Completed a daily task'
            );
        }

        session()->flash('flash', "✅ Task completed! You earned +2 points 🎯");
    }

    public function cancelTask(TaskMd $task)
    {
        if ($task->status === 'cancelled') {
            session()->flash('flash', "Task already cancelled.");
            return;
        }

        $task->update(['status' => 'cancelled']);

        // ❌ Deduct points for cancelling a task
        if (function_exists('awardPoints')) {
            awardPoints(
                auth()->user(),
                -1, // -1 point penalty
                'task_cancelled',
                'Cancelled a daily task'
            );
        }

        session()->flash('flash', "❌ Task cancelled. -1 point deducted.");
    }

    public function render()
    {
        return view('livewire.task', [
            'tasks' => TaskMd::where('user_id', auth()->id())
                ->where('status', 'pending')
                ->get()
        ]);
    }
}
