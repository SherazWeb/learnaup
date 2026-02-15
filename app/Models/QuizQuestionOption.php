<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuizQuestionOption extends Model
{
    use HasFactory;

    protected $table = 'quiz_question_options';

    public function question() {
        return $this->belongsTo(QuizQuestion::class, 'question_id');
    }
}
