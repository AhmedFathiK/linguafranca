@extends('cp.layouts.adminMaster')
@section('head')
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
</style>
@endsection
@section('content')
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Timeline</h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ url('/') }}/admincp">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{route('view.groups')}}">Groups</a></li>
                        <li class="breadcrumb-item">{{ $group->name }}</li>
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
                                <div class="col-12 col-sm-4">
                                    <div class="form-group">
                                        <label>Group Name</label>
                                        <input class="form-control" value="{{$group->name}}" readonly disabled>
                                    </div>
                                </div>
                                <div class="col-12 col-sm-4">
                                    <div class="form-group">
                                        <label>Description</label>
                                        <input class="form-control" value="{{$group->description}}" readonly disabled>
                                    </div>
                                </div>
                                <div class="col-12 col-sm-4">
                                    <div class="form-group">
                                        <label>Course Name</label>
                                        <input class="form-control" value="{{$group->course->name}}" readonly disabled>
                                    </div>
                                </div>
                                <div class="col-12 col-sm-3">
                                    <div class="form-group">
                                        <label>Capacity</label>
                                        <input class="form-control" value="{{$group->capacity}}" readonly disabled>
                                    </div>
                                </div>
                                <div class="col-12 col-sm-3">
                                    <div class="form-group">
                                        <label>Weekly Hours</label>
                                        <input class="form-control" value="{{$group->all_days_time}}" readonly disabled>
                                    </div>
                                </div>
                                <div class="col-12 col-sm-3">
                                    <div class="form-group">
                                        <label>Level (<abbr title="Taken Sessions">TS</abbr>)</label>
                                        <input class="form-control" value="{{$group->level->name . "( " . $group->session . " )"}}" readonly disabled>
                                    </div>
                                </div>
                                <div class="col-12 col-sm-3">
                                    <div class="form-group">
                                        <label>State</label>
                                        <input class="form-control" value="{{$group->state}}" readonly disabled>
                                    </div>
                                </div>
                                <div class="col-12 col-sm-4">
                                    <div class="form-group">
                                        <label>Instructor</label>
                                        <input class="form-control" value="{{$group->instructor->fullName}}" readonly disabled>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-lg-12 col-xl-12">
                                    <h3>Students</h3>
                                    <div class="table-responsive">
                                        <table id="students" class="table table-bordered table-striped">
                                            <thead>
                                                <tr>
                                                    <th>Student ID</th>
                                                    <th>Name</th>
                                                    <th>Options</th>
                                                    <th>Level</th>
                                                    <th>Max Level</th>
                                                </tr>
                                                <tr>
                                                    <th><button id="reset_table_search" type="button" class="form-control padding-5"><small> Reset</small></button></th>
                                                    <th><input type="text" placeholder = "Search Name" class="form-control padding-5"/></th>
                                                    <th></th>
                                                    <th><input type="text" placeholder = "Search Level" class="form-control padding-5"/></th>
                                                    <th><input type="text" placeholder = "Search Max Level" class="form-control padding-5"/></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                
                                            </tbody>
                                            <tfoot>
                                                <tr>
                                                    <th>Student ID</th>
                                                    <th>Name</th>
                                                    <th>Options</th>
                                                    <th>Level</th>
                                                    <th>Max Level</th>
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
        </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
@endsection

@section('js-codes')
        <script>
 
            $(document).ready(function(){

                //{{--############################# <tables_options> #############################--}}
                    var table = $('#students').DataTable({
                        orderCellsTop: true,
                        "processing": true,
                        "lengthMenu": [[10,20,50,100,-1], ["10", "20", "50", "100", "All"]],
                        fixedHeader: true,
                        "searching": true,
                        "order": [[ 0, "asc" ]],
                        autoWidth: false,
                        ajax:{
                            url:"{{route('show.group.info.ajax', ['group'=> $group->id])}}",
                            dataSrc: "",
                            type:"POST",
                            data:{
                                "_token": "{{csrf_token()}}"
                            }
                        },
                        "columns":[{
                                data: 'user_id',
                                title: 'Student ID',
                            },{
                                data: 'student',
                                title: 'Name',
                                render: function (data, type, row) {
                                    return "<a title = 'Show Student Report' href='"+data['reports_link']+"'>"+ data['fullname'] +"</a>";
                                }
                            },
                            {
                                data: 'student',
                                title: 'Options',
                                render: function (data, type, row) {
                                    return "<a href='"+data['options_link']+"'>Options</a>";
                                }
                            },
                            {
                                data: 'level.name',
                                title: 'Level',
                            },
                            {
                                data: 'max_level.name',
                                title: 'Max Level',
                            },
                            
                        ]
                    });
                    $('#students thead tr:eq(1) th').each(function(i) {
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
