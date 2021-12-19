<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;
    protected $table = "course_groups_attendance";

    public function creator(){
        return $this->belongsTo(User::class, 'creator_id');
    }
    public function updated_user(){
        return $this->belongsTo(User::class, 'updated_by');
    }
    
    public function course(){
        return $this->belongsTo(Course::class);
    }

    public function group(){
        return $this->belongsTo(Group::class);
    }

    public function level(){
        return $this->belongsTo(Level::class);
    }
    
    public function session(){
        return $this->belongsTo(GroupsTimeline::class);
    }

    public function getCourseUserAttribute(){
        return $course_user = CoursesUser::with("student:id,first_name,surname")
        ->where('user_id', $this->student_id)
        ->where('course_id', $this->course_id)
        ->first();
    }
    
    public function level_related_sessions(){
        return $this->hasMany(GroupsTimeline::class, "level_id", "level_id")->orderBy("id", "ASC");
    }

    public function getCreatedAtAttribute($value){
        return date("d-M-Y", strtotime($value));
    }

    public function getUpdatedAtAttribute($value){
        return date("d-M-Y", strtotime($value));
    }

    public function getDayAttribute($value){
        return date("d-M-Y", strtotime($value));
    }
}
