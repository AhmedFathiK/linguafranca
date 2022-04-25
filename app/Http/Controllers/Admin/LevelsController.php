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
use App\Models\StudentsCoursesPackage;
use App\Models\StudentsReport;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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
    public function ChangeStudentCourseLevel(Request $request, CoursesUser $course_user)
    {
        //check permissions
        if(!hasAbility(['change_student_course_level'])){
            abort(403);
        }
        ############################### <validation of the form fields> ############################
            $rules = $this->getRules('ChangeStudentCourseLevel', [
                "user_enrolment" =>  $course_user,//Pass the user enrolment details with the rules
                "level_id"  =>  $request->level, //to check if the selected level belongs to the course
            ]);
            //push the user id in the request so that it can be checked and validatedif it is suspended
            $request->user = $course_user->id;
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
            if($course_user->state == "expelled"){
                return ["error" => "The student is expelled."];
            }
            if($course_user->state == "postponed"){
                return ["error" => "The student's course is posponed."];
            }
            if($course_user->state == "finished"){
                return ["error" => "The student's finished the course."];
            }
            if($course_user->state != "active" and $course_user->state != "waiting_group"){
                return ["error" => "The student is not active."];
            }
            if($course_user->level_id == $request->level){
                return ["error" => "The student is already on this level."];
            }
            $converted_money = convert_money($course_user->student, $request->converted_money);
            if(!array_key_exists("success", $converted_money)){
                return $converted_money;
            }

            $course = $course_user->course;
            $course_package = $course_user->course_package;
            $student_package = $course_user->student_package;
            switch ($student_package->level_change_price_system) {
                case 'system_price':
                    $process_price = $site_settings->change_level_price;
                break; 
                case 'system_price':
                    $process_price = $course->level_price;
                break;
            }
            if($converted_money["success"] > $site_settings->change_level_price){
                return ["error" => "The requested money are greater than needed."];
            }

            $current_level_data = Level::find($course_user->level_id);
            $new_level_data = Level::find($course_user->level_id);

            if($course_package->ending_level->level_order < $new_level_data->level_order){
                return ["error" => "The selected level is ahead of the ending level of the student current course package."];
            }
        ##############################</validation of the form fields>############################
        //1- change level
        $course_user->level_id = $request->level;



        //2- add a note of the action into the student's report
        $student_report_note = new StudentsReport;
        $student_report_note->student_id = $course_user->student->id;
        $student_report_note->course_id  = $course_user->course->id;
        $student_report_note->group_id  = $course_user->group_id;
        $student_report_note->level_id   = $course_user->level_id;
        $student_report_note->notes      = "Changed " . $course_user->course->name . " course's level from ". $current_level_data->name . " to ". $new_level_data->name;
        $student_report_note->creator_id = session()->get("user");
        $student_report_note->updated_by = session()->get("user");
        
        //3- check if the process needs money, so I add a receipt and a transaction
        if($process_price > 0){
            $receipt  = new Receipt;
            $transaction = new FinancialTransaction;  
            //add the receipt
            $receipt->student_id = $course_user->user_id;
            $receipt->title = 'Changed level of "' . $course_user->course->name . '" course.';
            $receipt->course_id = $course_user->course_id;
            $receipt->cost = $process_price;
            $receipt->paid = $request->paid_money + $request->converted_money;
            $receipt->voucher = 0;
            $receipt->remaining = $receipt->cost - $receipt->paid;
            $receipt->creator_id = session()->get("user");
            $receipt->updated_by = session()->get("user");
            $receipt->branch_id     = session()->get('used_branch');

            //add the transaction
            $transaction->amount        = $receipt->paid;
            $transaction->description   = "Level Change";
            $transaction->in_out        = "Opt-in";
            $transaction->confirmed     = "1";
            $transaction->type          = "student_process";
            $transaction->creator_id    = session()->get("user");
            $transaction->updated_by    = session()->get("user");
            $transaction->branch_id     = session()->get('used_branch');

            //add a transaction for the converted points money
            if($converted_money["success"]){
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
                //do all the insertion inside a database transaction so that it can be rolled back on error
                DB::transaction(function () use($receipt, $transaction, $converted_money_transaction, $converted_money, $request, $course_user, $site_settings, $student_report_note)
                {
                    //receipt
                    $receipt->save();

                    //main transaction
                    $transaction->receipt_id    = $receipt->id;
                    $transaction->save();
                    $course_user->save();

                    //converted money
                    if($converted_money["success"]){
                        $converted_money_transaction->receipt_id    = $receipt->id;
                        $converted_money_transaction->save();
                        $course_user->student->points -= $request->converted_money * $site_settings->currency_to_coins;
                        $course_user->student->save();
                    }

                    //student report
                    $student_report_note->save();
                });
            } catch (\Exception $ex) {
                return ["error"=> "Something went wrong."];
            }
            
            $response["student_points"] = $course_user->student->points;
            $response["success"] = "The student's level was changed sucessfully.";
            $response["receipt_link"] = route("print.receipt", ["receipt" => $receipt->id]);
            
        }else{
            try {
                //course_user
                //do all the insertion inside a database transaction so that it can be rolled back on error
                DB::transaction(function () use($course_user, $student_report_note)
                {
                    //save level change
                    $course_user->save();

                    //student report
                    $student_report_note->save();
                });

                
            } catch (\Exception $ex) {
                return ["error"=> "Something went wrong."];
            }
            
            $response["success"] = "The student's level was changed sucessfully.";
        }
    
        

        return $response;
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
