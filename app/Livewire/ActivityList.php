<?php

namespace App\Livewire;

use App\Models\Task;
use Livewire\Component;

class ActivityList extends Component
{
    public $task_name;
    public $due_time;
    public $isModalOpen = false;

    public function addTask()
    {
        Task::create([
            'user_id' => auth()->id(),
            'task_name' => $this->task_name,
            'date' => now()->setDate(2024, 11, 13),
            'due_time' => $this->due_time,
        ]);
        
        $this->reset();

        session()->flash('flash', "Task Created Successfully");
        $this->isModelOpen = false;
    }

    public function completeTask(Task $task)
    {
        $task->update([
            'completed' => true
        ]);
    }

    public function cancelTask(Task $task)
    {
        $task->update([
            'cancelled' => true
        ]);
    }

    public function render()
    {
        return view('livewire.activity-list', [
            "tasks" => Task::where('user_id', auth()->id())
            ->where('completed', false)
            ->where('cancelled', false)
            ->get()
        ]);
    }
}
