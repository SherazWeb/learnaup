<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Comment;
use Illuminate\Support\Facades\Auth;

class PostCard extends Component
{
    public $post;
    public $commentText = '';

    protected $rules = [
        'commentText' => 'required|string|max:500',
    ];

    public function addComment()
    {
        $this->validate();

        Comment::create([
            'post_id' => $this->post->id,
            'user_id' => Auth::id(),
            'body' => $this->commentText,
        ]);

        // Optional: award points
        if (function_exists('awardPoints')) {
            awardPoints(Auth::user(), 3, 'comment', 'Commented on a post');
        }

        $this->commentText = '';

        $this->post->load('comments.user');
    }

    public function deletePost()
    {
        if (Auth::id() !== $this->post->user_id) {
            abort(403);
        }

        $this->post->delete();

        return redirect()->route('home');
    }

    public function render()
    {
        return view('livewire.post-card');
    }
}
