@extends('layouts.master')
@section('css')
    {{-- toastr_css --}}
@endsection
@section('page-header')
<!-- breadcrumb -->
@section('PageTitle')
My History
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

                {{-- جدول استعراض الصور --}}
                <div class="table-responsive">
                    <table id="datatable" class="table  table-hover table-sm table-bordered p-0" data-page-length="50"
                        style="text-align: center">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Request Title</th>
                                <th>Request Description</th>
                                <th>Radiologist</th>
                                <th>Patient</th>
                                <th>Midical ID</th>
                                <th>Sended At</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($images as $xray)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $xray->name }}</td>
                                    <td>{{Str::limit($xray->description,20,$end=' .....')}}</td>
                                    <td>{{ $xray->rads->name }}</td>
                                    <td>{{ $xray->patients->name }}</td>
                                    <td>{{$xray->patients->midical_id}}</td>
                                    <td>{{ $xray->created_at }}</td>
                                    <td>

                                        <button type="button" class="btn btn-success btn-sm rounded-10" data-toggle="modal"
                                            data-target="#editdiagnosis{{ $xray->id }}"
                                            title="Edit diagnosis"><i class="fa fa-edit"></i></button>

                                        <a type="button" class="btn btn-info btn-sm rounded-10"
                                              href="{{route('images.show',$xray->id)}}"
                                            title="Details"><i class="fa fa-eye"></i></a>

                                        {{-- <button type="button" class="btn btn-danger btn-sm rounded-10" data-toggle="modal"
                                            data-target="#delete{{ $xray->id }}"
                                            title="Delete"><i class="fa fa-trash"></i></button> --}}
                                    </td>
                                </tr>


                                {{-- Modal لحذف الصورة --}}
                                <div class="modal fade" id="delete{{ $xray->id }}" tabindex="-1" role="dialog"
                                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="exampleModalLabel">Delete  Image</h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <form action="{{route('images.destroy', $xray->id)}}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    Are you sure you want to delete this image?
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary rounded-10" data-dismiss="modal">Close</button>
                                                        <button type="submit" class="btn btn-danger rounded-10">Delete</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            {{-- Modal تعديل التشخيص --}}
                                                        <div class="modal fade" id="editdiagnosis{{ $xray->id }}" tabindex="-1" role="dialog"
                                                            aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                            <div class="modal-dialog modal-lg" role="document">
                                                                <div class="modal-content">
                                                                    <div class="modal-header">
                                                                        <h5 class="modal-title" id="exampleModalLabel">
                                                                            Edit Diagnosis
                                                                        </h5>
                                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                            <span aria-hidden="true">&times;</span>
                                                                        </button>
                                                                    </div>
                                                                    <div class="modal-body">

                                                                        <form action="{{route('image.update_diagnosis',$xray->id )}}" method="POST" enctype="multipart/form-data">
                                                                            {{ method_field('patch') }}
                                                                            @csrf
                                                                            <div class="row">
                                                                                <input  type="hidden"  name="doctor_id" class="form-control" id="doctor_id"  value="{{session('user')->id}}">
                                                                            <div class="col-lg-5" >
                                                                                <div class="card mb-4">
                                                                                    <div class="card-body text-center" style="height: 335px" >

                                                                                            <img  src="{{url('xray_images/'.$xray->picture)}}"  class="img-fluid" style="width: 280px;height: 220px" id="image1">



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

                                                                            <div class="col-lg-7">
                                                                                <div class="card mb-4">
                                                                                    <div class="card-body">
                                                                                        <fieldset class="row" >
                                                                                            <div class="col-sm-12 col-md-12">
                                                                                                <div class="form-group">
                                                                                                  <label for="patient_id">Patient </label>
                                                                                                  <input disabled type="text" name="patient_id" class="form-control" id="patient_id"
                                                                                                  value="{{$xray->patients->name}}">
                                                                                                </div>
                                                                                            </div>

                                                                                            <div class="col-sm-12 col-md-12">
                                                                                                <div class="form-group">
                                                                                                  <label for="name">Request Title </label>
                                                                                                  <input disabled type="text" name="name" class="form-control" id="name"
                                                                                                  value="{{$xray->name}}">
                                                                                                </div>
                                                                                            </div>

                                                                                            <div class="col-sm-12 col-md-12">
                                                                                                <div class="form-group">
                                                                                                  <label for="result">Ai Result </label>
                                                                                                 <textarea readonly class="form-control" name="result" id="result"  rows="3">{{$xray->result}}</textarea>
                                                                                                </div>
                                                                                            </div>

                                                                                        </fieldset>

                                                                                        </div>
                                                                                    </div>

                                                                                </div>

                                                                                <div class="col-sm-12 col-md-12">
                                                                                    <div class="form-group">
                                                                                      <label for="diagonosis">Write Diagonosis </label>
                                                                                     <textarea required class="form-control" name="diagonosis" id="diagonosis"  rows="3">{{$xray->diagonosis}}</textarea>
                                                                                    </div>
                                                                                </div>
                                                                            </div>




                                                                            <div class="modal-footer">
                                                                                <button type="button" class="btn btn-secondary rounded-10" data-dismiss="modal">Close</button>
                                                                                <button type="submit" class="btn btn-success rounded-10">Save</button>
                                                                            </div>
                                                                        {{-- </form> --}}
                                                                    </div>

                                                                </div>
                                                            </div>
                                                        </div>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>



@endsection
@section('js')

@endsection
