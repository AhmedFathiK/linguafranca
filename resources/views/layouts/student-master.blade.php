@php
    $datatable = $datatable ?? false;
    $audio_player = $audio_player ?? false;
    $video_player = $video_player ?? false;
    $datepicker = $datepicker ?? false;
    $tinymce = $tinymce ?? false;
    $summernote = $summernote ?? false;
    $jquery_ui = $jquery_ui ?? false;
    $bs_switch = $bs_switch ?? false;
    $chart_js = $chart_js ?? false;
    $knob_chart = $knob_chart ?? false;
    $uploader = $uploader ?? false;
    $comments = $comments ?? false;
@endphp


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name='viewport' content='width=device-width, initial-scale=1.0, user-scalable=0'>
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="Description" content="Bootstrap Responsive Admin Web Dashboard HTML5 Template">
    <meta name="Author" content="Spruko Technologies Private Limited">
    <meta name="Keywords"
        content="admin,admin dashboard,admin dashboard template,admin panel template,admin template,admin theme,bootstrap 4 admin template,bootstrap 4 dashboard,bootstrap admin,bootstrap admin dashboard,bootstrap admin panel,bootstrap admin template,bootstrap admin theme,bootstrap dashboard,bootstrap form template,bootstrap panel,bootstrap ui kit,dashboard bootstrap 4,dashboard design,dashboard html,dashboard template,dashboard ui kit,envato templates,flat ui,html,html and css templates,html dashboard template,html5,jquery html,premium,premium quality,sidebar bootstrap 4,template admin bootstrap 4" />
    @include('layouts.head')
</head>

<body class="main-body app sidebar-mini leftmenu-dark boxed">
    <!-- Loader -->
    <div id="global-loader">
        <img src="{{ URL::asset('public/assets/img/loader.svg') }}" class="loader-img" alt="Loader">
    </div>
    <!-- /Loader -->
    <div class="page">
        <x-CP.Main.Sidebar />
        <!-- main-content -->
        <div class="main-content app-content">
            <x-CP.Main.MainHeader />
            {{-- @if (App::isLocale('ar'))
                @include('layouts.main-header-rtl')
            @else
                @include('layouts.main-header')
            @endif --}}
            <!-- container -->
            <div class="container-fluid">
                @yield('page-header')
                @yield('content')
            </div>
            <!-- Container closed -->
        </div>
        @if (App::isLocale('ar'))
            @include('layouts.sidebar-rtl')
        @else
            @include('layouts.sidebar')
        @endif
        @include('layouts.models')
        @include('layouts.footer')
        @include('layouts.footer-scripts')
    </div>
</body>

</html>