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

             {{-- <form action="#" method="post" enctype="multipart/form-data">
                {{ method_field('patch') }}
                           @csrf --}}

                            {{-- <fieldset class="row" > --}}
                                <div class="card-body">

                                <section >
                                    <div class="row">

                                        {{-- <div class="col-lg-8">
                                            <div class="card mb-4">
                                                <div class="card-body"> --}}
                                                    <fieldset class="row" >
                                                        <input readonly type="hidden" name="role_id" class="form-control" value="{{ $image->patients->role_id }}" id="role_id">

                                                        <div class="col-sm-4 col-md-4">
                                                            <div class="form-group">
                                                            <label for="name">Patient Name</label>
                                                            <input readonly type="text" name="name" class="form-control" id="name" value="{{ $image->patients->name }}" >
                                                            </div>
                                                        </div>

                                                        <div class="col-sm-4 col-md-4">
                                                            <div class="form-group">
                                                            <label for="midical_id">midical Number</label>
                                                            <input readonly type="text" name="midical_id" class="form-control" id="username" value="{{ $image->patients->midical_id }}" >
                                                            </div>
                                                        </div>

                                                        <div class="col-sm-12 col-md-4">
                                                            <div class="form-group">
                                                            <label for="nid">National ID</label>
                                                            <input readonly type="number" name="nid" class="form-control" id="nid" value="{{ $image->patients->nid }}">
                                                            </div>
                                                        </div>

                                                        <div class="col-sm-12 col-md-3">
                                                            <div class="form-group">
                                                            <label for="birthdate">Birthdate</label>
                                                            <input readonly type="date" name="birthdate" class="form-control" id="birthdate" value="{{ $image->patients->birthdate }}">
                                                            </div>
                                                        </div>

                                                        <div class="col-sm-12 col-md-3">
                                                            <div class="form-group">
                                                            <label for="tall">Tall</label>
                                                            <input readonly type="number" name="tall" class="form-control" id="tall" value="{{ $image->patients->tall }}">
                                                            </div>
                                                        </div>

                                                        <div class="col-sm-12 col-md-3">
                                                            <div class="form-group">
                                                            <label for="wieght">Wieght</label>
                                                            <input readonly type="number" name="wieght" class="form-control" id="wieght" value="{{ $image->patients->wieght }}">
                                                            </div>
                                                        </div>

                                                        <div class="col-sm-12 col-md-3">
                                                            <div class="form-group">
                                                            <label for="phone">Phone</label>
                                                            <input readonly type="number" name="phone" class="form-control" id="phone" value="{{ $image->patients->phone }}">
                                                            </div>
                                                        </div>

                                                          <div class="col-sm-12 col-md-4">
                                                            <div class="form-group">
                                                              <label for="email"> Email </label>
                                                              <input readonly  class="form-control" type="email" name="email" value="{{ $image->patients->email }}"   id="email">
                                                            </div>
                                                          </div>

                                                          <div class="col-sm-4 col-md-4">
                                                            <div class="form-group">
                                                              <label for="gender">Gender</label>
                                                              <input readonly  class="form-control" type="text" name="gender" id="gender" value="{{ $image->patients->gender }}">
                                                            </div>
                                                        </div>

                                                        <div class="col-sm-4 col-md-4">
                                                            <div class="form-group">
                                                              <label for="blood">Blood</label>
                                                              <input readonly  class="form-control" type="text" name="blood"  id="blood" value="{{ $image->patients->blood }}">
                                                            </div>
                                                        </div>

                                                        <div class="col-sm-12 col-md-12">
                                                            <div class="form-group">
                                                            <label for="address">Address</label>
                                                            <input readonly type="text" name="address" class="form-control" id="address" value="{{ $image->patients->address }}">
                                                            </div>
                                                        </div>

                                                    </fieldset>
                                                {{-- </div>
                                            </div>
                                        </div> --}}
                                    </div>

                                    <hr>

                                    <div class="row mt-3">
                                    <div class="col-lg-5 mt-3" >
                                        {{-- <div class="card mb-4"> --}}
                                            {{-- <div class="card-body text-center" style="height: 335px" > --}}

                                                    <img  src="{{url('xray_images/'.$image->picture)}}"  class="img-fluid" style="width: 280px;height: 220px" id="image1">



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


                                            {{-- </div> --}}
                                        {{-- </div> --}}
                                    </div>

                                    <div class="col-lg-7 mt-3">
                                        {{-- <div class="card mb-4"> --}}
                                            {{-- <div class="card-body"> --}}
                                                <fieldset class="row" >

                                                    <div class="col-sm-12 col-md-12">
                                                        <div class="form-group">
                                                          <label for="name">Request Title </label>
                                                          <input disabled type="text" name="name" class="form-control" id="name"
                                                          value="{{$image->name}}">
                                                        </div>
                                                    </div>

                                                    <div class="col-sm-12 col-md-12">
                                                        <div class="form-group">
                                                          <label for="description">Request Description </label>
                                                         <textarea readonly class="form-control" name="description" id="description"  rows="3">{{$image->description}}</textarea>
                                                        </div>
                                                    </div>

                                                    <div class="col-sm-12 col-md-12">
                                                        <div class="form-group">
                                                          <label for="result">Ai Result </label>
                                                         <textarea readonly class="form-control" name="result" id="result"  rows="3">{{$image->result}}</textarea>
                                                        </div>
                                                    </div>

                                                </fieldset>

                                                {{-- </div> --}}
                                            {{-- </div> --}}

                                        </div>

                                        <div class="col-sm-12 col-md-12">
                                            <div class="form-group">
                                              <label for="diagonosis">Diagonosis </label>
                                             <textarea readonly class="form-control" name="diagonosis" id="diagonosis"  rows="3">{{$image->diagonosis}}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                </section>


                            {{-- </fieldset> --}}


             </div>
                                            <center>
                                                {{-- <button type="submit" class=" mt-3 px-3 btn btn-info shadow rounded-10">
                                                    Export PDF
                                                </button> --}}
                                                <a href="{{route('pdf.generate',$image->id)}}" class=" mt-3 px-3 btn btn-info shadow rounded-10">
                                                    Export PDF
                                                </a>
                                                &nbsp;&nbsp;&nbsp;
                                                <a class=" shadow btn px-5 mt-3 text-white btn-success  px-5 s-rounded rounded-10" href="{{url()->previous()}}"> Close </a>
                                            </center>
             {{-- </form> --}}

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
