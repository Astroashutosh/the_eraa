<!DOCTYPE html>

<html lang="en">


<!-- Mirrored from thewebmax.org/bitinvest/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 05 Sep 2025 09:17:04 GMT -->
<head>

	<!-- META -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="keywords" content="" />
    <meta name="author" content="" />
    <meta name="robots" content="" />    
    <meta name="description" content="" />
    
    <!-- FAVICONS ICON -->
    <link rel="icon" href="public/uploads/logo/1761995868_logo.png" type="image/x-icon" />
    <link rel="shortcut icon" type="image/x-icon" href="public/uploads/logo/1761995868_logo.png" />
    
    <!-- PAGE TITLE HERE -->
    <title>The Eraa</title>
    
    <!-- MOBILE SPECIFIC -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    
    
    <!-- BOOTSTRAP STYLE SHEET -->
    <link rel="stylesheet" type="text/css" href="{{asset('public/bitinvest/css/bootstrap.min.css')}}">
    <!-- FONTAWESOME STYLE SHEET -->
    <link rel="stylesheet" type="text/css" href="{{asset('public/bitinvest/css/fontawesome/css/font-awesome.min.css')}}" />
    <!-- FLATICON STYLE SHEET -->
    <link rel="stylesheet" type="text/css" href="{{asset('public/bitinvest/css/flaticon.min.css')}}">
    <!-- ANIMATE STYLE SHEET --> 
    <link rel="stylesheet" type="text/css" href="{{asset('public/bitinvest/css/animate.min.css')}}">
    <!-- OWL CAROUSEL STYLE SHEET -->
    <link rel="stylesheet" type="text/css" href="{{asset('public/bitinvest/css/owl.carousel.min.css')}}">
    <!-- BOOTSTRAP SELECT BOX STYLE SHEET -->
    <link rel="stylesheet" type="text/css" href="{{asset('public/bitinvest/css/bootstrap-select.min.css')}}">
    <!-- MAGNIFIC POPUP STYLE SHEET -->
    <link rel="stylesheet" type="text/css" href="{{asset('public/bitinvest/css/magnific-popup.min.css')}}">
    <!-- LOADER STYLE SHEET -->
    <link rel="stylesheet" type="text/css" href="{{asset('public/bitinvest/css/loader.min.css')}}">    
    <!-- MAIN STYLE SHEET -->
    <link rel="stylesheet" type="text/css" href="{{asset('public/bitinvest/css/style.css')}}">
    <!-- THEME COLOR CHANGE STYLE SHEET -->
    <link rel="stylesheet" class="skin" type="text/css" href="{{asset('public/bitinvest/css/skin/skin-1.css')}}">
    <!-- CUSTOM  STYLE SHEET -->
    <link rel="stylesheet" type="text/css" href="{{asset('public/bitinvest/css/custom.css')}}">
    <!-- SIDE SWITCHER STYLE SHEET -->
    <link rel="stylesheet" type="text/css" href="{{asset('public/bitinvest/css/switcher.css')}}">    

    
    <!-- REVOLUTION SLIDER CSS -->
    <link rel="stylesheet" type="text/css" href="{{asset('public/bitinvest/plugins/revolution/revolution/css/settings.css')}}">
    <!-- REVOLUTION NAVIGATION STYLE -->
    <link rel="stylesheet" type="text/css" href="{{asset('public/bitinvest/plugins/revolution/revolution/css/navigation.css')}}">
    
    <!-- GOOGLE FONTS -->
	<link href="https://fonts.googleapis.com/css?family=Poppins:300,300i,400,400i,500,500i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">  
	<link href="https://fonts.googleapis.com/css?family=Crete+Round:400,400i&amp;subset=latin-ext" rel="stylesheet">
  
 
</head>

<body id="bg">

    
 
	<div class="page-wraper"> 
       	
        <!-- HEADER START -->
         @include('layouts.front.navbar')
        <!-- HEADER END -->
        
        <!-- CONTENT START -->
        <div class="page-content">
      
        @yield('content')
                                    
        </div>
        <!-- CONTENT END -->
        
        <!-- FOOTER START -->
   @include('layouts.front.footer')
        <!-- FOOTER END -->
        
        <!-- BUTTON TOP START -->
        <button class="scroltop"><span class=" iconmoon-house relative" id="btn-vibrate"></span>Top</button>

        <!-- MODAL  LOGIN -->
        <div id="Login-form" class="modal fade " role="dialog">
            <div class="modal-dialog">
              <!-- Modal content-->
              <div class="modal-content">
                <div class="modal-header site-bg-primary">
                  <button type="button" class="close" data-bs-dismiss="modal">&times;</button>
                  <h4 class="modal-title text-white">Login Your Account</h4>
                </div>
                <div class="modal-body p-a30">
                  <form id="log-form">
                      <div class="form-group">
                          <div class="input-group">
                              <span class="input-group-addon"><i class="fa fa-user"></i></span>
                              <input class="form-control" placeholder="Enter Username" type="text">
                          </div>
                      </div>
                      <div class="form-group">
                          <div class="input-group">
                              <span class="input-group-addon"><i class="fa fa-envelope"></i></span>
                              <input class="form-control" placeholder="Enter email" type="email">
                          </div>
                      </div>
                      <button type="button" class="site-button-secondry text-uppercase btn-block m-b10">Submit</button>
                      <div class="font-12">Don't have an account? <a href="javascript:;" class="site-text-primary">Register Here</a></div>
                  </form>
                </div>
                <div class="modal-footer text-center">
                  <div class="text-center"><img src="{{asset('public/bitinvest/images/logo.png')}}" alt=""></div>
                </div>
              </div>
            </div>
          </div>
          
          <!-- MODAL  REGISTER -->
          <div id="Register-form" class="modal fade " role="dialog">
            <div class="modal-dialog">
              <!-- Modal content-->
              <div class="modal-content">
                <div class="modal-header site-bg-primary">
                  <button type="button" class="close" data-bs-dismiss="modal">&times;</button>
                  <h4 class="modal-title text-white">Register here</h4>
                </div>
                <div class="modal-body p-a30">
                  <form id="reg-form">
                      <div class="form-group">
                          <div class="input-group">
                              <span class="input-group-addon"><i class="fa fa-user"></i></span>
                              <input class="form-control" placeholder="Enter Username" type="text">
                          </div>
                      </div>
                      <div class="form-group">
                          <div class="input-group">
                              <span class="input-group-addon"><i class="fa fa-envelope"></i></span>
                              <input class="form-control" placeholder="Enter email" type="email">
                          </div>
                      </div>
                      <div class="form-group">
                          <div class="input-group">
                              <span class="input-group-addon"><i class="fa fa-key"></i></span>
                              <input class="form-control" placeholder="Enter Password" type="email">
                          </div>
                      </div>
                      <button type="button" class="site-button-secondry text-uppercase btn-block m-b10">Submit</button>
                      <div class="font-12">Already Have an Account? <a href="javascript:;" class="site-text-primary">Login</a></div>
                  </form>
                </div>
                <div class="modal-footer text-center">
                  <div class="text-center"><img src="{{asset('public/bitinvest/images/logo.png')}}" alt=""></div>
                </div>
              </div>
            </div>
          </div>              
                
    </div>
 

<!-- LOADING AREA START ===== -->
<div class="loading-area">
    <div class="loading-box"></div>
    <div class="loading-pic">
        <div class="cssload-container">
            <div class="cssload-dot site-bg-primary"><i class="fa fa-bitcoin"></i></div>
            <div class="step" id="cssload-s1"></div>
            <div class="step" id="cssload-s2"></div>
            <div class="step" id="cssload-s3"></div>
        </div>
    </div>
</div>
<!-- LOADING AREA  END ====== -->

<!-- STYLE SWITCHER  ======= --> 
{{--<div class="styleswitcher">

    <div class="switcher-btn-bx">
        <a class="switch-btn">
            <span class="fa fa-cog fa-spin"></span>
        </a>
    </div>
    
    <div class="styleswitcher-inner">
    
        <h6 class="switcher-title">Color Skin</h6>
        <ul class="color-skins">
            <li><a class="theme-skin skin-1" href="indexa39b.html?theme=css/skin/skin-1" title="default Theme"></a></li>
            <li><a class="theme-skin skin-2" href="index61e7.html?theme=css/skin/skin-2" title="pink Theme"></a></li>
            <li><a class="theme-skin skin-3" href="indexcce5.html?theme=css/skin/skin-3" title="sky Theme"></a></li>
            <li><a class="theme-skin skin-4" href="index13f7.html?theme=css/skin/skin-4" title="green Theme"></a></li>
            <li><a class="theme-skin skin-5" href="index19a6.html?theme=css/skin/skin-5" title="red Theme"></a></li>
            <li><a class="theme-skin skin-6" href="indexfe5c.html?theme=css/skin/skin-6" title="orange Theme"></a></li>
            <li><a class="theme-skin skin-7" href="indexab47.html?theme=css/skin/skin-7" title="purple Theme"></a></li>
            <li><a class="theme-skin skin-8" href="index5f8d.html?theme=css/skin/skin-8" title="blue Theme"></a></li>
            <li><a class="theme-skin skin-9" href="index5663.html?theme=css/skin/skin-9" title="gray Theme"></a></li>
            <li><a class="theme-skin skin-10" href="index28ac.html?theme=css/skin/skin-10" title="brown Theme"></a></li>
            <li><a class="theme-skin skin-11" href="index26b8.html?theme=css/skin/skin-11" title="gray Theme"></a></li>
            <li><a class="theme-skin skin-12" href="index7f4c.html?theme=css/skin/skin-12" title="golden Theme"></a></li>
        </ul>   
        
        <h6 class="switcher-title">Nav</h6>
        <ul class="nav-view">
            <li class="nav-light active">Light</li>
            <li class="nav-dark">Dark</li>
        </ul>
        
        <h6 class="switcher-title">Nav</h6>
        <ul class="nav-width">
            <li class="nav-boxed active">Boxed</li>
            <li class="nav-wide">Wide</li>
        </ul>   
        
        <h6 class="switcher-title">Header</h6>
        <ul class="header-view">
            <li class="header-fixed active">Fixed</li>
            <li class="header-static">Static</li>
        </ul> 
        
        <h6 class="switcher-title">Layout</h6>
        <ul class="layout-view">
            <li class="wide-layout active">Wide</li>
            <li class="boxed">Boxed</li>
        </ul>   
                    
        <h6 class="switcher-title">Background Image</h6>
        <ul class="background-switcher">
            <li><img src="{{asset('public/bitinvest/images/switcher/switcher-bg/thum/bg1.jpg')}}" rel="images/switcher/switcher-bg/large/bg1.jpg" alt=""></li>
            <li><img src="{{asset('public/bitinvest/images/switcher/switcher-bg/thum/bg2.jpg')}}" rel="images/switcher/switcher-bg/large/bg2.jpg"  alt=""></li>
            <li><img src="{{asset('public/bitinvest/images/switcher/switcher-bg/thum/bg3.jpg')}}" rel="images/switcher/switcher-bg/large/bg3.jpg"  alt=""></li>
            <li><img src="{{asset('public/bitinvest/images/switcher/switcher-bg/thum/bg4.jpg')}}" rel="images/switcher/switcher-bg/large/bg4.jpg"  alt=""></li>
        </ul>
        
        <h6 class="switcher-title">Background Pattern</h6>
        <ul class="pattern-switcher">
            <li><img src="{{asset('public/bitinvest/images/switcher/switcher-patterns/thum/bg1.jpg')}}"  rel="images/switcher/switcher-patterns/large/pt1.jpg" alt=""></li>
            <li><img src="{{asset('public/bitinvest/images/switcher/switcher-patterns/thum/bg2.jpg')}}"  rel="images/switcher/switcher-patterns/large/pt2.jpg" alt=""></li>
            <li><img src="{{asset('public/bitinvest/images/switcher/switcher-patterns/thum/bg3.jpg')}}"  rel="images/switcher/switcher-patterns/large/pt3.jpg" alt=""></li>
            <li><img src="{{asset('public/bitinvest/images/switcher/switcher-patterns/thum/bg4.jpg')}}"  rel="images/switcher/switcher-patterns/large/pt4.jpg" alt=""></li>
            <li><img src="{{asset('public/bitinvest/images/switcher/switcher-patterns/thum/bg5.jpg')}}"  rel="images/switcher/switcher-patterns/large/pt5.jpg" alt=""></li>
            <li><img src="{{asset('public/bitinvest/images/switcher/switcher-patterns/thum/bg6.jpg')}}"  rel="images/switcher/switcher-patterns/large/pt6.jpg" alt=""></li>
            <li><img src="{{asset('public/bitinvest/images/switcher/switcher-patterns/thum/bg7.jpg')}}"  rel="images/switcher/switcher-patterns/large/pt7.jpg" alt=""></li>
            <li><img src="{{asset('public/bitinvest/images/switcher/switcher-patterns/thum/bg8.jpg')}}"  rel="images/switcher/switcher-patterns/large/pt8.jpg" alt=""></li>
            <li><img src="{{asset('public/bitinvest/images/switcher/switcher-patterns/thum/bg9.jpg')}}"  rel="images/switcher/switcher-patterns/large/pt9.jpg" alt=""></li>
            <li><img src="{{asset('public/bitinvest/images/switcher/switcher-patterns/thum/bg10.jpg')}}"  rel="images/switcher/switcher-patterns/large/pt10.jpg" alt=""></li>
            <li><img src="{{asset('public/bitinvest/images/switcher/switcher-patterns/thum/bg11.jpg')}}"  rel="images/switcher/switcher-patterns/large/pt11.jpg" alt=""></li>
            <li><img src="{{asset('public/bitinvest/images/switcher/switcher-patterns/thum/bg12.jpg')}}"  rel="images/switcher/switcher-patterns/large/pt12.jpg" alt=""></li>
        </ul>
        
        
    </div>    
</div>--}}
<!-- STYLE SWITCHER END ==== -->


@yield('script')

<!-- JAVASCRIPT  FILES ========================================= --> 
<script src="{{asset('public/bitinvest/js/jquery-3.7.0.min.js')}}"></script><!-- JQUERY.MIN JS -->
<script src="{{asset('public/bitinvest/js/bootstrap.min.js')}}"></script><!-- BOOTSTRAP.MIN JS -->
<script src="{{asset('public/bitinvest/js/bootstrap-select.min.js')}}"></script><!-- FORM JS -->
<script src="{{asset('public/bitinvest/js/jquery.bootstrap-touchspin.min.js')}}"></script><!-- FORM JS -->
<script src="{{asset('public/bitinvest/js/magnific-popup.min.js')}}"></script><!-- MAGNIFIC-POPUP JS -->
<script src="{{asset('public/bitinvest/js/waypoints.min.js')}}"></script><!-- WAYPOINTS JS -->
<script src="{{asset('public/bitinvest/js/counterup.min.js')}}"></script><!-- COUNTERUP JS -->
<script src="{{asset('public/bitinvest/js/waypoints-sticky.min.js')}}"></script><!-- COUNTERUP JS -->
<script src="{{asset('public/bitinvest/js/isotope.pkgd.min.js')}}"></script><!-- MASONRY  -->
<script src="{{asset('public/bitinvest/js/imagesloaded.pkgd.min.js')}}"></script><!-- MASONRY  -->
<script src="{{asset('public/bitinvest/js/owl.carousel.min.js')}}"></script><!-- OWL  SLIDER  -->
<script src="{{asset('public/bitinvest/js/scrolla.min.js')}}"></script><!-- ON SCROLL CONTENT ANIMTE   -->
<script src="{{asset('public/bitinvest/js/custom.js')}}"></script><!-- CUSTOM FUCTIONS  -->
<script src="{{asset('public/bitinvest/js/shortcode.js')}}"></script><!-- SHORTCODE FUCTIONS  -->
<script src="{{asset('public/bitinvest/js/switcher.js')}}"></script><!-- SWITCHER FUCTIONS  -->
<script src="{{asset('public/bitinvest/js/jquery.bgscroll.js')}}"></script><!-- BACKGROUND SCROLL -->
<script src="{{asset('public/bitinvest/js/tickerNews.min.js')}}"></script><!-- TICKERNEWS-->


<!-- TICKERNEWS FUNCTiON -->
<script>
	jQuery(function(){
		var timer = !1;
		_Ticker = jQuery("#T1").newsTicker();
		_Ticker.on("mouseenter",function(){
			var __self = this;
			timer = setTimeout(function(){
				__self.pauseTicker();
			},200);
		});
		_Ticker.on("mouseleave",function(){
			clearTimeout(timer);
			if(!timer) return !1;
			this.startTicker();
		});
	});
</script>
<!-- REVOLUTION JS FILES -->
<script  src="{{asset('public/bitinvest/plugins/revolution/revolution/js/jquery.themepunch.tools.min.js')}}"></script>
<script  src="{{asset('public/bitinvest/plugins/revolution/revolution/js/jquery.themepunch.revolution.min.js')}}"></script>
<script  src="{{asset('public/bitinvest/plugins/revolution/revolution/js/extensions/revolution-plugin.js')}}"></script>
<!-- REVOLUTION SLIDER FUNCTION  ===== -->
<script   src="{{asset('public/bitinvest/js/rev-script-1.js')}}"></script>





</body>


<!-- Mirrored from thewebmax.org/bitinvest/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 05 Sep 2025 09:17:50 GMT -->
</html>
