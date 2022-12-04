@extends('layouts.admin-master',['datatable' => true, 'datepicker'=> true])
@section('css')
    <style>
        .actionsIcons {
            max-width: 77.500px;
            padding: 5px !important;
        }
        .fa-stack {
            margin: 2px -5px;
        }
        .fa-stack .fas.fa-stack-1x {
            color: #363636;
        }
        .fa-stack .fas.fa-circle {
            color: rgb(148, 165, 182);
        }
        .fa-stack:hover .fas.fa-circle {
            color: lightslategray;
        }
        .fa-stack:hover .fas.fa-stack-1x {
            color: white;
        }
        td {
            text-align: center; 
        }
    </style>
@endsection

@section('page-header')
<div class="breadcrumb-header justify-content-between">
    <div class="my-auto">
        <div class="d-flex">
            <h4 class="content-title mb-0 my-auto">Accounting</h4><span class="text-muted mt-1 tx-13 mx-2 mb-0">/ Expenses</span>
        </div>
    </div>
    <div class="d-flex my-xl-auto right-content">
        <div class="pr-1 mb-3 mb-xl-0">
            <a type="button" id="show_filter" data-toggle="collapse" href="#table_date_filter" class="btn btn-info  btn-icon mr-2"><i class="mdi mdi-filter-variant"></i></a>
        </div>
        <div class="pr-1 mb-3 mb-xl-0">
            <button type="button" id="refresh_table" class="btn btn-warning  btn-icon mr-2"><i class="mdi mdi-refresh"></i></button>
        </div>
        <div class="pr-1 mb-3 mb-xl-0">
            @if ($hasAbility['add_expenses'])
                <button data-toggle="modal" data-target="#expenseModal" data-process="new" class="btn btn-info"><i class="fas fa-plus"></i> Expense</button>
            @endif        
        </div>
        <div class="pr-1 mb-3 mb-xl-0">
            @if ($hasAbility['add_expenses_categories'])
                <button data-toggle="modal" data-target="#addExpenseCategoryModal" data-process="new" class="btn btn-info"><i class="fas fa-plus"></i> Expense Category</button>
            @endif  
        </div>
        <div class="pr-1 mb-3 mb-xl-0">
            @if ($hasAbility['edit_expenses_categories'])
                <button data-toggle="modal" data-target="#categoryModal" data-process="new" class="btn btn-warning"><i class="fas fa-edit"></i> Expense Category</button>
            @endif 
        </div>
        <div class="pr-1 mb-3 mb-xl-0">
            @if ($hasAbility['delete_expenses_categories'])
                <button data-toggle="modal" data-target="#categoryModal" data-process="new" class="btn btn-danger"><i class="fas fa-times"></i> Expense Category</button>
            @endif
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
                    <div class="card-header pb-0">
                        <div class="containter">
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
                            <div class="row">
                                <div class="col-12 mb-3">
                                    <div class="table-buttons"></div>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                    <!-- /.card-header -->
                    <div class="card-body table-responsive">
                        <table id="expenses" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th class="actionsIcons">Actions</th>
                                    <th>Description</th>
                                    <th>Amount</th>
                                    <th>Expense Category</th>
                                    <th>State</th>
                                    <th>Created By</th>
                                    <th>Updated By</th>
                                    <th>Created On</th>
                                    <th>Updated On</th>
                                    
                                </tr>
                                <tr>
                                    <form>
                                        <th><input id="reset_table_search" type="button" class="form-control" value="Reset"></th>
                                        <th class="searchable"><input class="form-control" placeholder="Search Description" type="text"></th>
                                        <th class="searchable"><input class="form-control" placeholder="Search Amount" type="number"  min="0"></th>
                                        <th class="searchable"><input class="form-control" placeholder="Search Expense Category" type="text" ></th>
                                        <th class="searchable"><input class="form-control" placeholder="Search State" type="text" ></th>
                                        <th class="searchable"><input class="form-control" placeholder="Search Created By" type="text"></th>
                                        <th class="searchable"><input class="form-control" placeholder="Search Updated By" type="text"></th>
                                        <th class="searchable"><input class="form-control" placeholder="Search Created On" type="text"></th>
                                        <th class="searchable"><input class="form-control" placeholder="Search Updated On" type="text"></th>
                                    </form>
                                </tr>
                            </thead>
                            <tbody>
                                
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th class="actionsIcons"></th>
                                    <th></th>
                                    <th>0</th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    <!-- /.card-body -->
                </div>
                <!-- /.card -->
            </div>
        </div>

        @if ($hasAbility['add_expenses_categories'])
            <div class="modal fade" id="addExpenseCategoryModal" tabindex="-1" role="dialog" aria-hidden="true">
                <form  id="add_expense_category_form" action="" method="post">
                    @method('post')
                    @csrf
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="expenseCategoryModalLabel">Add An Expense Category</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="container-fluid">
                                    <div class="row">
                                        <div class="col-12 form-group">
                                            <Label for="category_bame">Name:</Label>
                                            <input type="text" name="category_bame" id="category_bame" required="required" class="form-control">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button id="closeAddCategoryModal" type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                <button id="submit" type="submit" class="btn btn-primary" onclick="">Add</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        @endif
        
        @if ($hasAbility['add_expenses'] or $hasAbility['edit_expenses'])
            <div class="modal fade" id="expenseModal" tabindex="-1" role="dialog" aria-hidden="true">
                <form  id="expense" action="" method="post">
                    @method('POST')
                    @csrf
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="expenseModalLabel">Add An Expense</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="container-fluid">
                                    <div class="row">
                                        <div class="col-12 form-group">
                                            <Label for="expense_category">Category:</Label>
                                            <select name="expense_category" id="expense_category" required="required" class="form-control">
                                                <option label="Select A Category"></option>
                                            </select>
                                        </div>
                                        <div class="col-12 form-group">
                                            <Label for="amount">Amount:</Label>
                                            <input type="number" name="amount" id="amount" value="0" min="0" required="required" class="form-control">
                                        </div>
                                        <div class="col-12 form-group">
                                            <div class="input-group date" id="expense_date" data-target-input="nearest">
                                                <div class="input-group-prepend" data-target="#expense_date" data-toggle="datetimepicker">
                                                    <div class="input-group-text">Date:</div>
                                                </div>
                                                <input id="input_expense_date" name="date" type="text" class="form-control datetimepicker-input" data-target="#expense_date"/>
                                                <div class="input-group-append" data-target="#expense_date" data-toggle="datetimepicker">
                                                    <div class="input-group-text"><i class="fa fa-clock"></i></div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12 form-group">
                                            <Label for="description">Description:</Label>
                                            <textarea name="description" id="description" maxlength="200" class="form-control"></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button id="closeExpenseModal" type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                <button id="expenseSubmit" type="submit" class="btn btn-primary" onclick="">Add</button>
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
        $(document).ready(function(){
            //{{--############################# <initialize_tempusdominus-datetime-picker> #############################--}}
                $('#filter_from').datetimepicker({
                    format: 'YYYY-MM-DD',
                    date: moment()
                });
                $('#filter_to').datetimepicker({
                    format: 'YYYY-MM-DD',
                    date: moment()
                });
                
                $('#expense_date').datetimepicker({
                    format: 'YYYY-MM-DD',
                    date: moment()
                });
            //{{--############################# </initialize_tempusdominus-datetime-picker> #############################--}}

           


            //{{--############################# <Expenses> #############################--}}
                //{{--show the modal for edit or adding processes--}}
                @if($hasAbility['add_expenses'] or $hasAbility['edit_expenses'])
                    // modal of adding and editing an expense
                    $(document).on('show.bs.modal','#expenseModal', function (event) {
                        var button = $(event.relatedTarget); // Button that triggered the modal
                        var modal = $(this);
                        if(button.data('process') == "new"){
                            $("#expense").find('input[name="_method"]').val("POST");
                            $("#expense").attr('action', "{{route('store.expense')}}");
                            $("#expense_category").val(null).trigger("change");
                            $("#amount").val("0");
                            $("#input_expense_date").val(moment(moment()).format('YYYY-MM-DD'));
                            $("#description").val("");
                            $("#expenseModalLabel").html("Add An Expense");
                            $("#expenseSubmit").html("Add");
                        }else if (button.data('process') == "edit"){
                            var expense_id              = button.data('expenseid'); // Extract info from data-* attributes
                            var row =   table.row( button.closest("tr") );
                            var row_data =   row.data();
                            var expense_description     = row_data["transaction"]["description"];
                            var expense_amount          = row_data["transaction"]["amount"];
                            var expense_category_name        = row_data["category"]["name"];
                            var expense_category_id   = row_data["category"]["id"];
                            var date = new Date(row_data["created_at"]);
                            date = moment(date).format('YYYY-MM-DD');
                            $("#expense").find('input[name="_method"]').val("PATCH");
                            $("#expense").attr('action', "/admincp/accounting/edit/expense/" + expense_id);
                            $("#amount").val(expense_amount);
                            console.log(row_data);
                            $("#description").val(expense_description);
                            $("#input_expense_date").val(date);
                            $("#expenseModalLabel").html("Edit An Expense");
                            $("#expenseSubmit").html("Update");
                            $("#expense_category").empty().trigger('change');
                            $("#expense_category").append('<option value="'+ expense_category_id + '">'+ expense_category_name +'</option>').val(expense_category_id).trigger('change');
                        }
                    });
                @endif
                
                //{{--submit the form for adding or editing an expense--}}
                $("#expense").submit(function(event){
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
                                    $("#expenses").DataTable().ajax.reload(null, false);
                                    $("#closeExpenseModal").click();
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

                //{{--Expenses table confiuration--}}
                var table = $('#expenses').DataTable({
                    orderCellsTop: true,
                    "processing": true,
                    pageLength: 20,
                    "lengthMenu": [[10,20,50,100,-1], ["10", "20", "50", "100", "All"]],
                    fixedHeader: true,
                    "searching": true,
                    "order": [[ 2, "asc" ]],
                    autoWidth: false,
                    ajax:{
                        url:"{{route('get.expenses.ajax')}}",
                        data: {
                            "_token": "{{csrf_token()}}"
                        },
                        dataSrc: "",
                        type:"post"
                    },
                    "createdRow": function( row, data, dataIndex ) {
                        $(row).attr( 'id', "expense_" + data['id'] );
                        $(row).attr( 'data-catid', data['category']['id'] );
                    },
                    "columns":[
                        {
                            data: 'id',
                            render: function ( data, type, row ) {
                                var buttons = '';
                                @if($hasAbility['edit_expenses'])
                                buttons = '<a data-expenseid="' + data + '" data-process="edit" data-toggle="modal" data-target="#expenseModal" href="javascript:void(0)" title="Edit The Expense">'+
                                                            '<span class="fa-stack" style="vertical-align: top;">'+
                                                                '<i class="fas fa-circle fa-stack-2x"></i>'+
                                                                '<i  class="fas fa-edit fa-stack-1x"></i>'+
                                                            '</span>'+
                                                        '</a>';
                                
                                @endif
                                return buttons;
                                
                            },
                            className: "actionsIcons",
                            title: 'Actions',
                        },
                        {
                            data: 'transaction.description',
                            title: 'Description'
                        },
                        {
                            data: 'transaction.amount',
                            title: 'Amount'
                        },
                        {
                            data: 'category.name',
                            title: 'Expense Category'
                        },
                        {
                            data: 'transaction.confirmed',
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
                            data: 'creator',
                            render: function (data, type, row){
                                var link = '<a class="' + data['suspended_class'] + '" href="/admincp/users/' + data['id'] + '">'+
                                                        data['fullname']+
                                                    '</a>';
                                return link;
                            },
                            title: 'Created by'
                        },
                        {
                            data: 'updated_user',
                            render: function (data, type, row){
                                var link = '<a class="' + data['suspended_class'] + '" href="/admincp/users/' + data['id'] + '">'+
                                                        data['fullname']+
                                                    '</a>';
                                return link;
                            },
                            title: 'Updated by'
                        },
                        {
                            data: 'created_at',
                            title: 'Created At'
                        },
                        {
                            data: 'updated_at',
                            title: 'Updated At'
                        },
                    ],
                    "columnDefs": [
                        {
                            "targets": [0],
                            "searchable": false,
                            "sortable":false,
                        }
                    ],
                    buttons: ["pdf", "print", "colvis"],
                    initComplete: function() {
                        $(".table-buttons").append(table.buttons().container());
                    },
                    drawCallback: function () {
                        var api = this.api();
                        $("#hours_sum").html(
                            api.column( 4, {page:'current'} ).data().sum()
                        );
                        $("#deducted_minutes_sum").html(
                            api.column( 5, {page:'current'} ).data().sum()
                        );
                        $("#net_hours_sum").html(
                            api.column( 6, {page:'current'} ).data().sum()
                        );
                    }
                });
                $('table thead tr:eq(1) th').each(function(i) {
                    $(this).css({"text-align":"center", "padding":"12px"});
                    $('input, select', this).on('keyup change', function() {
                        if (table.column(i).search() !== this.value) {
                            table
                                .column(i)
                                .search(this.value)
                                .draw();
                        }
                    });
                });
                //refresh ajax and reset table filters
                $(document).on("click", "#refresh_table", function () {
                    $('.dataTable thead select').val(null).trigger("change");
                    $('.searchable input').val(null).trigger("change");
                    table.search('').draw();
                    table.column('').search('').ajax.url("{{route('get.expenses.ajax')}}").load();
                    $('#filter_from').datetimepicker('date', moment());
                    $('#filter_to').datetimepicker('date', moment());
                })
                //reset table thead search inputs
                $("#reset_table_search").click(function(){
                    $('.dataTable thead select2').val(null).trigger("change");
                    $('.searchable input').val(null).trigger("change");
                });

                $(document).on('click','#filterbtn', function (event) {
                    $('#expenses').DataTable().ajax.url("{{route('get.expenses.ajax')}}/" + $("#input_filter_from").val() + "/" + $("#input_filter_to").val()).load();
                });
            //{{--############################# </Expenses> #############################--}}

                //{{--############################# <initialize_select2> #############################--}}
                    $("#expense_category").select2({
                        theme: 'bootstrap4',
                            placeholder: "Select A Category",
                            dropdownParent: "#expenseModal",
                            allowClear: true,
                            ajax: {
                                    url: function (params) {
                                        if(params.term == null){
                                            return "{{route('get.expenses.categories.ajax', ['search' => 'undefined'])}}";
                                        }else{
                                            var term = params.term.trim();
                                            if(term == ""){
                                                return "{{route('get.expenses.categories.ajax', ['search' => 'undefined'])}}";
                                            }else{
                                                return "{{route('get.expenses.categories.ajax')}}" + "/" + term;
                                            }
                                        }
                                        
                                    },
                                    type:"post",
                                    data: {
                                        "_token": "{{csrf_token()}}"
                                    },
                                    processResults:function(response){
                                        return {results: response}
                                    },
                                    delay:250
                            }
                    });
                //{{--############################# </initialize_select2> #############################--}}


            
            
            $("#add_expense_category_form").submit(function(event){
                event.preventDefault();
                var submitButton = $(this).find( 'button[type=submit], input[type=submit]');
                submitButton.prop( 'disabled', true );
                var buttonText = submitButton.text();
                submitButton.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span>' );
                $.ajax({
                    url: '{{route("store.expense.category")}}',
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
                                $("#closeAddCategoryModal").click();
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
