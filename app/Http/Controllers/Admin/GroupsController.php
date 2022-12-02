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
use App\Models\StudentsReport;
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
        //put the abilities in an array in order not to use the function "hasAbility" a lot 
        //and reduce queries especially in loops
        $permessions = [
            'view_groups_students',
            'edit_groups',
            'add_groups',
            'delete_groups',
            'edit_group_timeline',
            'view_group_users',
            'view_groups_attendance',
        ];
        $site_settings = $this->site_settings;
        //View all the groups if the user has the ability to view them 
        $instructors         =  User::select("id", "first_name", "surname")
        ->where("role_id", $site_settings->instructors_role_id)
        ->get();

        $hasAbility  =    hasAbility($permessions, "get_all");
        return view('cp.groups.viewGroups', compact('hasAbility', 'instructors'));
    }

        /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function getGroupsAjax(Course $course = null)
    {
        //check if the user has the ability to view the groups
        if (!hasAbility(['view_groups'])) {
            //return error if the user doesn't have the ability to view groups
            abort(403);
        }
        
        //View all the groups if the user has the ability to view them 
        $groups         =  Group::with('creator:id,first_name,surname')
        ->with('course')
        ->with("level")
        ->with('instructor:id,first_name,surname')
        ->orderBy('id', 'ASC')
        ->where("branch_id", session()->get("used_branch"))
        ->get();

        foreach ($groups as $group) {
            $group->remaining = $group->remaining;
        }
    
        return $groups;
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function info(Group $group)
    {
        //check if the user has the ability to view the groups' users
        if (!hasAbility(['view_groups_students'])) {
            abort(403);
        }

        //avoid accesssing groups of branches that are different from the used one
        if($group->branch_id != session()->get("used_branch")){
            abort(404);
        }
        return view('cp.groups.showGroupInfo', compact("group"));
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function getGroupStudentsAjax(Group $group)
    {
        //check if the user has the ability to view the groups' users
        if (!hasAbility(['view_groups_students'])) {
            abort(403);
        }
        //avoid accesssing groups of branches that are different from the used one
        if($group->branch_id != session()->get("used_branch")){
            abort(404);
        }
        try {
            $group_students = CoursesUser::where("group_id", "=", $group->id)
                                        ->with("student:id,first_name,surname")
                                        ->with("level:id,name")
                                        ->with("max_level:id,name")
                                        ->get();
            if($group_students){
                foreach ($group_students as $student) {
                    $student->student->fullname = makeFullName($student->student); //create full name of each student
                    $student->state = str_replace("_", " ", $student->state);
                    $student->state = ucwords($student->state);
                    $student->student->reports_link = route("show.student.report", ["user"=> $student->user_id]);
                    $student->student->options_link = route("show.student", ["user"=> $student->user_id]);
                }
            }                        
            
            return $group_students;
        } catch (\Exception $ex) {
            return ["error" => $ex->getMessage()];
            return ["error" => "Something went wrong."];
        }
    }    
    
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function viewGroupsTimeline()
    {
        //check if the user has the ability to view the groups' users
        if (!hasAbility(['view_groups_timetable'])) {
            abort(403);
        }
        
        $groups = Group::with("timeline")->with("days")->where("state", "Active")->where("branch_id", session()->get("used_branch"))->get();
        $groups_by_day = collect(["Saturday" => collect([]), "Sunday" => collect([]), "Monday" => collect([]), "Tuesday" => collect([]), "Wednesday" => collect([]), "Thursday" => collect([]), "Friday" => collect([])]);
        foreach ($groups as $group) {
            foreach($group->days as $day){
                switch ($day->group_day) {
                    case 'Saturday':
                        $group->time_from_on_saturday = $day->time_from;
                        $groups_by_day["Saturday"]->push($group);

                        $groups_by_day["Saturday"] = $groups_by_day["Saturday"]->sortBy(function ($item)
                        {
                            return strtotime($item->time_from_on_saturday);
                        });
                        
                    break;
                    case 'Sunday':
                        $group->time_from_on_sunday = $day->time_from;
                        $groups_by_day["Sunday"]->push($group);

                        $groups_by_day["Sunday"] = $groups_by_day["Sunday"]->sortBy(function ($item)
                        {
                            return strtotime($item->time_from_on_sunday);
                        });
                    break;
                    case 'Monday':
                        $group->time_from_on_monday = $day->time_from;
                        $groups_by_day["Monday"]->push($group);

                        $groups_by_day["Monday"] = $groups_by_day["Monday"]->sortBy(function ($item)
                        {
                            return strtotime($item->time_from_on_monday);
                        });
                    break;
                    case 'Tuesday':
                        $group->time_from_on_tuesday = $day->time_from;
                        $groups_by_day["Tuesday"]->push($group);

                        $groups_by_day["Tuesday"] = $groups_by_day["Tuesday"]->sortBy(function ($item)
                        {
                            return strtotime($item->time_from_on_tuesday);
                        });
                    break;
                    case 'Wednesday':
                        $group->time_from_on_wednesday = $day->time_from;
                        $groups_by_day["Wednesday"]->push($group);

                        $groups_by_day["Wednesday"] = $groups_by_day["Wednesday"]->sortBy(function ($item)
                        {
                            return strtotime($item->time_from_on_wednesday);
                        });
                    break;
                    case 'Thursday':
                        $group->time_from_on_thursday = $day->time_from;
                        $groups_by_day["Thursday"]->push($group);

                        $groups_by_day["Thursday"] = $groups_by_day["Thursday"]->sortBy(function ($item)
                        {
                            return strtotime($item->time_from_on_thursday);
                        });
                    break;
                    case 'Friday':
                        $group->time_from_on_friday = $day->time_from;
                        $groups_by_day["Friday"]->push($group);

                        $groups_by_day["Friday"] = $groups_by_day["Friday"]->sortBy(function ($item)
                        {
                            return strtotime($item->time_from_on_friday);
                        });
                    break;
                    
                    default:
                        # code...
                    break;
                }
            }
        }
        
        return view("timetable", compact("groups_by_day"));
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
            $group->session   = "0";
            $group->attendance   = "0";
            $group->last_attendance   = "0";
            $group->state               = $request->group_state;
            $group->creator_id   = session()->get('user');
            $group->branch_id   = session()->get('used_branch');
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

            
            //check if the user is expelled, postponed or suspended
            if ($user->student->suspended == "1") {
                return ["error" => "The student is suspended."];
            }

            if($user->state == "expelled"){
                return ["error" => "The student is expelled."];
            }
            if($user->state == "postponed"){
                return ["error" => "The student's course is posponed."];
            }
            if($user->group_id == $request->group){
                return ["error" => "The student is already in this group."];
            }
            
            //make sure the selected group is in the same branch
            $group = Group::where("branch_id", session()->get("used_branch"))->where("id", $request->group)->first();
            if($group){
                if($user->level->level_order < $group->level->level_order){
                    return ["error" => "The group's level is ahead of the student's level."];
                }    
            }else{
                return ["error" => "The selected group doesn't exist."];
            }
        
        ##############################</validation of the form fields>############################
            
        try {
            
            ##############################<Update_the_data>############################
            //get the current group to use it in the rollback process if an error happened
            $current_group = $user->group_id;
            //change the group and user state
            $user->group_id = $request->group;
            $user->state    = "active"; //change state in case it is "waiting_group"
            
            $user->save();
            //check if the process needs money, so I add a receipt and a transaction
            $receipt  = new Receipt;
            $transaction = new FinancialTransaction;
            if ($type == "paid") {
                //check the price in the settings
                if ($site_settings->change_group_price > 0) { // if the price of the process is greater than 0, a receipt will be made and its link will be returned 
                    //add the receipt
                    $receipt->student_id        = $user->user_id;
                    $receipt->title             = 'Changed group of "' . $user->course->name . '" course.';
                    $receipt->course_id         = $user->course_id;
                    $receipt->cost              = $site_settings->change_group_price;
                    $receipt->paid              = $request->paid_money;
                    $receipt->voucher           = 0;
                    $receipt->remaining         = $receipt->cost - $receipt->paid;
                    $receipt->creator_id        = session()->get("user");
                    $receipt->updated_by        = session()->get("user");
                    $receipt->branch_id         = session()->get("used_branch");
                    $receipt->save();

                    //add the transaction
                    $transaction->amount        = $request->paid_money;
                    $transaction->description   = "Group Change";
                    $transaction->in_out        = "Opt-in";
                    $transaction->confirmed     = "1";
                    $transaction->type          = "student_process";
                    $transaction->receipt_id    = $receipt->id;
                    $transaction->creator_id    = session()->get("user");
                    $transaction->updated_by    = session()->get("user");
                    $transaction->branch_id     = session()->get("used_branch");

                    $transaction->save();

                    $response["success"] = "The student's group was changed sucessfully.";
                    $response["receipt_link"] = route("print.receipt", ["receipt" => $receipt->id]);
                } else { //in case the price of the process is 0, no receipt or transaction will be made so it will return only a message
                    $response["success"] = "The student's group was changed sucessfully.";
                }
            } else { //in case the proccess should be done free of charge
                $response["success"] = "The student's group was changed sucessfully.";
            }
            ##############################</Update_the_data>############################

            //add a note of the action into the student's report
            $old_group_data = Group::find($current_group);
            $student_report_note = new StudentsReport;
            $student_report_note->student_id = $user->student->id;
            $student_report_note->course_id  = $user->course_id;
            $student_report_note->level_id   = $user->level_id;
            $student_report_note->group_id   = $user->group_id;
            if($old_group_data){
                $student_report_note->notes      = "Changed " . $user->course->name . " course's group from ". $old_group_data->name . " to ". $user->group->name;
            }else{
                $student_report_note->notes      = "Changed " . $user->course->name . " course's group to ". $user->group->name;
            }
            $student_report_note->creator_id = session()->get("user");
            $student_report_note->updated_by = session()->get("user");
            $student_report_note->save();

            return $response;
        } catch (\Exception $ex) {
            //rollback on error
            $user->group_id = $current_group;
            $user->save();
            //delete the student's report note
            $student_report_note->delete();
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
    public function showTodayGroupsOrSearchGroupsAjax($search = null)
    {
        //check if the user has the ability to view the groups
        if (!hasAbility(['view_groups'])) {
            return ["error" => "You don't have sufficient permissions to perform this action."];
        }
        try {
            $ajax_data = array();
            //if search value is not "undefined", this means the user typed text in the select2 to search
            if(!in_array($search, ["undefined",""])){
                //get the needed info
                $groups    =   Group::with('instructor:id,first_name,surname')
                                    ->with('days')
                                    ->with('level')
                                    ->with('timeline:group_id,day')
                                    ->with('course:id,name')
                                    ->where('name', 'like', "%$search%")
                                    ->where("state", "Active")
                                    ->where("branch_id", session()->get("used_branch"))
                                    ->limit(4)
                                    ->get();
                foreach ($groups as $selected_group) {
                    //get group days text to show them in the details in the view
                    for ($i = 0; $i < count($selected_group->days); $i++) {
                        if ($i > 0) {
                            $selected_group->days_names = $selected_group->days_names . " - " . $selected_group->days[$i]->group_day;
                        } else { //skip adding the "- " before the first day
                            $selected_group->days_names = $selected_group->days[$i]->group_day;
                        }
                    }
                    //prepare the date that will be sent to select2
                    $ajax_data[] = array(
                        "id"=>$selected_group->id, 
                        "text"=> $selected_group->name,
                        "instructor"=> $selected_group->instructor->fullName,
                        "days" => $selected_group->days_names,
                        "state" => $selected_group->state,
                        "level" => $selected_group->level->name,
                        "session" => $selected_group->session,
                        "generated_sessions" => []
                    );

                    //put all groups generated timeline in one array for datepicker filter
                    if($selected_group->timeline){
                        foreach ($selected_group->timeline as $session) {
                            $ajax_data[count($ajax_data)-1]["generated_sessions"][] = date("Y-m-d", strtotime($session->day));
                        }
                    }
                    
                }
                return $ajax_data;
            }else{
                //get all groups that have a session today
                $todays_groups =   Group::has("todays_session")
                ->with('instructor:id,first_name,surname')
                ->with('days')
                ->with('level')
                ->with('timeline:group_id,day')
                ->with('course:id,name')
                ->where("state", "Active")
                ->where("branch_id", session()->get("used_branch"))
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
                    //prepare the date that will be sent to select2
                    $ajax_data[] = array(
                        "id"=>$todays_group->id, 
                        "text"=> "Today: " . $todays_group->name,
                        "instructor"=> $todays_group->instructor->fullName,
                        "days" => $todays_group->days_names,
                        "state" => $todays_group->state,
                        "level" => $todays_group->level->name,
                        "session" => $todays_group->session
                    );

                    //put all groups generated timeline in one array for datepicker filter
                    if($todays_group->timeline){
                        foreach ($todays_group->timeline as $session) {
                            $ajax_data[count($ajax_data)-1]["generated_sessions"][] = date("Y-m-d", strtotime($session->day));
                        }
                    }
                }
                return $ajax_data;
            }
            
            
        } catch (\Exception $ex) {
            return ['error' => $ex->getMessage()];
            return ['error' => 'Something went wrong.'];
        }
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
