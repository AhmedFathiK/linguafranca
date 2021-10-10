<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuizzesQuestions extends Model
{
    use HasFactory;
    protected $table = "quizzes_questions";
    public function question()
    {
        return $this->belongsTo(Question::class);
    }
}
