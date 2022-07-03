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
    </style>
@endsection
@section('page-header')
<div class="breadcrumb-header justify-content-between">
    <div class="my-auto">
        <div class="d-flex">
            <h4 class="content-title mb-0 my-auto">Groups</h4><span class="text-muted mt-1 tx-13 mx-2 mb-0">/ Listing</span>
        </div>
    </div>
    <div class="d-flex my-xl-auto right-content">
        
        <div class="pr-1 mb-3 mb-xl-0">
            <button type="button" id="refresh_table" class="btn btn-warning  btn-icon mr-2"><i class="mdi mdi-refresh"></i></button>
        </div>
        @if ($hasAbility['add_groups'])
            <div class="mb-3 mb-xl-0">
                <button data-toggle="modal" data-target="#groupModal" data-process="new" class="btn btn-info"><i class="fas fa-plus"></i> Create a new Group</button>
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
                            <table id="groups" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th style="width: 35px;">More</th>
                                        <th class="actionsIcons">Actions</th>
                                        <th>Group ID</th>
                                        <th>Name</th>
                                        <th>Description</th>
                                        <th>Instructor</th>
                                        <th>Capacity</th>
                                        <th>Remaining</th>
                                        <th>Course</th>
                                        <th>Level</th>
                                        <th>Session</th>
                                        <th>State</th>
                                        <th>Created At</th>
                                        <th>Created By</th>
                                    </tr>
                                    <tr>
                                        <form>
                                            <th></th>
                                            <th><input id="reset_table_search" type="button" class="form-control" value="Reset"></th>
                                            <th class="searchable"><input class="form-control" placeholder="Search Group ID" type="text"></th>
                                            <th class="searchable"><input class="form-control" placeholder="Search Name" type="text"></th>
                                            <th class="searchable"><input class="form-control" placeholder="Search Description" type="text"></th>
                                            <th class="searchable"><input class="form-control" placeholder="Search Instructor" type="text"></th>
                                            <th class="searchable"><input class="form-control" placeholder="Search Capacity" type="text"></th>
                                            <th class="searchable"><input class="form-control" placeholder="Search Remaining" type="text"></th>
                                            <th class="searchable"><input class="form-control" placeholder="Search Course" type="text"></th>
                                            <th class="searchable"><input class="form-control" placeholder="Search Level" type="text"></th>
                                            <th class="searchable"><input class="form-control" placeholder="Search Session" type="text"></th>
                                            <th class="searchable">
                                                <select id="search_state" class="selectpicker">
                                                    <option></option>
                                                    <option value="Waiting">Waiting</option>
                                                    <option value="Active">Active</option>
                                                    <option value="Suspended">Suspended</option>
                                                </select>
                                            </th>
                                            <th class="searchable"><input class="form-control" placeholder="Search Created At" type="text"></th>
                                            <th class="searchable"><input class="form-control" placeholder="Search Created By" type="text"></th>
                                        </form>
                                    </tr>
                                </thead>
                                <tbody>
                                    
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th></th>
                                        <th>Actions</th>
                                        <th>Group ID</th>
                                        <th class="searchable">Name</th>
                                        <th class="searchable">Description</th>
                                        <th class="searchable">Instructor</th>
                                        <th class="searchable">Capacity</th>
                                        <th class="searchable">Remaining</th>
                                        <th class="searchable">Course</th>
                                        <th class="searchable">Level</th>
                                        <th class="searchable">Session</th>
                                        <th class="searchable">State</th>
                                        <th class="searchable">Created At</th>
                                        <th class="searchable">Created By</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                        <!-- /.card-body -->
                    </div>
                    <!-- /.card -->
                </div>
            </div>
            @if ($hasAbility['delete_groups'])
                <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="DeleteModalLabel">Delete</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                Are you sure you want to delete the group?
                            </div>
                            <div class="modal-footer">
                                <button id="closeDeleteModal" type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                <form method="POST" >
                                    @method('DELETE')
                                    @csrf
                                    <input type="hidden" id="group_id" name="group_id">
                                    <button id="confirm_deletion" type="button" class="btn btn-danger" onclick="delete_group()">Delete</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
            @if ($hasAbility['add_groups'] or $hasAbility['edit_groups'])
                <div class="modal fade" id="groupModal" tabindex="-1" role="dialog" aria-hidden="true">
                    <form  id="group" action="{{route('store.group')}}" method="post">
                        @method('POST')
                        @csrf
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="groupModalLabel">Create a new group</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div class="container-fluid">
                                        <div class="row">
                                            <div class="col-6 form-group">
                                                <Label for="group_name">Name</Label>
                                                <input type="text" name="group_name" id="group_name" required="required" class="form-control">
                                            </div>
                                            <div class="col-6 form-group">
                                                <Label for="group_description">Description</Label>
                                                <input type="text" name="group_description" id="group_description" class="form-control">
                                            </div>
                                            <div class="col-6 form-group">
                                                <Label for="group_capacity">Capacity</Label>
                                                <input type="number" name="group_capacity" id="group_capacity" min="1" required="required" class="form-control">
                                            </div>
                                            <div class="col-6 form-group">
                                                <Label for="group_instructor">Instructor</Label>
                                                <select name="group_instructor" id="group_instructor" required="required" class="form-control">
                                                    <option label="Select An Instructor"></option>
                                                    @foreach ($instructors as $instructor)
                                                        <option value="{{$instructor->id}}">{{$instructor->fullname}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-6 form-group">
                                                <Label for="group_course">Course</Label>
                                                <select name="group_course" id="group_course" required="required" class="form-control">
                                                    <option label="Select A Course"></option>
                                                </select>
                                            </div>
                                            <div class="col-6 form-group">
                                                <Label for="group_level">Level</Label>
                                                <select name="group_level" id="group_level" required="required" class="form-control">
                                                    <option label="Select A Level"></option>
                                                </select>
                                            </div>
                                            <div class="col-12 form-group">
                                                <Label for="group_state">State</Label>
                                                <select name="group_state" id="group_state" required="required" class="form-control">
                                                    <option label="Select A State"></option>
                                                    <option value="Waiting">Waiting</option>
                                                    <option value="Active">Active</option>
                                                    <option value="Suspended">Suspended</option>
                                                    <option value="On Hold">On Hold</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button id="closeCreateModal" type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                    <button id="group_submit" type="submit" class="btn btn-success" onclick="">Create</button>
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
        @if ($hasAbility['delete_groups'])
            // modal of deleting a group
            $(document).on('show.bs.modal','#deleteModal', function (event) {
                var button = $(event.relatedTarget); // Button that triggered the modal
                var group_id = button.data('groupid'); // Extract info from data-* attributes
                var modal = $(this);
                modal.find('.modal-footer #group_id').val(group_id);
                modal.find('form').attr('action', '/admincp/groups/' + group_id);
            })
            function delete_group(){
                $( 'button[type=submit], input[type=submit]' ).prop( 'disabled', true );
                $( 'button[type=submit], input[type=submit]' ).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span>' );
                $.ajax({
                    url:"/admincp/groups/" + $("#group_id").val(),
                    type: 'post',
                    data: {
                        '_token':'{{csrf_token()}}',
                        '_method': 'DELETE'
                        },
                    success: function(response){
                        var rowID = $("#group_id").val()
                        $("#closeDeleteModal").click();
                        $('#group_'+rowID).fadeOut('slow', function(){
                            var table = $('#groups').DataTable();
                            table.row('#group_'+rowID).remove().draw();
                        });
                        
                        
                    }
                });
            }
        @endif
        function fillInCourseLevels(course = null, selectedLevel = null) {
            $('#group_level').val(null).empty();
            alert(course);
            $("#group_level").select2({
                theme: 'bootstrap4',
                placeholder: "Select A Level",
                allowClear: true,
                dropdownParent: "#groupModal",
                ajax: {
                    url: function (params) {
                        if(params.term == null){
                            return '/admincp/courses/' + course + '/levels/ajax/undefined';
                        }else{
                            var term = params.term.trim();
                            if(term == ""){
                                return '/admincp/courses/' + course + '/levels/ajax/undefined';
                            }else{
                                return '/admincp/courses/' + course + '/levels/ajax/'+ term +'';
                            }
                        }
                    },
                    type:"post",
                    data: {
                        "_token": '{{csrf_token()}}'
                    },
                    processResults:function(response){
                        return {results: response}
                    },
                    delay:250
                }
            });

            $("#group_level").html("<option value='" + selectedLevel["id"] + "'selected>" + selectedLevel["name"] + "</option>").trigger('change');
        }
        $(document).ready(function(){
            

            
            //{{--############################# <initialize_the_select2_groups> #############################--}}
                   //{{--initialize change_level select2 in the levels modal--}}
                    $("#group_course").select2({
                        theme: 'bootstrap4',
                        placeholder: "Select A Course",
                        allowClear: true,
                        dropdownParent: "#groupModal",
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
                    //{{--fill out the form data on selecting--}}
                    $('#group_course').on('select2:select', function (e) {
                        var data = e.params.data;
                        fillInCourseLevels(data["id"]);
                    });
                    //{{--clear the form data on selection clear--}}
                    $('#group_course').on('select2:clear', function (e) {
                        $('#group_level').val(null).empty();
                        $('#group_course').empty();
                        $("#group_level").select2({
                            theme: 'bootstrap4',
                            placeholder: "Select A Level",
                            allowClear: true,
                            dropdownParent: "#groupModal",
                            ajax: {
                                url: '{{route("post.empty.array")}}',
                                type:"post",
                                data: {
                                    "_token": '{{csrf_token()}}'
                                },
                                processResults:function(response){
                                    return {results: response}
                                },
                                delay:250
                            }
                        });
                    });
            //{{--############################# </initialize_the_select2_groups> #############################--}}

            //{{--############################# <table_obtions> #############################--}}
            var table = $('#groups').DataTable({
                orderCellsTop: true,
                "processing": true,
                "lengthMenu": [[10,20,50,100,-1], ["10", "20", "50", "100", "All"]],
                fixedHeader: true,
                "searching": true,
                "order": [[ 1, "asc" ]],
                autoWidth: false,
                ajax:{
                    url:"{{route('view.groups.ajax')}}",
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
                        $(row).attr( 'id', "group_" + data['id'] );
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
                            var buttons = ''+
                                @if ($hasAbility["view_groups_students"])
                                    '<a href="/admincp/groups/'+ data +'/info" title="Group Info">'+
                                        '<span class="fa-stack" style="vertical-align: top;">'+
                                            '<i class="fas fa-circle fa-stack-2x"></i>'+
                                            '<i  class="fas fa-info fa-stack-1x"></i>'+
                                        '</span>'+
                                    '</a> '
                                @endif
                                @if ($hasAbility['view_groups_attendance'])
                                    +'<a href= "/admincp/groups/' + data + '/attendance" title="Group Attendance">'+
                                        '<span class="fa-stack" style="vertical-align: top;">'+
                                            '<i class="fas fa-circle fa-stack-2x"></i>'+
                                            '<i class="fas fa-users fa-stack-1x"></i>'+
                                        '</span>'+
                                    '</a> '
                                @endif
                                @if ($hasAbility['edit_group_timeline'])
                                    +'<a data-groupid="' + data + '" href="/admincp/groups/ ' + data + '/timeline" title="Group Timeline">'+
                                        '<span class="fa-stack" style="vertical-align: top;">'+
                                            '<i class="fas fa-circle fa-stack-2x"></i>'+
                                            '<i  class="fas fa-list fa-stack-1x"></i>'+
                                        '</span>'+
                                    '</a> '
                                @endif
                                @if ($hasAbility['edit_groups'])
                                    +'<a data-groupid="' + data + '" data-process="edit" data-toggle="modal" data-target="#groupModal" href="javascript:void(0)" title="Edit The Group">'+
                                        '<span class="fa-stack" style="vertical-align: top;">'+
                                            '<i class="fas fa-circle fa-stack-2x"></i>'+
                                            '<i  class="fas fa-edit fa-stack-1x"></i>'+
                                        '</span>'+
                                    '</a> '
                                @endif
                                /* @if ($hasAbility['delete_groups'])
                                +'<a href="javascript:void(0)" data-toggle="modal" data-target="#deleteModal" data-groupid="' + data + '" title="Delete The Group">'+
                                    '<span class="fa-stack" style="vertical-align: top;">'+
                                        '<i class="fas fa-circle fa-stack-2x"></i>'+
                                        '<i class="fas fa-trash-alt fa-stack-1x"></i>'+
                                    '</span>'+
                                '</a> '
                                @endif */
                                +'';
                            return buttons;
                        },
                        
                        title: 'Actions', 
                    },
                    {
                        data: 'id',
                        title: 'ID',
                        className: "text-nowrap",
                    },
                    {
                        data: 'name',
                        title: 'Name',
                        className: "text-nowrap",
                    },
                    {
                        data: 'description',
                        title: 'Description',
                    },
                    {
                        data: 'instructor',
                        render: function(data, type, row){
                            return data["fullname"];
                        },
                        title: 'Instructor'
                    },
                    {
                        data: 'capacity',
                        title: 'Capacity'
                    },
                    {
                        data: 'remaining',
                        title: 'Remaining'
                    },
                    {
                        data: 'course',
                        render: function (data, type, row){
                            return data['name'];
                        },
                        title: 'Course'
                    },
                    {
                        data: 'level',
                        render: function (data, type, row){
                            return data['name'];
                        },
                        title: 'Level'
                    },
                    {
                        data: 'session',
                        title: 'Session'
                    },
                    {
                        data: 'state',
                        title: 'State'
                    },
                    {
                        data: 'created_at',
                        title: 'Created At'
                    },
                    {
                        data: 'creator',
                        render: function (data, type, row) {
                            return data["fullname"];
                        },
                        title: 'Created By'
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
                        "targets": [4,12,13],
                        "visible": false,
                    }
                ],
                buttons: ['excel', 'pdf', 'colvis' ],
                "initComplete": function() {
                    $(".table-buttons").append(table.buttons().container());
                },
                drawCallback: function () {
                    $("#groups thead tr:eq(1) th").each(function( index ){
                        $(this).attr("style",$("#groups thead tr:eq(0)").find("th:eq("+index+")").attr("style"));
                    })
                }
            });
            
            $('#groups thead tr:eq(1) th').each(function(i) {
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
                $("#groups thead tr:eq(1) th:eq("+index+")").attr("style",$("#groups thead tr:eq(1)").prev().find("th:eq("+index+")").attr("style"));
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
            //{{--############################# </table_obtions> #############################--}}

            
            @if($hasAbility['edit_groups'])
                // modal of adding and editing a group
                $(document).on('show.bs.modal','#groupModal', function (event) {
                    var button = $(event.relatedTarget); // Button that triggered the modal
                    
                    var modal = $(this);
                    modal.find('.modal-footer #group_id').val(group_id);
                    modal.find('form').attr('action', '/admincp/groups/' + group_id);
                    if(button.data('process') == "new"){
                        $("#group_submit").html("Create");
                        $("#groupModalLabel").html("Create a new group");
                        $("#group").attr("action", "{{route('store.group')}}");
                        $("#group").find('input[name="_method"]').val("post");
                        $("#group_name").val("");
                        $("#group_description").val("");
                        $("#group_capacity").val("");
                        $("#group_instructor").val("");
                        $("#group_course").html("");
                        $("#group_course").val("");
                        $("#group_level").val("");
                        $("#group_state").val("");
                    }else if (button.data('process') == "edit"){
                        var row =   table.row( button.closest("tr") );
                        var row_data =   row.data();
                        var group_id = button.data('groupid'); // Extract info from data-* attributes
                        $("#group_submit").html("Update");
                        $("#groupModalLabel").html("Edit a group");
                        $("#group").attr("action", "/admincp/groups/"+group_id);
                        $("#group").find('input[name="_method"]').val("patch");
                        $("#group").find('input[name="_method"]').val("patch");
                        $("#group_name").val(row_data["name"]);
                        $("#group_description").val(row_data["description"]);
                        $("#group_capacity").val(row_data["capacity"]);
                        $("#group_instructor").val(row_data["instructor_id"]);
                        // create the option and append to Select2
                        var selectedCourse = new Option(row_data["course"]['name'], row_data["course"]['id'], true, true);
                        $('#group_course').append(selectedCourse).trigger('change');

                        // create the option and append to Select2
                        fillInCourseLevels(row_data["course_id"], row_data["level"]);
                        var selectedLevel = new Option(['name'], row_data["level"]['id'], true, true);
                        
                        $("#group_state").val(row_data["state"]);
                    }
                })
            @endif
            
            $("#group").submit(function(event){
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
                                var instructor_fullName = Messages['data']['instructor']['first_name'] + " " + Messages['data']['instructor']['surname'];
                                var creator_fullName = Messages['data']['creator']['first_name'] + " " + Messages['data']['creator']['surname'];
                                var groupID = Messages['data']['id'];
                                //add row when creating a new group
                                if (buttonText == "Create") {
                                    var table = $("#groups").DataTable(); 
                                    table.row.add( [
                                        @if ($hasAbility['view_groups_attendance'])
                                            '<a href="{{url("/")}}/admincp/groups/'+groupID+'/attendance" title="Group Attendance">'+
                                                '<span class="fa-stack" style="vertical-align: top;">' + 
                                                    '<i class="fas fa-circle fa-stack-2x"></i>'+
                                                    '<i class="fas fa-users fa-stack-1x"></i>'+
                                                '</span>'+
                                            '</a>'
                                        @endif
                                        @if ($hasAbility['edit_group_timeline'])
                                            +'<a data-groupid="'+groupID+'" href="{{url("/")}}/admincp/groups/'+groupID+'/timeline" title="Group Timeline">'+
                                                '<span class="fa-stack" style="vertical-align: top;">'+
                                                    '<i class="fas fa-circle fa-stack-2x"></i>'+
                                                    '<i  class="fas fa-list fa-stack-1x"></i>'+
                                                '</span>'+
                                            '</a>'
                                        @endif
                                        @if ($hasAbility['edit_groups'])
                                            +'<a data-groupid="'+groupID+'" data-process="edit" data-toggle="modal" data-target="#groupModal" href="javascript:void(0)" title="Edit The Group">'+
                                                '<span class="fa-stack" style="vertical-align: top;">'+
                                                    '<i class="fas fa-circle fa-stack-2x"></i>'+
                                                    '<i  class="fas fa-edit fa-stack-1x"></i>'+
                                                '</span>'+
                                            '</a>'
                                        @endif
                                        @if ($hasAbility['delete_groups'])
                                            +'<a href="javascript:void(0)" data-toggle="modal" data-target="#deleteModal" data-groupid="'+groupID+'" title="Delete The Group">'+
                                                '<span class="fa-stack" style="vertical-align: top;">'+
                                                    '<i class="fas fa-circle fa-stack-2x"></i>'+
                                                    '<i class="fas fa-trash-alt fa-stack-1x"></i>'+
                                                '</span>'+
                                            '</a>'
                                        @endif,
                                        groupID,
                                        Messages['data']['name'],
                                        Messages['data']['description'],
                                        '<a href="/admincp/users/' + Messages['data']['instructor']['id'] +'">' + instructor_fullName + '</a>',
                                        Messages['data']['capacity'],
                                        Messages['data']['remaining'],
                                        Messages['data']['course']['name'],
                                        Messages['data']['level']['name'],
                                        Messages['data']['session'],
                                        Messages['data']['state'],
                                        Messages['data']['created_at'],
                                        '<a href="/admincp/users/' + Messages['data']['creator']['id'] +'">' + creator_fullName + '</a>',
                                    ] ).node().id = 'group_' + groupID;
                                    table.draw( false );
                                    $("#group").trigger('reset');
                                    $("#closeCreateModal").click();
                                }else if(buttonText == "Update"){ //edit a group row when updating a group
                                    $(table.cell(row,3).node()).html(Messages['data']['name']);
                                    $("#group_"+ groupID).attr("data-search",Messages['data']['name']);
                                    $(table.cell(row,4).node()).html(Messages['data']['description']);
                                    $(table.cell(row,5).node()).attr('data-id',Messages['data']['instructor']['id']);
                                    $(table.cell(row,5).node()).data('id',Messages['data']['instructor']['id']);
                                    $(table.cell(row,5).node()).html('<a href="/admincp/users/' + Messages['data']['instructor']['id'] +'">' + instructor_fullName + '</a>');
                                    $(table.cell(row,6).node()).html(Messages['data']['capacity']);
                                    $(table.cell(row,7).node()).html(Messages['data']['remaining']);
                                    $("#group_"+ groupID + " td:eq(7)").attr('data-id',Messages['data']['course']['id']);
                                    $("#group_"+ groupID + " td:eq(7)").data('id',Messages['data']['course']['id']);
                                    $("#group_"+ groupID + " td:eq(7)").html(Messages['data']['course']['name']);
                                    $("#group_"+ groupID + " td:eq(8)").attr('data-id',Messages['data']['level']['id']);
                                    $("#group_"+ groupID + " td:eq(8)").data('id',Messages['data']['level']['id']);
                                    $("#group_"+ groupID + " td:eq(8)").html(Messages['data']['level']['name']);
                                    $(table.cell(row,10).node()).html(Messages['data']['session']);
                                    $(table.cell(row,11).node()).html(Messages['data']['state']);
                                    $("#groups").row( $("#group_"+ groupID) ).invalidate().draw();


                                }
                                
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
                        submitButton.html("Create" );
                        toastr.error("Failed to create the group.");
                    }

                });
            })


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
