 st     <!-- Top Bar -->
<style>
.dark-logo445 img {
	width: 82px;
	height: 80px;
}</style>
  <div class=" dark-skin">
  <header class="main-header" style="background: #172b4c!important">
    <div class="d-flex align-items-center logo-box justify-content-start">  
        <!-- Logo -->
        <a href="<?php echo e(url('/')); ?>" class="logo">
          <!-- logo-->
          <div class="logo-mini w-30">
             <!--  <span class="light-logo"><img src="<?php echo e(asset('public/images/logo-letter.png')); ?>" alt="logo"></span>-->
              <span class="dark-logo"><img src="<?php echo e(asset('public/uploads/logo/'.general()->logo)); ?>" alt="logo"></span> 
          </div>
          <div class="logo-lg">
              <span class="light-logo"><img src="<?php echo e(asset('public/uploads/logo/'.general()->logo)); ?>" style="height: 100px"  alt="logo"></span>
              <span class="dark-logo"><img src="<?php echo e(asset('public/uploads/logo/'.general()->logo)); ?>"  style="height: 100px" alt="logo"></span>
          </div>
        </a>    
    </div>  
    <!-- Header Navbar -->
    <nav class="navbar navbar-static-top">
      <!-- Sidebar toggle button-->
      <div class="app-menu">
        <ul class="header-megamenu nav">
           <li class="btn-group nav-item">
                <a href="#" class="waves-effect waves-light nav-link push-btn btn-primary-light" data-toggle="push-menu" role="button">
                    <i data-feather="align-left"></i>
                </a>
            </li>
           
        </ul> 
      </div>
        
      <div class="navbar-custom-menu r-side">
        <ul class="nav navbar-nav">    
        
            <li class="btn-group nav-item d-lg-inline-flex d-none">
                <a href="#" data-provide="fullscreen" class="waves-effect waves-light nav-link full-screen btn-primary-light" title="Full Screen">
                    <i data-feather="maximize"></i>
                </a>
            </li>
          <!-- Notifications -->
          
          <!-- User Account-->
          <li class="dropdown user user-menu">
            <a href="#" class="waves-effect waves-light dropdown-toggle btn-primary-light" data-bs-toggle="dropdown" title="User">
                <i data-feather="user"></i>
            </a>
            <ul class="dropdown-menu animated flipInX">
              <li class="user-body">
                 <a class="dropdown-item" href="<?php echo e(url('admin/update-profile')); ?>"><i class="ti-user text-muted me-2"></i> Profile</a>
                <!--  <a class="dropdown-item" href="#"><i class="ti-wallet text-muted me-2"></i> My Wallet</a> -->
                <!--  <a class="dropdown-item" href="<?php echo e(url('admin/general-settings')); ?>"><i class="ti-settings text-muted me-2"></i> Settings</a> -->
                 <div class="dropdown-divider"></div>
                 <a class="dropdown-item" href="javascript:void(0)" onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();"><i class="ti-lock text-muted me-2"></i> Logout</a>
                      <form id="logout-form" action="<?php echo e(route('logout')); ?>" method="POST" class="d-none">
                                                       <?php echo csrf_field(); ?>
                                                     </form>                                  
              </li>
            </ul>
          </li> 
          
          <!-- Control Sidebar Toggle Button -->
       <!--    <li>
              <a href="#" data-toggle="control-sidebar" title="Setting" class="waves-effect waves-light btn-primary-light">
                <i data-feather="settings"></i>
              </a>
          </li> -->
            
        </ul>
      </div>
    </nav>
  </header>
</div>
   
        <?php /**PATH /home/qpt05qhmbnic/public_html/backend/resources/views/layouts/admin/top.blade.php ENDPATH**/ ?>