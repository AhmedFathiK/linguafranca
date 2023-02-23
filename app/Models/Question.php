<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    use HasFactory;
    public function getTypeAttribute($value)
    {
        $type['name'] = ucwords(str_replace("_", " ", $value));
        $type['slug'] = $value;
        switch ($value) {
            case 'true_false_question':
            case 'multiple_choice_question':
                $type['input'] = "radio";
            break;
            case 'multiple_answer_question':
                $type['input'] = "checkbox";
            break;
        }
        return $type;
    }
    //vocabs
    public function getVocabAttribute($value)
    {
        //get the name of the word from the id and puts them in an array that suits select2 input
        $value = json_decode($value);
        $results = Vocab::whereIn('id', $value)->get();
        foreach ($results as $result) {
            $result->text =  $result->word; // for the compatiblity with select2
        }
        
        return $results;
    }
    public function setVocabAttribute($value)
    {
        $this->attributes['vocab'] = json_encode($value);
    }
    
    //grammar rules
    public function getGrammarRulesAttribute($value)
    {
        $value = json_decode($value);
        if(is_array($value)){
            $results = GrammarRule::whereIn('id', $value)->get();
            foreach ($results as $result) {
                $result->text =  $result->name; // for the compatiblity with select2
            }
            return $results;
        }else{
            return [];
        }
        
    }
    public function setGrammarRulesAttribute($value)
    {
        $this->attributes['grammar_rules'] = json_encode($value);
    }

    //tags
    function getTagsAttribute($value)
    {
        
        //get the name of the word from the id and puts them in an array that suits select2 input
        $value = json_decode($value);
        $results = Tag::whereIn('id', $value)->get();
        foreach ($results as $result) {
            $result->text =  $result->name; // for the compatiblity with select2
        }
        return $results;
    }
    public function setTagsAttribute($value)
    {
        $this->attributes['tags'] = json_encode($value);
    }

    public function setAnswersAttribute($value)
    {
        $this->attributes['answers'] = json_encode($value);
    }
    public function getAnswersAttribute($value)
    {
        return json_decode($value);
        
    }

    
    public function creator(){
        return $this->belongsTo(User::class, 'creator_id');
    }
    public function updated_user(){
        return $this->belongsTo(User::class, 'creator_id');
    }
}
