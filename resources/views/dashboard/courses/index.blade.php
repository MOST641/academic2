@extends('dashboard.parent')
@section('content')
    <section class="content">
        <div class="row">
            <div class="col-md-12">

                <!-- /.card -->
                <div class="card card-success">
                    <div class="card-header">
                        <h3 class="card-title">Courses</h3>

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
                                    <th>Course Description</th>
                                    <th>Course Category</th>
                                    <th>Course Trainer </th>
                                    <th>Course Price</th>
                                    <th>Course Image</th>
                                    <th>Created_At </th>
                                    <th>Actions </th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($courses as $course)
                                    <tr>
                                        <td>{{ $loop->index + 1 }}</td>
                                        <td>{{ $course->course_name }}</td>
                                        <td>{{ $course->course_description }}</td>
                                        <td>{{ $course->cat->name }}</td>
                                        <td>
                                            {{ \App\Models\User::where('type', '2')->where('id', $course->trainer_id)->first()->name }}
                                        </td>
                                        <td>{{ $course->course_price }}</td>
                                        <td>
                                            <ul class="list-inline">
                                                <li class="list-inline-item">
                                                    <div style="max-height: 150px;max-width: 150px; overflow: hidden">
                                                        <button
                                                            style="cursor: zoom-in;height:80px;width:80px;border-radius:6px;overflow: hidden"
                                                            type="button" class="btn p-0" data-toggle="modal"
                                                            data-target="#showImage{{ $course->id }}">

                                                            <img class="img-fluid img-table"
                                                                title="اضغط على الصورة لاظهارها بشكل كبير"
                                                                src="{{ $course->course_image ? asset('images/courses/' . $course->course_image) : asset('images/no-image.png') }}">


                                                        </button>
                                                    </div>
                                                </li>
                                            </ul>
                                        </td>
                                        <td>{{ $course->created_at }}</td>
                                        <td class="text-center py-0 align-middle">
                                            <div class="btn-group btn-group-sm">
                                                <a href="{{ route('courses.edit', $course->id) }}"
                                                    class="btn btn-primary"><i class="fas fa-edit"></i></a>
                                                <form class="btn-group btn-group-sm"
                                                    action="{{ route('courses.delete', $course->id) }}" method="POST">
                                                    @csrf
                                                    <button class="btn btn-danger"><i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                                <a href="{{ route('coursesTraner.show', $course->id) }}"
                                                    class="btn btn-primary"><i class="fas fa-eye"></i></a>
                                            </div>
                                        </td>
                                    </tr>
                                    <div class="modal fade" id="showImage{{ $course->id }}">
                                        <div class="modal-dialog modal-dialog-centered modal-md">
                                            <div class="modal-content" style="position: relative;">


                                                <button style="position: absolute;right: 10px;top: 7px;z-index: 999"
                                                    type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>

                                                <div class="modal-body p-0" style="width: 500px;height:500px">

                                                    <img class="img-modle"
                                                        style="width: 500px;height: 500px;object-fit: cover;">
                                                </div>
                                            </div>
                                            <!-- /.modal-content -->
                                        </div>
                                        <!-- /.modal-dialog -->
                                    </div>
                                    <!-- /.modal -->
                                @empty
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
