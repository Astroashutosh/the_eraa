@extends('layouts.front.app')

@section('title')

    | Team

@endsection

@section('content')


   <!-- SUB-BANNER SECTION -->
    <section class="banner-section position-relative">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                    <div class="banner-section-content">
                        <h1 class="text-white" data-aos="fade-up">{{$cms->team_heading}}</h1>
                        <p class="text-white" data-aos="fade-right">{{$cms->team_description}}</p>
                        <div class="btn_wrapper" data-aos="fade-up">
                            <span> Home </span><i class="fa-solid fa-angles-right" aria-hidden="true"></i><span class="sub_span">Team</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                    <div class="banner_image position-relative">
                        <figure class="banner_main_image mb-0 left_right_shape">
                            <img src="{{asset('public/uploads/team/'.$cms->team_banner)}}" alt="">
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
<!-- OUR STAFF SECTION -->
<section class="team_section">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="team_content">
                    <h6>Our Staff</h6>
                    <h2>Our Team Members</h2>
                </div>
            </div>
        </div>
        <div class="row" data-aos="fade-up">


                @foreach($teams as $pack)
            <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                <div class="team_box hover-effect">
                    <figure><img src="{{asset('public/uploads/team/'.$pack->image)}}" alt="" class="img-fluid"></figure>
                    <h5>{{$pack->name}}</h5>
                    <p class="text-size-16">{{$pack->designation}}</p>
                    <div class="team_social_icons">
                        <a href="#" class="text-decoration-none">
                            <i class="fa-brands fa-facebook-f hover-effect" aria-hidden="true"></i>
                        </a>
                        <a href="#" class="text-decoration-none">
                            <i class="fa-brands fa-twitter hover-effect" aria-hidden="true"></i>
                        </a>
                        <a href="#" class="text-decoration-none">
                            <i class="fa-brands fa-linkedin-in  hover-effect mr-0" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>
            </div>
             @endforeach
           
           
        </div>
        <figure class="team_left_shape mb-0 position-absolute top_bottom_shape">
            <img src="{{asset('public/front/assets/images/team_left_shape.png')}}" alt="" class="img-fluid">
        </figure>
    </div>
</section>
<!-- STATISTICS SECTION -->
<section class="statistics_section position-relative">
    <div class="container">
        <div class="row" data-aos="fade-up">
            <div class="col-lg-3 col-md-12 col-sm-12 col-12">
                <div class="statistics_content">
                    <h3 class="mb-0">{{$cms->emp_heading}}</h3>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6 col-12">
                <div class="statistics_box hover-effect">
                    <div class="span_wrapper">
                        <span class="number counter">{{$cms->box1_heading}}</span>
                        <span class="plus">K+</span>
                    </div>
                    <p class="text-size-16 text-white pp">{{$cms->box1_sub_heading}}</p>
                    <p class="text-size-16 mb-0 text">{{$cms->box1_sdesc}}</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6 col-12">
                <div class="statistics_box hover-effect">
                    <div class="span_wrapper">
                        <span class="number counter">{{$cms->box2_heading}}</span>
                        <span class="plus">K+</span>
                    </div>
                    <p class="text-size-16 text-white pp">{{$cms->box2_sub_heading}}</p>
                    <p class="text-size-16 mb-0 text">{{$cms->box2_sdesc}}</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6 col-12">
                <div class="statistics_box hover-effect">
                    <div class="span_wrapper">
                        <span class="number counter">{{$cms->box3_heading}}</span>
                        <span class="plus">+</span>
                    </div>
                    <p class="text-size-16 text-white pp">{{$cms->box3_sub_heading}}</p>
                    <p class="text-size-16 mb-0 text">{{$cms->box3_sdesc}}</p>
                </div>
            </div>
        </div>
        <figure class="statistics_left_shape mb-0 position-absolute top_bottom_shape">
            <img src="{{asset('public/front/assets/images/statistics_left_shape.png')}}" alt="" class="img-fluid">
        </figure>
        <figure class="statistics_right_shape mb-0 position-absolute top_bottom_shape">
            <img src="{{asset('public/front/assets/images/statistics_right_shape.png')}}" alt="" class="img-fluid">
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
 












