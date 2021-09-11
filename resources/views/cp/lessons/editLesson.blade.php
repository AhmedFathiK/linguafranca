@extends('cp.layouts.adminMaster')
@section('head')
<style>
    #image-preview{
        display: block;
        width: 100px;
        height: 100px;
    }
    @media (min-width:769px){
        .border_right{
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
                    <h1 class="m-0">Edit a new lesson</h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('view.courses') }}">Courses</a></li>
                        <li class="breadcrumb-item"><a href="{{route('show.course', ['course'=>$course->id])}}">{{ $course->name }}</a></li>
                        <li class="breadcrumb-item">{{ $level->name }}</li>
                        <li class="breadcrumb-item">Lessons</li>
                        <li class="breadcrumb-item active">{{$lesson->title}}</li>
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
                            <h3 class="card-title">Lesson details</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <form action="{{ route('store.lesson', ['course' => $course->id, 'level' => $level->id]) }}"
                                id="lesson" enctype="multipart/form-data" method="post">
                                @method('patch')
                                @csrf
                                <div class="row">
                                    <div class="col-12 col-md-9 border_right">
                                        <div class="form-group">
                                            <label>Title</label>
                                            <input name="title" id="title" type="text" value="{{$lesson->title}}" class="form-control"
                                                placeholder="Enter the title of this lesson." required="required">
                                        </div>
                                        <div class="form-group">
                                            <label for="lesson_text" class="col-12 col-form-label">Content:</label>
                                            <textarea id="lesson_text" name="lesson_text"
                                                placeholder="Write the lesson's content here."
                                                class="form-control editor">{{$lesson->text}}</textarea>
                                        </div>
                                        <div class="form-group">
                                            <label>Image:</label>
                                            <img src="{{url('/')}}{{$lesson['image']}}" alt="Lesson image review" id="image-preview">
                                            <input name="image" class="form-control" type="file"
                                            onchange="readURL(this);" accept="image/png, image/jpeg ">
                                            <span id="image_description" class="form-text text-muted">You can assign an
                                                image to the lesson as a thumbnail.</span>
                                        </div>
                                        <div class="form-group">
                                            <label>Description:</label>
                                            <textarea name="description" class="form-control" rows="3"
                                                placeholder="Enter a description that helps students understand what the content of this lesson about."
                                                required="required" style="resize: none;">{{$lesson->description}}</textarea>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-3">
                                        <div class="form-group">
                                            <label>State</label>
                                            <select name="state" id="state" class="form-control selectpicker">
                                                @if ($lesson->state == "public")
                                                    <option value="public" selected>Public</option>
                                                @else
                                                    <option value="public">Public</option>
                                                @endif
                                                @if ($lesson->state == "private")
                                                    <option value="private" selected>Private</option>
                                                @else
                                                    <option value="private">Private</option>
                                                @endif
                                            </select>
                                        </div>
                                        
                                        <div class="form-group">
                                            <label>Should the student pass all the following chosen quizzes?</label>
                                            <div>
                                                @if($lesson->pass_all_quizzes == 1)
                                                <div class="custom-control custom-radio custom-control-inline">
                                                    <input name="pass_quizzes" id="pass_quizzes_1" type="radio" required="required" class="custom-control-input" value="1" checked>
                                                    <label for="pass_quizzes_1" class="custom-control-label">Yes</label>
                                                </div> 
                                                <div class="custom-control custom-radio custom-control-inline">
                                                    <input name="pass_quizzes" id="pass_quizzes_0" type="radio" required="required" class="custom-control-input" value="0">
                                                    <label for="pass_quizzes_0" class="custom-control-label">No</label>
                                                </div>
                                                @else
                                                <div class="custom-control custom-radio custom-control-inline">
                                                    <input name="pass_quizzes" id="pass_quizzes_1" type="radio" required="required" class="custom-control-input" value="1" >
                                                    <label for="pass_quizzes_1" class="custom-control-label">Yes</label>
                                                </div> 
                                                <div class="custom-control custom-radio custom-control-inline">
                                                    <input name="pass_quizzes" id="pass_quizzes_0" type="radio" required="required" class="custom-control-input" value="0" checked>
                                                    <label for="pass_quizzes_0" class="custom-control-label">No</label>
                                                </div>
                                                @endif
                                                
                                                
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label>Unlocked by</label>
                                            <select name="unlocked_by[]" id="unlocked_by" class="form-control selectpicker" multiple>
                                                @foreach ($quizzes as $quiz)
                                                    @if (in_array($quiz->id, $lesson->unlocked_by))
                                                        <option value="{{ $quiz['id'] }}" selected>{{ $quiz['name'] }}</option>
                                                    @else
                                                        <option value="{{ $quiz['id'] }}">{{ $quiz['name'] }}</option>
                                                    @endif
                                                @endforeach
                                            </select>
                                            
                                        </div>
                                        <div class="form-group">
                                            <label>Quizzes after lesson</label>
                                                
                                            <select name="quizzes[]" id="quizzes" class="form-control selectpicker" multiple>
                                                @foreach ($quizzes as $quiz)
                                                    @if (array_key_exists($quiz->id, $lesson->quizzes))
                                                        <option value="{{ $quiz->id }}" selected>{{ $quiz->name }}</option>
                                                    @else
                                                        <option value="{{ $quiz->id }}">{{ $quiz->name }}</option>
                                                    @endif
                                                @endforeach
                                            </select>
                                            
                                        </div>
                                        <div class="form-group">
                                            <label for="vocab">Lesson vocab</label>
                                            <select id="vocab" name="vocab[]" class="form-control" multiple>
                                                @foreach ($lesson->vocab as $word)
                                                    <option value="{{$word->id}}">{{$word->word}}</option>
                                                @endforeach
                                                
                                            </select>
                                            <span id="question_vocabHelpBlock" class="form-text text-muted">The
                                                vocabulary this question tests</span>
                                        </div>
                                        <div class="form-group">
                                            <label for="grammar_rules">Grammar</label>
                                            <select id="grammar_rules" name="grammar_rules[]" class="form-control" multiple>
                                                @foreach ($lesson->grammar_rules as $rule)
                                                    <option value="{{$rule->id}}">{{$rule->name}}</option>
                                                @endforeach
                                            </select>
                                            <span id="question_grammar_ruleHelpBlock" class="form-text text-muted">The
                                                grammar rules this lesson explains</span>
                                        </div>
                                    </div>
                                </div>

                                <button type="submit" value="Add" class="btn btn-primary btn-block">Update</button>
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
        $().ready(function() {
            //{{--############################# <vocab> #############################--}}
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
                                    return '{{route("view.grammar.rules.ajax", ["search"=>"undefined"])}}';
                                }else{
                                    var term = params.term.trim();
                                    if(term == ""){
                                        return '{{route("view.grammar.rules.ajax", ["search"=>"undefined"])}}';
                                    }else{
                                        return '{{route("view.grammar.rules.ajax")}}/'+ term +'';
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

            $("#lesson").submit(function(event) {
                event.preventDefault();
                $('button[type=submit], input[type=submit]').prop('disabled', true);
                $('button[type=submit], input[type=submit]').html(
                    '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span>'
                );
                $.ajax({
                    url: "{{route('update.lesson', ['course'=> $course->id, 'level'=> $level->id, 'lesson'=> $lesson->id])}}",
                    type: "post",
                    data: new FormData(this),
                    contentType: false,
                    processData: false,
                    success: function(Messages) {
                        for (var key in Messages) {
                            if (key == "success") {
                                toastr.success(Messages[key]);
                                
                            } else {
                                toastr.error(Messages[key]);
                            }
                        }
                        $('button[type=submit], input[type=submit]').prop('disabled', false);
                        $('button[type=submit], input[type=submit]').html("Update");
                    },
                    error: function(XMLHttpRequest, textStatus, errorThrown) {
                        toastr.error("Failed to update the lesson.");
                        $('button[type=submit], input[type=submit]').prop('disabled', false);
                        $('button[type=submit], input[type=submit]').html("Update");
                    }
                })
            });

        })
        function readURL(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function (e) {
                    $('#image-preview').attr('src', e.target.result);
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
@endsection
