<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Dictionary;
use App\Models\Vocab;
use Illuminate\Http\Request;

class DictionariesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //check if the user has the ability to view the dictionaries
        if(!hasAbility(['view_dictionaries'])){
            //return error if the user doesn't have the ability to view dictionaries
            abort(403);
        }
        //View all the dictionaries if the user has the ability to view them 
        $dictionaries =  Dictionary::orderBy('id','ASC')->get();
        //put the abilities into an array in order not to use the function "hasAbility" a lot 
        //and reduce queries number especially in loops
        $hasAbility['edit_dictionaries']     = hasAbility('edit_dictionaries');
        $hasAbility['add_dictionary']      = hasAbility('add_dictionary');
        $index=1;
        return view('cp.dictionaries.viewDictionaries', compact('dictionaries','index', 'hasAbility'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Dictionary  $dictionary
     * @return \Illuminate\Http\Response
     */
    public function show(Dictionary $dictionary)
    {
        //check if the user has the ability to view the dictionaries
        if(!hasAbility(['view_dictionaries'])){
            //return error if the user doesn't have the ability to view dictionaries
            abort(403);
        }
        //put the abilities into an array in order not to use the function "hasAbility" a lot 
        //and reduce queries number especially in loops
        $hasAbility['edit_dictionaries']     = hasAbility('edit_dictionaries');
        $hasAbility['extend_dictionaries']      = hasAbility('extend_dictionaries');

        //View all the vocab if the user has the ability to view them 
        if($hasAbility['edit_dictionaries']){
            $vocab =  $dictionary->vocab;
        }else{
            $vocab = Vocab::where('dictionary_id','=',$dictionary->id)->where('native', '=', '1')->orWhere(function ($query){
                $query->where('native', '=', '0')->where('creator_id', '=', session()->get('user'));
            })->get();
        }
        $index=1;
        return view('cp.dictionaries.showDictionary', compact('vocab', 'dictionary','index', 'hasAbility'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Dictionary  $dictionary
     * @return \Illuminate\Http\Response
     */
    public function edit(Dictionary $dictionary)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Dictionary  $dictionary
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Dictionary $dictionary)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Dictionary  $dictionary
     * @return \Illuminate\Http\Response
     */
    public function destroy(Dictionary $dictionary)
    {
        //
    }
}
