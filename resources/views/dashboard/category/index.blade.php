@extends('dashboard.parent')
@section('content')
    <!-- /.content-wrapper -->
    <section class="content">
        <div class="row">
            <div class="col-md-12">

                <!-- /.card -->
                <div class="card card-warning">
                    <div class="card-header">
                        <h3 class="card-title">Categores</h3>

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
                                    <th>Name</th>
                                    <th>Created_At</th>
                                    <th>Actions</th>

                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($cats as $cat)
                                    <tr>
                                        <td>{{ $loop->index + 1 }}</td>
                                        <td> {{ $cat->name }}</td>
                                        <td>{{ $cat->created_at }}</td>
                                        <td class="text-center py-0 align-middle">
                                            <div class="btn-group btn-group-sm">
                                                {{-- <a href="{{ route('category.edit', $cat->id) }}" class="btn btn-primary"><i
                                                        class="fas fa-edit"></i></a> --}}
                                                <form class="btn-group btn-group-sm"
                                                    action="{{ route('category.delete', $cat->id) }}" method="POST">
                                                    @csrf
                                                    <button class="btn btn-danger"><i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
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
