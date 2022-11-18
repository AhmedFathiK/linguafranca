<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CoursesUser;
use App\Models\Lesson;
use App\Models\Quiz;
use App\Models\StudentsQuiz;
use App\Models\InstructorsLessonsAddition;
use App\Models\StudentsGrammarRule;
use App\Models\StudentsVocab;
use App\Models\Vocab;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class CoursesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Course $course = null)
    {
        if($course){
            return redirect(route("site.browse.course", ["course"=> $course->id]));
        }else{
            return view("courses.courses");
        }
        
    }


    /**
     * show a course.
     *
     * @param  \App\Models\Course  $course
     * @return \Illuminate\Http\Response
     */
    public function show(Course $course)
    {
        // check if the student is enrolled into this course
        $user_id = session()->get("user");
        $student_course = CoursesUser::with("group")
                                    ->where("user_id", "=", $user_id)
                                    ->where("course_id", "=", $course->id)
                                    ->first();
        if(!$student_course){
            abort(404);
        }

        $course->load("levels"); // load course's levels
        $course_levels = $course->levels->sortBy("level_order");
        $student_max_level = $student_course->max_level;
        try{
            $student_studied_lessons_ids =  $student_course->studied_lessons->filter()->pluck("id");
            foreach ($course_levels as $key => $level) {
                
                if ($student_max_level) {
                    if($level->level_order <= $student_max_level->level_order){//make sure to stop on the last level the student has reserved from this course
                        //check locked levels
                        switch ($level->unlocked_by) {
                            case 0://if it's an apen level
                                $level->locked = false;
                                $level->load("lessons");
                            break;
                            case -1://if it's a locked level (locked not by an exam)
                                $level->locked = true;
                            break;
                            
                            default://if it's a locked level (by an exam)
                                $quiz_passed_check  = StudentsQuiz::where("student_id", "=", $user_id)
                                ->where("quiz_id", "=", $level->unlocked_by)
                                ->where("passed", "=", "1")
                                ->count();
                                if($quiz_passed_check > 0){
                                    $level->locked = false;
                                    $level->load("lessons");
                                }else{
                                    $level->locked = true;
                                }
                            break;
                        }
                        //check locked lessons
                        foreach ($level->lessons_shown_to_students as $lesson) {
                            if($lesson->unlocked_by){//check if the lesson is locked by a quiz or more
                                if($lesson->pass_all_quizzes == 1){//check if the student has to pass all the quizzes locking the lessons
                                    $lesson->locked = false;//lock checker
                                    foreach ($lesson->unlocked_by as $quiz) {
                                        $quiz_passed_check  = StudentsQuiz::where("student_id", "=", $user_id)
                                        ->where("quiz_id", "=", $quiz)
                                        ->where("passed", "=", "1")
                                        ->count();
                                        if($quiz_passed_check < 1){//lock the lesson if the student didn't pass any of the quizzes
                                            $lesson->locked = true;
                                        }
                                        
                                    }
                                }else{// if the user pass any of the quizzes the lesson will be unlocked 
                                    $lesson->locked = true;//lock checker
                                    foreach ($lesson->unlocked_by as $quiz) {
                                        $quiz_passed_check  = StudentsQuiz::where("student_id", "=", $user_id)
                                        ->where("quiz_id", "=", $quiz)
                                        ->where("passed", "=", "1")
                                        ->count();
                                        if($quiz_passed_check > 0){//unlock the lesson if the student passed any of the quizzes
                                            $lesson->locked = false;
                                        }
                                    }
                                }
                                
                            }
                        }
                    }else{
                        //remove level from the collection in order not to be viewed
                        $course_levels->forget($key);
                    }
                }else{ //if the student has reserved all the levels
                    //check locked levels
                    switch ($level->unlocked_by) {
                        case 0://if it's an apen level
                            $level->locked = false;
                            $level->load("lessons");
                        break;
                        case -1://if it's a locked level (locked not by an exam)
                            $level->locked = true;
                        break;
                        
                        default://if it's a locked level (by an exam)
                            $quiz_passed_check  = StudentsQuiz::where("student_id", "=", $user_id)
                            ->where("quiz_id", "=", $level->unlocked_by)
                            ->where("passed", "=", "1")
                            ->count();
                            if($quiz_passed_check > 0){
                                $level->locked = false;
                                $level->load("lessons");
                            }else{
                                $level->locked = true;
                            }
                        break;
                    }
                    //check locked lessons
                    foreach ($level->lessons_shown_to_students as $lesson) {
                        if($lesson->unlocked_by){//check if the lesson is locked by a quiz or more
                            if($lesson->pass_all_quizzes == 1){//check if the student has to pass all the quizzes locking the lessons
                                $lesson->locked = false;//lock checker
                                foreach ($lesson->unlocked_by as $quiz) {
                                    $quiz_passed_check  = StudentsQuiz::where("student_id", "=", $user_id)
                                    ->where("quiz_id", "=", $quiz)
                                    ->where("passed", "=", "1")
                                    ->count();
                                    if($quiz_passed_check < 1){//lock the lesson if the student didn't pass any of the quizzes
                                        $lesson->locked = true;
                                    }
                                }
                            }else{// if the user pass any of the quizzes the lesson will be unlocked 
                                $lesson->locked = true;//lock checker
                                foreach ($lesson->unlocked_by as $quiz) {
                                    $quiz_passed_check  = StudentsQuiz::where("student_id", "=", $user_id)
                                    ->where("quiz_id", "=", $quiz)
                                    ->where("passed", "=", "1")
                                    ->count();
                                    if($quiz_passed_check > 0){//unlock the lesson if the student passed any of the quizzes
                                        $lesson->locked = false;
                                    }
                                }
                            }
                            
                        }
                    }
                }
            }
            return view("courses.browseCourse", compact("course", "course_levels", "student_course"));  
        }catch(\Throwable $th){
            //throw $th;
            abort(405);
        }
                    
    }    
    
    /**
     * Display a listing of the allowed quizzez for the instructors.
     *
     * @return \Illuminate\Http\Response
     */
    public function showQuizes($search)
    {
        //get the quizzes ordered so that the quizzes of the current user come first then the quizzes of the others
        return Quiz::userAllowedQuizzesToView($search)->toJson();
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Course  $course
     * @return \Illuminate\Http\Response
     */
    public function showLesson(Course $course, Lesson $lesson)
    {
        if($lesson->state != "public"){
            abort(404);
        }
        // check if the student is enrolled into this course
        $user_id = session()->get("user");
        $user_course = CoursesUser::with("group")
                                    ->where("user_id", "=", $user_id)
                                    ->where("course_id", "=", $course->id)
                                    ->first();
        if(!$user_course){
            abort(404);
        }
        //check if the lesson belongs to this course
        if($lesson->level->course->id != $course->id){
            abort(404);
        }
        
        $course->load("levels"); // load course's levels

        try{
            switch ($lesson->level->unlocked_by) {
                case 0:
                    //do nothing
                break;
                case -1://if it's a locked level (locked not by an exam)
                    abort(404);
                break;
                
                default://if it's a locked level (by an exam)
                    
                    $quiz_passed_check  = StudentsQuiz::where("student_id", "=", $user_id)
                    ->where("quiz_id", "=", $lesson->level->unlocked_by)
                    ->where("passed", "=", "1")
                    ->count();
                    if($quiz_passed_check < 1){
                        abort(404);
                    }
                    
                break;
            }
            
            if($lesson->unlocked_by){//check if the lesson is locked by a quiz or more
                if($lesson->pass_all_quizzes == 1){//check if the student has to pass all the quizzes locking the lessons
                    $lesson->locked = false;//lock checker
                    foreach ($lesson->unlocked_by as $quiz) {
                        $quiz_passed_check  = StudentsQuiz::where("student_id", "=", $user_id)
                        ->where("quiz_id", "=", $quiz)
                        ->where("passed", "=", "1")
                        ->count();
                        if($quiz_passed_check < 1){//lock the lesson if the student didn't pass any of the quizzes
                            $lesson->locked = true;
                            abort(404);
                        }
                        
                    }
                }else{// if the user pass any of the quizzes the lesson will be unlocked 
                    $lesson->locked = true;//lock checker
                    foreach ($lesson->unlocked_by as $quiz) {
                        $quiz_passed_check  = StudentsQuiz::where("student_id", "=", $user_id)
                        ->where("quiz_id", "=", $quiz)
                        ->where("passed", "=", "1")
                        ->count();
                        if($quiz_passed_check > 0){//unlock the lesson if the student passed any of the quizzes
                            $lesson->locked = false;
                        }
                    }
                }
            }

            //load quizzes
            $quizzes = $lesson->quizzes;
            if(count($lesson->quizzes) > 0){
                $quizzes = $lesson->quizzes;
                
                foreach ($quizzes as $quiz) {
                    $quiz->taken_quizzes = StudentsQuiz::where("quiz_id", "=", $quiz->id)
                                        ->where("student_id", "=", $user_id)
                                        ->get();
                    
                    $quiz->times_taken = count($quiz->taken_quizzes);
                    $quiz->best_score = 0;
                    if(count($quiz->taken_quizzes)>0){
                        foreach ($quiz->taken_quizzes as $taken_quiz) {
                            if($taken_quiz->passed == "1"){
                                $quiz->passed = true;
                            }
                            if($taken_quiz->score > $quiz->best_score){
                                $quiz->best_score = $taken_quiz->score;
                            }
                        }
                    }
                    
                    
                }
                $lesson->get_quizzes = $quizzes;
            }
            if($user_course->group->instructor){
                //load instructor Addition
                $instructor_additions = InstructorsLessonsAddition::where("instructor_id", $user_course->group->instructor->id)
                ->where("lesson_id", $lesson->id)
                ->first();
                if($instructor_additions){
                    $lesson->instructor_additions = $instructor_additions;
                }
            }
            

            //check if the student studied this lesson
            if ($user_course->studied_lessons->contains("id", $lesson->id)) {
                $lesson->studied = true;
            }else{
                $lesson->studied = false;
            }

            //remove any unsafe html from the lesson's text as it won't be excaped from html in the view
            $lesson->text = safeHtml($lesson->text);
            if ($lesson->instructor_additions){
                $lesson->instructor_additions->text = safeHtml($lesson->instructor_additions->text);
            }
            return view("courses.showLesson", compact("course", "lesson", "user_course"));  
        }catch(\Throwable $th){
            //return ["error"=> $ex->getMessage()];
            throw $th;
        }
        
    }
    
    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Course  $course
     * @return \Illuminate\Http\Response
     */
    public function setStudentLessonAsStudied(Course $course, Lesson $lesson)
    {
        // check if the student is enrolled into this course
        $user_id = session()->get("user");
        $user_course = CoursesUser::with("group")
                                    ->where("user_id", "=", $user_id)
                                    ->where("course_id", "=", $course->id)
                                    ->first();
        if(!$user_course){
            abort(404);
        }
        //check if the lesson belongs to this course
        if($lesson->level->course->id != $course->id){
            abort(404);
        }
        
        $course->load("levels"); // load course's levels

        try{
            switch ($lesson->level->unlocked_by) {
                case 0:
                    //do nothing
                break;
                case -1://if it's a locked level (locked not by an exam)
                    return ["error" => "This level is locked."];
                break;
                
                default://if it's a locked level (by an exam)
                    
                    $quiz_passed_check  = StudentsQuiz::where("student_id", "=", $user_id)
                    ->where("quiz_id", "=", $lesson->level->unlocked_by)
                    ->where("passed", "=", "1")
                    ->count();
                    if($quiz_passed_check < 1){
                        return ["error" => "This level is locked."];
                    }
                    
                break;
            }
            
            //check if the lesson is locked by a quiz or more
            if($lesson->unlocked_by){
                if($lesson->pass_all_quizzes == 1){//check if the student has to pass all the quizzes locking the lessons
                    $lesson->locked = false;//lock checker
                    foreach ($lesson->unlocked_by as $quiz) {
                        $quiz_passed_check  = StudentsQuiz::where("student_id", "=", $user_id)
                        ->where("quiz_id", "=", $quiz)
                        ->where("passed", "=", "1")
                        ->count();
                        if($quiz_passed_check < 1){//lock the lesson if the student didn't pass any of the quizzes
                            $lesson->locked = true;
                            return ["error" => "This lesson is locked."];
                        }
                        
                    }
                }else{// if the user pass any of the quizzes the lesson will be unlocked 
                    $lesson->locked = true;//lock checker
                    foreach ($lesson->unlocked_by as $quiz) {
                        $quiz_passed_check  = StudentsQuiz::where("student_id", "=", $user_id)
                        ->where("quiz_id", "=", $quiz)
                        ->where("passed", "=", "1")
                        ->count();
                        if($quiz_passed_check > 0){//unlock the lesson if the student passed any of the quizzes
                            $lesson->locked = false;
                        }
                    }
                    //check the lock
                    if($lesson->locked){
                        return ["error" => "This lesson is locked."];
                    }
                }
            }

            //get user studied lessons of this course and put their IDs into a collection
            $user_studied_lessons = collect(
                $user_course->studied_lessons->filter()//remove null items (not found lessons [May be deleted and the ids were still there in studied lessons field])
                ->pluck('id')//get only the ids from the lessons collection and put them into an array(will be turned into a collection)
            );
            
            ###################### <Add-vocab-to-the-student> #######################
                //add the lessons vocab to the student's vocab
                $student_vocab = StudentsVocab::where("student_id", $user_id)->get();
                foreach ($lesson->vocab as $word) {
                    if(!$student_vocab->contains("word_id", $word->id)){
                        $new_student_word = new StudentsVocab;
                        $new_student_word->student_id = $user_id;
                        $new_student_word->word_id = $word->id;
                        $new_student_word->strength = 0;
                        $new_student_word->favorite = 0;
                        $new_student_word->courses_learned_from = collect(["$course->id"]);
                        $new_student_word->save();
                    }else{
                        //if the student has learned this word before check if he learned it from this course
                        //and if it's not from this course, this course will be added to student's word courses_learned_from
                        //so that the students word appears when the student's vocab are filtered by any of the courses that he learned the word from
                        $student_word = $student_vocab->where("word_id", $word->id)->first();
                        if (!$student_word->courses_learned_from->contains($course->id)) {
                            $student_word->courses_learned_from->push("$course->id");
                            $student_word->save();
                        }
                    }
                }
                //add the instructor's extended vocab to the students vocab
                $instructor = $user_course->group->instructor;
                $instructor_additions = InstructorsLessonsAddition::where("instructor_id", $instructor->id)
                                                                        ->where("lesson_id", $lesson->id)
                                                                        ->first();
                if($instructor_additions){
                    foreach ($instructor_additions->vocab as $word) {
                        if(!$student_vocab->contains("word_id", $word->id)){
                            $new_student_word = new StudentsVocab;
                            $new_student_word->student_id = $user_id;
                            $new_student_word->word_id = $word->id;
                            $new_student_word->strength = 0;
                            $new_student_word->favorite = 0;
                            $new_student_word->courses_learned_from = collect(["$course->id"]);
                            $new_student_word->save();
                        }else{
                            //if the student has learned this word before check if he learned it from this course
                            //and if it's not from this course, this course will be added to student's word courses_learned_from
                            //so that the students word appears when the student's vocab are filtered by any of the courses that he learned the word from
                            $student_word = $student_vocab->where("word_id", $word->id)->first();
                            if (!$student_word->courses_learned_from->contains($course->id)) {
                                $student_word->courses_learned_from->push("$course->id");
                                $student_word->save();
                            }
                        }
                    }
                }
                
            ###################### </Add-vocab-to-the-student> ####################### 
            
            ###################### <Add-grammar-rules-to-the-student> #######################
                //add the lessons grammar-rules to the student's grammar rules
                $student_grammar_rules = StudentsGrammarRule::where("student_id", $user_id)->get();
                foreach ($lesson->grammar_rules as $rule) {
                    if(!$student_grammar_rules->contains("rule_id", $rule->id)){
                        $new_student_grammar_rule = new StudentsGrammarRule;
                        $new_student_grammar_rule->student_id = $user_id;
                        $new_student_grammar_rule->rule_id = $rule->id;
                        $new_student_grammar_rule->strength = 0;
                        $new_student_grammar_rule->favorite = 0;
                        $new_student_grammar_rule->courses_learned_from = collect(["$course->id"]);
                        $new_student_grammar_rule->save();
                    }else{
                        //if the student has learned this grammar_rule before check if he learned it from this course
                        //and if it's not from this course, this course will be added to student's grammar_rule courses_learned_from
                        //so that the students grammar_rule appears when the student's grammar_rules are filtered by any of the courses that he learned the grammar_rule from
                        $student_grammar_rule = $student_grammar_rules->where("rule_id", $rule->id)->first();
                        if (!$student_grammar_rule->courses_learned_from->contains($course->id)) {
                            $student_grammar_rule->courses_learned_from->push("$course->id");
                            $student_grammar_rule->save();
                        }
                        
                    }
                }
                
            ###################### </Add-grammar-rules-to-the-student> #######################
            //set lesson as studied
            if(!$user_studied_lessons->contains($lesson->id)){
                $user_studied_lessons->push("$lesson->id");
                $user_course->studied_lessons = $user_studied_lessons;
                $user_course->save();
                return ["success" => "Saved successfully."];
            }else{
                return ["studied_before" => "You've already studied this leasson before."];
            }

            return $user_studied_lessons;
            
        }catch(\Throwable $th){
            throw $th;
            return ["error"=> "Something went wrong."];
        }
        
    }


    /**
     * Display the page in which instructors can add plans and extra info to the course
     */
    public function getInstructorLessonsAdditionsAjax(Course $course, Lesson $lesson)
    {
        //check URL
        if($lesson->course_id != $course->id){
            abort(404);
        }
        //check permissions
        if(!hasAbility(['extend_courses'])){
            abort(403);
        }

        $instructor_additions = InstructorsLessonsAddition::firstOrCreate(
                [
                    'lesson_id'        => $lesson->id,
                    'course_id'        => $course->id,
                    'instructor_id'    => Auth::id()
                ]
            );
        return $instructor_additions;
    }

    /**
     * Display the page in which instructors can add plans and extra info to the course
     */
    public function instructorLessonsAdditions(Request $request, Course $course)
    {
        $course->load(["lessons" => function ($query)
        {
            $query->select('id','level_id','title', 'course_id')->with("level:id,name");
        }]);
        return view("courses.instructorsAditions", compact("course"));
    }

    /**
     * Update instructors plans and extra info of a course lesson
     */
    public function updateInstructorLessonsAdditions(Request $request,  Course $course)
    {
        ############################### <validation_of_the_form_fields> ############################
        $rules = $this->getRules('UpdateAdditions', ["course"=>$course->id]);
        $messages = $this->getMessages('UpdateAdditions');
        $validator = Validator::make($request->all(), $rules,$messages);
        if($validator->fails()){
            return $validator->errors();
        }
        ############################### </validation_of_the_form_fields> ############################
        try{
            InstructorsLessonsAddition::where('id', $request->additions_id)
                                    ->update($request->only("plan", "text", "notes", "vocab","quizzes", "video_link", "video_link_type"));
            return ["success" => "Data saved successfully."];
        } catch (\Exception $ex){
            //throw $ex;
            return ["error" => "Something went wrong."];
        }
        
        
    }


/**
     * Get the forms validation rules by method name.
     *
     * @param    $methodName
     * @return \Illuminate\Http\Response
     */
    protected function getRules($methodName, $info = null){
        switch($methodName){
            case "UpdateAdditions":
                $rules = [
                    'vocab'            => [
                        'array',
                        Rule::exists("vocabs","id")->where(function ($query) {
                            $query->where('native', 1)->orWhere('creator_id', session()->get('user'));
                        })
                    ],
                    'quizzes'         => [
                        'array',
                        Rule::exists("quizzes","id")->where(function ($query) {
                            $query->where('native', 1)->orWhere('creator_id', session()->get('user'));
                        })
                    ],
                    'additions_id'  => [
                        'required',
                        Rule::exists("instructors_lessons_additions","id")->where(function ($query) use($info){
                            $query->where('instructor_id', session()->get('user'))->where("course_id", $info['course']);
                        })
                    ]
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
            case "UpdateAdditions":
                return $messages = [
                    'vocab.array' => 'Vocab field is invalid.',
                    'vocab.exists' => 'Some/all of the vocab you chose don\'t exist.',
                    'quizzes.array' => 'Quizzes field is invalid.',
                    'quizzes.exists' => 'Some/all of the quizzes you chose don\'t exist.',
                    'additions_id'  => 'There are no additions records for you.'
                ];
            break;
        }
    }
}
