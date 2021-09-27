<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentsVocab extends Model
{
    use HasFactory;
    public function vocab()
    {
        return $this->belongsTo(Vocab::class, "word_id");
    }

    //get a collection of json stored courses IDs
    public function getCoursesLearnedFromAttribute($value)
    {
        $value = json_decode($value);
        if(is_array($value)){
            $courses = collect($value);
            return $courses;
        }else{
            return collect([]);
        }
    }
    //store courses IDs in json format 
    public function setCoursesLearnedFromAttribute($value){
        $this->attributes['courses_learned_from'] = json_encode($value->toArray());
    }
}
