@extends('dashboard.parent')
@section('content')
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <!-- left column -->
                <div class="col-12">
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach($errors->all() as $error)
                                    <li>{{$error}}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>

                <div class="col-md-12">
                    <!-- general form elements -->
                    <div class="card card-primary">
                        <div class="card-header">
                            <h3 class="card-title"> Create Courses</h3>
                        </div>
                        <!-- /.card-header -->
                        <!-- form start -->
                        <form action="{{ route('courses.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="course_name">Courses Name </label>
                                    <input type="text" class="form-control" id="course_name" name="course_name"
                                        placeholder="Enter Courses Name">
                                </div>
                                <div class="form-group">
                                    <label for="course_description">Courses Description</label>
                                    <textarea id="course_description" class="form-control" rows="4" name="course_description"></textarea>
                                </div>
                                <div class="form-group">
                                    <label for="cat_id">Categories</label>
                                    <select id="cat_id" class="form-control custom-select" name="cat_id">
                                        <option selected="" disabled="">Select Cat ...</option>
                                        @foreach ($cats as $cat)
                                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="trainer_id">Trainer</label>
                                    <select id="trainer_id" class="form-control custom-select" name="trainer_id">
                                        <option selected="" disabled="">Select Trainer ...</option>
                                        @foreach ($trainers as $trainer)
                                            <option value="{{ $trainer->id }}">{{ $trainer->name }}</option>
                                        @endforeach


                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="courses_price">Courses Price </label>
                                    <input type="text" class="form-control" id="courses_price" name="course_price"
                                        placeholder="Enter Courses Price">
                                </div>
                                <div class="form-group">
                                    <label for="exampleInputFile">Courses Image</label>
                                    <div class="input-group">
                                        <div class="custom-file">
                                            <input type="file" class="custom-file-input" id="courses_image"
                                                name="course_image">
                                            <label class="custom-file-label" for="courses_image">Choose file</label>
                                        </div>
                                        <div class="input-group-append">
                                            <span class="input-group-text">Upload</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card-footer">
                                <button type="submit" class="btn btn-info">Submit</button>
                            </div>
                        </form>
                    </div>

                </div>
            </div>
    </section>
@endsection
@section('scripts')
    <script src="{{ asset('cms/plugins/bs-custom-file-input/bs-custom-file-input.min.js') }}"></script>
    <script>
        $(function() {
            bsCustomFileInput.init();
        });
    </script>
@endsection
