@extends('layouts.admin-master',['datatable' => true, 'datepicker'=> true])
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
        .valid-voucher{
            background-color: #a1d6a1  !important;
        }
            
    </style>
@endsection

@section('page-header')
<div class="breadcrumb-header justify-content-between">
    <div class="my-auto">
        <div class="d-flex">
            <h4 class="content-title mb-0 my-auto">Vouchers</h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/ Listing </span>
        </div>
    </div>
    <div class="d-flex my-xl-auto right-content">
        @if ($hasAbility['add_vouchers'])
                                <button data-toggle="modal" data-target="#addAndEditModal" data-process="new" class="btn rounded-button btn-info"><i class="fas fa-plus"></i> Create a new Voucher</button>
                            @endif
    </div>
</div>
@endsection

@section('content')
    <!-- Main content -->
    <div class="container-container">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="table-buttons"></div>
                    </div>
                    <!-- /.card-header -->
                    <div class="card-body table-responsive">
                        <table id="vouchers" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th></th>
                                    <th style="min-width: 70px;">Actions</th>
                                    <th class="searchable" style="width: 20%">Code</th>
                                    <th class="searchable" style="width: 15%">Course</th>
                                    <th class="searchable">Discount</th>
                                    <th class="searchable">Type</th>
                                    <th class="searchable">Student</th>
                                    <th class="searchable">Expiry Date</th>
                                    <th class="searchable">Times Used</th>
                                    <th class="searchable">Max Usage</th>
                                </tr>
                                <tr>
                                    <form autocomplete="off">
                                        <th></th>
                                        <th><button id="reset_table_search" type="button" class="form-control padding-5"><small> Reset</small></button></th>
                                        <th class="searchable"><input class="form-control" placeholder="Search Code" type="text"></th>
                                        
                                        <th class="searchable"><input class="form-control" placeholder="Search Course" type="text"></th>
                                        <th class="searchable"><input class="form-control" placeholder="Search Discount" type="text" ></th>
                                        <th class="searchable">
                                            <select class="form-control selectpicker">
                                                <option value="">Select A Type</option>
                                                <option value="Course">Course</option>
                                                <option value="Student">Student</option>
                                                <option value="Expiry Date">Expiry Date</option>
                                                <option value="Max Usage">Max Usage</option>
                                            </select>
                                        </th>
                                        
                                        <th class="searchable"><input class="form-control" placeholder="Search Targeted User" type="text" ></th>
                                        <th class="searchable"><input class="form-control" placeholder="Search Expiry Date" type="text" ></th>
                                        <th class="searchable"><input class="form-control" placeholder="Search Max Usage" type="text" ></th>
                                        <th class="searchable"><input class="form-control" placeholder="Search Times Used" type="text" ></th>
                                    </form>
                                </tr>
                            </thead>
                            <tbody>
                                
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th></th>
                                    <th style="min-width: 70px;">Actions</th>
                                    <th class="searchable" style="width: 20%">Id</th>
                                    <th class="searchable" style="width: 15%">Code</th>
                                    <th class="searchable">Type</th>
                                    <th class="searchable">Course</th>
                                    <th class="searchable">Student</th>
                                    <th class="searchable">Expiry Date</th>
                                    <th class="searchable">Times Used</th>
                                    <th class="searchable">Max Usage</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    <!-- /.card-body -->
                </div>
                <!-- /.card -->
            </div>
        </div>

        @if ($hasAbility['delete_vouchers'])
            <div class="modal fade" id="deleteVoucherModal" tabindex="-1" role="dialog"
                aria-labelledby="deleteVoucherModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="deleteVoucherModalLabel">Delete</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            Are you sure you want to delete the voucher?
                        </div>
                        <div class="modal-footer">
                            <button id="close_modal" type="button" class="btn btn-secondary"
                                data-dismiss="modal">Cancel</button>

                            <form method="POST">
                                @method('DELETE')
                                @csrf
                                <input type="hidden" id="voucher_id" name="voucher_id">
                                <button id="confirm_deletion" type="button" class="btn btn-danger" onclick="delete_voucher()">Delete</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endif
        @if($hasAbility["add_vouchers"] and $hasAbility["edit_vouchers"])
            <div class="modal fade" id="addAndEditModal" tabindex="-1" role="dialog" aria-hidden="true">
                <form  id="addAndEditVoucherForm" action="{{route('store.voucher')}}" method="post">
                    @method('POST')
                    @csrf
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="AddAndEditModalLabel">Add a new voucher</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="container-fluid">
                                    <div class="row">
                                        <div class="col-6 form-group">
                                            <Label for="code">Code:</Label>
                                            <input name="code" id="code" type="text" value="" class="form-control" placeholder="Enter the code." required field="required field">
                                        </div>
                                        <div class="col-6 form-group">
                                            <Label for="discount">Discount:</Label>
                                            <input name="discount" id="discount" type="number" min="0" value="" class="form-control" placeholder="Enter the voucher's value." required field="required field">
                                        </div>
                                        <div class="col-6 form-group">
                                            <label for="course">Course:</label>
                                            <select id="courses" name="course" class="form-control" required>
                                                <option label="Select A Course"></option>
                                            </select>
                                        </div>
                                        <div class="col-6 form-group">
                                            <label for="voucher_type">Type:</label>
                                            <select class="form-control selectpicker" id="voucher_type" name="type" required>
                                                <option value="">Select A Type</option>
                                                <option value="permenant">Permenant</option>
                                                <option value="student">Student</option>
                                                <option value="expiry_date">Expiry Date</option>
                                                <option value="max_usage">Max Usage</option>
                                            </select>
                                        </div>
                                        <div class="col-6 form-group">
                                            <label for="voucher_type">Discount Type:</label>
                                            <select class="form-control selectpicker" id="discount_type" name="discount_type" required>
                                                <option value="amount" selected>Amount</option>
                                                <option value="percentage">Percentage</option>
                                            </select>
                                        </div>
                                        <div class="col-6 form-group">
                                            <label for="voucher_type">Rounding Type:</label>
                                            <select class="form-control selectpicker" id="rounding_type" name="rounding_type" required>
                                                <option value="auto" selected>Auto</option>
                                                <option value="up">Up</option>
                                                <option value="down">Down</option>
                                            </select>
                                        </div>
                                        <div class="col-6 form-group voucher-type-col" id="student_col">
                                            <label for="student">Student:</label>
                                            <select id="student" name="student" class="form-control">
                                                <option label="Select A Student"></option>
                                            </select>
                                        </div>
                                        <div class="col-6 form-group voucher-type-col" id="expiry_date_col">
                                            <label for="input_expiry_date">Expiry Date: </label>
                                            <div class="input-group date" id="expiry_date" data-target-input="nearest">
                                                <input id="input_expiry_date" name="expiry_date" type="text" class="form-control datetimepicker-input" data-target="#expiry_date"  data-toggle="datetimepicker" />
                                                <div class="input-group-append" data-target="#expiry_date" data-toggle="datetimepicker">
                                                    <div class="input-group-text"><i class="fa fa-clock"></i></div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-6 form-group voucher-type-col" id="max_usage_col">
                                            <Label for="max_usage">Max Usage:</Label>
                                            <input name="max_usage" id="max_usage" type="number" min="0" value="" class="form-control" placeholder="Enter the max usage." field="required field">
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
    </div><!-- /.container-fluid -->
@endsection
@section('js')
        <script>
            $(document).ready(function () {
                //{{--############################# <initialize_the_courses_select2> #############################--}}
                    //{{--initialize courses select2 in the  modal--}}
                    $("#courses").select2({
                        theme: 'bootstrap4',
                        placeholder: "Select A Course",
                        allowClear: true,
                        minimumInputLength: 2,
                        dropdownParent: "#addAndEditModal",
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
                //{{--############################# </initialize_the_courses_select2> #############################--}}

                //{{--############################# <the_types_select2> #############################--}}
                    $('#voucher_type').on('select2:select', function (e) {
                        var selected_type = $('#voucher_type').val();
                        $(".voucher-type-col").hide();
                        $(".voucher-type-col input").removeAttr("required");
                        switch (selected_type) {
                            case "max_usage":
                                $("#max_usage_col").show(); 
                                $("#max_usage_col input").attr("required", "required"); 
                            break;
                            case "student":
                                $("#student_col").show(); 
                                $("#student_col input").attr("required", "required"); 

                            break;
                            case "expiry_date":
                                $("#expiry_date_col").show(); 
                                $("#expiry_date_col input").attr("required", "required"); 
                            break;
                        }
                        
                    });
                    $('#voucher_type').on('select2:clear', function (e) {
                        var selected_type = $('#voucher_type').val();
                        $(".voucher-type-col").hide();
                        $(".voucher-type-col input").removeAttr("required");
                    });
                //{{--############################# </the_types_select2> #############################--}}

                //{{--############################# <initialize_the_courses_select2> #############################--}}
                        //{{--initialize courses select2 in the  modal--}}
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
                //{{--############################# </initialize_the_courses_select2> #############################--}}

                //{{--############################# <initialize_tempusdominus-datetime-picker> #############################--}}
                    $('#expiry_date').datetimepicker({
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
                        minDate: moment().startOf('day')
                    });
                //{{--############################# <initialize_tempusdominus-datetime-picker> #############################--}}

                //{{--############################# <tables_options> #############################--}}
                    var table = $('#vouchers').DataTable({
                        orderCellsTop: true,
                        "processing": true,
                        "lengthMenu": [[10,20,50,100,-1], ["10", "20", "50", "100", "All"]],
                        fixedHeader: true,
                        "searching": true,
                        "order": [[ 1, "asc" ]],
                        autoWidth: false,
                        ajax:{
                            url:"{{route('view.vouchers.ajax')}}",
                            dataSrc: "",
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
                            $(row).attr( 'id', "voucher_" + data['id'] );
                            $(row).attr( 'data-first_name', data['first_name'] );
                            $(row).attr( 'data-surname', data['surname'] );
                            $(row).attr( 'data-role', data['role_id'] );
                            $(row).attr( 'data-alt_phone', data['phone2'] );
                            
                            if(data['valid']){
                                $(row).addClass('valid-voucher');
                                $(row).find('td.sorting_1').addClass('valid-voucher');
                            }
                        },
                        "columns":[
                            {
                                data: 'id',
                                render: function(data, type, row) {
                                    return "";
                                }
                            },
                            {
                                data: 'id',
                                render: function ( data, type, row ) {
                                    var buttons = ''
                                                @if ($hasAbility["edit_vouchers"])
                                                    +'<a data-voucherid="'+data+'" data-process="edit" data-toggle="modal" data-target="#addAndEditModal" href="javascript:void(0)" title="Edit The Course">'+
                                                        '<span class="fa-stack" style="vertical-align: top;">'+
                                                            '<i class="fas fa-circle fa-stack-2x"></i>'+
                                                            '<i  class="fas fa-edit fa-stack-1x"></i>'+
                                                        '</span>'+
                                                    '</a>'
                                                @endif
                                                /* @if ($hasAbility["delete_vouchers"])
                                                    +'<a href="javascript:void(0)" data-toggle="modal" data-target="#deleteVoucherModal" data-voucherid="'+data+'" title="Delete the voucher">'+
                                                        '<span class="fa-stack" style="vertical-align: top;">'+
                                                            '<i class="fas fa-circle fa-stack-2x"></i>'+
                                                            '<i class="fas fa-trash fa-stack-1x"></i>'+
                                                        '</span>'+
                                                    '</a>'
                                                @endif; */
                                    return buttons;
                                },
                                
                                title: 'Actions', 
                            },
                            {
                                data: 'code',
                                title: 'Code',
                                className: "text-nowrap",
                            },
                            {
                                data: 'course',
                                title: 'Course',
                                render: function ( data, type, row ) {
                                    var text = data.name;
                                    return text;
                                },
                            },
                            {
                                data: 'discount',
                                title: 'Discount'
                            },
                            {
                                data: 'type',
                                title: 'Type'
                            },
                            {
                                data: 'targeted_user',
                                title: 'Targeted User',
                                render: function ( data, type, row ) {
                                    if(jQuery.isEmptyObject(data)){
                                        return null;
                                    }
                                    if(data){
                                        var html = ''+
                                        '<a href="/profile/' + data.id + '">'+
                                            data.fullname + 
                                        '</a>';
                                        return html;
                                    }
                                    
                                },
                            },
                            {
                                data: 'expiry_date',
                                title: 'Expiry Date'
                            },
                            {
                                data: 'max_usage',
                                title: 'Max Usage'
                            },
                            {
                                data: 'times_used',
                                title: 'Times Used'
                            }
                        ],
                        "columnDefs": [
                            {
                                className: 'dtr-control',
                                orderable: false,
                                targets: 0
                            },
                            {
                                "targets": [1],
                                "searchable": false,
                                "sortable":false,
                            },
                            
                        ],
                        buttons: ['excel', 'pdf', 'colvis' ],
                        "initComplete": function() {
                            $(".table-buttons").append(table.buttons().container());
                        },
                        drawCallback: function () {
                            $("#vouchers thead tr:eq(1) th").each(function( index ){
                                $(this).attr("style",$("#vouchers thead tr:eq(0)").find("th:eq("+index+")").attr("style"));
                            })
                        }
                    });            
                    
                    $('#vouchers thead tr:eq(1) th').each(function(i) {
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
                        $("#vouchers thead tr:eq(1) th:eq("+index+")").attr("style",$("#vouchers thead tr:eq(1)").prev().find("th:eq("+index+")").attr("style"));
                        return b === false ? a+1 : a;
                        }, 0 );
                    });

                    //refresh ajax and reset table filters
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
                //{{--############################# </tables_options> #############################--}}
                @if($hasAbility["add_vouchers"] and $hasAbility["edit_vouchers"])
                //{{--############################# <submit_voucher_data> #############################--}}
                    $("#addAndEditVoucherForm").submit(function(e){
                        e.preventDefault();
                        var submitButton = $(this).find( 'button[type=submit], input[type=submit]');
                        var formData = new FormData(this);
                        /* {{--change the text of the submit button--}} */
                        submitButton.prop( 'disabled', true );
                        var buttonText = submitButton.text();
                        submitButton.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span>' );
                        //{{--submit voucher data--}}
                        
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
                                        $('#vouchers').DataTable().ajax.reload(null, false);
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
                                toastr.error("Failed to create the voucher.");
                                submitButton.prop( 'disabled', false );
                                submitButton.html(buttonText);
                            }

                        });
                    });

                    $('#addAndEditModal').on('show.bs.modal', function(event) {
                        var button  = $(event.relatedTarget) // Button that triggered the modal
                        var process = button.data('process') // Extract info from data-* attributes
                        var voucher_id = button.data('voucherid'); // Extract info from data-* attributes
                        var row =   table.row( button.closest("tr") );
                        var row_data =   row.data();
                        // If necessary, you could initiate an AJAX request here (and then do the updating in a callback).
                        // Update the modal's content. We'll use jQuery here, but you could use a data binding library or other methods instead.
                        var modal = $(this)
                        var row = $("#voucher_" + voucher_id);
                        if (process == "new"){
                            $("#code").val("");
                            $("#code").prop("readonly", false);
                            $(".voucher-type-col").hide();
                            $("#discount").val(0);
                            $("#voucher_type").val(null).trigger("change");
                            $("#courses").html('').trigger("change");
                            $("#addAndEditVoucherForm").attr("action", "/admincp/vouchers");
                            $("#addAndEditVoucherForm").find('input[name="_method"]').val("POST");
                            $("#AddAndEditModalSubmitBtn").html("Create");
                        }else if(process == "edit"){
                            $(".voucher-type-col").hide();
                            $(".voucher-type-col input").removeAttr("required");
                            $("#code").val(row_data["code"]);
                            $("#code").prop("readonly", true);
                            $("#discount").val(row_data["discount"]);
                            $("#voucher_type").val(row_data["type"]).trigger("change");
                            $("#max_usage").val(row_data["max_usage"]);
                            $("#student").val(null).trigger("change");
                            $("#expiry_date").datetimepicker('date', moment(row_data["expiry_date"], "YYYY-MM-DD HH:mm"));
                            $("#courses").append('<option value="' + row_data["course"]["id"] + '" selected> ' + row_data["course"]["name"] + '</option>').trigger("change");
                            $("#addAndEditVoucherForm").attr("action", "/admincp/vouchers/" + row_data["id"]);
                            
                            $("#addAndEditVoucherForm").find('input[name="_method"]').val("Patch");
                            $("#AddAndEditModalSubmitBtn").html("Update");


                            switch (row_data["type"]) {
                                case "max_usage":
                                    $("#max_usage_col").show(); 
                                    $("#max_usage").attr("required", "required");
                                    
                                break;
                                case "student":
                                    $("#student_col").show(); 
                                    $("#student_col input").attr("required", "required");
                                    $("#student").html('<option value="' + row_data["targeted_user"]['id'] +'" selected>'+ row_data["targeted_user"]['fullname'] +'</option>').trigger("change");
                                    $("#student").trigger("change");
                                break;
                                case "expiry_date":
                                    $("#expiry_date_col").show(); 
                                    $("#expiry_date_col input").attr("required", "required"); 
                                break;
                            }
                        }
                        
                        
                        
                    })
                //{{--############################# </submit_voucher_data> #############################--}}
                @endif
            });

            @if ($hasAbility['delete_vouchers'])
            //{{--############################# <delete_voucher> #############################--}}
                $('#deleteVoucherModal').on('show.bs.modal', function(event) {
                                var button = $(event.relatedTarget) // Button that triggered the modal
                    var voucher_id = button.data('voucherid') // Extract info from data-* attributes
                    // If necessary, you could initiate an AJAX request here (and then do the updating in a callback).
                    // Update the modal's content. We'll use jQuery here, but you could use a data binding library or other methods instead.
                    var modal = $(this)
                    modal.find('.modal-footer #voucher_id').val(voucher_id)
                    modal.find('form').attr('action', '/admincp/vouchers/' + voucher_id)
                })

                function delete_voucher() {
                    $('button[type=submit], input[type=submit]').prop('disabled', true);
                    $('button[type=submit], input[type=submit]').html(
                        '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span>'
                        );

                    $.ajax({
                        url: "/admincp/vouchers/" + $("#voucher_id").val(),
                        type: 'post',
                        data: {
                            '_token': '{{ csrf_token() }}',
                            '_method': 'DELETE'
                        },
                        success: function(response) {
                            var rowID = $("#voucher_id").val()
                            for (var key in response) {
                                if (key == "success") {
                                    $("#close_modal").click();
                                    $('#vouchers').DataTable().ajax.reload(null, false);
                                    toastr.success(response[key]);
                                } else {
                                    toastr.error(response[key]);
                                }
                            }
                        },
                        error: function() {
                            toastr.error(response[key]);
                        }
                    });
                }
            //{{--############################# </delete_voucher> #############################--}}
            @endif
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
