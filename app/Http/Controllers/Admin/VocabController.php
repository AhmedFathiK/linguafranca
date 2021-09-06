<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dictionary;
use App\Models\Vocab;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class VocabController extends Controller
{
    /**
     * search all the dictionaries and the users extended.
     *
     * @return \Illuminate\Http\Response
     */
    public function getVocabForSelect($search="")
    {
        
        $vocab=Vocab::select('id','word')->where('word', 'LIKE',"%$search%")
                    ->where('native', '=', '1')
                    ->orWhere(function ($query){
                        $query->where('native', '=', '0')
                        ->where('creator_id', '=', session()->get('user'));
                    })
                    ->where('word', 'LIKE',"%$search%")
                    ->limit(5)
                    ->get();
        $listItems=[];
        foreach($vocab as $word){
            $listItems[]=array(
                "id" =>$word->id,
                "text" =>$word->word,
            );
        }
        return json_encode($listItems);
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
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
            abort(403); 
        }
        try{
            $vocab = new Vocab;
            $vocab->word = $request->word;
            $vocab->wordtype = $request->wordtype;
            if($request->definition){
                $vocab->definition = $request->definition;
            }
            $vocab->translation = $request->translation;
            $vocab->dictionary_id = $request->dictionary_id;
            //only people who are allowed to edit dictionaries can change this            
            if ($hasAbility['edit_dictionaries']){
                $vocab->native = $request->native;
            }
            $vocab->creator_id = session()->get('user');
            $vocab->updated_by = session()->get('user');
            $vocab->save();
            return ["success"=>"The word was added successfully.", "added_word"=> $vocab];
        } catch(\Exception $ex){
            $real_exception_message= $ex->getMessage();
            //return ["error"=>"Something went wrong."];
            return ["error"=>$real_exception_message];
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Vocab  $vocab
     * @return \Illuminate\Http\Response
     */
    public function show(Vocab $vocab)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Vocab  $vocab
     * @return \Illuminate\Http\Response
     */
    public function edit(Vocab $vocab)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Vocab  $vocab
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Dictionary $dictionary, Vocab $vocab)
    {
        //check URL
        if($vocab->dictionary_id != $dictionary->id){
            abort(404);
        }
        //check if the user has the ability to edit dictionaries
        $hasAbility['edit_dictionaries']=hasAbility('edit_dictionaries');
        $hasAbility['extend_dictionaries']=hasAbility('extend_dictionaries');
        if (!$hasAbility['edit_dictionaries'] && !$hasAbility['extend_dictionaries']){
            abort(403); 
        }
        try{
            $vocab->word = $request->word;
            $vocab->wordtype = $request->wordtype;
            $vocab->definition = $request->definition;
            $vocab->translation = $request->translation;
            //only people who are allowed to edit dictionaries can change this
            if($hasAbility['edit_dictionaries']){
                $vocab->native = $request->native;
            }
            $vocab->updated_by = session()->get('user');

            $vocab->save();
            return ["success"=>"The word was updated successfully.", "updated_word"=> $vocab];
        } catch(\Exception $ex){
            $real_exception_message= $ex->getMessage();
            return ["error"=>"Something went wrong."];
            //return ["error"=>$real_exception_message];
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Vocab  $vocab
     * @return \Illuminate\Http\Response
     */
    public function destroy(Dictionary $dictionary, Vocab $vocab)
    {
        //check URL
        if($vocab->dictionary_id != $dictionary->id){
            abort(404);
        }
        //check if the user has the ability to edit dictionaries
        if (!hasAbility(['edit_dictionaries'])){
        abort(403); 
        }
        try{
            $vocab->delete();
            return ["success"=>"The word was deleted successfully."];
        } catch(\Exception $ex){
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
                $rules = [
                    'word'          => 'required|max:255',
                    'translation'    => 'required|max:255',
                    'wordtype'       => 'required|max:255'
                ];
                if(hasAbility('edit_dictionaries')){
                    $rules['native'] = 'required'; 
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
                    'wordtype.required' => 'Please enter the word type',
                    'wordtype.max' => 'The wordtype should be maximum 255 characters.',
                ];
                if(hasAbility('edit_dictionaries')){
                    $messages['native.required'] = 'Please select an answer to (Added to dictionary?).'; 
                }
                return $messages;
            break;
        }
        

    }
}
