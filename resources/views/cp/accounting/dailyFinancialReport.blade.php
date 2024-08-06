@extends('layouts.admin-master', ['datatable' => true, 'datepicker'=> true])
@section('css')
    <style>
        .actionsIcons{
            width: 70px !important;
            max-width: 70px !important;
            padding: 5px !important;
        }
        .fa-stack{
            margin: 2px -3px;
            
        }
        .fa-stack .fas.fa-stack-1x{
            color: #363636;
        }
        .fa-stack .fas.fa-circle{
            color: rgb(148, 165, 182);
        }
        .fa-stack:hover .fas.fa-circle{
            color: lightslategray;
        }
        .fa-stack:hover .fas.fa-stack-1x{
            color: white;
        }
        td{
            text-align: center; 
        }
        
    </style>
@endsection

@section('page-header')
<div class="breadcrumb-header justify-content-between">
    
    <div class="my-auto">
        <div class="d-flex">
            <h4 class="content-title mb-0 my-auto">Accounting</h4> <span class="text-muted mt-1 tx-13 mx-2 mb-0"> / Reports / Daily Financial Report</span>
        </div>
    </div>
    <div class="d-flex my-xl-auto right-content">
        <div class="pr-1 mb-3 mb-xl-0">
            <a type="button" id="show_filter" data-toggle="collapse" href="#table_date_filter" class="btn btn-info  btn-icon mr-2"><i class="mdi mdi-filter-variant"></i></a>
        </div>
    </div>
</div>
@endsection

@section('content')
    <!-- Main content -->
    <div class="content-container">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title"></h3>
                        <div class="container">
                            <div class="row collapse"  id="table_date_filter">
                                <div class="col-12 col-lg-5 pb-3">
                                    <div class="input-group date" id="filter_from" data-target-input="nearest">
                                        <div class="input-group-prepend" data-target="#filter_from" data-toggle="datetimepicker">
                                            <div class="input-group-text">From:</div>
                                        </div>
                                        <input id="input_filter_from" name="from" type="text" class="form-control datetimepicker-input" data-target="#filter_from"/>
                                        <div class="input-group-append" data-target="#filter_from" data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-clock"></i></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12  col-lg-5  pb-3">
                                        <div class="input-group date" id="filter_to" data-target-input="nearest">
                                            <div class="input-group-prepend" data-target="#filter_from" data-toggle="datetimepicker">
                                                <div class="input-group-text">To:</div>
                                            </div>
                                            <input id="input_filter_to" name="to" type="text" class="form-control datetimepicker-input" data-target="#filter_to"/>
                                            <div class="input-group-append" data-target="#filter_to" data-toggle="datetimepicker">
                                                <div class="input-group-text"><i class="fa fa-clock"></i></div>
                                            </div>
                                        </div>
                                </div>
                                <div class="col-12 col-lg-2 d-flex justify-content-end justify-content-lg-start">
                                    <div class="pr-1 mb-3 mb-xl-0">
                                        <button id="filterbtn" class="btn btn-secondary btn-icon"><i class="fas fa-filter"></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- /.card-header -->
                    <div class="card-body table-responsive">
                        <h3>Report Information</h3>
                        
                        <div class="row">
                            <div class="col-12 col-sm-4">
                                <div class="form-group">
                                    <label>Income</label>
                                    <input class="form-control" value="{{$page_data['income']}} EGP" readonly disabled>
                                </div>
                            </div>
                            
                            <div class="col-12 col-sm-4">
                                <div class="form-group">
                                    <label>Outgoing</label>
                                    <input class="form-control" value="{{$page_data['outgoing']}} EGP" readonly disabled>
                                </div>
                            </div>
                            
                            <div class="col-12 col-sm-4">
                                <div class="form-group">
                                    <label>Net Income</label>
                                    <input class="form-control" value="{{$page_data['income'] + $page_data['outgoing']}} EGP" readonly disabled>
                                </div>
                            </div>
                            <div class="col-12"><h3>Details</h3></div>
                            <div class="col-12 col-sm-4">
                                <div class="form-group">
                                    <label>New Enrollments</label>
                                    <input class="form-control" value="{{$page_data['enrollments']}} EGP" readonly disabled>
                                </div>
                            </div>
                            <div class="col-12 col-sm-4">
                                <div class="form-group">
                                    <label>Expenses</label>
                                    <input class="form-control" value="{{$page_data['expenses']}} EGP" readonly disabled>
                                </div>
                            </div>
                            <div class="col-12 col-sm-4">
                                <div class="form-group">
                                    <label>Manual Transactions</label>
                                    <input class="form-control" value="{{$page_data['manual_transactions']}} EGP" readonly disabled>
                                </div>
                            </div>
                            <div class="col-12 col-sm-3">
                                <div class="form-group">
                                    <label>Vouchers</label>
                                    <input class="form-control" value="{{$page_data['vouchers']}} EGP" readonly disabled>
                                </div>
                            </div>
                            <div class="col-12 col-sm-3">
                                <div class="form-group">
                                    <label>Exams</label>
                                    <input class="form-control" value="{{$page_data['exams']}} EGP" readonly disabled>
                                </div>
                            </div>
                            <div class="col-12 col-sm-3">
                                <div class="form-group">
                                    <label>Books</label>
                                    <input class="form-control" value="{{$page_data['books']}} EGP" readonly disabled>
                                </div>
                            </div>
                            <div class="col-12 col-sm-3">
                                <div class="form-group">
                                    <label>Offers</label>
                                    <input class="form-control" value="{{$page_data['offers']}} EGP" readonly disabled>
                                </div>
                            </div>
                            <div class="col-12 col-sm-3">
                                <div class="form-group">
                                    <label>Students' Processes</label>
                                    <input class="form-control" value="{{$page_data['processes']}} EGP" readonly disabled>
                                </div>
                            </div>
                            <div class="col-12 col-sm-3">
                                <div class="form-group">
                                    <label>Installments</label>
                                    <input class="form-control" value="{{$page_data['installments']}} EGP" readonly disabled>
                                </div>
                            </div>
                            <div class="col-12 col-sm-6">
                                <div class="form-group">
                                    <label>Treasury</label>
                                    <input class="form-control bg-info" value="{{$page_data['treasury']}} EGP" readonly disabled>
                                </div>
                            </div>
                        </div>
                        <div class="row mb-1">
                            <div class="col-12 col-md-6" id="table_btns"></div>
                            <div class="col-12 col-md-6 d-flex justify-content-end">
                                @if ($hasAbility["add_transactions"])
                                    <button data-toggle="modal" data-target="#addAndEditModal" data-process="new" class="btn btn-info"><i class="fas fa-plus"></i> Add Transaction</button>
                                @endif
                            </div>
                        </div>
                        <table id="transactions" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th></th>
                                    <th class="searchable"></th>
                                    <th class="searchable"></th>
                                    <th class="searchable"></th>
                                    <th class="searchable"></th>
                                    <th class="searchable"></th>
                                    <th class="searchable"></th>
                                </tr>
                                <tr>
                                    <form autocomplete="off">
                                        <th><input class="form-control" type="reset"></th>
                                        <th class="searchable"><input class="form-control" placeholder="Search Description" type="text"></th>
                                        <th class="searchable"><input class="form-control" placeholder="Search In/Out" type="text"></th>
                                        <th class="searchable"><input class="form-control" placeholder="Search Phone Number" type="text"></th>
                                        <th class="searchable"><input class="form-control" placeholder="Search Email" type="text" ></th>
                                        <th class="searchable"><input class="form-control" placeholder="Search Confirmed" type="text" ></th>
                                        <th class="searchable"><input class="form-control" placeholder="Search Created At" type="text" ></th>
                                    </form>
                                </tr>
                            </thead>
                            <tbody>
                                
                            </tbody>
                            
                        </table>
                    </div>
                    <!-- /.card-body -->
                </div>
                <!-- /.card -->
            </div>
        </div>
        @if ($hasAbility['add_transactions'] or $hasAbility['edit_transactions'])
        <div class="modal fade" id="addAndEditModal" tabindex="-1" role="dialog" aria-hidden="true">
            <form  id="transaction" action="" method="post">
                @method('POST')
                @csrf
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="transactionModalLabel">Add A Transaction</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="container-fluid">
                                <div class="row">
                                    <div class="col-12 form-group">
                                        <Label for="amount">Amount:</Label>
                                        <input type="number" name="amount" id="amount" value="0" required="required" class="form-control">
                                    </div>
                                    <div class="col-12 form-group" id="date_col">
                                        <label for="input__date">Date: </label>
                                        <div class="input-group date" id="date" data-target-input="nearest">
                                            <input id="input__date" name="date" type="text" class="form-control datetimepicker-input" data-target="#date"  data-toggle="datetimepicker" required />
                                            <div class="input-group-append" data-target="#date" data-toggle="datetimepicker">
                                                <div class="input-group-text"><i class="fa fa-clock"></i></div>
                                            </div>
                                        </div>
                                    </div>
                                    @if($hasAbility["edit_transactions"])
                                        <div class="col-12 form-group">
                                            <Label for="confirmation">Confirmed:</Label>
                                            <select class="form-control" name="confirmed" id="confirmation">
                                                <option value="0" selected>Not Yet</option>
                                                <option value="1">Yes</option>
                                                <option value="-1">No</option>
                                            </select>
                                        </div>
                                    @endif
                                    @if($hasAbility["edit_transactions"])
                                        <div class="col-12 form-group">
                                            <Label for="transaction_branch">Branch:</Label>
                                            <select class="form-control" name="branch" id="transaction_branch">
                                                @foreach ($page_data["branches"] as $branch)
                                                    @if ($branch->id == session()->get("used_branch"))
                                                        <option value="{{$branch->id}}" selected>{{$branch->name}}</option>
                                                    @else
                                                        <option value="{{$branch->id}}">{{$branch->name}}</option>
                                                    @endif
                                                    
                                                @endforeach
                                            </select>
                                        </div>
                                    @endif
                                    <div class="col-12 form-group">
                                        <Label for="description">Description:</Label>
                                        <textarea name="description" id="description" maxlength="200" class="form-control"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button id="closeTransactionModal" type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                            <button id="transactionSubmit" type="submit" class="btn btn-primary" onclick="">Add</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    @endif
    </div><!-- /.container-fluid -->
    <!-- /.content -->
@endsection

@section('js')
        <script>
            $(document).ready(function () {

                //{{--############################# <initialize_tempusdominus-datetime-picker> #############################--}}
                    $('#filter_from').datetimepicker({
                        format: 'YYYY-MM-DD',
                        date: moment()
                    });
                    $('#filter_to').datetimepicker({
                        format: 'YYYY-MM-DD',
                        date: moment()
                    });

                    $('#date').datetimepicker({
                        icons: {
                            time: 'far fa-clock',
                            date: 'far fa-calendar',
                            up: 'fas fa-arrow-up',
                            down: 'fas fa-arrow-down',
                            previous: 'fas fa-chevron-left',
                            next: 'fas fa-chevron-right',
                            today: 'far fa-calendar-check-o',
                            clear: 'far fa-trash',
                            close: 'far fa-times'
                        },
                        format: 'YYYY-MM-DD HH:mm',
                        date: moment().startOf('day'),
                    });
                    
                //{{--############################# </initialize_tempusdominus-datetime-picker> #############################--}}

                //{{--############################# <tables_options> #############################--}}
                    var table = $('#transactions').DataTable({
                        orderCellsTop: true,
                        "processing": true,
                        "lengthMenu": [[10,20,50,100,-1], ["10", "20", "50", "100", "All"]],
                        fixedHeader: true,
                        "searching": true,
                        "order": [[ 1, "asc" ]],
                        autoWidth: false,
                        ajax:{
                            url:"{{route('get.transactions.ajax', ['from'=>"$from", 'to' => "$to"])}}",
                            dataSrc: "",
                            data:{
                                "_token": "{{csrf_token()}}"
                            },
                            type:"post"
                        },
                        "createdRow": function( row, data, dataIndex ) {
                            $(row).attr( 'id', "transaction_" + data['id'] );
                        },
                        "columns":[
                            {
                                data: 'id',
                                render: function ( data, type, row ) {
                                    var buttons = ''
                                        @if ($hasAbility["edit_transactions"])
                                            +'<a data-transactionid="'+data+'" data-process="edit" data-toggle="modal" data-target="#addAndEditModal" href="javascript:void(0)" title="Edit The Course">'+
                                                '<span class="fa-stack" style="vertical-align: top;">'+
                                                    '<i class="fas fa-circle fa-stack-2x"></i>'+
                                                    '<i  class="fas fa-edit fa-stack-1x"></i>'+
                                                '</span>'+
                                            '</a> '
                                        @endif
                                        @if ($hasAbility["delete_transactions"])
                                            +'<a href="javascript:void(0)" data-toggle="modal" data-target="#suspendUserModal" data-transactionid="'+data+'" title="Suspend the user">'+
                                                '<span class="fa-stack" style="vertical-align: top;">'+
                                                    '<i class="fas fa-circle fa-stack-2x"></i>'+
                                                    '<i class="fas fa-trash fa-stack-1x"></i>'+
                                                '</span>'+
                                            '</a>'
                                        @endif;
                                    return buttons;
                                },
                                className: "actionsIcons",
                                title: 'Actions', 
                            },
                            {
                                data: 'type',
                                title: 'Type'
                            },
                            {
                                data: 'description',
                                title: 'Description',
                                class: 'text-nowrap'
                            },
                            {
                                data: 'in_out',
                                title: 'In/Out'
                            },
                            {
                                data: 'amount',
                                title: 'Value'
                            },
                            {
                                data: 'confirmed',
                                render: function (data, type, row){
                                    var button = 'Unknown';
                                    switch (data) {
                                        case 0:
                                            button = '<label class="badge badge-warning" style="font-size:20px">Waiting</label>';
                                        break; 

                                        case 1:
                                            button = '<label class="badge badge-success" style="font-size:20px">Approved</label>';
                                        break; 
                                        
                                        case -1:
                                            button = '<label class="badge badge-danger" style="font-size:20px">Disapproved</label>';
                                        break;
                                    }
                                    return button;
                                },
                                title: 'State'
                            },
                            {
                                data: 'created_at',
                                title: 'Created At'
                            },
                        ],
                        "columnDefs": [
                            {
                                "targets": [0],
                                "searchable": false,
                                "sortable":false,
                            },
                            {
                                "targets": [],
                                "visible": false,
                            }
                        ],
                        buttons: ['excel', 'pdf', 'colvis' ],
                        "initComplete": function() {
                            //table.buttons().container().appendTo('.dataTables_wrapper .col-md-6:eq(0)');
                            table.buttons().container().appendTo('#table_btns');
                        },
                    });            
                    table.buttons().container().appendTo('#table_btns');
                    $('#transactions thead tr:eq(1) th').each(function(i) {
                        $(this).css({"text-align":"center", "padding":"12px"});
                        $('input, select', this).on('keyup change clear', function() {
                            if (table.column(i).search() !== this.value) {
                                table
                                    .column(i)
                                    .search(this.value)
                                    .draw();
                            }
                        });
                    });

                    $(document).on('click','#filterbtn', function (event) {
                        window.location.replace("{{route('daily.financial.report')}}/" + $("#input_filter_from").val() + "/" + $("#input_filter_to").val());
                    });
                //{{--############################# </tables_options> #############################--}}

                 //{{--show the modal for edit or adding processes--}}
                @if($hasAbility['add_transactions'] or $hasAbility['edit_transactions'])
                    // modal of adding and editing an transaction
                    $(document).on('show.bs.modal','#addAndEditModal', function (event) {
                        var button = $(event.relatedTarget); // Button that triggered the modal
                        var modal = $(this);
                        var button  = $(event.relatedTarget) // Button that triggered the modal
                        var process = button.data('process') // Extract info from data-* attributes
                        if(process == "new"){
                            $("#transaction").find('input[name="_method"]').val("POST");
                            $("#transaction").trigger("reset");
                            $("#transaction").attr('action', "{{route('store.transaction')}}");
                            $("#amount").val("0");
                            $("#description").val("");
                            $("#transactionModalLabel").html("Add A Transaction");
                            $("#transactionSubmit").html("Add");
                            $("#date").datetimepicker('date', moment().format("YYYY-MM-DD HH:mm"))
                        }else if (process == "edit"){
                            @if($hasAbility['edit_transactions'])
                            var transaction_id = button.data('transactionid'); // Extract info from data-* attributes
                            var row =   table.row( button.closest("tr") );
                            var row_data =   row.data();
                            $("#transaction").find('input[name="_method"]').val("Patch");
                            $("#transaction").attr('action', "{{route('store.transaction')}}/" + transaction_id);
                            $("#amount").val(row_data["amount"]);
                            $("#description").val(row_data["description"]);
                            $("#confirmation").val(row_data["confirmed"]);
                            $("#transaction_branch").val(row_data["branch_id"]);
                            $("#transactionModalLabel").html("Update Transaction");
                            $("#transactionSubmit").html("Update");
                            const transactionDate = moment(row_data["created_at"]).format('YYYY-MM-DD HH:mm');
                            console.log(transactionDate);
                            $('#date').datetimepicker('date', transactionDate);
                            @endif
                        }
                    });
                @endif
                

                //{{--submit the form for adding or editing an expense--}}
                $("#transaction").submit(function(event){
                    event.preventDefault();
                    var submitButton = $(this).find( 'button[type=submit], input[type=submit]');
                    submitButton.prop( 'disabled', true );
                    var buttonText = submitButton.text();
                    submitButton.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span>' );
                    $.ajax({
                        url: $(this).attr('action'),
                        type: 'post',
                        data: new FormData(this),
                        contentType: false,
                        processData: false,
                        success: function (Messages) {
                            for (var key in Messages) {
                                if (key == "success"){
                                    toastr.success(Messages[key]);
                                    submitButton.prop( 'disabled', false );
                                    submitButton.html(buttonText);
                                    $("#transactions").DataTable().ajax.reload(null, false);
                                    $("#closeTransactionModal").click();
                                }else if (key == "error") {
                                    toastr.error(Messages[key]);
                                    submitButton.prop( 'disabled', false );
                                    submitButton.html(buttonText);
                                }else if(key != "success" && key != "error"){
                                    toastr.error(Messages[key]);
                                    submitButton.prop( 'disabled', false );
                                    submitButton.html(buttonText);
                                }
                            }
                        },
                        error: function () {
                            submitButton.prop( 'disabled', false );
                            submitButton.html("Create" );
                            toastr.error("Failed to complete the process.");
                        }

                    });
                }) 

            });
        </script>
    
@endsection
{{-- @section('body-classes',
'dark-mode => this is to activate dark mode
layout-navbar-fixed => this is to make the upper navbar fixed
sidebar-mini-xs => this is to prevent the sidebar from hiding on small screens
',) --}}
{{--
<!-- sidebar options -->
@section('sidebar-classes',
'
nav-child-indent => this puts indentation to a child <li> in the sidebar, however,
    if collapse is enebled so this is useless as it gets reset every collapse.
    nav-flat => These two classes make different background-colors to the children
<li></li>
nav-legacy
',)
<!-- /.sidebar options -->
--}}
