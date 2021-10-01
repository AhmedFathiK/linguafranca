@extends('cp.layouts.adminMaster')
@section('head')
    <!-- Owl Carousel -->
    <link rel="stylesheet" href="{{ url('/') }}/public/plugins/owlcarousel/assets/owl.carousel.min.css">
    <link rel="stylesheet" href="{{ url('/') }}/public/plugins/owlcarousel/assets/owl.theme.default.min.css">
    <style>
        .content-container {
            max-width: 1600px;
            margin: auto;
            padding: 20px;
        }

        .widget {
            border-radius: 10px;
        }

        .widget .card-header .header-items {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .widget-carousel .item {
            border-radius: 10px;
            background: #2e4469;
            padding: 1rem;
            min-height: 150px;
            color: #fff;
            height: 100%;
        }

        .widget-carousel .item .item-img img {
            width: 100%;
            max-width: 700px;
            margin: auto;
            border-radius: 10px;
            box-shadow: 5px 5px 20px rgb(0 0 0 / 15%);
            display: block;
        }
        .groups-widget .tab-pane.active{
            display: flex;
        }
        .course-card {
            cursor: pointer;
            border-radius: 10px;
            transition: 0.3s;
        }

        .course-card:hover {
            box-shadow: 3px 3px 9px rgb(0 0 0 / 25%);
        }

        .course-card .course-card-header {
            height: 200px;
            background-size: 100% 100%;
            border-radius: 10px 10px 0 0;
            position: relative;
        }

        .course-card .course-card-header .course-settings {
            background-color: #363636;
            color: white;
            padding: 2.5px 5px;
            border-radius: 5px;
            position: absolute;
            right: 10px;
            top: 10px;
            opacity: 0;
            transition: 0.3s;
        }

        .course-card:hover .course-card-header .course-settings {
            opacity: 1;
        }

        .course-card .course-card-body {
            height: 60px;
            background-color: #2e4469;
            color: #fff;
            font-weight: bolder;
            display: grid;
            justify-content: center;
            align-items: center;
            overflow-y: auto;
            padding: 5px 10px;
        }

        .course-card .course-card-footer {
            background-color: #2e4469;
            color: #fff;
            font-weight: bolder;
            display: flex;
            justify-content: space-between;
            border-radius: 0 0 10px 10px;
        }

        .course-card .course-card-footer>div {
            padding: 5px 10px;
        }

        .course-card .course-card-footer>div a {
            color: #fff;
            transition: 0.3s;
            font-size: 23px;
        }

        .course-card .course-card-footer>div a:hover {
            opacity: 0.8;
        }

    </style>
@endsection

@section('content')
    <main class="content-container container-fuid">
        <div class="row">
            <div class="col-12 col-lg-8 col-xl-9">
                <div class="widgets container-fluid">
                    <div class="row">
                        <div class="col-12">
                            <div class="card widget">
                                <div class="card-header">
                                    <div class="header-items">
                                        <div class="h4 margin-bottom-0">Welcome</div>
                                        <a href="#"><i class="fas fa-ellipsis-v"></i></a>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="owl-carousel owl-theme widget-carousel">
                                        <div class="item">
                                            <div class="row">
                                                <div class="col-12 col-md-6 item-content">
                                                    slide 1
                                                </div>
                                                <div class="col-12 col-md-6 item-img">
                                                    <img src="https://dummyimage.com/400x300/a8a5a8/fff">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="item">
                                            <div class="row">
                                                <div class="col-12 item-content">
                                                    slide 2
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="card widget groups-widget">
                                <div class="card-header">
                                    <div class="header-items">
                                        <ul class="nav nav-tabs card-header-tabs">
                                            @if ($role == 'instructor' or $hasAbility->view_groups)
                                                <li class="nav-item">
                                                    <a class="nav-link active" href="#today_groups" data-toggle="tab">
                                                        Today's Groups <span
                                                            class="badge badge-info">{{ $todays_groups->count() }}</span>
                                                    </a>
                                                </li>
                                            @endif

                                            <li class="nav-item">
                                                <a class="nav-link" href="#active_groups" data-toggle="tab">
                                                    All Active Groups <span
                                                        class="badge badge-info">{{ $all_active_groups->count() }}</span>
                                                </a>
                                            </li>
                                        </ul>
                                        <a href="#"><i class="fas fa-ellipsis-v"></i></a>
                                    </div>

                                </div>
                                <div class="card-body">
                                    <div class="tab-content">
                                        @if ($role == 'instructor' or $hasAbility->view_groups)
                                            <div class="row tab-pane active" id="today_groups">
                                                    @if ($todays_groups->count() > 0)
                                                        @foreach ($todays_groups as $group)
                                                        <div class="col-12 col-sm-6 col-xl-4">
                                                            <div class="course-card">
                                                                <div class="course-card-header"
                                                                    style="background-image: url('{{ $group->course->image }}');">
                                                                    <span class="course-settings">
                                                                        <i class="fas fa-cog"></i>
                                                                    </span>
                                                                </div>
                                                                <div class="course-card-body custom-scroll">
                                                                    {{ $group->name }}
                                                                </div>
                                                                <div class="course-card-footer">
                                                                    <div>
                                                                        <a href="{{ route('site.group.members', ['group' => $group->id]) }}"
                                                                            title="Students">
                                                                            <i class="fas fa-users"></i>
                                                                        </a>
                                                                    </div>
                                                                    <div>
                                                                        <a href="{{ route('site.group.stats', ['group' => $group->id]) }}"
                                                                            title="Statistics">
                                                                            <i class="fas fa-chart-line"></i>
                                                                        </a>
                                                                    </div>
                                                                    <div>
                                                                        <a href="{{ route('site.group.quizzes', ['group' => $group->id]) }}"
                                                                            title="Assesments">
                                                                            <i class="fas fa-file-alt"></i>
                                                                        </a>
                                                                    </div>
                                                                    <div>
                                                                        <a href="#" title="Course">
                                                                            <i class="fab fa-buffer"></i>
                                                                        </a>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        @endforeach
                                                    @else
                                                        There are no groups' sessions today.
                                                    @endif
                                            </div>
                                        @endif
                                        <div class="row tab-pane {{!$role == 'instructor' and !$hasAbility->view_groups ? 'active' : ''}}" id="active_groups">
                                            @if ($all_active_groups->count() > 0)
                                                @foreach ($all_active_groups as $group)
                                                    <div class="col-12 col-sm-6 col-xl-4">
                                                        <div class="course-card">
                                                            <div class="course-card-header"
                                                                style="background-image: url('{{ $group->course->image }}');">
                                                                <span class="course-settings">
                                                                    <i class="fas fa-cog"></i>
                                                                </span>
                                                            </div>
                                                            <div class="course-card-body custom-scroll">
                                                                {{ $group->name }}
                                                            </div>
                                                            <div class="course-card-footer">
                                                                <div>
                                                                    <a href="{{ route('site.group.members', ['group' => $group->id]) }}"
                                                                        title="Students">
                                                                        <i class="fas fa-users"></i>
                                                                    </a>
                                                                </div>
                                                                <div>
                                                                    <a href="{{ route('site.group.stats', ['group' => $group->id]) }}"
                                                                        title="Statistics">
                                                                        <i class="fas fa-chart-line"></i>
                                                                    </a>
                                                                </div>
                                                                <div>
                                                                    <a href="{{ route('site.group.quizzes', ['group' => $group->id]) }}"
                                                                        title="Assesments">
                                                                        <i class="fas fa-file-alt"></i>
                                                                    </a>
                                                                </div>
                                                                <div>
                                                                    <a href="#" title="Course">
                                                                        <i class="fab fa-buffer"></i>
                                                                    </a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            @else
                                                There are no groups.
                                            @endif
                                        </div>
                                        
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                </div>
            </div>
            <div class="col-12 col-lg-4 col-xl-3">
                <aside class="widgets-side-bar">
                    {{-- ################### calendar ################## --}}
                    <!-- Calendar -->
                    <div class="card bg-gradient-light">
                        <div class="card-header border-0">

                            <h3 class="card-title">
                                <i class="far fa-calendar-alt"></i>
                                Calendar
                            </h3>
                            <!-- tools card -->
                            <div class="card-tools">
                                <!-- button with a dropdown -->
                                <div class="btn-group">
                                    <button type="button" class="btn btn-light btn-sm dropdown-toggle"
                                        data-toggle="dropdown" data-offset="-52">
                                        <i class="fas fa-bars"></i>
                                    </button>
                                    <div class="dropdown-menu" role="menu">
                                        <a href="#" class="dropdown-item">Add new event</a>
                                        <a href="#" class="dropdown-item">Clear events</a>
                                        <div class="dropdown-divider"></div>
                                        <a href="#" class="dropdown-item">View calendar</a>
                                    </div>
                                </div>
                                <button type="button" class="btn btn-light btn-sm" data-card-widget="collapse">
                                    <i class="fas fa-minus"></i>
                                </button>
                                <button type="button" class="btn btn-light btn-sm" data-card-widget="remove">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                            <!-- /. tools -->
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body pt-0">
                            <!--The calendar -->
                            <div id="calendar" style="width: 100%"></div>
                        </div>
                        <!-- /.card-body -->
                    </div>
                    <!-- /.card -->
                    {{-- ################ End calendar ################# --}}

                    {{-- ################  ToDoList ################# --}}
                    <!-- TO DO List -->
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="ion ion-clipboard mr-1"></i>
                                To Do List
                            </h3>

                            <div class="card-tools">
                                <ul class="pagination pagination-sm">
                                    <li class="page-item"><a href="#" class="page-link">&laquo;</a></li>
                                    <li class="page-item"><a href="#" class="page-link">1</a></li>
                                    <li class="page-item"><a href="#" class="page-link">2</a></li>
                                    <li class="page-item"><a href="#" class="page-link">3</a></li>
                                    <li class="page-item"><a href="#" class="page-link">&raquo;</a></li>
                                </ul>
                            </div>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <ul class="todo-list" data-widget="todo-list">
                                <li>
                                    <!-- drag handle -->
                                    <span class="handle">
                                        <i class="fas fa-ellipsis-v"></i>
                                        <i class="fas fa-ellipsis-v"></i>
                                    </span>
                                    <!-- checkbox -->
                                    <div class="icheck-primary d-inline ml-2">
                                        <input type="checkbox" value="" name="todo1" id="todoCheck1">
                                        <label for="todoCheck1"></label>
                                    </div>
                                    <!-- todo text -->
                                    <span class="text">Design a nice theme</span>
                                    <!-- Emphasis label -->
                                    <small class="badge badge-danger"><i class="far fa-clock"></i> 2 mins</small>
                                    <!-- General tools such as edit or delete-->
                                    <div class="tools">
                                        <i class="fas fa-edit"></i>
                                        <i class="fas fa-trash-o"></i>
                                    </div>
                                </li>
                                <li>
                                    <span class="handle">
                                        <i class="fas fa-ellipsis-v"></i>
                                        <i class="fas fa-ellipsis-v"></i>
                                    </span>
                                    <div class="icheck-primary d-inline ml-2">
                                        <input type="checkbox" value="" name="todo2" id="todoCheck2" checked>
                                        <label for="todoCheck2"></label>
                                    </div>
                                    <span class="text">Make the theme responsive</span>
                                    <small class="badge badge-info"><i class="far fa-clock"></i> 4 hours</small>
                                    <div class="tools">
                                        <i class="fas fa-edit"></i>
                                        <i class="fas fa-trash-o"></i>
                                    </div>
                                </li>
                                <li>
                                    <span class="handle">
                                        <i class="fas fa-ellipsis-v"></i>
                                        <i class="fas fa-ellipsis-v"></i>
                                    </span>
                                    <div class="icheck-primary d-inline ml-2">
                                        <input type="checkbox" value="" name="todo3" id="todoCheck3">
                                        <label for="todoCheck3"></label>
                                    </div>
                                    <span class="text">Let theme shine like a star</span>
                                    <small class="badge badge-warning"><i class="far fa-clock"></i> 1 day</small>
                                    <div class="tools">
                                        <i class="fas fa-edit"></i>
                                        <i class="fas fa-trash-o"></i>
                                    </div>
                                </li>
                                <li>
                                    <span class="handle">
                                        <i class="fas fa-ellipsis-v"></i>
                                        <i class="fas fa-ellipsis-v"></i>
                                    </span>
                                    <div class="icheck-primary d-inline ml-2">
                                        <input type="checkbox" value="" name="todo4" id="todoCheck4">
                                        <label for="todoCheck4"></label>
                                    </div>
                                    <span class="text">Let theme shine like a star</span>
                                    <small class="badge badge-success"><i class="far fa-clock"></i> 3 days</small>
                                    <div class="tools">
                                        <i class="fas fa-edit"></i>
                                        <i class="fas fa-trash-o"></i>
                                    </div>
                                </li>
                                <li>
                                    <span class="handle">
                                        <i class="fas fa-ellipsis-v"></i>
                                        <i class="fas fa-ellipsis-v"></i>
                                    </span>
                                    <div class="icheck-primary d-inline ml-2">
                                        <input type="checkbox" value="" name="todo5" id="todoCheck5">
                                        <label for="todoCheck5"></label>
                                    </div>
                                    <span class="text">Check your messages and notifications</span>
                                    <small class="badge badge-primary"><i class="far fa-clock"></i> 1 week</small>
                                    <div class="tools">
                                        <i class="fas fa-edit"></i>
                                        <i class="fas fa-trash-o"></i>
                                    </div>
                                </li>
                                <li>
                                    <span class="handle">
                                        <i class="fas fa-ellipsis-v"></i>
                                        <i class="fas fa-ellipsis-v"></i>
                                    </span>
                                    <div class="icheck-primary d-inline ml-2">
                                        <input type="checkbox" value="" name="todo6" id="todoCheck6">
                                        <label for="todoCheck6"></label>
                                    </div>
                                    <span class="text">Let theme shine like a star</span>
                                    <small class="badge badge-secondary"><i class="far fa-clock"></i> 1 month</small>
                                    <div class="tools">
                                        <i class="fas fa-edit"></i>
                                        <i class="fas fa-trash-o"></i>
                                    </div>
                                </li>
                            </ul>
                        </div>
                        <!-- /.card-body -->
                        <div class="card-footer clearfix">
                            <button type="button" class="btn btn-info float-right"><i class="fas fa-plus"></i> Add
                                item</button>
                        </div>
                    </div>
                    <!-- /.card -->
                    {{-- ################ End ToDoList ############## --}}

                    {{-- ################## Announcements ############## --}}
                    <div class="card card-default">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-bullhorn"></i>
                                Announcements
                            </h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <div class="callout callout-danger">
                                <h5>I am a danger callout!</h5>

                                <p>There is a problem that we need to fix. A wonderful serenity has taken possession of my
                                    entire
                                    soul,
                                    like these sweet mornings of spring which I enjoy with my whole heart.</p>
                            </div>
                            <div class="callout callout-info">
                                <h5>I am an info callout!</h5>

                                <p>Follow the steps to continue to payment.</p>
                            </div>
                            <div class="callout callout-warning">
                                <h5>I am a warning callout!</h5>

                                <p>This is a yellow callout.</p>
                            </div>
                            <div class="callout callout-success">
                                <h5>I am a success callout!</h5>

                                <p>This is a green callout.</p>
                            </div>
                        </div>
                        <!-- /.card-body -->
                    </div>
                    {{-- ################ End Announcements ############ --}}
                </aside>
            </div>
        </div>


    </main>
@endsection

@section('js-codes')
    <script src="{{ url('/') }}/public/plugins/owlcarousel/owl.carousel.min.js"></script>
    <script>
        $(document).ready(function() {
            $('.owl-carousel').owlCarousel({
                center: true,
                loop: true,
                autoplay: true,
                autoplayHoverPause: true,
                margin: 10,
                animateOut: true,
                items: 1
            });

            // The Calender
            $('#calendar').datetimepicker({
                format: 'L',
                inline: true
            })
            // jQuery UI sortable for the todo list
            $('.todo-list').sortable({
                placeholder: 'sort-highlight',
                handle: '.handle',
                forcePlaceholderSize: true,
                zIndex: 999999
            })
        })
    </script>

@endsection
