<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dictionary;
use App\Models\Question;
use App\Models\QuizzesQuestions;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class QuestionsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Dictionary $dictionary)
    {
        $hasAbility = hasAbility(['view_questions', 'add_questions', 'edit_questions', 'delete_questions'], "get_all");
        if(!$hasAbility["view_questions"]){
            abort(403);
        }
        $questions= Question::where('creator_id', '=', session()->get('user'))->get();

        foreach($questions as $question){
            $question->tags = explode(',', $question->tags);
        }
        return view('cp.dictionaries.viewQuestions', compact('questions', 'hasAbility', 'dictionary'));
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function getQuestionsByAjax(Dictionary $dictionary)
    {
        //check permissions
        $hasAbility = hasAbility(['edit_questions', 'view_questions', 'extend_questions'], 'get_all');

        if(!$hasAbility['view_questions']){
            return ["error" => "You don't have sufficient permissions to perform this action."];
        }

        if($hasAbility['edit_questions']){
            $questions= Question::where('dictionary_id', $dictionary->id)->get();
        }elseif ($hasAbility['extend_questions']) {
            $questions= Question::where('creator_id', session()->get('user'))
            ->where('dictionary_id', $dictionary->id)
            ->orWhere('native', '1')
            ->where('dictionary_id', $dictionary->id)
            ->get();
        }
        
        
        foreach($questions as $question){
            $question->creator->fullname = makeFullName($question->creator);
            $question->updated_user->fullname = makeFullName($question->updated_user);
        }
        
        return $questions;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function getQuestionByIdByAjax(Request $request, Dictionary $dictionary, Question $question)
    {
        if(!hasAbility("view_questions")){
            abort(403);
        }
        if($dictionary->id != $question->dictionary_id){
            return ["error" => "Question Not Found"];
        }

        if(str_starts_with($question->audio, 'https://od.lk/s/')){
            $question->audio_type = "direct";
        }elseif(str_starts_with($question->audio, '/public/uploads/')) {
            $question->audio_type = "upload";
        }else{
            $question->audio_type = null;
        }

        return ["question"=> $question];
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, Dictionary $dictionary)
    {
        //check permissions
        $hasAbility = hasAbility(['add_questions', 'extend_questions'], 'get_all');

        if(!$hasAbility['add_questions'] and !$hasAbility['extend_questions'] ){
            return ["error" => "You don't have sufficient permissions to perform this action."];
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
            case "fill_in_blanks_question":
                if(!is_array($request->fib_answers_texts)){
                    return ["error" => "There's something wrong with the answers."];
                }else{
                    if(count($request->fib_answers_texts) < 1){
                        return ["error" => "There's something wrong with the answers."];
                    }
                }

                $answers = $request->fib_answers_texts;
            break;
            case "scrambled_words_question":
                if(!is_array($request->sw_answers_texts)){
                    return ["error" => "There's something wrong with the answers."];
                }else{
                    if(count($request->sw_answers_texts) < 2){
                        return ["error" => "There's something wrong with the answers."];
                    }
                }
                $answers = $request->sw_answers_texts;
            break;
            default:
                return ["error"=> "Unknown Question Type"];
            break;
        }
        $question = new Question;
        $question->question = $request->question_text;

        if($request->tags){
            //get the existed tags out of tags table
            $existed_tags = Tag::whereIn('id', $request->tags)->get();
            $existed_tags_ids = []; // an array to put already existed tags ids in
            if(count($existed_tags)>0){
                foreach ($existed_tags as $existed_tag) { // collect existed tags ids to use them down instead of making many quaries
                    $existed_tags_ids[] = (string)$existed_tag->id;
                }
            }

            //add tag to tags table in case it doesn't exist in it (they are new)
            $new_added_tags_ids = []; //I will put the new generated ids of the new tags in the array
            foreach ($request->tags as $tag) {
                //if the $tag doesn't exist, this means it's new.
                if(!in_array($tag, $existed_tags_ids)){
                    $new_tag = new Tag;
                    $new_tag->name = $tag;
                    $new_tag->creator_id = session()->get('user');
                    $new_tag->save();
                    $new_added_tags_ids[] = (string)$new_tag->id; // replace the name of the newly added tag with its id
                }
            }
            $question_tags = array_merge($new_added_tags_ids, $existed_tags_ids);
            $question->tags = $question_tags;
        }else{
            $question->tags = [];
        }

        if(isset($request->vocab)){
            $question->vocab = $request->vocab;
        }

        if($request->grammar_rules){
            $question->grammar_rules = $request->grammar_rules;
        }else{
            $question->grammar_rules = [];
        }

        if ($hasAbility['add_questions']){
            $question->native = $request->native_site_question;
        }else{
            $question->native = 0;
        }
        $question->title = $request->title;
        $question->type = $request->question_type;        
        if($request->right_answer_comment){
            $question->comment_right = $request->right_answer_comment;
        }else{
            //get one of the default comments for right answers
            $question->comment_right = config("global.default_questions_right_answers_comments")[rand(0, count(config("global.default_questions_right_answers_comments")))];
        }
        if($request->wrong_answer_comment){
            $question->comment_wrong = $request->wrong_answer_comment;
        }else{
            $question->comment_wrong = "Wrong Answer.";
        }

        $question->answers = $answers;
        $question->dictionary_id = $dictionary->id;
        $question->creator_id = session()->get('user');
        $question->updated_by = session()->get('user');
        
        //in case there is an audio and it is a streaming link from opendrive
        if($request->audio_type and $request->audio_type == "direct"){
            //-if the user forgot to remove opendrive domain 
            $request->merge(["audio_link"=> str_replace("https://od.lk/s/", "", $request->audio_link)]);
            if($request->audio_link){
                $question->audio = 'https://od.lk/s/'. $request->audio_link;
            }
        }

        try{
            DB::transaction(function () use($question, $request)
            {
                $question->save();
                if($request->audio_type and $request->audio_type == "upload"){
                    if($request->file()) {
                        $filePath                   = $request->file('audio')->storeAs('questions/audios',$question->id . ".afmp3",'public_uploads');
                        $question->audio            = '/public/uploads/questions/audios/'. $question->id . ".afmp3";
                        $question->save();
                    }
                }
            });
            
            return ["success"=> "The question was added successfully."];
        }catch(\Exception $ex){
            return ["error" => $ex->getMessage()];
            return ["error" => "Something went wrong."];
        }
        ##############################</insertion-of-the-form-fields>############################

    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Question  $question
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Dictionary $dictionary, Question $question)
    {

        //check permissions
        $hasAbility = hasAbility(['edit_questions', 'add_questions', 'extend_questions'], 'get_all');

        if(!$hasAbility['edit_questions'] and !$hasAbility['extend_questions'] ){
            return ["error" => "You don't have sufficient permissions to perform this action."];
        }
        
        if(!$hasAbility['edit_questions'] and $hasAbility['extend_questions']){
            if($question->native == 0 and $question->creator_id != session()->get("user")){
                return ["error" => "You don't have sufficient permissions to perform this action."];
            }
        }

        ############################### <validation-of-the-form-fields> ############################
            $rules = $this->getRules('storeAndUpdate');
            $messages = $this->getMessages('storeAndUpdate');

            //validate question type for only the original type to avoid users from changing the type of the question
            $request->merge(["question_type"=> $question->type['slug']]);
            
            $validator = Validator::make($request->all(), $rules,$messages);
            if($validator->fails()){
                return $validator->errors();
            }
        ##############################</validation-of-the-form-fields>############################

        ##############################<updating_question_data>############################
            
            try{
                $answers = "";
                switch($question->type['slug']){
                    case "multiple_choice_question":
                        $answers = $this->getMCQsAnswersArray($request, "mcq");
                    break;
                    case "multiple_answer_question":
                        $answers = $this->getMCQsAnswersArray($request, "maq");
                    break;
                    case "true_false_question":
                        $answers = $this->getMCQsAnswersArray($request, "tfq");
                    break;
                    case "fill_in_blanks_question":
                        $answers = $request->fib_answers_texts;
                    break;
                    case "scrambled_words_question":
                        $answers = $request->sw_answers_texts;
                    break;
                    default: //in case someone messed with the DB
                        return ["error"=> "Unknown Question Type"];
                    break;
                }
                
                $question->question = $request->question_text;

                if($request->tags){
                    //get the existed tags out of tags table
                    $existed_tags = Tag::whereIn('id', $request->tags)->get();
                    $existed_tags_ids = []; // an array to put already existed tags ids in
                    if(count($existed_tags)>0){
                        foreach ($existed_tags as $existed_tag) { // collect existed tags ids to use them down instead of making many quaries
                            $existed_tags_ids[] = (string)$existed_tag->id;
                        }
                    }
        
                    //add tag to tags table in case it doesn't exist in it (they are new)
                    $new_added_tags_ids = []; //I will put the new generated ids of the new tags in the array
                    foreach ($request->tags as $tag) {
                        //if the $tag doesn't exist, this means it's new.
                        if(!in_array($tag, $existed_tags_ids)){
                            $new_tag = new Tag;
                            $new_tag->name = $tag;
                            $new_tag->creator_id = session()->get('user');
                            $new_tag->save();
                            $new_added_tags_ids[] = (string)$new_tag->id; // replace the name of the newly added tag with its id
                        }
                    }
                    $question_tags = array_merge($new_added_tags_ids, $existed_tags_ids);
                    $question->tags = $question_tags;
                }else{
                    $question->tags = [];
                }

                if(isset($request->vocab)){
                    $question->vocab = $request->vocab;
                }else{
                    $question->vocab = [];
                }

                if($request->grammar_rules){
                    $question->grammar_rules = $request->grammar_rules;
                }else{
                    $question->grammar_rules = [];
                }

                if ($hasAbility['add_questions']){
                    $question->native = $request->native_site_question;
                    
                }

                $question->title = $request->title;    
                
                $question->comment_right = $request->right_answer_comment;
                $question->comment_wrong = $request->wrong_answer_comment;
                $question->answers = $answers;
                $question->updated_by = session()->get('user');
                
                //in case there is an audio and it is a streaming link from opendrive
                if($request->audio_type and $request->audio_type == "direct"){
                    if($request->audio_link){
                        if($question->audio and str_starts_with($question->audio, '/public/uploads/')){//in case the question has an audio uploaded, the audio will be deleted
                            $baseDir = realpath($_SERVER["DOCUMENT_ROOT"]);
                            $audio_file_path = "$baseDir". $question->audio;
                            if (file_exists($audio_file_path)){
                                unlink($audio_file_path);
                            }
                        }
                        $request->merge(["audio_link"=> str_replace("https://od.lk/s/", "", $request->audio_link)]);
                        $question->audio = 'https://od.lk/s/'. $request->audio_link;
                    }
                }

                if($request->audio_type and $request->audio_type == "upload"){
                    if($request->file()) {
                        if($question->audio and str_starts_with($question->audio, '/public/uploads/')){//in case the question has an audio uploaded, the audio will be deleted
                            $baseDir = realpath($_SERVER["DOCUMENT_ROOT"]);
                            $audio_file_path = "$baseDir". $question->audio;
                            if (file_exists($audio_file_path)){
                                unlink($audio_file_path);
                            }
                        }

                        $filePath                   = $request->file('audio')->storeAs('questions/audios',$question->id . ".afmp3",'public_uploads');
                        $question->audio            = '/public/uploads/questions/audios/' . $question->id . ".afmp3";
                    }
                }

                //in case the user wants to delete the audio
                if($request->delete_audio == 1){
                    if($question->audio and str_starts_with($question->audio, '/public/uploads/')){//in case the question has an audio uploaded, the audio will be deleted
                        $baseDir = realpath($_SERVER["DOCUMENT_ROOT"]);
                        $audio_file_path = "$baseDir". $question->audio;
                        if (file_exists($audio_file_path)){
                            unlink($audio_file_path);
                        }
                        $question->audio  = null;
                    }elseif ($question->audio and str_starts_with($question->audio, 'https://od.lk/s/')) {
                        $question->audio  = null;
                    }
                }
                $question->save();
                return ["success"=> "The question was updated successfully."];
            }catch(\Exception $ex){
                return ["error" => $ex->getMessage()];
                return ["error" => "Something went wrong."];
            }
        ##############################</updating_question_data>############################
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Dictionary  $dictionary
     * @param  \App\Models\Question  $question
     * @return \Illuminate\Http\Response
     */
    public function destroy(Dictionary $dictionary, Question $question)
    {
        if(!hasAbility("delete_questions")){
            return ["error" => "You don't have sufficient permissions to perform this action."];
        }

        //check if the question exists in any quizzes
        $quizzes_having_question = QuizzesQuestions::where("question_id", $question->id)->count();

        if($quizzes_having_question > 0){
            return ["error" => "Remove question from all quizzes first"];
        }

        //check if the audio Is used by another questions
        $same_audio = Question::where('audio', '=', $question->audio)
                                ->where('id', '!=', $question->id)
                                ->count();
        if($same_audio < 1){
            $baseDir = realpath($_SERVER["DOCUMENT_ROOT"]);
            $audio_file_path = "$baseDir". $question->audio;
            if (file_exists($audio_file_path)){
                unlink($audio_file_path);
            }
        }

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
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function getTagsByAjax($search)
    {
        if($search){
            $tags= Tag::where('name', 'like', "%$search%")->get();
            foreach ($tags as $tag) {
                $tag->text = $tag->name;
            }
        }else{
            $tags = [];
        }
        return $tags;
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
                    "fill_in_blanks_question",
                    "matching_question",
                    "order_sentences_question",
                    "scrambled_words_question",
                ];
                $rules = [
                    'title'                 => 'required|max:255',
                    'question_text'         => 'required',
                    'question_type'         => ['required', Rule::in($question_types)],
                    'vocab'                 => 'array|exists:vocabs,id',
                    'grammar_rules'         => ['array',
                                                Rule::exists("grammar_rules","id")->where("primary_rule", 0)
                                                ],

                    'mcq_answers_texts'     => 'required_if:question_type,==,multiple_choice_question|array',
                    'mcq_answers_texts.*'   => 'required_if:question_type,==,multiple_choice_question',
                    'mcq_answers'           => 'required_if:question_type,==,multiple_choice_question|array',

                    'maq_answers_texts'     => 'required_if:question_type,==,multiple_answer_question|array',
                    'maq_answers_texts.*'   => 'required_if:question_type,==,multiple_answer_question',
                    'maq_answers'           => 'required_if:question_type,==,multiple_answer_question|array',
                    
                    'tfq_answers'           => 'required_if:question_type,==,true_false_question|array'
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
                    
                    'tfq_answers.required_if'           => 'Please choose at least one right answer.',
                    'tfq_answers.array'                 => 'There is something wrong with the answers',
                    
                    'grammar_rules.array'              => 'The selected grammar rules are invalid.',
                    'grammar_rules.exists'              => 'The selected grammar rules are invalid.'
                ];
                return $messages;
            break;
        }
        

    }
}
