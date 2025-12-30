@extends('layouts.front.app')

@section('title') | FAQs @endsection

@section('content')

   <!-- SUB-BANNER SECTION -->
    <section class="banner-section position-relative">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                    <div class="banner-section-content">
                        <h1 class="text-white" data-aos="fade-up">{{$cms->faq_heading}}</h1>
                        <p class="text-white" data-aos="fade-right">{!!$cms->faq_description!!}</p>
                        <div class="btn_wrapper" data-aos="fade-up">
                            <span> Home </span><i class="fa-solid fa-angles-right" aria-hidden="true"></i><span class="sub_span">Faq’s</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                    <div class="banner_image position-relative">
                        <figure class="banner_main_image mb-0 left_right_shape">
                            <img src="{{asset('public/uploads/banner/'.$cms->faq_banner)}}" alt="">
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
<!-- COMBO SECTION -->


<!-- FAQs SECTION -->


<!-- FAQs SECTION -->
@endsection