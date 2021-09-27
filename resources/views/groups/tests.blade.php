@extends('cp.layouts.adminMaster')
@section('head')
    <!-- DataTables -->
    <link rel="stylesheet" href="{{ url('/') }}/public/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet"
        href="{{ url('/') }}/public/plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
    <link rel="stylesheet" href="{{ url('/') }}/public/plugins/datatables-buttons/css/buttons.bootstrap4.min.css">
    <style>
        /* Start global css */

        .center_dot {
            top: -2px;
            padding: 2px;
        }

        .popup-menu {
            position: absolute;
            background-color: #eee;
            border: 1px solid #ddd;
            min-width: 80px;
            border-radius: 10px;
            z-index: 1;
            box-shadow: 0 0 3px 1px #dcdcdc;
            display: none;
        }

        .popup-menu::after {
            content: '';
            position: absolute;
            border: 9px solid transparent;
            border-top-color: #ddd;
        }

        .popup-menu li a {
            padding: 7px;
            display: block;
            border-bottom: 1px solid #ddd;
            white-space: nowrap;
            transition: 0.3s;
            color: #363636;
        }

        .popup-menu li:first-child a {
            border-radius: 8px 8px 0 0;
        }

        .popup-menu li:last-child a {
            border-radius: 0 0 8px 8px;
            border-bottom: 0;
        }

        .popup-menu li a:hover {
            background-color: #ddd;
            padding-left: 12px;
            padding-right: 2px;
        }

        /* End global css */
        main {
            max-width: 1600px;
        }

    </style>
@endsection

@section('content')
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Tests</h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item active">Groups</li>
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
                            Test 1
                        </div>
                        <div class="card-body">
                            @if($quiz)
                            <h3>Test Info:</h3>
                            <ul class="widget-list padding-left-30">
                                <li><b>Test:</b> Level 1 Test</li>
                                <li><b>Marks</b>: 50</li>
                                <li><b>Additional Marks:</b> 50</li>
                                <li><b>Average Students Score:</b> 70%</li>
                            </ul>
                            @endif
                            <h3>Students:</h3>
                            <table id="tests" class="table" style="width:100%">
                                <thead>
                                    <tr>
                                        <th></th>
                                        <th>Name</th>
                                        <th>Quiz</th>
                                        <th style="width: 15%">Student Score</th>
                                        <th style="width: 15%">Addon Marks</th>
                                        <th style="width: 15%">Total (%)</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td></td>
                                        <td class="text-left">
                                            <img class="avatar"
                                                src="http://linguafranca.local:443/public/dist/img/avatar.png" alt="avatar">
                                            <a href="javascript:void(0)">Ahmed Fathi Kotb Abdel Majeed</a>
                                        </td>
                                        <td>
                                            41
                                        </td>
                                        <td>
                                            19
                                        </td>
                                        <td>
                                            60 (60%)
                                        </td>
                                        <td><a href="javascript:void(0)" data-toggle="modal" data-target=".addon-marks-modal">Edit Addon Marks</a></td>
                                    </tr>
                                    <tr>
                                        <td></td>
                                        <td class="text-left">
                                            <img class="avatar"
                                                src="https://topnotch.matrixlms.com/images/avatars/adults/female-adult-glasses-39.png?1632260273"
                                                alt="avatar">
                                            <a href="javascript:void(0)">Sara Ali Mohamed</a>
                                        </td>
                                        <td>41</td>
                                        <td>19</td>
                                        <td>60 (60%)</td>
                                        <td><a href="javascript:void(0)" data-toggle="modal" data-target=".addon-marks-modal">Edit Addon Marks</a></td>
                                    </tr>
                                    <tr>
                                        <td></td>
                                        <td class="text-left">
                                            <img class="avatar"
                                                src="http://linguafranca.local:443/public/dist/img/avatar.png" alt="avatar">
                                            <a href="javascript:void(0)">Ahmed Fathi Kotb Abdel Majeed</a>
                                        </td>
                                        <td>41</td>
                                        <td>19</td>
                                        <td>60 (60%)</td>
                                        <td><a href="javascript:void(0)" data-toggle="modal" data-target=".addon-marks-modal">Edit Addon Marks</a></td>
                                    </tr>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th>
                                            <span><abbr title="Group's Students Average Score">GSAS</abbr>: 60 (60%)</span>
                                        </th>
                                        <th>
                                            <span><abbr title="Average Addon Marks">AAM</abbr>: 60 (60%)</span>
                                        </th>
                                        <th>
                                            <span>Total Average: </span>
                                        </th>
                                        <th></th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Small modal -->
            <div class="modal fade addon-marks-modal" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel"
                aria-hidden="true">
                <div class="modal-dialog modal-sm">
                    <div class="modal-content padding-5 text-right">
                        <form action="#">
                            <input type="text" name="addon_mark" placeholder="Write the mark" class="form-control">
                            <button type="submit" class="btn btn-primary margin-top-5">Save</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- /.content -->
@endsection

@section('js-codes')
    <script>
        $(document).ready(function() {

            $('#tests').DataTable({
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
                    url: "{{$data_ajax_link}}",
                    dataSrc: "",
                    data: {
                        "_token": '{{ @csrf_token() }}'
                    },
                    type: "post"
                },
                "createdRow": function(row, data, dataIndex) {
                    
                },
                "columns": [{
                        data: 'id',
                        render: function(data, type, row) {
                            return "";
                        }
                    },
                    {
                        data: 'student',
                        title: 'Name',
                        className: 'text-left',
                        render: function(data, type, row) {
                            var html = '' +
                            '<img class="avatar" src="' + data.avatar + '" alt="avatar">'+
                            '<a href="/profile/' + row.student.id + '">' + data.FullName + '</a>';
                            return html;
                        }
                    }, 
                    {
                        data: 'quiz',
                        title: 'Quiz',
                        className: 'text-left',
                        render: function(data, type, row) {
                            var html = '' +
                            '<img class="avatar" src="' + data.image + '" alt="Quiz Image">'+
                            '<a href="tests/' + data.id + '">' + data.name + '</a>';
                            return html;
                        }
                    },
                    {
                        data: 'score',
                        title: 'Student Score'
                    },
                    {
                        data: 'addon_marks',
                        title: 'Addon Marks'
                    },
                    {
                        data: 'total_marks',
                        title: 'Total (%)',
                        render: function (data, type, row) {
                            return data + '(' + data + '%)';
                        }
                    },
                    {
                        data: 'id',
                        title: 'Action',
                        render: function (data, type, row) {
                            var html = '<a href="javascript:void(0)" href="javascript:void(0)" data-toggle="modal" data-target=".addon-marks-modal">Edit Addon Marks</a>';
                            return html;
                        }
                    }

                ],
                "columnDefs": [{
                    className: 'dtr-control',
                    orderable: false,
                    targets: 0
                }],
                drawCallback: function () {
                    
                },
                responsive: {
                    details: {
                        type: 'column'
                    }
                }
            });

        })
    </script>

@endsection
