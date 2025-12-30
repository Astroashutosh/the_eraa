@extends($activeTemplate.'layouts.master')
@section('content')
@php
 $child_counter=DB::table('child_counter')->where('uid',Auth::user()->id)->first();
 $users_commissions=DB::table('users_commissions')->where(['uid'=>Auth::user()->id,'status'=>0])->first();
@endphp

<div class="dashboard-section padding-bottom padding-top">
    <div class="container-fluid">
        <div class="row">
            <div class="col-xl-3">
                <div class="dashboard-menu">
                    @include($activeTemplate.'user.partials.dp')
                    <ul>
                        @include($activeTemplate.'user.partials.sidebar')
                    </ul>
                </div>
            </div>
            <div class="col-xl-9">
                <div class="row justify-content-center mb-30-none">

                   <div class="col-sm-3 col-lg-3">
                        <div class="dashboard-item">
                            <a href="#" class="d-block">
                                <span class="dashboard-icon">
                                    <i class="las la-users"></i>
                                </span>
                                <div class="cont">
                                    <div class="dashboard-header">
                                      <h2 class="title">{{ isset(Auth::user()->wallet)?Auth::user()->wallet:0  }}</h2>
                                    </div>
                                    @lang('Main Wallet')
                                </div>
                            </a>
                        </div>
                    </div>

                    <!--  <div class="col-sm-3 col-lg-3">
                        <div class="dashboard-item">
                            <a href="#" class="d-block">
                                <span class="dashboard-icon">
                                    <i class="las la-users"></i>
                                </span>
                                <div class="cont">
                                    <div class="dashboard-header">
                                      <?php
                                      $totalDirRefferal=DB::table('users')->where('sponsor',Auth::user()->id)->count();
                                      ?>
                                      <h2 class="title">{{ $totalDirRefferal }}</h2>
                                    </div>
                                    @lang('Total Direct Connections')
                                </div>
                            </a>
                        </div>
                    </div>

                    <div class="col-sm-3 col-lg-3">
                        <div class="dashboard-item">
                            <a href="{{ route('user.fapcoin_conversion') }}" class="d-block">
                                <span class="dashboard-icon">
                                    <i class="las la-users"></i>
                                </span>
                                <div class="cont">
                                    <div class="dashboard-header">
                                      <h2 class="title">{{ Auth::user()->fap_coin }}</h2>
                                    </div>
                                    @lang('My Total FAPCOIN')
                                </div>
                            </a>
                        </div>
                    </div>
                    
                    <div class="col-sm-3 col-lg-3">
                        <div class="dashboard-item">
                            <a href="#" class="d-block">
                                <span class="dashboard-icon">
                                    <i class="las la-users"></i>
                                </span>
                                <div class="cont">
                                    <div class="dashboard-header">
                                      <h2 class="title">
                                       <?php
                                       $package=DB::table('packages')->where('id',Auth::user()->package)->first();
                                       // echo $package->name;

                                       ?>
                                       {{ isset($package)?$package->name:"Null" }}
                                      </h2>
                                    </div>
                                    @lang('My Current Package')
                                </div>
                            </a>
                        </div>
                    </div>


                    <div class="col-sm-6 col-lg-3">
                        <div class="dashboard-item">
                            <a href="#" class="d-block">
                                <span class="dashboard-icon">
                                    <i class="las la-wallet"></i>
                                </span>
                                <div class="cont">
                                    <div class="dashboard-header">
                                      <h2 class="title">{{ isset($users_commissions->direct_sponsor_comm)?$users_commissions->direct_sponsor_comm:0 }}</h2>
                                    </div>
                                    @lang('Connecting Bonus Wallet')
                                </div>
                            </a>
                        </div>
                    </div>
                    
                    <div class="col-sm-6 col-lg-3">
                        <div class="dashboard-item">
                            <a href="#" class="d-block">
                                <span class="dashboard-icon">
                                    <i class="las la-wallet"></i>
                                </span>
                                <div class="cont">
                                    <div class="dashboard-header">
                                      <h2 class="title">{{ isset($users_commissions->ewr_comm)?$users_commissions->ewr_comm:0 }}</h2>
                                    </div>
                                    @lang('EWR Wallet')
                                </div>
                            </a>
                        </div>
                    </div>
                    
                    <div class="col-sm-6 col-lg-3">
                        <div class="dashboard-item">
                            <a href="#" class="d-block">
                                <span class="dashboard-icon">
                                    <i class="las la-wallet"></i>
                                </span>
                                <div class="cont">
                                    <div class="dashboard-header">
                                      <h2 class="title">{{ isset($users_commissions->maxicart_comm)?$users_commissions->maxicart_comm:0 }}</h2>
                                    </div>
                                    @lang('Maxi Cart Wallet')
                                </div>
                            </a>
                        </div> 
                    </div>-->
                    
                    <!-- <div class="col-sm-6 col-lg-3">
                        <div class="dashboard-item">
                            <a href="#" class="d-block">
                                <span class="dashboard-icon">
                                    <i class="las la-wallet"></i>
                                </span>
                                <div class="cont">
                                    <div class="dashboard-header">
                                      <h2 class="title">{{ isset($child_counter->left_pv)?$child_counter->left_pv:0 }} </h2>
                                    </div>
                                    @lang('Current Left PV')
                                </div>
                            </a>
                        </div>
                    </div> -->
<!-- 
                    <div class="col-sm-6 col-lg-3">
                        <div class="dashboard-item">
                            <a href="#" class="d-block">
                                <span class="dashboard-icon">
                                    <i class="las la-wallet"></i>
                                </span>
                                <div class="cont">
                                    <div class="dashboard-header">
                                      <h2 class="title">{{ isset($child_counter->right_pv)?$child_counter->right_pv:0 }}  </h2>
                                    </div>
                                    @lang('Current Right PV')
                                </div>
                            </a>
                        </div>
                    </div>
 -->
                    <!-- <div class="col-sm-6 col-lg-3">
                        <div class="dashboard-item">
                            <a href="#" class="d-block">
                                <span class="dashboard-icon">
                                    <i class="las la-wallet"></i>
                                </span>
                                <div class="cont">
                                    <div class="dashboard-header">
                                      <h2 class="title">{{ !empty($child_counter->total_left_pv)?$child_counter->total_left_pv:0 }}</h2>
                                    </div>
                                    @lang('Total Left PV')
                                </div>
                            </a>
                        </div>
                    </div> -->

                 <!--    <div class="col-sm-6 col-lg-3">
                        <div class="dashboard-item">
                            <a href="#" class="d-block">
                                <span class="dashboard-icon">
                                    <i class="las la-wallet"></i>
                                </span>
                                <div class="cont">
                                    <div class="dashboard-header">

                                      <h2 class="title">{{ !empty($child_counter->total_right_pv)?$child_counter->total_right_pv:0 }} </h2>
                                    </div>
                                    @lang('Total Right PV')
                                </div>
                            </a>
                        </div>
                    </div> -->


                    <div class="col-sm-6 col-lg-3">
                        <div class="dashboard-item">
                            <a href="{{route('user.orders', 'all')}}" class="d-block">
                                <span class="dashboard-icon">
                                    <i class="las la-wallet"></i>
                                </span>
                                <div class="cont">
                                    @php $number = number_format_short($orders->count()) @endphp
                                    <div class="dashboard-header">
                                        <h2 class="title">{{ $number[0] }}</h2>
                                        <h2 class="title">{{  $number[1] }}</h2>
                                    </div>
                                    @lang('All Orders')
                                </div>
                            </a>
                        </div>
                    </div>

                    <div class="col-sm-6 col-lg-3">
                        <div class="dashboard-item">
                            <a href="{{route('user.orders', 'processing')}}" class="d-block">
                                <span class="dashboard-icon">
                                    <i class="las la-wallet"></i>
                                </span>
                                <div class="cont">
                                    @php $number = number_format_short($orders->whereBetween('status', [1,2])->count()) @endphp
                                    <div class="dashboard-header">
                                        <h2 class="title">{{ $number[0] }}</h2>
                                        <h2 class="title">{{  $number[1] }}</h2>
                                    </div>
                                    @lang('Processing Orders')
                                </div>
                            </a>
                        </div>
                    </div>

                    <div class="col-sm-6 col-lg-3">
                        <div class="dashboard-item">
                            <a href="{{route('user.orders', 'completed')}}" class="d-block">
                                <span class="dashboard-icon">
                                    <i class="las la-wallet"></i>
                                </span>
                                <div class="cont">
                                    @php $number = number_format_short($orders->where('status', 3)->count()) @endphp
                                    <div class="dashboard-header">
                                        <h2 class="title">{{ $number[0] }}</h2>
                                        <h2 class="title">{{  $number[1] }}</h2>
                                    </div>
                                    @lang('Order Completed')
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <div class="dashboard-item">
                            <a href="{{route('user.orders', 'incomplete-payment')}}">
                                <span class="dashboard-icon">
                                    <i class="las la-wallet"></i>
                                </span>
                                <div class="cont">
                                    @php $number = number_format_short($orders->where('payment_status', 0)->where('status', '!=', 4)->count()) @endphp
                                    <div class="dashboard-header">
                                        <h2 class="title">{{ $number[0] }}</h2>
                                        <h2 class="title">{{  $number[1] }}</h2>
                                    </div>
                                    @lang('Incomplete Orders')
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <div class="dashboard-item">
                            <a href="{{route('user.orders', 'canceled')}}">
                                <span class="dashboard-icon">
                                    <i class="las la-wallet"></i>
                                </span>
                                <div class="cont">
                                    @php $number = number_format_short($orders->where('status', 4)->count()) @endphp
                                    <div class="dashboard-header">
                                        <h2 class="title">{{ $number[0] }}</h2>
                                        <h2 class="title">{{  $number[1] }}</h2>
                                    </div>
                                    @lang('Canceled Orders')
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <div class="dashboard-item">
                            <a href="{{route('user.orders', 'pending')}}">
                                <span class="dashboard-icon">
                                    <i class="las la-wallet"></i>
                                </span>
                                <div class="cont">
                                    @php $number = number_format_short($orders->where('status', 0)->count()) @endphp
                                    <div class="dashboard-header">
                                        <h2 class="title">{{ $number[0] }}</h2>
                                        <h2 class="title">{{  $number[1] }}</h2>
                                    </div>
                                    @lang('Pending Orders')
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
