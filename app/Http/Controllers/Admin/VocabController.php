<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dictionary;
use App\Models\Vocab;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class VocabController extends Controller
{
    /**
     * search all the dictionaries and the users extended.
     *
     * @return \Illuminate\Http\Response
     */
    public function getVocabForSelect($search="")
    {
        $vocab=Vocab::select('id','word', 'image', 'definition', 'wordtype')->where('word', 'LIKE',"$search%")
                    ->where('native', '=', '1')
                    ->orWhere(function ($query){
                        $query->where('native', '=', '0')
                        ->where('creator_id', '=', session()->get('user'));
                    })
                    ->where('word', 'LIKE',"%$search%")
                    ->limit(20)
                    ->get();
        $listItems=[];
        foreach($vocab as $word){
            $listItems[]=array(
                "id" =>$word->id,
                "text" =>$word->word,
                "image" => $word->image,
                "definition" => $word->definition,
                'wordtype' => $word->wordtype
            );
        }
        return json_encode($listItems);
    }
    
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, Dictionary $dictionary)
    {
        try{
            ############################### <validation of the form fields> ############################
                $rules = $this->getRules('storeAndUpdate');
                $messages = $this->getMessages('storeAndUpdate');
                $validator = Validator::make($request->all(), $rules,$messages);
                if($validator->fails()){
                    return $validator->errors();
                }
            ##############################</validation of the form fields>############################
            
            //check if the user has the ability to edit dictionaries
            $hasAbility['edit_dictionaries']=hasAbility('edit_dictionaries');
            $hasAbility['extend_dictionaries']=hasAbility('extend_dictionaries');
            if (!$hasAbility['edit_dictionaries'] && !$hasAbility['extend_dictionaries']){
                return ["error" => "You don't have sufficient permissions to perform this action."];
            }

            //avoid adding the same word twice
            $existing_word = Vocab::where("word", $request->word)->where("wordtype", $request->word_type)->count();
            if($existing_word > 0){
                return ["error" => "This word already exists with the same type."];
            }

            $word = new Vocab;
            //check if there is an image to upload
            if($request->file()){
                //upload the new image
                $filePath = $request->file('image')->storeAs('dictionaries/'.$dictionary->id. "/vocab/images", time() . ".png",'public_uploads');
                $word->image          = '/public/uploads/dictionaries/'.$dictionary->id . "/vocab/images/". time() . ".png";
            }

            //generate an audio for the word
            $word->audio = generateDictionaryAudio($dictionary, $request->word);
            
            //check if an audio is needed for the word example or regenerate it if the example text has changed
            if($request->word_example){
                //generate an audio for the word example
                $word->example_audio = generateDictionaryAudio($dictionary, $request->word_example);
            }
            
            $word->word = $request->word;
            $word->wordtype = $request->word_type;
            $word->definition = $request->definition;
            $word->translation = $request->word_translation;
            $word->example = $request->word_example;
            $word->example_translation = $request->word_example_translation;
            $word->dictionary_id = $dictionary->id;

            //only people who are allowed to edit dictionaries can change this            
            if ($hasAbility['edit_dictionaries']){
                $word->native = $request->state;
            }else {
                $word->native = 0;
            }

            $word->creator_id = session()->get('user');
            $word->updated_by = session()->get('user');
            $word->save();
            return ["success"=>"The word was added successfully."];
        } catch(\Throwable $th){
            throw $th;
            return ["error"=>"Something went wrong."];
        }
    }


    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Vocab  $vocab
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Dictionary $dictionary, Vocab $word)
    {
        try{
            //check URL
            if($word->dictionary_id != $dictionary->id){
                abort(404);
            }
            ############################### <validation of the form fields> ############################
                $rules = $this->getRules('storeAndUpdate');
                $messages = $this->getMessages('storeAndUpdate');
                $validator = Validator::make($request->all(), $rules,$messages);
                if($validator->fails()){
                    return $validator->errors();
                }
            ##############################</validation of the form fields>############################
            
            //check if the user has the ability to edit dictionaries
            $hasAbility['edit_dictionaries']=hasAbility('edit_dictionaries');
            $hasAbility['extend_dictionaries']=hasAbility('extend_dictionaries');
            if (!$hasAbility['edit_dictionaries'] && !$hasAbility['extend_dictionaries']){
                return ["error" => "You don't have sufficient permissions to perform this action."];
            }elseif (!$hasAbility['edit_dictionaries'] && $hasAbility['extend_dictionaries']) {
                if($word->native == 0 and $word->creator_id != session()->get("user")){
                    return ["error" => "Word Not Found."];
                }
            }

            //get site root folder on the server
            $baseDir = realpath($_SERVER["DOCUMENT_ROOT"]);

            //delete word image if the user requested so
            if ($request->delete_word_image == 1) {
                //delete the current image if existed
                if ($word->image and file_exists($baseDir . $word->image)){
                    unlink($baseDir . $word->image);
                }
                $word->image = null;
            }
            
            //check if there is a new image to upload
            if($request->file()){
                //delete the current image if existed
                if ($word->image and file_exists($baseDir . $word->image)){
                    unlink($baseDir . $word->image);
                }
                //upload the new image
                $filePath = $request->file('image')->storeAs('dictionaries/'.$dictionary->id. "/vocab/images", time() . ".png",'public_uploads');
                $word->image          = '/public/uploads/dictionaries/'.$dictionary->id . "/vocab/images/". time() . ".png";
            }

            //check if an audio is needed for the word or regenerate it if the word has changed or 
            //the word has an audio link of a file that doesn't exist
            if(!$word->audio or $word->word != $request->word or $word->audio and !file_exists($baseDir . $word->audio)){
                //delete the current audio if existed
                if ($word->audio and file_exists($baseDir . $word->audio)){
                    unlink($baseDir . $word->audio);
                }

                //generate the new audio
                $word->audio = generateDictionaryAudio($dictionary, $request->word);
            }
            
            //check if an audio is needed for the word example or regenerate it if the example text has changed
            if($request->word_example){
                if ($word->example != $request->word_example) {
                    //generate the new audio
                    $word->example_audio = generateDictionaryAudio($dictionary, $request->word_example);
                }
                
                //check if the current file exists on the server or needs to be regenerated
                if ($word->example_audio and !file_exists($baseDir . $word->example_audio)){
                    //generate the new audio
                    $word->example_audio = generateDictionaryAudio($dictionary, $request->word_example);
                }
            }else{
                //delete the current audio if existed because the user left the example field empty so no need for an audio
                if ($word->example_audio and file_exists($baseDir . $word->example_audio)){
                    unlink($baseDir . $word->example_audio);
                }
                $word->example_audio = null;
            }

            $word->word = $request->word;
            $word->wordtype = $request->word_type;
            $word->definition = $request->definition;
            $word->translation = $request->word_translation;
            $word->example = $request->word_example;
            $word->example_translation = $request->word_example_translation;
            $word->dictionary_id = $dictionary->id;

            //only people who are allowed to edit dictionaries can change this            
            if ($hasAbility['edit_dictionaries']){
                $word->native = $request->state;
            }else {
                $word->native = 0;
            }


            $word->updated_by = session()->get('user');
            $word->save();
            return ["success"=>"The word was updated successfully."];
        } catch(\Throwable $th){
            throw $th;
            return ["error"=>"Something went wrong."];
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Vocab  $vocab
     * @return \Illuminate\Http\Response
     */
    public function destroy(Dictionary $dictionary, Vocab $word)
    {
        //check URL
        if($word->dictionary_id != $dictionary->id){
            abort(404);
        }

        try{
            //check if the user has the ability to edit dictionaries
            if (!hasAbility(['edit_dictionaries'])){
                //if the user doesn't even have the inferior extend_dictionaries permission, error message will show up
                if (!hasAbility(['extend_dictionaries'])) {
                    return ["error" => "You aren't allowed to perform this action."];
                }

                //In case the user has the inferior extend_dictionaries permission, we will check if the word belongs to him/her
                if($word->creator_id != session()->get('user')){
                    return ["error" => "You are not the creator of this word."];
                }
            }
            $word->delete_from_all();
            /* return ["error" => $word->delete_from_all()]; */
            return ["success"=>"The word was deleted successfully."];
        } catch(\Throwable $th){
            throw $th;
            return ["error"=>"Something went wrong."];
        }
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
                $parts_of_speech = [
                    'adjective',
                    'noun',
                    'verb',
                    'adverb',
                    'conjunction',
                    'determiner',
                    'number',
                    'ordinal_number',
                    'preposition',
                    'predeterminer',
                    'pronoun',
                    'prefix',
                    'suffix',
                    'exclamation',
                    'phrase',
                    'idiom',
                    'proverb',
                    'expression',
                    'sentence',
                    'question'
                ];
                $rules = [
                    'word'                      =>  'required|max:255',
                    'word_type'                  =>  [Rule::in($parts_of_speech)],
                    'definition'                =>  'max:10000',
                    'word_translation'          =>  'max:255',
                    'word_example'              =>  'max:255',
                    'word_example_translation'  =>  'max:255',
                    'image'                     =>  'mimes:jpg,bmp,png|max:200',
                ];
                if(hasAbility('edit_dictionaries')){
                    $rules['state'] =  ['required',Rule::in([0,1])]; 
                }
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
                
                $messages = [
                    'word.required' => 'Please enter the word',
                    'word.max' => 'The word should be maximum 255 characters.',
                    'translation.required' => 'Please enter the translation',
                    'translation.max' => 'The translation should be maximum 255 characters.',
                    'word_type.required' => 'Please enter the word type',
                ];
                if(hasAbility('edit_dictionaries')){
                    $messages['native.required'] = 'Please select an answer to (Added to dictionary?).'; 
                }
                return $messages;
            break;
        }
        

    }
}
