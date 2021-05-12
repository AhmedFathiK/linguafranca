<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Course;
use App\Models\CoursesUser;
use App\Models\Group;
use App\Models\GroupsTimeline;
use App\Models\Level;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    protected $site_settings;
    public function __construct()
    {
        $this->site_settings = SiteSetting::first();
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Group  $group
     * @return \Illuminate\Http\Response
     */
    public function showGroupAttendance(Group $group = null)
    {
        //check if the user has the ability to view the attendance
        if (!hasAbility(['view_groups_attendance'])) {
            abort(403);
        }
        try {
            if ($group) {
                $group =   Group::with('instructor:id,first_name,surname')
                    ->with('users')
                    ->with('days')
                    ->with('course:id,name')
                    ->findOrFail($group->id);
                //get group days text to show them in the details in the view
                for ($i = 0; $i < count($group->days); $i++) {
                    if ($i > 0) {
                        $group->days_names = $group->days_names . " - " . $group->days[$i]->group_day;
                    } else { //skip adding the "- " before the first day
                        $group->days_names = $group->days[$i]->group_day;
                    }
                }
                $site_settings = $this->site_settings;
                $hasAbility['take_groups_attendance'] = hasAbility('take_groups_attendance');
                $hasAbility['edit_other_attendance'] = hasAbility('edit_other_attendance');
                return view('cp.groups.showGroupAttendance', compact('group','site_settings','hasAbility'));
            } else {
                //
            }
        } catch (\Exception $ex) {
            return ['error' => $ex->getMessage()];
            return ['error' => 'Something went wrong.'];
        }
    }

        /**
     * Display the specified resource.
     *
     * @param  \App\Models\Group  $group
     * @return \Illuminate\Http\Response
     */
    public function showGroupAttendanceAjax(Group $group, $day = null)
    {
        //check if the user has the ability to view the attendance
        if (!hasAbility(['view_groups_attendance'])) {
            abort(403);
        }
        try {
            if($day){
                $date= date("Y-m-d", strtotime($day));
                $attendance = Attendance::with('course_user:user_id,absence_times,apology_times')
                                        ->where('group_id', '=', $group->id)
                                        ->where('day', '=', $date)
                                        ->get();
            }else{
                $attendance = Attendance::with('course_user:user_id,absence_times,apology_times')
                                    ->where('group_id', '=', $group->id)
                                    ->where('day', '=', date("Y-m-d"))
                                    ->get();
            }
            
            foreach ($attendance as $student) {
                $student->course_user->student->fullName = $student->course_user->student->fullName;
            }
            return $attendance;
        } catch (\Exception $ex) {
            //return ['error' => $ex->getMessage()];
            return ['error' => 'Something went wrong.'];
        }
    }

    /**
     * Generate a newly created attendance in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function generateGroupAttendance(Group $group, $day)
    {
        //check if the user has the ability to view the attendance
        if (!hasAbility(['take_groups_attendance'])) {
            abort(403);
        }
        //check if the user has ability
        if(!hasAbility('edit_other_attendance') and date("Y-m-d", strtotime($day)) != date("Y-m-d")){
            return ["error"=> "You are allowed to generate only today's attendance."];
        }
        if($group->state != "Active"){
            return ['error' => 'This group is not active.'];
        }
        try {
            //change $day to suit mysql datetime and set it's default value
            $attendanceDate = date("Y-m-d", strtotime($day));

            //get all the sessions from group timeline on the same day (normally it'll be only one day but I'm just checking something went wrong)
            $sessions   =   GroupsTimeline::where("group_id", "=", $group->id)
                                            ->where("day", "=", $attendanceDate)
                                            ->get();

            if(count($sessions) == 1){//Now everything is OK because there is only one session o the same day to the ame group
                //check if any attendace was generated for the same group today
                $selected_day_attendance = Attendance::where('session_id', '=', $sessions[0]->id)
                                                ->get();
                if(count($selected_day_attendance)>0){
                    return ['error' => 'The attendace has been already generated on this day.']; 
                }
                //get group students for attendance
                $group->attendanceStudents = $group->attendanceStudents;
                //check if there's any student in the group to generate attendance for
                if(count($group->attendanceStudents)<1){
                    return ['error' => 'There are no students in this group.']; 
                }
                //generating attendane for each student
                foreach ($group->attendanceStudents as $student) {
                    $attendance = new Attendance;
                    $attendance->course_id = $group->course_id;
                    $attendance->group_id = $group->id;
                    $attendance->level_id = $group->current_level_id;
                    $attendance->student_id = $student->user_id;
                    $attendance->session_id = $sessions[0]->id;
                    $attendance->day = $attendanceDate;
                    $attendance->creator_id = session()->get('user');
                    $attendance->updated_by = session()->get('user');
                    $attendance->save();
                }

                ############### change group's level if this attendance was for the last session ############### 
                //get the number of sessions with attendance
                $taken_attendance_for_level = Attendance::select('day', 'group_id', 'session_id', 'level_id')
                                                        ->with(['level_related_sessions' => function ($query)use ($group) {
                                                            $query->where('group_id', $group->id);
                                                        }])
                                                        ->where('group_id', '=', $group->id)
                                                        ->where('level_id', '=', $group->current_level_id)
                                                        ->groupBy('day', 'group_id', 'session_id', 'level_id')
                                                        ->get();
                $taken_attendance_for_level[0]->level_related_sessions;
                $sessions_and_attendance = [
                    "sessions"      => count($taken_attendance_for_level[0]->level_related_sessions),
                    "attendance"    => count($taken_attendance_for_level)
                ];
                
                if($sessions_and_attendance['sessions'] == $sessions_and_attendance['attendance']){//change group to next level if it's last session today
                    //get group's level order
                    $groups_level   = Level::select('id','level_order')->find($group->current_level_id);
                    $level_order    = $groups_level->level_order;
                    //get the next level of the same course
                    $next_level     = Level::select('id','level_order','course_id')
                                            ->where('course_id', '=', $group->course_id)
                                            ->where('level_order', '=', $level_order + 1)
                                            ->first();
                    if($next_level){
                        //change group's students levels
                        foreach ($group->attendanceStudents as $student) {
                            $course_user = CoursesUser::findOrFail($student->id);
                            $course_user->level_id =  $next_level->id;
                            $attendance->save();
                        }
                        //remove the index of attendance student to update the group columns (as it is a relationship not a column which will return an error of column not found)
                        //this is just to use the variable group instead of making another query to find the group then update it 
                        unset($group['attendanceStudents']);
                        $group->current_level_id = $next_level->id;
                        $group->session = "1";
                        $group->save();
                    }
                }elseif ($sessions_and_attendance['sessions'] > $sessions_and_attendance['attendance']){//add +1 to the group's session field
                    //remove the index of attendance student to update the group columns (as it is a relationship not a column)
                    //this is just to use the variable group instead of making another query to find the group then update it 
                    unset($group['attendanceStudents']);
                    $group->session = $group->session + 1;
                    $group->save();
                }
                return ['success' => 'The attendance was generated successfully.'];
            }elseif (count($sessions) > 1) {//There's something wrong as the same group has more than one session on the same day
                return ['error' => 'This group has two sessions on the chosen day.'];
            }elseif (count($sessions) < 1) {//There's something wrong as the group doesn't have any session today
                return ['error' => 'There are no sessions for this group on the chosen day.'];
            }

        } catch (\Exception $ex) {
            return ['error' => $ex->getMessage()];
            return ['error' => 'Something went wrong.'];
        }
    }

    /**
     * Generate a newly created attendance in storage.
     *
     * @param  \Illuminate\Http\Models\Group  $group
     * @param  \Illuminate\Http\Models\Group  $attendance
     * @param  String $state (the chosen attendace state)
     * @return \Illuminate\Http\Response
     */
    public function takeGroupAttendance(Group $group, Attendance $attendance, $state)
    {
        //check if the user has the ability to view the attendance
        if (!hasAbility(['take_groups_attendance'])) {
            abort(403);
        }
        try {
            ############################### <validation> ############################
                if($group->state != "Active"){
                    return ['error' => 'This group is not active.'];
                }
                if($group->id != $attendance->group_id){
                    return ['error' => 'There\'s something wrong with the attendance.'];
                }
                if(!in_array("$state", ['Attended', 'Apologized', 'Absent'])){
                    return ['error' => 'There\'s something wrong with the attendance.'];
                }
                if(strtotime($attendance->day) < strtotime(date("Y-m-d", time()))){
                    if(!hasAbility('edit_other_attendance')){
                        return["error" => "You are allwend to take only todays attendance."];
                    }
                }
                 /* get course and course user info to get the numbers of absence and ablogies times */
                $course_user            = CoursesUser::findOrFail($attendance->course_user->id);
                $course                 = Course::findOrFail($attendance->course_id); // this vairable will be used in absence below, too
                //start checking if the user's apology will be accepted because of apology times in a row or max abology times
                if ($state == "Apologized"){
                    #1 get the apology times in a row and max apology times from the course's info
                        $max_apology_times      = $course->max_apology_times;
                        $max_apology_in_a_row   = $course->max_apology_in_a_row;
                    #2 get the last (max_apology_in_a_row number) attendace of the student
                        $user_attendace_report  = Attendance::where('student_id' , '=' ,$attendance->student_id)
                                                            ->orderBy('day', 'desc')
                                                            ->limit($max_apology_in_a_row)
                                                            ->get();
                    #3 loop through atttendance to see if the student apologized in all of them so that the apology would be refused
                        $will_be_refused = true; 
                        foreach ($user_attendace_report as $attendance_day) {
                            /* if any of the days states wasn't "Absent" the student will not be expelled  */
                            if($attendance_day->state != "Apologized"){
                                $will_be_refused = false;
                            }
                        }
                    #4 refuse the student's apology if $will_be_refused = true and $max_absence_in_a_row is not 0
                        if(count($user_attendace_report) >= $max_apology_in_a_row){ // this is to avoid refusing the student's apology if he apologized in a row in all sessions but the number of sessions is fewer than $max_apology_in_a_row times
                            if($will_be_refused == true and $max_apology_in_a_row > 0){
                                return ["error" => "The apology got refused beacuse of reaching the apologies in a row limit."];
                            }
                        }
                    #5 refuse the student's apology if $course_user->absence_times >= $max_apology_times and $max_absence_times is not 0
                        if($course_user->apology_times >= $max_apology_times and $max_apology_times > 0){
                            return ["error" => "The apology got refused beacuse of reaching the maximum apologies times."];
                        }
                }
            ############################### </validation> ############################
            //messages to return at the end
            $messages = array();
            switch ($attendance->state) {
                case ''://if the current state is 'null' or 'attended', it will increase apologized or absent times in courses_users table if it was changed
                case 'Attended':
                    $attendance->state = $state;
                    $attendance->save();
                    switch ($state) {
                        case 'Absent':
                            //$course_user = CoursesUser::findOrFail($attendance->course_user->id);
                            $course_user->absence_times = $course_user->absence_times + 1;
                            $course_user->save();
                        break;
                        case 'Apologized':
                            $course_user->apology_times = $course_user->apology_times + 1;
                            $course_user->save();
                        break;
                    }
                break;
                case 'Absent'://if the current state is absent it will decrease if changed and if to apologized, apologized times wil increase +1
                    $attendance->state = $state;
                    $attendance->save();
                    switch ($state) {
                        case 'Apologized':
                            //$course_user = CoursesUser::findOrFail($attendance->course_user->id);
                            $course_user->apology_times = $course_user->apology_times + 1;
                            $course_user->absence_times = $course_user->absence_times - 1;
                            $course_user->save();
                        break;
                        case 'Attended':
                            //$course_user = CoursesUser::findOrFail($attendance->course_user->id);
                            $course_user->absence_times = $course_user->absence_times - 1;
                            $course_user->save();
                        break;
                    }
                break;
                case 'Apologized'://if the current state is apologized it will decrease if changed and if to absent, absent times wil increase +1
                    $attendance->state = $state;
                    $attendance->save();
                    switch ($state) {
                        case 'Absent':
                            //$course_user = CoursesUser::findOrFail($attendance->course_user->id);
                            $course_user->apology_times = $course_user->apology_times -1;
                            $course_user->absence_times = $course_user->absence_times + 1;
                            $course_user->save();
                        break;
                        case 'Attended':
                            //$course_user = CoursesUser::findOrFail($attendance->course_user->id);
                            $course_user->apology_times = $course_user->apology_times - 1;
                            $course_user->save();
                        break;
                    }
                break;
            }

            //start checking if the user will be expelled because of absense_times in a row or max absence times
            #1 get the absence times in a row and max absence times from the course's info
                $max_absence_times      = $course->max_absence_times;
                $max_absence_in_a_row   = $course->max_absence_in_a_row;
            #2 get the last (max_absence_in_a_row number) attendace of the student
                $user_attendace_report  = Attendance::where('student_id' , '=' ,$attendance->student_id)
                                                    ->orderBy('day', 'desc')
                                                    ->limit($max_absence_in_a_row)
                                                    ->get();
            if(count($user_attendace_report) >= $max_absence_in_a_row){ // this is to avoid expelling the student if he was absent in a row in all session but the number of sessions is fewer than $max_absence_in_a_row times
                #3 loop through atttendance to see if the student was absent in all of them so that it would be expelled
                    $will_be_expelled = true; 
                        foreach ($user_attendace_report as $attendance_day) {
                            /* if any of the days states wasn't "Absent" the student will not be expelled  */
                            if($attendance_day->state != "Absent"){
                                $will_be_expelled = false;
                            }
                        }
                    
                #4 expell student if  $will_be_expelled = true and $max_absence_in_a_row is not 0
                    if($will_be_expelled == true and $max_absence_in_a_row > 0){
                        $course_user->state = "expelled";
                        $course_user->save();
                        $messages['error'] = "The user has been expelled because of reaching the maximum absence times in a row.";
                        goto messages; //skip the check if maximum absence times ecause this steop already expelled him/her
                    }
            }
            #5 expell studnet if $max_absence_times = $course_user->absence_times and $max_absence_times is not 0
                if($course_user->absence_times >= $max_absence_times and $max_absence_times > 0){
                    $course_user->state = "expelled";
                    $course_user->save();
                    $messages['error'] = "The user has been expelled because of reaching the maximum absence times.";
                    goto messages; //skip the check if maximum absence times ecause this steop already expelled him/her
                }

            messages:
            $messages['success']='The attendance was updated successfully.';
            return $messages;
            
        } catch (\Exception $ex) {
            return ['error' => $ex->getMessage()];
            return ['error' => 'Something went wrong.'];
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Attendance  $attendance
     * @return \Illuminate\Http\Response
     */
    public function show(Attendance $attendance)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Attendance  $attendance
     * @return \Illuminate\Http\Response
     */
    public function edit(Attendance $attendance)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Attendance  $attendance
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Attendance $attendance)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Attendance  $attendance
     * @return \Illuminate\Http\Response
     */
    public function destroy(Attendance $attendance)
    {
        //
    }
}
