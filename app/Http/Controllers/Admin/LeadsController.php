<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

class LeadsController extends Controller
{
    protected $site_settings;
    public function __construct(){
        $this->site_settings = SiteSetting::first();
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //get site settings
        $site_settings = $this->site_settings;
    
        //put the abilities in an array in order not to use the function "hasAbility" a lot 
        //and reduce queries especially in loops
        $hasAbility = hasAbility(['follow_up_leads', 'supervise_leads'], 'get_all');

        //check permissions
        if(!$hasAbility['follow_up_leads'] and !$hasAbility['supervise_leads']){
            abort(403);
        }
        return view("cp.leads.viewLeads",compact('hasAbility', 'site_settings'));
    }

        /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function showLeadsAjax()
    {
            //put the abilities in an array in order not to use the function "hasAbility" a lot 
            //and reduce queries especially in loops
            $hasAbility = hasAbility(['follow_up_leads', 'supervise_leads'], 'get_all');

            //check permissions
            if(!$hasAbility['follow_up_leads'] and !$hasAbility['supervise_leads']){
                abort(403);
            }
            $leads   =  Lead::with("sales_employee:id,first_name,surname")->get();
            return $leads;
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
     * @param  \App\Models\Lead  $lead
     * @return \Illuminate\Http\Response
     */
    public function show(Lead $lead)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Lead  $lead
     * @return \Illuminate\Http\Response
     */
    public function edit(Lead $lead)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Lead  $lead
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Lead $lead)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Lead  $lead
     * @return \Illuminate\Http\Response
     */
    public function destroy(Lead $lead)
    {
        //
    }
}
