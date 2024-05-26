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
            <h4 class="content-title mb-0 my-auto"><a href="{{route('view.courses')}}">Courses</a> </h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/ {{$course->name}} / Packages</span>
        </div>
    </div>
    <div class="d-flex my-xl-auto right-content">
        
        <div class="pr-1 mb-3 mb-xl-0">
            <button type="button" id="refresh_table" class="btn btn-warning  btn-icon mr-2"><i class="mdi mdi-refresh"></i></button>
        </div>
        <div class="mb-3 mb-xl-0">
                <button data-toggle="modal" data-target="#packageModal" data-process="new" class="btn btn-info"><i class="fas fa-plus"></i> Add a Package</button>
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
                        <table id="packages" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th style="width: 35px;">More</th>
                                    <th style="width: 70px;">Actions</th>
                                    <th class="searchable">Name</th>
                                    <th class="searchable">Books</th>
                                    <th class="searchable">Exams</th>
                                    <th class="searchable">Starting Level</th>
                                    <th class="searchable">Ending Level</th>
                                    <th class="searchable">Level Price</th>
                                    <th class="searchable">Preceeding Package</th>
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
                                        <th class="searchable"><input class="form-control" placeholder="Search Starting Level" type="text"></th>
                                        <th class="searchable"><input class="form-control" placeholder="Search Ending Level" type="text"></th>
                                        <th class="searchable"><input class="form-control" placeholder="Search Level Price" type="text"></th>
                                        <th class="searchable"><input class="form-control" placeholder="Search Preceeding Package" type="text"></th>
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
                                    <th class="searchable">Starting Level</th>
                                    <th class="searchable">Ending Level</th>
                                    <th class="searchable">Level Price</th>
                                    <th class="searchable">Preceeding Package</th>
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
                            <span style="font-size: 25px;">Are you sure you want to delete "<span id="package_name_delete_modal"></span>"?</span><br>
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
                            <input type="hidden" id="package_id" name="package_id">
                            <button id="confirm_deletion" type="button" class="btn btn-danger" onclick="delete_package()">Delete</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        <div class="modal fade" id="packageModal" tabindex="-1" role="dialog" aria-hidden="true">
            <form  id="package" action="#" method="post">
                @method('POST')
                @csrf
                <input type="hidden" id="package_under_editing" name="package_under_editing" value="0">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="PackageModalLabel">Package</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="container-fluid">
                                <div class="row">
                                    <div class="col-6 form-group">
                                        <Label for="package_name">Name:</Label>
                                        <input name="package_name" id="package_name" type="text" class="form-control" required>
                                    </div>

                                    <div class="col-6 form-group">
                                        <Label for="level_price">Level Price:</Label>
                                        <input name="level_price" id="level_price" value="0" min="0" type="number" class="form-control" required>
                                    </div>

                                    <div class="col-6 form-group">
                                        <Label for="price">Package Price:</Label>
                                        <input name="price" id="price" value="0" min="0" type="number" class="form-control" required>
                                    </div>

                                    <div class="col-6 form-group">
                                        <Label for="starting_level">Starting Level:</Label>
                                        <select name="starting_level" id="starting_level"  class="form-control" required>
                                            
                                        </select>
                                    </div>
                                    
                                    <div class="col-6 form-group">
                                        <Label for="ending_level">Ending Level:</Label>
                                        <select name="ending_level" id="ending_level"  class="form-control" required>
                                            
                                        </select>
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
                                        <Label for="pre_package">Preceeding Package:</Label>
                                        <select name="pre_package" id="pre_package"  class="form-control">
                                            
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button id="closePackageModal" type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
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
                var table = $('#packages').DataTable({
                    orderCellsTop: true,
                    "processing": true,
                    "lengthMenu": [[10,20,50,100,-1], ["10", "20", "50", "100", "All"]],
                    fixedHeader: true,
                    "searching": true,
                    "order": [[ 1, "asc" ]],
                    autoWidth: false,
                    ajax:{
                        url:"{{route('get.course.packages.ajax', ['course'=>$course->id, 'excluded_package'=> 0, 'search' => 'undefined'])}}",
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
                                                +'<a data-packageid="'+data+'" data-process="edit" data-toggle="modal" data-target="#packageModal" href="javascript:void(0)" title="Edit The Package">'+
                                                    '<span class="fa-stack" style="vertical-align: top;">'+
                                                        '<i class="fas fa-circle fa-stack-2x"></i>'+
                                                        '<i  class="fas fa-edit fa-stack-1x"></i>'+
                                                    '</span>'+
                                                '</a>'
                                                +'<a href="javascript:void(0)" data-toggle="modal" data-target="#deleteModal" data-packageid="'+data+'" title="Delete The Package">'+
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
                            data: 'starting_level',
                            title: 'Starting Level',
                            render: function ( data, type, row ) {
                                return data["name"];
                            },
                        },
                        {
                            data: 'ending_level',
                            title: 'Endilng Level',
                            render: function ( data, type, row ) {
                                return data["name"];
                            },
                        },
                        {
                            data: 'level_price',
                            title: 'Level Price',
                            render: function ( data, type, row ) {
                                return data + "LE";
                            },
                        },
                        {
                            data: 'preceeding_package',
                            title: 'Preceeding Package',
                            render: function ( data, type, row ) {
                                if(data){
                                    return data["name"];
                                }
                                
                            },
                            defaultContent: ""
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
                        $("#packages thead tr:eq(1) th").each(function( index ){
                            $(this).attr("style",$("#packages thead tr:eq(0)").find("th:eq("+index+")").attr("style"));
                        })
                    }
                });
                $('#packages thead tr:eq(1) th').each(function(i) {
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
                    $("#packages thead tr:eq(1) th:eq("+index+")").attr("style",$("#packages thead tr:eq(1)").prev().find("th:eq("+index+")").attr("style"));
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

            //{{--############################# <add_or_edit_package> #############################--}}
                $("#starting_level, #ending_level").select2({
                    theme: 'bootstrap4',
                    placeholder: "Select Level",
                    allowClear: true,
                    dropdownParent: "#packageModal",
                    ajax: {
                        url: function (params) {
                            if(params.term == null){
                                return '{{route("get.course.levels.ajax", ["course" => $course->id])}}/undefined';
                            }else{
                                var term = params.term.trim();
                                if(term == ""){
                                    return '{{route("get.course.levels.ajax", ["course" => $course->id])}}/undefined';
                                }else{
                                    return '{{route("get.course.levels.ajax", ["course" => $course->id])}}/' + term;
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

                $("#exams").select2({
                    theme: 'bootstrap4',
                    placeholder: "Select Exams",
                    allowClear: true,
                    minimumInputLength: 2,
                    dropdownParent: "#packageModal",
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
                    minimumInputLength: 2,
                    dropdownParent: "#packageModal",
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

                $("#pre_package").select2({
                    theme: 'bootstrap4',
                    placeholder: "Select Package",
                    allowClear: true,
                    minimumInputLength: 2,
                    dropdownParent: "#packageModal",
                    ajax: {
                        url: function (params) {
                            if(params.term == null){
                                return "{{route('get.course.packages.ajax', ['course'=>$course->id])}}/" + $("#package_under_editing").val() + "/undefined";
                            }else{
                                var term = params.term.trim();
                                if(term == ""){
                                    return "{{route('get.course.packages.ajax', ['course'=>$course->id])}}/" + $("#package_under_editing").val() + "undefined";
                                }else{
                                    return "{{route('get.course.packages.ajax', ['course'=>$course->id])}}/" +  $("#package_under_editing").val() + "/"+ term;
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
                $(document).on('show.bs.modal','#packageModal', function (event) {
                    var button = $(event.relatedTarget); // Button that triggered the modal
                    var modal = $(this);
                    
                    if(button.data('process') == "new"){
                        $("#package").find('input[name="_method"]').val("Post");
                        $("#package").attr('action', "{{route('store.course.package', ['course'=> $course->id])}}");
                        $("#package_under_editing").val("0");
                        $("#package_name").val("");
                        $("#level_price").val("0");
                        $("#starting_level").val(null).trigger("change");
                        $("#ending_level").val(null).trigger("change");
                        $("#exams").val(null).trigger("change");
                        $("#books").val(null).trigger("change");
                        $("#pre_package").val(null).trigger("change");
                        $("#courseSubmitBtn").html("Create");
                    }else if (button.data('process') == "edit"){
                        var row                 =   table.row( button.closest("tr") );
                        var row_data            =   row.data();
                        var package_id          = row_data["id"]; 
                        var package_name        = row_data["name"]; 
                        var books               = row_data["books"];
                        var exams               = row_data["exams"];
                        var starting_level      = row_data["starting_level"];
                        var ending_level        = row_data["ending_level"];
                        var level_price         = row_data["level_price"];
                        var pre_package         = row_data["preceeding_package"];
                        $("#package").find('input[name="_method"]').val("Patch");
                        $("#package").attr('action', "{{route('update.course.package', ['course'=> $course->id])}}/"+ package_id);
                        $("#package_under_editing").val(package_id);
                        $("#package_name").val(package_name);
                        $("#level_price").val(level_price);

                        //starting level
                        $('#starting_level').val("").empty();
                        $("#starting_level").append("<option value='" + starting_level['id'] + "' selected>" + starting_level['name'] + "</option>");
                        $("#starting_level").trigger('change');
                        
                        //ending level
                        $('#ending_level').val("").empty();
                        $("#ending_level").append("<option value='" + ending_level['id'] + "' selected>" + ending_level['name'] + "</option>");
                        $("#ending_level").trigger('change');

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

                        //preceeding package
                        $('#pre_package').val("").empty();
                        if(pre_package){
                            $("#pre_package").append("<option value='" + pre_package['id'] + "' selected>" + pre_package['name'] + "</option>");
                            $("#pre_package").trigger('change');
                        }
                        

                        $("#courseSubmitBtn").html("Update");
                    }
                });

                $("#package").submit(function(event){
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
                                    $('#packages').DataTable().ajax.reload(null, false);
                                    $("#closePackageModal").click();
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
                            toastr.error("Failed to create the package.");
                            submitButton.prop( 'disabled', false );
                            submitButton.html(buttonText);
                        } 
                    })
                });
            //{{--############################# </add_or_edit_package> #############################--}}

            //{{--############################# <delete_package> #############################--}}
                $('#deleteModal').on('show.bs.modal', function (event) {
                    var button = $(event.relatedTarget); // Button that triggered the modal
                    var package_id = button.data('packageid'); // Extract info from data-* attributes
                    var modal = $(this);
                    modal.find('.modal-footer #package_id').val(package_id);
                    modal.find('form').trigger("reset");
                    modal.find('form').attr('action', '{{route("delete.course.package", ["course"=> $course->id])}}/' + package_id);
                    var row                 =   table.row( button.closest("tr") );
                    var row_data            =   row.data();
                    $("#package_name_delete_modal").html(row_data["name"])
                })
            //{{--############################# </delete_package> #############################--}}

        });
        function delete_package(){
            var submitButton = $("#confirm_deletion");
            submitButton.prop( 'disabled', true );
            var buttonText = submitButton.text();
            submitButton.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span>' );
            $.ajax({
                url:'{{route("delete.course.package", ["course"=> $course->id])}}/' + $("#package_id").val(),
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
                            $('#packages').DataTable().ajax.reload(null, false);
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
