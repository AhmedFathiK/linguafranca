<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use App\Models\ExpensesCategory;
use App\Models\FinancialTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AccountingController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function dailyReport($date = null)
    {
        //check if the user has the ability to view the daily financial report
        if(!hasAbility("view_daily_financial_report")){
            abort(403);
        }
        if (!$date){
            $date = date("Y-m-d", strtotime(now()));
        } 
        $page_data= [
            'enrollments' => 0,
            'income' => 0,
            'expenses' => 0,
            'processes' => 0,
            'installments' => 0,
            'vouchers' => 0,
            'exams' => 0,
            'books' => 0,
            'offers' => 0,
            'manual_transactions' => 0,
            'converted_money' => 0,
            'outgoing' => 0,
        ];
        $transactions = FinancialTransaction::whereDate('created_at', $date)
                                            ->where('confirmed', '1')
                                            ->where('branch_id', session()->get("used_branch"))
                                            ->get();
        foreach ($transactions as  $transaction) {
            //sum report data fron the transaction details
            switch (lcfirst($transaction->type)) {
                case 'course_enrollment':
                    $page_data['enrollments'] += $transaction->amount;
                break;
                case 'student_process':
                    $page_data['processes'] += $transaction->amount;
                break;
                case 'installment':
                    $page_data['installments'] += $transaction->amount;
                break;
                case 'exam':
                    $page_data['exams'] += $transaction->amount;
                break;
                case 'book':
                    $page_data['books'] += $transaction->amount;
                break;
                case 'offer':
                    $page_data['offers'] += $transaction->amount;
                break;
                case 'manual_transaction':
                    $page_data['manual_transactions'] += $transaction->amount;
                break;
            }
            //sum all income (Opt-in)
            if($transaction->in_out == "Opt-in"){
                $page_data['income'] += $transaction->amount;
            }
            
            //sum all outgoing (Opt-out)
            if($transaction->in_out == "Opt-out"){
                $page_data['outgoing'] += $transaction->amount;
            }

            //sum all the converted money
            if($transaction->in_out == "Opt-out" and $transaction->description == "Converted Money"){
                $page_data['converted_money'] += $transaction->amount;
            }
            
            //check if the transaction has a receipt (not manual)
            if($transaction->receipt_id){
                $page_data['vouchers'] += $transaction->receipt->voucher;
            }
            
            //sum all the expenses
            if($transaction->expense_id){
                $page_data['expenses'] += $transaction->amount;
            }
        }
        return view("cp.accounting.dailyReport", compact('page_data', 'date'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function getDailyReportTransactionsByDateAjax($date = null)
    {
        //check if the user has the ability to view the daily financial report
        if(!hasAbility("view_daily_financial_report")){
            abort(403);
        }
        if (!$date){
            $date = date("Y-m-d", strtotime(now()));
        }
        $transactions = FinancialTransaction::whereDate('created_at', $date)
                                            ->where('confirmed', '1')
                                            ->where('branch_id', session()->get("used_branch"))
                                            ->orderBy("id", "ASC")
                                            ->get();
        return $transactions;
    }

    /**
     * show expenses view.
     *
     * @return \Illuminate\Http\Response
     */
    public function expenses()
    {
        //check user's permissions
        if (!hasAbility(['view_expenses'])) {
            abort(403);
        }
        try {
            $permissions = [
                "add_expenses",
                "edit_expenses",
                "delete_expenses",
                "add_expenses_categories",
                "edit_expenses_categories",
                "delete_expenses_categories",
            ];
            $hasAbility = hasAbility($permissions, "get_all");
            return view("cp.accounting.expenses", compact('hasAbility'));
        } catch (\Exception $ex) {
            return ['error' => $ex->getMessage()];
            return ['error' => 'Something went wrong.'];
        }
    }
    
    /**
     * get expenses by ajax.
     *
     * @param  Date  $from
     * @param  Date  $to
     * @return \Illuminate\Http\Response
     */
    public function getExpensesByAjax($from = null, $to = null)
    {
        //check user's permissions
        if (!hasAbility(['view_expenses'])) {
            abort(403);
        }
        try {
            if ($from and $to){
                $expenses = Expense::wheredate("created_at", ">=", $from)
                                    ->wheredate("created_at", "<=", $to)
                                    ->where('branch_id', session()->get("used_branch"))
                                    ->with("creator:id,first_name,surname,suspended")
                                    ->with("updated_user:id,first_name,surname,suspended")
                                    ->with("category")
                                    ->with("transaction")
                                    ->get();
            }else{
                $expenses = Expense::where('branch_id', session()->get("used_branch"))
                                    ->with("creator:id,first_name,surname,suspended")
                                    ->with("updated_user:id,first_name,surname,suspended")
                                    ->with("category")
                                    ->with("transaction")
                                    ->get();
            }
            foreach ($expenses as $expense) {
                //add css suspended user class if needed
                if( $expense->creator->suspended == 1){
                    $expense->creator->suspended_class = "suspended-user";
                }else{
                    $expense->creator->suspended_class = "";
                }
                
                if( $expense->updated_user->suspended == 1){
                    $expense->updated_user->suspended_class = "suspended-user";
                }else{
                    $expense->updated_user->suspended_class = "";
                }

                // get the fullnames
                $expense->creator->fullname = makeFullName($expense->creator);
                $expense->updated_user->fullname = makeFullName($expense->updated_user);
            }
            
            return $expenses;
        } catch (\Exception $ex) {
            return ['error' => $ex->getMessage()];
            return ['error' => 'Something went wrong.'];
        }
    }

    /**
     * Add an Expanse.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function addExpense(Request $request)
    {
        //check user's permissions
        if (!hasAbility(['add_expenses'])) {
            abort(403);
        }
        try {
            ############################### <validation of the form fields> ############################
            $rules      = $this->getRules('storeAndUpdateExpenses');
            $messages   = $this->getMessages('storeAndUpdateExpenses');
            $validator  = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return $validator->errors();
            }
            ##############################</validation of the form fields>############################

            ##############################<inserting_expense_details>############################
            $expense = new Expense;
            $expense->category_id       = $request->expense_category;
            $expense->creator_id        = session()->get('user');
            $expense->updated_by        = session()->get('user');
            $expense->branch_id         = session()->get('used_branch');
            $expense->save();
            ##############################</inserting_expense_details>############################

            ##############################<inserting_transaction_details>############################
            $transaction = new FinancialTransaction;
            $transaction->amount        = -$request->amount;
            if(!$request->description){
                $request->description   = "Money for " . $expense->category->name . ".";
            }
            $transaction->description   = $request->description;
            $transaction->in_out        = "Opt-out";
            $transaction->expense_id    = $expense->id;
            $transaction->confirmed     = "0";
            $transaction->type          = "expense";
            $transaction->creator_id    = session()->get("user");
            $transaction->updated_by    = session()->get("user");
            $transaction->branch_id     = session()->get('used_branch');
            $transaction->save();
            ##############################</inserting_transaction_details>############################ 
            $response["success"] = "The expense was added successfully.";
            return $response;
        } catch (\Exception $ex) {
            $expense->delete_all();
            $transaction->delete_all();
            return ['error' => $ex->getMessage()];
            return ['error' => 'Something went wrong.'];
        }
    }

    /**
     * Update an Expanse.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Expense  $expense
     * @return \Illuminate\Http\Response
     */
    public function updateExpense(Request $request, Expense $expense)
    {
        //check user's permissions
        if (!hasAbility(['edit_expenses'])) {
            abort(403);
        }
        try {
            ############################### <validation of the form fields> ############################
            $rules      = $this->getRules('storeAndUpdateExpenses');
            $messages   = $this->getMessages('storeAndUpdateExpenses');
            $validator  = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return $validator->errors();
            }
            //disallow editing an expense amount after it's been confirmed
            if ($expense->transaction->confirmed != "0"){
                return ["error", "Only waiting expenses can be edited."];
            }
            ##############################</validation of the form fields>############################

            ##############################<inserting_expense_details>############################
            $current_expense_details    = $expense; //for rollback in case of errors
            $expense->category_id       = $request->expense_category;
            $expense->updated_by        = session()->get('user');
            $expense->save();
            ##############################</inserting_expense_details>############################

            ##############################<inserting_transaction_details>############################
            $current_transaction_details    = $expense->transaction; //for rollback in case of errors
            $transaction                    = $expense->transaction;
            $transaction->amount            = -$request->amount;
            if(!$request->description){
                $request->description       = "Money for " . $expense->category->name . ".";
            }
            $transaction->description       = $request->description;
            $transaction->in_out            = "Opt-out";
            $transaction->type              = "expense";
            $transaction->updated_by        = session()->get("user");
            $transaction->save();
            ##############################</inserting_transaction_details>############################ 
            $response["success"] = "The expense was updated successfully.";
            return $response;
        } catch (\Exception $ex) {
            //rollback in case of errors
            $current_transaction_details->save();
            $current_expense_details->save();

            return ['error' => $ex->getMessage()];
            return ['error' => 'Something went wrong.'];
        }
    }


    /**
     * get expenses categories by ajax.
     *
     * @param  $search
     * @return \Illuminate\Http\Response
     */
    public function getExpensesCatogoriesByAjax($search = "undefined")
    {
        //check user's permissions
        if (!hasAbility(['edit_expenses_categories']) and !hasAbility(['add_expenses']) and !hasAbility(['edit_expenses'])  ) {
            abort(403);
        }
        try {
            if($search == "undefined"){
                $categories = ExpensesCategory::all();
            }else{
                $categories = ExpensesCategory::where("name", "like", "%$search%")->get();
            }
            
            
            foreach ($categories as $category) {
                $category->text = $category->name;// for select2
            }
            return $categories;
        } catch (\Exception $ex) {
            return ['error' => $ex->getMessage()];
            return ['error' => 'Something went wrong.'];
        }
    }

        /**
     * Add an Expanse.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function addExpenseCategory(Request $request)
    {
        //check user's permissions
        if (!hasAbility(['add_expenses_categories'])) {
            abort(403);
        }
        try {
            ############################### <validation of the form fields> ############################
            $rules      = $this->getRules('addAndEditExpenseCategory');
            $messages   = $this->getMessages('addAndEditExpenseCategory');
            $validator  = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return $validator->errors();
            }
            ##############################</validation of the form fields>############################

            ##############################<inserting_expense_category_details>############################
            $category = new ExpensesCategory;
            $category->name = $request->category_bame;
            $category->creator_id     = session()->get('user');
            $category->updated_by     = session()->get('user');
            $category->save();
            ##############################</inserting_expense_category_details>############################

            
            $response["success"] = "The category was added successfully.";
            return $response;
        } catch (\Exception $ex) {
            $category->delete();
            return ['error' => $ex->getMessage()];
            return ['error' => 'Something went wrong.'];
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\FinancialTransaction  $financialTransaction
     * @return \Illuminate\Http\Response
     */
    public function show(FinancialTransaction $financialTransaction)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\FinancialTransaction  $financialTransaction
     * @return \Illuminate\Http\Response
     */
    public function edit(FinancialTransaction $financialTransaction)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\FinancialTransaction  $financialTransaction
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, FinancialTransaction $financialTransaction)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\FinancialTransaction  $financialTransaction
     * @return \Illuminate\Http\Response
     */
    public function destroy(FinancialTransaction $financialTransaction)
    {
        //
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
            case "storeAndUpdateExpenses":
                $rules = [
                    'expense_category'      =>  'required|exists:expenses_categories,id',
                    'amount'                =>  'required|numeric|min:1',
                    'description'           =>  'max:200'
                ];
                return $rules;
            break;
            case "addAndEditExpenseCategory":
                $rules = [
                    'category_bame'         =>  'required|max:225',
                ];
                return $rules;
            break;
            default:
                $rules = [
                    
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
            case "storeAndUpdateExpenses":
                return $messages = [
                    'expense_category.exists'         => 'This category doesn\'t exist.',
                ];
            break;
            default:
                return $messages = [
                    'password.required'  => 'Please confirm the password.'
                ];
            break;
        }
    }
}
