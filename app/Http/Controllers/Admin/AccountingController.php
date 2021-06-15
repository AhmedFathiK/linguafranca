<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FinancialTransaction;
use Illuminate\Http\Request;

class AccountingController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function dailyReport($date = null)
    {
        //check if the user has the ability to view the daily finantial report
        if(!hasAbility("view_daily_finantial_report")){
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
        ];
        $transactions = FinancialTransaction::whereDate('created_at', '=', $date)
                                            ->where('confirmed', '=', '1')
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
            //get all income (Opt-in)
            if($transaction->in_out == "Opt-in"){
                $page_data['income'] += $transaction->amount;
            }elseif($transaction->in_out == "Opt-out"){
                $page_data['expenses'] += $transaction->amount;
            }
            //check if the transaction has a receipt (not manual)
            if($transaction->receipt){
                $page_data['vouchers'] += $transaction->receipt->voucher;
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
        //check if the user has the ability to view the daily finantial report
        if(!hasAbility("view_daily_finantial_report")){
            abort(403);
        }
        if (!$date){
            $date = date("Y-m-d", strtotime(now()));
        }
        $transactions = FinancialTransaction::whereDate('created_at', '=', $date)
                                            ->where('confirmed', '=', '1')
                                            ->get();
        return $transactions;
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
}
