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
Update Patient Data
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

             <form action="{{ route('patients.update',session('user')->id) }}" method="post" enctype="multipart/form-data">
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
                                                        <input required type="hidden" name="role_id" class="form-control" value="{{ $patient->role_id }}" id="role_id">

                                                        <div class="col-sm-4 col-md-4">
                                                            <div class="form-group">
                                                            <label for="name">Full Name</label>
                                                            <input required type="text" name="name" class="form-control" id="name" value="{{ $patient->name }}" >
                                                            </div>
                                                        </div>

                                                        <div class="col-sm-4 col-md-4">
                                                            <div class="form-group">
                                                            <label for="midical_id">midical Number</label>
                                                            <input required type="text" name="midical_id" class="form-control" id="username" value="{{ $patient->midical_id }}" >
                                                            </div>
                                                        </div>

                                                        <div class="col-sm-12 col-md-4">
                                                            <div class="form-group">
                                                            <label for="nid">National ID</label>
                                                            <input required type="number" name="nid" class="form-control" id="nid" value="{{ $patient->nid }}">
                                                            </div>
                                                        </div>

                                                        <div class="col-sm-12 col-md-3">
                                                            <div class="form-group">
                                                            <label for="birthdate">Birthdate</label>
                                                            <input required type="date" name="birthdate" class="form-control" id="birthdate" value="{{ $patient->birthdate }}">
                                                            </div>
                                                        </div>

                                                        <div class="col-sm-12 col-md-3">
                                                            <div class="form-group">
                                                            <label for="tall">Tall</label>
                                                            <input required type="number" name="tall" class="form-control" id="tall" value="{{ $patient->tall }}">
                                                            </div>
                                                        </div>

                                                        <div class="col-sm-12 col-md-3">
                                                            <div class="form-group">
                                                            <label for="wieght">Wieght</label>
                                                            <input required type="number" name="wieght" class="form-control" id="wieght" value="{{ $patient->wieght }}">
                                                            </div>
                                                        </div>

                                                        <div class="col-sm-12 col-md-3">
                                                            <div class="form-group">
                                                            <label for="phone">Phone</label>
                                                            <input required type="number" name="phone" class="form-control" id="phone" value="{{ $patient->phone }}">
                                                            </div>
                                                        </div>

                                                          <div class="col-sm-12 col-md-4">
                                                            <div class="form-group">
                                                              <label for="email"> Email </label>
                                                              <input required  class="form-control" type="email" name="email" value="{{ $patient->email }}"  placeholder="Ex. pat@example.com"
                                                                id="email">
                                                            </div>
                                                          </div>

                                                          <div class="col-sm-4 col-md-4">
                                                            <div class="form-group">
                                                              <label for="gender">Gender</label>
                                                              <select class="custom-select" name="gender"  id="gender">
                                                                <option  selected value={{$patient->gender}}>{{$patient->gender}}</option>
                                                                <option   value="Male">Male</option>
                                                                <option   value="Female">Female</option>
                                                              </select>
                                                            </div>
                                                        </div>

                                                        <div class="col-sm-4 col-md-4">
                                                            <div class="form-group">
                                                              <label for="blood">Blood</label>
                                                              <select class="custom-select" name="blood"  id="blood">
                                                                <option  selected value={{$patient ->blood}}>{{$patient->blood}}</option>
                                                                <option   value="A+">A+</option>
                                                                <option   value="A-">A-</option>
                                                                <option   value="B+">B+</option>
                                                                <option   value="B-">B-</option>
                                                                <option   value="O+">O+</option>
                                                                <option   value="O-">O-</option>
                                                                <option   value="AB+">AB+</option>
                                                                <option   value="AB-">AB-</option>
                                                              </select>
                                                            </div>
                                                        </div>

                                                        <div class="col-sm-12 col-md-12">
                                                            <div class="form-group">
                                                            <label for="address">Address</label>
                                                            <input required type="text" name="address" class="form-control" id="address" value="{{ $patient->address }}">
                                                            </div>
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



</div>


@endsection
