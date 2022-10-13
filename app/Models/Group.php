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
        $users =  $this->hasMany(CoursesUser::class)->orderBy("id", "ASC")->with("student:id,first_name,surname,avatar,suspended");
        foreach ($users as $user) {
            $user->fullname = $user->student->FullName;
        }
        return $users;
    }

    //get students that are not expelled and are at the same level of the group
    //or lower (not students with higher level to avoid making other students who are waiting for the group absent) 
    public function getAttendanceStudentsAttribute(){
        $all_group_students_courses =  CoursesUser::where("group_id", $this->id)
                                        ->where("state", "active")
                                        ->with("student:id,first_name,surname")
                                        ->with("level")
                                        ->with("group")
                                        ->get();
        $users = [];
        foreach ($all_group_students_courses as $student_course) {
            $group_level_order = $student_course->group->level->level_order;
            $student_level_order = $student_course->level->level_order;
            if ($student_level_order <= $group_level_order){
                $users[] = $student_course;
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
        return $this->hasMany(GroupsTimeline::class)->orderBy("id", "ASC")->with('groupday')->with('level');
    }

    public function todays_session(){
        return $this->hasOne(GroupsTimeline::class)->whereDate("day", '=', date("Y-m-d"))->with('groupday')->with('level');
    }

    public function getAllDaysTimeAttribute(){
        return $days = $this->days()->sum('hours');
    }
    public function getNextLevelAttribute(){
        $current_level = $this->level;
        $next_level = Level::where('course_id', '=', $this->course_id)
                        ->where('level_order', '=', $current_level->level_order +1)
                        ->first();
        if ($next_level){
            return $next_level;
        }else{
            return false;
        }
    }
    /*
    * set group's current level and level taken sessions 
    * depending on the last timeline session of the group
    */
    public function getUpdateLevelAndSessionAttribute(){
        #1 get the group's level session of the most recent date of maximum today, not after today
        $last_session = GroupsTimeline::whereDate('day', '<=', date("Y-m-d"))
        ->where('group_id', $this->id)
        ->orderBy('day', 'desc')
        ->with('level')
        ->first();
        if($last_session){#1.1 if the session exists, I'll do the following

            #2 get the sessions count of the new level taken from the last session above
            $taken_sessions_of_current_level =  GroupsTimeline::whereDate('day', '<=', date("Y-m-d"))
            ->where('level_id', '=', $last_session->level->id)
            ->where('group_id', '=', $last_session->group_id)
            ->orderBy('day', 'desc')
            ->with('level')
            ->count();
            #3 update the group's data
            $this->current_level_id = $last_session->level_id;
            $this->session = $taken_sessions_of_current_level;
            $this->save();
            #4 update the level of the group's studnets (with same level or below)
            foreach ($this->AttendanceStudents as $student) {
                $course_user = CoursesUser::find($student->id);
                $course_user->level_id = $last_session->level->id;
                $course_user->save();
            }
            
        }else{// this means there are no generated sessions for this group or there's no session date has come yet (the group is in the beginning)
            //I'll change only the taken sessions to 0, however, I'll leave the level as it is because may be the group started on this level and no sessions has been generated yet for it
            $this->session =0;
            $this->save();
        }
    }
    public function branch(){
        return $this->belongsTo(Branch::class);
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
