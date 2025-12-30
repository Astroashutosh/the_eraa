<meta charset="UTF-8">
  
  <meta content="width=device-width, initial-scale=1, maximum-scale=1" name="viewport">
 
  <title>Member <?php echo $__env->yieldContent('title'); ?></title>
   <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
  <!-- General CSS Files -->
  <link rel="stylesheet" href="<?php echo asset('public/assets/css/app.min.css'); ?>">
  <!-- Template CSS -->
  <link rel="stylesheet" href="<?php echo asset('public/assets/bundles/prism/prism.css'); ?>">
  <link rel="stylesheet" href="<?php echo asset('public/assets/bundles/bootstrap-daterangepicker/daterangepicker.css'); ?>">
  <link rel="stylesheet" href="<?php echo asset('public/assets/bundles/bootstrap-colorpicker/dist/css/bootstrap-colorpicker.min.css'); ?>">
  <link rel="stylesheet" href="<?php echo asset('public/assets/bundles/select2/dist/css/select2.min.css'); ?>">
  <link rel="stylesheet" href="<?php echo asset('public/assets/bundles/jquery-selectric/selectric.css'); ?>">
  <link rel="stylesheet" href="<?php echo asset('public/assets/bundles/bootstrap-timepicker/css/bootstrap-timepicker.min.css'); ?>">
  <link rel="stylesheet" href="<?php echo asset('public/assets/bundles/bootstrap-tagsinput/dist/bootstrap-tagsinput.css'); ?>">
  <!-- Template CSS -->
   <link rel="stylesheet" href="<?php echo asset('public/assets/bundles/datatables/datatables.min.css'); ?>">
  <link rel="stylesheet" href="<?php echo asset('public/assets/bundles/datatables/DataTables-1.10.16/css/dataTables.bootstrap4.min.css'); ?>">
  <link rel="stylesheet" href="<?php echo asset('public/assets/css/style.css'); ?>">
  <link rel="stylesheet" href="<?php echo asset('public/assets/css/components.css'); ?>">
  <link rel="stylesheet" href="<?php echo asset('public/assets/bundles/jqvmap/dist/jqvmap.min.css'); ?>">
  <!-- Custom style CSS -->
  <link rel="stylesheet" href="<?php echo asset('public/assets/css/custom.css'); ?>">
  <link rel='shortcut icon' type='image/x-icon' href="<?php echo e(asset('public/uploads/logo/'.general()->icon)); ?>" />
  <link href="<?php echo e(asset('public/web_assets/sweetalert2/sweetalert2.min.css')); ?>" rel="stylesheet" type="text/css" />
  <link href="<?php echo e(asset('public/web_assets/toastr/toastr.css')); ?>" rel="stylesheet" type="text/css" />
  <script src="https://code.jquery.com/jquery-3.7.1.min.js" ></script>



<script>
    window.trx_hash_url = "https://bscscan.com/tx/";
    
</script>

  <style type="text/css" media="screen">

     @media (max-width: 1024px){
        .navbar .navbar-nav {
            flex-direction: row;
        }
        /*.package-text {
            display: none;
        }*/
    }
    ul.breadcrumb.breadcrumb-style {
    display: none;
}
    .btn {
    font-weight: 600;
    font-size: 14px!important;
    line-height: 24px;
    padding: .3rem .8rem;
    letter-spacing: .5px;
}
.error {
    color: red!important;
}
.buttons-html5 {
    padding: 1px 8px!important;
}
/*.dt-buttons.btn-group {
    top: 25px!important;
}*/
.card .card-header {
        border-bottom-color: #00e3e8 !important;

    line-height: 30px;
    -ms-grid-row-align: center;
    align-self: center;
    width: 100%;
   /* padding: 10px 25px;*/
   padding: 10px 10px 10px;
    display: flex;
    align-items: center;
}
label.text_light {
    color: white;
    font-size: 16px;
    font-weight: 700;
    padding-top: 10px;
    padding-left: 6px;
}
.mybtn {
    margin: 10px;
}


/*.main-sidebar {
 
background:linear-gradient(135deg, #328087 0%, #00393f 50%, #00444a 100%);
}
*/
    .main-sidebar {
    background: rgba(255, 255, 255, 0.08) !important; /* light transparent */
    backdrop-filter: blur(5px);
    -webkit-backdrop-filter: blur(5px);
    border-right: 1px solid rgba(255, 255, 255, 0.12);
}

    
/*.dark-sidebar:not(.sidebar-mini) .sidebar-style-2 .sidebar-menu>li.active ul.dropdown-menu li a  {
    background-color: #00444a !important;

}
*/
    
  .dark-sidebar:not(.sidebar-mini) .sidebar-style-2 .sidebar-menu > li.active ul.dropdown-menu li a {
             background:#163142;
      backdrop-filter: blur(1px);
    -webkit-backdrop-filter: blur(1px);
    border-right: 1px solid rgba(255, 255, 255, 0.08); 

}

    
/*.dark-sidebar .main-sidebar .sidebar-brand {
  
 background: linear-gradient(135deg, #328087 0%, #00393f 50%, #00444a 100%)
  
}*/

 /* .navbar {
    background-color: #09182c!important;
    box-shadow: 15px 9px 25px 0 rgba(0,0,0,.1);
} */

 .navbar .nav-link .feather {
    color: #000!important;
}


.text-info, .text-info-all *, .text-info-all *:before, .text-info-all *:after {
    color: #3abaf4 !important;
    font-family: sans-serif;
    font-weight: 800;
}

.ctable  td,.ctable th {
   
    font-weight: 800;
    font-size: 15px;
}
a.nav-link {
    font-size: 14px;
}
.theme-white .nav-tabs .nav-item .nav-link {
    color: #ff5b15;
    font-size: 16px;
    font-weight: 600;
}
.py-4 span {
    color: #fff;
    font-size: 15px;
    font-weight: 700;
}

span.float-right.text-muted {
    color: #00e3e8 !important;
}

.form-group .control-label, .form-group>label, label.txtlbl {

    font-size: 15px;
    font-weight: 600;
}

/*.font-16 {
    font-size: 16px !important;
}*/
    
.span {
    font-size: 14px;
    /* color: white;  */
    font-weight: 700;
}

.author-box .author-box-job {
    font-weight: 600;
    letter-spacing: .5px;
    font-size: 14px;
    color: #ff5b15;
}
  </style>
<?php echo $__env->yieldContent('style'); ?>
  <?php /**PATH E:\xampp\htdocs\my_projects\the_eraa\resources\views/layouts/user/header.blade.php ENDPATH**/ ?>