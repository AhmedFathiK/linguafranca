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
        .book_image{
            height:75px;
            width: 75px;
        }
        #image-preview{
            display: block;
            width: 100px;
            height: 100px;
        }
    </style>
@endsection
@section('content')
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Books</h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                        <li class="breadcrumb-item active">Books</li>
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
                            <h3 class="card-title">Books Listing</h3>
                            <div style="float:right;">
                                @if ($hasAbility['add_books'])
                                    <button data-toggle="modal" data-target="#bookModal" data-process="new" class="btn rounded-button btn-info"><i class="fas fa-plus"></i> Create a new book</button>
                                @endif
                            </div>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body table-responsive">
                            <table id="books" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>Actions</th>
                                        <th class="searchable">Name</th>
                                        <th class="searchable">Description</th>
                                        <th class="searchable">Course</th>
                                        <th class="searchable">Copies</th>
                                        <th class="searchable">Price</th>
                                        <th class="searchable">Created By</th>
                                        <th class="searchable">Updated By</th>
                                    </tr>
                                    <tr>
                                        <form autocomplete="off">
                                            <th><button id="reset_table_search" type="button" class="form-control padding-5"><small> Reset</small></button></th>
                                            <th class="searchable"><input class="form-control" placeholder="Search Name" type="text"></th>
                                            <th class="searchable"><input class="form-control" placeholder="Search Description" type="text"></th>
                                            <th class="searchable"><input class="form-control" placeholder="Search Course" type="text"></th>
                                            <th class="searchable"><input class="form-control" placeholder="Search Copies" type="text"></th>
                                            <th class="searchable"><input class="form-control" placeholder="Search Price" type="text"></th>
                                            <th class="searchable"><input class="form-control" placeholder="Search Created By" type="text"></th>
                                            <th class="searchable"><input class="form-control"  type="text" placeholder="Search Updated By"></th>
                                        </form>
                                    </tr>
                                    
                                </thead>
                                <tbody>

                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th>Actions</th>
                                        <th class="searchable">Name</th>
                                        <th class="searchable">Description</th>
                                        <th class="searchable">Course</th>
                                        <th class="searchable">Copies</th>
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
            @if ($hasAbility['delete_books'])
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
                                    <span style="font-size: 25px;">Are you sure you want to delete the book?</span><br>
                                    <small class="text-danger">All related levels, lessons, transactions, attendance, receipts and enrollments will be permenantly deleted</small><br>
                                    <div class="form-group">
                                        <Label for="password">Confirm your password:</Label>
                                        <input name="password" id="password" type="password" class="form-control"/>
                                    </div> 
                                </div>
                                <div class="modal-footer">
                                    <button id="closeDeleteModal" type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                    @method('DELETE')
                                    @csrf
                                    <input type="hidden" id="book_id" name="book_id">
                                    <button id="confirm_deletion" type="button" class="btn btn-danger" onclick="delete_book()">Delete</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            @endif
            @if($hasAbility["add_books"])
                <div class="modal fade" id="bookModal" tabindex="-1" role="dialog" aria-hidden="true">
                    <form  id="book" action="{{route('store.book')}}" method="post">
                        @method('POST')
                        @csrf
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="BookModalLabel">Book</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div class="container-fluid">
                                        <div class="row">
                                            <div class="col-6 form-group">
                                                <Label for="book_name">Name:</Label>
                                                <input name="book_name" id="book_name" type="text" class="form-control" required>
                                            </div>
                                            <div class="col-6 form-group">
                                                <Label for="courses">Course:</Label>
                                                <select id="courses" name="course" class="form-control" required>
                                                    <option label="Select A Course"></option>
                                                    
                                                </select>
                                            </div>
                                            <div class="col-6 form-group">
                                                <Label for="price">Book's Price:</Label>
                                                <input name="price" id="price" value="0" min="0" type="number" class="form-control" required>
                                            </div>
                                            <div class="col-6 form-group">
                                                <Label for="copies">Available Copies:</Label>
                                                <input name="copies" id="copies" value="0" min="0" type="number" class="form-control" required>
                                            </div>
                                            <div class="col-12 form-group">
                                                <label for="">Description:</label>
                                                <textarea name="description" id="book_description" class="form-control" maxlength="200" rows="3" placeholder="Enter a description that helps to understand what the content of this book is about."></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button id="closeBookModal" type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                    <button id="booksubmitBtn" type="submit" class="btn btn-primary" onclick="">Create</button>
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
@section('js')
    <script>
        @if ($hasAbility['delete_books'])
        $('#deleteModal').on('show.bs.modal', function (event) {
            var button = $(event.relatedTarget); // Button that triggered the modal
            var book_id = button.data('bookid'); // Extract info from data-* attributes
            var modal = $(this);
            modal.find('.modal-footer #book_id').val(book_id);
            modal.find('form').attr('action', '{{route("delete.book")}}/' + book_id);
        })
        function delete_book(){
            var submitButton = $("#confirm_deletion");
            submitButton.prop( 'disabled', true );
            var buttonText = submitButton.text();
            submitButton.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span>' );
            $.ajax({
                url:'{{route("delete.book")}}/' + $("#book_id").val(),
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
                            $('#books').DataTable().ajax.reload(null, false);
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
                var table = $('#books').DataTable({
                    orderCellsTop: true,
                    "processing": true,
                    "lengthMenu": [[10,20,50,100,-1], ["10", "20", "50", "100", "All"]],
                    fixedHeader: true,
                    "searching": true,
                    "order": [[ 1, "asc" ]],
                    autoWidth: false,
                    ajax:{
                        url:"{{route('view.books.ajax')}}",
                        dataSrc: "",
                        type:"POST",
                        data:{
                            "_token": "{{csrf_token()}}"
                        }
                    },
                    "createdRow": function( row, data, dataIndex ) {
                        $(row).attr( 'id', "book_" + data['id'] );
                        $(row).attr( 'data-course', data['course_id'] );
                    },
                    "columns":[{
                            data: 'id',
                            render: function ( data, type, row ) {
                                var buttons = ''
                                            @if ($hasAbility["edit_books"])
                                                +'<a data-bookid="'+data+'" data-process="edit" data-toggle="modal" data-target="#bookModal" href="javascript:void(0)" title="Edit The Book">'+
                                                    '<span class="fa-stack" style="vertical-align: top;">'+
                                                        '<i class="fas fa-circle fa-stack-2x"></i>'+
                                                        '<i  class="fas fa-edit fa-stack-1x"></i>'+
                                                    '</span>'+
                                                '</a>'
                                            @endif
                                            @if ($hasAbility["delete_books"])
                                                +'<a href="javascript:void(0)" data-toggle="modal" data-target="#deleteModal" data-bookid="'+data+'" title="Delete The Book">'+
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
                            data: 'description',
                            title: 'Description'
                        },
                        {
                            data: 'course.name',
                            title: 'Course'
                        },
                        {
                            data: 'copies_number',
                            title: 'Available Copies'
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
                $('#books thead tr:eq(1) th').each(function(i) {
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

            //{{--############################# <add_or_edit_book> #############################--}}
                // modal of adding and editing a book
                $(document).on('show.bs.modal','#bookModal', function (event) {
                    var button = $(event.relatedTarget); // Button that triggered the modal
                    var book_id = button.data('bookid'); // Extract info from data-* attributes
                    var modal = $(this);
                    var row = $("#book_" + book_id);
                    if(button.data('process') == "new"){
                        $("#book").find('input[name="_method"]').val("Post");
                        $("#book").attr('action', "{{route('store.book')}}");
                        $("#book_name").val("");
                        $("#book_description").val("");
                        $("#price").val("0");
                        $("#booksubmitBtn").html("Create");
                    }else if (button.data('process') == "edit"){
                        var book_id             = button.data('bookid'); // Extract info from data-* attributes
                        var book_name           = $("#book_"+ book_id + " td:eq(1)").html();
                        var book_description    = $("#book_"+ book_id + " td:eq(2)").html();
                        var book_course_id      = row.data('course');
                        var book_course_name    = $("#book_"+ book_id + " td:eq(3)").html();
                        var book_copies         = $("#book_"+ book_id + " td:eq(4)").html();
                        var book_price          = $("#book_"+ book_id + " td:eq(5)").html();
                        $("#book").find('input[name="_method"]').val("Patch");
                        $("#book").attr('action', "{{route('update.book')}}/"+ book_id);
                        $("#book_name").val(book_name);
                        $("#book_description").val(book_description);
                        $("#copies").val(book_copies);
                        $("#price").val(book_price);
                        $("#courses").empty().trigger('change');
                        $("#courses").append('<option value="'+ book_course_id + '">'+ book_course_name +'</option>').val(book_course_id).trigger('change');
                        $("#booksubmitBtn").html("Update");
                    }
                });

                $("#book").submit(function(event){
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
                                    $('#books').DataTable().ajax.reload(null, false);
                                    $("#closeBookModal").click();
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
                            $( 'button[type=submit], input[type=submit]' ).prop( 'disabled', false );
                            $( 'button[type=submit], input[type=submit]' ).html(buttonText);
                        } 
                    })
                });
            //{{--############################# </add_or_edit_book> #############################--}}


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
