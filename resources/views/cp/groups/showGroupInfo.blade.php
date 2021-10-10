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
</style>
@endsection

@section('page-header')
<div class="breadcrumb-header justify-content-between">
    <div class="my-auto">
        <div class="d-flex">
            <h4 class="content-title mb-0 my-auto">Groups</h4><span class="text-muted mt-1 tx-13 mx-2 mb-0">/ {{$group->name}} / Info</span>
        </div>
    </div>
    <div class="d-flex my-xl-auto right-content"></div>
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
                                                    <th>More</th>
                                                    <th>Student ID</th>
                                                    <th>Name</th>
                                                    <th>Options</th>
                                                    <th>Level</th>
                                                    <th>Max Level</th>
                                                </tr>
                                                <tr>
                                                    <th></th>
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
                                                    <th></th>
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
        </div><!-- /.content-container -->
    <!-- /.content -->
@endsection

@section('js')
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
                        responsive: {
                            details: {
                                type: 'column'
                            }
                        },
                        "columns":[
                            {
                                data: 'user_id',
                                render: function(data, type, row) {
                                    return "";
                                }
                            },
                            {
                                data: 'user_id',
                                title: 'Student ID',
                            },
                            {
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
                            
                        ],
                        "columnDefs": [
                                        {
                                className: 'dtr-control',
                                orderable: false,
                                targets: 0
                            }
                        ],
                        buttons: ['excel', 'pdf', 'colvis' ],
                        "initComplete": function() {
                            $(".table-buttons").append(table.buttons().container());
                        },
                        drawCallback: function () {
                            
                            $("#students thead tr:eq(1) th").each(function( index ){
                                $(this).attr("style",$("#students thead tr:eq(0)").find("th:eq("+index+")").attr("style"));
                            })
                            
                        }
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
                    //hide search header row columns on resize
                    table.on( 'responsive-resize', function ( e, datatable, columns ) {
                        var count = columns.reduce( function (a, b, index) {
                        $("#students thead tr:eq(1) th:eq("+index+")").attr("style",$("#students thead tr:eq(1)").prev().find("th:eq("+index+")").attr("style"));
                        return b === false ? a+1 : a;
                        }, 0 );
                    } );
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
