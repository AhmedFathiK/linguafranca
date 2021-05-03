<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CoursesUser;
use App\Models\Group;
use App\Models\GroupsTimeline;
use App\Models\Receipt;
use Illuminate\Support\Facades\Validator;
use App\Models\Role;
use App\Models\SiteSetting;
use App\Models\StudentReport;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UsersController extends Controller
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
    public function index($type=null)
    {
            //check permissions
            if(!hasAbility(['view_users'])){
                abort(403);
            }
            $site_settings = SiteSetting::first();
            switch($type){
                case "instructors":
                    //get all the instructors except the user himself and the suspended users
                    $users   =  User::where('id' , '!=' , session()->get('user'))
                                    ->where('role_id', '=', $site_settings->instructors_role_id)
                                    ->where('suspended', '!=', 1)
                                    ->with('role')
                                    ->get();
                break;
                case "students":
                    //get all the students except the user himself and the suspended users
                    $users   =  User::where('id' , '!=' , session()->get('user'))
                                    ->where('role_id', '=', $site_settings->students_role_id)
                                    ->where('suspended', '!=', 1)
                                    ->with('role')
                                    ->get();
                break;
                default:
                    //get all users except the user himself and the suspended users
                    $users   =  User::where('id' , '!=' , session()->get('user'))
                                    ->where('suspended', '!=', 1)
                                    ->with('role')
                                    ->get();
                break;
            }
            $index   =  1; //for the ordering of table
            //filter: remove the superior users from the query
            $inferiorUsers=[];
            $loggedUserAuthority=userDetails('logged', "role")['authority'];
            foreach($users as $user){
                if($user->role->authority >= $loggedUserAuthority){
                    //put the filtered users into a new array
                    $inferiorUsers[]=$user;
                }
            }
            //put the abilities in an array in order not to use the function "hasAbility" a lot 
            //and reduce queries especially in loops
            $hasAbility['edit_users']       = hasAbility('edit_users');
            $hasAbility['add_users']        = hasAbility('add_users');
            $hasAbility['suspend_users']    = hasAbility('suspend_users');
            return view("cp.users.viewUsers",)->with([
                "users"                 => $inferiorUsers,
                "loggedUserAuthority"   => $loggedUserAuthority,
                "index"                 => $index,
                "hasAbility"            => $hasAbility
                ]);
    }

    /**
     * Get user simple data by phone number for ajax call.
     *
     * @return an array of user's data
     */
    public function getStudentByPhone($phone)
    {
        $term = trim($phone);
        if($term){
            $site_settings = SiteSetting::first();
            $students = User::where('role_id', '=', $site_settings->students_role_id)
                            ->where('phone1', 'like', '%' . $term . '%')
                            ->paginate(4);
            $ajax_data=array();
            if(count($students) > 0){
                foreach ($students as $student) {
                    $ajax_data[] = array(
                        "id"=>$student->id, 
                        "text"=> $student->fullName,
                        "phone"=> $student->phone1
                    );
                }
            }
            return json_encode($ajax_data);
        }
    }

    /**
     * Show student options.
     * @param  \App\Models\User  $user
     * @param  \App\Models\Course  $course
     * @return a view of student options
     */
    public function newStudentCourse(User $user, Course $course)
    {
            //check permissions
            if(!hasAbility(['add_student_course'])){
                abort(403);
            }
            
            
    }

    /**
     * Show student options.
     * @param  \App\Models\User  $user (Optional)
     * @return a view of student options
     */
    public function showStudent(User $user = null)
    {
            //check permissions
            if(!hasAbility(['view_users'])){
                abort(403);
            }
            $site_settings = SiteSetting::first();
            //check if the user is set or not ##############################لسه مكملتش الأوبشن ده
            if($user){ //if the user is set, his data will show directly in the view
                $leadsAndStudents = [
                    $site_settings->students_role_id,
                    $site_settings->leads_role_id
                ];
                if(!in_array($user->role_id, $leadsAndStudents)){
                    abort(404);
                }
            }
            //get the completed courses to show them for enrollment
            $courses= Course::select("id", "name", "price")
                            ->where('state', '=', 'completed')
                            ->get();
            //prepare to show them in select2
            foreach ($courses as  $course) {
                $course->text = $course->name;
            }

            $hasAbility['assign_roles']                 = hasAbility('assign_roles');
            $hasAbility['add_users']                    = hasAbility('add_users');
            $hasAbility['enroll_courses_students']      = hasAbility('enroll_courses_students');
            $hasAbility['edit_reciepts']                = hasAbility('edit_reciepts');
            $hasAbility['change_student_course_level']  = hasAbility('change_student_course_level');
            $hasAbility['change_student_course_group']  = hasAbility('change_student_course_group');
            return view("cp.users.showStudent", compact('user', 'courses', 'hasAbility','site_settings'));
    }    
    
    /**
     * Display instructors sessions
     *
     * @return an array of instructor's timeline sessions (ajax or view)
     */
    public function instructorsSessions($ajax = null, $from = null, $to = null)
    {
        //check permissions
        if(!hasAbility(['view_instructors_sessions'])){
            abort(403);
        }
        try{
            //check if the link is for ajax or the view
            if($ajax != "ajax"){ //show the view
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
            }else{//get sessions info for ajax
                if ($from and $to){//if the link has a time filter
                    $sessions  =    GroupsTimeline::select("id", "updated_by", "instructor_id", "hours", "deducted_minutes", "net_hours", "group_id", "group_day_id","day","notes")
                    ->whereDate('day', '>=', $from)
                    ->whereDate('day', '<=', $to)
                    ->with('updated_user:id,first_name,surname')
                    ->with('instructor:id,first_name,surname')
                    ->with('groupday')
                    ->with('level')
                    ->with('group:id,name')
                    ->get();
                }else{//if the link doesn't have a time filter
                    $sessions  =    GroupsTimeline::select("id", "updated_by", "instructor_id", "hours", "deducted_minutes", "net_hours", "group_id", "group_day_id","day","notes")
                    ->with('updated_user:id,first_name,surname,suspended')
                    ->with('instructor:id,first_name,surname,suspended')
                    ->with('groupday')
                    ->with('level')
                    ->with('group:id,name')
                    ->get();
                }
                if(count($sessions)>0){
                    for($i = 0; $i < count($sessions); $i++) {
                        $sessions[$i]->date = strtotime($sessions[$i]->day);
                        $sessions[$i]->updated_user->fullname = makeFullName($sessions[$i]->updated_user);
                        $sessions[$i]->instructor->fullname = makeFullName($sessions[$i]->instructor);
                        $sessions[$i]->updated_user->suspended_class =  suspendedClass($sessions[$i]->updated_user);
                        $sessions[$i]->instructor->suspended_class =  suspendedClass($sessions[$i]->instructor);
                    }
                }
                
                return $sessions;
            }
        }catch(\Exception $ex){
            //return $ex->getMessage();
            return ['error' => 'Something went wrong.'];
        }
    }

    /**
     * Update a session of an instructor.
     *
     * @param  \App\Models\Group  $group
     * @param  \App\Models\GroupsTimeline  $session
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function updateSession(Request $request, Group $group, GroupsTimeline $session)
    {
        
        //check if the user has the ability to edit the groups timeline
        if(!hasAbility(['edit_instructors_sessions'])){
            abort(403);
        }
        //check the link if the group is that of the timeline session
        if($session->group_id != $group->id){
            abort(404);
        }
        try{
                ############################### <validation of the form fields> ############################
                $rules = $this->getRules('updateSession');
                $messages = $this->getMessages('updateSession');
                $validator = Validator::make($request->all(), $rules,$messages);
                if($validator->fails()){
                    return $validator->errors();
                }
                ##############################</validation of the form fields>############################
                //prevent setting a session with time that exceeds the main session time on the group day 
                if($request->hours > $session->groupday[0]->hours){
                    return ["error" => "This session's time exceeds the main time on the group day."];
                }
                $session->net_hours         = $request->hours;
                $session->instructor_id     = $request->session_instructor;
                $session->deducted_minutes  = $request->deducted_minutes;
                $session->notes             = $request->session_notes;
                $session->updated_by        = session()->get('user');
                $session->save();
                return [
                    'success' => 'The session was updated successfully.'
                ];
        }catch(\Exception $ex){
            return $ex->getMessage();
            return ['error' => 'Something went wrong.'];
        }
    }

    /**
     * Display the suspended users.
     *
     * @return \Illuminate\Http\Response
     */
    public function viewSuspended()
    {
            //check permissions
            if(!hasAbility(['view_users']) or !hasAbility(['suspend_users'])){
                abort(403);
            }
            //get all the suspended users
            $users   =  User::where('suspended', '=', 1)->with('role')->get();

            $index   =  1; //for the ordering of table
            //filter: remove the superior users from the query
            $inferiorUsers=[];
            $loggedUserAuthority=userDetails('logged', "role")['authority'];
            foreach($users as $user){
                if($user->role->authority >= $loggedUserAuthority){
                    //put the filtered users into a new array
                    $inferiorUsers[]=$user;
                }
            }
            //put the abilities in an array in order not to use the function "hasAbility" a lot 
            //and reduce queries especially in loops
            $hasAbility['edit_users']       = hasAbility('edit_users');
            $hasAbility['add_users']        = hasAbility('add_users');
            $hasAbility['suspend_users']    = hasAbility('suspend_users');
            return view("cp.users.viewSuspendedUsers",)->with([
                "users"                 => $inferiorUsers,
                "loggedUserAuthority"   => $loggedUserAuthority,
                "index"                 => $index,
                "hasAbility"            => $hasAbility
                ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //check permissions
        if(!hasAbility(['add_users'])){
            abort(403);
        }
        ################ </Get the roles the user can assign to the others> #####################
        $roles = Role::orderBy('authority', 'DESC')->get();
        //filter: remove the superior roles from the query
        $loggedUserAuthority=userDetails('logged', "role")['authority'];
        foreach($roles as $role){
            if($role->authority > $loggedUserAuthority){
                //put the filtered users into a new array
                $inferiorRoles[]=$role;
            }
        }
        ################ </Get the the roles the user can assign to the others #####################
        return view('cp.users.createUser')->with(['roles'=> $inferiorRoles]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request , $type=null, User $lead = null)
    {
        //check permissions
        if(!hasAbility(['add_users'])){
            abort(403);
        }

        ############################### <validation of the form fields> ############################
        $site_settings = SiteSetting::firstOrFail();
        $hasAbility['assign_roles']= hasAbility('assign_roles');
        if($hasAbility['assign_roles']){
            switch ($type) {
                case 'student':
                    $rules = $this->getRules('storeAndUpdate',true , false);
                    $role = Role::findOrFail($site_settings->students_role_id);
                break;
                default:
                    $rules = $this->getRules('storeAndUpdate', true, true);
                    if($request->role){
                        //check if the user messed up with the roles select box
                        $role = Role::where('id', '=', $request->role)->firstOrFail();
                    }else{
                        //if the user doesn't have the ability to assign roles, the new user will take the least role
                        $role = Role::findOrFail($site_settings->leads_role_id);
                    }
                break;
            }
        }else{//if the current logged user doesn't have the ability to assign roles, the new user will be with "lead" role
            $role = Role::findOrFail($site_settings->leads_role_id);
        }
        $messages = $this->getMessages('storeAndUpdate');
        $validator = Validator::make($request->all(), $rules,$messages);
        if($validator->fails()){
            return $validator->errors();
        }
        //check if the user messed up with the form to assign a superior role to a new user
        if($role->authority <= userDetails('logged', "role")['authority']){
            return ["error"=> "You can't assign a superior or equal role to yours to other users."];
        }
        //هيبقى في مشكلة لو أنا بعمل  تحديث للبيانات لأنه مش هيفحص اذا كانت موجودة قبل كده ولا لأ
        if(!$lead){//if the process is adding and not updating so I will check if the data exists to another user
            //check if the email address exists (when adding a new user)
            if (User::where('email', '=', $request->email)->count() > 0){
                return ["error"=> "There is another user with the same email address."];
            }
            //check if the main phone number exists to another user
            if (User::where('phone1', '=', $request->phone1)->count() > 0){
                return ["error"=> "There is another user with the same main phone number."];
            }
            //check if the main phone number exists to another user
            if (User::where('national_id', '=', $request->phone1)->count() > 0){
                return ["error"=> "There is another user with the same main phone number."];
            }
        }else{//if the process is updating so I will check if the data exists to another user
            //check the role if the lead user if it exists in the parameters
            if($lead->role_id != $site_settings->leads_role_id){
                return ["error", "This user is not a lead."];
            }
            //check if the email address exists (when adding a new user)
            if (User::where('email', '=', $request->email)->where('id', '!=', $lead->id)->count() > 0){
                return ["error"=> "There is another user with the same email address."];
            }
            //check if the main phone number exists to another user
            if (User::where('phone1', '=', $request->phone1)->where('id', '!=', $lead->id)->count() > 0){
                return ["error"=> "There is another user with the same main phone number."];
            }
            //check if the main phone number exists to another user
            if (User::where('national_id', '=', $request->phone1)->where('id', '!=', $lead->id)->count() > 0){
                return ["error"=> "There is another user with the same main phone number."];
            }
        }
        //check if the main phone number is the same as the alternative one
        if ( $request->phone1 == $request->phone2){
            return ["error"=> "The main phone number should be different from the alternative one."];
        }
        ##############################</validation of the form fields>############################
        
        ############################## <inserting the user data> ################################
        //check if a user is a lead and the process is to make it a student
        if($lead){
            $user= $lead;
        }else{
            $user= new User;
        }   
        $user->first_name   = $request->first_name;
        $user->surname      = $request->surname;
        $user->password     = Hash::make($request->password);
        $user->email        = $request->email;
        $user->role_id     = $role->id;
        $user->address  = $request->address;
        $user->phone1 = $request->phone1;
        $user->phone2 = $request->phone2;
        $user->university = $request->university;
        $user->faculty = $request->faculty;
        $user->national_id = $request->national_id;
        $user->creator_id = session()->get('user');
        $user->save();
        if($lead){
            return ["success" => "The lead has become a student successfully."];
        }else{
            return ["success" => "The student was created successfully."];
        }
        ############################## </inserting the user data> ################################
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Http\Response
     */
    public function show(user $user)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Http\Response
     */
    public function edit(user $user)
    {
        //check permissions
        if(!hasAbility(['add_users'])){
            abort(403);
        }
        if($user->role->authority <= userDetails('logged', "role")['authority']){
            abort(403);
        }
        ################ </Get the roles the user can assign to the others> #####################
        $roles = Role::orderBy('authority', 'DESC')->get();
        //filter: remove the superior roles from the query
        $loggedUserAuthority=userDetails('logged', "role")['authority'];
        foreach($roles as $role){
            if($role['authority'] > $loggedUserAuthority){
                //put the filtered users into a new array
                $inferiorRoles[]=$role;
            }
        }
        ################ </Get the the roles the user can assign to the others #####################
        return view('cp.users.editUser')->with(['roles'=> $inferiorRoles, 'user' => $user]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\User  $user
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, user $user)
    {
         //check permissions
        if(!hasAbility(['edit_users'])){
            abort(403);
        }
        if($user->role->authority <= userDetails('logged', "role")['authority']){
            abort(403);
        }
        ############################### <validation of the form fields> ############################
        //check if the password was changed to validate the inputs
        if(!$request->password and !$request->password_confirmation){
            $rules = $this->getRules('storeAndUpdate', 'no-password');
        }else{
            $rules = $this->getRules('storeAndUpdate');
        }
        $messages = $this->getMessages('storeAndUpdate');
        $validator = Validator::make($request->all(), $rules,$messages);
        if($validator->fails()){
            return $validator->errors();
        }
        if(hasAbility('assign_roles')){
            //check if the user messed up with the roles select box
            $role = Role::where('id', '=', $request->role)->firstOrFail();
        }else{
            //if the user doesn't have the ability to assign roles, the new user will take the least role
            $role = Role::orderBy("authority", "DESC")->firstOrFail();
        }

        //check if the user messed up with the form to assign a superior role to a new user
        if($role->authority <= userDetails('logged', "role")['authority']){
            return ["error"=> "You can't assign a superior or equal role to yours to other users."];
        }
        //check if the email address exists and except the email of the user
        if (User::where('email', '=', $request->email)->where('id' , '!=', $user->id)->count() > 0){
            return ["error"=> "This email address exists before."];
        }
        ##############################</validation of the form fields>############################
        
        ############################## <inserting the user data> ################################
        $user->first_name   = $request->first_name;
        $user->surname      = $request->surname;
        //check if the password was changed
        if($request->password and $request->password_confirmation){
            $user->password     = Hash::make($request->password);
        }

        $user->email        = $request->email;
        if(hasAbility('assign_roles')){
            $user->role_id     = $request->role;
        }else{
            $user->role_id     = $role->id;
        }
        $user->save();
        return ["success" => "The user was updated successfully."];
        ############################## </inserting the user data> ################################
    }

    /**
     * Suspend the specified resource from storage.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Http\Response
     */
    public function destroy(user $user)
    {
          //check permissions
        if(!hasAbility(['suspend_users'])){
            abort(403);
        }
        if($user->role->authority <= userDetails('logged', "role")['authority']){
            abort(403);
        }
        $user->suspended = 1;
        $user->save();
        return ["success"=> "The user was suspended successfully."];
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Http\Response
     */
    public function unsuspend(user $user)
    {
        
          //check permissions
        if(!hasAbility(['suspend_users'])){
            abort(403);
        }
        if($user->role->authority <= userDetails('logged', "role")['authority']){
            abort(403);
        }
        $user->suspended = 0;
        $user->save();
        return ["success"=> "The user was unsuspended successfully."];
    }

        /**
     * Get the forms validation rules by method name.
     *
     * @param    $methodName
     * @return \Illuminate\Http\Response
     */
    protected function getRules($methodName, $password = false, $role = false)
    {
        switch($methodName){
            case "updateSession":
                return $rules = [
                    'session_instructor'    => ['required', Rule::exists('users','id')->where(function ($query) {
                        $query->where('role_id', '=', $this->site_settings[0]->instructors_role_id);
                    })],
                    'hours'                 => 'required|numeric|min:0',
                    'deducted_minutes'      => 'required|numeric|min:0',
                    'session_notes'         => 'max:200',
                ];
            break;
            case "from&to":
                $rules = [
                    'from'  => 'date_format:Y-m-d',
                    'to'     => 'date_format:Y-m-d',
                ];
            break;
            case "storeAndUpdate":
                $rules = [
                        'first_name'    => 'required|min:3|max:20',
                        'surname'       => 'required|min:3|max:20',
                        'email'         => 'required|email|max:255',
                        'address'       => 'required|max:255',
                        'phone1'        => 'required|numeric',
                        'phone2'        => 'required|numeric',
                        'university'    => 'required|max:255',
                        'faculty'       => 'required|max:255',
                        'national_id'   => 'required|numeric|max:9999999999999999999999999999',                        
                ];
                //remove password verification if it wasn't changed on update
                if($password){
                    $rules['password'] = 'required|confirmed|min:8';
                }
                //check if there is a role field to add the rule
                if($role){
                    $rules['role'] = 'required|numeric|max:11|min:1';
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
        switch($methodName){
            
            case "updateSession":
                return $messages = [
                    'session_instructor.exists'   => 'The selected user is not an instructor.',
                    'session_instructor.required'     => 'Please select an instructor.',
                ];
            break;
            case "storeAndUpdate":
                return $messages = [
                    'first_name.required'   => 'Please enter the first name.',
                    'first_name.min'        => 'The first name should be at least 3 characters.',
                    'first_name.max'        => 'The first name should be maximum 20 characters.',
                    'surname.required'      => 'Please enter the surname.',
                    'surname.min'           => 'The surname should be at least 3 characters.',
                    'surname.max'           => 'The surname should be maximum 20 characters.',
                    'email.required'        => "Please enter the email address.",
                    'email.email'           => "This isn't a valid email address.",
                    'email.max'             => "The given email address is too long.",
                    'address.required'      => "Please enter the address",
                    'address.max'           => "The address should be maximum 255 characters.",
                    'phone1.required'       => "Please enter the main phone number.",
                    'phone1.numeric'        => "The main phone number is invalid.", 
                    'phone2.required'       => "Please enter the alternative phone number.",
                    'phone2.numeric'        => "The alternative phone number is invalid.", 
                    'university.required'   => "Please enter the student's university.",
                    'university.max'        => "The university's name is too long.",   
                    'faculty.required'      => "Please enter the student's faculty.",
                    'faculty.max'           => "The faculty's name is too long.",
                    'national_id.required'  => "Please enter the student's national id.",
                    'national_id.max'       => "The national id is too long.",
                    'national_id.numeric'   => "The national id is not valid.",
                    'role.required'         => "Please select a role.",
                    'role.min'              => "The selected role is not valid.",
                    'role.max'              => "The selected role is not valid.",
                    'role.numeric'          => "The selected role is not valid.",
                    'role.exists'           => "The selected role is not valid.",
                    'password.required'     => 'The surname should be at least 3 characters.',
                    'password.min'          => "The password should be at least 8 characters.",
                    'password.confirmed'    => "The given passwords don't match.",
                ];
            break;
        }
        

    }
}
