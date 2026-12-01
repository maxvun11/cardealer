@extends('layouts.app')

@section('title', 'Home Page')

@section('content')
    @php
        $slides = [
            ['Japanese DM MOTORS', 'Vintage Japanese Cars', 'jdm.png'],
            ['CONTINENTAL CARS', 'European Old Money', 'conti.png'],
            ['USA MUSCLE MOTORS', 'Pride Of America', 'muscle.png'],
        ];

        $perks = [
            ['Best Quality', 'thr.png', 'All models are checked and in best quality, guarantee to be safe.'],
            ['After Sales', 'thr1.png', 'Free first 3 routine maintenance for buyers, ensuring performance.'],
            ['24-Hour Hotline', 'thr2.png', 'We are family. Call us anytime anywhere anyhow when you face issue.'],
        ];

        $testimonials = [
            ['Prof Ewe', 'UTAR President', 'I bought my ferrari here, crazy good not gonna lie, one step to the pedal and it reach 200km/h in 5 second. My life have never been quicker ever since i got a Ferrari, thank you Pythogorax!'],
            ['Osamu Moroe', 'UTAR Choir President', 'So happy to see JDM Motor culture being spread throughout the world, I used to have a mx-5 and now I wanted to get a Supra MK4, Pythogorax was able to plug me one and now i have stopped aging!'],
            ['Zeb Vun', 'UTAR Student', 'They gave me a GT86 for free because I have no transport to school, damn i feel so honoured to accept this gift, I love you Pythogorax'],
            ['Oscar Seah', 'Pytho Club President', 'Got my F40 for half of market price, I wonder how they even get it, even the maintenance and services are well executed, the parts are all ready stock'],
            ['Eivonne Goh', 'Software Engineer', "Wanted a Myvi, gave me a Mini Cooper, I'll take it I guess"],
            ['Xuan You', 'China Chansellor', "Like what the Chinese say, a cat that catches mouses is a good cat, no matter its color. I don't care where they get the car from but it's good"],
        ];
    @endphp

    <section class="banner_main">
        <div id="banner1" class="carousel slide" data-ride="carousel">
            <div class="carousel-inner">
                @foreach ($slides as [$title, $subtitle, $image])
                    <div @class(['carousel-item', 'active' => $loop->first])>
                        <div class="container-fluid">
                            <div class="carousel-caption">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="text-bg">
                                            <h1>{{ $title }}</h1>
                                            <span>{{ $subtitle }}</span><br>
                                            <a href="{{ route('viewCar') }}">View Models</a>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="text_img">
                                            <figure><img src="{{ asset("images/$image") }}" alt=""></figure>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <a class="carousel-control-prev" href="#banner1" role="button" data-slide="prev" aria-label="Previous slide">
                <i class="fa fa-chevron-left" aria-hidden="true"></i>
            </a>
            <a class="carousel-control-next" href="#banner1" role="button" data-slide="next" aria-label="Next slide">
                <i class="fa fa-chevron-right" aria-hidden="true"></i>
            </a>
        </div>
    </section>

    <div class="three_box">
        <div class="container">
            <div class="row">
                @foreach ($perks as [$title, $icon, $text])
                    <div class="col-md-4">
                        <div class="box_text">
                            <h3>{{ $title }}</h3>
                            <i><img src="{{ asset("images/$icon") }}" alt=""></i>
                            <p>{{ $text }}</p><br>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    @if ($featured->isNotEmpty())
        <div class="wedo">
            <div class="container">
                <div class="titlepage">
                    <h2>Featured Models</h2>
                    <p>Car models imported seasonally, so model availability might vary</p>
                </div>
                <div class="row">
                    <div class="col-md-10 offset-md-1">
                        <div class="row">
                            @foreach ($featured as $brand)
                                @include('partials.carCard', ['category' => $brand->categories->first()])
                            @endforeach
                        </div>
                        <a class="read_more" href="{{ route('viewCar') }}">See More</a>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="about">
        <div class="container">
            <div class="titlepage">
                <h2>About Us</h2>
            </div>
            <div class="row">
                <div class="col-md-10 offset-md-1">
                    <div class="about_img">
                        <div class="about_box">
                            <h3>We are UTAR smugglers</h3>
                            <a href="{{ route('aboutUs') }}" class="read_more">Read More</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="testimonial">
        <div class="container">
            <div class="titlepage">
                <h2>Testimonial</h2>
                <p>Some love from our previous client</p>
            </div>
            <div id="myCarousel" class="carousel slide testimonial_Carousel" data-ride="carousel">
                <ol class="carousel-indicators">
                    @foreach (array_chunk($testimonials, 2) as $pair)
                        <li data-target="#myCarousel" data-slide-to="{{ $loop->index }}" @class(['active' => $loop->first])></li>
                    @endforeach
                </ol>
                <div class="carousel-inner">
                    @foreach (array_chunk($testimonials, 2) as $pair)
                        <div @class(['carousel-item', 'active' => $loop->first])>
                            <div class="container">
                                <div class="carousel-caption">
                                    <div class="row">
                                        @foreach ($pair as [$name, $role, $quote])
                                            <div class="col-md-6 margin_boot">
                                                <div class="test_box">
                                                    <i><img src="{{ asset($loop->first ? 'images/tes.jpg' : 'images/tes1.jpg') }}" alt=""></i>
                                                    <h4>{{ $name }}</h4>
                                                    <span>({{ $role }})</span>
                                                    <p>{{ $quote }}</p>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection
