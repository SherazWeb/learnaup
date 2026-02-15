<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\OrganizerPoll;

class OrganizerPollForm extends Component
{
    public function createPoll()
    {
        OrganizerPoll::create([
            'user_id' => auth()->id(),
            'votes' => 0,
            'is_approved' => false
        ]);

        session()->flash('message', 'Poll created successfully! Ask others to vote for you.');
    }

    public function render()
    {
        return view('livewire.organizer-poll-form');
    }
}
