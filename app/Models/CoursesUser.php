<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CoursesUser extends Model
{
    use HasFactory;
    public function course(){
        return $this->belongsTo(Course::class)->with("levels")->with("groups");
    }
    public function creator(){
        return $this->belongsTo(User::class, "creator_id");
    }
    public function course_package(){
        return $this->belongsTo(CoursesPackage::class, "package_id");
    }
    public function student_package(){
        return $this->belongsTo(StudentsCoursesPackage::class);
    }
    public function branch(){
        return $this->belongsTo(Branch::class);
    }
    public function updated_user(){
        return $this->belongsTo(User::class, "updated_by");
    }
    public function level(){
        return $this->belongsTo(Level::class);
    }
    public function max_level(){
        return $this->belongsTo(Level::class, "max_user_level");
    }
    public function group(){
        return $this->belongsTo(Group::class)->with("instructor")->with("level")->withDefault(function () {
            $group = new group();
            $group->id = "";
            $group->name = "";
            return $group;
        });;
    }

    public function student(){
        return $this->belongsTo(User::class, "user_id");
    }
    public function voucher(){
        return $this->belongsTo(Voucher::class);
    }

    //handle arrays for lessons field
    public function getStudiedLessonsAttribute($value)
    {
        //load lessons
        if($value){
            $lessons_ids = json_decode($value);
            $fetched_lessons = collect([]);
            foreach ($lessons_ids as $lesson) {
                //load the lesson inside a collection with the lesson id as an array key (so I can use the  
                //array keys to search in using array_key_exists())
                $fetched_lessons->push(Lesson::find($lesson));
            }
            return $fetched_lessons;
            
        }else{
            return collect([]);
        }
    }

    public function setStudiedLessonsAttribute($value)
    {
        $this->attributes['studied_lessons'] = json_encode($value);
    }
    
    public function getUpdatedAtAttribute($value)
    {
        return date("d M, Y", strtotime($value));
    }
    public function getCreatedAtAttribute($value)
    {
        return date("d M, Y", strtotime($value));
    }
}
