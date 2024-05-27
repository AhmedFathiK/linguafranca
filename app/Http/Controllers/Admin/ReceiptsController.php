<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Course;
use App\Models\CoursesUser;
use App\Models\FinancialTransaction;
use App\Models\Receipt;
use App\Models\SiteSetting;
use App\Models\StudentsReport;
use App\Models\User;
use App\Models\Voucher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use stdClass;

class ReceiptsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //put the abilities in an array in order not to use the function "hasAbility" a lot 
        //and reduce queries especially in loops
        $hasAbility = hasAbility(['view_receipts', 'edit_receipts', 'add_receipts', 'delete_receipts'], 'get_all');
        $branches = Branch::whereIn("id", auth()->user()->switchable_branches)->get();

        //check permissions
        if (!$hasAbility['view_receipts']) {
            abort(403);
        }
        return view("cp.accounting.viewReceipts", compact('hasAbility', 'branches'));
    }

    /**
     * Get receipts by ajax.
     *
     * @return \Illuminate\Http\Response
     */
    public function getReceiptsByAjax(Request $request, $from = null, $to = null)
    {
        //put the abilities in an array in order not to use the function "hasAbility" a lot 
        //and reduce queries especially in loops
        $hasAbility = hasAbility(['view_receipts', 'edit_receipts'], 'get_all');

        //check permissions
        //check permissions
        if (!$hasAbility['view_receipts']) {
            return ["error" => "You don't have sufficient permissions to perform this action."];
        }

        //filter receipts if the current user doesn't have the ability to edit leads (NOT a Supervisor)
        $leads_filtered_by_permission_sql = "receipts.id > 0";
        if (!$hasAbility["edit_receipts"]) {
            $leads_filtered_by_permission_sql = "receipts.creator_id = '" . session()->get("user") . "'";
        }

        //set defaults for date ragne filter
        if (!$from or !$to) {
            $from = date("Y-m-d");
            $to = date("Y-m-d");
        }

        ####################### Validation ############################
        //check if the user manipulated datatable page length input to get results more than 100 per page
        if ($request->length > 100) {
            $request->length = 100;
        } elseif ($request->length == -1) {
            $request->length == 10000000;
        }
        ###################### End Validation #########################

        ####################### Orderd Info ###########################
        //default order direction 
        $order_dir = "asc";
        switch ($request->order[0]["column"]) {
            case '2':
                $order_by_field = 'receipts.id';
                break;
            case '5':
                $order_by_field = 'receipts.cost';
                break;
            case '6':
                $order_by_field = 'receipts.paid';
                break;
            case '7':
                $order_by_field = "receipts.voucher";
                break;
            case '8':
                $order_by_field = "receipts.remaining";
                break;
            default:
                $order_by_field = "receipts.id";
                break;
        }
        //change default order direction if datatable sent a direction value
        if ($request->order[0] and $request->order[0]["dir"]) {
            $order_dir = $request->order[0]["dir"];
        }
        ###################### End Order Info #########################


        #################  <leads_Page_with_filter> #####################
        $global_search_value = $request->search["value"];
        $id_search = $request->columns[2]["search"]["value"] . '%';
        $title_search = $request->columns[3]["search"]["value"] . '%';
        $student_search = $request->columns[4]["search"]["value"] . '%';
        $cost_search = $request->columns[5]["search"]["value"] . '%';
        $paid_search = $request->columns[6]["search"]["value"] . '%';
        $voucher_search = $request->columns[7]["search"]["value"] . '%';
        $remaining_search = $request->columns[8]["search"]["value"] . '%';
        $branch_search = $request->columns[9]["search"]["value"] . '%';
        $course_search = $request->columns[10]["search"]["value"] . '%';
        $created_by_search = $request->columns[11]["search"]["value"] . '%';
        $updated_by_search = $request->columns[12]["search"]["value"] . '%';
        $created_at_search = $request->columns[12]["search"]["value"] . '%';
        $updated_at_search = $request->columns[12]["search"]["value"] . '%';
        $filtered_receipts = Receipt::select("branches.id as branch_id", "branches.name  as branch_name", "courses.id as course_id", "courses.name as course_name", "student_info.first_name", "student_info.surname", "student_info.phone1", "receipts.id", "receipts.student_id", "receipts.title", "receipts.course_id", "receipts.branch_id", "receipts.cost", "receipts.paid", "receipts.voucher", "receipts.voucher_code", "receipts.remaining", "receipts.creator_id", "receipts.updated_by", "receipts.created_at", "receipts.updated_at")
            ->leftJoin("users as student_info", "student_info.id", "=", "receipts.student_id")
            ->leftJoin("users as created_by_info", "created_by_info.id", "=", "receipts.creator_id")
            ->leftJoin("users as updated_by_info", "updated_by_info.id", "=", "receipts.updated_by")
            ->leftJoin("courses", "receipts.course_id", "=", "courses.id")
            ->leftJoin("branches", "branches.id", "=", "receipts.branch_id")
            ->where(function ($query) use ($global_search_value) {
                $query->where(DB::raw('CONCAT_WS(" ", student_info.first_name, student_info.surname)'), "like", "%$global_search_value%")
                    ->orWhere(DB::raw('student_info.phone1'), "like", "$global_search_value%")
                    ->orWhere(DB::raw('receipts.id'), "like", "%$global_search_value%")
                    ->orWhere(DB::raw('receipts.title'), "like", "%$global_search_value%")
                    ->orWhere(DB::raw('courses.name'), "like", "%$global_search_value%")
                    ->orWhere(DB::raw('branches.name'), "like", "%$global_search_value%")
                    ->orWhere(DB::raw('receipts.cost'), "like", "%$global_search_value%")
                    ->orWhere(DB::raw('receipts.paid'), "like", "%$global_search_value%")
                    ->orWhere(DB::raw('receipts.remaining'), "like", "%$global_search_value%")
                    ->orWhere(DB::raw('receipts.voucher'), "like", "%$global_search_value%")
                    ->orWhere(DB::raw('receipts.voucher_code'), "like", "$global_search_value%")
                    ->orWhere(DB::raw('receipts.created_at'), "like", "%$global_search_value%")
                    ->orWhere(DB::raw('receipts.updated_at'), "like", "%$global_search_value%")
                    ->orWhere(DB::raw('CONCAT_WS(" ", created_by_info.first_name, created_by_info.surname)'), "like", "%$global_search_value%")
                    ->orWhere(DB::raw('CONCAT_WS(" ", updated_by_info.first_name, updated_by_info.surname)'), "like", "%$global_search_value%");
            })
            ->whereRaw("COALESCE(CONCAT_WS(' ', student_info.first_name, student_info.surname), '') like ?", [$student_search])
            ->whereRaw("COALESCE(CONCAT_WS(' ', created_by_info.first_name, created_by_info.surname), '') like ?", [$created_by_search])
            ->whereRaw("COALESCE(CONCAT_WS(' ', updated_by_info.first_name, updated_by_info.surname), '') like ?", [$updated_by_search])
            ->WhereRaw("COALESCE(receipts.id, '') like ?", [$id_search])
            ->whereRaw("COALESCE(receipts.title, '') like ?", [$title_search])
            ->whereRaw("COALESCE(receipts.cost, '') like ?", [$cost_search])
            ->whereRaw("COALESCE(receipts.paid, '') like ?", [$paid_search])
            ->whereRaw("COALESCE(receipts.voucher, '') like ?", [$voucher_search])
            ->whereRaw("COALESCE(receipts.remaining, '') like ?", [$remaining_search])
            ->whereRaw("COALESCE(branches.name, '') like ?", [$branch_search])
            ->whereRaw("COALESCE(courses.name, '') like ?", [$course_search])
            ->whereRaw("COALESCE(receipts.created_at, '') like ?", [$created_at_search])
            ->whereRaw("COALESCE(receipts.updated_at, '') like ?", [$updated_at_search])
            ->whereRaw("$leads_filtered_by_permission_sql")
            ->with("student")
            ->with("creator")
            ->with("updated_user")
            ->skip($request->start)
            ->take($request->length)
            ->orderByRaw("$order_by_field $order_dir")
            ->wheredate("receipts.created_at", ">=", $from)
            ->wheredate("receipts.created_at", "<=", $to)
            ->get();
        #################  </leads_Page_with_filter> #################

        ################# <pagination_info> ##########################
        $total_leads_count = Receipt::count();

        $filtered_leads_count = Receipt::select("branches.id", "branches.name as branch_name", "courses.id", "courses.name as course_name", "student_info.first_name", "student_info.surname", "student_info.phone1", "receipts.id", "receipts.student_id", "receipts.title", "receipts.course_id", "receipts.branch_id", "receipts.cost", "receipts.paid", "receipts.voucher", "receipts.remaining", "receipts.creator_id", "receipts.updated_by", "receipts.created_at", "receipts.updated_at")
            ->leftJoin("users as student_info", "student_info.id", "=", "receipts.student_id")
            ->leftJoin("users as created_by_info", "created_by_info.id", "=", "receipts.creator_id")
            ->leftJoin("users as updated_by_info", "updated_by_info.id", "=", "receipts.updated_by")
            ->leftJoin("courses", "receipts.course_id", "=", "courses.id")
            ->leftJoin("branches", "branches.id", "=", "receipts.branch_id")
            ->where(function ($query) use ($global_search_value) {
                $query->where(DB::raw('CONCAT_WS(" ", student_info.first_name, student_info.surname)'), "like", "%$global_search_value%")
                    ->orWhere(DB::raw('student_info.phone1'), "like", "$global_search_value%")
                    ->orWhere(DB::raw('receipts.id'), "like", "%$global_search_value%")
                    ->orWhere(DB::raw('receipts.title'), "like", "%$global_search_value%")
                    ->orWhere(DB::raw('courses.name'), "like", "%$global_search_value%")
                    ->orWhere(DB::raw('branches.name'), "like", "%$global_search_value%")
                    ->orWhere(DB::raw('receipts.cost'), "like", "%$global_search_value%")
                    ->orWhere(DB::raw('receipts.paid'), "like", "%$global_search_value%")
                    ->orWhere(DB::raw('receipts.remaining'), "like", "%$global_search_value%")
                    ->orWhere(DB::raw('receipts.voucher'), "like", "%$global_search_value%")
                    ->orWhere(DB::raw('receipts.voucher_code'), "like", "$global_search_value%")
                    ->orWhere(DB::raw('receipts.created_at'), "like", "%$global_search_value%")
                    ->orWhere(DB::raw('receipts.updated_at'), "like", "%$global_search_value%")
                    ->orWhere(DB::raw('CONCAT_WS(" ", created_by_info.first_name, created_by_info.surname)'), "like", "%$global_search_value%")
                    ->orWhere(DB::raw('CONCAT_WS(" ", updated_by_info.first_name, updated_by_info.surname)'), "like", "%$global_search_value%");
            })
            ->whereRaw("COALESCE(CONCAT_WS(' ', student_info.first_name, student_info.surname), '') like ?", [$student_search])
            ->whereRaw("COALESCE(CONCAT_WS(' ', created_by_info.first_name, created_by_info.surname), '') like ?", [$created_by_search])
            ->whereRaw("COALESCE(CONCAT_WS(' ', updated_by_info.first_name, updated_by_info.surname), '') like ?", [$updated_by_search])
            ->WhereRaw("COALESCE(receipts.id, '') like ?", [$id_search])
            ->whereRaw("COALESCE(receipts.title, '') like ?", [$title_search])
            ->whereRaw("COALESCE(receipts.cost, '') like ?", [$cost_search])
            ->whereRaw("COALESCE(receipts.paid, '') like ?", [$paid_search])
            ->whereRaw("COALESCE(receipts.voucher, '') like ?", [$voucher_search])
            ->whereRaw("COALESCE(receipts.remaining, '') like ?", [$remaining_search])
            ->whereRaw("COALESCE(branches.name, '') like ?", [$branch_search])
            ->whereRaw("COALESCE(courses.name, '') like ?", [$course_search])
            ->whereRaw("COALESCE(receipts.created_at, '') like ?", [$created_at_search])
            ->whereRaw("COALESCE(receipts.updated_at, '') like ?", [$updated_at_search])
            ->whereRaw("$leads_filtered_by_permission_sql")
            ->orderByRaw("$order_by_field $order_dir")
            ->wheredate("receipts.created_at", ">=", $from)
            ->wheredate("receipts.created_at", "<=", $to)
            ->count();

        ################# </pagination_info> ########################


        $response_for_datatables = new stdClass;
        $response_for_datatables->draw = $request->draw;
        $response_for_datatables->recordsTotal = $total_leads_count;
        if ($filtered_leads_count == $total_leads_count) {
            $response_for_datatables->recordsFiltered = $total_leads_count;
        } elseif ($filtered_leads_count < $total_leads_count) {
            $response_for_datatables->recordsFiltered = $filtered_leads_count;
        } else {
            $response_for_datatables->recordsFiltered = $total_leads_count;
        }
        $response_for_datatables->data = $filtered_receipts;
        return $response_for_datatables;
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
        if (!hasAbility(['add_receipts'])) {
            return ["error" => "You don't have sufficient permissions to perform this action."];
        }
        ############################ <validation_of_the_form_fields> #########################
        $rules = $this->getRules('storeAndUpdate');
        $messages = $this->getMessages('storeAndUpdate');
        $validator = Validator::make($request->all(), $rules, $messages);
        if ($validator->fails()) {
            return $validator->errors();
        }

        $receipt = new Receipt;

        $transaction = new FinancialTransaction;
        

        $student_course = CoursesUser::where("user_id", $request->student)->where("course_id", $request->course)->first();
        if (!$student_course) {
            return ["error" => "The student is not enrolled in the selected course."];
        }

        $voucher = Voucher::where("code", $request->voucher_code)->first();
        if ($voucher and $voucher->course_id != $request->course) {
            return ["error" => "This voucher is not for this course."];
        }

        $discount = 0;
        if ($request->voucher_code) {
            if ($voucher) {
                $info = new stdClass;
                $info->price = $request->cost;
                $info->course = $request->course;
                $info->user_id = $request->student;
                $getVoucherDiscount = getVoucher($request->voucher_code, $info); //get voucher discount value
                if (!is_array($getVoucherDiscount) or !array_key_exists("discount", $getVoucherDiscount)) {
                    return $getVoucherDiscount;
                }
                $discount = $getVoucherDiscount["discount"];
            } else {
                return ["error" => "Please enter a valid voucher code."];
            }
        }

        if ($request->cost < $request->remaining + $request->paid + $discount) {
            return ["error" => "Cost cannot be lower than the paid + discount + remaining."];
        }
        ######################## </validation_of_the_form_fields> ##############################
        if ($voucher and $voucher->code != $receipt->voucher_code) {
            $voucher->times_used += 1;
        }

        $receipt->student_id = $request->student;
        $receipt->title = $request->title;
        $receipt->course_id = $student_course->course_id;
        $receipt->branch_id = $request->branch;
        $receipt->cost = $request->cost;
        $receipt->paid = $request->paid;
        $receipt->voucher_code = $request->voucher_code;
        $receipt->voucher = $discount;
        $receipt->remaining = $receipt->cost - $receipt->paid - $receipt->voucher;
        $receipt->creator_id = session()->get("user");
        $receipt->updated_by = session()->get("user");

        $transaction->amount = $receipt->paid;
        $transaction->description = $receipt->title;
        $transaction->in_out = $transaction->amount > 0 ? "Opt-in" : "Opt-out";
        $transaction->type = "manual";
        $transaction->confirmed = 1;
        $transaction->branch_id = $receipt->branch_id;
        $transaction->creator_id = session()->get("user");
        $transaction->updated_by = session()->get("user");

        DB::transaction(function () use ($receipt, $transaction, $voucher, $request) {
            if ($voucher) {
                $voucher->save();
            }

            $receipt->save();
            $transaction->receipt_id = $receipt->id;
            $transaction->save();
        });

        return ["success" => "Added Successfully!"];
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
     * Pay Student installments.
     * @param  \App\Models\User  $user
     * @return view of student options
     */
    public function payInstallments(Request $request, Receipt $receipt)
    {
        //check permissions
        if (!hasAbility(['pay_installments'])) {
            abort(403);
        }
        ############################ <validation of the form fields> #########################
        $rules = $this->getRules('installments');
        $messages = $this->getMessages('installments');
        $validator = Validator::make($request->all(), $rules, $messages);
        if ($validator->fails()) {
            return $validator->errors();
        }
        if ($receipt->cost - $receipt->voucher < ($request->paid_money + $receipt->paid)) {
            return ["error" => "The paid money can't be greater than the total money."];
        }
        if ($request->paid_money > $receipt->remaining) {
            return ["error" => "The paid money can't be greater than the remaining money."];
        }
        ######################## </validation of the form fields> ##############################
        try {
            //add a new receipt for this installment
            $new_receipt = new receipt;
            $new_receipt->student_id            =   $receipt->student_id;
            $new_receipt->cost                  =   $request->paid_money;
            $new_receipt->paid                  =   $request->paid_money;
            $new_receipt->title                 =   $receipt->title . "(installment of: " . $receipt->id . ") Remaining: " . ($receipt->remaining - $new_receipt->paid);
            $new_receipt->course_id             =   $receipt->course_id;
            $new_receipt->voucher               =   '0';
            $new_receipt->remaining             =   '0';
            $new_receipt->branch_id             = session()->get('used_branch');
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
            $transaction->description   = 'Installment For "' . $receipt->title . '"';
            $transaction->amount        = $new_receipt->paid;
            $transaction->in_out        = "Opt-in";
            $transaction->receipt_id    = $new_receipt->id;
            $transaction->confirmed     = "1";
            $transaction->type          = "installment";
            $transaction->branch_id     = session()->get('used_branch');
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
            $student_report_note->notes      = 'Paid an installment for "' . $receipt->title . '" with an amount of ' . $new_receipt->paid;
            $student_report_note->creator_id = session()->get("user");
            $student_report_note->updated_by = session()->get("user");
            $student_report_note->save();

            return [
                "success" => "The installment was updated successfully.",
                "receipt_link" => route("print.receipt", ["receipt" => $new_receipt->id])
            ];
        } catch (\Exception $ex) {
            return ['error' => $ex->getMessage()];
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
        if (!hasAbility(['pay_installments'])) {
            abort(403);
        }
        try {
            $receiptsWithRemainings = Receipt::where('student_id', '=', $user->id)
                ->where('remaining', '>', 0)
                ->get();
            foreach ($receiptsWithRemainings as  $receipt) {
                $receipt->text = $receipt->title;
            }
            return $receiptsWithRemainings;
        } catch (\Exception $ex) {
            //return ['error' => $ex->getMessage()];
            return ['error' => 'Something went wrong.'];
        }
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
        //check permissions
        if (!hasAbility(['edit_receipts'])) {
            return ["error" => "You don't have sufficient permissions to perform this action."];
        }
        ############################ <validation_of_the_form_fields> #########################
        $rules = $this->getRules('storeAndUpdate');
        $messages = $this->getMessages('storeAndUpdate');
        $validator = Validator::make($request->all(), $rules, $messages);
        if ($validator->fails()) {
            return $validator->errors();
        }

        $transaction = FinancialTransaction::where("receipt_id", $receipt->id)->first();
        if (!$transaction) {
            return ["error" => "The financial transaction of the receipt cannot be found."];
        }

        $student_course = CoursesUser::where("user_id", $request->student)->where("course_id", $request->course)->first();
        if (!$student_course) {
            return ["error" => "The student is not enrolled in the selected course."];
        }

        $voucher = Voucher::where("code", $request->voucher_code)->first();
        if ($voucher and $voucher->course_id != $request->course) {
            return ["error" => "This voucher is not for this course."];
        }

        $discount = 0;
        if ($request->voucher_code) {
            if ($voucher) {
                $info = new stdClass;
                $info->price = $request->cost;
                $info->course = $request->course;
                $info->user_id = $request->student;
                $getVoucherDiscount = getVoucher($request->voucher_code, $info); //get voucher discount value
                if (!is_array($getVoucherDiscount) or !array_key_exists("discount", $getVoucherDiscount)) {
                    return $getVoucherDiscount;
                }
                $discount = $getVoucherDiscount["discount"];
            } else {
                return ["error" => "Please enter a valid voucher code."];
            }
        }

        if ($request->cost < $request->remaining + $request->paid + $discount) {
            return ["error" => "Cost cannot be lower than the paid + discount + remaining."];
        }
        ######################## </validation_of_the_form_fields> ##############################
        if ($voucher and $voucher->code != $receipt->voucher_code) {
            $voucher->times_used -= 1;
        }

        $receipt->student_id = $request->student;
        $receipt->title = $request->title;
        $receipt->course_id = $student_course->course_id;
        $receipt->branch_id = $request->branch;
        $receipt->cost = $request->cost;
        $receipt->paid = $request->paid;
        $receipt->voucher_code = $request->voucher_code;
        $receipt->voucher = $discount;
        $receipt->remaining = $request->remaining;
        $receipt->updated_by = session()->get("user");

        $transaction->amount = $receipt->paid;

        DB::transaction(function () use ($receipt, $transaction, $voucher, $request) {
            if ($voucher) {
                $voucher->save();
            }

            $receipt->save();
            $transaction->save();
        });

        return ["success" => "Updated Successfully!"];
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\receipt  $receipt
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, receipt $receipt)
    {
        //check permissions
        if (!hasAbility(['delete_receipts'])) {
            return ["error" => "You don't have sufficient permissions to perform this action."];
        }

        $rules = $this->getRules("delete");
        $messages = [];
        $validator = validator::make($request->all(), $rules, $messages);
        if ($validator->fails()) {
            return $validator->errors();
        }

        //check user's password confirmation
        $userData =  user::findOrFail(session()->get("user"));
        if (!$userData) return ["error" => "Your account seems to be deleted."];
        //if the password is correct, check if the user is suspended
        if (Hash::check($request->password, $userData->password)) {
            if ($userData->suspended) {
                return ["error" => "Your account is suspended."];
            }
        } else {
            return ["error" => "Wrong Password."];
        }

        try {
            DB::transaction(function () use ($receipt) {
                $receipt->transaction->delete();
                $receipt->delete();
            });
        } catch (\Exception $ex) {
            return ["error" => "Something went wrong."];
            return ['error' => $ex->getMessage()];
        }

        return ["success" => "Deleted successfully!"];
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\receipt  $receipt
     * @return \Illuminate\Http\Response
     */
    public function lastReceiptByEmployee(receipt $receipt)
    {
        try {
            $receipt =  Receipt::select("id", "creator_id")
                ->where("creator_id", session()->get("user"))
                ->orderBy("id", "DESC")
                ->first();
            if ($receipt) {
                return ['receipt_link' => Route('print.receipt', ['receipt' => $receipt->id, 'type' => 'single'])];
            }
        } catch (\Exception $ex) {
            return ['error' => $ex->getMessage()];
        }
    }

    /**
     * Get the forms validation rules by method name.
     *
     * @param    $methodName
     * @return \Illuminate\Http\Response
     */
    protected function getRules($methodName)
    {
        switch ($methodName) {
            case "installments":
                $rules = [
                    'installment'   => 'required|exists:receipts,id',
                    'paid_money'    => 'required|numeric|min:1'
                ];
                return $rules;
                break;
            case "storeAndUpdate":
                $rules = [
                    'student'           => 'required|exists:users,id',
                    'course'            => 'required|exists:courses,id',
                    'branch'            => [
                        'required',
                        Rule::exists("branches", "id")->whereIn("id", auth()->user()->switchable_branches)
                    ],
                    'title'             => 'required|max:255',
                    'cost'              => 'required|numeric',
                    'paid'              => 'required|numeric',
                    'voucher_code'      => 'nullable|exists:vouchers,code',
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
        switch ($methodName) {
            case "installments":
                return $messages = [
                    'installment.required'      => 'Please select the insallment.',
                    'installment.exists'        => 'This installment doesn\'t exist.',
                    'paid_money.required'       => 'please fill out the paid field.',
                    'paid_money.numeric'        => 'The paid value is invalid.',
                    'paid_money.min'            => 'Paid Money can\'t be 0.',
                ];
                break;
            case "storeAndUpdate":
                return $messages = [];
                break;
        }
    }
}
