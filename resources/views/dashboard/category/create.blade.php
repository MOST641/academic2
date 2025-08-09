@extends('dashboard.parent')
@section('content')
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-primary">
                        <div class="card-header">
                            <h3 class="card-title"> Create Category </h3>
                        </div>
                        <form id="quickForm" action="{{ route('category.store') }}" method="POST">
                            @csrf
                            <div class="card-body">
                                {{-- <div class="form-group">
                                    <label for="category_id">Category Id</label>
                                    <input type="text" class="form-control" id="category_id" name="category_id"
                                        placeholder="Enter trainer">
                                </div> --}}
                                <div class="form-group">
                                    <label for="name">Category Name</label>
                                    <input type="text" class="form-control" id="category_name" name="name"
                                        placeholder="Enter Category">
                                </div>
                            </div>
                            <!-- /.card-body -->
                            <div class="card-footer">
                                <button type="submit" class="btn btn-primary">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="col-md-6">
                </div>
            </div>
        </div>
    </section>
@endsection
