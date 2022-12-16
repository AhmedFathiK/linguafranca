@extends('layouts.admin-master',['datatable' => true])
@section('css')
    <style>
        .actionsIcons{
            width: 70px !important;
            max-width: 70px !important;
            padding: 5px !important;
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
            <h4 class="content-title mb-0 my-auto">Roles</h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/ Listing</span>
        </div>
    </div>
    <div class="d-flex my-xl-auto right-content">
        <div class="pr-1 mb-3 mb-xl-0">
            <button type="button" id="refresh_table" class="btn btn-warning  btn-icon mr-2"><i class="mdi mdi-refresh"></i></button>
        </div>
        <div class="pr-1 mb-3 mb-xl-0">
            @if (userDetails('logged','role')['authority'] == 1)
                <a class="btn btn-danger" href="{{route('update.roles.authority')}}">
                    Edit role authority
                </a>
            @endif
        </div>
        @if ($hasAbility['add_roles'])
            <div class="mb-3 mb-xl-0">
                <a href="{{route('create.role')}}" class="btn btn-info"><i class="fas fa-plus"></i> Create a new role</a>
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
                    <div class="card-body table-responsive">
                        <table id="roles" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Actions</th>
                                    <th class="searchable">Name</th>
                                </tr>
                            </thead>
                            <tbody>
                                
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th>Actions</th>
                                    <th class="searchable">Name</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    <!-- /.card-body -->
                </div>
                <!-- /.card -->
            </div>
        </div>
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
                            <input type="hidden" id="delete_role_id" name="delete_role_id">
                            <button id="confirm_deletion" type="button" class="btn btn-danger" onclick="delete_role()">Delete</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div><!-- /.container-fluid -->
    <!-- /.content -->
@endsection
@section('js')
    <script>
        $(document).ready(function () {
            //{{--############################# <tables_options> #############################--}}
                var table = $('#roles').DataTable({
                    orderCellsTop: true,
                    "processing": true,
                    "lengthMenu": [[10,20,50,100,-1], ["10", "20", "50", "100", "All"]],
                    fixedHeader: true,
                    "searching": true,
                    "order": [[ 0, "asc" ]],
                    autoWidth: false,
                    ajax:{
                        url:"{{route('view.roles.ajax')}}",
                        dataSrc: "",
                        type:"POST",
                        data: {
                            "_token": '{{csrf_token()}}'
                        }
                    },
                    "columns":[
                            {
                            data: 'id',
                            render: function ( data, type, row ) {
                                var buttons = ''
                                            @if ($hasAbility["edit_roles"])
                                                +'<a data-roleid="'+data+'" href="roles/' + data +'/edit" title="Edit The Role">'+
                                                    '<span class="fa-stack" style="vertical-align: top;">'+
                                                        '<i class="fas fa-circle fa-stack-2x"></i>'+
                                                        '<i  class="fas fa-edit fa-stack-1x"></i>'+
                                                    '</span>'+
                                                '</a> '
                                            @endif
                                            @if ($hasAbility["delete_roles"])
                                                +'<a href="javascript:void(0)" data-toggle="modal" data-target="#deleteModal" data-roleid="'+data+'" title="Delete The Role">'+
                                                    '<span class="fa-stack" style="vertical-align: top;">'+
                                                        '<i class="fas fa-circle fa-stack-2x"></i>'+
                                                        '<i class="fas fa-trash-alt fa-stack-1x"></i>'+
                                                    '</span>'+
                                                '</a>'
                                            @endif;
                                return buttons;
                            },
                            className: "actionsIcons",
                            title: 'Actions', 
                        },
                        {
                            data: 'name',
                            title: 'Name'
                        }
                    ],
                    "columnDefs": [
                        {
                                className: 'dtr-control',
                                orderable: false,
                                targets: 0
                        },
                        {
                            "targets": [0],
                            "searchable": false,
                            "sortable":true,
                        },
                    ]
                });
                $('#courses thead tr:eq(1) th').each(function(i) {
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
            //{{--############################# </tables_options> #############################--}}

        });


        $('#deleteModal').on('show.bs.modal', function (event) {
            var button = $(event.relatedTarget); // Button that triggered the modal
            var role_id = button.data('roleid');// Extract info from data-* attributes
            // If necessary, you could initiate an AJAX request here (and then do the updating in a callback).
            // Update the modal's content. We'll use jQuery here, but you could use a data binding library or other methods instead.
            var modal = $(this);
            $("#password").val('');
            modal.find('.modal-footer #delete_role_id').val(role_id);
            modal.find('form').attr('action', '/admincp/roles/' + role_id);
        })
        function delete_role(){
            var submitButton = $("#confirm_deletion");
            submitButton.prop( 'disabled', true );
            var buttonText = submitButton.text();
            submitButton.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span>' );
            
            $.ajax({
                url:"/admincp/roles/" + $("#delete_role_id").val(),
                type: 'post',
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
                            $('#roles').DataTable().ajax.reload(null, false);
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
