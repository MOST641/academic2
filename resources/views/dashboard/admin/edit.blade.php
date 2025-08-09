@extends('dashboard.parent')

@section('content')
    <!-- Main content -->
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
                            <h3 class="card-title"> Edit Admins | {{ $admin->name}}</h3>
                        </div>
                        <!-- /.card-header -->
                        <!-- form start -->
                        <form action="{{ route('admin.update') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="card-body">
                                <input type="hidden" name="id" value="{{ $admin->id }}">
                                <div class="form-group">
                                    <label for="name">Admin Name</label>
                                    <input type="text" class="form-control" id="name" name="name"
                                        value="{{ $admin->name }}">
                                </div>
                                <div class="form-group">
                                    <label for="email">Email address</label>
                                    <input type="email" class="form-control" id="email" name="email"
                                        value="{{$admin->email }}">
                                </div>
                                <div class="row">
                                     <div class="col">
                                         <div class="form-group">
                                             <label for="password"> Old Password</label>
                                             <input type="text" name="old_password" autocomplete="off"
                                                 class="form-control pass" id="old_password" onkeypress="changeType(event)">
                                         </div>
                                     </div>
                                     <div class="col">
                                         <div class="form-group">
                                             <label for="password"> new Password</label>
                                             <input type="text" name="new_password" autocomplete="off"
                                                 class="form-control pass" id="new_password" onkeypress="changeType(event)">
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
                                         <div class="col-2 p-0" style="max-height: 180px;max-width:180px;overflow: hidden;">
                                             <button style="cursor: zoom-in;max-height: 180px;max-width: 180px;" type="button" class="btn btn-block p-0"
                                                 data-toggle="modal" data-target="#modal-default">
                                                 <img class="img-fluid img-table" title="اضغط على الصورة لاظهارها بشكل كبير"
                                                     src="{{($admin->image) ? asset('images/admins/' .$admin->image) :asset('images/no-image.png')}}">
                                             </button>

                                         </div>

                                         <div class="input-group col-10">

                                             <div class="custom-file">

                                                 <input type="file" class="custom-file-input" id="image"
                                                     name="image">

                                                 <label class="custom-file-label" for="image">Choose file</label>
                                             </div>
                                             <div class="input-group-append">
                                                 <span class="input-group-text">Upload</span>
                                             </div>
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
            </div>
            <!-- /.row -->
               <div class="modal fade" id="modal-default">
                         <div class="modal-dialog modal-dialog-centered modal-md">
                             <div class="modal-content" style="position: relative">


                                 <button style="position: absolute;right: 10px;top: 7px;z-index: 999" type="button"
                                     class="close" data-dismiss="modal" aria-label="Close">
                                     <span aria-hidden="true">&times;</span>
                                 </button>

                                 <div class="modal-body p-0">
                                     <img class="img-fluid img-modle" src="{{ $admin->image }}">
                                 </div>
                             </div>
                             <!-- /.modal-content -->
                         </div>
                         <!-- /.modal-dialog -->
                     </div>
        </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->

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
@endsection
