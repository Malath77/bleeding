<!DOCTYPE html>
<html >

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="keywords" content="HTML5 Template" />
    <meta name="description" content="Webmin - Bootstrap 4 & Angular 5 Admin Dashboard Template" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
    <title>Brain Bleeding Detection</title>

    <!-- Favicon -->
    <link rel="shortcut icon" href="\assets\images\icon001.JPG" />

    <!-- Font -->
    {{-- <link rel="stylesheet"
          href="https://fonts.googleapis.com/css?family=Poppins:200,300,300i,400,400i,500,500i,600,600i,700,700i,800,800i,900"> --}}

    <!-- css -->
    {{-- <link href="{{ URL::asset('assets/css/rtl.css') }}" rel="stylesheet"> --}}

<!--- Style css -->
<link href="{{ URL::asset('assets/css/style.css') }}" rel="stylesheet">

<!--- Style css -->
@if (App::getLocale() == 'en')
    <link href="{{ URL::asset('assets/css/ltr.css') }}" rel="stylesheet">
@else
    <link href="{{ URL::asset('assets/css/rtl.css') }}" rel="stylesheet">
@endif
@section('css')


</head>

<body style="background-color:rgb(143, 143, 155)">

<div class="wrapper">


    <!--==صورة التنقل -->

    <div id="pre-loader">
        {{-- <img src="{{URL::asset('assets/images/pre-loader/loader-01.svg')}}" alt=""> --}}
        <img src="{{URL::asset('assets/images/pre-loader/loader.svg')}}" alt="">
    </div>

    <!--=============================== -->

        {{-- =========== شريط التحكم العلوي navbar======== --}}




    <!--=======فورم تسجيل الدخول-->

    {{-- <section class="height-100vh d-flex align-items-left page-section-ptb "
    style="background-image: url('{{ asset('assets/images/bg1.jpg')}}');background-repeat: no-repeat;background-size: 100% " > --}}
    <section class="height-100vh d-flex align-items-center page-section-ptb ">
        <div class="container  s-rounded">

            <div class="row justify-content-center no-gutters vertical-align ">
        <div class="row col-12 justify-content-center">


                <div class="col-lg-12 col-md-12 bg-white  text-black rounded text-center"
                  style="background-color:rgb(216, 216, 216);border:1px solid #4dd8c1;border-radius:.25rem; margin-top: 450px">








                  @yield('content')





                </div>
            </div>


                {{-- ========================نهاية جزء تسجيل الدخول --}}
            </div>
        </div>
    </section>

    <!--============نهاية فورم تسجيل الدخول-->


</div>
@section('js')

@endsection


 {{-- استيراد المكتبات الاضافية للصفحة  --}}
<!-- jquery -->
<script src="{{ URL::asset('assets/js/jquery-3.3.1.min.js') }}"></script>
<!-- plugins-jquery -->
<script src="{{ URL::asset('assets/js/plugins-jquery.js') }}"></script>
<!-- plugin_path -->
<script>
    var plugin_path = 'js/';

</script>

<!-- chart -->
{{-- <script src="{{ URL::asset('assets/js/chart-init.js') }}"></script> --}}
<!-- calendar -->
{{-- <script src="{{ URL::asset('assets/js/calendar.init.js') }}"></script> --}}
<!-- charts sparkline -->
{{-- <script src="{{ URL::asset('assets/js/sparkline.init.js') }}"></script> --}}
<!-- charts morris -->
{{-- <script src="{{ URL::asset('assets/js/morris.init.js') }}"></script> --}}
<!-- datepicker -->
{{-- <script src="{{ URL::asset('assets/js/datepicker.js') }}"></script> --}}
<!-- sweetalert2 -->
{{-- <script src="{{ URL::asset('assets/js/sweetalert2.js') }}"></script> --}}
<!-- toastr -->
@yield('js')
{{-- <script src="{{ URL::asset('assets/js/toastr.js') }}"></script> --}}
<!-- validation -->
{{-- <script src="{{ URL::asset('assets/js/validation.js') }}"></script> --}}
<!-- lobilist -->
{{-- <script src="{{ URL::asset('assets/js/lobilist.js') }}"></script> --}}
<!-- custom -->
<script src="{{ URL::asset('assets/js/custom.js') }}"></script>

</body>

</html>
