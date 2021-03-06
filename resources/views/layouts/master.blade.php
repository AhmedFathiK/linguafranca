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

<body class="hold-transition sidebar-mini layout-fixed layout-navbar-fixed sidebar-collapse @yield('body-classes')">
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
                <li class="nav-item">
                    <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
                </li>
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
        <aside class="main-sidebar sidebar-dark-primary elevation-4">
            <!-- Brand Logo -->
            <a href="{{ route('main') }}" class="brand-link elevation-4">
                <img src="/public/dist/img/logo.png" alt="Lingua franca" class="brand-image img-circle elevation-3"
                    style="opacity: .8">
                <span class="brand-text font-weight-light">Lingua Franca</span>
            </a>

            <!-- Sidebar -->
            <div class="sidebar">
                <!-- Sidebar user panel (optional) -->
                <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                    <div class="image">
                        <img src="/public/dist/img/user2-160x160.jpg" class="img-circle elevation-2" alt="User Image">
                    </div>
                    <div class="info">
                        <a href="javascript:void(0)" class="d-block">Ahmed Fathi</a>
                    </div>
                </div>

                <!-- SidebarSearch Form -->
                <div class="form-inline">
                    <div class="input-group" data-widget="sidebar-search">
                        <input class="form-control form-control-sidebar" type="search" placeholder="Search"
                            aria-label="Search">
                        <div class="input-group-append">
                            <button class="btn btn-sidebar">
                                <i class="fas fa-search fa-fw"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Sidebar Menu -->
                <nav class="mt-2">
                    <ul class="nav nav-pills nav-sidebar flex-column  @yield('sidebar-classes')" data-widget="treeview"
                        role="menu" data-accordion="false">
                        <!-- Add icons to the links using the .nav-icon class
                            with font-awesome or any other icon font library -->
                        @if (hasAbility('use_cp'))
                            <li class="nav-header">Adminstration</li>
                            <li class="nav-item">
                                <a href="admincp" class="nav-link @yield('Sidebar-Dashboard-active')">
                                    <i class="fas fa-house-user nav-icon"></i>
                                    <p>
                                        Dashboard
                                    </p>
                                </a>
                            </li>
                        @endif
                        <li class="nav-header">Social</li>
                        <li class="nav-item">
                            <a href="pages/widgets.html" class="nav-link">
                                <i class="nav-icon fas fa-users"></i>
                                <p>
                                    Chat
                                </p>
                            </a>
                        </li>


                        <li class="nav-header">Education</li>
                        <li class="nav-item">
                            <a href="javascript:void(0)" class="nav-link">
                                <i class="fas fa-layer-group nav-icon"></i>
                                <p>
                                    My Courses
                                    <span class="badge badge-info right">2</span>
                                </p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="javascript:void(0)" class="nav-link">
                                <i class="fas fa-book-open nav-icon"></i>
                                <p>
                                    My Dictionaries
                                    <span class="badge badge-info right">2</span>
                                </p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="javascript:void(0)" class="nav-link">
                                <i class="fas fa-university nav-icon"></i>
                                <p>
                                    My Statistics
                                    <span class="badge badge-info right">2</span>
                                </p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="javascript:void(0)" class="nav-link">
                                <i class="nav-icon far fa-calendar-alt"></i>
                                <p>
                                    Quizzes
                                    <span class="badge badge-info right">2</span>
                                </p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="logout" class="nav-link">
                                <i class="fas fa-sign-out-alt nav-icon"></i>
                                <p>Logout</p>
                            </a>
                        </li>

                    </ul>
                </nav>
                <!-- /.sidebar-menu -->
            </div>
            <!-- /.sidebar -->
        </aside>

        <!-- Content Wrapper. Contains page content -->
        {{-- <div class="content-wrapper"> --}}
            <!-- Main content -->
            <div class="content-wrapper">
                @yield('content')
            </div>
            <!-- /.content -->
        {{-- </div> --}}

        <!-- /.content-wrapper -->
        {{-- <footer class="main-footer">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12 col-md-6">
                        <div class="footer-logo"></div>
                        <div>
                            <p>
                                Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged.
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
        </footer> --}}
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
    <script>
        /* {{-- <loader> --}} */
        $(window).on('load', function() {
            $(".preloader").fadeOut(1000);
            $("body").fadeIn(1000);
        });
        $('a[href!="javascript:void(0)"]:not([href^="#"])').on('click', function() {
            $(".preloader").fadeIn(0);
        })
        /* {{-- </loader> --}} */

    </script>
    {{-- <script>
        function resizeNav() {
            var wrapperWidth = $('.wrapper').width();
            var windowWidth  = $(window).width()
            var asideWidth   = $('aside').width();
            var asideLeft = (windowWidth - wrapperWidth) / 2 -5;
            if (windowWidth <1400 && windowWidth > 1185){
                $('.content-wrapper').css('margin-left', (asideWidth - (windowWidth - wrapperWidth) / 2));
            }
           // $('.main-header.sidebar-collapse .main-header').css('max-width', wrapperWidth - asideWidth);
        }
        $(window).on('resize', function(){
            resizeNav();
        });
        

        $('.nav-link').on('click', function () {
            resizeNavInterval = setInterval(function() {
            resizeNav();
            }, 350); 
            
            var wrapperWidth = $('.wrapper').width();
            var windowWidth  = $(window).width()
            var asideWidth   = $('aside').width();
            console.log("wrapperWidth: " + wrapperWidth + " windowWidth: " + windowWidth + " asideWidth: " + asideWidth);
        })
    </script> --}}

    <script>
    
    </script>
    @yield('js-codes')
</body>

</html>
