@extends('layouts.admin-master')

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
        .questions-nav .questions-numbers .pagination_button{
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
        .comment-wrapper{
            min-height: 100px;
            margin: 10px auto;
            border-radius: 10px;
            padding: 10px;
            background-color: white;
            border: 1px solid #ddd;
            width: 80%;
        }

        /****** Results *****/
        .questions-answers{
            padding-left: 15px;
	        padding-right: 15px;
            text-align: left;
        }
        .results_mcq{
            border-bottom: 1px solid rgb(196, 196, 196);
            margin-top: 5px;
            padding-bottom: 5px;
        }
        .results_mcq{
            margin-bottom: 5px
            
        }
        .results_comment{
            min-height: 30px;
            padding: 5px;
            background-color:white;
            border-radius: 10px;
            text-align: center;
            border: 1px solid #eee;
        }
        /****** End Results *****/


    </style>
@endsection

@section('content')
    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="quiz-wrapper">
                <div class="row quiz">
                {{-- 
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


                    </header> --}}

                    <div class="col-12 quiz-questions-container mt-2">
                        <div class="progress rounded-button margin-bottom-5 centered" style="height: 15px; width:80%; position:relative;">
                            <span style="position: absolute;top: -3px;font-size: 14px;right: 49%; font-weight:bolder;"></span>
                            <div id="progress_bar" class="progress-bar" role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        
                        <div class="question-wrapper">
                            {{-- here the question content should be --}}
                        </div>
                        
                            
                    </div>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>

    <!-- /.content -->
@endsection

@section('js')
    <script>
        $(document).ready(function() {
            
            function nextQuestion(next_question = null) {
                //{{--define the data that will be sent--}}
                var data = {
                    "_token" : '{{csrf_token()}}',
                }
                var question_html = $(".question-wrapper").html();
                $(".question-wrapper").html('<div class="spinner-border text-danger" style="width: 3rem; height: 3rem;" role="status"></div>');
                
                $.ajax({
                    url: '{{route("site.review.student.quiz.next.question", ["dictionary"=> $dictionary->id, "revision_quiz"=> $revision_quiz->id])}}',
                    type: "post",
                    data: data,
                    success: function (response) {
                        
                        if(!Array.isArray(response) && typeof response != 'object'){
                            $(".question-wrapper").html(response);
                            //{{--Animate progress bar--}}
                            var remaining_questions = $("#question").data("remainingq");
                            var total_questions = $("#question").data("totalq");
                            var answered_questions = total_questions - remaining_questions
                            var progress = answered_questions / total_questions * 100;
                            $("#progress_bar").attr("aria-valuenow", answered_questions)
                                                .attr("aria-valuemax", total_questions)
                                                .css('width', progress + "%");
                            $(".progress span").html(answered_questions + " / " + total_questions);
                            
                            
                        }else{
                            var Messages = response;
                            for (var key in Messages) {
                                if (key == "redirect"){//{{--if there is no error--}}
                                    window.location.replace(Messages[key]);
                                }else if (key == "error") {//{{--if there is a handled error--}}
                                    toastr.error(Messages[key]);
                                    $(".question-wrapper").html(question_html);
                                }else {//{{--if there is another validation error or an unhandeled one--}}
                                    toastr.error(Messages[key]);
                                    $(".question-wrapper").html(question_html);
                                }
                            }
                            
                        }
                    },
                    error: function() {
                        toastr.error("Failed to complete the process.");
                    } 
                });
            }

            //{{--######################## load next Question ########################--}}
                nextQuestion();
            //{{--######################## End load next Question  ########################--}}

            //{{--######################## Check Question ########################--}}
                function checkQuestion(form){
                    $.ajax({
                        url: form.attr("action"),
                        type: "post",
                        data: form.serialize(),
                        success: function (Messages) {
                            for (var key in Messages) {
                                if (key == "success"){//{{--if there is no error--}}
                                    $("#comment-text").html(Messages["comment"])
                                    $(".comment-wrapper").slideDown("slow");
                                    if(Messages["right"] == 1){
                                        $(".question-submit button").removeClass("btn-primary");//{{--in case it's the "next" button--}}
                                        $(".question-submit button").removeClass("btn-info");//{{--in case it's the "finish" button--}}
                                        $(".question-submit button").addClass("btn-success");
                                        $(".comment-wrapper").addClass("right-answer");
                                        $(".comment-title .title-text").html("Right Answer");
                                        $(".comment-title .title-icon").html('<i class="far fa-check-circle fa-1x" style="color:darkgreen;"></i>');
                                        $(".mcq-choice-input:checked~label").addClass("bg-success")
                                        
                                    }else{
                                        $(".question-submit button").removeClass("btn-primary");//{{--in case it's the "next" button--}}
                                        $(".question-submit button").removeClass("btn-info");//{{--in case it's the "finish" button--}}
                                        $(".question-submit button").addClass("btn-danger");
                                        $(".comment-wrapper").addClass("wrong-answer");
                                        $(".comment-title .title-text").html("Wrong Answer");
                                        $(".comment-title .title-icon").html('<i class="far fa-times-circle fa-1x" style="color:darkred;"></i>');
                                        $(".mcq-choice-input:checked~label").addClass("bg-danger")
                                    }

                                }else if (key == "error") {//{{--if there is a handled error--}}
                                    toastr.error(Messages[key]);
                                }else if (key != "error" && key != "success" && key != "right" && key != "comment" ){//{{--if there is another validation error or an unhandeled one--}}
                                    toastr.error(Messages[key]);
                                }
                            }
                        },
                        error: function() {
                            toastr.error("Failed to complete the process.");
                        } 
                    });
                }
                
                $(document).on("click", ".question-submit button.btn-primary, .question-submit button.btn-info", function (e) {
                    checkQuestion($("#question"));
                }); 
                $(document).on("click", ".question-submit button.btn-danger, .question-submit button.btn-success", function () {
                    nextQuestion();
                });
            //{{--###################### End Check Question #######################--}}
            
        })
    </script>
    {{-- <script src="{{ url('/') }}/public/plugins/countdown-timer/jquery-backward-timer.min.js"></script> --}}
    <script src="{{ url('/') }}/public/plugins/countdown-timer-template/jquery.countdown-timer.min.js"></script>
@endsection


{{-- @section('body-classes',
    'dark-mode => this is to activate dark mode
layout-navbar-fixed => this is to make the upper navbar fixed
sidebar-mini-xs => this is to prevent the sidebar from hiding on small screens
',) --}}
{{-- <!-- sidebar options -->
@section('sidebar-classes',
    '
nav-child-indent => this puts indentation to a child <li> in the sidebar, however,
    if collapse is enebled so this is useless as it gets reset every collapse.
    nav-flat => These two classes make different background-colors to the children
<li></li>
nav-legacy
',)
<!-- /.sidebar options --> --}}
