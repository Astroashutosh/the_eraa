@extends('layouts.front.app')

@section('title')

    | Services

@endsection

@section('content')


 <!-- SUB-BANNER SECTION -->
    <section class="banner-section position-relative">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                    <div class="banner-section-content">
                        <h1 class="text-white" data-aos="fade-up">{{$cms->service_heading}}</h1>
                        <p class="text-white" data-aos="fade-right">{!!$cms->service_description!!}</p>
                        <div class="btn_wrapper" data-aos="fade-up">
                            <span> Home </span><i class="fa-solid fa-angles-right" aria-hidden="true"></i><span class="sub_span">Services</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                    <div class="banner_image position-relative">
                        <figure class="banner_main_image mb-0 left_right_shape">
                            <img src="{{asset('public/uploads/banner/'.$cms->service_banner)}}" alt="">
                        </figure>
                        <figure class="banner_image_bottom_shape mb-0 position-absolute top_bottom_shape">
                            <img src="{{asset('public/front/assets/images/sub_banner_image_bottom_shape.png')}}" alt="" class="img-fluid">
                        </figure>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <figure class="banner_top_shape mb-0 position-absolute top_bottom_shape">
        <img src="{{asset('public/front/assets/images/sub_banner_top_shape.png')}}" alt="" class="img-fluid">
    </figure>
    <figure class="banner_background_shape mb-0 position-absolute left_right_shape">
        <img src="{{asset('public/front/assets/images/sub_banner_background_shape.png')}}" alt="">
    </figure>
</div>
<!-- SERVICES SECTION -->
<section class="services_section services_service_section position-relative">
    <div class="container">
        <div class="row">
            <div class="col-lg-5 col-md-5 col-sm-12 col-12">
                <div class="services_content">
                    <h6>What We Can Do</h6>
                    <h2>Services We Can Help You With</h2>
                </div>
            </div>
            <div class="col-lg-7 col-md-7 col-sm-12 col-12 d-md-block d-none"></div>
        </div>
        <div class="row position-relative">
            @if($services->count()>0)

            @foreach($services as $key=>$serv)
            <div class="col-lg-4 col-md-4 col-sm-6 col-12">
                <div class="services_box boxe{{$key+1}} hover-effect">
                    <figure>
                        <img src="{{asset('public/uploads/service/'.$serv->image)}}" alt="" class="img-fluid hover-effect">
                    </figure>
                    <h5>{{$serv->heading}}</h5>
                    <p>{{$serv->description}}...</p>
                    <div class="btn_wrapper">
                        <a href="{{url('services')}}" class="text-decoration-none">Read More<i class="fa-solid fa-angle-right"></i></a>
                    </div>
                </div>
            </div>
            @endforeach
            @endif
        </div>
        {{--
        <div class="row position-relative" data-aos="fade-up">
            <div class="col-lg-4 col-md-4 col-sm-6 col-12">
                <div class="services_box hover-effect">
                    <figure>
                        <img src="{{asset('public/front/assets/images/services_box_image4.png')}}" alt="" class="img-fluid hover-effect">
                    </figure>
                    <h5>Metal & Mechanicing</h5>
                    <p>Quam nihil molestiae conseua illum rui dolorem eum fugiat auo volutas nulla pariatur...</p>
                    <div class="btn_wrapper">
                        <a href="./services.html" class="text-decoration-none">Read More<i class="fa-solid fa-angle-right"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-4 col-sm-6 col-12">
                <div class="services_box box2 hover-effect">
                    <figure>
                        <img src="{{asset('public/front/assets/images/services_box_image5.png')}}" alt="" class="img-fluid hover-effect">
                    </figure>
                    <h5>Electronics & Technology</h5>
                    <p>Ruam nihil molestiae conseua illum rui dolorem eum fugiat auo volutas nulla pariatur...</p>
                    <div class="btn_wrapper">
                        <a href="./services.html" class="text-decoration-none">Read More<i class="fa-solid fa-angle-right"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-4 col-sm-6 col-12">
                <div class="services_box box3 hover-effect">
                    <figure>
                        <img src="{{asset('public/front/assets/images/services_box_image6.png')}}" alt="" class="img-fluid hover-effect">
                    </figure>
                    <h5>Science & Education</h5>
                    <p>Suam nihil molestiae conseua illum rui dolorem eum fugiat auo volutas nulla pariatur...</p>
                    <div class="btn_wrapper">
                        <a href="./services.html" class="text-decoration-none">Read More<i class="fa-solid fa-angle-right"></i></a>
                    </div>
                </div>
            </div>
            <figure class="services_background_shape mb-0 position-absolute left_right_shape">
                <img src="{{asset('public/front/assets/images/services_background_shape.png')}}" alt="" class="img-fluid">
            </figure>
        </div>
        --}}
        <figure class="services_right_shape mb-0 position-absolute top_bottom_shape">
            <img src="{{asset('public/front/assets/images/services_right_shape.png')}}" alt="" class="img-fluid">
        </figure>
    </div>
</section>
<!-- WHO WE ARE SECTION -->
<section class="who_we_are_section position-relative" >
    <div class="container-fluid">
        <div class="row">
            <div class="col-xl-4 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="who_we_are_left_content" data-aos="fade-up">
                    <h6 class="text-white">Who We ARe</h6>
                    <h2 class="text-white">{{$cms->abt_wheading}}</h2>
                    <p>{!!$cms->abt_wdescription!!}</p>
                    <div class="btn_wrapper"> 
                        <a class="text-decoration-none default-btn-two btn-size-18 hover-effect" href="{{url('about')}}">Get Started<i class="fa-solid fa-angle-right"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-xl-5 col-lg-12 col-md-12 col-sm-12 col-12"></div>
            <div class="col-xl-3 col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="who_we_are_right_content_wrapper">
                    <div class="video_wrapper position-absolute">
                        <div class="video_icon position-relative">
                            <a class="popup-vimeo" href="{{$cms->abt_vdo_link}}">
                                <figure class="mb-0">
                                    <img class="img-fluid thumb" style="cursor: pointer" src="{{asset('public/front/assets/images/who_we_are_video_icon.png')}}" alt="">
                                </figure>
                            </a>
                        </div>
                        <div class="content">
                            <h5 class="mb-0 text-white">Watch Video</h5>
                        </div>
                    </div>
                    <div class="who_we_are_right_content">
                        <div class="who_we_are_rightside">
                            <span>4.6</span>
                            <ul class="list-unstyled">
                                <li><i class="fa-solid fa-star"></i></li>
                                <li><i class="fa-solid fa-star"></i></li>
                                <li><i class="fa-solid fa-star"></i></li>
                                <li><i class="fa-solid fa-star"></i></li>
                                <li><i class="fa-solid fa-star"></i></li>
                            </ul>
                            <h6>Google Reviews</h6>
                            <p class="text-size-16 mb-0">{{$cms->abt_greview}}</p>
                        </div>
                        <div class="who_we_are_rightside second_column">
                            <span>4.9</span>
                            <ul class="list-unstyled">
                                <li><i class="fa-solid fa-star"></i></li>
                                <li><i class="fa-solid fa-star"></i></li>
                                <li><i class="fa-solid fa-star"></i></li>
                                <li><i class="fa-solid fa-star"></i></li>
                                <li><i class="fa-solid fa-star"></i></li>
                            </ul>
                            <h6>Clutch Reviews</h6>
                            <p class="text-size-16 mb-0">{{$cms->abt_ctreview}}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <figure class="who_we_are_image position-absolute mb-0">
            <img src="{{asset('public/uploads/banner/'.$cms->who_image)}}" alt="" class="img-fluid">
        </figure>
        <figure class="who_we_are_left_shape mb-0 position-absolute top_bottom_shape">
            <img src="{{asset('public/front/assets/images/who_we_are_left_shape.png')}}" alt="" class="img-fluid">
        </figure>
        <figure class="who_we_are_right_shape mb-0 position-absolute top_bottom_shape">
            <img src="{{asset('public/front/assets/images/who_we_are_right_shape.png')}}" alt="" class="img-fluid">
        </figure>
    </div>
</section>
<!-- TESTIMONIALS SECTION -->

<!-- FAQs SECTION -->

@include('manage.front.testimonial_section')

<!-- FAQs SECTION -->


<!-- FAQs SECTION -->

@include('manage.front.faqs_section')

<!-- FAQs SECTION -->

@endsection
 
