<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Branch;
use App\Models\Course;
use App\Models\CoursesPackage;
use App\Models\CoursesUser;
use App\Models\Dictionary;
use App\Models\File;
use App\Models\FinancialTransaction;
use App\Models\Group;
use App\Models\Level;
use App\Models\PostponedCoursesUser;
use App\Models\User;
use App\Models\Quiz;
use App\Models\Receipt;
use App\Models\SiteSetting;
use App\Models\StudentsCoursesPackage;
use App\Models\StudentsQuiz;
use App\Models\StudentsReport;
use App\Models\UsersBook;
use App\Models\Voucher;
use Doctrine\DBAL\Types\Type;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use stdClass;

use function PHPUnit\Framework\returnSelf;

class CoursesController extends Controller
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
        //check if the user has the ability to view the courses
        if(!hasAbility(['view_courses'])){
            //return error if the user doesn't have the ability to view courses
            abort(403);
        }
        //put the abilities in an array in order not to use the function "hasAbility" a lot 
        //and reduce queries especially in loops
        $permissions = [
            "edit_courses",
            "add_courses",
            "delete_courses",
            "view_courses_levels",
            "manage_courses_packages",
            "manage_courses_offers",
        ];
        $hasAbility             = hasAbility($permissions, "get_all");
        $dictionaries = Dictionary::all();
        return view('cp.courses.viewCourses', compact('hasAbility', 'dictionaries'));
    }
    
    /**
     * Display a listing of all the courses.
     *
     * @return \Illuminate\Http\Response
     */
    public function viewCoursesAjax($search = "undefined", $state = "all")
    {
        //check if the user has the ability to view the courses
        if(!hasAbility(['view_courses'])){
            //return error if the user doesn't have the ability to view courses
            abort(403);
        }
        try{
            if($search == "undefined" or !$search){
                switch($state){
                    case "all":
                        $courses  =    Course::with('updated_user:id,first_name,surname')
                        ->with('creator:id,first_name,surname')
                        ->with('levels')
                        ->with('packages')
                        ->with('students')
                        ->get();
                    break;
                    case "in-progress":
                        $courses  =    Course::with('updated_user:id,first_name,surname')
                        ->with('creator:id,first_name,surname')
                        ->with('levels')
                        ->with('packages')
                        ->with('students')
                        ->where('state', '=', 'In Progress')
                        ->get();
                    break;
                    case "completed":
                        $courses  =    Course::with('updated_user:id,first_name,surname')
                        ->with('creator:id,first_name,surname')
                        ->with('levels')
                        ->with('packages')
                        ->with('students')
                        ->where('state', '=', 'Completed')
                        ->get();
                    break;
                }
            }else{
                switch($state){
                    case "all":
                        $courses  =    Course::with('updated_user:id,first_name,surname')
                        ->with('creator:id,first_name,surname')
                        ->with('levels')
                        ->with('packages')
                        ->with('students')
                        ->where('name', 'like', "%$search%")
                        ->get();
                    break;
                    case "in-progress":
                        $courses  =    Course::with('updated_user:id,first_name,surname')
                        ->with('creator:id,first_name,surname')
                        ->with('levels')
                        ->with('packages')
                        ->with('students')
                        ->where('state', '=', 'In Progress')
                        ->where('name', 'like', "%$search%")
                        ->get();
                    break;
                    case "completed":
                        $courses  =    Course::with('updated_user:id,first_name,surname')
                        ->with('creator:id,first_name,surname')
                        ->with('levels')
                        ->with('packages')
                        ->with('students')
                        ->where('state', '=', 'Completed')
                        ->where('name', 'like', "%$search%")
                        ->get();
                    break;
                }
            }
            
            if(count($courses)>0){
                foreach ($courses as $course) {
                    $course->updated_user->fullname = makeFullName($course->updated_user);
                    $course->creator->fullname = makeFullName($course->creator);
                    $course->levelsCount = count($course->levels);
                    $course->studentsCount = count($course->students);
                    $course->text = $course->name;
                    $course->levels_link = route("show.course.levels", ["course" => $course->id]);
                    $course->packages_link = route("show.course.packages", ["course" => $course->id]);
                    $course->offers_link = route("show.course.offers", ["course" => $course->id]);

                    if($course->levels){
                        foreach ($course->levels as $level) {
                            $level->text = $level->name; // for select2
                        }
                    }

                    if($course->packages){
                        foreach ($course->packages as $package) {
                            $package->text = $package->name; // for select2
                        }
                    }
                }
                /* for($i = 0; $i < count($courses); $i++) {
                    $courses[$i]->updated_user->fullname = makeFullName($courses[$i]->updated_user);
                    $courses[$i]->creator->fullname = makeFullName($courses[$i]->creator);
                    $courses[$i]->levelsCount = count($courses[$i]->levels);
                    $courses[$i]->studentsCount = count($courses[$i]->students);
                    $courses[$i]->text = $courses[$i]->name;
                } */
            }
            
            return $courses;
        }catch(\Exception $ex){
            //return ['error' => $ex->getMessage()];
            return ['error' => 'Something went wrong.'];
        }
    }

    /**
     * Display a listing of all the courses.
     *
     * @return \Illuminate\Http\Response
     */
    public function viewStudentCoursesAjax(User $user, $search = "undefined")
    {
        //check if the user has the ability to view the courses
        if(!hasAbility(['view_courses'])){
            //return error if the user doesn't have the ability to view courses
            abort(403);
        }
        $site_settings = $this->site_settings;
        
        if($search == "undefined"){
            $studentCourses  =    CoursesUser::where('user_id', $user->id)
            ->with('course')
            ->with("student_package")
            ->with("branch")
            ->get();
        }else{
            $studentCourses  =    CoursesUser::leftJoin('courses', 'courses.id', '=', 'courses_users.course_id')
            ->with('course')
            ->with("student_package")
            ->with("branch")
            ->where('user_id', $user->id)
            ->where('courses.name', 'like', "%$search%")
            ->get([
                'courses.name',
                'courses_users.*'
            ]);
        }
        
        try{
            //prepare the data for select2
            if(count($studentCourses)>0){
                foreach ($studentCourses as $studentCourse) {
                    //prepare the courses names for select2
                    $studentCourse->text = $studentCourse->course->name;
                    
                    //prepare the levels names for select2
                    if(count($studentCourse->course->levels)>0){
                        foreach ($studentCourse->course->levels as $level) {
                            $level->text = $level->name;
                        }
                        for ($x=0; $x < count($studentCourse->course->levels); $x++) {
                            $studentCourse->course->levels[$x]->text = $studentCourse->course->levels[$x]->name;
                        }
                    }

                    //prepare the groups names for select2
                    if(count($studentCourse->course->groups)>0){
                        
                        foreach ($studentCourse->course->groups as $group) {
                            $group->text = $group->name;
                        }
                    }

                    //prepare the books names for select2
                    if(count($studentCourse->course->books)>0){
                        foreach ($studentCourse->course->books as $book) {
                            $book->text = $book->name;
                        }
                    }
                    
                    switch ($studentCourse->student_package->level_change_price_system) {
                        case 'system_price':
                            $studentCourse->process_price = $site_settings->change_level_price;
                        break; 
                        case 'course_price':
                            $studentCourse->process_price = $studentCourse->course->level_price;
                        break;
                    }
                }
            }
            return $studentCourses;
        }catch(\Exception $ex){
            return ['error' => $ex->getMessage()];
            return ['error' => 'Something went wrong.'];
        }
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
        if(!hasAbility(['add_courses'])){
            abort(403);
        }
        try{
            ############################### <validation of the form fields> ############################
            $info['new_course'] = true;
            $rules = $this->getRules('storeAndUpdate', $info);
            $messages = $this->getMessages('storeAndUpdate');
            $validator = Validator::make($request->all(), $rules,$messages);
            if($validator->fails()){
                return $validator->errors();                    
            }
            
            //minimum number of in a row is not 0
            if($request->max_absence_in_a_row > 0 and $request->max_absence_in_a_row < 2){
                return ["error" => "The minimum number to enable max absence in a row is 2."];
            }

            //minimum number of in a row should be fewer than the maximum number
            if($request->max_absence_in_a_row > 0 and $request->max_absence_in_a_row > $request->max_absence_times){
                return ["error" => "Max absence times in a row must be fewer than the maximum number of absence times."];
            }

            //minimum number of in a row is not 0
            if($request->max_apology_in_a_row > 0 and $request->max_apology_in_a_row < 2){
                return ["error" => "The minimum number to enable max apology in a row is 2."];
            }
            //minimum number of in a row should be fewer than the maximum number
            if($request->max_apology_in_a_row > 0 and $request->max_apology_in_a_row > $request->max_apology_times){
                return ["error" => "Max apologies in a row must be fewer than the maximum number of apologies."];
            }
            ##############################</validation of the form fields>############################
            
            ############################ <uploading & inserting the course's image>###################
            //Get the model classes
            $course = new Course;
            ############################## <inserting the course data> ################################
            $course->name                   = $request->course_name;
            $course->description            = $request->description;
            $course->level_time             = $request->level_time;
            $course->level_price            = $request->level_price;
            $course->max_absence_times      = $request->max_absence_times;
            $course->max_absence_in_a_row   = $request->max_absence_in_a_row;
            $course->max_apology_times      = $request->max_apology_times;
            $course->max_apology_in_a_row   = $request->max_apology_in_a_row;
            $course->dictionary_id          = $request->dictionary;
            $course->creator_id             = session()->get('user');
            $course->updated_by             = session()->get('user');
            $course->save();
            if($request->file()) {
                $filePath                   = $request->file('image')->storeAs('courses/'.date("Y-M-d"),$course->id . ".png",'public_uploads');
                $course->image              = '/public/uploads/courses/'.date("Y-M-d")."/". $course->id . ".png";
                $course->save();
            }
            ############################# </inserting the course data> #################################
            return ["success"=> "The course was created successfully."];
        }catch(\Exception $ex){
            return ["error"=> $ex->getMessage()];
            return ["error"=> "Something went wrong."];
        }
    }

    /**
     * Show the levels of a specified course.
     *
     * @param  \App\Models\course  $course
     * @return \Illuminate\Http\Response
     */
    public function showCourseLevels(Course $course)
    {
        //check if the user has the ability to edit any courses
        if (!hasAbility(['view_courses_levels'])){
            abort(403); 
        }
        $currentUserID= session()->get('user');
        //get the quizzes for (Adding and editing levels) forms
        $quizzes =  Quiz::select('quizzes.id', 'quizzes.name', 'quizzes.creator_id', 'users.first_name', 'users.surname')
                    ->leftJoin('users', 'quizzes.creator_id', '=', 'users.id')
                    ->orderByRaw(
                        "CASE WHEN quizzes.creator_id = '$currentUserID' THEN 1 ELSE 2 END ASC"
                    )->get();
        // preceed the quiz name by the quiz creator name
        foreach($quizzes as $quiz){
            if($quiz->creator_id == $currentUserID){
                $quiz->name = "By You: " . $quiz->name;
            }else{
                $quiz->name = "By " . $quiz->first_name ." " . $quiz->surname . ": " . $quiz->name;
            }
        }
        $hasAbility['edit_courses'] = hasAbility('edit_courses');
        return view('cp.courses.viewCourseLevels', compact('course', 'quizzes','hasAbility')); 
    }  

    /**
     * Show the levels of a specified course via AJAX.
     *
     * @param  \App\Models\course  $course
     * @return \Illuminate\Http\Response
     */
    public function showCourseLevelsAjax(Course $course)
    {
        //check if the user has the ability to edit any courses
        if (!hasAbility(['view_courses_levels'])){
            abort(403); 
        }
        $currentUserID= session()->get('user');
        //get the quizzes for (Adding and editing levels) forms
        $quizzes =  Quiz::select('quizzes.id', 'quizzes.name', 'quizzes.creator_id', 'users.first_name', 'users.surname')
                    ->leftJoin('users', 'quizzes.creator_id', '=', 'users.id')
                    ->orderByRaw(
                        "CASE WHEN quizzes.creator_id = '$currentUserID' THEN 1 ELSE 2 END ASC"
                    )->get();
        // preceed the quiz name by the quiz creator name
        foreach($quizzes as $quiz){
            if($quiz->creator_id == $currentUserID){
                $quiz->name = "By You: " . $quiz->name;
            }else{
                $quiz->name = "By " . $quiz->first_name ." " . $quiz->surname . ": " . $quiz->name;
            }
        }
        $hasAbility['edit_courses'] = hasAbility('edit_courses');
        return view('cp.courses.viewCourseLevels', compact('course', 'quizzes','hasAbility')); 
    } 
    /**
     * Show the levels of a specified course.
     *
     * @param  \App\Models\course  $course
     * @return \Illuminate\Http\Response
     */
    public function getCourseLevelsAjax(Course $course, $search = "undefined")
    {
        //check if the user has the ability to edit any courses
        if (!hasAbility(['view_courses_levels'])){
            return ["You don't have sufficient permissions to perform this action."]; 
        }
        if($search == "undefined" or $search == ""){
            $levels = Level::where("course_id", $course->id)->get();
        }else{
            $levels = Level::where("course_id", $course->id)->where("name", "like", "%$search%")->get();
        }

        foreach ($levels as  $level) {
            $level->text = $level->name;
        }
        return $levels;
    }

    /**
     * Show the groups of a specified course.
     *
     * @param  \App\Models\course  $course
     * @return \Illuminate\Http\Response
     */
    public function getCourseGroupsAjax(Course $course, Branch $branch, $search = "undefined")
    {
        //check if the user has the ability to edit any courses
        if (!hasAbility(['view_courses_levels'])){
            return ["You don't have sufficient permissions to perform this action."]; 
        }
        if($search == "undefined" or $search == ""){
            $groups = Group::where("course_id", $course->id)
            ->where("branch", $branch->id)
            ->where("state", "!=", "suspended")
            ->get();
        }else{
            $groups = Group::where("course_id", $course->id)
            ->where("branch", $branch->id)
            ->where("state", "!=", "suspended")
            ->where("name", "like", "%$search%")
            ->get();
        }

        foreach ($groups as  $group) {
            $group->text = $group->name;
        }
        return $groups;
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\course  $course
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, course $course)
    {
        //check if the user has the ability to edit any courses
        if (!hasAbility(['edit_courses'])){
            abort(403);
        }
        try{
            ############################### <validation of the form fields> ############################
                $info['new_course'] = true;
                $rules = $this->getRules('storeAndUpdate', $info);
                $messages = $this->getMessages('storeAndUpdate');
                $validator = Validator::make($request->all(), $rules,$messages);
                if($validator->fails()){
                    return $validator->errors();
                }
                //minimum number of in a row is not 0
                if($request->max_absence_in_a_row > 0 and $request->max_absence_in_a_row < 2){
                    return ["error" => "The minimum number to enable max absence in a row is 2."];
                }
                
                //minimum number of in a row should be fewer than the maximum number
                if($request->max_absence_in_a_row > 0 and $request->max_absence_in_a_row > $request->max_absence_times){
                    return ["error" => "Max absence times in a row must be fewer than the maximum number of absence times."];
                }

                //minimum number of in a row is not 0
                if($request->max_apology_in_a_row > 0 and $request->max_apology_in_a_row < 2){
                    return ["error" => "The minimum number to enable max apology in a row is 2."];
                }
                //minimum number of in a row should be fewer than the maximum number
                if($request->max_apology_in_a_row > 0 and $request->max_apology_in_a_row > $request->max_apology_times){
                    return ["error" => "Max apologies in a row must be fewer than the maximum number of apologies."];
                }
            ##############################</validation of the form fields>############################

            ############################## <inserting the course data> ################################
                $course->name                   = $request->course_name;
                $course->description            = $request->description;
                $course->state                  = $request->state;
                $course->level_time             = $request->level_time;
                $course->level_price            = $request->level_price;
                $course->max_absence_times      = $request->max_absence_times;
                $course->max_absence_in_a_row   = $request->max_absence_in_a_row;
                $course->max_apology_times      = $request->max_apology_times;
                $course->max_apology_in_a_row   = $request->max_apology_in_a_row;
                $course->dictionary_id          = $request->dictionary;
                $course->updated_by             = session()->get('user');
                if($request->file()){
                    if (file_exists($course->image)){
                        unlink($course->image);
                    }
                    $filePath = $request->file('image')->storeAs('courses/'.date("Y-M-d"),$course->id . ".png",'public_uploads');
                    $course->image          = '/public/uploads/courses/'.date("Y-M-d")."/". $course->id . ".png";
                }
                $course->save();
            ############################# </inserting the course data> #################################
            return ["success"=> "The course was updated successfully."];
            
        }catch(\Exception $ex){
            return ["error"=> $ex->getMessage()];
            return ["error"=> "Something went wrong."];
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\course  $course
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, Course $course)
    {
        //check if the user has the ability to delete any course
        if(!hasAbility(['delete_courses'])){
            abort(403);
        }
        try{
            ############################ <validation_of_the_form_fields> #########################
                $rules = $this->getRules('delete');
                $messages = $this->getMessages('delete');
                $validator = Validator::make($request->all(), $rules,$messages);
                if($validator->fails()){
                    return $validator->errors();
                }
                //check user's password confirmation
                $userData =  user::findOrFail(session()->get("user"));
                if (!$userData) return ["error"=> "Your account seems to be deleted."];
                //if the password is correct, check if the user is suspended
                if (Hash::check($request->password, $userData->password)){
                    if($userData->suspended){
                        return ["error"=> "Your account is suspended."];
                    }
                }else{
                    return ["error"=> "Wrong Password."];
                }
            ############################ </validation_of_the_form_fields> #########################
        }catch(\Exception $ex){
            //return ["error"=> $ex->getMessage()];
            return ["error"=> "Something went wrong."];
        }
        $course->delete_all();
        return ["success"=> "The course was deleted successfully."];
    }
    
    /**
     * enroll a new student into a course.
     *
     * @param  \App\Models\course  $course
     * @return \Illuminate\Http\Response
     */
    public function enrolment(Request $request, course $course, User $user)
    {
        //check if the user has the ability to delete any course
        if(!hasAbility(['enroll_courses_students'])){
            abort(403);
        }
        //prevent enrolling suspended users
        if($user->suspended == "1"){
            return ["error" => "The selected user is suspended."];
        }
        ################################  <course_package_validation> #####################################
            //check if the package must have a specific preceeding package
            $package = CoursesPackage::find($request->course_package);
            if(!$package){
                return ["error" => "Package not found"];
            }
        ################################  </course_package_validation> #####################################

        ############################ <validation of the form fields> #########################
            $rules = $this->getRules('enrolment', ["course_id"=> $course->id]);
            $messages = $this->getMessages('enrolment');
            $validator = Validator::make($request->all(), $rules,$messages);
            if($validator->fails()){
                return $validator->errors();
            }
            //prevent minus remaining
            if($request->paid > $package->price){
                return ["error" => "Remaining money can't be below 0."];
            }else{
                $remaining = $package->price - $request->paid_money;
            }
            $voucherDiscount = 0;
            //check if the user has a voucher
            if($request->voucher){
                //check if the employee has changed the voucher after applying it
                $voucher_info = new stdClass;
                $voucher_info->course = $course->id;
                $voucher_info->user_id = $user->id;
                $voucher_info->price = $package->price;
                $check_voucher =  getVoucher($request->voucher, $voucher_info);
                if(!array_key_exists("discount",$check_voucher)){
                    return $check_voucher;
                }else{//get data of the voucher
                    $voucher = Voucher::where("code", $request->voucher)->first();
                    $voucherDiscount = $check_voucher["discount"];
                    //prevent minus remaining
                    if($request->paid_money + $voucherDiscount > $package->price){
                        return ["error" => "Remaining money can't be below 0."];
                    }else{
                        $remaining = $package->price - ($request->paid_money + $voucherDiscount);
                    }
                }
            }else{
                $voucher = null;
            }
            //check if the user exists on the same course to determine whether to create a new course
            //reservation or just buy a new package
            $course_user = CoursesUser::where("course_id", $course->id)
                                        ->where("user_id", $user->id)
                                        ->first();
        ######################## </validation of the form fields> ##############################
        
        

        ################################  <add_update_course_user> #####################################
            if(!$course_user){
                //in case the student is new to the course, his info will be of a normal new enrolment
                $course_user = new CoursesUser;
                $course_user->level_id = $package->starting_level_id;
                $course_user->creator_id = session()->get("user");
                $course_user->course_id = $course->id;
                $course_user->user_id = $user->id;
                $course_user->branch_id = session()->get("used_branch");
                $course_user->absence_times = 0;
                $course_user->group_id = null;
                $course_user->state = "waiting_group";

                //check the package that should preceed this one
                if($package->preceeding_package_id){
                    return ["error" => 'Student should have "' . $package->preceeding_pacakge->name . '" before enrolling into this pacakge.'];
                }
            }else{
                //in case the student was already enrolled, we'll check if the option to change 
                //his current level to the new package starting level is active
                if($request->change_level_to_package_starting_level){
                    $course_user->level_id = $package->starting_level_id;
                    $course_user->group_id = null;
                    $course_user->state = "waiting_group";
                }

                //check the package that should preceed this one
                if($package->preceeding_package_id and $package->preceeding_package_id != $course_user->package_id){
                    return ["error" => "This package can't follow the current one"];
                }
            }
            $course_user->package_id = $package->id;
            $course_user->max_user_level = $package->ending_level_id;
            $course_user->updated_by = session()->get("user");
        ################################  </add_update_course_user> #####################################

        ################################  <student_course_package> #####################################
            //add student course package 
            $student_package = new StudentsCoursesPackage;
            $student_package->package_id = $package->id;
            $student_package->user_id = $user->id;
            $student_package->original_price = $package->price;
            $student_package->level_change_price_system = $request->level_change_price_system;
            if($request->voucher){
                $student_package->voucher_id = $voucher->id;
                $student_package->price_after_voucher = $package->price - $voucherDiscount;
            }else{
                $student_package->price_after_voucher = $package->price;
            }
            $student_package->creator_id = session()->get("user");
            $student_package->updated_by = session()->get("user");
        ################################  </student_course_package> #####################################

        ######################### <Receipt_and_financial_transaction> ######################################
            if ($package->price > 0){
                //add the receipt        
                $receipt = new Receipt;
                $receipt->student_id = $user->id;
                $receipt->title = 'Enrolment to "' . $course->name . '" course: ' . $package->name . '.';
                $receipt->course_id = $course->id;
                $receipt->cost = $package->price;
                $receipt->paid = $request->paid_money;
                if($request->voucher){
                    $receipt->voucher_code = $request->voucher;
                    $receipt->voucher = $voucherDiscount;
                }else{
                    $receipt->voucher_code = "";
                    $receipt->voucher = 0;
                }
                $receipt->remaining = $remaining;
                $receipt->creator_id = session()->get("user");
                $receipt->updated_by = session()->get("user");
                $receipt->branch_id  = session()->get('used_branch');
                

                //add the transaction        
                $transaction = new FinancialTransaction;
                $transaction->amount        = $receipt->paid;
                $transaction->description   = "Course Enrollment";
                $transaction->in_out        = "Opt-in";
                $transaction->confirmed     = "1";
                $transaction->type          = "course_enrollment";
                $transaction->creator_id    = session()->get("user");
                $transaction->updated_by    = session()->get("user");
                $transaction->branch_id     = session()->get('used_branch');
            }
        ########################### </Receipt_and_financial_transaction> ###################################

        ########################### <add_note_to_student_reports> ###################################
            //add a note of the enrolment into the student's report
            $student_report_note = new StudentsReport;
            $student_report_note->student_id = $user->id;
            $student_report_note->course_id  = $course_user->course_id;
            $student_report_note->level_id   = $course_user->level_id;
            $student_report_note->notes      = 'Enrolled in "'. $course_user->course->name . '" with package: "' . $package->name . '"';
            $student_report_note->creator_id = session()->get("user");
            $student_report_note->updated_by = session()->get("user");
        ########################### </add_note_to_student_reports> ###################################

        ########################### <reserving_package_books_and_exams> ###################################
            //exams
            $exams = [];
            foreach ($package->exams as $exam) {
                $exams[] = [
                    'student_id' => $user->id,
                    'quiz_id' => $exam->id,
                    'score' => 0,
                    'passed' => -1,
                    'paid' => 1,
                    'creator_id' => session()->get("user"),
                    'updated_by' => session()->get("user"),
                ];
            }

            //exams
            $books = [];
            foreach ($package->books as $book) {
                $books[] = [
                    'student_id' => $user->id,
                    'book_id' => $book->id,
                    'issued' => 0,
                    'creator_id' => session()->get("user"),
                    'updated_by' => session()->get("user"),
                ];
            }

        ########################### </reserving_package_books_and_exams> ###################################

        
        try{
            //do all the insertion inside a database transaction so that it can be rolled back on error
            DB::transaction(function () use($receipt, $transaction, $package, $request, $exams, $books, $student_report_note, $course_user, $voucher, $student_package)
            {
                //financials
                if ($package->price > 0){
                    $receipt->save();
                    $transaction->receipt_id    = $receipt->id;
                    $transaction->save();
                }
                //add +1 to the voucher usage times
                if($request->voucher){
                    $voucher->times_used = $voucher->times_used + 1;
                    $voucher->save();
                }

                $student_package->save();
                $course_user->student_package_id = $student_package->id;
                $course_user->save();
                $student_report_note->save();

                //exams
                if(count($exams) > 0){
                    StudentsQuiz::insert($exams);
                }

                //books
                if(count($books) > 0){
                    UsersBook::insert($books);
                    Book::whereIn("id", collect($books)->pluck("id"))->decrement("copies_number",count($books));
                }
                
            });

            $response["success"] =  "The user was enrolled successfully.";
            if($package->price > 0){
                $response["receipt_link"] = route("print.receipt", ["receipt"=> $receipt->id]);
            }
            return $response;
        }catch (\Exception $ex){
            //throw $ex;
            //return ['error' => $ex->getMessage()];
            return ['error' => 'Something went wrong.'];
        }
    }
    
        /**
     * enroll a new student into a course.
     *
     * @param  \App\Models\course  $course
     * @return \Illuminate\Http\Response
     */
    public function updateStudentCourse(Request $request, CoursesUser $student_course)
    {
        //check if the user has the ability to delete any course
        if(!hasAbility(['edit_student_course_manually'])){
            abort(403);
        }
        
        ############################ <validation of the form fields> #########################
            $rules = $this->getRules('updateStudentCourse');
            $messages = $this->getMessages('updateStudentCourse');
            $validator = Validator::make($request->all(), $rules,$messages);
            if($validator->fails()){
                return $validator->errors();
            }

            if(!in_array($request->course_branch, auth()->user()->switchable_branches)){
                return ["error" => "The selected branch doesn't exist."];
            }

            $student_level = Level::findOrFail($request->student_level);
            $student_max_level = Level::findOrFail($request->student_max_level);

            if($student_level->level_order > $student_max_level->level_order){
                return ["error" => "The selected level is ahead of the ending level of the student current course."];
            }

        ######################## </validation of the form fields> ##############################
        
        ################################  <update_course_user> #####################################
            //in case the student is new to the course, his info will be of a normal new enrolment
            $student_course->branch_id = $request->course_branch;
            $student_course->level_id = $request->student_level;
            $student_course->max_user_level = $request->student_max_level;
            $student_course->updated_by = session()->get("user");
            $student_course->branch_id = session()->get("used_branch");
            $student_course->absence_times = $request->absence_times;
            $student_course->apology_times = $request->apology_times;
            $student_course->group_id = $request->student_group;
            $student_course->state = $request->state;
            $student_course->points = $request->points;
        ################################  </update_course_user> #####################################

        try{
            $student_course->save();
            $response["success"] =  "Updated Successfully.";
            return $response;
        }catch (\Exception $ex){
            //throw $ex;
            //return ['error' => $ex->getMessage()];
            return ['error' => 'Something went wrong.'];
        }
    }

    /**
     * Postpone User Course until a specific date.
     *
     * @param  \App\Models\course  $course
     * @return \Illuminate\Http\Response
     */
    public function postponeUserCourse(Request $request, $type, CoursesUser $user)
    {
        //check if the logged user has the ability to postpone students courses
        if (!hasAbility(['postpone_student_course'])){
            abort(403);
        }
        //I wrote this part here instead of ssetting it as a default value in the method parameters because I wanted to
        //put "type" before "courseUser" in the route thats why I need to make "$type" required in the parameters
        //so that it can be before the required "$user"
        if($type != "free"){
            $type = "paid";
        }
        
        $site_settings = $this->site_settings;
        ############################### <validation of the form fields> ############################
            $rules = $this->getRules('postpone_user_course', ["type" => $type]);
            $messages = $this->getMessages('postpone_user_course');
            $validator = Validator::make($request->all(), $rules,$messages);
            if($validator->fails()){
                return $validator->errors();
            }
            //check if the user is expelled
            if($user->state == "expelled"){
                return ["error" => "The student is expelled."];
            }
            if($user->state == "postponed"){
                return ["error" => "The student's course is already posponed."];
            }
            //check the selected date
            if(strtotime($request->postpone_date) <= strtotime(date("Y-m-d",time()))){
                return ["error" => "Selected date must not be behind or the same as today."];
            }

            if($type == "paid"){
                //check the minus remaining
                $days_of_postpone       = (strtotime($request->postpone_date) - strtotime(date("Y-m-d",time()))) / 86400;
                $price                  = $site_settings->day_postpone_price * $days_of_postpone;
                if($request->paid_money > $price){
                    return ["error" => "Remaining money must not be below zero."];
                }
            }
            
        ##############################</validation of the form fields>############################

        try{
            
            ############################## <postpone_the_user_course> ################################
                $postpone_data = new PostponedCoursesUser;
                $postpone_data->course_user = $user->id;
                $postpone_data->postponed_until = $request->postpone_date;
                $postpone_data->valid = 1;
                $postpone_data->save();
                
                if($site_settings->day_postpone_price > 0 and $type != "free"){
                    //add the receipt
                    $receipt                = new Receipt;
                    $receipt->student_id    = $user->user_id;
                    $receipt->course_id     = $user->course_id;
                    ($days_of_postpone > 1)? $days_word = "days" : $days_word = "day";
                    $receipt->title         = "Postponement of " . $user->student->fullname . "'s course (" . $user->course->name . ") for " . $days_of_postpone .  " $days_word.";
                    $receipt->cost          = $price;
                    $receipt->paid          = $request->paid_money;
                    $receipt->remaining     = $price - $request->paid_money;
                    $receipt->creator_id    = session()->get('user');
                    $receipt->updated_by    = session()->get('user');
                    $receipt->branch_id     = session()->get('used_branch');
                    $receipt->save();

                    //add the transaction
                    $transaction = new FinancialTransaction;
                    $transaction->amount        = $receipt->paid;
                    $transaction->description   = "Course Postponement";
                    $transaction->in_out        = "Opt-in";
                    $transaction->type          = "student_process";
                    $transaction->confirmed     = "1";
                    $transaction->receipt_id    = $receipt->id;
                    $transaction->creator_id    = session()->get('user');
                    $transaction->updated_by    = session()->get('user');
                    $transaction->branch_id     = session()->get('used_branch');
                    $transaction->save();

                    //the link of the receipt to be printed
                    $response["receipt_link"] = route("print.receipt", ["receipt"=> $receipt->id]);
                }
                
                //update student's state
                $student_current_state  = $user->state;      //for the rollback process if an exception happens
                $student_updated_by     = $user->updated_by; //for the rollback process if an exception happens
                $user->state = "postponed";
                $user->group_id = null;
                $user->updated_by = session()->get('user');
                $user->save();

                //add a note of the action into the student's report
                $student_report_note = new StudentsReport;
                $student_report_note->student_id = $user->student->id;
                $student_report_note->course_id  = $user->course->id;
                $student_report_note->group_id  = $user->group_id;
                $student_report_note->level_id   = $user->level_id;
                ($days_of_postpone > 1)? $days_word = "days" : $days_word = "day";
                $student_report_note->notes      = "Postponed \"" . $user->course->name . "\" course for $days_of_postpone $days_word.";
                $student_report_note->creator_id = session()->get("user");
                $student_report_note->updated_by = session()->get("user");
                $student_report_note->save();

                $response["success"] = "The student's course was postponed successfully.";
            ############################# </postpone_the_user_course> #################################
            return $response;
            
        }catch(\Exception $ex){

            //roll back
            $student_report_note->delete();
            if($site_settings->day_postpone_price > 0 and $type != "free"){
                $receipt->delete();
                $transaction->delete();
                $postpone_data->delete();
                $user->state = $student_current_state;
                $user->updated_by = $student_updated_by;
                $user->save();
            }
            return ["error"=> $ex->getMessage()];
            return ["error"=> "Something went wrong."];
        }
    }    
    
    
    /**
     * Postpone User Course until a specific date.
     *
     * @param  \App\Models\course  $course
     * @return \Illuminate\Http\Response
     */
    public function reJoinCourse(Request $request, CoursesUser $user)
    {
        //check if the logged user has the ability to postpone students courses
        if (!hasAbility(['rejoin_student_course'])){
            abort(403);
        }
        try{
            $site_settings = $this->site_settings;
            ############################### <validation of the form fields> ############################
                $rules = $this->getRules('rejoin_course');
                $messages = $this->getMessages('rejoin_course');
                $validator = Validator::make($request->all(), $rules,$messages);
                if($validator->fails()){
                    return $validator->errors();
                }
                //check if the user is expelled
                if(!in_array($user->state, ["postponed", "expelled"])){
                    return ["error" => "The student is neither postponed nor expelled."];
                }

                //check the minus remaining
                $price                  = $site_settings->rejoin_course_price;
                if($request->paid_money > $price){
                    return ["error" => "Remaining money must not be below zero."];
                }
            ##############################</validation of the form fields>############################

            ############################## <postpone_the_user_course> ################################

                //add a note of the action into the student's report
                $student_report_note = new StudentsReport;
                $student_report_note->student_id    = $user->student->id;
                $student_report_note->course_id     = $user->course->id;
                $student_report_note->group_id      = $user->group_id;
                $student_report_note->level_id      = $user->level_id;
                $student_report_note->notes         = "Rejoined \"" . $user->course->name . "\" course.";
                $student_report_note->creator_id    = session()->get("user");
                $student_report_note->updated_by    = session()->get("user");

                //update student's state
                $student_current_state  = $user->state;      //for the rollback process if an exception happens
                $student_updated_by     = $user->updated_by; //for the rollback process if an exception happens
                if ($user->state == "postponed"){//if user was posponed, just make him/her active
                    
                    $user->state = "active";
                    $user->updated_by = session()->get('user');

                    //cancel the postponement
                    $postpone_data = PostponedCoursesUser::where("course_user", $user->id)
                    ->where('valid', '1')
                    ->orderBy("id", "DESC")
                    ->first();
                    $postpone_data->valid = 0;
                    
                    DB::transaction(function () use($user, $postpone_data, $student_report_note)
                    {
                        $user->save();
                        $postpone_data->save();
                        $student_report_note->save();
                    });
                }elseif ($user->state == "expelled") {//if user was expelled, restart absence and apologies times
                    $user->absence_times = 0;
                    $user->apology_times = 0;
                    $user->state = "active";
                    $user->updated_by = session()->get('user');

                    //check if the process needs a transaction and a receipt
                    if($site_settings->rejoin_course_price > 0){
                        //add the receipt
                        $receipt                = new Receipt;
                        $receipt->student_id    = $user->user_id;
                        $receipt->course_id     = $user->course_id;
                        $receipt->title         = "Rejoining a course (". $user->course->name .")";
                        $receipt->cost          = $site_settings->rejoin_course_price;
                        $receipt->paid          = $request->paid_money;
                        $receipt->remaining     = $price - $request->paid_money;
                        $receipt->creator_id    = session()->get('user');
                        $receipt->updated_by    = session()->get('user');
                        $receipt->branch_id     = session()->get('used_branch');
                        

                        //add the transaction
                        $transaction = new FinancialTransaction;
                        $transaction->amount        = $request->paid_money;
                        $transaction->description   = "Rejoining a course";
                        $transaction->in_out        = "Opt-in";
                        $transaction->type          = "student_process";
                        $transaction->confirmed     = "1";
                        
                        $transaction->creator_id    = session()->get('user');
                        $transaction->updated_by    = session()->get('user');
                        $transaction->branch_id     = session()->get('used_branch');
                        

                        DB::transaction( function () use($receipt, $transaction, $user, $student_report_note)
                        {
                            $receipt->save();
                            $transaction->receipt_id    = $receipt->id;
                            $transaction->save();
                            $user->save();
                            $student_report_note->save();
                        });
                        //the link of the receipt to be printed
                        $response["receipt_link"] = route("print.receipt", ["receipt"=> $receipt->id]);
                    }else{
                        DB::transaction(function () use($user, $student_report_note)
                        {
                            $user->save();
                            $student_report_note->save();
                        });
                    }

                }
                
                $response["success"] = "The student's rejoined successfully.";
            ############################# </postpone_the_user_course> #################################
            
            return $response;
            
        }catch(\Exception $ex){
            if($site_settings->rejoin_course_price > 0){
                $receipt->delete();
                $transaction->delete();
                $user->state = $student_current_state;
                $user->updated_by = $student_updated_by;
                $user->save();
            }
            //return ["error"=> $ex->getMessage()];
            return ["error"=> "Something went wrong."];
        }
    }    
    
    /**
     * Postpone User Course until a specific date.
     *
     * @param  \App\Models\course  $course
     * @return \Illuminate\Http\Response
     */
    public function ChangeStudentCourseBranch(Request $request)
    {
        //check if the logged user has the ability to postpone students courses
        if (!hasAbility(['change_student_course_branch'])){
            return ["error" => "You don't have sufficient permissions to perform this action."];
        }
        
        $student_course = CoursesUser::findOrFail($request->course);
        $branch = Branch::findOrFail($request->branch);
        $site_settings = $this->site_settings;
        ############################### <validation of the form fields> ############################
            $rules = $this->getRules('change_course_branch');
            $messages = $this->getMessages('change_course_branch');
            $validator = Validator::make($request->all(), $rules,$messages);
            if($validator->fails()){
                return $validator->errors();
            }
            if($student_course->student->state == "suspended"){
                return ["error" => "This user is suspended."];
            }
            //check course state to disallow any actions if the user in not active
            if($student_course->state == "expelled"){
                return ["error" => "The student is expelled."];
            }
            if($student_course->state == "postponed"){
                return ["error" => "The student's course is posponed."];
            }
            if($student_course->state == "finished"){
                return ["error" => "The student's finished the course."];
            }
            

            //check the minus remaining
            $converted_money = convert_money($student_course->student, $request->converted_money);
            if(!array_key_exists("success", $converted_money)){
                return $converted_money;
            }
            $price                  = $site_settings->change_course_branch_price;
            if($request->paid_money + $converted_money["success"] > $price){
                return ["error" => "The paid money is more than the cost."];
            }

            //Check if the branch didn't change
            if($student_course->branch_id == $branch->id){
                return ["error" => "The course is already in this branch."];
            }
        ##############################</validation of the form fields>############################

        //add a note of the action into the student's report
        $student_report_note = new StudentsReport;
        $student_report_note->student_id = $student_course->student->id;
        $student_report_note->course_id  = $student_course->course->id;
        $student_report_note->group_id  = $student_course->group_id;
        $student_report_note->level_id   = $student_course->level_id;
        $student_report_note->notes      = "Changed \"" . $student_course->course->name . "\" branch to " . $branch->name . ".";
        $student_report_note->creator_id = session()->get("user");
        $student_report_note->updated_by = session()->get("user");
        
        //change course branch and remove the user from the group
        $student_course->branch_id  = $branch->id;
        $student_course->group_id   = null;
        $student_course->state   = "waiting_group";

        //check if the process needs a transaction and a receipt
        if($site_settings->change_course_branch_price > 0){
            //add the receipt
            $receipt                = new Receipt;
            $receipt->student_id    = $student_course->user_id;
            $receipt->course_id     = $student_course->course_id;
            $receipt->title         = "Changed the course(". $student_course->course->name .") branch.";
            $receipt->cost          = $site_settings->change_course_branch_price;
            $receipt->paid          = $request->paid_money + $converted_money["success"];
            $receipt->remaining     = $price - $receipt->paid;
            $receipt->creator_id    = session()->get('user');
            $receipt->updated_by    = session()->get('user');
            $receipt->branch_id     = session()->get('used_branch');
            

            //add the transaction
            $transaction = new FinancialTransaction;
            $transaction->amount        = $request->paid_money;
            $transaction->description   = "Course Branch Change";
            $transaction->in_out        = "Opt-in";
            $transaction->type          = "student_process";
            $transaction->confirmed     = "1";
            $transaction->creator_id    = session()->get('user');
            $transaction->updated_by    = session()->get('user');
            $transaction->branch_id     = session()->get('used_branch');

            //add a transaction for the converted points money
            $converted_money_transaction = null;
            if($converted_money["success"] and $converted_money["success"] > 0){
                $converted_money_transaction = new FinancialTransaction;
                $converted_money_transaction->amount        = -$converted_money["success"];
                $converted_money_transaction->description   = "Converted Money";
                $converted_money_transaction->in_out        = "Opt-out";
                $converted_money_transaction->confirmed     = "1";
                $converted_money_transaction->type          = "student_process";
                $converted_money_transaction->creator_id    = session()->get("user");
                $converted_money_transaction->updated_by    = session()->get("user");
                $converted_money_transaction->branch_id     = session()->get('used_branch');
            }

            try {
                DB::transaction(function () use($student_report_note, $student_course, $receipt, $transaction, $site_settings, $converted_money, $converted_money_transaction, $request)
                {
                    $student_report_note->save();
                    $student_course->save();

                    $receipt->save();
                    $transaction->receipt_id    = $receipt->id;
                    $transaction->save();

                    //converted money
                    if($converted_money["success"] > 0){
                        
                        $converted_money_transaction->receipt_id    = $receipt->id;
                        $converted_money_transaction->save();
                        $student_course->student->points -= $request->converted_money * $site_settings->currency_to_coins;
                        $student_course->student->save();
                    }

                });
            } catch (\Exception $ex) {
                return ["error"=> $ex->getMessage()];
                return ["error"=> "Something went wrong.1"];
            }
            

            //the link of the receipt to be printed
            $response["student_points"] = $student_course->student->points; 
            $response["receipt_link"] = route("print.receipt", ["receipt"=> $receipt->id]);
        }else{
            try {
                DB::transaction(function () use($student_report_note, $student_course)
                {
                    $student_report_note->save();
                    $student_course->save();
                });
            } catch (\Exception $ex) {
                //return ["error"=> $ex->getMessage()];
                return ["error"=> "Something went wrong."];
            }
        }
        $response["success"] = "The branch changed successfully.";

        return $response;
    }

    /**
     * Get the forms validation rules by method name.
     *
     * @param    $methodName
     * @return \Illuminate\Http\Response
     */
    protected function getRules($methodName, $info = [])
    {
        switch($methodName){
            case "storeAndUpdate":
                $course_state = [
                    'In Progress',
                    'Completed'
                ];
                $rules = [
                    'course_name'           =>  'required|min:5|max:60',
                    'level_time'            =>  'required|numeric|min:1',
                    'max_absence_times'     =>  'required|numeric|min:0',
                    'max_absence_in_a_row'  =>  'required|numeric|min:0',
                    'max_apology_times'     =>  'required|numeric|min:0',
                    'max_apology_in_a_row'  =>  'required|numeric|min:0',
                    'image'                 =>  'mimes:jpg,bmp,png|max:200',
                ];
                if(!$info['new_course']){
                    $rules['state']  = ['required',Rule::in($course_state)];
                }
                return $rules;
            break;
            case "enrolment":
                $level_change_price_systems = [
                    'system_price',
                    'course_price'
                ];
                $rules = [
                    'course'                    => 'required|exists:courses,id',
                    'paid_money'                => 'required|numeric|min:0',
                    'course_package'            =>  [
                                                        "required",
                                                        Rule::exists("courses_packages", "id")->where("course_id", $info["course_id"])
                                                    ],
                    'level_change_price_system' => Rule::in($level_change_price_systems),
                    'voucher'                   => 'nullable|sometimes|exists:vouchers,code'
                ];
                return $rules;
            break;
            case "delete":
                $rules = [
                    'password'   => 'required'
                ];
                return $rules;
            break;
            case "postpone_user_course":
                $rules = [
                    'postpone_date'     => 'required|date_format:Y-m-d',
                    'course'            => 'required|numeric|exists:courses_users,id',
                ];
                if (key_exists('type', $info)){
                    if($info['type'] == "paid"){
                        $rules['paid_money']    = 'required|numeric|min:0';
                    }
                } 
                return $rules;
            break;
            case "rejoin_course":
                $rules = [
                    'paid_money'     => 'required|numeric|min:0',
                    'course'            => 'required|numeric|exists:courses_users,id'
                ];
                return $rules;
            break;
            case "change_course_branch":
                $rules = [
                    'paid_money'        => 'required|numeric|min:0',
                    'course'            => 'required|numeric|exists:courses_users,id',
                    'branch'            => 'required|numeric|exists:branches,id'
                ];
                return $rules;
            break;
            case "updateStudentCourse":
                $course_states = [
                    'waiting_group',
                    'expelled',
                    'active',
                    'postponed',
                    'completed'
                ];
                $rules = [
                    'student_level'     => 'required|numeric|exists:levels,id',
                    'student_max_level' => 'required|numeric|exists:levels,id',
                    'absence_times'     => 'required|numeric|min:0',
                    'apology_times'     => 'required|numeric|min:0',
                    'state'             => Rule::in($course_states),
                ];
                return $rules;
            break;
            default:
                return [];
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
            case "storeAndUpdate":
                return $messages = [
                    'course_name.required'  => 'Please enter the name of the course.',
                    'course_name.min'       => 'The name should be at least 5 characters long.',
                    'course_name.max'       => 'The name should be maximum 60 characters long.',
                    'price.required'        => 'Specify the price.',
                    'price.numeric'         => 'Price field is invalid.',
                    'price.min'             => 'The price should be at least 0.',
                    'level_time.required'   => "Specify the level hours.",
                    'level_time.numeric'    => "Level hours field is invalid.",
                    'level_time.min'        => "The level should be at least 1 hour long.",
                    'image.mimes'           => 'The image format in not supported.',
                    'image.max'             => "Only one image allowed and of maximum 200KB size.",
                    'state.required'        => "Select The course state.",
                    'state.in'              => "Course state is invalid.",
                ];
            break;
            case "enrolment":
                return $messages = [
                    'course.required'  => 'Please select a course.',
                    'course.exsists'   => "The course doesn't exist",
                    'paid_money.required'   => 'Add value to the paid field.',
                    'paid_money.numeric'    => 'Paid money value is invalid.',
                    'paid_money.min'        => 'Add value to the paid field.',
                    'voucher.exists'        => 'This voucher doesn\'t exist.',
                ];
            break;
            case "delete":
                return $messages = [
                    'password.required'  => 'Please confirm the password.'
                ];
            break;
            case "postpone_user_course":
                return $messages = [
                    'password.required'  => 'Please confirm the password.'
                ];
            break;
            case "rejoin_course":
                return $messages = [
                    
                ];
            break;
            case "change_course_branch":
                return $messages = [
                    
                ];
            break;
            default:
                return [];
            break;
        }
    }
}
