<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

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
        $users =  $this->hasMany(CoursesUser::class)->with("student:id,first_name,surname");
        foreach ($users as $user) {
            $user->fullname = $user->student->fullName;
        }
        return $users;
    }

    //get students that are not expelled and are at the same level of the group
    //or lower (not students with higher level to avoid making other students who are waiting for the group absent) 
    public function getAttendanceStudentsAttribute(){
        $all_group_users =  CoursesUser::where("group_id", "=", $this->id)
                                        ->with("student:id,first_name,surname")
                                        ->with("level")
                                        ->with("group")
                                        ->get();
        $users = [];
        foreach ($all_group_users as $group_user) {
            $group_level_order = $group_user->group->level->level_order;
            $user_level_order = $group_user->level->level_order;
            if ($user_level_order <= $group_level_order and $group_user->state != "expelled"){
                $users[] = $group_user;
            }
        }
        return $users;
    }

    public function days(){
        //get days ordered by weekday starting from Saturday to Friday 
        return $this->hasMany(GroupsDay::class)->with('creator:id,first_name,surname')->orderBy(
            DB::raw(
                'CASE group_day
                    WHEN "Saturday" THEN 1
                    WHEN "Sunday" THEN 2
                    WHEN "Monday" THEN 3
                    WHEN "Tuesday" THEN 4
                    WHEN "Wednesday" THEN 5
                    WHEN "Thursday" THEN 6
                    WHEN "Friday" THEN 7
                END, group_day'
            )
        );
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
