<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\TechProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentController extends Controller
{
    public function createTechProfile()
    {
        // Validate the incoming request data
        $validated = request()->validate([
            'field_of_interest' => ['string', 'required'],
            'skills' => ['string', 'nullable'],
            'semester' => ['required', 'integer', 'min:1', 'max:10'],
            'experience' => ['string', 'nullable'],
            'links' => ['string', 'nullable'],
        ]);

        // Add the user ID to the validated data
        $validated['user_id'] = auth()->id();

        // Create the technical profile and save it to the database
        TechProfile::create($validated);

        return redirect('student/' . auth()->user()->techProfile->id);
    }

    public function show(TechProfile $techProfile)
    {
        // Load the associated user
        $user = $techProfile->user;

        // Calculate leaderboard rank (1 = top)
        $leaderboardRank = \App\Models\User::where('points', '>', $user->points ?? 0)->count() + 1;

        // Return the profile view
        return view('student.show', compact('techProfile', 'user', 'leaderboardRank'));
    }


    public function edit(TechProfile $techProfile)
    {
        // Ensure the user is authorized to edit the profile
        if ($techProfile->user_id !== auth()->id()) {
            return redirect()->route('techProfile.show', $techProfile->id);
        }

        // Pass the profile data to the view
        return view('student.edit', compact('techProfile'));
    }

    public function update(Request $request, TechProfile $techProfile)
    {
        // Ensure the user is authorized to update the profile
        if ($techProfile->user_id !== auth()->id()) {
            return redirect()->route('techProfile.show', $techProfile->id);
        }

        // Validate the incoming request data
        $validated = $request->validate([
            'field_of_interest' => ['string', 'required'],
            'skills' => ['string', 'nullable'],
            'experience' => ['string', 'nullable'],
            'links' => ['string', 'nullable'],
        ]);

        // Update the profile with the validated data
        $techProfile->update($validated);

        // Redirect to the updated profile view
        return redirect()->route('techProfile.show', $techProfile->id)->with('success', 'Profile updated successfully');
    }
}
