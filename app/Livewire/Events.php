<?php

namespace App\Livewire;

use App\Models\Event;
use App\Models\Task;
use Livewire\Component;

class Events extends Component
{
    public function completeTask(Task $task)
    {
        $task->update([
            'status' => 'completed'
        ]);
    }

    public function cancelTask(Task $task)
    {
        $task->update([
            'status' => 'cancelled'
        ]);
    }
    public function render()
    {
        return view('livewire.events', [
            'events' => Event::where('status', 'scheduled')->orderBy('id', 'desc')->get(),
            'tasks' => Task::where('user_id', auth()->id())
            ->where('status', 'pending')
            ->get()
        ]);
    }
}
