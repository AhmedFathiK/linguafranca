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
                    <h1 class="m-0">Daily Report</h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item">Accounting</li>
                        <li class="breadcrumb-item active">Daily Report</li>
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
                            <h3 class="card-title">Report</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body table-responsive">
                            <h3>Report Information</h3>
                            <div class="row">
                                <div class="col-12 col-sm-4">
                                    <div class="form-group">
                                        <label>Income</label>
                                        <input class="form-control" value="{{$page_data['income']}} EGP" readonly disabled>
                                    </div>
                                </div>
                                <div class="col-12 col-sm-4">
                                    <div class="form-group">
                                        <label>Expenses</label>
                                        <input class="form-control" value="{{$page_data['expenses']}} EGP" readonly disabled>
                                    </div>
                                </div>
                                <div class="col-12"><h3>Details</h3></div>
                                <div class="col-12 col-sm-4">
                                    <div class="form-group">
                                        <label>New Enrollments</label>
                                        <input class="form-control" value="{{$page_data['enrollments']}} EGP" readonly disabled>
                                    </div>
                                </div>
                                <div class="col-12 col-sm-4">
                                    <div class="form-group">
                                        <label>Manual Transactions</label>
                                        <input class="form-control" value="{{$page_data['manual_transactions']}} EGP" readonly disabled>
                                    </div>
                                </div>
                                <div class="col-12 col-sm-4">
                                    <div class="form-group">
                                        <label>Vouchers</label>
                                        <input class="form-control" value="{{$page_data['vouchers']}} EGP" readonly disabled>
                                    </div>
                                </div>
                                <div class="col-12 col-sm-3">
                                    <div class="form-group">
                                        <label>Exams</label>
                                        <input class="form-control" value="{{$page_data['exams']}} EGP" readonly disabled>
                                    </div>
                                </div>
                                <div class="col-12 col-sm-3">
                                    <div class="form-group">
                                        <label>Books</label>
                                        <input class="form-control" value="{{$page_data['books']}} EGP" readonly disabled>
                                    </div>
                                </div>
                                <div class="col-12 col-sm-3">
                                    <div class="form-group">
                                        <label>Students' Processes</label>
                                        <input class="form-control" value="{{$page_data['processes']}} EGP" readonly disabled>
                                    </div>
                                </div>
                                <div class="col-12 col-sm-3">
                                    <div class="form-group">
                                        <label>Installments</label>
                                        <input class="form-control" value="{{$page_data['installments']}} EGP" readonly disabled>
                                    </div>
                                </div>
                            </div>
                            <table id="users" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th></th>
                                        <th class="searchable"></th>
                                        <th class="searchable"></th>
                                        <th class="searchable"></th>
                                        <th class="searchable"></th>
                                    </tr>
                                    <tr>
                                        <form autocomplete="off">
                                            <th><input class="form-control" type="reset"></th>
                                            <th class="searchable"><input class="form-control" placeholder="Search Description" type="text"></th>
                                            <th class="searchable"><input class="form-control" placeholder="Search In/Out" type="text"></th>
                                            <th class="searchable"><input class="form-control" placeholder="Search Phone Number" type="text"></th>
                                            <th class="searchable"><input class="form-control" placeholder="Search Email" type="text" ></th>
                                        </form>
                                    </tr>
                                </thead>
                                <tbody>
                                    
                                </tbody>
                                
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
            $(document).ready(function () {
                //{{--############################# <initialize_the_select2> #############################--}}
                    
                //{{--############################# </initialize_the_select2> #############################--}}

                //{{--############################# <tables_options> #############################--}}
                    var table = $('#users').DataTable({
                        orderCellsTop: true,
                        "processing": true,
                        "lengthMenu": [[10,20,50,100,-1], ["10", "20", "50", "100", "All"]],
                        fixedHeader: true,
                        "searching": true,
                        "order": [[ 1, "asc" ]],
                        autoWidth: false,
                        ajax:{
                            url:"{{route('get.report.ajax', ['date'=>"$date"])}}",
                            dataSrc: "",
                            data:{
                                "_token": "{{csrf_token()}}"
                            },
                            type:"post"
                        },
                        "createdRow": function( row, data, dataIndex ) {
                            $(row).attr( 'id', "user_" + data['id'] );
                            $(row).attr( 'data-first_name', data['first_name'] );
                            $(row).attr( 'data-surname', data['surname'] );
                            $(row).attr( 'data-role', data['role_id'] );
                            $(row).attr( 'data-alt_phone', data['phone2'] );
                        },
                        "columns":[
                            {
                                data: 'type',
                                title: 'Type'
                            },
                            {
                                data: 'description',
                                title: 'Description',
                                class: 'text-nowrap'
                            },
                            {
                                data: 'in_out',
                                title: 'In/Out'
                            },
                            {
                                data: 'amount',
                                title: 'Value'
                            },
                            {
                                data: 'created_at',
                                title: 'Created At'
                            },
                        ],
                        "columnDefs": [
                            {
                                "targets": [0],
                                "searchable": false,
                                "sortable":false,
                            },
                            {
                                "targets": [],
                                "visible": false,
                            }
                        ],
                        buttons: ['excel', 'pdf', 'colvis' ],
                        "initComplete": function() {
                            table.buttons().container().appendTo('.dataTables_wrapper .col-md-6:eq(0)');
                        },
                    });            
                    table.buttons().container().appendTo('.dataTables_wrapper .col-md-6:eq(0)');
                    $('#users thead tr:eq(1) th').each(function(i) {
                        $(this).css({"text-align":"center", "padding":"12px"});
                        $('input, select', this).on('keyup change clear', function() {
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
