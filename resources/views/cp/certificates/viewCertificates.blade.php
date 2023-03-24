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
                <h4 class="content-title mb-0 my-auto">Certificates</h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/ Listing </span>
            </div>
        </div>
        <div class="d-flex my-xl-auto right-content">
            @if ($hasAbility['add_certificates'])
                <button data-toggle="modal" data-target="#certificateModal" data-process="new" class="btn rounded-button btn-info"><i class="fas fa-plus"></i> Create a new certificate</button>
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
                        <h3 class="card-title">Certificates Listing</h3>
                    </div>
                    <!-- /.card-header -->
                    <div class="card-body table-responsive">
                        <table id="certificates" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Actions</th>
                                    <th class="searchable">Name</th>
                                    <th class="searchable">Price</th>
                                    <th class="searchable">Created By</th>
                                    <th class="searchable">Updated By</th>
                                </tr>
                                <tr>
                                    <form autocomplete="off">
                                        <th><button id="reset_table_search" type="button" class="form-control padding-5"><small> Reset</small></button></th>
                                        <th class="searchable"><input class="form-control" placeholder="Search Name" type="text"></th>
                                        <th class="searchable"><input class="form-control" placeholder="Search Price" type="text"></th>
                                        <th class="searchable"><input class="form-control" placeholder="Search Created By" type="text"></th>
                                        <th class="searchable"><input class="form-control" placeholder="Search Updated By" type="text"></th>
                                    </form>
                                </tr>
                                
                            </thead>
                            <tbody>

                            </tbody>
                            <tfoot>
                                <tr>
                                    <th>Actions</th>
                                    <th class="searchable">Name</th>
                                    <th class="searchable">Price</th>
                                    <th class="searchable">Created By</th>
                                    <th class="searchable">Updated By</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    <!-- /.card-body -->
                </div>
                <!-- /.card -->
            </div>
        </div>
        @if ($hasAbility['delete_certificates'])
            <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <form method="POST" action="">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">Delete</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <span style="font-size: 25px;">Are you sure you want to delete the certificates?</span><br>
                                <span style="color:red">Deleting it will not affect the students' certificates log.</span>
                                <div class="form-group">
                                    <Label for="password">Confirm your password:</Label>
                                    <input name="password" id="password" type="password" class="form-control"/>
                                </div> 
                            </div>
                            <div class="modal-footer">
                                <button id="closeDeleteModal" type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                @method('DELETE')
                                @csrf
                                <input type="hidden" id="certificate_id" name="certificate_id">
                                <button id="confirm_deletion" type="button" class="btn btn-danger" onclick="delete_certificate()">Delete</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        @endif
        @if($hasAbility["add_certificates"] or $hasAbility["edit_certificates"])
            <div class="modal fade" id="certificateModal" tabindex="-1" role="dialog" aria-hidden="true">
                <form  id="certificate" action="{{route('store.certificate')}}" method="post">
                    @method('POST')
                    @csrf
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="CertificateModalLabel">Create a Certificate</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="container-fluid">
                                    <div class="row">
                                        
                                        <div class="col-12 form-group">
                                            <Label for="certificate_name">Name:</Label>
                                            <input name="certificate_name" id="certificate_name" type="text" class="form-control" required>
                                        </div>
                                        <div class="col-6 form-group">
                                            <Label for="certificate_course">Course:</Label>
                                            <select id="certificate_course" name="course_id" class="form-control" required></select>
                                        </div>
                                        <div class="col-6 form-group">
                                            <Label for="price">Certificate's Price:</Label>
                                            <input name="price" id="price" value="0" min="0" type="number" class="form-control" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button id="closeCertificateModal" type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                <button id="certificatesubmitBtn" type="submit" class="btn btn-primary" onclick="">Create</button>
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
        @if ($hasAbility['delete_certificates'])
        $('#deleteModal').on('show.bs.modal', function (event) {
            var button = $(event.relatedTarget); // Button that triggered the modal
            var certificate_id = button.data('certificateid'); // Extract info from data-* attributes
            var modal = $(this);
            modal.find('.modal-footer #certificate_id').val(certificate_id);
            modal.find('form').attr('action', '{{route("delete.certificate")}}/' + certificate_id);
        })
        function delete_certificate(){
            var submitButton = $("#confirm_deletion");
            submitButton.prop( 'disabled', true );
            var buttonText = submitButton.text();
            submitButton.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span>' );
            $.ajax({
                url:'{{route("delete.certificate")}}/' + $("#certificate_id").val(),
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
                            $('#certificates').DataTable().ajax.reload(null, false);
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
                error: function(XMLHttpRequest, textStatus, errorThrown) {
                    toastr.error("Failed to complete the process.");
                    $( '#confirm_deletion' ).prop( 'disabled', false );
                    $( '#confirm_deletion' ).html(buttonText);
                } 
            });
        }
        @endif
            
        $(document).ready(function () {

            //{{--############################# <tables_options> #############################--}}
                var table = $('#certificates').DataTable({
                    orderCellsTop: true,
                    "processing": true,
                    "lengthMenu": [[10,20,50,100,-1], ["10", "20", "50", "100", "All"]],
                    fixedHeader: true,
                    "searching": true,
                    "order": [[ 1, "asc" ]],
                    autoWidth: false,
                    ajax:{
                        url:"{{route('view.certificates.ajax')}}",
                        dataSrc: "",
                        type:"POST",
                        data:{
                            "_token": "{{csrf_token()}}"
                        }
                    },
                    "createdRow": function( row, data, dataIndex ) {
                        $(row).attr( 'id', "certificate_" + data['id'] );
                        $(row).attr( 'data-course', data['course_id'] );
                    },
                    "columns":[{
                            data: 'id',
                            render: function ( data, type, row ) {
                                var buttons = ''
                                            @if ($hasAbility["edit_certificates"])
                                                +'<a data-certificateid="'+data+'" data-process="edit" data-toggle="modal" data-target="#certificateModal" href="javascript:void(0)" title="Edit The Certificate">'+
                                                    '<span class="fa-stack" style="vertical-align: top;">'+
                                                        '<i class="fas fa-circle fa-stack-2x"></i>'+
                                                        '<i  class="fas fa-edit fa-stack-1x"></i>'+
                                                    '</span>'+
                                                '</a>'
                                            @endif
                                            @if ($hasAbility["delete_certificates"])
                                                +'<a href="javascript:void(0)" data-toggle="modal" data-target="#deleteModal" data-certificateid="'+data+'" title="Delete The Certificate">'+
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
                        },
                        {
                            data: 'price',
                            title: 'Price'
                        },

                        {
                            data: 'creator.fullname',
                            title: 'Created By'
                        },
                        {
                            data: 'updated_user.fullname',
                            title: 'Updated By'
                        },
                    ],
                    "columnDefs": [
                        {
                            "targets": [0],
                            "searchable": false,
                            "sortable":false,
                        }
                    ]
                });
                $('#certificates thead tr:eq(1) th').each(function(i) {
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
            //{{--############################# </tables_options> #############################--}}

            //{{--############################# <add_or_edit_certificate> #############################--}}
                // modal of adding and editing a certificate
                $(document).on('show.bs.modal','#certificateModal', function (event) {
                    var button = $(event.relatedTarget); // Button that triggered the modal
                    var certificate_id = button.data('certificateid'); // Extract info from data-* attributes
                    var modal = $(this);
                    if(button.data('process') == "new"){
                        $("#certificate").find('input[name="_method"]').val("Post");
                        $("#certificate").attr('action', "{{route('store.certificate')}}");
                        $("#certificate_name").val("");
                        $("#certificate_course").empty();
                        $("#certificate_course").val(null).trigger("change");
                        $("#price").val("0");
                        $("#certificatesubmitBtn").html("Create");
                    }else if (button.data('process') == "edit"){
                        var row =   table.row( button.closest("tr") );
                        var row_data =   row.data();
                        var certificate_name           = row_data["name"];
                        var certificate_price          = row_data["price"];
                        $("#certificate").find('input[name="_method"]').val("Patch");
                        $("#certificate").attr('action', "{{route('update.certificate')}}/"+ row_data["id"]);
                        $("#certificate_name").val(certificate_name);
                        $("#certificate_course").empty();
                        $("#certificate_course").append('<option value="' + row_data["course"]["id"] + '">' + row_data["course"]["name"] + '</option>');
                        $("#certificate_course").val(row_data["course"]["id"]).trigger("change");
                        $("#price").val(certificate_price);
                        $("#certificatesubmitBtn").html("Update");
                    }
                });

                $("#certificate_course").select2({
                        theme: 'bootstrap4',
                        placeholder: "Select A Course",
                        allowClear: true,
                        dropdownParent: "#certificateModal",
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
                $("#certificate").submit(function(event){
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
                        success:function(Messages){
                            for (var key in Messages) {
                                if (key == "success"){//{{--if there is no error--}}
                                    toastr.success(Messages[key]);
                                    submitButton.prop( 'disabled', false );
                                    submitButton.html(buttonText);
                                    $('#certificates').DataTable().ajax.reload(null, false);
                                    $("#closeCertificateModal").click();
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
                        error: function(XMLHttpRequest, textStatus, errorThrown) {
                            toastr.error("Failed to complete the process.");
                            submitButton.prop( 'disabled', false );
                            submitButton.html(buttonText);
                        } 
                    })
                });
            //{{--############################# </add_or_edit_certificate> #############################--}}


            //{{--############################# <initialize_select2> #############################--}}
                $("#courses").select2({
                    theme: 'bootstrap4',
                        placeholder: "Select A Course",
                        allowClear: true,
                        ajax: {
                                url: function (params) {
                                    if(params.term == null){
                                        return "{{route('view.courses.ajax')}}" + "/undefined/all";
                                    }else{
                                        var term = params.term.trim();
                                        if(term == ""){
                                            return "{{route('view.courses.ajax')}}" + "/undefined/all";
                                        }else{
                                            return "{{route('view.courses.ajax')}}" + "/" + term + '/all';
                                        }
                                    }
                                    
                                },
                                type:"GET",
                                processResults:function(response){
                                    return {results: response}
                                },
                                delay:250
                        }
                });
            //{{--############################# </initialize_select2> #############################--}}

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
