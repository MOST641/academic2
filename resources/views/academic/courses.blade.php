@extends('academic.Layout')
@section('content')
    <section class="special_cource padding_top">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-5">
                    <div class="section_tittle text-center">
                        <p>popular courses</p>
                        <h2>Special Courses</h2>
                    </div>
                </div>
            </div>

            <div class="row">
                @foreach ($courses as $courses)
                    <div class="col-sm-6 col-lg-4">
                        <div class="single_special_cource">
                            <img src="{{ asset('images/courses/' . $courses->course_image) }}">
                            <div class="special_cource_text">
                                <a href="#"
                                    class="btn_4">{{ $courses->cat->name }}</a>
                                <h4>{{ $courses->course_price }}</h4><a href="{{ route('course.showcourse',$courses->id) }}">
                                    <h3>{{ $courses->course_name }}</h3>
                                </a>
                                <div class="author_info">
                                    <div class="author_img">
                                        <img src="academic/img/author/author_1.png" alt="">
                                        <div class="author_info_text">
                                            <p>Conduct by:</p>
                                            <h5><a href="#">{{ $courses->trainer->name }}</a></h5>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
                
            </div>
        </div>
    </section>
@endsection
