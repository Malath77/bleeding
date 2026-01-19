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

        <nav class="admin-header navbar navbar-default col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
            <!-- logo -->
            <div class="text-left navbar-brand-wrapper">
                <a class="navbar-brand brand-logo ml-3" style="font-size: 15px" href="#"><img src="{{ URL::asset('assets/images/icon001.JPG')}}" alt=""> Brain Bleeding Detection</a>
                <a class="navbar-brand brand-logo-mini" href="#"><img src="{{ URL::asset('assets/images/icon001.JPG')}}"
                        alt=""></a>


            </div>
            <!-- Top bar left -->

            <!-- top bar right -->
            <ul class="nav navbar-nav ml-auto">

             {{-- =========زر اختيار اللغة================ --}}

                {{-- ========نهاية قسم اللغة=================== --}}

                 {{-- ========زر ملئ الشاشة=================== --}}
                <li class="nav-item fullscreen">
                    <a id="btnFullscreen" href="#" class="nav-link"><i class="ti-fullscreen"></i></a>
                </li>

                {{-- ========نهلة كود ملئ الشاشة=================== --}}

            </ul>
        </nav>
        {{-- ====== نهاية navbar ============== --}}




    <!--=======فورم تسجيل الدخول-->

    {{-- <section class="height-100vh d-flex align-items-left page-section-ptb "
    style="background-image: url('{{ asset('assets/images/bg1.jpg')}}');background-repeat: no-repeat;background-size: 100% " > --}}
    <section class="height-100vh d-flex align-items-center page-section-ptb ">
        <div class="container  s-rounded">

            <div class="row justify-content-center no-gutters vertical-align ">
        <div class="row col-12 justify-content-center">
              {{-- ========================جزء الصورة --}}
                <div class="login-fancy-bg bg " >
                    <div class="login-fancy text-center" style="background-color: #ffffff">

                        <img alt="user-img" width="300px;" height="330px" src="{{URL::asset('assets/images/logo001.JPG')}}">
                        <br><br><hr><br>

                        <h3 class="text-primary" style="font-family: 'Cairo', sans-serif" class="mb-30">Brain Bleeding Detection</h3>
                    </div>

                </div>

                  {{-- ========================نهاية جزء الصورة --}}


                   {{-- ========================جزء تسجيل الدخول  --}}
                <div class="col-lg-4 col-md-6 bg-white  text-black rounded text-center"
                  style="background-color:rgb(216, 216, 216);border:1px solid #4dd8c1;border-radius:.25rem;">

                  <h2 style="font-family: 'Cairo', sans-serif;color:rgb(29, 40, 143);" class="mb-10 mt-40">Login</h2>
                    <div class="login-fancy  clearfix text-left " >



                        @if (\Session::has('message'))
                            <div class="alert alert-danger">
                             <li>{!! \Session::get('message') !!}</li>

                            </div>
                        @endif

                        <form method="POST" action="{{route('login')}}">
                            {{-- <form method="POST" action="#"> --}}
                            @csrf
                            <div class="section-field mb-20">
                                <label class="mb-10" for="type">Login Type</label>
                                <select  required   class="custom-select" name="type"
                                style="background-color:rgb(216, 216, 216);;border:1px solid #4dd8c1;border-radius:.25rem;">
                                <option value="1">Admin</option>
                                <option value="2">Doctor</option>
                                <option value="3">Radiologist</option>
                                </select>
                            </div>
                            <div class="section-field mb-20">
                                <label class="mb-10" for="email">UserName</label>
                                <input  required type="username"  class="form-control" name="username"autofocus value="{{old('username')}}"
                                style="background-color:rgb(216, 216, 216);;border:1px solid #4dd8c1;border-radius:.25rem;">

                                <input type="hidden" value="1" name="role_id">


                            </div>

                            <div class="section-field mb-20">
                                <label class="mb-10" for="Password">Password  </label>
                                <input required id="password" type="password" value="{{old('password')}}"
                                  style="background-color:rgb(216, 216, 216);;border:1px solid #4dd8c1;border-radius:.25rem;"
                                       class="form-control @error('password') is-invalid @enderror" name="password"
                                       required autocomplete="current-password">

                            </div>
<br>
                             <center>
                                <button class="button shadow rounded-10 bg-primary text-white"><span>Login</span><i class="fa fa-check"></i></button>
                             </center>

                        </form>

             {{-- =============حقوق الملكية================= --}}

           {{-- =================نهاية حقوق الملكية============== --}}
                    </div>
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
