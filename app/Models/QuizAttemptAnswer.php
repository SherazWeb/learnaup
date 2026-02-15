<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuizAttemptAnswer extends Model
{
    use HasFactory;

    public function attempt() {
        return $this->belongsTo(QuizAttempt::class);
    }

    public function question() {
        return $this->belongsTo(QuizQuestion::class);
    }

    public function selectedOption() {
        return $this->belongsTo(QuizQuestionOption::class, 'selected_option_id');
    }
}
