@extends('layouts.site-main', ["certificates_page" => "active", "page_title" => $certificate ->description])

@section('content')
    <!-- Contact Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                <h6 class="section-title bg-white text-center text-primary px-3">Certificate</h6>
                <h1 class="mb-5">Information</h1>
            </div>
            <div class="row g-4">
                <div dir="ltr" class="card col-lg-12 col-md-12 wow fadeInUp text-center">
                    <div class="card-body">

                        <table class="table table-bordered table-striped">
                            <tbody>
                                <tr>
                                    <td class="text-center heading-font h3">Student Name</td>
                                    <td class="text-center heading-font h3">{{$certificate->student_name}}</td>
                                </tr> 
                                <tr>
                                    <td style="width: 30%">Serial No.</td>
                                    <td>{{$certificate->serial_number}}</td>
                                </tr>
                                <tr>
                                    <td style="width: 30%">Description</td>
                                    <td>{{$certificate->description}}</td>
                                </tr>
                                <tr>
                                    <td style="width: 30%">Date</td>
                                    <td>{{$certificate->date}}</td>
                                </tr>
                            </tbody>
                        </table>
                        <div class="row">
                            <div class="col-12 text-center">
                                <img src="{{$certificate->image}}"  style="max-width:100%">
                            </div>
                        </div>
                    </div>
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