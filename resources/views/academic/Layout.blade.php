<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Etrain</title>
    <link rel="icon" href="{{ asset('academic/img/favicon.png') }}">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ asset('academic/css/bootstrap.min.css') }}">
    <!-- animate CSS -->
    <link rel="stylesheet" href="{{ asset('academic/css/animate.css') }}">
    <!-- owl carousel CSS -->
    <link rel="stylesheet" href="{{ asset('academic/css/owl.carousel.min.css') }}">
    <!-- themify CSS -->
    <link rel="stylesheet" href="{{ asset('academic/css/themify-icons.css') }}">
    <!-- flaticon CSS -->
    <link rel="stylesheet" href="{{ asset('academic/css/flaticon.css') }}">
    <!-- font awesome CSS -->
    <link rel="stylesheet" href="{{ asset('academic/css/magnific-popup.css') }}">
    <!-- swiper CSS -->
    <link rel="stylesheet" href="{{ asset('academic/css/slick.css') }}">
    <!-- style CSS -->
    <link rel="stylesheet" href="{{ asset('academic/css/style.css') }}">

    <style>
        .profile .nav-link::after {
            display: none;

        }

        .profile .img-profile {
            position: relative;
            border-radius: 50%;

            display: block;
        }

        .profile .nav-link img {
            position: absolute;
            top: -17px;
            left: 0;
            height: 40px;
            width: 40px;
            object-fit: cover;
        }
    </style>
</head>


<body>

    <!--::header part start::-->
    <header class="main_menu home_menu">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-12">
                    <nav class="navbar navbar-expand-lg navbar-light">
                        <a class="navbar-brand" href="{{ url('/') }}"> <img style="width: 165px" src="{{asset('academic/img/logo-01.svg')}}"
                                alt="logo"> </a>
                        <button class="navbar-toggler" type="button" data-toggle="collapse"
                            data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                            aria-expanded="false" aria-label="Toggle navigation">
                            <span class="navbar-toggler-icon"></span>
                        </button>

                        <div class="collapse navbar-collapse main-menu-item justify-content-end"
                            id="navbarSupportedContent">
                            <ul class="navbar-nav align-items-center">
                                <li class="nav-item active">
                                    <a class="nav-link" href="{{ url('/') }}">Home</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('academic.about') }}">About</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('allcourses') }}">Courses</a>
                                </li>
                                {{-- <li class="nav-item">
                                    <a class="nav-link" href="{{ route('academic.blog') }}">Blog</a>
                                </li> --}}
                                {{-- <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle" href="blog.html" id="navbarDropdown"
                                        role="button" data-toggle="dropdown" aria-haspopup="true"
                                        aria-expanded="false">
                                        Pages
                                    </a>
                                    <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                                        <a class="dropdown-item" href="single-blog.html">Single blog</a>
                                        <a class="dropdown-item" href="elements.html">Elements</a>
                                    </div>
                                </li> --}}
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('academic.contact') }}">Contact</a>
                                </li>
                                @if (Auth::check())
                                    <li class="nav-item dropdown profile">
                                        <a class="nav-link dropdown-toggle" href="blog.html" id="navbarDropdown"
                                            role="button" data-toggle="dropdown" aria-haspopup="true"
                                            aria-expanded="false">
                                            <div class="img-profile" style="width:40px">
                                                  <img class="img-fluid rounded-circle"

                                                src="{{ asset('images/no-image.png') }}">
                                                {{-- src="{{ asset('images/no-imade.png' . Auth::user()->image) }}"> --}}
                                                {{-- src="{{($user->image) ? asset('images/users/' .$user->image) :asset('images/no-image.png')}}" > --}}

                                            </div>

                                        </a>
                                        <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                                            <a class="dropdown-item"
                                                href="{{ route('user.edit', Auth::user()->id) }}">Profile</a>
                                            <form method="post" action="{{ route('logout') }}">
                                                @csrf
                                                <a class="dropdown-item" href="#"
                                                    onclick="event.preventDefault();this.closest('form').submit();"><i
                                                        class="bx bx-log-out"></i> logout</a>
                                            </form>
                                            </a>
                                        </div>
                                    </li>
                                @else
                                    <li class="d-none d-lg-block">
                                        <a class="btn_1" href="{{ route('login') }}">Login</a>
                                    </li>
                                @endif

                            </ul>
                        </div>
                    </nav>
                </div>
            </div>
        </div>
    </header>
    <!-- Header part end-->

    @yield('content')

    <!-- footer part start-->
    <footer class="footer-area">
        <div class="container">
            <div class="row justify-content-between">
                <div class="col-sm-6 col-md-4 col-xl-3">
                    <div class="single-footer-widget footer_1">
                        <a href="index.html"> <img src="{{asset('academic/img/logo.png')}}"> </a>
                        <p>But when shot real her. Chamber her one visite removal six
                            sending himself boys scot exquisite existend an </p>
                        <p>But when shot real her hamber her </p>
                    </div>
                </div>
                <div class="col-sm-6 col-md-4 col-xl-4">
                    <div class="single-footer-widget footer_2">
                        <h4>Newsletter</h4>
                        <p>Stay updated with our latest trends Seed heaven so said place winged over given forth fruit.
                        </p>
                        <form action="#">
                            <div class="form-group">
                                <div class="input-group mb-3">
                                    <input type="text" class="form-control" placeholder='Enter email address'
                                        onfocus="this.placeholder = ''"
                                        onblur="this.placeholder = 'Enter email address'">
                                    <div class="input-group-append">
                                        <button class="btn btn_1" type="button"><i
                                                class="ti-angle-right"></i></button>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <div class="social_icon">
                            <a href="#"> <i class="ti-facebook"></i> </a>
                            <a href="#"> <i class="ti-twitter-alt"></i> </a>
                            <a href="#"> <i class="ti-instagram"></i> </a>
                            <a href="#"> <i class="ti-skype"></i> </a>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-sm-6 col-md-4">
                    <div class="single-footer-widget footer_2">
                        <h4>Contact us</h4>
                        <div class="contact_info">
                            <p><span> Address :</span> Hath of it fly signs bear be one blessed after </p>
                            <p><span> Phone :</span> +2 36 265 (8060)</p>
                            <p><span> Email : </span>info@colorlib.com </p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12">
                    <div class="copyright_part_text text-center">
                        <div class="row">
                            <div class="col-lg-12">
                                <p class="footer-text m-0">
                                    <!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
                                    Copyright &copy;
                                    <script>
                                        document.write(new Date().getFullYear());
                                    </script> All rights reserved | This template is made with <i
                                        class="ti-heart" aria-hidden="true"></i> by <a href="https://colorlib.com"
                                        target="_blank">Colorlib</a>
                                    <!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <!-- footer part end-->

    <!-- jquery plugins here-->
    <!-- jquery -->
    <script src="{{ asset('academic/js/jquery-1.12.1.min.js') }}"></script>
    <!-- popper js -->
    <script src="{{ asset('academic/js/popper.min.js') }}"></script>
    <!-- bootstrap js -->
    <script src="{{ asset('academic/js/bootstrap.min.js') }}"></script>
    <!-- easing js -->
    <script src="{{ asset('academic/js/jquery.magnific-popup.js') }}"></script>
    <!-- swiper js -->
    <script src="{{ asset('academic/js/swiper.min.js') }}"></script>
    <!-- swiper js -->
    <script src="{{ asset('academic/js/masonry.pkgd.js') }}"></script>
    <!-- particles js -->
    <script src="{{ asset('academic/js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('academic/js/jquery.nice-select.min.js') }}"></script>
    <!-- swiper js -->
    <script src="{{ asset('academic/js/slick.min.js') }}"></script>
    <script src="{{ asset('academic/js/jquery.counterup.min.js') }}"></script>
    <script src="{{ asset('academic/js/waypoints.min.js') }}"></script>
    <!-- custom js -->
    <script src="{{ asset('academic/js/custom.js') }}"></script>
    <!-- contact js -->
    <script src="{{ asset('academic/js/jquery.ajaxchimp.min.js') }}"></script>
    <script src="{{ asset('academic/js/jquery.form.js') }}"></script>
    <script src="{{ asset('academic/js/jquery.validate.min.js') }}"></script>
    <script src="{{ asset('academic/js/mail-script.js') }}"></script>
    <script src="{{ asset('academic/js/contact.js') }}"></script>
    <script src="{{ asset('video_playlist/js/script.js') }}"></script>
</body>

</html>
