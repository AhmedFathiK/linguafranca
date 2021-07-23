@extends('cp.layouts.adminMaster')
@section('head')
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
@section('content')
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Vouchers</h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Acounting</li>
                        <li class="breadcrumb-item active">Vouchers</li>
                    </ol>
                </div><!-- /.col -->

            </div><!-- /.row -->
        </div><!-- /.container-fluid -->

    </section>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Vouchers Table</h3>
                            <div style="float:right;">
                                @if ($hasAbility['add_vouchers'])
                                    <button data-toggle="modal" data-target="#addAndEditModal" data-process="new" class="btn rounded-button btn-info"><i class="fas fa-plus"></i> Create a new Voucher</button>
                                @endif
                            </div>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body table-responsive">
                            <table id="vouchers" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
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
                                    <tr>
                                        <form autocomplete="off">
                                            <th><button id="reset_table_search" type="button" class="form-control padding-5"><small> Reset</small></button></th>
                                            <th class="searchable"><input class="form-control" placeholder="Search Name" type="text"></th>
                                            <th class="searchable">
                                                <select class="form-control selectpicker">
                                                    <option value="">Select A Type</option>
                                                    <option value="Course">Course</option>
                                                    <option value="Student">Student</option>
                                                    <option value="Expiry Date">Expiry Date</option>
                                                    <option value="Max Usage">Max Usage</option>
                                                </select>
                                            </th>
                                            <th class="searchable"><input class="form-control" placeholder="Search Phone Number" type="text"></th>
                                            <th class="searchable"><input class="form-control" placeholder="Search Email" type="text" ></th>
                                            <th class="searchable"><input class="form-control" placeholder="Search National ID" type="text" ></th>
                                            <th class="searchable"><input class="form-control" placeholder="Search University" type="text" ></th>
                                            <th class="searchable"><input class="form-control" placeholder="Search Faculty" type="text" ></th>
                                            <th class="searchable"><input class="form-control" placeholder="Search Address" type="text" ></th>
                                        </form>
                                    </tr>
                                </thead>
                                <tbody>
                                    
                                </tbody>
                                <tfoot>
                                    <tr>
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
                                                <Label for="first_name">First Name:</Label>
                                                <input name="first_name" id="first_name" type="text" value="" class="form-control" placeholder="Enter the first name." required field="required field">
                                            </div>
                                            <div class="col-6 form-group">
                                                <label for="surname">Surname:</label>
                                                <input name="surname" id="surname" type="text" value="" class="form-control" placeholder="Enter the surname." required field="required field">
                                            </div>
                                            <div class="col-6 form-group">
                                                <label for="email">Email Address:</label>
                                                <input name="email" id="email" type="email" value="" class="form-control" placeholder="Enter the email address." required field="required field">
                                            </div>
                                            <div class="col-6 form-group">
                                                <label for="password">Password:</label>
                                                <input name="password" id="password" type="password" class="form-control" placeholder="Enter the password." required field="required field">
                                            </div>
                                            <div class="col-6 form-group">
                                                <label for="password_confirmation">Confirm Password:</label>
                                                <input name="password_confirmation" id="password_confirmation" type="password" class="form-control" placeholder="Repeat the password." required field="required field">
                                            </div>
                                            <div class="col-6 form-group">
                                                <label for="phone1">Phone Number:</label>
                                                <input name="phone1" id="phone1" type="text" class="form-control" placeholder="Enter the main phone number." required field="required field">
                                            </div>
                                            <div class="col-6 form-group">
                                                <label for="phone2">Alternative Phone Number:</label>
                                                    <input name="phone2" id="phone2" type="text" class="form-control" placeholder="Enter an alternative phone number.">
                                            </div>
                                            <div class="col-6 form-group">
                                                <label for="address">Address:</label>
                                                <input name="address" id="address" type="text" class="form-control" placeholder="Enter the student's address.">
                                            </div>
                                            <div class="col-6 form-group">
                                                <label for="university">University:</label>
                                                <input name="university" id="university" type="text" class="form-control" placeholder="Enter the student's university.">
                                            </div>
                                            <div class="col-6 form-group">
                                                <label for="faculty">Faculty:</label>
                                                <input name="faculty" id="faculty" type="text" class="form-control" placeholder="Enter the student's faculty name.">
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
    </section>
    <!-- /.content -->
@endsection
@section('js-codes')
        <script>
            $(document).ready(function () {
                //{{--############################# <initialize_the_select2> #############################--}}
                    $("#role").select2({
                        theme: 'bootstrap4',
                        placeholder: "Select A Role",
                        allowClear: true,
                        ajax: {
                                url: function (params) {
                                    if(params.term == null){
                                        return "{{route('view.roles.ajax')}}" + "/undefined";
                                    }else{
                                        var term = params.term.trim();
                                        if(term == ""){
                                            return "{{route('view.roles.ajax')}}" + "/undefined";
                                        }else{
                                            return "{{route('view.roles.ajax')}}" + "/" + term;
                                        }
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
                    $("#filter_by_role").select2({
                        theme: 'bootstrap4',
                        placeholder: "Select A Role",
                        allowClear: true,
                        ajax: {
                                url: function (params) {
                                    if(params.term == null){
                                        return "{{route('view.roles.ajax')}}" + "/undefined";
                                    }else{
                                        var term = params.term.trim();
                                        if(term == ""){
                                            return "{{route('view.roles.ajax')}}" + "/undefined";
                                        }else{
                                            return "{{route('view.roles.ajax')}}" + "/" + term;
                                        }
                                    }
                                    
                                },
                                type:"post",
                                data:{"_token":"{{csrf_token()}}"},
                                processResults:function(response){
                                    return {
                                        results :
                                        response.map(function(item) {
                                                return {
                                                    id : item.name,
                                                    text : item.name
                                                };
                                            }
                                    )};
                                    //return {results: response}
                                },
                                delay:250
                        }
                    });
                //{{--############################# </initialize_the_select2> #############################--}}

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
                            url:"{{route('view.vouchers.ajax', ['type'=>$type])}}",
                            dataSrc: "",
                            data:{
                                "_token": "{{csrf_token()}}"
                            },
                            type:"post"
                        },
                        "createdRow": function( row, data, dataIndex ) {
                            $(row).attr( 'id', "voucher_" + data['id'] );
                            $(row).attr( 'data-first_name', data['first_name'] );
                            $(row).attr( 'data-surname', data['surname'] );
                            $(row).attr( 'data-role', data['role_id'] );
                            $(row).attr( 'data-alt_phone', data['phone2'] );
                        },
                        "columns":[{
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
                                                @if ($hasAbility["delete_vouchers"])
                                                    +'<a href="javascript:void(0)" data-toggle="modal" data-target="#deleteVoucherModal" data-voucherid="'+data+'" title="Delete the voucher">'+
                                                        '<span class="fa-stack" style="vertical-align: top;">'+
                                                            '<i class="fas fa-circle fa-stack-2x"></i>'+
                                                            '<i class="fas fa-user-slash fa-stack-1x"></i>'+
                                                        '</span>'+
                                                    '</a>'
                                                @endif;
                                    return buttons;
                                },
                                
                                title: 'Actions', 
                            },
                            {
                                data: 'link',
                                render:function (data,type,row) {
                                    return '<a href="' + data.link + '">'+ data.text +'</a>';
                                },
                                title: 'Name',
                                className: "text-nowrap",
                            },
                            {
                                data: 'role',
                                title: 'Role',
                                render: function ( data, type, row ) {
                                    var text = data.name;
                                    return text;
                                },
                            },
                            {
                                data: 'phone1',
                                title: 'Phone number'
                            },
                            {
                                data: 'email',
                                title: 'Email'
                            },
                            {
                                data: 'national_id',
                                title: 'National ID'
                            },
                            {
                                data: 'university',
                                title: 'University'
                            },
                            {
                                data: 'faculty',
                                title: 'Faculty'
                            },
                            {
                                data: 'address',
                                title: 'Address'
                            }
                        ],
                        "columnDefs": [
                            {
                                "targets": [0],
                                "searchable": false,
                                "sortable":false,
                            },
                            {
                                "targets": [6,7,8],
                                "visible": false,
                            }
                        ],
                        buttons: ['excel', 'pdf', 'colvis' ],
                        "initComplete": function() {
                            table.buttons().container().appendTo('.dataTables_wrapper .col-md-6:eq(0)');
                        },
                    });            
                    table.buttons().container().appendTo('.dataTables_wrapper .col-md-6:eq(0)');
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
                        // If necessary, you could initiate an AJAX request here (and then do the updating in a callback).
                        // Update the modal's content. We'll use jQuery here, but you could use a data binding library or other methods instead.
                        var modal = $(this)
                        var row = $("#voucher_" + voucher_id);
                        if (process == "new"){
                            modal.find('form').attr('action', '/admincp/vouchers');
                            modal.find('input[name="_method"]').val('POST');
                            $("#AddAndEditModalLabel").html('Add a new voucher');
                            $("#first_name").val("");
                            $("#surname").val("");
                            $("#email").val("");
                            $("#role").empty().trigger('change');
                            $("#phone1").val("");
                            $("#phone2").val("");
                            $("#address").val("");
                            $("#university").val("");
                            $("#faculty").val("");
                            $("#national_id").val("");
                            $("#AddAndEditModalSubmitBtn").html("create");
                            $("#password").attr("required", "required");
                            $("#password_confirmation").attr("required", "required");
                            
                        }else if(process == "edit"){
                            var voucher_first_name     = row.data('first_name');
                            var voucher_surname        = row.data('surname');
                            var voucher_email          = $("#voucher_"+ voucher_id + " td:eq(4)").html();
                            var voucher_role_id        = row.data('role');
                            var voucher_role_name      = $("#voucher_"+ voucher_id + " td:eq(2)").html();
                            var voucher_phone               = $("#voucher_"+ voucher_id + " td:eq(3)").html();
                            var voucher_alt_phone           = row.data('alt_phone');
                            var voucher_address        = $("#voucher_"+ voucher_id + " td:eq(8)").html();
                            var voucher_university     = $("#voucher_"+ voucher_id + " td:eq(6)").html();
                            var voucher_faculty        = $("#voucher_"+ voucher_id + " td:eq(7)").html();
                            var voucher_national_id    = $("#voucher_"+ voucher_id + " td:eq(5)").html();
                            modal.find('form').attr('action', '/admincp/vouchers/' + voucher_id);
                            modal.find('input[name="_method"]').val('PATCH');
                            $("#AddAndEditModalLabel").html('Edit a voucher');
                            $("#first_name").val(voucher_first_name);
                            $("#surname").val(voucher_surname);
                            $("#email").val(voucher_email);
                            $("#role").empty().trigger('change');
                            $("#role").append('<option value="'+ voucher_role_id + '">'+ voucher_role_name +'</option>').val(voucher_role_id).trigger('change');
                            $("#phone1").val(voucher_phone);
                            $("#phone2").val(voucher_alt_phone);
                            $("#address").val(voucher_address);
                            $("#university").val(voucher_university);
                            $("#faculty").val(voucher_faculty);
                            $("#national_id").val(voucher_national_id);
                            $("#AddAndEditModalSubmitBtn").html("Update");
                            $("#password").removeAttr("required");
                            $("#password_confirmation").removeAttr("required");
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
