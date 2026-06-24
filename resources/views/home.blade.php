@extends('userLayout')
@section('content')

    <!-- ***** Main Banner ***** -->
    <div id="top">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-4">
                    <div class="left-content">
                        <div class="inner-content">
                            <h4>KlassyCafe</h4>
                            <h6>THE BEST EXPERIENCE</h6>
                            <div class="main-white-button scroll-to-section">
                                <a href="#reservation">Make A Reservation</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="main-banner header-text">
                        <div class="Modern-Slider">
                            <!-- Item -->
                            <div class="item">
                                <div class="img-fill">
                                    <img src="assets/images/slide-01.jpg" alt="">
                                </div>
                            </div>
                            <!-- // Item -->
                            <!-- Item -->
                            <div class="item">
                                <div class="img-fill">
                                    <img src="assets/images/slide-02.jpg" alt="">
                                </div>
                            </div>
                            <!-- // Item -->
                            <!-- Item -->
                            <div class="item">
                                <div class="img-fill">
                                    <img src="assets/images/slide-03.jpg" alt="">
                                </div>
                            </div>
                            <!-- // Item -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ***** About ***** -->
    <section class="section mx-5" id="about">
        <div class="container">
            <div class="row mx-5">
                <div class="col-lg-6 col-md-6 col-xs-12">
                    <div class="left-text-content">
                        <div class="section-heading">
                            <h6>About Us</h6>
                            <h2>We Leave A Delicious Memory For You</h2>
                        </div>
                        <p>Klassy Cafe is one of the best <a href="https://templatemo.com/tag/restaurant" target="_blank"
                                rel="sponsored">restaurant HTML templates</a> with Bootstrap v4.5.2 CSS
                            framework. You can download and feel free to use this website template layout for your
                            restaurant business. You are allowed to use this template for commercial purposes.
                            <br><br>You are NOT allowed to redistribute the template ZIP file on any template donwnload
                            website. Please contact us for more information.
                        </p>
                        <div class="row">
                            <div class="col-4">
                                <img src="assets/images/about-thumb-01.jpg" alt="">
                            </div>
                            <div class="col-4">
                                <img src="assets/images/about-thumb-02.jpg" alt="">
                            </div>
                            <div class="col-4">
                                <img src="assets/images/about-thumb-03.jpg" alt="">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 col-xs-12">
                    <div class="right-content">
                        <div class="thumb">
                            <a rel="nofollow" href="http://youtube.com"><i class="fa fa-play"></i></a>
                            <img src="assets/images/about-video-bg.jpg" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ***** Menu ***** -->
    <section class="section" id="menu">
        <div class="container">
            <div class="row mx-5">
                <div class="col-lg-4">
                    <div class="section-heading">
                        <h6>Our Menu</h6>
                        <h2>Our selection of cakes with quality taste</h2>
                    </div>
                </div>
            </div>
        </div>
        <div class="menu-item-carousel">
            <div class="col-lg-12">
                <div class="owl-menu-item owl-carousel">
                    @foreach ($foods as $food)
                        <div class="item">
                            <div class='card card1' style="background-image: url('foodimage/{{$food->image}}')">
                                <div class="price">
                                    <h6>{{$food->price}} $</h6>
                                </div>
                                <div class='info'>
                                    <h1 class='title'>{{$food->title}}</h1>
                                    <p class='description'>{{$food->description}}</p>
                                    <div class="main-text-button">
                                        <div class="scroll-to-section"><a href="#reservation">Make Reservation <i
                                                    class="fa fa-angle-down"></i></a></div>
                                    </div>
                                </div>

                            </div>


                        </div>

                    @endforeach
                </div>
            </div>
        </div>
    </section>

    @include('foodchef')

    @include('reservation')

    <!-- ***** Menu ***** -->
    {{-- <section class="section" id="offers">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 offset-lg-3 text-center">
                    <div class="section-heading">
                        <h6>Our Menu</h6>
                        <h2>This Week’s Special Meal Offers</h2>
                    </div>
                </div>
            </div>

            <ul class="nav nav-tabs justify-content-center" id="menuTabs" role="tablist">
                @foreach($categories as $index => $category)
                <li class="nav-item" role="presentation">
                    <button class="nav-link @if($index === 0) active @endif" id="tab-{{ $category->id }}-tab"
                        data-bs-toggle="tab" data-bs-target="#tab-{{ $category->id }}" type="button" role="tab">
                        {{ $category->name }}
                    </button>
                </li>
                @endforeach
            </ul>

            <div class="tab-content mt-4" id="menuTabsContent">
                @foreach($categories as $index => $category)
                <div class="tab-pane fade @if($index === 0) show active @endif" id="tab-{{ $category->id }}"
                    role="tabpanel">
                    <div class="row">
                        @foreach($category->foods as $food)
                        <div class="col-lg-6 mb-4">
                            <div class="tab-item d-flex">
                                <img src="{{ asset('foodimage/' . $food->image) }}" alt="{{ $food->name }}" class="me-3"
                                    style="width: 120px; height: 100px; object-fit: cover;">
                                <div>
                                    <h4>{{ $food->name }}</h4>
                                    <p>{{ $food->description }}</p>
                                    <div class="price">
                                        <h6>${{ number_format($food->price, 2) }}</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section> --}}


@endsection


@push('styles')
    <style>
        .nav-tabs .nav-link {
            color: #fb5849;
        }

        /* .nav-tabs .nav-link.active {
            background-color: #fb5849 !important;
            color: #fff !important;
            border-color: #fb5849 #fff !important;
        }

        .nav-tabs .nav-link {
            color: #fb5849;
            border: 1px solid #fb5849;
            margin: 0 5px;
        }

        .nav-tabs .nav-link:hover {
            background-color: #fb5849;
            color: #fff;
        } */
    </style>
@endpush