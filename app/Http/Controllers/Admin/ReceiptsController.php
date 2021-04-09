<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\receipt;
use App\Models\SiteSetting;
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
    public function print($receipt)
    {
        $receipt = Receipt::with('student')
                        ->with("course")
                        ->findOrFail($receipt);
        $site_settings = SiteSetting::first();
        return view("cp.receiptPrint", compact('receipt', 'site_settings'));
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
            ######################## </validation of the form fields> ##############################
            //edit the receipt
            $receipt->paid = $request->paid_money;
            $receipt->updated_by = session()->get("user");
            $receipt->save();
            return [
                "success" => "The installment was updated successfully.",
                "receipt_link" => route("print.receipt", ["receipt"=> $receipt->id])
            ];
        }catch(\Exception $ex){
            //return ['error' => $ex->getMessage()];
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
                    'paid_money'    => 'required|numeric'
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
                    'installment.required' => 'Please select the insallment.',
                    'installment.exists' => 'This installment doesn\'t exist.',
                    'paid_money.required' => 'please fill out the paid field.',
                    'paid_money.numeric' => 'The paid value is invalid.',
                ];
            break;
        }
    }
}
