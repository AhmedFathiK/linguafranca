@extends('layouts.student-master', ['video_player' => true])

@section('css')
    <style>
        .lesson-wrapper {
            max-width: 1600px;
            margin: 0 auto;
            padding: 30px 0;
        }

        .lesson-header {
            background: linear-gradient(270deg, #f44881, #ec454f);

            border-radius: 20px;
            padding: 20px;
            max-width: 848px;
            margin: auto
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
        .lesson-nav-btn.active{
            background-color: #f1838c;
        }
        .lesson-nav-btn:first-child{
            border-bottom-left-radius: 20px;
        }
        .lesson-nav-btn:last-child{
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
        #left-col{
            padding: 0 5px 0 0;
        }
        #right-col{
            padding: 0 0 0 5px;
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
            <div class="lesson-wrapper">
                <div class="row lesson-header">
                    <div class="col-12 lesson-title">
                        <h3 class="margin-0">{{ $lesson->title }}</h3>
                    </div>
                    @if ($lesson->instructor_additions)
                        @if ($lesson->instructor_additions->video_link)
                            @if ($lesson->video_link_type == "embeded")
                                <div class="col-12 p-0">
                                    <div class="plyr__video-embed" id="player">
                                        <iframe src="{{$lesson->instructor_additions->video_link}}" allowfullscreen allowtransparency allow="autoplay"></iframe>
                                    </div>
                                </div>
                            @else
                                <div class="col-12 p-0">
                                    <video id="player" playsinline controls data-poster="/path/to/poster.jpg">
                                        <source src="{{$lesson->instructor_additions->video_link}}" type="video/mp4" />
                                        <!-- Captions are optional -->
                                        {{-- <track kind="captions" label="English captions" src="/path/to/captions.vtt" srclang="en" default /> --}}
                                    </video>
                                </div>
                            @endif
                        @else
                            @if ($lesson->video_link)
                                @if ($lesson->video_link_type == "embeded")
                                    <div class="col-12 p-0">
                                        <div class="plyr__video-embed" id="player">
                                            <iframe src="{{$lesson->video_link}}" allowfullscreen allowtransparency allow="autoplay"></iframe>
                                        </div>
                                    </div>
                                @else
                                    <div class="col-12 p-0">
                                        <video id="player" playsinline controls data-poster="/path/to/poster.jpg">
                                            <source src="{{$lesson->video_link}}" type="video/mp4" />
                                            <!-- Captions are optional -->
                                            {{-- <track kind="captions" label="English captions" src="/path/to/captions.vtt" srclang="en" default /> --}}
                                        </video>
                                    </div>
                                @endif
                            @else
                                <div class="col-12 p-0">
                                    <img src="/public/assets/img/media/no-video.webp" width="100%" height="100%">
                                </div>
                            @endif
                        @endif
                    @else
                        @if ($lesson->video_link)
                            @if ($lesson->video_link_type == "embeded")
                                <div class="col-12 p-0">
                                    <div class="plyr__video-embed" id="player">
                                        <iframe src="{{$lesson->video_link}}" allowfullscreen allowtransparency allow="autoplay"></iframe>
                                    </div>
                                </div>
                            @else
                                <div class="col-12 p-0">
                                    <video id="player" playsinline controls data-poster="/path/to/poster.jpg">
                                        <source src="{{$lesson->video_link}}" type="video/mp4" />
                                        <!-- Captions are optional -->
                                        {{-- <track kind="captions" label="English captions" src="/path/to/captions.vtt" srclang="en" default /> --}}
                                    </video>
                                </div>
                            @endif
                        @else
                            <div class="col-12 p-0">
                                <img src="/public/assets/img/media/no-video.webp" width="100%" height="100%">
                            </div>
                        @endif
                    @endif


                    

                    
                    
                    <div class="col-12">
                        <div class="row lesson-nav">
                            <div class="col-3 col-md-3 lesson-nav-btn active" data-lessoncontent="lesson">
                                <i class="fas fa-align-justify"></i><br>
                                <span class="d-none d-md-inline-block"><b>Lesson</b></span>
                            </div>
                            <div class="col-3 col-md-3 lesson-nav-btn" data-lessoncontent="notes">
                                <i class="fas fa-info-circle"></i><br>
                                <span class="d-none d-md-inline-block"><b>Notes</b></span>
                            </div>
                            <div class="col-3 col-md-3 lesson-nav-btn" data-lessoncontent="vocab">
                                <i class="fab fa-leanpub"></i><br>
                                <span class="d-none d-md-inline-block"><b>Vocabulary</b></span>
                            </div>
                            <div class="col-3 col-md-3 lesson-nav-btn" data-lessoncontent="quizzes">
                                <i class="fas fa-file-alt"></i><br>
                                <span class="d-none d-md-inline-block"><b>Quizzes</b></span>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="row">
                    <div class="col-12 lesson-content" id="lesson_text">
                        {!!$lesson->text!!}
                        @if ($lesson->instructor_additions)
                            {!!$lesson->instructor_additions->text!!}
                        @endif
                        <div class="text-center">
                            @if ($lesson->studied)
                                <button id="study" class="btn  btn-secondary btn-3d" disabled>
                                    <span class="label">Studied</span>
                                </button>
                            @else
                                <button id="study" class="btn  btn-primary btn-3d">
                                    <span class="label">Set As Studied</span>
                                </button>
                            @endif
                            
                        </div>
                    </div>
                    <div class="col-12 lesson-content" id="lesson_notes">
                        @if ($lesson->instructor_additions)
                            @if($lesson->instructor_additions->notes)
                                {{$lesson->instructor_additions->notes}}
                            @else
                                <div class="text-center"><span class="h3">No notes here...</span></div>
                            @endif
                        @endif
                    </div>
                    <div class="col-12 lesson-content" id="lesson_vocab">
                        <div class="row margin-0">
                                <div class="col-12">
                                    <div class="row">
                                        <div class="col-12 col-md-6" id="left-col">
                                            <div class="row m-0">
                                                    @foreach ($lesson->vocab as $word)
                                                        @if ($loop->iteration%2 != 0)
                                                            <div class="col-12 word-wrapper pb-1">
                                                                <div class="row word-container">
                                                                    <div class="col-12 col-md-4 col-xl-3 word-image">
                                                                        @if($word->image)
                                                                            <img src="{{$word->image}}" alt="{{$word->word}}">
                                                                            
                                                                        @else
                                                                            <img src="{{noimage("circle")}}" alt="no image">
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
                                                    {{--extended instructor's extensions--}}
                                                    @if ($lesson->instructor_additions)
                                                        @foreach ($lesson->instructor_additions->vocab as $word)
                                                            @if ($loop->iteration%2 != 0)
                                                                <div class="col-12 word-wrapper pb-1">
                                                                    <div class="row word-container">
                                                                        <div class="col-12 col-md-4 col-xl-3 word-image">
                                                                            @if($word->image)
                                                                                <img src="{{$word->image}}" alt="{{$word->word}}">
                                                                                
                                                                            @else
                                                                                <img src="{{noimage("circle")}}" alt="no image">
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
                                                    @endif
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-6" id="right-col">
                                            <div class="row m-0">
                                                @foreach ($lesson->vocab as $word)
                                                    @if ($loop->iteration%2 == 0)
                                                        <div class="col-12 word-wrapper pb-1">
                                                            <div class="row word-container">
                                                                <div class="col-12 col-md-4 col-xl-3 word-image">
                                                                    @if($word->image)
                                                                        <img src="{{$word->image}}" alt="{{$word->word}}">
                                                                        
                                                                    @else
                                                                        <img src="{{noimage("circle")}}" alt="no image">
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
                                                @if ($lesson->instructor_additions)
                                                    @foreach ($lesson->instructor_additions->vocab as $word)
                                                            @if ($loop->iteration%2 == 0)
                                                                <div class="col-12 word-wrapper pb-1">
                                                                    <div class="row word-container">
                                                                        <div class="col-12 col-md-4 col-xl-3 word-image">
                                                                            @if($word->image)
                                                                                <img src="{{$word->image}}" alt="{{$word->word}}">
                                                                                
                                                                            @else
                                                                                <img src="{{noimage("circle")}}" alt="no image">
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
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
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
                                                    <td>{{secondsToTime($quiz->limited_time)}}</td>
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
                            {{--if there isn't any main quiz or even a quiz that the instructor extended>> show no quizzes message--}}
                            @if(!$lesson->instructor_additions or !$lesson->instructor_additions->quizzes)
                                <p class="text-center text-danger text-bold" style="font-size: 25px;">
                                    No quizzes for this lesson.
                                </p>
                            @endif
                        @endif
                        @if ($lesson->instructor_additions)
                            @if($lesson->instructor_additions->quizzes)
                                <div class="text-center">
                                    <h3>Extra Quizzes</h3>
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
                                                @foreach ($lesson->instructor_additions->quizzes as $quiz)
                                                    <tr id="quiz_{{$quiz->id}}" >
                                                        <td><a href="{{route("site.show.quiz", ["course"=> $course->id, "quiz"=> $quiz->id])}}">{{$quiz->name}}</a></td>
                                                        @if ($quiz->limited_time == 0 or $quiz->limited_time > 1)
                                                            <td>{{secondsToTime($quiz->limited_time)}}</td>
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
                                </div>
                            @endif
                        @endif
                    </div>

            </div>
    <!-- /.content -->
@endsection

@section('js')
    <script>
        $(document).ready(function() {

            const player = new Plyr("#player");

            $(".lesson-content").hide();
            $("#lesson_text").show();
            $(".lesson-nav-btn").click(function (event) {
                $(".lesson-nav-btn").removeClass("active");
                $(this).addClass("active");
                switch ($(this).data("lessoncontent")) {
                    case "notes":
                        $(".lesson-content").hide();
                        $("#lesson_notes").show();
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

            $("#study").click(function () {
                var Button = $(this);
                var ButtonLabel = $(this).find('.label');
                Button.prop( 'disabled', true );
                var ButtonLabelText = ButtonLabel.html();
                ButtonLabel.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span>' );
                $.ajax({
                    url: '{{route("site.set.lesson.as.studied", ["course"=> $course->id, "lesson"=> $lesson->id])}}',
                    type: "post",
                    data: {
                        "_token" : '{{csrf_token()}}',
                        "_method" : 'post'
                    },
                    success: function (Messages) {
                        for (var key in Messages) {
                            if (key == "success") {
                                toastr.success(Messages[key]);
                                Button.addClass("btn-secondary");
                                Button.removeClass("btn-primary");
                                ButtonLabel.html("Studied");
                            }else if(key == "studied_before"){//{{--if the student has studied this lesson before--}}
                                toastr.error(Messages[key]);
                                Button.addClass("btn-secondary");
                                Button.removeClass("btn-primary");
                                ButtonLabel.html('<span class="h3">Studied</span>');

                            }else if(key == "error"){//{{--if there is a handled error--}}
                                toastr.error(Messages[key]);
                                Button.prop( 'disabled', false );
                                ButtonLabel.html(ButtonLabelText);
                            }else {//{{--if there is another validation error or an unhandeled one--}}
                                toastr.error(Messages[key]);
                                ButtonLabel.html(ButtonLabelText);
                                Button.prop( 'disabled', false );
                            }
                        }
                    },
                    error: function() {
                        toastr.error("Failed to complete the process.");
                        ButtonLabel.html(ButtonLabelText);
                        Button.prop( 'disabled', false );
                    } 
                });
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
