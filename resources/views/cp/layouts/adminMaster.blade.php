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
    <!-- Ionicons -->
    <link rel="stylesheet" href="{{url('/')}}/public/dist/css/ionicons.min.css">
    <!-- Tempusdominus Bootstrap 4 -->
    <link rel="stylesheet" href="{{url('/')}}/public/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
    <!-- iCheck -->
    <link rel="stylesheet" href="{{url('/')}}/public/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
    <!-- JQVMap -->
    <link rel="stylesheet" href="{{url('/')}}/public/plugins/jqvmap/jqvmap.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="{{url('/')}}/public/dist/css/adminlte.css">
    <!-- jQuery UI 1.12.1 -->
    <link rel="stylesheet" href="{{url('/')}}/public/plugins/jquery-ui/1.12.1/jquery-ui.min.css">
    <!-- bootstrap-tokenfield 0.12.0 -->
    <link rel="stylesheet" href="{{url('/')}}/public/plugins/bootstrap-tokenfield/bootstrap-tokenfield.min.css">
    <!-- overlayScrollbars -->
    <link rel="stylesheet" href="{{url('/')}}/public/plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
    <!-- summernote -->
    <link rel="stylesheet" href="{{url('/')}}/public/plugins/summernote/summernote-bs4.min.css">
    <!-- DataTables -->
    <link rel="stylesheet" href="{{url('/')}}/public/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="{{url('/')}}/public/plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
    <link rel="stylesheet" href="{{url('/')}}/public/plugins/datatables-buttons/css/buttons.bootstrap4.min.css">
    <!-- jsGrid -->
    <link rel="stylesheet" href="{{url('/')}}/public/plugins/jsgrid/jsgrid.min.css">
    <link rel="stylesheet" href="{{url('/')}}/public/plugins/jsgrid/jsgrid-theme.min.css">
    <!-- Select2 -->
    <link rel="stylesheet" href="{{url('/')}}/public/plugins/select2/css/select2.min.css">
    <link rel="stylesheet" href="{{url('/')}}/public/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css">
    <!-- Toastr -->
    <link rel="stylesheet" href="{{url('/')}}/public/plugins/toastr/toastr.min.css">
    <!-- Global style -->
    <link rel="stylesheet" href="{{url('/')}}/public/dist/css/globalStyle.css">
    <!-- jQuery -->
    <script src="{{url('/')}}/public/plugins/jquery/jquery.min.js"></script>
    <!-- jQuery UI 1.12.1 -->
    <script src="{{url('/')}}/public/plugins/jquery-ui/1.12.1/jquery-ui.min.js"></script>
    <!-- bootstrap-tokenfield 0.12.0 -->
    <script src="{{url('/')}}/public/plugins/bootstrap-tokenfield/bootstrap-tokenfield.min.js"></script>
    <!-- tinymce -->
    <script src="{{url('/')}}/public/dist/js/tinymce/tinymce.min.js"></script>
    <script src="{{url('/')}}/public/dist/js/tinymce/jquery.tinymce.min.js"></script>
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
                <img src="/public/dist/img/logo.png" alt="Lingua Franca" class="brand-image img-circle elevation-3"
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
                        @if (hasAbility('view_users') or hasAbility('suspend_users'))
                        <li class="nav-header">Members</li>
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
                                        <p>Users Listing</p>
                                    </a>
                                </li>
                                @endif
                                @if (hasAbility('suspend_users') and hasAbility('view_users'))
                                <li class="nav-item">
                                    <a href="{{route('view.users',['type'=>'suspended'])}}" class="nav-link">
                                        <i class="fas fa-users-slash nav-icon"></i>
                                        <p>Suspended Users Listing</p>
                                    </a>
                                </li>
                                @endif
                            </ul>
                        </li>
                        
                        <li class="nav-item">
                            <a href="javascript:void(0)" class="nav-link">
                                <i class="nav-icon fas fa-users"></i>
                                <p>
                                    Instructors
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="{{route('view.users',['type'=>'instructors'])}}" class="nav-link">
                                        <i class="far fa-list-alt nav-icon"></i>
                                        <p>Instructors Listing</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{route('view.instructors.sessions')}}" class="nav-link">
                                        <i class="fas fa-chalkboard nav-icon"></i>
                                        <p>Instructors Sessions</p>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a href="javascript:void(0)" class="nav-link">
                                <i class="nav-icon fas fa-users"></i>
                                <p>
                                    Students
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="{{route('view.users',['type'=>'students'])}}" class="nav-link">
                                        <i class="far fa-list-alt nav-icon"></i>
                                        <p>Students Listing</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{route('show.student')}}" class="nav-link">
                                        <i class="fas fa-clipboard-list nav-icon"></i>
                                        <p>Student Options</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{route('show.student.report')}}" class="nav-link">
                                        <i class="fas fa-file-alt nav-icon"></i>
                                        <p>Students Report</p>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        @endif
                        
                        @if (hasAbility('view_roles'))
                        <li class="nav-item">
                            <a href="javascript:void(0)" class="nav-link">
                                <i class="fas fa-user-tag nav-icon"></i>
                                <p>
                                    Roles
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="{{route('view.roles')}}" class="nav-link">
                                        <i class="far fa-list-alt nav-icon"></i>
                                        <p>Roles Listing</p>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        @endif
                        @if (hasAbility('view_all_invoices') or hasAbility('view_daily_finantial_report') or hasAbility('view_all_receipts') or hasAbility('view_receipts_user_created'))
                            <li title="Accounting" class="nav-header">ACCT</li>
                            @if (hasAbility('view_daily_finantial_report'))
                                <li class="nav-item">
                                    <a href="javascript:void(0)" class="nav-link">
                                        <i class="fas fa-layer-group nav-icon"></i>
                                        <p>
                                            Reports
                                            <i class="right fas fa-angle-left"></i>
                                        </p>
                                    </a>
                                    <ul class="nav nav-treeview">
                                        @if (hasAbility('view_daily_finantial_report'))
                                        <li class="nav-item" >
                                            <a href="{{route('daily.financial.report')}}" class="nav-link">
                                                <i class="far fa-list-alt nav-icon"></i>
                                                <p>Daily Financial Report</p>
                                            </a>
                                        </li> 
                                        @endif
                                        @if (hasAbility('view_vouchers'))
                                        <li class="nav-item" >
                                            <a href="{{route('view.vouchers')}}" class="nav-link">
                                                <i class="far fa-list-alt nav-icon"></i>
                                                <p>Vouchers</p>
                                            </a>
                                        </li> 
                                        @endif
                                    </ul>
                                </li>
                            @endif
                        @endif
                        <li class="nav-header">Education</li>
                        @if (hasAbility('view_courses') or hasAbility('add_courses'))
                            <li class="nav-item">
                                <a href="javascript:void(0)" class="nav-link">
                                    <i class="fas fa-layer-group nav-icon"></i>
                                    <p>
                                        Courses
                                        <i class="right fas fa-angle-left"></i>
                                    </p>
                                </a>
                                <ul class="nav nav-treeview">
                                    @if (hasAbility('view_courses'))
                                    <li class="nav-item" >
                                        <a href="{{route('view.courses')}}" class="nav-link">
                                            <i class="far fa-list-alt nav-icon"></i>
                                            <p>Courses Listing</p>
                                        </a>
                                    </li> 
                                    @endif
                                </ul>
                            </li>
                        @endif
                        @if (hasAbility('view_groups') or hasAbility('view_groups_attendance'))
                            <li class="nav-item">
                                <a href="javascript:void(0)" class="nav-link">
                                    <i class="fas fa-users nav-icon"></i>
                                    <p>
                                        Groups
                                        <i class="right fas fa-angle-left"></i>
                                    </p>
                                </a>
                                <ul class="nav nav-treeview">
                                    @if (hasAbility('view_groups'))
                                    <li class="nav-item" >
                                        <a href="{{route('view.groups')}}" class="nav-link">
                                            <i class="far fa-list-alt nav-icon"></i>
                                            <p>Groups Listing</p>
                                        </a>
                                    </li> 
                                    @endif 
                                    @if (hasAbility('view_groups_attendance'))
                                    <li class="nav-item" >
                                        <a href="{{route('show.groups.attendance')}}" class="nav-link">
                                            <i class="fas fa-tasks nav-icon"></i>
                                            <p>Groups Attendance</p>
                                        </a>
                                    </li> 
                                    @endif
                                </ul>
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
                                    Questions Bank
                                    <span class="badge badge-info right">2</span>
                                </p>
                            </a>
                        </li>
                        @endif
                        @if (hasAbility('view_quizzes'))
                        <li class="nav-item">
                            <a href="{{route('view.quizzes')}}" class="nav-link">
                                <i class="nav-icon far fa-file-alt"></i>
                                <p>
                                    Quizzes
                                    <span class="badge badge-info right">2</span>
                                </p>
                            </a>
                        </li>
                        @endif
                        
                        @if (hasAbility('view_books'))
                        <li class="nav-item">
                            <a href="{{route('view.books')}}" class="nav-link">
                                <i class="nav-icon fas fa-book-reader"></i>
                                <p>
                                    Books
                                    <span class="badge badge-info right">2</span>
                                </p>
                            </a>
                        </li>
                        @endif
                        <li class="nav-header">Settings</li>
                        <li class="nav-item">
                            <a href="{{route('view.settings')}}" class="nav-link">
                                <i class="fas fa-sliders-h  nav-icon"></i>
                                <p>Site Settings</p>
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
    <script src="{{url('/')}}/public/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- Select2 -->
    <script src="{{url('/')}}/public/plugins/select2/js/select2.full.min.js"></script>
    <!-- ChartJS -->
    <script src="{{url('/')}}/public/plugins/chart.js/Chart.min.js"></script>
    <!-- Sparkline -->
    <script src="{{url('/')}}/public/plugins/sparklines/sparkline.js"></script>
    <!-- JQVMap -->
    <script src="{{url('/')}}/public/plugins/jqvmap/jquery.vmap.min.js"></script>
    <script src="{{url('/')}}/public/plugins/jqvmap/maps/jquery.vmap.usa.js"></script>
    <!-- jQuery Knob Chart -->
    <script src="{{url('/')}}/public/plugins/jquery-knob/jquery.knob.min.js"></script>
    <!-- Tempusdominus Bootstrap 4 -->
    <script src="{{url('/')}}/public/plugins/moment/moment.min.js"></script>
    <script src="{{url('/')}}/public/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
    <!-- Bootstrap Switch -->
    <script src="{{url('/')}}/public/plugins/bootstrap-switch/js/bootstrap-switch.min.js"></script>
    <!-- Summernote -->
    <script src="{{url('/')}}/public/plugins/summernote/summernote-bs4.min.js"></script>
    <script src="{{url('/')}}/public/plugins/summernote/plugin/rtl/summernote-ext-rtl.js"></script>

    <!-- overlayScrollbars -->
    <script src="{{url('/')}}/public/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
    <!-- AdminLTE App -->
    <script src="{{url('/')}}/public/dist/js/adminlte.js"></script>
    <!-- DataTables  & Plugins -->
<script src="{{url('/')}}/public/plugins/datatables/jquery.dataTables.min.js"></script>
<script src="{{url('/')}}/public/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="{{url('/')}}/public/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="{{url('/')}}/public/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
<script src="{{url('/')}}/public/plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
<script src="{{url('/')}}/public/plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
<script src="{{url('/')}}/public/plugins/jszip/jszip.min.js"></script>
<script src="{{url('/')}}/public/plugins/pdfmake/pdfmake.min.js"></script>
<script src="{{url('/')}}/public/plugins/pdfmake/vfs_fonts.js"></script>
<script src="{{url('/')}}/public/plugins/datatables-buttons/js/buttons.html5.min.js"></script>
<script src="{{url('/')}}/public/plugins/datatables-buttons/js/buttons.print.min.js"></script>
<script src="{{url('/')}}/public/plugins/datatables-buttons/js/buttons.colVis.min.js"></script>
<script src="{{url('/')}}/public/plugins/datatables-sum/js/sum().js"></script>
<!-- jsGrid -->
<script src="{{url('/')}}/public/plugins/jsgrid/jsgrid.min.js"></script>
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
                $(this).html('<input type="text" class="form-control" placeholder="Search ' + title + '" />');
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
        $('.selectpicker').select2({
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
            $(document).on('input', 'input', function () {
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

<script>
    /* {{--<put_AtRisk_sign_to_required_fields>--}} */
        $(document).ready(function () {
            $("input:required, select:required").closest('.form-group').find('label').addClass('required_field');
            $('.modal').on('show.bs.modal', function(event) {
                $(".form-group label").removeClass('required_field');
                $("input:required, select:required").closest('.form-group').find('label').addClass('required_field');
            });
            $("input[data-bootstrap-switch]").each(function(){
                $(this).bootstrapSwitch('state', $(this).prop('checked'));
            });
        });
        
    /* {{--</put_AtRisk_sign_to_required_fields>--}} */
</script>
</body>

</html>
