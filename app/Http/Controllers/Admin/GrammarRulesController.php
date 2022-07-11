<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dictionary;
use App\Models\GrammarRule;
use Illuminate\Database\Query\Grammars\Grammar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class GrammarRulesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Dictionary $dictionary)
    {
        //check if the user has the ability to edit dictionaries
        $permissions = [
            'edit_dictionaries',
            'extend_dictionaries',
        ];
        $hasAbility     =   hasAbility($permissions, "get_all");
        if (!$hasAbility['extend_dictionaries'] && !$hasAbility['extend_dictionaries']){
            return ["error" => "You don't have sufficient permissions to perform this action."];
        }
        return view('cp.grammar.viewGrammarRules', compact('hasAbility', 'dictionary'));
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function getSubGrammarRulesByAjax(Dictionary $dictionary, $search)
    {
        switch ($search) {
            case 'undefined':
            case null:
                $grammar_rules = GrammarRule::where("dictionary_id", $dictionary->id)
                                            ->with("dictionary")
                                            ->get();
            break;
            default:
                $grammar_rules = GrammarRule::where("dictionary_id", $dictionary->id)
                                            ->where("name", "like", "%$search%")
                                            ->where("primary_rule", 0)
                                            ->with("dictionary")
                                            ->get();
            break;
        }
        foreach ($grammar_rules as $rule) {
            $rule->text = $rule->name;
        }

        return $grammar_rules;
    }    
    
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function getPrimaryGrammarRulesByAjax(Dictionary $dictionary, $search)
    {
        switch ($search) {
            case 'undefined':
            case null:
                $grammar_rules = GrammarRule::where("dictionary_id", $dictionary->id)
                                            ->with("dictionary")
                                            ->get();
            break;
            default:
                $grammar_rules = GrammarRule::where("dictionary_id", $dictionary->id)
                                            ->where("name", "like", "%$search%")
                                            ->where("primary_rule", 1)
                                            ->with("dictionary")
                                            ->get();
            break;
        }
        foreach ($grammar_rules as $rule) {
            $rule->text = $rule->name;
        }

        return $grammar_rules;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function getGrammarByAjax(Dictionary $dictionary, $type = "sub_rules", $search = "undefined")
    {
        switch ($type) {
            case 'sub_rules':
                if($search == "undefined" or $search == null){
                    $grammar_rules = GrammarRule::where("dictionary_id", $dictionary->id)
                    ->where("primary_rule", 0)
                    ->with("main_rule")
                    ->get();
                }else{
                    $grammar_rules = GrammarRule::where("dictionary_id", $dictionary->id)
                    ->where("primary_rule", 0)
                    ->where("name", "like", "%$search%")
                    ->with("main_rule")
                    ->get();
                }
                
            break;
            case 'primary_rules':
                if($search == "undefined" or $search == null){
                    $grammar_rules = GrammarRule::where("dictionary_id", $dictionary->id)
                    ->where("primary_rule", 1)
                    ->with("main_rule")
                    ->get();
                }else{
                    $grammar_rules = GrammarRule::where("dictionary_id", $dictionary->id)
                    ->where("primary_rule", 1)
                    ->where("name", "like", "%$search%")
                    ->with("main_rule")
                    ->get();
                }
            break;
            
            default:
                if($search == "undefined" or $search == null){
                    $grammar_rules = GrammarRule::where("dictionary_id", $dictionary->id)
                    ->with("main_rule")
                    ->get();
                }else{
                    $grammar_rules = GrammarRule::where("dictionary_id", $dictionary->id)
                    ->where("name", "like", "%$search%")
                    ->with("main_rule")
                    ->get();
                }
            break;
        }

        foreach ($grammar_rules as $rule) {
            $rule->text = $rule->name;
        }
        return $grammar_rules;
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
        $hasAbility['extend_dictionaries']      = hasAbility('extend_dictionaries');

        if(!$hasAbility['extend_dictionaries']){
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

        $grammar_rule = new GrammarRule;
        $grammar_rule->name = $request->rule_name;
        $grammar_rule->dictionary_id = $dictionary->id;
        $grammar_rule->primary_rule = $request->primary;
        if($request->primary == 0){
            $grammar_rule->sub_rule_to = $request->primary_rule;
        }
        
        $grammar_rule->save();
        return ["success" => "The proccess was successful."];
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\GrammarRule  $grammarRule
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Dictionary $dictionary, GrammarRule $grammar_rule)
    {
        //check permissions
        $hasAbility['extend_dictionaries']      = hasAbility('extend_dictionaries');

        if(!$hasAbility['extend_dictionaries']){
            abort(403);
        }
        //return ["success" => $grammar_rule->id];
        ############################### <validation-of-the-form-fields> ############################
            $rules = $this->getRules('storeAndUpdate');
            $messages = $this->getMessages('storeAndUpdate');
            $validator = Validator::make($request->all(), $rules,$messages);
            if($validator->fails()){
                return $validator->errors();
            }
            if($request->primary == 0 and $grammar_rule->primary_rule == 1){
                $sub_rules_count = GrammarRule::where("sub_rule_to", $grammar_rule->id)->count();
                if($sub_rules_count > 0){
                    return ["error" => "You can't change this rule primary state before unrelating all it's $sub_rules_count sub rules."];
                }
            }
        ##############################</validation-of-the-form-fields>############################

        $grammar_rule->name = $request->rule_name;
        $grammar_rule->dictionary_id = $dictionary->id;
        $grammar_rule->primary_rule = $request->primary;
        
        if($request->primary == 0){
            $grammar_rule->sub_rule_to = $request->primary_rule;
        }else{
            $grammar_rule->sub_rule_to = null;
        }

        $grammar_rule->save();
        return ["success" => "The proccess was successful."];
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\GrammarRule  $grammarRule
     * @return \Illuminate\Http\Response
     */
    public function destroy(GrammarRule $grammarRule)
    {
        //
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
                $rules = [
                    'rule_name'             => 'required|max:255',
                    'primary'               => 'boolean',
                    'primary_rule'          => "requiredIf:primary,0"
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
                    "primary_rule.requiredIf" => "The \"Sub-rule to\" field is required if the rule is not primary.",
                    "primary.boolean" => "The primary field must be Yes or No.",
                ];
                return $messages;
            break;
        }
        

    }
}
