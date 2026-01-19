@extends('layouts.master')
@section('css')
    {{-- toastr_css --}}

{{-- @section('title')

@stop
@endsection --}}
@section('page-header')
<!-- breadcrumb -->
@section('PageTitle')
Doctor Accounts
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
{{-- ============== زر الاضافة --}}
            <button type="button" class="button x-small rounded-10" data-toggle="modal" data-target="#exampleModal">
               New Doctor
            </button>
            <br><br>
 {{-- ============== نهاية زر الاضافة --}}

  {{-- ============== جدول قائمة الحسابات --}}
            <div class="table-responsive">
                <table id="datatable" class="table  table-hover table-sm table-bordered p-0" data-page-length="50"
                    style="text-align: center">
                    <thead>
                        <tr>
                            {{-- <th>#</th> --}}
                            <th>ID</th>
                            <th>Name</th>
                            <th>User Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            {{-- <th>Speciality</th> --}}
                            {{-- <th>Sub Speciality</th> --}}
                            {{-- <th>Added At</th> --}}
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 0; ?>
                        @foreach ($doctors as $doctor)
                            <tr>
                                <?php $i++; ?>
                                <td>{{$loop->iteration}}</td>
                                <td>{{$doctor->name}}</td>
                                <td>{{$doctor->username}}</td>
                                <td>{{$doctor->email}}</td>
                                <td>{{$doctor->phone}}</td>
                                {{-- <td>{{$doctor->speciality}}</td> --}}
                                {{-- <td>{{$doctor->subspeciality}}</td> --}}
                                {{-- <td>{{$doctor->created_at }}</td> --}}
                                <td>
                                    <button type="button" class="btn btn-info btn-sm rounded-10" data-toggle="modal"
                                        data-target="#edit{{ $doctor->id }}"
                                        title="Update"><i class="fa fa-edit"></i></button>


                                    <button type="button" class="btn btn-danger btn-sm rounded-10" data-toggle="modal"
                                    data-target="#delete{{ $doctor->id }}"
                                    title="Delete"><i
                                        class="fa fa-trash"></i></button>

                                </td>
                            </tr>
      {{-- ============== زر تعديل الحسابات --}}
                            <!-- edit_modal_doctor -->
                            <div class="modal fade" id="edit{{ $doctor->id }}" tabindex="-1" role="dialog"
                                aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-md" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 style="font-family: 'Cairo', sans-serif;" class="modal-title"
                                                id="exampleModalLabel">
                                                Update Doctor Data
                                            </h5>
                                            <button type="button" class="close" data-dismiss="modal"
                                                aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <!-- Edit_form -->
                                            <form action="{{ route('doctors.update', $doctor->id) }}" method="post" enctype="multipart/form-data">
                                                {{ method_field('patch') }}
                                                @csrf

                                                        <fieldset class="row" >
                                                            <input type="hidden" value="2" name="role_id">

                                                            <div class="col-sm-6 col-md-6">
                                                                <div class="form-group">
                                                                <label for="name">Full Name</label>
                                                                <input required type="text" name="name" class="form-control" id="name" value="{{ $doctor->name }}" autofocus>
                                                                </div>
                                                            </div>

                                                            <div class="col-sm-6 col-md-6">
                                                                <div class="form-group">
                                                                <label for="username">User Name</label>
                                                                <input required type="text" name="username" class="form-control" id="username" value="{{ $doctor->username }}" >
                                                                </div>
                                                            </div>

                                                            <div class="col-sm-12 col-md-6">
                                                                <div class="form-group">
                                                                <label for="phone">Phone</label>
                                                                <input required type="number" name="phone" class="form-control" id="phone" value="{{ $doctor->phone }}">
                                                                </div>
                                                            </div>

                                                            <div class="col-sm-12 col-md-6">
                                                                <div class="form-group">
                                                                <label for="email"> Email </label>
                                                                <input required class="form-control" type="email" name="email"
                                                                    id="email" value="{{ $doctor->email }}">
                                                                </div>
                                                            </div>

                                                            <div class="col-sm-12 col-md-6">
                                                                <div class="form-group">
                                                                <label for="password"> Password </label>
                                                                <input  class="form-control" type="password" name="password" id="password">
                                                                </div>
                                                            </div>

                                                            <div class="col-sm-12 col-md-6">
                                                                <div class="form-group">
                                                                <label for="c_password"> Confirm Password </label>
                                                                <input  class="form-control" type="password" name="password_confirmation" id="c_password">
                                                                </div>
                                                            </div>



                                                        </fieldset>


                                                <div class="modal-footer mt-3">
                                                    <button type="button" class="btn btn-secondary rounded-10"
                                                        data-dismiss="modal">Close</button>
                                                    <button type="submit"
                                                        class="btn btn-success rounded-10">Update </button>
                                                </div>
                                            </form>

                                        </div>
                                    </div>
                                </div>
                            </div>
           {{-- ============== نهاية تعديل الحسابات --}}
            {{-- ============== زر حذف الحسابات --}}

                            <!-- delete_modal_doctor -->
                            <div class="modal fade" id="delete{{ $doctor->id }}" tabindex="-1" role="dialog"
                                aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 style="font-family: 'Cairo', sans-serif;" class="modal-title"
                                                id="exampleModalLabel">
                                                Delete Doctor Account
                                            </h5>
                                            <button type="button" class="close" data-dismiss="modal"
                                                aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <form action="{{ route('doctors.destroy', $doctor->id) }}" method="post" enctype="multipart/form-data">
                                                {{ method_field('Delete') }}
                                                @csrf
                                                Are you sure you want to delete this account ?
                                                <input id="id" type="hidden" name="id" class="form-control"
                                                    value="{{ $doctor->id }}">
                                                <div class="modal-footer mt-3">
                                                    <button type="button" class="btn btn-secondary rounded-10"
                                                        data-dismiss="modal">Close</button>
                                                    <button type="submit"
                                                        class="btn btn-danger rounded-10">Delete </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>

                  {{-- ============== نهاية تعديل الحسابات --}}


                        @endforeach
                    </tbody>
                </table>
           {{-- ============== نهاية جدول قائمة الحسابات  --}}
            </div>
        </div>
    </div>
</div>


 {{-- ============== جزء إضافة حساب  --}}

<!-- add_modal_doctor -->
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-md" role="document" >
        <div class="modal-content">
            <div class="modal-header">
                <h5 style="font-family: 'Cairo', sans-serif;" class="modal-title" id="exampleModalLabel">
                    Add doctor Account
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <!-- add_form -->
                <form action="{{ route('doctors.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <fieldset class="row" >
                        <input type="hidden" value="2" name="role_id">

                        <div class="col-sm-6 col-md-6">
                            <div class="form-group">
                            <label for="name">Full Name</label>
                            <input required type="text" name="name" class="form-control" id="name"  autofocus>
                            </div>
                        </div>

                        <div class="col-sm-6 col-md-6">
                            <div class="form-group">
                            <label for="username">User Name</label>
                            <input required type="text" name="username" class="form-control" id="username" >
                            </div>
                        </div>

                        <div class="col-sm-12 col-md-6">
                            <div class="form-group">
                            <label for="phone">Phone</label>
                            <input required type="number" name="phone" class="form-control" id="phone">
                            </div>
                        </div>

                          <div class="col-sm-12 col-md-6">
                            <div class="form-group">
                              <label for="email"> Email </label>
                              <input required class="form-control" type="email" name="email"
                                id="email">
                            </div>
                          </div>
{{--
                          <div class="col-sm-12 col-md-6">
                            <div class="form-group">
                            <label for="speciality">Speciality</label>
                            <input required type="text" name="speciality" class="form-control" id="speciality" >
                            </div>
                        </div>

                        <div class="col-sm-12 col-md-6">
                            <div class="form-group">
                            <label for="subspeciality">Sub Speciality</label>
                            <input required type="text" name="subspeciality" class="form-control" id="subspeciality"  >
                            </div>
                        </div> --}}

                          <div class="col-sm-12 col-md-6">
                            <div class="form-group">
                              <label for="password"> Password </label>
                              <input  class="form-control" type="password" name="password" id="password">
                            </div>
                          </div>

                          <div class="col-sm-12 col-md-6">
                            <div class="form-group">
                              <label for="c_password"> Confirm Password </label>
                              <input  class="form-control" type="password" name="password_confirmation" id="c_password">
                            </div>
                          </div>



                    </fieldset>

            </div>
            <div class="modal-footer mt-3">
                <button type="button" class="btn btn-secondary rounded-10"
                    data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-success rounded-10">Save </button>
            </div>
            </form>

        </div>
    </div>
</div>

</div>

<!-- row closed -->
@endsection
@section('js')

@endsection
