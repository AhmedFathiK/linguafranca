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
    public function index($ajax = null)
    {
        //check if the user has the ability to view the attendance
        if (!hasAbility(['view_groups_attendance'])) {
            abort(403);
        }
        try {
            if($ajax == "ajax"){
                return [];
            }else{
                $site_settings = $this->site_settings;
                $group = null;
                $hasAbility['take_groups_attendance'] = hasAbility('take_groups_attendance');
                $hasAbility['edit_old_attendance'] = hasAbility('edit_old_attendance');
                return view('cp.groups.showGroupAttendance', compact('group','site_settings','hasAbility'));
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
    public function showGroupAttendance(Group $group)
    {
        //check if the user has the ability to view the attendance
        if (!hasAbility(['view_groups_attendance'])) {
            abort(403);
        }
        //avoid accesssing groups of branches that are different from the used one
        if($group->branch_id != session()->get("used_branch")){
            abort(404);
        }
        try {
            //update group's level and session
            $group->update_level_and_session;
            if ($group) {
                //add required attriutes using eager load (with)
                $group =   Group::with('instructor:id,first_name,surname')
                    ->with('users')
                    ->with('days')
                    ->with('timeline:group_id,day')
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

                //put all groups generated timeline in one array for datepicker filter
                $generated_sessions = [];
                if($group->timeline){
                    foreach ($group->timeline as $session) {
                        $generated_sessions[] = date("Y-m-d", strtotime($session->day));
                    }
                }
                $site_settings = $this->site_settings;
                $hasAbility['take_groups_attendance'] = hasAbility('take_groups_attendance');
                $hasAbility['edit_old_attendance'] = hasAbility('edit_old_attendance');
                return view('cp.groups.showGroupAttendance', compact('group','generated_sessions', 'site_settings','hasAbility'));
            }
        } catch (\Exception $ex) {
            //return ['error' => $ex->getMessage()];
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
            return ["error" => "You don't have sufficient permissions to perform this action."];
        }
        //avoid accesssing groups of branches that are different from the used one
        if($group->branch_id != session()->get("used_branch")){
            abort(404);
        }
        try {
            //update group's level and session
            $group->update_level_and_session;
            if($day){
                $date= date("Y-m-d", strtotime($day));
                $attendance = Attendance::where('group_id', '=', $group->id)
                                        ->where('day', '=', $date)
                                        ->get();
                $attendance->append("course_user");
            }else{
                $attendance = Attendance::where('group_id', '=', $group->id)
                                    ->where('day', '=', date("Y-m-d"))
                                    ->get();
                $attendance->append("course_user");
            }
            
            foreach ($attendance as $student) {
                $student->course_user->student->fullName = $student->course_user->student->fullName;
            }
            return $attendance;
        } catch (\Exception $ex) {
            throw $ex;
            return ['error' => $ex->getMessage()];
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
            return ["error" => "You don't have sufficient permissions to perform this action."];
        }
        //avoid accesssing groups of branches that are different from the used one
        if($group->branch_id != session()->get("used_branch")){
            abort(404);
        }
        //check if the user has ability
        if(!hasAbility('edit_old_attendance') and date("Y-m-d", strtotime($day)) != date("Y-m-d")){
            return["error" => "You are allowed to generate the attendance of only today."];
        }
        if(strtotime($day) > strtotime(date("Y-M-d"))){
            return["error" => "This is an upcoming session."];
        }
        if($group->state != "Active"){
            return ['error' => 'This group is not active.'];
        }
        try {
            //update group's level and session
            $group->update_level_and_session;
            //change $day to suit mysql datetime and set it's default value
            $attendanceDate = date("Y-m-d", strtotime($day));

            //get all the sessions from group timeline on the same day (normally it'll be only one day but I'm just checking something went wrong)
            $sessions   =   GroupsTimeline::where("group_id", "=", $group->id)
                                            ->where("day", "=", $attendanceDate)
                                            ->get();

            if(count($sessions) == 1){//Now everything is OK because there is only one session of the same day to the same group
                //check if any attendace was generated for the same group today
                $selected_day_attendance = Attendance::where('session_id', $sessions[0]->id)
                                                ->get();
                //get group students for attendance
                $group->attendanceStudents = $group->attendanceStudents;

                //check if there's any student in the group to generate attendance for
                if(count($group->attendanceStudents)<1){
                    return ['error' => 'There are no students in this group.']; 
                }
                
                //if the attendance was generated before
                if(count($selected_day_attendance)>0){
                    //find if there are newly added students to the group after the first generation of the attendance
                    if(count($selected_day_attendance) == count($group->attendanceStudents)){
                        return ['error' => 'The attendace has been already generated on this day.']; 
                    }
                    
                    $selected_day_attendance_students_ids_collection = collect($selected_day_attendance)->pluck("student_id")->toArray();
                    $group_attendance_students_ids_collection = collect($group->attendanceStudents)->pluck("user_id")->toArray();
                    $new_students_ids = array_diff($group_attendance_students_ids_collection, $selected_day_attendance_students_ids_collection);
                    //generating attendane for each new student
                    foreach ($new_students_ids as $student_id) {
                        $attendance = new Attendance;
                        $attendance->course_id = $group->course_id;
                        $attendance->group_id = $group->id;
                        $attendance->level_id = $group->current_level_id;
                        $attendance->student_id = $student_id;
                        $attendance->session_id = $sessions[0]->id;
                        $attendance->day = $attendanceDate;
                        $attendance->creator_id = session()->get('user');
                        $attendance->updated_by = session()->get('user');
                        $attendance->save();
                    }
                }else{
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
            return ["error" => "You don't have sufficient permissions to perform this action."];
        }
        //avoid accesssing groups of branches that are different from the used one
        if($group->branch_id != session()->get("used_branch")){
            abort(404);
        }
        try {
            //update group's level and session
            $group->update_level_and_session;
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

                //check if the selected attendance is of an old session
                if(strtotime($attendance->day) < strtotime(date("Y-m-d", time()))){
                    if(!hasAbility('edit_old_attendance')){
                        return["error" => "You are allowed to change the attendance of only today."];
                    }
                }

                //check if the selected attendance is of an upcoming session
                if(strtotime($attendance->day) > strtotime(date("Y-m-d", time()))){
                    return["error" => "This is an upcoming session."];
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
                        $user_attendace_report  = Attendance::where('student_id', $attendance->student_id)
                                                            ->orderBy('day', 'desc')
                                                            ->limit($max_apology_in_a_row)
                                                            ->get();
                    #3 loop through atttendance to see if the student apologized in all of them so that the apology would be refused
                        $will_be_refused = true; 
                        foreach ($user_attendace_report as $attendance_day) {
                            /* if any of the days states wasn't "Apologized" the student apology will not be accepted  */
                            if($attendance_day->state != "Apologized"){
                                $will_be_refused = false;
                            }
                        }
                    #4 refuse the student's apology if $will_be_refused = true and $max_absence_in_a_row is not 0
                        if(count($user_attendace_report) >= $max_apology_in_a_row){ // this is to avoid refusing the student's apology if he apologized in a row in all sessions but the number of sessions is fewer than $max_apology_in_a_row times
                            if($will_be_refused == true and $max_apology_in_a_row > 0 and $course_user->apology_times > $max_apology_in_a_row){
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
            #1 get the max absence times in a row and max absence times from the course's info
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
                    if($will_be_expelled == true and $max_absence_in_a_row > 0 and $course_user->absence_times >= $max_absence_in_a_row){
                        $course_user->state = "expelled";
                        $course_user->group_id = null;
                        $course_user->save();
                        $messages['error'] = "The user has been expelled because of reaching the maximum absence times in a row.";
                        goto messages; //skip the check if maximum absence times ecause this steop already expelled him/her
                    }
            }
            #5 expell studnet if $max_absence_times = $course_user->absence_times and $max_absence_times is not 0
                if($course_user->absence_times >= $max_absence_times and $max_absence_times > 0){
                    $course_user->state = "expelled";
                    $course_user->group_id = null;
                    $course_user->save();
                    $messages['error'] = "The user has been expelled because of reaching the maximum absence times.";
                    goto messages; //skip the check if maximum absence times ecause this steop already expelled him/her
                }
                
            //check if the student reached his last session in his reserved course
            if ($group->level->level_order == $course_user->max_level->level_order) {
                $last_session = GroupsTimeline::where('group_id', $group->id)
                                                ->orderBy('day', 'desc')
                                                ->first();
                if($last_session){
                    if(strtotime($last_session->day) <= strtotime(date("Y-M-d"))){
                        $course_user->state = "finished";
                        $course_user->group_id = null;
                        $course_user->save();
                        $messages['info'] = "The user has finished his course.";
                    }
                }
            }elseif ($group->level->level_order > $course_user->level->level_order) { //in case student exceeded his his reserved level accidentally 
                $course_user->state = "finished";
                $course_user->group_id = null;
                $course_user->save();
                $messages['info'] = "The user has finished his course.";
            }

            messages:
            $messages['success']='The attendance was updated successfully.';
            return $messages;
            
        } catch (\Exception $ex) {
            return ['error' => $ex->getMessage()];
            return ['error' => 'Something went wrong.'];
        }
    }

}
