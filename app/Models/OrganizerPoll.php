<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class OrganizerPoll extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'votes', 'is_approved'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function votes()
    {
        return $this->hasMany(OrganizerVote::class, 'poll_id');
    }
}
