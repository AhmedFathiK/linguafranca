<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Models\Course;
use App\Models\CoursesUser;
use App\Models\FinancialTransaction;
use App\Models\Level;
use App\Models\Receipt;
use App\Models\SiteSetting;
use App\Models\StudentsReport;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LevelsController extends Controller
{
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
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }    
    
    /**
     * Change student's level in a course.
     *
     * @return \Illuminate\Http\Response
     */
    public function ChangeStudentCourseLevel(Request $request, CoursesUser $user)
    {
        //check permissions
        if(!hasAbility(['change_student_course_level'])){
            abort(403);
        }
        try{
            ############################### <validation of the form fields> ############################
                $rules = $this->getRules('ChangeStudentCourseLevel', [
                    "user_enrolment" =>  $user,//Pass the user enrolment details with the rules
                    "level_id"  =>  $request->level, //to check if the selected level belongs to the course
                ]);
                //push the user id in the request so that it can be checked and validatedif it is suspended
                $request->user = $user->id;
                $messages = $this->getMessages('ChangeStudentCourseLevel');
                $validator = Validator::make($request->all(), $rules,$messages);
                if($validator->fails()){
                    return $validator->errors();
                }
                $site_settings = SiteSetting::first();
                if($request->paid_money > $site_settings->change_level_price){
                    return ["error" => "The paid money is more than the cost."];
                }
                //check if the user is expelled
                if($user->state == "expelled"){
                    return ["error" => "The student is expelled."];
                }
                if($user->state == "postponed"){
                    return ["error" => "The student's course is posponed."];
                }
                if($user->state == "finished"){
                    return ["error" => "The student's finished the course."];
                }
                if($user->state != "active" and $user->state != "waiting_group"){
                    return ["error" => "The student is not active."];
                }
                if($user->level_id == $request->level){
                    return ["error" => "The student is already on this level."];
                }
                $converted_money = convert_money($user->student, $request->converted_money);
                if(!array_key_exists("success", $converted_money)){
                    return $converted_money;
                }
                if($converted_money["success"] > $site_settings->change_level_price){
                    return ["error" => "The requested points are greater than needed."];
                }
            ##############################</validation of the form fields>############################
                //get the current level to use it in the rollback process if an error happened
                $current_level = $user->level_id;

                $user->level_id = $request->level;
                $user->save();
                
                //check if the process needs money, so I add a receipt and a transaction
                $receipt  = new Receipt;
                $transaction = new FinancialTransaction;
                if($site_settings->change_level_price > 0){
                    /* //prevent 0 paid when the process is not free
                    if($request->paid_money == 0){
                        return ["error"=> "Paid money can't be \"0\"."];
                    } */
                    //add the receipt
                    $receipt->student_id = $user->user_id;
                    $receipt->title = 'Changed level of "' . $user->course->name . '" course.';
                    $receipt->course_id = $user->course_id;
                    $receipt->cost = $site_settings->change_level_price;
                    $receipt->paid = $request->paid_money + $request->converted_money;
                    $receipt->voucher = 0;
                    $receipt->remaining = $receipt->cost - $receipt->paid;
                    $receipt->creator_id = session()->get("user");
                    $receipt->updated_by = session()->get("user");
                    $receipt->branch_id     = session()->get('used_branch');
                    $receipt->save();
                
                    //add the transaction
                    $transaction->amount        = $receipt->paid;
                    $transaction->description   = "Level Change";
                    $transaction->in_out        = "Opt-in";
                    $transaction->confirmed     = "1";
                    $transaction->type          = "student_process";
                    $transaction->receipt_id    = $receipt->id;
                    $transaction->creator_id    = session()->get("user");
                    $transaction->updated_by    = session()->get("user");
                    $transaction->branch_id     = session()->get('used_branch');
                    $transaction->save();

                    //add a transaction for the converted points money
                    if($converted_money["success"]){
                        $converted_money_transaction = new FinancialTransaction;
                        $converted_money_transaction->amount        = $converted_money["success"];
                        $converted_money_transaction->description   = "Converted Money";
                        $converted_money_transaction->in_out        = "Opt-out";
                        $converted_money_transaction->confirmed     = "1";
                        $converted_money_transaction->type          = "student_process";
                        $converted_money_transaction->receipt_id    = $receipt->id;
                        $converted_money_transaction->creator_id    = session()->get("user");
                        $converted_money_transaction->updated_by    = session()->get("user");
                        $converted_money_transaction->branch_id     = session()->get('used_branch');
                        $converted_money_transaction->save();
                        $user->student->points -= $request->converted_money * $site_settings->currency_to_coins;
                        $user->student->save();
                        
                    }
                    
                    $response["student_points"] = $user->student->points;
                    $response["success"] = "The student's level was changed sucessfully.|" . $receipt->id;
                    $response["receipt_link"] = route("print.receipt", ["receipt" => $receipt->id]);
                    
                }else{
                    $response["success"] = "The student's level was changed sucessfully.";
                }
                //add a note of the action into the student's report
                $student_report_note = new StudentsReport;
                $student_report_note->student_id = $user->student->id;
                $student_report_note->course_id  = $user->course->id;
                $student_report_note->group_id  = $user->group_id;
                $student_report_note->level_id   = $user->level_id;
                $old_level_data = Level::find($current_level);
                $student_report_note->notes      = "Changed " . $user->course->name . " course's level from ". $old_level_data->name . " to ". $user->level->name;
                $student_report_note->creator_id = session()->get("user");
                $student_report_note->updated_by = session()->get("user");
                $student_report_note->save();

                return $response;
        }catch(\Exception $ex){
            //rollback
            $user->level_id = $current_level;
            $user->save();
            //delete the student's report note
            $student_report_note->delete();
            //delete the receipt if it was created
            $receipt->delete();
            //delete the transaction if it was created
            $transaction->delete();
            //return ["error"=> $ex->getMessage()];
            return ["error"=> "Something went wrong."];
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, Course $course)
    {
        //check permissions
        if(!hasAbility(['edit_courses'])){
            abort(403);
        }
        ############################### <validation of the form fields> ############################
        $rules = $this->getRules('storeAndUpdate');
        $messages = $this->getMessages('storeAndUpdate');
        $validator = Validator::make($request->all(), $rules,$messages);
        if($validator->fails()){
            return $validator->errors();
        }
        ##############################</validation of the form fields>############################

        ############################## <inserting the level data> ################################
        $last_level = Level::where('course_id', '=', $course->id)->orderBy('level_order','ASC')->first();
        $level = new Level;
        $level->name            = $request->name;
        $level->course_id       = $request->course;
        $level->unlocked_by     = $request->lock_state;
        $level->exam            = $request->exam;
        if($last_level){//put the level order
            $level->level_order     = $last_level->level_order + 1;
        }else{
            $level->level_order     = 1;
        }
        $level->save();
        
        ############################# </inserting the course data> #################################
        return ["success"=> "The level was added successfully.", "last_insert_id"=> $level->id];
    }

    

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Level  $level
     * @return \Illuminate\Http\Response
     */
    public function show(Course $course,Level $level)
    {
        
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Level  $level
     * @return \Illuminate\Http\Response
     */
    public function edit(Course $course,Level $level)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Level  $level
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Course $course , Level $level)
    {
        //check URL
        if($level->course_id != $course->id){
            abort(404);
        }
        //check permissions
        if(!hasAbility(['edit_courses'])){
            abort(403);
        }
        ############################### <validation of the form fields> ############################
        $rules = $this->getRules('storeAndUpdate');
        $messages = $this->getMessages('storeAndUpdate');
        $validator = Validator::make($request->all(), $rules,$messages);
        if($validator->fails()){
            return $validator->errors();
        }
        ##############################</validation of the form fields>############################

        ############################## <inserting the level data> ################################
        $level->name            = $request->name;
        $level->course_id       = $request->course;
        $level->unlocked_by     = $request->lock_state;
        $level->exam            = $request->exam;
        $level->save();
        
        ############################# </inserting the course data> #################################
        return ["success"=> "The level was updated successfully.", "level_id"=> $level->id];
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Level  $level
     * @return \Illuminate\Http\Response
     */
    public function destroy(Course $course, Level $level )
    {
        //check URL
        if($level->course_id != $course->id){
            abort(404);
        }
        //check permissions
        if(!hasAbility(['edit_courses'])){
            abort(403);
        }
        $level->delete_all();
        return ["success"=> "The level was deleted successfully."];
    }

        /**
     * Get the forms validation rules by method name.
     *
     * @param    $methodName
     * @return \Illuminate\Http\Response
     */
    protected function getRules($methodName, array $info = null){
        switch($methodName){
            case "storeAndUpdate":
                $rules = [
                    'name'          => 'required|min:5|max:60',
                    'lock_state'    => 'required',
                    'course'    => 'required',
                    'exam'    => 'required',
                ];
                return $rules;
            break;
            case "ChangeStudentCourseLevel":
                $rules = [
                    'user'          => [
                                            Rule::exists('user', 'id')->where(function ($query) use ($info)
                                            {
                                                $query->where('suspended', '=', '0');
                                            })
                                        ],
                    'course'        => 'required|exists:courses_users,id',
                    'level'         => [
                                            "required",
                                            Rule::exists('levels', 'id')->where(function ($query) use ($info)
                                            {
                                                $query->where('course_id', '=', $info['user_enrolment']->course_id);
                                            })
                                        ],
                    'paid_money'    => 'required|numeric|min:0',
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
                    'name.required'         => 'Please enter the name of the course.',
                    'name.min'              => 'The name should be at least 10 characters.',
                    'name.max'              => 'The name should be maximum 60 characters.',
                    'lock_state.required'   => 'Please select the lock state of the level.',
                    'exam.required'         => 'Please select the exam state of the level.',
                    'course.required'       => 'There was a problem identifying the course.',

                ];
            break;
            case "ChangeStudentCourseLevel":
                return $messages = [
                    'user.exists'                   => 'This student is suspended.',
                    'course.required'               => 'Please select a course.',
                    'level.required'                => 'Please select a level.',
                    'level.exists'                  => 'The level you selected is invalid.',
                    'paid_money.required'           => 'The paid money shouldn\'t be empty.',
                    'paid_money.min'                => 'The paid money should be at least 0.',
                    'paid_money.numeric'            => 'The paid money value is invalid.',

                ];
            break;
        }
        

    }
}
