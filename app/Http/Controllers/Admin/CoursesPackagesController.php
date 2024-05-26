<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CoursesPackage;
use App\Models\Level;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class CoursesPackagesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Course $course)
    {
        //check if the user has the ability to edit any courses
        if (!hasAbility(['manage_courses_packages'])){
            abort(403); 
        }
        
        return view('cp.courses.viewCoursePackages', compact('course')); 
    }

    /**
     * Show the packages of a specified course.
     *
     * @param  $course
     * @param  $excluded_package to avoid including the same package under editing in the preceeding packages list
     * @param  $search 
     * @return \Illuminate\Http\Response
     */
    public function getCoursePackagesAjax($course, $excluded_package = 0,$search = "undefined")
    {
        //check if the user has the ability to edit any courses
        if (!hasAbility(['manage_courses_packages'])){
            abort(403); 
        }
        if($search == "undefined" or $search == ""){
            $packages = CoursesPackage::where("course_id", $course)
            ->where("id", "!=", $excluded_package)
            ->with("starting_level")
            ->with("ending_level")
            ->with("preceeding_package")
            ->with("creator:id,first_name,surname")
            ->with("updated_user:id,first_name,surname")
            ->get();
        }else{
            $packages = CoursesPackage::where("course_id", $course)
            ->where("name", "like", "%$search%")
            ->where("id", "!=", $excluded_package)
            ->with("starting_level")
            ->with("ending_level")
            ->with("preceeding_package")
            ->with("creator:id,first_name,surname")
            ->with("updated_user:id,first_name,surname")
            ->get();
        }
        foreach ($packages as $package) {
            $package->text = $package->name;
        }
        return $packages;
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, Course $course)
    {
        //check if the user has the ability to edit any courses
        if (!hasAbility(['manage_courses_packages'])){
            return ["You don't have sufficient permissions to perform this action."]; 
        }
        ############################### <validation of the form fields> ############################
        $info['course_id'] = $course->id;
        $rules = $this->getRules('storeAndUpdate', $info);
        $messages = $this->getMessages('storeAndUpdate');
        $validator = Validator::make($request->all(), $rules,$messages);
        if($validator->fails()){
            return $validator->errors();                    
        }
        $starting_level = Level::find($request->starting_level);
        $ending_level = Level::find($request->ending_level);
        if(!$starting_level or !$ending_level){
            return ["error" => "The levels you selected might have been deleted."];
        }
        if($starting_level->level_order > $ending_level->level_order){
            return ["error" => "The starting level can't be ahead of the ending level."];
        }
        $package_levels_count = ($ending_level->level_order - $starting_level->level_order) + 1; //+1 is to include the starting level
        ##############################</validation of the form fields>############################
        $package = new CoursesPackage;
        $package->name = $request->package_name;        
        $package->course_id = $course->id;
        $package->books = $request->books;
        $package->exams = $request->exams;
        $package->level_price = $request->level_price;
        $package->price = $request->price;
        $package->starting_level_id = $request->starting_level;
        $package->ending_level_id = $request->ending_level;
        $package->preceeding_package_id = $request->pre_package;
        $package->creator_id = session()->get("user");
        $package->updated_by = session()->get("user");

        try {
            $package->save();
        } catch (\Exception $ex) {
            return ["error"=> $ex->getMessage()];
            return ["error" => "Something went wrong."];
        }
        return ["success" => "Added Successfully!"];
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\CoursesPackage  $coursesPackage
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Course $course, CoursesPackage $package)
    {
        //check if the user has the ability to edit any courses
        if (!hasAbility(['manage_courses_packages'])){
            return ["You don't have sufficient permissions to perform this action."]; 
        }
        if($package->course_id != $course->id){
            return ["Package not found."];
        }
        ############################### <validation of the form fields> ############################
        $info['course_id'] = $course->id;
        $rules = $this->getRules('storeAndUpdate', $info);
        $messages = $this->getMessages('storeAndUpdate');
        $validator = Validator::make($request->all(), $rules,$messages);
        if($validator->fails()){
            return $validator->errors();                    
        }
        if($request->pre_package == $package->id){
            return ["error" => "Choose a different preceeding package."];
        }

        $starting_level = Level::find($request->starting_level);
        $ending_level = Level::find($request->ending_level);

        if(!$starting_level or !$ending_level){
            return ["error" => "The levels you selected might have been deleted."];
        }
        if($starting_level->level_order > $ending_level->level_order){
            return ["error" => "The starting level can't be ahead of the ending level."];
        }
        $package_levels_count = ($ending_level->level_order - $starting_level->level_order) + 1; //+1 is to include the starting level

        ##############################</validation of the form fields>############################
        $package->name = $request->package_name;        
        $package->books = $request->books;
        $package->exams = $request->exams;
        $package->level_price = $request->level_price;
        $package->price = $request->level_price * $package_levels_count;
        $package->starting_level_id = $request->starting_level;
        $package->ending_level_id = $request->ending_level;
        $package->preceeding_package_id = $request->pre_package;
        $package->updated_by = session()->get("user");

        try {
            $package->save();
        } catch (\Exception $ex) {
            return ["error" => "Something went wrong."];
        }
        return ["success" => "Updated Successfully!"];
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\CoursesPackage  $coursesPackage
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, Course $course, CoursesPackage $package)
    {
        //check if the user has the ability to edit any courses
        if (!hasAbility(['manage_courses_packages'])){
            return ["You don't have sufficient permissions to perform this action."]; 
        }
        if($package->course_id != $course->id){
            return ["Package not found."];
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
                $userData =  User::findOrFail(session()->get("user"));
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
        $package->delete();
        return ["success"=> "The package was deleted successfully."];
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
                $rules = [
                    'package_name'                  =>  'required|min:5|max:60',
                    'level_price'           =>  'required|numeric|min:0',
                    'price'           =>  'required|numeric|min:0',
                    'starting_level'        =>  [
                                                    'required',
                                                    Rule::exists("levels", "id")->where("course_id", $info["course_id"])
                                                ],
                    'starting_level'        =>  [
                                                    'required',
                                                    Rule::exists("levels", "id")->where("course_id", $info["course_id"])
                                                ],
                    'exams'                 =>  [
                                                    'array',
                                                    'nullable',
                                                    'sometimes',
                                                    Rule::exists("quizzes", "id")->where("course_id", $info["course_id"])
                                                ],
                    'books'                 =>  [
                                                    'array',
                                                    'nullable',
                                                    'sometimes',
                                                    Rule::exists("books", "id")->where("course_id", $info["course_id"])
                                                ],
                    'pre_package'           =>  'nullable|sometimes|exists:courses_packages,id',
                ];
                return $rules;
            break;
            case "delete":
                $rules = [
                    'password'   => 'required'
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
                    
                ];
            break;
            case "delete":
                return $messages = [
                    'password.required'  => 'Please confirm the password.'
                ];
            break;
            default:
                return [];
            break;
        }
    }
}
