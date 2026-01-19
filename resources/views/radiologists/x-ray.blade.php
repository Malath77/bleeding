@extends('layouts.master')
@section('css')
    {{-- toastr_css --}}
@endsection
@section('page-header')
<!-- breadcrumb -->
@section('PageTitle')
Upload and View CT Image Detailss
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

                {{-- زر تحميل الصور --}}
                <button type="button" class="button x-small rounded-10" data-toggle="modal" data-target="#uploadModal">
                    Upload CT Image
                </button>
                <br><br>

                {{-- جدول استعراض الصور --}}
                <div class="table-responsive">
                    <table id="datatable" class="table  table-hover table-sm table-bordered p-0" data-page-length="50"
                        style="text-align: center">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Image Name</th>
                                <th>Uploaded At</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ([] as $xray)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $xray->image_name }}</td>
                                    <td>{{ $xray->created_at }}</td>
                                    <td>
                                        <button type="button" class="btn btn-info btn-sm rounded-10" data-toggle="modal"
                                            data-target="#view{{ $xray->id }}"
                                            title="View"><i class="fa fa-eye"></i></button>
                                        <button type="button" class="btn btn-danger btn-sm rounded-10" data-toggle="modal"
                                            data-target="#delete{{ $xray->id }}"
                                            title="Delete"><i class="fa fa-trash"></i></button>
                                    </td>
                                </tr>

                                {{-- Modal لعرض الصورة --}}
                                <div class="modal fade" id="view{{ $xray->id }}" tabindex="-1" role="dialog"
                                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog modal-lg" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="exampleModalLabel">View CT Image Details</h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <img src="{{ asset('storage/' . $xray->image_path) }}" alt="X-Ray Image" style="width:100%;">
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary rounded-10" data-dismiss="modal">Close</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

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
                                                <form action="#" method="POST">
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
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modal لتحميل الصور --}}
<div class="modal fade" id="uploadModal" tabindex="-1" role="dialog" aria-labelledby="uploadModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="uploadModalLabel">Upload CT Image</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="#" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <label for="image">Select Image</label>
                        <input type="file" class="form-control" id="image" name="image" required>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary rounded-10" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-success rounded-10">Upload</button>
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
