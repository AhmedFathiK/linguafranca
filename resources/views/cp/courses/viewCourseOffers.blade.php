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
        .course_image{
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

@section('page-header')
<div class="breadcrumb-header justify-content-between">
    <div class="my-auto">
        <div class="d-flex">
            <h4 class="content-title mb-0 my-auto"><a href="{{route('view.courses')}}">Courses</a> </h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/ {{$course->name}} / Offers</span>
        </div>
    </div>
    <div class="d-flex my-xl-auto right-content">
        
        <div class="pr-1 mb-3 mb-xl-0">
            <button type="button" id="refresh_table" class="btn btn-warning  btn-icon mr-2"><i class="mdi mdi-refresh"></i></button>
        </div>
        <div class="mb-3 mb-xl-0">
                <button data-toggle="modal" data-target="#offerModal" data-process="new" class="btn btn-info"><i class="fas fa-plus"></i> Add an Offer</button>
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
                    <div class="card-body table-responsive">
                        <table id="offers" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th style="width: 35px;">More</th>
                                    <th style="width: 70px;">Actions</th>
                                    <th class="searchable">Name</th>
                                    <th class="searchable">Books</th>
                                    <th class="searchable">Exams</th>
                                    <th class="searchable">Price</th>
                                    <th class="searchable">Created By</th>
                                    <th class="searchable">Updated By</th>
                                </tr>
                                <tr>
                                    <th></th>
                                    <form autocomplete="off">
                                        <th><button id="reset_table_search" type="button" class="form-control padding-5"><small> Reset</small></button></th>
                                        <th class="searchable"><input class="form-control" placeholder="Search Name" type="text"></th>
                                        <th class="searchable"><input class="form-control" placeholder="Search Books" type="text"></th>
                                        <th class="searchable"><input class="form-control" placeholder="Search Exams" type="text"></th>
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
                                    <th></th>
                                    <th style="width: 70px;">Actions</th>
                                    <th class="searchable">Name</th>
                                    <th class="searchable">Books</th>
                                    <th class="searchable">Exams</th>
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
                            <span style="font-size: 25px;">Are you sure you want to delete "<span id="offer_name_delete_modal"></span>"?</span><br>
                            <small class="text-danger">This action is irreversable</small><br>
                            <div class="form-group">
                                <Label for="password">Confirm your password:</Label>
                                <input name="password" id="password" type="password" class="form-control" required/>
                            </div> 
                        </div>
                        <div class="modal-footer">
                            <button id="closeDeleteModal" type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                            @method('DELETE')
                            @csrf
                            <input type="hidden" id="offer_id" name="offer_id">
                            <button id="confirm_deletion" type="button" class="btn btn-danger" onclick="delete_offer()">Delete</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        <div class="modal fade" id="offerModal" tabindex="-1" role="dialog" aria-hidden="true">
            <form  id="offer" action="#" method="post">
                @method('POST')
                @csrf
                <input type="hidden" id="offer_under_editing" name="offer_under_editing" value="0">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="OfferModalLabel">Offer</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="container-fluid">
                                <div class="row">
                                    <div class="col-6 form-group">
                                        <Label for="offer_name">Name:</Label>
                                        <input name="offer_name" id="offer_name" type="text" class="form-control" required>
                                    </div>
                                    <div class="col-6 form-group">
                                        <Label for="exams">Exams:</Label>
                                        <select name="exams[]" id="exams"  class="form-control" multiple>
                                            
                                        </select>
                                    </div>

                                    <div class="col-6 form-group">
                                        <Label for="books">Books:</Label>
                                        <select name="books[]" id="books"  class="form-control" multiple>
                                            
                                        </select>
                                    </div>
                                    <div class="col-6 form-group">
                                        <Label for="price">Price:</Label>
                                        <input name="price" id="level_price" value="0" min="0" type="number" class="form-control" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button id="closeOfferModal" type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                            <button id="courseSubmitBtn" type="submit" class="btn btn-primary">Create</button>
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
                var table = $('#offers').DataTable({
                    orderCellsTop: true,
                    "processing": true,
                    "lengthMenu": [[10,20,50,100,-1], ["10", "20", "50", "100", "All"]],
                    fixedHeader: true,
                    "searching": true,
                    "order": [[ 1, "asc" ]],
                    autoWidth: false,
                    ajax:{
                        url:"{{route('get.course.offers.ajax', ['course'=>$course->id, 'excluded_offer'=> 0, 'search' => 'undefined'])}}",
                        dataSrc: "",
                        type:"post",
                        data:{
                            "_token": "{{csrf_token()}}"
                        }
                    },
                    responsive: {
                        details: {
                            type: 'column'
                        }
                    },
                    "createdRow": function( row, data, dataIndex ) {
                        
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
                                                +'<a data-offerid="'+data+'" data-process="edit" data-toggle="modal" data-target="#offerModal" href="javascript:void(0)" title="Edit The Offer">'+
                                                    '<span class="fa-stack" style="vertical-align: top;">'+
                                                        '<i class="fas fa-circle fa-stack-2x"></i>'+
                                                        '<i  class="fas fa-edit fa-stack-1x"></i>'+
                                                    '</span>'+
                                                '</a>'
                                                +'<a href="javascript:void(0)" data-toggle="modal" data-target="#deleteModal" data-offerid="'+data+'" title="Delete The Offer">'+
                                                    '<span class="fa-stack" style="vertical-align: top;">'+
                                                        '<i class="fas fa-circle fa-stack-2x"></i>'+
                                                        '<i class="fas fa-trash-alt fa-stack-1x"></i>'+
                                                    '</span>'+
                                                '</a>';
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
                            data: 'books',
                            title: 'Books',
                            render: function ( data, type, row ) {
                                if(data){
                                    var books = '<ul>';
                                    for (let i = 0; i < data.length; i++) {
                                        books += '<li>' + data[i]['name'] + '</li>'
                                    }
                                    books += "</ul>";
                                    return books;
                                }
                            },
                        },
                        {
                            data: 'exams',
                            title: 'Exams',
                            render: function ( data, type, row ) {
                                if(data){
                                    var exams = '<ul>';
                                    for (let i = 0; i < data.length; i++) {
                                        exams += '<li>' + data[i]['name'] + '</li>'
                                    }
                                    exams += "</ul>";
                                    return exams;
                                }
                            },
                        },
                        {
                            data: 'price',
                            title: 'Price',
                            render: function ( data, type, row ) {
                                return data + "LE";
                            },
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
                                className: 'dtr-control',
                                orderable: false,
                                targets: 0
                        },
                        {
                            "targets": [1],
                            "searchable": false,
                            "sortable":true,
                        },
                        
                    ],
                    buttons: ['excel', 'pdf', 'colvis' ],
                    "initComplete": function() {
                        $(".table-buttons").append(table.buttons().container());
                    },
                    drawCallback: function () {
                        $("#offers thead tr:eq(1) th").each(function( index ){
                            $(this).attr("style",$("#offers thead tr:eq(0)").find("th:eq("+index+")").attr("style"));
                        })
                    }
                });
                $('#offers thead tr:eq(1) th').each(function(i) {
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
                //hide search header row columns on resize
                table.on( 'responsive-resize', function ( e, datatable, columns ) {
                    var count = columns.reduce( function (a, b, index) {
                    $("#offers thead tr:eq(1) th:eq("+index+")").attr("style",$("#offers thead tr:eq(1)").prev().find("th:eq("+index+")").attr("style"));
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

            //{{--############################# <add_or_edit_offer> #############################--}}
                $("#exams").select2({
                    theme: 'bootstrap4',
                    placeholder: "Select Exams",
                    allowClear: true,
                    minimumInputLength: 2,
                    dropdownParent: "#offerModal",
                    ajax: {
                        url: function (params) {
                            if(params.term == null){
                                return '{{route("get.quizzes.ajax", ["course" => $course->id, "type" => "all"])}}/undefined';
                            }else{
                                var term = params.term.trim();
                                if(term == ""){
                                    return '{{route("get.quizzes.ajax", ["course" => $course->id, "type" => "all"])}}/undefined';
                                }else{
                                    return '{{route("get.quizzes.ajax", ["course" => $course->id, "type" => "all"])}}/' + term;
                                }
                            }
                        },
                        data: {
                            '_token': "{{csrf_token()}}"
                        },
                        type:"post",
                        processResults:function(response){
                            return {results: response}
                        },
                        delay:250
                    }
                });
                
                $("#books").select2({
                    theme: 'bootstrap4',
                    placeholder: "Select Exams",
                    allowClear: true,
                    dropdownParent: "#offerModal",
                    ajax: {
                        url: function (params) {
                            if(params.term == null){
                                return '{{route("view.books.ajax", ["course" => $course->id])}}';
                            }else{
                                var term = params.term.trim();
                                if(term == ""){
                                    return '{{route("view.books.ajax", ["course" => $course->id])}}';
                                }else{
                                    return '{{route("view.books.ajax", ["course" => $course->id])}}/' + term;
                                }
                            }
                        },
                        data: {
                            '_token': "{{csrf_token()}}"
                        },
                        type:"post",
                        processResults:function(response){
                            return {results: response}
                        },
                        delay:250
                    }
                });

                // modal of adding and editing a timeline
                $(document).on('show.bs.modal','#offerModal', function (event) {
                    var button = $(event.relatedTarget); // Button that triggered the modal
                    var modal = $(this);
                    
                    if(button.data('process') == "new"){
                        $("#offer").find('input[name="_method"]').val("Post");
                        $("#offer").attr('action', "{{route('store.course.offer', ['course'=> $course->id])}}");
                        $("#offer_under_editing").val("0");
                        $("#offer_name").val("");
                        $("#exams").val(null).trigger("change");
                        $("#books").val(null).trigger("change");
                        $("#courseSubmitBtn").html("Create");
                    }else if (button.data('process') == "edit"){
                        var row                 =   table.row( button.closest("tr") );
                        var row_data            =   row.data();
                        var offer_id          = row_data["id"]; 
                        var offer_name        = row_data["name"]; 
                        var books               = row_data["books"];
                        var exams               = row_data["exams"];
                        $("#offer").find('input[name="_method"]').val("Patch");
                        $("#offer").attr('action', "{{route('update.course.offer', ['course'=> $course->id])}}/"+ offer_id);
                        $("#offer_under_editing").val(offer_id);
                        $("#offer_name").val(offer_name);
                        
                        //books
                        $('#books').val("").empty();
                        for(key in books){
                            var book = books[key];
                            $("#books").append("<option value='" + book['id'] + "' selected>" + book['name'] + "</option>");
                        }
                        $("#books").trigger('change');

                        //exams
                        $('#exams').val("").empty();
                        for(key in exams){
                            var exam = exams[key];
                            $("#exams").append("<option value='" + exam['id'] + "' selected>" + exam['name'] + "</option>");
                        }
                        $("#exams").trigger('change');

                        $("#courseSubmitBtn").html("Update");
                    }
                });

                $("#offer").submit(function(event){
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
                                    $('#offers').DataTable().ajax.reload(null, false);
                                    $("#closeOfferModal").click();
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
                            toastr.error("Failed to create the offer.");
                            $( 'button[type=submit], input[type=submit]' ).prop( 'disabled', false );
                            $( 'button[type=submit], input[type=submit]' ).html("Submit" );
                        } 
                    })
                });
            //{{--############################# </add_or_edit_offer> #############################--}}

            //{{--############################# <delete_offer> #############################--}}
                $('#deleteModal').on('show.bs.modal', function (event) {
                    var button = $(event.relatedTarget); // Button that triggered the modal
                    var offer_id = button.data('offerid'); // Extract info from data-* attributes
                    var modal = $(this);
                    modal.find('.modal-footer #offer_id').val(offer_id);
                    modal.find('form').trigger("reset");
                    modal.find('form').attr('action', '{{route("delete.course.offer", ["course"=> $course->id])}}/' + offer_id);
                    var row                 =   table.row( button.closest("tr") );
                    var row_data            =   row.data();
                    $("#offer_name_delete_modal").html(row_data["name"])
                })
            //{{--############################# </delete_offer> #############################--}}

        });
        function delete_offer(){
            var submitButton = $("#confirm_deletion");
            submitButton.prop( 'disabled', true );
            var buttonText = submitButton.text();
            submitButton.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span>' );
            $.ajax({
                url:'{{route("delete.course.offer", ["course"=> $course->id])}}/' + $("#offer_id").val(),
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
                            $('#offers').DataTable().ajax.reload(null, false);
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
