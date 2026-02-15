<?php

namespace App\Livewire;

use App\Models\Post;
use App\Models\Query;
use App\Models\Task;
use Livewire\Component;
use Livewire\WithPagination;

class Home extends Component
{
    use WithPagination;

    public $perPage = 9; // Load 5 posts initially
    public $search = ''; // New search property

    public function loadMore()
    {
        $this->perPage += 5; // Increase posts count on load more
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

    public function render()
    {
        // Get posts with filtering based on the search query
        $posts = Post::latest()
            ->with('author')
            ->where('title', 'like', '%' . $this->search . '%') // Add search filtering here
            ->orWhere('content', 'like', '%' . $this->search . '%') // Optionally, search by content
            ->limit($this->perPage)
            ->get();

        return view('livewire.home', [
            "posts" => $posts,
            "tasks" => Task::where('status', 'pending')
                ->where('user_id', auth()->id())
                ->get(),
            "recentQueries" => Query::latest()->withCount('answers')->take(3)->get(),
        ]);
    }
}

