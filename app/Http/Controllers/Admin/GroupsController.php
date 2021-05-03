<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CoursesUser;
use App\Models\FinancialTransaction;
use App\Models\Group;
use App\Models\GroupsDay;
use App\Models\GroupsTimeline;
use App\Models\Receipt;
use App\Models\SiteSetting;
use App\Models\User;
use DateTime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class GroupsController extends Controller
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
    public function index(Course $course = null)
    {
        //check if the user has the ability to view the groups
        if (!hasAbility(['view_groups'])) {
            //return error if the user doesn't have the ability to view groups
            abort(403);
        }
        try {
            //View all the groups if the user has the ability to view them 
            $groups         =  Group::with('creator')->with('course')->with('instructor')->orderBy('id', 'ASC')->get();
            $courses        =  Course::select('id', 'name')
                ->with('levels:id,name,course_id')
                ->orderBy('id', 'ASC')
                ->get();
            $instructors    =  User::where('role_id', '=', $this->site_settings->instructors_role_id)->get();
            //put the abilities in an array in order not to use the function "hasAbility" a lot 
            //and reduce queries especially in loops
            $hasAbility['edit_groups']              = hasAbility('edit_groups');
            $hasAbility['add_groups']               = hasAbility('add_groups');
            $hasAbility['delete_groups']            = hasAbility('delete_groups');
            $hasAbility['edit_group_timeline']      = hasAbility('edit_group_timeline');
            $hasAbility['view_group_users']         = hasAbility('view_group_users');
            $index = 1;

            return view('cp.groups.viewGroups', compact('groups', 'index', 'hasAbility', 'courses', 'instructors'));
        } catch (\Exception $ex) {
            //return ['error' => $ex->getMessage()];
            return ['error' => 'Something went wrong.'];
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Course $course)
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //check if the user has the ability to add groups
        if (!hasAbility(['add_groups'])) {
            abort(403);
        }
        try {
            ############################### <validation of the form fields> ############################
            $rules = $this->getRules('storeAndUpdate', ['course' => $request->group_course]);
            $messages = $this->getMessages('storeAndUpdate');
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return $validator->errors();
            }
            ##############################</validation of the form fields>############################
            $group = new Group;
            $group->name                = $request->group_name;
            $group->description         = $request->group_description;
            $group->instructor_id       = $request->group_instructor;
            $group->course_id           = $request->group_course;
            $group->capacity            = $request->group_capacity;
            $group->current_level_id    = $request->group_level;
            $group->session   = "1";
            $group->attendance   = "0";
            $group->last_attendance   = "0";
            $group->state               = $request->group_state;
            $group->creator_id   = session()->get('user');
            $group->save();
            $groupdata = Group::with('creator')
                ->with('instructor')
                ->with('level')
                ->with('course')
                ->find($group->id);
            $groupdata->remaining = $group->remaining;
            return [
                "success" => "The group was created successfully.",
                "data" => $groupdata
            ];
        } catch (\Exception $ex) {
            //return $ex->getMessage();
            return ['error' => 'Something went wrong.'];
        }
    }

    /**
     * Change student's group in a course.
     *
     * @return \Illuminate\Http\Response
     */
    public function ChangeStudentCourseGroup(Request $request, CoursesUser $user, $type = "paid")
    {
        //check permissions
        if (!hasAbility(['change_student_course_level'])) {
            abort(403);
        }
        try {
            ############################### <validation of the form fields> ############################
            $rules = $this->getRules('ChangeStudentCourseGroup', [
                "user_enrolment" =>  $user, //Pass the user enrolment details with the rules
                "group_id"  =>  $request->group, //to check if the selected group belongs to the course
                "type"  =>  $type, //to adapt the validation fields to the type
            ]);
            //push the user id in the request so that it can be checked and validated if it is suspended
            $request->user = $user->id;
            $messages = $this->getMessages('ChangeStudentCourseGroup');
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return $validator->errors();
            }
            if ($type == "paid") {
                $site_settings = SiteSetting::first();
                if ($request->paid_money > $site_settings->change_group_price) {
                    return ["error" => "The paid money is more than the cost."];
                }
            }

            ##############################</validation of the form fields>############################

            ##############################<Update_the_data>############################
            //get the current group to use it in the rollback process if an error happened
            $current_group = $user->group_id;
            //change the group
            $user->group_id = $request->group;
            $user->save();
            //check if the process needs money, so I add a receipt and a transaction
            $receipt  = new Receipt;
            $transaction = new FinancialTransaction;
            if ($type == "paid") {
                //check the price in the settings
                if ($site_settings->change_group_price > 0) { // if the price of the process is greater than 0, a receipt will be made and its link will be returned 
                    //prevent 0 paid when the process is not free
                    if ($request->paid_money == 0) {
                        return ["error" => "Paid money can't be \"0\"."];
                    }
                    //add the receipt
                    $receipt->student_id = $user->user_id;
                    $receipt->title = 'Changed group of "' . $user->course->name . '" course.';
                    $receipt->course_id = $user->course_id;
                    $receipt->cost = $site_settings->change_level_price;
                    $receipt->paid = $request->paid_money;
                    $receipt->voucher = 0;
                    $receipt->remaining = $receipt->cost - $receipt->paid;
                    $receipt->creator_id = session()->get("user");
                    $receipt->updated_by = session()->get("user");
                    $receipt->save();

                    //add the transaction
                    $transaction->amount        = $request->paid_money;
                    $transaction->description   = "Group Change";
                    $transaction->in_out   = "Opt-in";
                    $transaction->receipt_id   = $receipt->id;
                    $transaction->creator_id = session()->get("user");
                    $transaction->save();
                    return [
                        "success" => "The student's group was changed sucessfully.",
                        "receipt_link" => route("print.receipt", ["receipt" => $receipt->id])
                    ];
                } else { //in case the price of the process is 0, no receipt or transaction will be made so it will return only a message
                    return [
                        "success" => "The student's group was changed sucessfully."
                    ];
                }
            } else { //in case the proccess should be done free of charge
                return [
                    "success" => "The student's group was changed sucessfully."
                ];
            }
            ##############################</Update_the_data>############################



        } catch (\Exception $ex) {
            //rollback on error
            $user->group_id = $current_group;
            $user->save();
            if ($type == "paid") {
                //delete the receipt if it was created
                $receipt->delete();
                //delete the transaction if it was created
                $transaction->delete();
            }
            return ["error" => $ex->getMessage()];
            return ["error" => "Something went wrong."];
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Group  $group
     * @return \Illuminate\Http\Response
     */
    public function showTodayGroupsAjax(Group $group = null, $extra_info = null)
    {
        //check if the user has the ability to view the groups
        if (!hasAbility(['view_groups'])) {
            abort(403);
        }
        try {
            //check if we need data for only one of today's groups
            if($group){
                //check the needed info
                $selected_group    =   Group::has("todays_session")
                                            ->with('instructor:id,first_name,surname')
                                            ->with('days')
                                            ->with('level')
                                            ->with('course:id,name')
                                            ->find($group->id);
                //add the full name of the instructor to the group details
                $selected_group->instructor->fullName = $selected_group->instructor->fullName;

                //get group days text to show them in the details in the view
                for ($i = 0; $i < count($selected_group->days); $i++) {
                    if ($i > 0) {
                        $selected_group->days_names = $selected_group->days_names . " - " . $selected_group->days[$i]->group_day;
                    } else { //skip adding the "- " before the first day
                        $selected_group->days_names = $selected_group->days[$i]->group_day;
                    }
                }
                                            
                switch ($extra_info) {
                    case 'with-students':
                        $selected_group->AttendanceStudents = $selected_group->AttendanceStudents;
                        return $selected_group;  
                        break;
                    
                    default:
                        return $selected_group;  
                        break;
                }
            }
            
            //get all groups that have a session today
            $todays_groups =   Group::has("todays_session")
                            ->with('instructor:id,first_name,surname')
                            ->with('days')
                            ->with('level')
                            ->with('course:id,name')
                            ->get();
            foreach($todays_groups as $todays_group){
                //get group days text to show them in the details in the view
                for ($i = 0; $i < count($todays_group->days); $i++) {
                    if ($i > 0) {
                        $todays_group->days_names = $todays_group->days_names . " - " . $todays_group->days[$i]->group_day;
                    } else { //skip adding the "- " before the first day
                        $todays_group->days_names = $todays_group->days[$i]->group_day;
                    }
                }
                //prepare group name for select2
                $todays_group->text = $todays_group->name;

                //add the full name of the instructor to the group details
                $todays_group->instructor->fullName = $todays_group->instructor->fullName;
            }
            
            return $todays_groups;
            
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
    public function showTimeline(Group $group)
    {
        //check if the user has the ability to edit the groups timeline
        if (!hasAbility(['edit_group_timeline'])) {
            abort(403);
        }

        try {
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
            //return ['error' => $ex->getMessage()];
            return ['error' => 'Something went wrong.'];
        }
    }

    /**
     * Display group's timeline.
     *
     * @param  \App\Models\Group  $group
     * @return \Illuminate\Http\Response
     */
    public function showTimelineAjax($group)
    {
        //check if the user has the ability to edit the groups timeline
        if (!hasAbility(['edit_group_timeline'])) {
            abort(403);
        }
        try {
            $group_timeline  =    GroupsTimeline::select("id", "created_by", "updated_by", "time_from", "time_to", "level_id", "group_day_id", "day", "notes")
                ->where('group_id', '=', $group)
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
            //return $ex->getMessage();
            return ['error' => 'Something went wrong.'];
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Group  $group
     * @return \Illuminate\Http\Response
     */
    public function edit(Group $group)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Group  $group
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Group $group)
    {
        //check if the user has the ability to edit the groups timeline
        if (!hasAbility(['edit_groups'])) {
            abort(403);
        }
        try {
            ############################### <validation of the form fields> ############################
            $rules = $this->getRules('storeAndUpdate', ['course' => $request->group_course]);
            $messages = $this->getMessages('storeAndUpdate');
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return $validator->errors();
            }
            ##############################</validation of the form fields>############################

            $group->name                = $request->group_name;
            $group->description         = $request->group_description;
            $group->instructor_id       = $request->group_instructor;
            $group->course_id           = $request->group_course;
            $group->capacity            = $request->group_capacity;
            $group->current_level_id    = $request->group_level;
            $group->session             = $request->group_session;
            $group->attendance          = "0";
            $group->last_attendance     = "0";
            $group->state               = $request->group_state;
            $group->creator_id          = session()->get('user');
            $group->save();
            $groupdata = Group::with('creator')
                ->with('instructor')
                ->with('level')
                ->with('course')
                ->find($group->id);
            $groupdata->remaining = $group->remaining;
            return [
                "success" => "The group was updated successfully.",
                "data" => $groupdata
            ];
        } catch (\Exception $ex) {
            return $ex->getMessage();
            return ['error' => 'Something went wrong.'];
        }
    }

    /**
     * Suspend a  the specified resource from storage.
     *
     * @param  \App\Models\Group  $group
     * @return \Illuminate\Http\Response
     */
    public function destroy(Group $group)
    {
        //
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
        try {
            ############################### <validation of the form fields> ############################
            $rules = $this->getRules('AddGroupDays');
            $messages = $this->getMessages('AddGroupDays');
            $validator = Validator::make($request->all(), $rules, $messages);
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
            abort(403);
        }
        if ($day->group->id != $group->id) {
            abort(404);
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
     * remove a group day.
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
            $session->delete();

            return [
                'success' => 'The session was removed successfully.',
            ];
        } catch (\Exception $ex) {
            //return $ex->getMessage();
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
        try {
            //auto generate the group's level timeline
            if ($type == "Auto") {
                //check if there's any timeline days to the same level
                $level_timeline = GroupsTimeline::where('level_id', '=', $group->current_level_id)
                                                ->where('group_id', '=', $group->id)
                                                ->count();
                if ($level_timeline > 0) {
                    return ["error" => "There is already a timeline day or more of the current level."];
                }
                //get group's level time
                $level_time = $group->course->level_time;
                //get the days of the group to loop through
                $days = $group->days;
                //a variale that will be used to chack compatibility between group days hours and level time 
                $Total_needed_days_hours = 0;
                //set a starting point to the repetition of each day
                for ($x = 0; $x < count($days); $x++) {
                    $days[$x]->repetition = 0;
                }
                //loop the array of group days to infinite until checking 
                //if the hours of the days are suitable for level time
                for ($i = 1; $Total_needed_days_hours > -1; $i++) {
                    //loop through thegroup days
                    for ($x = 0; $x < count($days); $x++) {
                        //sum the hours of all group days and put them in $Total_needed_days_hours
                        $Total_needed_days_hours += $days[$x]->hours;
                        //count how many of this day we need
                        $days[$x]->repetition += 1;
                        //if the sum of the group days until now reached the limit of
                        //level time so, I will break the loop because now it's all ok and we can add the timeline
                        if ($Total_needed_days_hours == $level_time) {
                            break;
                            //elseif the sum of the group days until now exceeded the limit of
                            //level time so, I will return and error that the times of grouup days and level time are not compatible
                        } elseif ($Total_needed_days_hours > $level_time) {
                            return ["error" => "The hours of the days are not suitable for the course's level time."];
                        }
                    }
                    //break from the infinte loop if the group days reached the limit of level time
                    if ($Total_needed_days_hours == $level_time) {
                        break;
                    }
                }
                //generate the timeline
                $timeline_days = array();
                //loop through group days
                //array to store each timeline day's hours and group day id 
                $days_data = array();
                for ($i = 0; $i < count($days); $i++) {
                    //first get the next day date of the current day in the array 
                    $timeline_days[] = strtotime("next " . $days[$i]->group_day);
                    //get the day hours
                    if (!in_array($days[$i]->group_day, $days_data)) {
                        $days_data[$days[$i]->group_day]['hours'] = $days[$i]->hours;
                        $days_data[$days[$i]->group_day]['time_from'] = $days[$i]->time_from;
                        $days_data[$days[$i]->group_day]['time_to'] = $days[$i]->time_to;
                        $days_data[$days[$i]->group_day]['dayid'] = $days[$i]->id;
                    }
                    //then loop by the times of day repetition(that I got from the above loop)
                    //Note: I will decrease one time from the repetition by starting from x=1 because
                    //the first element was already added by the line above 
                    for ($x = 1; $x < $days[$i]->repetition; $x++) {
                        //add a week to the last add day... starting from the next day that we got above
                        //and so I can get the dates of the day in the next weeks according the the number of repetition 
                        $timeline_days[] = end($timeline_days) + (3600 * 24 * 7);
                    }
                }
                //sort the array of days because now the days are accumulated 
                sort($timeline_days);
                //change the days time stamps into readable dates to the MYSQL datetime field 
                //then add add the timeline days (instructors sessions)
                //$data variable is to store all inserted dayes and be returned to 
                //the view to be added to the table
                $data = array();
                for ($i = 0; $i < count($timeline_days); $i++) {
                    $timeline_days[$i] = date("Y-m-d H:i:s", $timeline_days[$i]);
                    $timeline = new GroupsTimeline;
                    $timeline->group_id         = $group->id;
                    $timeline->instructor_id    = $group->instructor_id;
                    $timeline->day              = $timeline_days[$i];
                    $timeline->group_day_id     = $days_data[date("l", strtotime($timeline_days[$i]))]['dayid'];
                    $timeline->level_id         = $group->current_level_id;
                    $timeline->hours            = $days_data[date("l", strtotime($timeline_days[$i]))]['hours'];
                    $timeline->deducted_minutes = 0;
                    $timeline->net_hours        = $days_data[date("l", strtotime($timeline_days[$i]))]['hours'];
                    $timeline->time_from        = $days_data[date("l", strtotime($timeline_days[$i]))]['time_from'];
                    $timeline->time_to          = $days_data[date("l", strtotime($timeline_days[$i]))]['time_to'];;
                    $timeline->notes            = "";
                    $timeline->updated_by       = session()->get('user');
                    $timeline->created_by       = session()->get('user');
                    $timeline->save();
                    $data[$i] = GroupsTimeline::with('level')->findOrFail($timeline->id);
                    $data[$i]['creator'] = $data[$i]->creator;
                    $data[$i]['day_timestamp'] = strtotime($data[$i]->day);
                    $data[$i]['creator']['fullname'] = $data[$i]->creator->fullName;
                    $data[$i]['updated_user'] = $data[$i]->updated_user;
                    $data[$i]['updated_user']['fullname'] = $data[$i]->updated_user->fullName;
                }


                return [
                    'success' => 'The level timeline was generated successfully.',
                    'data' => $data
                ];
                //Manual addition to timeline sessions
            } else if ($type == "Manual") {
                ############################### <validation of the form fields> ############################
                $rules = $this->getRules('AddTimelineDays', ['group_id' => $group->id]);
                $messages = $this->getMessages('AddTimelineDays');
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
                $net_hours = (strtotime($request->timelinedayto) - strtotime($request->timelinedayfrom)) / 3600;
                $group_day_hours = (strtotime($day_data[$selectedWeekDay]['time_to']) - strtotime($day_data[$selectedWeekDay]['time_from'])) / 3600;
                //prevent setting a session with time that exceeds the main session time on the group day 
                if ($net_hours > $group_day_hours) {
                    return ["error" => "This session's time exceeds the main time on the group day."];
                }
                $timeline = new GroupsTimeline;
                $timeline->group_id         = $group->id;
                $timeline->instructor_id    = $group->instructor_id;
                $timeline->day              = date("Y-m-d H:i:s", strtotime($request->timelineday));
                $timeline->group_day_id     = $day_data[$selectedWeekDay]['dayid'];
                $timeline->level_id         = $group->current_level_id;
                $timeline->hours            = $group_day_hours;
                $timeline->deducted_minutes = 0;
                $timeline->net_hours        = $net_hours;
                $timeline->time_from        = $request->timelinedayfrom;
                $timeline->time_to          = $request->timelinedayto;
                $timeline->notes            = $request->notes;
                $timeline->updated_by       = session()->get('user');
                $timeline->created_by       = session()->get('user');
                $timeline->save();
                $data = GroupsTimeline::with('groupday')->with('level')->findOrFail($timeline->id);
                $data['creator'] = $data->creator;
                $data['day_timestamp'] = strtotime($data->day);
                $data['creator']['fullname'] = $data->creator->fullName;
                $data['updated_user'] = $data->updated_user;
                $data['updated_user']['fullname'] = $data->updated_user->fullName;
            }
            return [
                'success' => 'The session was created successfully.',
                'data' => $data
            ];
        } catch (\Exception $ex) {
            return ['error' => $ex->getMessage()];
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
        try {
            ############################### <validation of the form fields> ############################
            $rules = $this->getRules('AddTimelineDays', ['group_id' => $group->id]);
            $messages = $this->getMessages('AddTimelineDays');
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
            $net_hours = (strtotime($request->timelinedayto) - strtotime($request->timelinedayfrom)) / 3600;
            $group_day_hours = (strtotime($day_data[$selectedWeekDay]['time_to']) - strtotime($day_data[$selectedWeekDay]['time_from'])) / 3600;
            //prevent setting a session with time that exceeds the main session time on the group day 
            if ($net_hours > $group_day_hours) {
                return ["error" => "This session's time exceeds the main time on the group day."];
            }
            $session->day              = date("Y-m-d H:i:s", strtotime($request->timelineday));
            $session->group_day_id     = $day_data[$selectedWeekDay]['dayid'];
            $session->level_id         = $group->current_level_id;
            $session->hours            = $group_day_hours;
            $session->net_hours        = $net_hours;
            $session->time_from        = $request->timelinedayfrom;
            $session->time_to          = $request->timelinedayto;
            $session->notes            = $request->session_notes;
            $session->updated_by       = session()->get('user');
            $session->created_by       = session()->get('user');
            $session->save();
            return [
                'success' => 'The session was updated successfully.'
            ];
        } catch (\Exception $ex) {
            //return $ex->getMessage();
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
            ############################### <validation of the form fields> ############################
            $rules = $this->getRules('AddTimelineDays', ['group_id' => $group->id]);
            $messages = $this->getMessages('AddTimelineDays');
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
            $net_hours = (strtotime($request->timelinedayto) - strtotime($request->timelinedayfrom)) / 3600;
            $group_day_hours = (strtotime($day_data[$selectedWeekDay]['time_to']) - strtotime($day_data[$selectedWeekDay]['time_from'])) / 3600;
            //prevent setting a session with time that exceeds the main session time on the group day 
            if ($net_hours > $group_day_hours) {
                return ["error" => "This session's time exceeds the main time on the group day."];
            }
            $session->day              = date("Y-m-d H:i:s", strtotime($request->timelineday));
            $session->group_day_id     = $day_data[$selectedWeekDay]['dayid'];
            $session->level_id         = $group->current_level_id;
            $session->hours            = $group_day_hours;
            $session->net_hours        = $net_hours;
            $session->time_from        = $request->timelinedayfrom;
            $session->time_to          = $request->timelinedayto;
            $session->notes            = $request->session_notes;
            $session->updated_by       = session()->get('user');
            $session->created_by       = session()->get('user');
            $session->save();
            return [
                'success' => 'The session was updated successfully.'
            ];
        } catch (\Exception $ex) {
            //return $ex->getMessage();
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
            case "AddTimelineDays":
                $rules = [
                    "timelineday"       =>  ['required', 'date_format:d-M-Y'],
                    "timelinedayfrom"   =>  "required|date_format:h A",
                    "timelinedayto"     =>  "required|date_format:h A",
                    "group_level"       =>  'required|numeric|exists:levels,id',
                    "session_notes"     =>  'max:200',
                ];
                return $rules;
                break;
            case "storeAndUpdate":
                $group_state = [
                    'Waiting',
                    'Active',
                    'Suspended',
                    'On Hold'
                ];
                $rules = [
                    'group_name'            => 'bail|required|min:5|max:60',
                    'group_description'     => 'max:1000',
                    'group_capacity'        => 'numeric|min:1',
                    'group_instructor'      => [
                        'required',
                        Rule::exists('users', 'id')->where(function ($query) {
                            $query->where('role_id', '=', $this->site_settings->instructors_role_id);
                        })
                    ],
                    'group_course'          => 'required|exists:courses,id',
                    'group_level'           => [
                        'required',
                        Rule::exists('levels', 'id')->where(function ($query) use ($info) {
                            $query->where('course_id', '=', $info['course']);
                        })
                    ],
                    'group_session'         => 'required|numeric|min:1',
                    'group_state'           => ['required', Rule::in($group_state)],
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
            case "AddTimelineDays":
                return $messages = [
                    'timelineday.required'          => 'Please select a day',
                    'timelineday.date_format'       => 'The date you selected is invalid.',
                    'timelinedayfrom.required'      => 'Please select the (from) time.',
                    'timelinedayfrom.date_format'   => 'The (from) time you entered is invalid.',
                    'timelinedayto.required'        => 'Please select the (to) time.',
                    'timelinedayto.date_format'     => 'The (to) time you entered is invalid.',
                    'group_level.required'          => 'Please select the level.',
                    'group_level.exists'            => 'The level you selected is invalid.',
                    'session_notes.max'             => 'A note should be maximum 200 characters long.',
                ];
                break;
            case "storeAndUpdate":
                return $messages = [
                    'group_name.required'           => 'Please enter the name of the group.',
                    'group_name.min'                => 'The name should be at least 10 characters long.',
                    'group_name.max'                => 'The name should be maximum 60 characters long.',
                    'group_description.max'         => 'The description should be maximum 1000 characters long.',
                    'group_instructor.required'     => 'Please select an instructor.',
                    'group_instructor.exists'       => 'The selected user is not an instructor.',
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
