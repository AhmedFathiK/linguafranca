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
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Top Notch Academy - Registration Form</title>

    @include('layouts.head')
    <style>
        .steps .title {
            padding: 5px;
        }
    </style>

</head>

<body class="hold-transition pb-5">
    <div class="container-fluid mt-3" id="container" dir="rtl">
        <div class="row">
            <div class="col-lg-12 col-md-12">
                <div class="card">
                    <div class="card-body">
                        <div class="main-content-label mg-b-5">
                            <h3>
                                أهلاً بك في Top Notch Academy. معانا هتقدر تسجل في منح هتدرس فيها اللغات وتتأهل لسوق
                                العمل. وكمان تقدر تختار طريقة الدراسة عن طريق الفرع أو أونلاين من خلال برنامج Zoom
                                وكأنك في الفصل بالضبط.
                            </h3>
                        </div>
                        <form id="form" method="POST" action="{{ route('register.new.lead') }}">
                            @csrf
                            <div id="personal_information">
                                <h3>من فضلك ادخل بياناتك</h3>
                                <section>
                                    <div class="row row-sm ">
                                        <div class="d-none d-lg-block col-lg-3"></div>
                                        <div class="col-lg-4 offset-lg-5 mg-t-20">
                                            <label class="form-control-label">الاسم الأول: <span
                                                    class="tx-danger">*</span></label>
                                            <input class="form-control" id="firstname" name="first_name"
                                                placeholder="أدخل اسمك الأول" required type="text"
                                                data-parsley-required-message="من فضلك أدخل اسمك الأول">
                                        </div>
                                        <div class="d-none d-lg-block col-lg-3"></div>
                                        <div class="col-lg-4 offset-lg-5 mg-t-20">
                                            <label class="form-control-label"> اسم العائلة: <span
                                                    class="tx-danger">*</span></label>
                                            <input class="form-control" id="lastname" name="surname"
                                                placeholder="أدخل باقي اسمك الرباعي" required type="text"
                                                data-parsley-required-message="من فضلك أدخل باقي اسمك الرباعي">
                                        </div>
                                        <div class="d-none d-lg-block col-lg-3"></div>
                                        <div class="col-lg-4 offset-lg-5 mg-t-20">
                                            <label class="form-control-label">رقم هاتف التواصل الأساسي: <span
                                                    class="tx-danger">*</span></label>
                                            <input class="form-control" id="phone1"
                                                data-parsley-required-message="يرجى إدخال رقم التواصل الأساسي"
                                                data-parsley-pattern-message="رقم الهاتف المحمول غير صحيح"
                                                data-parsley-pattern="^01[0125][0-9]{8}$" name="phone1"
                                                placeholder="أدخل رقم هاتفك الأساسي" required type="tel"
                                                maxlength="11">
                                        </div>
                                        <div class="d-none d-lg-block col-lg-3"></div>
                                        <div class="col-lg-4 offset-lg-5 mg-t-20">
                                            <label class="form-control-label"> رقم بديل للتواصل:</label>
                                            <input class="form-control" id="phone2" name="phone2"
                                                data-parsley-pattern-message="رقم الهاتف المحمول غير صحيح"
                                                data-parsley-pattern="^01[0125][0-9]{8}$"
                                                placeholder="أدخل رقم بديل للتواصل في حالة كان الرقم الأول غير متاح (إختياري)"
                                                type="tel" maxlength="11">
                                        </div>
                                        <div class="d-none d-lg-block col-lg-3"></div>
                                        <div class="col-lg-4 offset-lg-5 mg-t-20">
                                            <label class="form-control-label">الكورسات المطلوب الإستعلام عنها: <span
                                                    class="tx-danger">*</span></label>
                                            <select name="courses[]" id="courses" class="form-control" required
                                                multiple
                                                data-parsley-required-message="من فضلك إختر الكورسات المطلوب الإستعلام عنها">
                                                @foreach ($courses as $course)
                                                    <option value="{{ $course->id }}">{{ $course->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="d-none d-lg-block col-lg-3"></div>
                                        <div class="col-lg-4 offset-lg-5 mg-t-20">
                                            <label class="form-control-label"> الفئة<span
                                                    class="tx-danger">*</span></label>
                                            <select name="category" id="category" class="form-control" required
                                                data-parsley-required-message="من فضلك إختر الفئة">
                                                <option value="1">إعلانات</option>
                                                <option value="2">قوائم أرقام</option>
                                            </select>
                                        </div>
                                    </div>
                                </section>

                                <h3>بيانات إضافية</h3>
                                <section>
                                    <div class="row row-sm ">
                                        <div class="d-none d-lg-block col-lg-3"></div>
                                        <div class="col-lg-4 offset-lg-5 mg-t-20">
                                            <label class="form-control-label"> المحافظة:</label>
                                            <input class="form-control" id="address" name="address"
                                                placeholder="أدخل المحافظة والمنطقة" type="text">
                                        </div>
                                        <div class="d-none d-lg-block col-lg-3"></div>
                                        <div class="col-lg-4 offset-lg-5 mg-t-20">
                                            <label class="form-control-label"> الجامعة / المرحلة الدراسية :</label>
                                            <input class="form-control" id="university" name="university"
                                                placeholder="اسم الجامعة الملتحق بها." type="text">
                                        </div>
                                        <div class="d-none d-lg-block col-lg-3"></div>
                                        <div class="col-lg-4 offset-lg-5 mg-t-20">
                                            <label class="form-control-label"> الكلية / المدرسة :</label>
                                            <input class="form-control" id="faculty" name="faculty"
                                                placeholder="اسم الجامعة الملتحق بها." type="text">
                                        </div>
                                    </div>
                                </section>

                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('layouts.footer-scripts')

    <script src="{{ URL::asset('public/assets/plugins/jquery-steps/jquery.steps.min.js') }}"></script>
    <script src="{{ URL::asset('public/assets/plugins/parsleyjs/parsley.min.js') }}"></script>

    <!--Internal  Form-wizard js -->
    <script src="{{ URL::asset('public/assets/js/registration-form-wizard.js') }}"></script>

    <script>
        $(document).ready(function() {

            $("#courses").select2({
                dir: "rtl",
                theme: 'bootstrap4',
                placeholder: "إختر كورس",
            });

            $("#form").submit(function(e) {
                e.preventDefault();
                var formData = new FormData(this);
                toggleFinish(false);
                $.ajax({
                    url: $(this).attr('action'),
                    type: "post",
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(Messages) {
                        for (var key in Messages) {
                            if (key == "success") { //{{-- if there is no error --}}
                                toastr.success(Messages[key]);
                                location.reload();
                            } else if (key == "error") { //{{-- if there is a handeled error --}}
                                toastr.error(Messages[key]);
                                toggleFinish(true);
                            } else { //{{-- if there is another validation error or an unhandeled one --}}
                                toastr.error(Messages[key]);
                                toggleFinish(true);
                            }
                        }
                    },
                    error: function(Messages) {
                        toastr.error("Failed to finish the process.");
                        toggleFinish(true);
                    }
                });
            });

            ///////////////////// <toggle_froms_steps_buttons> //////////////////
            function togglePrevious(enable) {
                toggleButton("previous", enable);
            }

            function toggleNext(enable) {
                toggleButton("next", enable);
            }

            function toggleFinish(enable) {
                toggleButton("finish", enable);
            }

            function toggleButton(buttonId, enable) {
                if (enable) {
                    // Enable disabled button
                    var button = $("#container").find('a[href="#' + buttonId + '-disabled"]');
                    button.attr("href", '#' + buttonId);
                    button.parent().removeClass();
                } else {
                    // Disable enabled button
                    var button = $("#container").find('a[href="#' + buttonId + '"]');
                    button.attr("href", '#' + buttonId + '-disabled');
                    button.parent().addClass("disabled");
                }
            }
            ///////////////////// </toggle_froms_steps_buttons> //////////////////
        })
    </script>

</body>

</html>
