@extends('academic.Layout')
@section('content')

    <body>
        <!-- feature_part start-->
        <section class="feature_part single_feature_padding">
            <div class="container">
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
                        <!-- jquery validation -->
                        <div class="card card-primary">
                            <div class="card-header">
                                <h3 class="card-title">Edit users</h3>
                            </div>
                            <!-- /.card-header -->
                            <!-- form start -->
                            <form id="quickForm" action="{{ route('user.update') }}" method="post"
                                enctype="multipart/form-data">
                                @csrf

                                <input type="hidden" name="id" value="{{ $user->id }}">

                                <div class="card-body">
                                    <div class="form-group">
                                        <label for="name">User Name </label>
                                        <input type="text" name="name" class="form-control" id="name"
                                            value="{{ $user->name }}" placeholder="Enter name">
                                    </div>
                                    <div class="form-group">
                                        <label for="email">User Email</label>
                                        <input type="text" name="email" class="form-control" id="email"
                                            value="{{ $user->email }}" placeholder="Enter email">
                                    </div>
                                    <div class="row">
                                        <div class="col">
                                            <div class="form-group">
                                                <label for="password"> Old Password</label>
                                                <input type="text" name="old_password" autocomplete="off"
                                                    class="form-control pass" id="old_password"
                                                    onkeypress="changeType(event)">
                                            </div>
                                        </div>
                                        <div class="col">
                                            <div class="form-group">
                                                <label for="password"> new Password</label>
                                                <input type="text" name="new_password" autocomplete="off"
                                                    class="form-control pass" id="new_password"
                                                    onkeypress="changeType(event)">
                                            </div>
                                        </div>
                                        <div class="col">
                                            <div class="form-group">
                                                <label for="password"> Confirm Password</label>
                                                <input type="text" name="new_password" autocomplete="off"
                                                    class="form-control pass" id="confirm_password"
                                                    onkeypress="changeType(event)">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <div class="row d-flex align-items-center">
                                            <div class="col-2" style="max-height: 180px;max-width:180px;overflow: hidden;">
                                                <button style="cursor: zoom-in" type="button" class="btn"
                                                    data-toggle="modal" data-target="#modal-default">
                                                    <img class="img-fluid" title="اضغط على الصورة لاظهارها بشكل كبير"
                                                        src="{{ asset('images/users/' . $user->image) }}">
                                                </button>

                                            </div>

                                            <div class="input-group col-10">

                                                <div class="custom-file">

                                                    <input type="file" accept="video/mp4,video/x-m4v,video/*"  class="custom-file-input" id="image"
                                                        name="image">

                                                    <label class="custom-file-label" for="image">Choose file</label>
                                                </div>
                                                <div class="input-group-append">
                                                    <span class="input-group-text">Upload</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- /.card-body -->
                                    <div>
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
                                        <img class="img-fluid" src="{{ asset('images/users/' . $user->image) }}">
                                    </div>
                                </div>
                                <!-- /.modal-content -->
                            </div>
                            <!-- /.modal-dialog -->
                        </div>
                        <!-- /.card -->
                    </div>
                    <!--/.col (left) -->


                </div>
            </div>
            </div>
        </section>
        <!-- upcoming_event part start-->
        <script>
            function changeType(event) {
                let password = document.getElementById('old_password');
                let new_password = document.getElementById('new_password');
                let confirm_password = document.getElementById('confirm_password');
                if (password.type === "text") {
                    password.type = "password";
                }
                if (new_password.type === "text") {
                    new_password.type = "password";
                }
                if (confirm_password.type === "text") {
                    confirm_password.type = "password";
                }
            }
        </script>
    </body>

    </html>
@endsection
