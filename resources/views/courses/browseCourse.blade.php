@extends('layouts.admin-master')

@section('css')
<style>
    .course-wrapper{
        max-width: 1600px;
        margin: 0 auto;
        padding: 30px
    }
    .course-header{
        background: linear-gradient(270deg,#f44881,#ec454f);
        
        border-radius: 20px;
        padding: 20px; 
    }
    .course-photo img{
        max-height: 198px;
        max-width: 198px;
        width: 100%;
        height: 100%;
        border-radius: 5px;
    }
    .leaderboard{
        background-color: #f3a5aaa8;
        height: 100%;
        border-radius: 20px;
        min-height: 200px;
        padding: 10px;
        
    }
    .leaderboard-list{
        height: 200px;
        overflow-y: auto;
    }
    .teacher-details{
        background-color: #e3e8f7;
        min-height: 167px;
        border-radius: 20px;
        padding: 15px;
        max-width: 726px;
        margin: 50px auto;
    }
    .teacher-photo img{
        width: 100px;
        height: 100px;
        border: 3px solid #ec454f;
        border-radius: 50px;
    }
    .level-details{
        background-color: #e3e8f7;
        border-radius: 20px;
        padding: 10px;
        max-width: 726px;
        margin: 30px auto 10px auto;
        cursor: pointer;
    }
    .level-toggler{
        padding: 10px;
    }
    .level-details:hover .level-toggler{
        background-color: #ddd;
        border-radius: 5px;
    }
    .level-details.locked{
        background-color: #dc3545;
    }
    .level-details:hover.locked .lock{
        background-color: #e65d6b;
        border-radius: 5px;
    }
    .level-lessons{
        max-width: 726px;
        margin: 0 auto;
    }
    .level-lesson{
        background-color: #fafafa;
        border-radius: 20px;
        padding: 10px 20px;
        
        margin: 10px auto;
        cursor: pointer;
        border: 1px solid rgb(235, 235, 235);
        min-height: 163px;
    }
    .lesson-title{
        background-color: #fafafa;
        opacity: 0.6;
        border-radius: 20px;
    }
    .lesson-description{
        margin-top: 5px;
        background-color: #fafafa;
        opacity: 0.6;
        border-radius: 20px;
        min-height: 100px;
        color: black;
        font-weight: bold;
        
    }
    .level-lesson:hover{
        background-color: #f8f8f8;
        border: 1px solid #ddd;
    }
    .lesson-number{
        border:1px solid #ddd;
        border-radius: 60px;
        padding: 10px;
        padding-top: 20px;
        width: 100px;
        height: 100px;
        font-size: 35px;
        margin: 5px auto;
        background-color: #fafafa;
        opacity: 0.6;
    }
    .lesson-number:hover span{
        /* display: none; */
       
    }
    .lesson-number:hover.lesson-number:after{
        /* content: '✓'; */
        font-size: 37px;
    }
    .lesson-locker{
        border:1px solid #ddd;
        border-radius: 60px;
        padding: 10px;
        padding-top: 20px;
        width: 100px;
        height: 100px;
        font-size: 35px;
    }
    .lesson-locker:hover{
        color: rgb(255, 166, 0);
    }
    .level-exam{
        max-width: 726px;
        margin: 0 auto;
        background-color: #eab04566;
        border-radius: 30px;
    }
    .level-exam a{
        width: 100%;
        height: 100%;
        display: block;
        padding: 10px;
        border-radius: 30px;
        text-align: center;
        font-size: 25px;
        font-weight: bold;
    }
</style>
@endsection
@section('page-header')
{{-- <div class="breadcrumb-header justify-content-between">
    <div class="my-auto">
    </div>
    <div class="d-flex my-xl-auto right-content"> 
    </div>
</div> --}}
@endsection
@section('content')
        <!-- Main content -->
        <section class="content">
                <div class="container-fluid">
                    <div class="course-wrapper">
                        <div class="row course-header">
    
                            <div class="col-12 col-md-2 text-center">
                                <a href="{{route("site.browse.course", ["course"=> $course->id])}}" class="course-photo">
                                    <img src="{{$course->image}}">
                                </a>
                            </div>
                            <div class="col-12 col-md-5 course-details text-center text-md-left">
                                <a href="{{route("site.browse.course", ["course"=> $course->id])}}" class="text-white">
                                    <h1 class="course-name">{{$course->name}}</h1>
                                </a>
                                <div class="course-description text-white">
                                    {{$course->description}}
                                </div>
                            </div>
                            <div class="col-12 col-md-5 leaderboard text-center table-wrapper-scroll-y my-custom-scrollbar">
                                <h3><i class="fas fa-trophy"></i> Leaderboard</h3>
                                <div class="leaderboard-list custom-scroll">
                                    <x-site.courses.leaderboard course="{{$course->id}}" />
                                </div>
                                
                            </div>
                        </div>
                        @if($student_course->group->id)
                            @if($student_course->group->instructor)
                                <div class="row teacher-details">
                                    <div class="col-10">
                                        <h4><b>YOUR TEACHER | </b>{{$student_course->group->instructor->fullname}}</h4>
                                    </div>
                                    <div class="col-2 text-right">
                                        <a href="{{$student_course->group->instructor->facebook_link ?: 'javascript:void(0)'}}"><i class="fab fa-facebook fa-2x"></i></a>
                                    </div>
                                    <div class="col-12 col-md-2 text-center">
                                        <a href="#" class="teacher-photo">
                                            <img src="{{$student_course->group->instructor->avatar}}">
                                        </a>
                                    </div>
                                    <div class="col-12 col-md-10 about-teacher padding-15">
                                        {!!safeHtml($student_course->group->instructor->about_me)!!}
                                    </div>
                                    
                                </div>
                            @endif
                        @endif
                        @foreach ($course_levels as $level)
                                @if ($level->locked)
                                    <div class="row level-details locked" data-level="{{$level->id}}">
                                        <div class="col-11 padding-top-5">
                                            <h4 class="level-name margin-bottom-0">{{$level->name}}</h4>
                                        </div>
                                        <div class="col-1">
                                            <div class="lock padding-10 text-center">
                                                <i class="fas fa-lock"></i>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <div class="row level-details" data-level="{{$level->id}}">
                                        <div class="col-10 col-md-11 padding-top-5">
                                            <h4 class="level-name margin-bottom-0">{{$level->name}}</h4>
                                        </div>
                                        <div class="col-2 col-md-1">
                                            <div class="level-toggler text-center">
                                                <i class="fas fa-chevron-down"></i>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row level-lessons" id="level{{$level->id}}_lessons">
                                        @foreach ($level->lessons_shown_to_students as $lesson)
                                            @if ($lesson->locked)
                                                <div class="col-12 level-lesson" style="background-image: url('{{$lesson->image}}'); background-size:100% 100%;">
                                                    <div class="row">
                                                        <div class="col-12 col-md-2  text-center">
                                                            <div class="lesson-locker">
                                                                <span><i class="fas fa-lock"></i></span>
                                                            </div>
                                                        </div>
                                                        <div class="col-12 col-md-10">
                                                            <div class="row">
                                                                <div class="col-12 lesson-title text-center text-md-left">
                                                                    <h4>{{$lesson->title}}</h4>
                                                                </div>
                                                                <div class="col-12 lesson-description text-center text-md-left" dir="auto">
                                                                    {{$lesson->description}}
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @else
                                                <div class="col-12 level-lesson" style="background-image: url('{{$lesson->image}}'); background-size:100% 100%;">
                                                    <div class="row">
                                                        <div class="col-12 col-md-2  text-center">
                                                            <div class="lesson-number">
                                                                <span>{{$loop->iteration}}</span>
                                                            </div>
                                                        </div>
                                                        <div class="col-12 col-md-10">
                                                            <div class="row">
                                                                <div class="col-12 lesson-title text-center text-md-left" dir="{{textFormatter($lesson->title)['dir']}}">
                                                                    <a href="{{route('site.show.lesson', ['course' => $level->course_id, 'lesson' => $lesson->id])}}">
                                                                        <h4>{{$lesson->title}}</h4>
                                                                    </a>
                                                                </div>
                                                                <div class="col-12 lesson-description text-center text-md-left" dir="{{textFormatter($lesson->description)['dir']}}">
                                                                    {{$lesson->description}}
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                            
                                        @endforeach
                                        
                                    </div>
                                    @if ($level->test)
                                        <div class="row level-exam" id="level{{$level->id}}_exam">
                                            <div class="col-12 padding-0">
                                                <a href="{{route("site.show.quiz", ["course"=> $course->id, "quiz"=> $level->exam])}}">Level Exam</a> 
                                            </div>
                                        </div>
                                    @endif
                                    
                                @endif
                            
                            
                            
                        @endforeach
                        
                        
                    </div>
                </div><!-- /.container-fluid -->
        </section>
        
        <!-- /.content -->
@endsection

@section('js')
    <script>
        $(document).ready(function () {
            $(".level-details").click(function () {
                var level_id = $(this).data("level");
                $("#level" + level_id + "_lessons").toggle();
                $("#level" + level_id + "_exam").toggle();
            })
        })
    </script>
@endsection


{{-- @section('body-classes',
'dark-mode => this is to activate dark mode
layout-navbar-fixed => this is to make the upper navbar fixed
sidebar-mini-xs => this is to prevent the sidebar from hiding on small screens
',) --}}
{{--
<!-- sidebar options -->
@section('sidebar-classes',
'
nav-child-indent => this puts indentation to a child <li> in the sidebar, however,
    if collapse is enebled so this is useless as it gets reset every collapse.
    nav-flat => These two classes make different background-colors to the children
<li></li>
nav-legacy
',)
<!-- /.sidebar options -->
--}}
