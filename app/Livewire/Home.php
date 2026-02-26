<?php

namespace App\Livewire;

use App\Models\Post;
use App\Models\Query;
use App\Models\Task;
use Livewire\Component;
use Livewire\WithPagination;
use Carbon\Carbon;

class Home extends Component
{
    use WithPagination;

    public $perPage = 9;
    public $search = '';

    public function mount()
    {
        // Run overdue check only once when component loads
        $this->checkOverdueTasks();
    }

    public function loadMore()
    {
        $this->perPage += 5;
    }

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

    /**
     * Check overdue tasks:
     * - Deduct points
     * - Cancel the task
     */
    private function checkOverdueTasks()
    {
        $user = auth()->user();

        if (!$user) return;

        $tasks = Task::where('user_id', $user->id)
            ->where('status', 'pending')
            ->get();

        foreach ($tasks as $task) {

            // Properly combine date + time
            $dueDateTime = Carbon::parse($task->date_due)
                ->setTimeFromTimeString($task->time_due);

            if (now()->gt($dueDateTime)) {

                awardPoints(
                    $user,
                    -5,
                    'task_overdue',
                    "Penalty for overdue task: {$task->task_name}"
                );

                $task->update([
                    'status' => 'cancelled',
                ]);
            }
        }
    }

    public function render()
    {
        $posts = Post::latest()
            ->with('author')
            ->where(function ($query) {
                $query->where('title', 'like', '%' . $this->search . '%')
                      ->orWhere('content', 'like', '%' . $this->search . '%');
            })
            ->limit($this->perPage)
            ->get();

        return view('livewire.home', [
            "posts" => $posts,

            // Only pending tasks are shown
            "tasks" => Task::where('user_id', auth()->id())
                ->where('status', 'pending')
                ->get(),

            "recentQueries" => Query::latest()
                ->withCount('answers')
                ->take(3)
                ->get(),
        ]);
    }
}