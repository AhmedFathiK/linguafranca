<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Group;
use App\Models\GroupsDay;
use App\Models\GroupsTimeline;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class GroupsController extends Controller
{
    protected $site_settings;
    public function __construct(){
        $this->site_settings = SiteSetting::limit(1)->get();
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Course $course = null)
    {
        //check if the user has the ability to view the groups
        if(!hasAbility(['view_groups'])){
            //return error if the user doesn't have the ability to view groups
            abort(403);
        }
        try{
            //View all the groups if the user has the ability to view them 
            $groups         =  Group::with('creator')->with('course')->with('instructor')->orderBy('id','ASC')->get();
            $courses        =  Course::select('id','name')
                                        ->with('levels:id,name,course_id')
                                        ->orderBy('id','ASC')
                                        ->get();
            $instructors    =  User::where('role_id', '=', $this->site_settings[0]->instructors_role_id)->get();
            //put the abilities in an array in order not to use the function "hasAbility" a lot 
            //and reduce queries especially in loops
            $hasAbility['edit_groups']              = hasAbility('edit_groups');
            $hasAbility['add_groups']               = hasAbility('add_groups');
            $hasAbility['delete_groups']            = hasAbility('delete_groups');
            $hasAbility['edit_group_timeline']      = hasAbility('edit_group_timeline');
            $hasAbility['view_group_users']         = hasAbility('view_group_users');
            $index=1;
            return view('cp.groups.viewGroups', compact('groups','index', 'hasAbility', 'courses', 'instructors'));
        }catch(\Exception $ex){
            return $ex->getMessage();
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
        if(!hasAbility(['add_groups'])){
            abort(403);
        }
        try{
            ############################### <validation of the form fields> ############################
            $rules = $this->getRules('storeAndUpdate', ['course'=>$request->group_course]);
            $messages = $this->getMessages('storeAndUpdate');
            $validator = Validator::make($request->all(), $rules,$messages);
            if($validator->fails()){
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
        }catch(\Exception $ex){
            return $ex->getMessage();
            return ['error' => 'Something went wrong.'];
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Group  $group
     * @return \Illuminate\Http\Response
     */
    public function showStudents(Group $group = null)
    {
        //check if the user has the ability to view the groups
        if(!hasAbility(['view_groups'])){
            abort(403);
        }
        try{
            $index = 1;
            $users= $group->users;
            return view('cp.groups.showGroupStudents', compact('index','group','users'));
        }catch(\Exception $ex){
            return $ex->getMessage();
            return ['error' => 'Something went wrong.'];
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Group  $group
     * @return \Illuminate\Http\Response
     */
    public function showTimeline($group)
    {
        //check if the user has the ability to edit the groups timeline
        if(!hasAbility(['edit_group_timeline'])){
            abort(403);
        }
        try{
            $group= Group::with('course')
                        ->with('users')
                        ->with('level')
                        ->with('instructor')
                        ->with('days')
                        ->with('timeline')
                        ->findOrFail($group);
            
            return view('cp.groups.showGroupTimeline', compact('group'));
        }catch(\Exception $ex){
            return $ex->getMessage();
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
        if(!hasAbility(['edit_group_timeline'])){
            abort(403);
        }
        try{
            ############################### <validation of the form fields> ############################
            $rules = $this->getRules('storeAndUpdate', ['course'=>$request->group_course]);
            $messages = $this->getMessages('storeAndUpdate');
            $validator = Validator::make($request->all(), $rules,$messages);
            if($validator->fails()){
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
                "success"=>"The group was updated successfully.",
                "data" => $groupdata
            ];
        }catch(\Exception $ex){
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
        if(!hasAbility(['edit_group_timeline'])){
            abort(403);
        }
        try{
            ############################### <validation of the form fields> ############################
            $rules = $this->getRules('AddGroupDays');
            $messages = $this->getMessages('AddGroupDays');
            $validator = Validator::make($request->all(), $rules,$messages);
            if($validator->fails()){
                return $validator->errors();
            }
            $same_day = GroupsDay::where('group_day', '=', $request->groupdayspicker)
                                    ->where('group_id','=',$group->id)
                                    ->count();
            if($same_day>0){
                return ['error' => 'This day is already assigned to the group.'];
            }
            if(strtotime($request->time_from) >= strtotime($request->time_to)){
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
        }catch(\Exception $ex){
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
        if(!hasAbility(['edit_group_timeline'])){
            abort(403);
        }
        if ($day->group->id != $group->id){
            abort(404);
        }
        try{
            $day->delete();

            return [
            'success' => 'The day was removed successfully.',
            ];
        }catch(\Exception $ex){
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
    public function deleteGroupTimelineDay(Group $group, GroupsTimeline $day, Request $request)
    {
        //check if the user has the ability to edit the groups timeline
        if(!hasAbility(['edit_group_timeline'])){
            abort(403);
        }
        if ($day->group->id != $group->id){
            abort(404);
        }
        try{
            $day->delete();

            return [
            'success' => 'The day was removed successfully.',
            ];
        }catch(\Exception $ex){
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
        if(!hasAbility(['edit_group_timeline'])){
            abort(403);
        }
        try{
            //auto generate the group's level timeline
            if($type == "Auto"){
                //check if there's any timeline days to the same level
                $level_timeline = GroupsTimeline::where('level_id', '=', $group->current_level_id)->count();
                if($level_timeline > 0){
                    return ["error"=> "There is already a timeline day or more of the current level."];
                }
                //get group's level time
                $level_time = $group->course->level_time;
                //get the days of the group to loop through
                $days = $group->days;
                //a variale that will be used to chack compatibility between group days hours and level time 
                $Total_needed_days_hours = 0;
                //set a starting point to the repetition of each day
                for($x= 0; $x< count($days); $x++){
                    $days[$x]->repetition =0 ; 
                }
                //loop the array of group days to infinite until checking 
                //if the hours of the days are suitable for level time
                for ($i = 1;  $Total_needed_days_hours > -1; $i++){
                    //loop through thegroup days
                    for($x= 0; $x< count($days); $x++){
                        //sum the hours of all group days and put them in $Total_needed_days_hours
                        $Total_needed_days_hours += $days[$x]->hours;
                        //count how many of this day we need
                        $days[$x]->repetition +=1;
                        //if the sum of the group days until now reached the limit of
                        //level time so, I will break the loop because now it's all ok and we can add the timeline
                        if($Total_needed_days_hours == $level_time){
                            break;
                        //elseif the sum of the group days until now exceeded the limit of
                        //level time so, I will return and error that the times of grouup days and level time are not compatible
                        }elseif($Total_needed_days_hours > $level_time){
                            return ["error"=> "The hours of the days are not suitable for the course's level time."];
                        }
                    }
                    //break from the infinte loop if the group days reached the limit of level time
                    if($Total_needed_days_hours == $level_time){
                        break;
                    }
                }
                //generate the timeline
                $timeline_days = array();
                //loop through group days
                //array to store each timeline day's hours and group day id 
                $days_data = array();
                for($i= 0; $i< count($days); $i++){
                    //first get the next day date of the current day in the array 
                    $timeline_days[] = strtotime("next ". $days[$i]->group_day);
                    //get the day hours
                    if(!in_array($days[$i]->group_day, $days_data) ){
                        $days_data[$days[$i]->group_day]['hours'] = $days[$i]->hours;
                        $days_data[$days[$i]->group_day]['dayid'] = $days[$i]->id;
                    }
                    //then loop by the times of day repetition(that I got from the above loop)
                    //Note: I will decrease one time from the repetition by starting from x=1 because
                    //the first element was already added by the line above 
                    for($x = 1; $x < $days[$i]->repetition;$x++){
                        //add a week to the last add day... starting from the next day that we got above
                        //and so I can get the dates of the day in the next weeks according the the number of repetition 
                        $timeline_days[] = end($timeline_days) + (3600*24*7);
                    }
                }
                //sort the array of days because now the days are accumulated 
                sort($timeline_days);
                //change the days time stamps into readable dates to the MYSQL datetime field 
                //then add add the timeline days (instructors sessions)
                //$data variable is to store all inserted dayes and be returned to 
                //the view to be added to the table
                $data = array();
                for($i=0; $i <count($timeline_days);$i++){
                    $timeline_days[$i] = date("Y-m-d H:i:s", $timeline_days[$i]);
                    $timeline= new GroupsTimeline;
                    $timeline->group_id         = $group->id;
                    $timeline->day              = $timeline_days[$i];
                    $timeline->group_day_id     = $days_data[date("l", strtotime($timeline_days[$i]))]['dayid'];
                    $timeline->level_id         = $group->current_level_id;
                    $timeline->session          = $i+1;
                    $timeline->hours            = $days_data[date("l", strtotime($timeline_days[$i]))]['hours'];
                    $timeline->deducted_minutes = 0;
                    $timeline->net_hours        = $days_data[date("l", strtotime($timeline_days[$i]))]['hours'];
                    $timeline->notes            = "";
                    $timeline->updated_by       = session()->get('user');
                    $timeline->created_by       = session()->get('user');
                    $timeline->save();
                    $data[$i] = GroupsTimeline::with('groupday')->with('level')->findOrFail($timeline->id);
                    $data[$i]['creator'] = $data[$i]->creator; 
                    $data[$i]['creator']['fullname'] = $data[$i]->creator->fullName; 
                    $data[$i]['updated_user'] = $data[$i]->updated_user; 
                    $data[$i]['updated_user']['fullname'] = $data[$i]->updated_user->fullName;
                }


                return [
                'success' => 'The level timeline was generated successfully.',
                'data' => $data
                ];
            //Manual addition to timeline sessions
            }else if($type == "Manual"){
                return ["success" => "yesssssssssssssss"];
            }
            
        }catch(\Exception $ex){
            return $ex->getMessage();
            return ['error' => 'Something went wrong.'];
        }
    }

    /**
     * Get the forms validation rules by method name.
     *
     * @param    $methodName
     * @return \Illuminate\Http\Response
     */
    protected function getRules($methodName, $info = ""){
        switch($methodName){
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
                        Rule::exists('users','id')->where(function ($query) {
                            $query->where('role_id', '=', $this->site_settings[0]->instructors_role_id);
                        })
                    ],
                    'group_course'          => 'required|exists:courses,id',
                    'group_level'           => [
                        'required',
                        Rule::exists('levels','id')->where(function ($query) use ($info){
                            $query->where('course_id', '=', $info['course']);
                        })
                    ],
                    'group_session'         => 'required|numeric|min:1|max:7',
                    'group_state'           => ['required',Rule::in($group_state)],
                ];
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
    protected function getMessages($methodName){
        switch($methodName){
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
            case "storeAndUpdate":
                return $messages = [
                    'group_name.required'           => 'Please enter the name of the group.',
                    'group_name.min'                => 'The name should be at least 10 characters long.',
                    'group_name.max'                => 'The name should be maximum 60 characters long.',
                    'group_description.max'         => 'The description should be maximum 1000 characters long.',
                    'group_instructor.required'     => 'Please select the difficulty of the course.',
                    'group_instructor.exists'       => 'The selected user is not an instructor.',
                ];
            break;
        }
        

    }
}
