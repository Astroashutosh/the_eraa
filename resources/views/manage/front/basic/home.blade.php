@extends($activeTemplate.'layouts.master')
@section('content')


    <style>
        .textdecolor
        {
            color: #ff8f01!important;
        }
    </style>
     <div class="all-sections">
            <div class="banner-section oh mb-30 row">
                <div class="banner-slider owl-theme owl-carousel">
                    @if(!empty($slide) && count($slide)>0)
                     @foreach ($slide as $sliders)
                    <a href="#" class="d-block">
                        <div class="slide-item">
                            <img src="{{asset('public/uploads/testi/'.$sliders->image)}}" alt="slider" style="height:500px; width:100%;">
                        </div>
                    </a>
                    @endforeach
                    @endif
                </div>
                <div class="slide-progress"></div>
            </div>
            <div class="oh">
                <div class="product-wrapper">
                    <div class="row">
                        <div class="col-sm-2"></div>
                        <div class="col-sm-8" style="height: 300px">
                            <img src="{{url('public/front_design/assets/images/frontend/banners_top/3ba1dc106472483.5fc7c6a883ef7.jpg')}}"
                                class="w-100" alt="products">
                        </div>
                        <div class="col-sm-2"></div>
                    </div>


                </div>
            </div>
        </div>
        <style type="text/css">
        .designproduct {
            background: white;
            border-radius: 10px !important;
        }

        .product-item-2 {
            margin: 8px;
        }

        .price {
            color: black;
        }

        .product-before-content:hover {
            background: none;
        }
    </style>
      <div class="featured-section padding-bottom-half padding-top-half oh" style="background: #f6f0e2;margin-top: 20px;">
        <div class="container">
            <!-- <div class="section-header-2">
                <h3 class="title">Our Featured Products</h3>
                <a href="products.html" class="custom-button theme btn-sm">View All Products</a>
            </div> -->
            <div class="m--15">
                <div class="product-slider-2 owl-carousel owl-theme">
                    @if(!empty($packages)>0)
                    @foreach($packages as $package)
                    <div class="product-item-2">
                        <div class="product-item-2-inner wish-buttons-in designproduct">
                            <div class="product-thumb">
                                <a href="#">
                                    <img src="{{asset('public/uploads/package/'.$package->image)}}" alt="flash" style="height:200px;width:300px;">
                                </a>
                            </div>
                            <div class="product-content">
                                <div class="product-content" style="padding-top: 15px;">
                                    <h6 class="title">
                                        <a href="product/detail/30/abc.html">{{$package->title}}</a>
                                    </h6>
                                    <div class="ratings-area justify-content-between" style="padding-top: 15px;">
                                        <!-- <span class="ml-2 mr-auto">(1)</span> -->
                                        <div class="price">
                                        ₹ {{$package->price}}
                                        </div>
                                        <div class="price">
                                            <span>Profit :</span>₹ {{$package->sharing_profit}}
                                        </div>

                                    </div>
                                    
                                </div>
                                @if(Auth::check())
                              
                                      <a href="{{url('pack/'.encrypt($package->id))}}" class="cmn-btn btn-sm text-center col-sm-12" style="margin-top: 15px;">View</a>  
                                @else 
                                    <a href="{{url('/login')}}" data-product="30" class="cmn-btn btn-sm text-center col-sm-12"
                                    style="margin-top: 15px;">
                                    View </a>

                                @endif    
                            </div>
                        </div>
                    </div>
                    @endforeach
                    @endif
                </div>
            </div>
        </div>
    </div>
          
      <div class="featured-section padding-bottom-half padding-top-half oh" style="background: #f4f2f0;">

        <div class="container">
            <!-- <div class="section-header-2">
                <h3 class="title">Limited Offers</h3>
                <a href="products.html" class="custom-button theme btn-sm">View All Products</a>
            </div> -->
            <div class="m--15">
                <div class="product-slider-2 owl-carousel owl-theme">
                @if(!empty($pack)>0)
                    @foreach($pack as $package)
                    <div class="product-item-2">
                        <div class="product-item-2-inner wish-buttons-in designproduct">

                            <div class="product-thumb">
                                <a href="#">
                                    <img src="{{asset('public/uploads/package/'.$package->image)}}" alt="flash" style="height:200px;width:300px;">
                                </a>
                            </div>
                            <div class="product-content">
                                <div class="product-content" style="padding-top: 15px;">
                                    <h6 class="title">
                                        <a href="product/detail/30/abc.html">{{$package->title}}</a>
                                    </h6>
                                    <div class="ratings-area justify-content-between" style="padding-top: 15px;">
                                        <div class="price">
                                        ₹ {{$package->price}}
                                        </div>
                                         <div class="price">
                                            <span>You Save :</span> ₹ {{$package->profit}}
                                        </div>
                                    </div>
                                </div>
                              
                                   @if(Auth::check())
                              
                                      <a href="{{url('pack/'.encrypt($package->id))}}" class="cmn-btn btn-sm text-center col-sm-12" style="margin-top: 15px;">View</a>  
                                @else 
                                    <a href="{{url('/login')}}" data-product="30" class="cmn-btn btn-sm text-center col-sm-12"
                                    style="margin-top: 15px;">
                                    View </a>

                                @endif      
                            </div>
                        </div>
                    </div>
                    @endforeach
                    @endif
                </div>
            </div>
        </div>
    </div>

    <style type="text/css">
        .dummy {
            height: 100px;
        }

        .title {
            margin-left: 100px;
        }
    </style>

<div class="category-section padding-bottom-half" style="margin-top: 20px;">
        <div class="container">
            <div class="row justify-content-between">
                <div class="col-sm-5" style="height:400px;padding:0px ;">
                    <img src="{{url('public/front_design/assets/images/frontend/contact_page/dataimg.jpg')}}" alt="slider"
                        style="height: 100%;width: 100%;">
                </div>
                <div class="col-sm-7" style="background: #fef4d7;height:400px;border-radius:0 20px 20px 0 ;">
                    <div class="dummy"></div>
                    <h5 class="title" style="color: #ff8f01!important">About Us</h5><br>
                    <p class="title">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nullam laoreet mollis finibus. Curabitur lectus dui, ullamcorper sit amet tortor nec, consequat cursus velit.  vel feugiat turpis tincidunt..</p><br>
                    <p class="title">
                        <a href="#" class="btn-link" style="color: #555555;">
                            Our Legacy
                        </a>
                        <svg class="arrow-circle" width="16" height="17" viewBox="0 0 16 17" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <circle cx="8" cy="8.21875" r="7.66667" stroke="black" stroke-width="0.666667"></circle>
                            <path
                                d="M3.33301 8.21875H11.9997M11.9997 8.21875L8.33301 4.71875M11.9997 8.21875L8.33301 11.7188"
                                stroke="black" stroke-width="0.666667" stroke-linecap="round"></path>
                        </svg>
                    </p>

                    <p class="title">
                        <a href="#" class="btn-link" style="color: #555555;">
                            Our Ingredients
                        </a>
                        <svg class="arrow-circle" width="16" height="17" viewBox="0 0 16 17" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <circle cx="8" cy="8.21875" r="7.66667" stroke="black" stroke-width="0.666667"></circle>
                            <path
                                d="M3.33301 8.21875H11.9997M11.9997 8.21875L8.33301 4.71875M11.9997 8.21875L8.33301 11.7188"
                                stroke="black" stroke-width="0.666667" stroke-linecap="round"></path>
                        </svg>
                    </p>
                </div>
            </div>
        </div>
    </div>
    <style type="text/css">
        .designproduct {
            background: white;
            border-radius: 10px !important;
        }

        .product-item-2 {
            margin: 8px;
        }

        .price {
            color: black;
        }

        .product-before-content:hover {
            background: none;
        }

        .changes {
            font-size: 15px;
        }
    </style>
    <div class="featured-section padding-bottom-half padding-top-half oh" style="background: #f6f0e2;height: 170px;">
        <div class="container ">
            <div class="row">
                <div class="col-sm-5">
                    <h4 class="textdecolor">Supplements that</h4>
                    <h3 class="textdecolor">makes sense for you</h3>
                </div>
                <div class="col-sm-2">
                    <img src="{{url('public/front_design/assets/images/frontend/contact_page/high-quality-ingredients.svg')}}" alt="slider"
                        style="height: 70px;width: 70px;">
                    <h6 class="changes">High-Quality <span>Ingredients</span></h6>
                </div>
                <div class="col-sm-3">
                    <img src="{{url('public/front_design/assets/images/frontend/contact_page/goal-oriented.svg')}}" alt="slider"
                        style="height: 40%;width: 70%;">
                    <h6 class="changes">Goal <span>Oriented Solutions</span></h6>
                </div>
                <div class="col-sm-2">
                    <img src="{{url('public/front_design/assets/images/frontend/contact_page/effective-format.svg')}}" alt="slider"
                        style="height: 40%;width: 70%;">
                    <h6 class="changes">Effective <span>Formats</span></h6>
                </div>
            </div>
        </div>
    </div>

    <!-- Featured Section Starts Here -->
    <style type="text/css">
        .designproduct {
            background: white;
            border-radius: 10px !important;
        }

        .product-item-2 {
            margin: 8px;
        }

        .price {
            color: black;
        }

        .product-before-content:hover {
            background: none;
        }
    </style>
    
     

@push('meta-tags')
    @include('partials.seo')
@endpush
