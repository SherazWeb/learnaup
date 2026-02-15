<?php

namespace App\Livewire;

use App\Models\Comment;
use App\Models\Post;
use Livewire\Component;

class Comments extends Component
{
    public $post;
    public $body;
    public $comments;
    public $confirmDeleteModal = false; // To toggle the confirmation modal
    public $commentToDelete = null; // Store the comment id to delete

    public function mount(Post $post)
    {
        $this->post = $post;
        $this->comments = $post->comments()->with('user')->get(); // Load comments with the user who made them
    }

    public function submitComment()
    {
        $this->validate([
            'body' => 'required|string|min:3', // Add validation for body field
        ]);

        // Store comment in the database
        Comment::create([
            'post_id' => $this->post->id,
            'user_id' => auth()->id(),
            'body' => $this->body,
        ]);

        // Clear the input field and refresh the comments
        $this->body = '';
        $this->comments = $this->post->comments()->with('user')->get();
    }

    // Show the confirmation modal
    public function confirmDelete($commentId)
    {
        $this->confirmDeleteModal = true;
        $this->commentToDelete = $commentId;
    }

    // Method to delete a comment
    public function deleteComment()
    {
        $comment = Comment::find($this->commentToDelete);

        // Ensure the comment exists and the user is authorized to delete it
        if ($comment && $comment->user_id == auth()->id()) {
            $comment->delete();

            // Refresh the comments list after deletion
            $this->comments = $this->post->comments()->with('user')->get();
        }

        // Close the modal and reset the delete state
        $this->confirmDeleteModal = false;
        $this->commentToDelete = null;
    }

    public function render()
    {
        return view('livewire.comments');
    }
}


