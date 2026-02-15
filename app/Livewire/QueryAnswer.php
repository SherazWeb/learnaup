<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Answer;
use App\Models\Query;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class QueryAnswer extends Component
{
    public $queryId;
    public $query;
    public $body;

    protected $rules = [
        'body' => 'required|string|min:5|max:2000',
    ];

    public function mount($queryId)
    {
        $this->queryId = $queryId;
        $this->query = Query::findOrFail($this->queryId);
    }

    public function submitAnswer()
    {
        $this->validate();

        // Create the answer
        $answer = Answer::create([
            'query_id' => $this->query->id,
            'user_id'  => auth()->id(),
            'body'     => $this->body,
        ]);

        // Add points for answering a query
        $user = Auth::user();
        $user->increment('points', 5); // +5 points for answering

        session()->flash('message', 'Your answer has been posted successfully. (+5 points)');
        $this->reset('body');
    }

    public function deleteAnswer($answerId)
    {
        $answer = Answer::findOrFail($answerId);

        // Check ownership
        if ($answer->user_id === auth()->id()) {
            $answer->delete();

            // Deduct points for deleting an answer
            $user = Auth::user();
            $user->decrement('points', 5); // -5 points when deleted

            session()->flash('message', 'Answer deleted successfully. (-5 points)');
        } else {
            session()->flash('error', 'You are not authorized to delete this answer.');
        }
    }

    public function render()
    {
        return view('livewire.query-answer', [
            'answers' => Answer::where('query_id', $this->queryId)
                ->with('user')
                ->latest()
                ->get(),
        ]);
    }
}
