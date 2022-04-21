<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CoursesPackage extends Model
{
    use HasFactory;
    public function setBooksAttribute($value){
        if(!$value){
            $value = [];
        }
        $this->attributes["books"] = json_encode($value);
    }
    public function setExamsAttribute($value){
        if(!$value){
            $value = [];
        }
        $this->attributes["exams"] = json_encode($value);
    }
    public function getBooksAttribute($value){
        $value = json_decode($value);
        $books = Book::whereIn("id", $value)->get();
        return $books;
    }
    public function getExamsAttribute($value){
        $value = json_decode($value);
        $exams = Quiz::whereIn("id", $value)->get();
        return $exams;
    }
    public function preceeding_package(){
        return $this->hasOne(CoursesPackage::class, "id", "preceeding_package_id");
    }    
    public function starting_level(){
        return $this->hasOne(Level::class, "id", "starting_level_id");
    }
    public function ending_level(){
        return $this->hasOne(Level::class, "id", "ending_level_id");
    }
    public function creator(){
        return $this->belongsTo(User::class, 'creator_id');
    }
    public function updated_user(){
        return $this->belongsTo(User::class, 'updated_by');
    }
}
