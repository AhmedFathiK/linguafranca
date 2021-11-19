<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CoursesUser;
use App\Models\FinancialTransaction;
use App\Models\Receipt;
use App\Models\SiteSetting;
use App\Models\StudentsReport;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ReceiptsController extends Controller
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
     * @param  \App\Models\receipt  $receipt
     * @return \Illuminate\Http\Response
     */
    public function show(receipt $receipt)
    {
        
    }    
    
    /**
     * print a receipt.
     *
     * @param  \App\Models\receipt  $receipt
     * @return \Illuminate\Http\Response
     */
    public function print(Request $request, $receipt)
    { 
        $site_settings = SiteSetting::first();
        switch ($receipt) {
            case 'bulk':
                $type = "bulk";
                $receipts = Receipt::with('student:id,first_name,surname')
                ->with("course")
                ->with("creator:id,first_name,surname")
                ->whereIn("id", $request->receipts_ids)
                ->get();
                return view("cp.receiptPrint", compact('type', 'receipts', 'site_settings'));
            break;
            
            default:
                $type = "single";
                $receipt = Receipt::with('student')
                ->with("course")
                ->findOrFail($receipt);
                return view("cp.receiptPrint", compact('type', 'receipt', 'site_settings'));
            break;
        }
        
    }

    /**
     * print a receipt.
     *
     * @param  \App\Models\receipt  $receipt
     * @return \Illuminate\Http\Response
     */
    public function bulkPrint(Request $request)
    {
        $receipts = Receipt::with('student')
                        ->with("course")
                        ->whereIn($request->receipts_ids)
                        ->get();
        $site_settings = SiteSetting::first();
        return view("cp.receiptPrint", compact('receipts', 'site_settings'));
    }

    /**
     * Pay Student installments.
     * @param  \App\Models\User  $user
     * @return view of student options
     */
    public function payInstallments(Request $request, Receipt $receipt)
    {
        //check permissions
        if(!hasAbility(['edit_reciepts'])){
            abort(403);
        }
        try{
            ############################ <validation of the form fields> #########################
            $rules = $this->getRules('installments');
            $messages = $this->getMessages('installments');
            $validator = Validator::make($request->all(), $rules,$messages);
            if($validator->fails()){
                return $validator->errors();
            }
            if ($receipt->cost - $receipt->voucher < ($request->paid_money + $receipt->paid)){
                return ["error" => "The paid money can't be greater than the total money."];
            }
            if ($request->paid_money > $receipt->remaining){
                return ["error" => "The paid money can't be greater than the remaining money."];
            }
            ######################## </validation of the form fields> ##############################

            //add a new receipt for this installment
            $new_receipt =new receipt;
            $new_receipt->student_id            =   $receipt->student_id;
            $new_receipt->cost                  =   $request->paid_money;
            $new_receipt->paid                  =   $request->paid_money;
            $new_receipt->title                 =   $receipt->title . "(installment) Remaining: ". ($receipt->cost - ($receipt->paid + $new_receipt->paid));
            $new_receipt->course_id             =   $receipt->course_id;
            $new_receipt->voucher               =   '0';
            $new_receipt->remaining             =   '0';
            $new_receipt->creator_id            =   session()->get("user");
            $new_receipt->updated_by            =   session()->get("user");
            $new_receipt->save();

            //update the old receipt
            $current_remaining = $receipt->remaining;
            $current_updated_user = $receipt->updated_by;
            $receipt->remaining     -=   $new_receipt->paid;
            $receipt->updated_by    =   session()->get("user");
            $receipt->save();

            //add a new transaction for the installment
            $transaction = new FinancialTransaction;
            $transaction->description   = 'Installment For "'. $receipt->title . '"';
            $transaction->amount        = $new_receipt->paid;
            $transaction->in_out        = "Opt-in";
            $transaction->receipt_id    = $receipt->id;
            $transaction->confirmed     = "1";
            $transaction->type          = "installment";
            $transaction->creator_id    = session()->get("user");
            $transaction->updated_by    = session()->get("user");
            $transaction->save();
            //add a note of the action into the student's report
            $course_user = CoursesUser::where("course_id", "=", $receipt->course_id)
                                        ->where("user_id", "=", $receipt->student_id)
                                        ->first();
            $student_report_note = new StudentsReport;
            $student_report_note->student_id = $course_user->student->id;
            $student_report_note->course_id  = $course_user->course_id;
            $student_report_note->level_id   = $course_user->level_id;
            $student_report_note->group_id   = $course_user->group_id;
            $student_report_note->notes      = 'Paid an installment for "' . $receipt->title . '" with an amount of '. $new_receipt->paid;
            $student_report_note->creator_id = session()->get("user");
            $student_report_note->updated_by = session()->get("user");
            $student_report_note->save();

            return [
                "success" => "The installment was updated successfully.",
                "receipt_link" => route("print.receipt", ["receipt"=> $new_receipt->id])
            ];
        }catch(\Exception $ex){
            //roll back changes
            #1 reset receipt to the old values
            $receipt->remaining = $current_remaining;
            $receipt->updated_by = $current_updated_user;
            $receipt->save();
            #2 delete the student's report note
            $student_report_note->delete();
            #3 delete the new receipt if it was created
            $new_receipt->delete();
            #4 delete the transaction if it was created
            $transaction->delete();

            return ['error' => $ex->getMessage()];
            return ['error' => 'Something went wrong.'];
        }
        
    }

    /**
     * Pay Student installments.
     * @param  \App\Models\User  $user
     * @return view of student options
     */
    public function installmentsAjax(User $user)
    {
        //check permissions
        if(!hasAbility(['edit_reciepts'])){
            abort(403);
        }
        try{
            $receiptsWithRemainings = Receipt::where('student_id', '=', $user->id)
                                        ->where('remaining', '>', 0)
                                        ->get();
            foreach ($receiptsWithRemainings as  $receipt) {
                $receipt->text = $receipt->title;
            }
            return $receiptsWithRemainings;
        }catch(\Exception $ex){
            //return ['error' => $ex->getMessage()];
            return ['error' => 'Something went wrong.'];
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\receipt  $receipt
     * @return \Illuminate\Http\Response
     */
    public function edit(receipt $receipt)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\receipt  $receipt
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, receipt $receipt)
    {
        
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\receipt  $receipt
     * @return \Illuminate\Http\Response
     */
    public function destroy(receipt $receipt)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\receipt  $receipt
     * @return \Illuminate\Http\Response
     */
    public function lastReceiptByEmployee(receipt $receipt)
    {
        try{
            $receipt =  Receipt::select("id", "creator_id")
                                ->where("creator_id", session()->get("user"))
                                ->orderBy("id", "DESC")
                                ->first();
            if($receipt){
                return ['receipt_link' => Route('print.receipt', ['receipt' => $receipt->id])];
            }
        }catch(\Exception $ex){
            return ['error' => $ex->getMessage()];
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
            case "installments":
                $rules = [
                    'installment'   => 'required|exists:receipts,id',
                    'paid_money'    => 'required|numeric|min:1'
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
            case "installments":
                return $messages = [
                    'installment.required'      => 'Please select the insallment.',
                    'installment.exists'        => 'This installment doesn\'t exist.',
                    'paid_money.required'       => 'please fill out the paid field.',
                    'paid_money.numeric'        => 'The paid value is invalid.',
                    'paid_money.min'            => 'Paid Money can\'t be 0.',
                ];
            break;
        }
    }
}
