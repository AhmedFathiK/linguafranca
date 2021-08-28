<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\StudentsGrammarRule;
use App\Models\StudentsQuiz;
use App\Models\StudentsQuizzesQuestion;
use App\Models\StudentsVocab;
use Illuminate\Http\Request;

class QuizzesController extends Controller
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
     * Show the quiz to the students.
     *
     * @param  \App\Models\Course  $course
     * @param  \App\Models\quiz  $course
     * @return \Illuminate\Http\Response
     */
    public function showQuiz(Course $course, Quiz $quiz)
    {
        try{
            $user_id = session()->get("user");
            $quiz->locked = false;//lock checker
            if(count($quiz->unlocked_by) > 0){
                foreach ($quiz->unlocked_by as $quiz_id) {
                    $quiz_passed_check  = StudentsQuiz::where("student_id", "=", $user_id)
                    ->where("quiz_id", "=", $quiz_id)
                    ->where("passed", "=", "1")
                    ->count();
                    if($quiz_passed_check < 1){//lock the quiz if the student didn't pass any of the required quizzes
                        $quiz->locked = true;
                    }
                }
            }
            
            // check if this quiz has been reserved to this student before
            $reserved_quizzes  = StudentsQuiz::where("student_id", "=", $user_id)
                                        ->where("quiz_id", "=", $quiz->id)
                                        ->orderBy("id", "Asc")
                                        ->get();
            if(count($reserved_quizzes) < 1){
                // if the quiz hasn't been reserved to the student before>> check if it's free to reserve it automatically
                if($quiz->price == 0){
                    $student_quiz = new StudentsQuiz;
                    $student_quiz->student_id = $user_id;
                    $student_quiz->quiz_id = $quiz->id;
                    $student_quiz->score = 0;
                    $student_quiz->passed = -1;
                    $student_quiz->paid = 0;
                    $student_quiz->save();
                    $quiz->reserved = true;
                    $quiz->currentReservation = $student_quiz;
                }else{//if it's not free return reserved false state
                    $quiz->reserved = false;
                }
            }else{
                //if the quiz has been reserved to the student before>> check if there is at least one time hasn't been taken
                $quiz->reserved = false;
                foreach ($reserved_quizzes as $reserved_quiz) {
                    //check reserved quiz but not finished or taken
                    if($reserved_quiz->passed == -1){
                        $quiz->reserved = true;
                        $quiz->currentReservation = $reserved_quiz;
                        goto loadQuestions; //skip loop because we've found the first available reservation
                    }
                    
                }
            }
            if(!$quiz->currentReservation){
                $quiz->last_reserved_quiz  = StudentsQuiz::where("student_id", "=", $user_id)
                                        ->where("quiz_id", "=", $quiz->id)
                                        ->orderBy("id", "DESC")
                                        ->first();
                
            }

            loadQuestions:
            //load quizzes questions
            $quiz->load("questions");
            
            return view("courses.showQuiz", compact("course","quiz"));
        }catch(\Exception $ex){
            return ["error"=> $ex->getMessage()];
            return abort(405);
        }
        
    }

    /**
     * get the next question, enroll the student to the quiz get remaining time and questions during the quiz
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Course  $course
     * @param  \App\Models\Quiz  $quiz
     * @return \Illuminate\Http\Response
     */
    public function takeQuiz(Request $request, Course $course, Quiz $quiz)
    {
        
        if($quiz->course_id != $course->id){
            return ["error" => "Quiz Not Found"];
        }
        try{
            
            $user_id = session()->get("user");
            $quiz->locked = false;//lock checker
            if(count($quiz->unlocked_by) > 0){
                foreach ($quiz->unlocked_by as $quiz_id) {
                    $quiz_passed_check  = StudentsQuiz::where("student_id", "=", $user_id)
                    ->where("quiz_id", "=", $quiz_id)
                    ->where("passed", "=", "1")
                    ->count();
                    if($quiz_passed_check < 1){//lock the quiz if the student didn't pass any of the required quizzes
                        return ["error"=> "Oops! It seems that this quiz is locked for you."];
                    }
                }
            }
            //check if the student quiz reservation id is sent 
            if(!$request->student_quiz){
                return ["error" => "Something is missing!"];
            }
            
            //get the requested student quiz reservation
            $student_quiz = StudentsQuiz::where("student_id", "=", $user_id)
                                        ->where("quiz_id", "=", $quiz->id)
                                        ->where("id", "=", $request->student_quiz)
                                        ->where("passed", "=", "-1") // to make sure that this quiz reservation hasn't been already finished
                                        ->first();
                                    
            if($student_quiz){//if the quiz reservation exists
                if($student_quiz->finished_at){//check if the exam has finished for the student 
                    $last_reserved_quiz  = StudentsQuiz::where("student_id", "=", $user_id)
                                        ->where("quiz_id", "=", $quiz->id)
                                        ->orderBy("id", "DESC")
                                        ->first();
                    return ["results" => $last_reserved_quiz->id];
                }
                
                if (!$student_quiz->started_at) { //in case the student hasn't started the quiz reservation before>> the quiz questions will be added to student's quiz reservation questions   
                    //load quizzes questions
                    $quiz->load("questions");

                    //check if the quiz option "shuffle_questions" is activated and there're more than one question so the questions should be shuffled before being added to the student quiz
                    if($quiz->questions and count($quiz->questions) > 1){
                        
                        if($quiz->shuffle_questions = 1){
                            $questions = $quiz->questions->shuffle();
                        }else{
                            $questions = $quiz->questions;
                        }
                    }
                    
                    //add the quiz's questions to the student quiz
                    foreach ($questions as $question) {
                        $student_quiz_question = new StudentsQuizzesQuestion;
                        $student_quiz_question->quiz_id = $quiz->id;
                        $student_quiz_question->student_quiz_reservation_id = $student_quiz->id;
                        $student_quiz_question->question_id = $question->question_id;
                        $student_quiz_question->save();
                    }
                    
                    //set the "started_at" value to now() so the the quiz should get
                    $now = date('Y/m/d H:i:s', time());
                    $student_quiz->started_at = $now;
                    $student_quiz->save();
                }
            }else{
                return ["error" => "Oops! It seems that you haven't reserved this quiz yet."];
            }

            //get all the remaining questions and then send them to the student one by one and count them every time to show remaining progress bar 
            $remaining_questions = StudentsQuizzesQuestion::where("student_quiz_reservation_id", "=", $student_quiz->id)
                                                        ->where("answered_right", "=", null)
                                                        ->orderBy("id", "ASC")
                                                        ->get();

            //get remaining questions count - current next_question(-1) for the progress bar
            $student_quiz->remaining_questions = count($remaining_questions) - 1; 
            //get the remaining time (just to renew the countdown timer and to avoid any cheating by stoping or changing the frontend timer value)
            if ($quiz->limited_time and $quiz->limited_time > 0){
                $student_quiz->remaining_time = (strtotime($student_quiz->started_at) + $quiz->limited_time) - time();
                
                if($student_quiz->remaining_time <= 0){
                    //make sure if finished_at have been set before
                    if(!$student_quiz->finished_at){
                        //set finished_at time to now with maximum of $started_at + quiz->limited_time
                        $max_time = strtotime($student_quiz->started_at) + $quiz->limited_time;
                        if(time() > $max_time){
                            $student_quiz->taken_time   = $max_time - strtotime($student_quiz->started_at);
                            $student_quiz->finished_at  = date('Y/m/d H:i:s', $max_time);
                        }else{
                            $student_quiz->taken_time   = time() - strtotime($student_quiz->started_at);
                            $student_quiz->finished_at  = date('Y/m/d H:i:s', time());
                        }
                        
                        //unset properties that won't be found as columns to avoid error "column not found"
                        unset($student_quiz->remaining_questions);
                        unset($student_quiz->remaining_time);
                        $student_quiz->save();
                    }
                    
                    $last_reserved_quiz  = StudentsQuiz::where("student_id", "=", $user_id)
                                        ->where("quiz_id", "=", $quiz->id)
                                        ->orderBy("id", "DESC")
                                        ->first();
                    return ["results" => $last_reserved_quiz->id];
                }
                $student_quiz->quiz_end_time = date("Y-m-d H:i:s" , strtotime($student_quiz->started_at) + $quiz->limited_time);
            }



            ########## get the next question and it's answers #############
            if(count($remaining_questions) > 0){
                ############################ get specific question (pagination) ###################
                if($request->next_question){//if a request to paginate is received>> check if quiz pagination option is enabled
                    if($quiz->paginate_questions == 1){
                        //search for the requested question among the quiz's questions and return it with student's answers
                        foreach ($student_quiz->questions as $question) {
                            if($question->id == $request->next_question){
                                $next_question = $question;
                                $next_question->with_answers = true;
                                //assign the question's answers into a variable to ease the usage
                                $answers = $next_question->question->answers;
                                goto answers; //skip the following step and return view
                            }
                        }
                    }
                }
                ######################## End get specific question (pagination) ###################

                //get the next question normally if no specific was in the above step 
                $next_question = $remaining_questions[0];
            }else{//this means that the student answered all the questions
                //make sure if finished_at have been set before
                if(!$student_quiz->finished_at){
                    //set finished_at time to now with maximum of $started_at + quiz->limited_time
                    $max_time = strtotime($student_quiz->started_at) + $quiz->limited_time;
                    if(time() > $max_time){
                        $student_quiz->taken_time   = $max_time - strtotime($student_quiz->started_at);
                        $student_quiz->finished_at  = date('Y/m/d H:i:s', $max_time);
                    }else{
                        $student_quiz->taken_time   = time() - strtotime($student_quiz->started_at);
                        $student_quiz->finished_at  = date('Y/m/d H:i:s', time());
                    }

                    //unset properties that won't be found as columns to avoid error "column not found"
                    unset($student_quiz->remaining_questions);
                    unset($student_quiz->remaining_time);
                    if($student_quiz->quiz_end_time){
                        unset($student_quiz->quiz_end_time);
                    }
                    
                    
                    $student_quiz->save();
                }
                $last_reserved_quiz  = StudentsQuiz::where("student_id", "=", $user_id)
                                        ->where("quiz_id", "=", $quiz->id)
                                        ->orderBy("id", "DESC")
                                        ->first();
                return ["results" => $last_reserved_quiz->id];
            }
            
            if($next_question){ //if there's a question>> it will show up
                //assign the question's answers into a variable to ease the usage
                $answers = $next_question->question->answers;
            }else{
                
                $last_reserved_quiz  = StudentsQuiz::where("student_id", "=", $user_id)
                                        ->where("quiz_id", "=", $quiz->id)
                                        ->orderBy("id", "DESC")
                                        ->first();
                return ["results" => $last_reserved_quiz->id];
            }
            
            answers:
            //check if the quiz option "shuffle_answers" is activated so the answers should be shuffled
            if($quiz->shuffle_answers = 1){
                //only shuffle in case the question was mcq as it would be impossible if it's another type
                if(in_array($next_question->question->type['slug'], ["multiple_choice_question", "multiple_answer_question"])){
                    shuffle($answers);
                }
            }

            
            ################ End get the next question and it's answers ########################
            return view("courses.takeQuiz", compact("course","quiz", "next_question", "answers", "student_quiz"));
        }catch(\Exception $ex){
            return ["error"=> $ex->getMessage()];
            return ["error" => "Something went wrong."];
        }
    }

    /**
     * get the next question, enroll the student to the quiz get remaining time and questions during the quiz
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Course  $course
     * @param  \App\Models\Quiz  $quiz
     * @return \Illuminate\Http\Response
     */
    public function checkQuestion(Request $request, Course $course, Quiz $quiz, StudentsQuizzesQuestion $question)
    {
        if($quiz->course_id != $course->id){
            return ["error" => "Quiz Not Found"];
        }
        try{
            
            $user_id = session()->get("user");
            //get the requested student quiz reservation
            $student_quiz = StudentsQuiz::where("student_id", "=", $user_id)
            ->where("id", "=", $question->student_quiz_reservation_id)
            ->where("passed", "=", "-1") // to make sure that this quiz reservation hasn't been already finished
            ->first();
        
            if($student_quiz){//if the quiz reservation exists
                
                ########## Validation #############
                //check if the question is included in the student's quiz
                if($question->quiz_id != $quiz->id){
                    return ["error" => "This Question isn't included in your quiz."];
                }
                //disallow user to resend their answer if the quiz cannot be paginated
                if($quiz->paginate_questions == 0 and $question->answered_right != null){
                    return ["error" => "You can't answer the same question twice."];
                }
                //check if the quiz is time-limited and if time is up
                if ($quiz->limited_time and $quiz->limited_time > 0){
                    $student_quiz->remaining_time = (strtotime($student_quiz->started_at) + $quiz->limited_time) - time();
                    if($student_quiz->remaining_time <= 0){
                        //make sure if finished_at have been set before
                        if(!$student_quiz->finished_at){
                            //set finished_at time to now with maximum of $started_at + quiz->limited_time
                            $max_time = strtotime($student_quiz->started_at) + $quiz->limited_time;
                            if(time() > $max_time){
                                $student_quiz->finished_at  = date('Y/m/d H:i:s', $max_time);
                            }else{
                                $student_quiz->finished_at  = date('Y/m/d H:i:s', time());
                            }
                            //unset properties that won't be found as columns to avoid error "column not found"
                            unset($student_quiz->remaining_time);
                            $student_quiz->save();
                        }
                        
                        return ["results" => "Show Results"];
                    }
                }
                ########## End Validation #############
                
                //start checking question answers
                $question_type = $question->question->type['slug'];
                
                switch ( $question_type ) {
                    case "multiple_choice_question":
                    case "multiple_answers_question":
                        
                        //assign student's answers to a variable
                        $student_answers = $request->choices;
                        if(!$student_answers or !is_array($student_answers)){
                            return ["error"=> "Select an answer."];
                        }
                        // get the questions right answers
                        $right_answers = [];
                        foreach ($question->question->answers as $answer) {
                            if($answer->right == 1){//if the answer is right>> push it to the $right_answers array
                                $right_answers[] = $answer->answer;
                            }
                        }
                        
                        ################### right answer check ###############################
                            //1st check: check if the student's answers ar equa to the right answers
                            if(count($student_answers) == count($right_answers)){
                                //2nd check: check if each right answer exists in the student's answers
                                $all_answers_right = true;
                                foreach ($right_answers as $answer) {
                                    if(!in_array($answer, $student_answers)){
                                        $all_answers_right = false;
                                    }
                                }
                                
                                if($all_answers_right){// in case of right answers
                                    $response["success"] = 1; //this is to show that everything is OK and move to the next question
                                    //if quiz show_comments option is enabled>>send back the comments
                                    if($quiz->show_comments == 1){
                                        $response["right"] = "1";
                                        $response["comment"] = $question->question->comment_right;
                                    }
                                    //save student's answers
                                    $question->answered_right = 1;
                                    $question->student_answers = $student_answers;
                                    $question->save();
                                    //check if the question has vocabs to strengthen them to the student because of his/her right answer
                                    if($question->question->vocab){
                                        foreach ($question->question->vocab as $word) {
                                            $student_learned_word = StudentsVocab::where("student_id", "=", $user_id)
                                                                        ->where("word_id", "=", $word->id)
                                                                        ->first();
                                            if($student_learned_word){//in case the student had learned this word before answering this question>> the word strength will increase +1
                                                
                                                $student_learned_word->strength +=1;
                                                $student_learned_word->save();
                                            }else{//in case the student hadn't learned this word before answering this question>> the word will be added to his vocab with the strength of 1
                                                return ["error"=> "error is near here"];
                                                $student_new_word = new StudentsVocab;
                                                $student_new_word->student_id = $user_id;
                                                $student_new_word->word_id = $word->id;
                                                $student_new_word->strength = 1;
                                                $student_new_word->save();
                                            }

                                        }
                                        
                                    }

                                    //check if the question has a grammar rule to strengthen it to the student because of his/her right answer
                                    if($question->question->grammar){
                                        $student_learned_rule = StudentsGrammarRule::where("student_id", "=", $user_id)
                                                                    ->where("rule_id", "=", $question->question->grammar_rule)
                                                                    ->first();
                                        if($student_learned_rule){//in case the student had learned this rule before answering this question>> the rule strength will increase +1
                                            $student_learned_rule->strength +=1;
                                            $student_learned_rule->save();
                                        }else{//in case the student hadn't learned this rule before answering this question>> the rule will be added to his grammar rules with the strength of 1
                                            $student_new_rule = new StudentsGrammarRule;
                                            $student_new_rule->student_id = $user_id;
                                            $student_new_rule->rule_id = $question->question->grammar_rule;
                                            $student_new_rule->strength = 1;
                                            $student_new_rule->save();
                                        }
                                        
                                    }
                                    //return response
                                    return $response;
                                }

                            }
                        ################# End right answer check ##############################

                        ############### in case of wrong answer ##############################
                            //in case of student's wrong answers>> the right above code will be ignored and the following will be returned 
                            $response["success"] = 1; //this is to show that everything is OK and move to the next question
                            
                            //if quiz show_comments option is enabled>>send back the comments
                            if($quiz->show_comments == 1){
                                $response["right"] = "0";
                                $response["comment"] = $question->question->comment_wrong;
                            }
                            //save student's answers
                            $question->answered_right = 0;
                            $question->student_answers = $student_answers;
                            $question->save();


                            //check if the question has vocab and if the student studied them before>>if not, add them to the student with 0 strength
                            if($question->question->vocab){
                                foreach ($question->question->vocab as $word) {
                                    $student_learned_word = StudentsVocab::where("student_id", "=", $user_id)
                                                                ->where("word_id", "=", $word->id)
                                                                ->first();
                                    if($student_learned_word){//in case the student had learned this word before answering this question>> the word strength will decrease -1
                                        $student_learned_word->strength -=1;
                                        $student_learned_word->save();
                                    }else{
                                        //in case the student hadn't learned this word before answering
                                        //this question>> the word will be added to his vocab with the strength of 0 because of his/her wrong answer
                                        $student_new_word = new StudentsVocab;
                                        $student_new_word->student_id = $user_id;
                                        $student_new_word->word_id = $word->id;
                                        $student_new_word->strength = 0;
                                        $student_new_word->save();
                                    }
                                }
                            }

                            //check if the question has a grammar rule and if the student studied it before>>if not, add it to the student with 0 strength
                            if($question->question->grammar){
                                $student_learned_rule = StudentsGrammarRule::where("student_id", "=", $user_id)
                                                            ->where("rule_id", "=", $question->question->grammar_rule)
                                                            ->first();
                                if($student_learned_rule){
                                    //in case the student had learned this rule before answering this question>> the rule strength will decrease -1
                                    $student_learned_rule->strength -=1;
                                    $student_learned_rule->save();
                                }else{
                                    //in case the student hadn't learned this rule before answering 
                                    //this question>> the rule will be added to his grammar rules with the strength of 0 because of his/her wrong answer
                                    $student_new_rule = new StudentsGrammarRule;
                                    $student_new_rule->student_id = $user_id;
                                    $student_new_rule->rule_id = $question->question->grammar_rule;
                                    $student_new_rule->strength = 0;
                                    $student_new_rule->save();
                                }
                            }

                            //return response
                            return $response;
                        ################# End in case of wrong answer ######################
                    break;
                }
                
            }else{
                return ["error" => "Oops! It seems that you haven't reserved this quiz yet."];
            }
        }catch(\Exception $ex){
            return ["error"=> $ex->getMessage()];
            return ["error" => "Something went wrong."];
        }
    }

    public function showResults(Request $request, Course $course, Quiz $quiz)
    {
        try {
            $user_id = session()->get("user");
            ################ Validation ########################
            if($quiz->course_id != $course->id){
                return ["error" => "Quiz Not Found"];
            }
            //check if the student quiz reservation id is sent 
            if(!$request->student_quiz){
                return ["error" => "Something is missing!"];
            }
            //get the requested student quiz reservation
            $student_quiz = StudentsQuiz::where("student_id", "=", $user_id)
                                        ->where("quiz_id", "=", $quiz->id)
                                        ->where("id", "=", $request->student_quiz)
                                        ->first();
            if($student_quiz){
                
                if(!$student_quiz->finished_at){//if the student hasn't finished the quiz yet>>
                    return ["error" => "The quiz hasn't been finished yet"];
                }

                if($student_quiz->passed == -1){//if it's the first time to get results>>
                    $total_marks = count($student_quiz->questions);
                    $collected_marks = 0;
                    //collect right marks
                    foreach ($student_quiz->questions as $question) {
                        if($question->answered_right == 1){
                            $collected_marks++;
                        }
                    }
                    //determine whether the student has passed the half or not 
                    if($collected_marks >= $total_marks/2){
                        $student_quiz->score = $collected_marks * 100 / $total_marks;
                        $student_quiz->passed = 1;
                        $student_quiz->save();
                    }else{
                        $student_quiz->score = $collected_marks * 100 / $total_marks;
                        $student_quiz->passed = 0;
                        $student_quiz->save();
                    }

                    //update quiz's average score
                    $quiz_reservations = StudentsQuiz::where("quiz_id", "=", $quiz->id)
                                                        ->where("passed", "!=", -1)//to get only reservations that students finished
                                                        ->get();
                    if($quiz_reservations){
                        $total_reservation_count = count($quiz_reservations);
                        $total_reservations_marks = 0;
                        foreach ($quiz_reservations as $quiz_reservation) {
                            $total_reservations_marks += $quiz_reservation->score;
                        }
                        $quiz->average_score = $total_reservations_marks / $total_reservation_count;
                        $quiz->save();
                    }

                }

            }else{
                return ["error" => "Oops! It seems that you haven't reserved this quiz yet."];
            }
            return view("courses.showQuizResults", compact("student_quiz", "quiz"));
        } catch (\Exception $ex) {
            return ["error"=> $ex->getMessage()];
            return ["error" => "Something went wrong."];
        }
        
    }
}
