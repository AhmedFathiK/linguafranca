<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="{{ route('main') }}" class="brand-link elevation-4">
        <img src="/public/dist/img/logo.png" alt="{{$site_settings->name}}" class="brand-image img-circle elevation-3"
            style="opacity: .8">
        <span class="brand-text font-weight-light">{{$site_settings->name}}</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        @if ($logged_user) {{--Make sure the user is logged in--}}
            <!-- Sidebar user panel (optional) -->
            <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                <div class="image">
                    <img src="/public/dist/img/user2-160x160.jpg" class="img-circle elevation-2" alt="User Image">
                </div>
                <div class="info">
                    <a href="javascript:void(0)" class="d-block">{{$logged_user->fullname}}</a>
                </div>
            </div>
        @endif
        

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
                    <a href="javascript:void(0)" class="nav-link">
                        <i class="nav-icon fas fa-users"></i>
                        <p>
                            Chat
                        </p>
                    </a>
                </li>


                <li class="nav-header">Education</li>
                @if(isStudent($user))
                    <li class="nav-item">
                        <a href="{{route("site.student.review")}}" class="nav-link">
                            <i class="fas fa-project-diagram nav-icon"></i>
                            <p>
                                Review
                            </p>
                        </a>
                    </li>
                @endif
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