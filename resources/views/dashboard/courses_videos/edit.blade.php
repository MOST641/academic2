@extends('dashboard.parent')
@section('content')
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
                <!-- left column -->
                <div class="col-md-12">
                    <!-- jquery validation -->
                    <div class="card card-primary">
                        <div class="card-header">
                            <h3 class="card-title">Edit Courses Videos | {{$video->Course->course_name}} </h3>
                        </div>
                        <!-- /.card-header -->
                        <!-- form start -->
                        <form id="quickForm" action="{{ route('video.update') }} " method="post"
                            enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="id" value={{$video->id}}>
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="course_id">Course</label>
                                    <select id="course_id" class="form-control custom-select" name="course_id">
                                        <option value="{{ $video->course_id }}">{{ $video->Course->course_name }}</option>
                                        @foreach ($courses as $course)
                                           
                                            <option value="{{ $course->id }}">{{ $course->course_name }}</option>
                                        @endforeach

                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="title">Title</label>
                                    <input type="text" name="title" class="form-control" id="title"
                                        value="{{$video->name}}">
                                </div>

                                          <video style="width: 150px" src="{{asset('images/courses-video/' . $video->path)}}" loop="" controls="" class="main-video" __idm_id__="10608641"></video>  

                                <div class="form-group">
                                    <label for="image">video</label>
                                    <div class="input-group">
                                        <div class="custom-file">
                                            <input type="file" class="custom-file-input" id="path" name="path">
                                            <label class="custom-file-label" for="path">Choose file</label>
                                        </div>
                                        <div class="input-group-append">
                                            <span class="input-group-text">Upload</span>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <!-- /.card-body -->
                            <div class="card-footer">
                                <button type="submit" class="btn btn-primary">Submit</button>
                            </div>
                        </form>
                    </div>
                    <!-- /.card -->
                </div>
                <!--/.col (left) -->
                <!-- right column -->
                <div class="col-md-6">

                </div>
                <!--/.col (right) -->
            </div>
            <!-- /.row -->
        </div><!-- /.container-fluid -->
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
