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
        return $this->belongsTo(Quiz::class);
    }

    /**
     * get the student who took the quiz
     */
    public function student()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * get the student who took the quiz
     */
    public function course_user()
    {
        return $this->belongsTo(CoursesUser::class);
    }

    /**
     * get the student who took the quiz
     */
    public function course()
    {
        return $this->hasOneThrough(Course::class, CoursesUser::class, "id", "id", "course_user_id","course_id");
    }
}
