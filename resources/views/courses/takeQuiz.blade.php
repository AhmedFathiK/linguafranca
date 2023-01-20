<form 
    id="question" 
    action="{{route("site.check.quiz.question", ["course"=> $course->id, "quiz"=> $quiz->id, "question"=> $next_question->id])}}" 
    data-remainingq="{{$student_quiz->remaining_questions}}" 
    data-ftime="{{$student_quiz->quiz_end_time}}" 
    data-totalq="{{count($student_quiz->questions)}}"
    data-audio="{{$next_question->question->audio}}"
>
    <div class="question-title">
        {{$next_question->question->title}}
    </div>
    <div class="question-text">
        {!!safeHtml($next_question->question->question)!!}
    </div>
    <div class="question-answers">
        @switch($next_question->question->type['slug'])
            @case("multiple_choice_question")
            @case("multiple_answer_question")
            @case("true_false_question")
                <div class="mcq-answers-container">
                        @foreach ($answers as $answer)
                            @if($next_question->with_answers)
                                @if(is_array($next_question->student_answers) and count($next_question->student_answers) > 0 and in_array($answer->answer,$next_question->student_answers))
                                    <div class="mcq-answer">
                                        <input type="{{$next_question->question->type['input']}}" class="mcq-choice-input" id="mcq_choice_{{$loop->iteration}}"
                                            name="choices[]" value="{{$answer->answer}}" checked>
                                        <label class="mcq-choice-label" for="mcq_choice_{{$loop->iteration}}">{{$answer->answer}}</label>
                                    </div>
                                @else
                                
                                    <div class="mcq-answer">
                                        <input type="{{$next_question->question->type['input']}}" class="mcq-choice-input" id="mcq_choice_{{$loop->iteration}}"
                                            name="choices[]" value="{{$answer->answer}}">
                                        <label class="mcq-choice-label" for="mcq_choice_{{$loop->iteration}}">{{$answer->answer}}</label>
                                    </div>
                                @endif
                                
                            @else
                                <div class="mcq-answer">
                                    <input type="{{$next_question->question->type['input']}}" class="mcq-choice-input" id="mcq_choice_{{$loop->iteration}}"
                                        name="choices[]" value="{{$answer->answer}}">
                                    <label class="mcq-choice-label" for="mcq_choice_{{$loop->iteration}}">{{$answer->answer}}</label>
                                </div>
                            @endif
                            
                        @endforeach
                </div>
            @break
            
            @case("fill_in_blanks_question")
                <div class="fib-answers-container">
                    <ol  class="row" style="width: 100%">
                        @foreach ($answers as $answer)
                            
                            @if($next_question->with_answers)
                                @if(is_array($next_question->student_answers) and count($next_question->student_answers) == count($answers) )
                                    <li class="col-12 mb-2 fib_answer_row" id="fib_answer_row_{{$loop->iteration}}" data-row="{{$loop->iteration}}">
                                        <div class="row fib_answer_row_inputs" >
                                            <div class="col-12 fib_answer_row_inputs_text">
                                                <input type="text" id="fib_answer_{{$loop->iteration}}" value="{{$next_question->student_answers[$loop->iteration - 1]}}" name="fib_answers_texts[]" class="form-control fib-answer check-rtl-dir">
                                            </div>
                                        </div>
                                    </li>
                                @else
                                    <li class="col-12 mb-2 fib_answer_row" id="fib_answer_row_{{$loop->iteration}}" data-row="{{$loop->iteration}}">
                                        <div class="row fib_answer_row_inputs" >
                                            <div class="col-12 fib_answer_row_inputs_text">
                                                <input type="text" id="fib_answer_{{$loop->iteration}}" value="Not Answered" name="fib_answers_texts[]" class="form-control fib-answer check-rtl-dir">
                                            </div>
                                        </div>
                                    </li>
                                @endif
                                
                            @else
                                <li class="col-12 mb-2 fib_answer_row" id="fib_answer_row_{{$loop->iteration}}" data-row="{{$loop->iteration}}">
                                    <div class="row fib_answer_row_inputs" >
                                        <div class="col-12 fib_answer_row_inputs_text">
                                            <input type="text" id="fib_answer_{{$loop->iteration}}" value="" name="fib_answers_texts[]" class="form-control fib-answer check-rtl-dir">
                                        </div>
                                    </div>
                                </li>
                            @endif
                            
                        @endforeach
                    </ol>
                </div>
            @break

            @case("scrambled_words_question")
                <div class="sw-answers-container">
                    <ol class="sortable d-flex flex-row justify-content-start p-2 ul-reset">
                        @foreach ($answers as $answer)
                            
                            @if($next_question->with_answers)
                                @if(is_array($next_question->student_answers) and count($next_question->student_answers) == count($answers) )
                                    <li class="mb-2 sw_answer" data-value="{{$next_question->student_answers[$loop->iteration-1]}}" id="sw_answer_row_{{$loop->iteration}}">
                                        {{-- <div class="row sw_answer_row_inputs" >
                                            <div class="col-12 sw_answer_row_inputs_text">
                                                <input type="text" id="sw_answer_{{$loop->iteration}}" value="{{$next_question->student_answers[$loop->iteration - 1]}}" name="sw_answers_texts[]" class="form-control sw-answer check-rtl-dir">
                                            </div>
                                        </div> --}}
                                        {{$next_question->student_answers[$loop->iteration-1]}}
                                    </li>
                                @else
                                    <li class="mb-2 sw_answer" id="sw_answer_row_{{$loop->iteration}}" data-value="{{$answer}}">
                                        {{-- <div class="row sw_answer_row_inputs" >
                                            <div class="col-12 sw_answer_row_inputs_text">
                                                <input type="text" id="sw_answer_{{$loop->iteration}}" value="{{$answer}}" name="sw_answers_texts[]" class="form-control sw-answer check-rtl-dir">
                                            </div>
                                        </div> --}}
                                        {{$answer}}
                                    </li>
                                @endif
                                
                            @else
                                <li class="mb-2 sw_answer" id="sw_answer_row_{{$loop->iteration}}" data-value="{{$answer}}">
                                    {{$answer}}
                                </li>
                                
                            @endif
                            
                        @endforeach
                    </ol>
                </div>
            @break

            @default
                
        @endswitch
        @csrf
        @method("POST")
    </div>
    @if ($quiz->show_comments == 1)
        <div class="comment-wrapper" style="display: none;">
            <div class="comment-title text-left">
                <span class="title-icon"></span>
                <span class="h5 title-text"></span>
            </div>
            <hr class="margin-top-5 margin-bottom-5">
            <p class="text-left" id="comment-text"></p>
        </div>
    @endif
    <div class="question-submit text-right centered" style="width: 80%">
        @if ($student_quiz->remaining_questions == 0)
            <button type="button" class="btn btn-info rounded-button" id="finish_btn"><span class="h3">Finish</span></button>
        @else
            <button type="button" class="btn btn-primary rounded-button" id="next_btn"><span class="h3">Next</span></button>
        @endif
        
    </div>
</form>
<script>
    $(function () {
        @if ($quiz->paginate_questions == 1)
            $(".pagination_button").addClass("unselected");
            $("#q-{{$next_question->id}}").removeClass("unselected");
        @endif
    })
</script>