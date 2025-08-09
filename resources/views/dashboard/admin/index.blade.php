@extends('dashboard.parent')
@section('content')
    <section class="content">
        <div class="row">
            <div class="col-md-12">

                <!-- /.card -->
                <div class="card card-danger">
                    <div class="card-header">
                        <h3 class="card-title">Admins</h3>

                        <div class="card-tools">
                            <button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
                                <i class="fas fa-minus"></i>
                            </button>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <table class="table text-center">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Image</th>
                                    <th>Created_At</th>
                                    <th>Actions</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($admins as $admin)
                                    <tr>
                                        <td>{{ $loop->index + 1 }}</td>
                                        <td class="text-capitalize">{{ $admin->name }}</td>
                                        <td> {{ $admin->email }}</td>
                                        <td>
                                            <ul class="list-inline">
                                                <li class="list-inline-item">
                                                    <div style="max-height: 150px;max-width: 150px; overflow: hidden">
                                                        <button style="cursor: zoom-in" type="button" class="btn"
                                                            data-toggle="modal" data-target="#showImage{{ $admin->id }}">
                                                            <img class="img-fluid img-table"
                                                                style="width: 50px;height:50px;overflow: hidden;border-radius:6px"
                                                                title="اضغط على الصورة لاظهارها بشكل كبير"
                                                                src="{{($admin->image) ? asset('images/admins/' .$admin->image) :asset('images/no-image.png')}}">
                                                        </button>
                                                    </div>
                                                </li>
                                            </ul>
                                        <td>{{ $admin->created_at->format('Y-d-m') }}</td>
                                        <td class="">
                                            <div class="btn-group btn-group-sm">
                                                <a href="{{ route('admin.show', $admin->id) }}" class="btn btn-info"><i
                                                        class="fas fa-eye"></i></a>
                                                <a href="{{ route('admin.edit', $admin->id) }}" class="btn btn-primary"><i
                                                        class="fas fa-edit"></i></a>
                                                <form class="btn-group btn-group-sm"
                                                    action="{{ route('admin.delete', $admin->id) }}" method="POST">
                                                    @csrf
                                                    <button class="btn btn-danger"><i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    <div class="modal fade" id="showImage{{ $admin->id }}">
                                        <div class="modal-dialog modal-dialog-centered modal-md">
                                            <div class="modal-content" style="position: relative">
                                                <button style="position: absolute;right: 10px;top: 7px;z-index: 999"
                                                    type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>

                                                <div class="modal-body p-0">

                                                    <img class="img-fluid img-modle">
                                                </div>
                                            </div>
                                            <!-- /.modal-content -->
                                        </div>
                                        <!-- /.modal-dialog -->
                                    </div>
                                    <!-- /.modal -->
                                @endforeach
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
