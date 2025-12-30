<style>
  .header-logodd {
    height: 81px !important;
    width: 86px !important;
    margin-bottom: 24px;
  }
</style>
<aside id="sidebar-wrapper">
  <div class="sidebar-brand">
    <a href="{{url('/home')}}"> <img alt="image" src="{{asset('public/uploads/logo/'.general()->logo)}}" class="header-logo"  height="80px" /> <!-- <span
                class="logo-name">Member</span> -->
    </a>
  </div>
  {{--
          <div class="sidebar-user">
            <div class="sidebar-user-picture">
              <img alt="image" src="{{my_profile_photo()}}">
  </div>
  <div class="sidebar-user-details">
    <div class="user-name">{{Auth::user()->first_name.' '.Auth::user()->last_name}}</div>
    <div class="user-role">Member</div>
    <div class="sidebar-userpic-btn">
      <a href="{{url('profile')}}" data-bs-toggle="tooltip" title="Profile">
        <i data-feather="user"></i>
      </a>
      <!-- <a href="email-inbox.html" data-bs-toggle="tooltip" title="Mail">
                  <i data-feather="mail"></i>
                </a>
                <a href="chat.html" data-bs-toggle="tooltip" title="Chat">
                  <i data-feather="message-square"></i>
                </a> -->
      <a href="" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" data-bs-toggle="tooltip" title="Log Out">
        <i data-feather="log-out"></i>
      </a>
    </div>
  </div>
  </div>
  --}}
  @if(Auth::user()->is_franchise == 1)
  <ul class="sidebar-menu">
    <!--<li class="menu-header">Main</li>-->
    <li class="dropdown @if( request()->path() == 'home' ) active   @endif">
      <a href="{{url('/home')}}" class="nav-link "><i
          data-feather="monitor"></i><span>Dashboard</span></a>
    </li>

    <li class="dropdown @if( request()->path() == 'profile') active   @endif">
      <a href="{{url('profile')}}" class="nav-link"><i data-feather="settings"></i><span>Profile Setting</span></a>
    </li>
    <li class="dropdown @if( request()->path() == 'sale') active   @endif">
      <a href="{{url('sale')}}" class="nav-link"><i data-feather="plus"></i><span>Sale Log</span></a>
    </li>

       <li class="dropdown @if( request()->path() == 'stake_game'   ) active   @endif">
      <a href="{{url('/stake_game')}}" class="nav-link"><i data-feather="help-circle"></i><span>Mines Game</span></a>
    </li>
    <li class="dropdown @if( request()->path() == 'support' || request()->path() == 'support/new' ) active   @endif">
      <a href="{{url('/support')}}" class="nav-link"><i data-feather="help-circle"></i><span>Support</span></a>
    </li>
    <li class="dropdown">
      <a href="" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="nav-link"><i data-feather="power"></i><span>Logout</span></a>
    </li>
  </ul>

  @else

  <ul class="sidebar-menu">
    <!--<li class="menu-header">Main</li>-->
    <li class="dropdown @if( request()->path() == 'home' ) active   @endif">
      <a href="{{url('/home')}}" class="nav-link"><i
          data-feather="monitor"></i><span>Dashboard</span></a>
    </li>

      
    <li class="dropdown @if( request()->path() == 'deposit' ) active   @endif">
      <a href="{{url('deposit')}}" class="nav-link"><i data-feather="dollar-sign"></i><span>Deposit</span></a>
    </li>
 

    {{--
    <li class="dropdown @if( request()->path() == 'profile') active   @endif">
      <a href="{{url('profile')}}" class="nav-link"><i data-feather="settings"></i><span>Profile Setting</span></a>
    </li>

    --}}

    {{-- <li class="dropdown @if( request()->path() == 'bank-kyc') active   @endif">
              <a href="{{url('/bank-kyc')}}" class="nav-link"><i data-feather="gift"></i><span>Bank Details</span></a>
    </li>




   
    <li class="dropdown @if( request()->path() == 'spin-reward' ) active   @endif">
      <a href="{{url('spin-reward')}}" class="nav-link"><i data-feather="gift"></i><span>Spin & Win</span></a>
    </li>


    <li class="dropdown @if( request()->path() == 'activate-account' ) active   @endif">
      <a href="{{url('activate-account')}}" class="nav-link"><i data-feather="dollar-sign"></i><span>Activate Account</span></a>
    </li>
    <!-- <li class="dropdown @if( request()->path() == 'activate-account' || request()->path() == 'activation-log' ) active   @endif">
              <a href="#" class="menu-toggle nav-link has-dropdown  @if( request()->path() == 'activate-account' || request()->path() == 'activation-log' ) toggled   @endif" ><i
                  data-feather="dollar-sign"></i><span>Activate Account</span></a>
              <ul class="dropdown-menu">
                <li class=" @if( request()->path() == 'activate-account') active   @endif"><a class="nav-link" href="{{url('/activate-account')}}" >Account Activation</a></li>
                <li class=" @if(request()->path() == 'activation-log' ) active   @endif"><a class="nav-link" href="{{url('/activation-log')}}" >Activation History</a></li>
              </ul>
            </li>   
 -->





    <li class="dropdown @if( request()->path() == 'recharge-wallet' ) active   @endif">
      <a href="{{url('recharge-wallet')}}" class="nav-link"><i data-feather="dollar-sign"></i><span>Topup Cash Wallet</span></a>
    </li>

    --}}




    {{-- <li class="dropdown @if( request()->path() == 'investment_index'  ) active   @endif">
              <a href="{{url('investment_index')}}" class="nav-link"><i data-feather="bookmark"></i><span>Investment Plan</span></a>
    </li>



    <li class="dropdown @if( request()->path() == 'transaction-pins' || request()->path() == 'transferred-pin' || request()->path() == 'request-pin' || request()->path() == 'my-used-pin' || request()->path() == 'my-unused-pin' ) active   @endif">
      <a href="#" class="menu-toggle nav-link has-dropdown  @if( request()->path() == 'transaction-pins' || request()->path() == 'transferred-pin' || request()->path() == 'request-pin' || request()->path() == 'my-used-pin' || request()->path() == 'my-unused-pin' ) toggled   @endif"><i
          data-feather="clipboard"></i><span>Package Pins</span></a>
      <ul class="dropdown-menu">


        <li class=" @if(request()->path() == 'request-pin' ) active   @endif"><a class="nav-link" href="{{url('/request-pin')}}"> Generate Pin</a></li>
        <li class=" @if( request()->path() == 'transaction-pins') active   @endif"><a class="nav-link" href="{{url('/transaction-pins')}}">Transfer Pin</a></li>

        <li class=" @if(request()->path() == 'transferred-pin' ) active   @endif"><a class="nav-link" href="{{url('/transferred-pin')}}">Transferred Pin</a></li>

        <li class=" @if(request()->path() == 'my-used-pin' ) active   @endif"><a class="nav-link" href="{{url('/my-used-pin')}}"> My Used Pin</a></li>
        <li class=" @if(request()->path() == 'my-unused-pin' ) active   @endif"><a class="nav-link" href="{{url('/my-unused-pin')}}"> My Unused Pin</a></li>

      </ul>
    </li>

    <li class="dropdown @if( request()->path() == 'transaction-product-pins' || request()->path() == 'transferred-product-pin' || request()->path() == 'request-product-pin' || request()->path() == 'my-used-product-pin' || request()->path() == 'my-unused-product-pin' || request()->path() == 'my-used-product-pin' || request()->path() == 'my-unused-product-pin') active   @endif">
      <a href="#" class="menu-toggle nav-link has-dropdown  @if( request()->path() == 'transaction-product-pins' || request()->path() == 'transferred-product-pin' || request()->path() == 'request-product-pin' || request()->path() == 'my-used-product-pin' || request()->path() == 'my-unused-product-pin'  || request()->path() == 'my-used-product-pin' || request()->path() == 'my-unused-product-pin') toggled   @endif"><i data-feather="clipboard"></i><span>Product Pins</span></a>
      <ul class="dropdown-menu">
        <li class=" @if(request()->path() == 'request-product-pin' ) active   @endif"><a class="nav-link" href="{{url('/request-product-pin')}}"> Generate Product Pin</a></li>
        <li class=" @if( request()->path() == 'transaction-product-pins') active   @endif"><a class="nav-link" href="{{url('/transaction-product-pins')}}">Transfer Product Pin</a></li>
        <li class=" @if(request()->path() == 'transferred-product-pin' ) active   @endif"><a class="nav-link" href="{{url('/transferred-product-pin')}}">Transferred Product Pin</a></li>

        <li class=" @if(request()->path() == 'my-used-product-pin' ) active   @endif"><a class="nav-link" href="{{url('/my-used-product-pin')}}"> Used Product Pin</a></li>
        <li class=" @if(request()->path() == 'my-unused-product-pin' ) active   @endif"><a class="nav-link" href="{{url('/my-unused-product-pin')}}"> Unused Product Pin</a></li>

      </ul>
    </li>

    --}}
    
    
    
    
  <li class="dropdown @if(request()->is('pack/' . encrypt(1))) active @endif">
    <a href="{{ route('pack.preview', encrypt(1)) }}" class="nav-link">
        <i data-feather="upload-cloud"></i>
        <span>Upgrade Package</span>
    </a>
</li>

    
 {{-- <li class="dropdown @if( request()->path() == 'recruitment/orders' || request()->path() == 'claim' ||  request()->path() == 'minting-package'   ) active   @endif">
    <a href="#" class="menu-toggle nav-link has-dropdown  @if( request()->path() == 'pack/orders' || request()->path() == 'order' ) toggled   @endif"><i
        data-feather="upload-cloud"></i><span> Mining packages </span></a>
    <ul class="dropdown-menu">


      <li class="dropdown @if( request()->path() == 'minting-package'  ) active   @endif adminNotAllowedinPreview">
        <a href="{{url('/minting-package')}}" class="nav-link"> <span>
            Buy package </span></a>
      </li>

      <li class="dropdown @if( request()->path() == 'claim'  ) active   @endif">
        <a href="{{url('/claim')}}" class="nav-link"> <span>
            Claim </span></a>
       </li>
      
      <li class=" @if(request()->path() == 'recruitment/orders' ) active   @endif"><a class="nav-link" href="{{url('/recruitment/orders')}}">Purchased History</a></li>


    </ul>
  </li>--}}

<!-- Active Packages start -->

{{--  <li class="dropdown @if( request()->path() == 'recruitment/orders' || request()->path() == 'order'  ) active   @endif">
    <a href="#" class="menu-toggle nav-link has-dropdown  @if( request()->path() == 'pack/orders' || request()->path() == 'order' ) toggled   @endif"><i
        data-feather="upload-cloud"></i><span> Active packages  </span></a>
    <ul class="dropdown-menu">


      <li class="dropdown @if( request()->path() == 'minting-package'  ) active   @endif">
        <a href="{{url('/minting-package')}}" class="nav-link"> <span>
         List of active packages with claim button
 </span></a>
      </li>
      <li class=" @if(request()->path() == 'recruitment/orders' ) active   @endif"><a class="nav-link" href="{{url('/recruitment/orders')}}">Claim history </a></li>


    </ul>
  </li>  --}}

<!-- Active packages end -->

    <li class="dropdown @if( request()->path() == 'my_level_team' || request()->path() == 'my-referrals' || request()->path() == 'my_pool_team' ||  request()->path() == 'my-binary-tree') active   @endif">
      <a href="#" class="menu-toggle nav-link nav-enable-link has-dropdown @if( request()->path() == 'my-tree' || request()->path() == 'my-referrals' || request()->path() == 'my-binary-tree' ) toggled   @endif"><i
          data-feather="user"></i><span>My Team</span></a>
      <ul class="dropdown-menu">

     

 <li class="@if(request()->path() == 'my-referrals' ) active   @endif"><a class="nav-link nav-enable-link" href="{{url('/my-referrals')}}">My referrals </a></li>

    <li class="@if( request()->path() == 'my_level_team' ) active   @endif"><a class="nav-link" href="{{url('/my_level_team')}}">My levels 
</a></li>

 <li class="@if( request()->path() == 'my-binary-tree' ) active   @endif"><a class="nav-link" href="{{url('/my-binary-tree')}}" >My binary tree 
</a></li>
        
          <li class="@if( request()->path() == 'my_pool_team' ) active   @endif"><a class="nav-link" href="{{url('/my_pool_team')}}">My pool team 
</a></li>
        
        
      </a>
    </li>

   
  </ul>
  </li>


<!-- Income Report Start -->



<li class="dropdown @if( request()->path() == 'referral-income' || request()->path() == 'rankand_reward' || request()->path() == 'globalpool-report' || request()->path() == 'level-income' || request()->path() == 'transactions'  || request()->path() == 'roi-report' || request()->path() == 'income-summary' || request()->path() == 'reward-report' || request()->path() == 'binary-income' ) || request()->path() == 'pairing-bonus'|| request()->path() == 'matching-bonus'
            || request()->path() == '')  active   @endif">
    <a href="#" class="menu-toggle nav-link has-dropdown @if( request()->path() == 'referral-income' || request()->path() == 'level-income' || request()->path() == 'transactions'   || request()->path() == 'income-summary'  || request()->path() == 'reward-report'  || request()->path() == 'binary-income') || request()->path() == 'pairing-bonus') || request()->path() == 'matching-bonus') || request()->path() == 'globalpool-report' || request()->path() == 'daily_passive' || request()->path() == 'globalpool-report')  toggled   @endif"><i data-feather="bar-chart"></i><span> Reports</span></a>

    <ul class="dropdown-menu">
  
      <li class=" @if( request()->path() == 'referral-income' ) active   @endif"><a class="nav-link" href="{{url('/referral-income')}}">Direct Income</a></li>
   
     <li class=" @if(request()->path() == 'binary-income') active   @endif"><a class="nav-link" href="{{url('/binary-income')}}" >Binary Income </a>  

<li class=" @if( request()->path() == 'level-income'   ) active @endif"><a  class='nav-link' href="{{url('/level-income')}}">Level Income 
</a></li>
{{-- 

   <li class=" @if( request()->path() == 'royalty_income' ) active   @endif"><a class="nav-link" href="{{url('/royalty_income')}}">Royalty bonus </a></li>--}}
    <li class=" @if( request()->path() == 'globalpool-report' ) active   @endif"><a class="nav-link" href="{{url('/globalpool-report')}}">Global Pool Income </a></li>

  <li class=" @if( request()->path() == 'roi-report' ) active   @endif"><a class="nav-link" href="{{url('/roi-report')}}">ROI Income </a></li>


     <li class=" @if( request()->path() == 'rankand_reward' ) active   @endif"><a class="nav-link" href="{{url('/rankand_reward')}}">Leadership Program</a></li>

  {{--<li class=" @if( request()->path() == 'mile_stone' ) active   @endif"><a class="nav-link" href="{{url('/mile_stone')}}">Milestone bonus </a></li>
   <li class=" @if( request()->path() == 'daily_passive' ) active   @endif"><a class="nav-link" href="{{url('/daily_passive')}}">Daily Passive Bonus </a></li>--}}
     
  </li>

 {{--
  <li class=" @if( request()->path() == 'reward-report'   ) active @endif"><a href="{{url('/reward-report')}}">Leadership Bonus</a></li>
  --}}
  <li class=" @if(request()->path() == 'transactions') active   @endif"><a class="nav-link" href="{{url('/transactions')}}">Transactions</a></li>

  {{--

                  <li class=" @if( request()->path() == 'autopool-report' ) active   @endif"><a class="nav-link" href="{{url('/autopool-report')}}">Autopool Income</a></li>
  <li class=" @if(request()->path() == 'pairing-bonus') active   @endif"><a class="nav-link" href="{{url('/pairing-bonus')}}">Pairing Bonus</a></li>
  <li class=" @if(request()->path() == 'mastership-bonus') active   @endif"><a class="nav-link" href="{{url('/mastership-bonus')}}">Mastership Bonus</a></li>
  <li class=" @if(request()->path() == 'matching-bonus') active   @endif"><a class="nav-link" href="{{url('/matching-bonus')}}">Matching Bonus</a></li>
  --}}




  </ul>
  </li>


<!-- Income Report End  -->

  {{--
             <li class="dropdown @if( request()->path() == 'kyc') active   @endif">
              <a href="{{url('/kyc')}}" class="nav-link"><i data-feather="upload-cloud"></i><span>KYC</span></a>
  </li>


  <li class="dropdown @if( request()->path() == 'auto-pool' ) active   @endif">
    <a href="{{url('autopool_li')}}" class="nav-link"><i data-feather="user"></i><span>Global Pool Income</span></a>
  </li>
  --}}


<!-- Wallets start -->

 {{--  <li class="dropdown @if( request()->path() == 'withdraw-request' || request()->path() == 'withdraw-log'  ) active   @endif">
    <a href="#" class="menu-toggle nav-link has-dropdown  @if( request()->path() == 'withdraw-request' || request()->path() == 'withdraw-log' ) toggled   @endif"><i
        data-feather="briefcase"></i><span>Wallets</span></a>
    <ul class="dropdown-menu">

      <li class=" @if( request()->path() == 'withdraw-request') active   @endif"><a class="nav-link" href="{{url('/withdraw-request')}}">Earning wallet </a></li>

      <li class=" @if(request()->path() == 'withdraw-log' ) active   @endif"><a class="nav-link" href="{{url('/withdraw-log')}}">Withdrawal wallet </a></li>

 <li class=" @if(request()->path() == 'withdraw-log' ) active   @endif"><a class="nav-link" href="{{url('/withdraw-log')}}">Package wallet  </a></li>

 <li class=" @if(request()->path() == 'withdraw-log' ) active   @endif"><a class="nav-link" href="{{url('/withdraw-log')}}">Trip wallet   </a></li>

    </ul>
  </li> --}}

<!-- Wallets end -->


<!-- Transfer funds start -->
{{--
  <li class="dropdown @if( request()->path() == 'transferPage'  ||  request()->path()=='earningtoWithdral' || request()->path()=='withdrawltoRegistration')  active   @endif">
    <a href="#" class="menu-toggle nav-link has-dropdown @if( request()->path() == 'transferPage') toggled   @endif"><i data-feather="bar-chart"></i><span> Transfer funds </span></a>

    <ul class="dropdown-menu">
  
<li class="@if( request()->path() == 'earningtoWithdral') active @endif"><a  class='nav-link' href="{{url('/earningtoWithdral')}}">Earning to Withdrawal</a></li>

    <li class="@if( request()->path() == 'withdrawltoRegistration') active @endif"><a  class='nav-link' href="{{url('/withdrawltoRegistration')}}">Withdrawal to registration</a></li>

      <li class="@if( request()->path() == 'transferPage' ) active   @endif"><a class="nav-link" href="{{url('/transferPage')}}">P2P Transfer
 </a></li>
   <li class="@if( request()->path() == 'wallettransferPage') active @endif"><a  class='nav-link' href="{{url('/wallettransferPage')}}">Wallet Transfer</a></li> 

 <li class="@if( request()->path() == 'wallet') active @endif"><a  class='nav-link' href="{{url('/wallet')}}">Wallet</a></li>

  </ul>
  </li>
--}}

<!-- transfer funds end -->


<!-- Validators start -->

 {{--  <li class="dropdown @if( request()->path() == 'withdraw-request' || request()->path() == 'withdraw-log'  ) active   @endif">
    <a href="#" class="menu-toggle nav-link has-dropdown  @if( request()->path() == 'withdraw-request' || request()->path() == 'withdraw-log' ) toggled   @endif"><i
        data-feather="briefcase"></i><span>Validators</span></a>
    <ul class="dropdown-menu">

      <li class=" @if( request()->path() == 'withdraw-request') active   @endif"><a class="nav-link" href="{{url('/withdraw-request')}}">Set Validators 
</a></li>

      <li class=" @if(request()->path() == 'withdraw-log' ) active   @endif"><a class="nav-link" href="{{url('/withdraw-log')}}">
        Validators list</a></li>
    </ul>
  </li>
--}}
<!-- Validators end -->


  <li class="dropdown @if( request()->path() == 'withdraw-request' || request()->path() == 'withdraw-log'  ) active   @endif">
    <a href="#" class="menu-toggle nav-link has-dropdown  @if( request()->path() == 'withdraw-request' || request()->path() == 'withdraw-log' ) toggled   @endif"><i
        data-feather="briefcase"></i><span>Withdrawal fund</span></a>
    <ul class="dropdown-menu">

      <li class=" @if( request()->path() == 'withdraw-request') active   @endif"><a class="nav-link" href="{{url('/withdraw-request')}}">Withdrawal 
</a></li>

      <li class=" @if(request()->path() == 'withdraw-log' ) active   @endif"><a class="nav-link" href="{{url('/withdraw-log')}}">History</a></li>
    </ul>
  </li>

@if(Auth::user()->validator_status==1)
   <li class="dropdown @if( request()->path() == 'allowance'  ) active   @endif">
    <a href="{{url('/allowance')}}" class="nav-link"><i data-feather="upload-cloud"></i><span>Allowance</span></a>
  </li>
@endif


  {{--
            <li class="dropdown @if( request()->path() == 'add-service' || request()->path() == 'my-services'  ) active   @endif">
              <a href="#" class="menu-toggle nav-link has-dropdown  @if( request()->path() == 'add-service' || request()->path() == 'my-services' ) toggled   @endif" ><i
                  data-feather="gift"></i><span>Service Portal</span></a>
              <ul class="dropdown-menu">

                <li class=" @if( request()->path() == 'add-service') active   @endif"><a class="nav-link" href="{{url('/add-service')}}" >Add Service</a></li>

  <li class=" @if(request()->path() == 'my-services' ) active   @endif"><a class="nav-link" href="{{url('/my-services')}}">My Services</a></li>
  </ul>
  </li>
  --}}




  {{--
             <li class="dropdown @if( request()->path() == 'left-team-sales' || request()->path() == 'right-team-sales'  ) active   @endif">
              <a href="#" class="menu-toggle nav-link has-dropdown @if( request()->path() == 'left-team-sales' || request()->path() == 'right-team-sales'  ) toggled   @endif"><i
                  data-feather="dollar-sign"></i><span> Team Sales</span></a>
              <ul class="dropdown-menu">
                 
                
                  <li class="@if( request()->path() == 'left-team-sales' ) active   @endif"><a class="nav-link" href="{{url('/left-team-sales')}}">Left Team Sales</a></li>


  <li class="@if(request()->path() == 'right-team-sales' ) active   @endif"><a class="nav-link" href="{{url('/right-team-sales')}}">Right Team Sales</a></li>


  </ul>
  </li>


  --}}


    <li class="dropdown @if( request()->path() == 'stake'   ) active   @endif">
      <a href="{{url('/stake')}}" class="nav-link"><i data-feather="aperture"></i><span>Mines Game</span></a>
    </li>

  <li class="dropdown @if( request()->path() == 'support' || request()->path() == 'support/new' ) active   @endif">
    <a href="{{url('/support')}}" class="nav-link"><i data-feather="help-circle"></i><span>Support</span></a>
  </li>







  


 <!--  <li class="dropdown @if( request()->path() == 'change-password') active   @endif">
    <a href="{{url('/change-password')}}" class="nav-link"><i data-feather="settings"></i><span>Change Password</span></a>
  </li> -->



  {{--
            <li class="dropdown  @if( request()->path() == 'profile' || request()->path() == 'change-password') active   @endif">
              <a href="#" class="menu-toggle nav-link has-dropdown  @if( request()->path() == 'profile' || request()->path() == 'change-password') toggled   @endif" ><i data-feather="settings"></i><span>Settings</span></a>
              <ul class="dropdown-menu">
                <li class=" @if(request()->path() == 'profile') active   @endif"><a class="nav-link" href="{{url('/profile')}}" >Profile Setting</a></li>
  <li class=" @if( request()->path() == 'change-password') active   @endif"><a class="nav-link" href="{{url('/change-password')}}">Change Password</a></li>
  </ul>
  </li>
  --}}
  <li class="dropdown adminNotAllowedinPreview">
    <a href="" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="nav-link nav-enable-link"><i data-feather="power"></i><span>Logout </span></a>
  </li>
  </ul>
  @endif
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
</script> -->