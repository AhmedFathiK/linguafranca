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
    <link rel="stylesheet" href="{{url('/')}}/public/plugins/fontawesome-free/css/all.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="{{url('/')}}/public/dist/css/adminlte.css">
    <!-- jQuery UI 1.12.1 -->
    <link rel="stylesheet" href="{{url('/')}}/public/plugins/jquery-ui/1.12.1/jquery-ui.min.css">
    <!-- Toastr -->
    <link rel="stylesheet" href="{{url('/')}}/public/plugins/toastr/toastr.min.css">
    <!-- Global style -->
    <link rel="stylesheet" href="{{url('/')}}/public/dist/css/globalStyle.css">
    <!-- jQuery -->
    <script src="{{url('/')}}/public/plugins/jquery/jquery.min.js"></script>
    <!-- jQuery UI 1.12.1 -->
    <script src="{{url('/')}}/public/plugins/jquery-ui/1.12.1/jquery-ui.min.js"></script>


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
                    <a class="nav-link" data-widget="pushmenu" href="javascript:void(0)" role="button"><i class="fas fa-bars"></i></a>
                </li>
                <li class="nav-item d-none d-sm-inline-block">
                    <a href="index3.html" class="nav-link">Home</a>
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
                                <img src="{{url('/')}}/public/dist/img/user1-128x128.jpg" alt="User Avatar"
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
                        <a href="javascript:void(0)" class="dropdown-item">
                            <!-- Message Start -->
                            <div class="media">
                                <img src="{{url('/')}}/public/dist/img/user8-128x128.jpg" alt="User Avatar"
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
                        <a href="javascript:void(0)" class="dropdown-item">
                            <!-- Message Start -->
                            <div class="media">
                                <img src="{{url('/')}}/public/dist/img/user3-128x128.jpg" alt="User Avatar"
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
                    <a class="nav-link" data-widget="control-sidebar" data-slide="true" href="javascript:void(0)" role="button">
                        <i class="fas fa-th-large"></i>
                    </a>
                </li>
            </ul>
        </nav>
        <!-- /.navbar -->

        <!-- Main Sidebar Container -->
        <aside class="main-sidebar sidebar-dark-primary elevation-4">
            <!-- Brand Logo -->
            <a href="javascript:void(0)" class="brand-link">
                <img src="{{url('/')}}/public/dist/img/logo.png" alt="AdminLTE Logo" class="brand-image img-circle elevation-3"
                    style="opacity: .8">
                <span class="brand-text font-weight-light">Lingua Franca</span>
            </a>

            <!-- Sidebar -->
            <div class="sidebar">
                <!-- Sidebar user panel (optional) -->
                <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                    <div class="image">
                        <img src="{{url('/')}}/public/dist/img/user2-160x160.jpg" class="img-circle elevation-2" alt="User Image">
                    </div>
                    <div class="info">
                        <a href="javascript:void(0)" class="d-block">{{userDetails('logged','name&id')['name']}}</a>
                        <span style="color: whitesmoke; font-size:smaller;">{{userDetails('logged','details')['role']['name']}}</span>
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
                    <ul class="nav nav-pills nav-sidebar flex-column @yield('sidebar-classes') nav-legacy nav-flat" data-widget="treeview" role="menu"
                        data-accordion="false">
                        <!-- Add icons to the links using the .nav-icon class
                        with font-awesome or any other icon font library -->
                        <li class="nav-header">General</li>
                        <li class="nav-item">
                            <a href="{{route('dashboard')}}" class="nav-link @yield('Sidebar-Dashboard-active')">
                                <i class="fas fa-house-user nav-icon"></i>
                                <p>
                                    Dashboard
                                </p>
                            </a>
                            
                        </li>
                        @if (hasAbility('view_users') or hasAbility('suspend_users') or hasAbility('view_roles'))
                        <li class="nav-item">
                            <a href="javascript:void(0)" class="nav-link">
                                <i class="nav-icon fas fa-users"></i>
                                <p>
                                    Users
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                @if (hasAbility('view_users'))
                                <li class="nav-item">
                                    <a href="{{route('view.users')}}" class="nav-link">
                                        <i class="far fa-list-alt nav-icon"></i>
                                        <p>View</p>
                                    </a>
                                </li>
                                @endif
                                @if (hasAbility('suspend_users') and hasAbility('view_users'))
                                <li class="nav-item">
                                    <a href="{{route('suspended.users')}}" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Suspended</p>
                                    </a>
                                </li>
                                @endif
                                @if (hasAbility('view_roles'))
                                <li class="nav-item">
                                    <a href="{{route('view.roles')}}" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Roles</p>
                                    </a>
                                </li>
                                @endif
                            </ul>
                        </li>
                        @endif
                        
                        <li class="nav-header">Education</li>
                        @if (hasAbility('view_courses'))
                            <li class="nav-item">
                                <a href="{{route('view.courses')}}" class="nav-link">
                                    <i class="fas fa-layer-group nav-icon"></i>
                                    <p>
                                        Courses
                                        <span class="badge badge-info right">2</span>
                                    </p>
                                </a>
                            </li>
                        @endif
                        @if (hasAbility('view_dictionaries'))
                        <li class="nav-item">
                            <a href="{{route('view.dictionaries')}}" class="nav-link">
                                <i class="fas fa-book-open nav-icon"></i>
                                <p>
                                    Dictionaries
                                    <span class="badge badge-info right">2</span>
                                </p>
                            </a>
                        </li>
                        @endif
                        @if (hasAbility('view_questions'))
                        <li class="nav-item">
                            <a href="{{route('view.questions')}}" class="nav-link">
                                <i class="fas fa-university nav-icon"></i>
                                <p>
                                    Questions bank
                                    <span class="badge badge-info right">2</span>
                                </p>
                            </a>
                        </li>
                        @endif
                        <li class="nav-item">
                            <a href="javascript:void(0)" class="nav-link">
                                <i class="nav-icon far fa-file-alt"></i>
                                <p>
                                    Quizzes
                                    <span class="badge badge-info right">2</span>
                                </p>
                            </a>
                        </li>
                        <li class="nav-header">Settings</li>
                        <li class="nav-item">
                            <a href="javascript:void(0)" class="nav-link">
                                <i class="fas fa-sliders-h  nav-icon"></i>
                                <p>Site settings</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="/logout" class="nav-link">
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
        <div class="content-wrapper">
            @yield('content')
        </div>
        <!-- /.content-wrapper -->
        <footer class="main-footer">
            <strong>Copyright &copy; 2020-now <a href="">Lingua Franca</a>.</strong>
            All rights reserved.
            {{--  <div class="float-right d-none d-sm-inline-block">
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
    <!-- AdminLTE App -->
    <script src="{{url('/')}}/public/dist/js/adminlte.js"></script>
    <!-- Toastr -->
    <script src="{{url('/')}}/public/plugins/toastr/toastr.min.js"></script>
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
                if($(this).hasClass( "searchable" )){
                    $(this).html('<input type="text" placeholder="Search ' + title + '" />');
                }else{
                    $(this).html('');
                }
                $(this).css({"text-align":"center", "padding":"12px"});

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

        /* {{--<this-is-to-change-the-dropdown-select-elemnt-into-a-more-modern-one>--}} */
            $('.select2').select2({
                theme: 'bootstrap4'
            })
        /* {{--</this-is-to-change-the-dropdown-select-elemnt-into-a-more-modern-one>--}} */
        
        /* {{--<loader>--}} */
            $(window).on('load', function(){
                $(".preloader").fadeOut(1000);
            });
            $('a[href!="javascript:void(0)"][target!="_blank"]:not([href^="#"])').on('click', function(){
                $(".preloader").fadeIn(0);
            })
        /* {{--</loader>--}} */
        /* {{--<inputs-rtl-text-direction>--}} */
            $(document).on('input', '.check-rtl-dir', function () {
                var pattern = new RegExp("[أاإآبتثجحخدذرزسشصضطظعغفقكلمنهويلاىؤئء]");
                var text = $(this).val();
                if(pattern.test(text)){
                    $(this).attr('dir','rtl');
                }else{
                    $(this).attr('dir','ltr');
                }
                
            })
        /* {{--</inputs-rtl-text-direction>--}} */
    </script>

    @yield('js-codes')

</body>

</html>
