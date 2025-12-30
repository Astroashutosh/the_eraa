<section class="testimonials_section">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="testimonials_content">
                    <h6>Testimonials</h6>
                    <h2>Hear it From Our Clients</h2>
                </div>
            </div>
        </div>
        <div class="row" data-aos="fade-up">
            <div class="owl-carousel owl-theme">

         @if($testimonials->count() > 0) 
             @foreach($testimonials as $test)
                <div class="item">
                    <div class="testimonials_box">
                        <div class="testimonials_image">
                            <figure class="mb-0"><img src="{{asset('public/uploads/testi/'.$test->image)}}" alt="" class="img-fluid hover-effect"></figure>
                            <div class="testimonials_image_content_wrappper">
                                <p class="person_name">{{$test->name}}</p>
                                <p class="testimonials_text text-size-16 mb-0">{{$test->address}}</p>
                            </div>
                        </div>
                        <p class="testimonials_paragraph mb-0"><span>“</span>{{$test->message}}<span>”</span></p>
                        <figure class="testimonial_apostrophy_shape position-absolute mb-0"><img src="{{asset('public/front/assets/images/testimonial_apostrophy_shape.png')}}" alt="" class="img-fluid hover-effect"></figure>
                    </div>
                </div>

             @endforeach
         @endif  
                
               
            </div>
        </div>
        <figure class="testimonials_background_shape mb-0 position-absolute left_right_shape">
            <img src="{{asset('public/front/assets/images/testimonial_background_shape.jpg')}}" alt="">
        </figure>
        <figure class="testimonials_top_shape mb-0 position-absolute top_bottom_shape">
            <img src="{{asset('public/front/assets/images/testimonial_top_shape.png')}}" alt="" class="img-fluid">
        </figure>
    </div>
</section>