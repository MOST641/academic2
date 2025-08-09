@extends('dashboard.parent')
@section('content')
    <section class="content">
        <div class="row">
            <div class="col-md-12">

                <!-- /.card -->
                <div class="card card-info">
                    <div class="card-header">
                        <h3 class="card-title text-capitalize ">Course Vedio | {{ $course }}</h3>

                        <div class="card-tools">
                            <button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
                                <i class="fas fa-minus"></i>
                            </button>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Course Name</th>
                                    <th>title</th>
                                    <th>path</th>
                                    <th>Actions</th>


                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($course_v as $v)
                                    <tr>
                                        <td>{{ $loop->index + 1 }}</td>
                                        <td>{{ $v->Course->course_name }}</td>
                                        <td>{{ $v->name }}</td>
                                        <td>
                                          <video style="width: 150px" src="{{asset('images/courses-video/' . $v->path)}}" loop="" controls="" class="main-video" __idm_id__="10608641"></video>  
                                        </td>
                                        <td class="text-center py-0 align-middle">
                                            <div class="btn-group btn-group-sm">
                                                <a href="#" class="btn btn-primary"><i class="fas fa-edit"></i></a>
                                                <form class="btn-group btn-group-sm"
                                                    action="{{ route('video.delete', $v->id) }}" method="POST">
                                                    @csrf
                                                    <button class="btn btn-danger"><i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td class="text-center" colspan="5">
                                            <strong>
                                                No Course Video
                                            </strong>
                                        </td>
                                    </tr>
                                    
                                @endforelse
                            </tbody>

                        </table>
                    </div>
                    <!-- /.card-body -->
                </div>
                <!-- /.card -->
            </div>
        </div>

    </section>
@endsection
