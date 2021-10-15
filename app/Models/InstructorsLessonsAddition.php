<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InstructorsLessonsAddition extends Model
{
    use HasFactory;

    protected $fillable = [
        'lesson_id',
        'instructor_id',
        'course_id',
        'vocab',
        'quizzes',
        'text',
        'notes',
        'plan'
    ];
    
    public function getEmbedVideoLinkAttribute()
    {
        $link = $this->video_link;
        return $embed_link = str_replace("watch?v=", "embed/", $link);
    }

    //get vocabulary from the json array
    public function getVocabAttribute($value)
    {
        //get the name of the word from the id and puts them in an array that suits select2 input
        $value = json_decode($value);
        $words = [];
        if(is_array($value)){
            $words = Vocab::whereIn('id', $value)->get();
            foreach ($words as $word) {
                $word->text = $word->word; // for the compatiblity with select2
            }
        }
        
        return $words;
    }
    //Automatically encode vocab arrays into JSON
    public function setVocabAttribute($value)
    {
        $this->attributes['vocab'] = json_encode($value);
    }

    //handle arrays for quizzes field
    public function getQuizzesAttribute($value)
    {
        //load quizzes
        if($value){
            $quizzes_ids = json_decode($value);
            $fetched_quizzes = [];
            foreach ($quizzes_ids as $quiz) {
                //load the quiz inside an array with the quiz id as an array key (so I can use the  
                //array keys to search in using array_key_exists())
                $fetched_quizzes[$quiz] = Quiz::find($quiz);
            }
            return $fetched_quizzes;
            
        }else{
            return [];
        }
        
    }
    public function setQuizzesAttribute($value)
    {
        $this->attributes['quizzes'] = json_encode($value);
    }
}
