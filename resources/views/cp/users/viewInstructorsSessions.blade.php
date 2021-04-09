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
                                    <button id="unfilterbtn" class="btn btn-primary">Reset</button>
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
                                                <select id="search_instructor" class="form-control selectpicker">
                                                    <option></option>
                                                    @foreach ($instructors_with_sessions as $instructor)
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
                                                <Label for="hours">Net Hours</Label>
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
            //{{--############################# <table_filter> #############################--}}
                $(document).on('click','#filterbtn', function (event) {
                    $('#sessions').DataTable().ajax.url("http://linguafranca.local:443/admincp/users/instructors/sessions/ajax/" + $("#input_filter_from").val() + "/" + $("#input_filter_to").val()).load();
                });
                $(document).on('click','#unfilterbtn', function (event) {
                    $('#sessions').DataTable().ajax.url("http://linguafranca.local:443/admincp/users/instructors/sessions/ajax/").load();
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
                    $(row).attr( 'data-group', data['group_id'] );
                    $(row).attr( 'data-group_name', data['group']['name'] );
                    $(row).attr( 'data-instructor', data['instructor_id'] );
                    $(row).attr( 'data-hours', data['net_hours'] );
                    $(row).attr( 'data-deductedminutes', data['deducted_minutes'] );
                    $(row).attr( 'data-day', data['day'] );
                    $(row).attr( 'data-notes', data['notes'] );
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
