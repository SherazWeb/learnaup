<?php

use App\Models\PointTransaction;
use App\Models\User;

if (!function_exists('awardPoints')) {
    function awardPoints(User $user, int $points, string $actionType, ?string $description = null)
    {
        $user->increment('points', $points);

        PointTransaction::create([
            'user_id' => $user->id,
            'action_type' => $actionType,
            'points' => $points,
            'description' => $description,
        ]);
    }
}
