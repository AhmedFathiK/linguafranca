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

    public function sections()
    {
        return $this->hasMany(QuizzesSection::class)->orderBy("id", "ASC");
    }
    
    public function questions()
    {
        return $this->hasMany(QuizzesQuestions::class)->orderBy("id", "ASC");
    }

    public static function userAllowedQuizzesToView($search = "undefined")
    {
        //get the quizzes ordered so that the quizzes of the current user come first then the quizzes of the others
        $user_id = session()->get('user');
        $quizzes =  Quiz::select('quizzes.id', 'quizzes.name', 'quizzes.creator_id', 'users.first_name', 'users.surname')
        ->where(function ($query) use($user_id, $search)
        {  
            if($search == "undefined"){
                $query->where('quizzes.native', 1)->orWhere('quizzes.creator_id', $user_id);
            }else{
                $query->where('quizzes.native', 1)
                ->where('name', 'like', "%$search%")
                ->orWhere('quizzes.creator_id', $user_id)
                ->where('name', 'like', "%$search%");
            }
            
        })
        ->leftJoin('users', 'quizzes.creator_id', '=', 'users.id')
        ->orderByRaw(
            "CASE WHEN quizzes.creator_id = '$user_id' THEN 1 ELSE 2 END ASC"
        )->get();
        // preceed the quiz name by the quiz creator name
        foreach($quizzes as $quiz){
            $quiz->name = $quiz->first_name ." " . $quiz->surname . ": " . $quiz->name;
            $quiz->text = $quiz->name; //for select2
        }
        return $quizzes;
    }
}
