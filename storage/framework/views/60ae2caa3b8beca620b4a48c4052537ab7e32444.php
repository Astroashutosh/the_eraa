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
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('public/bitinvest/css/bootstrap.min.css')); ?>">
    <!-- FONTAWESOME STYLE SHEET -->
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('public/bitinvest/css/fontawesome/css/font-awesome.min.css')); ?>" />
    <!-- FLATICON STYLE SHEET -->
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('public/bitinvest/css/flaticon.min.css')); ?>">
    <!-- ANIMATE STYLE SHEET --> 
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('public/bitinvest/css/animate.min.css')); ?>">
    <!-- OWL CAROUSEL STYLE SHEET -->
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('public/bitinvest/css/owl.carousel.min.css')); ?>">
    <!-- BOOTSTRAP SELECT BOX STYLE SHEET -->
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('public/bitinvest/css/bootstrap-select.min.css')); ?>">
    <!-- MAGNIFIC POPUP STYLE SHEET -->
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('public/bitinvest/css/magnific-popup.min.css')); ?>">
    <!-- LOADER STYLE SHEET -->
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('public/bitinvest/css/loader.min.css')); ?>">    
    <!-- MAIN STYLE SHEET -->
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('public/bitinvest/css/style.css')); ?>">
    <!-- THEME COLOR CHANGE STYLE SHEET -->
    <link rel="stylesheet" class="skin" type="text/css" href="<?php echo e(asset('public/bitinvest/css/skin/skin-1.css')); ?>">
    <!-- CUSTOM  STYLE SHEET -->
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('public/bitinvest/css/custom.css')); ?>">
    <!-- SIDE SWITCHER STYLE SHEET -->
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('public/bitinvest/css/switcher.css')); ?>">    

    
    <!-- REVOLUTION SLIDER CSS -->
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('public/bitinvest/plugins/revolution/revolution/css/settings.css')); ?>">
    <!-- REVOLUTION NAVIGATION STYLE -->
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('public/bitinvest/plugins/revolution/revolution/css/navigation.css')); ?>">
    
    <!-- GOOGLE FONTS -->
	<link href="https://fonts.googleapis.com/css?family=Poppins:300,300i,400,400i,500,500i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">  
	<link href="https://fonts.googleapis.com/css?family=Crete+Round:400,400i&amp;subset=latin-ext" rel="stylesheet">
  
 
</head>

<body id="bg">

    
 
	<div class="page-wraper"> 
       	
        <!-- HEADER START -->
         <?php echo $__env->make('layouts.front.navbar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <!-- HEADER END -->
        
        <!-- CONTENT START -->
        <div class="page-content">
      
        <?php echo $__env->yieldContent('content'); ?>
                                    
        </div>
        <!-- CONTENT END -->
        
        <!-- FOOTER START -->
   <?php echo $__env->make('layouts.front.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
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
                  <div class="text-center"><img src="<?php echo e(asset('public/bitinvest/images/logo.png')); ?>" alt=""></div>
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
                  <div class="text-center"><img src="<?php echo e(asset('public/bitinvest/images/logo.png')); ?>" alt=""></div>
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

<!-- STYLE SWITCHER END ==== -->


<?php echo $__env->yieldContent('script'); ?>

<!-- JAVASCRIPT  FILES ========================================= --> 
<script src="<?php echo e(asset('public/bitinvest/js/jquery-3.7.0.min.js')); ?>"></script><!-- JQUERY.MIN JS -->
<script src="<?php echo e(asset('public/bitinvest/js/bootstrap.min.js')); ?>"></script><!-- BOOTSTRAP.MIN JS -->
<script src="<?php echo e(asset('public/bitinvest/js/bootstrap-select.min.js')); ?>"></script><!-- FORM JS -->
<script src="<?php echo e(asset('public/bitinvest/js/jquery.bootstrap-touchspin.min.js')); ?>"></script><!-- FORM JS -->
<script src="<?php echo e(asset('public/bitinvest/js/magnific-popup.min.js')); ?>"></script><!-- MAGNIFIC-POPUP JS -->
<script src="<?php echo e(asset('public/bitinvest/js/waypoints.min.js')); ?>"></script><!-- WAYPOINTS JS -->
<script src="<?php echo e(asset('public/bitinvest/js/counterup.min.js')); ?>"></script><!-- COUNTERUP JS -->
<script src="<?php echo e(asset('public/bitinvest/js/waypoints-sticky.min.js')); ?>"></script><!-- COUNTERUP JS -->
<script src="<?php echo e(asset('public/bitinvest/js/isotope.pkgd.min.js')); ?>"></script><!-- MASONRY  -->
<script src="<?php echo e(asset('public/bitinvest/js/imagesloaded.pkgd.min.js')); ?>"></script><!-- MASONRY  -->
<script src="<?php echo e(asset('public/bitinvest/js/owl.carousel.min.js')); ?>"></script><!-- OWL  SLIDER  -->
<script src="<?php echo e(asset('public/bitinvest/js/scrolla.min.js')); ?>"></script><!-- ON SCROLL CONTENT ANIMTE   -->
<script src="<?php echo e(asset('public/bitinvest/js/custom.js')); ?>"></script><!-- CUSTOM FUCTIONS  -->
<script src="<?php echo e(asset('public/bitinvest/js/shortcode.js')); ?>"></script><!-- SHORTCODE FUCTIONS  -->
<script src="<?php echo e(asset('public/bitinvest/js/switcher.js')); ?>"></script><!-- SWITCHER FUCTIONS  -->
<script src="<?php echo e(asset('public/bitinvest/js/jquery.bgscroll.js')); ?>"></script><!-- BACKGROUND SCROLL -->
<script src="<?php echo e(asset('public/bitinvest/js/tickerNews.min.js')); ?>"></script><!-- TICKERNEWS-->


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
<script  src="<?php echo e(asset('public/bitinvest/plugins/revolution/revolution/js/jquery.themepunch.tools.min.js')); ?>"></script>
<script  src="<?php echo e(asset('public/bitinvest/plugins/revolution/revolution/js/jquery.themepunch.revolution.min.js')); ?>"></script>
<script  src="<?php echo e(asset('public/bitinvest/plugins/revolution/revolution/js/extensions/revolution-plugin.js')); ?>"></script>
<!-- REVOLUTION SLIDER FUNCTION  ===== -->
<script   src="<?php echo e(asset('public/bitinvest/js/rev-script-1.js')); ?>"></script>





</body>


<!-- Mirrored from thewebmax.org/bitinvest/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 05 Sep 2025 09:17:50 GMT -->
</html>
<?php /**PATH E:\xampp\htdocs\my_projects\the_eraa\resources\views/layouts/front/app.blade.php ENDPATH**/ ?>