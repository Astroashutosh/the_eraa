
<section class="combo_section" id="#faqs">
    <!-- FAQ'S SECTION -->
    <div class="accordian-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                    <div class="heading position-relative text-center">
                        <h6>FAQ’s</h6>
                        <h2>Frequently Asked Questions</h2>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-6 col-md-6 col-sm-12" data-aos="fade-up">
                    <div class="about-service-section-text accordian-section-inner-text position-relative">
                        <div class="accordian-inner">
                            <div id="accordion1">

                              @foreach($faqL as $f)  
                                <div class="accordion-card">
                                    <div class="card-header" id="heading-{{$f->id}}">
                                        <button class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapse{{$f->id}}" aria-expanded="false" aria-controls="collapseFour">
                                         {{$f->question}}
                                        </button>
                                    </div>
                                    <div id="collapse{{$f->id}}" class="collapse" aria-labelledby="heading-{{$f->id}}">
                                    <div class="card-body">
                                        <p class="text-size-16 text-left mb-0 p-0">{{$f->answare}}</p>
                                    </div>
                                    </div>
                                </div>
                            @endforeach
                               
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-12" data-aos="fade-right">
                    <div class="about-service-section-text position-relative">
                        <div class="accordian-inner">
                            <div id="accordion2">

                                 @foreach($faqR as $f)  
                                <div class="accordion-card">
                                    <div class="card-header" id="heading-{{$f->id}}">
                                        <button class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapse{{$f->id}}" aria-expanded="false" aria-controls="collapseFour">
                                         {{$f->question}}
                                        </button>
                                    </div>
                                    <div id="collapse{{$f->id}}" class="collapse" aria-labelledby="heading-{{$f->id}}">
                                    <div class="card-body">
                                        <p class="text-size-16 text-left mb-0 p-0">{{$f->answare}}</p>
                                    </div>
                                    </div>
                                </div>
                            @endforeach
                                
                                
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <figure class="mb-0 faq_right_shape position-absolute top_bottom_shape">
            <img src="{{asset('public/front/assets/images/faq_right_shape.png')}}" alt="" class="img-fluid">
        </figure>
    </div>
   
</section>