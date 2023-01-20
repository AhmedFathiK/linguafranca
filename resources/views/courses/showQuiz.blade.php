@extends('layouts.admin-master', ['video_player' => true, 'jquery_ui'=> true])

@section('css')
    <style>
        .quiz-wrapper {
            max-width: 1600px;
            margin: 0 auto;
            padding: 30px;
        }

        .quiz {
            background: linear-gradient(270deg, #f44881, #ec454f);
            border-radius: 20px;
            padding: 20px;
            box-shadow: 10px 10px 20px 0px rgba(0, 0, 0, 0.75);
            -webkit-box-shadow: 10px 10px 20px 0px rgba(0, 0, 0, 0.75);
            -moz-box-shadow: 10px 10px 20px 0px rgba(0, 0, 0, 0.75);
            z-index: 1;
        }

        .quiz-photo img {
            max-height: 198px;
            max-width: 198px;
            width: 100%;
            height: 100%;
            border-radius: 5px;
        }

        .quiz-title {
            background-color: #f3a5aaa8;
            height: 100%;
            border-top-left-radius: 20px;
            border-top-right-radius: 20px;
            padding: 5px;
            text-align: center;
            margin-bottom: 5px;
        }

        .quiz-questions-container {
            background-color: #f5f6fa;
            height: 100%;
            min-height: 200px;
            padding: 10px;
            padding-top: 40px;
            text-align: center;
            box-shadow: 5px 5px 20px 0px rgba(0, 0, 0, 0.75) inset;
            -webkit-box-shadow: 5px 5px 20px 0px rgba(0, 0, 0, 0.75) inset;
            -moz-box-shadow: 5px 5px 20px 0px rgba(0, 0, 0, 0.75) inset;
            position: relative;
        }

        .questions-nav {
            border: 1px solid #bbb;
            padding: 10px;
            border-radius: 10px;
            box-shadow: 0px 4px 5px 0px rgba(0, 0, 0, 0.75);
            -webkit-box-shadow: 0px 4px 5px 0px rgba(0, 0, 0, 0.75);
            -moz-box-shadow: 0px 4px 5px 0px rgba(0, 0, 0, 0.75);
            position: absolute;
            width: 80%;
            left: 10%;
            z-index: 1;
            top: 5px;

            backdrop-filter: blur(2px);
        }

        .questions-nav .questions-numbers {
            overflow-y: scroll;
            max-height: 75px;
            min-height: 75px;
            padding-right: 5px;
            z-index: 2;

        }

        .questions-nav .questions-numbers .pagination_button {
            padding: 0 8px;
            background-color: #ffffff00;
            border-radius: 200px;
            display: inline-block;
            border: 1px solid #c3c3c3;
            box-shadow: 3px 3px 5px 0px rgba(0, 0, 0, 0.75);
            -webkit-box-shadow: 3px 3px 5px 0px rgba(0, 0, 0, 0.75);
            -moz-box-shadow: 3px 3px 5px 0px rgba(0, 0, 0, 0.75);
            margin-left: 5px;
            margin-top: 5px;
            margin-bottom: 5px;
        }

        .questions-nav .questions-numbers .pagination_button.unselected {
            background-color: pink;
            border: 1px solid #dd989c;
            cursor: pointer;
        }

        .questions-nav .questions-numbers .pagination_button.unselected:hover {
            background-color: rgb(248, 147, 164);
        }

        .questions-nav-toggler-wrapper {
            position: absolute;
            width: 80%;
            left: 10%;
            top: 0;
        }

        .questions-nav-toggler-container {
            height: 40px;
            position: relative;
            z-index: 4;
        }

        .questions-nav-toggler {
            padding: 5px;
            background: linear-gradient(270deg, #f44881, #ec454f);
            min-width: 50px;
            max-width: 50px;
            width: 20%;
            margin: 0 auto;
            border-bottom-left-radius: 50px;
            border-bottom-right-radius: 50px;
            cursor: pointer;
        }

        .questions-nav-toggler:hover {
            height: 40px;
            padding-top: 10px;

        }

        .countdown-timer-wrapper {
            border-radius: 5px;
            background-color: rgba(0, 0, 0, 0.6);
            max-width: 225px;
            margin: 0px auto;
            margin-bottom: 20px;
        }

        .timer {
            padding: 10px;
            text-align: center;
            padding-top: 15px;
        }

        .timer .timer-wrapper {
            display: inline-block;
            width: 60px;
            height: 50px;
        }

        .timer .timer-wrapper .time {
            font-size: 28px;
            font-weight: bold;
            color: #ffffff;
        }

        .timer .timer-wrapper .text {
            font-size: 12px;
            color: rgba(255, 255, 255, 0.6);
        }

        .question-title {
            padding: 10px;
            background-color: white;
            border: 1px solid #ddd;
            border-radius: 10px 10px 0 0px;
            width: 80%;
            margin: 0 auto;
            font-weight: bold;
            font-size: larger;
        }

        .question-text {
            padding: 10px;
            background-color: white;
            border: 1px solid #ddd;
            border-radius: 0 0 10px 10px;
            width: 80%;
            margin: 1px auto;
        }
        
        .question-audio {
            padding: 10px;
            background-color: white;
            border: 1px solid #ddd;
            border-radius: 10 10 10px 10px;
            width: 80%;
            margin: 1px auto;
        }

        .question-answers {
            padding: 10px;
            background-color: white;
            border: 1px solid #ddd;
            border-radius: 10px 10px;
            width: 80%;
            margin: 10px auto;
        }

        .mcq-answer {
            background-color: #eee;
            border: 1px solid #ddd;
            border-radius: 10px;
            cursor: pointer;
            margin: 2px 0;
            text-align: left;
        }

        .mcq-answer:hover {
            background-color: #ddd;
        }

        .mcq-choice-input:checked~label {
            background-color: orange;
        }

        .mcq-choice-input {
            display: none;
        }

        .mcq-choice-label {
            width: 100%;
            height: 100%;
            padding: 5px;
            border-radius: 10px;
            cursor: pointer;
            margin: 0;
        }

        .comment-wrapper {
            min-height: 100px;
            margin: 10px auto;
            border-radius: 10px;
            padding: 10px;
            background-color: white;
            border: 1px solid #ddd;
            width: 80%;
        }

        /****** Results *****/
        .spinner-cog {
            display: inline-block;
            position: relative;
            height: 100px;
        }

        .spinner-cog i:nth-child(2) {
            transform: scaleX(-1);
            animation: spin-reverse 2s infinite linear;
            position: absolute;
            top: -20px;
            left: 60px;
        }

        .spinner-cog i:nth-child(3) {
            transform: scaleX(-1);
            animation: spin-reverse 2s infinite linear;
            position: absolute;
            top: 50px;
            left: 60px;
        }

        .questions-answers {
            padding-left: 15px;
            padding-right: 15px;
            text-align: left;
        }

        .results_mcq {
            border-bottom: 1px solid rgb(196, 196, 196);
            margin-top: 5px;
            padding-bottom: 5px;
        }

        .results_mcq {
            margin-bottom: 5px
        }

        .results_comment {
            min-height: 30px;
            padding: 5px;
            background-color: white;
            border-radius: 10px;
            text-align: center;
            border: 1px solid #eee;
        }
        .sw-answers-container ol li:first-child {
            border-top-left-radius: 25%;
            border-bottom-left-radius: 25%;
        }
        .sortable li{
            
            padding:12px 6px; 
            z-index:1; 
            margin:20px 5px; 
            transition:transform .2s;
        }

        .sortable:after {
            clear:both;
            content:'';
            display:table;
        }
        .sw_answer {
            padding: 3px 5px;
            background-color: rgb(246, 219, 169);
            margin: 5px;
            border: 1px solid orange;
        }
        .sortable_placeholder{
            padding: 10px;
            background-color: rgb(207, 207, 198);
            opacity:0.0;
            transition:.2s height
        }
        .ui-sortable-helper {
            transform:scale(.9)
        }




        /****** End Results *****/
        @media (max-width: 767px) {
            .quiz-wrapper {
                padding: 30px 0;
            }
            .question-title {
                width: 100%
            }
            .question-text {
                width: 100%
            }
            .question-audio {
                width: 100%
            }
            .question-answers {
                width: 100%
            }

            .comment-wrapper {
                width: 100%
            }

        }

        @keyframes spin-reverse {
            0% {
                transform: scaleX(-1) rotate(-360deg);
            }

            100% {
                transform: scaleX(-1) rotate(0deg);
            }
        }

        .results_question_row {
            margin: 10px 0;
            background-color: #edeef0;
            border-radius: 2%;
            padding: 10px 0;
        }
    </style>
@endsection

@section('content')
    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="quiz-wrapper">
                <div class="row quiz">

                    <header class="col-12 quiz-header">
                        <div class="row">
                            <div class="col-12 col-md-2 text-center">
                                <a href="{{ route('site.show.quiz', ['course' => $course->id, 'quiz' => $quiz->id]) }}"
                                    class="quiz-photo">
                                    <img src="{{ $quiz->image }}">
                                </a>
                            </div>
                            <div class="col-12 col-md-10 quiz-details text-center text-md-left">
                                <a href="{{ route('site.show.quiz', ['course' => $course->id, 'quiz' => $quiz->id]) }}"
                                    class="text-white">
                                    <h1 class="quiz-name">{{ $quiz->name }}</h1>
                                </a>
                                <div class="quiz-description text-white">
                                    {{ $quiz->description }}
                                </div>
                            </div>
                        </div>


                    </header>

                    <div class="col-12 quiz-questions-container mt-2">
                        @if ($quiz->reserved){{-- check if the quiz has been reserved == passed field is equal to -1 --}}

                            @if ($quiz->locked) {{-- check if the quiz is locked for this student (he/she didn't pass the required quizzes) --}}
                                <h3 class="text-center text-danger mt-3 h1">Oops!</h3>
                                <p class="text-center text-danger h3">It seems that this quiz is locked for you. <br> You
                                    haven't
                                    passed the required (usually previous) quizzes.</p>
                            @else{{-- if the quiz isn't locked --}}

                                {{-- check if the exam has questions (not under construction) --}}
                                @if (count($quiz->questions) < 1)
                                    <h3 class="text-center text-danger mt-3 h1">Oops!</h3>
                                    <p class="text-center text-danger h3">It seems that this quiz has no questions.<br>
                                        Check
                                        it out later.</p>
                                @else{{-- if the quiz has questions and not under construction --}}

                                    {{-- check if the quiz has the option to paginate the questions --}}
                                    @if ($quiz->paginate_questions)
                                        <div class="questions-nav-wrapper" style="display: none;">
                                            <div class="questions-nav">
                                                <section class="questions-numbers custom-scroll">
                                                    @foreach ($quiz->currentReservation->questions as $question)
                                                        <span class="pagination_button unselected"
                                                            id="q-{{ $question->id }}"
                                                            data-q="{{ $question->id }}">{{ $loop->iteration }}</span>
                                                    @endforeach
                                                </section>

                                            </div>
                                            <div class="questions-nav-toggler-wrapper">
                                                <div class="questions-nav-toggler-container">
                                                    <div class="questions-nav-toggler collapsed">
                                                        <i class="fas fa-angle-down"></i>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endif

                                    {{-- check if the quiz has a limited time --}}
                                    @if ($quiz->limited_time and $quiz->limited_time > 0)
                                        <div class="countdown-timer-wrapper" style="display: none;">
                                            <div class="timer" id="countdown">
                                                <div class="timer-wrapper">
                                                    <div class="time">{hour:00}</div>
                                                    <span class="text">hrs</span>
                                                </div>
                                                <div class="timer-wrapper">
                                                    <div class="time">{min:00}</div>
                                                    <span class="text">mins</span>
                                                </div>
                                                <div class="timer-wrapper">
                                                    <div class="time">{sec:00}</div>
                                                    <span class="text">sec</span>
                                                </div>
                                            </div>
                                        </div>
                                    @endif

                                    <div class="progress rounded-button margin-bottom-5 centered"
                                        style="height: 15px; width:80%; display: none; position:relative;">
                                        <span
                                            style="position: absolute;top: -2px;font-size: 14px;right: 49%; font-weight:bolder;"></span>
                                        <div id="progress_bar" class="progress-bar" role="progressbar" style="width: 0%;"
                                            aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                    <div class="question-audio">
                                        <audio id="player">
                                            <source src="" type="audio/mp3" />
                                        </audio>
                                    </div>
                                    @if ($quiz->currentReservation->started_at)
                                        {{-- check if the student has started the question to determine whether to show him/her the start button --}}
                                        {{-- here the question content should be --}}
                                        <div class="question-wrapper"></div>
                                    @else {{-- if the student hasn't started the quiz, a start button will show --}}
                                        <div class="question-wrapper">
                                            <div class="h3">Are you ready to start?</div>
                                            <button id="start" class="btn btn-primary rounded-button"><span
                                                    class="h3">Start</span></button>
                                        </div>

                                    @endif

                                @endif

                            @endif
                        @elseif(!$quiz->reserved and $quiz->last_reserved_quiz)
                            {{-- in case the student hasn't any available reservations but has taken this quiz before
                            so his last try results will appear --}}

                        @else
                            <h3 class="text-center text-danger mt-3 h1">Oops!</h3>
                            <p class="text-center text-danger h3">
                                It seems that this quiz is locked for you. <br>
                                You haven't reserved it yet.
                            </p>
                        @endif
                    </div>
                    <div class="col-12">

                    </div>

                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>

    <!-- /.content -->
@endsection

@section('js')
    <script>
        function sortable(selector) {
            var startIndex, changeIndex, uiWidth;
            $(selector).sortable({
                'placeholder': 'sortable_placeholder',
                forcePlaceholderSize: true,
                start: function(e, ui) {

                    startIndex = ui.placeholder.index();
                    uiWidth = ui.item.outerWidth(true);//get offset incl margin

                    ui.item.nextAll('li:not(.sortable_placeholder)').css({
                        transform: 'translateX(' +uiWidth+ 'px)'
                    });

                    ui.placeholder.css({
                        width: 0,
                        padding: 0
                    });
                },
                change: function(e, ui) {
                    changeIndex = ui.placeholder.index();


                    if (startIndex > changeIndex) {

                        var slice = $(selector + ' li').slice(changeIndex, $(selector + ' li').length);

                        slice.not('.ui-sortable-helper').each(function() {
                            var item = $(this);
                            item.css({
                                background:'lightcoral',
                                transform: 'translateX(' +uiWidth+ 'px)'
                            });
                        });

                    } else if (startIndex < changeIndex) {

                        var slice = $(selector + ' li').slice(startIndex, changeIndex);

                        slice.not('.ui-sortable-helper').each(function() {
                            var item = $(this);
                            item.css({
                                background: 'lightgreen',
                                transform: 'translateX(0px)'
                            });
                        });
                    }

                    startIndex = changeIndex
                },
                stop: function(e, ui) {
                    $('.ui-sortable-handle').css({
                        background: 'lightblue',
                        transform: 'translateX(0)'
                    });
                },
                update: function (e, ui) {
                    
                }
            });
        }

        $(document).ready(function() {
            const player = new Plyr("#player", {
                controls: ['play', 'progress'],
            });

            @if ($quiz->currentReservation)
                function nextQuestion(next_question = null) {
                    
                    //{{-- define the data that will be sent --}}
                    var data = {
                        "_token" : '{{ csrf_token() }}',
                        "student_quiz": '{{ $quiz->currentReservation->id }}'
                    }

                    @if ($quiz->paginate_questions)
                        if(next_question){
                            var data = {
                                "_token" : '{{ csrf_token() }}',
                                "student_quiz": '{{ $quiz->currentReservation->id }}',
                                "next_question": next_question
                            }
                        }
                    @endif
                    var question_html = $(".question-wrapper").html();
                    $(".question-wrapper").html(
                        '<div class="spinner-border text-danger" style="width: 3rem; height: 3rem;" role="status"></div>'
                    );
                
                    $.ajax({
                        url: '{{ route('site.take.quiz', ['course' => $course->id, 'quiz' => $quiz->id]) }}',
                        type: "post",
                        data: data,
                        success: function (response) {
                            
                            @if ($quiz->currentReservation->started_at && !$quiz->currentReservation->finished_at)
                                $(".questions-nav-wrapper").show();
                                $(".countdown-timer-wrapper").show();
                                $(".progress").show();
                            @endif
                    
                            if(!Array.isArray(response) && typeof response != 'object'){
                                $(".question-wrapper").html(response);
                                
                                sortable('.sortable');
                                //{{-- Animate progress bar --}}
                                var remaining_questions = $("#question").data("remainingq");
                                var total_questions = $("#question").data("totalq");
                                var answered_questions = total_questions - remaining_questions
                                var progress = answered_questions / total_questions * 100;
                                var audio = $("#question").data("audio");;
                                
                                $("#progress_bar").attr("aria-valuenow", answered_questions)
                                .attr("aria-valuemax", total_questions)
                                .css('width', progress + "%");

                                $(".progress span").html(answered_questions + " / " + total_questions);
                                //{{-- Activate timer if needed --}}
                                @if ($quiz->limited_time and $quiz->limited_time > 0)
                                    $('#countdown').countdownTimer($("#question").data("ftime"), function() {
                                        nextQuestion();
                                    });
                                @endif

                                //show or hide audio player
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
                                    $(".question-audio").show();
                                }else{
                                    $(".question-audio").hide();
                                    player.pause();
                                    player.source = {
                                        type: 'audio',
                                        title: '',
                                        sources: [],
                                    };
                                }
                        
                            }else{
                                $(".question-wrapper").html(question_html);
                                var Messages = response;
                            
                                for (var key in Messages) {
                                    if (key == "results"){//{{-- if there is no error --}}
                                        getResults(Messages[key]);
                                    }else if (key == "error") {//{{-- if there is a handled error --}}
                                        toastr.error(Messages[key]);
                                    }else {//{{-- if there is another validation error or an unhandeled one --}}
                                        toastr.error(Messages[key]);
                                    }
                                }
                            }
                        
                        },
                        error: function() {
                            toastr.error("Failed to complete the process.");
                        }
                    });
                }
            
                //{{-- ######################## Check Question ######################## --}}
                function checkQuestion(form){
                    var data = form.serialize(); 

                    //in case the question requires ordering items, we add the order of answers into sent data
                    if($('.sw-answers-container').length == 1){
                        data = {
                            "_token": "{{csrf_token()}}",
                            "_method": "POST",
                            "student_answers": $(".sortable").sortable("toArray", {attribute: "data-value"}),
                        }
                    }
                    
                    $.ajax({
                        url: form.attr("action"),
                        type: "post",
                        data: data,
                        success: function (Messages) {
                            for (var key in Messages) {
                                if (key == "success"){//{{-- if there is no error --}}
                                    @if ($quiz->show_comments == 1)
                                        $("#comment-text").html(Messages["comment"])
                                        $(".comment-wrapper").slideDown("slow");
                                        if(Messages["right"] == 1){
                                            $(".question-submit button").removeClass("btn-primary");//{{-- in case it's the "next" button --}}
                                            $(".question-submit button").removeClass("btn-info");//{{-- in case it's the "finish" button --}}
                                            $(".question-submit button").addClass("btn-success");
                                            $(".comment-wrapper").addClass("right-answer");
                                            $(".comment-title .title-text").html("Right Answer");
                                            $(".comment-title .title-icon").html('<i class="far fa-check-circle fa-1x" style="color:darkgreen;"></i>');
                                            switch (Messages["question_type"]) {
                                                case "multiple_choice_question":
                                                case "multiple_answer_question":
                                                case "true_false_question":
                                                    $(".mcq-choice-input:checked~label").addClass("bg-success");
                                                break;
                                                case "fill_in_blanks_question":
                                                    for (let i = 0; i < Messages["right_answers_indexes"].length; i++) {
                                                        const index = Messages["right_answers_indexes"][i];
                                                        $("#fib_answer_" + index).addClass("bg-success");
                                                    }
                                                break;
                                                default:

                                                break;
                                            }
                                        }else{
                                            $(".question-submit button").removeClass("btn-primary");//{{-- in case it's the "next" button --}}
                                            $(".question-submit button").removeClass("btn-info");//{{-- in case it's the "finish" button --}}
                                            $(".question-submit button").addClass("btn-danger");
                                            $(".comment-wrapper").addClass("wrong-answer");
                                            $(".comment-title .title-text").html("Wrong Answer");
                                            $(".comment-title .title-icon").html('<i class="far fa-times-circle fa-1x" style="color:darkred;"></i>');
                                            switch (Messages["question_type"]) {
                                                case "multiple_choice_question":
                                                case "multiple_answer_question":
                                                case "true_false_question":
                                                    $(".mcq-choice-input:checked~label").addClass("bg-danger");
                                                break;
                                                case "fill_in_blanks_question":
                                                    $(".fib-answer").addClass("bg-danger")
                                                    for (let i = 0; i < Messages["right_answers_indexes"].length; i++) {
                                                        const index = Messages["right_answers_indexes"][i];
                                                        $("#fib_answer_" + index).removeClass("bg-danger");
                                                        $("#fib_answer_" + index).addClass("bg-success");
                                                    }
                                                break;
                                                default:

                                                break;
                                            }
                                        }
                                    @else
                                        nextQuestion();
                                    @endif
                            
                                }else if (key == "error") {//{{-- if there is a handled error --}}
                                    //toastr.error(Messages[key]);
                                }else if (key != "error" && key != "success" && key != "right" && key != "question_type" && key != "right_answers_indexes" && key != "comment" ){//{{-- if there is another validation error or an unhandeled one --}}
                                    //toastr.error(Messages[key]);
                                }
                            }
                        },
                        error: function() {
                            toastr.error("Failed to get the next question.");
                        }
                    });
                }
            
                $(document).on("click", ".question-submit button.btn-primary, .question-submit button.btn-info", function (e) {
                    checkQuestion($("#question"));
                });
                $(document).on("click", ".question-submit button.btn-danger, .question-submit button.btn-success", function () {
                    nextQuestion();
                });
                //{{-- ###################### End Check Question ####################### --}}
            
                //{{-- ######################## Take Quiz ######################## --}}
                $(document).on("click", "#start", function() {
                    $(".progress").show();
                    $(".questions-nav-wrapper").show();
                    $(".countdown-timer-wrapper").show();
                    nextQuestion();
                
                });
                //{{-- ##################### End Take Quiz #################### --}}
            
            
            @endif

            //{{-- ######################## Load Quiz ######################## --}}
            {{-- @if (!$quiz->finished_at) --}}
            if ($(".question-wrapper").html() == "") { //{{-- if the page has just loaded and there's nothing being showed --}}
                @if ($quiz->currentReservation)
                    nextQuestion();
                    $(".questions-nav-wrapper").show();
                    $(".countdown-timer-wrapper").show();
                    $(".progress").show();
                    $(".question-wrapper").html("Loading Questions....");
                @else
                    $(".question-wrapper").html("Loading Results...");
                @endif
            }
            {{-- @else --}}

            {{-- @endif --}}
            //{{-- ##################### End Load Quiz ####################### --}}

            //{{-- ######################## Questions Nav Toggler ######################## --}}
            $(".questions-nav").fadeToggle();
            $(document).on("click", ".questions-nav-toggler.collapsed", function() {
                $(".questions-nav").slideDown("fast", "swing").animate({
                    "top": "5px"
                }, "fast").dequeue();
                $(".questions-nav-toggler").addClass("extended").removeClass("collapsed");
                var toggler_top = $(".questions-nav").css("height");
                $(".questions-nav-toggler-container").animate({
                    "top": "102px"
                }, "fast");
                $(".questions-nav-toggler-container .questions-nav-toggler").html(
                    '<i class="fas fa-angle-up"></i>');

            });

            $(document).on("click", ".questions-nav-toggler.extended", function() {
                $(".questions-nav").animate({
                    "top": "0px"
                }, "fast").slideUp("fast", "swing").dequeue();
                $(".questions-nav-toggler").addClass("collapsed").removeClass("extended");
                $(".questions-nav-toggler-container").animate({
                    "top": "0"
                }, "fast");
                $(".questions-nav-toggler-container .questions-nav-toggler").html(
                    '<i class="fas fa-angle-down"></i>');
            });
            //{{-- ######################## End Questions Nav Toggler ######################## --}}

            //{{-- ######################## Show Results ######################## --}}
            function getResults(id) {
                $(".question-wrapper").html(
                    '<div class="spinner-border text-danger" style="width: 3rem; height: 3rem;" role="status"></div>'
                );

                $.ajax({
                    url: '{{ route('site.show.quiz.results', ['course' => $course->id, 'quiz' => $quiz->id]) }}',
                    type: "post",
                    data: {
                        "_token": '{{ csrf_token() }}',
                        "student_quiz": id
                    },
                    success: function(response) {

                        if (!Array.isArray(response) && typeof response != 'object') {
                            $(".quiz-questions-container").html(response);
                        } else {
                            var Messages = response;
                            for (var key in Messages) {
                                if (key == "error") { //{{-- if there is a handled error --}}
                                    //{{-- in case the page has just loaded and there's nothing in the question box --}}
                                    //{{-- the response message will be show in the question box --}}
                                    if ($('.question-wrapper').length == 0) {
                                        $(".quiz-questions-container").html(
                                            '<span class="h4 text-danger">' + Messages[key] +
                                            '</span>');
                                    } else {
                                        toastr.error(Messages[key]);
                                    }

                                } else { //{{-- if there is another validation error or an unhandeled one --}}
                                    toastr.error(Messages[key]);
                                }
                            }
                        }
                    },
                    error: function() {
                        toastr.error("Failed to complete the process.");
                    }
                });
            }

            //{{-- if this exists so there's no current available unfinished quiz and the last taken reservation results will be shown --}}
            @if ($quiz->last_reserved_quiz)
                getResults({{ $quiz->last_reserved_quiz->id }});
            @endif

            //{{-- ######################## End Show Results ######################## --}}

            //{{-- ######################## Quiz Pagination ######################## --}}

            $(document).on("click", ".pagination_button.unselected", function() {
                nextQuestion($(this).data("q"));
            })
            //{{-- ######################## End Quiz Pagination ######################## --}}
        })
    </script>
    {{-- <script src="{{ url('/') }}/public/plugins/countdown-timer/jquery-backward-timer.min.js"></script> --}}
    <script src="{{ url('/') }}/public/assets/plugins/countdown-timer-template/jquery.countdown-timer.min.js"></script>
@endsection


{{-- @section('body-classes',
    'dark-mode => this is to activate dark mode 
    layout-navbar-fixed => this is to make the upper navbar fixed
    sidebar-mini-xs => this is to prevent the sidebar from hiding on small screens',) --}}
{{-- <!-- sidebar options -->
@section('sidebar-classes', 'nav-child-indent => this puts indentation to a child <li> in the sidebar, however, if collapse is enebled so this is useless as it gets reset every collapse. nav-flat => These two classes make different background-colors to the children<li></li> nav-legacy') 
<!-- /.sidebar options --> --}}
