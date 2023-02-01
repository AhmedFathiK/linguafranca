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
use stdClass;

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
        $hasAbility = hasAbility(['view_leads', 'add_leads', 'edit_leads', 'follow_up_leads', 'view_leads_history', 'delete_leads'], 'get_all');

        //check permissions
        if(!$hasAbility['view_leads']){
            abort(403);
        }
        return view("cp.leads.viewLeads",compact('hasAbility', 'site_settings'));
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function showLeadsAjax(Request $request, $type = "")
    {
        //put the abilities in an array in order not to use the function "hasAbility" a lot 
        //and reduce queries especially in loops
        $hasAbility = hasAbility(['view_leads', 'edit_leads'], 'get_all');

        //check permissions
        //check permissions
        if(!$hasAbility['view_leads']){
            return ["error" => "You don't have sufficient permissions to perform this action."];
        }
        $leads_filtered_by_permission_sql = "leads.id > 0";
        //filter leads if the current user doesn't have the ability to edit leads (NOT a Supervisor)
        if(!$hasAbility["edit_leads"]){
            $leads_filtered_by_permission_sql = "leads.sales_employee_id = '". session()->get("user") . "'";
        }

        ####################### Validation ############################
        //check if the user manipulated datatable page length input to get results more than 100 per page
        $length = $request->length;
        if ($length > 100) {
            $length = 100;
        }elseif ($length == -1) {
            $length = PHP_INT_MAX;
        }
        ###################### End Validation #########################

        ####################### Orderd Info ###########################
        //default order direction 
        $order_dir = "asc";
        switch ($request->order[0]["column"]) {
            case '2':
                $order_by_field = 'CONCAT_WS(" ", leads.first_name, leads.surname)';
                break;
            case '3':
                $order_by_field = "leads.state";
                break;
            case '4':
                $order_by_field = "leads.phone1";
                break;
            case '5':
                $order_by_field = 'leads.courses_ids';
                break;
            case '6':
                $order_by_field = 'CONCAT_WS(" ", users.first_name, users.surname)';
            break;
            case '7':
                $order_by_field = "leads.last_contacted_at";
            break;
            case '8':
                $order_by_field = "leads.created_at";
            break; 
            case '9':
                $order_by_field = "leads.done_date";
            break;
            default:
                $order_by_field = "leads.id";
            break;
        }
        //change default order direction if datatable sent a direction value
        if ($request->order[0] and $request->order[0]["dir"]) {
            $order_dir = $request->order[0]["dir"];
        }
        ###################### End Order Info #########################

        ###################### Type Info #########################
        switch ($type) {
            case 'archived':
                $type_search = "leads.archived = '1'";
            break;

            case 'ongoing':
                $type_search = "leads.archived = '0'";
            break;

            default:
                $type_search = "leads.id != '0'";//to get all leads
            break;
        }
        ###################### End Type Info #####################

        #################  <leads_Page_with_filter> #####################
        $global_search_value = $request->search["value"];
        $fullname_search = $request->columns[2]["search"]["value"] .'%';
        $state_search = $request->columns[3]["search"]["value"] .'%';
        $phone1_search = $request->columns[4]["search"]["value"] .'%';
        if($request->columns[5]["search"]["value"]){
            $courses_ids_search = '%"' . $request->columns[5]["search"]["value"] .'"%';
        }else{
            $courses_ids_search = '%%';
        }
        
        $sales_employee_search = $request->columns[6]["search"]["value"] .'%';
        $last_contacted_at_search = $request->columns[7]["search"]["value"] .'%';
        $created_at_search = $request->columns[8]["search"]["value"] .'%';
        $done_date_search = $request->columns[9]["search"]["value"] .'%';
        $filtered_leads = Lead::select("users.first_name as sales_first_name", "users.surname as sales_surname", "leads.first_name", "leads.surname", "leads.id", "leads.phone1", "leads.state", "leads.courses_ids", "leads.national_id", "leads.university", "leads.faculty", "leads.address", "leads.sales_employee_id", "leads.done_date", "leads.created_at", "leads.last_contacted_at")
            ->leftJoin("users", "users.id", "=", "leads.sales_employee_id")
            ->where(function ($query) use ($global_search_value) {
                $query->where(DB::raw('CONCAT_WS(" ", leads.first_name, leads.surname)'), "like", "%$global_search_value%")
                    ->orWhere(DB::raw('leads.state'), "like", "%$global_search_value%")
                    ->orWhere(DB::raw('leads.phone1'), "like", "%$global_search_value%")
                    ->orWhere(DB::raw('leads.courses_ids'), "like", "%$global_search_value%")
                    ->orWhere(DB::raw('leads.national_id'), "like", "%$global_search_value%")
                    ->orWhere(DB::raw('leads.university'), "like", "%$global_search_value%")
                    ->orWhere(DB::raw('leads.faculty'), "like", "%$global_search_value%")
                    ->orWhere(DB::raw('leads.address'), "like", "%$global_search_value%")
                    ->orWhere(DB::raw('leads.done_date'), "like", "%$global_search_value%")
                    ->orWhere(DB::raw('leads.created_at'), "like", "%$global_search_value%")
                    ->orWhere(DB::raw('leads.last_contacted_at'), "like", "%$global_search_value%");
            })
            ->whereRaw("COALESCE(CONCAT_WS(' ', leads.first_name, leads.surname), '') like ?", [$fullname_search])
            ->whereRaw("COALESCE(CONCAT_WS(' ', users.first_name, users.surname), '') like ?", [$sales_employee_search])
            ->WhereRaw("COALESCE(leads.state, '') like ?", [$state_search])
            ->whereRaw("COALESCE(leads.phone1, '') like ?", [$phone1_search])
            ->whereRaw("COALESCE(leads.courses_ids, '') like ?", [$courses_ids_search])
            ->whereRaw("COALESCE(leads.last_contacted_at, '') like ?", [$last_contacted_at_search])
            ->whereRaw("COALESCE(leads.done_date, '') like ?", [$done_date_search])
            ->whereRaw("COALESCE(leads.created_at, '') like ?", [$created_at_search])
            ->whereRaw("$leads_filtered_by_permission_sql")
            ->whereRaw("$type_search")
            ->with("sales_employee:id,first_name,surname")
            ->skip($request->start)
            ->take($length)
            ->orderByRaw("$order_by_field $order_dir")
            ->get();
            $filtered_leads->append('courses');
        #################  </leads_Page_with_filter> #################
        
        ################# <pagination_info> ##########################
        $total_leads_count = Lead::count();

        $filtered_leads_count = Lead::select("users.first_name as sales_first_name", "users.surname as sales_surname", "leads.first_name", "leads.surname", "leads.id", "leads.phone1", "leads.state", "leads.courses_ids", "leads.national_id", "leads.university", "leads.faculty", "leads.address", "leads.sales_employee_id", "leads.done_date", "leads.created_at", "leads.last_contacted_at")
        ->leftJoin("users as sales_employee_info", "sales_employee_info.id", "=", "leads.sales_employee_id")
        ->where(function ($query) use ($global_search_value) {
            $query->where(DB::raw('CONCAT_WS(" ", leads.first_name, leads.surname)'), "like", "%$global_search_value%")
                ->orWhere(DB::raw('leads.state'), "like", "%$global_search_value%")
                ->orWhere(DB::raw('leads.phone1'), "like", "%$global_search_value%")
                ->orWhere(DB::raw('leads.courses_ids'), "like", "%$global_search_value%")
                ->orWhere(DB::raw('leads.national_id'), "like", "%$global_search_value%")
                ->orWhere(DB::raw('leads.university'), "like", "%$global_search_value%")
                ->orWhere(DB::raw('leads.faculty'), "like", "%$global_search_value%")
                ->orWhere(DB::raw('leads.address'), "like", "%$global_search_value%")
                ->orWhere(DB::raw('leads.done_date'), "like", "%$global_search_value%")
                ->orWhere(DB::raw('leads.created_at'), "like", "%$global_search_value%")
                ->orWhere(DB::raw('leads.last_contacted_at'), "like", "%$global_search_value%");
        })
        ->whereRaw("COALESCE(CONCAT_WS(' ', leads.first_name, leads.surname), '') like ?", [$fullname_search])
            ->whereRaw("COALESCE(CONCAT_WS(' ', sales_employee_info.first_name, sales_employee_info.surname), '') like ?", [$sales_employee_search])
            ->WhereRaw("COALESCE(leads.state, '') like ?", [$state_search])
            ->whereRaw("COALESCE(leads.phone1, '') like ?", [$phone1_search])
            ->whereRaw("COALESCE(leads.courses_ids, '') like ?", [$courses_ids_search])
            ->whereRaw("COALESCE(leads.last_contacted_at, '') like ?", [$last_contacted_at_search])
            ->whereRaw("COALESCE(leads.done_date, '') like ?", [$done_date_search])
            ->whereRaw("COALESCE(leads.created_at, '') like ?", [$created_at_search])
            ->whereRaw("$leads_filtered_by_permission_sql")
            ->whereRaw("$type_search")
        ->orderByRaw("$order_by_field $order_dir")
        ->count();
        ################# </pagination_info> ########################


        $response_for_datatables = new stdClass;
        $response_for_datatables->draw = $request->draw;
        $response_for_datatables->recordsTotal = $total_leads_count;
        if($filtered_leads_count == $total_leads_count){
            $response_for_datatables->recordsFiltered = $total_leads_count;
        }elseif ($filtered_leads_count < $total_leads_count) {
            $response_for_datatables->recordsFiltered = $filtered_leads_count;
        }else{
            $response_for_datatables->recordsFiltered = $total_leads_count;
        }
        $response_for_datatables->data = $filtered_leads;
        return $response_for_datatables;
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
                        "add_student_link" => route('add.student', ['lead' => $lead->id]),
                        "follow_up_lead_link" => route('follow.up.lead', ['lead' => $lead->id])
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
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function storeRegistrationFormLeads(Request $request)
    {
        ############################### <validation of the form fields> ############################
            
            //check if the main phone number exists to another lead
            if (Lead::where('phone1', $request->phone1)->count() > 0){
                return ["error"=> "يوجد مستخدم أخر بنفس رقم الهاتف الأساسي"];
            }
            //check if the main phone number exists to another user
            if (User::where('phone1', $request->phone1)->count() > 0){
                return ["error"=> "يوجد مستخدم أخر بنفس رقم الهاتف الأساسي"];
            }
            
            //check if the main phone number is the same as the alternative one
            if ( $request->phone1 == $request->phone2){
                return ["error"=> "يجب أن يكون رقم الهاتف البديل مختلف عن رقم الهاتف الأساسي"];
            }
            $messages = $this->getMessages('storeThroughForm');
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
     * Change lead state to dead.
     *
     * @param  \App\Models\Lead  $lead
     * @return \Illuminate\Http\Response
     */
    public function changeStateToDead(Lead $lead)
    {
        ############################### <check_permissions> ############################
        $hasAbility = hasAbility(["follow_up_leads", "edit_leads"], "get_all");
        //check permissions
        if(!$hasAbility['follow_up_leads'] and !$hasAbility['edit_leads']){
            abort(403);
        }

        //it will throw 404 in case the lead is not assigned to the current user (unless a supervisor)
        if(!$hasAbility['edit_leads']){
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
     * Add lead to archive.
     *
     * @param  \App\Models\Lead  $lead
     * @return \Illuminate\Http\Response
     */
    public function switchArchive(Lead $lead)
    {
        ############################### <check_permissions> ############################
        $hasAbility = hasAbility(["follow_up_leads", "edit_leads"], "get_all");
        //check permissions
        if(!$hasAbility['follow_up_leads'] and !$hasAbility['edit_leads']){
            abort(403);
        }

        //it will throw 404 in case the lead is not assigned to the current user (unless a supervisor)
        if(!$hasAbility['edit_leads']){
            if($lead->sales_employee_id != session()->get("user")){
                abort(404);
            }
        }
        ############################### </check_permissions> ############################
        if($lead->archived == 1){
            $lead->archived = 0;
        }else{
            $lead->archived = 1;
        }
        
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
        ########################### <check_permissions> ############################
        $hasAbility = hasAbility(["follow_up_leads", "edit_leads", "view_leads_history"], "get_all");
        //check permissions
        if(!$hasAbility['follow_up_leads'] and !$hasAbility['view_leads_history']){
            abort(403);
        }

        //it will throw 404 in case the lead is not assigned to the current user (unless a supervisor)
        if(!$hasAbility['edit_leads']){
            if (!$hasAbility['view_leads_history']) {//this permission is checked here for people with less superiority
                if (!$hasAbility['follow_up_leads']) {//this permission is checked here for people with less superiority
                    abort(403);
                }else{
                    if($lead->sales_employee_id != session()->get("user")){
                        abort(404);
                    }
                }
                
                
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
        $hasAbility = hasAbility(["follow_up_leads", "edit_leads"], "get_all");
        //check permissions
        if(!$hasAbility['follow_up_leads']){
            return ["error" => "You don't have sufficient permissions to perform this action."];
        }

        //it will throw 404 in case the lead is not assigned to the current user (unless a supervisor)
        if(!$hasAbility['edit_leads']){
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

            if($request->lead_answered){
                $lead->state = "active";
            }
            
            $lead->last_contacted_at = now();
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
        $hasAbility = hasAbility(["follow_up_leads", "view_leads_history", "edit_leads"], "get_all");
        

        //it will throw 404 in case the lead is not assigned to the current user (unless a supervisor)
        if(!$hasAbility['edit_leads']){
            if (!$hasAbility['view_leads_history']) {//this permission is checked here for people with less superiority
                if (!$hasAbility['follow_up_leads']) {//this permission is checked here for people with less superiority
                    return ["error" => "You don't have sufficient permissions to perform this action."];
                }else{
                    if($lead->sales_employee_id != session()->get("user")){
                        return ["error" => "You don't have sufficient permissions to perform this action."];
                    }
                }
                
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

        ############################### <check_permissions> ############################
        //check permissions
        if(!hasAbility('edit_leads')){
            return ["error" => "You don't have sufficient permissions to perform this action."];
        }
        ############################### </check_permissions> ############################

        ############################### <validation of the form fields> ############################
            
            //check if the main phone number exists to another lead
            if (Lead::where('phone1', '=', $request->phone1)->where("id", "!=", $lead->id)->count() > 0){
                return ["error"=> "There is another lead with the same main phone number."];
            }
            //check if the national id exists to another lead
            if (Lead::where('national_id', '=', $request->national_id)->where("id", "!=", $lead->id)->count() > 0 and $request->national_id != null){
                return ["error"=> "There is another lead with the same national ID."];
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
            ############################## <update the lead data> ################################

                $lead->first_name           = $request->first_name;
                $lead->surname              = $request->surname;
                $lead->phone1               = str_replace(" ", "",$request->phone1);
                $lead->phone2               = str_replace(" ", "",$request->phone2);
                $lead->address              = $request->address;
                $lead->university           = $request->university;
                $lead->faculty              = $request->faculty;
                $lead->national_id          = $request->national_id;
                $lead->state                = $request->state;
                if($request->sales_employee){
                    $lead->sales_employee_id    = $request->sales_employee;
                }else{
                    $lead->sales_employee_id    = null;
                }
                
                $lead->courses_ids          = $request->courses;
                $lead->save();
                return ["success" => "The Lead was updated successfully."];
            ############################## </update the user data> ################################
        }catch(\Exception $ex){
            return ["error"=> $ex->getMessage()];
            return ["error"=> "Something went wrong."];
        }
    }

    /**
     * Bulk Update leads.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Lead  $lead
     * @return \Illuminate\Http\Response
     */
    public function bulkUpdate(Request $request)
    {

        ############################### <check_permissions> ############################
        //check permissions
        if(!hasAbility('edit_leads')){
            return ["error" => "You don't have sufficient permissions to perform this action."];
        }
        ############################### </check_permissions> ############################

        ############################### <validation of the form fields> ############################
            $messages = $this->getMessages('bulkUpdate');
            $rules = $this->getRules('bulkUpdate');
            $validator = Validator::make($request->all(), $rules,$messages);
            if($validator->fails()){
                return $validator->errors();
            }
        ##############################</validation of the form fields>############################
        $leads_ids = explode(",", $request->leads);
        $sales_employee_id = null;
        if($request->sales_employee){
            $sales_employee_id    = $request->sales_employee;
        }
        try {
            ############################## <update the lead data> ################################
                
                Lead::whereIn("id", $leads_ids)->update(["sales_employee_id" => $sales_employee_id, "state"=> $request->state]);
                return ["success" => "The Lead was updated successfully."];
            ############################## </update the user data> ################################
        }catch(\Exception $ex){
            return ["error"=> $ex->getMessage()];
            return ["error"=> "Something went wrong."];
        }
    }

        /**
     * Bulk Update leads.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Lead  $lead
     * @return \Illuminate\Http\Response
     */
    public function bulkChangeLeadsToDead(Request $request)
    {
        $leads_ids = explode(",", $request->leads);
        ############################### <check_permissions> ############################
        $hasAbility = hasAbility(["follow_up_leads", "edit_leads"], "get_all");
        //check permissions
        if(!$hasAbility['follow_up_leads'] and !$hasAbility['edit_leads']){
            abort(403);
        }
        
        //it will throw 404 in case the lead is not assigned to the current user (unless a supervisor with edit_leads permission)
        if(!$hasAbility['edit_leads']){
            //get the number of $leads_ids that belong to the current user
            $leads_count = Lead::whereIn("id", $leads_ids)->where("sales_employee_id", session()->get("user"))->count();
            
            //if the two numbers don't match, there are one or more leads_ids that
            // are not assigned to the current user who is not a supervisor with edit_leads permission
            if($leads_count != count($leads_ids)){
                return ["There are leads that are not assigned to you."];
            }
        }
        ############################### </check_permissions> ############################

        try {
            ############################## <update the lead data> ################################
                
                Lead::whereIn("id", $leads_ids)->update(["state"=> "dead"]);
                return ["success" => "The Lead was updated successfully."];
            ############################## </update the user data> ################################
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
    public function destroy(Request $request, Lead $lead)
    {
        ############################### <check_permissions> ############################
        //check permissions
        if(!hasAbility('delete_leads')){
            return ["error" => "You don't have sufficient permissions to perform this action."];
        }
        ############################### </check_permissions> ############################
        $rules = $this->getRules("delete");
        $messages= [];
        $validator = validator::make($request->all(),$rules,$messages);
        if($validator->fails()){
            return $validator->errors();
        }

        //check user's password confirmation
        $userData =  user::findOrFail(session()->get("user"));
        if (!$userData) return ["error"=> "Your account seems to be deleted."];
        //if the password is correct, check if the user is suspended
        if (Hash::check($request->password, $userData->password)){
            if($userData->suspended){
                return ["error"=> "Your account is suspended."];
            }
        }else{
            return ["error"=> "Wrong Password."];
        }
        try {
            DB::transaction( function () use($lead)
            {
                LeadsFollowUp::where("lead_id", $lead->id)->delete();
                $lead->delete();
            });
            return ["success" => "Lead deleted successfully."];
        } catch (\Exception $ex) {
            //return ['error' => $ex->getMessage()];
            return ['error' => 'Something went wrong.'];
        }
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
                        'surname'           => 'required|min:1|max:50',
                        'phone1'            => 'required|numeric',
                        'phone2'            => 'nullable|numeric',
                        'address'           => 'max:255',
                        'university'        => 'max:255',
                        'faculty'           => 'max:255',
                        'national_id'       => 'max:255',
                        'state'             => [Rule::in(["new", "active", "dead", "done"])],
                        'sales_employee'    => [
                            Rule::exists('users', 'id')->where(function($query){
                                $query->where('role_id', $this->site_settings->sales_employees_role_id);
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
            case "bulkUpdate":
                $rules = [
                        'state'             => [Rule::in(["new", "active", "dead", "done"])],
                        'sales_employee'    => [
                            Rule::exists('users', 'id')->where(function($query){
                                $query->where('role_id', $this->site_settings->sales_employees_role_id);
                            })
                        ],
                ];
                return $rules;
            break;
            case "delete":
                $rules = [
                    'password'   => 'required'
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
                    'first_name.min'        => 'The first name should be at least 1 character.',
                    'first_name.max'        => 'The first name should be maximum 20 characters.',
                    'surname.required'      => 'Please enter the surname.',
                    'surname.min'           => 'The surname should be at least 1 character.',
                    'surname.max'           => 'The surname should be maximum 50 characters.',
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
            case "bulkUpdate":
                return $messages = [
                    'sales_employee.exists' => "The selected employee either doesn't exist or isn't a sales employee.",
                    'state.exists'          => "The selected employee either doesn't exist or isn't a sales employee.",
                ];
            break;
            case "storeThroughForm":
                return $messages = [
                    'first_name.required'   => 'من فضلك أدخل إسمك الأول',
                    'first_name.max'        => 'يجب أن لا يكون إسم الأول مكون من أكثر من 20 حرف.',
                    'surname.required'      => 'من فضلك أدخل إسم العائلة (باقي اسمك)',
                    'surname.max'           => 'يجب أن لا يتخطى إسم العائلة 50 حرف.',
                    'phone1.required'       => "من فضلك أدخل رقم الهاتف الأساسي للتواصل.",
                    'phone1.numeric'        => "رقم الهاتف الأساسي غير صحيح.", 
                    'phone2.numeric'        => "رقم الهاتف البديل غير صحيح.", 
                    'courses.required'      => "يجب إختيار الكورسات المطلوب الإستعلام عنها.", 
                    'courses.array'         => "1يوجد خطأ بحقل الكورسات المطلوب الإستعلام عنها. من فضلك أعد تحميل الصفحة.", 
                    'courses.exists'         => "2يوجد خطأ بحقل الكورسات المطلوب الإستعلام عنها. من فضلك أعد تحميل الصفحة.", 
                ];
            break;
        }
        

    }
}
