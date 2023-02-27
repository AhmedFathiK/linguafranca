<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Site\StudentsQuizzesController;
use App\Models\Course;
use App\Models\CoursesUser;
use App\Models\File;
use App\Models\FinancialTransaction;
use App\Models\GrammarRule;
use App\Models\Notification;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\QuizzesQuestions;
use App\Models\QuizzesSection;
use App\Models\Receipt;
use App\Models\StudentsQuiz;
use App\Models\StudentsQuizzesQuestion;
use App\Models\StudentsReport;
use App\Models\Tag;
use App\Models\Vocab;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use stdClass;

class QuizzesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //check permissions
        if(!hasAbility(['view_quizzes'])){
            abort(403);
        }
        //Get needed permissions checks
        $hasAbility     = hasAbility(['edit_quizzes', 'add_quizzes', 'delete_quizzes', 'extend_quizzes'], 'get_all');
        $index=1;
        //View all the quizzes if the user has the ability to view them
        if($hasAbility['edit_quizzes']){
            $quizzes =  Quiz::with('creator:id,first_name,surname')->with("course:id,name")->orderBy('id','ASC')->get();
        }else{
            $quizzes = Quiz::where('native', '1')->orWhere(function ($query){
                $query->where('native', '0')->where('creator_id', '=', session()->get('user'));
            })
            ->with('creator:id,first_name,surname')
            ->with("course")
            ->get();
        }
        return view('cp.quizzes.viewQuizzes', compact('quizzes','index', 'hasAbility'));
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function GetQuizzesAjax($course, $type = "all",$search = "undefined")
    {
        //check permissions
        if(!hasAbility(['view_quizzes', 'reserve_student_exam'], "has_any")){
            return ["error" => "You don't have sufficient permissions to perform this action."];
        }
        
        switch ($type) {
            case 'paid':
                switch ($search) {
                    case 'undefined':
                        $quizzes = Quiz::where("course_id", $course)->where("price", ">", 0)->where("native", 1)
                        ->get();
                    break;
                    
                    default:
                        $quizzes = Quiz::where("course_id", $course)
                        ->where("price", ">", 0)
                        ->where("native", 1)
                        ->where("name", "like", "%$search%")
                        ->get();
                    break;
                }
                
            break;
            case 'free':
                switch ($search) {
                    case 'undefined':
                        $quizzes = Quiz::where("course_id", $course)->where("price", 0)->where("native", 1)
                        ->get();
                    break;
                    
                    default:
                        $quizzes = Quiz::where("course_id", $course)
                        ->where("price", 0)
                        ->where("native", 1)
                        ->where("name", "like", "%$search%")
                        ->get();
                    break;
                }
            break;
            
            default:
            switch ($search) {
                case 'undefined':
                    $quizzes = Quiz::where("course_id", $course)->where("native", 1)
                    ->get();
                break;
                
                default:
                    $quizzes = Quiz::where("course_id", $course)
                    ->where("native", 1)
                    ->where("name", "like", "%$search%")
                    ->get();
                break;
            }
            break;
        }
        
        foreach ($quizzes as $quiz) {
            $quiz->text = $quiz->name;
        }
        return $quizzes;
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //check permissions
        $hasAbility = hasAbility(['add_quizzes', 'extend_quizzes'], 'get_all');

        if(!$hasAbility['add_quizzes'] and !$hasAbility['extend_quizzes']){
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
        return view('cp.quizzes.createQuiz', compact('quizzes', 'hasAbility'));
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
        $hasAbility = hasAbility(['add_quizzes', 'extend_quizzes'], 'get_all');

        if(!$hasAbility['add_quizzes'] and !$hasAbility['add_quizzes']){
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
        try{
            ######################### <uploading&inserting_the_quiz_data> #####################
            //Get the model classes
            $quiz = new Quiz;
            if($request->file()) {
                $file = new File;
                $fileName = time() . "_" . $request->file('image')->getClientOriginalName();
                $filePath = $request->file('image')->storeAs('quizzes/'.date("Y-M-d"),$fileName,'public_uploads');
                $file->name             = $fileName;
                $file->file_path        = '/public/uploads/quizzes/'.date("Y-M-d")."/$fileName";
                $file->type             = 'image';
                $file->user_id          = $request->session()->get('user');
                $file->save(); 
                $quiz->image          = '/public/uploads/quizzes/'.date("Y-M-d")."/$fileName";
            } 
            ######################### </uploading&inserting_the_quiz_data> #####################

            ############################## <inserting_the_quiz_data> ################################
            if($request->unlocked_by){
                //check each chosen quiz and return error message if 
                //the user changed the id of a quiz to another one 
                //that belongs to neither the site nor him
                if(!chosenQuizzesValidity($request->unlocked_by)){
                    return ['error' => "You can't unlock a lesson by a quiz that belongs to neither the site nor to you"];
                }
                $quiz->unlocked_by  = $request->unlocked_by;
            }else{
                
                $quiz->unlocked_by = [];
            }
            $quiz->name = $request->name;
            $quiz->description = $request->description;
            $quiz->course_id = $request->course;

            $quiz->show_comments = $request->show_comments;
            $quiz->paginate_questions = $request->paginate_questions;
            $quiz->show_statistics = $request->show_statistics;
            $quiz->show_answers = $request->show_answers;
            $quiz->should_answer_all_right = $request->should_answer_all_right;
            $quiz->allow_retake = $request->allow_retake;
            $quiz->shuffle_questions = $request->shuffle_questions;
            $quiz->shuffle_answers = $request->shuffle_answers;
            if ($hasAbility['add_quizzes']){
                $quiz->native = $request->native_site_quiz;
            }
            $quiz->limited_time = round($request->limited_time,0 , PHP_ROUND_HALF_DOWN) * 60;
            $quiz->price = $request->price;
            $quiz->addon_marks = $request->addon_marks;
            $quiz->creator_id = session()->get('user');
            
            $quiz->save();
            ############################## </inserting_the_quiz_data> ################################
        }catch(\Exception $ex){
            //throw $th;
            //return ['error'=> $ex->getMessage()];
            return ['error'=> 'Something went wrong.'];
        }
        return ['success'=> 'The quiz was created successfully.'];
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Quiz  $quiz
     * @return \Illuminate\Http\Response
     */
    public function show(Quiz $quiz)
    {
        //////////////////////// <check_permissions>///////////////////
        $hasAbility = hasAbility(["edit_quizzes", "extend_quizzes"], "get_all");
        $allowed = true;
        if(!$hasAbility['edit_quizzes']){
            if(!$hasAbility['extend_quizzes']){
                $allowed = false;
            }else{
                if($quiz->creator_id != session()->get('user') or $quiz->native == "1"){
                    $allowed = false;
                }
            }
        }

        if(!$allowed){
            abort(403);
        }
        ///////////////////////// </check_permissions> ////////////////
        $questions= Question::select('questions.*', 'quizzes_questions.question_id')
        ->leftJoin('quizzes_questions' ,function($join) use ($quiz){
            $join->on('questions.id', '=', 'quizzes_questions.question_id')
            ->where('quizzes_questions.quiz_id', '=', $quiz->id);
        })
        ->orderBy('quizzes_questions.id', 'DESC')
        ->get();
        return view('cp.quizzes.showQuiz', compact('questions', 'hasAbility', 'quiz'));
    }

    /**
     * Show questions sorted byquestions added to a certain quiz.
     *
     * @param  \App\Models\Quiz  $quiz
     * @return \Illuminate\Http\Response
     */
    public function showQuestionsSortedByQuestionsAddedToQuiz(Request $request, Quiz $quiz, $section = null)
    {
        
        #################### <check_permissions> ##################
            $hasAbility = hasAbility(["edit_quizzes", "extend_quizzes"], "get_all");
            $allowed = true;
            if(!$hasAbility['edit_quizzes']){
                if(!$hasAbility['extend_quizzes']){
                    $allowed = false;
                }else{
                    if($quiz->creator_id != session()->get('user') or $quiz->native == "1"){
                        $allowed = false;
                    }
                }
            }

            if(!$allowed){
                abort(403);
            }
        #################### </check_permissions> #################

        ####################### Validation ############################
        //check if the user manipulated datatable page length input to get results more than 100 per page
        $length = $request->length;
        if ($length > 100) {
            $length = 100;
        }elseif ($length == -1) {
            $length = PHP_INT_MAX;
        }
        ###################### End Validation #########################

        #################  <questions_with_filter> #####################
        $global_search_value = $request->search["value"];
        
        $query = Question::query();
        $query->select('questions.*', 'quizzes_questions.question_id', 'quizzes_questions.section_id', 'quizzes_questions.id as quiz_question_id')
        ->leftJoin('quizzes_questions' ,function($join) use ($quiz){
            $join->on('questions.id', 'quizzes_questions.question_id')
            ->where('quizzes_questions.quiz_id', $quiz->id);
        });

        //filter per section to show a specific sections's questions along with the questions not added to the quiz
        if($section and $section != "no-section"){
            $section = QuizzesSection::findOrFail($section);
            $query->where(function ($q) use ($section){
                $q->where("quizzes_questions.section_id", $section->id)->orWhere("quizzes_questions.section_id", null);
            });
        }elseif($section == "no-section"){
            $query->where(function ($q){
                $q->where("quizzes_questions.section_id", null);
            });
        }

        //Search
        $searched_tags = Tag::where("name", "like", "%$global_search_value%")->get()->pluck("id");
        $searched_words = Vocab::where("word", "like", "%$global_search_value%")->get()->pluck("id");
        $searched_grammar_rules = GrammarRule::where("name", "like", "%$global_search_value%")->get()->pluck("id");
        $filtered_questions = $query->where(function ($query) use ($global_search_value, $searched_tags, $searched_words, $searched_grammar_rules) {
            
            $query->Where(DB::raw('COALESCE(questions.title, "")'), "like", "%$global_search_value%")
                ->orWhere(DB::raw('COALESCE(regexp_replace(questions.question, "<[^>]*>", ""), "")'), "like", "%$global_search_value%")
                ->orWhere(DB::raw('COALESCE(questions.type, "")'), "like", "%$global_search_value%");
                
                //search tags
                foreach ($searched_tags as $tag_id) {
                    $query->orWhere("tags", "like", '%"' . $tag_id . '"%');
                }

                //search vocab
                foreach ($searched_words as $word_id) {
                    $query->orWhere("vocab", "like", '%"' . $word_id . '"%');
                }
                
                //search grammar
                foreach ($searched_grammar_rules as $rule_id) {
                    $query->orWhere("grammar_rules", "like", '%"' . $rule_id . '"%');
                }
        })
        ->skip($request->start)
        ->take($length)
        ->with("creator:id,first_name,surname")
        ->with("updated_user:id,first_name,surname")
        ->orderByRaw("ISNULL(quiz_question_id), quiz_question_id ASC") //get nulls last so that the quiz's questions appear first
        ->get();

        #################  </questions_with_filter> #################
        
        ################# <pagination_info> ##########################
        $total_questions_count = Question::select('questions.id', 'quizzes_questions.question_id', 'quizzes_questions.section_id', 'quizzes_questions.id as quiz_question_id')
        ->leftJoin('quizzes_questions' ,function($join) use ($quiz){
            $join->on('questions.id', 'quizzes_questions.question_id')
            ->where('quizzes_questions.quiz_id', $quiz->id);
        });

        $filtered_questions_count = Question::query()->select('questions.*', 'quizzes_questions.question_id', 'quizzes_questions.section_id', 'quizzes_questions.id as quiz_question_id')
        ->leftJoin('quizzes_questions' ,function($join) use ($quiz){
            $join->on('questions.id', 'quizzes_questions.question_id')
            ->where('quizzes_questions.quiz_id', $quiz->id);
        });

        //filter per section to show a specific sections's questions along with the questions not added to the quiz
        if($section and $section != "no-section"){
            $filtered_questions_count->where(function ($q) use ($section){
                $q->where("quizzes_questions.section_id", $section->id)->orWhere("quizzes_questions.section_id", null);
            });
            $total_questions_count->where(function ($q) use ($section){
                $q->where("quizzes_questions.section_id", $section->id)->orWhere("quizzes_questions.section_id", null);
            });
        }elseif($section == "no-section"){
            $filtered_questions_count->where(function ($q){
                $q->where("quizzes_questions.section_id", null);
            });
            $total_questions_count->where(function ($q) use ($section){
                $q->where("quizzes_questions.section_id", null);
            });
        }

        $total_questions_count = $total_questions_count->count();
        $filtered_questions_count = $filtered_questions_count->where(function ($query) use ($global_search_value, $searched_tags, $searched_words, $searched_grammar_rules) {
            $query->Where(DB::raw('COALESCE(questions.title, "")'), "like", "%$global_search_value%")
                ->orWhere(DB::raw('COALESCE(regexp_replace(questions.question, "<[^>]*>", ""), "")'), "like", "%$global_search_value%")
                ->orWhere(DB::raw('COALESCE(questions.type, "")'), "like", "%$global_search_value%");
                
                //search tags
                foreach ($searched_tags as $tag_id) {
                    $query->orWhere("tags", "like", '%"' . $tag_id . '"%');
                }

                //search vocab
                foreach ($searched_words as $word_id) {
                    $query->orWhere("vocab", "like", '%"' . $word_id . '"%');
                }
                
                //search grammar
                foreach ($searched_grammar_rules as $rule_id) {
                    $query->orWhere("grammar_rules", "like", '%"' . $rule_id . '"%');
                }
        })
        ->count();
        ################# </pagination_info> ########################

        $response_for_datatables = new stdClass;
        $response_for_datatables->draw = $request->draw;
        $response_for_datatables->recordsTotal = $total_questions_count;
        if($filtered_questions_count == $total_questions_count){
            $response_for_datatables->recordsFiltered = $total_questions_count;
        }elseif ($filtered_questions_count < $total_questions_count) {
            $response_for_datatables->recordsFiltered = $filtered_questions_count;
        }else{
            $response_for_datatables->recordsFiltered = $total_questions_count;
        }
        $response_for_datatables->data = $filtered_questions;
        return $response_for_datatables;
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Quiz  $quiz
     * @return \Illuminate\Http\Response
     */
    public function edit(Quiz $quiz)
    {
        $hasAbility = hasAbility(["edit_quizzes", "extend_quizzes"], "get_all");
        //check permissions
        if(!$hasAbility['edit_quizzes']){
            if(!$hasAbility['extend_quizzes']){
                abort(403);
            }else{
                if($quiz->creator_id != session()->get('user') or $quiz->native == "1"){
                    abort(403);
                }
            }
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
        foreach($quizzes as $unlocker_quiz){
        $unlocker_quiz['name'] = $unlocker_quiz['first_name'] ." " . $unlocker_quiz['surname'] . ": " . $unlocker_quiz['name'];
        }

        //load quiz course
        $quiz->load("course");
        
        return view('cp.quizzes.editQuiz', compact('quiz', 'quizzes', 'hasAbility'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Quiz  $quiz
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Quiz $quiz)
    {
        $hasAbility = hasAbility(["edit_quizzes", "extend_quizzes"], "get_all");
        //check permissions
        if(!$hasAbility['edit_quizzes']){
            if(!$hasAbility['extend_quizzes']){
                return ["error" => "You don't have sufficient permissions to perform this action."];
            }else{
                if($quiz->creator_id != session()->get('user') or $quiz->native == "1"){
                    return ["error" => "You don't have sufficient permissions to perform this action."];
                }
            }
        }
        ############################### <validation of the form fields> ############################
        $validation_info = [];
        if($hasAbility['edit_quizzes']){//check if the user has enough permissions to change native quiz state
            $validation_info["required_native_field"] = true;
        }
        $rules = $this->getRules('storeAndUpdate', $validation_info);
        $messages = $this->getMessages('storeAndUpdate');
        $validator = Validator::make($request->all(), $rules,$messages);
        if($validator->fails()){
            return $validator->errors();
        }
        ##############################</validation of the form fields>############################
        try{
            ######################### <uploading&inserting_the_quiz_data> #####################
            //Get the model classes
            if($request->file()) {
                $file = new File;
                $fileName = time() . "_" . $request->file('image')->getClientOriginalName();
                $filePath = $request->file('image')->storeAs('quizzes/'.date("Y-M-d"),$fileName,'public_uploads');
                $file->name             = $fileName;
                $file->file_path        = '/public/uploads/quizzes/'.date("Y-M-d")."/$fileName";
                $file->type             = 'image';
                $file->user_id          = $request->session()->get('user');
                $file->save(); 
                $quiz->image          = '/public/uploads/quizzes/'.date("Y-M-d")."/$fileName";
            } 
            ######################### </uploading&inserting_the_quiz_data> #####################

            ############################## <inserting_the_quiz_data> ################################
            if($request->unlocked_by){
                //check each chosen quiz and return error message if 
                //the user changed the id of a quiz to another one 
                //that belongs to neither the site nor him
                if(!chosenQuizzesValidity($request->unlocked_by)){
                    return ['error' => "You can't unlock a lesson by a quiz that belongs to neither the site nor to you"];
                }
                $quiz->unlocked_by  = $request->unlocked_by;
            }else{
                $quiz->unlocked_by = [];
            }
            $quiz->name = $request->name;
            $quiz->description = $request->description;
            $quiz->course_id = $request->course;
            $quiz->show_comments = $request->show_comments;
            $quiz->paginate_questions = $request->paginate_questions;
            $quiz->show_statistics = $request->show_statistics;
            $quiz->show_answers = $request->show_answers;
            $quiz->should_answer_all_right = $request->should_answer_all_right;
            $quiz->allow_retake = $request->allow_retake;
            $quiz->shuffle_questions = $request->shuffle_questions;
            $quiz->shuffle_answers = $request->shuffle_answers;
            if (hasAbility('edit_quizzes')){
                //if the quiz changed into native, all its questions shoud be turned into native
                if($quiz->native != $request->native_site_quiz and $request->native_site_quiz == 1){
                    $quiz_questions_ids = $quiz->questions->pluck("question_id");
                    Question::whereIn("id", $quiz_questions_ids)->update(['native' => 1]);
                };
                $quiz->native = $request->native_site_quiz;
            }
            $quiz->limited_time = round($request->limited_time,0 , PHP_ROUND_HALF_DOWN) * 60;
            $quiz->price = $request->price;
            $quiz->addon_marks = $request->addon_marks;
            $quiz->save();
            ############################## </inserting_the_quiz_data> ################################
        }catch(\Exception $th){
            //throw $ex;
            //return ['error'=> $ex->getMessage()];
            return ['error'=> 'Something went wrong.'];
        }
        return ['success'=> 'The quiz was updated successfully.'];
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Quiz  $quiz
     * @return \Illuminate\Http\Response
     */
    public function destroy(Quiz $quiz)
    {
        //check permissions
        if(!hasAbility(['delete_quizzes']) ){
            if(!hasAbility(['extend_quizzes'])){
                abort(403);
            }else{
                if($quiz->creator_id != session()->get('user')){
                    abort(403);
                }
            }
        }
    }

    /**
     * Add a question to a quiz.
     *
     * @param  \App\Models\Quiz  $quiz
     * @return \Illuminate\Http\Response
     */
    public function addOrRemoveQestionsToQuiz(Quiz $quiz, Question $question, QuizzesSection $section = null)
    {
        //check if the user isn't allowed to edit quizzes
        //check permissions
        $hasAbility = hasAbility(['edit_quizzes', 'extend_quizzes'], 'get_all');
        if(!$hasAbility['edit_quizzes']){
            //then check if the user at least is allowed to extend quizzes so that he can edit his own quizzes
            if(!$hasAbility['extend_quizzes']){
                abort(403);
            }

            //if the user is allowed to edit his quizzes, check if the quiz is his
            if($quiz->creator_id != session()->get('user')) {
                return ['error'=> 'You don\'t have enough permissions to edit other\'s quizzes.'];
            }

            //if the quiz is the user's, check if the question is his or a native site question
            if($question->creator_id != session()->get('user') and $question->native != "1") {
                return ['error' => 'This question is neither native nor yours.'];
            }
        }
        if($quiz->native == 1 and $question->native != 1){
            return ["error" => 'You can\'t add a non-native question to a native quiz'];
        }

        if($section and $section->quiz_id != $quiz->id){
            return ["error" => 'Section not found.'];
        }
        ######################## <insert_question_into_quiz> ########################
        try {
            $sameQuestionCount  =   QuizzesQuestions::where('question_id', $question->id)
                                                    ->where('quiz_id', $quiz->id)
                                                    ->count();
            if($sameQuestionCount > 0){
                QuizzesQuestions::where('question_id', $question->id)
                                ->where('quiz_id', $quiz->id)
                                ->delete();
                return ['removed'=>'Removed successfully'];
            }else{
                $quiz_question = new QuizzesQuestions;
                $quiz_question->quiz_id = $quiz->id;
                $quiz_question->question_id = $question->id;
                if($section){
                    $quiz_question->section_id = $section->id;
                }
                $quiz_question->save();
                return ['added'=> 'Added successfully'];
            }
            
        } catch (\Exception $ex) {
            //return $ex->getMessage;
            return ['error'=> 'Something went wrong'];
        }
        ####################### </insert_question_into_quiz> #######################
    }

    /**
     * Add a question to a quiz.
     *
     * @param  \App\Models\Quiz  $quiz
     * @return \Illuminate\Http\Response
     */
    public function reserveQuiz(Request $request, Quiz $quiz)
    {
        //check permissions
        if(!hasAbility('reserve_student_exam')){
            abort(403);
        }
        if($quiz->price <= 0){
            return ["error" => 'This quiz is free and is reserved automatically on enrollment.'];
        }
        if($request->paid_money > $quiz->price){
            return ["error" => "Paid money can't be greater than the price."];
        }
        
        $student_course = CoursesUser::findOrFail($request->course);
        
        //check if the student has an already reserved exam of the same quiz and hasn't been finished yet
        $student_current_exam = StudentsQuiz::where("student_id", $student_course->user_id)
            ->where("passed", -1)
            ->where("quiz_id", $quiz->id)
            ->count();
        if($student_current_exam> 0){
            return ["error" => "The student has an active version of the quiz that should be taken/finished first."];
        }
        ######################## <insert_question_into_quiz> ########################
            $receipt = new Receipt;
            //add the receipt
            $receipt->student_id = $student_course->user_id;
            $receipt->title = "{$quiz->name} Reservation";
            $receipt->course_id = $student_course->course_id;
            $receipt->cost = $quiz->price;
            $receipt->paid = $request->paid_money;
            $receipt->voucher_code = "";
            $receipt->voucher = 0;
            $receipt->remaining = $quiz->price - $request->paid_money;
            $receipt->creator_id = session()->get("user");
            $receipt->updated_by = session()->get("user");
            $receipt->branch_id     = session()->get('used_branch');
            

            $transaction = new FinancialTransaction;
            $transaction->amount = $request->paid_money;
            $transaction->description = "{$quiz->name} Reservation";
            $transaction->in_out = "Opt-in";
            $transaction->type = "student_process";
            $transaction->confirmed     = 1;
            $transaction->creator_id    = session()->get("user");
            $transaction->updated_by    = session()->get("user");
            $transaction->branch_id     = session()->get('used_branch');
            
            $student_quiz = new StudentsQuiz;
            $student_quiz->student_id = $student_course->user_id;
            $student_quiz->course_user_id = $student_course->id;
            $student_quiz->quiz_id = $quiz->id;
            $student_quiz->score = 0;
            $student_quiz->addon_marks = null;
            $student_quiz->max_addon_marks = $quiz->addon_marks;
            $student_quiz->passed = -1;
            if($receipt->remaining > 0){
                $student_quiz->paid = 0;
            }else{
                $student_quiz->paid = 1;
            }
            $student_quiz->passed = -1;
            $student_quiz->creator_id = session()->get("user");
            $student_quiz->updated_by = session()->get("user");
            
            //add a note of the enrolment into the student's report
            $student_report_note = new StudentsReport;
            $student_report_note->student_id = $student_course->user_id;
            $student_report_note->course_id  = $student_course->course_id;
            $student_report_note->level_id   = $student_course->level_id;
            $student_report_note->notes      = 'Reserved "'. $quiz->name;
            $student_report_note->creator_id = session()->get("user");
            $student_report_note->updated_by = session()->get("user");
            
            try {
                DB::transaction(function() use($receipt, $transaction, $student_quiz, $student_report_note){
                    $receipt->save();
                    $transaction->receipt_id = $receipt->id;
                    $transaction->save();
                    $student_quiz->save();
                    $student_report_note->save();
                });
            } catch (\Exception $ex) {
                return ['error'=> $ex->getMessage()];
                return ['error'=> 'Something went wrong'];
            }
            
            return [
                "success" => "Quiz has been reserved successfully",
                "receipt_link" => route("print.receipt", ["receipt"=> $receipt->id])
                ];
        ####################### </insert_question_into_quiz> #######################
    }

        /**
     * Update student's Quiz Addon Marks
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\StudentQuiz  $quiz
     * @return \Illuminate\Http\Response
     */
    public function updateStudentQuizAddonMarks(Request $request, StudentsQuiz $student_quiz)
    {
        ############################### <Check_permissions> ############################
        //check if the current user is either the group's instructor or any other user with a permission to edit marks 
        if (!hasAbility("edit_students_marks")) {
            //check if the student has a group, if not, so there is no instuctor, hence the current user is not allowed to edit marks
            if (!$student_quiz->course_user->group_id) {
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

        if (!$student_quiz->finished_at) {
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
            DB::transaction(function () use($student_quiz, $first_time_mark_added, $request)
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
                $notification->sender_id        =   session()->get("user");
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
     * Update student's Quiz state (passed / failed)
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\StudentQuiz  $quiz
     * @param  string  $state
     * @return \Illuminate\Http\Response
     */    
    public function updateStudentQuizState(Request $request, StudentsQuiz $student_quiz, string $state)
    {
        ############################### <Check_permissions> ############################
        //check if the current user is either the group's instructor or any other user with a permission to edit marks 
        if (!hasAbility("edit_students_marks")) {
            //check if the student has a group, if not, so there is no instuctor, hence the current user is not allowed to edit marks
            if (!$student_quiz->course_user->group_id) {
                return ["error" => "You are Not allowd to perform this action."];
            }
        }
        ############################### </Check_permissions> ############################

        switch ($state) {
            case 'reset':
                try {
                    $student_quiz->passed = -1;
                    $student_quiz->started_at = null;
                    $student_quiz->finished_at = null;
                    $student_quiz->score = 0;
                    $student_quiz->addon_marks = null;
                    $student_quiz->final_score = 0;
                    DB::transaction(function() use($student_quiz){
                        StudentsQuizzesQuestion::where("student_quiz_reservation_id", $student_quiz->id)->delete();
                        $student_quiz->save();
                    });
                    
                    return ["success" => "The process was done successfully."];
                } catch (\Exception $th) {
                    return ["error" => "Something went wrong"];
                }
            break;
            case 'finish':
                //calculate results
                $student_quiz_controller = new StudentsQuizzesController;
                $request->merge(["student_quiz"=> $student_quiz->id]);
                try {
                    $student_quiz_controller->showResults($request, $student_quiz->course, $student_quiz->quiz);
                    if(!$student_quiz->started_at){
                        $student_quiz->started_at = now();
                    }
                    $student_quiz->finished_at = now();
                    $student_quiz->save();
                    return ["success" => "The process was done successfully."];
                } catch (\Exception $ex) {
                    return ['error'=> $ex->getMessage()];
                    return ["error" => "Something went wrong."];
                }
                
            break;
            default:
                return ["error" => "State Missing"];
            break;
        }
    }

    public function getQuizSectionsAjax(Request $request, Quiz $quiz, $search = "")
    {
        $hasAbility = hasAbility("view_quizzes");
        $allowed = true;
        if(!$hasAbility) {
            $allowed = false;
        }

        if(!$allowed){
            return ["error" => "You don't have sufficient permissions to perform this action."];
        }

        $sections = QuizzesSection::where("quiz_id", $quiz->id)->where("name", "like", "%$search%")->get();
        foreach ($sections as  $section) {
            $section->text = $section->name;
        }
        return $sections;
    }

    public function storeQuizSection(Request $request, Quiz $quiz)
    {
        $hasAbility = hasAbility(["edit_quizzes", "extend_quizzes"], "get_all");
        $allowed = true;
        if(!$hasAbility['edit_quizzes']){
            if(!$hasAbility['extend_quizzes']){
                $allowed = false;
            }else{
                if($quiz->creator_id != session()->get('user') or $quiz->native == "1"){
                    $allowed = false;
                }
            }
        }

        if(!$allowed){
            return ["error" => "You don't have sufficient permissions to perform this action."];
        }

        ############################### <validation_of_the_form_fields> ############################
        $rules = $this->getRules('storeAndUpdateSection');
        $messages = $this->getMessages('storeAndUpdateSection');
        $validator = Validator::make($request->all(), $rules,$messages);
        if($validator->fails()){
            return $validator->errors();
        }
        ##############################</validation_of_the_form_fields>############################
        
        $section = new QuizzesSection;
        $section->name = $request->section_name;
        $section->description = $request->section_description;
        $section->quiz_id = $quiz->id;
        
        try {
            $section->save();
            return ["success" => "Section Created Successfully."];
        } catch (\Exception $ex) {
            //throw $ex;
            return ["error" => "Something went wrong."];
        }
    }

    public function getQuizQuestionsAjax(Request $request, Quiz $quiz)
    {
        $hasAbility = hasAbility(["edit_quizzes", "extend_quizzes"], "get_all");
        $allowed = true;
        if(!$hasAbility['edit_quizzes']){
            if(!$hasAbility['extend_quizzes']){
                $allowed = false;
            }else{
                if($quiz->creator_id != session()->get('user') or $quiz->native == "1"){
                    $allowed = false;
                }
            }
        }

        if(!$allowed){
            return ["error" => "You don't have sufficient permissions to perform this action."];
        }

        return QuizzesQuestions::where("quiz_id", $quiz->id)->with("question")->with("section")->get();
    }

   

    public function bulkQuestionsSectionChange(Request $request, Quiz $quiz)
    {
        $hasAbility = hasAbility(["edit_quizzes", "extend_quizzes"], "get_all");
        $allowed = true;
        if(!$hasAbility['edit_quizzes']){
            if(!$hasAbility['extend_quizzes']){
                $allowed = false;
            }else{
                if($quiz->creator_id != session()->get('user') or $quiz->native == "1"){
                    $allowed = false;
                }
            }
        }

        if(!$allowed){
            return ["error" => "You don't have sufficient permissions to perform this action."];
        }

        ############################### <validation_of_the_form_fields> ############################
            $rules = $this->getRules('bulkQuestionsSectionChange', ["quiz_id" => $quiz->id]);
            $messages = $this->getMessages('bulkQuestionsSectionChange');
            $validator = Validator::make($request->all(), $rules,$messages);
            if($validator->fails()){
                return $validator->errors();
            }
        ##############################</validation_of_the_form_fields>############################
            try {
                QuizzesQuestions::whereIn("id", $request->questions_ids)->update(["section_id" => $request->section_id]);
                return ["success"=> "Moved Successfully."];
            } catch (\Throwable $th) {
                return ["error" => "Something went wrong."];
            }
    }

    public function deleteQuizSection(Request $request, Quiz $quiz)
    {
        $hasAbility = hasAbility(["edit_quizzes", "extend_quizzes"], "get_all");
        $allowed = true;
        if(!$hasAbility['edit_quizzes']){
            if(!$hasAbility['extend_quizzes']){
                $allowed = false;
            }else{
                if($quiz->creator_id != session()->get('user') or $quiz->native == "1"){
                    $allowed = false;
                }
            }
        }

        if(!$allowed){
            return ["error" => "You don't have sufficient permissions to perform this action."];
        }

        ############################### <validation_of_the_form_fields> ############################
            $rules = $this->getRules('deleteQuizSection', ["quiz_id" => $quiz->id]);
            $messages = $this->getMessages('deleteQuizSection');
            $validator = Validator::make($request->all(), $rules,$messages);
            if($validator->fails()){
                return $validator->errors();
            }
        ##############################</validation_of_the_form_fields>############################
            try {
                DB::transaction( function () use($request)
                {
                    QuizzesQuestions::where("section_id", $request->section_id)->update(["section_id" => null]);
                    QuizzesSection::find($request->section_id)->delete();
                });
                
                return ["success"=> "Deleted Successfully."];
            } catch (\Throwable $th) {
                return ["error" => "Something went wrong."];
            }
    }
    /**
     * 
     * Get the forms validation rules by method name.
     *
     * @param    $methodName
     * @return \Illuminate\Http\Response
     */
    protected function getRules($methodName, $info = []){
        switch($methodName){
            case "storeAndUpdate":
                $yesOrNo = array('0', '1');
                $rules = [
                    'name'                      =>  'required|min:5|max:255',
                    'description'               =>  'required|min:10|max:255',
                    'image'                     =>  'mimes:jpg,bmp,png|max:200',
                    'unlocked_by'               =>  'array',
                    'limited_time'              =>  'numeric|between:0,43200',
                    'price'                     =>  'numeric|min:0',
                    'addon_marks'               =>  'numeric|min:0|max:100',
                    'course'                    =>  'required|exists:courses,id',
                    'show_comments'             =>  'required|in:' . implode(',', $yesOrNo),
                    'paginate_questions'        =>  'required|in:' . implode(',', $yesOrNo),
                    'allow_retake'              =>  'required|in:' . implode(',', $yesOrNo),
                    'shuffle_questions'         =>  'required|in:' . implode(',', $yesOrNo),
                    'shuffle_answers'           =>  'required|in:' . implode(',', $yesOrNo),
                    'show_statistics'           =>  'required|in:' . implode(',', $yesOrNo),
                    'show_answers'              =>  'required|in:' . implode(',', $yesOrNo),
                    'should_answer_all_right'   =>  'required|in:' . implode(',', $yesOrNo),
                ];
                if(array_key_exists("required_native_field", $info)){
                    $rules["native_site_quiz"]  = 'required|in:' . implode(',', $yesOrNo);
                }
                return $rules;
            break;
            case "updateStudentQuizAddonMarks":
                $quiz_max_addon_marks = $info['quiz_max_addon_marks'];
                $rules = [
                    'addon_marks'    =>  "required|numeric|min:0|max:$quiz_max_addon_marks",
                ];
                return $rules;
            break;
            case "storeAndUpdateSection":
                $rules = [
                    'section_name'    =>  "required|max:255",
                ];
                return $rules;
            break;
            case "bulkQuestionsSectionChange":
                $rules = [
                    'questions_ids' => [ 
                        'array',
                        Rule::exists('quizzes_questions', 'id')->where("quiz_id", $info["quiz_id"])
                    ],
                    'section_id' => [ 
                        'nullable',
                        'numeric',
                        Rule::exists('quizzes_sections', 'id')->where("quiz_id", $info["quiz_id"])
                    ]
                ];
                return $rules;
            break;
            case "deleteQuizSection":
                $rules = [
                    'section_id' => [ 
                        'required',
                        'numeric',
                        Rule::exists('quizzes_sections', 'id')->where("quiz_id", $info["quiz_id"])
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
            case "storeAndUpdate":
                
                return $messages = [
                    'name.required'             => 'Please enter the name of the quiz.',
                    'name.min'                  => 'The name should be at least 5 characters long.',
                    'name.max'                  => 'The name should be maximum 255 characters long.',
                    'description.required'      => 'Please enter the description of the quiz.',
                    'description.min'           => 'The description should be at least 10 characters.',
                    'description.max'           => 'The description should be maximum 255 characters.',
                    'image.mimes'               => 'The image format is not supported.',
                    'image.max'                 => "Only one image allowed and of maximum 200KB size.",
                    'unlocked_by.array'         => "Please define the state of the lesson.",
                    'limited_time.numeric'      => "Limited time should be numeric.",
                    'limited_time.between'      => "Limited time should be between 0 and 240 minutes.",
                ];
            break;
            case "updateStudentQuizAddonMarks":
                return $messages = [];
            break;
            case "storeAndUpdateSection":
                return $messages = [
                    
                ];
            break;
            case "bulkQuestionsSectionChange":
                return $messages = [
                    'questions_ids.exists'      => "The selected questions are invalid.",
                    'section_id.exists'         => "The selected section is invalid."
                ];
            break;
            case "deleteQuizSection":
                return $messages = [
                    'section_id.exists'         => "The selected section is invalid."
                ];
            break;
        }
    }
}
