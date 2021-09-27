<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentsQuiz extends Model
{
    use HasFactory;
    protected $table = "students_quizzes";
    public function questions()
    {
        return $this->hasMany(StudentsQuizzesQuestion::class, "student_quiz_reservation_id")->orderBy("id", "ASC");
    }

    public function getStartedAtAttribute($value)
    {
        if ($value == "0000-00-00 00:00:00" or !$value){
            return null;
        }else{
            return $value;
        }
    }

    /**
     * get the quiz info
     */
    public function quiz()
    {
        return $this->hasOne(Quiz::class, 'id', 'quiz_id');
    }

    /**
     * get the student who took the quiz
     */
    public function student()
    {
        return $this->hasOne(User::class, 'id', 'student_id');
    }
}
