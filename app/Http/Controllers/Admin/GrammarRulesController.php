<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GrammarRule;
use Illuminate\Http\Request;

class GrammarRulesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //check if the user has the ability to edit dictionaries
        $permissions = [
            'edit_dictionaries',
            'extend_dictionaries',
        ];
        $hasAbility['edit_dictionaries']=hasAbility($permissions, "get_all");
        if (!$hasAbility['extend_dictionaries'] && !$hasAbility['extend_dictionaries']){
            return ["error" => "You don't have sufficient permissions to perform this action"];
        }
        return view('cp.grammar.viewGrammarRules', compact('hasAbility'));
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function getSubGrammarRulesByAjax($search)
    {
        switch ($search) {
            case 'undefined':
            case null:
                $grammar_rules = GrammarRule::with("dictionary")->get();
            break;
            default:
                $grammar_rules = GrammarRule::where("name", "like", "%$search%")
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
     * @param  \App\Models\GrammarRule  $grammarRule
     * @return \Illuminate\Http\Response
     */
    public function show(GrammarRule $grammarRule)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\GrammarRule  $grammarRule
     * @return \Illuminate\Http\Response
     */
    public function edit(GrammarRule $grammarRule)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\GrammarRule  $grammarRule
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, GrammarRule $grammarRule)
    {
        //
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
}
