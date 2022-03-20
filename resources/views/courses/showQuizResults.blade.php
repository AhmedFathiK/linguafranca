<div class="result-wrapper text-center">
    @if ($quiz->addon_marks > 0 and $student_quiz->addon_marks === null)
        <div>
            <span class="spinner-cog">
                <i class="fas fa-cog fa-spin fa-5x"></i>
                <i class="fas fa-cog fa-spin fa-3x"></i>
                <i class="fas fa-cog fa-spin fa-3x"></i>
            </span>
        </div>
    @else
        @if ($student_quiz->passed == 1)
            <i class="far fa-check-circle quiz_result_icon fa-7x" style="color:darkgreen;"></i><br>
        @else
            <i class="far fa-times-circle quiz_result_icon fa-7x" style="color:darkred;"></i><br>
        @endif
    @endif

    @if ($quiz->addon_marks > 0 and $student_quiz->addon_marks === null)
        <p class="text-danger text-bold">This isn't your final result. You'll be notified once your instructor has finshed adding you marks. Once
            finished, you will get a notification.</p>
        <hr>
    @endif

    <span class="h5">You completed this test on <span
            style="font-weight: bolder;">{{ date('Y-m-d', strtotime($student_quiz->finished_at)) }}</span></span>
    <div class="h3">

        @if ($quiz->show_statistics == 1)
            Your score is {{ $student_quiz->total_marks }}%, while the students average score is
            {{ $quiz->average_score }}%
        @else
            Your score is {{ $student_quiz->total_marks }}%
        @endif

    </div>
    @if ($quiz->show_answers == 1)
        <div class="questions-answers">
            @foreach ($student_quiz->questions as $question)
                @switch($question->question->type["slug"])
                    @case('multiple_choice_question')
                    @case('multiple_answer_question')
                        <div class="row results_mcq">
                            <div class="col-12">
                                @if ($question->answered_right === 1)
                                    <span class="badge badge-success">correct</span><br>
                                @elseif($question->answered_right === null)
                                    <span class="badge badge-warning">Unanswered</span><br>
                                @elseif($question->answered_right === 0)
                                    <span class="badge badge-danger">Wrong</span><br>
                                @endif
                                {{ $question->question->question }}

                            </div>
                            @foreach ($question->question->answers as $answer)

                                <div class="col-12 results_mcq_answer">
                                    {{-- show the right answers --}}
                                    @if ($answer->right == 1)
                                        <i class="far fa-check-circle fa-1x has-title" style="color:darkgreen;"
                                            title="The right answer"></i>
                                    @else
                                        <i class="far fa-circle" style="color:transparent;"></i>
                                    @endif

                                    {{-- show the student's answers --}}
                                    @if ($question->student_answers and in_array($answer->answer, $question->student_answers) and $answer->right == 1)
                                        <i class="far fa-check-circle fa-1x has-title" style="color:darkgreen;"
                                            title="Your answer"></i>
                                    @elseif($question->student_answers and in_array($answer->answer,
                                        $question->student_answers) and $answer->right == 0)
                                        <i class="far fa-times-circle fa-1x has-title" style="color:darkred;"
                                            title="Your answer"></i>
                                    @else
                                        <i class="far fa-circle" style="color:transparent;"></i>
                                    @endif
                                    <span> {{ $answer->answer }} </span>
                                </div>
                            @endforeach
                            @if ($question->answered_right == 1 and $question->question->comment_right != '' or $question->answered_right == 0 and $question->question->comment_wrong != '')
                                <div class="col-12 ">
                                    <div class="results_comment">
                                        @if ($question->answered_right == 1)
                                            {{ $question->question->comment_right }}
                                        @else
                                            {{ $question->question->comment_wrong }}
                                        @endif
                                    </div>
                                </div>
                            @endif
                        </div>
                    @break
                @endswitch
            @endforeach
    </div>
@endif
</div>
