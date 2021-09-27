@extends('cp.layouts.adminMaster')
@section('head')
    <!-- DataTables -->
    <link rel="stylesheet" href="{{ url('/') }}/public/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet"
        href="{{ url('/') }}/public/plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
    <link rel="stylesheet" href="{{ url('/') }}/public/plugins/datatables-buttons/css/buttons.bootstrap4.min.css">
    <style>
        /* Start global css */
        .avatar {
            width: 32px;
            height: 32px;
            margin-right: 10px;
            border: 1px solid #ddd;
            border-radius: 50%;
        }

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
                    <h1 class="m-0">Groups</h1>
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
                            Members
                        </div>
                        <div class="card-body">
                            <table id="members" class="table" style="width:100%">
                                <thead>
                                    <tr>
                                        <th></th>
                                        <th>Name</th>
                                        <th style="width: 15%">Vocab</th>
                                        <th style="width: 15%">Grammar</th>
                                        <th style="width: 15%">Overall</th>
                                        <th>Course Points</th>
                                        <th>Details</th>
                                    </tr>
                                </thead>
                                <tbody class="text-center">
                                    
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th></th>
                                        <th>Total Group Progress</th>
                                        <th id="students_vocab_overall">
                                            <span>Vocab: </span>
                                            <div class="progress rounded-button" style="height: 20px;" data-toggle="tooltip"
                                                title="60%">
                                                <div class="progress-bar  bg-danger" role="progressbar" aria-valuenow="60"
                                                    aria-valuemin="0" aria-valuemax="100" style="width: 60%;">
                                                    60%
                                                </div>
                                            </div>
                                        </th>
                                        <th id="students_grammar_overall">
                                            <span>Grammar: </span>
                                            <div class="progress rounded-button" style="height: 20px;" data-toggle="tooltip"
                                                title="60%">
                                                <div class="progress-bar  bg-danger" role="progressbar" aria-valuenow="60"
                                                    aria-valuemin="0" aria-valuemax="100" style="width: 60%;">
                                                    60%
                                                </div>
                                            </div>
                                        </th>
                                        <th id="students_learning_overall">
                                            <span>Learning: </span>
                                            <div class="progress rounded-button" style="height: 20px;" data-toggle="tooltip"
                                                title="60%">
                                                <div class="progress-bar  bg-danger" role="progressbar" aria-valuenow="60"
                                                    aria-valuemin="0" aria-valuemax="100" style="width: 60%;">
                                                    60%
                                                </div>
                                            </div>
                                        </th>
                                        <th></th>
                                        <th></th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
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

            $('#members').DataTable({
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
                    url: "{{ route('site.get.group.members.ajax', ['group' => $group->id]) }}",
                    dataSrc: "users",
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
                        data: 'course_vocab_strength',
                        title: 'Vocab',
                        render: function(data, type, row) {
                            var bgColor = "bg-primary";
                            if (data < 60) {
                                bgColor = "bg-danger";
                            } else if (data >= 60 && data <= 85) {
                                bgColor = "bg-warning";
                            } else if (data > 85) {
                                bgColor = "bg-success";
                            }
                            var html = '' +
                                '<div class="progress rounded-button" style="height: 20px;" data-toggle="tooltip" title="' +
                                data + '%">' +
                                '<div class="progress-bar unselectable ' + bgColor +
                                '" role="progressbar" aria-valuenow="' + data +
                                '" aria-valuemin="0" aria-valuemax="100" style="width: ' + data +
                                '%;">' +
                                data + '%' +
                                '</div>' +
                                '</div>';
                            return html;
                        }
                    },
                    {
                        data: 'course_grammar_rules_strength',
                        title: 'Grammar',
                        render: function(data, type, row) {
                            var bgColor = "bg-primary";
                            if (data < 60) {
                                bgColor = "bg-danger";
                            } else if (data >= 60 && data <= 85) {
                                bgColor = "bg-warning";
                            } else if (data > 85) {
                                bgColor = "bg-success";
                            }
                            var html = '' +
                                '<div class="progress rounded-button" style="height: 20px;" data-toggle="tooltip" title="' +
                                data + '%">' +
                                '<div class="progress-bar unselectable ' + bgColor +
                                '" role="progressbar" aria-valuenow="' + data +
                                '" aria-valuemin="0" aria-valuemax="100" style="width: ' + data +
                                '%;">' +
                                data + '%' +
                                '</div>' +
                                '</div>';
                            return html;
                        }
                    },
                    {
                        data: 'overall_learning_strength',
                        title: 'Learning Progress',
                        render: function(data, type, row) {
                            var bgColor = "bg-primary";
                            if (data < 60) {
                                bgColor = "bg-danger";
                            } else if (data >= 60 && data <= 85) {
                                bgColor = "bg-warning";
                            } else if (data > 85) {
                                bgColor = "bg-success";
                            }
                            var html = '' +
                                '<div class="progress rounded-button" style="height: 20px;" data-toggle="tooltip" title="' +
                                data + '%">' +
                                '<div class="progress-bar unselectable ' + bgColor +
                                '" role="progressbar" aria-valuenow="' + data +
                                '" aria-valuemin="0" aria-valuemax="100" style="width: ' + data +
                                '%;">' +
                                data + '%' +
                                '</div>' +
                                '</div>';
                            return html;
                        }
                    },
                    {
                        data: 'points',
                        title: 'Course Points'
                    },
                    {
                        data: 'id',
                        title: 'Details',
                        render: function (data, type, row) {
                            var html = '<a href="javascript:void(0)">Details</a>';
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
                    var api = this.api();
                    //for total students vocab;
                    var students_vocab_overall = Math.round( (api.column(2).data().sum() / api.column(2).data().count()) * 100) / 100;
                    var bgColor = "bg-primary";
                    if (students_vocab_overall < 60) {
                        bgColor = "bg-danger";
                    } else if (students_vocab_overall >= 60 && students_vocab_overall <= 85) {
                        bgColor = "bg-warning";
                    } else if (students_vocab_overall > 85) {
                        bgColor = "bg-success";
                    }
                    $("#students_vocab_overall").html(
                        '<span>Grammar: </span>'+
                        '<div class="progress rounded-button has-title" style="height: 20px;" data-toggle="tooltip" title="' + students_vocab_overall + '%">'+
                            '<div class="progress-bar  ' + bgColor + '" role="progressbar" aria-valuenow="' + students_vocab_overall + '" aria-valuemin="0" aria-valuemax="100" style="width: ' + students_vocab_overall + '%;">'+
                                students_vocab_overall + '%'+
                            '</div>'+
                        '</div>'
                    );

                    //for total students grammar;
                    var students_grammar_overall = Math.round( (api.column(3).data().sum() / api.column(3).data().count()) * 100) / 100;
                    var bgColor = "bg-primary";
                    if (students_grammar_overall < 60) {
                        bgColor = "bg-danger";
                    } else if (students_grammar_overall >= 60 && students_grammar_overall <= 85) {
                        bgColor = "bg-warning";
                    } else if (students_grammar_overall > 85) {
                        bgColor = "bg-success";
                    }
                    $("#students_grammar_overall").html(
                        '<span>Grammar: </span>'+
                        '<div class="progress rounded-button has-title" style="height: 20px;" data-toggle="tooltip" title="' + students_grammar_overall + '%">'+
                            '<div class="progress-bar  ' + bgColor + '" role="progressbar" aria-valuenow="' + students_grammar_overall + '" aria-valuemin="0" aria-valuemax="100" style="width: ' + students_grammar_overall + '%;">'+
                                students_grammar_overall + '%'+
                            '</div>'+
                        '</div>'
                    );

                    //for total students learning progress;
                    var students_learning_overall = Math.round( (api.column(4).data().sum() / api.column(4).data().count()) * 100) / 100;
                    var bgColor = "bg-primary";
                    if (students_learning_overall < 60) {
                        bgColor = "bg-danger";
                    } else if (students_learning_overall >= 60 && students_learning_overall <= 85) {
                        bgColor = "bg-warning";
                    } else if (students_learning_overall > 85) {
                        bgColor = "bg-success";
                    }
                    $("#students_learning_overall").html(
                        '<span>Learning Progress: </span>'+
                        '<div class="progress rounded-button has-title" style="height: 20px;" data-toggle="tooltip" title="' + students_learning_overall + '%">'+
                            '<div class="progress-bar  ' + bgColor + '" role="progressbar" aria-valuenow="' + students_learning_overall + '" aria-valuemin="0" aria-valuemax="100" style="width: ' + students_learning_overall + '%;">'+
                                students_learning_overall + '%'+
                            '</div>'+
                        '</div>'
                    );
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
