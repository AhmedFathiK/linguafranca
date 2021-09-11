<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Quiz extends Model
{
    use HasFactory;
    Protected $table = "quizzes";

    public function creator(){
        return $this->belongsTo(User::class, 'creator_id', 'id');
    }
    public function course(){
        return $this->belongsTo(Course::class, 'course_id', 'id');
    }
    public function getUnlockedByAttribute($value)
    {
        return json_decode($value);
    }
    public function setUnlockedByAttribute($value)
    {
        $this->attributes['unlocked_by'] = json_encode($value);
    }

    public function questions()
    {
        return $this->hasMany(QuizzesQuestions::class)->orderBy("id", "ASC");
    }
}
