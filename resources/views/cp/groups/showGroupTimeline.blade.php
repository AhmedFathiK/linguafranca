@extends('cp.layouts.adminMaster')
@section('head')
<style>
    .actionsIcons{
        max-width: 25px !important;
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
                    <h1 class="m-0">Group: {{ $group->day1 . " - " . $group->day2 . " at " . $group->time . " (" .$group->instructor->FullName . ")" }}</h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ url('/') }}/admincp">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{route('view.groups')}}">Groups</a></li>
                        <li class="breadcrumb-item">{{ $group->day1 . " - " . $group->day2 . " at " . $group->time . " (" .$group->instructor->FullName . ")" }}</li>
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
                            <h3 class="card-title">
                                <i  class="fas fa-list"></i>
                                Group Timeline
                            </h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body table-responsive">
                            <h3>Group Information</h3>
                            <div class="row">
                                <div class="col-6">
                                    <div class="form-group">
                                        <label>Group Name</label>
                                        <input class="form-control" value="{{$group->name}}" readonly disabled>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <label>Description</label>
                                        <input class="form-control" value="{{$group->description}}" readonly disabled>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <label>Capacity</label>
                                        <input class="form-control" value="{{$group->capacity}}" readonly disabled>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <label>Course Name</label>
                                        <input class="form-control" value="{{$group->course->name}}" readonly disabled>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="form-group">
                                        <label>Weekly Hours</label>
                                        <input class="form-control" value="{{$group->weekly_hours}}" readonly disabled>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="form-group">
                                        <label>Level</label>
                                        <input class="form-control" value="{{$group->level->name}}" readonly disabled>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="form-group">
                                        <label>Shift</label>
                                        <input class="form-control" value="{{$group->shift}}" readonly disabled>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="form-group">
                                        <label>Instructor</label>
                                        <input class="form-control" value="{{$group->instructor->fullName}}" readonly disabled>
                                    </div>
                                </div>
                            </div>
                            <h3>Add a day</h3>
                            <form id="add_group_day" action="{{route('store.group.day', ['group'=> $group->id])}}" method="POST">
                                @csrf
                                <div class="row">
                                    <div class="col-3">
                                        <div class="form-group">
                                            <label>Weekday</label>
                                            <select id="dayspicker" name="groupdayspicker" class="form-control" required>
                                                <option label="Select A Day"></option>
                                                <option value="Saturday">Saturday</option>
                                                <option value="Sunday">Sunday</option>
                                                <option value="Monday">Monday</option>
                                                <option value="Tuesday">Tuesday</option>
                                                <option value="Wednesday">Wednesday</option>
                                                <option value="Thursday">Thursday</option>
                                                <option value="Friday">Friday</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-3">
                                        <div class="form-group">
                                            <label>From</label>
                                            <input class="form-control" name="time_from" value="00:00" type="time" step="3600">
                                        </div>
                                    </div>
                                    <div class="col-3">
                                        <div class="form-group">
                                            <label>To</label>
                                            <input class="form-control" name="time_to" value="00:00" type="time" step="3600">
                                        </div>
                                    </div>
                                    <div class="col-3 padding-top-30">
                                        <input type="submit" class="btn btn-primary" name="submit">
                                        <input type="reset" class="btn btn-primary" id="resetDaysForm">
                                    </div>
                                </div>
                            </form>
                            <div class="row">
                                <div class="col-lg-12 col-xl-6">
                                    <h3>Group Days</h3>
                                    <div class="table-responsive">
                                        <table id="group_days" class="table table-bordered table-striped">
                                            <thead>
                                                <tr>
                                                    <th>Actions</th>
                                                    <th>Weekday</th>
                                                    <th>From</th>
                                                    <th>To</th>
                                                    <th>Created On</th>
                                                    <th>Created by</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @if ($group->days)
                                                    @foreach ($group->days as $day)
                                                        <tr id="day_{{ $day->id }}">
                                                            <td>
                                                                <a href="javascript:void(0)" data-toggle="modal" data-target="#deleteGroupDayModal" data-dayid="{{$day->id}}" title="Delete The day">
                                                                    <span class="fa-stack" style="vertical-align: top;">
                                                                        <i class="fas fa-circle fa-stack-2x"></i>
                                                                        <i class="fas fa-trash-alt fa-stack-1x"></i>
                                                                    </span>
                                                                </a>
                                                            </td>
                                                            <td>{{ $day->group_day }}</td>
                                                            <td>{{ $day->time_from }}</td>
                                                            <td>{{ $day->time_to }}</td>
                                                            <td>{{ $day->created_at }}</td>
                                                            <td>{{ $day->creator->fullName }}</td>
                                                        </tr>
                                                    @endforeach
                                                @endif
                                            </tbody>
                                            <tfoot>
                                                
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                                <div class="col-lg-12 col-xl-6">
                                    <h3>Group TimeLine</h3>
                                    <button data-target="#TimelineDayModal" data-toggle="modal" data-process="new" class="btn btn-success rounded-button margin-bottom-10">Add TimeLine Session Manually</button>
                                    <button id="autoGenerateTimeline" class="btn btn-warning rounded-button margin-bottom-10">Auto-Generate the current level's timeline</button>
                                    <span class="text-danger d-block">Note: Auto-Generation of the timeline days does not work if there's one or more days of the same level </span>
                                    <div class="table-responsive">
                                        <table id="group_timeline" class="table table-bordered table-striped">
                                            <thead>
                                                <tr>
                                                    <th class="actionsIcons">Actions</th>
                                                    <th>Day</th>
                                                    <th>From</th>
                                                    <th>To</th>
                                                    <th>Level</th>
                                                    <th>Created by</th>
                                                    <th>Updated by</th>
                                                </tr>
                                                <tr>
                                                    <th><button id="reset_table_search" type="button" class="form-control padding-5"><small> Reset</small></button></th>
                                                    <th class="searchable"><input class="form-control" placeholder="Search Day" type="text"></th>
                                                    <th class="searchable"><input class="form-control" placeholder="Search From" type="text"></th>
                                                    <th class="searchable"><input class="form-control" placeholder="Search To" type="text"></th>
                                                    <th class="searchable"><input class="form-control" placeholder="Search Level" type="text"></th>
                                                    <th class="searchable"><input class="form-control" placeholder="Search Created by" type="text"></th>
                                                    <th class="searchable"><input class="form-control" placeholder="Search Updated by" type="text"></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @if ($group->timeline)
                                                    @foreach ($group->timeline as $timeline)
                                                        
                                                        <tr id="timeline_{{ $timeline->id }}">
                                                            <td class="actionsIcons">
                                                                <a href="javascript:void(0)" data-toggle="modal" data-target="#deleteTimelineDayModal" data-dayid="{{$timeline->id}}" title="Delete The session">
                                                                    <span class="fa-stack" style="vertical-align: top;">
                                                                        <i class="fas fa-circle fa-stack-2x"></i>
                                                                        <i class="fas fa-trash-alt fa-stack-1x"></i>
                                                                    </span>
                                                                </a>
                                                                <a href="javascript:void(0)" data-dayid="{{$timeline->id}}" data-process="edit" data-toggle="modal" data-target="#TimelineDayModal" title="Edit The session">
                                                                    <span class="fa-stack" style="vertical-align: top;">
                                                                        <i class="fas fa-circle fa-stack-2x"></i>
                                                                        <i  class="fas fa-edit fa-stack-1x"></i>
                                                                    </span>
                                                                </a>
                                                            </td>
                                                            <td data-sort="{{strtotime($timeline->day)}}">{{ $timeline->day }}</td>
                                                            <td>{{ $timeline->time_from }}</td>
                                                            <td>{{ $timeline->time_to }}</td>
                                                            <td>{{ $timeline->level->name }}</td>
                                                            <td>{{ $timeline->creator->fullname }}</td>
                                                            <td>{{ $timeline->updated_user->fullname }}</td>
                                                        </tr>
                                                    @endforeach
                                                @endif
                                            </tbody>
                                            <tfoot>
                                                <tr>
                                                    <th>Actions</th>
                                                    <th class="searchable">Day</th>
                                                    <th class="searchable">From</th>
                                                    <th class="searchable">To</th>
                                                    <th class="searchable">Level</th>
                                                    <th class="searchable">Created by</th>
                                                    <th class="searchable">Updated by</th>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            
                        </div>
                        <!-- /.card-body -->
                    </div>
                    <!-- /.card -->
                </div>
            </div>
            <div class="modal fade" id="deleteGroupDayModal" tabindex="-1" role="dialog"
                aria-labelledby="deleteGroupDayLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="deleteGroupDayLabel">Delete</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            Are you sure you want to delete this day "<span id="dayName_delete"></span>"?
                            <p class="text-danger"><Small>Notice: Only the new generated time line will be affected by this process.</Small></p>
                        </div>
                        <div class="modal-footer">
                            <button id="close_deletegroupdaymodal" type="button" class="btn btn-secondary"
                                data-dismiss="modal">Cancel</button>

                            <form id="deleteGroupDay" method="POST">
                                @method('DELETE')
                                @csrf
                                <button data-day=""  id="confirm_deletion" type="submit" class="btn btn-danger">Delete</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal fade" id="deleteTimelineDayModal" tabindex="-1" role="dialog"
                aria-labelledby="deleteTimelineDayLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="deleteTimelineDayLabel">Delete</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            Are you sure you want to delete this session "<span id="sessionDayName_delete"></span>"?
                            <p class="text-danger"><Small>Notice: This Action will not affect the students' previous attendance.</Small></p>
                        </div>
                        <div class="modal-footer">
                            <button id="close_deletetimelinedaymodal" type="button" class="btn btn-secondary"
                                data-dismiss="modal">Cancel</button>

                            <form id="deleteTimelineDay" method="POST">
                                @method('DELETE')
                                @csrf
                                <button data-day=""  id="confirm_session_deletion" type="submit" class="btn btn-danger">Delete</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal fade" id="TimelineDayModal" tabindex="-1" role="dialog" aria-hidden="true">
                <form  id="TimelineDays" action="{{route('generate.group.timeline', ['group'=> $group->id, 'type'=>'Manual'])}}" method="post">
                    @method('POST')
                    @csrf
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="TimelineDayModalLabel">Create a session</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="container-fluid">
                                    <div class="row">
                                        <div class="col-12">
                                            <Label for="timelinedaypicker">Day date</Label>
                                            <div class="input-group date" id="timelinedaypicker" data-target-input="nearest">
                                                <input name="timelineday" type="text" class="form-control datetimepicker-input" data-target="#timelinedaypicker"/>
                                                <div class="input-group-append" data-target="#timelinedaypicker" data-toggle="datetimepicker">
                                                    <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <Label for="timelinedayfrom">From</Label>
                                            <div class="input-group date" id="timelinedayfrom" data-target-input="nearest">
                                                <input name="timelinedayfrom" type="text" class="form-control datetimepicker-input" data-target="#timelinedayfrom"/>
                                                <div class="input-group-append" data-target="#timelinedayfrom" data-toggle="datetimepicker">
                                                    <div class="input-group-text"><i class="fa fa-clock"></i></div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <Label for="timelinedayto">To</Label>
                                            <div class="input-group date" id="timelinedayto" data-target-input="nearest">
                                                <input name="timelinedayto" type="text" class="form-control datetimepicker-input" data-target="#timelinedayto"/>
                                                <div class="input-group-append" data-target="#timelinedayto" data-toggle="datetimepicker">
                                                    <div class="input-group-text"><i class="fa fa-clock"></i></div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-8 form-group">
                                            <Label for="group_level">Level</Label>
                                            <select name="group_level" id="group_level" required="required" class="form-control">
                                                <option label="Select a level"></option>
                                                @if ($group->course->levels)
                                                    @foreach ($group->course->levels as $level)
                                                        <option value="{{$level->id}}">{{$level->name}}</option>
                                                    @endforeach
                                                @endif
                                            </select>
                                        </div>
                                        <div class="col-4 form-group" id="groupSessionField">
                                            <Label for="group_session">Session</Label>
                                            <input type="number" name="group_session" id="group_session" min="1" required="required" class="form-control">
                                        </div> 
                                        <div class="col-12 form-group" id="groupSessionField">
                                            <Label for="session_notes">Notes:</Label>
                                            <textarea name="session_notes" id="session_notes" maxlength="200" class="form-control"></textarea>
                                        </div>
                                        
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button id="closeCreateModal" type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                <button id="createSessionSubmitBtn" type="submit" class="btn btn-success" onclick="">Create</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
@endsection

@section('js-codes')
        <script>
            $('#deleteGroupDayModal').on('show.bs.modal', function(event) {
                var button = $(event.relatedTarget); // Button that triggered the modal
                var dayId = button.data('dayid'); // Extract info from data-* attributes
                var modal = $(this);
                modal.find('#confirm_deletion').attr('data-day',dayId);
                modal.find('form').attr('action', '/admincp/groups/days/' + dayId);
            })
            $('#deleteTimelineDayModal').on('show.bs.modal', function(event) {
                var button = $(event.relatedTarget); // Button that triggered the modal
                var dayId = button.data('dayid'); // Extract info from data-* attributes
                var modal = $(this);
                modal.find('#confirm_session_deletion').attr('data-day',dayId);
                modal.find('form').attr('action', '{{url("/")}}/admincp/groups/56/timeline/' + dayId);
            })
            // modal of adding and editing a timeline
            $(document).on('show.bs.modal','#TimelineDayModal', function (event) {
                var button = $(event.relatedTarget); // Button that triggered the modal
                var group_id = button.data('dayid'); // Extract info from data-* attributes
                var modal = $(this);
                modal.find('.modal-footer #group_id').val(group_id);
                modal.find('form').attr('action', "{{route('generate.group.timeline', ['group'=> $group->id, 'type'=>'Manual'])}}");
                if(button.data('process') == "new"){
                    DatetimePicker_disableDays();
                    $("#group_submit").html("Create");
                    $("#groupModalLabel").html("Create a new group");
                    $("#group").attr("action", "{{route('generate.group.timeline', ['group'=> $group->id, 'type'=>'Manual'])}}");
                    $("#group").find('input[name="_method"]').val("post");
                    $("#group_name").val("");
                    $("#group_description").val("");
                    $("#group_capacity").val("");
                    $("#session_instructor").val("");
                    $("#group_course").val("");
                    $("#group_level").val("");
                    $("#group_session").val("");
                    $("#group_hours").val("");
                    $("#group_state").val("");
                    $("#group_days").val("");
                    $("#group_time").val("");
                    $("#group_shift").val("");
                }else if (button.data('process') == "edit"){
                    DatetimePicker_disableDays();
                    /* $("#group_submit").html("Update");
                    $("#groupModalLabel").html("Edit a group");
                    $("#group").attr("action", "/admincp/groups/"+group_id);
                    $("#group").find('input[name="_method"]').val("patch");
                    $("#group").find('input[name="_method"]').val("patch");
                    $("#group_name").val($("#group_"+ group_id + " td:eq(2)").html());
                    $("#group_description").val($("#group_"+ group_id + " td:eq(3)").html());
                    $("#group_capacity").val($("#group_"+ group_id + " td:eq(5)").html());
                    $("#session_instructor").val($("#group_"+ group_id + " td:eq(4)").data('id'));
                    $("#group_course").val($("#group_"+ group_id + " td:eq(7)").data('id'));
                    fillInCourseLevels();
                    $("#group_level").val($("#group_"+ group_id + " td:eq(8)").data('id'));
                    $("#group_session").val($("#group_"+ group_id + " td:eq(9)").html());
                    $("#group_hours").val($("#group_"+ group_id).data('hours'));
                    $("#group_state").val($("#group_"+ group_id + " td:eq(10)").html());
                    $("#group_days").val($("#group_"+ group_id).data('days'));
                    $("#group_time").val($("#group_"+ group_id).data('time'));
                    $("#group_shift").val($("#group_"+ group_id).data('shift')); */
                }
            });

            function DatetimePicker_disableDays() {
                    //week days to be disabled
                    var WeekDays = {
                        'Sunday': 0,
                        'Monday': 1,
                        'Tuesday': 2,
                        'Wednesday': 3,
                        'Thursday': 4,
                        'Friday': 5,
                        'Saturday': 6,
                    };
                    //get the group days
                    var group_days = [];
                    //loop throgh group days rows
                    $("#group_days tr").each(function(i, row){
                        //skip the undefined of the first row
                        if($(this).find("td")[1]){
                            //loop through the cells of the row
                            $(this).find("td").each(function(x){
                                // get only the text of the second cell in the row which is the weekday
                                if(x == 1){
                                    group_days.push($(this).html());
                                }
                            });
                        }
                    });
                    
                    //put the week days that don't exist in the group days into an array so that they get diabled
                    var disabledDays=[];
                    for(var key in WeekDays){
                        if (!group_days.includes(key)){
                            disabledDays.push(WeekDays[key]);
                        }
                    }
                    // change the disabled days in the datepicker
                    $('#timelinedaypicker').datetimepicker('daysOfWeekDisabled', disabledDays);
            }
            
            $(document).ready(function(){
                //{{--############################# <initialize_the_select2> #############################--}}
                $("#dayspicker").select2({
                    theme: 'bootstrap4',
                    placeholder: "Select A Day",
                    allowClear: true
                });
                $("#session_instructor").select2({
                    theme: 'bootstrap4',
                    placeholder: "Select An Instructor",
                    allowClear: true
                });
                $("#group_level").select2({
                    theme: 'bootstrap4',
                    placeholder: "Select A Level",
                    allowClear: true
                });
                //{{--############################# </initialize_the_select2> #############################--}}

                //{{--############################# <initialize_tempusdominus-datetime-picker> #############################--}}
                    $('#timelinedaypicker').datetimepicker({
                        format: 'DD-MMM-YYYY'
                    });
                    DatetimePicker_disableDays();
                    $('#timelinedayfrom').datetimepicker({
                        defaultDate: moment({
                            hour: 12
                        }),
                        format: 'h A'
                    });
                    $('#timelinedayto').datetimepicker({
                        defaultDate: moment({
                            hour: 12
                        }),
                        format: 'h A'
                    });
                //{{--############################# </initialize_tempusdominus-datetime-picker> #############################--}}

                //{{--############################# <tables_options> #############################--}}
                    var group_days = $('#group_days').DataTable({
                        orderCellsTop: true,
                        fixedHeader: true,
                        "searching": false,
                        "order": [[ 1, "asc" ]],
                        autoWidth: false,
                        "columnDefs": [{
                        "targets": [0],
                        "searchable": false,
                        "sortable":false,
                        }]
                    });
                    var table = $('#group_timeline').DataTable({
                        orderCellsTop: true,
                        fixedHeader: true,
                        "searching": false,
                        "order": [[ 1, "asc" ]],
                        autoWidth: false,
                        "columnDefs": [
                            {
                                "targets": [0],
                                "searchable": false,
                                "sortable":false,
                            }
                        ]
                });
                $('#group_timeline thead tr:eq(1) th').each(function(i) {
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

                //add a group day form submit
                $('#add_group_day').submit(function (event) {
                    event.preventDefault();
                    var submitButton = $(this).find( 'button[type=submit], input[type=submit]');
                    var formData = new FormData(this);
                    addGroupDay(submitButton, formData);
                })
                //remove a group day form submit
                $('#deleteGroupDay').submit(function (event) {
                    event.preventDefault();
                    var submitButton = $(this).find( 'button[type=submit], input[type=submit]');
                    var formData = new FormData(this);
                    removeGroupDay(submitButton, formData);
                })
                //remove a group day form submit
                $('#deleteTimelineDay').submit(function (event) {
                    event.preventDefault();
                    var submitButton = $(this).find( 'button[type=submit], input[type=submit]');
                    var formData = new FormData(this);
                    removeGroupTimelineDay(submitButton, formData);
                })
                //auto-generate current level's time line
                $('#autoGenerateTimeline').click(function (event) {
                    autoGenerateTimeline($(this));
                })
                //Add timeline manually
                $('#TimelineDays').submit(function (event) {
                    event.preventDefault();
                    var submitButton = $(this).find( 'button[type=submit], input[type=submit]');
                    var formData = new FormData(this);
                    var formAction = $(this).attr('action');
                    TimelineDay(submitButton, formData, formAction);

                })
            });

            function addGroupDay(submitButton, formData) {
                /* {{--change the text of the submit button--}} */
                submitButton.prop( 'disabled', true );
                var buttonText = submitButton.text();
                submitButton.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span>' );
                //{{--submit day data--}}
                $.ajax({
                    url: "{{route('store.group.day',['group'=>$group->id])}}",
                    type: "post",
                    data: formData,
                    contentType:false,
                    processData:false,
                    success: function (Messages) {
                        for (var key in Messages) {
                            if (key == "success"){//{{--if there is no error--}}
                                toastr.success(Messages[key]);
                                submitButton.prop( 'disabled', false );
                                submitButton.html(buttonText);
                                var dayId = Messages['data']['id'];
                                //add row when creating a new group
                                var table = $("#group_days").DataTable(); 
                                table.row.add( [
                                    '<a href="javascript:void(0)" data-toggle="modal" data-target="#deleteGroupDayModal" data-dayid="'+dayId+'" title="Delete The day"><span class="fa-stack" style="vertical-align: top;"><i class="fas fa-circle fa-stack-2x"></i><i class="fas fa-trash-alt fa-stack-1x"></i></span></a>',
                                    Messages['data']['group_day'],
                                    Messages['data']['time_from'],
                                    Messages['data']['time_to'],
                                    Messages['data']['created_at'],
                                    Messages['data']['creator']['fullname'],
                                    
                                ] ).node().id = 'day_' + dayId;
                                table.draw( false );
                                $("#add_group_day").trigger('reset');
                                $("#dayspicker").val(null).change();
                                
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
                    error:function (Messages) {
                        submitButton.prop( 'disabled', false );
                        submitButton.html(buttonText);
                    }

                });
            }
            function removeGroupDay(submitButton, formData) {
                /* {{--change the text of the submit button--}} */
                submitButton.prop( 'disabled', true );
                var buttonText = submitButton.text();
                var dayId = submitButton.attr('data-day');
                submitButton.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span>' );
                //{{--submit day data--}}
                $.ajax({
                    url: "{{url('/')}}/admincp/groups/{{$group->id}}/days/" + dayId,
                    type: "post",
                    data: formData,
                    contentType:false,
                    processData:false,
                    success: function (Messages) {
                        for (var key in Messages) {
                            if (key == "success"){//{{--if there is no error--}}
                                toastr.success(Messages[key]);
                                submitButton.prop( 'disabled', false );
                                submitButton.html(buttonText);
                                $('#day_' + dayId).fadeOut('slow', function() {
                                    var table = $('#group_days').DataTable();
                                    table.row('#day_' + dayId).remove().draw();
                                });
                                $("#close_deletegroupdaymodal").click();
                            }else if (key == "error") {//{{--if there is a handeled error--}}
                                toastr.error(Messages[key]);
                                submitButton.prop( 'disabled', false );
                                submitButton.html(buttonText);
                            }else{//{{--if there is another validation error or an unhandeled one--}}
                                toastr.error(Messages[key]);
                                submitButton.prop( 'disabled', false );
                                submitButton.html(buttonText);
                            }
                        }
                    },
                    error:function (Messages) {
                        submitButton.prop( 'disabled', false );
                        submitButton.html(buttonText);
                    }

                });
            }
            function removeGroupTimelineDay(submitButton, formData) {
                /* {{--change the text of the submit button--}} */
                submitButton.prop( 'disabled', true );
                var buttonText = submitButton.text();
                var dayId = submitButton.attr('data-day');
                submitButton.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span>' );
                //{{--submit day data--}}
                $.ajax({
                    url: "{{url('/')}}/admincp/groups/{{$group->id}}/timeline/" + dayId,
                    type: "post",
                    data: formData,
                    contentType:false,
                    processData:false,
                    success: function (Messages) {
                        for (var key in Messages) {
                            if (key == "success"){//{{--if there is no error--}}
                                toastr.success(Messages[key]);
                                submitButton.prop( 'disabled', false );
                                submitButton.html(buttonText);
                                $('#timeline_' + dayId).fadeOut('slow', function() {
                                    var table = $('#group_timeline').DataTable();
                                    table.row('#timeline_' + dayId).remove().draw();
                                });
                                $("#close_deletetimelinedaymodal").click();
                            }else if (key == "error") {//{{--if there is a handeled error--}}
                                toastr.error(Messages[key]);
                                submitButton.prop( 'disabled', false );
                                submitButton.html(buttonText);
                            }else{//{{--if there is another validation error or an unhandeled one--}}
                                toastr.error(Messages[key]);
                                submitButton.prop( 'disabled', false );
                                submitButton.html(buttonText);
                            }
                        }
                    },
                    error:function (Messages) {
                        submitButton.prop( 'disabled', false );
                        submitButton.html(buttonText);
                    }

                });
            }
            function autoGenerateTimeline(submitButton) {
                /* {{--change the text of the submit button--}} */
                submitButton.prop( 'disabled', true );
                var buttonText = submitButton.text();
                submitButton.html('Auto-Generate the current level\'s timeline <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span>' );
                //{{--submit day data--}}
                $.ajax({
                    url: "{{route('generate.group.timeline', ['group'=> $group->id])}}",
                    type: "post",
                    data: {"_token": "{{ csrf_token() }}"},
                    success: function (Messages) {
                        
                        for (var key in Messages) {
                            if (key == "success"){//{{--if there is no error--}}
                                toastr.success(Messages[key]);
                                submitButton.prop( 'disabled', false );
                                submitButton.html(buttonText);
                                //add the rows of the timeline days
                                for(var day in Messages['data']){
                                    var dayId   = Messages['data'][day]['id'];
                                    var table   = $("#group_timeline").DataTable(); 
                                    var row     = table.row.add( [
                                        '<a href="javascript:void(0)" data-toggle="modal" data-target="#deleteTimelineDayModal" data-dayid="'+dayId+'" title="Delete The session"><span class="fa-stack" style="vertical-align: top;"><i class="fas fa-circle fa-stack-2x"></i><i class="fas fa-trash-alt fa-stack-1x"></i></span></a> <a data-dayid="'+dayId+'" data-process="edit" data-toggle="modal" data-target="#TimelineDayModal" href="javascript:void(0)" title="Edit The session"><span class="fa-stack" style="vertical-align: top;"><i class="fas fa-circle fa-stack-2x"></i><i  class="fas fa-edit fa-stack-1x"></i></span></a>',
                                        Messages['data'][day]['day'],/* {display: Messages['data'][day]['day'], '@data-sort': Messages['data'][day]['day_timestamp']}, */
                                        Messages['data'][day]['time_from'],
                                        Messages['data'][day]['time_to'],
                                        Messages['data'][day]['level']['name'],
                                        Messages['data'][day]['creator']['fullname'],
                                        Messages['data'][day]['updated_user']['fullname']
                                    ] ).node().id = 'timeline_' + dayId;
                                    table.draw( false );
                                    
                                    //add the class "actionsIcons" to the buttons td for the css styling
                                    $( "#timeline_" + dayId ).find('td').eq(0).addClass('actionsIcons');
                                    $( "#timeline_" + dayId ).find('td').eq(1).attr('data-sort', Messages['data'][day]['day_timestamp']);
                                }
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
                    error:function (Messages) {
                        submitButton.prop( 'disabled', false );
                        submitButton.html(buttonText);
                    }

                });
            }
            
            function TimelineDay(submitButton, formData, formAction) {
                /* {{--change the text of the submit button--}} */
                submitButton.prop( 'disabled', true );
                var buttonText = submitButton.text();
                submitButton.html(buttonText + ' <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span>' );
                //{{--submit day data--}}
                $.ajax({
                    url: formAction,
                    type: "post",
                    data: formData,
                    contentType:false,
                    processData:false,
                    success: function (Messages) {
                        for (var key in Messages) {
                            if (key == "success"){//{{--if there is no error--}}
                                toastr.success(Messages[key]);
                                submitButton.prop( 'disabled', false );
                                submitButton.html(buttonText);
                                var table   = $("#group_timeline").DataTable();
                                var dayId   = Messages['data']['id'];
                                var row     = table.row.add( [
                                    '<a href="javascript:void(0)" data-toggle="modal" data-target="#deleteTimelineDayModal" data-dayid="'+dayId+'" title="Delete The session"><span class="fa-stack" style="vertical-align: top;"><i class="fas fa-circle fa-stack-2x"></i><i class="fas fa-trash-alt fa-stack-1x"></i></span></a> <a data-dayid="'+dayId+'" data-process="edit" data-toggle="modal" data-target="#TimelineDayModal" href="javascript:void(0)" title="Edit The session"><span class="fa-stack" style="vertical-align: top;"><i class="fas fa-circle fa-stack-2x"></i><i  class="fas fa-edit fa-stack-1x"></i></span></a>',
                                    Messages['data']['day'],/* {display: Messages['data']['day'], '@data-sort': Messages['data']['day_timestamp']}, */
                                    Messages['data']['time_from'],
                                    Messages['data']['time_to'],
                                    Messages['data']['level']['name'],
                                    Messages['data']['creator']['fullname'],
                                    Messages['data']['updated_user']['fullname'],
                                ] ).node().id = 'timeline_' + dayId;
                                table.draw( false );
                                //add the data-sort attribute 
                                $( "#timeline_" + dayId ).find('td').eq(1).attr('data-sort', Messages['data']['day_timestamp']);
                                $( "#timeline_" + dayId ).find('td').eq(1).attr('data-sort', Messages['data']['day_timestamp']);

                                //add the class "actionsIcons" to the buttons td for the css styling
                                $( "#timeline_" + dayId ).find('td').eq(0).addClass('actionsIcons');
                                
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
                    error:function (Messages) {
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
