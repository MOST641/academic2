@extends('dashboard.parent')
@section('content')
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul style="margin-bottom: 0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
                <!-- left column -->
                <div class="col-md-12">
                    <!-- general form elements -->
                    <div class="card card-primary">
                        <div class="card-header">
                            <h3 class="card-title"> Edit Courses</h3>
                        </div>
                        <!-- /.card-header -->
                        <!-- form start -->
                        <form action="{{ route('courses.update') }}" method="post" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="id" value="{{ $course->id }}">
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Courses Name </label>
                                    <input type="text" class="form-control" id="exampleInputEmail1" name="course_name"
                                        value="{{ $course->course_name }}">
                                </div>
                                <div class="form-group">
                                    <label for="inputDescription">Courses Description</label>
                                    <textarea id="inputDescription" name="course_description" class="form-control" rows="4">{{ $course->course_description }}</textarea>
                                </div>
                                <div class="form-group">
                                    <label for="cat_id">Categories</label>
                                    <select id="cat_id" class="form-control custom-select" name="cat_id">
                                        <option value="{{ $course->cat->id }}">{{ $course->cat->name }}</option>
                                        @foreach ($cats as $cat)
                                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="inputStatus">Trainer</label>
                                    <select id="inputStatus" name="trainer_id" class="form-control custom-select" disabled>

                                        <option value="{{ $course->trainer->id }}">{{ $course->trainer->name }}</option>
                                        @foreach ($trainers as $tranier)
                                            <option value="{{ $tranier->id }}">{{ $tranier->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Courses Price </label>
                                    <input type="text" name="course_price" class="form-control" id="exampleInputEmail1"
                                        value="{{ $course->course_price }}">
                                </div>
                                <div class="form-group">
                                    <div class="row d-flex align-items-center">
                                        <div class="col-2 p-0" style="max-height: 180px;max-width:180px;overflow: hidden;">
                                            <button style="cursor: zoom-in" type="button" class="btn p-0 w-100"
                                                data-toggle="modal" data-target="#modal-default">
                                                <img style="width: 100px;
                                                        height: 100px;
                                                        object-fit: cover;"
                                                    class="img-table " title="اضغط على الصورة لاظهارها بشكل كبير"
                                                    src="{{ $course->course_image ? asset('images/courses/' . $course->course_image) : asset('images/no-image.png') }}">
                                            </button>

                                        </div>
                                        <div>
                                            <label for="exampleInputFile">Courses Image</label>
                                            <div class="input-group">
                                                <div class="custom-file">
                                                    <input type="file" name="course_image" class="custom-file-input"
                                                        id="exampleInputFile">
                                                    <label class="custom-file-label" for="exampleInputFile">Choose
                                                        file</label>
                                                </div>
                                                <div class="input-group-append">
                                                    <span class="input-group-text">Upload</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer">
                                <button type="submit" class="btn btn-outline-primary">Update</button>
                            </div>
                        </form>
                    </div>
                    <div class="modal fade" id="modal-default">
                        <div class="modal-dialog modal-dialog-centered modal-md">
                            <div class="modal-content" style="position: relative">

                                <button style="position: absolute;right: 10px;top: 7px;z-index: 999" type="button"
                                    class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                                <div class="modal-body p-0">
                                    <img class="img-fluid img-modle"
                                        style="width: 500px;height: 500px;object-fit: cover;">
                                </div>
                            </div>
                            <!-- /.modal-content -->
                        </div>
                        <!-- /.modal-dialog -->
                    </div>
                    <!-- /.modal -->

                </div>
            </div>
    </section>
@endsection
