@extends('layouts.admin-master',['datatable' => true])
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
            <h4 class="content-title mb-0 my-auto">Users</h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/ Suspended</span>
        </div>
    </div>
    <div class="d-flex my-xl-auto right-content">
        <div class="pr-1 mb-3 mb-xl-0">
            <button type="button" id="refresh_table" class="btn btn-warning  btn-icon ml-2"><i class="mdi mdi-refresh"></i></button>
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
                        <div class="table-buttons"></div>
                    </div>
                    <!-- /.card-header -->
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="users" class="table table-bordered table-striped text-center" style="width:100%">
                                <thead>
                                    <tr>
                                        <th style="width: 35px;">More</th>
                                        <th style="width: 70px;">Actions</th>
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
                                            <th class="padding-10"></th>
                                            <th class="padding-10"><button id="reset_table_search" type="button" class="form-control padding-5"><small> Reset</small></button></th>
                                            <th class="searchable"><input class="form-control" placeholder="Search Name" type="text"></th>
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
                                        <th>Actions</th>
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
            <div class="modal fade" id="unsuspendUserModal" tabindex="-1" role="dialog"
                aria-labelledby="unsuspendUserModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="unsuspendUserModalLabel">Unsespend A User</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            Are you sure you want to unsuspend the user?
                        </div>
                        <div class="modal-footer">
                            <button id="close_modal" type="button" class="btn btn-secondary"
                                data-dismiss="modal">Cancel</button>

                            <form method="POST">
                                @method('DELETE')
                                @csrf
                                <input type="hidden" id="user_id" name="user_id">
                                <button id="confirm_deletion" type="button" class="btn btn-danger" onclick="unsuspend_user()">Unsuspend</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div><!-- /.container-fluid -->
    <!-- /.content -->
@endsection
@section('js')
        <script>
            $(document).ready(function () {
                //{{--############################# <initialize_the_select2> #############################--}}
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
                            {
                                data: 'id',
                                render: function ( data, type, row ) {
                                    var buttons = ''
                                                @if ($hasAbility["suspend_users"])
                                                    +'<a href="javascript:void(0)" data-toggle="modal" data-target="#unsuspendUserModal" data-userid="'+data+'" title="Unsuspend the user">'+
                                                        '<span class="fa-stack" style="vertical-align: top;">'+
                                                            '<i class="fas fa-circle fa-stack-2x"></i>'+
                                                            '<i class="fas fa-user-check fa-stack-1x"></i>'+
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
                                "targets": [7,8,9],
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
                        $('.dataTable').DataTable().ajax.reload();
                    })
                //{{--############################# </tables_options> #############################--}}
                
            });
            @if ($hasAbility['suspend_users'])
            //{{--############################# <unsuspend_user> #############################--}}
                $('#unsuspendUserModal').on('show.bs.modal', function(event) {
                                var button = $(event.relatedTarget) // Button that triggered the modal
                    var user_id = button.data('userid') // Extract info from data-* attributes
                    // If necessary, you could initiate an AJAX request here (and then do the updating in a callback).
                    // Update the modal's content. We'll use jQuery here, but you could use a data binding library or other methods instead.
                    var modal = $(this)
                    modal.find('.modal-footer #user_id').val(user_id)
                    modal.find('form').attr('action', '/admincp/users/' + user_id)
                })

                function unsuspend_user() {
                    $('button[type=submit], input[type=submit]').prop('disabled', true);
                    $('button[type=submit], input[type=submit]').html(
                        '<span class="spinner-border spinner-border-sm" user="status" aria-hidden="true"></span><span class="sr-only">Loading...</span>'
                        );

                    $.ajax({
                        url: "/admincp/users/suspended/" + $("#user_id").val(),
                        type: 'post',
                        data: {
                            '_token': '{{ csrf_token() }}',
                            '_method': 'POST'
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
            //{{--############################# </unsuspend_user> #############################--}}
        </script>
    @endif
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
