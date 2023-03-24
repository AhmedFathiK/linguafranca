<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Certificate;
use App\Models\Course;
use App\Models\CoursesUser;
use App\Models\Group;
use App\Models\GroupsTimeline;
use App\Models\Lead;
use App\Models\Receipt;
use Illuminate\Support\Facades\Validator;
use App\Models\Role;
use App\Models\SiteSetting;
use App\Models\StudentReport;
use App\Models\User;
use App\Models\UsersFollowUp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use stdClass;

class UsersController extends Controller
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
    public function index($type = null)
    {
        //get site settings
        $site_settings = $this->site_settings;

        //put the abilities in an array in order not to use the function "hasAbility" a lot 
        //and reduce queries especially in loops
        $hasAbility = hasAbility(['assign_roles', 'edit_users', 'add_users', 'suspend_users', 'view_users'], 'get_all');

        //check permissions
        if (!$hasAbility['view_users']) {
            abort(403);
        }

        switch ($type) {
            case "instructors":
            case "students":
            case null:
                return view("cp.users.viewUsers", compact('hasAbility', 'site_settings', 'type'));
                break;
            case "suspended":
                //check permissions
                if (!hasAbility(['view_suspended_users'])) {
                    abort(403);
                }
                return view("cp.users.viewSuspendedUsers", compact('hasAbility', 'site_settings', 'type'));
                break;
            default:
                abort(404);
                break;
        }
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function showUsersAjax(Request $request, $type = null)
    {
        //check permissions
        if (!hasAbility(['view_users'])) {
            abort(403);
        }

        $site_settings = $this->site_settings;
        ####################### Validation ############################
        //check if the user manipulated datatable page length input to get results more than 100 per page
        $length = $request->length;
        if ($length > 100) {
            $length = 100;
        }elseif ($length == -1) {
            $length = PHP_INT_MAX;
        }
        ###################### End Validation #########################

        ####################### Orderd Info ###########################
        //default order direction 
        $order_dir = "asc";
        switch ($request->order[0]["column"]) {
            case '2':
                $order_by_field = 'CONCAT_WS(" ", first_name, surname)';
                break;
            case '3':
                $order_by_field = "roles.name";
                break;
            case '4':
                $order_by_field = "users.phone1";
                break;
            case '5':
                $order_by_field = "users.email";
                break;
            case '6':
                $order_by_field = "users.national_id";
            break;
            case '7':
                $order_by_field = "users.university";
            break;
            case '8':
                $order_by_field = "users.faculty";
            break;
            case '9':
                $order_by_field = "users.address";
            break;
            default:
                $order_by_field = "users.id";
            break;
        }
        //change default order direction if datatable sent a direction value
        if ($request->order[0] and $request->order[0]["dir"]) {
            $order_dir = $request->order[0]["dir"];
        }
        ###################### End Order Info #########################

        #################  <Getting_the_users_of_the_selected_role> #####################
        #1 define the role id depending on the type
        $role_id = null;
        switch ($type) {
            case "instructors":
                $users_type_sql = "users.role_id = '$site_settings->instructors_role_id' and users.suspended = '0'";
            break;
            case "students":
                $users_type_sql = "users.role_id = '$site_settings->students_role_id'  and users.suspended = '0'";
            break;
            case "sales-employees":
                $users_type_sql = "users.role_id = '$site_settings->sales_employees_role_id' and users.suspended = '0'";
            break;
            case "suspended":
                //check permissions
                if (!hasAbility(['view_suspended_users'])) {
                    abort(403);
                }
                $users_type_sql = "users.suspended = '1'";
            break;
            default:
                $users_type_sql = "users.id > 0  and users.suspended = '0'";//get all unsuspended users
            break;
        }
        #################  </Getting_the_users_of_the_selected_role> #####################


        #################  <Vocab_Page_with_filter> #####################
        $global_search_value = $request->search["value"];
        $loggedUserAuthority = auth()->user()->role->authority;
        $fullname_search = $request->columns[2]["search"]["value"] .'%';
        $role_search = $request->columns[3]["search"]["value"] .'%';
        $phone1_search = $request->columns[4]["search"]["value"] .'%';
        $email_search = $request->columns[5]["search"]["value"] .'%';
        $national_id_search = $request->columns[6]["search"]["value"] .'%';
        $university_search = $request->columns[7]["search"]["value"] .'%';
        $faculty_search = $request->columns[8]["search"]["value"] .'%';
        $address_search = $request->columns[9]["search"]["value"] .'%';
        $filtered_users = User::select("users.id", "users.first_name", "users.surname", "users.phone1", "users.phone2", "users.role_id", "users.email", "users.national_id", "users.university", "users.faculty", "users.address", "switchable_branches", "roles.name", "roles.authority")
            ->leftJoin("roles", "users.role_id", "=", "roles.id")
            ->where(function ($query) use ($global_search_value) {
                $query->where(DB::raw('CONCAT_WS(" ", first_name, surname)'), "like", "%$global_search_value%")
                    ->orWhere(DB::raw('roles.name'), "like", "%$global_search_value%")
                    ->orWhere(DB::raw('users.phone1'), "like", "%$global_search_value%")
                    ->orWhere(DB::raw('users.email'), "like", "%$global_search_value%")
                    ->orWhere(DB::raw('users.national_id'), "like", "%$global_search_value%")
                    ->orWhere(DB::raw('users.university'), "like", "%$global_search_value%")
                    ->orWhere(DB::raw('users.faculty'), "like", "%$global_search_value%")
                    ->orWhere(DB::raw('users.address'), "like", "%$global_search_value%");
            })
            ->where("roles.authority", ">=", $loggedUserAuthority)
            ->whereRaw("COALESCE(CONCAT_WS(' ', first_name, surname), '') like ?", [$fullname_search])
            ->whereRaw("COALESCE(roles.name, '') like ?", [$role_search])
            ->whereRaw("COALESCE(users.phone1, '') like ?", [$phone1_search])
            ->whereRaw("COALESCE(users.email, '') like ?", [$email_search])
            ->whereRaw("COALESCE(users.national_id, '') like ?", [$national_id_search])
            ->whereRaw("COALESCE(users.university, '') like ?", [$university_search])
            ->whereRaw("COALESCE(users.faculty, '') like ?", [$faculty_search])
            ->whereRaw("COALESCE(users.address, '') like ?", [$address_search])
            ->whereRaw($users_type_sql)
            ->skip($request->start)
            ->take($length)
            ->orderByRaw("$order_by_field $order_dir")
            ->get();
        #################  </Vocab_Page_with_filter> #################
        
        ################# <pagination_info> ##########################
        $total_users_count = User::leftJoin("roles", "users.role_id", "=", "roles.id")
        ->where("roles.authority", ">=", $loggedUserAuthority)
        ->count();
        
        $filtered_users_count = User::select("users.id", "users.first_name", "users.surname", "users.phone1", "users.phone2", "users.role_id", "users.email", "users.national_id", "users.university", "users.faculty", "users.address", "switchable_branches", "roles.id", "roles.name", "roles.authority")
            ->leftJoin("roles", "users.role_id", "=", "roles.id")
            ->where(function ($query) use ($global_search_value) {
                $query->where(DB::raw('CONCAT_WS(" ", first_name, surname)'), "like", "%$global_search_value%")
                    ->orWhere(DB::raw('roles.name'), "like", "%$global_search_value%")
                    ->orWhere(DB::raw('users.phone1'), "like", "%$global_search_value%")
                    ->orWhere(DB::raw('users.email'), "like", "%$global_search_value%")
                    ->orWhere(DB::raw('users.national_id'), "like", "%$global_search_value%")
                    ->orWhere(DB::raw('users.university'), "like", "%$global_search_value%")
                    ->orWhere(DB::raw('users.faculty'), "like", "%$global_search_value%")
                    ->orWhere(DB::raw('users.address'), "like", "%$global_search_value%");
            })
            ->where("roles.authority", ">=", $loggedUserAuthority)
            ->whereRaw("COALESCE(CONCAT_WS(' ', first_name, surname), '') like ?", [$fullname_search])
            ->whereRaw("COALESCE(roles.name, '') like ?", [$role_search])
            ->whereRaw("COALESCE(users.phone1, '') like ?", [$phone1_search])
            ->whereRaw("COALESCE(users.email, '') like ?", [$email_search])
            ->whereRaw("COALESCE(users.national_id, '') like ?", [$national_id_search])
            ->whereRaw("COALESCE(users.university, '') like ?", [$university_search])
            ->whereRaw("COALESCE(users.faculty, '') like ?", [$faculty_search])
            ->whereRaw("COALESCE(users.address, '') like ?", [$address_search])
            ->whereRaw($users_type_sql)
            ->orderByRaw("$order_by_field $order_dir")
            ->count();
        
        ################# </pagination_info> ########################
        
        #3 prepare the links of each user type
        foreach ($filtered_users as $user) {
            switch ($user->role_id) {
                case $site_settings->students_role_id:
                    $user->link = [
                        "text"  =>  $user->fullname,
                        "link"  =>  route('show.student', ['user' => $user->id])
                    ];
                break;

                default:
                    $user->link = [
                        "text"  =>  $user->fullname,
                        "link"  =>  route("site.user.profile", ['user' => $user->id])
                    ];
                break;
            }

            $switchable_branches = Branch::select("id", "name")->whereIn("id", $user->switchable_branches)->get();
            $user->branches = $switchable_branches;
        }

        $response_for_datatables = new stdClass;
        $response_for_datatables->draw = $request->draw;
        $response_for_datatables->recordsTotal = $total_users_count;
        if($filtered_users_count == $total_users_count){
            $response_for_datatables->recordsFiltered = $total_users_count;
        }elseif ($filtered_users_count < $total_users_count) {
            $response_for_datatables->recordsFiltered = $filtered_users_count;
        }else{
            $response_for_datatables->recordsFiltered = $total_users_count;
        }
        $response_for_datatables->data = $filtered_users;
        return $response_for_datatables;
    }

    /**
     * Get salesmen for ajax calls.
     *
     * @return an array of user's data
     */
    public function getSalesManByPhoneOrName($search)
    {
        $term = trim($search);
        if ($term) {
            $site_settings = $this->site_settings;
            $students = User::select('id', 'first_name', 'surname', 'suspended', 'phone1', 'role_id')
                ->where(function ($query) use ($site_settings) {
                    $query->where('role_id', $site_settings->sales_employees_role_id);
                })
                ->Where(function ($query) use ($term) {
                    //if search has value by user, filter the results
                    if ($term != "undefined") {
                        $query->where('phone1', 'like', "%$term%")
                            ->orWhere(DB::raw('concat(first_name, " ", surname)'), 'like', "%$term%");
                    }
                })
                ->where("suspended", 0)
                ->get();
            $ajax_data = array();
            if (count($students) > 0) {
                foreach ($students as $student) {
                    $ajax_data[] = array(
                        "id" => $student->id,
                        "text" => $student->fullName,
                        "phone" => $student->phone1
                    );
                }
            }
            return json_encode($ajax_data);
        }
    }

    /**
     * Get user simple data by phone number for ajax call.
     *
     * @return an array of user's data
     */
    public function getStudentByPhoneOrName($search)
    {
        $term = trim($search);
        if ($term) {
            $site_settings = $this->site_settings;
            $students = User::where(function ($query) use ($site_settings) {
                $query->where('role_id', $site_settings->students_role_id);
            })
                ->Where(function ($query) use ($term) {
                    $query->where('phone1', 'like', "$term%")
                        ->orWhere(DB::raw('concat(first_name, " ", surname)'), 'like', "%$term%");
                })
                ->where("suspended", 0)
                ->paginate(4);
            $ajax_data = array();
            if (count($students) > 0) {
                foreach ($students as $student) {
                    $ajax_data[] = array(
                        "id" => $student->id,
                        "text" => $student->fullName,
                        "phone" => $student->phone1,
                        "points" => $student->points
                    );
                }
            }
            return json_encode($ajax_data);
        }
    }

    /**
     * Get user simple data by phone number for ajax call.
     *
     * @return an array of user's data
     */
    public function getEmployeeByPhoneOrName($search)
    {
        $term = trim($search);
        $site_settings = $this->site_settings;
        if ($term) {
            $inferior_users = User::select("users.id", "users.phone1", "users.suspended", "users.first_name", "users.surname", "users.role_id as roleid", "roles.id as rid", "roles.authority")
            ->leftJoin('roles','users.role_id', '=', 'roles.id')
            ->where('roles.authority', '>', userDetails('logged','role')['authority'])
            ->where('users.role_id', '!=', $site_settings->students_role_id)
            ->Where(function ($query) use ($term) {
                $query->where('phone1', 'like', "$term%")
                    ->orWhere(DB::raw('concat(first_name, " ", surname)'), 'like', "%$term%");
            })
            ->where("users.suspended", 0)
            ->paginate(4);
            
            $ajax_data = array();
            if (count($inferior_users) > 0) {
                foreach ($inferior_users as $user) {
                    $ajax_data[] = array(
                        "id" => $user->id,
                        "text" => $user->fullName,
                        "phone" => $user->phone1,
                        "points" => $user->points
                    );
                }
            }
            return $ajax_data;
        }
    }

    /**
     * Follow up user.
     *
     * @return an array of user's data
     */
    public function followUp(Request $request, User $user)
    {
        //check permissions
        if (!hasAbility(['follow_up'])) {
            return ["error" => "You don't have sufficient permissions to perform this action."];
        }
        ############################### <validation of the form fields> ############################
        $rules = $this->getRules('follow_up');
        $messages = $this->getMessages('follow_up');
        $validator = Validator::make($request->all(), $rules, $messages);
        if ($validator->fails()) {
            return $validator->errors();
        }
        ##############################</validation of the form fields>############################
        try {
            $follow_up = new UsersFollowUp;
            $follow_up->user_id = $user->id;
            $follow_up->communication_type = $request->communication_type;
            $follow_up->type = $request->activity_type;
            $follow_up->notes = $request->notes;
            $follow_up->creator_id = session()->get('user');
            $follow_up->save();
            return ["success" => "Added Successfully!"];
        } catch (\Exception $ex) {
            return ["error" => $ex->getMessage()];
            return ["error" => "Something went wrong."];
        }
    }

    /**
     * Follow up user.
     *
     * @return an array of user's data
     */
    public function showFollowUp(Request $request, User $user)
    {
        //check permissions
        if (!hasAbility(['view_student_reports'])) {
            return ["error" => "You don't have sufficient permissions to perform this action."];
        }
        return $follow_ups = UsersFollowUp::where("user_id", $user->id)->with("creator")->get();
    }

    /**
     * Show student options.
     * @param  \App\Models\User  $user (Optional)
     * @return a view of student options
     */
    public function studentOptions(User $user = null)
    {
        //check permissions
        if (!hasAbility(['view_users'])) {
            abort(403);
        }
        $site_settings = $this->site_settings;
        //check if the user is set or not
        if ($user) { //if the user is set, his data will show directly in the view
            if ($user->role_id != $site_settings->students_role_id) {
                abort(404);
            }
        }

        $hasAbility = hasAbility(
            [
                'add_users',
                'enroll_courses_students',
                'pay_installments',
                'change_student_course_level',
                'change_student_course_group',
                'change_student_course_branch',
                'postpone_student_course',
                'rejoin_student_course',
                'issue_books',
                'reserve_student_exam',
                'follow_up',
                'apply_offers',
                'issue_certificates'
            ],
            "get_all"
        );

        return view("cp.users.studentOptions", compact('user', 'hasAbility', 'site_settings'));
    }

    /**
     * Display the suspended users.
     *
     * @return \Illuminate\Http\Response
     */
    public function viewSuspended()
    {
        //check permissions
        if (!hasAbility(['view_users']) or !hasAbility(['suspend_users'])) {
            abort(403);
        }
        //get all the suspended users
        $users   =  User::where('suspended', '=', 1)->with('role')->get();

        $index   =  1; //for the ordering of table
        //filter: remove the superior users from the query
        $inferiorUsers = [];
        $loggedUserAuthority = userDetails('logged', "role")['authority'];
        foreach ($users as $user) {
            if ($user->role->authority >= $loggedUserAuthority) {
                //put the filtered users into a new array
                $inferiorUsers[] = $user;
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
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //check permissions
        if (!hasAbility(['add_users'])) {
            abort(403);
        }
        ############################### <validation of the form fields> ##########################
        $site_settings = $this->site_settings;

        $hasAbility['assign_roles'] = hasAbility('assign_roles');
        
        if ($request->password) {
            $info['password_required'] = true;
        } else {
            $request->merge(["password"=> "12345678"]);
        }

        if ($hasAbility['assign_roles']) {
            $info['validate_role'] = true;
            $rules = $this->getRules('storeAndUpdate', $info);
            $role = Role::findOrFail($request->role);
        } else { //if the current logged user doesn't have the ability to assign roles, the new user will be with "student" role
            $info['validate_role'] = false;
            $rules = $this->getRules('storeAndUpdate', $info);
            $role = Role::findOrFail($site_settings->students_role_id);
        }

        

        $messages = $this->getMessages('storeAndUpdate');
        $validator = Validator::make($request->all(), $rules, $messages);
        if ($validator->fails()) {
            return $validator->errors();
        }

        //check if the user messed up with the form to assign a superior role to a new user
        if ($role->authority <= userDetails('logged', "role")['authority']) {
            return ["error" => "You can't assign a superior or equal role to yours to other users."];
        }
        //check if the email address exists to another user
        if (User::where('email', '=', $request->email)->count() > 0) {
            return ["error" => "There is another user with the same email address."];
        }
        //check if the main phone number exists to another user
        if (User::where('phone1', '=', $request->phone1)->count() > 0) {
            return ["error" => "There is another user with the same main phone number."];
        }
        //check if the national id exists to another user
        if (User::where('national_id', '=', $request->national_id)->count() > 0 and $request->national_id != null) {
            return ["error" => "There is another user with the same national ID."];
        }
        //check if the main phone number is the same as the alternative one
        if ($request->phone1 == $request->phone2) {
            return ["error" => "The main phone number should be different from the alternative one."];
        }
        ##############################</validation of the form fields>############################

        ############################## <inserting the user data> ################################
            $user = new User;
            $user->first_name   = $request->first_name;
            $user->surname      = $request->surname;
            $user->avatar       = "/public/assets/img/faces/" . rand(1, 434) . ".png";
            $user->password     = Hash::make($request->password);
            $user->email        = $request->email;
            $user->role_id      = $role->id;
            $user->address      = $request->address;
            $user->phone1       = str_replace(" ", "", $request->phone1);
            $user->phone2       = str_replace(" ", "", $request->phone2);
            $user->university   = $request->university;
            $user->faculty      = $request->faculty;
            $user->national_id  = $request->national_id;
            if ($request->branches) {
                $user->switchable_branches = $request->branches;
                $user->used_branch = $request->branches[0];
            } else {
                $user->switchable_branches = [session()->get("used_branch")];
                $user->used_branch = session()->get("used_branch");
            }
            $user->creator_id   = session()->get('user');
            $user->updated_by   = session()->get('user');
        ############################## </inserting the user data> ################################
        
        try {
            $user->save();
            return ["success" => "The " . $role->name . " was created successfully."];
        } catch (\Exception $ex) {
            //return ["error" => $ex->getMessage()];
            return ["error" => "Something went wrong."];
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function add_student(Request $request, Lead $lead = null)
    {
        //check permissions
        if (!hasAbility(['add_users'])) {
            abort(403);
        }
        try {
            ############################### <validation of the form fields> ############################   
            $rules = $this->getRules('add_student');
            $messages = $this->getMessages('add_student');
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return $validator->errors();
            }

            //check if the main phone number is the same as the alternative one
            if ($request->phone1 == $request->phone2) {
                return ["error" => "The main phone number should be different from the alternative one."];
            }
            ##############################</validation of the form fields>############################

            ############################## <inserting the user data> ################################
            $student = new User;
            $student->first_name    = $request->first_name;
            $student->surname       = $request->surname;
            $student->password      = Hash::make($request->password);
            $student->email         = $request->email;
            $student->role_id       = $this->site_settings->students_role_id;
            $student->address       = $request->address;
            $student->phone1        = $request->phone1;
            $student->phone2        = $request->phone2;
            $student->university    = $request->university;
            $student->faculty       = $request->faculty;
            $student->national_id   = $request->national_id;
            $student->switchable_branches   = [session()->get("used_branch")];
            $student->used_branch   = session()->get("used_branch");
            $student->creator_id    = session()->get('user');
            $student->updated_by    = session()->get('user');
            
            if($lead){
                //set lead state to done
                $lead->state = "done";
                $lead->done_date = now();
            }
            
            
            DB::transaction(function () use($student, $lead)
            {
                $student->save();
                if($lead){
                    $lead->save();
                }
            });
            return ["success" => "The student was created successfully."];
            ############################## </inserting the user data> ################################
        } catch (\Exception $ex) {
            return ["error" => $ex->getMessage()];
            return ["error" => "Something went wrong."];
        }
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
        if (!hasAbility(['edit_users'])) {
            abort(403);
        }
        try {
            ############################### <validation of the form fields> ############################
            $site_settings = $this->site_settings;
            //return ["ee"=> strlen($request->surname)];
            $hasAbility['assign_roles'] = hasAbility('assign_roles');
            $info = array();
            if ($hasAbility['assign_roles']) {
                $info['validate_role'] = true;
                $role = Role::findOrFail($request->role);
            } else { //if the current logged user doesn't have the ability to assign roles, the new user will be with "student" role
                $info['validate_role'] = false;
                $role = Role::findOrFail($site_settings->students_role_id);
            }

            $info['password_required'] = false; //not required as it's already set before

            $rules = $this->getRules('storeAndUpdate', $info);
            $messages = $this->getMessages('storeAndUpdate');
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return $validator->errors();
            }

            //check if the user messed up with the form to assign a superior role to a new user
            if ($role->authority <= userDetails('logged', "role")['authority']) {
                return ["error" => "You can't assign a superior or equal role to yours to other users."];
            }
            //check if the user messed up with the form to update a superior user
            if ($user->role->authority <= userDetails('logged', "role")['authority']) {
                return ["error" => "You can't update users who are superior to you."];
            }
            //check if the email address exists to another user
            $same_user_email = User::where('email', '=', $request->email)
                ->where('id', '!=', $user->id)
                ->count();
            if ($same_user_email > 0) {
                return ["error" => "There is another user with the same email address."];
            }
            //check if the main phone number exists to another user
            $same_user_phone    =   User::where('phone1', '=', $request->phone1)
                ->where('id', '!=', $user->id)
                ->count();
            if ($same_user_phone > 0) {
                return ["error" => "There is another user with the same main phone number."];
            }
            //check if the national id exists to another user
            $same_user_national_id  =   User::where('national_id', '=', $request->national_id)
                ->where('id', '!=', $user->id)
                ->count();
            if ($same_user_national_id > 0 and $request->national_id != null) {
                return ["error" => "There is another user with the same national ID."];
            }
            //check if the main phone number is the same as the alternative one
            if ($request->phone1 == $request->phone2) {
                return ["error" => "The main phone number should be different from the alternative one."];
            }
            ##############################</validation of the form fields>############################

            ############################## <inserting the user data> ################################
            $user->first_name   = $request->first_name;
            $user->surname      = $request->surname;
            if($request->password){
                $user->password     = Hash::make($request->password);
            }
            $user->email        = $request->email;
            if ($hasAbility['assign_roles']) {
                $user->role_id      = $role->id;
            }
            $user->address      = $request->address;
            $user->phone1       = $request->phone1;
            $user->phone2       = $request->phone2;
            $user->university   = $request->university;
            $user->faculty      = $request->faculty;
            $user->national_id  = $request->national_id;
            $user->updated_by   = session()->get('user');
            if ($request->branches) {
                $user->switchable_branches = $request->branches;
                $user->used_branch = $request->branches[0];
            } else {
                $user->switchable_branches = [session()->get("used_branch")];
                $user->used_branch = [session()->get("used_branch")];
            }
            $user->save();
            return ["success" => "The user was updated successfully."];
            ############################## </inserting the user data> ################################
        } catch (\Exception $ex) {
            return ["error" => $ex->getMessage()];
            return ["error" => "Something went wrong."];
        }
    }

    /**
     * Suspend the specified resource from storage.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Http\Response
     */
    public function userPointsToMoney(Request $request, User $user, int $money)
    {
        //check permissions
        if (!hasAbility(['edit_users'])) {
            abort(403);
        }
        $site_settings = $this->site_settings;
        $converted_money = convert_money($user, $money);

        //return conversion errors on failure
        if (!array_key_exists("success", $converted_money)) {
            return $converted_money;
        }

        //check if the requested money is more than needed
        switch ($request->process) {
            case 'level_change':
                if ($converted_money["success"] > $site_settings->change_level_price) {
                    return ["error" => "The requested points are greater than needed."];
                }
            break;

            case 'branch_change':
                if ($converted_money["success"] > $site_settings->change_course_branch_price) {
                    return ["error" => "The requested points are greater than needed."];
                }
            break;

            case 'certificate_reservation':
                $certificate = Certificate::find($request->id);
                if($certificate){
                    if ($converted_money["success"] > $certificate->price) {
                        return ["error" => "The requested points are greater than needed."];
                    }
                }else{
                    return ["error" => "Certificate Not Found"];
                }
                
            break;

            default:
                return ["error" => "Unkown Process"];
            break;
        }
        return $converted_money;
    }

    /**
     * Suspend the specified resource from storage.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Http\Response
     */
    public function SuspendUser(user $user)
    {
        //check permissions
        if (!hasAbility(['suspend_users'])) {
            abort(403);
        }
        if ($user->role->authority <= userDetails('logged', "role")['authority']) {
            return ["error" => "You can't suspend any users superior than you."];
        }
        if ($user->suspended == "1") {
            return ["error" => "The user is already suspended."];
        }
        $user->suspended = 1;
        $user->save();
        return ["success" => "The user was suspended successfully."];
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
        if (!hasAbility(['suspend_users'])) {
            abort(403);
        }
        if ($user->role->authority <= userDetails('logged', "role")['authority']) {
            abort(403);
        }
        $user->suspended = 0;
        $user->save();
        return ["success" => "The user was unsuspended successfully."];
    }

    /**
     * Get the forms validation rules by method name.
     *
     * @param    $methodName
     * @return \Illuminate\Http\Response
     */
    protected function getRules($methodName, $info = array())
    {
        switch ($methodName) {
            case "updateSession":
                return $rules = [
                    'session_instructor'    => ['required', Rule::exists('users', 'id')->where(function ($query) {
                        $query->where('role_id', '=', $this->site_settings->instructors_role_id);
                    })],
                    'hours'                 => 'required|numeric|min:0',
                    'deducted_minutes'      => 'required|numeric|min:0',
                    'session_notes'         => 'max:200',
                ];
                break;
            case "follow_up":
                $comm_types = [
                    'phone_call',
                    'email',
                    'facebook',
                    'whastapp',
                    'other'
                ];
                $activities_types = [
                    'follow_up',
                    'report',
                    'other'
                ];
                $rules = [
                    'communication_type'  => ["required", Rule::in($comm_types)],
                    'activity_type'  => ["required", Rule::in($activities_types)],
                    'notes'     => 'required',
                ];
                return $rules;
                break;
            case "storeAndUpdate":
                $rules = [
                    'first_name'    => 'required|min:1|max:20',
                    'surname'       => 'required|min:1|max:20',
                    'email'         => 'required|email|max:255',
                    'phone1'        => 'required|numeric',
                ];
                //remove password validation if it wasn't changed on update
                if (array_key_exists("password_required", $info)) {
                    if ($info['password_required']) {
                        $rules['password'] = 'required|confirmed|min:8';
                    } else {
                        $rules['password'] = 'sometimes|nullable|confirmed|min:8';
                    }
                } else {
                    $rules['password'] = 'sometimes|nullable|confirmed|min:8';
                }
                //check if there is a role field to add the validation rule
                
                if ($info['validate_role']) {
                    $rules['role'] = 'required|exists:roles,id';
                }
                return $rules;
                break;

            case "add_student":
                $rules = [
                    'first_name'    => 'required|min:1|max:20',
                    'surname'       => 'required|min:1|max:20',
                    'email'         => 'required|email|max:255|unique:users,email',
                    'phone1'        => 'required|numeric|unique:users,phone1',
                    'phone2'        => 'nullable|numeric',
                    'address'       => 'max:255',
                    'university'    => 'max:255',
                    'faculty'       => 'max:255',
                    'national_id'   => 'max:255|nullable|sometimes|unique:users,national_id',
                    'password'      => 'required|confirmed|min:8',
                    'branches'      => 'array|exists:branches,id',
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
    protected function getMessages($methodName)
    {
        switch ($methodName) {

            case "updateSession":
                return $messages = [
                    'session_instructor.exists'   => 'The selected user is not an instructor.',
                    'session_instructor.required'     => 'Please select an instructor.',
                ];
                break;
            case "follow_up":
                return $messages = [];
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
                    'password.required'     => 'The password field is rquired.',
                    'password.min'          => "The password should be at least 8 characters.",
                    'password.confirmed'    => "The given passwords don't match.",
                ];
                break;
            case "add_student":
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
                    'email.unique'          => "There is another user with the same email address.",
                    'address.required'      => "Please enter the address",
                    'address.max'           => "The address should be maximum 255 characters.",
                    'phone1.required'       => "Please enter the main phone number.",
                    'phone1.numeric'        => "The main phone number is invalid.",
                    'phone1.unique'         => "There is another user with the same main phone.",
                    'phone2.required'       => "Please enter the alternative phone number.",
                    'phone2.numeric'        => "The alternative phone number is invalid.",
                    'university.required'   => "Please enter the student's university.",
                    'university.max'        => "The university's name is too long.",
                    'faculty.required'      => "Please enter the student's faculty.",
                    'faculty.max'           => "The faculty's name is too long.",
                    'national_id.required'  => "Please enter the student's national id.",
                    'national_id.max'       => "The national id is too long.",
                    'national_id.numeric'   => "The national id is not valid.",
                    'national_id.unique'    => "There is another user with the same national id.",
                    'role.required'         => "Please select a role.",
                    'role.min'              => "The selected role is not valid.",
                    'role.max'              => "The selected role is not valid.",
                    'role.numeric'          => "The selected role is not valid.",
                    'role.exists'           => "This user is not lead or doesn't exist.",
                    'password.required'     => 'The surname should be at least 3 characters.',
                    'password.min'          => "The password should be at least 8 characters.",
                    'password.confirmed'    => "The given passwords don't match.",
                ];
                break;
        }
    }
}
