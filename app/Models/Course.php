<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;

    public function creator(){
        return $this->belongsTo(User::class, 'creator_id');
    }
    public function levels(){
        return $this->hasMany(Level::class)->orderBy('id','ASC');
    }
    public function lessons(){
        return $this->hasManyThrough(Lesson::class, Level::class)->orderBy('id','ASC');
    }
    
    public function delete_all(){
        $this->lessons()->delete();
        $this->levels()->delete();
        $this->delete();
    }
}
