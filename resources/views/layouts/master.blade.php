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
        <link rel="stylesheet" href="{{ url('/') }}/public/plugins/fontawesome-free/css/all.min.css">
        <!-- Ionicons -->
        <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
        <!-- Tempusdominus Bootstrap 4 -->
        <link rel="stylesheet"
            href="{{ url('/') }}/public/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
        <!-- iCheck -->
        <link rel="stylesheet" href="{{ url('/') }}/public/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
        <!-- JQVMap -->
        <link rel="stylesheet" href="{{ url('/') }}/public/plugins/jqvmap/jqvmap.min.css">
        <!-- Theme style -->
        <link rel="stylesheet" href="{{ url('/') }}/public/dist/css/adminlte.css">
        <!-- overlayScrollbars -->
        <link rel="stylesheet" href="{{ url('/') }}/public/plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
        <!-- Select2 -->
        <link rel="stylesheet" href="{{ url('/') }}/public/plugins/select2/css/select2.min.css">
        <link rel="stylesheet"
            href="{{ url('/') }}/public/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css">
        <!-- Daterange picker -->
        <link rel="stylesheet" href="{{ url('/') }}/public/plugins/daterangepicker/daterangepicker.css">
        <!-- summernote -->
        <link rel="stylesheet" href="{{ url('/') }}/public/plugins/summernote/summernote-bs4.min.css">
        <!-- Toastr -->
        <link rel="stylesheet" href="{{ url('/') }}/public/plugins/toastr/toastr.min.css">
        <!-- Global style -->
        <link rel="stylesheet" href="{{ url('/') }}/public/dist/css/globalStyle.css">
        <!-- jQuery -->
        <script src="{{ url('/') }}/public/plugins/jquery/jquery.min.js"></script>
        <!-- jQuery UI 1.11.4 -->
        <script src="{{ url('/') }}/public/plugins/jquery-ui/jquery-ui.min.js"></script>
        {{-- <script src="{{url('/')}}/public/dist/js/jquery.ui.touch-punch.min.js"></script> --}}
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
    @if (session()->has('user'))
        <body class="hold-transition sidebar-mini layout-fixed layout-navbar-fixed sidebar-collapse @yield('body-classes')">
    @else
        <body class="hold-transition layout-top-nav layout-navbar-fixed @yield('body-classes')">
    @endif
    {{-- preloader --}}
    <div class="preloader">
        <div class="lds-ellipsis">
            <span></span>
            <span></span>
            <span></span>
        </div>
    </div>
    {{-- ./preloader --}}

    <!-- Site wrapper -->
    <div class="wrapper">
        <!-- Navbar -->
        <x-site.main.navbar />
        <!-- /.navbar -->

        <!-- Main Sidebar Container -->
        @if (session()->has('user'))
            <x-site.main.sidebar />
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

    <!-- jQuery UI 1.11.4 -->
    <script src="{{ url('/') }}/public/plugins/jquery-ui/jquery-ui.min.js"></script>
    <!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
    <script>
        $.widget.bridge('uibutton', $.ui.button)
    </script>
    <!-- Bootstrap 4 -->
    <script src="{{ url('/') }}/public/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- Select2 -->
    <script src="{{ url('/') }}/public/plugins/select2/js/select2.full.min.js"></script>
    <!-- ChartJS -->
    <script src="{{ url('/') }}/public/plugins/chart.js/Chart.min.js"></script>
    <!-- Sparkline -->
    <script src="{{ url('/') }}/public/plugins/sparklines/sparkline.js"></script>
    <!-- JQVMap -->
    <script src="{{ url('/') }}/public/plugins/jqvmap/jquery.vmap.min.js"></script>
    <script src="{{ url('/') }}/public/plugins/jqvmap/maps/jquery.vmap.usa.js"></script>
    <!-- jQuery Knob Chart -->
    <script src="{{ url('/') }}/public/plugins/jquery-knob/jquery.knob.min.js"></script>
    <!-- daterangepicker -->
    <script src="{{ url('/') }}/public/plugins/moment/moment.min.js"></script>
    <script src="{{ url('/') }}/public/plugins/daterangepicker/daterangepicker.js"></script>
    <!-- Tempusdominus Bootstrap 4 -->
    <script src="{{ url('/') }}/public/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
    <!-- Summernote -->
    <script src="{{ url('/') }}/public/plugins/summernote/summernote-bs4.min.js"></script>
    <!-- overlayScrollbars -->
    <script src="{{ url('/') }}/public/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
    <!-- AdminLTE App -->
    <script src="{{ url('/') }}/public/dist/js/adminlte.js"></script>
    <!-- Toastr -->
    <script src="{{ url('/') }}/public/plugins/toastr/toastr.min.js"></script>
    <!-- DataTables  & Plugins -->
    <script src="{{url('/')}}/public/plugins/datatables/1.11.1/jquery.dataTables.min.js"></script>
    <script src="{{url('/')}}/public/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
    <script src="{{url('/')}}/public/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
    <script src="{{url('/')}}/public/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
    <script src="{{url('/')}}/public/plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
    <script src="{{url('/')}}/public/plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
    <script>
        /*{{-- <All-messages-options> --}}*/
        toastr.options = {
            "closeButton": true,
            "debug": false,
            "newestOnTop": false,
            "progressBar": true,
            "positionClass": "toast-top-right",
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
        $('a[href!="javascript:void(0)"]:not([href^="javascript:void(0);"]):not([href^="#"])').on('click', function() {
            $(".preloader").fadeIn(0);
        })
        /* {{-- </loader> --}} */

        /* {{-- <this-is-to-change-the-dropdown-select-elemnt-into-a-more-modern-one> --}} */
        $('.selectpicker').select2({
            theme: 'bootstrap4'
        })
        /* {{-- </this-is-to-change-the-dropdown-select-elemnt-into-a-more-modern-one> --}} */

        $(document).ready(function name(params) {
            /* {{-- <button-3d-class-events> --}} */
            $('.btn-3d').each(function() {
                var button_3d_html = $(this).html();
                $(this).html("<span class='label'>" + button_3d_html + "</span>")
            });

            /* {{-- </button-3d-class-events> --}} */

            /////////////////// {{-- Custom Player --}} ///////////////
            $(document).on("click", ".custom-player-container", function(e) {
                var player_container = $(this);
                var player = player_container.find(".custom-player");
                if (player.prop("paused") == false) {
                    player.trigger("pause");
                    player_container.removeClass("rotated");
                    player_container.addClass("rotated-reverse");

                    setTimeout(function() {
                        player_container.find('.fas.fa-pause').addClass("d-none");
                        player_container.find('.fas.fa-play').removeClass("d-none");
                    }, 200);
                } else {
                    player.trigger("play");
                    player_container.removeClass("rotated-reverse");
                    player_container.addClass("rotated");
                    setTimeout(function() {
                        player_container.find('.fas.fa-pause').removeClass("d-none");
                        player_container.find('.fas.fa-play').addClass("d-none");
                    }, 200);

                }
            })
            $('.custom-player').each(function(i, obj) {
                $(this).wrap('<div class="custom-player-container"> </div>');
                var container = $(this).closest(".custom-player-container");
                container.prepend('<span class="fa-stack">' +
                    '<i class="fas fa-circle"></i>' +
                    '<i class="fas fa-play"></i>' +
                    '<i class="fas fa-pause d-none"></i>' +
                    '</span>'
                );
            });
            document.querySelectorAll('.custom-player').forEach(function(el) {
                el.addEventListener("ended", function() {
                    var player_container = $(this).closest(".custom-player-container");
                    console.log($(this));
                    var player = $(this);
                    player_container.removeClass("rotated");
                    player_container.addClass("rotated-reverse");

                    setTimeout(function() {
                        player_container.find('.fas.fa-pause').addClass("d-none");
                        player_container.find('.fas.fa-play').removeClass("d-none");
                    }, 150);

                }, true);
            })
            ///////////////// {{-- End Custom Player --}} /////////////

            //initiate tooltip
            $('body').tooltip({
                selector: '.progress, abbr[title], .has-title'
            });
        })
    </script>

@yield('js-codes')
</body>

</html>
