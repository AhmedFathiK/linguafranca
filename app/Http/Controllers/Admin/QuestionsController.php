<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Question;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class QuestionsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $questions= Question::where('creator_id', '=', session()->get('user'))->get();
        $hasAbility['add_questions'] = hasAbility('add_questions');
        $hasAbility['edit_questions'] = hasAbility('edit_questions');
        $hasAbility['delete_questions'] = hasAbility('delete_questions');
        $index = 1;
        foreach($questions as $question){
            $question->tags = explode(',', $question->tags);
        }
        return view('cp.questions.viewQuestions', compact('questions', 'hasAbility', 'index'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //check permissions
        if(!hasAbility(['add_questions'])){
            abort(403);
        }
        return view('cp.questions.createQuestion');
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
        if(!hasAbility(['add_questions'])){
            abort(403);
        }
        ############################### <validation-of-the-form-fields> ############################
        $rules = $this->getRules('storeAndUpdate');
        $messages = $this->getMessages('storeAndUpdate');
        $validator = Validator::make($request->all(), $rules,$messages);
        if($validator->fails()){
            return $validator->errors();
        }
        ##############################</validation-of-the-form-fields>############################

        ##############################<insertion-of-the-form-fields>############################
        try{
            $answers = "";
            switch($request->question_type){
                case "multiple_choice_question":
                    $answers = $this->getMCQsAnswersArray($request, "mcq");
                break;
                case "multiple_answer_question":
                    $answers = $this->getMCQsAnswersArray($request, "maq");
                break;
                case "true_false_question":
                    $answers = $this->getMCQsAnswersArray($request, "tfq");
                break;
            }
            
            $question = new Question;
            $question->question = $request->question_text;
            if($request->tags){
                $question->tags = $request->tags;
            } 
            if(isset($request->vocab)){
                $question->vocab = json_encode($request->vocab);
            } 
            $question->title = $request->title;
            $question->type = $request->question_type;        
            if($request->right_answer_comment){
                $question->comment_right = $request->right_answer_comment;
            }
            if($request->wrong_answer_comment){
                $question->comment_wrong = $request->wrong_answer_comment;
            } 
            $question->answers = $answers;
            $question->creator_id = session()->get('user');
            $question->save();
            return ["success"=> "The question was added successfully."];
        }catch(\Exception $ex){
            //return $ex->getMessage();
            return ["error" => "Something wrong happened."];
        }
        ##############################</insertion-of-the-form-fields>############################

    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Question  $question
     * @return \Illuminate\Http\Response
     */
    public function show(Question $question)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Question  $question
     * @return \Illuminate\Http\Response
     */
    public function edit(Question $question)
    {
        //check permissions
        if(!hasAbility(['edit_questions'])){
            abort(403);
        }
        
        return view('cp.questions.editQuestion', compact('question'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Question  $question
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Question $question)
    {

        //check permissions
        if(!hasAbility(['edit_questions'])){
            abort(403);
        }
        ############################### <validation-of-the-form-fields> ############################
        $rules = $this->getRules('storeAndUpdate');
        $messages = $this->getMessages('storeAndUpdate');
        $validator = Validator::make($request->all(), $rules,$messages);
        if($validator->fails()){
            return $validator->errors();
        }
        ##############################</validation-of-the-form-fields>############################

        ##############################<updating-of-the-form-fields>############################
        try{
            $answers = "";
            switch($request->question_type){
                case "multiple_choice_question":
                    $answers = $this->getMCQsAnswersArray($request, "mcq");
                break;
                case "multiple_answer_question":
                    $answers = $this->getMCQsAnswersArray($request, "maq");
                break;
                case "true_false_question":
                    $answers = $this->getMCQsAnswersArray($request, "tfq");
                break;
            }
            
            $question->question = $request->question_text;
            if($request->tags){
                $question->tags = $request->tags;
            }else{
                $question->tags = "[]";
            }
            if(isset($request->vocab)){
                $question->vocab = json_encode($request->vocab);
            }else{
                $question->vocab = "[]";
            }
            $question->title = $request->title;
            $question->type = $request->question_type;        
            if($request->right_answer_comment){
                $question->comment_right = $request->right_answer_comment;
            }else{
                $question->comment_right = "";
            }
            if($request->wrong_answer_comment){
                $question->comment_wrong = $request->wrong_answer_comment;
            }else{
                $question->comment_wrong = "";
            }
            $question->answers = $answers;
            $question->save();
            return ["success"=> "The question was updated successfully."];
        }catch(\Exception $ex){
            //return $ex->getMessage();
            return ["error" => "Something wrong happened."];
        }
        ##############################</updating-of-the-form-fields>############################
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Question  $question
     * @return \Illuminate\Http\Response
     */
    public function destroy(Question $question)
    {
        //
    }

    /**
     * Puts MCQs answers into an array and check if each answer is right.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param   $prefix (the prefix of answers type form inputs)
     * @return array 
     */
    public function getMCQsAnswersArray($request, $prefix)
    {
        $answers = [];
        $index = 1;
        foreach($request->{$prefix. "_answers_texts"} as $answer_text){
            //set a variable for right answer value
            $right_answer = 0;
            //check if the answer is right by checking if incremental $index exists in 
            //the selected answers inputs array 
            if(in_array($index, $request->{$prefix. "_answers"})){
                $right_answer = 1;
            }
            //add an answer to the answers array
            $answers[]=array(
                'answer' => $answer_text,
                'right'  => $right_answer
            );
            $index++;
        }
        return $answers;
    }

    /**
     * Get the forms validation rules by method name.
     *
     * @param  string $methodName
     * @return array
     */
    protected function getRules($methodName){
        switch($methodName){
            case "storeAndUpdate":
                $question_types=[
                    "multiple_choice_question",
                    "multiple_answer_question",
                    "true_false_question",
                    "fill_in_the_blanks",
                    "matching_question",
                    "order_sentences_question",
                    "order_words_question",
                ];
                $rules = [
                    'title'                 => 'required|max:255',
                    'question_text'         => 'required',
                    'question_type'         => ['required', Rule::in($question_types)],
                    'mcq_answers_texts'     => 'required_if:question_type,==,multiple_choice_question|array',
                    'mcq_answers_texts.*'   => 'required_if:question_type,==,multiple_choice_question',
                    'mcq_answers'           => 'required_if:question_type,==,multiple_choice_question|array',

                    'maq_answers_texts'     => 'required_if:question_type,==,multiple_answer_question|array',
                    'maq_answers_texts.*'   => 'required_if:question_type,==,multiple_answer_question',
                    'maq_answers'           => 'required_if:question_type,==,multiple_answer_question|array'
                ];
                return $rules;
            break;
        }
        
    }

    /**
     * Get the forms validation messages by method name.
     *
     * @param  string $methodName
     * @return array
     */
    protected function getMessages($methodName){
        switch($methodName){
            case "storeAndUpdate":
                $messages = [
                    'title.required'                    => 'Please enter the title.',
                    'title.max'                         => 'The title should be maximum 255 characters.',
                    'question_text.required'            => 'Please enter the question text.',
                    'question_type.required'            => 'Please select the question type.',
                    'question_type.in'                  => 'The selected question type is invalid.',

                    'mcq_answers_texts.required_if'     => 'You didn\'t provide any answers.',
                    'mcq_answers_texts.array'           => 'There is something wrong with the answers texts',
                    'mcq_answers_texts.*.required_if'   => 'You left an empty answer.',
                    'mcq_answers.required_if'           => 'Please choose at least one right answer.',
                    'mcq_answers.array'                 => 'There is something wrong with the answers',

                    'maq_answers_texts.required_if'     => 'You didn\'t provide any answers.',
                    'maq_answers_texts.array'           => 'There is something wrong with the answers texts',
                    'maq_answers_texts.*.required_if'   => 'You left an empty answer.',
                    'maq_answers.required_if'           => 'Please choose at least one right answer.',
                    'maq_answers.array'                 => 'There is something wrong with the answers',
                ];
                return $messages;
            break;
        }
        

    }
}
