@extends('layouts.admin-master',['datatable' => true])
@section('css')
    <style>
        .actionsIcons {
            width: 70px !important;
            max-width: 70px !important;
            padding: 5px !important;
        }
    </style>
@endsection
@section('page-header')
<div class="breadcrumb-header justify-content-between">
    <div class="my-auto">
        <div class="d-flex">
            <h4 class="content-title mb-0 my-auto">{{isset($type) ? ucfirst($type) : 'Users'}}</h4><span class="text-muted mt-1 tx-13 mx-2 mb-0">/ Listing</span>
        </div>
    </div>
    <div class="d-flex my-xl-auto right-content">
        
        <div class="pr-1 mb-3 mb-xl-0">
            <button type="button" id="refresh_table" class="btn btn-warning  btn-icon mr-2"><i class="mdi mdi-refresh"></i></button>
        </div>
        @if ($hasAbility['add_users'])
            <div class="mb-3 mb-xl-0">
                <button data-toggle="modal" data-target="#addAndEditModal" data-process="new" class="btn btn-info"><i class="fas fa-plus"></i> Create a new user</button>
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
                        <div class="table-buttons"></div>
                    </div>
                    <!-- /.card-header -->
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="users" class="table table-bordered table-striped text-center" style="width:100%">
                                <thead>
                                    <tr>
                                        <th style="width: 35px;">More</th>
                                        @if($hasAbility["edit_users"] or $hasAbility["suspend_users"])
                                            <th style="width: 70px;">Actions</th>
                                        @endif
                                        <th class="searchable" style="width: 20%">Name</th>
                                        <th class="searchable" style="width: 15%">Role</th>
                                        <th class="searchable">Phone number</th>
                                        <th class="searchable">Email</th>
                                        <th class="searchable">National ID</th>
                                        <th class="searchable">University</th>
                                        <th class="searchable">Faculty</th>
                                        <th class="searchable">Address</th>
                                    </tr>
                                    <tr>
                                        <form autocomplete="off">
                                            <th></th>
                                            @if($hasAbility["edit_users"] or $hasAbility["suspend_users"])
                                            <th  class="padding-10"><button id="reset_table_search" type="button" class="form-control padding-5"><small> Reset</small></button></th>
                                            @endif
                                            <th class="searchable padding-10"><input class="form-control" placeholder="Search Name" type="text"></th>
                                            <th class="searchable padding-10">
                                                <select id="filter_by_role" class="form-control">
                                                    <option label="Select A Role"></option>
                                                </select>
                                            </th>
                                            <th class="searchable padding-10"><input class="form-control" placeholder="Search Phone Number" type="text"></th>
                                            <th class="searchable padding-10"><input class="form-control" placeholder="Search Email" type="text" ></th>
                                            <th class="searchable padding-10"><input class="form-control" placeholder="Search National ID" type="text" ></th>
                                            <th class="searchable padding-10"><input class="form-control" placeholder="Search University" type="text" ></th>
                                            <th class="searchable padding-10"><input class="form-control" placeholder="Search Faculty" type="text" ></th>
                                            <th class="searchable padding-10"><input class="form-control" placeholder="Search Address" type="text" ></th>
                                        </form>
                                    </tr>
                                </thead>
                                <tbody>
                                    
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th></th>
                                        @if($hasAbility["edit_users"] or $hasAbility["suspend_users"])
                                            <th>Actions</th>
                                        @endif
                                        <th class="searchable">Name</th>
                                        <th class="searchable">Role</th>
                                        <th class="searchable">Phone number</th>
                                        <th class="searchable">Email</th>
                                        <th class="searchable">National ID</th>
                                        <th class="searchable">University</th>
                                        <th class="searchable">Faculty</th>
                                        <th class="searchable">Address</th>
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

        @if ($hasAbility['suspend_users'])
            <div class="modal fade" id="suspendUserModal" tabindex="-1" role="dialog"
                aria-labelledby="suspendUserModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="suspendUserModalLabel">Delete</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            Are you sure you want to suspend the user?
                        </div>
                        <div class="modal-footer">
                            <button id="close_modal" type="button" class="btn btn-secondary"
                                data-dismiss="modal">Cancel</button>

                            <form method="POST">
                                @method('DELETE')
                                @csrf
                                <input type="hidden" id="user_id" name="user_id">
                                <button id="confirm_deletion" type="button" class="btn btn-danger" onclick="suspend_user()">Suspend</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endif
        @if($hasAbility["add_users"] and $hasAbility["edit_users"])
            <div class="modal fade" id="addAndEditModal" tabindex="-1" role="dialog" aria-hidden="true">
                <form  id="addAndEditUserForm" action="{{route('store.user')}}" method="post">
                    @method('POST')
                    @csrf
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="AddAndEditModalLabel">Add a new user</h5>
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
                                        @if (hasAbility('assign_roles'))
                                            <div class="col-6 form-group">
                                                <label for="role">Role:</label>
                                                <select name="role" id="role" class="form-control" required>
                                                    <option label="Select A Role"></option>
                                                </select>                                                
                                            </div>
                                        @endif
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
                                            <label for="branches">Switchable Branches:</label>
                                            <select name="branches" id="branches" class="form-control" multiple>
                                                <option label="Select Branches"></option>
                                            </select>                                                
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
                                        <div class="col-6 form-group">
                                            <label for="national_id">User's National ID:</label>
                                            <input name="national_id" id="national_id" type="text" class="form-control" placeholder="Enter the student's national ID.">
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
    <!-- /.content -->
@endsection
@section('js')

        <script>
            $(document).ready(function () {
                //{{--############################# <initialize_the_select2> #############################--}}
                    $("#branches").select2({
                        theme: 'bootstrap4',
                        placeholder: "Select Branches",
                        allowClear: true,
                        ajax: {
                                url: function (params) {
                                    if(params.term == null){
                                        return "{{route('view.branches.ajax')}}" + "/undefined";
                                    }else{
                                        var term = params.term.trim();
                                        if(term == ""){
                                            return "{{route('view.branches.ajax')}}" + "/undefined";
                                        }else{
                                            return "{{route('view.branches.ajax')}}" + "/" + term;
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
                    var table = $('#users').DataTable({
                        orderCellsTop: true,
                        "processing": true,
                        "lengthMenu": [[10,20,50,100,-1], ["10", "20", "50", "100", "All"]],
                        fixedHeader: true,
                        "searching": true,
                        "serverSide": true,
                        "order": [[ 1, "asc" ]],
                        autoWidth: false,
                        ajax:{
                            url:"{{route('view.users.ajax', ['type'=>$type])}}",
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
                            $(row).attr( 'id', "user_" + data['id'] );
                            $(row).attr( 'data-first_name', data['first_name'] );
                            $(row).attr( 'data-surname', data['surname'] );
                            $(row).attr( 'data-role', data['role_id'] );
                            $(row).attr( 'data-alt_phone', data['phone2'] );
                        },
                        "columns":[{
                                data: 'id',
                                render: function(data, type, row) {
                                    return "";
                                }
                            },
                            @if($hasAbility["edit_users"] or $hasAbility["suspend_users"])
                            {
                                data: 'id',
                                render: function ( data, type, row ) {
                                    var buttons = ''
                                        @if ($hasAbility["edit_users"])
                                            +'<a data-userid="'+data+'" data-process="edit" data-toggle="modal" data-target="#addAndEditModal" href="javascript:void(0)" title="Edit The Course">'+
                                                '<span class="fa-stack" style="vertical-align: top;">'+
                                                    '<i class="fas fa-circle fa-stack-2x"></i>'+
                                                    '<i  class="fas fa-edit fa-stack-1x"></i>'+
                                                '</span>'+
                                            '</a> '
                                        @endif
                                        @if ($hasAbility["suspend_users"])
                                            +'<a href="javascript:void(0)" data-toggle="modal" data-target="#suspendUserModal" data-userid="'+data+'" title="Suspend the user">'+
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
                            @endif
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
                                "targets": [7,8],
                                "visible": false,
                            }
                        ],
                        buttons: ['excel', 'pdf', 'colvis' ],
                        "initComplete": function() {
                            $(".table-buttons").append(table.buttons().container());
                        },
                        drawCallback: function () {
                            
                            $("#users thead tr:eq(1) th").each(function( index ){
                                $(this).attr("style",$("#users thead tr:eq(0)").find("th:eq("+index+")").attr("style"));
                            })
                            
                        }
                    });            
                    $('#users thead tr:eq(1) th').each(function(i) {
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
                        $("#users thead tr:eq(1) th:eq("+index+")").attr("style",$("#users thead tr:eq(1)").prev().find("th:eq("+index+")").attr("style"));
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
                //{{--############################# </tables_options> #############################--}}
                @if($hasAbility["add_users"] or $hasAbility["edit_users"])
                //{{--############################# <submit_user_data> #############################--}}
                    $("#addAndEditUserForm").submit(function(e){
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
                                        $('#users').DataTable().ajax.reload(null, false);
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
                                toastr.error("Failed to create the user.");
                                submitButton.prop( 'disabled', false );
                                submitButton.html(buttonText);
                            }

                        });
                    });
                    $('#addAndEditModal').on('show.bs.modal', function(event) {
                        var button  = $(event.relatedTarget) // Button that triggered the modal
                        var process = button.data('process') // Extract info from data-* attributes
                        var user_id = button.data('userid'); // Extract info from data-* attributes
                        // If necessary, you could initiate an AJAX request here (and then do the updating in a callback).
                        // Update the modal's content. We'll use jQuery here, but you could use a data binding library or other methods instead.
                        var modal = $(this)
                        var row = $("#user_" + user_id);
                        if (process == "new"){
                            modal.find('form').attr('action', '/admincp/users');
                            modal.find('input[name="_method"]').val('POST');
                            $("#AddAndEditModalLabel").html('Add a new user');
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
                            var user_first_name     = row.data('first_name');
                            var user_surname        = row.data('surname');
                            var user_email          = $("#user_"+ user_id + " td:eq(5)").html();
                            var user_role_id        = row.data('role');
                            var user_role_name      = $("#user_"+ user_id + " td:eq(3)").html();
                            var user_phone               = $("#user_"+ user_id + " td:eq(4)").html();
                            var user_alt_phone           = row.data('alt_phone');
                            var user_address        = $("#user_"+ user_id + " td:eq(9)").html();
                            var user_university     = $("#user_"+ user_id + " td:eq(7)").html();
                            var user_faculty        = $("#user_"+ user_id + " td:eq(8)").html();
                            var user_national_id    = $("#user_"+ user_id + " td:eq(6)").html();
                            modal.find('form').attr('action', '/admincp/users/' + user_id);
                            modal.find('input[name="_method"]').val('PATCH');
                            $("#AddAndEditModalLabel").html('Edit a user');
                            $("#first_name").val(user_first_name);
                            $("#surname").val(user_surname);
                            $("#email").val(user_email);
                            $("#role").empty().trigger('change');
                            $("#role").append('<option value="'+ user_role_id + '">'+ user_role_name +'</option>').val(user_role_id).trigger('change');
                            $("#phone1").val(user_phone);
                            $("#phone2").val(user_alt_phone);
                            $("#address").val(user_address);
                            $("#university").val(user_university);
                            $("#faculty").val(user_faculty);
                            $("#national_id").val(user_national_id);
                            $("#AddAndEditModalSubmitBtn").html("Update");
                            $("#password").removeAttr("required");
                            $("#password_confirmation").removeAttr("required");
                        }
                    })
                //{{--############################# </submit_user_data> #############################--}}
                @endif
            });

            @if ($hasAbility['suspend_users'])
            //{{--############################# <suspend_user> #############################--}}
                $('#suspendUserModal').on('show.bs.modal', function(event) {
                                var button = $(event.relatedTarget) // Button that triggered the modal
                    var user_id = button.data('userid') // Extract info from data-* attributes
                    // If necessary, you could initiate an AJAX request here (and then do the updating in a callback).
                    // Update the modal's content. We'll use jQuery here, but you could use a data binding library or other methods instead.
                    var modal = $(this)
                    modal.find('.modal-footer #user_id').val(user_id)
                    modal.find('form').attr('action', '/admincp/users/' + user_id)
                })

                function suspend_user() {
                    $('button[type=submit], input[type=submit]').prop('disabled', true);
                    $('button[type=submit], input[type=submit]').html(
                        '<span class="spinner-border spinner-border-sm" user="status" aria-hidden="true"></span><span class="sr-only">Loading...</span>'
                        );

                    $.ajax({
                        url: "/admincp/users/" + $("#user_id").val(),
                        type: 'post',
                        data: {
                            '_token': '{{ csrf_token() }}',
                            '_method': 'DELETE'
                        },
                        success: function(response) {
                            var rowID = $("#user_id").val()
                            for (var key in response) {
                                if (key == "success") {
                                    $("#close_modal").click();
                                    $('#users').DataTable().ajax.reload(null, false);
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
            //{{--############################# </suspend_user> #############################--}}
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
