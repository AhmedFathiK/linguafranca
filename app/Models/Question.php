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
        return $type;
    }

    public function getVocabAttribute($value)
    {
        //get the name of the word from the id and puts them in an array that suits select2 input
        $value = json_decode($value);
        $results = Vocab::whereIn('id', $value)->get();
        foreach ($results as $result) {
            $vocab[]= [
                'id'    => $result->id,
                'text'  => $result->word
            ];
        }
        return $vocab;
    }
    public function setAnswersAttribute($value)
    {
        $this->attributes['answers'] = json_encode($value);
    }
    public function getAnswersAttribute($value)
    {
        return json_decode($value);
    }
}
