 <section class="sidebar position-relative"> 
        <div class="multinav">
          <div class="multinav-scroll" style="height: 100%;">   
              <!-- sidebar menu-->
              <ul class="sidebar-menu" data-widget="tree">
                <li class="<?php if( request()->path() == 'admin/home'): ?> active   <?php endif; ?>">
                  <a href="<?php echo e(url('admin/home')); ?>">
                    <i data-feather="monitor"></i>
                    <span>Dashboard</span>
                  </a>
                </li>
               
      
                 <li class="treeview <?php if( request()->path() == 'admin/members' || request()->path() == 'admin/franchise-list'  || request()->path() == 'admin/inactive-members' ): ?> active menu-open  <?php endif; ?>">
                  <a href="#">
                    <i data-feather="users"></i>
                    <span>User list </span>
                    <span class="pull-right-container">
                      <i class="fa fa-angle-right pull-right"></i>
                    </span>
                  </a>
                  <ul class="treeview-menu">
                    <li class="<?php if( request()->path() == 'admin/members' ): ?> active <?php endif; ?>"><a href="<?php echo e(url('admin/members')); ?>"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>All user
 </a></li>
                <li class="<?php if(request()->path() == 'admin/kyc/requests' ): ?> active <?php endif; ?>"><a href="<?php echo e(url('admin/kyc/requests')); ?>"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>User Verifications </a></li>   
                    <!-- <li class="<?php if(request()->path() == 'admin/inactive-members' ): ?> active <?php endif; ?>"><a href="<?php echo e(url('admin/inactive-members')); ?>"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Inactive Members </a></li>  -->
                  
                  </ul>
                </li>


<!-- Controls start -->

<li  class="treeview <?php if( request()->path() == 'admin/withdraw/requests' || request()->path() == 'admin/withdraw/log' || request()->path() == 'admin/cron-jobs' ||  request()->path() == 'admin/upgrade_user_package' ): ?>   active menu-open  <?php endif; ?>">
                  <a href="#">
                    <i data-feather="grid"></i>
                    <span>Controls </span>
                    <span class="pull-right-container">
                      <i class="fa fa-angle-right pull-right"></i>
                    </span>
                  </a>
                  <ul class="treeview-menu">
                  
                    <li class="<?php if( request()->path() == 'admin/cron-jobs' ): ?> active  <?php endif; ?>">  <a href="<?php echo e(url('admin/cron-jobs')); ?>"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i> Cron Jobs</a></li>
                    <li class="<?php if( request()->path() == 'admin/upgrade_user_package'): ?> active   <?php endif; ?>">
                    <a href="<?php echo e(url('admin/upgrade_user_package')); ?>"> 
                      <i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>
                     <span>Activate Package</span>
                    </a>
                </li>
                <li class="<?php if( request()->path() == 'admin/upgrade_package_by_admin_history'): ?> active   <?php endif; ?>">
                  <a href="<?php echo e(url('admin/upgrade_package_by_admin_history')); ?>">
                    <i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>
                    <span>Activation History</span>
                  </a>
                </li>
                  </ul>
  </li>

<!-- Controls end -->



<!-- packages start -->

  <li class="treeview <?php if( request()->path() == 'admin/categories' || request()->path() == 'admin/products' || request()->path() == 'admin/minting/packages' || request()->path() == 'admin/add-package'   ): ?> active menu-open  <?php endif; ?>">
                  <a href="#">
                    <i data-feather="pie-chart"></i>
                    <span>Store </span>
                    <span class="pull-right-container">
                      <i class="fa fa-angle-right pull-right"></i>
                    </span>
                  </a>
                  <ul class="treeview-menu">
                  

                   <li class="<?php if( request()->path() == 'admin/minting/packages' || request()->path() == 'admin/add-package'  ): ?> active  <?php endif; ?>"><a href="<?php echo e(url('admin/minting/packages')); ?>"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i> Packages 
</a></li> 
                
               
                
 <!-- <li class="<?php if( request()->path() == 'admin/transaction/pin'  ): ?> active  <?php endif; ?>"><a href="<?php echo e(url('admin/transaction/pin')); ?>"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Generate Pin</a></li> -->
                    <!-- <li class="<?php if( request()->path() == 'admin/pin/requests' ): ?> active  <?php endif; ?>"><a href="<?php echo e(url('admin/pin/requests')); ?>"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>  Pin Requests </a></li> -->
                 
                   <!-- <li class="<?php if( request()->path() == 'admin/my-used-pin' ): ?> active  <?php endif; ?>"><a href="<?php echo e(url('admin/my-used-pin')); ?>"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i> Used Pins</a></li> -->


                   

                  </ul>
                </li>

<!-- packages end -->

<!-- Withdrawl start -->

 <li  class="treeview <?php if( request()->path() == 'admin/withdraw/requests' || request()->path() == 'admin/withdraw/log'  ): ?> active menu-open  <?php endif; ?>">
                  <a href="#">
                    <i data-feather="grid"></i>
                    <span>Withdrawals</span>
                    <span class="pull-right-container">
                      <i class="fa fa-angle-right pull-right"></i>
                    </span>
                  </a>
                  <ul class="treeview-menu">
                    <li class="<?php if( request()->path() == 'admin/withdraw/requests'): ?> active   <?php endif; ?>"><a href="<?php echo e(url('admin/withdraw/requests')); ?>"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Pending Requests</a></li>
                     <li  class=" <?php if( request()->path() == 'admin/withdraw/log'): ?> active <?php endif; ?>"><a href="<?php echo e(url('admin/withdraw/log')); ?>"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Withdrawal history </a></li>
                  </ul>
                </li>

              <!-- Withdrawl end -->
              
                
             
              
              

              

               

              
               
               
                 
                <li  class="treeview <?php if( request()->path() == 'admin/kyc/requests' || request()->path() == 'admin/kyc/log'  ): ?> active menu-open  <?php endif; ?>">
                  <a href="#">
                    <i data-feather="droplet"></i>
                    <span>KYC</span>
                    <span class="pull-right-container">
                      <i class="fa fa-angle-right pull-right"></i>
                    </span>
                  </a>
                  <ul class="treeview-menu">
                    <li class="<?php if( request()->path() == 'admin/kyc/requests'): ?> active   <?php endif; ?>"><a href="<?php echo e(url('admin/kyc/requests')); ?>"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i> KYC Requests</a></li>
                    <li class="<?php if( request()->path() == 'admin/kyc/requests/log'): ?> active   <?php endif; ?>"><a href="<?php echo e(url('admin/kyc/requests/log')); ?>"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i> KYC Log</a></li>
                  </ul>
                </li>

            
              
            

                   
                
                
              
               
              
                  <!--  <li class="<?php if( request()->path() == 'admin/supports'): ?> active   <?php endif; ?>">
                  <a href="<?php echo e(url('admin/supports')); ?>">
                    <i data-feather="sliders"></i>
                    <span>Support</span>
                  </a>
                </li> -->
               
                 <li class="treeview <?php if( request()->path() == 'admin/transactions' || request()->path() == 'admin/level-income'  || request()->path() == 'referral-income' || request()->path() == 'admin/mile_stone' || request()->path() == 'admin/daily_passive' || request()->path() == 'admin/autopool-report'   || request()->path() == 'admin/roi-bonus' || request()->path() == 'admin/binary-bonus'  || request()->path() == 'admin/reward-report' || request()->path() == 'admin/coin-payments' || request()->path() == 'admin/daily-business-report' || request()->path() == 'admin/country-business-report' ): ?> active menu-open  <?php endif; ?>">
                  <a href="#">
                    <i data-feather="bar-chart-2"></i>
                    <span>Income Reports</span>
                    <span class="pull-right-container">
                      <i class="fa fa-angle-right pull-right"></i>
                    </span>
                  </a>
                  <ul class="treeview-menu">
                                             <li  class=" <?php if( request()->path() == 'admin/referral-commission'   ): ?> active <?php endif; ?>"><a href="<?php echo e(url('admin/referral-commission')); ?>"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Referral Bonus</a></li>
               
                
                      <li  class=" <?php if( request()->path() == 'admin/mataching-bonus-report'): ?> active <?php endif; ?>"><a href="<?php echo e(url('admin/mataching-bonus-report')); ?>"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Binary Bonus</a></li>
                 
                  <li  class=" <?php if( request()->path() == 'admin/roi-bonus'): ?> active <?php endif; ?>"><a href="<?php echo e(url('admin/roi-bonus')); ?>"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Roi Reward</a></li>


<!--  Mile stone -->


<li  class=" <?php if( request()->path() == 'admin/mile_stone'): ?> active <?php endif; ?>"><a href="<?php echo e(url('admin/mile_stone')); ?>"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Milestone Bonus</a></li>







                    
                    
                       <li  class=" <?php if( request()->path() == 'admin/transactions'   ): ?> active <?php endif; ?>"><a href="<?php echo e(url('admin/transactions')); ?>"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Transactions</a></li>
                    
                     
                     
                  </ul>
                </li> 
               <li class="treeview <?php if( request()->path() == 'admin/general-settings' || request()->path() == 'admin/charge-setting' || request()->path() == 'admin/smtp-setting' || request()->path() == 'admin/level-commission' || request()->path() == 'admin/gateway-setting'   || request()->path() == 'admin/rank-setting' || request()->path() == 'admin/token-settings' || request()->path() == 'admin/pair-bonus-setting'): ?> active menu-open  <?php endif; ?>">
                  <a href="#">
                    <i data-feather="settings"></i>
                    <span>Settings</span>
                    <span class="pull-right-container">
                      <i class="fa fa-angle-right pull-right"></i>
                    </span>
                  </a>                  
                  <ul class="treeview-menu"> 
                  <li class=" <?php if( request()->path() == 'admin/general-settings'   ): ?> active <?php endif; ?>">
                        <a href="<?php echo e(url('admin/general-settings')); ?>">
                            <i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>General Setting
                        </a>
                    </li>  
                       
                   <li class=" <?php if( request()->path() == 'admin/charge-setting'   ): ?> active <?php endif; ?>"><a href="<?php echo e(url('admin/charge-setting')); ?>"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Charge & Commission</a></li>

        

                 

                      


                  
             
                    <li class=" <?php if( request()->path() == 'admin/smtp-setting'   ): ?> active <?php endif; ?>">
                        <a href="<?php echo e(url('admin/smtp-setting')); ?>">
                            <i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>SMTP Setting
                        </a>
                    </li> 
                    

                  



                  </ul>
                </li>
          
                 <li class="treeview <?php if(request()->path() == 'admin/email-template' || request()->path() == 'privacy-policy-setting' || request()->path() == 'terms-and-conditions' || request()->path() == 'admin/welcome-template' ): ?> active menu-open  <?php endif; ?>">
                        <a href="#">
                           <i data-feather="settings"></i>CMS
                            <span class="pull-right-container">
                                <i class="fa fa-angle-right pull-right"></i>
                            </span>
                        </a>
                        <ul class="treeview-menu">
                        
                            <li class=" <?php if( request()->path() == 'admin/welcome-template'   ): ?> active <?php endif; ?>"><a href="<?php echo e(url('admin/welcome-template')); ?>"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Front content</a></li>
                        </ul>
                    </li> 

                
              


     

                  

               






                
                <li >
                  <a href="" onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                    <i data-feather="lock"></i>
                    <span>Logout</span>
                  </a>    
                  </li>  
              </ul>
              <div class="sidebar-widgets">
                <!-- <div class="mx-25 mb-30 p-30 text-center bg-primary-light rounded5">
                    <img src="<?php echo e(asset('public/images/trophy.png')); ?>" alt="">
                    <h4 class="my-3 fw-500 text-uppercase text-primary">Start Trading</h4>
                    <span class="fs-12 d-block mb-3 text-black-50">Offering discounts for better online a store can loyalty weapon into driving</span>
                    <button type="button" class="waves-effect waves-light btn btn-sm btn-primary mb-5">Invest Now</button>
                </div> 
                <div class="copyright text-center m-25">
                    <p><strong class="d-block"> Admin Dashboard</strong> © 2022 All Rights Reserved</p>
                </div>-->
              </div>
          </div>
        </div>
    </section>
                    <!-- <li>
                          <a  href="<?php echo e(route('logout')); ?>"
                                       onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                            <i class="material-icons1 fa fa-power-off"></i>
                            <span class="nav-label">Logout</span>
                        </a>
                    </li>
            --><?php /**PATH C:\xampp\htdocs\rehan\EMIRROI\resources\views/layouts/admin/sidebar.blade.php ENDPATH**/ ?>