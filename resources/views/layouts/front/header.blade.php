
<!DOCTYPE html>
<html lang="en">



<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta http-equiv="X-UA-Compatible" content="ie=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  
  <title> @yield('title') </title>
  <!-- favicon -->
  <link rel="shortcut icon" href="{{asset('public/front_end_alicama/images/logo/WhatsApp_Image_2023-09-17_at_1_03_47_PM-removebg-preview.png')}}" type="image/x-icon">
  <!-- bootstrap -->
  <link rel="stylesheet" href="{{asset('public/front_end_alicama/Main/m142/assets/css/bootstrap.min.css')}}">
  <!-- fontawesome -->
  <link rel="stylesheet" href="{{asset('public/front_end_alicama/Main/m142/assets/css/fontawesome.min.css')}}">
  <!-- Flat Icon -->
  <link rel="stylesheet" href="{{asset('public/front_end_alicama/Main/m142/assets/css/flaticon.css')}}">
  <!-- animate -->
  <link rel="stylesheet" href="{{asset('public/front_end_alicama/Main/m142/assets/css/animate.css')}}">
  <!-- Owl Carousel -->
  <link rel="stylesheet" href="{{asset('public/front_end_alicama/Main/m142/assets/css/owl.carousel.min.css')}}">
  <!-- magnific popup -->
  <link rel="stylesheet" href="{{asset('public/front_end_alicama/Main/m142/assets/css/magnific-popup.css')}}">
  <!-- AOS css -->
  <link rel="stylesheet" href="{{asset('public/front_end_alicama/Main/m142/assets/css/aos.css')}}">
  <!-- stylesheet -->
  <link rel="stylesheet" href="{{asset('public/front_end_alicama/Main/m142/assets/css/style.css')}}">
  <!-- responsive -->
    <link rel="stylesheet" href="{{asset('public/front_end_alicama/Main/m142/assets/css/style2.css')}}">
  <!-- responsive -->
  <link rel="stylesheet" href="{{asset('public/front_end_alicama/Main/m142/assets/css/responsive.css')}}">
  <link rel="stylesheet" href="{{asset('public/front_end_alicama/cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css')}}">
  <link rel="stylesheet" href="{{asset('public/front_end_alicama/cdnjs.cloudflare.com/ajax/libs/Swiper/9.0.5/swiper-bundle.css')}}">
  <script src="{{asset('public/front_end_alicama/cdnjs.cloudflare.com/ajax/libs/Swiper/9.0.5/swiper-bundle.min.js')}}"></script>
  

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" />

<!-- Toastr JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<style>

 
@import url('https://fonts.googleapis.com/css2?family=Fira+Sans:ital,wght@0,500;0,600;0,700;1,500;1,600&amp;family=Great+Vibes&amp;family=Kalam:wght@700&amp;family=Lato:ital,wght@0,300;0,400;0,700;0,900;1,300;1,400;1,700&amp;family=Lexend:wght@300;400;500;600;800;900&amp;family=Lobster&amp;family=Montserrat:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500;1,600;1,700&amp;family=Noto+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,500;1,600&amp;family=Open+Sans:ital,wght@0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600&amp;family=Oswald:wght@200;300;400;500;600;700&amp;family=Play:wght@400;700&amp;family=Playfair+Display:ital,wght@0,500;0,600;1,500;1,600&amp;family=Poppins:ital,wght@0,400;0,500;0,600;0,700;1,300;1,600&amp;family=Raleway:ital,wght@0,500;0,600;0,700;0,800;1,400;1,500;1,600&amp;family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700&amp;family=Satisfy&amp;display=swap');

:root {

  
  --background:linear-gradient(to right, #332637 0%, #2E3152 100%);
  --green:#29a71a;
}
.home9 .bottomtotop i{
      background:var(--background) !important;  
}
.home9 .about .box::after{
  background:var(--background) !important;  
}
  .home9 .about .box .inner-box .icon i {
    background:var(--background) !important;  
    -webkit-background-clip: text !important;  
    -webkit-text-fill-color: transparent;
}
.breadcrumb-area {
   background-image: linear-gradient(55deg, #332637 0%, #2E3152 100%);
}
  .bigbtn:hover {
     background:var(--background) !important;  
}
  .bigbtn{
      background:var(--background) !important;  
  }
.navigation .navbar #mainmenu ul .nav-item .nav-link::before{
    background: #3b26db;
      background:var(--background) !important;  
}
.home9 .contact .info-box .left .icon i{
     background:var(--background) !important;  
     -webkit-background-clip: text !important;
    -webkit-text-fill-color: transparent;
}

.home9 .contact .info-box .left .icon::after {
    border: 1px dashed var(--green);
    animation: shapeani2 10s linear infinite;
}
#whtsapp {
    position: fixed;
    z-index: 99999;
    bottom: 30px;
    right: 30px;
    animation: bounce 3s infinite linear;
}
#whtsapp img {
    animation: bounce 3s infinite linear;
    width: 60px;
}
div.bottomtotop i {
    right: 100px;
    bottom: 30px;
}
@keyframes bounce {
  0% {transform: translateY(0px);}
  30% {transform: translateY(-4px);}
  50% {transform: translateY(-8px);}
  75% {transform: translateY(4px);}
  100% {transform: translateY(0px);}
}

.recharge_bill {
    box-shadow: 0px 22px 12px 0px #d9dfe7;
}
.pricing .product-slider .item .single-product {
    background: rgb(242 246 252);
    
}
.pricing .product-slider .item .single-product .content .title {
    font-size: 14px;
    line-height: 14px;
    font-weight: 400;
    text-transform: uppercase;
}

.pricing .product-slider .item .single-product .content .stars li {
    display: inline-block;
    font-size: 14px;
    color: #621ed1;
}
.alert-icon {
    margin-right: 6px;
}

.alert-danger, .alert-success {
   display: flex;
    align-items: center;
}

.home9 .hero-area .left-content .content .title {
    font-family: 'Poppins', sans-serif !important;
    font-size: 60px;
    line-height: 72px;
    
}
.home9 .about .box {
   height: 300px;
}
.hero-area {
    padding: 100px 0px 100px !important;
}

.home9 .mybtn-bg {
    border: none; 
   background:var(--background); 
}
.home9 .mybtn-bg:hover span {
    color: #3b26db;
}
h1.title b {
    
    background:var(--background); 
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

.home9 .hero-area .right-img::after{
    display:none;
}
body{
  font-family: 'Raleway', sans-serif !important;

  background-color: #dbeff9 !important;
}
.input_recharge input {
    width: 100%;
    padding: 6px;
    height:45px;
   border: 1px solid #8f8f8f30;
    font-size: 14px;
    border-radius: 2px;
    margin-bottom:10px;
}

select.form_select_charge {
    width: 100%;
     height:45px;
    padding: 8px 10px;
   border: 1px solid #8f8f8f30;
    font-size: 14px;
    border-radius: 2px;
    margin-bottom:10px;
}

button.bill_continue {
   border: none;
  
    width: 100%;
    padding: 10px 10px;
    border-radius: 2px;
    background:var(--background); 
    color: #fff;
}
.bill_detail input {
    border-radius: 50%;
   margin-right: 5px;
}

.bill_detail {
    
    padding: 10px 0px;
}

.bill_detail label {
    font-size: 16px;
    color: #6c6c6c;
}
.link_bill span {
    margin-right: 3px;
}
.bill_inner h4 {
   font-size: 24px;
    padding: 10px 0px;
    font-weight: 600 !important;
}

.bill_inner_input {
    display: flex;
}

.bill_detail {
    margin-right: 20px;
}

.breadcrumb-area{
    padding: 80px 0px 40px !important;
}
   main.main__content_wrapper {
    margin-top: 50px;
} 
.navigation {
    position: inherit;
   background: #cfe5f4;
}
.faq-img {
    width: 70%;
    float: right;
    text-align: right;
}

.col-lg-6.d-flex {
    justify-content: center;
}
.home9 .navigation {
    border-bottom: 1px solid rgb(0 0 0 / 0%);
}
@media screen and (max-width: 768px) {
 .hero-area {
    padding: 100px 0px 50px !important;
}
.navigation .navbar {
    padding: 5px 15px;
    position: fixed;
    top: 0px;
    left: 0px;
    right: 0px;
    z-index: 999;
    background: #dbeff9;
}

.breadcrumb-area {
    padding: 30px 0px 30px;
}

.auth {
    padding: 50px 0px 50px;
}

.home9 .hero-area .left-content .content .title{
    font-size: 34px !important;
    line-height: 44px !important;
}
}
@media only screen and (max-width: 991px){
#mainmenu ul.navbar-nav {
     height: auto; 
    overflow: auto;
}
}

.icon i {
    font-size: 37px;
}
</style>
</head>

<body class="home9">

  <!-- preloader area start -->
 <!-- <div class="preloader" id="preloader">
    <div class="preloader-inner">
      <div class="cube-wrapper">
        <div class="cube-folding">
          <span class="leaf1"></span>
          <span class="leaf2"></span>
          <span class="leaf3"></span>
          <span class="leaf4"></span>
        </div>
        <span class="loading" data-name="Loading">Loading</span>
      </div>
    </div>
  </div>-->
  <!-- preloader area end -->

  <!-- Navebar Area start -->
  <header class="navigation">
    <div class="container">
      <div class="row">
        <div class="col-lg-12 p-0">
          <nav class="navbar navbar-expand-lg navbar-light">
            <a class="navbar-brand" href="index-2.html">
              <img src="{{asset('public/uploads/logo/'.general()->logo)}}" style="width:100px;">
            </a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#mainmenu"
              aria-controls="mainmenu" aria-expanded="false" aria-label="Toggle navigation">
              <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainmenu">
              <ul class="navbar-nav ml-auto">

              {{--
                <li class="nav-item active">
                  <a class="nav-link" href="{{url('/')}}">Home</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="{{url('/')}}#about">About us</a>
                </li>
                 <li class="nav-item">
                  <a class="nav-link" href="{{url('products')}}">Our Products</a>
                </li>
                  <li class="nav-item">
                  <a class="nav-link" href="{{route('legal')}}">Legal</a>
                </li>
                  <li class="nav-item">
                  <a class="nav-link" href="{{route('gallery')}}">Gallery</a>
                </li>

--}}        
            {{--   
            <li class="nav-item">
                  <a class="nav-link" href="{{route('login')}}">Login</a>
                </li>
                
                 <li class="nav-item">
				 <a class="nav-link" href="{{route('register')}}">Register</a>
                </li>
          
                         --}}       
                
                
                               </ul>
            </div>
          </nav>
        </div>
      </div>
    </div>
  </header>
  <!-- Navebar Area End -->
