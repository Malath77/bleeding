@extends('layouts.master3')

{{-- ================ --}}


{{-- ================== --}}

@section('css')

{{-- @section('title')

@stop --}}
@endsection
@section('page-header')
<!-- breadcrumb -->
@section('PageTitle')
CT Image Details
@stop
<!-- breadcrumb -->
@endsection
@section('content')
<!-- row -->
<div class="row">


<div class="col-xl-12 mb-30">
    <div class="card card-statistics h-100">
     <div class="card-body">

           <div class="container">

                            <fieldset class="row" >
                                <div class="card-body">

                                <section >
                                    <div class="row">

                                        <div class="col-lg-8">
                                            <div class="card mb-4">
                                                <div class="card-body">
                                                    <fieldset class="row" >


                                                        <div class="col-sm-12 col-md-6">
                                                            <div class="form-group">
                                                            <label for="name">Patient Name</label>
                                                            <input readonly type="text" name="name" class="form-control" id="name" value="{{$data['patients']['name']}}" >
                                                            </div>
                                                        </div>

                                                        <div class="col-sm-12 col-md-6">
                                                            <div class="form-group">
                                                            <label for="name" class="col-sm-12 col-md-6">National ID</label>
                                                            <input readonly type="text" name="name" class="form-control" id="name" value="{{$data['patients']['nid']}}" >
                                                            </div>
                                                        </div>

                                                        <div class="col-sm-12 col-md-3">
                                                            <div class="form-group">
                                                            <label for="birthdate">Birthdate</label>
                                                            <input readonly type="text" name="birthdate" class="form-control" id="birthdate" value="{{$data['patients']['birthdate']}}">
                                                            </div>
                                                        </div>

                                                        <div class="col-sm-12 col-md-3">
                                                            <div class="form-group">
                                                            <label for="tall">Tall</label>
                                                            <input readonly type="text" name="tall" class="form-control" id="tall" value="{{$data['patients']['tall']}}">
                                                            </div>
                                                        </div>

                                                        <div class="col-sm-12 col-md-3">
                                                            <div class="form-group">
                                                            <label for="wieght">Wieght</label>
                                                            <input readonly type="text" name="wieght" class="form-control" id="wieght" value="{{$data['patients']['wieght']}}">
                                                            </div>
                                                        </div>

                                                        <div class="col-sm-12 col-md-3">
                                                            <div class="form-group">
                                                            <label for="phone">Phone</label>
                                                            <input readonly type="text" name="phone" class="form-control" id="phone" value="{{$data['patients']['phone']}}">
                                                            </div>
                                                        </div>

                                                          <div class="col-sm-12 col-md-12">
                                                            <div class="form-group">
                                                              <label for="email"> Email </label>
                                                              <input readonly  class="form-control" type="text" name="email" value="{{$data['patients']['email']}}"   id="email">
                                                            </div>
                                                          </div>

                                                          <div class="col-sm-12 col-md-12">
                                                            <div class="form-group">
                                                              <label for="gender">Gender</label>
                                                              <input readonly  class="form-control" type="text" name="gender" id="gender" value="{{$data['patients']['gender']}}">
                                                            </div>
                                                        </div>

                                                        <div class="col-sm-12 col-md-12">
                                                            <div class="form-group">
                                                              <label for="blood">Blood</label>
                                                              <input readonly  class="form-control" type="text" name="blood"  id="blood" value="{{$data['patients']['blood']}}">
                                                            </div>
                                                        </div>

                                                        <div class="col-sm-12 col-md-12">
                                                            <div class="form-group">
                                                            <label for="address">Address</label>
                                                            <input readonly type="text" name="address" class="form-control" id="address" value="{{$data['patients']['address']}}">
                                                            </div>
                                                        </div>

                                                    </fieldset>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <hr>

                                    <div class="row mt-3">
                                    <div class="col-lg-5 mt-3" >
                                        <div class="card mb-4">
                                            <div class="card-body text-center" style="height: 335px" >

                                                    {{-- <img  src="{{url('xray_images/'.$image->picture)}}"  class="img-fluid" style="width: 280px;height: 220px" id="image1"> --}}
                                                    <img  src="{{url('xray_images/1743856808.png')}}"  class="img-fluid" style="width: 10%;height: 10%" id="image1">
                                                    {{$data['picture']}}
                                                    <br>
                                                    {{public_path('xray_images/1743856808.png')}}
                                                    <br>
                                                    {{asset('xray_images/'.$data['picture'])}}
<br><br><br>
                                                {{-- <input type="file"  accept="image/*" name="picture"  class="form-control mt-3 " id="picture" onchange="loadFile(event)"  > --}}

                                                {{-- <script>
                                                    var loadFile = function(event) {
                                                        var image = document.getElementById('image');
                                                        image.src = URL.createObjectURL(event.target.files[0]);
                                                        main_image.onload = function() {
                                                        URL.revokeObjectURL(image.src) // free memory
                                                        }
                                                    };
                                                </script> --}}


                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-7 mt-3">
                                        <div class="card mb-4">
                                            <div class="card-body">
                                                <fieldset class="row" >

                                                    <div class="col-sm-12 col-md-12">
                                                        <div class="form-group">
                                                          <label for="name">Request Title </label>
                                                          <input disabled type="text" name="name" class="form-control" id="name"
                                                          value="{{$data['name']}}">
                                                        </div>
                                                    </div>

                                                    <div class="col-sm-12 col-md-12">
                                                        <div class="form-group">
                                                          <label for="description">Request Description </label>
                                                         <textarea readonly class="form-control" name="description" id="description"  rows="3">{{$data['description']}}</textarea>
                                                        </div>
                                                    </div>

                                                    <div class="col-sm-12 col-md-12">
                                                        <div class="form-group">
                                                          <label for="result">Ai Result </label>
                                                         <textarea readonly class="form-control" name="result" id="result"  rows="3">{{$data['result']}}</textarea>
                                                        </div>
                                                    </div>

                                                </fieldset>

                                                </div>
                                            </div>

                                        </div>

                                        <div class="col-sm-12 col-md-12">
                                            <div class="form-group">
                                              <label for="diagonosis">Diagonosis </label>
                                             <textarea readonly class="form-control" name="diagonosis" id="diagonosis"  rows="3">{{$data['diagonosis']}}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                </section>


                            </fieldset>


             </div>


         </div>
     </div>
  </div>
 </div>
           {{-- ============== نهاية تعديل الملف الشخصي --}}


            </div>


<!-- row closed -->
@endsection
@section('js')



</div>


@endsection
