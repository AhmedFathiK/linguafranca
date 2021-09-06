<form id="question" action="{{route("site.student.quiz.question.check", ["dictionary"=> $dictionary->id, "revision_quiz"=> $revision_quiz->id, "question"=> $next_question->id])}}" data-remainingq="{{$revision_quiz->remaining_questions}}" data-totalq="{{count($revision_quiz->questions)}}">
    <div class="question-title">
        {{$next_question->question->title}}
    </div>
    <div class="question-text">
        {{$next_question->question->question}}
    </div>
    <div class="question-answers">
        @switch($next_question->question->type['slug'])
            @case("multiple_choice_question")
            @case("multiple_answer_question")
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
            
            @default
                
        @endswitch
        @csrf
        @method("POST")
    </div>
    
    <div class="comment-wrapper" style="display: none;">
        <div class="comment-title text-left">
            <span class="title-icon"></span>
            <span class="h5 title-text"></span>
        </div>
        <hr class="margin-top-5 margin-bottom-5">
        <p class="text-left" id="comment-text"></p>
    </div>
    
    <div class="question-submit text-right centered" style="width: 80%">
        @if ($revision_quiz->remaining_questions == 0)
            <button type="button" class="btn btn-info rounded-button" id="finish_btn"><span class="h3">Finish</span></button>
        @else
            <button type="button" class="btn btn-primary rounded-button" id="next_btn"><span class="h3">Next</span></button>
        @endif
        
    </div>
</form>