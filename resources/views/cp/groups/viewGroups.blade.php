@extends('cp.layouts.adminMaster')
@section('head')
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
@section('content')
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Groups</h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                        <li class="breadcrumb-item active">Groups</li>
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
                            <h3 class="card-title">Coruses table</h3>
                            @if ($hasAbility['add_groups'])
                            <a class="btn btn-success float-right" data-process="new" data-toggle="modal" data-target="#groupModal" href="javascript:void(0)">
                                Create a new group
                            </a>
                            @endif
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body table-responsive">
                            <table id="groups" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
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
                                    @foreach ($groups as $group)
                                        <tr 
                                            id="group_{{$group->id}}"
                                            data-time="{{$group->time}}"
                                            data-shift="{{$group->shift}}">
                                            <td class="actionsIcons">
                                                @if ($hasAbility['view_group_users'])
                                                    <a href="{{route('show.group.attendance', ['group'=> $group->id])}}" title="Group Attendance">
                                                        <span class="fa-stack" style="vertical-align: top;">
                                                            <i class="fas fa-circle fa-stack-2x"></i>
                                                            <i class="fas fa-users fa-stack-1x"></i>
                                                        </span>
                                                    </a>
                                                @endif
                                                @if ($hasAbility['edit_group_timeline'])
                                                    <a data-groupid="{{$group->id}}" href="{{route('show.group.timeline', ['group'=> $group->id])}}" title="Group Timeline">
                                                        <span class="fa-stack" style="vertical-align: top;">
                                                            <i class="fas fa-circle fa-stack-2x"></i>
                                                            <i  class="fas fa-list fa-stack-1x"></i>
                                                        </span>
                                                    </a>
                                                @endif
                                                @if ($hasAbility['edit_groups'])
                                                    <a data-groupid="{{$group->id}}" data-process="edit" data-toggle="modal" data-target="#groupModal" href="javascript:void(0)" title="Edit The Group">
                                                        <span class="fa-stack" style="vertical-align: top;">
                                                            <i class="fas fa-circle fa-stack-2x"></i>
                                                            <i  class="fas fa-edit fa-stack-1x"></i>
                                                        </span>
                                                    </a>
                                                @endif
                                                @if ($hasAbility['delete_groups'])
                                                <a href="javascript:void(0)" data-toggle="modal" data-target="#deleteModal" data-groupid="{{$group['id']}}" title="Delete The Group">
                                                    <span class="fa-stack" style="vertical-align: top;">
                                                        <i class="fas fa-circle fa-stack-2x"></i>
                                                        <i class="fas fa-trash-alt fa-stack-1x"></i>
                                                    </span>
                                                </a>
                                                @endif
                                            </td>
                                            <td>{{ $group->id }}</td>
                                            <td>{{ $group->name }}</td>
                                            <td>{{ $group->description }}</td>
                                            <td data-id={{$group->instructor->id}}>
                                                <a class="{{suspendedClass($group->instructor)}}" href="{{route('show.user', ['user'=> $group->instructor->id])}}">
                                                    {{$group->instructor->FullName}}
                                                </a>
                                            </td>
                                            <td>{{$group->capacity}}</td>
                                            <td>{{$group->remaining}}</td>
                                            <td data-id={{$group->course->id}}>{{$group->course->name}}</td>
                                            <td data-id={{$group->level->id}}>{{$group->level->name}}</td>
                                            <td>{{$group->session}}</td>
                                            <td>{{$group->state}}</td>
                                            <td>{{$group->created_at}}</td>
                                            <td>
                                                <a class="{{suspendedClass($group->creator)}}" href="{{route('show.user', ['user'=> $group->creator->id])}}">
                                                    {{$group->creator->FullName}}
                                                </a>
                                            </td>
                                        </tr>

                                    @endforeach

                                </tbody>
                                <tfoot>
                                    <tr>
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
                                                        <option value="{{$instructor->id}}">{{$instructor->FullName}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-6 form-group">
                                                <Label for="group_course">Course</Label>
                                                <select name="group_course" id="group_course" required="required" class="form-control">
                                                    <option label="Select A Course"></option>
                                                    @foreach ($courses as $course)
                                                        <option value="{{$course->id}}" data-index>{{$course->name}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-3 form-group">
                                                <Label for="group_level">Level</Label>
                                                <select name="group_level" id="group_level" required="required" class="form-control">
                                                    <option label="Select A Level"></option>
                                                </select>
                                            </div>
                                            <div class="col-3 form-group" id="groupSessionField">
                                                <Label for="group_session">Session</Label>
                                                <input type="number" name="group_session" id="group_session" min="1" max="7" required="required" class="form-control">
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
        </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
@endsection
@section('js-codes')
    <script>
        $(document).ready(function(){
            function fillInCourseLevels() {
                if($("#group_course").prop('selectedIndex')>0){
                    var levels = {!!$courses!!}[$("#group_course").prop('selectedIndex') -1]['levels'];
                    $('#group_level').html('<option label="Select A Level"></option>');
                    for(key in levels){
                        $('#group_level').append('<option value="' + levels[key]['id'] + '">' + levels[key]['name'] + '</option>')
                    }
                }else{
                    $('#group_level').html('<option label="Select A Level"></option>');
                }
            }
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
            @if($hasAbility['edit_groups'])
            // modal of adding and editing a group
            $(document).on('show.bs.modal','#groupModal', function (event) {
                var button = $(event.relatedTarget); // Button that triggered the modal
                var group_id = button.data('groupid'); // Extract info from data-* attributes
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
                    $("#group_course").val("");
                    $("#group_level").val("");
                    $("#group_session").val("");
                    $("#group_hours").val("");
                    $("#group_state").val("");
                    $("#group_days").val("");
                    $("#group_time").val("");
                    $("#group_shift").val("");
                }else if (button.data('process') == "edit"){
                    $("#group_submit").html("Update");
                    $("#groupModalLabel").html("Edit a group");
                    $("#group").attr("action", "/admincp/groups/"+group_id);
                    $("#group").find('input[name="_method"]').val("patch");
                    $("#group").find('input[name="_method"]').val("patch");
                    $("#group_name").val($("#group_"+ group_id + " td:eq(2)").html());
                    $("#group_description").val($("#group_"+ group_id + " td:eq(3)").html());
                    $("#group_capacity").val($("#group_"+ group_id + " td:eq(5)").html());
                    $("#group_instructor").val($("#group_"+ group_id + " td:eq(4)").data('id'));
                    $("#group_course").val($("#group_"+ group_id + " td:eq(7)").data('id'));
                    fillInCourseLevels();
                    $("#group_level").val($("#group_"+ group_id + " td:eq(8)").data('id'));
                    $("#group_session").val($("#group_"+ group_id + " td:eq(9)").html());
                    $("#group_hours").val($("#group_"+ group_id).data('hours'));
                    $("#group_state").val($("#group_"+ group_id + " td:eq(10)").html());
                    $("#group_days").val($("#group_"+ group_id).data('days'));
                    $("#group_time").val($("#group_"+ group_id).data('time'));
                    $("#group_shift").val($("#group_"+ group_id).data('shift'));
                }
            })
            @endif

            $(document).on('change keyup click','#group_course',function(){
                fillInCourseLevels();
            })
            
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
                                        @if ($hasAbility['view_group_users'])
                                            '<a href="{{url("/")}}/admincp/groups/'+groupID+'/students" title="Group Attendance">'+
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
                                }else if(buttonText == "Update"){ //edit a group row when updating a group
                                    $("#group_"+ groupID + " td:eq(2)").html(Messages['data']['name']);
                                    $("#group_"+ groupID).attr("data-search",Messages['data']['name']);
                                    $("#group_"+ groupID + " td:eq(3)").html(Messages['data']['description']);
                                    $("#group_"+ groupID + " td:eq(4)").attr('data-id',Messages['data']['instructor']['id']);
                                    $("#group_"+ groupID + " td:eq(4)").data('id',Messages['data']['instructor']['id']);
                                    $("#group_"+ groupID + " td:eq(4)").html('<a href="/admincp/users/' + Messages['data']['instructor']['id'] +'">' + instructor_fullName + '</a>');
                                    $("#group_"+ groupID + " td:eq(5)").html(Messages['data']['capacity']);
                                    $("#group_"+ groupID + " td:eq(6)").html(Messages['data']['remaining']);
                                    $("#group_"+ groupID + " td:eq(7)").attr('data-id',Messages['data']['course']['id']);
                                    $("#group_"+ groupID + " td:eq(7)").data('id',Messages['data']['course']['id']);
                                    $("#group_"+ groupID + " td:eq(7)").html(Messages['data']['course']['name']);
                                    $("#group_"+ groupID + " td:eq(8)").attr('data-id',Messages['data']['level']['id']);
                                    $("#group_"+ groupID + " td:eq(8)").data('id',Messages['data']['level']['id']);
                                    $("#group_"+ groupID + " td:eq(8)").html(Messages['data']['level']['name']);
                                    $("#group_"+ groupID + " td:eq(9)").html(Messages['data']['session']);
                                    $("#group_"+ groupID + " td:eq(10)").html(Messages['data']['state']);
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

            var table = $('#groups').DataTable({
                orderCellsTop: true,
                fixedHeader: true,
                "order": [[ 1, "asc" ]],
                autoWidth: false,
                "columnDefs": [{
                "targets": [0],
                "searchable": false,
                "sortable":false
                }],
                buttons: ["pdf", "print", "colvis"]
            });
            table.buttons().container().appendTo('.dataTables_wrapper .col-md-6:eq(0)');
            $('table thead tr:eq(1) th').each(function(i) {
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
            $(".selectpicker").select2({
                theme: 'bootstrap4',
                placeholder: "Select a state",
                allowClear: true
            });
            $("#reset_table_search").click(function(){
                $('#search_state').val(null).trigger("change");
                $('.searchable input').val(null);
                $('.searchable input').trigger("change");
            });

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
