@extends('cp.layouts.adminMaster')
@section('head')
    <style>
        .actionsIcons {
            max-width: 77.500px;
            padding: 5px !important;
        }

        .fa-stack {
            margin: 2px -5px;

        }

        .fa-stack .fas.fa-stack-1x {
            color: #363636;
        }

        .fa-stack .fas.fa-circle {
            color: rgb(148, 165, 182);
        }

        .fa-stack:hover .fas.fa-circle {
            color: lightslategray;
        }

        .fa-stack:hover .fas.fa-stack-1x {
            color: white;
        }

        td {
            text-align: center;
        }

        .attended-btn,
        .absent-btn,
        .apologized-btn {
            width: 42px;
            height: 38px;
        }

    </style>
@endsection
@section('content')
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Groups Attendance</h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ url('/') }}/admincp">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('view.groups') }}">Groups</a></li>
                        <li class="breadcrumb-item active">Attendance</li>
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
                            <h3 class="card-title">Attendance</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body table-responsive">
                            <div class="row">
                                <div class="col-4">
                                    <div class="form-group">
                                        <label>Pick a course group</label>
                                        <select class="form-control" id="course_group">
                                            <option label="Select A Group"></option>
                                            @if($group)
                                                <option value="{{ $group->id }}">{{ $group->name }}</option>
                                            @endif
                                        </select>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="form-group">
                                        <label>Generate Attendance On:</label>
                                        <div class="input-group date" id="attendance_date" data-target-input="nearest">
                                            <input id="attendance_date_input" name="date" type="text" class="form-control datetimepicker-input"  data-target="#attendance_date" data-toggle="datetimepicker" readonly="readonly"/>
                                            <div class="input-group-append" data-target="#attendance_date" data-toggle="datetimepicker">
                                                <div class="input-group-text"><i class="fa fa-clock"></i></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <button id="generate_attendance" onclick="generateAttendance()" class="btn btn-primary margin-top-30">Generate Attendance</button>
                                </div>
                            </div>
                            <h3 class="row group-related-field">Group Information</h3>
                            <div class="row group-related-field">
                                <div class="col-5">
                                    <div class="form-group">
                                        <div class="input-group date" id="filter_date" data-target-input="nearest">
                                            <label class="margin-top-5"> Get Attendance by date: &nbsp;</label>
                                            <input id="input_filter_date" name="date" type="text" class="form-control datetimepicker-input" data-target="#filter_date"  data-toggle="datetimepicker"/>
                                            <div class="input-group-append" data-target="#filter_date" data-toggle="datetimepicker">
                                                <div class="input-group-text"><i class="fa fa-clock"></i></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-2">
                                    <button id="filterbtn" class="btn btn-primary">Filter</button>
                                    <button id="unfilterbtn" class="btn btn-primary">Today</button>
                                </div>
                            </div>
                            
                            <div class="row group-related-field">
                                <div class="col-6">
                                    <div class="form-group">
                                        <label>Instructor</label>
                                        @if($group)
                                            <input id="instructor_name" class="form-control" value="{{makeFullName($group->instructor)}}" readonly disabled>
                                        @else
                                            <input id="instructor_name" class="form-control" value="" readonly disabled>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <label>Days</label>
                                        @if($group)
                                            <input id="days_names" class="form-control" value="{{$group->days_names}}" readonly disabled>
                                        @else
                                            <input id="days_names" class="form-control" value="" readonly disabled>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="form-group">
                                        <label>State</label>
                                        @if($group)
                                            <input id="state" class="form-control" value="{{$group->state}}" readonly disabled>
                                        @else
                                            <input id="state" class="form-control" value="" readonly disabled>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="form-group">
                                        <label>Level</label>
                                        @if($group)
                                            <input id="level" class="form-control" value="{{$group->level->name}}" readonly disabled>
                                        @else
                                            <input id="level" class="form-control" value="" readonly disabled>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="form-group">
                                        <label>Taken Sessions : <small>Including Today's session if existed</small></label>
                                        @if($group)
                                            <input id="group_session" class="form-control" value="{{$group->session}}" readonly disabled>
                                        @else
                                            <input id="group_session" class="form-control" value="" readonly disabled>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="row group-related-field">
                                <table id="group_users" class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th style="width: 30%;">Student Name</th>
                                            <th>Attendance</th>
                                            <th>Absent</th>
                                            <th>Apologized</th>
                                            <th>Books</th>
                                            <th>Exams</th>
                                            <th>Note</th>
                                            <th>Alerts</th>
                                            @if ($hasAbility['take_groups_attendance'])
                                                <th class="actionsIcons" style="width: 20%;">Actions</th>
                                            @endif
                                        </tr>
                                        <tr>
                                            <th class="searchable"><input class="form-control" placeholder="Search Day"
                                                    type="text"></th>
                                            <th class="searchable">
                                                <select class="selectpicker">
                                                    <option value="">Select A State</option>
                                                    <option value="Attended">Attended</option>
                                                    <option value="Absent">Absent</option>
                                                    <option value="Apologized">Apologized</option>
                                                </select>
                                            </th>
                                            <th class="searchable"><input class="form-control" placeholder="Search Absent"
                                                    type="text"></th>
                                            <th class="searchable"><input class="form-control" placeholder="Search Apologized"
                                                    type="text"></th>
                                            <th class="searchable"><input class="form-control" placeholder="Search Books"
                                                    type="text"></th>
                                            <th class="searchable"><input class="form-control" placeholder="Search Exams"
                                                    type="text"></th>
                                            <th class="searchable"><input class="form-control" placeholder="Search Note"
                                                    type="text"></th>
                                            <th class="searchable"></th>
                                            <th><button id="reset_table_search" type="button"
                                                    class="form-control padding-5"><small> Reset</small></button></th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th>Student Name</th>
                                            <th>Attendance</th>
                                            <th>Absent</th>
                                            <th>Apologized</th>
                                            <th>Books</th>
                                            <th>Exams</th>
                                            <th>Note</th>
                                            <th>Alerts</th>
                                            @if ($hasAbility['take_groups_attendance'])
                                                <th class="actionsIcons">Actions</th>
                                            @endif
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                        <!-- /.card-body -->
                    </div>
                    <!-- /.card -->
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
@endsection
@section('js-codes')
    <script>
        $('#deleteModal').on('show.bs.modal', function(event) {
            var button = $(event.relatedTarget) // Button that triggered the modal
            var user_id = button.data('userid') // Extract info from data-* attributes
            // If necessary, you could initiate an AJAX request here (and then do the updating in a callback).
            // Update the modal's content. We'll use jQuery here, but you could use a data binding library or other methods instead.
            var modal = $(this)
            modal.find('.modal-footer #user_id').val(user_id)
            modal.find('form').attr('action', '/admincp/users/' + user_id)
        });

        $(document).ready(function() {
            @if(!$group)
                $(".group-related-field").hide();
            @endif
            //{{-- ############################# <initialize_the_select2> ############################# --}}
                $("#course_group").select2({
                    theme: 'bootstrap4',
                    placeholder: "Select A Group",
                    allowClear: true,
                    ajax: {
                        url: function (params) {
                            return '{{ route("search.groups.or.get.today.groups") }}/' + params.term;
                        },
                        type:"post",
                        data:{"_token":"{{csrf_token()}}"},
                        processResults:function(response){
                            return {results: response}
                        }
                    }
                });
                
                $('#course_group').on('select2:select', function (e) {
                    var data = e.params.data;
                    $("#instructor_name").val(data["instructor"]);
                    $("#days_names").val(data["days"]);
                    $("#state").val(data["state"]);
                    $("#level").val(data["level"]);
                    $("#group_session").val(data["session"]);

                    $('#filter_date').datetimepicker('enabledDates', data["generated_sessions"])
                    $('#attendance_date').datetimepicker('enabledDates', data["generated_sessions"])

                    //{{--change url--}}
                    window.history.replaceState('', '{{$site_settings->name}}' + ' | ' + data["text"] + "Options" , '/admincp/groups/'+ data['id'] +'/attendance');
                    //{{--load today's attensance of selected group--}}
                    $('#group_users').DataTable().ajax.url("/admincp/groups/" + $('#course_group').val() + "/attendance/ajax/").load();
                    $(".group-related-field").show();
                });
                $('#course_group').on('select2:clear', function (e) {
                    var data = e.params.data;
                    $("#instructor_name").val("");
                    $("#days_names").val("");
                    $("#state").val("");
                    $("#level").val("");
                    $("#group_session").val("");
                    window.history.replaceState('', '{{$site_settings->name}}' + ' | ' + "Groups Attendance" , '{{route("show.groups.attendance", ["ajax"=> null])}}');
                    $('#group_users').DataTable().ajax.url("{{route('post.empty.array')}}").load();
                    $(".group-related-field").hide();
                });
                @if($group)
                    $('#course_group').val("{{$group->id}}").trigger("change");
                @endif
            //{{-- ############################# </initialize_the_select2> ############################# --}}
            
            //{{--############################# <initialize_tempusdominus-datetime-picker> #############################--}}
                
                $('#filter_date').datetimepicker({
                    format: 'YYYY-MM-DD',
                    @if($group)
                        enabledDates: {!!json_encode($generated_sessions)!!}
                    @endif
                });
                $('#attendance_date').datetimepicker({
                    format: 'YYYY-MM-DD',
                    @if($group)
                        enabledDates: {!!json_encode($generated_sessions)!!}
                    @endif
                });
            //{{--############################# </initialize_tempusdominus-datetime-picker> #############################--}}


            //{{-- ############################# <tables_options> ############################# --}}
                var table = $('#group_users').DataTable({
                    orderCellsTop: true,
                    "processing": true,
                    "lengthMenu": [
                        [10, 20, 50, 100, -1],
                        ["10", "20", "50", "100", "All"]
                    ],
                    fixedHeader: true,
                    "searching": true,
                    "order": [
                        [1, "asc"]
                    ],
                    autoWidth: false,
                    ajax: {
                        url: "{{route('show.groups.attendance', ['ajax'=> 'ajax'])}}",
                        dataSrc: "",
                        type: "get"
                    },
                    "createdRow": function(row, data, dataIndex) {
                            
                    },
                    "columns": [{
                            data: 'course_user.student.fullName',
                            title: 'Student Name'
                        },
                        {
                            data: 'state',
                            render: function(data, type, row) {
                                var buttons = ''
                                if(data == 'Absent'){
                                    buttons = '<span style="font-size:18px; padding:10px;" class="badge badge-danger rounded-button">Absent</span>';
                                }
                                if(data == 'Apologized'){
                                    buttons = '<span style="font-size:18px; padding:10px;" class="badge badge-warning rounded-button">Apologized</span>';
                                }
                                if(data == 'Attended'){
                                    buttons = '<span style="font-size:18px; padding:10px;" class="badge badge-success rounded-button">Attended</span>';
                                }
                                return buttons;
                            },
                            title: 'Attendance'
                        },
                        {
                            data: 'course_user.absence_times',
                            title: 'Absent'
                        },
                        {
                            data: 'course_user.apology_times',
                            title: 'Apologized'
                        },
                        {
                            data: 'id',
                            render: function(data, type, row) {
                                var buttons = 'Soon'
                                return buttons;
                            },
                            title: 'Books'
                        },
                        {
                            data: 'id',
                            render: function(data, type, row) {
                                var buttons = 'Soon'
                                return buttons;
                            },
                            title: 'Exams'
                        },
                        {
                            data: 'note',
                            title: 'Note'
                        },
                        {
                            data: 'id',
                            render: function(data, type, row) {
                                var buttons = 'Soon'
                                return buttons;
                            },
                            title: 'Alerts'
                        },
                        @if ($hasAbility['take_groups_attendance'])
                            {
                            data: 'id',
                            render: function ( data, type, row ) {
                            var buttons = ''+
                            '<div class="btn-group" role="group" aria-label="Basic example">'+
                                '<button onclick="takeAttendance($(this))" data-attendance="'+data+'" data-state="Attended" type="button" class="btn btn-success"><i class="fas fa-check"></i></button>'+
                                '<button onclick="takeAttendance($(this))" data-attendance="'+data+'" data-state="Apologized" type="button" class="btn btn-warning"><i class="fas fa-phone-alt"></i></button>'+
                                '<button onclick="takeAttendance($(this))" data-attendance="'+data+'" data-state="Absent" type="button" class="btn btn-danger"><i class="fas fa-times"></i></button>'+
                            '</div>';
                            return buttons;
                            },
                            title: 'Actions'
                            },
                        @endif
                    ]
                });
                $('#group_users thead tr:eq(1) th').each(function(i) {
                    $(this).css({
                        "text-align": "center",
                        "padding": "12px"
                    });

                    $('input, select', this).on('keyup change', function() {
                        if (table.column(i).search() !== this.value) {
                            table
                                .column(i)
                                .search(this.value)
                                .draw();
                        }
                    });
                });
            //{{-- ############################# </tables_options> ############################# --}}
            
        });

        function takeAttendance(button) {
            button.prop('disabled', true);
            var buttonText = button.html();
            button.html(
                '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span>'
                );
            $.ajax({
                url: "/admincp/groups/" + $('#course_group').val() + "/attendance/" + button.data('attendance') + "/" + button.data('state'),
                type: "post",
                data: {
                    "_token": "{{ csrf_token() }}",
                    "_method": "patch"
                },
                success: function(Messages) {
                    for (var key in Messages) {
                        if (key == "success") { //{{-- if there is no error --}}
                            toastr.success(Messages[key]);
                            button.prop('disabled', false);
                            button.html(buttonText);
                            $('#group_users').DataTable().ajax.reload(null, false);
                        } else if (key == "error") { //{{-- if there is a handeled error --}}
                            toastr.error(Messages[key]);
                            button.prop('disabled', false);
                            button.html(buttonText);
                        } else if (key == "info") { //{{-- if there is a handeled error --}}
                            toastr.info(Messages[key]);
                            button.prop('disabled', false);
                            button.html(buttonText);
                        } else if (key != "success" && key != "error" && key != "warning" && key != "data") { //{{-- if there is another validation error or an unhandeled one --}}
                            toastr.error(Messages[key]);
                            button.prop('disabled', false);
                            button.html(buttonText);
                        }
                    }
                },
                error: function (Messages) {
                    toastr.error("Failed to take the attendance");
                    button.prop('disabled', false);
                    button.html(buttonText);
                }
            })
        }

        function generateAttendance() {
            if($('#course_group').val() == ""){
                return toastr.error("Please pick up a group.")
            }
            //to avoid empty date input
            $("#attendance_date_input").click();
            $("#attendance_date_input").click();
            //change submit button text for loading
            var submitButton = $("#generate_attendance");
            submitButton.prop('disabled', true);
            var buttonText = submitButton.text();
            submitButton.html(
                '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span>'
                );
            $.ajax({
                type: "POST",
                url: "/admincp/groups/" + $('#course_group').val() + "/attendance/generate/" + $("#attendance_date").datetimepicker('date').format('YYYY-MM-DD'),
                data: {
                    "_token": "{{ csrf_token() }}"
                },
                success: function(Messages) {
                    for (var key in Messages) {
                        if (key == "success") { //{{-- if there is no error --}}
                            toastr.success(Messages[key]);
                            submitButton.prop('disabled', false);
                            submitButton.html(buttonText);
                            $('#group_users').DataTable().ajax.reload(null, false);
                            var group_id = $('#course_group').val();
                            var attendance_date = $("#attendance_date").datetimepicker('date').format('YYYY-MM-DD');
                            $('#group_users').DataTable().ajax.url("/admincp/groups/" + group_id + "/attendance/ajax/"  + attendance_date).load();
                            $('#filter_date').datetimepicker('date', moment(attendance_date, 'YYYY-MM-DD') );
                        } else if (key == "error") { //{{-- if there is a handeled error --}}
                            toastr.error(Messages[key]);
                            submitButton.prop('disabled', false);
                            submitButton.html(buttonText);
                        } else if (key != "success" && key != "error" && key !=
                            "data") { //{{-- if there is another validation error or an unhandeled one --}}
                            toastr.error(Messages[key]);
                            submitButton.prop('disabled', false);
                            submitButton.html(buttonText);
                        }
                    }
                },
                error: function () {
                    toastr.error("Failed to generate the attendance.");
                    submitButton.prop('disabled', false);
                    submitButton.html(buttonText);
                }
            })
        }
        //{{--############################# <table_filter> #############################--}}
            $(document).on('click','#filterbtn', function (event) {
                $('#group_users').DataTable().ajax.url("/admincp/groups/" + $('#course_group').val() + "/attendance/ajax/"  + $("#input_filter_date").val()).load();
            });
            $(document).on('click','#unfilterbtn', function (event) {
                $('#group_users').DataTable().ajax.url("/admincp/groups/" + $('#course_group').val() + "/attendance/ajax/").load();
            });
        //{{--############################# </table_filter> #############################--}}
        
    </script>
@endsection
{{-- @section('body-classes',
    'dark-mode => this is to activate dark mode
layout-navbar-fixed => this is to make the upper navbar fixed
sidebar-mini-xs => this is to prevent the sidebar from hiding on small screens
',) --}}
{{-- <!-- sidebar options -->
@section('sidebar-classes',
    '
nav-child-indent => this puts indentation to a child <li> in the sidebar, however,
    if collapse is enebled so this is useless as it gets reset every collapse.
    nav-flat => These two classes make different background-colors to the children
<li></li>
nav-legacy
',)
<!-- /.sidebar options --> --}}
