<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\TechProfile; // Assuming you have a TechProfile model.
use App\Models\User;

class UpdateTechProfile extends Component
{
    public $field_of_interest;
    public $skills;
    public $experience;
    public $links;
    public $user;

    public function mount(User $user)
    {
        // Assuming you have a relationship between User and TechProfile
        $techProfile = $user->techProfile;

        // Fill in the initial data from the tech profile
        $this->user = $user;
        $this->field_of_interest = $techProfile->field_of_interest ?? '';
        $this->skills = $techProfile->skills ?? '';
        $this->experience = $techProfile->experience ?? '';
        $this->links = $techProfile->links ?? '';
    }

    public function updateTechProfile()
    {
        $this->validate([
            'field_of_interest' => 'required|string',
            'skills' => 'nullable|string',
            'experience' => 'nullable|string',
            'links' => 'nullable|url',
        ]);

        $techProfile = $this->user->techProfile;

        $techProfile->update([
            'field_of_interest' => $this->field_of_interest,
            'skills' => $this->skills,
            'experience' => $this->experience,
            'links' => $this->links,
        ]);

        session()->flash('message', 'Technical profile updated successfully!');
        $this->emit('profileUpdated');
    }

    public function render()
    {
        return view('livewire.update-tech-profile');
    }
}
