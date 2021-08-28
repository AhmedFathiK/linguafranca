<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CoursesUser;
use App\Models\Lesson;
use App\Models\Quiz;
use App\Models\StudentsQuiz;
use Exception;
use Illuminate\Http\Request;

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
        $user_course = CoursesUser::with("group")
                                    ->where("user_id", "=", $user_id)
                                    ->where("course_id", "=", $course->id)
                                    ->first();
        if(!$user_course){
            abort(404);
        }
        $course->load("levels"); // load course's levels

        try{
            
            foreach ($course->levels as $level) {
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
                foreach ($level->lessons as $lesson) {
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
            return view("courses.browseCourse", compact("course", "user_course"));  
        }catch(\Exception $ex){
            return abort(404);
        }
                    
    }    
    
    
    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Course  $course
     * @return \Illuminate\Http\Response
     */
    public function showLesson(Course $course, Lesson $lesson)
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
            $quiz->taken_quizzes;
            return view("courses.showLesson", compact("course", "lesson", "user_course"));  
        }catch(\Exception $ex){
            //return ["error"=> $ex->getMessage()];
            if($ex->getStatusCode()==404){
                abort(404);
            }
        }
                    
    }
}
