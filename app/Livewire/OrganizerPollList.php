<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\OrganizerPoll;
use App\Models\OrganizerVote;

class OrganizerPollList extends Component
{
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

            session()->flash('message', 'You voted successfully!');
        } else {
            session()->flash('error', 'You have already voted for this user.');
        }
    }

    public function render()
    {
        return view('livewire.organizer-poll-list', [
            'polls' => OrganizerPoll::where('is_approved', false)->get()
        ]);
    }
}
