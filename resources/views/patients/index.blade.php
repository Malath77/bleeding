@extends('layouts.master')
@section('css')
    {{-- toastr_css --}}

{{-- @section('title')

@stop
@endsection --}}
@section('page-header')
<!-- breadcrumb -->
@section('PageTitle')
Patient Accounts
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
            {{-- <button type="button" class="button x-small rounded-10" data-toggle="modal" data-target="#exampleModal">
               New patient
            </button> --}}
            <a type="button" class="button x-small rounded-10" href="{{route('patients.create')}}">
                New patient
             </a>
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
                                    {{-- <button type="button" class="btn btn-info btn-sm rounded-10" data-toggle="modal"
                                        data-target="#edit{{ $patient->id }}"
                                        title="Update"><i class="fa fa-edit"></i></button> --}}
                                    <a type="button" class="btn btn-info btn-sm rounded-10"
                                       href="{{route('patients.edit',$patient->id)}}"
                                        title="Update"><i class="fa fa-edit"></i></a>


                                    <button type="button" class="btn btn-danger btn-sm rounded-10" data-toggle="modal"
                                    data-target="#delete{{ $patient->id }}"
                                    title="Delete"><i
                                        class="fa fa-trash"></i></button>

                                </td>
                            </tr>
      {{-- ============== زر تعديل الحسابات --}}
                            <!-- edit_modal_patient -->
                            <div class="modal fade" id="edit{{ $patient->id }}" tabindex="-1" role="dialog"
                                aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-md" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 style="font-family: 'Cairo', sans-serif;" class="modal-title"
                                                id="exampleModalLabel">
                                                Update patient Data
                                            </h5>
                                            <button type="button" class="close" data-dismiss="modal"
                                                aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <!-- Edit_form -->
                                            <form action="{{ route('patients.update', $patient->id) }}" method="post" enctype="multipart/form-data">
                                                {{ method_field('patch') }}
                                                @csrf

                                                        <fieldset class="row" >
                                                            <input type="hidden" value="4" name="role_id">
                                                            <div class="col-sm-12 col-md-12">
                                                                <div class="form-group">
                                                                <label for="name">Full Name</label>
                                                                <input required type="text" name="name" class="form-control" id="name" value="{{ $patient->name }}" autofocus>
                                                                </div>
                                                            </div>

                                                            <div class="col-sm-12 col-md-6">
                                                                <div class="form-group">
                                                                <label for="phone">Phone</label>
                                                                <input required type="number" name="phone" class="form-control" id="phone" value="{{ $patient->phone }}">
                                                                </div>
                                                            </div>

                                                            <div class="col-sm-12 col-md-6">
                                                                <div class="form-group">
                                                                <label for="email"> Email </label>
                                                                <input required class="form-control" type="email" name="email"
                                                                    id="email" value="{{ $patient->email }}">
                                                                </div>
                                                            </div>

                                                            <div class="col-sm-12 col-md-12">
                                                                <div class="form-group">
                                                                <label for="address">Address</label>
                                                                <input required type="text" name="address" class="form-control" id="address" value="{{ $patient->address }}" >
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

                            <!-- delete_modal_patient -->
                            <div class="modal fade" id="delete{{ $patient->id }}" tabindex="-1" role="dialog"
                                aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 style="font-family: 'Cairo', sans-serif;" class="modal-title"
                                                id="exampleModalLabel">
                                                Delete patient Account
                                            </h5>
                                            <button type="button" class="close" data-dismiss="modal"
                                                aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <form action="{{ route('patients.destroy', $patient->id) }}" method="post" enctype="multipart/form-data">
                                                {{ method_field('Delete') }}
                                                @csrf
                                                Are you sure you want to delete this account ?
                                                <input id="id" type="hidden" name="id" class="form-control"
                                                    value="{{ $patient->id }}">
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

<!-- add_modal_patient -->
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-md" role="document" >
        <div class="modal-content">
            <div class="modal-header">
                <h5 style="font-family: 'Cairo', sans-serif;" class="modal-title" id="exampleModalLabel">
                    Add patient Account
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <!-- add_form -->
                <form action="{{ route('patients.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <fieldset class="row" >
                        <input type="hidden" value="4" name="role_id">
                        <div class="col-sm-12 col-md-12">
                            <div class="form-group">
                            <label for="name">Full Name</label>
                            <input required type="text" name="name" class="form-control" id="name"  autofocus>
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

                          <div class="col-sm-12 col-md-12">
                            <div class="form-group">
                            <label for="address">Address</label>
                            <input required type="text" name="address" class="form-control" id="address" >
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
