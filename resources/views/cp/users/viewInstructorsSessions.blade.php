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
                    <h1 class="m-0">Sessions</h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{route('view.users', ['type'=> 'instructors'])}}">Instructors</a></li>
                        <li class="breadcrumb-item active">Sessions</li>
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
                            <h3 class="card-title">Instructors Sessions</h3>
                            
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body table-responsive">
                            <div class="row">
                                <div class="col-5">
                                    <div class="form-group">
                                        <div class="input-group date" id="filter_from" data-target-input="nearest">
                                            <label class="margin-top-5"> from: &nbsp;</label>
                                            <input id="input_filter_from" name="from" type="text" class="form-control datetimepicker-input" data-target="#filter_from"/>
                                            <div class="input-group-append" data-target="#filter_from" data-toggle="datetimepicker">
                                                <div class="input-group-text"><i class="fa fa-clock"></i></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-5">
                                    <div class="form-group">
                                        <div class="input-group date" id="filter_to" data-target-input="nearest">
                                            <label class="margin-top-5"> To: &nbsp;</label>
                                            <input id="input_filter_to" name="to" type="text" class="form-control datetimepicker-input" data-target="#filter_to"/>
                                            <div class="input-group-append" data-target="#filter_to" data-toggle="datetimepicker">
                                                <div class="input-group-text"><i class="fa fa-clock"></i></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-2">
                                    <button id="filterbtn" class="btn btn-primary">Filter</button>
                                </div>
                            </div>
                            <table id="sessions" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        @if ($hasAbility['edit_instructors_sessions'])
                                            <th class="actionsIcons">Actions</th>
                                        @endif
                                        <th>Instructor's Name</th>
                                        <th>Course Group</th>
                                        <th>Day</th>
                                        <th>No of Hours</th>
                                        <th>Deducted Minutes</th>
                                        <th>Net Hours</th>
                                        <th>Notes</th>
                                        <th>Updated by</th>
                                    </tr>
                                    <tr>
                                        <form>
                                            @if ($hasAbility['edit_instructors_sessions'])
                                                <th><input id="reset_table_search" type="button" class="form-control" value="Reset"></th>
                                            @endif
                                            <th class="searchable">
                                                <select id="search_instructor" class="selectpicker">
                                                    <option></option>
                                                    @foreach ($instructors as $instructor)
                                                        <option value="{{$instructor->fullName}}">{{$instructor->fullName}}</option>
                                                    @endforeach
                                                </select>
                                            </th>
                                            <th class="searchable">
                                                <select id="search_group" class="selectpicker">
                                                    <option></option>
                                                    @foreach ($groups as $group)
                                                        <option value="{{$group->name}}">{{$group->name}}</option>
                                                    @endforeach
                                                </select>
                                            </th>
                                            <th class="searchable"><input class="form-control" placeholder="Search Day" type="text"></th>
                                            <th class="searchable"><input class="form-control" placeholder="Search No of Hours" type="number" min="1"></th>
                                            <th class="searchable"><input class="form-control" placeholder="Search Deducted Minutes" type="number" min="1"></th>
                                            <th class="searchable"><input class="form-control" placeholder="Search Net Hours" type="number" min="1"></th>
                                            <th class="searchable"><input class="form-control" placeholder="Search Notes" type="text"></th>
                                            <th class="searchable">
                                                <select id="search_updated_user" class="selectpicker">
                                                    <option></option>
                                                    @foreach ($instructors as $instructor)
                                                        <option value="{{$instructor->id}}">{{$instructor->fullName}}</option>
                                                    @endforeach
                                                </select>
                                            </th>
                                        </form>
                                    </tr>
                                </thead>
                                <tbody>
                                    {{-- @foreach ($sessions as $session)
                                        <tr id="session_{{$session->id}}">
                                            @if ($hasAbility['edit_instructors_sessions'])
                                                <td class="actionsIcons">
                                                    <a data-sessionid="{{$session->id}}" data-process="edit" data-toggle="modal" data-target="#sessionModal" href="javascript:void(0)" title="Edit The Session">
                                                        <span class="fa-stack" style="vertical-align: top;">
                                                            <i class="fas fa-circle fa-stack-2x"></i>
                                                            <i  class="fas fa-edit fa-stack-1x"></i>
                                                        </span>
                                                    </a>
                                                </td>
                                            @endif
                                            <td data-id={{$session->instructor->id}}>
                                                <a class="{{suspendedClass($session->instructor)}}" href="{{route('show.user', ['user'=> $session->instructor->id])}}">
                                                    {{$session->instructor->fullName}}
                                                </a>
                                            </td>
                                            <td>{{ $session->group->name }}</td>
                                            <td>{{ $session->day }}</td>
                                            <td>{{ $session->hours }}</td>
                                            <td>{{ $session->deducted_minutes }}</td>
                                            <td>{{ $session->net_hours }}</td>
                                            <td>{{ $session->notes }}</td>
                                            <td data-id={{$session->updated_user->id}}>
                                                <a class="{{suspendedClass($session->updated_user)}}" href="{{route('show.user', ['user'=> $session->updated_user->id])}}">
                                                    {{$session->updated_user->fullName}}
                                                </a>
                                            </td>
                                        </tr>

                                    @endforeach --}}

                                </tbody>
                                <tfoot>
                                    <tr>
                                        @if ($hasAbility['edit_instructors_sessions'])
                                            <th class="actionsIcons"></th>
                                        @endif
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th id="hours_sum">No of Hours</th>
                                        <th id="deducted_minutes_sum">Deducted Minutes</th>
                                        <th id="net_hours_sum">Net Hours</th>
                                        <th></th>
                                        <th></th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                        <!-- /.card-body -->
                    </div>
                    <!-- /.card -->
                </div>
            </div>

            {{-- @if ($hasAbility['edit_instructors_sessions'])
                <div class="modal fade" id="sessionModal" tabindex="-1" role="dialog" aria-hidden="true">
                    <form  id="group" action="{{route('store.group')}}" method="post">
                        @method('POST')
                        @csrf
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="sessionModalLabel">Create a new group</h5>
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
            @endif --}}
        </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
@endsection
@section('js-codes')
    <script>
        $(document).ready(function(){
            

            @if($hasAbility['edit_instructors_sessions'])
            // modal of adding and editing a group
            $(document).on('show.bs.modal','#sessionModal', function (event) {
                var button = $(event.relatedTarget); // Button that triggered the modal
                var session_id = button.data('sessionid'); // Extract info from data-* attributes
                var modal = $(this);
                modal.find('.modal-footer #session_id').val(session_id);
                modal.find('form').attr('action', '/admincp/groups/' + session_id);
                $("#session_submit").html("Update");
                $("#sessionModalLabel").html("Edit the Session");
                $("#session").attr("action", "/admincp/groups/"+ session_id);
                $("#session").find('input[name="_method"]').val("patch");
                $("#session").find('input[name="_method"]').val("patch");
                $("#session_name").val($("#session_"+ session_id + " td:eq(2)").html());
                $("#session_description").val($("#session_"+ session_id + " td:eq(3)").html());
                $("#session_capacity").val($("#session_"+ session_id + " td:eq(5)").html());
                $("#session_instructor").val($("#session_"+ session_id + " td:eq(4)").data('id'));
                $("#session_course").val($("#session_"+ session_id + " td:eq(7)").data('id'));
                fillInCourseLevels();
                $("#session_level").val($("#session_"+ session_id + " td:eq(8)").data('id'));
                $("#session_session").val($("#session_"+ session_id + " td:eq(9)").html());
                $("#session_hours").val($("#session_"+ session_id).data('hours'));
                $("#session_state").val($("#session_"+ session_id + " td:eq(10)").html());
                $("#session_days").val($("#session_"+ session_id).data('days'));
                $("#session_time").val($("#session_"+ session_id).data('time'));
                $("#session_shift").val($("#session_"+ session_id).data('shift'));
                
            });
            @endif
            //{{--############################# <table_filter> #############################--}}
                $(document).on('click','#filterbtn', function (event) {
                    $('#sessions').DataTable().ajax.url("http://linguafranca.local:443/admincp/users/instructors/sessions/ajax/" + $("#input_filter_from").val() + "/" + $("#input_filter_to").val()).load();
                });
            //{{--############################# </table_filter> #############################--}}


            //{{--############################# <initialize_tempusdominus-datetime-picker> #############################--}}
                $('#filter_from').datetimepicker({
                    format: 'YYYY-MM-DD',
                    date: moment()
                });
                $('#filter_to').datetimepicker({
                    format: 'YYYY-MM-DD',
                    date: moment()
                });
            //{{--############################# </initialize_tempusdominus-datetime-picker> #############################--}}

            $("#session").submit(function(event){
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
                                var sessionID = Messages['data']['id'];
                                //edit the session row when updating a group
                                $("#session_"+ sessionID + " td:eq(2)").html(Messages['data']['name']);
                                $("#session_"+ sessionID).attr("data-search",Messages['data']['name']);
                                $("#session_"+ sessionID + " td:eq(3)").html(Messages['data']['description']);
                                $("#session_"+ sessionID + " td:eq(4)").attr('data-id',Messages['data']['instructor']['id']);
                                $("#session_"+ sessionID + " td:eq(4)").data('id',Messages['data']['instructor']['id']);
                                $("#session_"+ sessionID + " td:eq(4)").html('<a href="/admincp/users/' + Messages['data']['instructor']['id'] +'">' + instructor_fullName + '</a>');
                                $("#session_"+ sessionID + " td:eq(5)").html(Messages['data']['capacity']);
                                $("#session_"+ sessionID + " td:eq(6)").html(Messages['data']['remaining']);
                                $("#session_"+ sessionID + " td:eq(7)").attr('data-id',Messages['data']['course']['id']);
                                $("#session_"+ sessionID + " td:eq(7)").data('id',Messages['data']['course']['id']);
                                $("#session_"+ sessionID + " td:eq(7)").html(Messages['data']['course']['name']);
                                $("#session_"+ sessionID + " td:eq(8)").attr('data-id',Messages['data']['level']['id']);
                                $("#session_"+ sessionID + " td:eq(8)").data('id',Messages['data']['level']['id']);
                                $("#session_"+ sessionID + " td:eq(8)").html(Messages['data']['level']['name']);
                                $("#session_"+ sessionID + " td:eq(9)").html(Messages['data']['session']);
                                $("#session_"+ sessionID + " td:eq(10)").html(Messages['data']['state']);
                                $("#sessions").row( $("#session_"+ sessionID) ).invalidate().draw();
                                
                            }else if (key == "error") {
                                toastr.error(Messages[key]);
                                submitButton.prop( 'disabled', false );
                                submitButton.html(buttonText);
                            }else if(key != "success" && key != "error" && key != "data"){
                                toastr.error(Messages[key]);
                                submitButton.prop( 'disabled', false );
                                submitButton.html(buttonText);
                            }
                            console.log(Messages);
                        }
                    },
                    error: function () {
                        submitButton.prop( 'disabled', false );
                        submitButton.html("Create" );
                        toastr.error("Failed to create the session.");
                    }

                });
            })

            var table = $('#sessions').DataTable({
                orderCellsTop: true,
                "processing": true,
                pageLength: 20,
                "lengthMenu": [[10,20,50,100,-1], ["10", "20", "50", "100", "All"]],
                fixedHeader: true,
                "searching": true,
                "order": [[ 2, "asc" ]],
                autoWidth: false,
                ajax:{
                    url:"{{route('view.instructors.sessions', ['ajax'=> 'ajax'])}}",
                    dataSrc: "",
                    type:"GET"
                },
                "createdRow": function( row, data, dataIndex ) {
                    $(row).attr( 'id', "session_" + data['id'] );
                },
                "columns":[
                    @if ($hasAbility['edit_instructors_sessions'])
                    {
                        data: 'id',
                        render: function ( data, type, row ) {
                            var buttons = '<a data-sessionid="' + data + '" data-process="edit" data-toggle="modal" data-target="#sessionModal" href="javascript:void(0)" title="Edit The Session">'+
                                                        '<span class="fa-stack" style="vertical-align: top;">'+
                                                            '<i class="fas fa-circle fa-stack-2x"></i>'+
                                                            '<i  class="fas fa-edit fa-stack-1x"></i>'+
                                                        '</span>'+
                                                    '</a>';
                            return buttons;
                        },
                        className: "actionsIcons",
                        title: 'Actions',
                    },
                    @endif
                    {
                        data: 'instructor',
                        render: function (data, type, row){
                            var link = '<a class="' + data['suspended_class'] + '" href="/admincp/users/' + data['id'] + '">'+
                                                    data['fullname']+
                                                '</a>';
                            return link;
                        },
                        title: 'Instructor\'s Name'
                    },
                    {
                        data: 'group.name',
                        title: 'Course Group'
                    },
                    {
                        data: {_: 'day', sort: "date"},
                        title: 'Day'
                    },
                    {
                        data: 'hours',
                        title: 'No. of Hours'
                    },
                    {
                        data: 'deducted_minutes',
                        title: 'Deducted Minutes'
                    },
                    {
                        data: 'net_hours',
                        title: 'Net Hours'
                    },
                    {
                        data: 'notes',
                        title: 'Notes'
                    },
                    {
                        data: 'updated_user',
                        render: function (data, type, row){
                            var link = '<a class="' + data['suspended_class'] + '" href="/admincp/users/' + data['id'] + '">'+
                                                    data['fullname']+
                                                '</a>';
                            return link;
                        },
                        title: 'Updated by'
                    },
                ],
                "columnDefs": [
                    {
                        "targets": [0],
                        "searchable": false,
                        "sortable":false,
                    }
                ],
                buttons: ["pdf", "print", "colvis"],
                drawCallback: function () {
                    var api = this.api();
                    $("#hours_sum").html(
                        api.column( 4, {page:'current'} ).data().sum()
                    );
                    $("#deducted_minutes_sum").html(
                        api.column( 5, {page:'current'} ).data().sum()
                    );
                    $("#net_hours_sum").html(
                        api.column( 6, {page:'current'} ).data().sum()
                    );
                }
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
                placeholder: "Select",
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
