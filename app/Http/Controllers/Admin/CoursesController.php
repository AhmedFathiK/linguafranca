<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CoursesUser;
use App\Models\File;
use App\Models\FinancialTransaction;
use App\Models\User;
use App\Models\Quiz;
use App\Models\Receipt;
use App\Models\Voucher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

use function PHPUnit\Framework\returnSelf;

class CoursesController extends Controller
{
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
        $hasAbility['edit_courses']             = hasAbility('edit_courses');
        $hasAbility['add_courses']              = hasAbility('add_courses');
        $hasAbility['delete_courses']           = hasAbility('delete_courses');
        $hasAbility['view_courses_levels']      = hasAbility('view_courses_levels');
        return view('cp.courses.viewCourses', compact('hasAbility'));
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
                        ->with('students')
                        ->get();
                    break;
                    case "in-progress":
                        $courses  =    Course::with('updated_user:id,first_name,surname')
                        ->with('creator:id,first_name,surname')
                        ->with('levels')
                        ->with('students')
                        ->where('state', '=', 'In Progress')
                        ->get();
                    break;
                    case "completed":
                        $courses  =    Course::with('updated_user:id,first_name,surname')
                        ->with('creator:id,first_name,surname')
                        ->with('levels')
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
                        ->with('students')
                        ->where('name', 'like', "%$search%")
                        ->get();
                    break;
                    case "in-progress":
                        $courses  =    Course::with('updated_user:id,first_name,surname')
                        ->with('creator:id,first_name,surname')
                        ->with('levels')
                        ->with('students')
                        ->where('state', '=', 'In Progress')
                        ->where('name', 'like', "%$search%")
                        ->get();
                    break;
                    case "completed":
                        $courses  =    Course::with('updated_user:id,first_name,surname')
                        ->with('creator:id,first_name,surname')
                        ->with('levels')
                        ->with('students')
                        ->where('state', '=', 'Completed')
                        ->where('name', 'like', "%$search%")
                        ->get();
                    break;
                }
            }
            
            if(count($courses)>0){
                for($i = 0; $i < count($courses); $i++) {
                    $courses[$i]->updated_user->fullname = makeFullName($courses[$i]->updated_user);
                    $courses[$i]->creator->fullname = makeFullName($courses[$i]->creator);
                    $courses[$i]->levelsCount = count($courses[$i]->levels);
                    $courses[$i]->studentsCount = count($courses[$i]->students);
                    $courses[$i]->text = $courses[$i]->name;
                }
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
    public function viewStudentCoursesAjax(User $user)
    {
        //check if the user has the ability to view the courses
        if(!hasAbility(['view_courses'])){
            //return error if the user doesn't have the ability to view courses
            abort(403);
        }
        try{
            $courses  =    CoursesUser::with('course')
                                        ->where('user_id', '=', $user->id)
                                        ->get();
                                        
            //prepare the data for select2
            if(count($courses)>0){
                for ($i=0; $i < count($courses); $i++) {
                    $courses[$i]->text = $courses[$i]->course->name;
                    //prepare the levels name
                    if(count($courses[$i]->course->levels)>0){
                        for ($x=0; $x < count($courses[$i]->course->levels); $x++) {
                            $courses[$i]->course->levels[$x]->text = $courses[$i]->course->levels[$x]->name;
                        }
                    }
                    //prepare the groups name
                    if(count($courses[$i]->course->groups)>0){
                        for ($x=0; $x < count($courses[$i]->course->groups); $x++) {
                            $courses[$i]->course->groups[$x]->text = $courses[$i]->course->groups[$x]->name;
                        }
                    }
                }
            }
            return $courses;
        }catch(\Exception $ex){
            //return ['error' => $ex->getMessage()];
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
            $rules = $this->getRules('storeAndUpdate');
            $messages = $this->getMessages('storeAndUpdate');
            $validator = Validator::make($request->all(), $rules,$messages);
            if($validator->fails()){
                return $validator->errors();
            }
            ##############################</validation of the form fields>############################
            
            ############################ <uploading & inserting the course's image>###################
            //Get the model classes
            $course = new Course;
            ############################## <inserting the course data> ################################
            $course->name           = $request->course_name;
            $course->price          = $request->price;
            $course->description    = $request->description;
            $course->level_time     = $request->level_time;
            $course->creator_id     = session()->get('user');
            $course->updated_by     = session()->get('user');
            $course->save();
            if($request->file()) {
                $filePath = $request->file('image')->storeAs('courses/'.date("Y-M-d"),$course->id . ".png",'public_uploads');
                $course->image          = '/public/uploads/courses/'.date("Y-M-d")."/". $course->id . ".png";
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
     * Display the specified resource.
     *
     * @param  \App\Models\course  $course
     * @return \Illuminate\Http\Response
     */
    public function show(course $course)
    {
        //check if the user has the ability to edit any courses
        if (!hasAbility(['view_courses_levels'])){
            abort(403); 
        }
        $currentUserID= session()->get('user');
        //get the quizzes for (Adding and editing levels) forms
        $quizzes =  Quiz::select('quizzes.id', 'quizzes.name', 'quizzes.creator_id', 'users.first_name', 'users.surname')
                    ->leftJoin('users', function($join){
                        $join->on('quizzes.creator_id', '=', 'users.id');
                    })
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
        return view('cp.courses.showCourse', compact('course', 'quizzes','hasAbility')); 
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
                $rules = $this->getRules('storeAndUpdate');
                $messages = $this->getMessages('storeAndUpdate');
                $validator = Validator::make($request->all(), $rules,$messages);
                if($validator->fails()){
                    return $validator->errors();
                }
            ##############################</validation of the form fields>############################
            
            ############################ <uploading & inserting the course's image>###################
                //Get the model classes
                /* $file = new File;
                if($request->file()) {
                    $fileName = time() . "_" . $request->file('image')->getClientOriginalName();
                    $filePath = $request->file('image')->storeAs('courses/'.date("Y-M-d"),$fileName,'public_uploads');

                    $file->name             = $fileName;
                    $file->file_path        = '/public/uploads/courses/'.date("Y-M-d")."/$fileName";
                    $file->type             = 'image';
                    $file->user_id          = $request->session()->get('user');;
                    $file->save(); 
                    $course->image          = '/public/uploads/courses/'.date("Y-M-d")."/$fileName";
                }  */
            ######################### </uploading & inserting the course's image> #####################

            ############################## <inserting the course data> ################################
                $course->name           = $request->course_name;
                $course->price          = $request->price;
                $course->description    = $request->description;
                $course->state          = $request->state;
                $course->level_time     = $request->level_time;
                $course->creator_id     = session()->get('user');
                $course->updated_by     = session()->get('user');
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
            //return ["error"=> $ex->getMessage()];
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
        try{
            ############################ <validation of the form fields> #########################
            $rules = $this->getRules('enrolment');
            $messages = $this->getMessages('enrolment');
            $validator = Validator::make($request->all(), $rules,$messages);
            if($validator->fails()){
                return $validator->errors();
            }
            //prevent minus remaining
            if($request->paid > $course->price){
                return ["error" => "Remaining money can't be below 0."];
            }else{
                $remaining = $course->price - $request->paid_money;
            }
            
            //check if the user has a voucher
            if($request->voucher){
                //check if the employee has changed the voucher after applying it
                if(!array_key_exists("discount",getVoucher($request->voucher, "course", $course->id))){
                    return getVoucher($request->voucher, "course", $course->id);
                }else{//get data of the voucher
                    $voucher = Voucher::where("code", '=', $request->voucher)->first();
                    //prevent minus remaining
                    if($request->paid_money + $voucher->discount > $course->price){
                        return ["error" => "Remaining money can't be below 0."];
                    }else{
                        $remaining = $course->price - ($request->paid_money + $voucher->discount);
                    }
                }
            }
            //check if the user exists on the same course
            $user_course = CoursesUser::where("course_id", "=", $course->id)
                                        ->where("user_id", "=", $user->id)
                                        ->count();
            if($user_course>0){
                return ["error" => "The user already enrolled on this course."];
            }
            ######################## </validation of the form fields> ##############################
            $course_user = new CoursesUser;
            $receipt = new Receipt;
            $transaction = new FinancialTransaction;

            //enroll the user
            $course_user->course_id = $course->id;
            $course_user->user_id = $user->id;
            if($request->voucher){
                $course_user->voucher_id = $voucher->id;
            }
            $course_user->original_price = $course->price;
            if($request->voucher){
                $course_user->price_after_voucher = $course->price - $voucher->discount;
            }

            $course_user->paid = $request->paid_money;
            $course_user->absence_times = 0;
            $course_user->state = "Waiting Group";
            $course_user->creator_id = session()->get("user");
            $course_user->updated_by = session()->get("user");
            $course_user->save();
            
            //add the receipt
            $receipt->student_id = $user->id;
            $receipt->title = 'Enrolment to "' . $course->name . '" course.';
            $receipt->course_id = $course->id;
            $receipt->cost = $course->price;
            $receipt->paid = $request->paid_money;
            if($request->voucher){
                $receipt->voucher = $voucher->discount;
            }else{
                $receipt->voucher = 0;
            }
            $receipt->remaining = $remaining;
            $receipt->creator_id = session()->get("user");
            $receipt->updated_by = session()->get("user");
            $receipt->save();
        
            //add the transaction
            if($request->voucher){
                $transaction->amount        = $course_user->price_after_voucher;
            }else{
                $transaction->amount        = $course_user->original_price;
            }
            $transaction->description   = "Course Enrollment";
            $transaction->in_out        = "Opt-in";
            $transaction->receipt_id    = $receipt->id;
            $transaction->confirmed     = "1";
            $transaction->type          = "course_enrollment";
            $transaction->creator_id    = session()->get("user");
            $transaction->save();
            if($request->voucher){
                //add +1 to the voucher usage times
                $voucher->times_used = $voucher->times_used + 1;
                $voucher->save();
            }
            return [
                "success"=> "The user was enrolled successfully.",
                "receipt_link" => route("print.receipt", ["receipt"=> $receipt->id])
            ];
        }catch (\Exception $ex){
            //roll back any changes in case of an error
            $course_user->delete();
            $receipt->delete();
            $transaction->delete();
            return ['error' => $ex->getMessage()];
            return ['error' => 'Something went wrong.'];
        }
    }
    
    /**
     * Get the forms validation rules by method name.
     *
     * @param    $methodName
     * @return \Illuminate\Http\Response
     */
    protected function getRules($methodName){
        switch($methodName){
            case "storeAndUpdate":
                $course_state = [
                    'In Progress',
                    'Completed'
                ];
                $rules = [
                    'course_name'   =>  'required|min:5|max:60',
                    'price'         =>  'required|numeric|min:0',
                    'level_time'    =>  'required|numeric|min:1',
                    'image'         =>  'mimes:jpg,bmp,png|max:200',
                    'state'         =>  ['required',Rule::in($course_state)],
                ];
                return $rules;
            break;
            case "enrolment":
                $rules = [
                    'course'   => 'required|exists:courses,id',
                    'paid_money'    => 'required|numeric|min:1',
                ];
                return $rules;
            break;
            case "delete":
                $rules = [
                    'password'   => 'required'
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
        }
    }
}
