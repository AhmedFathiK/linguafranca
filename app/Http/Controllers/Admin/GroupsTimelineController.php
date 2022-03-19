<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Group;
use App\Models\GroupsDay;
use App\Models\GroupsTimeline;
use App\Models\Level;
use App\Models\SiteSetting;
use App\Models\User;
use DateTime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class GroupsTimelineController extends Controller
{

    protected $site_settings;
    public function __construct()
    {
        $this->site_settings = SiteSetting::first();
    }

    /**
     * Add a group day.
     *
     * @param  \App\Models\Group  $group
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function addGroupDay(Group $group, Request $request)
    {
        //check if the user has the ability to edit the groups timeline
        if (!hasAbility(['edit_group_timeline'])) {
            abort(403);
        }
        ############################### <validation of the form fields> ############################
            $rules = $this->getRules('AddGroupDays');
            $messages = $this->getMessages('AddGroupDays');
            $validator = Validator::make($request->all(), $rules, $messages);
            //avoid accesssing groups of branches that are different from the used one
            if($group->branch_id != session()->get("used_branch")){
                return ["error"=> "Group doesn't exist."];
            }
            if ($validator->fails()) {
                return $validator->errors();
            }
            $same_day = GroupsDay::where('group_day', '=', $request->groupdayspicker)
                ->where('group_id', '=', $group->id)
                ->count();
            if ($same_day > 0) {
                return ['error' => 'This day is already assigned to the group.'];
            }
            if (strtotime($request->time_from) >= strtotime($request->time_to)) {
                return ['error' => 'The starting time is ahead of or equal to the ending time.'];
            }
        ##############################</validation of the form fields>############################
        try {
            
            $group_day = new GroupsDay;
            $group_day->group_id    = $group->id;
            $group_day->group_day   = $request->groupdayspicker;
            $group_day->time_from   = $request->time_from;
            $group_day->time_to     = $request->time_to;
            $hours = (strtotime($group_day->time_to) - strtotime($group_day->time_from)) / 3600;
            $group_day->hours       = $hours;
            $group_day->created_by  = session()->get('user');
            $group_day->save();
            $group_day              = GroupsDay::with('creator')->find($group_day->id);
            $group_day->creator->fullname = $group_day->creator->fullname;
            return [
                'success' => 'The day was added successfully.',
                'data'    => $group_day
            ];
        } catch (\Exception $ex) {
            return $ex->getMessage();
            return ['error' => 'Something went wrong.'];
        }
    }
    /**
     * remove a group day.
     *
     * @param  \App\Models\Group  $group
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function removeGroupDay(Group $group, GroupsDay $day, Request $request)
    {
        //check if the user has the ability to edit the groups timeline
        if (!hasAbility(['edit_group_timeline'])) {
            return ["error" => "You don't have sufficient permissions to perform this action."];
        }
        if ($day->group->id != $group->id) {
            return ["error"=> "Group doesn't exist."];
        }
        //avoid accesssing groups of branches that are different from the used one
        if($group->branch_id != session()->get("used_branch")){
            return ["error"=> "Group doesn't exist."];
        }
        try {
            $day->delete();

            return [
                'success' => 'The day was removed successfully.',
            ];
        } catch (\Exception $ex) {
            //return $ex->getMessage();
            return ['error' => 'Something went wrong.'];
        }
    }

    /**
     * Display group's timeline.
     *
     * @param  \App\Models\Group  $group
     * @return \Illuminate\Http\Response
     */
    public function showTimeline(Group $group)
    {
        //check if the user has the ability to edit the groups timeline
        if (!hasAbility(['edit_group_timeline'])) {
            abort(403);
        }
        //avoid accesssing groups of branches that are different from the used one
        if($group->branch_id != session()->get("used_branch")){
            abort(404);
        }
        try {
            //update group's level and session
            $group->update_level_and_session;
            $group = Group::with('course')
                ->with('users')
                ->with('level')
                ->with('instructor')
                ->with('days')
                ->with('timeline')
                ->findOrFail($group->id);
            $instructors    =  User::where('role_id', '=', $this->site_settings->instructors_role_id)->get();
            return view('cp.groups.showGroupTimeline', compact('group', 'instructors'));
        } catch (\Exception $ex) {
            return ['error' => $ex->getMessage()];
            return ['error' => 'Something went wrong.'];
        }
    }

    /**
     * Display group's timeline via ajax for data tables.
     *
     * @param  $group (id)
     * @return \Illuminate\Http\Response
     */
    public function showTimelineAjax(Group $group)
    {
        //check if the user has the ability to edit the groups timeline
        if (!hasAbility(['edit_group_timeline'])) {
            return ["error" => "You don't have sufficient permissions to perform this action."];
        }
        //avoid accesssing groups of branches that are different from the used one
        if($group->branch_id != session()->get("used_branch")){
            return ["error"=> "Group doesn't exist."];
        }
        try {
            //update group's level and session
            $group->update_level_and_session;
            $group_timeline  =    GroupsTimeline::select("id", "created_by", "updated_by", "time_from", "time_to", "level_id", "group_day_id", "day", "notes")
                ->where('group_id', '=', $group->id)
                ->with('updated_user:id,first_name,surname')
                ->with('creator:id,first_name,surname')
                ->with('groupday')
                ->with('level')
                ->get();
            for ($i = 0; $i < count($group_timeline); $i++) {
                $group_timeline[$i]->date = strtotime($group_timeline[$i]->day);
                $group_timeline[$i]->updated_user->fullname = makeFullName($group_timeline[$i]->updated_user);
                $group_timeline[$i]->creator->fullname = makeFullName($group_timeline[$i]->creator);
            }
            return $group_timeline;
        } catch (\Exception $ex) {
            //return['error' => $ex->getMessage()];
            return ['error' => 'Something went wrong.'];
        }
    }

    /**
     * Generate group time line by the current level.
     *
     * @param  \App\Models\Group  $group
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function generateGroupTimeline(Request $request, Group $group, $type = "Auto")
    {
        //check if the user has the ability to edit the groups timeline
        if (!hasAbility(['edit_group_timeline'])) {
            abort(403);
        }
        if($group->state != "Active"){
            return ["error"=> "This group is not active."];
        }
        //avoid accesssing groups of branches that are different from the used one
        if($group->branch_id != session()->get("used_branch")){
            return ["error"=> "Group doesn't exist."];
        }
        try {
            //update group's level and session
            $group->update_level_and_session;
            //auto generate the group's level timeline
            if ($type == "Auto") {
                
                #1 check if the current session is the last one in the level to determine which level to generate timeline for (the current or the next)
                $level_timeline_session_num = GroupsTimeline::where('level_id', '=', $group->current_level_id)
                                                ->where('group_id', '=', $group->id)
                                                ->count();
                $targeted_level = null; // the id of the level that's going to be generated

                if ($level_timeline_session_num == 0) {//if current level has no sessions generated before, it will be the targeted level
                    $targeted_level = $group->current_level_id;

                }elseif ($level_timeline_session_num == $group->session) {//if current level sessions were all taken or todays is the last session of the level, next level will be the targeted one
                    
                    if($group->next_level){//if there is a next level, it will be the targeted level
                        $targeted_level = $group->next_level->id;
                    }else{ //if there's no next level, this means that the course has come to an end
                        return ["error" => "There are no more levels in this course."];
                    }
                }elseif($group->current_level_id == $group->course->last_level->id){
                    return ["error" => "The ongoing level is the last one in this course."];
                }else{
                    if($group->next_level){//if there is a next level, it will be the targeted level
                        $targeted_level = $group->next_level->id;
                    }else{ //if there's no next level, this means that the course has come to an end
                        return ["error" => "There are no more levels in this course."];
                    }
                }
                
                #1.1  check if there are any sessions to the targeted level
                $targeted_level_sessions_num = GroupsTimeline::where('level_id', '=', $targeted_level)
                                                            ->where('group_id', '=', $group->id)
                                                            ->count();
                if ($targeted_level_sessions_num > 0) {
                    return ["error" => "There is already a generated session or more of '" . Level::find($targeted_level)->name .  "'."];
                }
                
                #2 get group's level time
                $level_time = $group->course->level_time;
                #3 get the days of the group to loop through
                $days = $group->days;
                if (count($days) < 1) {
                    return ["error" => "Please add weekdays to the group."];
                }
                #4 get the the group timeline starting with the last day (DESC Order)
                $group_timeline = GroupsTimeline::where('group_id', '=', $group->id)
                    ->orderBy('day', 'desc')
                    ->get();
                #5 check whether there are any timeline sessions to determine the day we will start generating from 
                if (count($group_timeline) > 0) {
                    #5.1 start with the nearest day to the last day of the timeline, which is the first element in $group_timeline
                    $timeline_last_day = date("l", strtotime($group_timeline[0]->day));
                } else {
                    #5.1 start with the nearest day to the last day of the timeline, which is the first element in $group_timeline
                    $timeline_last_day = date("l", strtotime(now()));
                }
                #6 define an array with the week days in order to use it on getting the following weekday of the last 
                //session in the group timeline
                $weekdays = array("Saturday", "Sunday", "Monday", "Tuesday", "Wednesday", "Thursday", "Friday");
                #7 change group days laravel collection into a normal array with each day's index in the week 
                $group_days_array = array();
                foreach ($days as $key => $day) {
                    $group_days_array[array_search($day->group_day, $weekdays)] = [
                        'day'           => $day,
                        'indexOfWeek'   => array_search($day->group_day, $weekdays)
                    ];
                }
                #8 define an array in which the data of the nearest following weekday to the last generated session from the previous level
                $nearest_weekday['timeline_last_day_index'] = array_search($timeline_last_day, $weekdays); //index of the weekday the last session of the group's timeline 
                $nearest_weekday['same_day'] = null; //if the weekday is the same as timeline_last_day_index, it will be recorded here (it will be priority number 1)
                $nearest_weekday['ahead_day'] = null; //if the weekday is ahead of the timeline_last_day_index, it will be recorded here (it will be priority number 2)
                $nearest_weekday['behind_day'] = null; //if the weekday is behind the timeline_last_day_index, it will be recorded here (it will be priority number 3)

                #9 loop through $group_days_array to fill in data of $nearest_weekday
                foreach ($group_days_array as $group_day) {
                    $steps = $nearest_weekday['timeline_last_day_index'] - $group_day['indexOfWeek'];
                    if ($steps == 0 and count($group_days_array) == 1) { // if steps = 0 this means that this is the same week day as the one of the last timeline session, so if the group has only one day, it will be chosen. if not, it won't be chosen as ahead days will take priority
                        $nearest_weekday['same_day'] = $group_day;
                    } elseif ($steps < 0 and $steps > $nearest_weekday['ahead_day']) { //if steps are below 0, so the day is behind and we will get the farthest one to get first day of group days as this means that the last timeline sessions was on the last group weekday 
                        $nearest_weekday['ahead_day'] = $group_day;
                    } elseif ($steps > 0 and $steps > $nearest_weekday['behind_day']) { //if steps are above 0, so the day is ahead and we will get the nearest one to the last timeline session
                        $nearest_weekday['behind_day'] = $group_day;
                    }
                }
                #10 priorate the nearest days
                $new_level_start_day = null;
                if ($nearest_weekday['same_day']) {
                    $new_level_start_day = $nearest_weekday['same_day'];
                } elseif (!$nearest_weekday['same_day'] and $nearest_weekday['ahead_day']) {
                    $new_level_start_day = $nearest_weekday['ahead_day'];
                } elseif (!$nearest_weekday['same_day'] and !$nearest_weekday['ahead_day'] and $nearest_weekday['behind_day']) {
                    $new_level_start_day = $nearest_weekday['behind_day'];
                } else {
                    return ["error" => "Something went wrong!"];
                }
                #11 rearrange $group_days_array into a new array starting from new_level_start_day
                foreach ($group_days_array as $key => $day) {
                    if ($key != $new_level_start_day['indexOfWeek']) {
                        //advance until we get the last_day
                        next($group_days_array);
                    } else {
                        $first_day_added = false;
                        for ($i = 0; $i < count($group_days_array); $i++) {
                            if (!$first_day_added) {
                                $group_days_array_rearranged[$i] = current($group_days_array)['day'];
                                $first_day_added = true;
                            } else {
                                if (next($group_days_array)) {
                                    $group_days_array_rearranged[$i] = current($group_days_array)['day'];
                                } else {
                                    $group_days_array_rearranged[$i] = reset($group_days_array)['day'];
                                }
                            }
                        }
                    }
                }


                $Total_needed_days_hours = 0; //a variable that will be used to check compatibility between group days hours and level time
                #12 set a starting point to the repetition of each weekday in the level
                for ($x = 0; $x < count($group_days_array_rearranged); $x++) {
                    $group_days_array_rearranged[$x]->repetition = 0;
                }
                #13 loop the array of group days to infinite until checking 
                //if the hours of the days are suitable for level time
                for ($i = 1; $Total_needed_days_hours > -1; $i++) {
                    #13.1 loop through the group days
                    for ($x = 0; $x < count($group_days_array_rearranged); $x++) {
                        #13.2 sum the hours of all group days and put them in $Total_needed_days_hours
                        $Total_needed_days_hours += $group_days_array_rearranged[$x]->hours;
                        #13.3 count how many of this day we need
                        $group_days_array_rearranged[$x]->repetition += 1;
                        #13.4 if the sum of the group days until now reached the limit of
                        //level time so, I will break the loop because now it's all ok and we can add the timeline
                        if ($Total_needed_days_hours == $level_time) {
                            break;
                            #13.5 elseif the sum of the group days until now exceeded the limit of
                            //level time so, I will return and error that the times of grouup days and level time are not compatible
                        } elseif ($Total_needed_days_hours > $level_time) {
                            return ["error" => "The hours of the days are not suitable for the course's level time."];
                        }
                    }
                    #13.6 break from the infinte loop if the group days reached the limit of level time
                    if ($Total_needed_days_hours == $level_time) {
                        break;
                    }
                }
                #14  loop through group_days_array_rearranged to make a new array for the timeline sessions (with date of each day)
                $timeline_sessions = array(); #14.1 create the sessions array
                #14.2 get the last timeline session day to get the first group day after it, if the group is new and there are no timeline, "today" will be considered as a starting point

                if (count($group_timeline) > 0) {
                    $dateTime = DateTime::createFromFormat("d-m-Y", $group_timeline[0]->day);
                } else {
                    $dateTime = DateTime::createFromFormat("d-m-Y", date("d-m-Y", strtotime(now())));
                }
                foreach ($group_days_array_rearranged as $timeline_session) {
                    #14.3 get the next day of the last timeline day as explained in #14.2 and at the same 
                    //    time the starting point will be modified to this next day so that I get the folloing day after it and so on
                    $dateTime->modify("next " . $timeline_session->group_day);
                    #14.5 store session time stamp and day info in the timeline_sessions array
                    $timeline_sessions[strtotime($dateTime->format("Y-m-d"))] = [
                        'timestamp' =>  strtotime($dateTime->format("Y-m-d")),
                        'day_info'  =>  $timeline_session
                    ];
                    #14.6 then loop by the times of day repetition(that I got from the above loop see #13.3)
                    //Note: I will decrease one time from the repetition by starting from x=1 because
                    //the first element was already added by the line above 
                    for ($x = 1; $x < $timeline_session->repetition; $x++) {
                        #14.7 add a week to the last add day... starting from the next day that we got above
                        //and so I can get the dates of the day in the next weeks according the the number of repetition 
                        $day_timestamp_next_week = end($timeline_sessions)['timestamp'] + (3600 * 24 * 7);
                        $timeline_sessions[$day_timestamp_next_week] = [
                            'timestamp' =>  $day_timestamp_next_week,
                            'day_info'  =>  $timeline_session
                        ];
                    }
                }
                #15 sort the sessions to be added to the Database ordered y date
                sort($timeline_sessions);
                #16 finally loop to add the timeline sessions into database
                //by changing the days time stamps into readable dates to the MYSQL datetime field
                foreach ($timeline_sessions as $session) {
                    $session['timestamp'] = date("Y-m-d H:i:s", $session['timestamp']);
                    $timeline = new GroupsTimeline;
                    $timeline->group_id         = $group->id;
                    $timeline->instructor_id    = $group->instructor_id;
                    $timeline->day              = $session['timestamp'];
                    $timeline->group_day_id     = $session['day_info']->id;
                    $timeline->level_id         = $targeted_level;
                    $timeline->hours            = $session['day_info']->hours;
                    $timeline->deducted_minutes = 0;
                    $timeline->net_hours        = $session['day_info']->hours;
                    $timeline->time_from        = $session['day_info']->time_from;
                    $timeline->time_to          = $session['day_info']->time_to;
                    $timeline->notes            = "";
                    $timeline->updated_by       = session()->get('user');
                    $timeline->created_by       = session()->get('user');
                    $timeline->save();
                }

                return [
                    'success' => 'The level timeline was generated successfully.'
                ];
                //Manual addition to timeline sessions
            } else if ($type == "Manual") {
                ############################### <validation of the form fields> ############################
                $rules = $this->getRules('AddAndUpdateTimelineDays', ['course_id' => $group->course->id]);
                $messages = $this->getMessages('AddAndUpdateTimelineDays');
                $validator = Validator::make($request->all(), $rules, $messages);
                if ($validator->fails()) {
                    return $validator->errors();
                }
                $level_timeline_day = GroupsTimeline::where('group_id', '=', $group->id)->whereDate('day', '=', date("Y-m-d", strtotime($request->timelineday)))->count();
                if ($level_timeline_day > 0) {
                    return ["error" => "There's a session on the same day for this group."];
                }
                if (strtotime($request->timelinedayfrom) >= strtotime($request->timelinedayto)) {
                    return ['error' => 'The starting time is ahead of or equal to the ending time.'];
                }
                ##############################</validation of the form fields>############################
                //get the days of the group to loop through
                $days = $group->days;
                $selectedWeekDay = date("l", strtotime($request->timelineday));
                //loop through group days
                //array to store each the (hours and group_day_id) of the new day
                $day_data = array();
                for ($i = 0; $i < count($days); $i++) {
                    //get the day hours
                    if ($days[$i]->group_day == $selectedWeekDay) {
                        $day_data[$days[$i]->group_day]['time_to'] = $days[$i]->time_to;
                        $day_data[$days[$i]->group_day]['time_from'] = $days[$i]->time_from;
                        $day_data[$days[$i]->group_day]['hours'] = $days[$i]->time_to;
                        $day_data[$days[$i]->group_day]['dayid'] = $days[$i]->id;
                    }
                }
                $hours = (strtotime($request->timelinedayto) - strtotime($request->timelinedayfrom)) / 3600;
                //prevent setting a session with time that exceeds the main session time on the group day 
                /*
                $group_day_hours = (strtotime($day_data[$selectedWeekDay]['time_to']) - strtotime($day_data[$selectedWeekDay]['time_from'])) / 3600;
                if ($net_hours > $group_day_hours) { //I commented this for now as I need it to be flexible
                    return ["error" => "This session's time exceeds the main time on the group day."];
                } */
                $timeline = new GroupsTimeline;
                $timeline->group_id         = $group->id;
                $timeline->instructor_id    = $group->instructor_id;
                $timeline->day              = date("Y-m-d H:i:s", strtotime($request->timelineday));
                $timeline->group_day_id     = $day_data[$selectedWeekDay]['dayid'];
                $timeline->level_id         = $request->session_level;
                $timeline->hours            = $hours;
                $timeline->deducted_minutes = 0;
                $timeline->net_hours        = $hours;
                $timeline->time_from        = $request->timelinedayfrom;
                $timeline->time_to          = $request->timelinedayto;
                $timeline->notes            = $request->session_notes;
                $timeline->updated_by       = session()->get('user');
                $timeline->created_by       = session()->get('user');
                $timeline->save();
            }
            return [
                'success' => 'The session was created successfully.'
            ];
        } catch (\Exception $ex) {
            return ['error' => $ex->getMessage()];
            return ['error' => 'Something went wrong.'];
        }
    }

    /**
     * Update a session of a group's timeline.
     *
     * @param  \App\Models\Group  $group
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function updateGroupTimeline(Request $request, Group $group, GroupsTimeline $session)
    {
        //check if the user has the ability to edit the groups timeline
        if (!hasAbility(['edit_group_timeline'])) {
            abort(403);
        }
        //check the link if the group is that of the timeline session
        if ($session->group_id != $group->id) {
            abort(404);
        }
        ############################### <validation of the form fields> ############################
            $rules = $this->getRules('AddAndUpdateTimelineDays', ['course_id' => $group->course->id]);
            $messages = $this->getMessages('AddAndUpdateTimelineDays');
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return $validator->errors();
            }
            //get any session on the same day (exclude this session == get only any other sessions)
            $level_timeline_day = GroupsTimeline::where('group_id', '=', $group->id)
                ->where('id', '!=', $session->id)
                ->whereDate('day', '=', date("Y-m-d", strtotime($request->timelineday)))
                ->count();
            //check if any other session exists on the same date, will throw an error
            if ($level_timeline_day > 0) {
                return ["error" => "There's a session on the same day for this group."];
            }
            //check if the from_time is ahead or equal to To_time, will throw an error
            if (strtotime($request->timelinedayfrom) >= strtotime($request->timelinedayto)) {
                return ['error' => 'The starting time is ahead of or equal to the ending time.'];
            }
        ##############################</validation of the form fields>############################
        try {
            //update group's level and session
            $group->update_level_and_session;
            
            //get the days of the group to loop through
            $days = $group->days;
            $selectedWeekDay = date("l", strtotime($request->timelineday));
            //loop through group days
            //array to store each the (hours and group_day_id) of the new day
            $day_data = array();
            for ($i = 0; $i < count($days); $i++) {
                //get the day hours
                if ($days[$i]->group_day == $selectedWeekDay) {
                    $day_data[$days[$i]->group_day]['time_to'] = $days[$i]->time_to;
                    $day_data[$days[$i]->group_day]['time_from'] = $days[$i]->time_from;
                    $day_data[$days[$i]->group_day]['hours'] = $days[$i]->time_to;
                    $day_data[$days[$i]->group_day]['dayid'] = $days[$i]->id;
                }
            }
            $hours = (strtotime($request->timelinedayto) - strtotime($request->timelinedayfrom)) / 3600;
            //prevent setting a session with time that exceeds the main session time on the group day 
            /*             
            $group_day_hours = (strtotime($day_data[$selectedWeekDay]['time_to']) - strtotime($day_data[$selectedWeekDay]['time_from'])) / 3600;
            if ($net_hours > $group_day_hours) { //I commented this for now as I need it to be flexible
                return ["error" => "This session's time exceeds the main time on the group day."];
            } */
            $session->day              = date("Y-m-d H:i:s", strtotime($request->timelineday));
            $session->group_day_id     = $day_data[$selectedWeekDay]['dayid'];
            $session->level_id         = $request->session_level;
            $session->hours            = $hours;
            $session->net_hours        = $hours - ($session->deducted_minutes / 60);
            $session->time_from        = $request->timelinedayfrom;
            $session->time_to          = $request->timelinedayto;
            $session->notes            = $request->session_notes;
            $session->updated_by       = session()->get('user');
            $session->save();
            return [
                'success' => 'The session was updated successfully.'
            ];
        } catch (\Exception $ex) {
            return  ['error' => $ex->getMessage()];
            return ['error' => 'Something went wrong.'];
        }
    }



    /**
     * remove a timeline session.
     *
     * @param  \App\Models\Group  $group
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function deleteGroupTimelineSession(Group $group, GroupsTimeline $session, Request $request)
    {
        //check if the user has the ability to edit the groups timeline
        if (!hasAbility(['edit_group_timeline'])) {
            abort(403);
        }
        if ($session->group->id != $group->id) {
            abort(404);
        }
        try {
            $session->delete_all();
            //update group's level and session
            $group->update_level_and_session;
            return [
                'success' => 'The session was removed successfully.',
            ];
        } catch (\Exception $ex) {
            //return $ex->getMessage();
            return ['error' => 'Something went wrong.'];
        }
    }

    /**
     * Display instructors sessions
     *
     * @return an array of instructor's timeline sessions (ajax or view)
     */
    public function showInstructorsSessions($from = null, $to = null)
    {
        //check permissions
        if (!hasAbility(['view_instructors_sessions'])) {
            abort(403);
        }
        try {
            $site_settings  =   SiteSetting::first();
            //get all the instructors (depending on the role selected in the site settings)
            $instructors    =   User::select("id", "role_id", "first_name", "surname")
                ->where('role_id', '=', $site_settings->instructors_role_id)
                ->get();
            //get only the instructors who have sessions (depending on the role selected in the site settings)
            $instructors_with_sessions    =   User::select("id", "role_id", "first_name", "surname")
                ->where('role_id', '=', $site_settings->instructors_role_id)
                ->has("sessions")
                ->get();
            //get only the instructors who have sessions (depending on the role selected in the site settings)
            $updated_by_users    =   GroupsTimeline::select("updated_by")
                ->distinct()
                ->with("updated_user:id,first_name,surname")
                ->get();
            //get all the groups that have at least one session
            $groups = Group::has('timeline')->get();
            //put the abilities in an array in order not to use the function "hasAbility" a lot 
            //and reduce queries especially in loops
            $hasAbility['edit_instructors_sessions']       = hasAbility('edit_instructors_sessions');
            return view("cp.users.viewInstructorsSessions", compact('instructors', 'instructors_with_sessions', 'updated_by_users', 'groups', 'hasAbility'));
            
        } catch (\Exception $ex) {
            //return $ex->getMessage();
            return ['error' => 'Something went wrong.'];
        }
    }    
    
    /**
     * Display instructors sessions
     *
     * @return an array of instructor's timeline sessions (ajax or view)
     */
    public function showInstructorsSessionsAjax($from = null, $to = null)
    {
        //check permissions
        if (!hasAbility(['view_instructors_sessions'])) {
            abort(403);
        }
        try {
            //get sessions info for ajax
            if ($from and $to) { //if the link has a time filter
                $sessions  =    GroupsTimeline::select("id", "updated_by", "instructor_id", "hours", "deducted_minutes", "net_hours", "group_id", "group_day_id", "day", "notes")
                    ->whereDate('day', '>=', $from)
                    ->whereDate('day', '<=', $to)
                    ->with('updated_user:id,first_name,surname')
                    ->with('instructor:id,first_name,surname')
                    ->with('groupday')
                    ->with('level')
                    ->with('group:id,name')
                    ->get();
            } else { //if the link doesn't have a time filter
                $sessions  =    GroupsTimeline::select("id", "updated_by", "instructor_id", "hours", "deducted_minutes", "net_hours", "group_id", "group_day_id", "day", "notes")
                    ->with('updated_user:id,first_name,surname,suspended')
                    ->with('instructor:id,first_name,surname,suspended')
                    ->with('groupday')
                    ->with('level')
                    ->with('group:id,name')
                    ->get();
            }

            if (count($sessions) > 0) {
                for ($i = 0; $i < count($sessions); $i++) {
                    $sessions[$i]->date = strtotime($sessions[$i]->day);
                    $sessions[$i]->updated_user->fullname = makeFullName($sessions[$i]->updated_user);
                    $sessions[$i]->instructor->fullname = makeFullName($sessions[$i]->instructor);
                    $sessions[$i]->updated_user->suspended_class =  suspendedClass($sessions[$i]->updated_user);
                    $sessions[$i]->instructor->suspended_class =  suspendedClass($sessions[$i]->instructor);
                }
            }

            return $sessions;
            
        } catch (\Exception $ex) {
            //return $ex->getMessage();
            return ['error' => 'Something went wrong.'];
        }
    }

    /**
     * Update a session of a group's timeline (in instructors session page).
     *
     * @param  \App\Models\Group  $group
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function updateInstructorsession(Request $request, Group $group, GroupsTimeline $session)
    {
        //check if the user has the ability to edit the groups timeline
        if (!hasAbility(['edit_group_timeline'])) {
            abort(403);
        }
        //check the link if the group is that of the timeline session
        if ($session->group_id != $group->id) {
            abort(404);
        }
        try {
            //update group's level and session
            $group->update_level_and_session;
            ############################### <validation of the form fields> ############################
            $rules      = $this->getRules('updateInstructorsession', ['group_id' => $group->id]);
            $messages   = $this->getMessages('updateInstructorsession');
            $validator  = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return $validator->errors();
            }
            ##############################</validation of the form fields>############################
            
            $session->instructor_id    = $request->session_instructor;
            $session->hours            = $request->hours;
            $session->net_hours        = $request->hours - ($request->deducted_minutes / 60);
            $session->deducted_minutes = $request->deducted_minutes;
            $session->notes            = $request->session_notes;
            $session->updated_by       = session()->get('user');
            $session->save();
            return [
                'success' => 'The session was updated successfully.'
            ];
        } catch (\Exception $ex) {
            //return ['error' => $ex->getMessage()];
            return ['error' => 'Something went wrong.'];
        }
    }
        /**
     * Get the forms validation rules by method name.
     *
     * @param    $methodName
     * @return \Illuminate\Http\Response
     */
    protected function getRules($methodName, $info = null)
    {
        switch ($methodName) {
            case "AddGroupDays":
                $weekdays = [
                    'Saturday',
                    'Sunday',
                    'Monday',
                    'Tuesday',
                    'Wednesday',
                    'Thursday',
                    'Friday',
                ];
                $rules = [
                    "groupdayspicker" => ['required', Rule::in($weekdays)],
                    "time_from" => "required|date_format:H:i",
                    "time_to" => "required|date_format:H:i"
                ];
                return $rules;
                break;
            case "AddAndUpdateTimelineDays":
                $rules = [
                    "timelineday"       =>  ['required', 'date_format:d-M-Y'],
                    "timelinedayfrom"   =>  "required|date_format:h A",
                    "timelinedayto"     =>  "required|date_format:h A",
                    "session_level"       =>  [
                                            'required',
                                            'numeric',
                                            Rule::exists('levels','id')->where(function($query) use ($info) {
                                                $query->where('course_id', '=', $info['course_id']);
                                            })],
                    "session_notes"     =>  'max:200',
                ];
                return $rules;
                break;
            case "updateInstructorsession":
                $rules = [
                    "session_instructor"        =>  [
                                                    'required',
                                                    Rule::exists('users','id')->where(function($query){
                                                        $query->where('role_id', '=', $this->site_settings->instructors_role_id);
                                                })],
                    "hours"           =>  "required|numeric",
                    "deducted_minutes"             =>  "required|numeric",
                    "session_notes"               =>  'max:950',
                ];
                return $rules;
                break;
            case "ChangeStudentCourseGroup":
                $rules = [
                    'user'          => [
                        Rule::exists('user', 'id')->where(function ($query) use ($info) {
                            $query->where('suspended', '=', '0');
                        })
                    ],
                    'course'        => 'required|exists:courses_users,id',
                    'group'         => [
                        "required",
                        Rule::exists('groups', 'id')->where(function ($query) use ($info) {
                            $query->where('course_id', '=', $info['user_enrolment']->course_id);
                        })
                    ],
                ];
                if ($info['type'] == "paid") {
                    $rules['paid_money'] = 'required|numeric|min:0';
                }
                return $rules;
                break;
        }
    }

    /**
     * Get the forms validation messages by method name.
     *
     * @param    $methodName
     * @return \Illuminate\Http\Response
     */
    protected function getMessages($methodName)
    {
        switch ($methodName) {
            case "AddGroupDays":
                return $messages = [
                    'groupdayspicker.required'      => 'Please select a day',
                    'groupdayspicker.in'            => 'The day you selected is not valid',
                    'time_from.required'            => 'Please specify a starting time.',
                    'time_from.date_format'         => 'The starting time format is not valid.',
                    'time_to.required'              => 'Please specify an ending time.',
                    'time_to.date_format'           => 'The ending time format is not valid.',
                ];
                break;
            case "AddAndUpdateTimelineDays":
                return $messages = [
                    'timelineday.required'          => 'Please select a day',
                    'timelineday.date_format'       => 'The date you selected is invalid.',
                    'timelinedayfrom.required'      => 'Please select the (from) time.',
                    'timelinedayfrom.date_format'   => 'The (from) time you entered is invalid.',
                    'timelinedayto.required'        => 'Please select the (to) time.',
                    'timelinedayto.date_format'     => 'The (to) time you entered is invalid.',
                    'group_level.required'          => 'Please select the level.',
                    'group_level.exists'            => 'The level you selected doesn\'t exist in the group\'s course.',
                    'session_notes.max'             => 'A note should be maximum 200 characters long.',
                ];
                break;
            case "updateInstructorsession":
                return $messages = [
                    'session_instructor.required'   => 'Please select an instructor.',
                    'session_instructor.exists'     => 'The selected user is not an instructor.',
                    'hours.required'                => 'Please set the session\'s hours.',
                    'hours.numeric'                 => 'The session\'s hours value is invalid.',
                    'deducted_minutes.required'     => 'Please set the deducted minutes.',
                    'deducted_minutes.numeric'      => 'The deducted minutes value is invalid.',
                    'session_notes.max'             => 'The notes field can be maximum 900 characters long.',
                ];
                break;
            case "ChangeStudentCourseGroup":
                return $messages = [
                    'user.exists'                   => 'This student is suspended.',
                    'course.required'               => 'Please select a course.',
                    'group.required'                => 'Please select a group.',
                    'group.exists'                  => 'The group you selected is invalid.',
                    'paid_money.required'           => 'The paid money shouldn\'t be empty.',
                    'paid_money.min'                => 'The paid money should be at least 0.',
                    'paid_money.numeric'            => 'The paid money value is invalid.',
                ];
                break;
        }
    }
}
