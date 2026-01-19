@extends('layouts.master')
@section('css')
    {{-- toastr_css --}}

{{-- @section('title')

@stop
@endsection --}}
@section('page-header')
<!-- breadcrumb -->
@section('PageTitle')
Patient List
@stop
<!-- breadcrumb -->
@endsection
@section('content')
<!-- row -->
<div class="row">


{{-- @if ($errors->any())
    <div class="error">{{ $errors->first('Name') }}</div>
@endif --}}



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

  {{-- ============== جدول قائمة الحسابات --}}
            <div class="table-responsive">
                <table id="datatable" class="table  table-hover table-sm table-bordered p-0" data-page-length="50"
                    style="text-align: center">
                    <thead>
                        <tr>
                            {{-- <th>#</th> --}}
                            <th>ID</th>
                            <th>Name</th>
                            <th>Midical ID</th>
                            <th>Email</th>
                            <th>Phone</th>
                            {{-- <th>Added At</th> --}}
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 0; ?>
                        @foreach ($patients as $patient)
                            <tr>
                                <?php $i++; ?>
                                <td>{{$loop->iteration}}</td>
                                <td>{{$patient->name}}</td>
                                <td>{{$patient->midical_id}}</td>
                                <td>{{$patient->email}}</td>
                                <td>{{$patient->phone}}</td>
                                {{-- <td>{{$patient->created_at }}</td> --}}
                                <td>
                                    <button type="button" class="btn btn-primary btn-sm rounded-10" data-toggle="modal"
                                    data-target="#send{{ $patient->id }}"
                                    title="Send Request"><i class="fa fa-plus"></i></button>

                                    <a type="button" class="btn btn-info btn-sm rounded-10"
                                      href="{{route('patient.images',$patient->id)}}"
                                        title="Records"><i class="fa fa-list"></i></a>
                                </td>
                            </tr>

                               <!-- edit_modal_patient -->
                               <div class="modal fade" id="send{{ $patient->id }}" tabindex="-1" role="dialog"
                                aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-md" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 style="font-family: 'Cairo', sans-serif;" class="modal-title"
                                                id="exampleModalLabel">
                                                Send Request
                                            </h5>
                                            <button type="button" class="close" data-dismiss="modal"
                                                aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <!-- Edit_form -->
                                            <form action="{{ route('request.send') }}" method="post" enctype="multipart/form-data">
                                                {{ method_field('post') }}
                                                @csrf

                                                        <fieldset class="row" >
                                                            <input type="hidden" value="{{session('user')->id}}" name="doctor_id">
                                                            <input type="hidden" value="{{$patient->id}}" name="patient_id">

                                                            <div class="col-sm-12 col-md-12">
                                                                <div class="form-group">
                                                                <label for="ppp">Patient Name</label>
                                                                <input disabled type="text" name="ppp" class="form-control" id="ppp"  value="{{$patient->name}}">
                                                                </div>
                                                            </div>

                                                            <div class="col-sm-12 col-md-12">
                                                                <div class="form-group">
                                                                <label for="name">Request title</label>
                                                                <input required type="text" name="name" class="form-control" id="name"  autofocus>
                                                                </div>
                                                            </div>

                                                            <div class="col-sm-12 col-md-12">
                                                                <div class="form-group">
                                                                <label for="description">Request Description</label>
                                                               <textarea name="description" id="description" class="form-control"  rows="3"></textarea>
                                                                </div>
                                                            </div>

                                                        </fieldset>


                                                <div class="modal-footer mt-3">
                                                    <button type="button" class="btn btn-secondary rounded-10"
                                                        data-dismiss="modal">Close</button>
                                                    <button type="submit"
                                                        class="btn btn-success rounded-10">Send </button>
                                                </div>
                                            </form>

                                        </div>
                                    </div>
                                </div>
                            </div>


                        @endforeach
                    </tbody>
                </table>
           {{-- ============== نهاية جدول قائمة الحسابات  --}}
            </div>
        </div>
    </div>
</div>



</div>

<!-- row closed -->
@endsection
@section('js')

@endsection
