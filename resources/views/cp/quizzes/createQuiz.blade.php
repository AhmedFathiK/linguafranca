@extends('layouts.admin-master')
@section('css')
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
@section('page-header')
<div class="breadcrumb-header justify-content-between">
    <div class="my-auto">
        <div class="d-flex">
            <h4 class="content-title mb-0 my-auto">Quizzes</h4><span class="text-muted mt-1 tx-13 mx-2 mb-0">/ Create A New Quiz</span>
        </div>
    </div>
    <div class="d-flex my-xl-auto right-content"></div>
</div>
@endsection
@section('content')
    <!-- Main content -->
    <section class="content">
        <div class="content-container">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <!-- /.card-header -->
                        <div class="card-body table-responsive">
                            <form action="{{route('store.quiz')}}" id="quiz" enctype="multipart/form-data" method="post">
                                @csrf
                                <div class="row">
                                    <div class="col-12 col-md-9 left-column border_right">
                                        <div class="form-group">
                                            <label>Name</label>
                                            <input name="name" id="name" type="text" class="form-control" placeholder="Enter the name of this quiz." required="required">
                                        </div>
                                        <div class="form-group" >
                                            <label>Description</label>
                                            <textarea name="description" class="form-control" rows="3" placeholder="Enter a description that helps students understand what the content of this quiz about." required="required"></textarea>
                                        </div> 
                                        <div class="form-group">
                                            <img id="image-preview" src="https://dummyimage.com/600x400/cccccc/000000&text=Preview" alt="Course image preview">
                                            <label>Image: <span style="font-size: smaller">it's preferred to be round-shaped.</span></label>
                                            <input name="image" class="form-control" type="file" onchange="readURL(this);" accept="image/png, image/jpeg ">
                                        </div>
                                        <div class="form-group">
                                            <Label for="course">Course:</Label>
                                            <select id="course" name="course" class="form-control" required>
                                                <option label="Select A Course"></option>
                                                
                                            </select>
                                        </div>    
                                        <div class="form-group">
                                            <label>limited time</label>
                                            <input name="limited_time" id="limited_time" type="number" value="0" min="0" max="43200"  class="form-control" required>
                                        </div>
                                        <div class="form-group">
                                            <label>Price</label>
                                            <input name="price" id="price" type="number" value="0" min="0"  class="form-control" required>
                                        </div>
                                        <div class="form-group">
                                            <label>Addon Marks</label>
                                            <input name="addon_marks" id="addon_marks" type="number" value="0" min="0" max="100"  class="form-control" required>
                                        </div>
                                        <div class="form-group">
                                            <label>Unlocked by</label>
                                            <select name="unlocked_by[]" id="unlocked_by"
                                                class="form-control selectpicker" multiple>
                                                @foreach ($quizzes as $quiz)
                                                    <option value="{{ $quiz['id'] }}">{{ $quiz['name'] }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-3 right-column">
                                        <div class="form-group">
                                            <label>Show comments?</label>
                                            <div class="custom-control custom-radio custom-control">
                                                <input name="show_comments" id="show_comments_1" type="radio" required="required" class="custom-control-input" value="1">
                                                <label for="show_comments_1" class="custom-control-label">Yes</label>
                                            </div> 
                                            <div class="custom-control custom-radio custom-control">
                                                <input name="show_comments" id="show_comments_0" type="radio" required="required" class="custom-control-input" value="0">
                                                <label for="show_comments_0" class="custom-control-label">No</label>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label>Paginate questions?</label>
                                            <div class="custom-control custom-radio custom-control">
                                                <input name="paginate_questions" id="paginate_questions_1" type="radio" required="required" class="custom-control-input" value="1">
                                                <label for="paginate_questions_1" class="custom-control-label">Yes</label>
                                            </div> 
                                            <div class="custom-control custom-radio custom-control">
                                                <input name="paginate_questions" id="paginate_questions_0" type="radio" required="required" class="custom-control-input" value="0">
                                                <label for="paginate_questions_0" class="custom-control-label">No</label>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label>Allow retake?</label>
                                            <div class="custom-control custom-radio custom-control">
                                                <input name="allow_retake" id="allow_retake_1" type="radio" required="required" class="custom-control-input" value="1">
                                                <label for="allow_retake_1" class="custom-control-label">Yes</label>
                                            </div> 
                                            <div class="custom-control custom-radio custom-control">
                                                <input name="allow_retake" id="allow_retake_0" type="radio" required="required" class="custom-control-input" value="0">
                                                <label for="allow_retake_0" class="custom-control-label">No</label>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label>Shuffle questions for every students?</label>
                                            <div class="custom-control custom-radio custom-control">
                                                <input name="shuffle_questions" id="shuffle_questions_1" type="radio" required="required" class="custom-control-input" value="1">
                                                <label for="shuffle_questions_1" class="custom-control-label">Yes</label>
                                            </div> 
                                            <div class="custom-control custom-radio custom-control">
                                                <input name="shuffle_questions" id="shuffle_questions_0" type="radio" required="required" class="custom-control-input" value="0">
                                                <label for="shuffle_questions_0" class="custom-control-label">No</label>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label>Shuffle answers on refresh?</label>
                                            <div class="custom-control custom-radio custom-control">
                                                <input name="shuffle_answers" id="shuffle_answers_1" type="radio" required="required" class="custom-control-input" value="1">
                                                <label for="shuffle_answers_1" class="custom-control-label">Yes</label>
                                            </div> 
                                            <div class="custom-control custom-radio custom-control">
                                                <input name="shuffle_answers" id="shuffle_answers_0" type="radio" required="required" class="custom-control-input" value="0">
                                                <label for="shuffle_answers_0" class="custom-control-label">No</label>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label>Show user's statistics?</label>
                                            <div class="custom-control custom-radio custom-control">
                                                <input name="show_statistics" id="show_statistics_1" type="radio" required="required" class="custom-control-input" value="1">
                                                <label for="show_statistics_1" class="custom-control-label">Yes</label>
                                            </div> 
                                            <div class="custom-control custom-radio custom-control">
                                                <input name="show_statistics" id="show_statistics_0" type="radio" required="required" class="custom-control-input" value="0">
                                                <label for="show_statistics_0" class="custom-control-label">No</label>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label>Show answers after quiz completion?</label>
                                            <div class="custom-control custom-radio custom-control">
                                                <input name="show_answers" id="show_answers_1" type="radio" required="required" class="custom-control-input" value="1">
                                                <label for="show_answers_1" class="custom-control-label">Yes</label>
                                            </div> 
                                            <div class="custom-control custom-radio custom-control">
                                                <input name="show_answers" id="show_answers_0" type="radio" required="required" class="custom-control-input" value="0">
                                                <label for="show_answers_0" class="custom-control-label">No</label>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label>Should all the answers be right?</label>
                                            <div class="custom-control custom-radio custom-control">
                                                <input name="should_answer_all_right" id="should_answer_all_right_1" type="radio" required="required" class="custom-control-input" value="1">
                                                <label for="should_answer_all_right_1" class="custom-control-label">Yes</label>
                                            </div> 
                                            <div class="custom-control custom-radio custom-control">
                                                <input name="should_answer_all_right" id="should_answer_all_right_0" type="radio" required="required" class="custom-control-input" value="0">
                                                <label for="should_answer_all_right_0" class="custom-control-label">No</label>
                                            </div>
                                        </div>
                                        @if ($hasAbility['add_quizzes'])
                                            <div class="form-group">
                                                <label>Native site quiz?</label>
                                                <div class="custom-control custom-radio custom-control">
                                                    <input name="native_site_quiz" id="native_site_quiz_1" type="radio" required="required" class="custom-control-input" value="1">
                                                    <label for="native_site_quiz_1" class="custom-control-label">Yes</label>
                                                </div> 
                                                <div class="custom-control custom-radio custom-control">
                                                    <input name="native_site_quiz" id="native_site_quiz_0" type="radio" required="required" class="custom-control-input" value="0">
                                                    <label for="native_site_quiz_0" class="custom-control-label">No</label>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                
                                
                                <button type="submit" class="btn btn-primary btn-block" >Create</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div><!-- /.content-container -->
    </section>
    <!-- /.content -->

@endsection

@section('js')
<script>
    $().ready(function(){
        //{{--initialize courses select2--}}
        $("#course").select2({
            theme: 'bootstrap4',
            placeholder: "Select A Course",
            allowClear: true,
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

        //{{--quiz submit--}}
        $("#quiz").submit(function(event){
            event.preventDefault();
            $( 'button[type=submit], input[type=submit]' ).prop( 'disabled', true );
			$( 'button[type=submit], input[type=submit]' ).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span>' );
            $.ajax({
                url:"{{route('store.quiz')}}",
                type:"post",
                data:  new FormData(this),
                contentType: false,
                processData:false,
                success:function(Messages){
                    for (var key in Messages) {
                        if (key == "success"){
                            toastr.success(Messages[key]);
                            $("#quiz").trigger('reset');
                            $("#course").val(null).empty().trigger("change");
                        }else{
                            toastr.error(Messages[key]);
                        }
                    }
                    $( 'button[type=submit], input[type=submit]' ).prop( 'disabled', false );
					$( 'button[type=submit], input[type=submit]' ).html("Create" );
                } ,
                error: function(XMLHttpRequest, textStatus, errorThrown) {
                    toastr.error("Failed to create the quiz.");
                    $( 'button[type=submit], input[type=submit]' ).prop( 'disabled', false );
					$( 'button[type=submit], input[type=submit]' ).html("Create" );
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
