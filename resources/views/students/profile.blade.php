@extends('layouts.master')
@section('head')
    <style>
        /* Start global css */
        .center_dot {
            top: -2px;
            padding: 2px;
        }

        .popup-menu {
            position: absolute;
            background-color: #eee;
            border: 1px solid #ddd;
            min-width: 80px;
            border-radius: 10px;
            z-index: 1;
            box-shadow: 0 0 3px 1px #dcdcdc;
            display: none;
        }

        .popup-menu::after {
            content: '';
            position: absolute;
            border: 9px solid transparent;
            border-top-color: #ddd;
        }

        .popup-menu li a {
            padding: 7px;
            display: block;
            border-bottom: 1px solid #ddd;
            white-space: nowrap;
            transition: 0.3s;
            color: #363636;
        }

        .popup-menu li:first-child a {
            border-radius: 8px 8px 0 0;
        }

        .popup-menu li:last-child a {
            border-radius: 0 0 8px 8px;
            border-bottom: 0;
        }

        .popup-menu li a:hover {
            background-color: #ddd;
            padding-left: 12px;
            padding-right: 2px;
        }
        
        /* End global css */

        .content-container {
            max-width: 1600px;
            margin: auto;
            padding: 20px;
        }

        .card {
            border-radius: 10px;
            padding: 10px;
        }

        .profile-header {
            padding: 15px;
            position: relative;
            min-height: 280px;
            display: flex;
            flex-direction: column;
        }

        .profile-header .cover {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 190px;
            background-size: cover;
            background-position: 50%;
            border-radius: 8px 8px 0 0;
            background-color: #4394D0;
            background-image: url(/public/dist/img/profile/covers/user-header-2.svg);
        }

        .profile-header .header-items {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            padding-top: 75px;
            z-index: 1;
        }

        .profile-header .header-items .img_holder {
            z-index: 1;
            display: block;
            border-radius: 50%;
            width: 150px;
            max-width: 50%;
            min-width: 114px;
        }

        .profile-header .img_holder .img {
            padding-top: 100%;
            display: block;
            background-size: cover;
            border-radius: 50%;
            border: 1px solid #ddd;
            position: relative;
        }

        .profile-header .img_holder .img .img-edit_icon {
            position: absolute;
            background-color: #36363659;
            color: #fff;
            height: 33px;
            width: 33px;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 50%;
            left: 73%;
            top: 0;
            visibility: hidden;
        }

        .profile-header .img_holder .img:hover .img-edit_icon {
            visibility: visible;
        }

        .profile-header .header-items .user-name {
            padding-top: 10px;
            font-size: 8vw;
            color: black;
        }

        .profile-nav {
            display: flex;
            margin-bottom: 15px;
            border-bottom: 1px solid rgb(202 202 202);
        }

        .profile-nav li {
            margin-right: 20px;
        }

        .profile-nav li a {
            display: block;
            padding-bottom: 15px;
            color: rgb(124, 124, 124);
            position: relative
        }

        .profile-nav li a.active {
            color: black;
        }

        .profile-nav li a.active::before {
            content: '';
            display: block;
            position: absolute;
            top: calc(100% - 4px);
            left: 0;
            width: 100%;
            border: 2px solid var(--info);
        }


        @media (min-width: 576px) {
            .profile-header .header-items {
                display: flex;
                justify-content: flex-start;
                align-items: center;
                flex-direction: row;
                padding-top: 50px;
            }

            .profile-header .header-items .img_holder {
                margin-right: 30px;
            }

            .profile-header .header-items .user-name {
                padding-top: 50px;
                font-size: 40px;
                color: white;
            }
        }

    </style>
@endsection

@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-12">
                    <div class="card profile-header">
                        <div class="cover"></div>
                        <div class="row">
                            <div class="col-12 header-items">
                                <div class="img_holder">
                                    <span class="img"
                                        style="background-image: url('http://linguafranca.local:443/public/dist/img/avatar.png')">
                                        <a class="img-edit_icon" href="/account/picture" title="Change picture">
                                            <i class="fas fa-cog"></i>
                                        </a>
                                    </span>
                                </div>
                                <div class="h1 user-name">Ahmed Fathi</div>
                            </div>
                            <div class="col-12 text-right">
                                <button class="btn btn-info">Edit</button>
                            </div>
                        </div>

                    </div>
                    <div class="row">
                        <div class="col-12 col-md-9">
                            <ul class="ul-reset profile-nav nav nav-tabs" role="tablist">
                                <li>
                                    <a id="about-tab" data-toggle="tab" href="#about_tab" role="tab">About</a>
                                </li>
                                <li>
                                    <a id="home-tab" data-toggle="tab" href="#courses_tab" role="tab">Courses</a>
                                </li>
                            </ul>
                            <div class="tab-content">
                                <div class="tab-pane fade show active" id="about_tab" role="tabpanel">About</div>
                                <div class="tab-pane fade" id="courses_tab" role="tabpanel">Courses</div>
                            </div>
                        </div>
                        <div class="col-12 col-md-3">
                            <div class="card">
                                <div class="card-header padding-5">
                                    <span class="h4">Account</span>
                                </div>
                                <div class="card-body padding-5">
                                    <ul class="ul-reset widget-list">
                                        <li><b><i class="fas fa-user-tag"></i> Role:</b>  Student</li>
                                        <li><b><i class="fas fa-calendar-alt"></i> Joined:</b>   27/5/2019</li>
                                        <li><b><i class="fas fa-clock"></i> Last activity:</b>  about 5 minutes ago</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
    <section class="content">

    </section>
@endsection

@section('js-codes')

    <script>
        $(document).ready(function() {

        })
    </script>

@endsection
