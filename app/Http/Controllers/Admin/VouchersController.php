<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Voucher;
use Illuminate\Http\Request;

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
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Voucher  $voucher
     * @return \Illuminate\Http\Response
     */
    public function show(Voucher $voucher)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Voucher  $voucher
     * @return \Illuminate\Http\Response
     */
    public function edit(Voucher $voucher)
    {
        //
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
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Voucher  $voucher
     * @return \Illuminate\Http\Response
     */
    public function destroy(Voucher $voucher)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  $code
     * @param  $type
     * @param  $course
     * @return \Illuminate\Http\Response
     */
    public function getVoucher($code, $type = "general", $info = [])
    {
        return getVoucher($code, $type, $info);
    }
}
