@extends('layouts.master2', ['global_loader' => false])
@section('css')
<style>
    @media print {
        @page { margin: 0; 
            size: A5 landscape;
            margin: 0 10mm 0 10mm;
        }
        body, body p { 
            
            font-size: 20px !important;
        }
        .invoice-header {
            display        : flex;
            justify-content: space-between;
            flex-direction : row-reverse;
            justify-items: center;
            height: 100px;
        }
    }
    .watermark{
        position: absolute;
        top: 100px;
        left: 150px;
        z-index: 2;
        opacity: 0.15;
        height: 600px;
    }
    .card-body{
        margin-top: 25px;
        border: solid rgb(0, 0, 0);
        border-width: thin;
        overflow:hidden;
        display:block;
        box-sizing: border-box;
    }
</style>

@endsection

@section('content')
				<!-- row -->
                <img class="watermark" src="/public/assets/img/brand/favicon-white.png">

				<div class="row row-sm receipt">
					<div class="col-md-12 col-xl-12">
						<div class=" main-content-body-invoice">
							<div class="card card-invoice">
								<div class="card-body">
									<div class="invoice-header">
										<h1 class="invoice-title">Invoice</h1>
                                        
										<div class="">
                                            <h2 class="page-header">
                                            <img src="{{ url('/') }}/public/assets/img/brand/favicon-white.png"
                                                style="width:50px; height:50px;">
                                            {{ $site_settings->name }}
                                            </h2>
                                            <span class="d-inline-block mg-l-70">House Of Languages</span>
                                            
										</div><!-- billed-from -->
									</div><!-- invoice-header -->
                                    @if ($type=="single")
                                    <div class="row mg-t-20">
										<div class="col-6">
											<label class="tx-gray-600">Billed To</label>
											<div class="billed-to">
												<h6>{{ $receipt->student->fullName }}</h6>
												<p>Tel No: {{$receipt->student->phone1}}</p>
											</div>
										</div>
										<div class="col-6">
											<label class="tx-gray-600">Invoice Information</label>
											<p class="invoice-info-row"><span>Invoice No</span> <span>{{ sprintf('%07s', $receipt->id) }}</span></p>
                                            @if($receipt->course)
											    <p class="invoice-info-row"><span>Course</span> <span>{{ $receipt->course->name }}</span></p>
                                            @endif
											<p class="invoice-info-row"><span>Issue Date:</span> <span>{{ date('d/M/Y', strtotime($receipt->created_at)) }}</span></p>
											<p class="invoice-info-row"><span>Employee:</span> <span>{{ $receipt->creator->fullName }}</span></p>
										</div>
									</div>
                                    @endif
									
									<div class="table-responsive mg-t-40">
                                        @switch($type)
                                            @case("bulk")
                                                <table class="table table-invoice border  mb-0">
                                                    <thead>
                                                        <tr>
                                                            <th class="text-left">No.</th>
                                                            <th class="text-left">Attachment</th>
                                                            <th>Payer</th>
                                                            <th>Paid</th>
                                                            <th>Remaining</th>
                                                            <th>Paid On</th>
                                                            <th>Employee</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            @foreach ($receipts as $receipt)
                                                            <tr>
                                                                <td>{{ sprintf('%07s', $receipt->id) }}</td>
                                                                <td>{{ $receipt->title }}</td>
                                                                <td>{{ $receipt->student->fullname }}</td>
                                                                <td>{{ $receipt->paid }}</td>
                                                                <td>{{ $receipt->remaining }}</td>
                                                                <td>{{ $receipt->created_at }}</td>
                                                                <td>{{ $receipt->creator->fullname }}</td>
                                                            </tr>
                                                        @endforeach
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            @break
                                            @default
                                                <table class="table table-invoice border text-md-nowrap mb-0">
                                                    <thead>
                                                        <tr>
                                                            <th class="text-left">#</th>
                                                            <th class="text-left">Attachment</th>
                                                            <th class="text-center">Cost</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td>1</td>
                                                            <td class="text-left">{{ $receipt->title }}</td>
                                                            <td class="text-center">{{ $receipt->cost }}</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                        @endswitch
										
									</div>
                                    <div class="row  mg-t-10">
                                        <div class="col-6">
                                            <div class="invoice-notes">
                                                <label class="main-content-label tx-13">Notes</label>
                                                <p class="text-muted well well-sm shadow-none" style="margin-top: 10px;">
                                                    Contact us on +201094401743 / 0502249441 for any inquiries.
                                                </p>
                                                <p class="text-muted well well-sm shadow-none" style="margin-top: 10px;">
                                                    The prices above are Limited-Time Offers.
                                                </p>
                                            </div><!-- invoice-notes -->
                                        </div>
                                        <div class="col-6">
                                            @switch($type)
                                                @case("bulk")
                                                    <table class="table table-borderless text-md-nowrap mb-0">
                                                        <tbody>
                                                            <tr class="border-bottom">
                                                                <td class="tx-right tx-uppercase tx-bold tx-inverse">Total Due</td>
                                                                <td class="tx-right" colspan="2">
                                                                    <h4 class="tx-primary tx-bold">{{ $receipts->sum("paid") +  $receipts->sum("voucher") + $receipts->sum("remaining")}}EGP</h4>
                                                                </td>
                                                            </tr>
                                                            <tr class="border-bottom">
                                                                <td class="tx-right">Paid</td>
                                                                <td class="tx-right" >{{ $receipts->sum("paid") }}EGP</td>
                                                            </tr>
                                                            <tr class="border-bottom">
                                                                <td class="tx-right">Discount</td>
                                                                @if ($receipts->sum("voucher") > 0)
                                                                    <td class="tx-right">-{{ $receipts->sum("voucher") }}LE</td>
                                                                @else
                                                                    <td class="tx-right">0LE</td>
                                                                @endif
                                                            </tr>
                                                            <tr >
                                                                <td class="tx-right">Remaining</td>
                                                                <td class="tx-right" >{{ $receipts->sum("remaining") }}EGP</td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                    
                                                @break
                                                @default
                                                    <table class="table table-borderless text-md-nowrap mb-0">
                                                        <tbody>
                                                            <tr class="border-bottom">
                                                                <td class="tx-right tx-uppercase tx-bold tx-inverse">Total Due</td>
                                                                <td class="tx-right" colspan="2">
                                                                    <h4 class="tx-primary tx-bold">{{$receipt->cost}}EGP</h4>
                                                                </td>
                                                            </tr>
                                                            <tr class="border-bottom">
                                                                <td class="tx-right">Paid</td>
                                                                <td class="tx-right" >{{ $receipt->paid}}EGP</td>
                                                            </tr>
                                                            <tr class="border-bottom">
                                                                <td class="tx-right">Discount</td>
                                                                @if ($receipt->voucher > 0)
                                                                    <td class="tx-right">-{{ $receipt->voucher }}LE</td>
                                                                @else
                                                                    <td class="tx-right">0LE</td>
                                                                @endif
                                                            </tr>
                                                            <tr >
                                                                <td class="tx-right">Remaining</td>
                                                                <td class="tx-right" >{{ $receipt->cost - $receipt->voucher - $receipt->paid }}EGP</td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                            @endswitch
                                            
                                        </div>
                                    </div>
								</div>
							</div>
						</div>
					</div><!-- COL-END -->
				</div>
				<!-- row closed -->
			</div>
			<!-- Container closed -->
		</div>
		<!-- main-content closed -->
@endsection
@section('js')
<script>
    $(document).ready(function () {
        
        window.print();
    })
    
</script>
@endsection