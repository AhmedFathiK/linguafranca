@extends('layouts.admin-master',['datatable' => true, 'datepicker'=> true])
@section('css')
    <style>
        .actionsIcons {
            width: 70px !important;
            max-width: 70px !important;
            padding: 5px !important;
        }
        .sales-employee-not-set{
            background-color: #d3e8b3 !important;
        }
    </style>
@endsection
@section('page-header')
<div class="breadcrumb-header justify-content-between">
    <div class="my-auto">
        <div class="d-flex">
            <h4 class="content-title mb-0 my-auto">Receipts</h4><span class="text-muted mt-1 tx-13 mx-2 mb-0">/ Listing</span>
        </div>
    </div>
    <div class="d-flex my-xl-auto right-content">
        
        <div class="pr-1 mb-3 mb-xl-0">
            <button type="button" id="refresh_table" class="btn btn-warning  btn-icon mr-2"><i class="mdi mdi-refresh"></i></button>
        </div>
        <div class="pr-1 mb-3 mb-xl-0">
            <a type="button" id="show_filter" data-toggle="collapse" href="#table_date_filter" class="btn btn-info  btn-icon mr-2"><i class="mdi mdi-filter-variant"></i></a>
        </div>
        @if ($hasAbility['add_receipts'])
            <div class="mb-3 mb-xl-0">
                <button data-toggle="modal" data-target="#addAndEditModal" data-process="new" class="btn btn-info"><i class="fas fa-plus"></i> Create a new receipt</button>
            </div>
        @endif
        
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
                        <div class="table-buttons"></div>
                    </div>
                    <!-- /.card-header -->
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="receipts" class="table table-bordered table-striped text-center" style="width:100%">
                                <thead>
                                    <tr>
                                        <th></th>
                                        <th style="width: 70px;">Actions</th>
                                        <th class="searchable" >ID</th>
                                        <th class="searchable" style="width: 15%">Title</th>
                                        <th class="searchable" style="width: 15%">Student Name</th>
                                        <th class="searchable" >Cost</th>
                                        <th class="searchable">Paid</th>
                                        <th class="searchable">Voucher</th>
                                        <th class="searchable">Remaining</th>
                                        <th class="searchable">Branch</th>
                                        <th class="searchable">Course</th>
                                        <th class="searchable">Created By</th>
                                        <th class="searchable">Updated By</th>
                                        <th class="searchable">Created At</th>
                                        <th class="searchable">Updated At</th>
                                    </tr>
                                    <tr>
                                        <th></th>
                                        <form autocomplete="off">
                                            <th  class="padding-10"><button id="reset_table_search" type="button" class="form-control padding-5"><small> Reset</small></button></th>
                                            <th class="searchable padding-10"><input class="form-control" placeholder="Search ID" type="text"></th>
                                            <th class="searchable padding-10"><input class="form-control" placeholder="Search Title" type="text"></th>
                                            <th class="searchable padding-10"><input class="form-control" placeholder="Search Student Name" type="text"></th>
                                            <th class="searchable padding-10"><input class="form-control" placeholder="Search Cost" type="text"></th>
                                            <th class="searchable padding-10"><input class="form-control" placeholder="Search Paid" type="text"></th>
                                            <th class="searchable padding-10"><input class="form-control" placeholder="Search Voucher" type="text" ></th>
                                            <th class="searchable padding-10"><input class="form-control" placeholder="Search Remaining" type="text" ></th>
                                            <th class="searchable padding-10"><input class="form-control" placeholder="Search Branch" type="text" ></th>
                                            <th class="searchable padding-10"><input class="form-control" placeholder="Search Course" type="text" ></th>
                                            <th class="searchable padding-10"><input class="form-control" placeholder="Search Created By" type="text" ></th>
                                            <th class="searchable padding-10"><input class="form-control" placeholder="Search Updated By" type="text" ></th>
                                            <th class="searchable padding-10"><input class="form-control" placeholder="Search Created At" type="text" ></th>
                                            <th class="searchable padding-10"><input class="form-control" placeholder="Search Updated At" type="text" ></th>
                                        </form>
                                    </tr>
                                </thead>
                                <tbody>
                                    
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th></th>
                                        <th style="width: 70px;">Actions</th>
                                        <th class="searchable" >ID</th>
                                        <th class="searchable" style="width: 15%">Title</th>
                                        <th class="searchable" style="width: 15%">Student Name</th>
                                        <th class="searchable">Cost</th>
                                        <th class="searchable">Paid</th>
                                        <th class="searchable">Voucher</th>
                                        <th class="searchable">Remaining</th>
                                        <th class="searchable">Branch</th>
                                        <th class="searchable">Course</th>
                                        <th class="searchable">Created By</th>
                                        <th class="searchable">Updated By</th>
                                        <th class="searchable">Created At</th>
                                        <th class="searchable">Updated At</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                    <!-- /.card-body -->
                </div>
                <!-- /.card -->
            </div>
        </div>

        @if($hasAbility["add_receipts"] or $hasAbility["edit_receipts"])
            <div class="modal fade" id="addAndEditModal" tabindex="-1" role="dialog" aria-hidden="true">
                <form  id="addAndEditForm" action="{{route('store.receipt')}}" method="post">
                    @method('POST')
                    @csrf
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="AddAndEditModalLabel">Add a new receipt</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="container-fluid">
                                    <div class="row">
                                        <div class="col-12 form-group">
                                            <Label for="title">Title:</Label>
                                            <input name="title" id="title" type="text" value="" class="form-control" placeholder="Enter the receipt title." required field="required field">
                                        </div>
                                        <div class="col-6 form-group">
                                            <label for="student">Student:</label>
                                            <select name="student" id="student" class="form-control" required>

                                            </select>
                                        </div>
                                        <div class="col-6 form-group">
                                            <label for="course">Course:</label>
                                            <select name="course" id="course" class="form-control" required>

                                            </select>                                        
                                        </div>
                                        
                                        <div class="col-6 form-group">
                                            <label for="branch">Branch:</label>
                                            <select name="branch" id="branch" class="form-control" required>
                                                @foreach ($branches as $branch)
                                                    @if ($branch->id == session()->get("used_branch"))
                                                        <option value="{{$branch->id}}" selected>{{$branch->name}}</option>
                                                    @else
                                                        <option value="{{$branch->id}}">{{$branch->name}}</option>
                                                    @endif
                                                    
                                                @endforeach
                                            </select>
                                        </div>
                                        
                                        <div class="col-6 form-group">
                                            <label for="cost">cost:</label>
                                            <input name="cost" id="cost" type="number" class="form-control" placeholder="Enter the cost." required>
                                        </div>
                                        <div class="col-6 form-group">
                                            <label for="voucher_code">Voucher Code:</label>
                                            <input name="voucher_code" id="voucher_code" type="text" class="form-control" placeholder="Enter the voucher code.">
                                        </div>
                                        <div class="col-6 form-group">
                                            <label for="voucher">Voucher:</label>
                                            <input name="voucher" id="voucher" type="number" class="form-control" placeholder="Enter the voucher.">
                                        </div>
                                        <div class="col-6 form-group">
                                            <label for="paid">Paid:</label>
                                            <input name="paid" id="paid" type="number" class="form-control" placeholder="Enter the paid money." required>
                                        </div>
                                        <div class="col-6 form-group">
                                            <label for="remaining">Remaining:</label>
                                            <input name="remaining" id="remaining" type="number" class="form-control" placeholder="Enter the remaining money." required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button id="closeAddAndEditModal" type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                <button id="AddAndEditModalSubmitBtn" type="submit" class="btn btn-primary" onclick="">Create</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        @endif

        @if($hasAbility["delete_receipts"])
            <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <form method="POST" >
                    @method('DELETE')
                    @csrf
                    <div class="modal-dialog" role="document">              
                        <div class="modal-content">
                            <form method="POST" >
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">Delete</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <span style="font-size: 25px;">Are you sure you want to delete the role?</span><br>
                                <small class="text-danger">You first have to change the role of each user having this role before you can delete it. It won't be deleted if it is one of the fundamental roles.</small><br>
                                <div class="form-group">
                                    <Label for="password">Confirm your password:</Label>
                                    <input name="password" id="password" type="password" class="form-control"/>
                                </div> 
                            </div>
                            <div class="modal-footer">
                                <button id="closeDeleteModal" type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                <input type="hidden" id="delete_receipt_id" name="delete_receipt_id">
                                <button id="confirm_deletion" type="button" class="btn btn-danger" onclick="delete_receipt()">Delete</button>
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
        //{{--############################# </initialize_tempusdominus-datetime-picker> #############################--}}

        $("#state_filter").select2({
            theme: 'bootstrap4',
            placeholder: "Select State",
            allowClear: true,
        });
        //{{--initialize courses select2 in the new-course modal--}}
        $("#table_courses_search").select2({
            theme: 'bootstrap4',
            placeholder: "Select A Course",
            allowClear: true,
            ajax: {
                url: function (params) {
                    if(params.term == null){
                        return '/admincp/courses/ajax/undefined/completed';
                    }else{
                        var term = params.term.trim();
                        if(term == ""){
                            return '/admincp/courses/ajax/undefined/completed';
                        }else{
                            return '/admincp/courses/ajax/'+ term +'/completed';
                        }
                    }
                },
                type:"get",
                processResults:function(response){
                    return {results: response}
                },
                delay:250
            }
        });

        $("#student").select2({
            theme: 'bootstrap4',
            placeholder: "Select A Student",
            allowClear: true,
            minimumInputLength: 4,
            dropdownParent: "#addAndEditModal",
            ajax: {
                    url: function (params) {
                        return '/admincp/users/student-search/' + params.term;
                    },
                    type:"post",
                    data:{"_token":"{{csrf_token()}}"},
                    processResults:function(response){
                        return {results: JSON.parse(response)}
                    },
                    delay:250
            }
        });
        //{{--clear the form data on selection clear--}}
        $('#student').on('select2:clear', function (e) {
            $('#course').val(null).empty();
        });

        $("#course").select2({
            theme: 'bootstrap4',
            placeholder: "Select A Course",
            allowClear: true,
            dropdownParent: "#addAndEditModal",
            ajax: {
                url: function () {
                    if($("#student").val()){
                        return '/admincp/courses/ajax/student/' + $("#student").val();
                    }else{
                        return '{{route("post.empty.array")}}';
                    }
                    
                },
                type:"post",
                data:{"_token":"{{csrf_token()}}"},
                processResults:function(response){
                    return {results: response}
                },
                delay:250
            }
        });

        //{{--############################# <tables_options> #############################--}}
            var table = $('#receipts').DataTable({
                orderCellsTop: true,
                "processing": true,
                "lengthMenu": [[10,20,50,100,-1], ["10", "20", "50", "100", "All"]],
                fixedHeader: true,
                "searching": true,
                "order": [[ 1, "asc" ]],
                autoWidth: false,
                "serverSide": true,
                ajax:{
                    url:"{{route('view.receipts.ajax')}}/" + $("#input_filter_from").val() + "/" + $("#input_filter_to").val(),
                    dataSrc: "data",
                    data:{
                        "_token": "{{csrf_token()}}"
                    },
                    type:"post"
                },
                responsive: {
                    details: {
                        type: 'column'
                    }
                },
                "createdRow": function( row, data, dataIndex ) {
                    $(row).attr( 'id', "receipt_" + data['id'] );
                    var fullname = data.sales_first_name + " " + data.sales_surname;
                    if(fullname == "null null"){
                        $(row).addClass("sales-employee-not-set");
                    }
                },
                "columns":[{

                        data: 'id',
                        render: function(data, type, row) {
                            return "";
                        }
                    },
                    {
                        data: 'id',
                        render: function ( data, type, row ) {
                            var buttons = ''
                                @if ($hasAbility["edit_receipts"])
                                    +'<a data-receiptid="'+data+'" data-process="edit" data-toggle="modal" data-target="#addAndEditModal" href="javascript:void(0)" title="Edit The Course">'+
                                        '<span class="fa-stack" style="vertical-align: top;">'+
                                            '<i class="fas fa-circle fa-stack-2x"></i>'+
                                            '<i  class="fas fa-edit fa-stack-1x"></i>'+
                                        '</span>'+
                                    '</a> '
                                @endif
                                @if ($hasAbility["delete_receipts"])
                                    +'<a href="javascript:void(0)" data-toggle="modal" data-target="#deleteModal" data-receiptid="'+data+'" title="Delete The Receipt">'+
                                        '<span class="fa-stack" style="vertical-align: top;">'+
                                            '<i class="fas fa-circle fa-stack-2x"></i>'+
                                            '<i class="fas fa-trash-alt fa-stack-1x"></i>'+
                                        '</span>'+
                                    '</a>'
                                @endif;
                            return buttons;
                        },
                        
                        title: 'Actions', 
                    },
                    {
                        data: 'id',
                        title: 'ID',
                    },
                    {
                        data: 'title',
                        title: 'Title',
                    },
                    {
                        data: 'student',
                        title: 'Student',
                        render: function(data, type, row) {
                            return data.fullname + "<br>" + data.phone1;
                        },
                        defaultContent: "Unknown"
                    },
                    {
                        data: 'cost',
                        title: 'Cost'
                    },
                    {
                        data: 'paid',
                        title: 'Paid',
                    },
                    {
                        data: 'voucher',
                        title: 'Voucher',
                    },
                    {
                        data: 'remaining',
                        title: 'Remaining',
                    },
                    {
                        data: 'branch_name',
                        title: 'Branch',
                    },
                    {
                        data: 'course_name',
                        title: 'Paid',
                    },
                    {
                        data: 'creator',
                        title: 'Created By',
                        render: function(data, type, row) {
                            return data.fullname;
                        },
                        defaultContent: "Unknown"
                    },
                    {
                        data: 'updated_user',
                        title: 'Updated By',
                        render: function(data, type, row) {
                            return data.fullname;
                        },
                        defaultContent: "Unknown"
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
                "columnDefs": [{
                        className: 'dtr-control',
                        orderable: false,
                        targets: 0
                    },
                    {
                        "targets": [1],
                        "searchable": false,
                        "sortable":true,
                    },
                    {
                        "targets": [5],
                        "sortable":false,
                    },
                ],
                @if(auth()->user()->role->authority == 1)
                    buttons: ['excel', 'pdf', 'colvis' ],
                @else
                    buttons: ['colvis' ],
                @endif

                "initComplete": function() {
                    $(".table-buttons").append(table.buttons().container());
                    $("#state_filter").val("new").trigger("change");
                },
                
                drawCallback: function () {
                    
                    $("#receipts thead tr:eq(1) th").each(function( index ){
                        $(this).attr("style",$("#receipts thead tr:eq(0)").find("th:eq("+index+")").attr("style"));
                    })
                    
                }
            });            
            $('#receipts thead tr:eq(1) th').each(function(i) {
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

            //hide search header row columns on resize
            table.on( 'responsive-resize', function ( e, datatable, columns ) {
                var count = columns.reduce( function (a, b, index) {
                $("#receipts thead tr:eq(1) th:eq("+index+")").attr("style",$("#receipts thead tr:eq(1)").prev().find("th:eq("+index+")").attr("style"));
                return b === false ? a+1 : a;
                }, 0 );
            } );
            $(document).on("click", "#refresh_table", function () {
                $('.dataTable thead select').val(null).trigger("change");
                $('.searchable input').val(null).trigger("change");
                table.search('').draw();
                table.columns('').search('').ajax.reload();
            })
            //reset table thead search inputs
            $("#reset_table_search").click(function(){
                $('.dataTable thead select2').val(null).trigger("change");
                $('.searchable input').val(null).trigger("change");
            });

            //filter the table by date range
            $(document).on('click','#filterbtn', function (event) {
                $('#receipts').DataTable().ajax.url( "{{route('view.receipts.ajax')}}/" + $("#input_filter_from").val() + "/" + $("#input_filter_to").val()).load();
            });
        //{{--############################# </tables_options> #############################--}}
        
        
        
        @if($hasAbility["add_receipts"] or $hasAbility["edit_receipts"])
        //{{--############################# <submit_user_data> #############################--}}
            $("#addAndEditForm").submit(function(e){
                e.preventDefault();
                var submitButton = $(this).find( 'button[type=submit], input[type=submit]');
                var formData = new FormData(this);
                /* {{--change the text of the submit button--}} */
                submitButton.prop( 'disabled', true );
                var buttonText = submitButton.text();
                submitButton.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span>' );
                //{{--submit user data--}}
                $.ajax({
                    url: $(this).attr('action'),
                    type: "post",
                    data: formData,
                    contentType:false,
                    processData:false,
                    success: function (Messages) {
                        for (var key in Messages) {
                            if (key == "success"){//{{--if there is no error--}}
                                toastr.success(Messages[key]);
                                submitButton.prop( 'disabled', false );
                                submitButton.html(buttonText);
                                $("#closeAddAndEditModal").click();
                                $('#receipts').DataTable().ajax.reload(null, false);
                            }else if (key == "error") {//{{--if there is a handeled error--}}
                                toastr.error(Messages[key]);
                                submitButton.prop( 'disabled', false );
                                submitButton.html(buttonText);
                            }else {//{{--if there is another validation error or an unhandeled one--}}
                                toastr.error(Messages[key]);
                                submitButton.prop( 'disabled', false );
                                submitButton.html(buttonText);
                            }
                        }
                    },
                    error:function (Messages) {
                        toastr.error("Failed to complete the process.");
                        submitButton.prop( 'disabled', false );
                        submitButton.html(buttonText);
                    }

                });
            });
            $('#addAndEditModal').on('show.bs.modal', function(event) {
                var button  = $(event.relatedTarget) // Button that triggered the modal
                var process = button.data('process') // Extract info from data-* attributes
                // If necessary, you could initiate an AJAX request here (and then do the updating in a callback).
                // Update the modal's content. We'll use jQuery here, but you could use a data binding library or other methods instead.
                var modal = $(this)

                if (process == "new"){
                    modal.find('form').attr('action', "{{route('store.receipt')}}");
                    modal.find('input[name="_method"]').val('POST');
                    modal.find('form').trigger('reset');
                    $("#title").val("");
                    $("#branch").val("");
                    $("#cost").val(0);
                    $("#paid").val(0);
                    $("#voucher").val(0);
                    $("#voucher_code").val("");
                    $("#remaining").val(0);
                    $("#student").val(null).trigger("change");
                    $("#course").val(null).trigger("change");
                    $("#AddAndEditModalLabel").html('Add a new receipt');
                    $("#AddAndEditModalSubmitBtn").html("Create");
                }else if(process == "edit"){
                    @if($hasAbility["edit_receipts"])
                        var receipt_id = button.data('receiptid'); // Extract info from data-* attributes
                        var row =   table.row( button.closest("tr") );
                        var row_data =   row.data();
                        var title = row_data['title'];
                        var student_id = row_data['student']['id'];
                        var student_fullname = row_data['student']['fullname'];
                        var course_id = row_data['course_id'];
                        var course_name = row_data['course_name'];
                        var branch_id = row_data['branch_id'];
                        var cost = row_data['cost'];
                        var paid = row_data['paid'];
                        var voucher = row_data['voucher'];
                        var voucher_code = row_data['voucher_code'];
                        var remaining = row_data['remaining'];
                        modal.find('form').attr('action', '/admincp/receipts/' + receipt_id);
                        modal.find('input[name="_method"]').val('PATCH');
                        $("#AddAndEditModalLabel").html('Edit a receipt');
                        
                        $("#title").val(title);
                        $("#branch").val(branch_id);
                        $("#cost").val(cost);
                        $("#paid").val(paid);
                        $("#voucher").val(voucher);
                        $("#voucher_code").val(voucher_code);
                        $("#remaining").val(remaining);

                        //add student to select2
                        $("#student").append("<option value='" + student_id + "'>" + student_fullname + "</option>");
                        $("#student").val(student_id).trigger("change");

                        //add course to select2
                        $("#course").append("<option value='" + course_id + "'>" + course_name + "</option>");
                        $("#course").val(course_id).trigger("change");

                        $("#AddAndEditModalSubmitBtn").html("Update");
                    @endif
                }
            })
        //{{--############################# </submit_user_data> #############################--}}
        @endif
    });

    $('#deleteModal').on('show.bs.modal', function (event) {
        var button = $(event.relatedTarget); // Button that triggered the modal
        var receipt_id = button.data('receiptid');// Extract info from data-* attributes
        // If necessary, you could initiate an AJAX request here (and then do the updating in a callback).
        // Update the modal's content. We'll use jQuery here, but you could use a data binding library or other methods instead.
        var modal = $(this);
        modal.find('.modal-footer #delete_receipt_id').val(receipt_id);
        modal.find('form').attr('action', '/admincp/receipts/' + receipt_id);
    })
    function delete_receipt(){
        var submitButton = $("#confirm_deletion");
        submitButton.prop( 'disabled', true );
        var buttonText = submitButton.text();
        submitButton.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span>' );
        
        $.ajax({
            url:"/admincp/receipts/" + $("#delete_receipt_id").val(),
            type: 'post',
            data: {
                '_token':'{{csrf_token()}}',
                '_method': 'DELETE',
                'password': $("#password").val()
                },
            success: function(Messages){
                for (var key in Messages) {
                    console.log(Messages);

                    if (key == "success"){//{{--if there is no error--}}
                        toastr.success(Messages[key]);
                        submitButton.prop( 'disabled', false );
                        submitButton.html(buttonText);
                        $("#closeDeleteModal").click();
                        $('#receipts').DataTable().ajax.reload(null, false);
                    }else if (key == "error") {//{{--if there is a handeled error--}}
                        toastr.error(Messages[key]);
                        submitButton.prop( 'disabled', false );
                        submitButton.html(buttonText);
                    }else if(key != "success" && key != "error" && key != "data"){//{{--if there is another validation error or an unhandeled one--}}
                        toastr.error(Messages[key]);
                        submitButton.prop( 'disabled', false );
                        submitButton.html(buttonText);
                    }
                }
            },
            error: function (Messages) {
                toastr.error(Messages[key]);
                submitButton.prop( 'disabled', false );
                submitButton.html(buttonText);
            }
        });
    }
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
