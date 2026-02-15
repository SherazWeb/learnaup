<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Answer extends Model
{
    public function queryRelation(): BelongsTo
    {
        return $this->belongsTo(Query::class);
    }

    /**
     * Get the user who posted the answer.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
