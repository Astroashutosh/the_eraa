@extends('layouts.front.app')

@section('title')

    | Projects

@endsection

@section('content')

 <!-- SUB-BANNER SECTION -->
    <section class="banner-section position-relative">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                    <div class="banner-section-content">
                        <h1 class="text-white" data-aos="fade-up">Projects</h1>
                        <p class="text-white" data-aos="fade-right">Buis autem vel eum iure reprehender esse ruam nihil molestiae.</p>
                        <div class="btn_wrapper" data-aos="fade-up">
                            <span> Home </span><i class="fa-solid fa-angles-right" aria-hidden="true"></i><span class="sub_span">Projects</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                    <div class="banner_image position-relative">
                        <figure class="banner_main_image mb-0 left_right_shape">
                            <img src="{{asset('public/front/assets/images/projects_banner_image.jpg')}}" alt="">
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
<!-- PORTFOLIO SECTION -->
<section class="portfolio_section projects_portfolio_section">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="portfolio_content">
                    <h6>Portfolio</h6>
                    <h2>Our Latest Projects Showcase</h2>
                </div>
            </div>
        </div>
        <div class="row" data-aos="fade-up">
            <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                <div class="portfolio_image">
                    <figure class="mb-0"><img src="{{asset('public/front/assets/images/portfolio_image1.jpg')}}" alt="" class="img-fluid"></figure>
                    <div class="portfolio_box">
                        <p>Officia deserunt mollitia animi nobis</p>
                        <div class="btn_wrapper">
                            <a href="./projects.html" class="text-decoration-none">Read More<i class="fa-solid fa-angle-right"></i></a>
                        </div>
                    </div>
                    <div class="portfolio_image_box">
                        <span>BI execution</span>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                <div class="portfolio_image">
                    <figure class="mb-0"><img src="{{asset('public/front/assets/images/portfolio_image2.jpg')}}" alt="" class="img-fluid"></figure>
                    <div class="portfolio_box">
                        <p>Molestiae non recusana delectuse</p>
                        <div class="btn_wrapper">
                            <a href="./projects.html" class="text-decoration-none">Read More<i class="fa-solid fa-angle-right"></i></a>
                        </div>
                    </div>
                    <div class="portfolio_image_box">
                        <span>Robot Technology</span>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                <div class="portfolio_image">
                    <figure class="mb-0"><img src="{{asset('public/front/assets/images/portfolio_image3.jpg')}}" alt="" class="img-fluid"></figure>
                    <div class="portfolio_box">
                        <p>Exercitation ullamco laboris nisa</p>
                        <div class="btn_wrapper">
                            <a href="./projects.html" class="text-decoration-none">Read More<i class="fa-solid fa-angle-right"></i></a>
                        </div>
                    </div>
                    <div class="portfolio_image_box">
                        <span>Machine Learning</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="row" data-aos="fade-up">
            <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                <div class="portfolio_image">
                    <figure class="mb-0"><img src="{{asset('public/front/assets/images/portfolio_image4.jpg')}}" alt="" class="img-fluid"></figure>
                    <div class="portfolio_box">
                        <p>Officia deserunt mollitia animi nobis</p>
                        <div class="btn_wrapper">
                            <a href="./projects.html" class="text-decoration-none">Read More<i class="fa-solid fa-angle-right"></i></a>
                        </div>
                    </div>
                    <div class="portfolio_image_box">
                        <span>Business</span>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                <div class="portfolio_image">
                    <figure class="mb-0"><img src="{{asset('public/front/assets/images/portfolio_image5.jpg')}}" alt="" class="img-fluid"></figure>
                    <div class="portfolio_box">
                        <p>Molestiae non recusana delectuse</p>
                        <div class="btn_wrapper">
                            <a href="./projects.html" class="text-decoration-none">Read More<i class="fa-solid fa-angle-right"></i></a>
                        </div>
                    </div>
                    <div class="portfolio_image_box">
                        <span>Safe Security</span>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                <div class="portfolio_image">
                    <figure class="mb-0"><img src="{{asset('public/front/assets/images/portfolio_image6.jpg')}}" alt="" class="img-fluid"></figure>
                    <div class="portfolio_box">
                        <p>Exercitation ullamco laboris nisa</p>
                        <div class="btn_wrapper">
                            <a href="./projects.html" class="text-decoration-none">Read More<i class="fa-solid fa-angle-right"></i></a>
                        </div>
                    </div>
                    <div class="portfolio_image_box">
                        <span>Technical Support</span>
                    </div>
                </div>
            </div>
        </div>
        <figure class="portfolio_left_shape mb-0 position-absolute top_bottom_shape">
            <img src="{{asset('public/front/assets/images/portfolio_left_shape.png')}}" alt="" class="img-fluid">
        </figure>
    </div>
</section>
<!-- STATISTICS SECTION -->
<section class="statistics_section position-relative">
    <div class="container">
        <div class="row" data-aos="fade-up">
            <div class="col-lg-3 col-md-12 col-sm-12 col-12">
                <div class="statistics_content">
                    <h3 class="mb-0">Empowering The Future With AI.</h3>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6 col-12">
                <div class="statistics_box hover-effect">
                    <div class="span_wrapper">
                        <span class="number counter">39</span>
                        <span class="plus">K+</span>
                    </div>
                    <p class="text-size-16 text-white pp">Project Completed</p>
                    <p class="text-size-16 mb-0 text">Modi tempora inciun aut labore.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6 col-12">
                <div class="statistics_box hover-effect">
                    <div class="span_wrapper">
                        <span class="number counter">20</span>
                        <span class="plus">K+</span>
                    </div>
                    <p class="text-size-16 text-white pp">Happy Clients</p>
                    <p class="text-size-16 mb-0 text">Nore tempora inciun aut labore.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6 col-12">
                <div class="statistics_box hover-effect">
                    <div class="span_wrapper">
                        <span class="number counter">11</span>
                        <span class="plus">+</span>
                    </div>
                    <p class="text-size-16 text-white pp">Years of Experience</p>
                    <p class="text-size-16 mb-0 text">Qome tempora inciun aut labore.</p>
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
                <div class="item">
                    <div class="testimonials_box">
                        <div class="testimonials_image">
                            <figure class="mb-0"><img src="{{asset('public/front/assets/images/testimonial_image1.png')}}" alt="" class="img-fluid hover-effect"></figure>
                            <div class="testimonials_image_content_wrappper">
                                <p class="person_name">Kevin Andrew</p>
                                <p class="testimonials_text text-size-16 mb-0">Head of informatics at EBI</p>
                            </div>
                        </div>
                        <p class="testimonials_paragraph mb-0"><span>“</span>Quisquam est, qui dolorem ipsum quia dolor sit amet cone aetur, adipisci velit, sed quia non numquam eius modi temor incidunt ut labore et dolore magnam.<span>”</span></p>
                        <figure class="testimonial_apostrophy_shape position-absolute mb-0"><img src="{{asset('public/front/assets/images/testimonial_apostrophy_shape.png')}}" alt="" class="img-fluid hover-effect"></figure>
                    </div>
                </div>
                <div class="item">
                    <div class="testimonials_box">
                        <div class="testimonials_image">
                            <figure class="mb-0"><img src="{{asset('public/front/assets/images/testimonial_image2.png')}}" alt="" class="img-fluid hover-effect"></figure>
                            <div class="testimonials_image_content_wrappper">
                                <p class="person_name">Perin Rames</p>
                                <p class="testimonials_text text-size-16 mb-0">Head of Management at ZE</p>
                            </div>
                        </div>
                        <p class="testimonials_paragraph mb-0"><span>“</span>Quisquam est, qui dolorem ipsum quia dolor sit amet cone aetur, adipisci velit, sed quia non numquam eius modi temor incidunt ut labore et dolore magnam.<span>”</span></p>
                        <figure class="testimonial_apostrophy_shape position-absolute mb-0"><img src="{{asset('public/front/assets/images/testimonial_apostrophy_shape.png')}}" alt="" class="img-fluid hover-effect"></figure>
                    </div>
                </div>
                <div class="item">
                    <div class="testimonials_box">
                        <div class="testimonials_image">
                            <figure class="mb-0"><img src="{{asset('public/front/assets/images/testimonial_image1.png')}}" alt="" class="img-fluid hover-effect"></figure>
                            <div class="testimonials_image_content_wrappper">
                                <p class="person_name">Kevin Andrew</p>
                                <p class="testimonials_text text-size-16 mb-0">Head of informatics at EBI</p>
                            </div>
                        </div>
                        <p class="testimonials_paragraph mb-0"><span>“</span>Quisquam est, qui dolorem ipsum quia dolor sit amet cone aetur, adipisci velit, sed quia non numquam eius modi temor incidunt ut labore et dolore magnam.<span>”</span></p>
                        <figure class="testimonial_apostrophy_shape position-absolute mb-0"><img src="{{asset('public/front/assets/images/testimonial_apostrophy_shape.png')}}" alt="" class="img-fluid hover-effect"></figure>
                    </div>
                </div>
                <div class="item">
                    <div class="testimonials_box">
                        <div class="testimonials_image">
                            <figure class="mb-0"><img src="{{asset('public/front/assets/images/testimonial_image2.png')}}" alt="" class="img-fluid hover-effect"></figure>
                            <div class="testimonials_image_content_wrappper">
                                <p class="person_name">Perin Rames</p>
                                <p class="testimonials_text text-size-16 mb-0">Head of Management at ZE</p>
                            </div>
                        </div>
                        <p class="testimonials_paragraph mb-0"><span>“</span>Quisquam est, qui dolorem ipsum quia dolor sit amet cone aetur, adipisci velit, sed quia non numquam eius modi temor incidunt ut labore et dolore magnam.<span>”</span></p>
                        <figure class="testimonial_apostrophy_shape position-absolute mb-0"><img src="{{asset('public/front/assets/images/testimonial_apostrophy_shape.png')}}" alt="" class="img-fluid hover-effect"></figure>
                    </div>
                </div>
                <div class="item">
                    <div class="testimonials_box">
                        <div class="testimonials_image">
                            <figure class="mb-0"><img src="{{asset('public/front/assets/images/testimonial_image1.png')}}" alt="" class="img-fluid hover-effect"></figure>
                            <div class="testimonials_image_content_wrappper">
                                <p class="person_name">Kevin Andrew</p>
                                <p class="testimonials_text text-size-16 mb-0">Head of informatics at EBI</p>
                            </div>
                        </div>
                        <p class="testimonials_paragraph mb-0"><span>“</span>Quisquam est, qui dolorem ipsum quia dolor sit amet cone aetur, adipisci velit, sed quia non numquam eius modi temor incidunt ut labore et dolore magnam.<span>”</span></p>
                        <figure class="testimonial_apostrophy_shape position-absolute mb-0"><img src="{{asset('public/front/assets/images/testimonial_apostrophy_shape.png')}}" alt="" class="img-fluid hover-effect"></figure>
                    </div>
                </div>
                <div class="item">
                    <div class="testimonials_box">
                        <div class="testimonials_image">
                            <figure class="mb-0"><img src="{{asset('public/front/assets/images/testimonial_image2.png')}}" alt="" class="img-fluid hover-effect"></figure>
                            <div class="testimonials_image_content_wrappper">
                                <p class="person_name">Perin Rames</p>
                                <p class="testimonials_text text-size-16 mb-0">Head of Management at ZE</p>
                            </div>
                        </div>
                        <p class="testimonials_paragraph mb-0"><span>“</span>Quisquam est, qui dolorem ipsum quia dolor sit amet cone aetur, adipisci velit, sed quia non numquam eius modi temor incidunt ut labore et dolore magnam.<span>”</span></p>
                        <figure class="testimonial_apostrophy_shape position-absolute mb-0"><img src="{{asset('public/front/assets/images/testimonial_apostrophy_shape.png')}}" alt="" class="img-fluid hover-effect"></figure>
                    </div>
                </div>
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
<!-- COMBO SECTION -->
<section class="combo_section">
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
                                <div class="accordion-card">
                                    <div class="card-header" id="headingFour">
                                        <button class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                                            Antis unde omnis istye natus error?
                                        </button>
                                    </div>
                                    <div id="collapseFour" class="collapse" aria-labelledby="headingFour">
                                    <div class="card-body">
                                        <p class="text-size-16 text-left mb-0 p-0">Quisquam est, qui dolorem ipsum quia dolor sit amet cone aetur
                                            adipisci velit, sed quia non numquam eius modi temor incidunt aut labore et dolore magnam.</p>
                                    </div>
                                    </div>
                                </div>
                                <div class="accordion-card">
                                    <div class="card-header" id="headingFive">
                                        <button class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
                                            Totam rem aperiam, earue iesa uate?
                                        </button>
                                    </div>
                                    <div id="collapseFive" class="collapse" aria-labelledby="headingFive">
                                    <div class="card-body">
                                        <p class="text-size-16 text-left mb-0 p-0">Quisquam est, qui dolorem ipsum quia dolor sit amet cone aetur
                                            adipisci velit, sed quia non numquam eius modi temor incidunt aut labore et dolore magnam.</p>
                                    </div>
                                    </div>
                                </div>
                                <div class="accordion-card">
                                    <div class="card-header" id="headingSix">
                                        <button class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapseSix" aria-expanded="false" aria-controls="collapseSix">
                                            Integer lobortis sem conseruat seua?
                                        </button>
                                    </div>
                                    <div id="collapseSix" class="collapse" aria-labelledby="headingSix">
                                    <div class="card-body">
                                        <p class="text-size-16 text-left mb-0 p-0">Quisquam est, qui dolorem ipsum quia dolor sit amet cone aetur
                                            adipisci velit, sed quia non numquam eius modi temor incidunt aut labore et dolore magnam.</p>
                                    </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-12" data-aos="fade-right">
                    <div class="about-service-section-text position-relative">
                        <div class="accordian-inner">
                            <div id="accordion2">
                                <div class="accordion-card">
                                    <div class="card-header" id="headingSeven">
                                        <button class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapseSeven" aria-expanded="false" aria-controls="collapseSeven">
                                            Quasi sed architecto beatae vitae?
                                        </button>
                                    </div>
                                    <div id="collapseSeven" class="collapse" aria-labelledby="headingSeven">
                                    <div class="card-body">
                                        <p class="text-size-16 text-left mb-0 p-0">Quisquam est, qui dolorem ipsum quia dolor sit amet cone aetur
                                            adipisci velit, sed quia non numquam eius modi temor incidunt aut labore et dolore magnam.</p>
                                    </div>
                                    </div>
                                </div>
                                <div class="accordion-card">
                                    <div class="card-header" id="headingEight">
                                        <button class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapseEight" aria-expanded="false" aria-controls="collapseEight">
                                            Duis lacinia pulvinar turpis lacinia?
                                        </button>
                                    </div>
                                    <div id="collapseEight" class="collapse" aria-labelledby="headingEight">
                                    <div class="card-body">
                                        <p class="text-size-16 text-left mb-0 p-0">Quisquam est, qui dolorem ipsum quia dolor sit amet cone aetur
                                            adipisci velit, sed quia non numquam eius modi temor incidunt aut labore et dolore magnam.</p>
                                    </div>
                                    </div>
                                </div>
                                <div class="accordion-card">
                                    <div class="card-header" id="headingNine">
                                        <button class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapseNine" aria-expanded="false" aria-controls="collapseNine">
                                            Rutem auibusdam reu aut officiis?
                                        </button>
                                    </div>
                                    <div id="collapseNine" class="collapse" aria-labelledby="headingNine">
                                    <div class="card-body">
                                        <p class="text-size-16 text-left mb-0 p-0">Quisquam est, qui dolorem ipsum quia dolor sit amet cone aetur
                                            adipisci velit, sed quia non numquam eius modi temor incidunt aut labore et dolore magnam.</p>
                                    </div>
                                    </div>
                                </div>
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


@endsection
 












