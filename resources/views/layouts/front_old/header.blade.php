<!DOCTYPE html>
<html lang="en">
   <head> 
      <meta charset="utf-8" />
      <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
      <link rel="shortcut icon" type="image/x-icon" href="{{asset('public/front/assets/img/icon/favicon.png') }}">
      <title>{{-- {{$general->web_title}} |--}} @yield('title')</title> 
       <!-- front desing css  -->
       {{-- 
      <link rel="stylesheet" href="{{asset('public/front_design/assets/basic/css/bootstrap.min.css')}}">
   <link rel="stylesheet" href="{{asset('public/front_design/assets/basic/css/fontawesome.all.min.css')}}">
    <link rel="stylesheet" href="{{asset('public/front_design/assets/basic/css/line-awesome.min.css')}}">
    <link rel="stylesheet" href="{{asset('public/front_design/assets/basic/css/animate.css')}}">
    <link rel="stylesheet" href="{{asset('public/front_design/assets/basic/css/nice-select.css')}}">
    <link rel="stylesheet" href="{{asset('public/front_design/assets/basic/css/owl.min.css')}}">
    <link rel="stylesheet" href="{{asset('public/front_design/assets/basic/css/magnific-popup.css')}}">
    <link rel="stylesheet" href="{{asset('public/front_design/assets/basic/css/main.css')}}">
    <link rel="stylesheet" href="{{asset('public/front_design/assets/basic/css/custom.css')}}">
    <link rel="stylesheet" href="{{asset('public/front_design/assets/basic/css/color0327.css?color1=ff8f01&amp;color2=ff8f01')}}">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" />
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css" />
    <link rel="shortcut icon" href="{{url('public/front_design/assets/images/logoIcon/favicon.png')}}" type="image/x-icon"> 
    <!-- front design css end  -->
--}}
    <!-- eco park design css start here  -->
    <meta name="twitter:card" content="summary_large_image">
<link rel="apple-touch-icon" href="assets/images/logoIcon/logo.png">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="black">
<meta name="apple-mobile-web-app-title" content="- Home">
    <link rel="stylesheet" href="{{asset('public/assets/basic/css/bootstrap.min.css')}}">
    <link rel="stylesheet" href="{{asset('public/assets/basic/css/fontawesome.all.min.css')}}">
    <link rel="stylesheet" href="{{asset('public/assets/basic/css/line-awesome.min.css')}}">
    <link rel="stylesheet" href="{{asset('public/assets/basic/css/animate.css')}}">
    <link rel="stylesheet" href="{{asset('public/assets/basic/css/nice-select.css')}}">
    <link rel="stylesheet" href="{{asset('public/assets/basic/css/owl.min.css')}}">
    <link rel="stylesheet" href="{{asset('public/assets/basic/css/magnific-popup.css')}}">
    <link rel="stylesheet" href="{{asset('public/assets/basic/css/main.css')}}">
    <link rel="stylesheet" href="{{asset('public/assets/basic/css/custom.css')}}">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" >

    <link rel="stylesheet" href="{{asset('public/assets/basic/css/colorc3ea.css?color1=086e3a&amp;color2=106212')}}">
    <link rel="shortcut icon" href="{{asset('public/assets/images/logoIcon/favicon.png')}}" type="image/x-icon"> 
    <link href="{{ asset('public/web_assets/sweetalert2/sweetalert2.min.css') }}" rel="stylesheet" type="text/css" />
  <link href="{{ asset('public/web_assets/toastr/toastr.css') }}" rel="stylesheet" type="text/css" /> 
    <style>
        @media (min-width: 1200px) {
            .container800 {
                max-width: 970px;
            }
        }
        .bgColor {
            background-color: #534f4a;
        }
        .header-top-wrap .right-side ul li {
            background: #5f5a56;
            margin-left: 2px;
        }
        .header-top-wrap .left-side ul li {
            background: #5f5a56;
            margin-left: 1px;
        }
    </style>
    <!-- here end eco part design css  -->
      <!-- fornt style csss  -->
      <style>
        .userdefind-ml-auto {
    margin-left: auto!important;
    float: left;
    left: 200px;
    position: absolute;
}
.textdcolor
{
    color: #ff8f01 !important;
}
.container1
{
    margin-left: 20px !important;
    margin-right: 20px !important;
}
.btn--style1 {
    font-size: 1em;
    line-height: 1.25;
    font-weight: 500;
    text-transform: none;
    //padding: 0.625em 1.5625em;
    border: 1px solid #ff8f01;
    background: transparent;
    border-radius: 100px;
    letter-spacing: .02em;
    transition: all .3s ease-in;
    color: #ff8f01 !important;
}
.btn--style1:hover{
    color: #ffffff !important;
    background: none;
}
.data--style1 :hover {
    background: black;
    color: #ffffff;
    /*/border: 1px solid #ff8f01;*/
}
.site-header
{
    box-shadow: 0 2px 2px 0 rgb(0 0 0 / 14%), 0 3px 1px -2px rgb(0 0 0 / 12%), 0 1px 5px 0 rgb(0 0 0 / 20%);
}
@media  screen and (min-width: 480px) {
  .header-bottom {
    /* display:none;  */
  }
}

.error {
    color: red;
}
    </style>
      <!-- end front style css  -->
   </head>  
   <body>
   <header>
            <div class="header-top bgColor"> 
                <div class="container">
                    <div class="header-top-wrap d-flex flex-wrap justify-content-between align-items-center">
                        <div class="right-side">
                            <ul>
                              
                            
                              <li>
                        
                        <a href="javascript:void(0)"><i class="las la-map-marker"></i> {!!cms()->address!!}</a>
                    </li>
                             {{--   <li>
                                    <a href="Tel:+ {!!cms()->mobile_no!!}">
                                        <i class="las la-phone"></i>
                                        <span class="text-clor">{!!cms()->mobile_no!!}</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="mailto:{!!cms()->email!!}" >
                                        <i class="lar la-envelope"></i>
                                        <span class="text-clor">{!!cms()->email!!}</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="get/n.html">
                                        <i class="las la-sync-alt"></i>
                                        <span class="compare-count amount">0</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="javascript:void(0)" id="wish-button">
                                        <i class="lar la-heart"></i>
                                        <span class="wishlist-count amount">0</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="javascript:void(0)" id="cart-button">
                                        <i class="las la-shopping-bag"></i>
                                        <span class="cart-count amount">0</span>
                                    </a>
                                </li>--}}
                            </ul>
                        </div>
                        <div class="left-side">
                            <ul>
                              @guest
                                <li>
                                    <a href="{{route('login')}}" class="text-capitalize">
                                        <i class="las la-sign-in-alt"></i>
                                        Login
                                    </a>
                                </li>
                                <li>
                                    <a href="{{url('register')}}" class="text-capitalize">
                                        <i class="las la-user"></i>
                                        Sign Up
                                    </a>
                                </li>
                              @endguest
                              @auth
                                <li>

                                     @if(auth()->user()->type=='admin')                             
                                      <a href="{{url('admin/home')}}" class="text-capitalize">Dashboard</a>  
                                     @elseif(auth()->user()->type=='user')
                                       <a href="{{route('user.home')}}" class="text-capitalize">Dashboard </a>   
                                      @endif

                                    


                                </li>
                              @endauth
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="header-middle" style="background-color:#0a783f">
                <div class="container">
                    <div class="header-wrapper justify-content-between align-items-center">
                        <div class="logo">
                            <a href="{{url('/')}}">
                                <img src="{{asset('public/uploads/logo/'.$general->logo)}}" alt="logo" width="70px;" height="40px;">
                            </a>
                        </div>
                        <form action="{{route('product.search')}}" method="GET"
                            class="header-search-form border border-dark border-1 d-none d-lg-flex">
                            <div class="header-form-group">
                                <input type="text" name="search_key" id="search_key" value="" placeholder="Search...">
                                <button type="submit"><i class="las la-search"></i></button>
                            </div>
                            <div class="select-item">
                                <select class="select-bar" name="category_id" id="category_id">
                                    <option selected value="0">All Categories</option>
                                    @php
                                    $cagetories=\App\Models\Category::get();
                                    @endphp
                                    @foreach($categories as $ctg)
                                    <option value="{{$ctg->id}}">{{$ctg->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </form>

                        <ul class="shortcut-icons">
                        {{-- <li>
                            <a href="javascript:void(0)" class="dashboard-menu-bar">
                                <i class="las la-user"></i>
                            </a>
                        </li>--}}
                        <li>
                            <a href="{{route('compare')}}">
                                <i class="las la-sync-alt"></i>
                                <span class="compare-count amount">0</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{route('wishlist')}}" id="wish-button">
                                <i class="lar la-heart"></i>
                                <span class="wishlist-count amount">0</span>
                            </a>
                        </li>
                        <li>
                            <a href="javascript:void(0)" id="cart-button">
                                <i class="las la-shopping-bag"></i>
                                <span class="cart-count amount">0</span>
                            </a>
                        </li>
                    </ul>
                        {{-- <ul class="wish-react"> 
                            <li>
                                <a href="{{url('/mycart')}}" title="Add To Cart" class="cart-add-btn "
                                    data-id="8">
                                    <input type="hidden" name="quantity" step="1" min="1" value="1"
                                        class="integer-validation">
                                    <i class="la la-shopping-cart" style="font-size: 47px; background: white;border-radius: 11px;"></i>
                                </a>
                            </li>
                         </ul>
                         --}}
                    </div>
                </div>
            </div>
            <div class="header-bottom bg-3 py-1 py-lg-0 ">
                <div class="container">
                    <div class="header-bottom-wrapper d-flex flex-wrap justify-content-between align-items-center">
                        <ul class="menu d-none d-lg-flex">
                            <li>
                                <a href="{{url('/')}}">Home</a>
                            </li>
                            <li>
                                <a href="{{route('about-us')}}">About Us</a>
                            </li>
                            
                            <li>
                                <a href="{{url('/packages')}}">Recruitment Plan</a>
                            </li>
                             <li>
                                <a href="{{url('/products')}}">Maintenance Plan</a>
                            </li>

                             <li>
                                <a href="{{url('contact-us')}}">
                                    Contact Us
                                </a>
                            </li>

                            {{--
                           <li>
                                <a href="{{url('product_details')}}">Shop</a>
                            </li>
                            <li>
                                <a href="{{url('gallery')}}">
                                    Gallery
                                </a>
                            </li>
                            <li>
                                <a href="{{url('blogs')}}">
                                    Blog
                                </a>
                            </li>
                            <li>
                                <a href="{{url('download')}}">
                                    Download
                                </a>
                            </li>
                            <li>
                                <a href="{{url('video')}}">
                                    Videos
                                </a>
                            </li>
                           
                               <li>
                                <a href="{{url('legal-document')}}">
                                   Legals Document 
                                </a>
                            </li>

                            --}}
                        </ul>
                        <div class="header-bar d-lg-none">
                            <span></span>
                            <span></span>
                            <span></span>
                        </div>
                        <form action="{{route('product.search')}}" method="GET"
                            class="header-search-form d-lg-none">
                            <div class="header-form-group">
                                <input type="text" name="search_key" id="search_key" value="" placeholder="Search...">
                                <button type="submit"><i class="las la-search"></i></button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </header>
  
<div class="mobile-menu d-lg-none">
<div class="mobile-menu-header">
    <div class="mobile-menu-close">
        <i class="las la-times"></i>
    </div>
    <div class="logo">
        <a href="{{url('/')}}">
            <img src="{{asset('public/uploads/logo/'.$general->logo)}}" alt="logo">
        </a>
    </div>
</div>
<ul class="nav-tabs nav border-0">
    <li>
        <a href="#menu" class="active" data-toggle="tab">Menu</a>
    </li>
   <li>
        <a href="#cate" data-toggle="tab">Category</a>
    </li>
</ul>
<div class="tab-content">
    <div class="tab-pane fade show active" id="menu">
        <div class="mobile-menu-body">
            <ul class="menu mt-4">
                <li>
                                <a href="{{url('/')}}">Home</a>
                            </li>
                            <li>
                                <a href="{{route('about-us')}}">About Us</a>
                            </li>
                             <li>
                                <a href="{{url('/packages')}}">Recruitment Plan</a>
                            </li>
                             <li>
                                <a href="{{url('/products')}}">Maintenance Plan</a>
                            </li>

                             <li>
                                <a href="{{url('contact-us')}}">
                                    Contact Us
                                </a>
                            </li>
                            {{--
                           <li>
                                <a href="{{url('product_details')}}">Shop</a>
                            </li>
                            <li>
                                <a href="{{url('gallery')}}">
                                    Gallery
                                </a>
                            </li>
                            <li>
                                <a href="{{url('blogs')}}">
                                    Blog
                                </a>
                            </li>
                            <li>
                                <a href="{{url('download')}}">
                                    Download
                                </a>
                            </li>
                            <li>
                                <a href="{{url('video')}}">
                                    Videos
                                </a>
                            </li>
                           
                               <li>
                                <a href="{{url('legal-document')}}">
                                   Legals Document 
                                </a>
                            </li>

                            --}}
            </ul>
        </div>
        <div class="quick-links mt-4">
            <ul>
               
                    <li><a href="{{url('return_exchange')}}">Returns and Exchanges</a></li>
                    <li><a href="{{url('shipping_delivery')}}">Shipping and Delivery</a></li>
                    <li><a href="{{url('terms-and-conditions')}}">Terms and Conditions</a></li>
                    <li><a href="{{url('privacy-policy')}}">Privacy and Policies</a></li>
            </ul>
        </div>
    </div>
    <div class="tab-pane fade" id="cate">
        <div class="left-category single-style">
            <ul class="categories">

                @foreach($categories as $ctg)
                                    
                <li>
                    <a href="{{url('category/'.$ctg->id.'/'.$ctg->slug)}}">
                        <i class="las la-arrow-alt-circle-right"></i> {{$ctg->name}}
                    </a>
                </li>              
                 @endforeach
               
               
            </ul>
        </div>
    </div>
</div>
</div>
<!-- ===========Cart=========== -->
 <div id="body-overlay" class="body-overlay"></div>
    <div class="cart-sidebar-area" id="cart-sidebar-area">
        <div class="top-content">
            <a href="{{url('/')}}" class="logo">
                <img src="{{asset('public/uploads/logo/'.$general->logo)}}" alt="logo">
            </a>
            <span class="side-sidebar-close-btn"><i class="las la-times"></i></span>
        </div>
        <div class="bottom-content">
            <div class="cart-products cart--products">
            </div>
        </div>
    </div>
    <!-- ===========Cart End=========== -->
    <!-- ===========Wishlist=========== -->
    <div class="cart-sidebar-area" id="wish-sidebar-area">
        <div class="top-content">
            <a href="{{url('/')}}" class="logo">
                <img src="{{asset('public/uploads/logo/'.$general->logo)}}" alt="logo">
            </a>
            <span class="side-sidebar-close-btn"><i class="las la-times"></i></span>
        </div>
        <div class="bottom-content">
            <div class="cart-products wish-products">
            </div>
        </div>
    </div>
    <!-- ===========Wishlist End=========== -->

        <!-- Header Section Ends Here -->
        <div class="dashboard-menu before-login-menu d-flex flex-wrap justify-content-center">
            <span class="side-sidebar-close-btn"><i class="las la-times"></i></span>
            <div class="login-wrapper py-5 px-4">
                <h4 class="subtitle cl-white">My Account</h4>
                <form method="POST" action="" class="sign-in-form">
                    @csrf
                    <div class="form-group">
                        <label for="login-username">Username</label>
                        <input type="text" class="form-control" name="username" id="login-username" value=""
                            placeholder="Username">
                    </div>
                    <div class="form-group">
                        <label for="login-pass">Password</label>
                        <input type="password" class="form-control" name="password" id="login-pass"
                            placeholder="********">
                    </div>
                    <div class="form-group text-right pt-2">
                        <button type="submit" class="login-button">Login</button>
                    </div>
                    <div class="pt-2 mb-0">
                        <p class="create-accounts">
                            <a href="password/reset.html" class="mb-2">Forgot Password?</a>
                        </p>
                        <p class="create-accounts">
                            <span>Don't have an account? <a href="register.html" class="link-color">Create An
                                    Account</a> </span>
                        </p>
                    </div>
                </form>
            </div>
        </div>