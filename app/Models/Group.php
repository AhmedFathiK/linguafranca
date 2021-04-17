<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Group extends Model
{
    use HasFactory;

    public function creator(){
        return $this->belongsTo(User::class, 'creator_id');
    }
    public function instructor(){
        return $this->belongsTo(User::class);
    }
    public function users(){
        return $this->hasMany(CoursesUser::class);
    }
    public function days(){
        return $this->hasMany(GroupsDay::class)->with('creator');
    }
    public function timeline(){
        return $this->hasMany(GroupsTimeline::class)->with('groupday')->with('level');
    }
    public function todays_session(){
        return $this->hasOne(GroupsTimeline::class)->whereDate("day", '=', date("Y-m-d"))->with('groupday')->with('level');
    }
    public function getAllDaysTimeAttribute(){
        return $days = $this->days()->sum('hours');
    }
    public function course(){
        return $this->belongsTo(Course::class, 'course_id')->with('levels');
    } 
    public function level(){
        return $this->belongsTo(Level::class, 'current_level_id');
    }

    public function getDay1Attribute($value){
        return ucfirst($value);
    }
    public function getDay2Attribute($value){
        return ucfirst($value);
    }
    public function getCreatedAtAttribute($value){
        return date("d-M-Y", strtotime($value));
    }
    public function getRemainingAttribute($value){
        $total_users    =   CoursesUser::where('group_id','=',$this->id)
                                        ->count();
        $remaining      =   $this->capacity - $total_users;
        return $remaining;
    }
    public function getExpelledUsersAttribute($value){
        $expelled_users   =   CoursesUser::where('group_id','=',$this->id)
                                        ->where('state', '=', 'expelled')
                                        ->count();
        return $expelled_users;
    }
    
}
