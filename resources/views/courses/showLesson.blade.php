@extends('layouts.master')

@section('head')
    <style>
        .lesson-wrapper {
            max-width: 1600px;
            margin: 0 auto;
            padding: 30px;
        }

        .lesson-header {
            background: linear-gradient(270deg, #f44881, #ec454f);

            border-radius: 20px;
            padding: 20px;
        }

        .lesson-title {
            background-color: #f3a5aaa8;
            height: 100%;
            border-top-left-radius: 20px;
            border-top-right-radius: 20px;
            padding: 5px;
            text-align: center;
            margin-bottom: 5px;
        }

        .video-container {
            background-color: #f3a5aaa8;
            height: 100%;

            min-height: 200px;
            padding: 10px;
            text-align: center;
        }

        .video {
            position: relative;
            padding-bottom: 56.25%;
            /* proportion value to aspect ratio 16:9 (9 / 16 = 0.5625 or 56.25%) */
            height: 0;
            overflow: hidden;
        }

        .video .video-player {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;

        }

        .lesson-nav {
            background-color: #bc373f;

            height: 60px;
            border-bottom-left-radius: 20px;
            border-bottom-right-radius: 20px;
            padding: 0;
        }

        .lesson-nav-btn {
            height: 100%;

            text-align: center;
            display: inline-block;
            padding-top: 5px;
        }

        .lesson-nav-btn:hover {
            background-color: #f1838c;
            cursor: pointer;
        }

        .lesson-nav-btn-left {
            border-bottom-left-radius: 20px;
        }

        .lesson-nav-btn-right {
            border-bottom-right-radius: 20px;
        }

        .lesson-content {
            margin-top: 30px;
            padding: 10px;
            border: 1px solid #bbb;
            border-radius: 20px;
            -webkit-box-shadow: 0px 10px 13px -7px #000000, 5px 5px 15px 5px rgba(0, 0, 0, 0);
            box-shadow: 0px 10px 13px -7px #000000, 5px 5px 15px 5px rgba(0, 0, 0, 0);
        }
        .word-container{
            background-color: pink;
            border-radius: 20px;
        }
        .word-image {
            display: inline-block;
            padding: 15px;
            padding-bottom: 5px;
        }
        .word-image img {
            width: 100px;
            height: 100px;
            max-width: 120px;
            border-radius: 300px;
            box-shadow: 0px 1px 20px rgb(0 0 0 / 20%);
        }

        .word-details {
            display: inline-block;
            padding: 10px;
        }
        .word{
            font-weight: bold;
            color: #1da462;
            font-size: 20px;
        }
    </style>
@endsection

@section('content')
    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="lesson-wrapper">
                <div class="row lesson-header">
                    <div class="col-12 lesson-title">
                        <h3 class="margin-0">{{ $lesson->title }}</h3>
                    </div>
                    @if ($lesson->video)
                        <div class="col-12 video-container">
                            <h3><i class="fas fa-play fa-x3"></i> Video</h3>
                            <div class="video">
                                <iframe class="video-player" width="100%" height="100%"
                                    src="https://www.youtube.com/embed/WHYMGNbPv2U" title="YouTube video player" frameborder="0"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                    allowfullscreen></iframe>
                            </div>
                        </div>
                    @endif
                    
                    <div class="col-12">
                        <div class="row lesson-nav">
                            <div class="col-3 col-md-3 lesson-nav-btn lesson-nav-btn-left" data-lessoncontent="overview">
                                <i class="fas fa-info-circle"></i><br>
                                <span class="d-none d-md-inline-block"><b>Overview</b></span>
                            </div>
                            <div class="col-3 col-md-3 lesson-nav-btn" data-lessoncontent="lesson">
                                <i class="fas fa-align-justify"></i><br>
                                <span class="d-none d-md-inline-block"><b>Lesson</b></span>
                            </div>
                            <div class="col-3 col-md-3 lesson-nav-btn" data-lessoncontent="vocab">
                                <i class="fab fa-leanpub"></i><br>
                                <span class="d-none d-md-inline-block"><b>Vocabulary</b></span>
                            </div>
                            <div class="col-3 col-md-3 lesson-nav-btn lesson-nav-btn-right" data-lessoncontent="quizzes">
                                <i class="fas fa-file-alt"></i><br>
                                <span class="d-none d-md-inline-block"><b>Quizzes</b></span>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="row">
                    <div class="col-12 lesson-content" id="lesson_overview">
                        {{$lesson->description}}
                    </div>
                    <div class="col-12 lesson-content" id="lesson_text">
                        {!!strip_tags($lesson->text, '<p><a><abbr><acronym><audio><bdi><b><blockquote><caption><cite><col><colgroup><del><div><em><embed><fieldset><figcaption><figure><font><h1><h2><h3><h4><h5><h6><hr><label><span><summary><sub><tbody><td><tfoot><th><thead><title><u><ul><img>')!!}
                    </div>
                    <div class="col-12 lesson-content" id="lesson_vocab">
                        <div class="row margin-0">
                                <div class="col-12">
                                    <div class="row">
                                        <div class="col-12 col-md-6" id="left-col">
                                            <div class="row">
                                                
                                                    
                                                    @foreach ($lesson->vocab as $word)
                                                        @if ($loop->iteration%2 != 0)
                                                            <div class="col-12 word-wrapper padding-10">
                                                                <div class="row word-container">
                                                                    <div class="col-12 col-md-4 col-xl-3 word-image">
                                                                        @if($word->image)
                                                                            <img src="{{$word->image}}" alt="{{$word->word}}">
                                                                            
                                                                        @else
                                                                            <img src="{{noimage()}}" alt="no image">
                                                                        @endif
                                                                    </div>
                                                                    <div class="col-12 col-md-8 col-xl-9 word-details" >
                                                                        <span class="word">{{$word->word}}</span> <span class="word" style="float: right;">{{$word->translation}}</span>
                                                                        <div class="en-desc">{{$word->definition}}</div>
                                                                        <div class="en-exam" style="padding-top: 5px;">
                                                                            <span class="arrow">→</span>
                                                                            @if($word->example)
                                                                                {{$word->example}}
                                                                            @else
                                                                                No Example
                                                                            @endif
                                                                        </div>
                                                                        
                                                                    </div>
                                                                </div> 
                                                            </div>
                                                        @endif
                                                    @endforeach
                                                
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-6" id="right-col">
                                            <div class="row">
                                                @foreach ($lesson->vocab as $word)
                                                    @if ($loop->iteration%2 == 0)
                                                        <div class="col-12 word-wrapper padding-10">
                                                            <div class="row word-container">
                                                                <div class="col-12 col-md-4 col-xl-3 word-image">
                                                                    @if($word->image)
                                                                        <img src="{{$word->image}}" alt="{{$word->word}}">
                                                                        
                                                                    @else
                                                                        <img src="{{noimage()}}" alt="no image">
                                                                    @endif
                                                                </div>
                                                                <div class="col-12 col-md-8 col-xl-9 word-details" >
                                                                    <span class="word">{{$word->word}}</span> <span class="word" style="float: right;">{{$word->translation}}</span>
                                                                    <div class="en-desc">{{$word->definition}}</div>
                                                                    <div class="en-exam" style="padding-top: 5px;">
                                                                        <span class="arrow">→</span>
                                                                        @if($word->example)
                                                                            {{$word->example}}
                                                                        @else
                                                                            No Example
                                                                        @endif
                                                                    </div>
                                                                    
                                                                </div>
                                                            </div> 
                                                        </div>
                                                    @endif
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                            
{{-- 
                            <div class="col-12 col-md-6 word-wrapper padding-10">
                                <div class="row word-container">
                                    <div class="col-12 col-md-4 col-xl-3 word-image">
                                        <img src="https://www.essentialenglish.review/apps-data/4000-essential-english-words-1/data/unit-1/wordlist/23061.jpg"
                                            alt="afraid">
                                    </div>
                                    <div class="col-12 col-md-8 col-xl-9 word-details" >
                                        <span class="word">agree</span> <span class="word" style="float: right;">يوافق</span>
                                        <div class="en-desc">To <strong>agree</strong> is to say “yes” or to think the same way.</div>
                                        <div class="en-exam" style="padding-top: 5px;">
                                            <span class="arrow">→</span>
                                            A: The food is very good in that restaurant. B: I <strong>agree</strong> with you.
                                        </div>
                                        
                                    </div>
                                </div> 
                            </div>
                            <div class="col-12 col-md-6 word-wrapper padding-10">
                                <div class="row word-container">
                                    <div class="col-12 col-md-4 col-xl-3 word-image">
                                        <img src="https://www.essentialenglish.review/apps-data/4000-essential-english-words-1/data/unit-1/wordlist/23061.jpg"
                                            alt="afraid">
                                    </div>
                                    <div class="col-12 col-md-8 col-xl-9 word-details" >
                                        <span class="word">agree</span> <span class="word" style="float: right;">يوافق</span>
                                        <div class="en-desc">To <strong>agree</strong> is to say “yes” or to think the same way.</div>
                                        <div class="en-exam" style="padding-top: 5px;">
                                            <span class="arrow">→</span>
                                            A: The food is very good in that restaurant. B: I <strong>agree</strong> with you.
                                        </div>
                                        
                                    </div>
                                </div> 
                            </div> --}}
                        </div>
                    </div>
                    <div class="col-12 lesson-content" id="lesson_quizzes">
                        @if ($lesson->get_quizzes)
                            <div class="table-responsive custom-scroll">
                                <table class="table table-stiped">
                                    <thead>
                                        <tr>
                                            <th scope="col">Quiz</td>
                                            <th scope="col">Time</th>
                                            <th scope="col">Retakeable</th>
                                            <th scope="col">Times Taken</th>
                                            <th scope="col">Best Score</th>
                                            <th scope="col">Passed</th>
                                        </tr>
                                    </thead>
                                    <tbody class="text-center">
                                        @foreach ($lesson->get_quizzes as $quiz)
                                            <tr id="quiz_{{$quiz->id}}" >
                                                <td><a href="{{route("site.show.quiz", ["course"=> $course->id, "quiz"=> $quiz->id])}}">{{$quiz->name}}</a></td>
                                                @if ($quiz->limited_time == 0 or $quiz->limited_time > 1)
                                                    <td>{{$quiz->limited_time}} mins</td>
                                                @else
                                                    <td>{{$quiz->limited_time}} min</td>
                                                @endif
                                                
                                                @if ($quiz->allow_retake == 1)
                                                    <td class="text-success">Yes</td>
                                                @else
                                                    <td class="text-danger">No</td>
                                                @endif
                                                
                                                <td>{{$quiz->times_taken}}</td>
                                                <td>{{$quiz->best_score}}</td>
                                                @if ($quiz->passed)
                                                    <td class="text-success">Yes</td>
                                                @else
                                                    <td class="text-danger">No</td>
                                                @endif
                                            </tr>
                                        @endforeach
                                        
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <p class="text-center text-danger text-bold" style="font-size: 25px;">
                                No quizzes for this lesson.
                            </p>
                            
                        @endif
                        
                        
                    </div>

            </div>
        </div><!-- /.container-fluid -->
    </section>

    <!-- /.content -->
@endsection

@section('js-codes')
    <script>
      
        $(document).ready(function() {
            $(".lesson-content").hide();
            $(".lesson-nav-btn").click(function (event) {
                button = $(this);
                switch (button.data("lessoncontent")) {
                    case "overview":
                        $(".lesson-content").hide();
                        $("#lesson_overview").show();
                    break;
                    case "quizzes":
                        $(".lesson-content").hide();
                        $("#lesson_quizzes").show();
                    break;
                    case "lesson":
                        $(".lesson-content").hide();
                        $("#lesson_text").show();
                    break;
                    case "vocab":
                        $(".lesson-content").hide();
                        $("#lesson_vocab").show();
                    break;
                }
            })

            
        })
    </script>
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
