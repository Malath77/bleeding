@extends('layouts.master')

{{-- ================ --}}


{{-- ================== --}}

@section('css')

{{-- @section('title')

@stop --}}
@endsection
@section('page-header')
<!-- breadcrumb -->
@section('PageTitle')
Radiologist Profile
@stop
<!-- breadcrumb -->
@endsection
@section('content')
<!-- row -->
<div class="row">


<div class="col-xl-12 mb-30">
    <div class="card card-statistics h-100">
     <div class="card-body">

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
           <div class="container">

             <form action="{{ route('radiologists.update',session('user')->id) }}" method="post" enctype="multipart/form-data">
                {{ method_field('patch') }}
                           @csrf

                            {{-- <fieldset class="row" > --}}
                                <div class="card-body">

                                <section >
                                    <div class="row">

                                        {{-- <div class="col-lg-8">
                                            <div class="card mb-4">
                                                <div class="card-body"> --}}
                                                    <fieldset class="row" >
                                                        <input required type="hidden" name="role_id" class="form-control" value="{{ $radiologist->role_id }}" id="role_id">

                                                        <div class="col-sm-6 col-md-6">
                                                            <div class="form-group">
                                                            <label for="name">Full Name</label>
                                                            <input required type="text" name="name" class="form-control" id="name" value="{{ $radiologist->name }}" >
                                                            </div>
                                                        </div>

                                                        <div class="col-sm-6 col-md-6">
                                                            <div class="form-group">
                                                            <label for="username">User Name</label>
                                                            <input required type="text" name="username" class="form-control" id="username" value="{{ $radiologist->username }}" >
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-12 col-md-6">
                                                            <div class="form-group">
                                                            <label for="phone">Phone</label>
                                                            <input required type="number" name="phone" class="form-control" id="phone" value="{{ $radiologist->phone }}">
                                                            </div>
                                                        </div>

                                                          <div class="col-sm-12 col-md-6">
                                                            <div class="form-group">
                                                              <label for="email"> Email </label>
                                                              <input required  class="form-control" type="email" name="email" value="{{ $radiologist->email }}"  placeholder="Ex. pat@example.com"
                                                                id="email">
                                                            </div>
                                                          </div>

                                                          <div class="col-sm-12 col-md-6">
                                                            <div class="form-group">
                                                              <label for="password"> Password </label>
                                                              <input  class="form-control" type="password" name="password"   id="password" placeholder="password">
                                                            </div>
                                                          </div>

                                                          <div class="col-sm-12 col-md-6">
                                                            <div class="form-group">
                                                              <label for="c_password"> Confirm Password </label>
                                                              <input  class="form-control" type="password" name="password_confirmation"   id="c_password" placeholder="Confirm password">
                                                            </div>
                                                          </div>
                        {{-- ===================أمر إظهار كلمة المرور --}}


                                                          <div class="col-sm-12 col-md-6">

                                                            <input type="checkbox" class="form-check-input" onclick="myFunction()"
                                                                   id="exampleCheck1"  style="margin-left: 10px;margin-right: 10px">
                                                            <label class="" for="exampleCheck1"
                                                                  style="margin-left: 30px;margin-right: 30px">Show Password </label>
                                                        </div>
                                                    </fieldset>
                                                </div>
                                            {{-- </div>
                                        </div>
                                    </div> --}}
                                </section>


                            {{-- </fieldset> --}}




             </div>
                                            <center>
                                                <button type="submit" class=" mt-3 px-5 btn btn-info shadow rounded-10">
                                                    Save
                                                </button>
                                                &nbsp;&nbsp;&nbsp;
                                                <a class=" shadow btn px-5 mt-3 text-white btn-success  px-3 s-rounded rounded-10" href="{{url()->previous()}}"> Close </a>
                                            </center>
             </form>

         </div>
     </div>
  </div>
 </div>
           {{-- ============== نهاية تعديل الملف الشخصي --}}


            </div>


<!-- row closed -->
@endsection
@section('js')

 {{-- ==============كود عرض الصورة بعد اختيارها في أداة الصور --}}

</div>

{{-- ==============نهاية جزء الصورة --}}


{{-- ====كود تحويل نوع عنصر الباسوورد --}}
<script>
        function myFunction() {
            var x = document.getElementById("password");
            var y = document.getElementById("c_password");
            if ((x.type === "password")&&(y.type === "password")){
                x.type = "text";
                y.type = "text";
            } else {
                x.type = "password";
                y.type = "password";
            }
        }
    </script>
@endsection
