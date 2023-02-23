<!-- Title -->
<title> @yield('title') </title>

<!-- Favicon -->
<link rel="icon" href="{{ URL::asset('public/assets/img/brand/favicon.png') }}" type="image/x-icon" />
<!-- Icons css -->
<link href="{{ URL::asset('public/assets/css/icons.css') }}" rel="stylesheet">
{{-- <!-- Bootstrap css -->
<link href="{{ URL::asset('public/assets/plugins/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet"> --}}
<!--  Custom Scroll bar-->
<link href="{{ URL::asset('public/assets/plugins/mscrollbar/jquery.mCustomScrollbar.css') }}" rel="stylesheet" />
<!--  Sidebar css -->
<link href="{{ URL::asset('public/assets/plugins/sidebar/sidebar.css') }}" rel="stylesheet">
<!-- Select2 css -->
<link href="{{ URL::asset('public/assets/plugins/select2/css/select2.min.css') }}" rel="stylesheet">
<link href="{{ URL::asset('public/assets/plugins/select2/css/select2-bootstrap4.min.css') }}" rel="stylesheet">
@if ($datatable)
    <!-- DataTables -->
    <link rel="stylesheet" href="{{ URL::asset('public/assets/plugins/datatable/js/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('public/assets/plugins/datatable/js/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('public/assets/plugins/datatable/js/datatables-buttons/css/buttons.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('public/assets/plugins/datatable/js/datatables-select/css/select.bootstrap4.min.css') }}">
@endif
@if ($jquery_ui)
    <!-- jQuery UI 1.12.1 -->
    <link rel="stylesheet" src="{{ URL::asset('public/assets/plugins/jquery-ui/1.12.1/jquery-ui.min.css') }}"/>
@endif
@if ($summernote)
    <!-- summernote -->
    <link rel="stylesheet" href="{{ URL::asset('public/assets/plugins/summernote/summernote-bs4.min.css') }}">
@endif
@if ($bs_switch)
    <!-- summernote -->
    <link rel="stylesheet" href="{{ URL::asset('public/assets/plugins/bootstrap-switch/css/bootstrap-switch.css') }}">
@endif
@if ($uploader)
    <!---Internal Fileupload css-->
    <link href="{{URL::asset('public/assets/plugins/fileuploads/css/fileupload.css')}}" rel="stylesheet" type="text/css"/>
    <!---Internal Fancy uploader css-->
    <link href="{{URL::asset('public/assets/plugins/fancyuploder/fancy_fileupload.css')}}" rel="stylesheet" />
@endif
@if ($comments)
    <!---Jquery text css-->
    <link href="{{URL::asset('public/assets/plugins/jquery-comments/css/jquery-comments.css')}}" rel="stylesheet" />
@endif
{{-- 
    bootstrap 5
    <link href="{{ URL::asset('public/assets/css/bootstrap.min.css') }}" rel="stylesheet">
 --}}
@if (App::isLocale('ar'))
    <!-- Sidemenu css -->
    <link rel="stylesheet" href="{{ URL::asset('public/assets/css-rtl/sidemenu.css') }}">
    <!--- Style css -->
    <link href="{{ URL::asset('public/assets/css-rtl/style.css') }}" rel="stylesheet">
    <link href="{{ URL::asset('public/assets/css-rtl/boxed.css') }}" rel="stylesheet">
    <link href="{{ URL::asset('public/assets/css-rtl/dark-boxed.css') }}" rel="stylesheet">
    <!--- Dark-mode css -->
    <link href="{{ URL::asset('public/assets/css-rtl/style-dark.css') }}" rel="stylesheet">
    <!---Skinmodes css-->
    <link href="{{ URL::asset('public/assets/css-rtl/skin-modes.css') }}" rel="stylesheet">
@else
    <!-- Sidemenu css -->
    <link rel="stylesheet" href="{{ URL::asset('public/assets/css/sidemenu.css') }}">
    <!--- Style css -->
    <link href="{{ URL::asset('public/assets/css/style.css') }}" rel="stylesheet">
    <link href="{{ URL::asset('public/assets/css/boxed.css') }}" rel="stylesheet">
    <link href="{{ URL::asset('public/assets/css/dark-boxed.css') }}" rel="stylesheet">
    <!--- Dark-mode css -->
    <link href="{{ URL::asset('public/assets/css/style-dark.css') }}" rel="stylesheet">
    <!---Skinmodes css-->
    <link href="{{ URL::asset('public/assets/css/skin-modes.css') }}" rel="stylesheet">
@endif
<!-- Toastr -->
<link href="{{ URL::asset('public/assets/plugins/toastr/css/toastr.min.css') }}" rel="stylesheet"/>
@if($audio_player)
<!-- Custom Audio Player -->
<link href="{{ URL::asset('public/assets/plugins/custom-audio-player/css/player.css') }}" rel="stylesheet"/>
@endif
@if($video_player)
<!-- Custom Audio Player -->
<link href="{{ URL::asset('public/assets/plugins/plyr/css/plyr.css') }}" rel="stylesheet"/>
@endif
<!-- Global Css Styling -->
<link href="{{ URL::asset('public/assets/global-css/global-style.css') }}" rel="stylesheet"/>

@yield('css')
@if ($datepicker)
    <!-- Tempusdominus Bootstrap 4 -->
    <link href="{{ URL::asset('public/assets/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css') }}" rel="stylesheet">
    <link href="{{ URL::asset('public/assets/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4-custom.css') }}" rel="stylesheet">
@endif


