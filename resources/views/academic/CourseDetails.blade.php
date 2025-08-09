@extends('academic.Layout')
<link rel="stylesheet" href="{{ asset('video_playlist/css/style.css') }}">
@section('content')

    <body>
        <!-- breadcrumb start-->
        <section class="breadcrumb breadcrumb_bg">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="breadcrumb_iner text-center">
                            <div class="breadcrumb_iner_item">
                                <h2>course Details</h2>
                                <p>Home<span>/</span>course Details</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- breadcrumb start-->

        <!--================ Start course Details Area =================-->
        <section class="course_details_area section_padding">
            <div class="container">
                <div class="row">

                    <div class="col-lg-8 course_details_left">
                        <div class="main_image">
                            <img class="img-fluid" style="width: 100%;height:400px;object-fit:cover"
                                src="{{ !empty($course->course_image) ? asset('images/courses/' . $course->course_image) : asset('images/no-image.png') }}"
                                alt="">
                        </div>
                        <div class="content_wrapper">
                            <h4 class="title_top">Description</h4>
                            <div class="content">
                                {{ $course->course_description }}
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 right-contents">
                        <div class="sidebar_top"
                            style="height: 400px;display: flex;flex-direction: column;justify-content: space-between;">
                            <ul>
                                <li>
                                    <a class="justify-content-between d-flex" href="#">
                                        <p>Trainer’s Name</p>
                                        {{-- <span class="color">{{ $course->trainer->name }}</span> --}}
                                    </a>
                                </li>
                                <li>
                                    <a class="justify-content-between d-flex" href="#">
                                        <p>course Fee </p>
                                        <span>{{ $course->course_price }} $</span>
                                    </a>
                                </li>
                                <li>
                                    <a class="justify-content-between d-flex" href="#">
                                        <p>Created at </p>
                                        <span>{{ $course->created_at->format('Y-m-d') }}</span>
                                    </a>
                                </li>

                            </ul>
                            <a href="#" class="btn_1 d-block">Enroll The course</a>
                        </div>
                    </div>
                </div>
            </div>
            
            <div style="text-align: center"><h2>courses Video</h2></div>
            @php
                $cc = \App\Models\courseVideo::where('course_id', $course->id)->first();
            @endphp
            @if ($cc != null)
                <div class="container-v">
                    <div class="main-video-container">


                        <video src="{{ asset('images/courses-video/' . $cc->path) }}" loop controls
                            class="main-video"></video>
                        <h3 class="main-vid-title">{{ $cc->name }}</h3>
                        <div class="icon">
                            <a class="aicon" href="#"><i class="fa-solid fa-thumbs-up"></i>
                            </a>
                            <a class="aicon" href="#"><i class="fa-solid fa-share-from-square"></i>
                            </a>
                            <a class="aicon" href="#"><i class="fa-solid fa-download"></i>
                            </a>
                        </div>


                    </div>

                    <div class="video-list-container">
                        @foreach ($course->courseVideo as $v)
                            <div class="list ">
                                <video src="{{ asset('images/courses-video/' . $v->path) }}" class="list-video"></video>
                                <h3 class="list-title">{{ $v->name }}</h3>
                            </div>
                        @endforeach
                    </div>
            @endif
            </div>
        </section>
        <!--================ End course Details Area =================-->

    </body>

    </html>
@endsection
