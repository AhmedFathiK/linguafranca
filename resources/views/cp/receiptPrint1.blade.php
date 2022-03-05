<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Lingua Franca | Invoice Print</title>
    <!-- Theme style -->
    <link rel="stylesheet" href="{{ url('/') }}/public/dist/css/adminlte.min.css">

    <style>
        
        @media print {
            @page { margin: 0; 
                size: A5 landscape;
                /*margin: 10mm;*/
            }
            body { margin: 1.6cm; }
        }
        .invoice-col {
            padding: 10px;
        }

        .watermark {
            position: absolute;
            top: 0;
            left: 200px;
            z-index: 1;
            margin: auto auto;
            opacity: 0.3;
            height: 600px;
        }

    </style>
    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ url('/') }}/public/plugins/fontawesome-free/css/all.min.css">
</head>

<body>
    <div class="wrapper">
        <img class="watermark" src="{{ url('/') }}/public/dist/img/copy-watermark.png">
        <!-- Main content -->
        <section class="invoice">
            <!-- title row -->
            <div class="row">
                <div class="col-12">
                    <h2 class="page-header">
                        <img src="{{ url('/') }}/public/assets/img/brand/favicon-white.png"
                            style="width:50px; height:50px;">
                        {{ $site_settings->name }}
                        <small class="float-right">Date: {{ date('d/M/Y') }}</small>
                    </h2>
                </div>
                <!-- /.col -->
            </div>
            @if ($type == 'single')
                <!-- info row -->
                <div class="row invoice-info">
                    <!-- /.col -->
                    <div class="col-sm-6 invoice-col">
                        <div class="row">
                            <div class="col-sm-6 invoice-col"><b>Receipt:</b></div>
                            <div class="col-sm-6 invoice-col"><b>{{ sprintf('%07s', $receipt->id) }}</b></div>
                        </div>
                        <div class="row">
                            <div class="col-sm-6 invoice-col"><b>Name:</b></div>
                            <div class="col-sm-6 invoice-col"><b>{{ $receipt->student->fullName }}</b></div>
                        </div>

                    </div>
                    <!-- /.col -->
                    <div class="col-sm-6 invoice-col">
                        <div class="row">
                            <div class="col-sm-6 invoice-col"><b>Course:</b></div>
                            <div class="col-sm-6 invoice-col"><b>{{ $receipt->course->name }}</b></div>
                        </div>
                        <div class="row">
                            <div class="col-sm-6 invoice-col"><b>Employee:</b></div>
                            <div class="col-sm-6 invoice-col"><b>{{ $receipt->creator->fullName }}</b></div>
                        </div>
                    </div>
                    <!-- /.col -->
                </div>
                <!-- /.row -->
            @endif


            <!-- Table row -->
            <div class="row">
                <div class="col-12 table-responsive">
                    @switch($type)
                        @case("bulk")
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Title</th>
                                    <th>Payer</th>
                                    <th>Paid</th>
                                    <th>Remaining</th>
                                    <th>Paid On</th>
                                    <th>Employee</th>
                                </tr>
                            </thead>
                            <tbody>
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
                                
                            </tbody>
                        </table>

                        @break
                        
                        @default
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Attachment</th>
                                    <th>Cost</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>1</td>
                                    <td>{{ $receipt->title }}</td>
                                    <td>{{ $receipt->cost }}</td>
                                </tr>
                            </tbody>
                        </table>
                    @endswitch
                    
                </div>
                <!-- /.col -->
            </div>
            <!-- /.row -->

            <div class="row">
                <!-- accepted payments column -->
                <div class="col-6">
                    <p class="lead">Information:</p>
                    <p class="text-muted well well-sm shadow-none" style="margin-top: 10px;">
                        Contact us on +201023734461 for any inquiries.
                    </p>
                    <p class="text-muted well well-sm shadow-none" style="margin-top: 10px;">
                        The prices in this receipt are Limited-Time Offers.
                    </p>
                </div>
                <!-- /.col -->
                <div class="col-6">
                    <p class="lead">Payment</p>

                    <div class="table-responsive">
                        @switch($type)
                            @case("bulk")
                                <table class="table">
                                    <tr>
                                        <th style="width:50%">ToTal:</th>
                                        <td>{{ $receipts->sum("paid") +  $receipts->sum("voucher") + $receipts->sum("remaining")}}LE</td>
                                    </tr>
                                    <tr>
                                        <th>Discount</th>
                                        @if ($receipts->sum("voucher") > 0)
                                            <td>-{{ $receipts->sum("voucher") }}LE</td>
                                        @else
                                            <td>0LE</td>
                                        @endif
        
                                    </tr>
                                    <tr>
                                        <th>Paid:</th>
                                        <td>{{ $receipts->sum("paid") }}LE</td>
                                    </tr>
                                    <tr>
                                        <th>Remaining:</th>
                                        <td>{{ $receipts->sum("remaining") }}LE</td>
                                    </tr>
                                </table>
                            @break

                            @default
                            <table class="table">
                                <tr>
                                    <th style="width:50%">ToTal:</th>
                                    <td>{{ $receipt->cost }}LE</td>
                                </tr>
                                <tr>
                                    <th>Discount</th>
                                    @if ($receipt->voucher > 0)
                                        <td>-{{ $receipt->voucher }}LE</td>
                                    @else
                                        <td>0LE</td>
                                    @endif
    
                                </tr>
                                <tr>
                                    <th>Paid:</th>
                                    <td>{{ $receipt->paid }}LE</td>
                                </tr>
                                <tr>
                                    <th>Remaining:</th>
                                    <td>{{ $receipt->remaining }}LE</td>
                                </tr>
                            </table>
                        @endswitch
                        
                    </div>
                </div>
                <!-- /.col -->
            </div>
            <!-- /.row -->
        </section>
        <!-- /.content -->
    </div>
    <!-- ./wrapper -->
    <!-- Page specific script -->
    <script>
        window.addEventListener("load", window.print());
    </script>
</body>

</html>
