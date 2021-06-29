<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UsersBook extends Model
{
    use HasFactory;
    public function student(){
        return $this->belongsTo(User::class, "student_id");
    }    
    
    public function book(){
        return $this->belongsTo(Book::class)->with("course:id,name");
    }

    public function creator(){
        return $this->belongsTo(User::class, 'creator_id');
    }
    
    public function updated_user(){
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function getCreatedAtAttribute($value){
        return date("d-M-Y", strtotime($value));
    }

    public function getUpdatedAtAttribute($value){
        return date("d-M-Y", strtotime($value));
    }

}
