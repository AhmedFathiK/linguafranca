@extends('layouts.admin-master',['datatable' => true, 'datepicker'=> true])
@section('css')
    <style>
        .actionsIcons{
            max-width: 77.500px;
            padding: 5px !important;
        }
    </style>
@endsection
@section('page-header')
<div class="breadcrumb-header justify-content-between">
    <div class="my-auto">
        <div class="d-flex">
            <h4 class="content-title mb-0 my-auto">Instructors</h4><span class="text-muted mt-1 tx-13 mx-2 mb-0">/ Sessions</span>
        </div>
    </div>
    <div class="d-flex my-xl-auto right-content">
        <div class="pr-1 mb-3 mb-xl-0">
            <a type="button" id="show_filter" data-toggle="collapse" href="#table_date_filter" class="btn btn-info  btn-icon mr-2"><i class="mdi mdi-filter-variant"></i></a>
        </div>
        <div class="pr-1 mb-3 mb-xl-0">
            <button type="button" id="refresh_table" class="btn btn-warning  btn-icon mr-2"><i class="mdi mdi-refresh"></i></button>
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
                    <div class="card-header pb-0">
                        <div class="containter">
                            <div class="row collapse"  id="table_date_filter">
                                <div class="col-12 col-lg-5 pb-3">
                                    <div class="input-group date" id="filter_from" data-target-input="nearest">
                                        <div class="input-group-prepend" data-target="#filter_from" data-toggle="datetimepicker">
                                            <div class="input-group-text">From:</div>
                                        </div>
                                        <input id="input_filter_from" name="from" type="text" class="form-control datetimepicker-input" data-target="#filter_from"/>
                                        <div class="input-group-append" data-target="#filter_from" data-toggle="datetimepicker">
                                            <div class="input-group-text"><i class="fa fa-clock"></i></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12  col-lg-5  pb-3">
                                        <div class="input-group date" id="filter_to" data-target-input="nearest">
                                            <div class="input-group-prepend" data-target="#filter_from" data-toggle="datetimepicker">
                                                <div class="input-group-text">To:</div>
                                            </div>
                                            <input id="input_filter_to" name="to" type="text" class="form-control datetimepicker-input" data-target="#filter_to"/>
                                            <div class="input-group-append" data-target="#filter_to" data-toggle="datetimepicker">
                                                <div class="input-group-text"><i class="fa fa-clock"></i></div>
                                            </div>
                                        </div>
                                </div>
                                <div class="col-12 col-lg-2 d-flex justify-content-end justify-content-lg-start">
                                    <div class="pr-1 mb-3 mb-xl-0">
                                        <button id="filterbtn" class="btn btn-secondary btn-icon"><i class="fas fa-filter"></i></button>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12 mb-3">
                                    <div class="table-buttons"></div>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                    <!-- /.card-header -->
                    <div class="card-body table-responsive pt-0">
                        <table id="sessions" class="table table-bordered table-striped text-center">
                            <thead>
                                <tr>
                                    <th></th>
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
                                    <th></th>
                                    <form>
                                        @if ($hasAbility['edit_instructors_sessions'])
                                            <th class="padding-10"><input id="reset_table_search" type="button" class="form-control" value="Reset"></th>
                                        @endif
                                        <th class="searchable padding-10">
                                            <select id="search_instructor" class="form-control selectpicker">
                                                <option></option>
                                                @foreach ($instructors_with_sessions as $instructor)
                                                    <option value="{{$instructor->fullName}}">{{$instructor->fullName}}</option>
                                                @endforeach
                                            </select>
                                        </th>
                                        <th class="searchable padding-10">
                                            <select id="search_group" class="selectpicker">
                                                <option></option>
                                                @foreach ($groups as $group)
                                                    <option value="{{$group->name}}">{{$group->name}}</option>
                                                @endforeach
                                            </select>
                                        </th>
                                        <th class="searchable padding-10"><input class="form-control" placeholder="Search Day" type="text"></th>
                                        <th class="searchable padding-10"><input class="form-control" placeholder="Search No of Hours" type="number" min="1"></th>
                                        <th class="searchable padding-10"><input class="form-control" placeholder="Search Deducted Minutes" type="number" min="1"></th>
                                        <th class="searchable padding-10"><input class="form-control" placeholder="Search Net Hours" type="number" min="1"></th>
                                        <th class="searchable padding-10"><input class="form-control" placeholder="Search Notes" type="text"></th>
                                        <th class="searchable padding-10">
                                            <select id="search_updated_user" class="form-control selectpicker">
                                                <option></option>
                                                @foreach ($updated_by_users as $employee)
                                                    <option value="{{makeFullName($employee->updated_user)}}">{{makeFullName($employee->updated_user)}}</option>
                                                @endforeach
                                            </select>
                                        </th>
                                    </form>
                                </tr>
                            </thead>
                            <tbody>
                                
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th></th>
                                    @if ($hasAbility['edit_instructors_sessions'])
                                        <th class="actionsIcons"></th>
                                    @endif
                                    <th></th>
                                    <th></th>
                                    <th>Total</th>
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

        @if ($hasAbility['edit_instructors_sessions'])
            <div class="modal fade" id="sessionModal" tabindex="-1" role="dialog" aria-hidden="true">
                <form  id="session" action="" method="post">
                    @method('PATCH')
                    @csrf
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="sessionModalLabel">Edit a session</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="container-fluid">
                                    <div class="row">
                                        <div class="col-12 form-group">
                                            <Label for="session_instructor">Instructor</Label>
                                            <select name="session_instructor" id="session_instructor" required="required" class="form-control">
                                                <option label="Select An Instructor"></option>
                                                @foreach ($instructors as $instructor)
                                                    <option value="{{$instructor->id}}">{{$instructor->FullName}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-12 form-group">
                                            <Label>Day</Label>
                                            <span id="session_day_modal_label" class="form-control"></span>
                                        </div>
                                        <div class="col-12 form-group">
                                            <Label>Group</Label>
                                            <span id="group_name_modal_label" class="form-control"></span>
                                        </div>
                                        <div class="col-12 form-group">
                                            <Label for="hours">Hours</Label>
                                            <input type="number" name="hours" id="hours" value="0" min="0" required="required" class="form-control">
                                        </div>
                                        <div class="col-12 form-group" id="groupSessionField">
                                            <Label for="deducted_minutes">Deducted Minutes</Label>
                                            <input type="number" name="deducted_minutes" id="deducted_minutes" value="0" min="0" required="required" class="form-control">
                                        </div>
                                        <div class="col-12 form-group" id="groupSessionField">
                                            <Label for="session_notes">Notes:</Label>
                                            <textarea name="session_notes" id="session_notes" maxlength="200" class="form-control"></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button id="closeModal" type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                <button id="submit" type="submit" class="btn btn-success" onclick="">Update</button>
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
        $(document).ready(function(){
            @if($hasAbility['edit_instructors_sessions'])
            // modal of adding and editing a group
            $(document).on('show.bs.modal','#sessionModal', function (event) {
                var button = $(event.relatedTarget); // Button that triggered the modal
                var session_id = button.data('sessionid'); // Extract info from data-* attributes
                var group_id = $("#session_" + session_id).data('group');
                var group_name = $("#session_" + session_id).data('group_name');
                var instructor_id = $("#session_" + session_id).data('instructor');
                var hours = $("#session_" + session_id).data('hours');
                var notes = $("#session_" + session_id).data('notes');
                var deducted_minutes = $("#session_" + session_id).data('deductedminutes');
                var day = $("#session_" + session_id).data('day');
                var modal = $(this);
                modal.find('form').attr('action', '/admincp/users/instructors/sessions/group/' + group_id + '/session/' + session_id);
                $("#session_instructor").val(instructor_id);
                $("#hours").val(hours);
                $("#session_notes").val(notes);
                $("#deducted_minutes").val(deducted_minutes);
                $("#session_day_modal_label").html(day);
                $("#group_name_modal_label").html(group_name);
                
            });
            @endif

            //{{--############################# <initialize_tempusdominus-datetime-picker> #############################--}}
               
                $('#filter_from').datetimepicker({
                    format: 'YYYY-MM-DD',
                    date: moment()
                });
                $('#filter_to').datetimepicker({
                    format: 'YYYY-MM-DD',
                    date: moment(),
                    allowInputToggle:true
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
                                $("#sessions").DataTable().ajax.reload(null, false);
                                $("#closeModal").click();
                            }else if (key == "error") {
                                toastr.error(Messages[key]);
                                submitButton.prop( 'disabled', false );
                                submitButton.html(buttonText);
                            }else if(key != "success" && key != "error"){
                                toastr.error(Messages[key]);
                                submitButton.prop( 'disabled', false );
                                submitButton.html(buttonText);
                            }
                        }
                    },
                    error: function () {
                        submitButton.prop( 'disabled', false );
                        submitButton.html("Create" );
                        toastr.error("Failed to create the session.");
                    }

                });
            })

            //{{--############################# <tables_options> #############################--}}
                var table = $('#sessions').DataTable({
                    orderCellsTop: true,
                    "processing": true,
                    pageLength: 20,
                    "lengthMenu": [[10,20,50,100,-1], ["10", "20", "50", "100", "All"]],
                    fixedHeader: true,
                    "searching": true,
                    "order": [[ 1, "asc" ]],
                    autoWidth: false,
                    ajax:{
                        url:"{{route('view.instructors.sessions.ajax')}}",
                        dataSrc: "",
                        type:"POST",
                        data: {
                            "_token": "{{csrf_token()}}"
                        }
                    },
                        responsive: {
                            details: {
                                type: 'column'
                            }
                    },
                    "createdRow": function( row, data, dataIndex ) {
                        $(row).attr( 'id', "session_" + data['id'] );
                        $(row).attr( 'data-group', data['group_id'] );
                        $(row).attr( 'data-group_name', data['group']['name'] );
                        $(row).attr( 'data-instructor', data['instructor_id'] );
                        $(row).attr( 'data-hours', data['hours'] );
                        $(row).attr( 'data-deductedminutes', data['deducted_minutes'] );
                        $(row).attr( 'data-day', data['day'] );
                        $(row).attr( 'data-notes', data['notes'] );
                    },
                    "columns":[{
                                data: 'id',
                                render: function(data, type, row) {
                                    return "";
                                }
                            },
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
                            "targets": [7,8],
                            "visible": false,
                        }
                        
                    ],
                    buttons: ["pdf", "print", "colvis"],
                    "initComplete": function() {
                        $(".table-buttons").append(table.buttons().container());
                    },
                    drawCallback: function (settings ) {
                        var api = this.api();
                        $("#hours_sum").html(
                            api.column( 5, {page:'current'} ).data().sum()
                        );
                        $("#deducted_minutes_sum").html(
                            api.column( 6, {page:'current'} ).data().sum()
                        );
                        $("#net_hours_sum").html(
                            api.column( 7, {page:'current'} ).data().sum()
                        );
                        //this is to hide the first column of datatable-responsive when 
                        $("#sessions thead tr:eq(1) th").each(function( index ){
                            $(this).attr("style",$("#sessions thead tr:eq(0)").find("th:eq("+index+")").attr("style"));
                        })
                    }
                });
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
                
                //hide search header row columns on resize
                table.on( 'responsive-resize', function ( e, datatable, columns ) {
                    var count = columns.reduce( function (a, b, index) {
                    $("#sessions thead tr:eq(1) th:eq("+index+")").attr("style",$("#sessions thead tr:eq(1)").prev().find("th:eq("+index+")").attr("style"));
                    return b === false ? a+1 : a;
                    }, 0 );
                } );

                //refresh ajax and reset table filters
                $(document).on("click", "#refresh_table", function () {
                    $('.dataTable thead select').val(null).trigger("change");
                    $('.searchable input').val(null).trigger("change");
                    table.column('').search('').ajax.url("{{route('view.instructors.sessions.ajax')}}").load();
                    $('#filter_from').datetimepicker('date', moment());
                    $('#filter_to').datetimepicker('date', moment());
                })
                //reset table thead search inputs
                $("#reset_table_search").click(function(){
                    $('.dataTable thead select2').val(null).trigger("change");
                    $('.searchable input').val(null).trigger("change");
                });
                //filter the table by date range
                $(document).on('click','#filterbtn', function (event) {
                    $('#sessions').DataTable().ajax.url("/admincp/users/instructors/sessions/" + $("#input_filter_from").val() + "/" + $("#input_filter_to").val()).load();
                });
            //{{--############################# </tables_options> #############################--}}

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
