@php
    $main_page = $main ?? $main_page = "";
    $courses_page = $courses_page ?? $courses_page = "";
    $contact_page = $contact_page ?? $contact_page = "";
    $certificates_page = $certificates_page ?? $certificates_page = "";
    $page_title = $page_title ?? $page_title = "";
    $datatable = $datatable ?? false;
    $audio_player = $audio_player ?? false;
    $video_player = $video_player ?? false;
    $datepicker = $datepicker ?? false;
    $tinymce = $tinymce ?? false;
    $summernote = $summernote ?? false;
    $jquery_ui = $jquery_ui ?? false;
    $bs_switch = $bs_switch ?? false;
    $chart_js = $chart_js ?? false;
    $knob_chart = $knob_chart ?? false;
    $uploader = $uploader ?? false;
    $comments = $comments ?? false;
@endphp
<!DOCTYPE html>
<html lang="ar">

<head>
    <meta charset="utf-8">
    <title>{{$site_settings->name}} - {{$page_title}}</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">
    {{-- @include('layouts.head') --}}
    <!-- Favicon -->
    <link href="public/home/img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600&family=Nunito:wght@600;700;800&display=swap" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="{{ URL::asset('public/home/lib/animate/animate.min.css') }}" rel="stylesheet">
    <link href="{{ URL::asset('public/home/lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="{{ URL::asset('public/home/css/bootstrap.min.css') }}" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="{{ URL::asset('public/home/css/style.css') }}" rel="stylesheet">
    <!-- Toastr -->
    <link href="{{ URL::asset('public/assets/plugins/toastr/css/toastr.min.css') }}" rel="stylesheet"/>
    <style>
      /*   .owl-carousel .owl-item,
.owl-wrapper {
    float: right;
} */
        .navbar-brand {
            margin-left  : 1rem;
        }
        .header-carousel .owl-nav {
            right: 0;
            left: 8%;
        }
        .section-title.text-start::before{
            right: 0;
        }
        .section-title.text-start::after{
            right: 0;
        }

        .main-profile-menu .profile-user img {
            width: 37px;
            height: 37px;
            border-radius: 50%;
            margin-left: 0;
            width: 37px;
            height: 37px;
            border-radius: 50%;
        }

        .main-profile-menu .dropdown-menu {
            background-color: #fff;
            width: 100%;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            padding: 0;
            border-width: 0;
            margin-top: 0;
            z-index: 900;
            border-radius: 0;
            position: absolute;
            top: 56px;
            left: auto;
            right: 0px;
            bottom: auto;
            width: 230px;
            border-width: 1px;
            border-top-left-radius: 10px;
            border-top-right-radius: 10px;
        }
        .main-header-profile {
            display: flex;
            flex-direction: column;
            align-items: center;
            border-top-right-radius: 7px;
            border-top-left-radius: 7px;
        }
        .main-header-profile h6 {
            font-weight: 700;
            color: #242f48;
            margin-bottom: 3px;
            font-size: 16px;
            color: #fff;
        }
        .main-header-profile span {
            display: block;
            font-size: 12px;
            margin-bottom: 0;
            color: rgba(255, 255, 255, 0.6);
        }

        .main-profile-menu .dropdown-item {
            position: relative;
            padding: 20px 16px;
            height: 38px;
            display: flex;
            align-items: center;
            font-size: 13px;
            color: #031b4e;
        }

        .main-header-profile .main-img-user {
            display: inline-block;
            position: relative;
            width: 45px;
            height: 45px;
            border-radius: 100%;
            text-align: center;
        }
        
        .main-img-user {
            display: inline-block;
            position: relative;
            width: 36px;
            height: 36px;
            border-radius: 100%;
            text-align: center;
        }
        .main-img-user {
            display: inline-block;
            position: relative;
            width: 40px;
            height: 40px;
            border-radius: 100%;
            text-align: center;
        }

        .main-img-user img {
            object-fit: cover;
            border-radius: 100%;
        }
        .main-img-user img {
            width: 100% !important;
            height: 100% !important;
            object-fit: cover;
            border-radius: 100%;
        }

        .main-header-profile .main-img-user::after {
            content: '';
            position: absolute;
            bottom: 0;
            right: 6px;
            width: 6px;
            height: 6px;
            background-color: #17b86a;
            box-shadow: 0 0 0 2px rgb(255 255 255 / 95%);
            border-radius: 100%;
            bottom: 3px;
            display: block !important;
            top: 35px;
        }
        .main-img-user::after {
            display: none;
        }
        .main-img-user::after {
            content: '';
            position: absolute;
            bottom: 3px;
            right: 0px;
            width: 6px;
            height: 6px;
            background-color: #17b86a;
            box-shadow: 0 0 0 2px rgb(255 255 255 / 95%);
            border-radius: 100%;
            display: block !important;
        }
        @media (min-width: 992px){
            .navbar .nav-item .dropdown-menu {
                display: block;
                margin-top: 0;
                opacity: 0;
                visibility: hidden;
                transition: .5s;
            }
        }

        .wd-100p {
            width: 100% !important;
        }
    </style>
</head>

<body>
    <!-- Spinner Start -->
    <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
            <span class="sr-only">Loading...</span>
        </div>
    </div>
    <!-- Spinner End -->


    <!-- Navbar Start -->
    <nav class="navbar navbar-expand-lg bg-white navbar-light shadow sticky-top p-0">
        <a href="{{route('main')}}" class="navbar-brand d-flex align-items-center px-2 px-lg-3">
            <h2 class="m-0 text-primary">
                <img src="{{ URL::asset('public/assets/img/brand/logo-light-mobile.png') }}" width="80"/>
                <span class="d-none d-md-inline">{{$site_settings->name}}</span>
            </h2>
        </a>
        <button type="button" class="navbar-toggler ms-4" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <div class="navbar-nav ms-auto p-4 p-lg-0  d-flex flex-row-reverse">
                <a href="{{route('main')}}" class="nav-item nav-link {{$main_page}}">الرئيسية</a>
                <a href="{{route("site.user.profile", ["user" => session()->get("user")])}}" class="nav-item nav-link d-block d-lg-none">الصفحة الشخصية</a>
                {{-- <a href="courses.html" class="nav-item nav-link {{$courses_page}}">المنح والدورات</a> --}}
                <a href="{{route('certificates.check.page')}}" class="nav-item nav-link {{$certificates_page}}">الشهادات</a>
                @if($hasAbility["use_cp"])
                    <a href="{{route('home')}}" class="nav-item nav-link">لوحة الإدارة</a>
                @endif

                @if(Auth::check())
                    @if(isStudent(auth()->user()))
                        <a href="{{route('home')}}" class="nav-item nav-link">دوراتك</a>
                    @endif
                @endif
                {{-- <div class="nav-item dropdown">
                    <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Pages</a>
                    <div class="dropdown-menu fade-down m-0">
                        <a href="team.html" class="dropdown-item">Our Team</a>
                        <a href="testimonial.html" class="dropdown-item">Testimonial</a>
                        <a href="404.html" class="dropdown-item">404 Page</a>
                    </div>
                </div> --}}
                <a href="{{ route('contact') }}" class="nav-item nav-link {{$contact_page}}">إتصل بنا</a>
                <a href="{{ route('logout') }}" class="nav-item nav-link d-block d-lg-none">تسجيل الخروج</a>
            </div>
            @if(Auth::check())
                <div class="dropdown main-profile-menu nav nav-item nav-link d-none d-lg-block">
                    <a class="profile-user d-flex" href="javascript:void(0)"><img alt="" src="{{URL::asset(auth()->user()->avatar)}}"></a>
                    <div class="dropdown-menu">
                        <div class="main-header-profile bg-primary p-3">
                            <div class="d-flex wd-100p">
                                <div class="main-img-user"><img alt="" src="{{URL::asset(auth()->user()->avatar)}}" class=""></div>
                                <div class="ms-3 my-auto">
                                    <h6>{{auth()->user()->fullname}}</h6><span>{{auth()->user()->role->name}}</span>
                                </div>
                            </div>
                        </div>
                        {{-- <a class="dropdown-item" href=""><i class="bx bx-user-circle"></i>Profile</a>
                        <a class="dropdown-item" href=""><i class="bx bx-cog"></i> Edit Profile</a>
                        <a class="dropdown-item" href=""><i class="bx bxs-inbox"></i>Inbox</a>
                        <a class="dropdown-item" href=""><i class="bx bx-envelope"></i>Messages</a>
                        <a class="dropdown-item" href=""><i class="bx bx-slider-alt"></i> Account Settings</a> --}}
                        <a class="dropdown-item" href="{{route("site.user.profile", ["user" => session()->get("user")])}}"><i class="bx bx-user"></i> Profile</a>
                        <a class="dropdown-item" href="{{ route('logout') }}"><i class="bx bx-log-out"></i> تسجيل الخروج</a>
                    </div>
                </div>
            @else
                <a href="{{route('login')}}" class="btn btn-primary py-4 px-lg-3 d-none d-lg-block">تسجيل الدخول<i class="fa fa-arrow-right ms-3"></i></a>
            @endif
        </div>
    </nav>
    <!-- Navbar End -->


    <!-- Carousel Start -->
    <div class="container-fluid p-0 mb-5">
        <div class="owl-carousel header-carousel position-relative">
            <div  dir="rtl" class="owl-carousel-item position-relative">
                <img class="img-fluid" src="public/home/img/carousel-1.jpg" alt="">
                <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center" style="background: rgba(24, 29, 56, .7);">
                    <div class="container">
                        <div class="row justify-content-start">
                            <div  class="col-sm-10 col-lg-8">
                                <h5 class="text-primary text-uppercase mb-3 animated slideInDown">أفضل منصة</h5>
                                <h1 class="display-3 text-white animated slideInDown">لدينا أفضل منصة تعليمية</h1>
                                <p class="fs-5 text-white mb-4 pb-2">تقوم منصتنا بتتبع عملية تعلم الطلاب وتعطي تقارير مفصلة للمُعلمين مما يساعدهم على إستهداف نقاط الضعف لدى طلابهم. </p>
                                {{-- <a href="" class="btn btn-primary py-md-3 px-md-5 me-3 animated slideInLeft">Read More</a> --}}
                                {{-- <a href="" class="btn btn-light py-md-3 px-md-5 animated slideInRight">Join Now</a> --}}
                                @if(!Auth::check())
                                    <a href="{{route('registration.form')}}" class="btn btn-primary py-md-3 px-md-5 animated slideInLeft">إنضم الأن</a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div  dir="rtl" class="owl-carousel-item position-relative">
                <img class="img-fluid" src="public/home/img/carousel-2.jpg" alt="">
                <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center" style="background: rgba(24, 29, 56, .7);">
                    <div class="container">
                        <div class="row justify-content-start">
                            <div class="col-sm-10 col-lg-8">
                                <h5 class="text-primary text-uppercase mb-3 animated slideInDown">الدراسة الأفضل أونلاين</h5>
                                <h1 class="display-3 text-white animated slideInDown">تعلم عبر الإنترنت من منزلك</h1>
                                <p class="fs-5 text-white mb-4 pb-2">مكانك مبقاش مشكلة تمنعك انك تتعلم في المكان الصح اللي تستحقه. لأن مع Top Notch Academy تقدر تتعلم أونلاين مع المعلمين بشكل مباشر و كأنك في المكان</p>
                                {{-- <a href="" class="btn btn-primary py-md-3 px-md-5 me-3 animated slideInLeft">Read More</a> --}}
                                @if(!Auth::check())
                                    <a href="{{route('registration.form')}}" class="btn btn-primary py-md-3 px-md-5 animated slideInLeft">إنضم الأن</a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Carousel End -->


{{--     <!-- Service Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="service-item text-center pt-3">
                        <div class="p-4">
                            <i class="fa fa-3x fa-graduation-cap text-primary mb-4"></i>
                            <h5 class="mb-3">معلمين محترفين</h5>
                            <p>نختر المعلمين وفقًا لمعايير دولية ويتم تدريبهم قبل استلامهم مهامهم لضمان أعلى جودة تعليم للدارسين.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="service-item text-center pt-3">
                        <div class="p-4">
                            <i class="fa fa-3x fa-certificate text-primary mb-4"></i>
                            <h5 class="mb-3">شهادات</h5>
                            <p>نمنح الدارسين شهادة إجتياز بعد النجاح في الإختبارات الخاصة بالدورة التدريبية للدارس.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="service-item text-center pt-3">
                        <div class="p-4">
                            <i class="fa fa-3x fa-user-clock text-primary mb-4"></i>
                            <h5 class="mb-3">مرونة المواعيد</h5>
                            <p dir="rtl">يمكن للدارس إختيار المواعيد المناسبة له و التبديل بينهم في أي وقت أو تأجيل بدء أو استمرار الدراسلة لأي وقت.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.7s">
                    <div class="service-item text-center pt-3">
                        <div class="p-4">
                            <i class="fa fa-3x fa-book-open text-primary mb-4"></i>
                            <h5 class="mb-3">مناهج دولية</h5>
                            <p dir="rtl">نعتمد على مناهج دولية معتمدة من كبرى المؤسسات العالمية مثل Pearson و معهد Goethe الألماني</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Service End --> --}}
@yield('content')


   {{--  <!-- Categories Start -->
    <div class="container-xxl py-5 category">
        <div class="container">
            <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                <h6 class="section-title bg-white text-center text-primary px-3">Categories</h6>
                <h1 class="mb-5">Courses Categories</h1>
            </div>
            <div class="row g-3">
                <div class="col-lg-7 col-md-6">
                    <div class="row g-3">
                        <div class="col-lg-12 col-md-12 wow zoomIn" data-wow-delay="0.1s">
                            <a class="position-relative d-block overflow-hidden" href="">
                                <img class="img-fluid" src="public/home/img/cat-1.jpg" alt="">
                                <div class="bg-white text-center position-absolute bottom-0 end-0 py-2 px-3" style="margin: 1px;">
                                    <h5 class="m-0">Web Design</h5>
                                    <small class="text-primary">49 Courses</small>
                                </div>
                            </a>
                        </div>
                        <div class="col-lg-6 col-md-12 wow zoomIn" data-wow-delay="0.3s">
                            <a class="position-relative d-block overflow-hidden" href="">
                                <img class="img-fluid" src="public/home/img/cat-2.jpg" alt="">
                                <div class="bg-white text-center position-absolute bottom-0 end-0 py-2 px-3" style="margin: 1px;">
                                    <h5 class="m-0">Graphic Design</h5>
                                    <small class="text-primary">49 Courses</small>
                                </div>
                            </a>
                        </div>
                        <div class="col-lg-6 col-md-12 wow zoomIn" data-wow-delay="0.5s">
                            <a class="position-relative d-block overflow-hidden" href="">
                                <img class="img-fluid" src="public/home/img/cat-3.jpg" alt="">
                                <div class="bg-white text-center position-absolute bottom-0 end-0 py-2 px-3" style="margin: 1px;">
                                    <h5 class="m-0">Video Editing</h5>
                                    <small class="text-primary">49 Courses</small>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5 col-md-6 wow zoomIn" data-wow-delay="0.7s" style="min-height: 350px;">
                    <a class="position-relative d-block h-100 overflow-hidden" href="">
                        <img class="img-fluid position-absolute w-100 h-100" src="public/home/img/cat-4.jpg" alt="" style="object-fit: cover;">
                        <div class="bg-white text-center position-absolute bottom-0 end-0 py-2 px-3" style="margin:  1px;">
                            <h5 class="m-0">Online Marketing</h5>
                            <small class="text-primary">49 Courses</small>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <!-- Categories Start -->


    <!-- Courses Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                <h6 class="section-title bg-white text-center text-primary px-3">Courses</h6>
                <h1 class="mb-5">Popular Courses</h1>
            </div>
            <div class="row g-4 justify-content-center">
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="course-item bg-light">
                        <div class="position-relative overflow-hidden">
                            <img class="img-fluid" src="public/home/img/course-1.jpg" alt="">
                            <div class="w-100 d-flex justify-content-center position-absolute bottom-0 start-0 mb-4">
                                <a href="#" class="flex-shrink-0 btn btn-sm btn-primary px-3 border-end" style="border-radius: 30px 0 0 30px;">Read More</a>
                                <a href="#" class="flex-shrink-0 btn btn-sm btn-primary px-3" style="border-radius: 0 30px 30px 0;">Join Now</a>
                            </div>
                        </div>
                        <div class="text-center p-4 pb-0">
                            <h3 class="mb-0">$149.00</h3>
                            <div class="mb-3">
                                <small class="fa fa-star text-primary"></small>
                                <small class="fa fa-star text-primary"></small>
                                <small class="fa fa-star text-primary"></small>
                                <small class="fa fa-star text-primary"></small>
                                <small class="fa fa-star text-primary"></small>
                                <small>(123)</small>
                            </div>
                            <h5 class="mb-4">Web Design & Development Course for Beginners</h5>
                        </div>
                        <div class="d-flex border-top">
                            <small class="flex-fill text-center border-end py-2"><i class="fa fa-user-tie text-primary me-2"></i>John Doe</small>
                            <small class="flex-fill text-center border-end py-2"><i class="fa fa-clock text-primary me-2"></i>1.49 Hrs</small>
                            <small class="flex-fill text-center py-2"><i class="fa fa-user text-primary me-2"></i>30 Students</small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="course-item bg-light">
                        <div class="position-relative overflow-hidden">
                            <img class="img-fluid" src="public/home/img/course-2.jpg" alt="">
                            <div class="w-100 d-flex justify-content-center position-absolute bottom-0 start-0 mb-4">
                                <a href="#" class="flex-shrink-0 btn btn-sm btn-primary px-3 border-end" style="border-radius: 30px 0 0 30px;">Read More</a>
                                <a href="#" class="flex-shrink-0 btn btn-sm btn-primary px-3" style="border-radius: 0 30px 30px 0;">Join Now</a>
                            </div>
                        </div>
                        <div class="text-center p-4 pb-0">
                            <h3 class="mb-0">$149.00</h3>
                            <div class="mb-3">
                                <small class="fa fa-star text-primary"></small>
                                <small class="fa fa-star text-primary"></small>
                                <small class="fa fa-star text-primary"></small>
                                <small class="fa fa-star text-primary"></small>
                                <small class="fa fa-star text-primary"></small>
                                <small>(123)</small>
                            </div>
                            <h5 class="mb-4">Web Design & Development Course for Beginners</h5>
                        </div>
                        <div class="d-flex border-top">
                            <small class="flex-fill text-center border-end py-2"><i class="fa fa-user-tie text-primary me-2"></i>John Doe</small>
                            <small class="flex-fill text-center border-end py-2"><i class="fa fa-clock text-primary me-2"></i>1.49 Hrs</small>
                            <small class="flex-fill text-center py-2"><i class="fa fa-user text-primary me-2"></i>30 Students</small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="course-item bg-light">
                        <div class="position-relative overflow-hidden">
                            <img class="img-fluid" src="public/home/img/course-3.jpg" alt="">
                            <div class="w-100 d-flex justify-content-center position-absolute bottom-0 start-0 mb-4">
                                <a href="#" class="flex-shrink-0 btn btn-sm btn-primary px-3 border-end" style="border-radius: 30px 0 0 30px;">Read More</a>
                                <a href="#" class="flex-shrink-0 btn btn-sm btn-primary px-3" style="border-radius: 0 30px 30px 0;">Join Now</a>
                            </div>
                        </div>
                        <div class="text-center p-4 pb-0">
                            <h3 class="mb-0">$149.00</h3>
                            <div class="mb-3">
                                <small class="fa fa-star text-primary"></small>
                                <small class="fa fa-star text-primary"></small>
                                <small class="fa fa-star text-primary"></small>
                                <small class="fa fa-star text-primary"></small>
                                <small class="fa fa-star text-primary"></small>
                                <small>(123)</small>
                            </div>
                            <h5 class="mb-4">Web Design & Development Course for Beginners</h5>
                        </div>
                        <div class="d-flex border-top">
                            <small class="flex-fill text-center border-end py-2"><i class="fa fa-user-tie text-primary me-2"></i>John Doe</small>
                            <small class="flex-fill text-center border-end py-2"><i class="fa fa-clock text-primary me-2"></i>1.49 Hrs</small>
                            <small class="flex-fill text-center py-2"><i class="fa fa-user text-primary me-2"></i>30 Students</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Courses End --> 


    <!-- Team Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                <h6 class="section-title bg-white text-center text-primary px-3">Instructors</h6>
                <h1 class="mb-5">Expert Instructors</h1>
            </div>
            <div class="row g-4">
                <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="team-item bg-light">
                        <div class="overflow-hidden">
                            <img class="img-fluid" src="public/home/img/team-1.jpg" alt="">
                        </div>
                        <div class="position-relative d-flex justify-content-center" style="margin-top: -23px;">
                            <div class="bg-light d-flex justify-content-center pt-2 px-1">
                                <a class="btn btn-sm-square btn-primary mx-1" href=""><i class="fab fa-facebook-f"></i></a>
                                <a class="btn btn-sm-square btn-primary mx-1" href=""><i class="fab fa-twitter"></i></a>
                                <a class="btn btn-sm-square btn-primary mx-1" href=""><i class="fab fa-instagram"></i></a>
                            </div>
                        </div>
                        <div class="text-center p-4">
                            <h5 class="mb-0">Instructor Name</h5>
                            <small>Designation</small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="team-item bg-light">
                        <div class="overflow-hidden">
                            <img class="img-fluid" src="public/home/img/team-2.jpg" alt="">
                        </div>
                        <div class="position-relative d-flex justify-content-center" style="margin-top: -23px;">
                            <div class="bg-light d-flex justify-content-center pt-2 px-1">
                                <a class="btn btn-sm-square btn-primary mx-1" href=""><i class="fab fa-facebook-f"></i></a>
                                <a class="btn btn-sm-square btn-primary mx-1" href=""><i class="fab fa-twitter"></i></a>
                                <a class="btn btn-sm-square btn-primary mx-1" href=""><i class="fab fa-instagram"></i></a>
                            </div>
                        </div>
                        <div class="text-center p-4">
                            <h5 class="mb-0">Instructor Name</h5>
                            <small>Designation</small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="team-item bg-light">
                        <div class="overflow-hidden">
                            <img class="img-fluid" src="public/home/img/team-3.jpg" alt="">
                        </div>
                        <div class="position-relative d-flex justify-content-center" style="margin-top: -23px;">
                            <div class="bg-light d-flex justify-content-center pt-2 px-1">
                                <a class="btn btn-sm-square btn-primary mx-1" href=""><i class="fab fa-facebook-f"></i></a>
                                <a class="btn btn-sm-square btn-primary mx-1" href=""><i class="fab fa-twitter"></i></a>
                                <a class="btn btn-sm-square btn-primary mx-1" href=""><i class="fab fa-instagram"></i></a>
                            </div>
                        </div>
                        <div class="text-center p-4">
                            <h5 class="mb-0">Instructor Name</h5>
                            <small>Designation</small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.7s">
                    <div class="team-item bg-light">
                        <div class="overflow-hidden">
                            <img class="img-fluid" src="public/home/img/team-4.jpg" alt="">
                        </div>
                        <div class="position-relative d-flex justify-content-center" style="margin-top: -23px;">
                            <div class="bg-light d-flex justify-content-center pt-2 px-1">
                                <a class="btn btn-sm-square btn-primary mx-1" href=""><i class="fab fa-facebook-f"></i></a>
                                <a class="btn btn-sm-square btn-primary mx-1" href=""><i class="fab fa-twitter"></i></a>
                                <a class="btn btn-sm-square btn-primary mx-1" href=""><i class="fab fa-instagram"></i></a>
                            </div>
                        </div>
                        <div class="text-center p-4">
                            <h5 class="mb-0">Instructor Name</h5>
                            <small>Designation</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Team End -->
--}}

{{--     <!-- Testimonial Start -->
    <div class="container-xxl py-5 wow fadeInUp" data-wow-delay="0.1s">
        <div class="container">
            <div dir="rtl" class="text-center">
                <h6 class="section-title bg-white text-center text-primary px-3">شهادة</h6>
                <h1 class="mb-5">أراء طلابنا!</h1>
            </div>
            <div class="owl-carousel testimonial-carousel position-relative">
                <div dir="rtl" class="testimonial-item text-center">
                    <img class="border rounded-circle p-2 mx-auto mb-3" src="public/home/img/testimonial-1.jpg" style="width: 80px; height: 80px;">
                    <h5 class="mb-0">رفعت عادل</h5>
                    <p>طالب لغة إنجليزية</p>
                    <div class="testimonial-text bg-light text-center p-4">
                    <p class="mb-0">It's a beautiful place with amazing teachers and the service is excellent.</p>
                    </div>
                </div>
                <div class="testimonial-item text-center">
                    <img class="border rounded-circle p-2 mx-auto mb-3" src="public/home/img/testimonial-2.jpg" style="width: 80px; height: 80px;">
                    <h5 class="mb-0">عمر فتحي</h5>
                    <p>طالب لغة ألمانية</p>
                    <div class="testimonial-text bg-light text-center p-4">
                    <p class="mb-0">Der beste Ort zum lernen.
                        <br> The best place to learn.
                    </p>
                    </div>
                </div>
                <div class="testimonial-item text-center">
                    <img class="border rounded-circle p-2 mx-auto mb-3" src="public/home/img/testimonial-3.jpg" style="width: 80px; height: 80px;">
                    <h5 class="mb-0">أمنية السيد</h5>
                    <p>طالبة لغة إنجليزية</p>
                    <div class="testimonial-text bg-light text-center p-4">
                    <p class="mb-0">مكان مذهل جدًا الإستقبال والمدرسين بجد أجمل أكاديمية دخلتها، ربنا يوفقكم جميعًا</p>
                    </div>
                </div>
                <div class="testimonial-item text-center">
                    <img class="border rounded-circle p-2 mx-auto mb-3" src="public/home/img/testimonial-4.jpg" style="width: 80px; height: 80px;">
                    <h5 class="mb-0">أية علي</h5>
                    <p>طالبة لغة إنجليزية</p>
                    <div class="testimonial-text bg-light text-center p-4">
                    <p class="mb-0">من أحسن الأماكن اللي بحبها حرفيااا بيتي التاني ومن الطف الناس اللي اتعاملت معاهم</p>
                    </div>
                </div>
                <div class="testimonial-item text-center">
                    <img class="border rounded-circle p-2 mx-auto mb-3" src="public/home/img/testimonial-2.jpg" style="width: 80px; height: 80px;">
                    <h5 class="mb-0">نورهان عبد اللطيف</h5>
                    <p>طالبة لغة ألمانية</p>
                    <div class="testimonial-text bg-light text-center p-4">
                    <p class="mb-0">أفضل مكان نتعلم فيه اللغة. وأشطر Team بيسعى دايما إن المكان ينجح ويتطور.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Testimonial End --> --}}
        

    <!-- Footer Start -->
    <div class="container-fluid bg-dark text-light footer pt-5 mt-5 wow fadeIn" data-wow-delay="0.1s">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-lg-4 col-md-6">
                    <h4 class="text-white mb-3">Quick Link</h4>
                    <a class="btn btn-link" href="{{route('home')}}">Home</a>
                    <a class="btn btn-link" href="#about_us">About Us</a>
                    <a class="btn btn-link" href="{{route('contact')}}">Contact Us</a>
                    <a class="btn btn-link" href="{{route('certificates.check.page')}}">Certificates Verification</a>
                    
                </div>
                <div class="col-lg-4 col-md-6">
                    <h4 class="text-white mb-3">Contact</h4>
                    <p class="mb-2"><i class="fa fa-map-marker-alt me-3"></i>13 Khaled Ben Elwaleed Street, University District, Mansoura, Egypt</p>
                    <p class="mb-2"><i class="fa fa-phone-alt me-3"></i>01094401743</p>
                    <p class="mb-2"><i class="fa fa-envelope me-3"></i>info@topnotch-co.com</p>
                    <div class="d-flex pt-2">
                        <a class="btn btn-outline-light btn-social" ><i class="fab fa-twitter"></i></a>
                        <a class="btn btn-outline-light btn-social" ><i class="fab fa-facebook-f"></i></a>
                        <a class="btn btn-outline-light btn-social" ><i class="fab fa-youtube"></i></a>
                        <a class="btn btn-outline-light btn-social" ><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <h4 class="text-white mb-3">Gallery</h4>
                    <div class="row g-2 pt-2">
                        <div class="col-4">
                            <img class="img-fluid bg-light p-1" src="/public/home/img/course-1.jpg" alt="">
                        </div>
                        <div class="col-4">
                            <img class="img-fluid bg-light p-1" src="/public/home/img/course-2.jpg" alt="">
                        </div>
                        <div class="col-4">
                            <img class="img-fluid bg-light p-1" src="/public/home/img/course-3.jpg" alt="">
                        </div>
                        <div class="col-4">
                            <img class="img-fluid bg-light p-1" src="/public/home/img/course-2.jpg" alt="">
                        </div>
                        <div class="col-4">
                            <img class="img-fluid bg-light p-1" src="/public/home/img/course-3.jpg" alt="">
                        </div>
                        <div class="col-4">
                            <img class="img-fluid bg-light p-1" src="/public/home/img/course-1.jpg" alt="">
                        </div>
                    </div>
                </div>
                {{-- <div class="col-lg-3 col-md-6">
                    <h4 class="text-white mb-3">Newsletter</h4>
                    <p>Dolor amet sit justo amet elitr clita ipsum elitr est.</p>
                    <div class="position-relative mx-auto" style="max-width: 400px;">
                        <input class="form-control border-0 w-100 py-3 ps-4 pe-5" type="text" placeholder="Your email">
                        <button type="button" class="btn btn-primary py-2 position-absolute top-0 end-0 mt-2 me-2">SignUp</button>
                    </div>
                </div> --}}
            </div>
        </div>
        <div class="container">
            <div class="copyright">
                <div class="row">
                    <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                        &copy; <a class="border-bottom" href="#">{{$site_settings->name}}</a>, All Right Reserved.
                    </div>
                    <div class="col-md-6 text-center text-md-end">
                        {{-- <div class="footer-menu">
                            <a href="">Home</a>
                            <a href="">Cookies</a>
                            <a href="">Help</a>
                            <a href="">FQAs</a>
                        </div> --}}
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer End -->


    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>


    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ URL::asset('public/home/lib/wow/wow.min.js') }}"></script>
    <script src="{{ URL::asset('public/home/lib/easing/easing.min.js') }}"></script>
    <script src="{{ URL::asset('public/home/lib/waypoints/waypoints.min.js') }}"></script>
    <script src="{{ URL::asset('public/home/lib/owlcarousel/owl.carousel.min.js') }}"></script>

    <!-- Template Javascript -->
    <script src="{{ URL::asset('public/home/js/main.js') }}"></script>

    @include('layouts.footer-scripts')
    @yield('js')
</body>

</html>