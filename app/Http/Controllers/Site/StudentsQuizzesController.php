<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CoursesUser;
use App\Models\Dictionary;
use App\Models\Group;
use App\Models\Notification;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\SiteSetting;
use App\Models\StudentsGrammarRule;
use App\Models\StudentsQuiz;
use App\Models\StudentsQuizzesQuestion;
use App\Models\StudentsVocab;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class StudentsQuizzesController extends Controller
{

    /**
     * Display 
     *
     * @return \Illuminate\Http\Response
     */
    public function review(Dictionary $dictionary = null, $module = null, $filter = null)
    {
        try {
            ############### Verification ##################
            $userID = session()->get('user');
            $student = User::findOrFail($userID);
            if (!isStudent($student)) {
                abort(404);
            }
            ############### Verification ##################
            if ($dictionary) {

                $user_id = session()->get("user");

                ###################### Vocab ##############################

                //get the student's vocab related to the chosen dictionary
                $student_vocabs = StudentsVocab::select('students_vocabs.*', 'vocabs.id as wordID', 'vocabs.dictionary_id')
                    ->leftJoin('vocabs', 'students_vocabs.word_id', '=', 'vocabs.id')
                    ->where("vocabs.dictionary_id", "=", $dictionary->id)
                    ->where("students_vocabs.student_id", "=", $user_id)
                    ->with("vocab")
                    ->get();

                if ($student_vocabs) { //make sure there's at least one word in the quesry above

                    //assign a defualt value detailes array to the variables of the words categories
                    $weak_words = $medium_words = $strong_words = $favorite_words =  [
                        "count" => 0,
                        "graph_height" => 0,
                        "words" => [],
                        "selected" => "",
                        "disabled" => ""
                    ];
                    $total_words = [
                        "count" => count($student_vocabs),
                        "words" =>  [],
                        "selected" => "",
                        "disabled" => ""
                    ];
                    //start getting detailes about each word and fill out the respective arrays created above

                    foreach ($student_vocabs as $word) {
                        $total_words["words"][] = $word;
                        if ($word->strength < 3) { //a weak word
                            $weak_words["count"] += 1;
                            $weak_words["words"][] = $word;
                        } elseif ($word->strength < 6) { //a medium word
                            $medium_words["count"] += 1;
                            $medium_words["words"][] = $word;
                        } elseif ($word->strength > 5) { //a strong word
                            $strong_words["count"] += 1;
                            $strong_words["words"][] = $word;
                        }
                        if ($word->favorite == 1) { //favorite word
                            $favorite_words["count"] += 1;
                            $favorite_words["words"][] = $word;
                        }
                    }

                    //get the height of words strength graphs
                    if ($total_words["count"] > 0) {
                        $weak_words["graph_height"] = $weak_words["count"] * 100 / $total_words["count"];
                        $medium_words["graph_height"] = $medium_words["count"] * 100 / $total_words["count"];
                        $strong_words["graph_height"] = $strong_words["count"] * 100 / $total_words["count"];
                    }

                    //assign the words categories arrays into the $student_vocabs object
                    $student_vocabs->weak_words = $weak_words;
                    $student_vocabs->medium_words = $medium_words;
                    $student_vocabs->strong_words = $strong_words;
                    $student_vocabs->favorite_words = $favorite_words;
                    $student_vocabs->total_words = $total_words;

                    //disable categories from filter (select2) if they don't have any words  
                    if ($student_vocabs->favorite_words['count'] < 1) {
                        $student_vocabs->favorite_words["disabled"] = "disabled";
                    }
                    if ($student_vocabs->weak_words['count'] < 1) {
                        $student_vocabs->weak_words["disabled"] = "disabled";
                    }
                    if ($student_vocabs->medium_words['count'] < 1) {
                        $student_vocabs->medium_words["disabled"] = "disabled";
                    }
                    if ($student_vocabs->strong_words['count'] < 1) {
                        $student_vocabs->strong_words["disabled"] = "disabled";
                    }
                }

                ###################### End Vocab ##############################

                ###################### Grammar ################################
                $student_grammar_rules = StudentsGrammarRule::select('students_grammar_rules.*', 'grammar_rules.id as ruleID', 'grammar_rules.dictionary_id')
                    ->leftJoin('grammar_rules', 'students_grammar_rules.rule_id', '=', 'grammar_rules.id')
                    ->where("grammar_rules.dictionary_id", "=", $dictionary->id)
                    ->where("students_grammar_rules.student_id", "=", $user_id)
                    ->with("grammar")
                    ->get();
                if ($student_grammar_rules) { //make sure there's at least one grammar rule in the quesry above

                    //assign a defualt value detailes array to the variables of the words categories
                    $weak_rules = $medium_rules = $strong_rules = $favorite_rules =  [
                        "count" => 0,
                        "graph_height" => 0,
                        "rules" => [],
                        "selected" => "",
                        "disabled" => ""
                    ];
                    $total_rules = [
                        "count" => count($student_grammar_rules),
                        "rules" =>  [],
                        "selected" => "",
                        "disabled" => ""
                    ];

                    //start getting detailes about each word and fill out the respective arrays created above
                    foreach ($student_grammar_rules as $rule) {

                        $total_rules["rules"][] = $rule;
                        if ($rule->strength < 3) { //a weak rule
                            $weak_rules["count"] += 1;
                            $weak_rules["rules"][] = $rule;
                        } elseif ($rule->strength < 6) { //a medium rule
                            $medium_rules["count"] += 1;
                            $medium_rules["rules"][] = $rule;
                        } elseif ($rule->strength > 5) { //a strong rule
                            $strong_rules["count"] += 1;
                            $strong_rules["rules"][] = $rule;
                        }
                        if ($rule->favorite == 1) { //favorite rule
                            $favorite_rules["count"] += 1;
                            $favorite_rules["rules"][] = $rule;
                        }
                    }

                    //get the height of rules strength graphs
                    if ($total_rules["count"] > 0) {
                        $weak_rules["graph_height"] = $weak_rules["count"] * 100 / $total_rules["count"];
                        $medium_rules["graph_height"] = $medium_rules["count"] * 100 / $total_rules["count"];
                        $strong_rules["graph_height"] = $strong_rules["count"] * 100 / $total_rules["count"];
                    }

                    //assign the rules categories arrays into the $student_grammar_rules object
                    $student_grammar_rules->weak_rules = $weak_rules;
                    $student_grammar_rules->medium_rules = $medium_rules;
                    $student_grammar_rules->strong_rules = $strong_rules;
                    $student_grammar_rules->favorite_rules = $favorite_rules;
                    $student_grammar_rules->total_rules = $total_rules;

                    //disable categories from filter (select2) if they don't have any rules  
                    if ($student_grammar_rules->favorite_rules['count'] < 1) {
                        $student_grammar_rules->favorite_rules["disabled"] = "disabled";
                    }
                    if ($student_grammar_rules->weak_rules['count'] < 1) {
                        $student_grammar_rules->weak_rules["disabled"] = "disabled";
                    }
                    if ($student_grammar_rules->medium_rules['count'] < 1) {
                        $student_grammar_rules->medium_rules["disabled"] = "disabled";
                    }
                    if ($student_grammar_rules->strong_rules['count'] < 1) {
                        $student_grammar_rules->strong_rules["disabled"] = "disabled";
                    }
                }
                ###################### End Grammar ############################

                ###################### Modules Filter ############################
                //get the selected filter and its vocabulary
                //1- set default values of filters
                //vocab
                $student_vocabs->filtered_vocab = $total_words;
                $student_vocabs->total_words["selected"] = "selected";
                //grammar
                $student_grammar_rules->filtered_rules = $total_rules;
                $student_grammar_rules->total_rules["selected"] = "selected";
                //2- apply the filter on the right module
                switch ($filter) {
                    case "favourite":
                        switch ($module) {
                            case 'vocab':
                                //vocab
                                $student_vocabs->filtered_vocab = $student_vocabs->favorite_words;
                                $student_vocabs->favorite_words["selected"] = "selected";
                                break;
                            case 'grammar':
                                //grammar
                                $student_grammar_rules->filtered_rules = $student_grammar_rules->favorite_rules;
                                $student_grammar_rules->favorite_rules["selected"] = "selected";
                                break;
                        }
                        break;
                    case "weak":
                        switch ($module) {
                            case 'vocab':
                                //vocab
                                $student_vocabs->filtered_vocab = $student_vocabs->weak_words;
                                $student_vocabs->weak_words["selected"] = "selected";
                                break;

                            case 'grammar':
                                //grammar
                                $student_grammar_rules->filtered_rules = $student_grammar_rules->weak_rules;
                                $student_grammar_rules->weak_rules["selected"] = "selected";
                                break;
                        }

                        break;
                    case "medium":
                        switch ($module) {
                            case 'vocab':
                                //vocab
                                $student_vocabs->filtered_vocab = $student_vocabs->medium_words;
                                $student_vocabs->medium_words["selected"] = "selected";
                                break;

                            case 'grammar':
                                //grammar
                                $student_grammar_rules->filtered_rules = $student_grammar_rules->medium_rules;
                                $student_grammar_rules->medium_rules["selected"] = "selected";
                                break;
                        }


                        break;
                    case "strong":
                        switch ($module) {
                            case 'vocab':
                                //vocab
                                $student_vocabs->filtered_vocab = $student_vocabs->strong_words;
                                $student_vocabs->strong_words["selected"] = "selected";
                                break;

                            case 'grammar':
                                //grammar
                                $student_grammar_rules->filtered_rules = $student_grammar_rules->strong_rules;
                                $student_grammar_rules->strong_rules["selected"] = "selected";
                                break;

                            default:
                                # code...
                                break;
                        }
                        break;
                    default:
                        //vocab
                        $student_vocabs->filtered_vocab = $total_words;
                        $student_vocabs->total_words["selected"] = "selected";
                        //grammar
                        $student_grammar_rules->filtered_rules = $total_rules;
                        $student_grammar_rules->total_rules["selected"] = "selected";
                        break;
                }
                #################### End Modules Filter ##########################
                return view("students.review", compact("student_vocabs", "dictionary", "filter", "student_grammar_rules", "module"));
            } else {
                $dictionaries = Dictionary::has("vocab")->get();
                return view("students.review", compact("dictionaries", "dictionary"));
            }
        } catch (\Throwable $th) {
            throw $th;
            abort(405);
        }
    }


    /**
     * Show the quiz to the students and reserve it if it's free.
     *
     * @param  \App\Models\Course  $course
     * @param  \App\Models\quiz  $course
     * @return \Illuminate\Http\Response
     */
    public function showQuiz(Course $course, Quiz $quiz, $retake = null)
    {
        if ($quiz->course_id != $course->id) {
            abort(404);
        }

        $user_id = session()->get("user");
        $quiz->locked = false; //lock checker
        if (count($quiz->unlocked_by) > 0) {
            foreach ($quiz->unlocked_by as $quiz_id) {
                $quiz_passed_check  = StudentsQuiz::where("student_id", $user_id)
                    ->where("quiz_id", $quiz_id)
                    ->where("passed", "1")
                    ->count();
                if ($quiz_passed_check < 1) { //lock the quiz if the student didn't pass any of the required quizzes
                    $quiz->locked = true;
                }
            }
        }

        // check if this quiz has been reserved to this student before
        $reserved_quizzes  = StudentsQuiz::where("student_id", $user_id)
        ->where("quiz_id", $quiz->id)
        ->orderBy("id", "Asc")
        ->get();
        if (count($reserved_quizzes) < 1) {
            // if the quiz hasn't been reserved to the student before>> check if it's free to reserve it automatically
            if ($quiz->price == 0) {
                $student_quiz = new StudentsQuiz;
                $student_quiz->student_id = $user_id;
                //get course user id 
                $course_user = CoursesUser::where("course_id", $course->id)->where("user_id", $user_id)->first();
                if ($course_user) {
                    $student_quiz->course_user_id = $course_user->id;
                }
                $student_quiz->quiz_id = $quiz->id;
                $student_quiz->score = 0;
                $student_quiz->final_score = 0;
                $student_quiz->passed = -1;
                $student_quiz->paid = 0;
                $student_quiz->addon_marks = null;
                $student_quiz->max_addon_marks = $quiz->addon_marks;
                $student_quiz->creator_id = $user_id;
                $student_quiz->updated_by = $user_id;
                try {
                    $student_quiz->save();
                } catch (\Exception $ex) {
                    //return ["error" => $ex->getMessage()];
                    return abort(405);
                }
                
                $quiz->reserved = true;
                $quiz->currentReservation = $student_quiz;
                
            } else { //if it's not free return reserved false state
                $quiz->reserved = false;
            }
        } else {
            //if the quiz has been reserved to the student before>> check if there is at least one time hasn't been taken
            $quiz->reserved = false;
            foreach ($reserved_quizzes as $reserved_quiz) {
                //check reserved quiz but not finished or taken
                if ($reserved_quiz->passed == -1) {
                    $quiz->reserved = true;
                    $quiz->currentReservation = $reserved_quiz;
                    goto loadQuestions; //skip loop because we've found the first available reservation
                }
            }

            //if there is no unfinished quiz check if the student pressed the retake button
            if($retake == "retake"){
                //allow the student to retake the quiz by themself only if it's free and retakable
                if ($quiz->price == 0 and $quiz->allow_retake) {
                    $student_quiz = new StudentsQuiz;
                    $student_quiz->student_id = $user_id;
                    //get course user id 
                    $course_user = CoursesUser::where("course_id", $course->id)->where("user_id", $user_id)->first();
                    if ($course_user) {
                        $student_quiz->course_user_id = $course_user->id;
                    }
                    $student_quiz->quiz_id = $quiz->id;
                    $student_quiz->score = 0;
                    $student_quiz->final_score = 0;
                    $student_quiz->passed = -1;
                    $student_quiz->paid = 0;
                    $student_quiz->addon_marks = null;
                    $student_quiz->max_addon_marks = $quiz->addon_marks;
                    $student_quiz->creator_id = $user_id;
                    $student_quiz->updated_by = $user_id;
                    try {
                        $student_quiz->save();
                    } catch (\Exception $ex) {
                        //return ["error" => $ex->getMessage()];
                        return abort(405);
                    }
                    
                    $quiz->reserved = true;
                    $quiz->currentReservation = $student_quiz;
                }
            }
            
        }

        if (!$quiz->currentReservation) {
            $quiz->last_reserved_quiz  = StudentsQuiz::where("student_id", $user_id)
                ->where("quiz_id", $quiz->id)
                ->orderBy("id", "DESC")
                ->first();
        }

        loadQuestions:
        //load quizzes questions
        $quiz->load("questions");

        return view("courses.showQuiz", compact("course", "quiz"));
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

        if ($quiz->course_id != $course->id) {
            return ["error" => "Quiz Not Found"];
        }

        $user_id = session()->get("user");
        $quiz->locked = false; //lock checker
        if (count($quiz->unlocked_by) > 0) {
            foreach ($quiz->unlocked_by as $quiz_id) {
                $quiz_passed_check  = StudentsQuiz::where("student_id", $user_id)
                    ->where("quiz_id", $quiz_id)
                    ->where("passed", "1")
                    ->count();
                if ($quiz_passed_check < 1) { //lock the quiz if the student didn't pass any of the required quizzes
                    return ["error" => "Oops! It seems that this quiz is locked for you."];
                }
            }
        }
        //check if the student quiz reservation id is sent 
        if (!$request->student_quiz) {
            return ["error" => "Something is missing!"];
        }
        
        try {

            //get the requested student quiz reservation
            $student_quiz = StudentsQuiz::where("student_id", $user_id)
                ->where("quiz_id", $quiz->id)
                ->where("id", $request->student_quiz)
                ->where("passed", "-1") // to make sure that this quiz reservation hasn't been already finished
                ->first();

            if ($student_quiz) { //if the quiz reservation exists
                if ($student_quiz->finished_at) { //check if the exam has finished for the student 
                    $last_reserved_quiz  = StudentsQuiz::where("student_id", $user_id)
                        ->where("quiz_id", $quiz->id)
                        ->orderBy("id", "DESC")
                        ->first();
                    return ["results" => $last_reserved_quiz->id];
                }

                if (!$student_quiz->started_at) { //in case the student hasn't started the quiz reservation before>> the quiz questions will be added to student's quiz reservation questions   
                    //load quizzes questions
                    $quiz->load("questions");

                    //check if the quiz option "shuffle_questions" is activated and there're more than one question so the questions should be shuffled before being added to the student quiz
                    if ($quiz->questions and count($quiz->questions) > 1) {

                        if ($quiz->shuffle_questions = 1) {
                            $questions = $quiz->questions->shuffle();
                        } else {
                            $questions = $quiz->questions;
                        }
                    }

                    //add the quiz's questions to the student quiz
                    foreach ($quiz->questions as $question) {
                        $student_quiz_question = new StudentsQuizzesQuestion;
                        $student_quiz_question->quiz_id = $quiz->id;
                        $student_quiz_question->student_quiz_reservation_id = $student_quiz->id;
                        $student_quiz_question->student_id = $user_id;
                        $student_quiz_question->question_id = $question->question_id;
                        $student_quiz_question->save();
                    }

                    //set the "started_at" value to now() so the the quiz should get
                    $now = date('Y/m/d H:i:s', time());
                    $student_quiz->started_at = $now;
                    $student_quiz->save();
                }
            } else {
                return ["error" => "Oops! It seems that you haven't reserved this quiz yet."];
            }

            //get all the remaining questions and then send them to the student one by one and count them every time to show remaining progress bar 
            $remaining_questions = StudentsQuizzesQuestion::where("student_quiz_reservation_id", $student_quiz->id)
                ->where("answered_right", null)
                ->orderBy("id", "ASC")
                ->get();

            //get remaining questions count - current next_question(-1) for the progress bar
            $student_quiz->remaining_questions = count($remaining_questions) - 1;

            //get the remaining time (just to renew the countdown timer and to avoid any cheating by stoping or changing the frontend timer value)
            if ($quiz->limited_time and $quiz->limited_time > 0) {
                $student_quiz->remaining_time = (strtotime($student_quiz->started_at) + $quiz->limited_time) - time();

                if ($student_quiz->remaining_time <= 0) {
                    //make sure if finished_at have been set before
                    if (!$student_quiz->finished_at) {
                        //set finished_at time to now with maximum of $started_at + quiz->limited_time
                        $max_time = strtotime($student_quiz->started_at) + $quiz->limited_time;
                        if (time() > $max_time) {
                            $student_quiz->taken_time   = $max_time - strtotime($student_quiz->started_at);
                            $student_quiz->finished_at  = date('Y/m/d H:i:s', $max_time);
                        } else {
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
                $student_quiz->quiz_end_time = date("Y-m-d H:i:s", strtotime($student_quiz->started_at) + $quiz->limited_time);
            }



            ################### Get the next question and it's answers #########################
            if (count($remaining_questions) > 0) {
                ############################ get specific question (pagination) ###################
                if ($request->next_question) { //if a request to paginate is received>> check if quiz pagination option is enabled
                    if ($quiz->paginate_questions == 1) {
                        //search for the requested question among the quiz's questions and return it with student's answers
                        foreach ($student_quiz->questions as $question) {
                            if ($question->id == $request->next_question) {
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
                if ($next_question) { //if there's a question>> it will show up
                    //assign the question's answers into a variable to ease the usage
                    $answers = $next_question->question->answers;
                } else { //if there's no next questions show results

                    return ["results" => $student_quiz->id];
                }
            } else { //this means that the student answered all the questions
                //make sure if finished_at has been set before (because that means that the quiz has already ended for the student)
                if (!$student_quiz->finished_at) {

                    if ($quiz->limited_time and $quiz->limited_time > 0) {
                        //set finished_at time to now with maximum of $started_at + quiz->limited_time
                        $max_time = strtotime($student_quiz->started_at) + $quiz->limited_time;
                        if (time() > $max_time) {
                            $student_quiz->taken_time   = $max_time - strtotime($student_quiz->started_at);
                            $student_quiz->finished_at  = date('Y/m/d H:i:s', $max_time);
                        } else {
                            $student_quiz->taken_time   = time() - strtotime($student_quiz->started_at);
                            $student_quiz->finished_at  = date('Y/m/d H:i:s', time());
                        }
                    } else {
                        $student_quiz->taken_time   = time() - strtotime($student_quiz->started_at);
                        $student_quiz->finished_at  = date('Y/m/d H:i:s', time());
                    }

                    //unset properties that won't be found as columns to avoid error "column not found"
                    unset($student_quiz->remaining_questions);
                    unset($student_quiz->remaining_time);
                    if ($student_quiz->quiz_end_time) {
                        unset($student_quiz->quiz_end_time);
                    }

                    $student_quiz->save();
                }

                return ["results" => $student_quiz->id];
            }

            answers:
            //check if the quiz option "shuffle_answers" is activated so the answers should be shuffled
            if ($quiz->shuffle_answers = 1) {
                //only shuffle in case the question was mcq as it would be impossible if it's another type
                if (in_array($next_question->question->type['slug'], ["multiple_choice_question", "multiple_answer_question"])) {
                    shuffle($answers);
                }
            }
            ################ End Get the next question and it's answers ########################
            return view("courses.takeQuiz", compact("course", "quiz", "next_question", "answers", "student_quiz"));
        } catch (\Exception $ex) {
            return ["error" => $ex->getMessage()];
            return ["error" => "Something went wrong."];
        }
    }

    /**
     *  check if a student answer of a quiz question (not for review questions) is right or wrong
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Course  $course
     * @param  \App\Models\Quiz  $quiz
     * @return \Illuminate\Http\Response
     */
    public function checkQuestion(Request $request, Course $course, Quiz $quiz, StudentsQuizzesQuestion $question)
    {
        try {
            ################### Validation #########################
            if ($quiz->course_id != $course->id) {
                return ["error" => "Quiz Not Found"];
            }
            if ($question->quiz_id != $quiz->id) {
                return ["error" => "Question Not Found"];
            }
            ################# End Validation ########################

            $user_id = session()->get("user");
            //get the requested student quiz reservation
            $student_quiz = StudentsQuiz::where("student_id", "=", $user_id)
                ->where("id", "=", $question->student_quiz_reservation_id)
                ->where("passed", "=", "-1") // to make sure that this quiz reservation hasn't been already finished
                ->first();

            if ($student_quiz) { //if the quiz reservation exists

                ########## Validation #############
                //check if the question is included in the student's quiz
                if ($question->quiz_id != $quiz->id) {
                    return ["error" => "This Question isn't included in your quiz."];
                }
                //disallow user to resend their answer if the quiz cannot be paginated
                if ($quiz->paginate_questions == 0 and $question->answered_right != null) {
                    return ["error" => "You can't answer the same question twice."];
                }
                //check if the quiz is time-limited and if time is up
                if ($quiz->limited_time and $quiz->limited_time > 0) {
                    $student_quiz->remaining_time = (strtotime($student_quiz->started_at) + $quiz->limited_time) - time();
                    if ($student_quiz->remaining_time <= 0) {
                        //make sure if finished_at have been set before
                        if (!$student_quiz->finished_at) {
                            //set finished_at time to now with maximum of $started_at + quiz->limited_time
                            $max_time = strtotime($student_quiz->started_at) + $quiz->limited_time;
                            if (time() > $max_time) {
                                $student_quiz->finished_at  = date('Y/m/d H:i:s', $max_time);
                            } else {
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
                $question_previous_answer = null;
                if ($question->answered_right == 1){
                    $question_previous_answer = 1;
                }else{
                    $question_previous_answer = 0;
                }
                //start checking question answers
                $question_type = $question->question->type['slug'];
                $response["question_type"] = $question_type;
                switch ($question_type) {
                    case "multiple_choice_question":
                    case "multiple_answer_question":
                    case "true_false_question":

                        //assign student's answers to a variable
                        $student_answers = $request->choices;
                        if (!$student_answers or !is_array($student_answers)) {
                            return ["error" => "Select an answer."];
                        }
                        // get the questions right answers
                        $right_answers = [];
                        foreach ($question->question->answers as $answer) {
                            if ($answer->right == 1) { //if the answer is right>> push it to the $right_answers array
                                $right_answers[] = $answer->answer;
                            }
                        }
                        
                        ################### right answer check ###############################
                        //1st check: check if the student's answers ar equa to the right answers
                        if (count($student_answers) == count($right_answers)) {
                            //2nd check: check if each right answer exists in the student's answers
                            $all_answers_right = true;
                            foreach ($right_answers as $answer) {
                                if (!in_array($answer, $student_answers)) {
                                    $all_answers_right = false;
                                }
                            }

                            if ($all_answers_right) { // in case of right answers
                                $response["success"] = 1; //this is to show that everything is OK and move to the next question
                                //if quiz show_comments option is enabled>>send back the comments
                                if ($quiz->show_comments == 1) {
                                    $response["right"] = "1";
                                    $response["comment"] = $question->question->comment_right;
                                }
                                //save student's answers
                                $question->answered_right = 1;
                                $question->student_answers = $student_answers;
                                $question->save();

                                switch ($question_previous_answer) {
                                    case null:
                                        //collect statistics of how many times this question has been answered right
                                        $question_details = $question->question;
                                        $question_details->answered_right_times += 1;
                                        $question_details->total_answered_times += 1;
                                        $question_details->save();
                                    break;
                                    case 0:
                                        //collect statistics of how many times this question has been answered right
                                        $question_details = $question->question;
                                        $question_details->answered_right_times += 1;
                                        $question_details->save();
                                    break;
                                }

                                //check if the question has vocabs to strengthen them to the student because of his/her right answer
                                if ($question->question->vocab) {
                                    foreach ($question->question->vocab as $word) {
                                        $student_learned_word = StudentsVocab::where("student_id", "=", $user_id)
                                            ->where("word_id", $word->id)
                                            ->first();

                                        switch ($question_previous_answer) {
                                            case null:
                                                if ($student_learned_word) { //in case the student had learned this word before answering this question>> the word strength will increase +1
                                                    $student_learned_word->strength += 1;
                                                    $student_learned_word->save();
                                                } else { //in case the student hadn't learned this word before answering this question>> the word will be added to his vocab with the strength of 1
        
                                                    $student_new_word = new StudentsVocab;
                                                    $student_new_word->student_id = $user_id;
                                                    $student_new_word->word_id = $word->id;
                                                    $student_new_word->strength = 1;
                                                    $student_new_word->courses_learned_from = collect(["{$quiz->course_id}"]);
                                                    $student_new_word->save();
                                                }
                                            break;
                                            case 0:
                                                if ($student_learned_word) { //in case the student had learned this word before answering this question>> the word strength will increase +1
                                                    $student_learned_word->strength += 2; //the +2 is because the question previous answer was wrong and the word took -1 before, so +1 for reseting it to 0 and +1 for the right answer now
                                                    $student_learned_word->save();
                                                }
                                            break;
                                        }
                                        
                                    }
                                }

                                //check if the question has grammar rules to strengthen them to the student because of his/her right answer
                                if ($question->question->grammar_rules) {
                                    foreach ($question->question->grammar_rules as $grammar_rule) {
                                        $student_learned_rule = StudentsGrammarRule::where("student_id", "=", $user_id)
                                            ->where("rule_id", "=", $grammar_rule->id)
                                            ->first();
                                        switch ($question_previous_answer) {//check if the student answered this question before in the same quiz reservation and what his answer was
                                            case null:
                                                if ($student_learned_rule) { //in case the student had learned this rule before answering this question>> the rule strength will increase +1
                                                    $student_learned_rule->strength += 1;
                                                    $student_learned_rule->save();
                                                } else { //in case the student hadn't learned this rule before answering this question>> the rule will be added to his grammar rules with the strength of 1
                                                    $student_new_rule = new StudentsGrammarRule;
                                                    $student_new_rule->student_id = $user_id;
                                                    $student_new_rule->rule_id = $grammar_rule->id;
                                                    $student_new_rule->strength = 1;
                                                    $student_new_rule->courses_learned_from = collect(["{$quiz->course_id}"]);
                                                    $student_new_rule->save();
                                                }
                                            break;
                                            case 0:
                                                if ($student_learned_rule) { //in case the student had learned this rule before answering this question>> the rule strength will increase +1
                                                    $student_learned_rule->strength += 2;//the +2 is because the question previous answer was wrong and the grammar rule took -1 before, so +1 for reseting it to 0 and +1 for the right answer now
                                                    $student_learned_rule->save();
                                                }
                                            break;
                                        }
                                        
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
                        if ($quiz->show_comments == 1) {
                            $response["right"] = "0";
                            $response["comment"] = $question->question->comment_wrong;
                        }
                        //save student's answers
                        $question->answered_right = 0;
                        $question->student_answers = $student_answers;
                        $question->save();

                        switch ($question_previous_answer) {
                            case null:
                                //collect statistics of how many times this question has been answered
                                $question_details = $question->question;
                                $question_details->total_answered_times += 1;
                                $question_details->save();
                            break;
                        }
                        

                        //check if the question has vocab and if the student studied them before>>if not, add them to the student with 0 strength
                        if ($question->question->vocab) {
                            foreach ($question->question->vocab as $word) {
                                $student_learned_word = StudentsVocab::where("student_id", $user_id)
                                    ->where("word_id", $word->id)
                                    ->first();

                                switch ($question_previous_answer) {
                                    case null:
                                        if ($student_learned_word) { //in case the student had learned this word before answering this question>> the word strength will decrease -1
                                            $student_learned_word->strength -= 1;
                                            $student_learned_word->save();
                                        } else {
                                            //in case the student hasn't learned this word before answering
                                            //this question>> the word will be added to his vocab with the strength of 0 because of his/her wrong answer
                                            $student_new_word = new StudentsVocab;
                                            $student_new_word->student_id = $user_id;
                                            $student_new_word->word_id = $word->id;
                                            $student_new_word->strength = 0;
                                            $student_new_word->courses_learned_from = collect(["{$quiz->course_id}"]);
                                            $student_new_word->save();
                                        }
                                    break;
                                    case 1:
                                        if ($student_learned_word) { //in case the student had learned this word before answering this question>> the word strength will decrease -1
                                            $student_learned_word->strength -= 2;//the -2 is because the question previous answer was right and the word took -1 before, so -1 for reseting it to 0 and -1 for the wrong answer now
                                            $student_learned_word->save();
                                        }
                                    break;
                                }
                                
                            }
                        }

                        //check if the question has grammar rules and if the student studied them before>>if not, add it to the student with 0 strength
                        if ($question->question->grammar_rules) {
                            foreach ($question->question->grammar_rules as $grammar_rule) {
                                $student_learned_rule = StudentsGrammarRule::where("student_id", $user_id)
                                    ->where("rule_id", $grammar_rule->id)
                                    ->first();
                                switch ($question_previous_answer) {
                                    case null:
                                        if ($student_learned_rule) {
                                            //in case the student has learned this rule before answering this question>> the rule strength will decrease -1 because of his/her wrong answer
                                            $student_learned_rule->strength -= 1;
                                            $student_learned_rule->save();
                                        } else {
                                            //in case the student hasn't learned this rule before answering 
                                            //this question>> the rule will be added to his grammar rules with the strength of 0 because of his/her wrong answer
                                            $student_new_rule = new StudentsGrammarRule;
                                            $student_new_rule->student_id = $user_id;
                                            $student_new_rule->rule_id = $grammar_rule->id;
                                            $student_new_rule->strength = 0;
                                            $student_new_rule->courses_learned_from = collect(["{$quiz->course_id}"]);
                                            $student_new_rule->save();
                                        }
                                    break;
                                    case 0:
                                        if ($student_learned_rule) {
                                            //in case the student has learned this rule before answering this question>> the rule strength will decrease -1 because of his/her wrong answer
                                            $student_learned_rule->strength -= 2;//the -2 is because the question previous answer was right and the grammar rule took +1 before, so -1 for reseting it to 0 and -1 for the wrong answer now
                                            $student_learned_rule->save();
                                        }
                                    break;
                                }
                                
                            }
                        }

                        //return response
                        return $response;
                        ################# End in case of wrong answer ######################
                    break;

                    case "fill_in_blanks_question":
                        //assign student's answers to a variable
                        $student_answers = $request->fib_answers_texts;
                        if (!$student_answers or !is_array($student_answers)) {
                            return ["error" => "Select an answer."];
                        }

                        $all_answers_right = true;
                        $student_right_answers_indexes = []; //this is to mark the student's right answers with a green background
                        for ($i=0; $i < count($question->question->answers); $i++) { 
                            $answer_possibilities = explode("|", $question->question->answers[$i]);
                            if(!in_array($student_answers[$i], $answer_possibilities)){
                                $all_answers_right = false;
                            }else{
                                $student_right_answers_indexes[] = $i + 1;
                            }

                        }
                        $response["right_answers_indexes"] = $student_right_answers_indexes;
                        ################### <right_answer_check> ###############################
                        //if the student's answer is among the possible answers, it is a right answer. Otherwise, it will be wrong.
                        
                        if($all_answers_right){
                            $response["success"] = 1; //this is to show that everything is OK and move to the next question
                            //if quiz show_comments option is enabled>>send back the comments
                            if ($quiz->show_comments == 1) {
                                $response["right"] = "1";
                                $response["comment"] = $question->question->comment_right;
                            }
                            //save student's answers
                            $question->answered_right = 1;
                            $question->student_answers = $student_answers;
                            $question->save();

                            //collect statistics of how many times this question has been answered right
                            $question_details = $question->question;
                            $question_details->answered_right_times += 1;
                            $question_details->total_answered_times += 1;
                            $question_details->save();



                            //check if the question has vocabs to strengthen them to the student because of his/her right answer
                            if ($question->question->vocab) {
                                foreach ($question->question->vocab as $word) {
                                    $student_learned_word = StudentsVocab::where("student_id", $user_id)
                                        ->where("word_id", $word->id)
                                        ->first();
                                    if ($student_learned_word) { //in case the student had learned this word before answering this question>> the word strength will increase +1
                                        $student_learned_word->strength += 1;
                                        $student_learned_word->save();
                                    } else { //in case the student hadn't learned this word before answering this question>> the word will be added to his vocab with the strength of 1

                                        $student_new_word = new StudentsVocab;
                                        $student_new_word->student_id = $user_id;
                                        $student_new_word->word_id = $word->id;
                                        $student_new_word->strength = 1;
                                        $student_new_word->courses_learned_from = collect(["{$quiz->course_id}"]);
                                        $student_new_word->save();
                                    }
                                }
                            }

                            //check if the question has grammar rules to strengthen them to the student because of his/her right answer
                            if ($question->question->grammar_rules) {
                                foreach ($question->question->grammar_rules as $grammar_rule) {
                                    $student_learned_rule = StudentsGrammarRule::where("student_id", "=", $user_id)
                                        ->where("rule_id", "=", $grammar_rule->id)
                                        ->first();
                                    if ($student_learned_rule) { //in case the student had learned this rule before answering this question>> the rule strength will increase +1
                                        $student_learned_rule->strength += 1;
                                        $student_learned_rule->save();
                                    } else { //in case the student hadn't learned this rule before answering this question>> the rule will be added to his grammar rules with the strength of 1
                                        $student_new_rule = new StudentsGrammarRule;
                                        $student_new_rule->student_id = $user_id;
                                        $student_new_rule->rule_id = $grammar_rule->id;
                                        $student_new_rule->strength = 1;
                                        $student_new_rule->courses_learned_from = collect(["{$quiz->course_id}"]);
                                        $student_new_rule->save();
                                    }
                                }
                            }
                            //return response
                            return $response;
                        }
                        ################### </right_answer_check> ###############################

                        ############### in case of wrong answer ##############################
                        //in case of student's wrong answers>> the right above code will be ignored and the following will be returned 
                        if(!$all_answers_right){
                            $response["success"] = 1; //this is to show that everything is OK and move to the next question

                            //if quiz show_comments option is enabled>>send back the comments
                            if ($quiz->show_comments == 1) {
                                $response["right"] = "0";
                                $response["comment"] = $question->question->comment_wrong;
                            }
                            //save student's answers
                            $question->answered_right = 0;
                            $question->student_answers = $student_answers;
                            $question->save();

                            //collect statistics of how many times this question has been answered
                            $question_details = $question->question;
                            $question_details->total_answered_times += 1;
                            $question_details->save();

                            //check if the question has vocab and if the student studied them before>>if not, add them to the student with 0 strength
                            if ($question->question->vocab) {
                                foreach ($question->question->vocab as $word) {
                                    $student_learned_word = StudentsVocab::where("student_id", $user_id)
                                        ->where("word_id", $word->id)
                                        ->first();
                                    if ($student_learned_word) { //in case the student had learned this word before answering this question>> the word strength will decrease -1
                                        $student_learned_word->strength -= 1;
                                        $student_learned_word->save();
                                    } else {
                                        //in case the student hasn't learned this word before answering
                                        //this question>> the word will be added to his vocab with the strength of 0 because of his/her wrong answer
                                        $student_new_word = new StudentsVocab;
                                        $student_new_word->student_id = $user_id;
                                        $student_new_word->word_id = $word->id;
                                        $student_new_word->strength = 0;
                                        $student_new_word->courses_learned_from = collect(["{$quiz->course_id}"]);
                                        $student_new_word->save();
                                    }
                                }
                            }

                            //check if the question has grammar rules and if the student studied them before>>if not, add it to the student with 0 strength
                            if ($question->question->grammar_rules) {
                                foreach ($question->question->grammar_rules as $grammar_rule) {
                                    $student_learned_rule = StudentsGrammarRule::where("student_id", $user_id)
                                        ->where("rule_id", $grammar_rule->id)
                                        ->first();
                                    if ($student_learned_rule) {
                                        //in case the student has learned this rule before answering this question>> the rule strength will decrease -1 because of his/her wrong answer
                                        $student_learned_rule->strength -= 1;
                                        $student_learned_rule->save();
                                    } else {
                                        //in case the student hasn't learned this rule before answering 
                                        //this question>> the rule will be added to his grammar rules with the strength of 0 because of his/her wrong answer
                                        $student_new_rule = new StudentsGrammarRule;
                                        $student_new_rule->student_id = $user_id;
                                        $student_new_rule->rule_id = $grammar_rule->id;
                                        $student_new_rule->strength = 0;
                                        $student_new_rule->courses_learned_from = collect(["{$quiz->course_id}"]);
                                        $student_new_rule->save();
                                    }
                                }
                            }

                            //return response
                            return $response;
                        }
                        ################# End in case of wrong answer ######################
                    break;

                    case "scrambled_words_question":
                        //assign student's answers to a variable
                        $student_answers = $request->student_answers;

                        //Validation
                        if(!$student_answers or !is_array($student_answers)){
                            return ["error" => "There's somthing wrong with this answer."];
                        }
                        if(count($question->question->answers) != count($student_answers)){
                            return ["error" => "There's somthing wrong with this answer."];
                        }
                        
                        // get the questions right answers
                        $right_answer = true;
                        
                        ################### right answer check ###############################
                            //check: check if the student's answers are in right order
                            
                            for($i=0;$i < count($question->question->answers); $i++) {
                                if ($question->question->answers[$i] != $student_answers[$i]) {
                                    $right_answer = false;
                                }
                            }

                        ################# End right answer check ##############################

                        //in case of student's wrong answers>> the right above code will be ignored and the following will be returned 
                        $response["success"] = 1; //this is to show that everything is OK and move to the next question

                        
                        
                        if($right_answer){
                            $question->answered_right = 1;
                            //collect statistics of how many times this question has been answered right
                            $question_details = $question->question;
                            $question_details->answered_right_times += 1;
                            $question_details->total_answered_times += 1;
                            $question_details->save();

                            //if quiz show_comments option is enabled>>send back the comments
                            if ($quiz->show_comments == 1) {
                                $response["right"] = "1";
                                $response["comment"] = $question->question->comment_right;
                            }
                        }else{
                            $question->answered_right = 0;
                            //collect statistics of how many times this question has been answered right
                            $question_details = $question->question;
                            $question_details->total_answered_times += 1;
                            $question_details->save();

                            //if quiz show_comments option is enabled>>send back the comments
                            if ($quiz->show_comments == 1) {
                                $response["right"] = "0";
                                $response["comment"] = $question->question->comment_wrong;
                            }
                        }
                        
                        //save student's answers
                        $question->student_answers = $student_answers;
                        $question->save();

                        //check if the question has vocab and if the student studied them before>>if not, add them to the student with 0 strength
                        if ($question->question->vocab) {
                            foreach ($question->question->vocab as $word) {
                                $student_learned_word = StudentsVocab::where("student_id", $user_id)
                                    ->where("word_id", $word->id)
                                    ->first();
                                if ($student_learned_word) { //in case the student had learned this word before answering this question
                                    
                                    //increase or decrease word strength depending on the student's answer
                                    if($right_answer){
                                        $student_learned_word->strength += 1;
                                    }else{
                                        $student_learned_word->strength -= 1;
                                    }
                                    
                                    $student_learned_word->save();
                                } else {
                                    //in case the student hasn't learned this word before answering
                                    //this question>> the word will be added to his vocab
                                    $student_new_word = new StudentsVocab;
                                    $student_new_word->student_id = $user_id;
                                    $student_new_word->word_id = $word->id;
                                    //increase or decrease word strength depending on the student's answer
                                    if($right_answer){
                                        $student_new_word->strength = 1;
                                    }else{
                                        $student_new_word->strength = 0;
                                    }
                                    $student_new_word->courses_learned_from = collect(["{$quiz->course_id}"]);
                                    $student_new_word->save();
                                }
                            }
                        }

                        //check if the question has grammar rules and if the student studied them before>>if not, add it to the student with 0 strength
                        if ($question->question->grammar_rules) {
                            foreach ($question->question->grammar_rules as $grammar_rule) {
                                $student_learned_rule = StudentsGrammarRule::where("student_id", $user_id)
                                    ->where("rule_id", $grammar_rule->id)
                                    ->first();
                                if ($student_learned_rule) {
                                    //in case the student has learned this rule before answering this question>> the rule strength will decrease -1 because of his/her wrong answer
                                    $student_learned_rule->strength -= 1;
                                    $student_learned_rule->save();
                                } else {
                                    //in case the student hasn't learned this rule before answering 
                                    //this question>> the rule will be added to his grammar rules with the strength of 0 because of his/her wrong answer
                                    $student_new_rule = new StudentsGrammarRule;
                                    $student_new_rule->student_id = $user_id;
                                    $student_new_rule->rule_id = $grammar_rule->id;
                                    $student_new_rule->strength = 0;
                                    $student_new_rule->courses_learned_from = collect(["{$quiz->course_id}"]);
                                    $student_new_rule->save();
                                }
                            }
                        }

                        //return response
                        return $response;
                        ################# End in case of wrong answer ######################
                    break;
                }
            } else {
                return ["error" => "Oops! It seems that you haven't reserved this quiz yet."];
            }
        } catch (\Exception $ex) {
            return ["error" => $ex->getMessage()];
            return ["error" => "Something went wrong."];
        }
    }

    /**
     *  show student's quiz's results
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Course  $course
     * @param  \App\Models\Quiz  $quiz
     * @return \Illuminate\Http\Response
     */
    public function showResults(Request $request, Course $course, Quiz $quiz)
    {
        try {
            $user_id = session()->get("user");
            ################ Validation ########################
            if ($quiz->course_id != $course->id) {
                return ["error" => "Quiz Not Found"];
            }
            
            //check if the student quiz reservation id is sent 
            if (!$request->student_quiz) {
                return ["error" => "Something is missing!"];
            }

            //get the requested student quiz reservation
            $student_quiz = StudentsQuiz::where("student_id", $user_id)
                ->where("quiz_id", $quiz->id)
                ->where("id", $request->student_quiz)
                ->first();
                
            if ($student_quiz) {
                if ($student_quiz->passed == -1) { //if it's the first time to get results>>
                    $total_quiz_marks = 0;
                    $collected_marks = 0;
                    $student_collected_points = 0;
                
                    //collect right marks
                    foreach ($student_quiz->questions as $question) {
                        $student_answers = $question->student_answers;
                        $question_info = $question->question;
                        
                        switch ($question_info->type['slug']) {
                            case 'fill_in_blanks_question':
                                $all_answers_count = count($question_info->answers);
                                $right_answers_count = 0;
                                if($student_quiz->max_addon_marks == 0 or !$student_quiz->max_addon_marks){
                                    $total_quiz_marks += count($question_info->answers);
                                }                                
                                $student_right_answers_indexes = [];
                                if(is_array($student_answers) and count($student_answers) > 0){
                                    for ($i=0; $i < count($question_info->answers); $i++) {
                                        $answer_possibilities = explode("|", $question_info->answers[$i]);

                                        if(!in_array($student_answers[$i], $answer_possibilities)){
                                            $all_answers_right = false;
                                        }else{
                                            $right_answers_count++;
                                        }
                                    }
                                }
                                $collected_marks += $right_answers_count;
                                $student_collected_points += $right_answers_count;
                                $total_quiz_marks += $all_answers_count;
                            break;
                            
                            case "multiple_choice_question":
                            case "multiple_answer_question":
                            case "true_false_question":
                            case "scrambled_words_question":
                                if($question->answered_right == 1){
                                    $collected_marks ++;
                                    $student_collected_points++;
                                }
                                $total_quiz_marks += 1;
                            break;

                        }
                        

                    }
                    
                    //check if (the quiz should have addon marks [addon_marks > 0])  to determine whether 
                    //to update the total marks and make it equal to the score or wait for the instructor to put the addon marks 
                    if ($student_quiz->max_addon_marks == 0 or !$student_quiz->max_addon_marks) {
                        if($total_quiz_marks > 0){
                        $student_quiz->score = round($collected_marks * 100 / $total_quiz_marks, 2);
                        $student_quiz->final_score = $student_quiz->score;
                        }else{
                            $student_quiz->score   =   0;
                            $student_quiz->final_score   =   0;
                        }
                    } else {
                        //set the total marks to the adjusted student score as a result of the existence of some percentages for the addon marks
                        //get the remaining percentage that will be for the quiz itself after removing the part of addon marks
                        $quiz_percentage = 100 - $student_quiz->max_addon_marks;
                        //to avoid any quiz setting mistakes that would lead to negative percentage
                        if ($quiz_percentage < 0) {
                            $quiz_percentage = 0;
                        }
                        
                        //adjust student score in the quiz to the new $quiz_percentage
                        if($total_quiz_marks > 0){
                            $student_quiz->score   =   round($collected_marks * $quiz_percentage / $total_quiz_marks, 2);
                            $student_quiz->final_score   =   $student_quiz->score + $student_quiz->addon_marks;
                        }else{
                            $student_quiz->score   =   0;
                            $student_quiz->final_score   =   0;
                        }
                        
                    }

                    //determine whether the student has passed the half or not
                    if ($student_quiz->final_score >= 50) { //Student passed
                        $student_quiz->passed = 1;
                        $student_quiz->save();

                        //Add extra points on getting full mark
                        $extra_points = 5;
                        if ($collected_marks == $total_quiz_marks and $collected_marks > 0) {
                            $student_collected_points += $extra_points;
                        }
                    } else {
                        $student_quiz->passed = 0;
                        $student_quiz->save();
                    }

                    //collect student's points
                    $student_course = CoursesUser::where("user_id", $user_id)
                    ->where("course_id", $course->id)
                    ->first();
                    if ($student_course) {
                        $student_course->points += $student_collected_points;
                        $student_course->save();
                    }
                    
                    $user = User::find($user_id);
                    if ($user) {
                        $user->points += $student_collected_points;
                        $user->save();
                    }
                    //update quiz's average score
                    $quiz_reservations = StudentsQuiz::where("quiz_id", $quiz->id)
                        ->where("passed", "!=", -1) //to get only reservations that students finished
                        ->get();
                    if ($quiz_reservations) {
                        $total_reservation_count = count($quiz_reservations);
                        $total_reservations_marks = 0;
                        foreach ($quiz_reservations as $quiz_reservation) {
                            $total_reservations_marks += $quiz_reservation->final_score;
                        }
                        $quiz->average_score = round($total_reservations_marks / $total_reservation_count,2);
                        $quiz->save();
                    }
                }

                if(count($quiz->sections) > 0){

                    return StudentsQuizzesQuestion::leftJoin('quizzes_questions', 'students_quizzes_questions.question_id', '=', 'quizzes_questions.question_id')
                    ->where("students_quizzes_questions.id", $student_quiz->student_quiz_reservation_id)
                    ->get();
                    ////////////////////////////////////////////لسه هكمل هنا طريقة اظهار النتيجة 
                }
            } else {
                return ["error" => "Oops! It seems that you haven't reserved this quiz yet."];
            }
            return view("courses.showQuizResults", compact("student_quiz", "quiz"));
        } catch (\Exception $ex) {
            //throw $ex;
            //return ["error" => $ex->getMessage()];
            return ["error" => "Something went wrong."];
        }
    }

    /**
     *  generate vocabulary review quizzes to the students
     *
     * @param  \App\Models\Dictionary  $dictionary
     * @param  \App\Models\StudentsQuiz  $revision_quiz
     * @return \Illuminate\Http\Response
     */
    public function reviewVocab(Dictionary $dictionary, StudentsQuiz $revision_quiz = null)
    {
        try {
            $user_id = session()->get("user");
            if ($revision_quiz) { //if the student targets a specific review quiz

                //check if the quiz is of the student and that it hasn't been finished
                if ($revision_quiz->student_id != $user_id or $revision_quiz->passed != "-1" or $revision_quiz->quiz_id != "-1") {
                    abort(404);
                }
                return view("students.reviewQuiz", compact("revision_quiz", "dictionary"));
            } else { // in case the student pressed the review button a student quiz will be generated with questions to review

                $site_settings = SiteSetting::first();
                $student = User::findOrFail($user_id);
                //get the student's vocab related to the chosen dictionary
                $student_vocabs = StudentsVocab::select('students_vocabs.*', 'vocabs.id as wordID', 'vocabs.dictionary_id')
                    ->leftJoin('vocabs', 'students_vocabs.word_id', '=', 'vocabs.id')
                    ->where("vocabs.dictionary_id", "=", $dictionary->id)
                    ->where("students_vocabs.student_id", "=", $user_id)
                    ->orderBy("students_vocabs.strength", "ASC")
                    ->limit($site_settings->student_rev_max_items)
                    ->get();

                //in case the student accessed the route path and there isn't any word the student has studied
                if (!$student_vocabs or count($student_vocabs) < 1) {
                    return redirect(route("site.student.review", ["dictionary" => $dictionary->id, "module" => "vocab"]));
                }

                $all_words_questions = collect([]);
                foreach ($student_vocabs as $student_word) {
                    $word_questions = collect([]);

                    //get question for the student's vocab 
                    $questions = Question::select(
                        'questions.*',
                        'students_quizzes_questions.question_id',
                        'students_quizzes_questions.answered_right',
                        'students_quizzes_questions.student_quiz_reservation_id',
                        'students_quizzes_questions.updated_at'
                    )
                    ->leftJoin('students_quizzes_questions', function ($join) use ($user_id) { //to get the questions ordered by students previous answer (to priorate questions with wrong answers)
                        $join->on('questions.id', '=', 'students_quizzes_questions.question_id')
                            ->where("students_quizzes_questions.student_id", "=", "$user_id");
                    })
                    ->where("questions.vocab", "like", '%"' . $student_word->vocab->id . '"%')
                    ->get();


                    // loop over questions to priorate them
                    foreach ($questions as $question) {

                        $question_repetition = $questions->where('id', $question->id); //get all question repetitions to loop over
                        $wrong_answered_question_repetition = count($question_repetition); // will be decreased
                        $right_answered_question_repetition = count($question_repetition); // will be decreased if there are any wrong answers

                        //loop over the question repetition times
                        foreach ($question_repetition as $repetition) {
                            if ($repetition->answered_right == 1) {
                                $wrong_answered_question_repetition -= 1;
                            } elseif ($repetition->answered_right == 0) {
                                $right_answered_question_repetition -= 1;
                            }
                        }
                        //wrong answers - right answers = question priority >> the greater it is, the prior the question is
                        $question->priority = $wrong_answered_question_repetition - $right_answered_question_repetition;
                        $word_questions->push($question);
                    }

                    //remove any repetitions
                    $word_questions = $word_questions->unique("id");

                    //get random questions depening on the student_rev_max_questions per item specified in site_settings
                    if ($site_settings->student_rev_max_questions <= count($word_questions)) {
                        $word_questions = $word_questions->random($site_settings->student_rev_max_questions);
                    }

                    //add the word questions to the collection of all words questions collection
                    foreach ($word_questions as $word_question) {
                        $all_words_questions->push($word_question);
                    }
                }

                $all_words_questions = $all_words_questions->unique("id");

                $all_words_questions = $all_words_questions->sortByDesc('priority');

                //in case the student accessed the route path and there aren't any available questions of the students rules
                if (!$all_words_questions or count($all_words_questions) < 1) {
                    return redirect(route("site.student.review", ["dictionary" => $dictionary->id, "module" => "vocab"]));
                }

                //create the vocab revision quiz
                $student_quiz = new StudentsQuiz;
                $student_quiz->student_id   =   $user_id;
                $student_quiz->quiz_id      =   -1;
                $student_quiz->score        =   0;
                $student_quiz->passed       =   -1;
                $student_quiz->paid         =   0;
                $student_quiz->creator_id   =   $user_id;
                $student_quiz->updated_by   =   $user_id;

                $student_quiz->save();

                //add the words questions to the student quiz
                foreach ($all_words_questions as $question) {
                    $student_quiz_question = new StudentsQuizzesQuestion;
                    $student_quiz_question->quiz_id = -1;
                    $student_quiz_question->student_quiz_reservation_id = $student_quiz->id;
                    $student_quiz_question->student_id = $user_id;
                    $student_quiz_question->question_id = $question->id;
                    $student_quiz_question->save();
                }
                //set the "started_at" value to now()
                $now = date('Y/m/d H:i:s', time());
                $student_quiz->started_at = $now;
                $student_quiz->save();
                return redirect(route("site.review.student.vocab", ["dictionary" => $dictionary->id, "revision_quiz" => $student_quiz->id]));
            }
        } catch (\Throwable $th) {
            throw $th;
            return ["error" => "Something went wrong."];
        }
    }

    /**
     *  generate vocabulary review quizzes to the students
     *
     * @param  \App\Models\Dictionary  $dictionary
     * @param  \App\Models\StudentsQuiz  $revision_quiz
     * @return \Illuminate\Http\Response
     */
    public function reviewGrammar(Dictionary $dictionary, StudentsQuiz $revision_quiz = null)
    {
        try {
            $user_id = session()->get("user");
            if ($revision_quiz) { //if the student targets a specific review quiz

                //check if the quiz is of the student and that it hasn't been finished
                if ($revision_quiz->student_id != $user_id or $revision_quiz->passed != "-1" or $revision_quiz->quiz_id != "-1") {
                    abort(404);
                }
                return view("students.reviewQuiz", compact("revision_quiz", "dictionary"));
            } else { // in case the student pressed the review button a student quiz will be generated with questions to review

                $site_settings = SiteSetting::first();
                $student = User::findOrFail($user_id);
                //get the student's studied grammar rules related to the chosen dictionary
                $student_grammar_rules = StudentsGrammarRule::select('students_grammar_rules.*', 'grammar_rules.id as ruleID', 'grammar_rules.dictionary_id')
                    ->leftJoin('grammar_rules', 'students_grammar_rules.rule_id', '=', 'grammar_rules.id')
                    ->where("grammar_rules.dictionary_id", $dictionary->id)
                    ->where("grammar_rules.primary_rule", 0)
                    ->where("students_grammar_rules.student_id", "=", $user_id)
                    ->orderBy("students_grammar_rules.strength", "ASC")
                    ->limit($site_settings->student_rev_max_items)
                    ->get();

                //in case the student accessed the route path and there isn't any rule the student has studied
                if (!$student_grammar_rules or count($student_grammar_rules) < 1) {
                    return redirect(route("site.student.review", ["dictionary" => $dictionary->id, "module" => "grammar"]));
                }

                //review quiz questions preparations
                $all_grammar_rules_questions = collect([]);
                foreach ($student_grammar_rules as $student_rule) {
                    $grammar_questions = collect([]);

                    //get question for the student's grammar rules 
                    $questions = Question::select(
                        'questions.*',
                        'students_quizzes_questions.question_id',
                        'students_quizzes_questions.answered_right',
                        'students_quizzes_questions.student_quiz_reservation_id',
                        'students_quizzes_questions.updated_at'
                    )
                        ->leftJoin('students_quizzes_questions', function ($join) use ($user_id) { //to get the questions ordered by students previous answer (to priorate questions with wrong answers)
                            $join->on('questions.id', '=', 'students_quizzes_questions.question_id')
                                ->where("students_quizzes_questions.student_id", "=", "$user_id");
                        })
                        ->where("questions.grammar_rules", "like", '%"' . $student_rule->grammar->id . '"%')
                        ->get();

                    // loop over questions to priorate them
                    foreach ($questions as $question) {

                        $question_repetition = $questions->where('id', $question->id); //get all question repetitions to loop over
                        $wrong_answered_question_repetition = count($question_repetition); // will be decreased
                        $right_answered_question_repetition = count($question_repetition); // will be decreased if there are any wrong answers

                        //loop over the qusrtion repetition times
                        foreach ($question_repetition as $repetition) {
                            if ($repetition->answered_right == 1) {
                                $wrong_answered_question_repetition -= 1;
                            } elseif ($repetition->answered_right == 0) {
                                $right_answered_question_repetition -= 1;
                            }
                        }
                        //wrong answers - right answers = question priority >> the greater it is, the prior the question is
                        $question->priority = $wrong_answered_question_repetition - $right_answered_question_repetition;
                        $grammar_questions->push($question);
                    }

                    //remove any repetitions
                    $grammar_questions = $grammar_questions->unique("id");

                    //get random questions depening on the student_rev_max_questions per item specified in site_settings
                    if ($site_settings->student_rev_max_questions <= count($grammar_questions)) {
                        $grammar_questions = $grammar_questions->random($site_settings->student_rev_max_questions);
                    }

                    //add the word questions to the collection of all words questions collection
                    foreach ($grammar_questions as $rule_question) {
                        $all_grammar_rules_questions->push($rule_question);
                    }
                }

                $all_grammar_rules_questions = $all_grammar_rules_questions->unique("id");

                $all_grammar_rules_questions = $all_grammar_rules_questions->sortByDesc('priority');

                //in case the student accessed the route path and there aren't any available questions of the students rules
                if (!$all_grammar_rules_questions or count($all_grammar_rules_questions) < 1) {
                    return redirect(route("site.student.review", ["dictionary" => $dictionary->id, "module" => "grammar"]));
                }

                //create the vocab revision quiz
                $student_quiz = new StudentsQuiz;
                $student_quiz->student_id   =   $user_id;
                $student_quiz->quiz_id      =   -1;
                $student_quiz->score        =   0;
                $student_quiz->passed       =   -1;
                $student_quiz->paid         =   0;
                $student_quiz->creator_id   =   $user_id;
                $student_quiz->updated_by   =   $user_id;
                $student_quiz->save();

                //add the words questions to the student quiz
                foreach ($all_grammar_rules_questions as $question) {
                    $student_quiz_question = new StudentsQuizzesQuestion;
                    $student_quiz_question->quiz_id = -1;
                    $student_quiz_question->student_quiz_reservation_id = $student_quiz->id;
                    $student_quiz_question->student_id = $user_id;
                    $student_quiz_question->question_id = $question->id;
                    $student_quiz_question->save();
                }
                //set the "started_at" value to now()
                $now = date('Y/m/d H:i:s', time());
                $student_quiz->started_at = $now;
                $student_quiz->save();
                return redirect(route("site.review.student.grammar", ["dictionary" => $dictionary->id, "revision_quiz" => $student_quiz->id]));
            }
        } catch (\Throwable $th) {
            throw $th;
            return ["error" => "Something went wrong."];
        }
    }

    /**
     * get the next question of a student review quiz
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Course  $course
     * @param  \App\Models\Quiz  $quiz
     * @return \Illuminate\Http\Response
     */
    public function reviewQuizNextQuestion(Dictionary $dictionary, StudentsQuiz $revision_quiz)
    {

        try {
            ################## Validation ########################
            $user_id = session()->get("user");
            //check if the quiz is of the student and that it hasn't been finished and if it is a review question
            if ($revision_quiz->student_id != $user_id or $revision_quiz->passed != "-1" or $revision_quiz->finished_at != null or $revision_quiz->quiz_id != "-1") {
                //redirect to the student dictionary main page
                return ["redirect" => route("site.student.review", ["dictionary" => $dictionary->id])];
            }
            ############## End Validation ########################

            //get all the remaining questions and then send them to the student one by one and count them every time to show remaining progress bar 
            $remaining_questions = StudentsQuizzesQuestion::where("student_quiz_reservation_id", "=", $revision_quiz->id)
                ->where("answered_right", "=", null)
                ->orderBy("id", "ASC")
                ->get();

            //get remaining questions count - current next_question(-1) for the progress bar
            $revision_quiz->remaining_questions = count($remaining_questions) - 1;

            ########## get the next question and it's answers #############
            if (count($remaining_questions) > 0) {

                //get the next question 
                $next_question = $remaining_questions[0];
                if ($next_question) { //if there's a question>> it will show up
                    //assign the question's answers into a variable to ease the usage
                    $answers = $next_question->question->answers;

                    //the answers should be shuffled But only shuffle in case the question was 
                    //mcq as it would be impossible if it's another type
                    if (in_array($next_question->question->type['slug'], ["multiple_choice_question", "multiple_answer_question"])) {
                        shuffle($answers);
                    }
                } else {
                    //in case the next question is null for whatever reason, redirect to the dictionary vocab page
                    return ["redirect" => route("site.student.review", ["dictionary" => $dictionary->id])];
                }
            } else { //this means that the student answered all the questions>> show him
                //make sure if finished_at have been set before
                if (!$revision_quiz->finished_at) {

                    ############# Get The Results ################
                    $total_marks = count($revision_quiz->questions);

                    //to avoid Division by zero when the revision quiz's question get 
                    //deleted by the scheduler because they all were left empty for long time
                    if ($total_marks > 0) {
                        $collected_marks = 0;
                        //collect right marks
                        foreach ($revision_quiz->questions as $question) {
                            if ($question->answered_right == 1) {
                                $collected_marks++;
                            }
                        }
                        //determine whether the student has passed the half or not 
                        if ($collected_marks >= $total_marks / 2) {
                            $revision_quiz->score = $collected_marks * 100 / $total_marks;
                            $revision_quiz->passed = 1;
                        } else {
                            $revision_quiz->score = $collected_marks * 100 / $total_marks;
                            $revision_quiz->passed = 0;
                        }
                    } else {
                        //delete the student's revision quiz as it's useless since all the question were left unanswered by the student
                        $revision_quiz->delete();

                        //redirect to the dictionary vocab page
                        return ["redirect" => route("site.student.review", ["dictionary" => $dictionary->id])];
                    }

                    ############# End Get The Results ################
                    $revision_quiz->taken_time   = time() - strtotime($revision_quiz->started_at);
                    $revision_quiz->finished_at  = date('Y/m/d H:i:s', time());

                    //unset properties that won't be found as columns to avoid error "column not found"
                    unset($revision_quiz->remaining_questions);
                    unset($revision_quiz->remaining_time);
                    if ($revision_quiz->quiz_end_time) {
                        unset($revision_quiz->quiz_end_time);
                    }

                    //update the student review quiz
                    $revision_quiz->save();
                }

                //redirect to the dictionary vocab page because there are no unanswered questions left
                return ["redirect" => route("site.student.review", ["dictionary" => $dictionary->id])];
            }



            ################ End get the next question and it's answers ########################
            return view("students.reviewQuizQuestion", compact("next_question", "answers", "revision_quiz", "dictionary"));
        } catch (\Throwable $th) {
            throw $th;
            return ["error" => "Something went wrong."];
        }
    }

    /**
     *  check if a student answer of a review quiz question is right or wrong
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Course  $course
     * @param  \App\Models\Quiz  $quiz
     * @return \Illuminate\Http\Response
     */
    public function checkReviewQuizQuestion(Request $request, Dictionary $dictionary, StudentsQuiz $revision_quiz, StudentsQuizzesQuestion $question)
    {
        try {
            ########## Validation #############
            $user_id = session()->get("user");
            //check if the review quiz is of the student and hasn't been finished yet
            if ($revision_quiz->student_id != $user_id or $revision_quiz->passed != "-1" or $revision_quiz->quiz_id != "-1") {
                return ["error" => "Quiz not found."];
            }
            //check if the question is of the student and that it's a review question
            if ($question->student_id != $user_id or $question->quiz_id != "-1") {
                return ["error" => "Question not found."];
            }
            //check if the question is included in the student's quiz
            if ($question->student_quiz_reservation_id != $revision_quiz->id) {
                return ["error" => "Question not found."];
            }
            //disallow user to resend their answer
            if ($question->answered_right != null) {
                return ["error" => "You can't answer the same question twice."];
            }

            ########## End Validation #############

            //start checking question answers
            $question_type = $question->question->type['slug'];

            switch ($question_type) {
                case "multiple_choice_question":
                case "multiple_answer_question":
                case "true_false_question":

                    //assign student's answers to a variable
                    $student_answers = $request->choices;
                    if (!$student_answers or !is_array($student_answers)) {
                        return ["error" => "Select an answer."];
                    }
                    // get the questions right answers
                    $right_answers = [];
                    foreach ($question->question->answers as $answer) {
                        if ($answer->right == 1) { //if the answer is right>> push it to the $right_answers array
                            $right_answers[] = $answer->answer;
                        }
                    }

                    ################### right answer check ###############################
                    //1st check: check if the student's answers ar equa to the right answers
                    if (count($student_answers) == count($right_answers)) {
                        //2nd check: check if each right answer exists in the student's answers
                        $all_answers_right = true;
                        foreach ($right_answers as $answer) {
                            if (!in_array($answer, $student_answers)) {
                                $all_answers_right = false;
                            }
                        }

                        if ($all_answers_right) { // in case of right answers
                            $response["success"] = 1; //this is to show that everything is OK and move to the next question

                            //send back the question's feedback comment
                            $response["right"] = "1";
                            $response["comment"] = $question->question->comment_right;

                            //save student's answers
                            $question->answered_right = 1;
                            $question->student_answers = $student_answers;
                            $question->save();

                            //collect statistics of how many times this question has been answered right
                            $question_details = $question->question;
                            $question_details->answered_right_times += 1;
                            $question_details->total_answered_times += 1;
                            $question_details->save();

                            //collect student's points
                            $user = User::find($user_id);
                            if ($user) {
                                $user->points += 1;
                                $user->save();
                            }

                            //check if the question has vocabs to strengthen them to the student because of his/her right answer
                            if ($question->question->vocab) {
                                foreach ($question->question->vocab as $word) {
                                    $student_learned_word = StudentsVocab::where("student_id", "=", $user_id)
                                        ->where("word_id", "=", $word->id)
                                        ->first();
                                    //in case the student had learned this word before answering this question>> the word strength will increase +1                            
                                    if ($student_learned_word) {
                                        $student_learned_word->strength += 1;
                                        $student_learned_word->save();
                                    }
                                }
                            }

                            //check if the question has a grammar rule to strengthen it to the student because of his/her right answer
                            if ($question->question->grammar_rules) {
                                foreach ($question->question->grammar_rules as $grammar_rule) {
                                    $student_learned_rule = StudentsGrammarRule::where("student_id", "=", $user_id)
                                        ->where("rule_id", "=", $grammar_rule->id)
                                        ->first();
                                    //in case the student had learned this rule before answering this question>> the rule strength will increase +1                        
                                    if ($student_learned_rule) {
                                        $student_learned_rule->strength += 1;
                                        $student_learned_rule->save();
                                    }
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

                    //send back the question's feedback comment
                    $response["right"] = "0";
                    $response["comment"] = $question->question->comment_wrong;

                    //save student's answers
                    $question->answered_right = 0;
                    $question->student_answers = $student_answers;
                    $question->save();

                    //collect statistics of how many times this question has been answered
                    $question_details = $question->question;
                    $question_details->total_answered_times += 1;
                    $question_details->save();

                    //check if the question has vocab and if the student studied them before>>if not, add them to the student with 0 strength
                    if ($question->question->vocab) {
                        foreach ($question->question->vocab as $word) {
                            $student_learned_word = StudentsVocab::where("student_id", "=", $user_id)
                                ->where("word_id", "=", $word->id)
                                ->first();
                            //in case the student had learned this word before answering this question>> the word strength will decrease -1
                            if ($student_learned_word) {
                                $student_learned_word->strength -= 1;
                                $student_learned_word->save();
                            }
                        }
                    }

                    //check if the question has a grammar rule and if the student studied it before>>if not, add it to the student with 0 strength
                    if ($question->question->grammar_rules) {
                        foreach ($question->question->grammar_rules as $grammar_rule) {
                            $student_learned_rule = StudentsGrammarRule::where("student_id", "=", $user_id)
                                ->where("rule_id", "=", $grammar_rule->id)
                                ->first();
                            //in case the student had learned this rule before answering this question>> the rule strength will decrease -1
                            if ($student_learned_rule) {
                                $student_learned_rule->strength -= 1;
                                $student_learned_rule->save();
                            }
                        }
                    }

                    //return response
                    return $response;
                    ################# End in case of wrong answer ######################
                break;
                case "fill_in_blanks_question":
                    //assign student's answers to a variable
                    $student_answers = $request->fib_answers_texts;
                    if (!$student_answers or !is_array($student_answers)) {
                        return ["error" => "Select an answer."];
                    }

                    $all_answers_right = true;
                    $student_right_answers_indexes = []; //this is to mark the student's right answers with a green background
                    for ($i=0; $i < count($question->question->answers); $i++) { 
                        $answer_possibilities = explode("|", $question->question->answers[$i]);
                        if(!in_array($student_answers[$i], $answer_possibilities)){
                            $all_answers_right = false;
                        }else{
                            $student_right_answers_indexes[] = $i + 1;
                        }

                    }
                    $response["right_answers_indexes"] = $student_right_answers_indexes;
                    ################### <right_answer_check> ###############################
                    //if the student's answer is among the possible answers, it is a right answer. Otherwise, it will be wrong.
                    
                    if($all_answers_right){
                        $response["success"] = 1; //this is to show that everything is OK and move to the next question
                        //if quiz show_comments option is enabled>>send back the comments
                        
                        $response["right"] = "1";
                        $response["comment"] = $question->question->comment_right;
                        
                        //save student's answers
                        $question->answered_right = 1;
                        $question->student_answers = $student_answers;
                        $question->save();

                        //collect statistics of how many times this question has been answered right
                        $question_details = $question->question;
                        $question_details->answered_right_times += 1;
                        $question_details->total_answered_times += 1;
                        $question_details->save();



                        //check if the question has vocabs to strengthen them to the student because of his/her right answer
                        if ($question->question->vocab) {
                            foreach ($question->question->vocab as $word) {
                                $student_learned_word = StudentsVocab::where("student_id", $user_id)
                                    ->where("word_id", $word->id)
                                    ->first();
                                if ($student_learned_word) { //in case the student had learned this word before answering this question>> the word strength will increase +1
                                    $student_learned_word->strength += 1;
                                    $student_learned_word->save();
                                }
                            }
                        }

                        //check if the question has grammar rules to strengthen them to the student because of his/her right answer
                        if ($question->question->grammar_rules) {
                            foreach ($question->question->grammar_rules as $grammar_rule) {
                                $student_learned_rule = StudentsGrammarRule::where("student_id", "=", $user_id)
                                    ->where("rule_id", "=", $grammar_rule->id)
                                    ->first();
                                if ($student_learned_rule) { //in case the student had learned this rule before answering this question>> the rule strength will increase +1
                                    $student_learned_rule->strength += 1;
                                    $student_learned_rule->save();
                                }
                            }
                        }
                        //return response
                        return $response;
                    }
                    ################### </right_answer_check> ###############################

                    ############### in case of wrong answer ##############################
                    //in case of student's wrong answers>> the right above code will be ignored and the following will be returned 
                    if(!$all_answers_right){
                        $response["success"] = 1; //this is to show that everything is OK and move to the next question

                        //if quiz show_comments option is enabled>>send back the comments
                        
                        $response["right"] = "0";
                        $response["comment"] = $question->question->comment_wrong;
                        
                        //save student's answers
                        $question->answered_right = 0;
                        $question->student_answers = $student_answers;
                        $question->save();

                        //collect statistics of how many times this question has been answered
                        $question_details = $question->question;
                        $question_details->total_answered_times += 1;
                        $question_details->save();

                        //check if the question has vocab and if the student studied them before>>if not, add them to the student with 0 strength
                        if ($question->question->vocab) {
                            foreach ($question->question->vocab as $word) {
                                $student_learned_word = StudentsVocab::where("student_id", $user_id)
                                    ->where("word_id", $word->id)
                                    ->first();
                                if ($student_learned_word) { //in case the student had learned this word before answering this question>> the word strength will decrease -1
                                    $student_learned_word->strength -= 1;
                                    $student_learned_word->save();
                                }
                            }
                        }

                        //check if the question has grammar rules and if the student studied them before>>if not, add it to the student with 0 strength
                        if ($question->question->grammar_rules) {
                            foreach ($question->question->grammar_rules as $grammar_rule) {
                                $student_learned_rule = StudentsGrammarRule::where("student_id", $user_id)
                                    ->where("rule_id", $grammar_rule->id)
                                    ->first();
                                if ($student_learned_rule) {
                                    //in case the student has learned this rule before answering this question>> the rule strength will decrease -1 because of his/her wrong answer
                                    $student_learned_rule->strength -= 1;
                                    $student_learned_rule->save();
                                }
                            }
                        }

                        //return response
                        return $response;
                    }
                    ################# End in case of wrong answer ######################
                break;
            }
        } catch (\Exception $ex) {
            return ["error" => $ex->getMessage()];
            return ["error" => "Something went wrong."];
        }
    }

    /**
     * Update student's Quiz Addon Marks
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Group  $course
     * @param  \App\Models\StudentQuiz  $quiz
     * @return \Illuminate\Http\Response
     */
    public function updateStudentQuizAddonMarks(Request $request, Group $group, StudentsQuiz $student_quiz)
    {
        ############################### <Check_permissions> ############################
        //check if the current user is either the group's instructor or any other user with a permission to edit marks 
        if (!hasAbility("edit_students_marks")) {
            //check if the student has a group, if not, so there is no instuctor, hence the current user is not allowed to edit marks
            if (!$student_quiz->course_user->group_id) {
                return ["error" => "You are Not allowd to perform this action."];
            }
            //check if this group is of the student
            if ($student_quiz->course_user->group_id != $group->id) {
                abort(404);
            }

            //check if the current user is the group's instructor
            if ($group->instructor_id != session()->get("user")) {
                return ["error" => "You are Not allowd to perform this action."];
            }
        }
        ############################### </Check_permissions> ############################

        ############################### <validation_of_the_form_fields> ############################
        $rules = $this->getRules('updateStudentQuizAddonMarks', ["quiz_max_addon_marks" => $student_quiz->quiz->addon_marks]);
        $messages = $this->getMessages('updateStudentQuizAddonMarks');
        $validator = Validator::make($request->all(), $rules, $messages);
        if ($validator->fails()) {
            return $validator->errors();
        }

        if ($student_quiz->passed == -1) {
            return ["error" => "The student hasn't finished this quiz yet."];
        }
        ##############################</validation_of_the_form_fields>############################

        //check if it's the first time to put the addon mark (for specifying the notification message)
        $first_time_mark_added = false;
        if ($student_quiz->addon_marks === null) {
            $first_time_mark_added = true;
        }

        if (($student_quiz->max_addon_marks - $request->addon_marks) < 0) {
            return ["error" => "Addon marks are greater than the max value."];
        }
        
        try {
            DB::transaction(function () use($student_quiz, $group, $first_time_mark_added, $request)
            {
                //update the student's quiz data
                $student_quiz->final_score = $request->addon_marks + $student_quiz->score;
                $student_quiz->addon_marks = $request->addon_marks;
                if ($student_quiz->final_score >= 50) {
                    $student_quiz->passed = 1;
                } else {
                    $student_quiz->passed = 0;
                }
                $student_quiz->updated_by = session()->get("user");
                $student_quiz->save();

                //update quiz's average score
                $quiz = Quiz::find($student_quiz->quiz_id);
                $quiz_reservations = StudentsQuiz::where("quiz_id", $student_quiz->quiz_id)
                ->where("passed", "!=", -1) //to get only reservations that students finished
                ->get();
                if (count($quiz_reservations) > 0) {
                    $total_reservation_count = count($quiz_reservations);
                    $total_reservations_marks = 0;
                    foreach ($quiz_reservations as $quiz_reservation) {
                        $total_reservations_marks += $quiz_reservation->final_score;
                    }
                    $quiz->average_score = $total_reservations_marks / $total_reservation_count;
                    
                }
                $quiz->save();

                
                //send a notification to the student with the change
                $notification = new Notification;
                $notification->sender_id        =   $group->instructor_id;
                $notification->receiver_id      =   $student_quiz->student_id;
                $notification_data["link"]      =   route("site.show.quiz", ["course" => $student_quiz->quiz->course_id, "quiz" => $student_quiz->quiz->id], false);
                if ($first_time_mark_added) {
                    $notification_data["msg"] = "Your final result of {$student_quiz->quiz->name} quiz is ready.";
                } else {
                    $notification_data["msg"] = "Your mark of {$student_quiz->quiz->name} quiz has been modified.";
                }
                $notification->data     = $notification_data;

                $notification->save();
            });
            return ["success" => "The marks have been saved successfully"];
        } catch (\Exception $ex) {
            return ["error" => "Something went wrong."];
        }
        
    }

    /**
     * Get the forms validation rules by method name.
     *
     * @param    $methodName
     * @return \Illuminate\Http\Response
     */
    protected function getRules($methodName, $info = null)
    {
        switch ($methodName) {
            case "updateStudentQuizAddonMarks":
                $quiz_max_addon_marks = $info['quiz_max_addon_marks'];
                $rules = [
                    'addon_marks'    =>  "required|numeric|min:0|max:$quiz_max_addon_marks",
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
            case "updateStudentQuizAddonMarks":
                return $messages = [];
                break;
        }
    }
}
