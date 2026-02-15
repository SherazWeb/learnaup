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

        $comment = Comment::create([
            'post_id' => $this->post->id,
            'user_id' => Auth::id(),
            'body' => $this->commentText,
        ]);

        // Award points for commenting
        awardPoints(Auth::user(), 3, 'comment', 'Commented on a post');

        $this->commentText = '';

        // Refresh post comments instantly
        $this->post->load('comments.user');
    }


    public function render()
    {
        return view('livewire.post-card');
    }
}
