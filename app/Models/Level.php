<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Level extends Model
{
    use HasFactory;
    public function course(){
        return $this->belongsTo(Course::class);
    }
    public function lessons(){
        return $this->hasMany(Lesson::class)->orderBy('id','ASC');
    } 
    
    public function lessons_shown_to_students(){
        return $this->hasMany(Lesson::class)->where("state", "public")->orderBy('id','ASC');
    }

    public function test(){
        return $this->hasOne(Quiz::class,"id", "exam");
    }

    public function delete_all(){
        $this->lessons()->delete();
        $this->delete();
    }
}
