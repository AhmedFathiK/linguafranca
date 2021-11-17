@extends('layouts.admin-master', ["uploader" => true])
@section('css')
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
            margin-top:20px;
        }

        .widget {
            border-radius: 10px;
        }

        .widget .card-header .header-items {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header-items .stick-pin {
            color: #ffc107;
            font-size: 18px;
            position: absolute;
            right: 33px;
            top: 8px;
        }

        .post-controls {
            position: absolute;
            right: 15px;
            top: 8px;
        }

        .post-controls .popup-menu {
            top: calc(100% + 7px);
            right: -24px;
        }

        .post-controls .popup-menu::after {
            border: 9px solid transparent;
            border-bottom-color: #ddd;
            bottom: calc(100% + 1px);
            right: 17px;
        }

        .card-body .post-img {
            background-color: #eee
        }

        .card-body .post-img img {
            max-width: 100%;
        }

        .card-body .post-btn.like-btn {
            cursor: pointer;
            font-size: 25px;
        }

        .card-body .like-btn .fas.fa-heart {
            color: rgb(211, 0, 0)
        }

        .comment .replies {
            margin-left: 42px;
            border-left: 5px solid #c4c4de;
            padding: 5px;
            padding-bottom: 0;
        }

        .comment .comment-wrapper,
        .reply {
            display: flex;
            align-items: flex-start;
        }

        .comment .comment-wrapper .comment-area,
        .comment .replies .reply-area {
            padding: 8px 20px 14px 10px;
            background-color: #f2f3f5;
            border-radius: 18px;
            color: #1c1e21;
            word-break: break-word;
            white-space: normal;
            float: left;
            position: relative;
        }

        .comment-controls {
            position: absolute;
            right: 10px;
            top: 8px;
        }

        .comment-controls .popup-menu {
            bottom: calc(100% + 6px);
            right: -15px;
        }

        .comment-controls .popup-menu::after {
            right: 8px;
        }

        span.likes-counter {
            position: absolute;
            right: 0;
            top: calc(100% - 15px);
            padding: 1px 5px;
            background-color: white;
            border: 1px solid #ddd;
            border-radius: 39%;
        }

        /* Start Widget members */
        .widget.members .card-body {
            padding-top: 0;
            padding-bottom: 0;
        }

        .widget.members ul {
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .widget.members ul a {
            padding: 10px 5px;
            display: flex;
            align-items: center;
        }

        .widget.members ul li:not(:last-child) {
            border-bottom: 1px solid #eee;
        }

        /* End Widget members */

    </style>
    <link rel="stylesheet" type="text/css" href="http://viima.github.io/jquery-comments/demo/css/jquery-comments.css">
@endsection

@section('content')
    <main class="content-container">
        <div class="row">
            <div class="col-12 col-lg-8 col-xl-9">
                <div class="widgets">
                    <div class="add-post-section">
                        <button id="add_post" class="btn btn-info rounded-button margin-bottom-10 add-post-btn">
                            <i class="fas fa-plus"></i> Post
                        </button>
                        <form id="add_post_form" method="POST" action="{{route('site.add.group.post', ['group' => $group->id])}}" class="margin-bottom-10" style="display: none;">
                            @csrf
                            <textarea class="form-control" name="post_text" id="post_text" cols="30" rows="3"></textarea>
                            <div class="custom-control custom-switch">
                                <input type="checkbox" class="custom-control-input" value="1" name="sticky" id="sticky">
                                <label class="custom-control-label" for="sticky">Sticky</label>
                            </div>
                            <div class="custom-control custom-switch">
                                <input type="checkbox" class="custom-control-input" value="0" name="allow_comments" id="allow_comments">
                                <label class="custom-control-label" for="allow_comments">Disable Comments</label>
                            </div>
                            
                            <input type="file" name="image" accept=".jpg, .png" class="dropify" data-height="200" />
                            <div class="form-buttons d-flex justify-content-end">
                                <button id="cancel_post" class="btn btn-secondary rounded-button margin-right-5"
                                    type="button">Cancel</button>
                                <button id="submit_post" class="btn btn-primary rounded-button"
                                    type="submit">Submit</button>
                            </div>
                        </form>
                    </div>
                    @foreach ($posts as $post)
                        <div class="card widget">
                            <div class="card-header">
                                <div class="header-items">
                                    <div class="h5 margin-bottom-0">
                                        <i class="fas fa-bullhorn"></i>
                                        <a href="{{route('site.user.profile', ['user' => $post->creator->id])}}">{{$post->creator->fullName}}</a>
                                        <p class="text-secondary h6">{{time_elapsed_string($post->created_at)}}</p>
                                    </div>
                                    <div class="card-header-right">
                                        @if ($post->sticky)
                                            <span class="stick-pin">
                                                <i class="fas fa-thumbtack"></i>
                                            </span>
                                        @endif
                                        <div class="post-controls" data-toggle="popup-menu">
                                            <a href="javascript:void(0)" class="ellipsis-v">
                                                <i class="fas fa-ellipsis-v"></i>
                                            </a>
                                            <ul class="ul-reset popup-menu">
                                                <li><a href="javascript:void(0)">Edit</a></li>
                                                <li><a href="javascript:void(0)">Delete</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body pt-0">
                                <p>{{$post->post_text}}</p>
                                @if ($post->image)
                                    <div class="post-img">
                                        <img src="{{$post->image}}"
                                        alt="post image">
                                    </div>
                                @endif
                                
                                <div class="d-flex justify-content-end align-items-center">
                                    <span>
                                        <a href="javascript:void(0)" class="d-flex align-items-center">
                                            <span class="badge badge-info badge-pill margin-right-5">5</span>
                                            Likes
                                        </a>
                                    </span>
                                    <span class="margin-left-15 d-flex align-items-center">
                                        <span class="badge badge-info badge-pill  margin-right-5">{{$post->comments->count()}}</span>
                                        Comments
                                    </span>
                                    <span class="post-btn like-btn margin-left-15">
                                        <i class="far fa-heart"></i>
                                        <i class="fas fa-heart" style="display: none;"></i>
                                    </span>
                                </div>
                                <div class="comments-section">
                                    <div class="comment-inputs">
                                        <form action="" method="post">
                                            @method("POST")
                                            @csrf
                                            <div class="comment-text-input">
                                                <textarea type="text" class="form-control textarea-no-resize"
                                                    placeholder="Write a comment" rows="1"></textarea>
                                            </div>

                                            <div class="comment-btns text-right p-1" style="display: none;">
                                                <button class="btn btn-secondary cancel-comment" type="button">
                                                    Cancel
                                                </button>
                                                <button class="btn btn-primary" type="submit">
                                                    Submit
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                    @if($post->comments->count() > 0)
                                        <hr>
                                        <ul class="ul-reset comments">
                                            
                                            <li class="comment">
                                                <div class="comment-wrapper">
                                                    <img class="avatar"
                                                        src="http://linguafranca.local:443/public/dist/img/avatar.png">
                                                    <div class="comment-details">
                                                        <span class="comment-area">
                                                            <span class="comment-user text-bold"><a
                                                                    href="javascript:void(0)">Ahmed
                                                                    Fathi</a></span>
                                                            <p class="comment-text margin-0">This is a comment</p>
                                                            <span class="likes-counter">
                                                                <i class="far fa-thumbs-up text-primary"></i>
                                                                <span class="likes-count">5</span>
                                                            </span>
                                                            <div class="comment-controls" data-toggle="popup-menu">
                                                                <a href="javascript:void(0);" class="ellipsis-v">
                                                                    <i class="fas fa-ellipsis-v"></i>
                                                                </a>
                                                                <ul class="ul-reset popup-menu">
                                                                    <li><a href="javascript:void(0)">Edit</a></li>
                                                                    <li><a href="javascript:void(0)">Delete</a></li>
                                                                </ul>
                                                            </div>
                                                        </span>
                                                        <div class="comment-reactions">
                                                            <span>
                                                                <a href="javascript:void(0)"
                                                                    class="comment_like_button">Like</a>
                                                                <span class="center_dot">.</span>
                                                                <a href="javascript:void(0)">Reply</a>
                                                                <span class="center_dot">.</span>
                                                                <span style="color:#606770">1h</span>
                                                            </span>
                                                            <span></span>
                                                            <span></span>
                                                        </div>
                                                    </div>
                                                </div>

                                                <ul class="ul-reset replies">
                                                    <li class="reply">
                                                        <img class="avatar"
                                                            src="http://linguafranca.local:443/public/dist/img/avatar.png">
                                                        <div class="reply-details">
                                                            <span class="reply-area">
                                                                <span class="comment-user text-bold"><a
                                                                        href="javascript:void(0)">Ahmed
                                                                        Fathi</a></span>
                                                                <p class="comment-text margin-0">This is a reply</p>
                                                                <span class="likes-counter">
                                                                    <i class="far fa-thumbs-up text-primary"></i>
                                                                    <span class="likes-count">5</span>
                                                                </span>
                                                                <div class="comment-controls" data-toggle="popup-menu">
                                                                    <a href="javascript:void(0);" class="ellipsis-v">
                                                                        <i class="fas fa-ellipsis-v"></i>
                                                                    </a>
                                                                    <ul class="ul-reset popup-menu">
                                                                        <li><a href="javascript:void(0)">Edit</a></li>
                                                                        <li><a href="javascript:void(0)">Delete</a></li>
                                                                    </ul>
                                                                </div>
                                                            </span>
                                                            <div class="reply-reactions">
                                                                <span>
                                                                    <a href="javascript:void(0)"
                                                                        class="comment_like_button">Like</a>
                                                                    <span class="center_dot">.</span>
                                                                    <span style="color:#606770">1h</span>
                                                                </span>
                                                            </div>
                                                        </div>

                                                    </li>
                                                    <div class="comment-inputs margin-top-10">
                                                        <form action="" method="post">
                                                            @method("POST")
                                                            @csrf
                                                            <div class="comment-text-input">
                                                                <textarea type="text"
                                                                    class="form-control textarea-no-resize"
                                                                    placeholder="Write a reply" rows="1"></textarea>
                                                            </div>
                                                            <div class="comment-btns text-right p-1" style="display: none;">
                                                                <button class="btn btn-secondary cancel-comment"
                                                                    type="button">
                                                                    Cancel
                                                                </button>
                                                                <button class="btn btn-primary" type="submit">
                                                                    Submit
                                                                </button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </ul>
                                            </li>
                                        </ul>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                    
                </div>
            </div>
            <div class="col-12 col-lg-4 col-xl-3">
                <aside class="widgets-side-bar">
                    {{-- ##################  About ################# --}}
                    <div class="card widget">
                        <div class="card-header">
                            <div class="header-items">
                                <h3 class="card-title">
                                    <i class="fas fa-info-circle"></i>
                                    <span class="h5">About</span>
                                </h3>
                            </div>
                        </div>
                        <div class="card-body"></div>
                    </div>
                    {{-- ################## End About ############## --}}
                    {{-- ################## Members ############## --}}
                    <div class="card widget members">
                        <div class="card-header">
                            <div class="header-items">
                                <h3 class="card-title">
                                    <span class="h4">
                                        <i class="fas fa-users"></i>
                                        Members
                                        <span class="badge badge-pill badge-info">5</span>
                                    </span>
                                </h3>
                                <span>
                                    <a class="h4" title="Details" href="javascript:void(0)">
                                        <i class="fas fa-angle-right"></i>
                                    </a>
                                </span>
                            </div>
                        </div>
                        <div class="card-body">
                            <ul>
                                <li>
                                    <a href="javascript:void(0)">
                                        <img alt="" class="avatar" height="32"
                                            src="https://topnotch.matrixlms.com/images/avatars/silhouettes/generic-02.png?1631907789"
                                            width="32">
                                        <span>Ahmed Fathi</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="javascript:void(0)">
                                        <img alt="" class="avatar" height="32"
                                            src="https://topnotch.matrixlms.com/images/avatars/adults/male-adult-beard-32.png?1631907789"
                                            width="32">
                                        <span>Ahmed Fathi</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="javascript:void(0)">
                                        <img alt="" class="avatar" height="32"
                                            src="https://topnotch.matrixlms.com/images/avatars/adults/female-adult-glasses-39.png?1631907789"
                                            width="32">
                                        <span>Ahmed Fathi</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    {{-- ################ End Members ############ --}}

                </aside>
            </div>
        </div>
    </main>
@endsection

@section('js')

    <script>
        $(document).ready(function() {

            // ######### Start popup menus #########
            $(document).on("click", '[data-toggle="popup-menu"]', function(e) {
                e.stopPropagation();
                var menu = $(this).find(".popup-menu");
                $(".popup-menu").not(menu).hide();
                console.log(menu.is(":visible"));
                if ($(this).find(".popup-menu").is(":visible")) {
                    $(this).find(".popup-menu").hide();
                } else {
                    $(this).find(".popup-menu").show();
                }
            });
            $(document).click(function() {
                $('.popup-menu').hide(); //clicked anything else: menu close
            });
            // ######### End popup menus #########

            // ######### Start Add post form  #########
            $(document).on("click", "#add_post", function() {
                $("#add_post_form").slideDown(100);
                $("#add_post").hide();
            });
            $(document).on("click", "#cancel_post", function() {
                $("#add_post_form").slideUp(100);
                $("#add_post").show();
            });
            // ######### Start Add post form #########

            // ######### Start post like button #########
            $(document).on("click", ".post-btn.like-btn", function() {
                $(this).find(".far.fa-heart").toggle();
                $(this).find(".fas.fa-heart").toggle();
            });
            // ######### End post like button #########

            // ######### Start add coment form #########
            $(document).on("focus", ".comment-text-input textarea", function() {
                $(this).closest(".comment-inputs").find(".comment-btns").slideDown(100);
                $(this).attr("rows", "2")
            });
            $(document).on("click", ".cancel-comment", function() {
                $(this).closest(".comment-btns").slideUp(100);
                $(this).closest(".comment-inputs").find(".comment-text-input textarea").attr("rows", "1");
                $(this).closest("form").trigger("reset");
            });
            // ######### End add comment form #########

            // ######### Start Comments like buttons #########
            $(document).on("click", ".comment_like_button", function() {
                if ($(this).html() == "Like") {
                    $(this).html("Liked");
                    $(this).addClass("text-bold");
                } else {
                    $(this).html("Like")
                    $(this).removeClass("text-bold")
                }
            })
            // ######### End Comments like buttons #########

            //{{-- ############################# <Submit_Post_form> ############################# --}}
                $("#add_post_form").submit(function(event){
                    event.preventDefault();
                    var submitButton = $(this).find( 'button[type=submit], input[type=submit]');
                    submitButton.prop( 'disabled', true );
                    var buttonText = submitButton.text();
                    submitButton.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span>' );
                    $.ajax({
                        url: $(this).attr('action'),
                        type: 'post',
                        data: new FormData(this),
                        contentType: false,
                        processData: false,
                        success:function(Messages){
                            for (var key in Messages) {
                                if (key == "success"){//{{--if there is no error--}}
                                    toastr.success(Messages[key]);
                                    submitButton.prop( 'disabled', false );
                                    submitButton.html(buttonText);
                                    $("#closeLesson_additions_modal").click();
                                }else if (key == "error") {//{{--if there is a handeled error--}}
                                    toastr.error(Messages[key]);
                                    submitButton.prop( 'disabled', false );
                                    submitButton.html(buttonText);
                                }else {//{{--if there is another validation error or an unhandeled one--}}
                                    toastr.error(Messages[key]);
                                    submitButton.prop( 'disabled', false );
                                    submitButton.html(buttonText);
                                }
                            }
                        },
                        error: function(XMLHttpRequest, textStatus, errorThrown) {
                            toastr.error("Failed to complete the process.");
                            $( 'button[type=submit], input[type=submit]' ).prop( 'disabled', false );
                            $( 'button[type=submit], input[type=submit]' ).html(buttonText);
                        } 
                    })
                });
            //{{-- ############################# </Submit_Post_form> ############################# --}}







        })
    </script>
<script type="text/javascript" src="http://viima.github.io/jquery-comments/demo/js/jquery-comments.js"></script>
@endsection
