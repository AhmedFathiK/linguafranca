@extends('layouts.admin-master',['datatable' => true, "summernote" => true, 'video_player' => true])
@section('css')
    <style>
        #player-container #play-pause {
            cursor: pointer;
            text-indent: -999999px;
            height:40px;
            width: 40px;
            padding: 12px 18px;
            z-index: 2;
                background-image: url(data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIyNCIgaGVpZ2h0PSIyNCIgdmlld0JveD0iMCAwIDI0IDI0Ij48cGF0aCBkPSJNMiAyNHYtMjRsMjAgMTItMjAgMTJ6Ii8+PC9zdmc+);
                background-repeat: no-repeat!important;
                background-position: center;
                background-size: 16px;
            background-repeat:no-repeat;
            background-position:center;
            background-size:20px;
            background-color: gainsboro;
        }
        .play {
        background-image: url(data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIyNCIgaGVpZ2h0PSIyNCIgdmlld0JveD0iMCAwIDI0IDI0Ij48cGF0aCBkPSJNMiAyNHYtMjRsMjAgMTItMjAgMTJ6Ii8+PC9zdmc+);
        }
        .pause {
        background-image: url(data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIyNCIgaGVpZ2h0PSIyNCIgdmlld0JveD0iMCAwIDI0IDI0Ij48cGF0aCBkPSJNMTAgMjRoLTZ2LTI0aDZ2MjR6bTEwLTI0aC02djI0aDZ2LTI0eiIvPjwvc3ZnPg==)!important;
        }
        @media (min-width:769px) {
            .border_right {
                border-right: 1px solid #ddd;
                margin: 10px 0px;
            }
        }
        .actionsIcons{
            text-align: center;
            min-width:140px;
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
            <h4 class="content-title mb-0 my-auto">Dictionaries</h4><span class="text-muted mt-1 tx-13 mx-2 mb-0">/ {{$dictionary->name}} / Questions Bank</span>
        </div>
    </div>
    <div class="d-flex my-xl-auto right-content">
        
        <div class="pr-1 mb-3 mb-xl-0">
            <button type="button" id="refresh_table" class="btn btn-warning  btn-icon mr-2"><i class="mdi mdi-refresh"></i></button>
        </div>
        @if ($hasAbility['add_questions'])
            <div class="mb-3 mb-xl-0">
                <button data-toggle="modal" data-target="#questionModal" data-process="new" class="btn btn-info"><i class="fas fa-plus"></i> Create a new Question</button>
            </div>
        @endif
    </div>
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
                        <table id="questions" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th style="width: 35px;">More</th>
                                    <th style="width: 70px;">Actions</th>
                                    <th class="searchable">Title</th>
                                    <th class="searchable">Question</th>
                                    <th class="searchable">Type</th>
                                    <th class="searchable">Tags</th>
                                    <th class="searchable">Vocab</th>
                                    <th class="searchable">Grammar</th>
                                    <th class="searchable">Created By</th>
                                    <th class="searchable">Updated By</th>
                                </tr>
                                <tr>
                                    <form autocomplete="off">
                                        <th></th>
                                        <th><button id="reset_table_search" type="button" class="form-control padding-5"><small> Reset</small></button></th>
                                        <th class="searchable"><input class="form-control" placeholder="Search Title" type="text"></th>
                                        <th class="searchable"><input class="form-control" placeholder="Search Question" type="text"></th>
                                        <th class="searchable"><input class="form-control" placeholder="Search Type" type="text"></th>
                                        <th class="searchable"><input class="form-control" placeholder="Search Tags" type="text"></th>
                                        <th class="searchable"><input class="form-control" placeholder="Search Vocab" type="text"></th>
                                        <th class="searchable"><input class="form-control" placeholder="Search Grammar" type="text"></th>
                                        <th class="searchable"><input class="form-control" placeholder="Search Created By" type="text"></th>
                                        <th class="searchable"><input class="form-control" placeholder="Search Updated By" type="text" ></th>
                                    </form>
                                </tr>
                            </thead>
                            <tbody>

                            </tbody>
                            <tfoot>
                                <tr>
                                    <th></th>
                                    <th>Actions</th>
                                    <th class="searchable">Title</th>
                                    <th class="searchable">Question</th>
                                    <th class="searchable">Type</th>
                                    <th class="searchable">Tags</th>
                                    <th class="searchable">Vocab</th>
                                    <th class="searchable">Grammar</th>
                                    <th class="searchable">Created By</th>
                                    <th class="searchable">Updated By</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    <!-- /.card-body -->
                </div>
                <!-- /.card -->
            </div>
        </div>
        @if ($hasAbility['delete_questions'])
            <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Delete</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            Are you sure you want to delete the question?
                        </div>
                        <div class="modal-footer">
                            <button id="close_modal" type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                            <form method="POST" >
                                @method('DELETE')
                                @csrf
                                <input type="hidden" id="question_id" name="question_id">
                                <button id="confirm_deletion" type="button" class="btn btn-danger" onclick="delete_question()">Delete</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        @if($hasAbility["add_questions"])
            <div class="modal fade" id="questionModal" tabindex="-1" role="dialog" aria-hidden="true">
                <form  id="question" action="{{route('store.question', ['dictionary'=>$dictionary->id])}}" method="post">
                    @method('POST')
                    @csrf
                    <div class="modal-dialog modal-xl">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="QuestionModalLabel">Question</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="container-fluid">
                                    <div class="row">
                                        <div class="col-12 col-md-9 border_right">
                                            <div class="form-group">
                                                <label for="title">Title</label>
                                                <input name="title" id="question_title" type="text" class="form-control check-rtl-dir"
                                                    placeholder="Enter the title of this question." required="required">
                                                <span id="titleHelpBlock" class="form-text text-muted">This appears right
                                                    above the question text. You can write an explanation to what is
                                                    requested to be done with the question.
                                                </span>
                                            </div>
                                            <div class="form-group">
                                                <label for="question_text" class="col-12 col-form-label">Question</label>
                                                <textarea id="question_text" name="question_text"
                                                    placeholder="Write the question's content here."
                                                    class="form-control editor" rows="5"></textarea>
                                            </div>
                                            <div class="form-group">
                                                <label for="question_type">Type</label>
                                                <select id="question_type" name="question_type"
                                                    class="selectpicker" required>
                                                    <option value="multiple_choice_question">Multiple Choice Question</option>
                                                    <option value="multiple_answer_question">Multiple Answer Question</option>
                                                    <option value="true_false_question">True False Question</option>
                                                    <option value="fill_in_blanks_question">Fill In The Blanks</option>
                                                    <option value="scrambled_words_question">Scrambled Words</option>
                                                    {{-- <option value="matching_question">Matching Question</option>
                                                    <option value="order_sentences_question">Order Sentences Question</option>
                                                    <option value="order_words_question">Order Words Question</option> --}}
                                                </select>
                                            </div>
                                            <label>Answers</label>
                                            {{--<multiple_choice_question>--}}
                                                <div id="multiple_choice_question" class="answers_type">
                                                    <div id="mcq_answer_row_1" class="row mcq_answer_row margin-bottom-5" data-row="1">
                                                        <div class="col-10">
                                                            <div class="input-group">
                                                                <div class="input-group-prepend" onclick="$(this).find('input').prop('checked', true);">
                                                                    <span class="input-group-text">
                                                                    <input value="1" id="mcq_answer_1" name="mcq_answers[]" type="radio" required>
                                                                    </span>
                                                                </div>
                                                                <input type="text" name="mcq_answers_texts[]" class="form-control check-rtl-dir" required>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div id="mcq_answer_row_2" class="row mcq_answer_row margin-bottom-5" data-row="2">
                                                        <div class="col-10">
                                                            <div class="input-group">
                                                                <div class="input-group-prepend" onclick="$(this).find('input').prop('checked', true);">
                                                                    <span class="input-group-text">
                                                                    <input value="2" id="mcq_answer_2" name="mcq_answers[]" type="radio" required>
                                                                    </span>
                                                                </div>
                                                                <input type="text" name="mcq_answers_texts[]" class="form-control check-rtl-dir" required>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            {{--</multiple_choice_question>--}}
    
                                            {{--<multiple_answer_question>--}}
                                                <div id="multiple_answer_question" class="answers_type">
                                                    <div id="maq_answer_row_1" class="row maq_answer_row margin-bottom-5" data-row="1">
                                                        <div class="col-10">
                                                            <div class="input-group">
                                                                <div class="input-group-prepend">
                                                                    <span class="input-group-text">
                                                                        <input value="1" id="maq_answer_1" name="maq_answers[]" type="checkbox">
                                                                    </span>
                                                                </div>
                                                                <input type="text" name="maq_answers_texts[]" class="form-control check-rtl-dir" required>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div id="maq_answer_row_2" class="row maq_answer_row margin-bottom-5" data-row="2">
                                                        <div class="col-10">
                                                            <div class="input-group">
                                                                <div class="input-group-prepend" onclick="">
                                                                    <span class="input-group-text">
                                                                        <input value="2" id="maq_answer_2" name="maq_answers[]" type="checkbox" >
                                                                    </span>
                                                                </div>
                                                                <input type="text" name="maq_answers_texts[]" class="form-control check-rtl-dir" required>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            {{--</multiple_answer_question>--}}
    
                                            {{--<true_false_question>--}}
                                                <div id="true_false_question" class="answers_type">
                                                    <div id="tfq_answer_row_1" class="row tfq_answer_row margin-bottom-5" data-row="1">
                                                        <div class="col-12">
                                                            <div class="input-group">
                                                                <div class="input-group-prepend" onclick="$(this).find('input').prop('checked', true);">
                                                                    <span class="input-group-text">
                                                                    <input value="1" id="tfq_answer_1" name="tfq_answers[]" type="radio" required>
                                                                    </span>
                                                                </div>
                                                                <input type="text" value="True" name="tfq_answers_texts[]" class="form-control check-rtl-dir" onclick="$(this).closest('.input-group').find('input[type=\'radio\']').click();" readonly>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div id="tfq_answer_row_2" class="row tfq_answer_row margin-bottom-5" data-row="2">
                                                        <div class="col-12">
                                                            <div class="input-group">
                                                                <div class="input-group-prepend" onclick="$(this).find('input').prop('checked', true);">
                                                                    <span class="input-group-text">
                                                                        <input value="2" id="tfq_answer_2" name="tfq_answers[]" type="radio" required>
                                                                    </span>
                                                                </div>
                                                                <input type="text" value="False" name="tfq_answers_texts[]" class="form-control check-rtl-dir" onclick="$(this).closest('.input-group').find('input[type=\'radio\']').click();" readonly>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            {{--</true_false_question>--}}

                                            {{--<fill_in_blanks_question>--}}
                                                <div id="fill_in_blanks_question" class="answers_type">
                                                    <ol  class="row" style="width: 100%">
                                                        <li class="col-12 mb-2 fib_answer_row" id="fib_answer_row_1" data-row="1">
                                                            <div class="row fib_answer_row_inputs" >
                                                                <div class="col-10 fib_answer_row_inputs_text">
                                                                    <input type="text" id="fib_answer_1" value="" name="fib_answers_texts[]" class="form-control check-rtl-dir">
                                                                </div>
                                                            </div>
                                                        </li>
                                                    </ol>
                                                </div>
                                            {{--</fill_in_blanks_question>--}}
    
                                            {{--<scrambled_words_question>--}}
                                                <div id="scrambled_words_question" class="answers_type">
                                                    <ol  class="row" style="width: 100%">
                                                        <li class="col-12 mb-2 sw_answer_row" id="sw_answer_row_1" data-row="1">
                                                            <div class="row sw_answer_row_inputs" >
                                                                <div class="col-10 sw_answer_row_inputs_text">
                                                                    <input type="text" id="sw_answer_1" value="" name="sw_answers_texts[]" class="form-control check-rtl-dir">
                                                                </div>
                                                            </div>
                                                        </li>
                                                        <li class="col-12 mb-2 sw_answer_row" id="sw_answer_row_2" data-row="2">
                                                            <div class="row sw_answer_row_inputs" >
                                                                <div class="col-10 sw_answer_row_inputs_text">
                                                                    <input type="text" id="sw_answer_2" value="" name="sw_answers_texts[]" class="form-control check-rtl-dir">
                                                                </div>
                                                            </div>
                                                        </li>
                                                    </ol>
                                                </div>
                                            {{--</scrambled_words_question>--}}

                                            <button id="add_row" onclick="addAnswerRow()" type="button" class="btn-block btn btn-success">(+)</button>
                                        </div>
                                        
                                        <div class="col-12 col-md-3">
                                            <div class="form-group">
                                                
                                                <label>Audio</label>
                                                <div class="custom-control custom-radio custom-control">
                                                    <input name="audio_type" id="audio_type_direct" type="radio" class="custom-control-input" value="direct">
                                                    <label for="audio_type_direct" class="custom-control-label">Direct Audio Link</label>
                                                </div> 
                                                <div class="custom-control custom-radio custom-control">
                                                    <input name="audio_type" id="audio_type_upload" type="radio" class="custom-control-input" value="upload">
                                                    <label for="audio_type_upload" class="custom-control-label">Upload An Audio</label>
                                                </div>
                                                <div id="audio_preview">
                                                    <audio id="player">
                                                        <source src="" type="audio/mp3" />
                                                    </audio>
                                                </div>
                                            </div>
                                            <div class="form-group" id="upload_audio_section">
                                                <label for="audio">Upload</label>
                                                <input id="audio" type="file" name="audio" class="form-control-file" accept="audio/mp3">
                                            </div> 
                                            <div class="form-group"id="direct_audio_link_section">
                                                <label for="audio_link">OpenDrive Stream Link</label>
                                                <div class="input-group mb-3">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text" id="basic-addon3">https://od.lk/s/</span>
                                                    </div>
                                                    <input id="audio_link" placeholder="NTRfMjM5MTUzMjFf/Intro.mp3" type="text" name="audio_link" class="form-control" aria-describedby="basic-addon3">
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label for="tags">Tags</label>
                                                <select id="tags" name="tags[]" class="form-control" multiple>
                                                    
                                                </select>
                                                <span id="question_tagsHelpBlock" class="form-text text-muted">The
                                                    tags of this question</span>
                                            </div>
                                            <div class="form-group">
                                                <label for="vocab">Question vocab</label>
                                                <select id="vocab" name="vocab[]" class="form-control" multiple>
                                                    
                                                </select>
                                                <span id="question_vocabHelpBlock" class="form-text text-muted">The
                                                    vocabulary this question tests</span>
                                            </div>
                                            <div class="form-group">
                                                <label for="grammar_rules">Grammar</label>
                                                <select id="grammar_rules" name="grammar_rules[]" class="form-control" multiple>
                                                    
                                                </select>
                                                <span id="question_grammar_ruleHelpBlock" class="form-text text-muted">The
                                                    grammar rules this question tests</span>
                                            </div>
                                            <div class="form-group">
                                                <label for="right_answer_comment">Right answer comment:</label>
                                                <textarea name="right_answer_comment" id="right_answer_comment"
                                                    class="form-control check-rtl-dir" rows="3" style="resize: none;"></textarea>
                                                <span id="question_rightAnswerCommentHelpBlock"
                                                    class="form-text text-muted"> This appears right after a question has
                                                    been answered right. (Only when quizzes' comments enabled)</span>
                                            </div>
                                            <div class="form-group">
                                                <label for="wrong_answer_comment">Wrong answer comment:</label>
                                                <textarea name="wrong_answer_comment" id="wrong_answer_comment"
                                                    class="form-control check-rtl-dir" rows="3" style="resize: none;"></textarea>
                                                <span id="question_wrongAnswerCommentHelpBlock"
                                                    class="form-text text-muted">This appears right after a question has
                                                    been answered wrong. (Only when quizzes' comments enabled)</span>
                                            </div>
                                            @if ($hasAbility['add_questions'])
                                                <div class="form-group">
                                                    <label>Native site question?</label>
                                                    <div class="custom-control custom-radio custom-control">
                                                        <input name="native_site_question" id="native_site_question_1" type="radio" required="required" class="custom-control-input" value="1">
                                                        <label for="native_site_question_1" class="custom-control-label">Yes</label>
                                                    </div> 
                                                    <div class="custom-control custom-radio custom-control">
                                                        <input name="native_site_question" id="native_site_question_0" type="radio" required="required" class="custom-control-input" value="0">
                                                        <label for="native_site_question_0" class="custom-control-label">No</label>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button id="closeQuestionModal" type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                <button id="questionsubmitBtn" type="submit" class="btn btn-primary" onclick="">Create</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        @endif
    </div><!-- /.content-container -->
    <!-- /.content -->
@endsection
@section('js')
    <script>
        @if ($hasAbility['delete_questions'])
        $('#deleteModal').on('show.bs.modal', function (event) {
            var button = $(event.relatedTarget); // Button that triggered the modal
            var question_id = button.data('questionid'); // Extract info from data-* attributes
            var modal = $(this);
            modal.find('.modal-footer #question_id').val(question_id);
            modal.find('form').attr('action', '/admincp/dictionaries/{{$dictionary->id}}/questions/' + question_id);
        })
        function delete_question(){
            $( 'button[type=submit], input[type=submit]' ).prop( 'disabled', true );
			$( 'button[type=submit], input[type=submit]' ).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span>' );
            $.ajax({
                url:"/admincp/dictionaries/{{$dictionary->id}}/questions/" + $("#question_id").val(),
                type: 'post',
                data: {
                    '_token':'{{csrf_token()}}',
                    '_method': 'DELETE'
                    },
                success: function(response){
                    var rowID = $("#question_id").val()
                    $("#close_modal").click();
                    $('#question_'+rowID).fadeOut('slow', function(){
                        var table = $('#questions').DataTable();
                        table.row('#question_'+rowID).remove().draw();
                    });
                    
                    
                }
            });
        }
        @endif

        $(document).ready(function () {

            const player = new Plyr("#player", {
                controls: ['play', 'progress'],
            });

            //{{--############################# <tables_options> #############################--}}
                var table = $('#questions').DataTable({
                    orderCellsTop: true,
                    "processing": true,
                    pageLength: 20,
                    "lengthMenu": [[10,20,50,100,-1], ["10", "20", "50", "100", "All"]],
                    fixedHeader: true,
                    "searching": true,
                    "order": [[ 1, "asc" ]],
                    "oSearch": {
                        "bSmart": false, 
                        "bRegex": true,
                        "sSearch": ""                
                    },
                    autoWidth: false,
                    ajax:{
                        url:"{{route('view.questions.ajax', ['dictionary'=>$dictionary->id])}}",
                        dataSrc: "",
                        type:"POST",
                        data:{
                            "_token": "{{csrf_token()}}"
                        }
                    },
                    "createdRow": function( row, data, dataIndex ) {
                        $(row).attr( 'id', "question_" + data['id'] );
                        $(row).attr( 'data-course', data['course_id'] );
                    },
                    "columns":[
                        {
                                data: 'id',
                                render: function(data, type, row) {
                                    return "";
                                }
                        },
                        {
                            data: 'id',
                            render: function ( data, type, row ) {
                                var buttons = ''
                                    @if ($hasAbility["edit_questions"])
                                        +'<a data-questionid="'+data+'" data-process="edit" data-toggle="modal" data-target="#questionModal" href="javascript:void(0)" title="Edit The Question">'+
                                            '<span class="fa-stack" style="vertical-align: top;">'+
                                                '<i class="fas fa-circle fa-stack-2x"></i>'+
                                                '<i  class="fas fa-edit fa-stack-1x"></i>'+
                                            '</span>'+
                                        '</a> '
                                    @endif
                                    @if ($hasAbility["delete_questions"])
                                        +'<a href="javascript:void(0)" data-toggle="modal" data-target="#deleteModal" data-questionid="'+data+'" title="Delete The Question">'+
                                            '<span class="fa-stack" style="vertical-align: top;">'+
                                                '<i class="fas fa-circle fa-stack-2x"></i>'+
                                                '<i class="fas fa-trash-alt fa-stack-1x"></i>'+
                                            '</span>'+
                                        '</a> '
                                    @endif
                                    @if ($hasAbility["add_questions"])
                                        +'<a href="javascript:void(0)" data-toggle="modal" data-process="copy" data-target="#questionModal" data-questionid="'+data+'" title="Copy The Question">'+
                                            '<span class="fa-stack" style="vertical-align: top;">'+
                                                '<i class="fas fa-circle fa-stack-2x"></i>'+
                                                '<i class="fas fa-copy fa-stack-1x"></i>'+
                                            '</span>'+
                                        '</a>'
                                    @endif
                                    + '';
                                return buttons;
                            },
                            className: "actionsIcons",
                            title: 'Actions', 
                        },
                        {
                            data: 'title',
                            title: 'Title'
                        },
                        {
                            data: 'question',
                            title: 'Question'
                        },
                        {
                            data: 'type.name',
                            title: 'Type'
                        },
                        {
                            data: 'tags',
                            title: 'Tags',
                            render: function (data, type, row) {
                                var tags = '<ul class="tags_list">';
                                for (var key in data) {
                                    tags += '<li>'+data[key]['name']+'</li>';
                                }
                                tags += '</ul>';
                                return tags;
                            }
                        },
                        {
                            data: 'vocab',
                            title: 'Vocab',
                            render: function (data, type, row) {
                                var vocab = '<ul class="tags_list">';
                                for (var key in data) {
                                    vocab += '<li>'+data[key]['word']+'</li>';
                                }
                                vocab += '</ul>';
                                return vocab;
                            }
                        },
                        {
                            data: 'grammar_rules',
                            title: 'Grammar',
                            render: function (data, type, row) {
                                var tags = '<ul class="tags_list">';
                                for (var key in data) {
                                    tags += '<li>'+data[key]['name']+'</li>';
                                }
                                tags += '</ul>';
                                return tags;
                            }
                        },
                        {
                            data: 'creator.fullname',
                            title: 'Created By'
                        },
                        {
                            data: 'updated_user.fullname',
                            title: 'Updated By'
                        },
                    ],
                    responsive: {
                        details: {
                            type: 'column'
                        }
                    },
                    "columnDefs": [
                        {
                            className: 'dtr-control',
                            orderable: false,
                            targets: 0
                        },
                        {
                            "targets": [1],
                            "searchable": false,
                            "orderable": true,
                            "sortable":true,
                        }
                    ],
                    buttons: ['excel', 'pdf', 'colvis' ],
                    "initComplete": function() {
                        $(".table-buttons").append(table.buttons().container());
                    },
                    drawCallback: function () {
                        $("#questions thead tr:eq(1) th").each(function( index ){
                            $(this).attr("style",$("#questions thead tr:eq(0)").find("th:eq("+index+")").attr("style"));
                        })
                        
                    }
                });
                $('#questions thead tr:eq(1) th').each(function(i) {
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
                    $("#questions thead tr:eq(1) th:eq("+index+")").attr("style",$("#questions thead tr:eq(1)").prev().find("th:eq("+index+")").attr("style"));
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

            //{{--############################# <answers_form_fields> #############################--}}
                //{{--change the fields once the page is loaded--}}
                $('.answers_type').hide();
                $('.answers_type input').removeAttr('required');
                $("#"+ $("#question_type").val()+ " input").prop('required',true);
                //{{--remove required from check boxes in order not to force the user to check them all--}}
                if($("#question_type").val() == "multiple_answer_question"){
                    $("#multiple_answer_question input[type=checkbox]").prop('required',false);
                }

                $("#"+ $("#question_type").val()).fadeIn();

                //{{--hide the add row buton in true/false question as it'll be useless--}}
                if($("#question_type").val() == "true_false_question"){
                    $("#add_row").hide();
                }else{
                    $("#add_row").fadeIn();
                }

                //{{--change the fields once the selected type changes--}}
                $("#question_type").on("change", function(){
                    $('.answers_type').hide(); // hide all answers types
                    $('.answers_type input').removeAttr('required'); // remove required attribute from all answers types inputs
                    $("#"+ $(this).val() + " input").prop('required',true); //add the required attribute to only the selected answers type inputs

                    switch ($(this).val()) {
                        case 'multiple_answer_question':
                            //{{--remove required from check boxes in order not to force the user to check them all--}}
                            if($(this).val() == "multiple_answer_question"){
                                $("#multiple_answer_question input[type=checkbox]").prop('required',false);
                            }
                        break;
                    
                        default:
                        break;
                    }
                    
                    //show the fields of the selected type
                    $("#"+ $(this).val()).fadeIn();
                    
                    //{{--hide the add row buton in true/false question as it'll be useless--}}
                    if($(this).val() == "true_false_question"){
                        $("#add_row").hide();
                    }else{
                        $("#add_row").fadeIn();
                    }
                });
                /* {{--</answers_form_fields>--}} */
            //{{--############################# </answers_form_fields> #############################--}}

            //{{--############################# <tags> #############################--}}
                            
                //{{-- initialize the select2--}}
                    $('#tags').select2({
                        theme: 'bootstrap4',
                        minimumInputLength:1,
                        ajax: {
                            url: function (params) {
                                return '{{route("view.tags.ajax")}}/' + params.term;
                            },
                            type:"post",
                            data:{"_token":"{{csrf_token()}}"},
                            processResults:function(response){
                                return {results: response}
                            },
                            delay:250
                        },
                        tags: true
                    })
            //{{--############################# </tags> #############################--}}

            //{{--############################# <vocab> #############################--}}
                //{{-- initialize the select2--}}
                    $('#vocab').select2({
                        theme: 'bootstrap4',
                        minimumInputLength:1,
                        placeholder: "Select words",
                        ajax: {
                            url: function (params) {
                                return '/admincp/universal-dictionary/' + params.term;
                            },
                            type:"post",
                            data:{"_token":"{{csrf_token()}}"},
                            processResults:function(response){
                                return {results: JSON.parse(response)}
                            },
                            delay:250
                        }
                    })
                //{{--show the default options if they exist--}}
                    var defaultSelectedOptions = [];
                    $("#vocab option").each(function () {
                        defaultSelectedOptions.push($(this)[0].value);
                    });
                    $("#vocab").val(defaultSelectedOptions).trigger("change");
            //{{--############################# </vocab> #############################--}}
            
            //{{--############################# <grammar_rule> #############################--}}
                //{{-- initialize the select2--}}
                    $('#grammar_rules').select2({
                        theme: 'bootstrap4',
                        minimumInputLength:1,
                        placeholder: "Select Rules",
                        ajax: {
                            url: function (params) {
                                if(params.term == null){
                                    return '{{route("get.grammar.ajax", ["dictionary"=> $dictionary->id,"search"=>"undefined"])}}';
                                }else{
                                    var term = params.term.trim();
                                    if(term == ""){
                                        return '{{route("get.grammar.ajax", ["dictionary"=> $dictionary->id,"search"=>"undefined"])}}';
                                    }else{
                                        return '{{route("get.grammar.ajax", ["dictionary"=> $dictionary->id])}}/'+ term +'';
                                    }
                                }
                            },
                            type:"post",
                            data:{"_token":"{{csrf_token()}}"},
                            processResults:function(response){
                                return {results: response}
                            },
                            delay:250
                        }
                    })
                //{{--show the default options if they exist--}}
                    var defaultSelectedOptions = [];
                    $("#grammar_rules option").each(function () {
                        defaultSelectedOptions.push($(this)[0].value);
                    });
                    $("#grammar_rules").val(defaultSelectedOptions).trigger("change");
            //{{--############################# </grammar_rule> #############################--}}

            //{{--############################# <add_or_edit_question> #############################--}}
                // modal of adding and editing a question

                $(document).on('hidden.bs.modal','#questionModal', function (event) {
                    player.pause();
                });
                $(document).on('show.bs.modal','#questionModal', function (event) {
                    var button = $(event.relatedTarget); // Button that triggered the modal
                    var modal = $(this);
                    var row = $("#question_" + question_id);
                    $("#audio_preview").hide(); //{{--hide audio player until data loads (if there's an audio it will show again after loading)--}}
                    if(button.data('process') == "new"){
                        $("#question").trigger("reset");
                        $("#question_type").trigger("change");
                        $("#question").find('input[name="_method"]').val("Post");
                        $("#question").attr('action', "{{route('store.question', ['dictionary'=>$dictionary->id])}}");
                        $("#question_text").summernote("code", "");
                        $("#questionsubmitBtn").html("Create");
                        $("#tags").empty().trigger("change");
                        $("#vocab").empty().trigger("change");
                        $("#grammar_rules").empty().trigger("change");
                        $("#audio").val('');
                        //$("#track").attr('src', '');
                        $("#questionsubmitBtn").html("Create");
                        $("#delete_audio").prop("checked", false);
                        $("#native_site_question_1").prop("checked", true);
                        //answers' type
                        $('#question_type').closest("div[class=form-group]").show();
                        $("#question_type").val("multiple_choice_question").trigger("change");
                    }else if (button.data('process') == "edit"){
                        var question_id = button.data('questionid'); // Extract info from data-* attributes
                        $("#question").find('input[name="_method"]').val("Patch");
                        $("#question").attr('action', "{{route('update.question', ['dictionary'=>$dictionary->id])}}/"+ question_id);
                        $("#question_title").val("Loading...");
                        $("#question_text").val("Loading...");
                        $("#right_answer_comment").val("Loading...");
                        $("#wrong_answer_comment").val("Loading...");
                        $("#question_text").summernote("code", "Loading...");
                        $("#audio").val('');
                        //$("#track").attr('src', '');
                        $("#questionsubmitBtn").html("Update");
                        $("#delete_audio").prop("checked", false);

                        //answers' type
                        $('#question_type').closest("div[class=form-group]").hide();

                        //{{--load data of the question via ajax--}}
                        $.ajax({
                            url: "{{route('get.question.ajax', ['dictionary'=>$dictionary->id])}}/" + question_id,
                            type: 'post',
                            data: {
                                "_token": '{{csrf_token()}}'
                            },
                            success:function(Messages){
                                for (var key in Messages) {
                                    if (key == "question"){//{{--if there is no error--}}
                                        var question_title              = Messages['question']['title'];
                                        var question_text               = Messages['question']['question'];
                                        var audio                       = Messages['question']['audio'];
                                        var audio_type                  = Messages['question']['audio_type'];
                                        var right_answer_comment        = Messages['question']['comment_right'];
                                        var wrong_answer_comment        = Messages['question']['comment_wrong'];
                                        var tags                        = Messages['question']['tags'];
                                        var vocabulary                  = Messages['question']['vocab'];
                                        var grammar_rules               = Messages['question']['grammar_rules'];
                                        var native                      = Messages['question']['native'];

                                        $("#native_site_question_" + native).prop("checked", true);
                                        $("#question_title").val(question_title);
                                        $("#right_answer_comment").val(right_answer_comment);
                                        $("#wrong_answer_comment").val(wrong_answer_comment);
                                        $("#question_text").summernote("code", question_text);

                                        switch (audio_type) {
                                            case 'direct':
                                                if(audio != '' && audio != null){
                                                    player.source = {
                                                        type: 'audio',
                                                        title: '',
                                                        sources: [
                                                            {
                                                                src: audio + "?token=" + moment().unix(),
                                                                type: "audio/mp3",
                                                            }
                                                        ],
                                                    };
                                                    $("#audio_preview").show();
                                                    $("#audio_type_direct").prop("checked", true);
                                                    $("#audio_preview").show();
                                                    $("#direct_audio_link_section").show();
                                                    $("#audio_link").val(audio.replace('https://od.lk/s/', ''));
                                                }else{
                                                    player.source = {
                                                        type: 'audio',
                                                        title: '',
                                                        sources: [
                                                            
                                                        ],
                                                    };
                                                }
                                            break;
                                            case 'upload':
                                                if(audio != '' && audio != null){
                                                    player.source = {
                                                        type: 'audio',
                                                        title: '',
                                                        sources: [
                                                            {
                                                                src: audio + "?token=" + moment().unix(),
                                                                type: "audio/mp3",
                                                            }
                                                        ],
                                                    };
                                                    $("#audio_preview").show();
                                                    $("#audio_type_upload").prop("checked", false);
                                                    $("#audio_type_direct").prop("checked", false);
                                                }else{
                                                    player.source = {
                                                        type: 'audio',
                                                        title: '',
                                                        sources: [
                                                            
                                                        ],
                                                    };
                                                }
                                            break;
                                        
                                            default:
                                                $("#audio_preview").hide();
                                            break;
                                        }
                                        
                                        //tags
                                        $('#tags').val("").empty();
                                        for(tag_key in tags){
                                            var tag = tags[tag_key];
                                            $("#tags").append("<option value='" + tag['id'] + "' selected>" + tag['name'] + "</option>");
                                        }
                                        $("#tags").trigger('change');

                                        //vocab
                                        $('#vocab').val("").empty();
                                        for(vocab_key in vocabulary){
                                            var vocab = vocabulary[vocab_key];
                                            $("#vocab").append("<option value='" + vocab['id'] + "' selected>" + vocab['word'] + "</option>");
                                        }
                                        $("#vocab").trigger('change');

                                        //grammar_rules
                                        $('#grammar_rules').val("").empty();
                                        for(grammar_rule_key in grammar_rules){
                                            var grammar_rule = grammar_rules[grammar_rule_key];
                                            $("#grammar_rules").append("<option value='" + grammar_rule['id'] + "' selected>" + grammar_rule['name'] + "</option>");
                                        }
                                        $("#grammar_rules").trigger('change');
                                        

                                        //answers fields
                                        $('.answers_type').hide();
                                        $( "#question_type option" ).val(Messages['question']['type']['slug']).trigger("change");
                                        $("#"+ Messages['question']['type']['slug']).fadeIn();

                                        var answers = Messages['question']['answers'];
                                        var MSQs_types = ['multiple_choice_question', 'multiple_answer_question', 'true_false_question']; // put the MCQs types in one array as ther have the same html structure
                                        if(jQuery.inArray(Messages['question']['type']['slug'], MSQs_types) != -1) { //check if the type of this question is one of the MCQs types
                                            if(answers.length <= 2 ){//in case the answers are only 2, so no need to add new rows to show answers as ther are 2 row by default
                                                switch (Messages['question']['type']['slug']) {
                                                    case 'multiple_choice_question':
                                                        $("#mcq_answer_row_1 input[type=text]").val(answers[0]['answer']);
                                                        if(answers[0]['right'] == 1){
                                                            $("#mcq_answer_row_1 input[type=radio]").prop("checked", true);
                                                        }else{
                                                            $("#mcq_answer_row_1 input[type=radio]").prop("checked", false);
                                                        }
                                                        
                                                        $("#mcq_answer_row_2 input[type=text]").val(answers[1]['answer']);
                                                        if(answers[1]['right'] == 1){
                                                            $("#mcq_answer_row_2 input[type=radio]").prop("checked", true);
                                                        }else{
                                                            $("#mcq_answer_row_2 input[type=radio]").prop("checked", false);
                                                        }
                                                    break;
                                                    case 'multiple_answer_question':
                                                        $("#maq_answer_row_1 input[type=text]").val(answers[0]['answer']);
                                                        if(answers[0]['right'] == 1){
                                                            $("#maq_answer_row_1 input[type=checkbox]").prop("checked", true);
                                                        }else{
                                                            $("#maq_answer_row_1 input[type=checkbox]").prop("checked", false);
                                                        }
                                                        
                                                        $("#maq_answer_row_2 input[type=text]").val(answers[1]['answer']);
                                                        if(answers[1]['right'] == 1){
                                                            $("#maq_answer_row_2 input[type=checkbox]").prop("checked", true);
                                                        }else{
                                                            $("#maq_answer_row_2 input[type=checkbox]").prop("checked", false);
                                                        }
                                                    break;
                                                
                                                    default:
                                                        break;
                                                }
                                            }else{//in case the answers are more than two answers
                                                $(".additional-row").remove(); //remove all of the other additional rows if existed and leave only the first 2 default rows
                                                var count = 1;
                                                for(answer_key in answers){
                                                    if(answers[answer_key]["right"] == 1){// in case the answer is among the right answers, it will be checked
                                                        if(count<=2){ // check this to put the first two answers in the default existing inputs
                                                            switch (Messages['question']['type']['slug']) {
                                                                case 'multiple_choice_question':
                                                                    $("#mcq_answer_row_"+count+" input[type=text]").val(answers[answer_key]['answer']);
                                                                    $("#mcq_answer_row_"+count+" input[type=radio]").prop("checked", true);
                                                                break;
                                                                case 'multiple_answer_question':
                                                                    $("#maq_answer_row_"+count+" input[type=text]").val(answers[answer_key]['answer']);
                                                                    $("#maq_answer_row_"+count+" input[type=checkbox]").prop("checked", true);
                                                                break;
                                                            }
                                                        }else{//add additional answers in new rows
                                                            addAnswerRow(answers[answer_key]["answer"], 'checked');
                                                        }
                                                        count++;
                                                    }else{// in case the answers is wrong, the readio or checknox won't be checked [just add the answers texts]
                                                        if(count<=2){ // check this to put the first two answers in the default existing inputs
                                                            switch (Messages['question']['type']['slug']) {
                                                                case 'multiple_choice_question':
                                                                    $("#mcq_answer_row_"+count+" input[type=text]").val(answers[answer_key]['answer']);
                                                                break;
                                                                case 'multiple_answer_question':
                                                                    $("#maq_answer_row_"+count+" input[type=text]").val(answers[answer_key]['answer']);
                                                                break;
                                                            }
                                                        }else{//add additional answers in new rows
                                                            addAnswerRow(answers[answer_key]["answer"]);
                                                        }
                                                        count++;
                                                    }
                                                    
                                                }
                                            }
                                        }else if(Messages['question']['type']['slug'] == "fill_in_blanks_question"){
                                            
                                            $('#fill_in_blanks_question').fadeIn();
                                            $(".additional-row").remove(); //remove all of the other additional rows if existed and leave only the first 2 default rows
                                            var count = 1;
                                            for(answer_key in answers){
                                                if(count<=1){ // check this to put the first two answers in the default existing inputs
                                                    $("#fib_answer_"+count).val(answers[answer_key]);
                                                }else{//add additional answers in new rows
                                                    addAnswerRow(answers[answer_key]);
                                                }
                                                count++;
                                            }
                                        }else if(Messages['question']['type']['slug'] == "scrambled_words_question"){
                                            
                                            $('#scrambled_words_question').fadeIn();
                                            $(".additional-row").remove(); //remove all of the other additional rows if existed and leave only the first 2 default rows
                                            var count = 1;
                                            for(answer_key in answers){
                                                if(count<=2){ // check this to put the first two answers in the default existing inputs
                                                    $("#sw_answer_"+count).val(answers[answer_key]);
                                                }else{//add additional answers in new rows
                                                    addAnswerRow(answers[answer_key]);
                                                }
                                                count++;
                                            }
                                        }
                                    }else if (key == "error") {//{{--if there is a handeled error--}}
                                        toastr.error(Messages[key]);
                                        $("#closeQuestionModal").click();
                                    }else if(key != "question" && key != "error"){//{{--if there is another validation error or an unhandeled one--}}
                                        toastr.error(Messages[key]);
                                        $("#closeQuestionModal").click();
                                    }
                                }
                            },
                            error: function(XMLHttpRequest, textStatus, errorThrown) {
                                toastr.error("Failed to load data.");
                            } 
                        })
                    }else if (button.data('process') == "copy"){
                        var question_id = button.data('questionid'); // Extract info from data-* attributes
                        $("#question").find('input[name="_method"]').val("Post");
                        $("#question").attr('action', "{{route('store.question', ['dictionary'=>$dictionary->id])}}");
                        $("#question_title").val("Loading...");
                        $("#question_text").val("Loading...");
                        $("#right_answer_comment").val("Loading...");
                        $("#wrong_answer_comment").val("Loading...");
                        $("#question_text").summernote("code", "Loading...");
                        $("#audio").val('');
                        //$("#track").attr('src', '');
                        $("#questionsubmitBtn").html("Create");
                        $("#delete_audio").prop("checked", false);
                        $("#native_site_question_1").prop("checked", true);

                        //answers' type
                        $('#question_type').closest("div[class=form-group]").hide();

                        //{{--load data of the question via ajax--}}
                        $.ajax({
                            url: "{{route('get.question.ajax', ['dictionary'=>$dictionary->id])}}/" + question_id,
                            type: 'post',
                            data: {
                                "_token": '{{csrf_token()}}'
                            },
                            success:function(Messages){
                                for (var key in Messages) {
                                    if (key == "question"){//{{--if there is no error--}}
                                        var question_title              = Messages['question']['title'];
                                        var question_text               = Messages['question']['question'];
                                        var audio                       = Messages['question']['audio'];
                                        var audio_type                  = Messages['question']['audio_type'];
                                        var right_answer_comment        = Messages['question']['comment_right'];
                                        var wrong_answer_comment        = Messages['question']['comment_wrong'];
                                        var tags                        = Messages['question']['tags'];
                                        var vocabulary                  = Messages['question']['vocab'];
                                        var grammar_rules               = Messages['question']['grammar_rules'];
                                        var native                      = Messages['question']['native'];

                                        $("#native_site_question_" + native).prop("checked", true);
                                        $("#question_title").val(question_title);
                                        $("#right_answer_comment").val(right_answer_comment);
                                        $("#wrong_answer_comment").val(wrong_answer_comment);
                                        $("#question_text").summernote("code", question_text);
                                        
                                        switch (audio_type) {
                                            case 'direct':
                                                if(audio != '' && audio != null){
                                                    player.source = {
                                                        type: 'audio',
                                                        title: '',
                                                        sources: [
                                                            {
                                                                src: audio + "?token=" + moment().unix(),
                                                                type: "audio/mp3",
                                                            }
                                                        ],
                                                    };
                                                    $("#audio_preview").show();
                                                    $("#audio_type_direct").prop("checked", true);
                                                    $("#audio_preview").show();
                                                    $("#direct_audio_link_section").show();
                                                    $("#audio_link").val(audio.replace('https://od.lk/s/', ''));
                                                }else{
                                                    player.source = {
                                                        type: 'audio',
                                                        title: '',
                                                        sources: [
                                                            
                                                        ],
                                                    };
                                                }
                                            break;
                                            
                                            default:
                                                $("#audio_preview").hide();
                                            break;
                                        }
                                        //tags
                                        $('#tags').val("").empty();
                                        for(tag_key in tags){
                                            var tag = tags[tag_key];
                                            $("#tags").append("<option value='" + tag['id'] + "' selected>" + tag['name'] + "</option>");
                                        }
                                        $("#tags").trigger('change');

                                        //vocab
                                        $('#vocab').val("").empty();
                                        for(vocab_key in vocabulary){
                                            var vocab = vocabulary[vocab_key];
                                            $("#vocab").append("<option value='" + vocab['id'] + "' selected>" + vocab['word'] + "</option>");
                                        }
                                        $("#vocab").trigger('change');

                                        //grammar_rules
                                        $('#grammar_rules').val("").empty();
                                        for(grammar_rule_key in grammar_rules){
                                            var grammar_rule = grammar_rules[grammar_rule_key];
                                            $("#grammar_rules").append("<option value='" + grammar_rule['id'] + "' selected>" + grammar_rule['name'] + "</option>");
                                        }
                                        $("#grammar_rules").trigger('change');
                                        

                                        //answers fields
                                        $('.answers_type').hide();
                                        $( "#question_type option" ).val(Messages['question']['type']['slug']).trigger("change");
                                        $("#"+ Messages['question']['type']['slug']).fadeIn();

                                        var answers = Messages['question']['answers'];
                                        var MSQs_types = ['multiple_choice_question', 'multiple_answer_question', 'true_false_question']; // put the MCQs types in one array as ther have the same html structure
                                        if(jQuery.inArray(Messages['question']['type']['slug'], MSQs_types) != -1) { //check if the type of this question is one of the MCQs types
                                            if(answers.length <= 2 ){//in case the answers are only 2, so no need to add new rows to show answers as ther are 2 row by default
                                                switch (Messages['question']['type']['slug']) {
                                                    case 'multiple_choice_question':
                                                        $("#mcq_answer_row_1 input[type=text]").val(answers[0]['answer']);
                                                        if(answers[0]['right'] == 1){
                                                            $("#mcq_answer_row_1 input[type=radio]").prop("checked", true);
                                                        }else{
                                                            $("#mcq_answer_row_1 input[type=radio]").prop("checked", false);
                                                        }
                                                        
                                                        $("#mcq_answer_row_2 input[type=text]").val(answers[1]['answer']);
                                                        if(answers[1]['right'] == 1){
                                                            $("#mcq_answer_row_2 input[type=radio]").prop("checked", true);
                                                        }else{
                                                            $("#mcq_answer_row_2 input[type=radio]").prop("checked", false);
                                                        }
                                                    break;
                                                    case 'multiple_answer_question':
                                                        $("#maq_answer_row_1 input[type=text]").val(answers[0]['answer']);
                                                        if(answers[0]['right'] == 1){
                                                            $("#maq_answer_row_1 input[type=checkbox]").prop("checked", true);
                                                        }else{
                                                            $("#maq_answer_row_1 input[type=checkbox]").prop("checked", false);
                                                        }
                                                        
                                                        $("#maq_answer_row_2 input[type=text]").val(answers[1]['answer']);
                                                        if(answers[1]['right'] == 1){
                                                            $("#maq_answer_row_2 input[type=checkbox]").prop("checked", true);
                                                        }else{
                                                            $("#maq_answer_row_2 input[type=checkbox]").prop("checked", false);
                                                        }
                                                    break;
                                                
                                                    default:
                                                        break;
                                                }
                                            }else{//in case the answers are more than two answers
                                                $(".additional-row").remove(); //remove all of the other additional rows if existed and leave only the first 2 default rows
                                                var count = 1;
                                                for(answer_key in answers){
                                                    if(answers[answer_key]["right"] == 1){// in case the answer is among the right answers, it will be checked
                                                        if(count<=2){ // check this to put the first two answers in the default existing inputs
                                                            switch (Messages['question']['type']['slug']) {
                                                                case 'multiple_choice_question':
                                                                    $("#mcq_answer_row_"+count+" input[type=text]").val(answers[answer_key]['answer']);
                                                                    $("#mcq_answer_row_"+count+" input[type=radio]").prop("checked", true);
                                                                break;
                                                                case 'multiple_answer_question':
                                                                    $("#maq_answer_row_"+count+" input[type=text]").val(answers[answer_key]['answer']);
                                                                    $("#maq_answer_row_"+count+" input[type=checkbox]").prop("checked", true);
                                                                break;
                                                            }
                                                        }else{//add additional answers in new rows
                                                            addAnswerRow(answers[answer_key]["answer"], 'checked');
                                                        }
                                                        count++;
                                                    }else{// in case the answers is wrong, the readio or checknox won't be checked [just add the answers texts]
                                                        if(count<=2){ // check this to put the first two answers in the default existing inputs
                                                            switch (Messages['question']['type']['slug']) {
                                                                case 'multiple_choice_question':
                                                                    $("#mcq_answer_row_"+count+" input[type=text]").val(answers[answer_key]['answer']);
                                                                break;
                                                                case 'multiple_answer_question':
                                                                    $("#maq_answer_row_"+count+" input[type=text]").val(answers[answer_key]['answer']);
                                                                break;
                                                            }
                                                        }else{//add additional answers in new rows
                                                            addAnswerRow(answers[answer_key]["answer"]);
                                                        }
                                                        count++;
                                                    }
                                                    
                                                }
                                            }
                                        }else if(Messages['question']['type']['slug'] == "fill_in_blanks_question"){
                                            
                                            $('#fill_in_blanks_question').fadeIn();
                                            $(".additional-row").remove(); //remove all of the other additional rows if existed and leave only the first 2 default rows
                                            var count = 1;
                                            for(answer_key in answers){
                                                if(count<=1){ // check this to put the first two answers in the default existing inputs
                                                    $("#fib_answer_"+count).val(answers[answer_key]);
                                                }else{//add additional answers in new rows
                                                    addAnswerRow(answers[answer_key]);
                                                }
                                                count++;
                                            }
                                        }else if(Messages['question']['type']['slug'] == "scrambled_words_question"){
                                            
                                            $('#scrambled_words_question').fadeIn();
                                            $(".additional-row").remove(); //remove all of the other additional rows if existed and leave only the first 2 default rows
                                            var count = 1;
                                            for(answer_key in answers){
                                                if(count<=1){ // check this to put the first two answers in the default existing inputs
                                                    $("#sw_answer_"+count).val(answers[answer_key]);
                                                }else{//add additional answers in new rows
                                                    addAnswerRow(answers[answer_key]);
                                                }
                                                count++;
                                            }
                                        }
                                    }else if (key == "error") {//{{--if there is a handeled error--}}
                                        toastr.error(Messages[key]);
                                        $("#closeQuestionModal").click();
                                    }else if(key != "question" && key != "error"){//{{--if there is another validation error or an unhandeled one--}}
                                        toastr.error(Messages[key]);
                                        $("#closeQuestionModal").click();
                                    }
                                }
                            },
                            error: function(XMLHttpRequest, textStatus, errorThrown) {
                                toastr.error("Failed to load data.");
                            } 
                        })
                    }
                });

                $("#question").submit(function(event){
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
                                    $('#questions').DataTable().ajax.reload(null, false);
                                    $("#closeQuestionModal").click();
                                }else if (key == "error") {//{{--if there is a handeled error--}}
                                    toastr.error(Messages[key]);
                                    submitButton.prop( 'disabled', false );
                                    submitButton.html(buttonText);
                                }else if(key != "success" && key != "error" && key != "data"){//{{--if there is another validation error or an unhandeled one--}}
                                    toastr.error(Messages[key]);
                                    submitButton.prop( 'disabled', false );
                                    submitButton.html(buttonText);
                                }
                            }
                        },
                        error: function(XMLHttpRequest, textStatus, errorThrown) {
                            toastr.error("Failed to complete the process.");
                            submitButton.prop( 'disabled', false );
                            submitButton.html(buttonText);
                        } 
                    })
                });
            //{{--############################# </add_or_edit_question> #############################--}}


            //{{--############################# <audio_type> #############################--}}
                $("#direct_audio_link_section").hide();
                $("#upload_audio_section").hide();
                $("input[name='audio_type']").on("click", function () {
                    switch ($(this).val()) {
                        case 'direct':
                            $("#direct_audio_link_section").show();
                            $("#upload_audio_section").hide();
                        break;
                        case 'upload':
                            $("#direct_audio_link_section").hide();
                            $("#upload_audio_section").show();
                        break;
                        default:
                            break;
                    }
                    
                })
            //{{--############################# </audio_type> #############################--}}


            
        });
        
        //{{--############################# <add_edit_questions_functions> #############################--}}
                    
            //{{--Add MSQs answers rows--}}
            function addAnswerRow(answerTxt = '', checked = '') {
                switch($( "#question_type option:selected" ).val()){
                    case "multiple_choice_question":
                        var nextRowIndex = parseInt($("#multiple_choice_question .mcq_answer_row").last().attr('data-row')) + 1;
                        $("#multiple_choice_question").append('<div id="mcq_answer_row_'+nextRowIndex+'" class="row mcq_answer_row margin-bottom-5 additional-row" data-row="'+nextRowIndex+'"> <div class="col-10"> <div class="input-group"> <div class="input-group-prepend" onclick="$(this).find(\'input\').prop(\'checked\', true);"> <span class="input-group-text"> <input value="'+nextRowIndex+'" id="mcq_answer_'+nextRowIndex+'" name="mcq_answers[]" type="radio" required ' + checked + '> </span> </div><input value="' + answerTxt + '" type="text" name="mcq_answers_texts[]" class="form-control check-rtl-dir" required> </div></div><div class="col-2 text-center"> <a href="javascript:void(0)" class="delete-row"> <i style="color: red;" class="fas fa-trash-alt fa-2x"></i> </a> </div></div>');
                    break;
                    case "multiple_answer_question":
                    var nextRowIndex = parseInt($("#multiple_answer_question .maq_answer_row").last().attr('data-row')) + 1;
                        $("#multiple_answer_question").append('<div id="maq_answer_row_'+nextRowIndex+'" class="row maq_answer_row margin-bottom-5 additional-row" data-row="'+nextRowIndex+'"> <div class="col-10"> <div class="input-group"> <div class="input-group-prepend"> <span class="input-group-text"> <input value="'+nextRowIndex+'" id="maq_answer_'+nextRowIndex+'" name="maq_answers[]" type="checkbox" ' + checked + '> </span> </div><input value="' + answerTxt + '" type="text" name="maq_answers_texts[]" class="form-control check-rtl-dir" required> </div></div><div class="col-2 text-center"> <a href="javascript:void(0)" class="delete-row"> <i style="color: red;" class="fas fa-trash-alt fa-2x"></i> </a> </div></div>');
                    break;
                    case "fill_in_blanks_question":
                    var nextRowIndex = parseInt($("#fill_in_blanks_question ol .fib_answer_row").last().attr('data-row')) + 1;
                    var html = '<li id="fib_answer_row_'+nextRowIndex+'" class="col-12 mb-2 fib_answer_row additional-row" data-row="'+nextRowIndex+'"><div class="row fib_answer_row_inputs" > <div class="col-10 fib_answer_row_inputs_text"> <input type="text" id="fib_answer_'+nextRowIndex+'" value="' + answerTxt + '" name="fib_answers_texts[]" required class="form-control check-rtl-dir"> </div> <div class="col-2 text-center"> <a href="javascript:void(0)" class="delete-row"> <i style="color: red;" class="fas fa-trash-alt fa-2x"></i> </a> </div></div></li>'
                        $("#fill_in_blanks_question ol").append(html);
                    break;
                    case "scrambled_words_question":
                    var nextRowIndex = parseInt($("#scrambled_words_question ol .sw_answer_row").last().attr('data-row')) + 1;
                    var html = '<li id="sw_answer_row_'+nextRowIndex+'" class="col-12 mb-2 sw_answer_row additional-row" data-row="'+nextRowIndex+'"><div class="row sw_answer_row_inputs" > <div class="col-10 sw_answer_row_inputs_text"> <input type="text" id="sw_answer_'+nextRowIndex+'" value="' + answerTxt + '" name="sw_answers_texts[]" required class="form-control check-rtl-dir"> </div> <div class="col-2 text-center"> <a href="javascript:void(0)" class="delete-row"> <i style="color: red;" class="fas fa-trash-alt fa-2x"></i> </a> </div></div></li>'
                        $("#scrambled_words_question ol").append(html);
                    break;
                }
            }

            //{{--remove MSQs answers rows--}}
            $(document).on("click",".delete-row",function (event) {
                switch($( "#question_type option:selected" ).val()){
                    case "multiple_choice_question":
                        if($("#multiple_choice_question .mcq_answer_row").length>2){
                            $(event.target).closest('.mcq_answer_row').remove();
                        }
                    break;
                    case "multiple_answer_question":
                        if($("#multiple_answer_question .maq_answer_row").length>2){
                            $(event.target).closest('.maq_answer_row').remove();
                        }
                    break;
                    case "fill_in_blanks_question":
                        if($("#fill_in_blanks_question .fib_answer_row").length>1){
                            $(event.target).closest('.fib_answer_row').remove();
                        }
                    break;
                    case "scrambled_words_question":
                        if($("#scrambled_words_question .sw_answer_row").length>2){
                            $(event.target).closest('.sw_answer_row').remove();
                        }
                    break;
                }
            });

        //{{--############################# </add_edit_questions_functions> #############################--}}

        //{{--############################# <initialize_summernote> #############################--}}
            $("#question_text").summernote({
                height: 300,                
                placeholder: 'Start typing your text...',
                toolbar: [
                    ['style', ['bold', 'italic', 'underline', 'clear']],
                    ['fontsize', ['fontsize']],
                    ['color', ['color']],
                    ['para', ['ul', 'ol', 'paragraph', 'ltr','rtl']],
                    ['insert', ['link','picture', 'video', 'hr', 'table']],
                    ['view', ['fullscreen', 'codeview']]

                ],
                dialogsInBody: true
            });
        //{{--############################# </initialize_summernote> #############################--}}


        //{{--############################# <custom_player> #############################--}}
            
            
            /* function playPause(state = "toggle") {
                var track = document.getElementById('track');
                var controlBtn = document.getElementById('play-pause');
                switch (state) {
                    case 'play':
                        track.play();
                        //controlBtn.textContent = "Pause";
                        controlBtn.className = "pause";
                    break;
                    case 'pause':
                        track.pause();
                        //controlBtn.textContent = "Play";
                        controlBtn.className = "play";
                    break;
                
                    default:
                        if (track.paused) {
                            track.play();
                            //controlBtn.textContent = "Pause";
                            controlBtn.className = "pause";
                        } else { 
                            track.pause();
                            //controlBtn.textContent = "Play";
                            controlBtn.className = "play";
                        }
                    break;
                }
                
            }

            controlBtn.addEventListener("click", playPause);
            track.addEventListener("ended", function() {
                controlBtn.className = "play";
            }); */
        //{{--############################# </custom_player> #############################--}}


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
