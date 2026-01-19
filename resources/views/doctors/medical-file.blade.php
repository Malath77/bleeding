@extends('layouts.master')
@section('css')
    {{-- toastr_css --}}
@endsection
@section('page-header')
<!-- breadcrumb -->
@section('PageTitle')
Add Diagnosis to Patient Medical Record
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

                {{-- زر إضافة تشخيص --}}
                <button type="button" class="button x-small rounded-10" data-toggle="modal" data-target="#addDiagnosisModal">
                    Add Diagnosis
                </button>
                <br><br>

                {{-- جدول استعراض التشخيصات --}}
                <div class="table-responsive">
                    <table id="datatable" class="table  table-hover table-sm table-bordered p-0" data-page-length="50"
                        style="text-align: center">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Patient Name</th>
                                <th>Diagnosis</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ([] as $diagnosis)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $diagnosis->patient_name }}</td>
                                    <td>{{ $diagnosis->diagnosis }}</td>
                                    <td>{{ $diagnosis->date }}</td>
                                    <td>
                                        <button type="button" class="btn btn-info btn-sm rounded-10" data-toggle="modal"
                                            data-target="#edit{{ $diagnosis->id }}"
                                            title="Edit"><i class="fa fa-edit"></i></button>
                                        <button type="button" class="btn btn-danger btn-sm rounded-10" data-toggle="modal"
                                            data-target="#delete{{ $diagnosis->id }}"
                                            title="Delete"><i class="fa fa-trash"></i></button>
                                    </td>
                                </tr>

                                {{-- Modal لتعديل التشخيص --}}
                                <div class="modal fade" id="edit{{ $diagnosis->id }}" tabindex="-1" role="dialog"
                                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="exampleModalLabel">Edit Diagnosis</h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <form action="#" method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="form-group">
                                                        <label for="patient_name">Patient Name</label>
                                                        <input type="text" class="form-control" id="patient_name" name="patient_name" value="{{ $diagnosis->patient_name }}" required>
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="diagnosis">Diagnosis</label>
                                                        <textarea class="form-control" id="diagnosis" name="diagnosis" rows="3" required>{{ $diagnosis->diagnosis }}</textarea>
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="date">Date</label>
                                                        <input type="date" class="form-control" id="date" name="date" value="{{ $diagnosis->date }}" required>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary rounded-10" data-dismiss="modal">Close</button>
                                                        <button type="submit" class="btn btn-success rounded-10">Update</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- Modal لحذف التشخيص --}}
                                <div class="modal fade" id="delete{{ $diagnosis->id }}" tabindex="-1" role="dialog"
                                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="exampleModalLabel">Delete Diagnosis</h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <form action="#" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    Are you sure you want to delete this diagnosis?
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary rounded-10" data-dismiss="modal">Close</button>
                                                        <button type="submit" class="btn btn-danger rounded-10">Delete</button>
                                                    </div>
                                                </form>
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

{{-- Modal لإضافة تشخيص جديد --}}
<div class="modal fade" id="addDiagnosisModal" tabindex="-1" role="dialog" aria-labelledby="addDiagnosisModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addDiagnosisModalLabel">Add Diagnosis</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="#" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="patient_name">Patient Name</label>
                        <input type="text" class="form-control" id="patient_name" name="patient_name" required>
                    </div>
                    <div class="form-group">
                        <label for="diagnosis">Diagnosis</label>
                        <textarea class="form-control" id="diagnosis" name="diagnosis" rows="3" required></textarea>
                    </div>
                    <div class="form-group">
                        <label for="date">Date</label>
                        <input type="date" class="form-control" id="date" name="date" required>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary rounded-10" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-success rounded-10">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
@section('js')
    {{-- toastr_js --}}
@endsection
