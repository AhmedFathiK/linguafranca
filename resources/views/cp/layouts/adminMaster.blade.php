<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lingua Franca | @yield('page_title')</title>

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ url('/') }}/public/plugins/fontawesome-free/css/all.min.css">
    <!-- Ionicons -->
    <link rel="stylesheet" href="{{ url('/') }}/public/dist/css/ionicons.min.css">
    <!-- Tempusdominus Bootstrap 4 -->
    <link rel="stylesheet"
        href="{{ url('/') }}/public/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
    <!-- iCheck -->
    <link rel="stylesheet" href="{{ url('/') }}/public/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
    <!-- JQVMap -->
    <link rel="stylesheet" href="{{ url('/') }}/public/plugins/jqvmap/jqvmap.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="{{ url('/') }}/public/dist/css/adminlte.css">
    <!-- jQuery UI 1.12.1 -->
    <link rel="stylesheet" href="{{ url('/') }}/public/plugins/jquery-ui/1.12.1/jquery-ui.min.css">
    <!-- bootstrap-tokenfield 0.12.0 -->
    <link rel="stylesheet" href="{{ url('/') }}/public/plugins/bootstrap-tokenfield/bootstrap-tokenfield.min.css">
    <!-- overlayScrollbars -->
    <link rel="stylesheet" href="{{ url('/') }}/public/plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
    <!-- summernote -->
    <link rel="stylesheet" href="{{ url('/') }}/public/plugins/summernote/summernote-bs4.min.css">
    <!-- DataTables -->
    <link rel="stylesheet" href="{{ url('/') }}/public/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet"
        href="{{ url('/') }}/public/plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
    <link rel="stylesheet" href="{{ url('/') }}/public/plugins/datatables-buttons/css/buttons.bootstrap4.min.css">
    <!-- jsGrid -->
    <link rel="stylesheet" href="{{ url('/') }}/public/plugins/jsgrid/jsgrid.min.css">
    <link rel="stylesheet" href="{{ url('/') }}/public/plugins/jsgrid/jsgrid-theme.min.css">
    <!-- Select2 -->
    <link rel="stylesheet" href="{{ url('/') }}/public/plugins/select2/css/select2.min.css">
    <link rel="stylesheet"
        href="{{ url('/') }}/public/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css">
    <!-- Toastr -->
    <link rel="stylesheet" href="{{ url('/') }}/public/plugins/toastr/toastr.min.css">
    <!-- Global style -->
    <link rel="stylesheet" href="{{ url('/') }}/public/dist/css/globalStyle.css">
    <!-- jQuery -->
    <script src="{{ url('/') }}/public/plugins/jquery/jquery.min.js"></script>
    <!-- jQuery UI 1.12.1 -->
    <script src="{{ url('/') }}/public/plugins/jquery-ui/1.12.1/jquery-ui.min.js"></script>
    <!-- bootstrap-tokenfield 0.12.0 -->
    <script src="{{ url('/') }}/public/plugins/bootstrap-tokenfield/bootstrap-tokenfield.min.js"></script>
    <!-- tinymce -->
    <script src="{{ url('/') }}/public/dist/js/tinymce/tinymce.min.js"></script>
    <script src="{{ url('/') }}/public/dist/js/tinymce/jquery.tinymce.min.js"></script>
    @yield('head')
</head>

<body class="hold-transition sidebar-mini layout-fixed sidebar-collapse @yield('body-classes')">
    <div class="preloader">
        <div class="lds-ellipsis">
            <span></span>
            <span></span>
            <span></span>
        </div>
    </div>
    <div class="wrapper">

        <!-- Navbar -->
        <nav class="main-header navbar navbar-expand navbar-white navbar-light">
            <!-- Left navbar links -->
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-widget="pushmenu" href="javascript:void(0)" role="button"><i
                            class="fas fa-bars"></i></a>
                </li>
                <li class="nav-item d-none d-sm-inline-block">
                    <a href="/" class="nav-link">Home</a>
                </li>
                <li class="nav-item d-none d-sm-inline-block">
                    <a href="javascript:void(0)" class="nav-link">Contact</a>
                </li>
            </ul>

            <!-- Right navbar links -->
            <ul class="navbar-nav ml-auto">
                <!-- Navbar Search -->
                <li class="nav-item">
                    <a class="nav-link" data-widget="navbar-search" href="javascript:void(0)" role="button">
                        <i class="fas fa-search"></i>
                    </a>
                    <div class="navbar-search-block">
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
                    <a class="nav-link" data-toggle="dropdown" href="javascript:void(0)">
                        <i class="far fa-comments"></i>
                        <span class="badge badge-danger navbar-badge">3</span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                        <a href="javascript:void(0)" class="dropdown-item">
                            <!-- Message Start -->
                            <div class="media">
                                <img src="{{ url('/') }}/public/dist/img/user1-128x128.jpg" alt="User Avatar"
                                    class="img-size-50 mr-3 img-circle">
                                <div class="media-body">
                                    <h3 class="dropdown-item-title">
                                        Brad Diesel
                                        <span class="float-right text-sm text-danger"><i
                                                class="fas fa-star"></i></span>
                                    </h3>
                                    <p class="text-sm">Call me whenever you can...</p>
                                    <p class="text-sm text-muted"><i class="far fa-clock mr-1"></i> 4 Hours Ago</p>
                                </div>
                            </div>
                            <!-- Message End -->
                        </a>
                        <div class="dropdown-divider"></div>
                        <a href="javascript:void(0)" class="dropdown-item">
                            <!-- Message Start -->
                            <div class="media">
                                <img src="{{ url('/') }}/public/dist/img/user8-128x128.jpg" alt="User Avatar"
                                    class="img-size-50 img-circle mr-3">
                                <div class="media-body">
                                    <h3 class="dropdown-item-title">
                                        John Pierce
                                        <span class="float-right text-sm text-muted"><i
                                                class="fas fa-star"></i></span>
                                    </h3>
                                    <p class="text-sm">I got your message bro</p>
                                    <p class="text-sm text-muted"><i class="far fa-clock mr-1"></i> 4 Hours Ago</p>
                                </div>
                            </div>
                            <!-- Message End -->
                        </a>
                        <div class="dropdown-divider"></div>
                        <a href="javascript:void(0)" class="dropdown-item">
                            <!-- Message Start -->
                            <div class="media">
                                <img src="{{ url('/') }}/public/dist/img/user3-128x128.jpg" alt="User Avatar"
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
                        <a href="javascript:void(0)" class="dropdown-item dropdown-footer">See All Messages</a>
                    </div>
                </li>
                <!-- Notifications Dropdown Menu -->
                <li class="nav-item dropdown">
                    <a class="nav-link" data-toggle="dropdown" href="javascript:void(0)">
                        <i class="far fa-bell"></i>
                        <span class="badge badge-warning navbar-badge">15</span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                        <span class="dropdown-item dropdown-header">15 Notifications</span>
                        <div class="dropdown-divider"></div>
                        <a href="javascript:void(0)" class="dropdown-item">
                            <i class="fas fa-envelope mr-2"></i> 4 new messages
                            <span class="float-right text-muted text-sm">3 mins</span>
                        </a>
                        <div class="dropdown-divider"></div>
                        <a href="javascript:void(0)" class="dropdown-item">
                            <i class="fas fa-users mr-2"></i> 8 friend requests
                            <span class="float-right text-muted text-sm">12 hours</span>
                        </a>
                        <div class="dropdown-divider"></div>
                        <a href="javascript:void(0)" class="dropdown-item">
                            <i class="fas fa-file mr-2"></i> 3 new reports
                            <span class="float-right text-muted text-sm">2 days</span>
                        </a>
                        <div class="dropdown-divider"></div>
                        <a href="javascript:void(0)" class="dropdown-item dropdown-footer">See All Notifications</a>
                    </div>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-widget="fullscreen" href="javascript:void(0)" role="button">
                        <i class="fas fa-expand-arrows-alt"></i>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-widget="control-sidebar" data-slide="true" href="javascript:void(0)"
                        role="button">
                        <i class="fas fa-th-large"></i>
                    </a>
                </li>
            </ul>
        </nav>
        <!-- /.navbar -->

        <!-- Main Sidebar Container -->
        <x-CP.Main.Sidebar />
        <!-- /.main-sidebar-container -->

        <!-- Content Wrapper. Contains page content -->
        <div class="content-wrapper">
            @yield('content')
        </div>
        <!-- /.content-wrapper -->
        <footer class="main-footer">
            <strong>Copyright &copy; 2020-now <a href="">Lingua Franca</a>.</strong>
            All rights reserved.
            {{-- <div class="float-right d-none d-sm-inline-block">
                <b>Version</b> 3.1.0-rc
            </div> --}}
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
    <!-- Tempusdominus Bootstrap 4 -->
    <script src="{{ url('/') }}/public/plugins/moment/moment.min.js"></script>
    <script src="{{ url('/') }}/public/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js">
    </script>
    <!-- Bootstrap Switch -->
    <script src="{{ url('/') }}/public/plugins/bootstrap-switch/js/bootstrap-switch.min.js"></script>
    <!-- Summernote -->
    <script src="{{ url('/') }}/public/plugins/summernote/summernote-bs4.min.js"></script>
    <script src="{{ url('/') }}/public/plugins/summernote/plugin/rtl/summernote-ext-rtl.js"></script>

    <!-- overlayScrollbars -->
    <script src="{{ url('/') }}/public/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
    <!-- AdminLTE App -->
    <script src="{{ url('/') }}/public/dist/js/adminlte.js"></script>
    <!-- DataTables  & Plugins -->
    <script src="{{ url('/') }}/public/plugins/datatables/1.11.1/jquery.dataTables.min.js"></script>
    <script src="{{ url('/') }}/public/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
    <script src="{{ url('/') }}/public/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
    <script src="{{ url('/') }}/public/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
    <script src="{{ url('/') }}/public/plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
    <script src="{{ url('/') }}/public/plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
    <script src="{{ url('/') }}/public/plugins/jszip/jszip.min.js"></script>
    <script src="{{ url('/') }}/public/plugins/pdfmake/pdfmake.min.js"></script>
    <script src="{{ url('/') }}/public/plugins/pdfmake/vfs_fonts.js"></script>
    <script src="{{ url('/') }}/public/plugins/datatables-buttons/js/buttons.html5.min.js"></script>
    <script src="{{ url('/') }}/public/plugins/datatables-buttons/js/buttons.print.min.js"></script>
    <script src="{{ url('/') }}/public/plugins/datatables-buttons/js/buttons.colVis.min.js"></script>
    <script src="{{ url('/') }}/public/plugins/datatables-sum/js/sum().js"></script>
    <!-- jsGrid -->
    <script src="{{ url('/') }}/public/plugins/jsgrid/jsgrid.min.js"></script>
    <!-- Toastr -->
    <script src="{{ url('/') }}/public/plugins/toastr/toastr.min.js"></script>
    <script>
        /*{{-- <All-messages-options> --}}*/
        toastr.options = {
            "closeButton": false,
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
            "showMethod": "fadeIn",
            "hideMethod": "fadeOut"
        }
        /*{{-- </All-messages-options> --}}*/

        /*{{-- <All-data-tables-options> --}}*/
        $('.dataTable thead tr').clone(true).appendTo('.dataTable thead');
        $('.dataTable thead tr:eq(1) th').each(function(i) {

            var title = $(this).text();
            if ($(this).hasClass("searchable")) {
                $(this).html('<input type="text" class="form-control" placeholder="Search ' + title + '" />');
            } else {
                $(this).html('');
            }
            $(this).css({
                "text-align": "center",
                "padding": "12px"
            });

            $('input', this).on('keyup change', function() {
                if (table.column(i).search() !== this.value) {
                    table
                        .column(i)
                        .search(this.value)
                        .draw();
                }
            });
        });

        var table = $('.dataTable').DataTable({
            orderCellsTop: true,
            fixedHeader: true,
            "columnDefs": [{
                "targets": [0],
                "visible": false,
                "searchable": false
            }],
            autoWidth: false,
            buttons: ["copy", "csv", "excel", "pdf", "print", "colvis"]
        });
        table.buttons().container().appendTo('.dataTables_wrapper .col-md-6:eq(0)');
        /*{{-- </All-data-tables-options> --}}*/

        /* {{-- <this-is-to-change-the-dropdown-select-elemnt-into-a-more-modern-one> --}} */
        $('.selectpicker').select2({
            theme: 'bootstrap4'
        })
        /* {{-- </this-is-to-change-the-dropdown-select-elemnt-into-a-more-modern-one> --}} */

        /* {{-- <loader> --}} */
        $(window).on('load', function() {
            $(".preloader").fadeOut(1000);
        });
        $('a[href!="javascript:void(0)"][target!="_blank"]:not([href^="#"])').on('click', function() {
            $(".preloader").fadeIn(0);
        })
        /* {{-- </loader> --}} */

        /* {{-- <inputs-rtl-text-direction> --}} */
        $(document).on('input', 'input', function() {
            var pattern = new RegExp("[أاإآبتثجحخدذرزسشصضطظعغفقكلمنهويلاىؤئء]");
            var text = $(this).val();
            if (pattern.test(text)) {
                $(this).attr('dir', 'rtl');
            } else {
                $(this).attr('dir', 'ltr');
            }

        })
        /* {{-- </inputs-rtl-text-direction> --}} */

        //initiate tooltip
        $('body').tooltip({
            selector: '[title]'
        });
    </script>

    @yield('js-codes')

    <script>
        
        $(document).ready(function() {
            /* {{-- <put_AtRisk_sign_to_required_fields> --}} */
            $("input:required, select:required, textarea:required").closest('.form-group').find('label:first-child')
                .addClass('required_field');
            $('.modal').on('show.bs.modal', function(event) {
                $(".form-group label").removeClass('required_field');
                $("input:required, select:required").closest('.form-group').find('label:first-child')
                    .addClass('required_field');
            });
            $("input[data-bootstrap-switch]").each(function() {
                $(this).bootstrapSwitch('state', $(this).prop('checked'));
            });
            /* {{-- </put_AtRisk_sign_to_required_fields> --}} */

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
        });

    </script>
</body>

</html>
