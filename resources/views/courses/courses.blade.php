@extends('layouts.master')

@section('head')
<link rel="stylesheet" href="/public/dist/css/main/courses.css">
@endsection
@section('courses-active', 'nav-active')
@section('content')
        <!-- Main content -->
        <section class="coursesSection">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12 text-center Section-header">
                        <h1>Recently Updated</h1>
                        <p>
                            Curious what's new at Lingua Franca? The following courses have been recently updated
                        </p>
                    </div>
                </div>
                <x-course-wide-card state="In progress" image="public/dist/img/english.png" title="This is a test course" link="#" description="bla bla bla bla bla bla" difficulty="Easy" levels="18" time="16" stateBtnColor="rgba(255, 187, 0)" difficultyNumber="20" />
                <x-course-wide-card state="In progress" image="public/dist/img/french.png" title="This is a test course" link="#" description="bla bla bla" difficulty="inter" levels="18" time="90" stateBtnColor="rgba(255, 187, 0)" difficultyNumber="50" />
                
            </div><!-- /.container-fluid -->
        </section>
        <!-- /.content -->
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
