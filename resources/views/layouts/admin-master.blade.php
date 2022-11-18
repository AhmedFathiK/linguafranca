@php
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
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="Description" content="Bootstrap Responsive Admin Web Dashboard HTML5 Template">
    <meta name="Author" content="Spruko Technologies Private Limited">
    <meta name="Keywords"
        content="admin,admin dashboard,admin dashboard template,admin panel template,admin template,admin theme,bootstrap 4 admin template,bootstrap 4 dashboard,bootstrap admin,bootstrap admin dashboard,bootstrap admin panel,bootstrap admin template,bootstrap admin theme,bootstrap dashboard,bootstrap form template,bootstrap panel,bootstrap ui kit,dashboard bootstrap 4,dashboard design,dashboard html,dashboard template,dashboard ui kit,envato templates,flat ui,html,html and css templates,html dashboard template,html5,jquery html,premium,premium quality,sidebar bootstrap 4,template admin bootstrap 4" />
    @include('layouts.head')
</head>

<body class="main-body app sidebar-mini leftmenu-dark boxed">
    <!-- Loader -->
    <div id="global-loader">
        <img src="{{ URL::asset('public/assets/img/loader.svg') }}" class="loader-img" alt="Loader">
    </div>
    <!-- /Loader -->
    <div class="page">
        <x-CP.Main.Sidebar />
        <!-- main-content -->
        <div class="main-content app-content">
            <x-CP.Main.MainHeader />
            {{-- @if (App::isLocale('ar'))
                @include('layouts.main-header-rtl')
            @else
                @include('layouts.main-header')
            @endif --}}
            <!-- container -->
            <div class="container-fluid">
                @yield('page-header')
                @yield('content')
            </div>
            <!-- Container closed -->
        </div>
        @if (App::isLocale('ar'))
            @include('layouts.sidebar-rtl')
        @else
            @include('layouts.sidebar')
        @endif
        @include('layouts.models')
        @include('layouts.footer')
        @include('layouts.footer-scripts')
        <script>
            $(document).ready(function () {
                //load notifications on page load
                $.ajax({
                    url:"{{route('get.notifications.ajax', ['action'=> 'recent'])}}",
                    type:"post",
                    data:{
                        "_token": '{{csrf_token()}}'
                    },
                    success:function(items){
                        appendNotifications(items);
                    } ,
                    error: function(XMLHttpRequest, textStatus, errorThrown) {
                        toastr.error("Failed to load notifications.");
                        $( 'button[type=submit], input[type=submit]' ).prop( 'disabled', false );
                        $( 'button[type=submit], input[type=submit]' ).html("Update" );
                    } 
                })

                //view notifications
                $(".main-header-notification .nav-link").click(function () {
                    if($(this).closest(".main-header-notification").hasClass("show")){                        
                        $.ajax({
                            url:"{{route('get.notifications.ajax', ['action'=> 'set_as_viewed'])}}",
                            type:"post",
                            data:{
                                "_token": '{{csrf_token()}}',
                                "last_fetched_notification_id": last_notification_id
                            },
                            success:function(items){
                                appendNotifications(items);
                                $("#unviewed_notifications_pulse").hide();
                            } ,
                            error: function(XMLHttpRequest, textStatus, errorThrown) {
                                toastr.error("Failed to load notifications.");
                                $( 'button[type=submit], input[type=submit]' ).prop( 'disabled', false );
                                $( 'button[type=submit], input[type=submit]' ).html("Update" );
                            } 
                        })
                    }
                });

                function load_unseen_notification() {
                    $.ajax({
                        url:"{{route('get.notifications.ajax', ['action' => 'unviewed'])}}",
                        type:"post",
                        data:{
                            "_token": '{{csrf_token()}}',
                            "last_fetched_notification_id": last_notification_id
                        },
                        success:function(response){
                            appendNotifications(response['notifications']);
                        } ,
                        error: function(XMLHttpRequest, textStatus, errorThrown) {
                            toastr.error("Failed to load notifications.");
                            $( 'button[type=submit], input[type=submit]' ).prop( 'disabled', false );
                            $( 'button[type=submit], input[type=submit]' ).html("Update" );
                        } 
                    });
                }

                var last_notification_id = 0;
                function appendNotifications(items) {
                    for (var key in items) {
                        var item = "";
                        var unread = "";
                        var item_id = items[key]["id"];
                        last_notification_id = item_id;
                        var link = items[key]["data"]["link"];
                        var sender_id = items[key]['sender_id'];
                        var sender_avatar = items[key]['sender']['avatar'];
                        var msg = items[key]["data"]['msg'];
                        var time_elabsed = items[key]["time_elapsed"];
                        if (items[key]["unread"] == 1){
                            unread = "unread";
                        }
                        if (!items[key]["viewed"]){
                            $("#unviewed_notifications_pulse").show();
                        }
                        item = "" + 
                        "<a class='d-flex p-3 border-bottom notification-item " + unread + "' href='" + link + "' data-item='" + item_id + "'>";
                                if(sender_id == 0){
                                    item += '<div class="notifyimg bg-primary">'+
                                        '<i class="fas fa-robot text-white"></i>'+
                                    '</div>';
                                }else{
                                    item += '<div class="notifyimg img bg-primary">'+
                                        '<img  src="' + sender_avatar +'" alt="">'+
                                    '</div>'
                                }
                                item += '<div class="ml-3">'+
                                    '<h5 class="notification-label mb-1">' + msg + '</h5>'+
                                    '<div class="notification-subtext"> ' + time_elabsed + '</div>'+
                                '</div>'+
                                '<div class="ml-auto" >'+
                                    '<i class="las la-angle-right text-right text-muted"></i>'+
                                '</div>'+
                        '</a>';
                        $(".main-notification-list").prepend(item);
                    }
                }

                //check for new notifications every 5 seconds
                /* setInterval(function(){
                    load_unseen_notification();
                }, 5000); */
            });
        </script>
    </div>
</body>

</html>