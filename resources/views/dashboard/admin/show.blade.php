@extends('dashboard.parent')
<style>
    .row-sh [class*='col-'] [class*='card'] {
        min-height: 450px;
        height: auto;
        margin-bottom: 15px;
    }
</style>
@section('content')
    <!-- Content Wrapper. Contains page content -->
    <div class="container-fluid">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Profile</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item active">User Profile</li>
                        </ol>
                    </div>
                </div>
            </div><!-- /.container-fluid -->
        </section>

        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">
                <div class="row row-sh">
                    <div class="col-md-3">

                        <!-- Profile Image -->
                        <div class="card card-primary card-outline ">
                            <div class="card-body box-profile">
                                <div class="d-flex flex-column justify-content-center align-items-center"
                                    style="height: 400px">
                                    <div class="text-center">
                                        <img class="profile-user-img img-fluid rounded-circle"
                                            src="{{($admin->image) ? asset('images/admins/' .$admin->image) :asset('images/no-image.png')}}" alt="User profile picture">
                                    </div>

                                    <h3 class="profile-username text-center">{{ $admin->name }}</h3>

                                    <p class="text-muted text-center">{{ $admin->email }}</p>
                                </div>
                            </div>
                            <!-- /.card-body -->
                        </div>
                        <!-- /.card -->
                    </div>
                    <!-- /.col -->
                    <div class="col-md-9">
                        <div class="card">
                            <div class="card-body"><br><br><br><br>
                                <form class="form-horizontal">
                                    <div class="form-group row">
                                        <label for="inputName" class="col-sm-2 col-form-label">Name</label>
                                        <div class="col-sm-10">
                                            <input type="email" class="form-control" id="inputName" disabled
                                                placeholder="Name" value="{{$admin->name}}">
                                        </div>
                                    </div><br>
                                    <div class="form-group row">
                                        <label for="inputEmail" class="col-sm-2 col-form-label">Email</label>
                                        <div class="col-sm-10">
                                            <input type="email" class="form-control" id="inputEmail" disabled
                                                placeholder="Email" value="{{$admin->email}}" >
                                        </div>
                                    </div><br>
                                    <div class="form-group row">
                                        <label for="inputName2" class="col-sm-2 col-form-label">password</label>
                                        <div class="col-sm-10">
                                            <input type="password" class="form-control" id="inputName2" disabled
                                                placeholder="password" value="{{$admin->password}}">
                                        </div>
                                    </div>
                                </form>
                            </div><!-- /.card-body -->
                        </div>
                        <!-- /.card -->
                    </div>
                    <!-- /.col -->
                </div>
                <!-- /.row -->
            </div><!-- /.container-fluid -->
        </section>
        <!-- /.content -->
    </div>
    <!-- /.content-wrapper -->
@endsection
