@extends('layouts.admin-master',['datatable' => true, 'datepicker'=> true])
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
        .valid-voucher{
            background-color: #a1d6a1  !important;
        }
            
    </style>
@endsection

@section('page-header')
<div class="breadcrumb-header justify-content-between">
    <div class="my-auto">
        <div class="d-flex">
            <h4 class="content-title mb-0 my-auto">Vouchers</h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/ Usage </span>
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
    <div class="container-container">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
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
                    <div class="card-body table-responsive">
                        <table id="vouchers_usage" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th></th>
                                    <th style="min-width: 70px;">Code</th>
                                    <th class="searchable" style="width: 20%">Course</th>
                                    <th class="searchable" style="width: 15%">Course Price</th>
                                    <th class="searchable">Price After Voucher</th>
                                    <th class="searchable">Date</th>
                                </tr>
                                <tr>
                                    <form autocomplete="off">
                                        <th></th>
                                        <th class="searchable"><input class="form-control" placeholder="Search Code" type="text"></th>
                                        <th class="searchable"><input class="form-control" placeholder="Search Course" type="text"></th>
                                        
                                        <th class="searchable"><input class="form-control" placeholder="Search Course Price" type="text"></th>
                                        <th class="searchable"><input class="form-control" placeholder="Search Price After Voucher" type="text" ></th>
                                        
                                        <th class="searchable"><input class="form-control" placeholder="Search Date" type="text" ></th>
                                        
                                    </form>
                                </tr>
                            </thead>
                            <tbody>
                                
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th></th>
                                    <th style="min-width: 70px;">Voucher</th>
                                    <th class="searchable" style="width: 20%">Course</th>
                                    <th class="searchable" style="width: 15%">Price</th>
                                    <th class="searchable">Price After Voucher</th>
                                    <th class="searchable">Date</th>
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
@endsection
@section('js')
        <script>
            $(document).ready(function () {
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

                //{{--############################# <tables_options> #############################--}}
                    var table = $('#vouchers_usage').DataTable({
                        orderCellsTop: true,
                        "processing": true,
                        "lengthMenu": [[10,20,50,100,-1], ["10", "20", "50", "100", "All"]],
                        fixedHeader: true,
                        "searching": true,
                        "order": [[ 1, "asc" ]],
                        autoWidth: false,
                        ajax:{
                            url:"{{route('view.vouchers.usage.ajax')}}",
                            dataSrc: "",
                            data:{
                                "_token": "{{csrf_token()}}"
                            },
                            type:"post"
                        },
                        responsive: {
                            details: {
                                type: 'column'
                            }
                        },
                        "createdRow": function( row, data, dataIndex ) {
                            
                        },
                        "columns":[
                            {
                                data: 'id',
                                render: function(data, type, row) {
                                    return "";
                                }
                            },
                            {
                                data: 'voucher',
                                title: 'Code',
                                className: "text-nowrap",
                                render: function ( data, type, row ) {
                                    var text = data.code;
                                    return text;
                                },
                            },
                            {
                                data: 'course',
                                title: 'Course',
                                className: "text-nowrap",
                                render: function ( data, type, row ) {
                                    var text = data.name;
                                    return text;
                                },
                            },
                            {
                                data: 'original_price',
                                title: 'Course Price'
                            },
                            {
                                data: 'price_after_voucher',
                                title: 'Price After Voucher'
                            },
                            
                            {
                                data: 'created_at',
                                title: 'Date'
                            }
                        ],
                        "columnDefs": [
                            {
                                className: 'dtr-control',
                                orderable: false,
                                targets: 0
                            },
                            
                            
                        ],
                        buttons: ['excel', 'pdf', 'colvis' ],
                        "initComplete": function() {
                            $(".table-buttons").append(table.buttons().container());
                        },
                        drawCallback: function () {
                            $("#vouchers_usage thead tr:eq(1) th").each(function( index ){
                                $(this).attr("style",$("#vouchers_usage thead tr:eq(0)").find("th:eq("+index+")").attr("style"));
                            })
                        }
                    });            
                    
                    $('#vouchers_usage thead tr:eq(1) th').each(function(i) {
                        $(this).css({"text-align":"center", "padding":"12px"});
                        $('input, select', this).on('keyup change clear', function() {
                            if (table.column(i).search() !== this.value) {
                                table
                                    .column(i)
                                    .search(this.value)
                                    .draw();
                            }
                            console.log(i);
                        });
                    });
                    
                    //hide search header row columns on resize
                    table.on( 'responsive-resize', function ( e, datatable, columns ) {
                        var count = columns.reduce( function (a, b, index) {
                        $("#vouchers_usage thead tr:eq(1) th:eq("+index+")").attr("style",$("#vouchers_usage thead tr:eq(1)").prev().find("th:eq("+index+")").attr("style"));
                        return b === false ? a+1 : a;
                        }, 0 );
                    });

                    //refresh ajax and reset table filters
                    $(document).on("click", "#refresh_table", function () {
                        $('.dataTable thead select').val(null).trigger("change");
                        $('.searchable input').val(null).trigger("change");
                        table.column('').search('').ajax.url("{{route('view.vouchers.usage.ajax')}}").load();
                        $('#filter_from').datetimepicker('date', moment());
                        $('#filter_to').datetimepicker('date', moment());
                    });
                    
                    //reset table thead search inputs
                    $("#reset_table_search").click(function(){
                        $('.dataTable thead select2').val(null).trigger("change");
                        $('.searchable input').val(null).trigger("change");
                    });

                    //filter the table by date range
                    $(document).on('click','#filterbtn', function (event) {
                        
                        $('#vouchers_usage').DataTable().ajax.url('{{route("view.vouchers.usage.ajax")}}/' + $("#input_filter_from").val() + "/" + $("#input_filter_to").val()).load();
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
