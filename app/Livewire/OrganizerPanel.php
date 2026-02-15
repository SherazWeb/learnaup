<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\OrganizerPoll;
use App\Models\OrganizerVote;

class OrganizerPanel extends Component
{
    public $confirmDeleteModal = false; // To toggle the confirmation modal
    public $pollToDelete = null; 
    public function createPoll()
    {
        $user = auth()->user();
        if (!OrganizerPoll::where('user_id', $user->id)->exists()) {
            OrganizerPoll::create([
                'user_id' => $user->id,
                'votes' => 0,
                'is_approved' => false
            ]);

            session()->flash('message', 'Poll created! Ask others to vote for you.');
        }
    }

    public function vote($pollId)
    {
        if (!OrganizerVote::where('poll_id', $pollId)->where('user_id', auth()->id())->exists()) {
            OrganizerVote::create([
                'poll_id' => $pollId,
                'user_id' => auth()->id()
            ]);

            $poll = OrganizerPoll::find($pollId);
            $poll->increment('votes');

            if ($poll->votes >= 25) { // Required votes
                $poll->update(['is_approved' => true]);
            }

            session()->flash('message', 'Vote successful!');
        } else {
            session()->flash('error', 'You already voted.');
        }
    }
    
    public function confirmDelete($pollId)
    {
        $this->confirmDeleteModal = true;
        $this->pollToDelete = $pollId;
    }
    
    public function deletePoll()
    {
        $poll = OrganizerPoll::find($this->pollToDelete);

        // Ensure the comment exists and the user is authorized to delete it
        if ($poll && $poll->user_id == auth()->id()) {
            OrganizerVote::where('poll_id', $poll->id)->delete();
            $poll->delete();
        }

        // Close the modal and reset the delete state
        $this->confirmDeleteModal = false;
        $this->pollToDelete = null;
    }

    public function render()
    {
        return view('livewire.organizer-panel', [
            'userPoll' => OrganizerPoll::where('user_id', auth()->id())->first(),
            'polls' => OrganizerPoll::where('is_approved', false)->get()
        ]);
    }
}
