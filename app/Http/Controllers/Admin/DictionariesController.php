<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Dictionary;
use App\Models\Vocab;
use Illuminate\Http\Request;
use stdClass;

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

        //put the abilities into an array in order not to use the function "hasAbility" a lot 
        //and reduce queries number especially in loops
        $hasAbility['edit_dictionaries']     = hasAbility('edit_dictionaries');
        $hasAbility['add_dictionary']      = hasAbility('add_dictionary');

        //get dictionaries and the count of their vocab that are allowed for the user to see
        $dictionaries =  Dictionary::orderBy('id','ASC')->get();
        foreach ($dictionaries as $dict) {
            $dict->vocab_count = $vocabs_filtered_limited  =   Vocab::where("dictionary_id", $dict->id)
            ->where(function ($query) use($hasAbility){
                //view all vocabs if the user is kind of a supervisor and has the ability to view them
                if($hasAbility['edit_dictionaries']){//get all vocabs even those of the other users 
                    $query->where('native', 1)
                    ->orwhere('native', 0);
                }else{//view only native vocabs and this logged-in user's vocab because he doesn't have the ability to view other user's non-native vocab
                    $query->where('native', 1)
                    ->orwhere('native', 0)
                    ->where('creator_id', session()->get('user'));
                }
            })
            ->count();
        }
        
        $index=1;
        return view('cp.dictionaries.viewDictionaries', compact('dictionaries','index', 'hasAbility'));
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

        return view('cp.dictionaries.showDictionary', compact('dictionary','hasAbility'));
    }

    /**
     * Get the vocab of a dictionary by ajax.
     *
     * @param  \App\Models\Dictionary  $dictionary
     * @return \Illuminate\Http\Response
     */
    public function getDictionaryVocabByAjax(Request $request, Dictionary $dictionary)
    {
        try {
            ####################### Validation ############################
                //check if the user manipulated datatable page length input to get results more than 100 per page
                if($request->length > 100){
                    $request->length = 100;
                }
            ###################### End Validation #########################

            ################## Permissions Variables ######################
                //put the abilities into an array in order not to use the function "hasAbility" a lot 
                //and reduce queries number especially in loops
                $hasAbility['edit_dictionaries']     = hasAbility('edit_dictionaries');
                $hasAbility['extend_dictionaries']      = hasAbility('extend_dictionaries');

            ################ End Permissions Variables ####################

            ####################### Orderd Info ###########################
                //default order direction 
                    $order_dir = "asc";
                    switch ($request->order[0]["column"]) {
                        case '1':
                            $order_by_field = "word";
                        break;
                        case '2':
                            $order_by_field = "wordtype";
                        break;
                        case '3':
                            $order_by_field = "definition";
                        break;
                        case '4':
                            $order_by_field = "translation";
                        break;
                        case '5':
                            $order_by_field = "example";
                        break;
                        case '6':
                            $order_by_field = "example_translation";
                        break;
                        default:
                            $order_by_field = "id";
                        break;
                    }
                //change default order direction if datatable sent a direction value
                if ($request->order[0] and $request->order[0]["dir"]) {
                    $order_dir = $request->order[0]["dir"];
                }
            ###################### End Order Info #########################

            #################  Vocab Page with filter #####################
                $global_search_value = $request->search["value"];
                $word_search = $request->columns[1]["search"]["value"] . '%';
                $wordtype_search = '%' . $request->columns[2]["search"]["value"] . '%';
                $definition_search = '%' . $request->columns[3]["search"]["value"] . '%';
                $translation_search = '%' . $request->columns[4]["search"]["value"] . '%';
                $example_search = '%' . $request->columns[5]["search"]["value"] . '%';
                $example_translation_search = '%' . $request->columns[6]["search"]["value"] . '%';
                $vocabs_filtered_limited  =   Vocab::where(function ($query) use($global_search_value){
                        $query->where("word", "like", "%" . $global_search_value . "%")
                            ->orWhere("wordtype", "like", "%" . $global_search_value . "%")
                            ->orWhere("definition", "like", "%" . $global_search_value . "%")
                            ->orWhere("translation", "like", "%" . $global_search_value . "%")
                            ->orWhere("example", "like", "%" . $global_search_value . "%")
                            ->orWhere("example_translation", "like", "%" . $global_search_value . "%");
                    })
                    ->whereRaw("COALESCE(vocabs.word,'') like ?", [$word_search])
                    ->whereRaw("COALESCE(vocabs.wordtype,'') like ?", [$wordtype_search])
                    ->whereRaw("COALESCE(vocabs.definition,'') like ?", [$definition_search])
                    ->whereRaw("COALESCE(vocabs.translation,'') like ?", [$translation_search])
                    ->whereRaw("COALESCE(vocabs.example,'') like ?", [$example_search])
                    ->whereRaw("COALESCE(vocabs.example_translation,'') like ?", [$example_translation_search])
                    ->where("dictionary_id", $dictionary->id)
                    ->where(function ($query) use($hasAbility){
                        //view all vocabs if the user is kind of a supervisor and has the ability to view them
                        if($hasAbility['edit_dictionaries']){//get all vocabs even those of the other users 
                            $query->where('native', 1)
                            ->orwhere('native', 0);
                        }else{//view only native vocabs and this logged-in user's vocab because he doesn't have the ability to view other user's non-native vocab
                            $query->where('native', 1)
                            ->orwhere('native', 0)
                            ->where('creator_id', session()->get('user'));
                        }
                    })
                    ->skip($request->start)
                    ->take($request->length)
                    ->orderBy("$order_by_field", $order_dir)
                    ->get();
            ################ End Vocab Page with filter ###################
            
            #####################  Pagination Info ########################

                $total_vocab_count = Vocab::where("dictionary_id", $dictionary->id)->count();
                $vocabs_filtered_count      =  Vocab::select("id")
                    ->where(function ($query) use($global_search_value){
                        $query->where("word", "like", "%" . $global_search_value . "%")
                            ->orWhere("wordtype", "like", "%" . $global_search_value . "%")
                            ->orWhere("definition", "like", "%" . $global_search_value . "%")
                            ->orWhere("translation", "like", "%" . $global_search_value . "%")
                            ->orWhere("example", "like", "%" . $global_search_value . "%")
                            ->orWhere("example_translation", "like", "%" . $global_search_value . "%");
                    })
                    ->whereRaw("COALESCE(vocabs.word,'') like ?", [$word_search])
                    ->whereRaw("COALESCE(vocabs.wordtype,'') like ?", [$wordtype_search])
                    ->whereRaw("COALESCE(vocabs.definition,'') like ?", [$definition_search])
                    ->whereRaw("COALESCE(vocabs.translation,'') like ?", [$translation_search])
                    ->whereRaw("COALESCE(vocabs.example,'') like ?", [$example_search])
                    ->whereRaw("COALESCE(vocabs.example_translation,'') like ?", [$example_translation_search])
                    ->where("dictionary_id", $dictionary->id)
                    ->where(function ($query) use($hasAbility){
                        //view all vocabs if the user is kind of a supervisor and has the ability to view them
                        if($hasAbility['edit_dictionaries']){//get all vocabs even those of the other users 
                            $query->where('native', 1)
                            ->orwhere('native', 0);
                        }else{//view only native vocabs and this logged-in user's vocab because he doesn't have the ability to view other user's non-native vocab
                            $query->where('native', 1)
                            ->orwhere('native', 0)
                            ->where('creator_id', session()->get('user'));
                        }
                    })
                    ->orderBy("$order_by_field", $order_dir)
                    ->count();
                
                $response_for_datatables = new stdClass;
                $response_for_datatables->draw = $request->draw;
                $response_for_datatables->recordsTotal = $total_vocab_count;
                if($vocabs_filtered_count == $total_vocab_count){
                    $response_for_datatables->recordsFiltered = $total_vocab_count;
                }elseif ($vocabs_filtered_count < $total_vocab_count) {
                    $response_for_datatables->recordsFiltered = $vocabs_filtered_count;
                }else{
                    $response_for_datatables->recordsFiltered = $total_vocab_count;
                }
            
            #################### End Pagination Info ######################
            
            ################ Vocab Rows Classes and Ids ###################
                foreach ($vocabs_filtered_limited as $word) {
                    if ($word->native == 0 and $word->creator_id == session()->get('user')){
                        $word->DT_RowClass = "bg-success";
                    }elseif ($word->native == 0 and $word->creator_id != session()->get('user')) {
                        $word->DT_RowClass = "bg-warning";
                    }
                    $word->DT_RowId = "word_". $word->id;
                }
            ############### End Vocab Rows Classes and Ids ################

            $response_for_datatables->data = $vocabs_filtered_limited;
            return response()->json($response_for_datatables);
        } catch (\Throwable $th) {
            throw $th;
        }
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
