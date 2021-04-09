@extends('cp.layouts.adminMaster')
@section('head')
    <style>
        .actionsIcons {
            text-align: center;
            min-width: 140px;
        }

        td {
            text-align: center;

        }

        ul {
            padding: 0;
            margin: 0;
        }

        li.permisions {
            background-color: #2f2f2f;
            color: white;
            border-radius: 10px;
            padding: 0px 3px;
            box-sizing: border-box;
            display: inline-block;
            margin: 1px;
        }

    </style>
@endsection
@section('content')
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Groups Students</h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ url('/') }}/admincp">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{route('view.users')}}">Users</a></li>
                        <li class="breadcrumb-item"><a href="{{route('view.users', ['type'=>'students'])}}">Students</a></li>
                        <li class="breadcrumb-item"><a href="{{route('view.groups')}}">Groups</a></li>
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
                            <h3 class="card-title">Group Users</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body table-responsive">
                            <h3>Group Information</h3>
                            <div class="row">
                                <div class="col-6">
                                    <div class="form-group">
                                        <label>Pick a course group</label>
                                        <select class="form-control" id="course_group">
                                            <option label="Select A Group"></option>
                                            @foreach ($groups as $todays_group)
                                                <option value="{{$todays_group->id}}" value="{{$todays_group->name}}"></option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <button class="btn btn-primary margin-top-30">Generate Attendance</button>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <label>Instructor</label>
                                        <input class="form-control" value="{{makeFullName($group->instructor)}}" readonly disabled>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <label>Days</label>
                                        <input class="form-control" value="{{$group->days_names}}" readonly disabled>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="form-group">
                                        <label>State</label>
                                        <input class="form-control" value="{{$group->state}}" readonly disabled>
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
                                        <label>Weekly Hours</label>
                                        <input class="form-control" value="{{$group->all_days_time}}" readonly disabled>
                                    </div>
                                </div>
                            </div>
                            <table id="group_users" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>Student Name</th>
                                        <th>Attendance</th>
                                        <th>Absent</th>
                                        <th>Apologized</th>
                                        <th>Books</th>
                                        <th>Exams</th>
                                        <th>Note</th>
                                        <th>Alerts</th>
                                        <th class="actionsIcons">Actions</th>
                                    </tr>
                                    <tr>
                                        <th class="searchable"><input class="form-control" placeholder="Search Day" type="text"></th>
                                        <th class="searchable">
                                            <select class="selectpicker">
                                                <option label="Select"></option>
                                            </select>
                                        </th>
                                        <th class="searchable"><input class="form-control" placeholder="Search Absent" type="text"></th>
                                        <th class="searchable"><input class="form-control" placeholder="Search Apologized" type="text"></th>
                                        <th class="searchable"><input class="form-control" placeholder="Search Books" type="text"></th>
                                        <th class="searchable"><input class="form-control" placeholder="Search Exams" type="text"></th>
                                        <th class="searchable"><input class="form-control" placeholder="Search Note" type="text"></th>
                                        <th class="searchable"></th>
                                        <th><button id="reset_table_search" type="button" class="form-control padding-5"><small> Reset</small></button></th>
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
                                        <th class="actionsIcons">Actions</th>
                                    </tr>
                                </tfoot>
                            </table>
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

            $(document).ready(function(){
                //{{--############################# <initialize_the_select2> #############################--}}
                $("#course_group").select2({
                    theme: 'bootstrap4',
                    placeholder: "Select A Group",
                    allowClear: true
                });
                //{{--############################# </initialize_the_select2> #############################--}}

                //{{--############################# <tables_options> #############################--}}
                    var table = $('#group_users').DataTable({
                        orderCellsTop: true,
                        "processing": true,
                        "lengthMenu": [[10,20,50,100,-1], ["10", "20", "50", "100", "All"]],
                        fixedHeader: true,
                        "searching": true,
                        "order": [[ 1, "asc" ]],
                        autoWidth: false
                });
                $('#group_students thead tr:eq(1) th').each(function(i) {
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
