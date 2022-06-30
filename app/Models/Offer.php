<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Offer extends Model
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
    public function creator(){
        return $this->belongsTo(User::class, 'creator_id');
    }
    public function updated_user(){
        return $this->belongsTo(User::class, 'updated_by');
    }
}
