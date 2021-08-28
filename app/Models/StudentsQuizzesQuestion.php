<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentsQuizzesQuestion extends Model
{
    use HasFactory;

    public function question()
    {
        return $this->belongsTo(Question::class);
    }

    public function getStudentAnswersAttribute($value)
    {
        return json_decode($value);
    }
    
    public function setStudentAnswersAttribute($value)
    {
        $this->attributes["student_answers"] = json_encode($value);
    }
}
