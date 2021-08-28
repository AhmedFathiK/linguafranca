<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="{{url('/')}}" target="_blank" class="brand-link">
        <img src="/public/dist/img/logo.png" alt="{{$site_settings->name}}" class="brand-image img-circle elevation-3"
            style="opacity: .8">
        <span class="brand-text font-weight-light">{{$site_settings->name}}</span>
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
                @if (hasAbility('update_site_settings'))
                <li class="nav-header">Settings</li>
                <li class="nav-item">
                    <a href="{{route('view.settings')}}" class="nav-link">
                        <i class="fas fa-sliders-h  nav-icon"></i>
                        <p>Site Settings</p>
                    </a>
                </li>
                @endif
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