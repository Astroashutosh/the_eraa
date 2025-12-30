<style>
  .header-logodd {
    height: 81px !important;
    width: 86px !important;
    margin-bottom: 24px;
  }
</style>
<aside id="sidebar-wrapper">
  <div class="sidebar-brand">
    <a href="<?php echo e(url('/home')); ?>"> <img alt="image" src="<?php echo e(asset('public/uploads/logo/'.general()->logo)); ?>" class="header-logo"  height="80px" /> <!-- <span
                class="logo-name">Member</span> -->
    </a>
  </div>
  
  <?php if(Auth::user()->is_franchise == 1): ?>
  <ul class="sidebar-menu">
    <!--<li class="menu-header">Main</li>-->
    <li class="dropdown <?php if( request()->path() == 'home' ): ?> active   <?php endif; ?>">
      <a href="<?php echo e(url('/home')); ?>" class="nav-link "><i
          data-feather="monitor"></i><span>Dashboard</span></a>
    </li>

    <li class="dropdown <?php if( request()->path() == 'profile'): ?> active   <?php endif; ?>">
      <a href="<?php echo e(url('profile')); ?>" class="nav-link"><i data-feather="settings"></i><span>Profile Setting</span></a>
    </li>
    <li class="dropdown <?php if( request()->path() == 'sale'): ?> active   <?php endif; ?>">
      <a href="<?php echo e(url('sale')); ?>" class="nav-link"><i data-feather="plus"></i><span>Sale Log</span></a>
    </li>

       <li class="dropdown <?php if( request()->path() == 'stake_game'   ): ?> active   <?php endif; ?>">
      <a href="<?php echo e(url('/stake_game')); ?>" class="nav-link"><i data-feather="help-circle"></i><span>Mines Game</span></a>
    </li>
    <li class="dropdown <?php if( request()->path() == 'support' || request()->path() == 'support/new' ): ?> active   <?php endif; ?>">
      <a href="<?php echo e(url('/support')); ?>" class="nav-link"><i data-feather="help-circle"></i><span>Support</span></a>
    </li>
    <li class="dropdown">
      <a href="" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="nav-link"><i data-feather="power"></i><span>Logout</span></a>
    </li>
  </ul>

  <?php else: ?>

  <ul class="sidebar-menu">
    <!--<li class="menu-header">Main</li>-->
    <li class="dropdown <?php if( request()->path() == 'home' ): ?> active   <?php endif; ?>">
      <a href="<?php echo e(url('/home')); ?>" class="nav-link"><i
          data-feather="monitor"></i><span>Dashboard</span></a>
    </li>

      
    <li class="dropdown <?php if( request()->path() == 'deposit' ): ?> active   <?php endif; ?>">
      <a href="<?php echo e(url('deposit')); ?>" class="nav-link"><i data-feather="dollar-sign"></i><span>Deposit</span></a>
    </li>
 

    

    




    
    
    
    
    
  <li class="dropdown <?php if(request()->is('pack/' . encrypt(1))): ?> active <?php endif; ?>">
    <a href="<?php echo e(route('pack.preview', encrypt(1))); ?>" class="nav-link">
        <i data-feather="upload-cloud"></i>
        <span>Upgrade Package</span>
    </a>
</li>

    
 

<!-- Active Packages start -->



<!-- Active packages end -->

    <li class="dropdown <?php if( request()->path() == 'my_level_team' || request()->path() == 'my-referrals' || request()->path() == 'my_pool_team' ||  request()->path() == 'my-binary-tree'): ?> active   <?php endif; ?>">
      <a href="#" class="menu-toggle nav-link nav-enable-link has-dropdown <?php if( request()->path() == 'my-tree' || request()->path() == 'my-referrals' || request()->path() == 'my-binary-tree' ): ?> toggled   <?php endif; ?>"><i
          data-feather="user"></i><span>My Team</span></a>
      <ul class="dropdown-menu">

     

 <li class="<?php if(request()->path() == 'my-referrals' ): ?> active   <?php endif; ?>"><a class="nav-link nav-enable-link" href="<?php echo e(url('/my-referrals')); ?>">My referrals </a></li>

    <li class="<?php if( request()->path() == 'my_level_team' ): ?> active   <?php endif; ?>"><a class="nav-link" href="<?php echo e(url('/my_level_team')); ?>">My levels 
</a></li>

 <li class="<?php if( request()->path() == 'my-binary-tree' ): ?> active   <?php endif; ?>"><a class="nav-link" href="<?php echo e(url('/my-binary-tree')); ?>" >My binary tree 
</a></li>
        
          <li class="<?php if( request()->path() == 'my_pool_team' ): ?> active   <?php endif; ?>"><a class="nav-link" href="<?php echo e(url('/my_pool_team')); ?>">My pool team 
</a></li>
        
        
      </a>
    </li>

   
  </ul>
  </li>


<!-- Income Report Start -->



<li class="dropdown <?php if( request()->path() == 'referral-income' || request()->path() == 'rankand_reward' || request()->path() == 'globalpool-report' || request()->path() == 'level-income' || request()->path() == 'transactions'  || request()->path() == 'roi-report' || request()->path() == 'income-summary' || request()->path() == 'reward-report' || request()->path() == 'binary-income' ): ?> || request()->path() == 'pairing-bonus'|| request()->path() == 'matching-bonus'
            || request()->path() == '')  active   <?php endif; ?>">
    <a href="#" class="menu-toggle nav-link has-dropdown <?php if( request()->path() == 'referral-income' || request()->path() == 'level-income' || request()->path() == 'transactions'   || request()->path() == 'income-summary'  || request()->path() == 'reward-report'  || request()->path() == 'binary-income'): ?> || request()->path() == 'pairing-bonus') || request()->path() == 'matching-bonus') || request()->path() == 'globalpool-report' || request()->path() == 'daily_passive' || request()->path() == 'globalpool-report')  toggled   <?php endif; ?>"><i data-feather="bar-chart"></i><span> Reports</span></a>

    <ul class="dropdown-menu">
  
      <li class=" <?php if( request()->path() == 'referral-income' ): ?> active   <?php endif; ?>"><a class="nav-link" href="<?php echo e(url('/referral-income')); ?>">Direct Income</a></li>
   
     <li class=" <?php if(request()->path() == 'binary-income'): ?> active   <?php endif; ?>"><a class="nav-link" href="<?php echo e(url('/binary-income')); ?>" >Binary Income </a>  

<li class=" <?php if( request()->path() == 'level-income'   ): ?> active <?php endif; ?>"><a  class='nav-link' href="<?php echo e(url('/level-income')); ?>">Level Income 
</a></li>

    <li class=" <?php if( request()->path() == 'globalpool-report' ): ?> active   <?php endif; ?>"><a class="nav-link" href="<?php echo e(url('/globalpool-report')); ?>">Global Pool Income </a></li>

  <li class=" <?php if( request()->path() == 'roi-report' ): ?> active   <?php endif; ?>"><a class="nav-link" href="<?php echo e(url('/roi-report')); ?>">ROI Income </a></li>


     <li class=" <?php if( request()->path() == 'rankand_reward' ): ?> active   <?php endif; ?>"><a class="nav-link" href="<?php echo e(url('/rankand_reward')); ?>">Leadership Program</a></li>

  
     
  </li>

 
  <li class=" <?php if(request()->path() == 'transactions'): ?> active   <?php endif; ?>"><a class="nav-link" href="<?php echo e(url('/transactions')); ?>">Transactions</a></li>

  




  </ul>
  </li>


<!-- Income Report End  -->

  


<!-- Wallets start -->

 

<!-- Wallets end -->


<!-- Transfer funds start -->


<!-- transfer funds end -->


<!-- Validators start -->

 
<!-- Validators end -->


  <li class="dropdown <?php if( request()->path() == 'withdraw-request' || request()->path() == 'withdraw-log'  ): ?> active   <?php endif; ?>">
    <a href="#" class="menu-toggle nav-link has-dropdown  <?php if( request()->path() == 'withdraw-request' || request()->path() == 'withdraw-log' ): ?> toggled   <?php endif; ?>"><i
        data-feather="briefcase"></i><span>Withdrawal fund</span></a>
    <ul class="dropdown-menu">

      <li class=" <?php if( request()->path() == 'withdraw-request'): ?> active   <?php endif; ?>"><a class="nav-link" href="<?php echo e(url('/withdraw-request')); ?>">Withdrawal 
</a></li>

      <li class=" <?php if(request()->path() == 'withdraw-log' ): ?> active   <?php endif; ?>"><a class="nav-link" href="<?php echo e(url('/withdraw-log')); ?>">History</a></li>
    </ul>
  </li>

<?php if(Auth::user()->validator_status==1): ?>
   <li class="dropdown <?php if( request()->path() == 'allowance'  ): ?> active   <?php endif; ?>">
    <a href="<?php echo e(url('/allowance')); ?>" class="nav-link"><i data-feather="upload-cloud"></i><span>Allowance</span></a>
  </li>
<?php endif; ?>


  




  


    <li class="dropdown <?php if( request()->path() == 'stake'   ): ?> active   <?php endif; ?>">
      <a href="<?php echo e(url('/stake')); ?>" class="nav-link"><i data-feather="aperture"></i><span>Mines Game</span></a>
    </li>

  <li class="dropdown <?php if( request()->path() == 'support' || request()->path() == 'support/new' ): ?> active   <?php endif; ?>">
    <a href="<?php echo e(url('/support')); ?>" class="nav-link"><i data-feather="help-circle"></i><span>Support</span></a>
  </li>







  


 <!--  <li class="dropdown <?php if( request()->path() == 'change-password'): ?> active   <?php endif; ?>">
    <a href="<?php echo e(url('/change-password')); ?>" class="nav-link"><i data-feather="settings"></i><span>Change Password</span></a>
  </li> -->



  
  <li class="dropdown adminNotAllowedinPreview">
    <a href="" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="nav-link nav-enable-link"><i data-feather="power"></i><span>Logout </span></a>
  </li>
  </ul>
  <?php endif; ?>
</aside>


<script>
  // document.querySelectorAll('.nav-link:not(.nav-enable-link)').forEach(function(link) {
  //   link.href = '#'; 
  // });
</script>
<!-- <script>
  document.addEventListener("DOMContentLoaded", function () {
      const navLinks = document.querySelectorAll(".nav-link:not(.nav-enable-link)");
    navLinks.forEach(link => {
      link.classList.add("disabled");                 // Add disabled class
      link.style.pointerEvents = "none";              // Disable clicks
      link.innerHTML = ' <span class="coming-soon">(Coming Soon)</span>'; // Add text
    });
  });
</script> --><?php /**PATH E:\xampp\htdocs\my_projects\the_eraa\resources\views/layouts/user/sidebar.blade.php ENDPATH**/ ?>