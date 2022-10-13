<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Http\Request;

class BranchesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function getBranchesAjax($search = "undefined")
    {
        if(!hasAbility("view_branches")){
            return ["error" => "You don't have sufficient permissions to perform this action."];
        }
        if($search == "undefined"){
            $branches = Branch::whereIn("id", auth()->user()->switchable_branches)->get();
        }else{
            $branches = Branch::whereIn("id", auth()->user()->switchable_branches)
                ->where("name", "like", "%$search%")
                ->get();
        }

        
        foreach ($branches as $branch) {
            $branch->text = $branch->name;
        }
        return $branches;
    }

    /**
     * Change user used branch.
     *
     * @return \Illuminate\Http\Response
     */
    public function changeBranch(Branch $branch)
    {
        $user = User::find(session()->get("user"));
        $site_settings = SiteSetting::first();
        //if the branch can be accessed by the user
        if(in_array($branch->id, $user->switchable_branches)){
            session()->put("used_branch", $branch->id);
            $user->used_branch = $branch->id;
            $user->save();
            return redirect()->back();
        }

        //if the branch cannot be accessed by the user, the default branch will be used
        if(!session()->has("used_branch")){
            session()->put("used_branch", $site_settings->default_branch);
            $user->used_branch = $site_settings->default_branch;
            $user->save();
        }
        
        return redirect()->back();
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
     * @param  \App\Models\Branch  $branch
     * @return \Illuminate\Http\Response
     */
    public function show(Branch $branch)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Branch  $branch
     * @return \Illuminate\Http\Response
     */
    public function edit(Branch $branch)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Branch  $branch
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Branch $branch)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Branch  $branch
     * @return \Illuminate\Http\Response
     */
    public function destroy(Branch $branch)
    {
        //
    }
}
