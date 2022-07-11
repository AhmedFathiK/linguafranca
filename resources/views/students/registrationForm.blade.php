<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Top Notch Academy - Registration Form</title>
    <!-- Favicon -->
    <link rel="icon" href="{{ URL::asset('public/assets/img/brand/favicon.png') }}" type="image/x-icon" />
    <!-- Icons css -->
    <link href="{{ URL::asset('public/assets/css/icons.css') }}" rel="stylesheet">

    <!--- Style css -->
    <link href="{{ URL::asset('public/assets/css-rtl/style.css') }}" rel="stylesheet">
    <link href="{{ URL::asset('public/assets/css-rtl/boxed.css') }}" rel="stylesheet">
    <link href="{{ URL::asset('public/assets/css-rtl/dark-boxed.css') }}" rel="stylesheet">
    <!--- Dark-mode css -->
    <link href="{{ URL::asset('public/assets/css-rtl/style-dark.css') }}" rel="stylesheet">
    <!---Skinmodes css-->
    <link href="{{ URL::asset('public/assets/css-rtl/skin-modes.css') }}" rel="stylesheet">

    <!--  Custom Scroll bar-->
    <link href="{{ URL::asset('public/assets/plugins/mscrollbar/jquery.mCustomScrollbar.css') }}" rel="stylesheet" />

    <!-- Select2 css -->
    <link href="{{ URL::asset('public/assets/plugins/select2/css/select2.min.css') }}" rel="stylesheet">
    <link href="{{ URL::asset('public/assets/plugins/select2/css/select2-bootstrap4.min.css') }}" rel="stylesheet">

    <!-- Global Css Styling -->
    <link href="{{ URL::asset('public/assets/global-css/global-style.css') }}" rel="stylesheet" />
</head>

<body class="hold-transition pb-5">
    <div class="container-fluid mt-3" id="container" dir="rtl">
        <div class="row">
            <div class="col-lg-12 col-md-12">
                <div class="card">
                    <div class="card-body">
                        <div class="main-content-label mg-b-5">
                            <h3>
                                أهلا بك في Top Notch Academy. معانا هتقدر تسجل في منح هتدرس فيها اللغات وتتأهل لسوق
                                العمل. وكمان تقدر تختار طريقة الدراسة عن طريق الفروع أو اونلاين من خلال برنامج Zoom
                                وكأنك في الفصل بالضبط.
                            </h3>
                        </div>
                        <div id="personal_information">
                            <h3>من فضلك ادخل بياناتك</h3>
                            <section>
                                <div class="row row-sm ">
                                    <div class="col-md-5 col-lg-4">
                                        <label class="form-control-label">الاسم الأول: <span
                                                class="tx-danger">*</span></label>
                                        <input class="form-control" id="firstname" name="firstname"
                                            placeholder="أدخل اسمك الأول" required type="text"
                                            data-parsley-required-message="من فضلك أدخل اسمك الأول">
                                    </div>
                                    <div class="col-md-5 col-lg-4 mg-t-20 mg-md-t-0">
                                        <label class="form-control-label"> اسم العائلة: <span
                                                class="tx-danger">*</span></label>
                                        <input class="form-control" id="lastname" name="lastname"
                                            placeholder="أدخل باقي اسمك الرباعي" required type="text"
                                            data-parsley-required-message="من فضلك أدخل باقي اسمك الرباعي">
                                    </div>
                                    <div class="col-md-5 col-lg-4 mg-t-20 mg-md-t-0">
                                        <label class="form-control-label"> موبايل 1: <span
                                                class="tx-danger">*</span></label>
                                        <input class="form-control" id="phone1"
                                            data-parsley-required-message="رقم الهاتف المحمول غير صحيح"
                                            data-parsley-pattern-message="رقم الهاتف المحمول غير صحيح"
                                            data-parsley-pattern="^01[0125][0-9]{8}$" name="phone1"
                                            placeholder="أدخل رقم هاتفك الأساسي" required type="tel" maxlength="11">
                                    </div>
                                    <div class="col-md-5 col-lg-4 mg-t-20 mg-md-t-0">
                                        <label class="form-control-label"> موبايل 2:</label>
                                        <input class="form-control" id="phone2" name="phone2"
                                            data-parsley-pattern-message="رقم الهاتف المحمول غير صحيح"
                                            data-parsley-pattern="^01[0125][0-9]{8}$" placeholder="أدخل رقم هاتف أخر"
                                            type="tel" maxlength="11">
                                    </div>
                                    <div class="col-md-5 col-lg-4 mg-t-20 mg-md-t-0">
                                        <label class="form-control-label">الفرع: <span
                                                class="tx-danger">*</span></label>
                                        <select id="branch" name="branch" class="form-control"  data-parsley-required-message="من فضلك إختر الفرع المطلوب الدراسة به"  required>
                                            <option label="-اختر الفرع-"></option>
                                            @foreach ($branches as $branch)
                                                <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </section>
                            <h3>Billing Information</h3>
                            <section>
                                <p>Wonderful transition effects.</p>
                                <div class="form-group wd-xs-300">
                                    <label class="form-control-label">Email: <span class="tx-danger">*</span></label>
                                    <input class="form-control" id="email" name="email"
                                        placeholder="Enter email address" required="" type="email">
                                </div>
                            </section>
                            <h3>Payment Details</h3>
                            <section>
                                <div class="form-group">
                                    <label class="form-label">CardHolder Name</label>
                                    <input type="text" class="form-control" id="name11" placeholder="First Name">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Card number</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" placeholder="Search for...">
                                        <span class="input-group-append">
                                            <button class="btn btn-info" type="button"><i
                                                    class="fab fa-cc-visa"></i> &nbsp; <i class="fab fa-cc-amex"></i>
                                                &nbsp;
                                                <i class="fab fa-cc-mastercard"></i></button>
                                        </span>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-8">
                                        <div class="form-group mb-sm-0">
                                            <label class="form-label">Expiration</label>
                                            <div class="input-group">
                                                <input type="number" class="form-control" placeholder="MM"
                                                    name="expiremonth">
                                                <input type="number" class="form-control" placeholder="YY"
                                                    name="expireyear">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-4 ">
                                        <div class="form-group mb-0">
                                            <label class="form-label">CVV <i
                                                    class="fa fa-question-circle"></i></label>
                                            <input type="number" class="form-control" required="">
                                        </div>
                                    </div>
                                </div>
                            </section>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- JQuery min js -->
    <script src="{{ URL::asset('public/assets/plugins/jquery/jquery.min.js') }}"></script>
    <!-- Bootstrap Bundle js -->
    <script src="{{ URL::asset('public/assets/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    <!--Internal  Select2 js -->
    <script src="{{ URL::asset('public/assets/plugins/select2/js/select2.min.js') }}"></script>
    <!-- Internal Jquery.steps js -->
    <script src="{{ URL::asset('public/assets/plugins/jquery-steps/jquery.steps.min.js') }}"></script>
    <script src="{{ URL::asset('public/assets/plugins/parsleyjs/parsley.min.js') }}"></script>
    <!--Internal  Form-wizard js -->
    <script src="{{ URL::asset('public/assets/js/registration-form-wizard.js') }}"></script>

</body>

</html>
