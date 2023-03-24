<!-- Back-to-top -->
<a href="#top" id="back-to-top"><i class="las la-angle-double-up"></i></a>
<!-- JQuery min js -->
<script src="{{ URL::asset('public/assets/plugins/jquery/jquery.min.js') }}"></script>
@if ($jquery_ui)
<!-- jQuery UI 1.12.1 -->
<script src="{{ URL::asset('public/assets/plugins/jquery-ui/1.12.1/jquery-ui.min.js') }}"></script>
<script src="{{ URL::asset('public/assets/plugins/jquery-ui/1.12.1/jquery.ui.touch-punch.min.js') }}"></script>
@endif
<!-- Bootstrap Bundle js -->
<script src="{{ URL::asset('public/assets/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<!-- Ionicons js -->
<script src="{{ URL::asset('public/assets/plugins/ionicons/ionicons.js') }}"></script>
<!-- Moment js -->
<script src="{{ URL::asset('public/assets/plugins/moment/moment.js') }}"></script>
<!-- Rating js-->
<script src="{{ URL::asset('public/assets/plugins/rating/jquery.rating-stars.js') }}"></script>
<script src="{{ URL::asset('public/assets/plugins/rating/jquery.barrating.js') }}"></script>

<!--Internal  Perfect-scrollbar js -->
<script src="{{ URL::asset('public/assets/plugins/perfect-scrollbar/perfect-scrollbar.min.js') }}"></script>
<script src="{{ URL::asset('public/assets/plugins/perfect-scrollbar/p-scroll.js') }}"></script>
<!--Internal Sparkline js -->
<script src="{{ URL::asset('public/assets/plugins/jquery-sparkline/jquery.sparkline.min.js') }}"></script>
<!-- Custom Scroll bar Js-->
<script src="{{ URL::asset('public/assets/plugins/mscrollbar/jquery.mCustomScrollbar.concat.min.js') }}"></script>
<!-- right-sidebar js -->
@if (App::isLocale('ar'))
    <script src="{{ URL::asset('public/assets/plugins/sidebar/sidebar-rtl.js') }}"></script>
@else
    <script src="{{ URL::asset('public/assets/plugins/sidebar/sidebar.js') }}"></script>
@endif
<script src="{{ URL::asset('public/assets/plugins/sidebar/sidebar-custom.js') }}"></script>
<!-- Eva-icons js -->
<script src="{{ URL::asset('public/assets/js/eva-icons.min.js') }}"></script>
<!-- Sticky js -->
<script src="{{ URL::asset('public/assets/js/sticky.js') }}"></script>
<!-- custom js -->
<script src="{{ URL::asset('public/assets/js/custom.js') }}"></script>
<!-- Left-menu js-->
<script src="{{ URL::asset('public/assets/plugins/side-menu/sidemenu.js') }}"></script>
<!-- Select2 -->
<script src="{{ URL::asset('public/assets/plugins/select2/js/select2.full.min.js') }}"></script>
@if ($summernote)
     <!-- Summernote -->
    <script src="{{ URL::asset('public/assets/plugins/summernote/summernote-bs4.min.js') }}"></script>
    <script src="{{ URL::asset('public/assets/plugins/summernote/plugin/rtl/summernote-ext-rtl.js') }}"></script>
@endif
@if ($bs_switch)
     <!-- Bootstrap Switch -->
    <script src="{{ URL::asset('public/assets/plugins/bootstrap-switch/js/bootstrap-switch.min.js') }}"></script>
@endif
@if ($uploader)
    <!--Internal Fileuploads js-->
    <script src="{{URL::asset('public/assets/plugins/fileuploads/js/fileupload.js')}}"></script>
    <script src="{{URL::asset('public/assets/plugins/fileuploads/js/file-upload.js')}}"></script>
    <!--Internal Fancy uploader js-->
    <script src="{{URL::asset('public/assets/plugins/fancyuploder/jquery.ui.widget.js')}}"></script>
    <script src="{{URL::asset('public/assets/plugins/fancyuploder/jquery.fileupload.js')}}"></script>
    <script src="{{URL::asset('public/assets/plugins/fancyuploder/jquery.iframe-transport.js')}}"></script>
    <script src="{{URL::asset('public/assets/plugins/fancyuploder/jquery.fancy-fileupload.js')}}"></script>
@endif
@if ($comments)
    <!---Jquery textcomplete -->
    <script type="text/javascript" src="{{URL::asset('public/assets/plugins/jquery-textcomplete/js/jquery.textcomplete.js')}}"></script>
    <!---Jquery comments -->
    <script type="text/javascript" src="{{URL::asset('public/assets/plugins/jquery-comments/js/jquery-comments.min.js')}}"></script>
@endif
@if ($chart_js)
    <!-- ChartJS -->
    <script src="{{ URL::asset('/public/assets/plugins/chart.js/Chart.min.js') }}"></script>
@endif
@if ($knob_chart)
    <!-- jQuery Knob Chart -->
    <script src="{{ URL::asset('/public/assets/plugins/jquery-knob/jquery.knob.min.js') }}"></script>

@endif

<!--Toastr -->
<script src="{{ URL::asset('public/assets/plugins/toastr/js/toastr.min.js') }}"></script>
<script src="{{ URL::asset('public/assets/plugins/toastr/js/toastr.defaults.js') }}"></script>
@if($audio_player)
    <script src="{{ URL::asset('public/assets/plugins/custom-audio-player/js/player.js') }}"></script>
@endif

@if($video_player)
    <!-- Custom Video Player -->
    <script src="{{ URL::asset('public/assets/plugins/plyr/js/plyr.polyfilled.js') }}" ></script>
@endif

@if ($datatable)
    <!-- DataTables  & Plugins -->
    <script src="{{ URL::asset('public/assets/plugins/datatable/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ URL::asset('public/assets/plugins/datatable/js/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ URL::asset('public/assets/plugins/datatable/js/datatables-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ URL::asset('public/assets/plugins/datatable/js/datatables-responsive/js/responsive.bootstrap4.min.js') }}"></script>
    <script src="{{ URL::asset('public/assets/plugins/datatable/js/datatables-buttons/js/dataTables.buttons.min.js') }}"></script>
    <script src="{{ URL::asset('public/assets/plugins/datatable/js/datatables-buttons/js/buttons.bootstrap4.min.js') }}"></script>
    <script src="{{ URL::asset('public/assets/plugins/jszip/jszip.min.js') }}"></script>
    <script src="{{ URL::asset('public/assets/plugins/pdfmake/pdfmake.min.js') }}"></script>
    <script src="{{ URL::asset('public/assets/plugins/pdfmake/vfs_fonts.js') }}"></script>
    <script src="{{ URL::asset('public/assets/plugins/datatable/js/datatables-buttons/js/buttons.html5.min.js') }}"></script>
    <script src="{{ URL::asset('public/assets/plugins/datatable/js/datatables-buttons/js/buttons.print.min.js') }}"></script>
    <script src="{{ URL::asset('public/assets/plugins/datatable/js/datatables-buttons/js/buttons.colVis.min.js') }}"></script>
    <script src="{{ URL::asset('public/assets/plugins/datatable/js/datatables-sum/js/sum().js') }}"></script>
    <script src="{{ URL::asset('public/assets/plugins/datatable/js/datatables-select/js/dataTables.select.min.js') }}"></script>
    <script src="{{ URL::asset('public/assets/plugins/datatable/js/datatables-select/js/select.bootstrap4.min.js') }}"></script>
    <script src="{{ URL::asset('public/assets/plugins/datatable/js/datatables-rowgroup/js/dataTables.rowGroup.min.js') }}"></script>
@endif
@if ($datepicker)
    <!-- Tempusdominus Bootstrap 4 -->
    <script src="{{ URL::asset('public/assets/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js') }}"></script> 
@endif

@if ($tinymce)
    <!-- tinymce -->
    <script src="{{ URL::asset('public/assets/plugins/tinymce/tinymce.min.js') }}"></script>
    <script src="{{ URL::asset('public/assets/plugins/tinymce/jquery.tinymce.min.js') }}"></script>
@endif

<script>
    $(document).ready(function () {
        /*{{-- <All-messages-options> --}}*/
        toastr.options = {
            "closeButton": false,
            "debug": false,
            "newestOnTop": false,
            "progressBar": true,
            "positionClass": "toast-top-right",
            "preventDuplicates": false,
            "onclick": null,
            "showDuration": "300",
            "hideDuration": "1000",
            "timeOut": "5000",
            "extendedTimeOut": "1000",
            "showEasing": "swing",
            "hideEasing": "linear",
            "showMethod": "fadeIn",
            "hideMethod": "fadeOut"
        }
        /*{{-- </All-messages-options> --}}*/

        /* {{-- <this-is-to-change-the-dropdown-select-elemnt-into-a-more-modern-one> --}} */
        $(".selectpicker").select2({
            theme: 'bootstrap4',
            placeholder: "Select",
            minimumResultsForSearch: -1
        });
        /* {{-- </this-is-to-change-the-dropdown-select-elemnt-into-a-more-modern-one> --}} */

        /* {{-- <loader> --}} */
        $(window).on('load', function() {
            $("#global-loader").fadeOut(1000);
        });
        $('a[href][href!="javascript:void(0)"][href!="javascript:void(0);"][href!=""][target!="_blank"]:not([href^="#"])').on('click', function() {
            $("#global-loader").fadeIn(0);
        })
        /* {{-- </loader> --}} */

        /* {{-- <inputs-rtl-text-direction> --}} */
        $(document).on('input', 'input', function() {
            var pattern = new RegExp("[أاإآبتثجحخدذرزسشصضطظعغفقكلمنهويلاىؤئء]");
            var text = $(this).val();
            if (pattern.test(text)) {
                $(this).attr('dir', 'rtl');
            } else {
                $(this).attr('dir', 'ltr');
            }
        });
        /* {{-- </inputs-rtl-text-direction> --}} */
        /* {{-- <add-at-risk-sign-to-required-fields> --}}  */
        $("input:required, select:required, textarea:required").closest('.form-group').find('label:first-child').addClass('required_field');
        $('.modal').on('show.bs.modal', function(event) {
            $(".form-group label").removeClass('required_field');
            $("input:required, select:required, textarea:required").closest('.form-group').find('label:first-child')
                .addClass('required_field');
        });
        /* {{-- </add-at-risk-sign-to-required-fields> --}}  */

        /* {{-- <global_class_for_initiating_bootstrap_switch> --}}  */
        $("input[data-bootstrap-switch]").each(function() {
            $(this).bootstrapSwitch('state', $(this).prop('checked'));
        });
        /* {{-- </global_class_for_initiating_bootstrap_switch> --}}  */


        //initiate tooltip
        $('body').tooltip({
            selector: '.progress, abbr[title], .has-title'
        });

    })
</script>

@yield('js')
