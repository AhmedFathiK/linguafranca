<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SiteSettingsController extends Controller
{
    public $site_settings;
    public function __construct()
    {
        $this->site_settings = SiteSetting::first();
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //check if the user has the ability to edit any courses
        if (!hasAbility(['update_site_settings'])){
            abort(403);
        }
        $site_settings = $this->site_settings;
        //load roles relations
        $site_settings->instructors_role;
        $site_settings->students_role;
        $site_settings->leads_role;
        return view('cp.settings.siteSettings', compact('site_settings'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\SiteSetting  $siteSetting
     * @return \Illuminate\Http\Response
     */
    public function updateGeneralSettings(Request $request, SiteSetting $siteSetting)
    {
        //check if the user has the ability to update settings
        if(!hasAbility("update_site_settings")){
            abort(403);
        }
        try{
            ############################### <validation of the form fields> ############################
            $rules = $this->getRules('general_settings');
            $messages = $this->getMessages('general_settings');
            $validator = Validator::make($request->all(), $rules,$messages);
            if($validator->fails()){
                return $validator->errors();
            }
            ##############################</validation of the form fields>############################

            ############################## <Updating_the_settings> ################################
            $settings                   = $this->site_settings;
            $settings->name             = $request->site_name;
            $settings->description      = $request->site_description;
            $settings->allow_register   = $request->allow_register;
            $settings->save();
            ############################# </Updating_the_settings> #################################

            return ["success"=> "Settings were updated successfully."];
        }catch(\Exception $ex){
            //return ["error"=> $ex->getMessage()];
            return ["error"=> "Something went wrong."];
        }
    }    
    
    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\SiteSetting  $siteSetting
     * @return \Illuminate\Http\Response
     */
    public function updateFinancials(Request $request, SiteSetting $siteSetting)
    {
        //check if the user has the ability to update settings
        if(!hasAbility("update_site_settings")){
            abort(403);
        }
        try{
            ############################### <validation of the form fields> ############################
            $rules = $this->getRules('financials');
            $messages = $this->getMessages('financials');
            $validator = Validator::make($request->all(), $rules,$messages);
            if($validator->fails()){
                return $validator->errors();
            }
            ##############################</validation of the form fields>############################
            
            ############################## <Updating_the_settings> ################################
            $settings                               = $this->site_settings;
            $settings->change_group_price           = $request->group_change_price;
            $settings->change_level_price           = $request->level_change_price;
            $settings->day_postpone_price           = $request->student_day_postpone_price;
            $settings->change_course_branch_price   = $request->change_course_branch_price;
            $settings->currency_to_coins            = $request->currency_to_coins;
            $settings->save();
            ############################# </Updating_the_settings> #################################

            return ["success"=> "Settings were updated successfully."];
        }catch(\Exception $ex){
            return ["error"=> $ex->getMessage()];
            return ["error"=> "Something went wrong."];
        }
    }    
    
    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\SiteSetting  $siteSetting
     * @return \Illuminate\Http\Response
     */
    public function updateFundamentalRoles(Request $request, SiteSetting $siteSetting)
    {
        //check if the user has the ability to update settings
        if(!hasAbility("update_site_settings")){
            abort(403);
        }
        try{
            ############################### <validation of the form fields> ############################
            $rules = $this->getRules('fundamental_roles');
            $messages = $this->getMessages('fundamental_roles');
            $validator = Validator::make($request->all(), $rules,$messages);
            if($validator->fails()){
                return $validator->errors();
            }

            //check if the user messed up with the form to choose superior or equal roles
            $selected_roles = [
                $request->instructors_role,
                $request->students_role,
                $request->leads_role,
                $request->sales_employees_role,
            ];
            $selected_roles_data = Role::whereIn('id', $selected_roles)->get();
            foreach ($selected_roles_data as $selected_role_data) {
                if($selected_role_data->authority <= userDetails('logged', "role")['authority']){
                    return ["error"=> $selected_role_data->name . " is a superior or an equal role to yours."];
                }
            }
            //check if the user chose the same role for more than one field
            if(count($selected_roles) > count($selected_roles_data)){
                return ["error"=> "You can't choose the same role for 2 or more fields."];
            }
            ##############################</validation of the form fields>############################
            
            ############################## <Updating_the_settings> ################################
            $settings                           = $this->site_settings;
            $settings->instructors_role_id      = $request->instructors_role;
            $settings->students_role_id         = $request->students_role;
            $settings->leads_role_id            = $request->leads_role;
            $settings->sales_employees_role_id  = $request->sales_employees_role;
            $settings->save();
            ############################# </Updating_the_settings> #################################

            return ["success"=> "Settings were updated successfully."];
        }catch(\Exception $ex){
            return ["error"=> $ex->getMessage()];
            return ["error"=> "Something went wrong."];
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
            case "general_settings":
                $rules = [
                    'site_name'         =>  'required|max:100',
                    'site_description'  =>  'max:200'
                ];
                return $rules;
            break;
            case "financials":
                $rules = [
                    'group_change_price'            =>  'required|numeric|min:0',
                    'level_change_price'            =>  'required|numeric|min:0',
                    'student_day_postpone_price'    =>  'required|numeric|min:0',
                    'change_course_branch_price'    =>  'required|numeric|min:0',
                    'currency_to_coins'             =>  'required|numeric|min:1',
                ];
                return $rules;
            break;
            case "fundamental_roles":
                $rules = [
                    'instructors_role'          =>  'required|numeric|exists:roles,id',
                    'students_role'             =>  'required|numeric|exists:roles,id',
                    'leads_role'                =>  'required|numeric|exists:roles,id',
                ];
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
            case "general_settings":
                return $messages = [
                    /* 'site_name.required'            => 'Enter the name of the site.',
                    'site_name.min'                 => 'The name must be at least 1 character long.',
                    'site_name.max'                 => 'The name must be maximum 100 characters long.',
                    'site_description.max'          => 'The name must be maximum 100 characters long.', */
                ];
            break;
            default:
                return $messages = [
                    
                ];
            break;
        }
    }
}
