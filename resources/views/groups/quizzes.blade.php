@extends('layouts.admin-master',['datatable' => true])
@section('css')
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
@section('page-header')
<div class="breadcrumb-header justify-content-between">
    <div class="my-auto">
        <div class="d-flex">
            <h4 class="content-title mb-0 my-auto">Groups</h4><span class="text-muted mt-1 tx-13 mx-2 mb-0"> / {{$group->name}} / Quizzes</span>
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
                        <div class="card-body">
                            @if ($quiz)
                                <h3>Test Info:</h3>
                                <ul class="widget-list padding-left-30">
                                    <li><b>Test:</b> Level 1 Test</li>
                                    <li><b>Marks</b>: 50</li>
                                    <li><b>Additional Marks:</b> 50</li>
                                    <li><b>Average Students Score:</b> 70%</li>
                                </ul>
                            @endif
                            <h3>Students:</h3>
                            <table id="quizzes" class="table text-center">
                                <thead>
                                    <tr>
                                        <th></th>
                                        <th>Name</th>
                                        <th width="20%">Quiz</th>
                                        <th>Student Score</th>
                                        <th>Addon Marks</th>
                                        <th>Total (%)</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>

                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th></th>
                                        <th></th>
                                        <th></th>
                                        <th>

                                        </th>
                                        <th>
                                            <span>Average Mark: </span>
                                        </th>
                                        <th>
                                            <span id="average_mark"></span>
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
            <div id="addon_marks_modal" class="modal fade addon-marks-modal" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-sm">
                    <div class="modal-content padding-5">
                        <form id="addon_marks_form" action="#">
                            @method("PATCH")
                            @csrf
                            <div class="form-group">
                                <label class="label" for="addon_mark_input">Addon Mark (max: <span
                                        id="max_quiz_addon_marks"></span>)</label>
                                <input type="number" id="addon_mark_input" name="addon_marks" min="0"
                                    placeholder="Write the mark" class="form-control">
                            </div>
                            <div class="text-right">
                                <button type="submit" class="btn btn-primary margin-top-5">Save</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    <!-- /.content -->
@endsection

@section('js')
    <script>
        $(document).ready(function() {

            $('#quizzes').DataTable({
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
                    url: "{{ $data_ajax_link }}",
                    dataSrc: "",
                    data: {
                        "_token": '{{ @csrf_token() }}'
                    },
                    type: "post"
                },
                "createdRow": function(row, data, dataIndex) {
                    @if ($hasAbility['edit_students_marks'])
                        $(row).attr("data-edit-addon-marks-link", data.edit_student_addon_marks_link);
                    @endif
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
                        className: 'text-left text-nowrap',
                        render: function(data, type, row) {
                            var html = 
                            '<a href="/profile/' + row.student.id + '">'+
                                '<div class="avatar-sm d-inline-block mx-2">' +
                                        '<img class="rounded-circle" src="' + data.avatar + '" alt="avatar">'+
                                '</div>'+ 
                                data.fullname + 
                            '</a>';
                            return html;
                        }
                    },
                    {
                        data: 'quiz',
                        title: 'Quiz',
                        className: 'text-left',
                        render: function(data, type, row) {
                            var html = 
                            '<a href="quizzes/' + data.id + '">'+
                                '<div class="avatar-sm d-inline-block mx-2">' +
                                        '<img class="rounded-circle" src="' + data.image + '" alt="avatar">'+
                                '</div>'+ 
                                data.name + 
                            '</a>';
                            return html;
                        }
                    },
                    {
                        data: 'score',
                        title: 'Quiz Score',
                        render: function(data, type, row) {
                            if(row.passed == -1){
                                return "Ongoing";
                            }
                            return data + "/" + (100 - row.max_addon_marks);
                        }
                    },
                    {
                        data: 'addon_marks',
                        title: 'Addon Marks',
                        render: function(data, type, row) {
                            if(!data){
                                return "0" + "/" + row.max_addon_marks;
                            }
                            return data + "/" + row.max_addon_marks;
                        }
                    },
                    {
                        data: 'final_score',
                        title: 'Total',
                    },
                    {
                        data: 'id',
                        title: 'Action',
                        render: function(data, type, row) {
                            var html = '' +
                            @if ($hasAbility['edit_students_marks'])
                                '<a href="javascript:void(0)" data-max-addon-marks="' + row.max_addon_marks + 
                                '" data-edit-addon-marks-link="' + row.edit_student_addon_marks_link +'" href="javascript:void(0)" data-toggle="modal" data-target=".addon-marks-modal">Edit Addon Marks</a>'+
                            @endif
                            '';
                            return html;
                        }
                    }

                ],
                "columnDefs": [{
                    className: 'dtr-control',
                    orderable: false,
                    targets: 0
                }],
                drawCallback: function() {
                    var api = this.api();
                    //average students total mark;
                    $("#average_mark").html(api.column(5).data().sum() + '%');
                },
                responsive: {
                    details: {
                        type: 'column'
                    }
                }
            });

            $(document).on('show.bs.modal', '#addon_marks_modal', function(event) {
                var button = $(event.relatedTarget); // Button that triggered the modal
                var group_id = button.data('groupid'); // Extract info from data-* attributes
                var modal = $(this);
                $('#addon_marks_form').trigger("reset");
                $('#addon_marks_form').attr('action', button.data("edit-addon-marks-link"));
                $('#addon_mark_input').attr('max', button.data("max-addon-marks"));
                $('#max_quiz_addon_marks').html(button.data("max-addon-marks"));
            });

            //{{-- ############################# <Addon_Marks_Form_Submit> ############################# --}}
            $("#addon_marks_form").submit(function(event) {
                event.preventDefault();
                var submitButton = $(this).find('button[type=submit], input[type=submit]');
                submitButton.prop('disabled', true);
                var buttonHtml = submitButton.html();
                submitButton.html(
                    '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span>'
                    );
                $.ajax({
                    url: $(this).attr("action"),
                    type: 'post',
                    data: new FormData(this),
                    contentType: false,
                    processData: false,
                    success: function(Messages) {
                        for (var key in Messages) {
                            if (key == "success") {
                                toastr.success(Messages[key]);
                                submitButton.prop('disabled', false);
                                submitButton.html(buttonHtml);
                                $("#quizzes").DataTable().ajax.reload(null, false);
                                $("#addon_marks_modal").modal("hide");
                            } else if (key == "error") {
                                toastr.error(Messages[key]);
                                submitButton.prop('disabled', false);
                                submitButton.html(buttonHtml);
                            } else {
                                toastr.error(Messages[key]);
                                submitButton.prop('disabled', false);
                                submitButton.html(buttonHtml);
                            }
                        }
                    },
                    error: function() {
                        submitButton.prop('disabled', false);
                        submitButton.html(buttonHtml);
                        toastr.error("Failed to complete the process.");
                    }

                });
            })
            //{{-- ############################# </Addon_Marks_Form_Submit> ############################# --}}

        });
    </script>
@endsection
