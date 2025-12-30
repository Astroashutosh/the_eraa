<!DOCTYPE html>
<html lang="en">
<head>
<!-- Meta -->
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="<?php echo e($general->web_title); ?>" />
<!-- SITE TITLE -->
<title><?php echo e($general->web_title); ?> <?php echo $__env->yieldContent('title'); ?></title>
<!-- Favicon Icon -->
<!-- <link rel="shortcut icon" type="image/x-icon" href="<?php echo e(asset('public/front_assets/images/favicon.png')); ?>"> -->
<link rel='shortcut icon' type='image/x-icon' href="<?php echo e(asset('public/uploads/logo/'.general()->icon)); ?>" />
<!-- Animation CSS -->
<link rel="stylesheet" href="<?php echo e(asset('public/front_assets/css/animate.css')); ?>" >
<!-- Latest Bootstrap min CSS -->
<link rel="stylesheet" href="<?php echo e(asset('public/front_assets/bootstrap/css/bootstrap.min.css')); ?>">


      <link rel="stylesheet" href="<?php echo e(asset('public/front/assets/vendors/linericon/style.css')); ?>" />
 
      <link rel="stylesheet" href="<?php echo e(asset('public/front/assets/css/themify-icons.css')); ?>" />
      <link rel="stylesheet" href="<?php echo e(asset('public/front/assets/css/flaticon.css')); ?>" />
      <link rel="stylesheet" href="<?php echo e(asset('public/front/assets/vendors/owl-carousel/owl.carousel.min.css')); ?>" />
      <link rel="stylesheet" href="<?php echo e(asset('public/front/assets/vendors/lightbox/simpleLightbox.css')); ?>" />
    <!--   <link rel="stylesheet" href="<?php echo e(asset('public/front/assets/vendors/nice-select/css/nice-select.css')); ?>" /> -->
      <link rel="stylesheet" href="<?php echo e(asset('public/front/assets/vendors/animate-css/animate.css')); ?>" />
      <link rel="stylesheet" href="<?php echo e(asset('public/front/assets/vendors/jquery-ui/jquery-ui.css')); ?>" />
      <link rel="stylesheet" href="<?php echo e(asset('public/front/assets/css/style.css')); ?>" />
      <link rel="stylesheet" href="<?php echo e(asset('public/front/assets/css/responsive.css')); ?>" />



<!-- Google Font -->
<link href="https://fonts.googleapis.com/css?family=Poppins:100,200,300,400,500,600,700,800,900" rel="stylesheet">


<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css"   crossorigin="anonymous" referrerpolicy="no-referrer" />

<!-- Font Awesome CSS -->
<link rel="stylesheet" href="<?php echo e(asset('public/front_assets/css/font-awesome.min.css')); ?>" >
<!-- ionicons CSS -->
<link rel="stylesheet" href="<?php echo e(asset('public/front_assets/css/ionicons.min.css')); ?>">
<!--- owl carousel CSS-->
<link rel="stylesheet" href="<?php echo e(asset('public/front_assets/owlcarousel/css/owl.carousel.min.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('public/front_assets/owlcarousel/css/owl.theme.default.min.css')); ?>">
<!-- Magnific Popup CSS -->
<link rel="stylesheet" href="<?php echo e(asset('public/front_assets/css/magnific-popup.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('public/front_assets/css/spop.min.css')); ?>">
<!-- Style CSS -->
<link rel="stylesheet" href="<?php echo e(asset('public/front_assets/css/style.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('public/front_assets/css/responsive.css')); ?>">
<!-- Color CSS -->
<link id="layoutstyle" rel="stylesheet" href="<?php echo e(asset('public/front_assets/color/theme.css')); ?>">
 
<?php echo $__env->yieldContent('style'); ?>
<style>

.section_bg {
  
    background-image: url(<?php echo e(asset('public/uploads/banner/loginbg.jpg')); ?>);
    background-repeat: no-repeat;
    background-size: cover;

} 


.form_field input, .form_field textarea {
    background-color: rgba(0, 0, 0, 0);
    border-bottom: 1px solid #6d6d81;
    border-left: 0;
    border-right: 0;
    border-top: 0;
    border-radius: 0;
    color: #7a7a7a!important;
    padding: 10px 0;
}
</style>


<style type="text/css" media="screen">
   .authorize_box {
    background-color: #fff;
    border-radius: 10px;
    box-shadow: 0 5px 30px rgba(0, 0, 0, 0.1);
    margin: 0 auto;
    max-width: 550px;
    padding: 45px 50px;
}
.select2-container .select2-selection--single {
    box-sizing: border-box;
    cursor: pointer;
    display: block;
    height: 37px!important;
    user-select: none;
    -webkit-user-select: none;
}
</style>
<style>
  .section_breadcrumb {
    padding: 0px 0 88px!important;
}
.banner_text{
  display: none!important;
}
.blue_light_bg{
  height: 120px;
  padding: 5px 0px;
}
</style>

  <style>
       .footer-area {
    background: #000;
    color: #fff;
}

.footer-area .single-footer-widget ul li a {
    transition: all 300ms linear 0s;
    color: #fff;
}

.header_area .main_menu {
    background: #ff5b15;
}

.top_menu {
    background: #ff5b15;
    height: 30px;
    line-height: 16px;
    color: #fff;
}
.top_menu .right_side li a {
    font-size: 11px;
    color: #fff;
    display: inline-block;
    border-right: 1px solid #fff;
    transition: all 300ms linear 0s;
    text-transform: uppercase;
    padding: 0px 19px;
}

.text-light {
    color: #fff;
}


.header_area .navbar .nav .nav-item .nav-link {
    font: 400 14px/77px "Roboto",sans-serif;
    text-transform: uppercase;
    color: #fff;
    padding: 0px;
    display: inline-block;
    
}

span.error, .text-danger {
    color: red;
}

.form-contact .form-control {
    border: 1px solid #ff5b15;
    border-radius: 5px;
    height: 48px;
    padding-left: 18px;
    font-size: 13px;
    background: transparent;
}

.contact-info__icon i, .contact-info__icon span {
    color: #ff5b15;
    font-size: 27px;
}

.main_btn {
    display: inline-block;
    background: #ff5b15;
    padding: 0px 32px;
    letter-spacing: 0.25px;
    color: #fff;
    font-family: "Roboto",sans-serif;
    font-size: 12px;
    font-weight: 500;
    line-height: 44px;
    outline: none !important;
    box-shadow: none !important;
    text-align: center;
    border: 1px solid #ff5b15;
    cursor: pointer;
    text-transform: uppercase;
    transition: all 300ms linear 0s;
    border-radius: 5px;
}

.content-bg {
    background: #dddddd7d;
    padding: 15px 11px;
}



.header_area .navbar {
    background: #ff5b15;
}


.website-logo{
    width: 30%;
}

      </style>
 <link href="<?php echo e(asset('public/web_assets/toastr/toastr.css')); ?>" rel="stylesheet" type="text/css" />

 <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />


</head>
<body <?php if(request()->path()=='/'): ?> class="v_light_purple" data-spy="scroll" data-offset="110" <?php endif; ?>>


<!-- START LOADER -->
<div id="loader-wrapper">
    <div id="loading-center-absolute">
        <div class="object" id="object_four"></div>
        <div class="object" id="object_three"></div>
        <div class="object" id="object_two"></div>
        <div class="object" id="object_one"></div>
    </div>
    <div class="loader-section section-left"></div>
    <div class="loader-section section-right"></div>
</div>
<!-- END LOADER --> 



<?php /**PATH /home/dsvinfos/public_html/the_era/resources/views/layouts/front/auth_header.blade.php ENDPATH**/ ?>