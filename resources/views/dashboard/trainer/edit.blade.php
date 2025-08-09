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
                     <!-- jquery validation -->
                     <div class="card card-primary">
                         <div class="card-header">
                             <h3 class="card-title">Edit Trainers</h3>
                         </div>
                         <!-- /.card-header -->
                         <!-- form start -->
                         <form id="quickForm" action="{{ route('trainer.update') }}" method="post"
                             enctype="multipart/form-data">
                             @csrf

                             <input type="hidden" name="id" value="{{ $tranier->id }}">

                             <div class="card-body">
                                 <div class="form-group">
                                     <label for="name">Trainer Name </label>
                                     <input type="text" name="name" class="form-control" id="name"
                                         value="{{ $tranier->name }}" placeholder="Enter name">
                                 </div>
                                 <div class="form-group">
                                     <label for="email">Trainer Email</label>
                                     <input type="text" name="email" class="form-control" id="email"
                                         value="{{ $tranier->email }}" placeholder="Enter email">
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
                                         <div class="col-2" style="max-height: 180px;max-width:180px;overflow: hidden;">
                                             <button style="cursor: zoom-in" type="button" class="btn"
                                                 data-toggle="modal" data-target="#modal-default">
                                                 <img class="img-fluid img-table " title="اضغط على الصورة لاظهارها بشكل كبير"
                                                     src="{{ ($tranier->image) ? asset('images/trainers/' .$tranier->image) : asset('images/no-image.png')}}">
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
                                     <img class="img-fluid img-modle">
                                 </div>
                             </div>
                             <!-- /.modal-content -->
                         </div>
                         <!-- /.modal-dialog -->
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
