<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Models\LeadsFollowUp;
use App\Models\SiteSetting;
use App\Models\User;
use App\Models\UsersFollowUp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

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
            //filter leads if the current user is not a supervisor
            if(!$hasAbility["supervise_leads"]){
                $leads   =  Lead::where("sales_employee_id", session()->get("user"))
                ->with("sales_employee:id,first_name,surname")
                
                ->get();
                return $leads->append('courses');
            }
            
            $leads   =  Lead::with("sales_employee:id,first_name,surname")->get();
            return $leads->append('courses');
            
    }

    /**
     * Get lead simple data by phone number for ajax call.
     *
     * @return an array of lead's data
     */
    public function getLeadByPhoneOrName($search)
    {
        $term = trim($search);
        if($term){
            $site_settings = $this->site_settings;
            $leads = Lead::Where(function ($query) use($term)
                            {
                                $query->where('phone1', 'like', "%$term%")
                                ->orWhere(DB::raw('concat(first_name, " ", surname)'), 'like', "%$term%");
                            })
                            ->where("state", "active")
                            ->limit(4)
                            ->get();
            $ajax_data=array();
            if(count($leads) > 0){
                foreach ($leads as $lead) {
                    $ajax_data[] = array(
                        "id"=>$lead->id, 
                        "text"=> $lead->fullName,
                        "first_name"=> $lead->first_name,
                        "surname"=> $lead->surname,
                        "phone1"=> $lead->phone1,
                        "phone2" => $lead->phone2,
                        "national_id" => $lead->national_id,
                        "university" => $lead->university,
                        "faculty" => $lead->faculty,
                        "add_student_link" => route('add.student', ['lead' => $lead->id])
                    );
                }
            }
            return json_encode($ajax_data);
        }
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
            
            //check if the main phone number exists to another lead
            if (Lead::where('phone1', '=', $request->phone1)->count() > 0){
                return ["error"=> "There is another lead with the same main phone number."];
            }
            //check if the main phone number exists to another user
            if (User::where('phone1', '=', $request->phone1)->count() > 0){
                return ["error"=> "There is another lead with the same main phone number."];
            }
            //check if the national id exists to another lead
            if (Lead::where('national_id', '=', $request->national_id)->count() > 0 and $request->national_id != null){
                return ["error"=> "There is another lead with the same national ID."];
            }
            //check if the national id exists to another user
            if (User::where('national_id', $request->national_id)->count() > 0 and $request->national_id != null){
                return ["error"=> "There is another lead with the same main phone number."];
            }
            //check if the main phone number is the same as the alternative one
            if ( $request->phone1 == $request->phone2){
                return ["error"=> "The main phone number should be different from the alternative one."];
            }
            $messages = $this->getMessages('storeAndUpdate');
            $rules = $this->getRules('storeAndUpdate');
            $validator = Validator::make($request->all(), $rules,$messages);
            if($validator->fails()){
                return $validator->errors();
            }
        ##############################</validation of the form fields>############################
        try {
            ############################## <inserting the lead data> ################################
                $lead= new Lead;
                $lead->first_name           = $request->first_name;
                $lead->surname              = $request->surname;
                $lead->phone1               = str_replace(" ", "",$request->phone1);
                $lead->phone2               = str_replace(" ", "",$request->phone2);
                $lead->address              = $request->address;
                $lead->university           = $request->university;
                $lead->faculty              = $request->faculty;
                $lead->national_id          = $request->national_id;
                $lead->state                = "new";
                $lead->sales_employee_id    = $request->sales_employee;
                $lead->courses_ids          = $request->courses;
                $lead->save();
                return ["success" => "The Lead was created successfully."];
            ############################## </inserting the lead data> ################################
        }catch(\Exception $ex){
            return ["error"=> $ex->getMessage()];
            return ["error"=> "Something went wrong."];
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Lead  $lead
     * @return \Illuminate\Http\Response
     */
    public function changeStateToDead(Lead $lead)
    {
        ############################### <check_permissions> ############################
        $hasAbility = hasAbility(["follow_up_leads", "supervise_leads"], "get_all");
        //check permissions
        if(!$hasAbility['follow_up_leads'] and !$hasAbility['supervise_leads']){
            abort(403);
        }

        //it will throw 404 in case the lead is not assigned to the current user (unless a supervisor)
        if(!$hasAbility['supervise_leads']){
            if($lead->sales_employee_id != session()->get("user")){
                abort(404);
            }
        }
        ############################### </check_permissions> ############################

        $lead->state = "dead";
        try {
            $lead->save();
        } catch (\Exception $ex) {
            return ["error" => "Something went wrong."];
        }
        
        return redirect()->back();
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Lead  $lead
     * @return \Illuminate\Http\Response
     */
    public function followUp(Lead $lead)
    {
        ############################### <check_permissions> ############################
        $hasAbility = hasAbility(["follow_up_leads", "supervise_leads"], "get_all");
        //check permissions
        if(!$hasAbility['follow_up_leads'] and !$hasAbility['supervise_leads']){
            abort(403);
        }

        //it will throw 404 in case the lead is not assigned to the current user (unless a supervisor)
        if(!$hasAbility['supervise_leads']){
            if($lead->sales_employee_id != session()->get("user")){
                abort(404);
            }
        }
        ############################### </check_permissions> ############################

        return view("cp.leads.followUpLeads", compact("lead", "hasAbility"));
    }

    /**
     * Add lead follow up activity.
     *
     * @return an array of user's data
     */
    public function addLeadActivity(Request $request, Lead $lead)
    {
        ############################### <check_permissions> ############################
        $hasAbility = hasAbility(["follow_up_leads", "supervise_leads"], "get_all");
        //check permissions
        if(!$hasAbility['follow_up_leads'] and !$hasAbility['supervise_leads']){
            return ["error" => "You don't have sufficient permissions to perform this action."];
        }

        //it will throw 404 in case the lead is not assigned to the current user (unless a supervisor)
        if(!$hasAbility['supervise_leads']){
            if($lead->sales_employee_id != session()->get("user")){
                return ["error" => "You don't have sufficient permissions to perform this action."];
            }
        }
        ############################### </check_permissions> ############################

        ############################### <validation of the form fields> ############################
            $rules = $this->getRules('follow_up');
            $messages = $this->getMessages('follow_up');
            $validator = Validator::make($request->all(), $rules,$messages);
            if($validator->fails()){
                return $validator->errors();
            }
            if($lead->state == "done"){
                return ["error"=> "This lead is done. To follow the user, go to student options"];
            }
        ##############################</validation of the form fields>############################
        try {
            $follow_up = new LeadsFollowUp;
            $follow_up->lead_id = $lead->id;
            $follow_up->communication_type = $request->communication_type;
            $follow_up->type = $request->activity_type;
            $follow_up->notes = $request->notes;
            $follow_up->creator_id = session()->get('user');
            $follow_up->save();

            $lead->state = "active";
            $lead->save();
            return ["success" => "Added Successfully!"];
        } catch (\Exception $ex) {
            return ["error"=> $ex->getMessage()];
            return ["error"=> "Something went wrong."];
        }
        
    }
    
    /**
     * Add lead follow up activity.
     *
     * @return an array of user's data
     */
    public function showReportAjax(Lead $lead)
    {
        ############################### <check_permissions> ############################
        $hasAbility = hasAbility(["follow_up_leads", "supervise_leads"], "get_all");
        //check permissions
        if(!$hasAbility['follow_up_leads'] and !$hasAbility['supervise_leads']){
            return ["error" => "You don't have sufficient permissions to perform this action."];
        }

        //it will throw 404 in case the lead is not assigned to the current user (unless a supervisor)
        if(!$hasAbility['supervise_leads']){
            if($lead->sales_employee_id != session()->get("user")){
                return ["error" => "You don't have sufficient permissions to perform this action."];
            }
        }
        ############################### </check_permissions> ############################

        return LeadsFollowUp::where("lead_id", $lead->id)->with("creator")->get();
        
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
        ############################### <validation of the form fields> ############################
            
            //check if the main phone number exists to another lead
            if (Lead::where('phone1', '=', $request->phone1)->where("id", "!=", $lead->id)->count() > 0){
                return ["error"=> "There is another lead with the same main phone number."];
            }
            //check if the main phone number exists to another user
            if (User::where('phone1', '=', $request->phone1)->count() > 0){
                return ["error"=> "There is another lead with the same main phone number."];
            }
            //check if the national id exists to another lead
            if (Lead::where('national_id', '=', $request->national_id)->count() > 0 and $request->national_id != null){
                return ["error"=> "There is another lead with the same national ID."];
            }
            //check if the national id exists to another user
            if (User::where('national_id', $request->national_id)->count() > 0 and $request->national_id != null){
                return ["error"=> "There is another lead with the same main phone number."];
            }

            //check if the main phone number is the same as the alternative one
            if ( $request->phone1 == $request->phone2){
                return ["error"=> "The main phone number should be different from the alternative one."];
            }
            $messages = $this->getMessages('storeAndUpdate');
            $rules = $this->getRules('storeAndUpdate');
            $validator = Validator::make($request->all(), $rules,$messages);
            if($validator->fails()){
                return $validator->errors();
            }
        ##############################</validation of the form fields>############################
        try {
            ############################## <inserting the user data> ################################

                $lead->first_name           = $request->first_name;
                $lead->surname              = $request->surname;
                $lead->phone1               = str_replace(" ", "",$request->phone1);
                $lead->phone2               = str_replace(" ", "",$request->phone2);
                $lead->address              = $request->address;
                $lead->university           = $request->university;
                $lead->faculty              = $request->faculty;
                $lead->national_id          = $request->national_id;
                $lead->state                = $request->state;
                $lead->sales_employee_id    = $request->sales_employee;
                $lead->courses_ids          = $request->courses;
                $lead->save();
                return ["success" => "The Lead was updated successfully."];
            ############################## </inserting the user data> ################################
        }catch(\Exception $ex){
            return ["error"=> $ex->getMessage()];
            return ["error"=> "Something went wrong."];
        }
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

        /**
     * Get the forms validation rules by method name.
     *
     * @param    $methodName
     * @return \Illuminate\Http\Response
     */
    protected function getRules($methodName, $info = array())
    {
        switch($methodName){
            case "follow_up":
                $comm_types = [
                    'phone_call',
                    'email',
                    'facebook',
                    'whastapp',
                    'other'
                ];
                $activities_types = [
                    'first_contact',
                    'follow_up',
                    'report',
                    'other'
                ];
                $rules = [
                    'communication_type'  => ["required", Rule::in($comm_types)],
                    'activity_type'  => ["required", Rule::in($activities_types)],
                    'notes'     => 'required',
                ];
                return $rules;
            break;
            case "storeAndUpdate":
                $rules = [
                        'first_name'        => 'required|min:1|max:20',
                        'surname'           => 'required|min:1|max:20',
                        'phone1'            => 'required|numeric',
                        'phone2'            => 'nullable|numeric',
                        'address'           => 'max:255',
                        'university'        => 'max:255',
                        'faculty'           => 'max:255',
                        'national_id'       => 'max:255',
                        'state'             => [Rule::in(["new", "active", "dead"])],
                        'sales_employee'    => [
                            Rule::exists('users', 'id')->where(function($query){
                                $query->where('role_id', '=', $this->site_settings->sales_employees_role_id);
                            })
                        ],
                        'courses'    => [ "required",
                            "array",
                            Rule::exists('courses', 'id')->where(function($query){
                                $query->where('state', "Completed");
                            })
                        ],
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
    protected function getMessages($methodName)
    {
        switch($methodName){
            case "follow_up":
                return $messages = [
                    
                ];
            break;
            case "storeAndUpdate":
                return $messages = [
                    'first_name.required'   => 'Please enter the first name.',
                    'first_name.min'        => 'The first name should be at least 3 characters.',
                    'first_name.max'        => 'The first name should be maximum 20 characters.',
                    'surname.required'      => 'Please enter the surname.',
                    'surname.min'           => 'The surname should be at least 3 characters.',
                    'surname.max'           => 'The surname should be maximum 20 characters.',
                    'address.required'      => "Please enter the address",
                    'address.max'           => "The address should be maximum 255 characters.",
                    'phone1.required'       => "Please enter the main phone number.",
                    'phone1.numeric'        => "The main phone number is invalid.", 
                    'phone2.numeric'        => "The alternative phone number is invalid.", 
                    'university.max'        => "The university's name is too long.",   
                    'faculty.max'           => "The faculty's name is too long.",
                    'national_id.max'       => "The national id is too long.",
                    'sales_employee.exists' => "The selected employee either doesn't exist or isn't a sales employee.",
                    'state.exists'          => "The selected employee either doesn't exist or isn't a sales employee.",
                ];
            break;
        }
        

    }
}
