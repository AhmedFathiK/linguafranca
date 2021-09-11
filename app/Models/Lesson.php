<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lesson extends Model
{
    use HasFactory;
    public function level(){
        return $this->belongsTo(Level::class);
    }
    //get vocabulary from the json array
    public function getVocabAttribute($value)
    {
        //get the names of the words and puts them in an array that suits select2 input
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
    //get Grammar from the json array
    public function getGrammarRulesAttribute($value)
    {
        //get the names of the rules from puts them in an array that suits select2 input
        $value = json_decode($value);
        $grammar_rules = [];
        if(is_array($value)){
            $grammar_rules = GrammarRule::whereIn('id', $value)->get();
            foreach ($grammar_rules as $rule) {
                $rule->text = $rule->name; // for the compatiblity with select2
            }
        }
        return $grammar_rules;
    }
    //Automatically encode grammar rules arrays into JSON
    public function setGrammarRulesAttribute($value)
    {
        $this->attributes['grammar_rules'] = json_encode($value);
    }
        
    //handle arrays for unlocked_by field
    public function getUnlockedByAttribute($value)
    {
        return json_decode($value);
    }
    public function setUnlockedByAttribute($value)
    {
        $this->attributes['unlocked_by'] = json_encode($value);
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
