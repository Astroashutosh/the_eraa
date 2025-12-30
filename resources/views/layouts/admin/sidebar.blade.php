 <section class="sidebar position-relative"> 
        <div class="multinav">
          <div class="multinav-scroll" style="height: 100%;">   
              <!-- sidebar menu-->
              <ul class="sidebar-menu" data-widget="tree">
                <li class="@if( request()->path() == 'admin/home') active   @endif">
                  <a href="{{url('admin/home')}}">
                    <i data-feather="monitor"></i>
                    <span>Dashboard</span>
                  </a>
                </li>
               
      {{--   <li class="@if( request()->path() == 'admin/cron-jobs') active   @endif">
                  <a href="{{url('admin/cron-jobs')}}">
                    <i data-feather="monitor"></i>
                    <span>Cron Jobs</span>
                  </a>
                </li>
                --}}
                 <li class="treeview @if( request()->path() == 'admin/members' || request()->path() == 'admin/franchise-list'  || request()->path() == 'admin/inactive-members' ) active menu-open  @endif">
                  <a href="#">
                    <i data-feather="users"></i>
                    <span>User list </span>
                    <span class="pull-right-container">
                      <i class="fa fa-angle-right pull-right"></i>
                    </span>
                  </a>
                  <ul class="treeview-menu">
                    <li class="@if( request()->path() == 'admin/members' ) active @endif"><a href="{{url('admin/members')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>All user
 </a></li>
               {{--  <li class="@if(request()->path() == 'admin/kyc/requests' ) active @endif"><a href="{{url('admin/kyc/requests')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>User Verifications </a></li>    --}}
                    <!-- <li class="@if(request()->path() == 'admin/inactive-members' ) active @endif"><a href="{{url('admin/inactive-members')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Inactive Members </a></li>  -->
                  {{-- 

                  <li class="@if( request()->path() == 'admin/franchise-list' ) active @endif"><a href="{{url('admin/franchise-list')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Franchise List </a></li>


                   <li class="@if(request()->path() == 'admin/minting-investment' ) active @endif"><a href="{{url('admin/minting-investment')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>User Activations </a></li>  
                   
                      <li class="@if( request()->path() == 'admin/ban-members') active @endif"><a href="{{url('admin/ban-members')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Ban Members </a></li>
                      <li class="@if(request()->path() == 'admin/direct-highest-members' ) active @endif"><a href="{{url('admin/direct-highest-members')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Top Leader </a></li>  --}}
                  </ul>
                </li>


<!-- Controls start -->

<li  class="treeview @if( request()->path() == 'admin/withdraw/requests' || request()->path() == 'admin/withdraw/log' || request()->path() == 'admin/cron-jobs' ||  request()->path() == 'admin/upgrade_user_package' )   active menu-open  @endif">
                  <a href="#">
                    <i data-feather="grid"></i>
                    <span>Controls </span>
                    <span class="pull-right-container">
                      <i class="fa fa-angle-right pull-right"></i>
                    </span>
                  </a>
                  <ul class="treeview-menu">
                  {{--
                   <li class="@if( request()->path() == 'admin/transaction/pin'  ) active  @endif"><a href="{{url('admin/transaction/pin')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Generate pin & discard pin</a></li>
                    <li class="@if( request()->path() == 'admin/my-used-pin' ) active  @endif"><a href="{{url('admin/my-used-pin')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i> Used Pins</a></li>
                    <li class="@if( request()->path() == 'admin/make_validator' ) active  @endif">  <a href="{{url('admin/make_validator')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Validators</a></li>
                     <li class="@if( request()->path() == 'admin/upgrade_user_package' ) active  @endif">  <a href="{{url('admin/upgrade_user_package')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Activate Package</a></li>
                      <li class="@if( request()->path() == 'admin/upgrade_package_by_admin_history' ) active  @endif">  <a href="{{url('admin/upgrade_package_by_admin_history')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Activate Package History</a></li>
                      <li class="@if( request()->path() == 'admin/add_virtual_business' ) active  @endif">  <a href="{{url('admin/add_virtual_business')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Add Virtual Business</a></li>
                  --}}
                    <li class="@if( request()->path() == 'admin/cron-jobs' ) active  @endif">  <a href="{{url('admin/cron-jobs')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i> Cron Jobs</a></li>
                 {{--    <li class="@if( request()->path() == 'admin/upgrade_user_package') active   @endif">
                    <a href="{{url('admin/upgrade_user_package')}}"> 
                      <i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>
                     <span>Activate Package</span>
                    </a>
                </li>
                <li class="@if( request()->path() == 'admin/upgrade_package_by_admin_history') active   @endif">
                  <a href="{{url('admin/upgrade_package_by_admin_history')}}">
                    <i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>
                    <span>Activation History</span>
                  </a>
                </li>--}} 
                  </ul>
  </li>

<!-- Controls end -->



<!-- packages start -->

  <!-- <li class="treeview @if( request()->path() == 'admin/categories' || request()->path() == 'admin/products' || request()->path() == 'admin/minting/packages' || request()->path() == 'admin/add-package'   ) active menu-open  @endif">
                  <a href="#">
                    <i data-feather="pie-chart"></i>
                    <span>Store </span>
                    <span class="pull-right-container">
                      <i class="fa fa-angle-right pull-right"></i>
                    </span>
                  </a>
                  <ul class="treeview-menu"> -->
                  {{--  <li class="@if( request()->path() == 'admin/categories'  ) active  @endif"><a href="{{url('admin/categories')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Categories</a></li>
                    <li class="@if( request()->path() == 'admin/products'  ) active  @endif"><a href="{{url('admin/products')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Products</a></li>
                    --}}
<!-- 
                   <li class="@if( request()->path() == 'admin/minting/packages' || request()->path() == 'admin/add-package'  ) active  @endif"><a href="{{url('admin/minting/packages')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i> Packages 
</a></li>  -->
                
               {{--    <li class="@if( request()->path() == 'round_list' || request()->path() == 'admin/add_round'  ) active  @endif"><a href="{{url('admin/round_list')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i> Pre sale rounds </a></li> --}}
                
 <!-- <li class="@if( request()->path() == 'admin/transaction/pin'  ) active  @endif"><a href="{{url('admin/transaction/pin')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Generate Pin</a></li> -->
                    <!-- <li class="@if( request()->path() == 'admin/pin/requests' ) active  @endif"><a href="{{url('admin/pin/requests')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>  Pin Requests </a></li> -->
                 {{--   <li class="@if( request()->path() == 'admin/transferred/pin' ) active  @endif"><a href="{{url('admin/transferred/pin')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i> Transfer Pins</a></li>--}}
                   <!-- <li class="@if( request()->path() == 'admin/my-used-pin' ) active  @endif"><a href="{{url('admin/my-used-pin')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i> Used Pins</a></li> -->


                   {{-- <li class="@if( request()->path() == 'admin/investment_package_list' || request()->path() == 'admin/investment_package_list'  ) active  @endif"><a href="{{url('admin/investment_package_list')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Investment  Packages</a></li> --}}

                  <!-- </ul>
                </li>  -->

<!-- packages end -->

<!-- Withdrawl start -->

 <li  class="treeview @if( request()->path() == 'admin/withdraw/requests' || request()->path() == 'admin/withdraw/log'  ) active menu-open  @endif">
                  <a href="#">
                    <i data-feather="grid"></i>
                    <span>Withdrawals</span>
                    <span class="pull-right-container">
                      <i class="fa fa-angle-right pull-right"></i>
                    </span>
                  </a>
                  <ul class="treeview-menu">
                    <li class="@if( request()->path() == 'admin/withdraw/requests') active   @endif"><a href="{{url('admin/withdraw/requests')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Pending Requests</a></li>
                     <li  class=" @if( request()->path() == 'admin/withdraw/log') active @endif"><a href="{{url('admin/withdraw/log')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Withdrawal history </a></li>
                  </ul>
                </li>

              <!-- Withdrawl end -->
              {{--  <li class="@if( request()->path() == '/admin/user/tree/company') active   @endif">
                  <a href="{{url('/admin/user/tree/company')}}">
                    <i class="fa fa-sitemap" style="margin-right:0px"></i><span> Unilevel Tree View</span>
                  </a>
                </li>

                --}}
                
             {{--  <li class="@if( request()->path() == '/admin/user/binary_tree/company') active   @endif">
                  <a href="{{url('/admin/user/binary_tree/company')}}">
                    <i class="fa fa-sitemap" style="margin-right:0px"></i><span>Binary Tree View</span>
                  </a>
                </li> --}}
              
              

              
{{--
           <li class="treeview @if( request()->path() == 'admin/transaction/pin' || request()->path() == 'admin/transferred/pin' || request()->path() == 'admin/pin/requests' || request()->path() == 'admin/my-used-pin'  ) active menu-open  @endif">
                  <a href="#">
                    <i data-feather="pie-chart"></i>
                    <span>Package Pins</span>
                    <span class="pull-right-container">
                      <i class="fa fa-angle-right pull-right"></i>
                    </span>
                  </a>
                  <ul class="treeview-menu">
                    <li class="@if( request()->path() == 'admin/transaction/pin'  ) active  @endif"><a href="{{url('admin/transaction/pin')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Generate Pin</a></li>
                    <!-- <li class="@if( request()->path() == 'admin/pin/requests' ) active  @endif"><a href="{{url('admin/pin/requests')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>  Pin Requests </a></li> -->
             <li class="@if( request()->path() == 'admin/transferred/pin' ) active  @endif"><a href="{{url('admin/transferred/pin')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i> Transfer Pins</a></li>
                   <li class="@if( request()->path() == 'admin/my-used-pin' ) active  @endif"><a href="{{url('admin/my-used-pin')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i> Used Pins</a></li>
                  </ul>
                </li>  
--}}
               

              
               
               
                 {{-- 
                <li class="treeview @if(  request()->path() == 'admin/product-transfer/pin' || request()->path() == 'admin/product-pins' || request()->path() == 'admin/used-product-pins' || request()->path() == 'admin/product/pin-requests') active menu-open  @endif">
                  <a href="#">
                    <i data-feather="pie-chart"></i>
                    <span> Product Pins</span>
                    <span class="pull-right-container">
                      <i class="fa fa-angle-right pull-right"></i>
                    </span>
                  </a>
                  <ul class="treeview-menu">
                     <li class="@if( request()->path() == 'admin/product-pins' ) active  @endif"><a href="{{url('admin/product-pins')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i> Generate Product Pins</a></li>
                      <!-- <li class="@if( request()->path() == 'admin/product/pin-requests' ) active  @endif"><a href="{{url('admin/product/pin-requests')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i> Product  Pin Requests </a></li> -->
                    <li class="@if( request()->path() == 'admin/product-transfer/pin' ) active  @endif"><a href="{{url('admin/product-transfer/pin')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i> Transfer Product Pins</a></li>
                     <li class="@if( request()->path() == 'admin/used-product-pins' ) active  @endif"><a href="{{url('admin/used-product-pins')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i> Used Pins</a></li>
                  
                  </ul>
                </li>
                    --}}
             {{--  <li  class="treeview @if( request()->path() == 'admin/kyc/requests' || request()->path() == 'admin/kyc/log'  ) active menu-open  @endif">
                  <a href="#">
                    <i data-feather="droplet"></i>
                    <span>KYC</span>
                    <span class="pull-right-container">
                      <i class="fa fa-angle-right pull-right"></i>
                    </span>
                  </a>
                  <ul class="treeview-menu">
                    <li class="@if( request()->path() == 'admin/kyc/requests') active   @endif"><a href="{{url('admin/kyc/requests')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i> KYC Requests</a></li>
                    <li class="@if( request()->path() == 'admin/kyc/requests/log') active   @endif"><a href="{{url('admin/kyc/requests/log')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i> KYC Log</a></li>
                  </ul>
                </li>  --}}

            
              
            {{--
              <li class="treeview @if( request()->path() == 'admin/minting/packages' || request()->path() == 'admin/add-package' || request()->path() == 'admin/minting-investment'  ) active menu-open  @endif">
                  <a href="#">
                    <i data-feather="pie-chart"></i>
                    <span>Recruitment Plan</span>
                    <span class="pull-right-container">
                      <i class="fa fa-angle-right pull-right"></i>
                    </span>
                  </a>
                  <ul class="treeview-menu">
                    <li class="@if( request()->path() == 'admin/minting/packages' || request()->path() == 'admin/add-package'  ) active  @endif"><a href="{{url('admin/minting/packages')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Packages</a></li>
                      <li class="@if( request()->path() == 'admin/minting-investment') active   @endif"><a  href="{{url('admin/minting-investment')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i> Activation History </a></li>
                  </ul>
                </li> 

               <li class="treeview @if( request()->path() == 'admin/add-remove-fund' || request()->path() == 'admin/add-remove-fund-history' ) active menu-open  @endif">
                  <a href="#">
                    <i data-feather="dollar-sign"></i>
                    <span>  Add/Remove Funds</span>
                    <span class="pull-right-container">
                      <i class="fa fa-angle-right pull-right"></i>
                    </span>
                  </a>
                  <ul class="treeview-menu">
                    <li class="@if( request()->path() == 'admin/add-remove-fund' ) active  @endif"><a href="{{url('admin/add-remove-fund')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i> Add/Remove</a></li>
                     <li class="@if( request()->path() == 'admin/add-remove-fund-history' ) active  @endif"><a href="{{url('admin/add-remove-fund-history')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i> Add/Remove History</a></li>
                  </ul>
                </li>
              
                 
                   --}}

                   {{--
                <li  class="treeview @if( request()->path() == 'admin/orders' || request()->path() == 'admin/rec-orders'  ) active menu-open  @endif">
                  <a href="#">
                    <i data-feather="droplet"></i>
                    <span>Orders</span>
                    <span class="pull-right-container">
                      <i class="fa fa-angle-right pull-right"></i>
                    </span>
                  </a>
                  <ul class="treeview-menu">

                    <li class="treeview @if(request()->path() == 'admin/orders' || request()->path() == 'admin/maintenance' ) active menu-open  @endif">
                        <a href="#">
                            <i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i> Maintenance 
                            <span class="pull-right-container">
                                <i class="fa fa-angle-right pull-right"></i>
                            </span>
                        </a>
                        <ul class="treeview-menu">
                            <li class=" @if( request()->path() == 'admin/orders'   ) active @endif"><a href="{{url('admin/orders')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Pending Orders</a></li>
                            <li class=" @if( request()->path() == 'admin/maintenance'   ) active @endif"><a href="{{url('admin/maintenance')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Completed Orders</a></li>
                          
                        </ul>
                    </li>

                     <li class="treeview @if(request()->path() == 'admin/rec-orders' || request()->path() == 'admin/recruitment' ) active menu-open  @endif">
                        <a href="#">
                            <i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i> Recruitment 
                            <span class="pull-right-container">
                                <i class="fa fa-angle-right pull-right"></i>
                            </span>
                        </a>
                        <ul class="treeview-menu">
                            <li class=" @if( request()->path() == 'admin/rec-orders'   ) active @endif"><a href="{{url('admin/rec-orders')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Pending Orders</a></li>
                            <li class=" @if( request()->path() == 'admin/recruitment'   ) active @endif"><a href="{{url('admin/recruitment')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Completed Orders</a></li>
                          
                        </ul>
                    </li>  

                     <li class="treeview @if(request()->path() == 'admin/guest-orders' || request()->path() == 'admin/maintenance-guest' ) active menu-open  @endif">
                        <a href="#">
                            <i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i> Guest order 
                            <span class="pull-right-container">
                                <i class="fa fa-angle-right pull-right"></i>
                            </span>
                        </a>
                        
                        <ul class="treeview-menu">
                        

                            <li class=" @if( request()->path() == 'admin/guest-orders'   ) active @endif"><a href="{{url('admin/guest-orders')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Pending Guest Orders</a></li>

                         

                            <li class=" @if( request()->path() == 'admin/maintenance-guest'   ) active @endif"><a href="{{url('admin/maintenance-guest')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i><small>Completed Guest Orders</small></a></li>
                          
                        </ul>

                    </li>   

                    

                  

                  </ul>
                </li>
                --}}
                
                {{--
                 <li class="treeview @if( request()->path() == 'admin/service-category'  || request()->path() == 'admin/sub-category' || request()->path() == 'admin/viewdetails') active menu-open  @endif">
                  <a href="#">
                    <i data-feather="settings"></i>
                    <span>Service Portal</span>
                    <span class="pull-right-container">
                      <i class="fa fa-angle-right pull-right"></i>
                    </span>
                  </a>
                  <ul class="treeview-menu">
                    <li class="@if( request()->path() == 'admin/service-category') active   @endif"><a href="{{url('admin/service-category')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i> Service Category </a></li>
                    <li class="@if( request()->path() == 'admin/sub-category') active   @endif"><a href="{{url('admin/sub-category')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i> Sub Category </a></li>
                    <li class="@if( request()->path() == 'admin/viewdetails') active   @endif"><a href="{{url('admin/viewdetails')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i> View </a></li>
                  </ul>
                </li>
                 --}}



 <li class="@if( request()->path() == 'admin/deposit-log') active   @endif">
                  <a  href="{{url('admin/deposit-log')}}">
                    <i data-feather="package"></i>
                    <span>Deposit</span>
                  </a>
                </li>


              {{--
                 <li class="@if( request()->path() == 'admin/minting-investment') active   @endif">
                  <a  href="{{url('admin/minting-investment')}}">
                    <i data-feather="package"></i>
                    <span>Activation History</span>
                  </a>
                </li>
                 <li class="treeview @if( request()->path() == 'admin/minting-investment' || request()->path() == 'admin/minting-investment' || request()->path() == 'admin/assigned-packages' || request()->path() == 'admin/self-packages' || request()->path() == 'admin/one-per-packages') active menu-open  @endif">
                  <a href="#">
                    <i data-feather="dollar-sign"></i>
                    <span>Investment Log</span>
                    <span class="pull-right-container">
                      <i class="fa fa-angle-right pull-right"></i>
                    </span>
                  </a>
                  <ul class="treeview-menu">
                    <li class="@if( request()->path() == 'admin/minting-investment') active   @endif"><a href="{{url('admin/minting-investment')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i> Investment History </a></li>
                  </ul>
                </li>
                   <li class="@if( request()->path() == 'admin/deposit-log') active   @endif">
                  <a  href="{{url('admin/deposit-log')}}">
                    <i data-feather="package"></i>
                    <span>Deposit</span>
                  </a>
                </li>
                  <li  class="treeview @if( request()->path() == 'admin/send-emails' || request()->path() == 'admin/announcement'  ) active menu-open  @endif">
                  <a href="#">
                    <i data-feather="mail"></i>
                    <span>Send Emails</span>
                    <span class="pull-right-container">
                      <i class="fa fa-angle-right pull-right"></i>
                    </span>
                  </a>
                  <ul class="treeview-menu">
                    <li class="@if( request()->path() == 'admin/send-emails') active   @endif"><a href="{{url('admin/send-emails')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Send Email</a></li>
                    <li class="@if( request()->path() == 'admin/announcement') active   @endif"><a href="{{url('admin/announcement')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Announcement</a></li>
                  </ul>
                </li> 
                --}}
               
              {{--<li class="@if( request()->path() == 'admin/enquiry-list') active   @endif">
                  <a href="{{url('admin/enquiry-list')}}">
                    <i data-feather="help-circle"></i>
                    <span>Enquiry</span> @if(pendingEnquiryCount() >0 ) <span class="badge badge-info">{{pendingEnquiryCount()}}</span> @endif
                  </a>
                </li>
              --}}
                  <!--  <li class="@if( request()->path() == 'admin/supports') active   @endif">
                  <a href="{{url('admin/supports')}}">
                    <i data-feather="sliders"></i>
                    <span>Support</span>
                  </a>
                </li> -->
               {{--   <li class="treeview @if( request()->path() == 'admin/supports') active   @endif">
                  <a href="#">
                    <i data-feather="globe"></i>
                    <span>Support</span>
                    <span class="pull-right-container">
                      <i class="fa fa-angle-right pull-right"></i>
                    </span>
                  </a>
                  <ul class="treeview-menu">
                    <li><a href="{{url('admin/supports')}}/1"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Opened</a></li>
                    <li><a href="{{url('admin/supports')}}/2"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Answered</a></li>
                    <li><a href="{{url('admin/supports')}}/3"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Customer Reply</a></li>
                    <li><a href="{{url('admin/supports')}}/9"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Closed</a></li>
                  </ul>
                </li> --}}
                 <li class="treeview @if( request()->path() == 'admin/transactions' || request()->path() == 'admin/level-income' || request()->path() == 'admin/leadership_reward' || request()->path() == 'admin/investment_report' || request()->path() == 'admin/globalpool-income'  || request()->path() == 'referral-income' || request()->path() == 'admin/mile_stone' || request()->path() == 'admin/daily_passive' || request()->path() == 'admin/autopool-report'   || request()->path() == 'admin/roi-bonus' || request()->path() == 'admin/binary-bonus'  || request()->path() == 'admin/reward-report' || request()->path() == 'admin/coin-payments' || request()->path() == 'admin/daily-business-report' || request()->path() == 'admin/country-business-report' ) active menu-open  @endif">
                  <a href="#">
                    <i data-feather="bar-chart-2"></i>
                    <span>Income Reports</span>
                    <span class="pull-right-container">
                      <i class="fa fa-angle-right pull-right"></i>
                    </span>
                  </a>
                  <ul class="treeview-menu">
                                             <li  class=" @if( request()->path() == 'admin/referral-commission'   ) active @endif"><a href="{{url('admin/referral-commission')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Direct Income</a></li>
               {{--   <li  class=" @if( request()->path() == 'admin/level-income'   ) active @endif"><a href="{{url('admin/level-income')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Level Bonus</a></li> --}}
                
                      <li  class=" @if( request()->path() == 'admin/mataching-bonus-report') active @endif"><a href="{{url('admin/mataching-bonus-report')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Binary Income</a></li>
                 {{-- <li  class=" @if( request()->path() == 'admin/binary-bonus') active @endif"><a href="{{url('admin/binary-bonus')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Royalty Bonus</a></li> --}}

                 
<li  class=" @if( request()->path() == 'admin/mile_stone') active @endif"><a href="{{url('admin/mile_stone')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Level Income</a></li>
                  <li  class=" @if( request()->path() == 'admin/globalpool-income') active @endif"><a href="{{url('admin/globalpool-income')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Global Pool Income</a></li>

                  <li  class=" @if( request()->path() == 'admin/roi-bonus') active @endif"><a href="{{url('admin/roi-bonus')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>ROI Income</a></li>

                                      <li  class=" @if( request()->path() == 'admin/total_lapse') active @endif"><a href="{{url('admin/total_lapse')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Total Lapse</a></li>
                                      <li  class=" @if( request()->path() == 'admin/leadership_reward') active @endif"><a href="{{url('admin/leadership_reward')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Leadership Reward</a></li>
                                      <li  class=" @if( request()->path() == 'admin/investment_report') active @endif"><a href="{{url('admin/investment_report')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Investment Report</a></li>


<!--  Mile stone -->



{{--<li  class=" @if( request()->path() == 'admin/daily_passive') active @endif"><a href="{{url('admin/daily_passive')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Daily Passive Bonus</a></li>--}}





                    {{--  <li  class=" @if( request()->path() == 'admin/referral-commission'   ) active @endif"><a href="{{url('admin/referral-commission')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Level Gap Bonus</a></li>
                      <li  class=" @if( request()->path() == 'admin/mastership-bonus-report') active @endif"><a href="{{url('admin/mastership-bonus-report')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Leadership Bonus</a></li>
                      --}}
                    
                       <li  class=" @if( request()->path() == 'admin/transactions'   ) active @endif"><a href="{{url('admin/transactions')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Transactions</a></li>
                    
                     {{-- 
                     <li  class=" @if( request()->path() == 'admin/pairing-bonus-report') active @endif"><a href="{{url('admin/pairing-bonus-report')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i> Pairing Bonus</a></li>
                     
                      
                      <li  class=" @if( request()->path() == 'admin/mataching-bonus-report') active @endif"><a href="{{url('admin/mataching-bonus-report')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i> Matching Bonus</a></li>

                     <li  class=" @if( request()->path() == 'admin/coin-payments'   ) active @endif"><a href="{{url('admin/coin-payments')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Coin Payments</a></li>
                       <li  class=" @if( request()->path() == 'admin/daily-business-report'   ) active @endif"><a href="{{url('admin/daily-business-report')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Daily Business report</a></li>
                      <li  class=" @if( request()->path() == 'admin/country-business-report'   ) active @endif"><a href="{{url('admin/country-business-report')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Country Business report</a></li>
                      <li  class=" @if( request()->path() == 'admin/referral-commission'   ) active @endif"><a href="{{url('admin/referral-commission')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Referral Report</a></li>
                    <li  class=" @if( request()->path() == 'admin/reward-report'   ) active @endif"><a href="{{url('admin/reward-report')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Reward Income</a></li>
                      <li  class=" @if( request()->path() == 'admin/turnover-report'   ) active @endif"><a href="{{url('admin/turnover-report')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Trunover report</a></li>
                      --}}
                     
                  </ul>
                </li> 
               <li class="treeview @if( request()->path() == 'admin/general-settings' || request()->path() == 'admin/charge-setting' || request()->path() == 'admin/smtp-setting' || request()->path() == 'admin/level-commission' || request()->path() == 'admin/gateway-setting'   || request()->path() == 'admin/rank-setting' || request()->path() == 'admin/token-settings' || request()->path() == 'admin/pair-bonus-setting') active menu-open  @endif">
                  <a href="#">
                    <i data-feather="settings"></i>
                    <span>Settings</span>
                    <span class="pull-right-container">
                      <i class="fa fa-angle-right pull-right"></i>
                    </span>
                  </a>                  
                  <ul class="treeview-menu"> 
                  <li class=" @if( request()->path() == 'admin/general-settings'   ) active @endif">
                        <a href="{{url('admin/general-settings')}}">
                            <i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>General Setting
                        </a>
                    </li>  
                       
                   <li class=" @if( request()->path() == 'admin/charge-setting'   ) active @endif"><a href="{{url('admin/charge-setting')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Charge & Commission</a></li>

        {{--            <li class=" @if( request()->path() == 'admin/rank-setting'   ) active @endif"><a href="{{url('admin/rank-setting')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Rank Setting</a></li>--}}

                 {{--    <li class=" @if( request()->path() == 'admin/reward-setting'   ) active @endif"><a href="{{url('admin/reward-setting')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Reward Setting</a></li>--}}
                    
                    
                 <li class=" @if( request()->path() == 'admin/rewards_setting'   ) active @endif"><a href="{{url('admin/rewards_setting')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Reward Setting</a></li>

                      
{{--
                         <li class=" @if( request()->path() == 'admin/gateway-setting'   ) active @endif">
                        <a href="{{url('admin/gateway-setting')}}">
                            <i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Gateway Setting
                        </a>
                    </li> 

                    <li class=" @if( request()->path() == 'admin/token-settings'   ) active @endif"><a href="{{url('admin/token-settings')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>PV  Setting</a></li>

                     <li class=" @if( request()->path() == 'admin/pair-bonus-setting'   ) active @endif"><a href="{{url('admin/pair-bonus-setting')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Pair Bonus Setting</a></li>
--}}
                      {{--   <li class=" @if( request()->path() == 'admin/level-commission'   ) active @endif"><a href="{{url('admin/level-commission')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Level Commission</a></li> --}}
                     

                   <li class=" @if( request()->path() == 'admin/game_setting'   ) active @endif"><a href="{{url('admin/game_setting')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Game Setiing</a></li>
             
                  {{--  <li class=" @if( request()->path() == 'admin/smtp-setting'   ) active @endif">
                        <a href="{{url('admin/smtp-setting')}}">
                            <i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>SMTP Setting
                        </a>
                    </li> 
                    
--}}
                  



                  </ul>
                </li>
          
                {{--  <li class="treeview @if(request()->path() == 'admin/email-template' || request()->path() == 'privacy-policy-setting' || request()->path() == 'terms-and-conditions' || request()->path() == 'admin/welcome-template' ) active menu-open  @endif">
                        <a href="#">
                           <i data-feather="settings"></i>CMS
                            <span class="pull-right-container">
                                <i class="fa fa-angle-right pull-right"></i>
                            </span>
                        </a>
                        <ul class="treeview-menu">
                        <!--  -->
                           <li class=" @if( request()->path() == 'admin/testimonials') active @endif"><a href="{{url('admin/testimonials')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Home Page Sliders</a></li>
                             <li class=" @if( request()->path() == 'admin/email-template') active @endif"><a href="{{url('admin/email-template')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Email Template</a></li>

                             <li class=" @if( request()->path() == 'admin/articales') active @endif"><a href="{{url('admin/articales')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Articales</a></li>

                           <!--  <li class=" @if( request()->path() == 'admin/privacy-policy-setting'   ) active @endif"><a href="{{url('admin/privacy-policy-setting')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Privacy Policy</a></li> -->
                             <li class=" @if( request()->path() == 'admin/terms-and-conditions'   ) active @endif"><a href="{{url('admin/terms-and-conditions')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Terms & Conditions</a></li>
                             <!--  -->
                            <li class=" @if( request()->path() == 'admin/welcome-template'   ) active @endif"><a href="{{url('admin/welcome-template')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Front content</a></li>
                        </ul>
                    </li>  --}}

                
              {{--    <li  class="treeview @if( request()->path() == 'admin/banner' || request()->path() == 'admin/service'|| request()->path() == 'admin/abouts'|| request()->path() == 'admin/roadmap'|| request()->path() == 'admin/team'|| request()->path() == 'admin/projects'|| request()->path() == 'admin/contact-us' || request()->path() == 'admin/social-link'|| request()->path() == 'admin/footer-content'|| request()->path() == 'admin/testimonials'|| request()->path() == 'admin/home-page' || request()->path() == 'admin/our-clients' || request()->path() == 'admin/video-sliders'  ) active menu-open  @endif">
                  <a href="#">
                   <i data-feather="refresh-ccw"></i>
                    <span> CMS </span>
                    <span class="pull-right-container">
                      <i class="fa fa-angle-right pull-right"></i>
                    </span>
                  </a>
                  <ul class="treeview-menu">
                      
               <li class=" @if( request()->path() == 'admin/banner') active @endif"><a href="{{url('admin/banner')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Banner</a></li> 

               
                  <li class=" @if( request()->path() == 'admin/video-sliders') active @endif"><a href="{{url('admin/video-sliders')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Top Video Sliders</a></li>
                 <li class=" @if( request()->path() == 'admin/banner') active @endif"><a href="{{url('admin/banner')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Banner</a></li> 
                   <li class=" @if( request()->path() == 'admin/home-page') active @endif"><a href="{{url('admin/home-page')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Home Page Content</a></li>
                   <li class=" @if( request()->path() == 'admin/contact-us') active @endif"><a href="{{url('admin/contact-us')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Contact Page Content</a></li>
                     <li class=" @if( request()->path() == 'admin/abouts') active @endif"><a href="{{url('admin/abouts')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>About Page Content</li>
                     <li class=" @if( request()->path() == 'admin/service') active @endif"><a href="{{url('admin/service')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Our Services</a></li> 
                    <li class=" @if( request()->path() == 'admin/projects') active @endif">
                    <a href="{{url('admin/projects')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Projects</a>
                    </li>  
                     <li class=" @if( request()->path() == 'admin/our-clients') active @endif"><a href="{{url('admin/our-clients')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Our Clients</a></li> 
                      <li class=" @if( request()->path() == 'admin/team') active @endif"><a href="{{url('admin/team')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Team</a></li>
                        <li class=" @if( request()->path() == 'admin/faq') active @endif"><a href="{{url('admin/faq')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>FAQs</a></li>
                
              
                   
                      <li class=" @if( request()->path() == 'admin/social-link') active @endif"><a href="{{url('admin/social-link')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Social link</a></li>
                      <li class=" @if( request()->path() == 'admin/footer-content') active @endif"><a href="{{url('admin/footer-content')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Footer Content</a>
                      </li>
                     
                       
                      
                       
                        
                       
                          <li class=" @if( request()->path() == 'admin/blog') active @endif"><a href="{{url('admin/blog')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Update Blog</a></li> 
                          <li class=" @if( request()->path() == 'admin/qr') active @endif"><a href="{{url('admin/qr')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Upload QR</a></li>
                          <li class=" @if( request()->path() == 'admin/tech-policy') active @endif"><a href="{{url('admin/tech-policy')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Technology Privacy</a></li>
                          <li class=" @if( request()->path() == 'admin/use-policy') active @endif"><a href="{{url('admin/use-policy')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Accept Use Policy</li>
                          <li class=" @if( request()->path() == 'admin/ad-aggrement') active @endif"><a href="{{url('admin/ad-aggrement')}}"><i class="icon-Commit"><span class="path1"></span><span class="path2"></span></i>Advertiser aggrement</a></li>
                       

                  </ul>
                </li> 
                    --}}


     {{--

                    <li class="treeview @if(request()->path() == 'admin/upgrade_user_package' || request()->path() == 'admin/upgrade_package_by_admin_history' ) active menu-open  @endif">
                        <a href="#">
                           <i data-feather="arrow-up-circle"></i>UPGRATION AREA
                            <span class="pull-right-container">
                                <i class="fa fa-angle-right pull-right"></i>
                            </span>
                        </a>
                        <ul class="treeview-menu">
                        <li class="@if( request()->path() == 'admin/upgrade_user_package') active   @endif">
                  <a href="{{url('admin/upgrade_user_package')}}">
                     
                    <span>Upgrade User Package</span>
                  </a>
                </li>
                <li class="@if( request()->path() == 'admin/upgrade_package_by_admin_history') active   @endif">
                  <a href="{{url('admin/upgrade_package_by_admin_history')}}">
                    
                    <span>Upgrade User Package History</span>
                  </a>
                </li>
        
                <li class="@if( request()->path() == 'admin/upgrade_user_rank') active   @endif">
                  <a href="{{url('admin/upgrade_user_rank')}}">
                    
                    <span>Upgrade User Rank</span>
                  </a>
                </li>


                <li class="@if( request()->path() == 'admin/upgrade_rank_by_admin_history') active   @endif">
                  <a href="{{url('admin/upgrade_rank_by_admin_history')}}">
                    
                    <span>Upgrade User Rank History</span>
                  </a>
                </li>
           

                       
                            </ul>
                    </li> 


     --}}

                  

               






               {{-- <li class="@if( request()->path() == 'admin/change-password') active   @endif">
                  <a href="{{url('admin/change-password')}}">
                    <i data-feather="sliders"></i>
                    <span>Change Password</span>
                  </a>
                </li>--}} 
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
                    <img src="{{ asset('public/images/trophy.png')}}" alt="">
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
                          <a  href="{{ route('logout') }}"
                                       onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                            <i class="material-icons1 fa fa-power-off"></i>
                            <span class="nav-label">Logout</span>
                        </a>
                    </li>
            -->