@extends('cp.layouts.adminMaster')
@section('head')
    <style>
        @media (min-width:769px) {
            .border_right {
                border-right: 1px solid #ddd;
                margin: 10px 0px;
            }
        }
        
    </style>
@endsection
@section('content')
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Create a new question</h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('view.questions') }}">Questions</a></li>
                        <li class="breadcrumb-item active">Create</li>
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
                            <h3 class="card-title">Question details</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body table-responsive">
                            <form action="{{ route('update.question', ['question'=>$question->id]) }}" id="question" enctype="multipart/form-data"
                                method="post">
                                @csrf
                                @method('patch')
                                <div class="row">
                                    <div class="col-12 col-md-9 border_right">
                                        <div class="form-group">
                                            <label for="title">Title</label>
                                            <input name="title" id="title" type="text" class="form-control check-rtl-dir"
                                                placeholder="Enter the title of this question." value="{{$question->title}}" required="required">
                                            <span id="titleHelpBlock" class="form-text text-muted">This appears right
                                                above the question text. You can write an explanation to what is
                                                requested to e done with the question.</span>
                                        </div>
                                        <div class="form-group">
                                            <label for="question_text" class="col-12 col-form-label">Question</label>
                                            <textarea id="question_text" name="question_text"
                                                placeholder="Write the question's content here."
                                                class="form-control editor" rows="5">{{$question->question}}</textarea>
                                        </div>
                                        <div class="form-group">
                                            <label for="question_type">Type</label>
                                            <select id="question_type" name="question_type"
                                                class="custom-select">
                                                <option value="{{$question->type['slug']}}">{{$question->type['name']}}</option>
                                            </select>
                                        </div>
                                        @if ($question->type['slug'] == "multiple_choice_question")
                                        {{--<multiple_choice_question>--}}
                                            <div id="multiple_choice_question" class="answers_type">
                                                @for($i=0; $i < count($question->answers);$i++)
                                                    <div id="mcq_answer_row_{{$i+1}}" class="row mcq_answer_row margin-bottom-5" data-row="{{$i+1}}">
                                                        <div class="col-10">
                                                            <div class="input-group">
                                                                <div class="input-group-prepend" onclick="$(this).find('input').prop('checked', true);">
                                                                    <span class="input-group-text">
                                                                    @if ($question->answers[$i]->right == "1")
                                                                        <input value="{{$i+1}}" id="mcq_answer_{{$i+1}}" name="mcq_answers[]" type="radio" checked required>
                                                                    @else
                                                                        <input value="{{$i+1}}" id="mcq_answer_{{$i+1}}" name="mcq_answers[]" type="radio" required>
                                                                    @endif
                                                                    </span>
                                                                </div>
                                                                <input value="{{$question->answers[$i]->answer}}" type="text" name="mcq_answers_texts[]" class="form-control check-rtl-dir" required>
                                                            </div>
                                                        </div>
                                                        @if ($i+1> 2)
                                                            <div class="col-2 text-center">
                                                                <a href="javascript:void(0)" class="delete-row">
                                                                    <i style="color: red;" class="fas fa-trash-alt fa-2x"></i>
                                                                </a>
                                                            </div>
                                                        @endif
                                                    </div>
                                                @endfor
                                            </div>
                                        {{--</multiple_choice_question>--}}
                                        @endif
                                        @if ($question->type['slug'] == "multiple_answer_question")
                                        {{--<multiple_answer_question>--}}
                                            <div id="multiple_answer_question" class="answers_type">
                                                @for($i=0; $i < count($question->answers);$i++)
                                                    <div id="maq_answer_row_{{$i+1}}" class="row maq_answer_row margin-bottom-5" data-row="{{$i+1}}">
                                                        <div class="col-10">
                                                            <div class="input-group">
                                                                <div class="input-group-prepend">
                                                                    <span class="input-group-text">
                                                                        @if ($question->answers[$i]->right == "1")
                                                                            <input value="{{$i+1}}" id="maq_answer_{{$i+1}}" name="maq_answers[]" type="checkbox" checked>
                                                                        @else
                                                                            <input value="{{$i+1}}" id="maq_answer_{{$i+1}}" name="maq_answers[]" type="checkbox">
                                                                        @endif
                                                                    </span>
                                                                </div>
                                                                <input value="{{$question->answers[$i]->answer}}" type="text" name="maq_answers_texts[]" class="form-control check-rtl-dir" required>
                                                            </div>
                                                        </div>
                                                        @if ($i+1> 2)
                                                            <div class="col-2 text-center">
                                                                <a href="javascript:void(0)" class="delete-row">
                                                                    <i style="color: red;" class="fas fa-trash-alt fa-2x"></i>
                                                                </a>
                                                            </div>
                                                        @endif
                                                    </div>
                                                @endfor
                                            </div>
                                        {{--</multiple_answer_question>--}}
                                        @endif
                                        @if ($question->type['slug'] == "true_false_question")
                                        {{--<true_false_question>--}}
                                            <div id="true_false_question" class="answers_type">
                                                @for($i=0; $i < count($question->answers);$i++)
                                                    <div id="tfq_answer_row_{{$i+1}}" class="row tfq_answer_row margin-bottom-5" data-row="{{$i+1}}">
                                                        <div class="col-12">
                                                            <div class="input-group">
                                                                <div class="input-group-prepend" onclick="$(this).find('input').prop('checked', true);">
                                                                    <span class="input-group-text">
                                                                        @if ($question->answers[$i]->right == "1")
                                                                            <input value="{{$i+1}}" id="tfq_answer_{{$i+1}}" name="tfq_answers[]" type="radio" checked required>
                                                                        @else
                                                                            <input value="{{$i+1}}" id="tfq_answer_{{$i+1}}" name="tfq_answers[]" type="radio" required>
                                                                        @endif
                                                                    </span>
                                                                </div>
                                                                <input type="text" value="{{$question->answers[$i]->answer}}" name="tfq_answers_texts[]" class="form-control check-rtl-dir" onclick="$(this).closest('.input-group').find('input[type=\'radio\']').click();" readonly>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endfor
                                            </div>
                                        {{--</true_false_question>--}}
                                        @endif
                                        <button id="add_row" onclick="addAnswerRow()" type="button" class="form-control btn btn-success">(+)</button>
                                    </div>

                                    <div class="col-12 col-md-3">
                                        <div class="form-group">
                                            <label for="tags">Tags</label>
                                            <input type="text" class="form-control" name="tags" id="tags" value="{{$question->tags}}" />
                                            <span id="question_tagsHelpBlock" class="form-text text-muted">You can use
                                                this to make it easier to filter questions later in the Questions
                                                Bank</span>
                                        </div>
                                        <div class="form-group">
                                            <label for="vocab">Question vocab</label>
                                            <select id="vocab" name="vocab[]" class="form-control selectpicker" multiple>
                                                @foreach ($question->vocab as $word)
                                                    <option value="{{$word['id']}}">{{$word['text']}}</option>
                                                @endforeach
                                            </select>
                                            <span id="question_vocabHelpBlock" class="form-text text-muted">The
                                                vocabulary this question tests</span>
                                        </div>
                                        <div class="form-group">
                                            <label for="right_answer_comment">Right answer comment:</label>
                                            <textarea name="right_answer_comment" id="right_answer_comment"
                                                class="form-control check-rtl-dir" rows="3" style="resize: none;">{{$question->comment_right}}</textarea>
                                            <span id="question_rightAnswerCommentHelpBlock"
                                                class="form-text text-muted"> This appears right after a question has
                                                been answered right. (Only when quizzes' comments enabled)</span>
                                        </div>
                                        <div class="form-group">
                                            <label for="wrong_answer_comment">Wrong answer comment:</label>
                                            <textarea name="wrong_answer_comment" id="wrong_answer_comment"
                                                class="form-control check-rtl-dir" rows="3" style="resize: none;">{{$question->comment_wrong}}</textarea>
                                            <span id="question_wrongAnswerCommentHelpBlock"
                                                class="form-text text-muted">This appears right after a question has
                                                been answered wrong. (Only when quizzes' comments enabled)</span>
                                        </div>
                                    </div>
                                </div>
                                <button type="submit" value="Create" class="btn btn-primary btn-block">Update</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
    <x-Tinymce />
@endsection

@section('js-codes')
    <script>
        @if ($question->type['slug'] != "true_false_question")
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
                }           
                //$(this).closest('.row').remove();
            });
            function addAnswerRow() {
                switch($( "#question_type option:selected" ).val()){
                    case "multiple_choice_question":
                        var lastRowIndex = parseInt($("#multiple_choice_question .mcq_answer_row").last().attr('data-row')) + 1;
                        $("#multiple_choice_question").append('<div id="mcq_answer_row_'+lastRowIndex+'" class="row mcq_answer_row margin-bottom-5" data-row="'+lastRowIndex+'"> <div class="col-10"> <div class="input-group"> <div class="input-group-prepend" onclick="$(this).find(\'input\').prop(\'checked\', true);"> <span class="input-group-text"> <input value="'+lastRowIndex+'" id="mcq_answer_'+lastRowIndex+'" name="mcq_answers[]" type="radio" required> </span> </div><input value="" type="text" name="mcq_answers_texts[]" class="form-control check-rtl-dir" required> </div></div><div class="col-2 text-center"> <a href="javascript:void(0)" class="delete-row"> <i style="color: red;" class="fas fa-trash-alt fa-2x"></i> </a> </div></div>');
                    break;
                    case "multiple_answer_question":
                    var lastRowIndex = parseInt($("#multiple_answer_question .maq_answer_row").last().attr('data-row')) + 1;
                        $("#multiple_answer_question").append('<div id="maq_answer_row_'+lastRowIndex+'" class="row maq_answer_row margin-bottom-5" data-row="'+lastRowIndex+'"> <div class="col-10"> <div class="input-group"> <div class="input-group-prepend" onclick="$(this).find(\'input\').prop(\'checked\', true);"> <span class="input-group-text"> <input value="'+lastRowIndex+'" id="maq_answer_'+lastRowIndex+'" name="maq_answers[]" type="checkbox"> </span> </div><input value="" type="text" name="maq_answers_texts[]" class="form-control check-rtl-dir" required> </div></div><div class="col-2 text-center"> <a href="javascript:void(0)" class="delete-row"> <i style="color: red;" class="fas fa-trash-alt fa-2x"></i> </a> </div></div>');
                    break;
                }
            }
        @endif
        $().ready(function() {

            /* {{--<answers_form_fields>--}} */
                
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
                    $('.answers_type').hide();
                    $('.answers_type input').removeAttr('required');
                    $("#"+ $(this).val() + " input").prop('required',true);
                    //{{--remove required from check boxes in order not to force the user to check them all--}}
                    if($(this).val() == "multiple_answer_question"){
                        $("#multiple_answer_question input[type=checkbox]").prop('required',false);
                    }
                    $("#"+ $(this).val()).fadeIn();
                    //{{--hide the add row buton in true/false question as it'll be useless--}}
                    if($(this).val() == "true_false_question"){
                        $("#add_row").hide();
                    }else{
                        $("#add_row").fadeIn();
                    }
                });
            /* {{--</answers_form_fields>--}} */
            
            $("#question").submit(function(event) {
               /* //{{--in case it's maq I need to make sure there's at least one selected answer--}}
                if($("#question_type").val() == "multiple_answer_question"){
                    checked = $("#multiple_answer_question input[type=checkbox]:checked").length;
                    if(!checked) {
                        toastr.error("You must check at least one answer.");
                        return false;
                    }
                }
                event.preventDefault();
                $('button[type=submit], input[type=submit]').prop('disabled', true);
                $('button[type=submit], input[type=submit]').html(
                    '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span>'
                    );
                 {{--$.ajax({
                    url: '{{ route('
                    store.question ') }}',
                    type: "post",
                    data: new FormData(this),
                    contentType: false,
                    processData: false,
                    success: function(Messages) {
                        for (var key in Messages) {
                            if (key == "success") {
                                toastr.success(Messages[key]);
                                $("#question").trigger('reset');
                                $('.selectpicker').val(null).trigger("change");;
                            } else {
                                toastr.error(Messages[key]);
                            }
                        }
                        $('button[type=submit], input[type=submit]').prop('disabled', false);
                        $('button[type=submit], input[type=submit]').html("Create");
                    },
                    error: function(XMLHttpRequest, textStatus, errorThrown) {
                        toastr.error("Failed to create the question.");
                        $('button[type=submit], input[type=submit]').prop('disabled', false);
                        $('button[type=submit], input[type=submit]').html("Create");
                    }
                })--}} */
            }); 
            /* {{--<tags>--}}*/
                //{{-- 1- initialize the token field --}}
                    $('#tags').tokenfield({
                        autocomplete: {
                            source: ['red','blue','green','yellow','violet','brown','purple','black','white'],
                            delay: 100
                        },
                        showAutocompleteOnFocus: true
                    })
                //{{-- 2- prevent duplicate tokens from being entered --}}
                    $('#tags').on('tokenfield:createtoken', function (event) {
                        var existingTokens = $(this).tokenfield('getTokens');
                        $.each(existingTokens, function(index, token) {
                            if (token.value === event.attrs.value)
                                event.preventDefault();
                        });
                    });
            /* {{--</tags>--}} */

            /* {{--<vocab>--}}*/
                //{{-- initialize the select2--}}
                    $('#vocab').select2({
                        theme: 'bootstrap4',
                        minimumInputLength:1,
                        ajax: {
                            url: function (params) {
                                return '/admincp/universal-dictionary/' + params.term;
                            },
                            type:"post",
                            data:{"_token":"{{csrf_token()}}"},
                            processResults:function(response){
                                console.log(response);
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
                
            /* {{--</vocab>--}} */
        })
    </script>
@endsection
