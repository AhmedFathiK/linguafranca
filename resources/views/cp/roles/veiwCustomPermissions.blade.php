@extends('layouts.admin-master',['datatable' => true])


@section('css')
    <style>
        .actionsIcons{
            max-width: 77.500px;
            padding: 5px !important;
        }
        .fa-stack{
            margin: 2px -5px;
            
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
        .permissions-category{
            padding: 10px
        }
        .permissions-category .card{
            height: 100%;
            margin-bottom: 10px; 
        }
    </style>
@endsection
@section('page-header')
<div class="breadcrumb-header justify-content-between">
    <div class="my-auto">
        <div class="d-flex">
            <h4 class="content-title mb-0 my-auto">Roles</h4><span class="text-muted mt-1 tx-13 mx-2 mb-0">/ Custom Permissions</span>
        </div>
    </div>
    <div class="d-flex my-xl-auto right-content">
        
        <div class="pr-1 mb-3 mb-xl-0">
            <button type="button" id="refresh_table" class="btn btn-warning  btn-icon mr-2"><i class="mdi mdi-refresh"></i></button>
        </div>
        @if ($hasAbility['add_roles'])
            <div class="mb-3 mb-xl-0">
                <button data-toggle="modal" data-target="#custom_permission_modal" data-process="new" class="btn btn-info"><i class="fas fa-plus"></i> Add a custom permission</button>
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
                        <div class="card-body table-responsive">
                            <table id="custom_permissions" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th class="actionsIcons">Actions</th>
                                        <th class="searchable">Name</th>
                                        <th class="searchable">Permissions</th>
                                    </tr>
                                    <tr>
                                        <form>
                                            <th><input id="reset_table_search" type="button" class="form-control" value="Reset"></th>
                                            <th class="searchable"><input class="form-control" placeholder="Search Name" type="text"></th>
                                            <th class="searchable"><input class="form-control" placeholder="Search Permissions" type="text"></th>
                                        </form>
                                    </tr>
                                </thead>
                                <tbody>
                                    
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th>Actions</th>
                                        <th class="searchable">Name</th>
                                        <th class="searchable">Permissions</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                        <!-- /.card-body -->
                    </div>
                    <!-- /.card -->
                </div>
            </div>
            @if ($hasAbility['delete_roles'])
            <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <form method="POST" >
                    @method('DELETE')
                    @csrf
                    <div class="modal-dialog" role="document">              
                        <div class="modal-content">
                            <form method="POST" >
                            <div class="modal-header">
                                <h5 class="modal-title">Delete</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <span style="font-size: 25px;">Are you sure you want to delete the custom permission?</span><br>
                                <div class="form-group">
                                    <Label for="password">Confirm your password:</Label>
                                    <input name="password" id="password" type="password" class="form-control"/>
                                </div> 
                            </div>
                            <div class="modal-footer">
                                <button id="closeDeleteModal" type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                <input type="hidden" id="delete_custom_permissions_id" name="delete_custom_permissions_id">
                                <button id="confirm_deletion" type="button" class="btn btn-danger" onclick="delete_custom_permission()">Delete</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            @endif
            @if ($hasAbility['add_roles'] or $hasAbility['edit_roles'])
                <div class="modal fade" id="custom_permission_modal" tabindex="-1" role="dialog" aria-hidden="true">
                    <form  id="custom_permission_form" action="{{route('store.custom.permissions')}}" method="post">
                        @method('post')
                        @csrf
                        <div class="modal-dialog modal-xl">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="custom_permissionModalLabel">Add custom Permissions</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div class="container-fluid">
                                        <div class="row">
                                            <div class="col-12 form-group" id="employee_select_col">
                                                <Label for="employee">Employee</Label>
                                                <select name="user_id" id="employee" required="required" class="form-control">
                                                    <option label="Select an Employee"></option>
                                                    
                                                </select>
                                            </div>
                                            <div class="col-12 form-group" id="employee_name_col">
                                                <Label for="employee_name">Employee</Label>
                                                <input id="employee_name" class="form-control" type="text" readonly value="">
                                            </div>
                                            @foreach ($permissions as $category => $cat_permissions)
                                                <div class="col-12 col-md-6 col-lg-4 col-xl-3 permissions-category">
                                                    <div class="card">
                                                        <div class="card-body">
                                                            <h4>{{ucwords($category)}}</h4>
                                                            @foreach ($cat_permissions as $key => $name)
                                                                    <div class="custom-control custom-checkbox">
                                                                        <input name="permissions[]"  type="checkbox" value="{{$key}}" class="custom-control-input permission-chkbox" id="{{$key}}">
                                                                        <label class="custom-control-label" for="{{$key}}">{{$name}}</label>
                                                                    </div>
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button id="closeAddAndEditModal" type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                    <button id="custom_permission_submit" type="submit" class="btn btn-success" onclick="">Create</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            @endif
        </div><!-- /.content-container -->
    <!-- /.content -->
@endsection
@section('js')
    <script>
        @if ($hasAbility['delete_roles'])
            function delete_custom_permission(){
                var submitButton = $("#confirm_deletion");
                submitButton.prop( 'disabled', true );
                var buttonText = submitButton.text();
                submitButton.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span>' );
                
                $.ajax({
                    url:"/admincp/roles/custom-permissions/" + $("#delete_custom_permissions_id").val(),
                    type: 'delete',
                    data: {
                        '_token':'{{csrf_token()}}',
                        '_method': 'DELETE',
                        'password': $("#password").val()
                        },
                    success: function(Messages){
                        for (var key in Messages) {
                            if (key == "success"){//{{--if there is no error--}}
                                toastr.success(Messages[key]);
                                submitButton.prop( 'disabled', false );
                                submitButton.html(buttonText);
                                $("#closeDeleteModal").click();
                                $('#custom_permissions').DataTable().ajax.reload(null, false);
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
                    error: function () {
                        toastr.error("Failed to complete the process.");
                        submitButton.prop( 'disabled', false );
                        submitButton.html(buttonText);
                    }
                });
            }
        @endif
        
        $(document).ready(function(){
            

            
            //{{--############################# <initialize_the_select2_custom_permissions> #############################--}}
                //{{--initialize change_level select2--}}
                $("#employee").select2({
                    theme: 'bootstrap4',
                    placeholder: "Select an Employee",
                    allowClear: true,
                    dropdownParent: "#custom_permission_modal",
                    minimumInputLength: 4,
                    ajax: {
                        data: {
                            "_token": "{{csrf_token()}}"
                        },
                        url: function (params) {
                            if(params.term == null){
                                return '/admincp/users/ajax/employee/undefined';
                            }else{
                                var term = params.term.trim();
                                if(term == ""){
                                    return '/admincp/users/ajax/employee/undefined';
                                }else{
                                    return '/admincp/users/ajax/employee/'+ term ;
                                }
                            }
                        },
                        type:"post",
                        processResults:function(response){
                            return {results: response}
                        },
                        delay:250
                    }
                });
            //{{--############################# </initialize_the_select2_custom_permissions> #############################--}}

            //{{--############################# <table_obtions> #############################--}}
                var table = $('#custom_permissions').DataTable({
                    orderCellsTop: true,
                    "processing": true,
                    "lengthMenu": [[10,20,50,100,-1], ["10", "20", "50", "100", "All"]],
                    fixedHeader: true,
                    "searching": true,
                    "order": [[ 1, "asc" ]],
                    autoWidth: false,
                    ajax:{
                        url:"{{route('view.custom.permissions.ajax')}}",
                        dataSrc: "",
                        data:{
                            "_token": "{{csrf_token()}}"
                        },
                        type:"get"
                    },
                    "createdRow": function( row, data, dataIndex ) {
                            $(row).attr( 'id', "id_" + data['id'] );
                    },
                    "columns":[
                            {
                                data: 'id',
                                render: function ( data, type, row ) {
                                    var buttons = ''+
                                        @if ($hasAbility['edit_roles'])
                                            '<a data-process="edit" data-toggle="modal" data-target="#custom_permission_modal" href="javascript:void(0)" title="Edit The Custom Permission">'+
                                                '<span class="fa-stack" style="vertical-align: top;">'+
                                                    '<i class="fas fa-circle fa-stack-2x"></i>'+
                                                    '<i  class="fas fa-edit fa-stack-1x"></i>'+
                                                '</span>'+
                                            '</a> '
                                        @endif
                                        @if ($hasAbility['delete_roles'])
                                        +'<a href="javascript:void(0)" data-toggle="modal" data-target="#deleteModal" title="Delete The Custom Permission">'+
                                            '<span class="fa-stack" style="vertical-align: top;">'+
                                                '<i class="fas fa-circle fa-stack-2x"></i>'+
                                                '<i class="fas fa-trash-alt fa-stack-1x"></i>'+
                                            '</span>'+
                                        '</a> '
                                        @endif
                                        +'';
                                    return buttons;
                                },
                                
                                title: 'Actions', 
                            },
                            {
                                data: 'user.fullname',
                                title: 'Name',
                                className: "text-nowrap",
                            },
                            {
                                data: 'permissions',
                                title: 'Permissions',
                                render: function (data, type, row) {
                                    var permissions = '<ul class="tags_list">';
                                    for (var key in data) {
                                        permissions += '<li>'+data[key]+'</li>';
                                    }
                                    permissions += '</ul>';
                                    return permissions;
                                }
                            },
                        ],
                    "columnDefs": [
                        
                    ],
                    buttons: ['excel', 'pdf', 'colvis' ],
                    "initComplete": function() {
                        $(".table-buttons").append(table.buttons().container());
                    },
                    drawCallback: function () {
                        
                    }
                });
                
                $('#custom_permissions thead tr:eq(1) th').each(function(i) {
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
                    table.columns('').search('').ajax.reload();
                })
                //reset table thead search inputs
                $("#reset_table_search").click(function(){
                    $('.dataTable thead select2').val(null).trigger("change");
                    $('.searchable input').val(null).trigger("change");
                });
            //{{--############################# </table_obtions> #############################--}}

            
            @if($hasAbility['edit_roles'])
                // modal of adding and editing a custom_permission
                $(document).on('show.bs.modal','#custom_permission_modal', function (event) {
                    var button = $(event.relatedTarget); // Button that triggered the modal
                    
                    var modal = $(this);
                    modal.find('.modal-footer #custom_permission_id').val(custom_permission_id);
                    if(button.data('process') == "new"){
                        $("#custom_permission_submit").html("Create");
                        $("#custom_permissionModalLabel").html("Create a new custom_permission");
                        $("#custom_permission_form").attr("action", "{{route('store.custom.permissions')}}");
                        $("#custom_permission").find('input[name="_method"]').val("post");
                        $(".permission-chkbox").prop("checked", false);
                        $('#employee').empty();
                        $('#employee').trigger('change');
                        $('#employee_select_col').show();
                        $('#employee_name_col').hide();
                        $('#employee_name').val('');
                    }else if (button.data('process') == "edit"){
                        var row =   table.row( button.closest("tr") );
                        var row_data =   row.data();
                        var custom_permission_id = row_data["id"];
                        var permissions = row_data["permissions"];
                        $("#custom_permission_submit").html("Update");
                        $("#custom_permissionModalLabel").html("Edit the Custom Permission");
                        modal.find('form').attr('action', "{{route('store.custom.permissions')}}/" + custom_permission_id);
                        $("#custom_permission_form").find('input[name="_method"]').val("patch");

                        //uncheck all the permissions and check only those in the selected table row
                        $(".permission-chkbox").prop("checked", false);
                        for (var key in permissions) {
                            var element = permissions[key];
                            $("#" + element).prop("checked", true);
                        }

                        //empty and hide the employee select
                        $('#employee').empty();
                        $('#employee').trigger('change');
                        $('#employee_select_col').hide();
                        $('#employee_name_col').show();
                        $('#employee_name').val(row_data['user']['fullname']);
                        
                        // create the option and append to Select2
                        var selectedEmployee = new Option(row_data["user"]['fullname'], row_data["user"]['id'], true, true);
                        $('#employee').append(selectedEmployee).trigger('change');
                    }
                })
            @endif
            
            $("#custom_permission_form").submit(function(event){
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
                                $('#custom_permissions').DataTable().ajax.reload(null, false);
                                $("#closeAddAndEditModal").click();
                            }else if (key == "error") {
                                toastr.error(Messages[key]);
                                submitButton.prop( 'disabled', false );
                                submitButton.html(buttonText);
                            }else if(key != "success" && key != "error" && key != "data"){
                                toastr.error(Messages[key]);
                                submitButton.prop( 'disabled', false );
                                submitButton.html(buttonText);
                            }
                        }
                    },
                    error: function () {
                        submitButton.prop( 'disabled', false );
                        submitButton.html(buttonText);
                        toastr.error("Failed to create the custom permission.");
                    }

                });
            })

            @if ($hasAbility['delete_roles'])
                // modal of deleting a custom_permission
                $(document).on('show.bs.modal','#deleteModal', function (event) {
                    var button = $(event.relatedTarget); // Button that triggered the modal
                    var row =   table.row( button.closest("tr") );
                    var row_data =   row.data();
                    var custom_permission_id = row_data["id"];
                    var modal = $(this);
                    $("#password").val('');
                    modal.find('.modal-footer #delete_custom_permissions_id').val(custom_permission_id);
                    modal.find('form').attr('action', '/admincp/roles/custom-permissions/' + custom_permission_id);
                })
            @endif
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
