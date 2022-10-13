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
    public function updated_user(){
        return $this->belongsTo(User::class, 'updated_by');
    }
    public function levels(){
        return $this->hasMany(Level::class)->orderBy('id','ASC');
    }    
    public function packages(){
        return $this->hasMany(CoursesPackage::class)->orderBy('id','ASC');
    }
    public function students(){
        return $this->hasMany(CoursesUser::class)->orderBy('id','ASC');
    }
    public function groups(){
        return $this->hasMany(Group::class)->where("branch_id", session()->get("used_branch"))->where("state", "!=", "Suspended")->orderBy('id','ASC');
    }
    public function receipts(){
        return $this->hasMany(Receipt::class)->orderBy('id','ASC');
    }
    public function attendance(){
        return $this->hasMany(Attendance::class)->orderBy('id','ASC');
    }
    public function lessons(){
        return $this->hasMany(Lesson::class)->orderBy('id','ASC');
    }
    public function books(){
        return $this->hasMany(Book::class)->orderBy('id','ASC');
    }
    public function quizzes(){
        return $this->hasMany(Quiz::class)->orderBy('id','ASC');
    }
    public function transactions(){
        return $this->hasManyThrough(FinancialTransaction::class, Receipt::class)->orderBy('id','ASC');
    }
    public function group_timeline(){
        return $this->hasManyThrough(GroupsTimeline::class, Group::class)->orderBy('id','ASC');
    }
    
    public function getFirstLevelAttribute()
    {
        return Level::where('course_id' , '=', $this->id)->orderBy('level_order', 'ASC')->first();
    }
    public function getLastLevelAttribute()
    {
        return Level::where('course_id' , '=', $this->id)->orderBy('level_order', 'DESC')->first();
    }
    public function delete_all(){
        $this->lessons()->delete();
        $this->transactions()->delete();
        $this->students()->delete();
        $this->group_timeline()->delete();
        $this->attendance()->delete();
        $this->groups()->delete();
        $this->levels()->delete();
        $this->receipts()->delete();
        $this->delete();
    }
}
