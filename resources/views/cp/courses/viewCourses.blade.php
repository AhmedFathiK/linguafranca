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
            <h4 class="content-title mb-0 my-auto">Courses</h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/ Listing</span>
        </div>
    </div>
    <div class="d-flex my-xl-auto right-content">
        
        <div class="pr-1 mb-3 mb-xl-0">
            <button type="button" id="refresh_table" class="btn btn-warning  btn-icon mr-2"><i class="mdi mdi-refresh"></i></button>
        </div>
        @if ($hasAbility['add_courses'])
            <div class="mb-3 mb-xl-0">
                <button data-toggle="modal" data-target="#courseModal" data-process="new" class="btn btn-info"><i class="fas fa-plus"></i> Create a new Course</button>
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
                        <table id="courses" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th style="width: 35px;">More</th>
                                    <th style="width: 70px;">Actions</th>
                                    <th class="searchable">Name</th>
                                    <th class="searchable">Description</th>
                                    <th class="searchable">State</th>
                                    <th class="searchable">Levels</th>
                                    <th class="searchable"><abbr title="Max Absence Times">MaxAbTimes</abbr></th>
                                    <th class="searchable"><abbr title="Max Absence In A Row">MAbIR</abbr></th>
                                    <th class="searchable"><abbr title="Max Apologies Times">MaxApTimes</abbr></th>
                                    <th class="searchable"><abbr title="Max Apologies In A Row">MApIR</abbr></th>
                                    <th class="searchable">Level Time</th>
                                    <th class="searchable">Price</th>
                                    <th class="searchable">Students</th>
                                    <th class="searchable">Created By</th>
                                    <th class="searchable">Updated By</th>
                                </tr>
                                <tr>
                                    <th></th>
                                    <form autocomplete="off">
                                        <th><button id="reset_table_search" type="button" class="form-control padding-5"><small> Reset</small></button></th>
                                        <th class="searchable"><input class="form-control" placeholder="Search Name" type="text"></th>
                                        <th class="searchable"><input class="form-control" placeholder="Search Description" type="text"></th>
                                        <th class="searchable"><input class="form-control" placeholder="Search State" type="text"></th>
                                        <th class="searchable"><input class="form-control" placeholder="Search Levels" type="text"></th>
                                        <th class="searchable"><input class="form-control" placeholder="Search Max Absence Times" type="text"></th>
                                        <th class="searchable"><input class="form-control" placeholder="Search Max Absence In A Row" type="text"></th>
                                        <th class="searchable"><input class="form-control" placeholder="Search Max Apologies Times" type="text"></th>
                                        <th class="searchable"><input class="form-control" placeholder="Search Max Apologies In A Row" type="text"></th>
                                        <th class="searchable"><input class="form-control" placeholder="Search Level Time" type="text"></th>
                                        <th class="searchable"><input class="form-control" placeholder="Search Price" type="text"></th>
                                        <th class="searchable"><input class="form-control" placeholder="Search Students" type="text"></th>
                                        <th class="searchable"><input class="form-control" placeholder="Search Created By" type="text"></th>
                                        <th class="searchable">
                                            <input class="form-control"  type="text" placeholder="Search Created By">
                                        </th>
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
                                    <th class="searchable">Description</th>
                                    <th class="searchable">State</th>
                                    <th class="searchable">Levels</th>
                                    <th class="searchable"><abbr title="Max Absence Times">MaxAbTimes</abbr></th>
                                    <th class="searchable"><abbr title="Max Absence In A Row">MAbIR</abbr></th>
                                    <th class="searchable"><abbr title="Max Apologies Times">MaxApTimes</abbr></th>
                                    <th class="searchable"><abbr title="Max Apologies In A Row">MApIR</abbr></th>
                                    <th class="searchable">Level Time</th>
                                    <th class="searchable">Price</th>
                                    <th class="searchable">Students</th>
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
        @if ($hasAbility['delete_courses'])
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
                                <span style="font-size: 25px;">Are you sure you want to delete the course?</span><br>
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
                                <input type="hidden" id="course_id" name="course_id">
                                <button id="confirm_deletion" type="button" class="btn btn-danger" onclick="delete_course()">Delete</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        @endif
        @if($hasAbility["add_courses"] or $hasAbility["add_courses"])
            <div class="modal fade" id="courseModal" tabindex="-1" role="dialog" aria-hidden="true">
                <form  id="course" action="{{route('store.course')}}" method="post">
                    @method('POST')
                    @csrf
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="CourseModalLabel">Course</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="container-fluid">
                                    <div class="row">
                                        <div class="col-6 form-group">
                                            <Label for="course_name">Name:</Label>
                                            <input name="course_name" id="course_name" type="text" class="form-control" required>
                                        </div> 
                                        <div class="col-6 form-group">
                                            <label>Image:<span style="font-size: smaller">it's preferred to be round-shaped.</span></label>
                                            <input name="image" class="form-control-file" type="file" onchange="readURL(this);" accept="image/png, image/jpeg">
                                        </div>
                                        <div class="col-6 form-group text-center">
                                            <img id="image-preview" src="https://dummyimage.com/600x400/cccccc/000000&text=Preview" alt="Course image preview">
                                        </div>
                                        <div class="col-12 form-group">
                                            <label for="">Description:</label>
                                            <textarea name="description" id="course_description" class="form-control" rows="3" placeholder="Enter a description that helps students understand what the content of this course is about."></textarea>
                                        </div>
                                        <div class="col-6 form-group">
                                            <Label for="max_absence_times">Max Absence Times:</Label>
                                            <input name="max_absence_times" id="max_absence_times" value="0" min="0" type="number" class="form-control" required>
                                        </div>
                                        <div class="col-6 form-group">
                                            <Label for="max_absence_in_a_row">Max Absence In A Row:</Label>
                                            <input name="max_absence_in_a_row" id="max_absence_in_a_row" value="0" min="0" type="number" class="form-control" required>
                                        </div>
                                        <div class="col-6 form-group">
                                            <Label for="max_apology_times">Max Apology Times:</Label>
                                            <input name="max_apology_times" id="max_apology_times" value="0" min="0" type="number" class="form-control" required>
                                        </div>
                                        <div class="col-6 form-group">
                                            <Label for="max_apology_in_a_row">Max Apology In A Row:</Label>
                                            <input name="max_apology_in_a_row" id="max_apology_in_a_row" value="0" min="0" type="number" class="form-control" required>
                                        </div>
                                        <div class="col-6 form-group">
                                            <Label for="level_time">Level Hours:</Label>
                                            <input name="level_time" id="level_time" value="1" min="1" type="number" class="form-control" required>
                                        </div>
                                        <div class="col-6 form-group">
                                            <Label for="level_price">Level Price:</Label>
                                            <input name="level_price" id="level_price" value="0" min="0" type="number" class="form-control" required>
                                        </div>
                                        <div class="col-6 form-group" id="dictionary_select">
                                            <Label for="state">Dictionary:</Label>
                                            <select name="dictionary" id="dictionary"  class="form-control selectpicker" required>
                                                <option label="Select Dictionary"></option>
                                                @foreach ($dictionaries as $dictionary)
                                                    <option value="{{$dictionary->id}}">{{$dictionary->name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-6 form-group" id="state_select">
                                            <Label for="state">State:</Label>
                                            <select name="state" id="state"  class="form-control selectpicker" required>
                                                <option value="In Progress" selected>In Progress</option>
                                                <option value="Completed">Completed</option>
                                            </select>
                                        </div>
                                        
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button id="closeCourseModal" type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                <button id="courseSubmitBtn" type="submit" class="btn btn-primary">Create</button>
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
        @if ($hasAbility['delete_courses'])
        $('#deleteModal').on('show.bs.modal', function (event) {
            var button = $(event.relatedTarget); // Button that triggered the modal
            var course_id = button.data('courseid'); // Extract info from data-* attributes
            var modal = $(this);
            modal.find('.modal-footer #course_id').val(course_id);
            modal.find('form').attr('action', '{{route("delete.course")}}/' + course_id);
        })
        function delete_course(){
            var submitButton = $("#confirm_deletion");
            submitButton.prop( 'disabled', true );
            var buttonText = submitButton.text();
            submitButton.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span>' );
            $.ajax({
                url:'{{route("delete.course")}}/' + $("#course_id").val(),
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
                            $('#courses').DataTable().ajax.reload(null, false);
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
        @endif
        //{{--############################# <show_course_uploaded_image> #############################--}}
            function readURL(input) {
                if (input.files && input.files[0]) {
                    var reader = new FileReader();
                    reader.onload = function (e) {
                        $('#image-preview').attr('src', e.target.result);
                    };
                    reader.readAsDataURL(input.files[0]);
                }
            }
        //{{--############################# </show_course_uploaded_image> #############################--}}
            
        $(document).ready(function () {
            //{{--############################# <tables_options> #############################--}}
                var table = $('#courses').DataTable({
                    orderCellsTop: true,
                    "processing": true,
                    "lengthMenu": [[10,20,50,100,-1], ["10", "20", "50", "100", "All"]],
                    fixedHeader: true,
                    "searching": true,
                    "order": [[ 1, "asc" ]],
                    autoWidth: false,
                    ajax:{
                        url:"{{route('view.courses.ajax')}}",
                        dataSrc: "",
                        type:"GET"
                    },
                    responsive: {
                        details: {
                            type: 'column'
                        }
                    },
                    "createdRow": function( row, data, dataIndex ) {
                        $(row).attr( 'id', "course_" + data['id'] );
                        $(row).attr( 'data-image', data['image'] );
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
                                            @if ($hasAbility["manage_courses_packages"])
                                                +'<a href="' + row['packages_link'] + '" title="Course Packages">'+
                                                    '<span class="fa-stack" style="vertical-align: top;">'+
                                                        '<i class="fas fa-circle fa-stack-2x"></i>'+
                                                        '<i class="fas fa-layer-group fa-stack-1x"></i>'+
                                                    '</span>'+
                                                '</a>'
                                            @endif
                                            @if ($hasAbility["manage_courses_offers"])
                                                +'<a href="' + row['offers_link'] + '" title="Course Offers">'+
                                                    '<span class="fa-stack" style="vertical-align: top;">'+
                                                        '<i class="fas fa-circle fa-stack-2x"></i>'+
                                                        '<i class="fas fa-tags fa-stack-1x"></i>'+
                                                    '</span>'+
                                                '</a>'
                                            @endif
                                            @if ($hasAbility["view_courses_levels"])
                                                +'<a href="' + row['levels_link'] + '" title="Course Levels">'+
                                                    '<span class="fa-stack" style="vertical-align: top;">'+
                                                        '<i class="fas fa-circle fa-stack-2x"></i>'+
                                                        '<i class="fas fa-sort-amount-down-alt fa-stack-1x"></i>'+
                                                    '</span>'+
                                                '</a>'
                                            @endif
                                            @if ($hasAbility["edit_courses"])
                                                +'<a data-courseid="'+data+'" data-process="edit" data-toggle="modal" data-target="#courseModal" href="javascript:void(0)" title="Edit The Course">'+
                                                    '<span class="fa-stack" style="vertical-align: top;">'+
                                                        '<i class="fas fa-circle fa-stack-2x"></i>'+
                                                        '<i  class="fas fa-edit fa-stack-1x"></i>'+
                                                    '</span>'+
                                                '</a>'
                                            @endif
                                            @if ($hasAbility["delete_courses"])
                                                +'<a href="javascript:void(0)" data-toggle="modal" data-target="#deleteModal" data-courseid="'+data+'" title="Delete The Course">'+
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
                            data: 'state',
                            title: 'State'
                        },
                        {
                            data: 'levelsCount',
                            title: 'Levels'
                        },
                        {
                            data: 'max_absence_times',
                            title: '<abbr title="Max Absence Times">MaxAbTimes</abbr>'
                        },
                        {
                            data: 'max_absence_in_a_row',
                            title: '<abbr title="Max Absence In A Row">MAbIR</abbr>'
                        },
                        {
                            data: 'max_apology_times',
                            title: '<abbr title="Max Apologies Times">MaxApTimes</abbr>'
                        },
                        {
                            data: 'max_apology_in_a_row',
                            title: '<abbr title="Max Apologies In A Row">MApIR</abbr>'
                        },
                        {
                            data: 'level_time',
                            title: 'Level Hours'
                        },
                        {
                            data: 'level_price',
                            title: 'Level Price'
                        },
                        {
                            data: 'studentsCount',
                            title: 'Students'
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
                        {
                            "targets": [3,4,6,7,8,9,13,14],
                            "visible": false,
                        }
                    ],
                    buttons: ['excel', 'pdf', 'colvis' ],
                    "initComplete": function() {
                        $(".table-buttons").append(table.buttons().container());
                    },
                    drawCallback: function () {
                        $("#courses thead tr:eq(1) th").each(function( index ){
                            $(this).attr("style",$("#courses thead tr:eq(0)").find("th:eq("+index+")").attr("style"));
                        })
                    }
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
                //hide search header row columns on resize
                table.on( 'responsive-resize', function ( e, datatable, columns ) {
                    var count = columns.reduce( function (a, b, index) {
                    $("#courses thead tr:eq(1) th:eq("+index+")").attr("style",$("#courses thead tr:eq(1)").prev().find("th:eq("+index+")").attr("style"));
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

            //{{--############################# <add_or_edit_course> #############################--}}
                // modal of adding and editing a timeline
                $(document).on('show.bs.modal','#courseModal', function (event) {
                    var button = $(event.relatedTarget); // Button that triggered the modal
                    var modal = $(this);
                    if(button.data('process') == "new"){
                        @if($hasAbility["add_courses"])
                            $("#course").find('input[name="_method"]').val("Post");
                            $("#course").attr('action', "{{route('store.course')}}");
                            $("#course_name").val("");
                            $("#course_description").val("");
                            $("#price").val("0");
                            $("#image").val("");
                            $("#image-preview").attr('src', "https://dummyimage.com/600x400/cccccc/000000&text=Preview");
                            $("#level_time").val("1");
                            $("#state").val(null).trigger("change");
                            $("#dictionary").val(null).trigger("change");
                            $("#state_select").hide();
                            $("#state").prop('required',false);
                            $("#courseSubmitBtn").html("Create");
                        @endif
                    }else if (button.data('process') == "edit"){
                        @if($hasAbility["edit_courses"])
                            var row                 = table.row( button.closest("tr") );
                            var row_data            = row.data();
                            var course_id           = button.data('courseid'); // Extract info from data-* attributes
                            var course_name         = row_data["name"];
                            var course_description  = row_data["description"];
                            var course_state        = row_data["state"];
                            var course_level_hours  = row_data["level_time"];
                            var course_price        = row_data["price"];
                            var course_image        = row_data["image"];
                            $("#course").find('input[name="_method"]').val("Patch");
                            $("#course").attr('action', "{{route('store.course')}}/"+ course_id);
                            $("#course_name").val(course_name);
                            $("#course_description").val(course_description);
                            $("#price").val(course_price);
                            $("#image-preview").attr('src', course_image);
                            $("#level_time").val(course_level_hours);
                            $("#max_absence_times").val(row_data["max_absence_times"]);
                            $("#max_absence_in_a_row").val(row_data["max_absence_in_a_row"]);
                            $("#max_apology_times").val(row_data["max_apology_times"]);
                            $("#max_apology_in_a_row").val(row_data["max_apology_in_a_row"]);
                            $("#dictionary").val(row_data["dictionary_id"]).trigger("change");
                            $("#state").val(course_state).trigger("change");
                            $("#state_select").show();
                            $("#state").prop("required", true);
                            $("#courseSubmitBtn").html("Update");
                        @endif
                    }
                });

                $("#course").submit(function(event){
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
                                    $('#courses').DataTable().ajax.reload(null, false);
                                    $("#closeCourseModal").click();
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
                            toastr.error("Failed to create the course.");
                            $( 'button[type=submit], input[type=submit]' ).prop( 'disabled', false );
                            $( 'button[type=submit], input[type=submit]' ).html("Submit" );
                        } 
                    })
                });
            //{{--############################# </add_or_edit_course> #############################--}}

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
