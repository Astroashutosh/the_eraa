  <div class="navbar-bg"></div>
      <nav class="navbar navbar-expand-lg main-navbar sticky">
        <div class="form-inline me-auto">
          <ul class="navbar-nav mr-3">
            <li><a href="#" data-bs-toggle="sidebar" class="nav-link nav-enable-link nav-link-lg
                  collapse-btn"> <i data-feather="menu"></i></a></li>
           
                    
            <?php if(Session::has('isAdminPreview')): ?> 
            
            <li> <form  method='post' action="<?php echo e(route('back_to_admin_dashboard')); ?>">  <?php echo csrf_field(); ?> <button class='btn btn-success' style='background-color:orange !important; border-radius:3px !important;'>Back to Admin Dashboard</button></form></li>
            <?php else: ?>
            <!-- <li> <label class="text_light">Connected Wallet :  <span class='header_wallet_address'> </span> </label> &nbsp;&nbsp;<strong class="package-text"></li>
             -->
            <?php endif; ?>
            
              
          </ul>
        </div>
        <ul class="navbar-nav navbar-right">
         
    
    
         
          <li class="dropdown"><a href="#" data-bs-toggle="dropdown"
              class="nav-link dropdown-toggle nav-link-lg nav-link-user"> <img alt="image" src="<?php echo e(my_profile_photo()); ?>"
                class="user-img-radious-style"> <span class="d-sm-none d-lg-inline-block"></span></a>
            <div class="dropdown-menu dropdown-menu-right pullDown">
              <div class="dropdown-title"></div>
              <a href="<?php echo e(url('/profile')); ?>" class="dropdown-item has-icon"> <i class="far
                    fa-user"></i> Profile
              </a> 

              <div class="dropdown-divider"></div>
              <a href="" class="dropdown-item has-icon text-danger adminNotAllowedinPreview" onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();"> <i class="fas fa-sign-out-alt"></i>
                Logout
              </a>
               <form id="logout-form" action="<?php echo e(route('logout')); ?>" method="POST" class="d-none">
                                                       <?php echo csrf_field(); ?>
                   </form>     
            </div>
          </li>
        </ul>
      </nav>

      <?php /**PATH E:\xampp\htdocs\my_projects\the_eraa\resources\views/layouts/user/top.blade.php ENDPATH**/ ?>