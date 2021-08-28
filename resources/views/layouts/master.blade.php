<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lingua franca</title>

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{url('/')}}/public/plugins/fontawesome-free/css/all.min.css">
    <!-- Ionicons -->
    <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
    <!-- Tempusdominus Bootstrap 4 -->
    <link rel="stylesheet" href="{{url('/')}}/public/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
    <!-- iCheck -->
    <link rel="stylesheet" href="{{url('/')}}/public/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
    <!-- JQVMap -->
    <link rel="stylesheet" href="{{url('/')}}/public/plugins/jqvmap/jqvmap.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="{{url('/')}}/public/dist/css/adminlte.css">
    <!-- overlayScrollbars -->
    <link rel="stylesheet" href="{{url('/')}}/public/plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
    <!-- Select2 -->
    <link rel="stylesheet" href="{{url('/')}}/public/plugins/select2/css/select2.min.css">
    <link rel="stylesheet" href="{{url('/')}}/public/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css">
    <!-- Daterange picker -->
    <link rel="stylesheet" href="{{url('/')}}/public/plugins/daterangepicker/daterangepicker.css">
    <!-- summernote -->
    <link rel="stylesheet" href="{{url('/')}}/public/plugins/summernote/summernote-bs4.min.css">
    <!-- Toastr -->
    <link rel="stylesheet" href="{{ url('/') }}/public/plugins/toastr/toastr.min.css">
    <!-- Global style -->
    <link rel="stylesheet" href="{{ url('/') }}/public/dist/css/globalStyle.css">
    <!-- jQuery -->
    <script src="{{url('/')}}/public/plugins/jquery/jquery.min.js"></script>
    <!-- jQuery UI 1.11.4 -->
    <script src="{{url('/')}}/public/plugins/jquery-ui/jquery-ui.min.js"></script>
{{--     <script src="{{url('/')}}/public/dist/js/jquery.ui.touch-punch.min.js"></script>
 --}}    
    @yield('head')
    <style>
        body {
            background: #2f456a;
        }

        .main-header {
            background: #2e4469;
        }

        .nav-active {
            background-color: #83a9df52;
        }

        .main-footer {
            background: rgb(47, 69, 106);
            background-image: radial-gradient(circle at 51% 111%, rgba(91, 121, 162, 1), rgba(46, 68, 105, 1) 86%);
        }

        .footer-col-title {
            margin-top: 40px;
            height: 50px;
            font-size: 20px;
            font-weight: bold;
            color: white;
            padding-left: 20px;
        }

        .footer-logo-container {
            height: 90px;
            position: relative;
            text-align: center;
        }

        .footer-logo {
            background-image: url('/public/dist/img/linguafranca.png');
            width: 100%;
            background-size: contain;
            background-repeat: no-repeat;
            height: 50px;
            position: absolute;
            bottom: 10px;
        }

        .footer-social a,
        .footer-links ul a {
            color: rgb(228, 228, 228);
            margin: 0 3px;
        }

        .footer-social a:hover {
            color: black;

        }

        .footer-links ul a:hover {
            color: rgb(209, 208, 208);
        }

        .footer-links ul {
            padding: 0;
            padding-left: 20px;
        }

        .footer-links li {
            list-style: none;
            font-weight: bold;
        }

        #footer_content_text {
            color: rgb(228, 228, 228);
            text-align: justify;
        }

        @media (max-width:767px) {
            .footer-col-title {
                margin-top: 10px;
                height: 35px;
                padding-left: 0px;
            }

            .footer-links ul {
                padding-left: 0px;
            }
        }

    </style>

</head>
@if (session()->has("user"))
<body class="hold-transition sidebar-mini layout-fixed layout-navbar-fixed sidebar-collapse @yield('body-classes')">
@else
<body class="hold-transition layout-top-nav layout-navbar-fixed @yield('body-classes')">
@endif

    <div class="preloader">
        <div class="lds-ellipsis">
            <span></span>
            <span></span>
            <span></span>
        </div>
    </div>
    <!-- Site wrapper -->
    <div class="wrapper">
        <!-- Navbar -->
        <nav class="main-header navbar navbar-expand navbar-dark">
            <!-- Left navbar links -->
            <ul class="navbar-nav">
                @if (session()->has("user"))
                    <li class="nav-item">
                        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
                    </li>
                @endif
                <li class="nav-item d-none d-sm-inline-block">
                    <a href="{{route('main')}}" class="nav-link">Home</a>
                </li>
                <li class="nav-item d-none d-sm-inline-block">
                    <a href="#" class="nav-link">Contact</a>
                </li>
            </ul>
            <!-- Right navbar links -->
            <ul class="navbar-nav ml-auto">
                <!-- SEARCH FORM -->
                <li class="nav-item">
                    <a class="nav-link" data-widget="navbar-search" href="#" role="button">
                        <i class="fas fa-search"></i>
                    </a>
                    <div class="navbar-search-block" style="display: none;">
                        <form class="form-inline">
                            <div class="input-group input-group-sm">
                                <input class="form-control form-control-navbar" type="search" placeholder="Search"
                                    aria-label="Search">
                                <div class="input-group-append">
                                    <button class="btn btn-navbar" type="submit">
                                        <i class="fas fa-search"></i>
                                    </button>
                                    <button class="btn btn-navbar" type="button" data-widget="navbar-search">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </li>
                <!-- Messages Dropdown Menu -->
                <li class="nav-item dropdown">
                    <a class="nav-link" data-toggle="dropdown" href="#">
                        <i class="far fa-comments"></i>
                        <span class="badge badge-danger navbar-badge">3</span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                        <a href="#" class="dropdown-item">
                            <!-- Message Start -->
                            <div class="media">
                                <img src="/public/dist/img/user1-128x128.jpg" alt="User Avatar"
                                    class="img-size-50 mr-3 img-circle">
                                <div class="media-body">
                                    <h3 class="dropdown-item-title">
                                        Brad Diesel
                                        <span class="float-right text-sm text-danger"><i class="fas fa-star"></i></span>
                                    </h3>
                                    <p class="text-sm">Call me whenever you can...</p>
                                    <p class="text-sm text-muted"><i class="far fa-clock mr-1"></i> 4 Hours Ago</p>
                                </div>
                            </div>
                            <!-- Message End -->
                        </a>
                        <div class="dropdown-divider"></div>
                        <a href="#" class="dropdown-item">
                            <!-- Message Start -->
                            <div class="media">
                                <img src="/public/dist/img/user8-128x128.jpg" alt="User Avatar"
                                    class="img-size-50 img-circle mr-3">
                                <div class="media-body">
                                    <h3 class="dropdown-item-title">
                                        John Pierce
                                        <span class="float-right text-sm text-muted"><i class="fas fa-star"></i></span>
                                    </h3>
                                    <p class="text-sm">I got your message bro</p>
                                    <p class="text-sm text-muted"><i class="far fa-clock mr-1"></i> 4 Hours Ago</p>
                                </div>
                            </div>
                            <!-- Message End -->
                        </a>
                        <div class="dropdown-divider"></div>
                        <a href="#" class="dropdown-item">
                            <!-- Message Start -->
                            <div class="media">
                                <img src="/public/dist/img/user3-128x128.jpg" alt="User Avatar"
                                    class="img-size-50 img-circle mr-3">
                                <div class="media-body">
                                    <h3 class="dropdown-item-title">
                                        Nora Silvester
                                        <span class="float-right text-sm text-warning"><i
                                                class="fas fa-star"></i></span>
                                    </h3>
                                    <p class="text-sm">The subject goes here</p>
                                    <p class="text-sm text-muted"><i class="far fa-clock mr-1"></i> 4 Hours Ago</p>
                                </div>
                            </div>
                            <!-- Message End -->
                        </a>
                        <div class="dropdown-divider"></div>
                        <a href="#" class="dropdown-item dropdown-footer">See All Messages</a>
                    </div>
                </li>
                <!-- Notifications Dropdown Menu -->
                <li class="nav-item dropdown">
                    <a class="nav-link" data-toggle="dropdown" href="#">
                        <i class="far fa-bell"></i>
                        <span class="badge badge-warning navbar-badge">15</span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                        <span class="dropdown-item dropdown-header">15 Notifications</span>
                        <div class="dropdown-divider"></div>
                        <a href="#" class="dropdown-item">
                            <i class="fas fa-envelope mr-2"></i> 4 new messages
                            <span class="float-right text-muted text-sm">3 mins</span>
                        </a>
                        <div class="dropdown-divider"></div>
                        <a href="#" class="dropdown-item">
                            <i class="fas fa-users mr-2"></i> 8 friend requests
                            <span class="float-right text-muted text-sm">12 hours</span>
                        </a>
                        <div class="dropdown-divider"></div>
                        <a href="#" class="dropdown-item">
                            <i class="fas fa-file mr-2"></i> 3 new reports
                            <span class="float-right text-muted text-sm">2 days</span>
                        </a>
                        <div class="dropdown-divider"></div>
                        <a href="#" class="dropdown-item dropdown-footer">See All Notifications</a>
                    </div>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-widget="fullscreen" href="#" role="button">
                        <i class="fas fa-expand-arrows-alt"></i>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-widget="control-sidebar" data-slide="true" href="#" role="button">
                        <i class="fas fa-th-large"></i>
                    </a>
                </li>
            </ul>
        </nav>
        <!-- /.navbar -->

        <!-- Main Sidebar Container -->
        @if (session()->has("user"))
            <x-site.main.sidebar/>
        @endif
        
        

        <!-- Content Wrapper. Contains page content -->
        {{-- <div class="content-wrapper"> --}}
            <!-- Main content -->
            <div class="content-wrapper">
                @yield('content')
            </div>
            <!-- /.content -->
        {{-- </div> --}}

        <!-- /.content-wrapper -->
        <footer class="main-footer">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12 col-md-6">
                        <div class="footer-logo-container">
                            <div class="footer-logo"></div>
                        </div>
                        <p id="footer_content_text">
                            Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has
                            been the industry's standard dummy text ever since the 1500s, when an unknown printer took a
                            galley of type and scrambled it to make a type specimen book. It has survived not only five
                            centuries, but also the leap into electronic typesetting, remaining essentially unchanged.
                        </p>
                        <div class="footer-social">
                            <a href="#">
                                <i class="fab fa-facebook-square fa-2x"></i>
                            </a>
                            <a href="#">
                                <i class="fab fa-twitter-square fa-2x"></i>
                            </a>
                            <a href="#">
                                <i class="fab fa-youtube-square fa-2x"></i>
                            </a>
                        </div>

                    </div>

                    <div class="col-12 col-md-3 footer-links">
                        <div class="footer-col-title">Learn</div>
                        <ul>
                            <li><a href="javascript:void(0)">Courses</a></li>
                            <li><a href="javascript:void(0)">Teachers</a></li>
                            <li><a href="javascript:void(0)">Your Dicationary</a></li>
                            <li><a href="javascript:void(0)">Review Words</a></li>
                        </ul>
                    </div>
                    <div class="col-12 col-md-3 footer-links">
                        <div class="footer-col-title">Important links</div>
                        <ul>
                            <li><a href="javascript:void(0)">Forum</a></li>
                            <li><a href="javascript:void(0)">FAQ</a></li>
                            <li><a href="javascript:void(0)">Terms</a></li>
                            <li><a href="javascript:void(0)">Contact Us</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </footer>

        <!-- Control Sidebar -->
        <aside class="control-sidebar control-sidebar-dark">
            <!-- Control sidebar content goes here -->
        </aside>
        <!-- /.control-sidebar -->
    </div>
    <!-- ./wrapper -->


    <!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
    <script>
        $.widget.bridge('uibutton', $.ui.button)

    </script>
    <!-- Bootstrap 4 -->
    <script src="/public/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- Select2 -->
    <script src="{{url('/')}}/public/plugins/select2/js/select2.full.min.js"></script>
    <!-- ChartJS -->
    <script src="/public/plugins/chart.js/Chart.min.js"></script>
    <!-- Sparkline -->
    <script src="/public/plugins/sparklines/sparkline.js"></script>
    <!-- JQVMap -->
    <script src="/public/plugins/jqvmap/jquery.vmap.min.js"></script>
    <script src="/public/plugins/jqvmap/maps/jquery.vmap.usa.js"></script>
    <!-- jQuery Knob Chart -->
    <script src="/public/plugins/jquery-knob/jquery.knob.min.js"></script>
    <!-- daterangepicker -->
    <script src="/public/plugins/moment/moment.min.js"></script>
    <script src="/public/plugins/daterangepicker/daterangepicker.js"></script>
    <!-- Tempusdominus Bootstrap 4 -->
    <script src="/public/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
    <!-- Summernote -->
    <script src="/public/plugins/summernote/summernote-bs4.min.js"></script>
    <!-- overlayScrollbars -->
    <script src="/public/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
    <!-- AdminLTE App -->
    <script src="/public/dist/js/adminlte.js"></script>
    <!-- Toastr -->
    <script src="{{url('/')}}/public/plugins/toastr/toastr.min.js"></script>
    
    <script>
        /*{{-- <All-messages-options> --}}*/
            toastr.options = {
                "closeButton": true,
                "debug": false,
                "newestOnTop": false,
                "progressBar": true,
                "positionClass": "toast-bottom-right",
                "preventDuplicates": false,
                "onclick": null,
                "showDuration": "300",
                "hideDuration": "1000",
                "timeOut": "5000",
                "extendedTimeOut": "1000",
                "showEasing": "swing",
                "hideEasing": "linear",
                "showMethod": "slideDown",
                "hideMethod": "fadeOut"
                }
        /*{{-- </All-messages-options> --}}*/

        /* {{-- <loader> --}} */
        $(window).on('load', function() {
            $(".preloader").fadeOut(1000);
            $("body").fadeIn(1000);
        });
        $('a[href!="javascript:void(0)"]:not([href^="#"])').on('click', function() {
            $(".preloader").fadeIn(0);
        })
        /* {{-- </loader> --}} */
        /* {{--<this-is-to-change-the-dropdown-select-elemnt-into-a-more-modern-one>--}} */
            $('.selectpicker').select2({
                    theme: 'bootstrap4'
            })
        /* {{--</this-is-to-change-the-dropdown-select-elemnt-into-a-more-modern-one>--}} */
        
    </script>
    @yield('js-codes')
</body>

</html>
