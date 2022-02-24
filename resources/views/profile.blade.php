@extends('layouts.student-master', ['tinymce' => true])
@section('css')

@endsection

@section('page-header')
    <!-- breadcrumb -->
    <div class="breadcrumb-header justify-content-between">
        <div class="my-auto">
            <div class="d-flex">
                <h4 class="content-title mb-0 my-auto">User</h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/ Profile</span>
            </div>
        </div>
        <div class="d-flex my-xl-auto right-content">
            
        </div>
    </div>
    <!-- breadcrumb -->
@endsection

@section('content')
    <!-- Main content -->
    <div class="content-container">
        <!-- row -->
        <div class="row row-sm">
            <div class="col-lg-4">
                <div class="card mg-b-20">
                    <div class="card-body">
                        <div class="pl-0">
                            <div class="main-profile-overview">
                                
                                <div class="main-img-user profile-user">
                                    <img alt="" src="{{ URL::asset($user->avatar) }}">

                                    @if($hasAbility["edit_users"] or auth()->id() == $user->id)
                                        <a class="fas fa-camera profile-edit" data-toggle="modal" data-target="#change_picture_modal" href="javascript:void(0)"></a>
                                    @endif
                                </div>
                                <div class="d-flex justify-content-between mg-b-20">
                                    <div>
                                        <h5 class="main-profile-name">{{$user->fullname}}</h5>
                                        <p class="main-profile-name-text">{{$user->role->name}}</p>
                                    </div>
                                </div>
                                {{-- <h6>Bio</h6>
                                <div class="main-profile-bio">
                                    pleasure rationally encounter but because pursue consequences that are extremely
                                    painful.occur in which toil and pain can procure him some great pleasure.. <a
                                        href="">More</a>
                                </div><!-- main-profile-bio -->
                                <div class="row">
                                    <div class="col-md-4 col mb20">
                                        <h5>947</h5>
                                        <h6 class="text-small text-muted mb-0">Followers</h6>
                                    </div>
                                    <div class="col-md-4 col mb20">
                                        <h5>583</h5>
                                        <h6 class="text-small text-muted mb-0">Tweets</h6>
                                    </div>
                                    <div class="col-md-4 col mb20">
                                        <h5>48</h5>
                                        <h6 class="text-small text-muted mb-0">Posts</h6>
                                    </div>
                                </div>--}}
                                @if ($user->facebook_link or $user->twitter_link or $user->linkedin_link)
                                    <hr class="mg-y-30">
                                    <label class="main-content-label tx-13 mg-b-20">Social</label>
                                    <div class="main-profile-social-list">
                                        @if($user->facebook_link)
                                        <div class="media">
                                            <div class="media-icon bg-primary-transparent text-primary">
                                                <i class="icon ion-logo-facebook"></i>
                                            </div>
                                            <div class="media-body">
                                                <span>Facebook</span> <a href="{{$user->facebook_link}}">{{$user->facebook_link}}</a>
                                            </div>
                                        </div>
                                        @endif
                                        @if($user->twitter_link)
                                        <div class="media">
                                            <div class="media-icon bg-success-transparent text-success">
                                                <i class="icon ion-logo-twitter"></i>
                                            </div>
                                            <div class="media-body">
                                                <span>Twitter</span> <a href="{{$user->twitter_link}}">{{$user->twitter_link}}</a>
                                            </div>
                                        </div>
                                        @endif
                                        @if($user->linkedin_link)
                                        <div class="media">
                                            <div class="media-icon bg-info-transparent text-info">
                                                <i class="icon ion-logo-linkedin"></i>
                                            </div>
                                            <div class="media-body">
                                                <span>Linkedin</span> <a href="{{$user->linkedin_link}}">{{$user->linkedin_link}}</a>
                                            </div>
                                        </div>
                                        @endif
                                    </div>
                                @endif
                                

                                {{-- <hr class="mg-y-30">
                                <h6>Skills</h6>
                                <div class="skill-bar mb-4 clearfix mt-3">
                                    <span>HTML5 / CSS3</span>
                                    <div class="progress mt-2">
                                        <div class="progress-bar bg-primary-gradient" role="progressbar" aria-valuenow="85"
                                            aria-valuemin="0" aria-valuemax="100" style="width: 85%"></div>
                                    </div>
                                </div>
                                <!--skill bar-->
                                <div class="skill-bar mb-4 clearfix">
                                    <span>Javascript</span>
                                    <div class="progress mt-2">
                                        <div class="progress-bar bg-danger-gradient" role="progressbar" aria-valuenow="85"
                                            aria-valuemin="0" aria-valuemax="100" style="width: 89%"></div>
                                    </div>
                                </div>
                                <!--skill bar-->
                                <div class="skill-bar mb-4 clearfix">
                                    <span>Bootstrap</span>
                                    <div class="progress mt-2">
                                        <div class="progress-bar bg-success-gradient" role="progressbar" aria-valuenow="85"
                                            aria-valuemin="0" aria-valuemax="100" style="width: 80%"></div>
                                    </div>
                                </div>
                                <!--skill bar-->
                                <div class="skill-bar clearfix">
                                    <span>Coffee</span>
                                    <div class="progress mt-2">
                                        <div class="progress-bar bg-info-gradient" role="progressbar" aria-valuenow="85"
                                            aria-valuemin="0" aria-valuemax="100" style="width: 95%"></div>
                                    </div>
                                </div>
                                <!--skill bar--> --}}
                            </div><!-- main-profile-overview -->
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-8">
                {{-- <div class="row row-sm">
                    <div class="col-sm-12 col-xl-4 col-lg-12 col-md-12">
                        <div class="card ">
                            <div class="card-body">
                                <div class="counter-status d-flex md-mb-0">
                                    <div class="counter-icon bg-primary-transparent">
                                        <i class="icon-layers text-primary"></i>
                                    </div>
                                    <div class="mr-auto">
                                        <h5 class="tx-13">Orders</h5>
                                        <h2 class="mb-0 tx-22 mb-1 mt-1">1,587</h2>
                                        <p class="text-muted mb-0 tx-11"><i
                                                class="si si-arrow-up-circle text-success mr-1"></i>increase</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-12 col-xl-4 col-lg-12 col-md-12">
                        <div class="card ">
                            <div class="card-body">
                                <div class="counter-status d-flex md-mb-0">
                                    <div class="counter-icon bg-danger-transparent">
                                        <i class="icon-paypal text-danger"></i>
                                    </div>
                                    <div class="mr-auto">
                                        <h5 class="tx-13">Revenue</h5>
                                        <h2 class="mb-0 tx-22 mb-1 mt-1">46,782</h2>
                                        <p class="text-muted mb-0 tx-11"><i
                                                class="si si-arrow-up-circle text-success mr-1"></i>increase</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-12 col-xl-4 col-lg-12 col-md-12">
                        <div class="card ">
                            <div class="card-body">
                                <div class="counter-status d-flex md-mb-0">
                                    <div class="counter-icon bg-success-transparent">
                                        <i class="icon-rocket text-success"></i>
                                    </div>
                                    <div class="mr-auto">
                                        <h5 class="tx-13">Product sold</h5>
                                        <h2 class="mb-0 tx-22 mb-1 mt-1">1,890</h2>
                                        <p class="text-muted mb-0 tx-11"><i
                                                class="si si-arrow-up-circle text-success mr-1"></i>increase</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                 --}}
                <div class="card">
                    <div class="card-body">
                        <div class="tabs-menu ">
                            <!-- Tabs -->
                            <ul class="nav nav-tabs profile navtab-custom panel-tabs">
                                <li class="">
                                    <a href="#home" data-toggle="tab" aria-expanded="true" class="active"> <span class="visible-xs"><i
                                                class="las la-user-circle tx-16 mr-1"></i></span> <span
                                            class="hidden-xs">ABOUT ME</span> </a>
                                </li>
                                @if($hasAbility["edit_users"] or auth()->id() == $user->id)
                                    <li class="">
                                        <a href="#settings" data-toggle="tab" aria-expanded="false"> <span
                                                class="visible-xs"><i class="las la-cog tx-16 mr-1"></i></span> <span
                                                class="hidden-xs">SETTINGS</span> </a>
                                    </li>
                                @endif
                            </ul>
                        </div>
                        <div class="tab-content border-left border-bottom border-right border-top-0 p-4">
                            <div class="tab-pane active" id="home">
                                {!!safeHtml($user->bio)!!}
                            </div>
                            
                            <div class="tab-pane" id="settings">
                                <form role="form" id="update_profile_form" action="{{route('site.update.user.profile', ['user' => $user->id])}}" method="post">
                                    @method('PATCH')
                                    @csrf
                                    <div class="form-group">
                                        <label for="Password">Password</label>
                                        <input name="password" type="password" placeholder="Enter your Password" id="Password"
                                            class="form-control">
                                    </div>
                                    <div class="form-group">
                                        <label for="RePassword">Re-Password</label>
                                        <input name="password_confirmation" type="password" placeholder="Re-enter your Password" id="RePassword"
                                            class="form-control">
                                    </div>
                                    
                                    <div class="mb-4 main-content-label">Social Info</div>
									<div class="form-group ">
										<div class="row">
											<div class="col-md-3">
												<label class="form-label">Twitter</label>
											</div>
											<div class="col-md-9">
												<input name="twitter_link" type="text" class="form-control"  placeholder="twitter" value="{{$user->twitter_link}}">
											</div>
										</div>
									</div>
									<div class="form-group ">
										<div class="row">
											<div class="col-md-3">
												<label class="form-label">Facebook</label>
											</div>
											<div class="col-md-9">
												<input name="facebook_link" type="text" class="form-control"  placeholder="facebook" value="{{$user->facebook_link}}">
											</div>
										</div>
									</div>
									<div class="form-group ">
										<div class="row">
											<div class="col-md-3">
												<label class="form-label">Linked in</label>
											</div>
											<div class="col-md-9">
												<input name="linkedin_link" type="text" class="form-control"  placeholder="linkedin" value="{{$user->linkedin_link}}">
											</div>
										</div>
									</div>
                                    <div class="form-group">
                                        <label for="AboutMe">About Me</label>
                                        <textarea name="bio" id="AboutMe"
                                            class="form-control editor">{{$user->bio}}</textarea>
                                    </div>
                                    <button class="btn btn-primary waves-effect waves-light w-md"
                                        type="submit">Save</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- row closed -->
        <div class="modal fade" id="change_picture_modal" tabindex="-1" role="dialog" aria-hidden="true">
            <form  id="group" action="{{route('site.update.user.profile.picture', ['user' => $user->id])}}" method="post">
                @method('POST')
                @csrf
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="changePictureModalLabel">Update Your Profile Picture</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="container-fluid">
                                <div class="row">
                                    
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button id="closeModal" type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                            <button id="group_submit" type="submit" class="btn btn-success" onclick="">Update</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div><!-- /.container-fluid -->
    <!-- /.content -->
@endsection

@section('js')
<x-Editors.Tinymce mode="basic" />
    <script>
        $(document).ready(function() {
            //{{--############################# <submit_profile_data> #############################--}}
                $("#update_profile_form").submit(function(e){
                    e.preventDefault();
                    var submitButton = $(this).find( 'button[type=submit], input[type=submit]');
                    var formData = new FormData(this);
                    /* {{--change the text of the submit button--}} */
                    submitButton.prop( 'disabled', true );
                    var buttonText = submitButton.text();
                    submitButton.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span>' );
                    //{{--submit data--}}
                    
                    $.ajax({
                        url: "{{route('site.update.user.profile', ['user' => $user->id])}}",
                        type: "post",
                        data: formData,
                        contentType:false,
                        processData:false,
                        success: function (Messages) {
                            
                            for (var key in Messages) {
                                
                                if (key == "success"){//{{--if there is no error--}}
                                    toastr.success(Messages[key]);
                                    submitButton.prop( 'disabled', false );
                                    submitButton.html(buttonText);
                                    $("#closeModal").click();
                                    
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
                        error:function (Messages) {
                            toastr.error("Failed to complete the process.");
                            submitButton.prop( 'disabled', false );
                            submitButton.html(buttonText);
                        }

                    });
                });

                    $('#addAndEditModal').on('show.bs.modal', function(event) {
                        var button  = $(event.relatedTarget) // Button that triggered the modal
                        var process = button.data('process') // Extract info from data-* attributes
                        var voucher_id = button.data('voucherid'); // Extract info from data-* attributes
                        var row =   table.row( button.closest("tr") );
                        var row_data =   row.data();
                        // If necessary, you could initiate an AJAX request here (and then do the updating in a callback).
                        // Update the modal's content. We'll use jQuery here, but you could use a data binding library or other methods instead.
                        var modal = $(this)
                        var row = $("#voucher_" + voucher_id);
                        if (process == "new"){
                            $("#code").val("");
                            $("#code").prop("readonly", false);
                            $(".voucher-type-col").hide();
                            $("#discount").val(0);
                            $("#voucher_type").val(null).trigger("change");
                            $("#courses").html('').trigger("change");
                            $("#addAndEditVoucherForm").attr("action", "/admincp/vouchers");
                            $("#addAndEditVoucherForm").find('input[name="_method"]').val("POST");
                            $("#AddAndEditModalSubmitBtn").html("Create");
                        }else if(process == "edit"){
                            $(".voucher-type-col").hide();
                            $(".voucher-type-col input").removeAttr("required");
                            $("#code").val(row_data["code"]);
                            $("#code").prop("readonly", true);
                            $("#discount").val(row_data["discount"]);
                            $("#voucher_type").val(row_data["type"]).trigger("change");
                            $("#max_usage").val(row_data["max_usage"]);
                            $("#student").val(null).trigger("change");
                            $("#expiry_date").datetimepicker('date', moment(row_data["expiry_date"], "YYYY-MM-DD HH:mm"));
                            $("#courses").append('<option value="' + row_data["course"]["id"] + '" selected> ' + row_data["course"]["name"] + '</option>').trigger("change");
                            $("#addAndEditVoucherForm").attr("action", "/admincp/vouchers/" + row_data["id"]);
                            
                            $("#addAndEditVoucherForm").find('input[name="_method"]').val("Patch");
                            $("#AddAndEditModalSubmitBtn").html("Update");


                            switch (row_data["type"]) {
                                case "max_usage":
                                    $("#max_usage_col").show(); 
                                    $("#max_usage").attr("required", "required");
                                    
                                break;
                                case "student":
                                    $("#student_col").show(); 
                                    $("#student_col input").attr("required", "required");
                                    $("#student").html('<option value="' + row_data["targeted_user"]['id'] +'" selected>'+ row_data["targeted_user"]['fullname'] +'</option>').trigger("change");
                                    $("#student").trigger("change");
                                break;
                                case "expiry_date":
                                    $("#expiry_date_col").show(); 
                                    $("#expiry_date_col input").attr("required", "required"); 
                                break;
                            }
                        }
                        
                        
                        
                    })
                //{{--############################# </submit_profile_data> #############################--}}
        });
    </script>
@endsection
{{-- @section('body-classes',
    'dark-mode => this is to activate dark mode
layout-navbar-fixed => this is to make the upper navbar fixed
sidebar-mini-xs => this is to prevent the sidebar from hiding on small screens
',) --}}
{{-- <!-- sidebar options -->
@section('sidebar-classes',
    '
nav-child-indent => this puts indentation to a child <li> in the sidebar, however,
    if collapse is enebled so this is useless as it gets reset every collapse.
    nav-flat => These two classes make different background-colors to the children
<li></li>
nav-legacy
',)
<!-- /.sidebar options --> --}}
