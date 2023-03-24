@extends('layouts.site-main', ["certificates_page" => "active", "page_title" => "Certificate Verification"])

@section('content')
    <!-- Contact Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                <h6 class="section-title bg-white text-center text-primary px-3">إتصل بنا</h6>
                <h1 class="mb-5">Verify Your Certificate</h1>
            </div>
            <div class="row g-4">
                
                <div class="col-lg-12 col-md-12 wow fadeInUp text-center" data-wow-delay="0.5s">
                    <form method="POST" id="certificate_form">
                        @csrf
                        <div class="row g-3" style="text-align:right">
                            <div class="col-9">
                                <div class="form-group">
                                    <input type="text" class="form-control py-3" id="serial" placeholder=" الرقم التسلسلي مثل: 1678540121">
                                </div>
                            </div>
                            <div class="col-3">
                                <button id="check_btn" class="btn btn-primary py-3" style="width:100%;" onclick="certificateCheck()">تحقق</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Contact End -->
@endsection

@section('js')
    <script>
        function certificateCheck() {
            
            var submitButton = $("#check_btn");
            submitButton.prop( 'disabled', true );
            var buttonText = submitButton.html();
            submitButton.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="sr-only">Loading...</span>' );
            $.ajax({
                url: "/certificates/verify/" + $("#serial").val(),
                type: 'get',
                data: {
                    "_token": "{{csrf_token()}}"
                },
                contentType: false,
                processData: true,
                success:function(Messages){
                    for (var key in Messages) {
                        if (key == "success"){//{{--if there is no error--}}
                            submitButton.html("Verified");
                            setInterval(() => {
                                window.location.href = Messages[key];
                            }, 1500);
                        }else if (key == "error") {//{{--if there is a handeled error--}}
                            toastr.error(Messages[key]);
                            submitButton.prop( 'disabled', false );
                            submitButton.html(buttonText);
                        }else if(key != "success" && key != "error" && key != "data"){//{{--if there is another validation error or an unhandeled one--}}
                            toastr.error(Messages[key]);
                            submitButton.prop( 'disabled', false );
                            submitButton.html(buttonText);
                        }
                    }
                },
                error: function(XMLHttpRequest, textStatus, errorThrown) {
                    toastr.error("Failed to complete the process.");
                    submitButton.prop( 'disabled', false );
                    submitButton.html(buttonText);
                }
            });
        }
        
    </script>
@endsection