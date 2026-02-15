<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrganizerVote extends Model
{
    use HasFactory;

    protected $fillable = ['poll_id', 'user_id'];

    public function poll()
    {
        return $this->belongsTo(OrganizerPoll::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

