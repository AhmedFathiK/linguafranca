@extends('layouts.admin-master', ['jquery_ui'=> true, 'bs_switch' => true])
@section('css')
    <style>
        #tabs{
            background-color: transparent;
            border: none;
        }
        .card{
            margin: 0px;
        }
        .ui-tabs-vertical .ui-tabs-nav { padding: .2em .2em 0em .2em; float: left; width: 100%; margin-right: 1em; margin-bottom: 1em; }
        .ui-tabs-vertical .ui-tabs-nav li { clear: left; width: 100%; border-bottom-width: 1px !important; border-right-width: 0 !important; margin: 0 -1px .2em 0; }
        .ui-tabs-vertical .ui-tabs-nav li a { display:block; width: 100%; height: 100%;  }
        .ui-tabs-vertical .ui-tabs-nav li.ui-tabs-active { padding-bottom: 0; padding-right: .1em; border-right-width: 1px;margin-bottom: 0.2em; }
        .ui-tabs-vertical .ui-tabs-panel { padding: 0; float: right; width: 40em;}
    </style>
    <style>    
        .actionsIcons{
            width: 70px !important;
            max-width: 70px !important;
            padding: 5px !important;
        }
        .fa-stack{
            margin: 2px -3px;
            
        }
        .fa-stack .fas.fa-stack-1x{
            color: #363636;
        }
        .fa-stack .fas.fa-circle{
            color: rgb(148, 165, 182);
        }
        .fa-stack:hover .fas.fa-circle{
            color: lightslategray;
        }
        .fa-stack:hover .fas.fa-stack-1x{
            color: white;
        }
        td{
            text-align: center; 
        }
        .course_image{
            height:75px;
            width: 75px;
        }
        #image-preview{
            display: block;
            width: 100px;
            height: 100px;
        }
    </style>
@endsection

@section('page-header')
<div class="breadcrumb-header justify-content-between">
    <div class="my-auto">
        <div class="d-flex">
            <h4 class="content-title mb-0 my-auto">Settings</h4><span class="text-muted mt-1 tx-13 mx-2 mb-0">/ Site Settings</span>
        </div>
    </div>
    <div class="d-flex my-xl-auto right-content"></div>
</div>
@endsection

@section('content')
    <!-- Main content -->
    <div class="content-container">
        <div class="row" id="tabs">
            <div class="col-12 col-md-3">
                <div class="row">
                    <ul>
                        <li><a href="#general_settings">General Settings</a></li>
                        <li><a href="#fundamental_roles">Fundamental Roles</a></li>
                        <li><a href="#financials">Financials</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="col-12 col-md-9">
                <div class="row">
                    <div class="col-12" id="general_settings">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">General Settings</h3>
                            </div>
                            <!-- /.card-header -->
                            <div class="card-body table-responsive">
                                <form action="{{route('update.general.settings')}}" method="post">
                                    @method('patch')
                                    @csrf
                                    <div class="row">
                                        <div class="col-12 form-group">
                                            <label for="site_name">Site Name</label>
                                            <input id="site_name" name="site_name" type="text" value="{{$site_settings->name}}" class="form-control" required>
                                        </div>
                                        <div class="col-12 form-group">
                                            <label for="site_description">Site Description</label>
                                            <textarea id="site_description" name="site_description" rows="2" class="form-control">{{$site_settings->description}}</textarea>
                                        </div>
                                        <div class="col-12 form-group">
                                            <label for="allow_register">Allow Register?</label>
                                            @if($site_settings->allow_register == "1")
                                                <input id="allow_register" name="allow_register" type="checkbox" checked data-bootstrap-switch data-off-color="danger" data-on-color="success" data-on-text="Yes" data-off-text="No">                                    
                                            @else
                                                <input id="allow_register" name="allow_register" type="checkbox" data-bootstrap-switch data-off-color="danger" data-on-color="success" data-on-text="Yes" data-off-text="No">
                                            @endif
                                        </div>
                                        <div class="col-12 form-group">
                                            <input type="submit" value="Update" class="btn btn-primary btn-block">
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <!-- /.card-body -->
                        </div>
                        <!-- /.card -->
                    </div>
                    <div class="col-12" id="fundamental_roles">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Fundamental Roles</h3>
                            </div>
                            <!-- /.card-header -->
                            <div class="card-body table-responsive">
                                <form action="{{route('update.fundamental.roles')}}" method="post">
                                    @method('patch')
                                    @csrf
                                    <div class="row">
                                        <div class="col-12 form-group">
                                            <label for="instructors_role">Instructors Role</label>
                                            <select name="instructors_role" id="instructors_role" class="form-control" required>
                                                <option label="Select A Role"></option>
                                                @if($site_settings->instructors_role)
                                                    <option value="{{$site_settings->instructors_role->id}}" selected>{{$site_settings->instructors_role->name}}</option>
                                                @endif
                                            </select> 
                                        </div>
                                        <div class="col-12 form-group">
                                            <label for="students_role">Students Role</label>
                                            <select name="students_role" id="students_role" class="form-control" required>
                                                <option label="Select A Role"></option>
                                                @if($site_settings->students_role)
                                                    <option value="{{$site_settings->students_role->id}}" selected>{{$site_settings->students_role->name}}</option>
                                                @endif
                                            </select> 
                                        </div>
                                        <div class="col-12 form-group">
                                            <label for="sales_managers_role">Sales Managers Role</label>
                                            <select name="sales_managers_role" id="sales_managers_role" class="form-control" required>
                                                <option label="Select A Role"></option>
                                                @if($site_settings->sales_managers_role)
                                                    <option value="{{$site_settings->sales_managers_role->id}}" selected>{{$site_settings->sales_managers_role->name}}</option>
                                                @endif
                                            </select> 
                                        </div>
                                        <div class="col-12 form-group">
                                            <label for="sales_employees_role">Sales Employees Role</label>
                                            <select name="sales_employees_role" id="sales_employees_role" class="form-control" required>
                                                <option label="Select A Role"></option>
                                                @if($site_settings->sales_employees_role)
                                                    <option value="{{$site_settings->sales_employees_role->id}}" selected>{{$site_settings->sales_employees_role->name}}</option>
                                                @endif
                                            </select> 
                                        </div>
                                        <div class="col-12 form-group">
                                            <input type="submit" value="Update" class="btn btn-primary btn-block">
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <!-- /.card-body -->
                        </div>
                        <!-- /.card -->
                    </div>
                    <div class="col-12" id="financials">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Financials Settings</h3>
                            </div>
                            <!-- /.card-header -->
                            <div class="card-body table-responsive">
                                <form action="{{route('update.financials.settings')}}" method="post">
                                    @method('patch')
                                    @csrf
                                    <div class="row">
                                        <div class="col-12 form-group">
                                            <label for="group_change_price">Group Changing Cost</label>
                                            <input id="group_change_price" name="group_change_price" type="number" min="0" value="{{$site_settings->change_group_price}}" class="form-control" required>                                    
                                        </div>
                                        <div class="col-12 form-group">
                                            <label for="level_change_price">Level Changing Cost</label>
                                            <input id="level_change_price" name="level_change_price" type="number" min="0" value="{{$site_settings->change_level_price}}" class="form-control" required>                                    
                                        </div>
                                        <div class="col-12 form-group">
                                            <label for="student_day_postpone_price">Student Day Postpone Cost</label>
                                            <input id="student_day_postpone_price" step="any" name="student_day_postpone_price" type="number" min="0" value="{{$site_settings->day_postpone_price}}" class="form-control" required>                                    
                                        </div>
                                        <div class="col-12 form-group">
                                            <label for="change_course_branch_price">Change Course Branch Cost</label>
                                            <input id="change_course_branch_price" step="any" name="change_course_branch_price" type="number" min="0" value="{{$site_settings->change_course_branch_price}}" class="form-control" required>                                    
                                        </div>
                                        <div class="col-12 form-group">
                                            <label for="rejoin_course_price">Rejoin Courses Price</label>
                                            <input id="rejoin_course_price" step="any" name="rejoin_course_price" type="number" min="0" value="{{$site_settings->rejoin_course_price}}" class="form-control" required>                                    
                                        </div>
                                        <div class="col-12 form-group">
                                            <label for="currency_to_coins">1 Currency unit = ... Site Coins</label>
                                            <input id="currency_to_coins" name="currency_to_coins"  type="number" min="1" value="{{$site_settings->currency_to_coins}}" class="form-control" required>                                    
                                        </div>
                                        <div class="col-12 form-group">
                                            <input type="submit" value="Update" class="btn btn-primary btn-block">
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <!-- /.card-body -->
                        </div>
                        <!-- /.card -->
                    </div>
                </div>
            </div>
        </div>
    </div><!-- /.content-container -->
    <!-- /.content -->
@endsection
@section('js')
    <script>
        $(document).ready(function () {
            //{{--############################# <initialize_the_select2> #############################--}}
                $("#instructors_role, #students_role, #sales_employees_role, #sales_managers_role").select2({
                    theme: 'bootstrap4',
                    placeholder: "Select A Role",
                    allowClear: true,
                    ajax: {
                        url: function (params) {
                            if(params.term == null){
                                return "{{route('view.roles.ajax')}}" + "/undefined";
                            }else{
                                var term = params.term.trim();
                                if(term == ""){
                                    return "{{route('view.roles.ajax')}}" + "/undefined";
                                }else{
                                    return "{{route('view.roles.ajax')}}" + "/" + term;
                                }
                            }
                            
                        },
                        type:"post",
                        data:{"_token":"{{csrf_token()}}"},
                        processResults:function(response){
                            return {results: response}
                        },
                        delay:250
                    }
                });
            //{{--############################# </initialize_the_select2> #############################--}}

            //{{--############################# <submit_user_data> #############################--}}
                $("form").submit(function(e){
                    e.preventDefault();
                    var submitButton = $(this).find( 'button[type=submit], input[type=submit]');
                    var formData = new FormData(this);
                    /* {{--change the text of the submit button--}} */
                    submitButton.prop( 'disabled', true );
                    var buttonText = submitButton.text();
                    submitButton.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span>' );
                    //{{--submit user data--}}
                    $.ajax({
                        url: $(this).attr('action'),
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
                            toastr.error("Failed to update the settings.");
                            submitButton.prop( 'disabled', false );
                            submitButton.html(buttonText);
                        }

                    });
                });
            //{{--############################# </submit_user_data> #############################--}}

            //{{--############################# <initialize_tabs> #############################--}}
                $( "#tabs" ).tabs().addClass( "ui-tabs-vertical ui-helper-clearfix" );
                $( "#tabs li" ).removeClass( "ui-corner-top" ).addClass( "ui-corner-left" );
            //{{--############################# </initialize_tabs> #############################--}}
        });
    </script>
@endsection
{{-- @section('body-classes',
'dark-mode => this is to activate dark mode
layout-navbar-fixed => this is to make the upper navbar fixed
sidebar-mini-xs => this is to prevent the sidebar from hiding on small screens
',) --}}
{{--
<!-- sidebar options -->
@section('sidebar-classes',
'
nav-child-indent => this puts indentation to a child <li> in the sidebar, however,
    if collapse is enebled so this is useless as it gets reset every collapse.
    nav-flat => These two classes make different background-colors to the children
<li></li>
nav-legacy
',)
<!-- /.sidebar options -->
--}}
