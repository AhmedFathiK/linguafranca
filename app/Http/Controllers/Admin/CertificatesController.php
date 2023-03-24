<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\CoursesUser;
use App\Models\FinancialTransaction;
use App\Models\Receipt;
use App\Models\SiteSetting;
use App\Models\StudentCertificate;
use App\Models\StudentsReport;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class CertificatesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $hasAbility = hasAbility(['delete_certificates', 'view_certificates', 'add_certificates', 'edit_certificates'], "get_all");
        if (!$hasAbility["view_certificates"]){
            abort(403);
        }
        
        return view("cp.certificates.viewcertificates", compact("hasAbility"));
    }

    /**
     * get Certificates by ajax for tables and select2.
     *
     * @return \Illuminate\Http\Response
     */
    public function getCertificatesByAjax($search = "undefined")
    {
        if (!hasAbility("view_certificates")){
            abort(403);
        }
        
        if($search and $search != "undefined"){
            $certificates = Certificate::where("name", "like", "%$search%")
                ->with('creator:id,first_name,surname')
                ->with("updated_user:id,first_name,surname")
                ->with("course:id,name")
                ->get();
        }else{
            $certificates = Certificate::with('creator:id,first_name,surname')
                ->with("updated_user:id,first_name,surname")
                ->with("course:id,name")
                ->get();
        }
        
        
        foreach ($certificates as $certificate) {
            $certificate->creator->fullname = makeFullName($certificate->creator);
            $certificate->updated_user->fullname = makeFullName($certificate->updated_user);
            $certificate->text = $certificate->name; //for select2 
        }
        return $certificates;
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //check permissions
        if(!hasAbility(['add_certificates'])){
            abort(403);
        }
        
        ############################### <validation of the form fields> ############################
            $rules = $this->getRules('storeAndUpdate');
            $messages = $this->getMessages('storeAndUpdate');
            $validator = Validator::make($request->all(), $rules,$messages);
            if($validator->fails()){
                return $validator->errors();
            }
        ##############################</validation of the form fields>############################
        
        ############################## <inserting the book data> ################################
        $certificate = new Certificate();
        $certificate->name           = $request->certificate_name;
        $certificate->price          = $request->price;
        $certificate->course_id      = $request->course_id;
        $certificate->created_by     = session()->get('user');
        $certificate->updated_by     = session()->get('user');
        try{ 
            $certificate->save();
            return ["success"=> "The certificate was created successfully."];
        }catch(\Exception $ex){
            //return ["error"=> $ex->getMessage()];
            return ["error"=> "Something went wrong."];
        }
        ############################# </inserting the book data> #################################
        
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Certificate  $certificate
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Certificate $certificate)
    {
        //check permissions
        if(!hasAbility(['edit_certificates'])){
            abort(403);
        }
        
        ############################### <validation of the form fields> ############################
            $rules = $this->getRules('storeAndUpdate');
            $messages = $this->getMessages('storeAndUpdate');
            $validator = Validator::make($request->all(), $rules,$messages);
            if($validator->fails()){
                return $validator->errors();
            }
        ##############################</validation of the form fields>############################
        
        ############################## <inserting the book data> ################################
        $certificate->name           = $request->certificate_name;
        $certificate->price          = $request->price;
        $certificate->course_id      = $request->course_id;
        $certificate->updated_by     = session()->get('user');
        try{ 
            $certificate->save();
            return ["success"=> "The certificate was updated successfully."];
        }catch(\Exception $ex){
            //return ["error"=> $ex->getMessage()];
            return ["error"=> "Something went wrong."];
        }
        ############################# </inserting the book data> #################################
                
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Certificate  $certificate
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, Certificate $certificate)
    {
        //check if the user has the ability to delete any book
        if(!hasAbility(['delete_books'])){
            abort(403);
        }
        ############################ <validation_of_the_form_fields> #########################
            $rules = $this->getRules('delete');
            $messages = $this->getMessages('delete');
            $validator = Validator::make($request->all(), $rules,$messages);
            if($validator->fails()){
                return $validator->errors();
            }
            //check user's password confirmation
            $userData   =   User::findOrFail(session()->get("user"));
            if (!$userData) return ["error"=> "Your account seems to have been deleted."];
            //if the password is correct, check if the user is suspended
            if (Hash::check($request->password, $userData->password)){
                //check 
                if($userData->suspended){
                    return ["error"=> "Your account is suspended."];
                }
            }else{
                return ["error"=> "Wrong Password."];
            }
        ############################ </validation_of_the_form_fields> #########################
        try{
            
            $certificate->delete();
            return ["success" => "Deleted Successfully"];
        }catch(\Exception $ex){
            //return ["error"=> $ex->getMessage()];
            return ["error"=> "Something went wrong."];
        }
        
        return ["success"=> "The book was deleted successfully."];
    }

    /**
     * reserve a certificate to a student.
     *
     * @param  \App\Models\Certificate  $certificate
     * @return \Illuminate\Http\Response
     */
    public function certifcateReservation(Request $request, Certificate $certificate, User $user)
    {
        //check if the user has the ability to delete any book
        if(!hasAbility(['issue_certificates'])){
            abort(403);
        }
        ############################ <validation_of_the_form_fields> #########################
            $rules = $this->getRules('reservation');
            $messages = $this->getMessages('reservation');
            $validator = Validator::make($request->all(), $rules,$messages);
            if($validator->fails()){
                return $validator->errors();
            }

            $converted_money = convert_money($user, $request->converted_money);
            if(!array_key_exists("success", $converted_money)){
                return $converted_money;
            }
            if($request->paid_money + $converted_money["success"] > $certificate->price){
                return ["error" => "The paid money is more than the cost."];
            }
        ############################ </validation_of_the_form_fields> #########################
        $certificate_serial_number = $request->certificate_serial_number;
        if(!$certificate_serial_number){
            $certificate_serial_number = time();
        }
        $student_certificate = new StudentCertificate;
        $student_certificate->student_name          = $request->student_name;
        $student_certificate->student_phone_number  = $request->student_phone;
        $student_certificate->serial_number         = $certificate_serial_number;
        $student_certificate->certificate_id        = $certificate->id;
        $student_certificate->description           = $request->certificate_description;
        if($request->file()) {
            $filePath                   = $request->file('image')->storeAs('certificates/'.$request->issuance_date, $student_certificate->serial_number . ".png",'public_uploads');
            $student_certificate->image              = '/public/uploads/certificates/'.$request->issuance_date."/". $student_certificate->serial_number . ".png";
        }
        $student_certificate->printed               = 0;
        $student_certificate->issued                = 0;
        $student_certificate->issuance_date         = $request->issuance_date;
        $student_certificate->created_by            = session()->get("user");
        $student_certificate->updated_by            = session()->get("user");

        ########################### <add_note_to_student_reports> ###################################
            //add a note of the enrolment into the student's report
            $student_report_note = new StudentsReport;
            $student_course = CoursesUser::where("user_id", $user->id)->where("course_id", $certificate->course)->first();
            $student_report_note->student_id = $user->id;
            $student_report_note->course_id  = $certificate->course_id;
            //if the student had the course, the real level wll be shown. If he/she hadn't, level_id will be 0.
            if($student_course){
                $student_report_note->level_id   = $student_course->level_id;
                $student_report_note->notes      = 'Reserved a certificate of "'. $student_course->course->name . '" course with the title: "' . $certificate->name . '"';
            }else{
                $student_report_note->level_id   = 0;
                $student_report_note->notes      = 'Reserved a certificate with the title: "' . $certificate->name . '"';
            }
            $student_report_note->creator_id = session()->get("user");
            $student_report_note->updated_by = session()->get("user");
        ########################### </add_note_to_student_reports> ###################################

        ######################### <Receipt_and_financial_transaction> ######################################
            if ($certificate->price > 0){
                //add the receipt      
                $receipt = new Receipt;
                $receipt->student_id = $user->id;
                $receipt->title = 'Reserved "' . $certificate->name . '" certificate';
                $receipt->course_id = $certificate->course_id;
                $receipt->cost = $certificate->price;
                $receipt->paid = $request->paid_money + $converted_money["success"];
                $receipt->voucher_code = "";
                $receipt->voucher = 0;
                $receipt->remaining = $receipt->cost - $receipt->paid;
                $receipt->creator_id = session()->get("user");
                $receipt->updated_by = session()->get("user");
                $receipt->branch_id  = session()->get('used_branch');
                

                //add the transaction        
                $transaction = new FinancialTransaction;
                $transaction->amount        = $receipt->paid;
                $transaction->description   = "Course Enrollment";
                $transaction->in_out        = "Opt-in";
                $transaction->confirmed     = "1";
                $transaction->type          = "course_enrollment";
                $transaction->creator_id    = session()->get("user");
                $transaction->updated_by    = session()->get("user");
                $transaction->branch_id     = session()->get('used_branch');

                //add a transaction for the converted points money
                $converted_money_transaction = null;
                if($converted_money["success"] > 0){
                    $converted_money_transaction = new FinancialTransaction;
                    $converted_money_transaction->amount        = -$converted_money["success"];
                    $converted_money_transaction->description   = "Converted Money";
                    $converted_money_transaction->in_out        = "Opt-out";
                    $converted_money_transaction->confirmed     = "1";
                    $converted_money_transaction->type          = "student_process";
                    $converted_money_transaction->creator_id    = session()->get("user");
                    $converted_money_transaction->updated_by    = session()->get("user");
                    $converted_money_transaction->branch_id     = session()->get('used_branch');
                }

                try{
                    DB::transaction(function () use($receipt, $student_certificate, $transaction, $converted_money_transaction, $converted_money, $user, $student_report_note)
                    {
                        //receipt
                        $receipt->save();
                        $student_certificate->save();
                        //main transaction
                        $transaction->receipt_id    = $receipt->id;
                        $transaction->save();

                        //converted money
                        if($converted_money["success"]>0){
                            $converted_money_transaction->receipt_id    = $receipt->id;
                            $converted_money_transaction->save();
                            $site_settings = SiteSetting::first();
                            $user->points -= $converted_money["success"] * $site_settings->currency_to_coins;
                            $user->save();
                        }

                        //student report
                        $student_report_note->save();
                    });
                }catch(\Exception $ex){
                    //return ["error"=> $ex->getMessage()];
                    return ["error"=> "Something went wrong."];
                }
            }else{
                DB::transaction(function () use($student_certificate, $student_report_note)
                {
                    $student_certificate->save();
                    //student report
                    $student_report_note->save();
                });
                
            }
        ########################### </Receipt_and_financial_transaction> ###################################
    
        $response["student_points"] = $user->points;
        $response["success"] = "Reserved Successfully.";
        if($certificate->price > 0){
            $response["receipt_link"] = route("print.receipt", ["receipt" => $receipt->id]);
        }
        return $response;
    }

    /**
     * Get the forms validation rules by method name.
     *
     * @param    $methodName
     * @return \Illuminate\Http\Response
     */
    protected function getRules($methodName)
    {
        switch($methodName){
            case "storeAndUpdate":
                $rules = [
                    'certificate_name'      =>  'required|min:1|max:60',
                    'price'                 =>  'required|numeric|min:0',
                    'course_id'             =>  'required|exists:courses,id',
                    
                ];
                return $rules;
            break;
            case "reservation":
                $rules = [
                    'certificate'                   => 'required|numeric|exists:certificates,id',
                    'paid_money'                    => 'required|numeric|min:0',
                    'student_name'                  => 'required|max:255',
                    'student_phone'                 => 'required|max:255',
                    'certificate_description'       => 'required',
                    'image'                         => 'mimes:jpg,bmp,png|max:1024',
                    'certificate_serial_number'     => 'max:255|unique:students_certificates,serial_number',
                    'issuance_date'                 => 'required|date_format:Y-m-d',
                ];
                return $rules;
            break;
            case "delete":
                $rules = [
                    'password'      => 'required'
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
            case "storeAndUpdate":
                return $messages = [
                    
                ];
            break;
            case "reservation":
                $messages = [
                    
                ];
                return $messages;
            break;
            case "delete":
                return $messages = [
                    'password.required'  => 'Please confirm the password.'
                ];
            break;
        }
    }
}
