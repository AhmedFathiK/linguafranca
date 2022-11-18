<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\File;
use App\Models\Level;
use App\Models\Lesson;
use App\Models\Quiz;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LessonsController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Course $course, Level $level)
    {
        if($level->course_id != $course->id){
            abort(404);
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Course $course, Level $level)
    {
        //check URL
        if($level->course_id != $course->id){
            abort(404);
        }
        //check permissions
        if(!hasAbility(['edit_courses'])){
            abort(403);
        }
        //get the quizzes ordered so that the quizzes of the current user come first then the quizzes of the others
        $currentUserID= session()->get('user');
        $quizzes =  Quiz::select('quizzes.id', 'quizzes.name', 'quizzes.creator_id', 'users.first_name', 'users.surname')
        ->where('native', '=', '1')
        ->orWhere('quizzes.creator_id', '=', $currentUserID)
        ->leftJoin('users', 'quizzes.creator_id', '=', 'users.id')
        ->orderByRaw(
            "CASE WHEN quizzes.creator_id = '$currentUserID' THEN 1 ELSE 2 END ASC"
        )->get();
        // preceed the quiz name by the quiz creator name
        foreach($quizzes as $quiz){
        $quiz['name'] = $quiz['first_name'] ." " . $quiz['surname'] . ": " . $quiz['name'];
        }
        return view('cp.lessons.createLesson', compact('course', 'level', 'quizzes'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, Course $course, Level $level)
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
        
        ############################ <uploading_&_inserting_the_lesson_image>###################
        //Get the model classes
        $lesson = new Lesson;
        $file = new File;
        if($request->file()) {
            $fileName = time() . "_" . $request->file('image')->getClientOriginalName();
            $filePath = $request->file('image')->storeAs('lessons/'.date("Y-M-d"),$fileName,'public_uploads');
            $file->name             = $fileName;
            $file->file_path        = '/public/uploads/lessons/'.date("Y-M-d")."/$fileName";
            $file->type             = 'image';
            $file->user_id          = $request->session()->get('user');
            $file->save(); 
            $lesson->image          = '/public/uploads/lessons/'.date("Y-M-d")."/$fileName";
        } 
        ######################### </uploading_&_inserting_the_lesson_image> #####################
        
        ############################## <inserting the lesson data> ################################
        $lesson->title              = $request->title;
        $lesson->description        = $request->description;
        $lesson->text               = $request->lesson_text;
        if($request->unlocked_by){
            //check each chosen quiz and return error message if 
            //the user changed the id of a quiz to another one 
            //that belongs to neither the site nor him
            if(!chosenQuizzesValidity($request->unlocked_by)){
                return ['error' => "You can't use a quiz that belongs to neither the site nor to you"];
            }
            $lesson->unlocked_by    = $request->unlocked_by;
        }
        if(isset($request->vocab)){
            $lesson->vocab = $request->vocab;
        }
        if(isset($request->grammar_rules)){
            $lesson->grammar_rules = $request->grammar_rules;
        }
        $lesson->state              = $request->state;
        $lesson->pass_all_quizzes   = $request->pass_quizzes;
        $lesson->level_id           = $level->id;
        $lesson->course_id           = $course->id;

        //get the last lesson order to put this new one after it
        $lesson_order               = Lesson::select('lesson_order')->orderBy('lesson_order', 'DESC')->first();
        //check if it's an empty query because this will be the first lesson
        if(!$lesson_order){
            $lesson->lesson_order       = 1;
        }else{
            $lesson->lesson_order       = $lesson_order->lesson_order;
        }
        
        if($request->quizzes){
            //check each chosen quiz and return error message if 
            //the user changed the id of a quiz to another one 
            //that belongs to neither the site nor him
            if(!chosenQuizzesValidity($request->quizzes)){
                return ['error' => "You can't use a quiz that belongs to neither the site nor to you"];
            }
            $lesson->quizzes        = $request->quizzes;
        }else{
            $lesson->quizzes = [];
        }
        $lesson->creator_id         = session()->get('user');
        $lesson->video_link = $request->video_link;
        $lesson->video_link_type = $request->video_link_type;
        $lesson->save(); 
        ############################# </inserting the lesson data> #################################
        return ["success"=> "The lesson was created successfully."];
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Lesson  $lesson
     * @return \Illuminate\Http\Response
     */
    public function show(Lesson $lesson, Course $course, Level $level)
    {
        //check URL
        if($level->course_id != $course->id or $lesson->level_id != $level->id){
            abort(404);
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Lesson  $lesson
     * @return \Illuminate\Http\Response
     */
    public function edit(Course $course, Level $level, Lesson $lesson)
    {
        //check URL
        if($level->course_id != $course->id or $lesson->level_id != $level->id){
            abort(404);
        }
         //check permissions
        if(!hasAbility(['edit_courses'])){
            abort(403);
        }
        //get the quizzes ordered so that the quizzes of the current user come first then the quizzes of the others
        $currentUserID= session()->get('user');
        $quizzes =  Quiz::select('quizzes.id', 'quizzes.name', 'quizzes.creator_id', 'users.first_name', 'users.surname')
        ->where('native', '=', '1')
        ->orWhere('quizzes.creator_id', '=', $currentUserID)
        ->leftJoin('users', 'quizzes.creator_id', '=', 'users.id')
        ->orderByRaw(
            "CASE WHEN quizzes.creator_id = '$currentUserID' THEN 1 ELSE 2 END ASC"
        )->get();
        // preceed the quiz name by the quiz creator name
        foreach($quizzes as $quiz){
        $quiz['name'] = $quiz['first_name'] ." " . $quiz['surname'] . ": " . $quiz['name'];
        }
        return view('cp.lessons.editLesson', compact('course', 'level', 'quizzes', 'lesson'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Lesson  $lesson
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Course $course, Level $level, Lesson $lesson)
    {
    
        //check URL
        if($level->course_id != $course->id or $lesson->level_id != $level->id){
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

        ############################ <uploading & inserting the lesson's image>###################
        //Get the model classes
        $file = new File;
        if($request->file()) {
            $fileName = time() . "_" . $request->file('image')->getClientOriginalName();
            $filePath = $request->file('image')->storeAs('lessons/'.date("Y-M-d"),$fileName,'public_uploads');
            $file->name             = $fileName;
            $file->file_path        = '/public/uploads/lessons/'.date("Y-M-d")."/$fileName";
            $file->type             = 'image';
            $file->user_id          = $request->session()->get('user');
            $file->save(); 
            $lesson->image          = '/public/uploads/lessons/'.date("Y-M-d")."/$fileName";
        } 
        ######################### </uploading & inserting the lesson's image> #####################
        
        ############################## <inserting the lesson data> ################################
        $lesson->title              = $request->title;
        $lesson->description        = $request->description;
        $lesson->text               = $request->lesson_text;
        if($request->unlocked_by){
            //check each chosen quiz and return error message if 
            //the user changed the id of a quiz to another one 
            //that belongs to neither the site nor him
            if(!chosenQuizzesValidity($request->unlocked_by)){
                return ['error' => "You can't unlock a lesson by a quiz that belongs to neither the site nor to you"];
            }
            $lesson->unlocked_by    = $request->unlocked_by;
        }else{
            $lesson->unlocked_by = [];
        }
        if(isset($request->vocab)){
            $lesson->vocab = $request->vocab;
        }else{
            $lesson->vocab = [];
        }

        if(isset($request->grammar_rules)){
            $lesson->grammar_rules = $request->grammar_rules;
        }else {
            $lesson->grammar_rules = [];
        }

        $lesson->state              = $request->state;
        $lesson->pass_all_quizzes   = $request->pass_quizzes;
        if($request->quizzes){
            ///check each chosen quiz and return error message if 
            //the user changed the id of a quiz to another one 
            //that belongs to neither the site nor him
            if(!chosenQuizzesValidity($request->quizzes)){
                return ['error' => "You can't use a quiz that belongs to neither the site nor to you"];
            }
            $lesson->quizzes        = $request->quizzes;
        }else{
            $lesson->quizzes = [];
        }
        $lesson->video_link = $request->video_link;
        $lesson->video_link_type = $request->video_link_type;
        $lesson->save(); 
        ############################# </inserting the lesson data> #################################
        return ["success"=> "The lesson was updated successfully."];
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Lesson  $lesson
     * @return \Illuminate\Http\Response
     */
    public function destroy(Course $course, Level $level, Lesson $lesson  )
    {
        //check URL
        if($level->course_id != $course->id or $lesson->level_id != $level->id){
            abort(404);
        }
         //check permissions
        if(!hasAbility(['edit_courses'])){
            abort(403);
        }
        $lesson->delete();
        return ["success"=> "The lesson was deleted successfully."];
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
                $rules = [
                    'title'         =>  'required|min:5|max:255',
                    'description'   =>  'required|min:10|max:255',
                    'image'         =>  'mimes:jpg,bmp,png|max:200',
                    'state'         =>  'required',
                    'pass_quizzes'  =>  'required',
                    'lesson_text'   =>  'required',
                    'video_link_type' => Rule::in(["embeded", "direct"]),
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
                    'title.required' => 'Please enter the name of the lesson.',
                    'title.min' => 'The title should be at least 5 characters long.',
                    'title.max' => 'The title should be maximum 255 characters long.',
                    'description.required' => 'Please enter the description of the lesson.',
                    'description.min' => 'The description should be at least 10 characters long.',
                    'description.max' => 'The description should be maximum 255 characters long.',
                    'image.mimes' => 'The image format is not supported.',
                    'image.max' => "Only one image allowed and of maximum 200KB size.",
                    'state.required' => "Please define the state of the lesson.",
                ];
            break;
        }
        
        
    }
}
