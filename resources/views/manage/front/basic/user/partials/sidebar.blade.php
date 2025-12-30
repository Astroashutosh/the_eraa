<?php
  //  $currentURL =request()->segment(count(request()->segments()));
        
?>

<li>
    <a href="{{ route('user.home') }}" class="{{ menuActive('user.home') }}"> <i class="las la-home"></i>@lang('Dashboard')</a>
</li>
<li>
    <a href="{{ route('user.profile-setting') }}" class="{{ menuActive('user.profile-setting') }}"><i class="las la-user-alt"></i>@lang('Profile')</a>
</li>

<li>
    <a href="{{ route('user.deposit.history') }}" class="{{ menuActive('user.deposit.history') }}"><i class="las la-money-bill-wave"></i>@lang('Payment Log')</a>
</li>
<?php 
    

?>
<li>
    <a href="" class="{{ menuActive('user.orders') }}"><i class="las la-list"></i>@lang('Order Log')</a>
</li>


<li>
    <a href=""><i class="la la-sign-out" ></i>@lang('Sign Out')</a>
</li>
