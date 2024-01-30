<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CoursesPackage;
use App\Models\Receipt;
use App\Models\SiteSetting;
use App\Models\User;
use App\Models\Voucher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class VouchersController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $hasAbility = hasAbility(["view_vouchers", "add_vouchers", "edit_vouchers", "delete_vouchers"], "get_all");
        if(!$hasAbility['view_vouchers']){
            abort(403);
        }
        return view("cp.vouchers.viewVouchers", compact(['hasAbility']));
    }

    /**
     * Show the vouchers by ajax.
     *
     * @return \Illuminate\Http\Response
     */
    public function viewVouchersAjax()
    {
        $hasAbility = hasAbility("view_vouchers");
        if(!$hasAbility){
            abort(403);
        }
        return $vouchers = Voucher::with("course:id,name")
                                ->with("targeted_user:id,first_name,surname")
                                ->get();
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        if (!hasAbility("add_vouchers")){
            abort(403);
        }
        if($request->discount <= 0){
            return ["error" => "Discount cannot be less than 1"];
        }
        ############################### <validation of the form fields> ############################
        $rules = $this->getRules('storeAndUpdate');
        $messages = $this->getMessages('storeAndUpdate');
        $validator = Validator::make($request->all(), $rules,$messages);
        if($validator->fails()){
            return $validator->errors();
        }
        ##############################</validation of the form fields>############################
        
        $voucher = new Voucher;
        $voucher->code = $request->code;
        $voucher->course_id = $request->course;
        $voucher->discount = $request->discount;
        $voucher->discount_type = $request->discount_type;
        $voucher->rounding_type = $request->rounding_type;
        $voucher->type = $request->type;

        // check the type of the voucher to store only the needed fields
        switch ($voucher->type) {
            case 'student':
                $site_settings = SiteSetting::first();
                $student = User::where("id", $request->student)
                ->where("role_id", $site_settings->students_role_id)
                ->first();
                if($student){
                    $voucher->targeted_user = $request->student;
                }else{
                    return ["error" => "Student/Lead Not Found"];
                }

            break;
            case 'max_usage':
                if($request->max_usage < $voucher->times_used){
                    return ["error" => "Max Usage  times cannot be fewer than the used times."];
                }
                $voucher->max_usage = $request->max_usage;
                $voucher->targeted_user = null;
                
            break;
            case 'expiry_date':
                $voucher->expiry_date = $request->expiry_date;
                $voucher->targeted_user = null;
                $voucher->max_usage = 0;
                if(strtotime($request->expiry_date) < time()){
                    return ["error" => "Expiry Date cannot be older than today"];
                }
            break;
            case 'permenant':
                $voucher->targeted_user = null;
                $voucher->max_usage = 0;
            break;
        }
        $voucher->creator_id = session()->get("user");
        $voucher->updated_by = session()->get("user");

        try {
            $voucher->save();
        } catch (\Exception $ex) {
            return ["error"=> $ex->getMessage()];
            return ["error"=> "Something went wrong"];
        }
        return ["success"=> "The voucher has been created successfully."];
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Voucher  $voucher
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Voucher $voucher)
    {
        if (!hasAbility("edit_vouchers")){
            abort(403);
        }
        
        ############################### <validation of the form fields> ############################
        $rules = $this->getRules('storeAndUpdate', ["voucher_id" => $voucher->id]);
        $messages = $this->getMessages('storeAndUpdate');
        $validator = Validator::make($request->all(), $rules,$messages);
        if($validator->fails()){
            return $validator->errors();
        }
        ##############################</validation of the form fields>############################

        $voucher->course_id = $request->course;
        $voucher->discount = $request->discount;
        $voucher->discount_type = $request->discount_type;
        $voucher->rounding_type = $request->rounding_type;
        $voucher->type = $request->type;

        // check the type of the voucher to store only the needed fields
        switch ($voucher->type) {
            case 'student':
                $site_settings = SiteSetting::first();
                $student = User::where("id", $request->student)
                ->where("role_id", $site_settings->students_role_id)
                ->first();
                if($student){
                    $voucher->targeted_user = $request->student;
                }else{
                    return ["error" => "Student/Lead Not Found"];
                }

            break;
            case 'max_usage':
                if($request->max_usage <= 0){
                    return ["error" => "Max Usage cannot be less than 1"];
                }
                if($request->max_usage < $voucher->times_used){
                    return ["error" => "Max Usage  times cannot be fewer than the used times."];
                }
                $voucher->max_usage = $request->max_usage;
                $voucher->targeted_user = null;
                
            break;
            case 'expiry_date':
                $voucher->expiry_date = $request->expiry_date;
                $voucher->targeted_user = null;
                $voucher->max_usage = 0;
                if(strtotime($request->expiry_date) < time()){
                    return ["error" => "Expiry Date cannot be older than today"];
                }
            break;
            case 'permenant':
                $voucher->targeted_user = null;
                $voucher->max_usage = 0;
            break;
        }
        $voucher->updated_by = session()->get("user");

        try {
            $voucher->save();
        } catch (\Exception $ex) {
            //return ["error" => $ex->getMessage()];
            return ["error" => "Something went wrong"];
        }
        
        return ["success"=> "The voucher has been updated successfully."];
    }

    /**
     * Show the specified voucher usage by storage.
     *
     * @param  \App\Models\Voucher  $voucher
     * @return \Illuminate\Http\Response
     */
    public function vouchersUsagesInEnrolmentAjax($from = "1996-10-10" , $to = "3000-10-10")
    {
        //if filter is enabled
        if($from && $to){
            $receipts_with_voucher = Receipt::has("voucher")
            ->whereDate("created_at", ">=", $from)
            ->whereDate("created_at", "<=", $to)
            ->with("voucher:id,code,discount")
            ->with("course:id,name")
            ->get();
            return $receipts_with_voucher;
        }
        
        $receipts_with_voucher = Receipt::has("voucher")
            ->with("voucher:id,code,discount")
            ->with("course:id,name")
            ->get();
            return $receipts_with_voucher;
    }    
    
    /**
     * Show the specified voucher usage by storage.
     *
     * @param  \App\Models\Voucher  $voucher
     * @return \Illuminate\Http\Response
     */
    public function vouchersUsagesInEnrolment()
    {
        if(!hasAbility("view_vouchers")){
            abort(403);
        }
        return view("cp.vouchers.viewVouchersUsage");
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  $code
     * @param  $type
     * @param  $course
     * @return \Illuminate\Http\Response
     */
    public function getVoucher(Request $request, $code)
    {
        $voucher = getVoucher($code, $request);
        if(array_key_exists("discount", $voucher)){
            $course_package = CoursesPackage::find($request->course_package);
            if($course_package){
                if($course_package->price >= $voucher["discount"]){
                    return $voucher;
                }
                return ["error" => "The voucher can't be greater than the price of the course."];
            }
            return ["error" => "Please select the package."];

        }
        return $voucher;
    }

        /**
     * Get the forms validation rules by method name.
     *
     * @param    $methodName
     * @return \Illuminate\Http\Response
     */
    protected function getRules($methodName, $info = [])
    {
        switch($methodName){
            case "storeAndUpdate":
                $voucher_types = [
                    'permenant',
                    'student',
                    'expiry_date',
                    'max_usage'
                ];
                $rules = [
                    "discount_type" => ["required", Rule::in(["percentage", "amount"])],
                    "rounding_type" => ["required", Rule::in(["up", "down", "auto"])],
                    'course'                =>  'exists:courses,id',
                    'type'                  =>  ['required',Rule::in($voucher_types)],
                    'student'               =>  'required_if:type,==,student',
                    'expiry_date'           =>  'required_if:type,==,expiry_date|date_format:Y-m-d H:i',
                    'max_usage'             =>  'required_if:type,==,max_usage|numeric|min:0|nullable',
                ];
                if(key_exists("voucher_id", $info)){
                    
                    $rules['code'] =  ['required',Rule::unique("vouchers", "code")->ignore($info['voucher_id'])];
                }else{
                    $rules['code'] =  ['required',Rule::unique("vouchers", "code")];

                }
                if(request()->discount_type == "percentage"){
                    $rules['discount'] = 'required|numeric|min:1|max:100';
                }else{
                    $rules['discount'] = 'required|numeric|min:1';
                }
                return $rules;
            break;
            default:
                return [];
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
            case "storeAndUpdate":
                return $messages = [];
            break;
            
            default:
                return [];
            break;
        }
    }
}
