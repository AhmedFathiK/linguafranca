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
                    <h1 class="m-0">Create a new quiz</h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{route('dashboard')}}/">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{route('view.quizzes')}}">Quizzes</a></li>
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
                            <h3 class="card-title">Quiz details</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body table-responsive">
                            <form action="{{route('update.quiz', ['quiz'=> $quiz->id])}}" id="quiz" enctype="multipart/form-data" method="post">
                                @csrf
                                @method('patch')
                                <div class="row">
                                    <div class="col-12 col-md-9 left-column border_right">
                                        <div class="form-group">
                                            <label>Name</label>
                                            <input name="name" value="{{$quiz->name}}" id="name" type="text" class="form-control" placeholder="Enter the name of this quiz." required="required">
                                        </div>
                                        <div class="form-group" >
                                            <label>Description</label>
                                            <textarea name="description" class="form-control" rows="3" placeholder="Enter a description that helps students understand what the content of this quiz about." required="required">{{$quiz->description}}</textarea>
                                        </div> 
                                        <div class="form-group">
                                            <img id="image-preview" src="{{$quiz->image}}" alt="Course image preview">
                                            <label>Image: <span style="font-size: smaller">it's preferred to be round-shaped.</span></label>
                                            <input name="image" class="form-control" type="file" onchange="readURL(this);" accept="image/png, image/jpeg ">
                                        </div>
                                        <div class="form-group">
                                            <Label for="course">Course:</Label>
                                            <select id="course" name="course" class="form-control" required>
                                                <option label="Select A Course"></option>
                                                <option value="{{$quiz->course->id}}" selected>{{$quiz->course->name}}</option>
                                            </select>
                                        </div> 
                                        <div class="form-group">
                                            <label>limited time</label>
                                            <input name="limited_time" id="limited_time" type="number" value="{{$quiz->limited_time / 60}}" min="0" max="43200"  class="form-control" required>
                                        </div>
                                        <div class="form-group">
                                            <label>Unlocked by</label>
                                            <select name="unlocked_by[]" id="unlocked_by"
                                                class="form-control selectpicker" multiple>
                                                @foreach ($quizzes as $unlocker_quiz)
                                                    @if(in_array($unlocker_quiz->id, $quiz->unlocked_by) )
                                                        <option value="{{ $unlocker_quiz['id'] }}" selected>{{ $unlocker_quiz['name'] }}</option>
                                                    @else
                                                    <option value="{{ $unlocker_quiz['id'] }}">{{ $unlocker_quiz['name'] }}</option>
                                                    @endif
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-3 right-column">
                                        <div class="form-group">
                                            <label>Show comments? {{$quiz->show_comments}}</label>
                                            <div class="custom-control custom-radio custom-control">
                                                @if($quiz->show_comments == "1")
                                                    <input name="show_comments" id="show_comments_1" type="radio" required="required" class="custom-control-input" value="1" checked>
                                                @else
                                                <input name="show_comments" id="show_comments_1" type="radio" required="required" class="custom-control-input" value="1">
                                                @endif
                                                <label for="show_comments_1" class="custom-control-label">Yes</label>
                                            </div> 
                                            <div class="custom-control custom-radio custom-control">
                                                @if($quiz->show_comments == "0")
                                                    <input name="show_comments" id="show_comments_0" type="radio" required="required" class="custom-control-input" value="0" checked>
                                                @else
                                                <input name="show_comments" id="show_comments_0" type="radio" required="required" class="custom-control-input" value="0">
                                                @endif   
                                                <label for="show_comments_0" class="custom-control-label">No</label>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label>Paginate questions?</label>
                                            <div class="custom-control custom-radio custom-control">
                                                @if($quiz->paginate_questions == "1")
                                                    <input name="paginate_questions" id="paginate_questions_1" type="radio" required="required" class="custom-control-input" value="1" checked>
                                                @else
                                                    <input name="paginate_questions" id="paginate_questions_1" type="radio" required="required" class="custom-control-input" value="1">
                                                @endif
                                                <label for="paginate_questions_1" class="custom-control-label">Yes</label>
                                            </div> 
                                            <div class="custom-control custom-radio custom-control">
                                                @if($quiz->paginate_questions == "0")
                                                    <input name="paginate_questions" id="paginate_questions_0" type="radio" required="required" class="custom-control-input" value="0" checked>
                                                @else
                                                    <input name="paginate_questions" id="paginate_questions_0" type="radio" required="required" class="custom-control-input" value="0">
                                                @endif
                                                <label for="paginate_questions_0" class="custom-control-label">No</label>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label>Allow retake?</label>
                                            <div class="custom-control custom-radio custom-control">
                                                @if($quiz->allow_retake == "1")
                                                    <input name="allow_retake" id="allow_retake_1" type="radio" required="required" class="custom-control-input" value="1" checked>
                                                @else
                                                    <input name="allow_retake" id="allow_retake_1" type="radio" required="required" class="custom-control-input" value="1">
                                                @endif
                                                <label for="allow_retake_1" class="custom-control-label">Yes</label>
                                            </div> 
                                            <div class="custom-control custom-radio custom-control">
                                                @if($quiz->allow_retake == "0")
                                                    <input name="allow_retake" id="allow_retake_0" type="radio" required="required" class="custom-control-input" value="0" checked>
                                                @else
                                                    <input name="allow_retake" id="allow_retake_0" type="radio" required="required" class="custom-control-input" value="0">
                                                @endif
                                                <label for="allow_retake_0" class="custom-control-label">No</label>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label>Shuffle questions for every students?</label>
                                            <div class="custom-control custom-radio custom-control">
                                                @if($quiz->shuffle_questions == "1")
                                                    <input name="shuffle_questions" id="shuffle_questions_1" type="radio" required="required" class="custom-control-input" value="1" checked>
                                                @else
                                                    <input name="shuffle_questions" id="shuffle_questions_1" type="radio" required="required" class="custom-control-input" value="1">
                                                @endif
                                                <label for="shuffle_questions_1" class="custom-control-label">Yes</label>
                                            </div> 
                                            <div class="custom-control custom-radio custom-control">
                                                @if($quiz->shuffle_questions == "0")
                                                    <input name="shuffle_questions" id="shuffle_questions_0" type="radio" required="required" class="custom-control-input" value="0" checked>
                                                @else
                                                    <input name="shuffle_questions" id="shuffle_questions_0" type="radio" required="required" class="custom-control-input" value="0">
                                                @endif
                                                <label for="shuffle_questions_0" class="custom-control-label">No</label>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label>Shuffle answers on refresh?</label>
                                            <div class="custom-control custom-radio custom-control">
                                                @if($quiz->shuffle_answers == "1")
                                                    <input name="shuffle_answers" id="shuffle_answers_1" type="radio" required="required" class="custom-control-input" value="1" checked>
                                                @else
                                                    <input name="shuffle_answers" id="shuffle_answers_1" type="radio" required="required" class="custom-control-input" value="1">
                                                @endif
                                                <label for="shuffle_answers_1" class="custom-control-label">Yes</label>
                                            </div> 
                                            <div class="custom-control custom-radio custom-control">
                                                @if($quiz->shuffle_answers == "0")
                                                    <input name="shuffle_answers" id="shuffle_answers_0" type="radio" required="required" class="custom-control-input" value="0" checked>
                                                @else
                                                    <input name="shuffle_answers" id="shuffle_answers_0" type="radio" required="required" class="custom-control-input" value="0">
                                                @endif
                                                <label for="shuffle_answers_0" class="custom-control-label">No</label>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label>Show user's statistics?</label>
                                            <div class="custom-control custom-radio custom-control">
                                                @if($quiz->show_statistics == "1")
                                                    <input name="show_statistics" id="show_statistics_1" type="radio" required="required" class="custom-control-input" value="1" checked>
                                                @else
                                                    <input name="show_statistics" id="show_statistics_1" type="radio" required="required" class="custom-control-input" value="1">
                                                @endif
                                                <label for="show_statistics_1" class="custom-control-label">Yes</label>
                                            </div> 
                                            <div class="custom-control custom-radio custom-control">
                                                @if($quiz->show_statistics == "0")
                                                    <input name="show_statistics" id="show_statistics_0" type="radio" required="required" class="custom-control-input" value="0" checked>
                                                @else
                                                    <input name="show_statistics" id="show_statistics_0" type="radio" required="required" class="custom-control-input" value="0">
                                                @endif
                                                <label for="show_statistics_0" class="custom-control-label">No</label>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label>Show answers after quiz completion?</label>
                                            <div class="custom-control custom-radio custom-control">
                                                @if($quiz->show_answers == "1")
                                                    <input name="show_answers" id="show_answers_1" type="radio" required="required" class="custom-control-input" value="1" checked>
                                                @else
                                                    <input name="show_answers" id="show_answers_1" type="radio" required="required" class="custom-control-input" value="1">
                                                @endif
                                                <label for="show_answers_1" class="custom-control-label">Yes</label>
                                            </div> 
                                            <div class="custom-control custom-radio custom-control">
                                                @if($quiz->show_answers == "0")
                                                    <input name="show_answers" id="show_answers_0" type="radio" required="required" class="custom-control-input" value="0" checked>
                                                @else
                                                    <input name="show_answers" id="show_answers_0" type="radio" required="required" class="custom-control-input" value="0">
                                                @endif
                                                <label for="show_answers_0" class="custom-control-label">No</label>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label>Should all the answers be right?</label>
                                            <div class="custom-control custom-radio custom-control">
                                                @if($quiz->should_answer_all_right == "1")
                                                    <input name="should_answer_all_right" id="should_answer_all_right_1" type="radio" required="required" class="custom-control-input" value="1" checked>
                                                @else
                                                    <input name="should_answer_all_right" id="should_answer_all_right_1" type="radio" required="required" class="custom-control-input" value="1">
                                                @endif
                                                <label for="should_answer_all_right_1" class="custom-control-label">Yes</label>
                                            </div> 
                                            <div class="custom-control custom-radio custom-control">
                                                @if($quiz->should_answer_all_right == "0")
                                                    <input name="should_answer_all_right" id="should_answer_all_right_0" type="radio" required="required" class="custom-control-input" value="0" checked>
                                                @else
                                                    <input name="should_answer_all_right" id="should_answer_all_right_0" type="radio" required="required" class="custom-control-input" value="0">
                                                @endif
                                                <label for="should_answer_all_right_0" class="custom-control-label">No</label>
                                            </div>
                                        </div>
                                        @if (hasAbility('edit_quizzes'))
                                            <div class="form-group">
                                                <label>Native site quiz?</label>
                                                <div class="custom-control custom-radio custom-control">
                                                    @if($quiz->native == "1")
                                                        <input name="native_site_quiz" id="native_site_quiz_1" type="radio" required="required" class="custom-control-input" value="1" checked>
                                                    @else
                                                        <input name="native_site_quiz" id="native_site_quiz_1" type="radio" required="required" class="custom-control-input" value="1">
                                                    @endif
                                                    <label for="native_site_quiz_1" class="custom-control-label">Yes</label>
                                                </div> 
                                                <div class="custom-control custom-radio custom-control">
                                                    @if($quiz->native == "0")
                                                        <input name="native_site_quiz" id="native_site_quiz_0" type="radio" required="required" class="custom-control-input" value="0" checked>
                                                    @else
                                                        <input name="native_site_quiz" id="native_site_quiz_0" type="radio" required="required" class="custom-control-input" value="0">
                                                    @endif
                                                    <label for="native_site_quiz_0" class="custom-control-label">No</label>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                
                                
                                <button type="submit" class="btn btn-primary btn-block" >Update</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->

@endsection

@section('js-codes')
<script>
    $().ready(function(){
        //{{--initialize courses select2--}}
        $("#course").select2({
            theme: 'bootstrap4',
            placeholder: "Select A Course",
            allowClear: true,
            minimumInputLength: 2,
            ajax: {
                url: function (params) {
                    if(params.term == null){
                        return '/admincp/courses/ajax/undefined/all';
                    }else{
                        var term = params.term.trim();
                        if(term == ""){
                            return '/admincp/courses/ajax/undefined/all';
                        }else{
                            return '/admincp/courses/ajax/'+ term +'/all';
                        }
                    }
                },
                type:"get",
                processResults:function(response){
                    return {results: response}
                },
                delay:250
            }
        });

        $("#quiz").submit(function(event){
            event.preventDefault();
            $( 'button[type=submit], input[type=submit]' ).prop( 'disabled', true );
			$( 'button[type=submit], input[type=submit]' ).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span>' );
            $.ajax({
                url:"{{route('update.quiz', ['quiz'=> $quiz->id])}}",
                type:"post",
                data:  new FormData(this),
                contentType: false,
                processData:false,
                success:function(Messages){
                    for (var key in Messages) {
                        if (key == "success"){
                            toastr.success(Messages[key]);
                        }else{
                            toastr.error(Messages[key]);
                        }
                    }
                    $( 'button[type=submit], input[type=submit]' ).prop( 'disabled', false );
					$( 'button[type=submit], input[type=submit]' ).html("Update" );
                } ,
                error: function(XMLHttpRequest, textStatus, errorThrown) {
                    toastr.error("Failed to create the quiz.");
                    $( 'button[type=submit], input[type=submit]' ).prop( 'disabled', false );
					$( 'button[type=submit], input[type=submit]' ).html("Update" );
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
