@extends('layouts.admin-master', ['datatable' => true, 'tinymce' => true])
@section('css')
    <style>
        .content-container {
            max-width: 1600px;
        }
        /*<Table_groupingby_level>*/
            tr.dtrg-start {
                background-color: #ecf0fb !important;
                cursor: pointer;
                text-align: left;
                position: relative;
            }
            tr.dtrg-start:hover {
                background-color: #ecf0fb8f !important;
            }
            tr.dtrg-start .toggle-arrow {
                position: absolute;
                right: 10px;
                font-family: "Font Awesome 5 Free";
                font-weight: 900;
            }

            tr.collapsed.dtrg-start .toggle-arrow::before {
                content: "\f078";
            }

            tr.dtrg-start .toggle-arrow::before {
                content: "\f077";
            }
        /*</Table_groupingby_level>*/

        /*<Fix_TinyMce_menus_in_bootstrap_modals>*/
        .tox-tinymce-aux {
            position: relative !important;
            z-index: 99992!important;
        }
        /*</Fix_TinyMce_menus_in_bootstrap_modals>*/
    </style>
@endsection

@section('page-header')
    <div class="breadcrumb-header justify-content-between">
        <div class="my-auto">
            <div class="d-flex">
                <h4 class="content-title mb-0 my-auto">Courses</h4><span class="text-muted mt-1 tx-13 mx-2 mb-0"> /
                    {{ $course->name }}</span>
            </div>
        </div>
        <div class="d-flex my-xl-auto right-content"></div>
    </div>
@endsection

@section('content')
    <div class="content-container">
        <div class="card">
            <div class="card-body table-responsive">
                <table class="table table-striped text-center table-bordered" id="lessons">
                    <thead>
                        <tr>
                            <th style="width: 10%">Actions</th>
                            <th>Level</th>
                            <th>Lesson</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($course->lessons as $lesson)
                            <tr>
                                <td>
                                    <a data-toggle="modal" data-target="#lesson_additions_modal" data-lesson_id="{{$lesson->id}}"
                                        href="javascript:void(0)" title="Edit Your Additions">
                                        <span class="fa-stack" style="vertical-align: top;">
                                            <i class="fas fa-circle fa-stack-2x"></i>
                                            <i class="fas fa-edit fa-stack-1x"></i>
                                        </span>
                                    </a>
                                </td>
                                <td>{{ $lesson->level->name }}</td>
                                <td>{{ $lesson->title }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th>Actions</th>
                            <th>Level</th>
                            <th>Lesson</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
        <div class="modal fade" id="lesson_additions_modal" tabindex="-1" role="dialog" aria-hidden="true">
            <form id="lesson_additions_form" action="{{ route('site.update.course.instructor.additions', ['course'=> $course->id]) }}" method="post">
                @method('PATCH')
                @csrf
                <div class="modal-dialog modal-xl">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="lesson_additionsModalLabel">Lesson Additions</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="container-fluid">
                                <div class="row">
                                    <div class="col-12 col-md-9 border_right">
                                        <div class="form-group">
                                            <label for="lesson_text" class="col-12 col-form-label">Content:
                                                *required</label>
                                            <textarea id="lesson_text" name="text"
                                                placeholder="Write the lesson's content here."
                                                class="form-control editor"></textarea>
                                        </div>
                                        <div class="form-group">
                                            <label>Notes:</label>
                                            <span id="notes_description" class="form-text text-muted">These will appear below this lesson to all of your groups.</span>
                                            <textarea class="form-control" id="lesson_notes" name="notes" id="notes"
                                                cols="30" rows="5"></textarea>
                                        </div>
                                        <div class="form-group">
                                            <label>Lesson Plan:</label>
                                            <span id="plan_description" class="form-text text-muted">This is your own lesson plan.</span>
                                            <textarea class="form-control" id="lesson_plan" name="plan" id="plan"
                                                cols="30" rows="5"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-3">
                                        <div class="form-group">
                                            <label>Quizzes after lesson</label>
                                            <select name="quizzes[]" id="quizzes" class="form-control"
                                                multiple>

                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="vocab">Lesson vocab</label>
                                            <select id="vocab" name="vocab[]" class="form-control" multiple>

                                            </select>
                                            <span id="lesson_additions_vocabHelpBlock" class="form-text text-muted">The
                                                vocabulary this lesson explains
                                            </span>
                                        </div>

                                        <div class="form-group">
                                            <label for="vocab">Video Link Type</label>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="video_link_type" value="embeded" id="embeded_video" checked>
                                                <label class="form-check-label" for="embeded_video">Embeded</label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="video_link_type" value="direct" id="direct_link">
                                                <label class="form-check-label" for="direct_link">Direct</label>
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label for="vocab">Video Link</label>
                                            <input class="form-control" id="video_link" name="video_link" type="text">
                                        </div>
                                        
                                        
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <input type="hidden" id="additions_id" name="additions_id">
                            <button id="closeLesson_additions_modal" type="button" class="btn btn-secondary"
                                data-dismiss="modal">Cancel</button>
                            <button id="lesson_additions_modalSubmitBtn" type="submit" class="btn btn-primary" onclick="">Update</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
    
@endsection

@section('js')
    {{-- Initiate TinyMCE Editor --}}
    <x-Editors.Tinymce selector="#lesson_text"/>
    <x-Editors.Tinymce selector="#lesson_notes" mode="basic" />
    <x-Editors.Tinymce selector="#lesson_plan" mode="basic" />
    <script>
        $(document).ready(function() {
            //{{-- ############################# <table_options> ############################# --}}
                var collapsedGroups = {};
                var table = $('#lessons').DataTable({
                    orderCellsTop: true,
                    "processing": true,
                    "lengthMenu": [
                        [10, 20, 50, 100, -1],
                        ["10", "20", "50", "100", "All"]
                    ],
                    fixedHeader: true,
                    "searching": true,
                    orderFixed: [
                        [1, 'asc']
                    ],
                    autoWidth: false,
                    
                    rowGroup: {
                        endRender: null,
                        startRender: function(rows, group) {
                            var collapsed = !!collapsedGroups[group];
                            rows.nodes().each(function(r) {
                                r.style.display = collapsed ? 'none' : '';
                            });
                            
                            // salesGroupSum = $.fn.dataTable.render.number('.', ',', 2, '', ' €').display(
                            //     salesGroupSum);

                            // var qty = rows
                            //     .data()
                            //     .pluck(3)
                            //     .sum();
                            // qty = $.fn.dataTable.render.number('.', ',', 0, '', ' Stk.').display(qty);
                            
                            return $('<tr/>')
                                .append('<td colspan="3">' + group +
                                    ' <span class="toggle-arrow"></span></td>')
                                .attr('data-name', group)
                                .toggleClass('collapsed', collapsed);
                        },
                        dataSrc: 1
                    },
                    responsive: {
                        details: {
                            type: 'column'
                        }
                    },
                    "columnDefs": [
                        {
                            "targets": [1],
                            "visible": true,
                        },
                    ],
                    buttons: ['print', 'excel', 'pdf'],
                    drawCallback: function() {
                        
                    }
                });
                table.rowGroup().dataSrc(1);

                // Collapse Groups
                $('#lessons tbody tr.dtrg-start').each(function() {
                    var name = $(this).data('name');
                    collapsedGroups[name] = !collapsedGroups[name];
                });
                table.draw(false);

                $('#lessons tbody').on('click', 'tr.dtrg-start', function() {
                    var name = $(this).data('name');
                    collapsedGroups[name] = !collapsedGroups[name];
                    table.draw(false);
                });
            //{{-- ############################# </table_options> ############################# --}}

            //{{-- ############################# <vocab> ############################# --}} 
                //function to generate the template of vocab select2
                function formatData(data) {
                    if (!data.image) {
                        data.image = '{{ noImage() }}';
                    }
                    var $result = $(
                        '<div class="container">' +
                        '<div class="row">' +
                        '<div class="d-sm-none d-lg-block col-2 col-lg-2">' +
                        '<div class="avatar avatar-sm">'+
                        '<img class="avatar-img" src="' + data.image + '"/>' +
                        '</div>'+
                        '</div>' +
                        '<div class="col-10 col-md-12 col-lg-10">' +
                        '<div class="row">' +
                        '<div class="col-12">' +
                        data.text + ' (' + data.wordtype + ')' +
                        '</div>' +
                        '<div class="col-12">' +
                        data.definition +
                        '</div>' +
                        '</div>' +
                        '</div>' +
                        '</div>' +
                        '</div>'
                    );
                    return $result;
                };
                //{{-- initialize the select2 --}}
                $('#vocab').select2({
                    theme: 'bootstrap4',
                    minimumInputLength: 1,
                    ajax: {
                        url: function(params) {
                            return '/admincp/universal-dictionary/' + params.term;
                        },
                        type: "post",
                        data: {
                            "_token": "{{ csrf_token() }}"
                        },
                        processResults: function(response) {
                            return {
                                results: JSON.parse(response)
                            }
                        },
                        delay: 250
                    },
                    templateResult: formatData
                });
            //{{-- ############################# </vocab> ############################# --}} 
            
            //{{-- ############################# <quizzes> ############################# --}} 
                //{{-- initialize the select2 --}}
                $('#quizzes').select2({
                    theme: 'bootstrap4',
                    minimumInputLength: 1,
                    ajax: {
                        url: function(params) {
                            if(params && params == "undefined"){
                                return '{{route("site.get.course.quizzes.ajax")}}/undefined';
                            }else if(params && params != "undefined"){
                                return '{{route("site.get.course.quizzes.ajax")}}/' + params.term;
                            }else{
                                return '{{route("site.get.course.quizzes.ajax")}}/undefined';
                            }
                            
                        },
                        type: "post",
                        data: {
                            "_token": "{{ csrf_token() }}"
                        },
                        processResults: function(response) {
                            return {
                                results: JSON.parse(response)
                            }
                        },
                        delay: 250
                    }
                });
            //{{-- ############################# </quizzes> ############################# --}}

            //{{-- ############################# <Load_Instructor_Lesson_Additions> ############################# --}}
                $(document).on('show.bs.modal', '#lesson_additions_modal', function (event) {
                    var button = $(event.relatedTarget); // Button that triggered the modal
                    var modal = $(this);
                    var lesson_id = button.data("lesson_id");

                    //set place holder while loading
                    tinymce.get("lesson_text").setContent("Loading...");
                    tinymce.get("lesson_notes").setContent("Loading...");
                    tinymce.get("lesson_plan").setContent("Loading...");
                    $("#additions_id").val("");
                    $.ajax({
                        url:"{{route('site.get.instructor.lesson.additions.ajax', ['course' => $course->id])}}/" + lesson_id,
                        type: 'POST',
                        data: {
                            "_token": "{{csrf_token()}}",
                        },
                        success:function(response){
                            if(response["text"]){
                                tinymce.get("lesson_text").setContent(response["text"]);
                            }else{
                                tinymce.get("lesson_text").setContent("");
                            }
                            if(response["notes"]){
                                tinymce.get("lesson_notes").setContent(response["notes"]);
                            }else{
                                tinymce.get("lesson_notes").setContent("");
                            }
                            if(response["plan"]){
                                tinymce.get("lesson_plan").setContent(response["plan"]);
                            }else{
                                tinymce.get("lesson_plan").setContent("");
                            }
                            $("#additions_id").val(response["id"]);

                            if (response["video_link_type"] == "embeded") {
                                $("#embeded_video").prop("checked", true);
                            } else {
                                $("#direct_link").prop("checked", true);
                            }

                            if(response["video_link"]){
                                $("#video_link").val(response["video_link"]);
                            }else{
                                $("#video_link").val("");
                            }

                            //vocab
                            $('#vocab').val("").empty();
                            for(vocab_key in response['vocab']){
                                var vocab = response['vocab'][vocab_key];
                                $("#vocab").append("<option value='" + vocab['id'] + "' selected>" + vocab['word'] + "</option>");
                            }
                            $("#vocab").trigger('change');
                            
                            //vocab
                            $('#quizzes').val("").empty();
                            for(quiz_key in response['quizzes']){
                                var quizzes = response['quizzes'][quiz_key];
                                $("#quizzes").append("<option value='" + quizzes['id'] + "' selected>" + quizzes['name'] + "</option>");
                            }
                            $("#quizzes").trigger('change');
                        },
                    })
                });
            //{{-- ############################# </Load_Instructor_Lesson_Additions> ############################# --}}

            //{{-- ############################# <Submit_lesson_additions_form> ############################# --}}
                $("#lesson_additions_form").submit(function(event){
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
                        success:function(Messages){
                            for (var key in Messages) {
                                if (key == "success"){//{{--if there is no error--}}
                                    toastr.success(Messages[key]);
                                    submitButton.prop( 'disabled', false );
                                    submitButton.html(buttonText);
                                    $("#closeLesson_additions_modal").click();
                                }else if (key == "error") {//{{--if there is a handeled error--}}
                                    toastr.error(Messages[key]);
                                    submitButton.prop( 'disabled', false );
                                    submitButton.html(buttonText);
                                }else {//{{--if there is another validation error or an unhandeled one--}}
                                    toastr.error(Messages[key]);
                                    submitButton.prop( 'disabled', false );
                                    submitButton.html(buttonText);
                                }
                            }
                        },
                        error: function(XMLHttpRequest, textStatus, errorThrown) {
                            toastr.error("Failed to complete the process.");
                            $( 'button[type=submit], input[type=submit]' ).prop( 'disabled', false );
                            $( 'button[type=submit], input[type=submit]' ).html(buttonText);
                        } 
                    })
                });
            //{{-- ############################# </Submit_lesson_additions_form> ############################# --}}
        });
    </script>

@endsection
