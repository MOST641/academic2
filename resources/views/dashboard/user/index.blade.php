@extends('dashboard.parent')
@section('content')
    <div class="card card-info">
        <div class="card-header">
            <h3 class="card-title">Files</h3>

            <div class="card-tools">
                <button type="button" class="btn btn-tool" data-card-widget="collapse" title="Collapse">
                    <i class="fas fa-minus"></i>
                </button>
            </div>
        </div>
        <div class="card-body p-0 text-capitalize ">
            <table class="table">
                <thead>

                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Type</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($ollUser as $user)
                        <tr>
                            <td>{{ $loop->index + 1 }}</td>
                            <td>{{ $user->name }}</td>
                            <td class="text-lowercase">{{ $user->email }}</td>
                            <td>
                                <form action="{{ route('updateUserType') }}" method="post">
                                    @csrf
                                    <input type="hidden" name="id" value="{{ $user->id }}">
                                <div class="form-group mb-0">
                                    {{-- <label for="user_type">Status</label> --}}
                                    <select id="user_type" name="user_type" class="form-control ">
                                        <option value="0"
                                            {{ ($user->type === 'user') ? 'selected' : ''  }}>User
                                        </option>
                                        <option value="1"
                                           {{ ($user->type === 'admin') ? 'selected' : '' }}>Admin
                                        </option>
                                        <option value="2"
                                            {{ ($user->type === 'trainer') ? 'selected' : ''  }}>Trainer
                                        </option>
                                    </select>
                                </div>
                            </form>
                            </td>
                            <td class="py-0 align-middle">
                                <div class="btn-group btn-group-sm">
                                    <a href="#" class="btn btn-info"><i class="fas fa-eye"></i></a>
                                    <a href="#" class="btn btn-danger"><i class="fas fa-trash"></i></a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>

            </table>

        </div>

        <!-- /.card-body -->
    </div>
    {{-- <div class="row">
                <div class="col-12">
                    <a href="#" class="btn btn-secondary">Cancel</a>
                    <input type="submit" value="Save Changes" class="btn btn-success float-left">
                </div>
            </div> --}}
@endsection
