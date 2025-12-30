@extends('layouts.front.app')

@section('title') {{$page_title}} - {{$general->web_title}} @endsection  

@section('content')
@php
    $userLoggedIn = auth()->check(); // Check if the user is logged in
@endphp
<link rel="stylesheet" href="{{asset('public/assets/basic/css/bootstrap.min.css')}}">
<link rel="stylesheet" href="{{asset('public/assets/basic/css/fontawesome.all.min.css')}}">
<style>
    a{
        text-decoration:none;
    }
    .payment-details {
    top: 50px;
    padding: 30px;
    background: #ffffff;
    border: 1px solid #e5e5e5;
}


    ul {
    margin: 0;
    padding: 0;
}
    .payment-details ul li {
    justify-content: space-between;
    border-bottom: 1px solid #e5e5e5;
    display: flex;
    flex-wrap: wrap;
}
.payment-details p {
    padding-top: 25px;
}

p:last-child {
    margin-bottom: -7px !important;
}
ul li {
    list-style: none;
    padding: 5px 0;
}
  
</style>
<style type="text/css">
    span.lbl_hint {
    font-size: 20px;
    font-weight: 600;
    color: #000;
}
.box-border {
    border: 1px solid #eaeaea;
    padding: 20px;
    overflow: hidden;
}
span.select2-selection.select2-selection--single {
    height: 40px;
}
input#is_same_billing {
    width: 20px;
    height: 16px;
}

.select2-container {
    box-sizing: border-box;
    display: inline-block;
    margin: 0;
    position: relative;
    vertical-align: middle;
    width: 100%!important;
}
.shadow-none {
    box-shadow: none!important;
}
.p-6 {
    padding: 1.5rem!important;
}
.form-check {
    display: block;
    margin-bottom: .125rem;
    min-height: 1.4rem;
    padding-left: 1.5em;
}
.form-check-input[type=radio] {
    border-radius: 50%;
}
.form-check .form-check-input {
    float: left;
    margin-left: -1.5em;
}
.form-check-input {
    --fc-form-check-bg: #fff;
    -webkit-appearance: none;
    -moz-appearance: none;
    appearance: none;
    background-color: var(--fc-form-check-bg);
    background-image: var(--fc-form-check-bg-image);
    background-position: 50%;
    background-repeat: no-repeat;
    background-size: contain;
    border: 1px solid rgba(0,0,0,.25);
    flex-shrink: 0;
    height: 1em;
    margin-top: .3em;
    -webkit-print-color-adjust: exact;
    print-color-adjust: exact;
    vertical-align: top;
    width: 1em;
}
.ms-2 {
    margin-left: .5rem!important;
}
.mb-1 {
    margin-bottom: .25rem!important;
}
.mb-0 {
    margin-bottom: 0!important;
}
.form-check-input:checked {
    background-color: #0aad0a;
    border-color: #0aad0a;
}
</style>
    <!-- Checkout Section Starts Here -->
    <div class="checkout-section padding-bottom padding-top">
        <div class="container-fluid">

        <link rel="stylesheet" id="wd-page-title-css" href="{{asset('public/new_front_assets/themes/woodmart/css/parts/page-title.minc30a.css?ver=7.2.4')}}" type="text/css" media="all" />
        <div class="page-title  page-title-default title-size-small title-design-centered color-scheme-dark" style="">
            <div class="container">
                <link rel="stylesheet" id="wd-woo-mod-checkout-steps-css" href="{{asset('public/new_front_assets/themes/woodmart/css/parts/woo-mod-checkout-steps.minc30a.css?ver=7.2.4')}}" type="text/css" media="all" />
                <ul class="wd-checkout-steps">
                    <li class="step-cart step-inactive">
                    <a href="{{route('shopping-cart')}}">
                    <span>Shopping cart</span>
                    </a>
                    </li>
                    <li class="step-checkout step-active">
                    <a href="{{route('user.checkout')}}">
                    <span>Checkout</span>
                    </a>
                    </li>
                    <li class="step-complete step-inactive">
                    <span>Order complete</span>
                    </li>
                </ul>
            </div>
        </div>
           
            <div class="checkout-area section-bg">

             
            @if ($errors->any())
    <div class="alert alert-danger">&times;
        {{ $errors->first() }}
    </div>
@endif
@if (session('error'))
    <div class="alert alert-danger"> &times;
        {{ session('error') }}
    </div>
@endif
 

                <div class="row flex-wrap-reverse">
                    <div class="col-md-6 col-lg-7 col-xl-8">
                        <div class="checkout-wrapper shadow-lg p-5">
                            <h4 class="title text-centerq">@lang('Shipping Address')</h4>
                            <div class="tab-content ">
                                <div class="tab-pane show fade active" id="self">
              
                           <form action="{{ route('user.checkout-to-payment', 1) }}" method="post" class="billing-form mb--20">
                           @csrf

                            <div class="row">

                              <div class="col-sm-6 "> 
                                  <div class="form-group" >
                                 <label for="billing_first_name" class="billing-label">@lang('First Name')</label>
                                 <input class="form-control custom--style"  type="text" name="billing_first_name" value="{{auth()->user()->first_name}}" placeholder="First Name" >
                                 </div>
                              </div>
                              <div class="col-sm-6 ">
                                  <div class="form-group" >
                                 <label for="billing_last_name" class="billing-label">@lang('Last Name')</label>
                                 <input class="form-control custom--style"  name="billing_last_name" value="{{auth()->user()->last_name}}" type="text"  placeholder="Last Name" >
                             </div>
                              </div>
                           </div>
                           <div class="row">
                              <div class="col-sm-6 ">
                                  <div class="form-group" >
                                 <label for="billing_email" class="billing-label">@lang('Email')</label>
                                 <input class="form-control custom--style"  name="billing_email" type="text"  placeholder="Email " value="{{auth()->user()->email}}">
                                 </div>
                              </div>
                              <div class="col-sm-6 ">
                                  <div class="form-group" >
                                 <label for="billing_mobile" class="billing-label">@lang('Mobile')</label>
                                 <input class="form-control custom--style "  name="billing_mobile" maxlength="10" type="text" placeholder="Mobile No." value="{{auth()->user()->phone_no}}">
                                
                                 </div>
                              </div>
                              <div class="col-sm-6 ">
                                  <div class="form-group" >
                                     <label for="billing_country" class="billing-label">@lang('Country')</label>
                                     <div class="billing-select">
                                        <select name="billing_country" id="country-dropdown2" class="select-bar select2" >
                                            <option value=""> Select country</option>
                                        @foreach(getCountry() as $country)
                                        <option value="{{$country->id}}" @if($profile->country==$country->id) selected @endif> {{$country->name}} </option>
                                        @endforeach
                                        </select>
                                     </div>
                                 </div>
                              </div>
                              <div class="col-sm-6 ">
                                  <div class="form-group" >
                                     <label for="billing_state" class="billing-label">@lang('State')</label>
                                     <select class="form-control select2" id="state-dropdown2"  name="billing_state">
                                        @if(!empty($profile->state))
                                        <option value="{{$profile->state}}" >{{getS($profile->state)->name}}</option>
                                        @endif
                                     </select>
                                </div>
                              </div>
                              <div class="col-sm-6 ">
                                  <div class="form-group" >
                                 <label for="billing_city" class="billing-label">@lang('City')</label>
                                 <input class="form-control custom--style" name="billing_city" type="text"  placeholder="City"  value="{{$profile->city}}">
                                  </div>
                              </div>
                              <div class="col-sm-6 ">
                                  <div class="form-group" >
                                 <label for="billing_zip" class="billing-label">@lang('Zip/Post Code')</label>
                                 <input class="form-control custom--style"  name="billing_zip" type="text" placeholder="Post Code"   value="{{$profile->pincode}}">
                                 </div>
                              </div>
                              <div class="col-sm-12 ">
                                <div class="form-group" >
                                 <label for="billing_address" class="billing-label">@lang('Address')</label>
                                 <input class="form-control custom--style" name="billing_address" value="{{$profile->address}}"  placeholder="Address" >
                                 </div>
                              </div>
                              
                             
                           </div>

                           <div class="row">
                            <div class="col-sm-12 ">
                                <h4 class="title text-centerq">@lang('Payment Method')</h4>
                            </div>
                               
                                 
                                    <div class="col-sm-12">
                                       
                                       <!-- card -->
                                       <div class="card card-bordered shadow-none mb-2">
                                          <!-- card body -->
                                          <div class="card-body p-6">
                                             <div class="d-flex mb-4">
                                                <div class="form-check">
                                                   <!-- input -->
                                                   <input class="form-check-input" type="radio" name="payment_method" id="trans_pin"  value="1" checked>
                                                   <label class="form-check-label ms-2" for="trans_pin"></label>
                                                </div>
                                                <div>
                                                  <h5 class="mb-1 h6">Transaction Pin</h5>
                                                   <p class="mb-0 small">By using selected package unused pin you can complete your purchase securely.</p>
                                                </div>
                                             </div>
                                             <div class="row g-2">
                                                <div class=" col-12">
                                                   <!-- input -->
                                                   <div class="mb-3">
                                                      <label for="card-mask" class="form-label">Pin</label>
                                                      <!-- <input type="text" class="form-control" id="card-mask" placeholder="xxxx-xxxx-xxxx-xxxx" required=""> -->
                                                      <input type="text" id="epin" name="transaction_pin" class="form-control custom--style" placeholder="Transaction Pin" value="">
                                                       <p class="upin"></p>
                                                   </div>
                                                </div>
                                                
                                             </div>
                                          </div>
                                       </div>

                                       <!-- card -->
                                       <div class="card card-bordered shadow-none mb-2">
                                          <!-- card body -->
                                          <div class="card-body p-6">
                                             <!-- check input -->
                                             <div class="d-flex">
                                                <div class="form-check">
                                                   <input class="form-check-input" type="radio" name="payment_method" id="gateway"  value="4">
                                                   <label class="form-check-label ms-2" for="gateway"></label>
                                                </div>
                                                <div>
                                                   <!-- title -->
                                                   <h5 class="mb-1 h6">Cash Wallet</h5>
                                                   <p class="mb-0 small">By using cash wallet  balance you can complete your purchase securely.</p>
                                                </div>
                                             </div>
                                          </div>
                                       </div>
                                       <!-- card --> 
                                       <!-- card -->
                                       <div class="card card-bordered shadow-none mb-2">
                                          <!-- card body -->
                                          <div class="card-body p-6">
                                             <!-- check input -->
                                             <div class="d-flex">
                                                <div class="form-check">
                                                   <input class="form-check-input" type="radio" name="payment_method" id="gateway"  value="2">
                                                   <label class="form-check-label ms-2" for="gateway"></label>
                                                </div>
                                                <div>
                                                   <!-- title -->
                                                   <h5 class="mb-1 h6">Pay Online</h5>
                                                   <p class="mb-0 small">You will be redirected to merchant website to complete your purchase securely.</p>
                                                </div>
                                             </div>
                                          </div>
                                       </div>
                                       <!-- card -->
                                       {{--
                                       <div class="card card-bordered shadow-none">
                                          <div class="card-body p-6">
                                             <!-- check input -->
                                             <div class="d-flex">
                                                <div class="form-check">
                                                   <input class="form-check-input" type="radio" name="payment_method" id="cashonDelivery" value="3">
                                                   <label class="form-check-label ms-2" for="cashonDelivery"></label>
                                                </div>
                                                <div>
                                                   <!-- title -->
                                                   <h5 class="mb-1 h6">Cash on Delivery</h5>
                                                   <p class="mb-0 small">Pay with cash when your order is delivered.</p>
                                                </div>
                                             </div>
                                          </div>
                                       </div>
                                       --}}
                                       <!-- Button -->
                                       <div class="mt-5 d-flex1 justify-content-end">

                                     
                                          <input type="hidden" name="shipping_method" value="1">
                                          <!-- <a href="#" class="btn btn-outline-gray-400 text-muted collapsed" data-bs-toggle="collapse" data-bs-target="#flush-collapseThree" aria-expanded="false" aria-controls="flush-collapseThree">
                                             Prev
                                          </a> -->
                                          <!-- <a href="#" class="btn btn-primary ms-2">Place Order</a> -->
                                          
                                       </div>
                                    </div>
                                
                              </div>
                   
                                {{--<div class="row">
                                <div class="col-lg-6 ">
                                 <label for="shipping-method" class="billing-label">@lang('Shipping Method')</label>
                                 <div class="billing-select">
                                    <select name="shipping_method" required>
                                       <!-- <option value="">@lang('Select One')</option> -->
                                       @foreach ($shipping_methods as $sm)
                                       <option data-shipping="{{$sm->description}}" data-charge="{{$sm->charge}}" value="{{$sm->id}}" selected>{{$sm->name}}</option>
                                       @endforeach
                                    </select>
                                 </div>
                              </div>
                           </div>
                          --}}

                           <div class="row justify-content-end">
                             
                              <div class="col-lg-6 mb-20">
                                  <p id="error"></p>
                              </div>
                              <div class="col-lg-6 mb-20">
                                 <button type="submit" name="payment" value="1" class="bill-button btn4 btn-dark">@lang('Place Order')</button>
                              </div>
                           </div>
                                       



                                        

                                    </form>
                                </div>
                                
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-5 col-xl-4 ">
                        <div class="payment-details shadow-lg p-5">
                            <h4 class="title text-center">@lang('Payment Details')</h4>
                            <ul>
                                <li>
                                    <span class="subtitle">@lang('Subtotal')</span>
                                    <span class="text-success" id="cartSubtotal">{{$general->cur_sym}}{{$cart_detail['subtotal']}}</span>
                                </li>
                                <li>
                                    <span class="subtitle">@lang('Total PV')</span>
                                    <span class="text-success" id="cartSubtotalPV">{{$cart_detail['total_pv']}}</span>
                                </li>
                                @if(session()->has('coupon'))
                                    <li>
                                        <span class="subtitle">@lang('Coupon') ({{session('coupon')['code']}})</span>
                                        <span class="text-success" id="couponAmount">{{$general->cur_sym}}{{ getAmount(session('coupon')['amount'], 2)}}</span>
                                    </li>

                                    <li>
                                        <span class="subtitle">(<i class="la la-minus"></i>)</span>
                                        <span class="text-success" id="afterCouponAmount">{{$general->cur_sym}}0</span>
                                    </li>
                                @endif
                                <li>
                                    <span class="subtitle">@lang('Shipping Charge')</span>
                                    <span class="text-danger" id="shippingCharge">{{$general->cur_sym}}{{$cart_detail['shipping_charge']}}</span>
                                </li>
                                <li >
                                    <span class="subtitle bold2">@lang('Total Amount')</span>
                                    <span class="cl-title" id="cartTotal">{{$general->cur_sym}}{{$cart_detail['total']}}</span>
                                </li>

                               {{--  <li class="border-0">
                                    <span class="subtitle bold">@lang('Payable PV')</span>
                                    <span class="cl-title" id="payable_pv">0</span>
                                </li>

                                --}}
                            </ul>
                            <p id="shipping-details5">

                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Checkout Section Ends Here -->

@endsection

@section('scripts')
    <script>
  
$(document).ready(function () {
 $('#country-dropdown2').on('change', function () {
                var idCountry = this.value;
                $("#state-dropdown2").html('');
                $.ajax({
                    url: "{{url('fetch-state')}}",
                    type: "POST",
                    data: {
                        country_id: idCountry,
                        _token: '{{csrf_token()}}'
                    },
                    dataType: 'json',
                      success: function (res) {
                        $('#state-dropdown2').html('<option value="">-- Select State --</option>');
                        $.each(res.state, function (key, value) {
                            $("#state-dropdown2").append('<option value="' + value
                                .id  + '">' + value.name + '</option>');
                        });
                    }
                });
            });
      
    });  
    

 


    </script>
    @endsection

    @push('script')
    <script>
        'use strict';
        (function($){
            var sub_total = Number(sessionStorage.getItem('subtotal'));
            var totalpv = Number(sessionStorage.getItem('totalpv'));
            $('#cartSubtotal').text(`{{$general->cur_sym}}`+ parseFloat(sub_total).toFixed(2));
           // $('#cartSubtotalPV').text(parseFloat(totalpv));
            $('#payable_pv').text(parseFloat(totalpv));

            var couponAmount = @if(session()->has('coupon')) {{session('coupon')['amount']}} @else 0 @endif ;

            var afterCouponAmount = (sub_total - couponAmount).toFixed(2);

            $('#afterCouponAmount').text(afterCouponAmount)

            $('#cartTotal').text(`{{$general->cur_sym}}`+ parseFloat(sub_total - couponAmount).toFixed(2));

            $('select[name=country]').val("{{isset(auth()->user()->address->country)?auth()->user()->address->country:''}}");

            $('select[name=shipping_method]').on('change', function(){
                var charge = parseFloat($('option:selected',this).data("charge"));
                var detail = $('option:selected',this).data('shipping');

                if(isNaN(charge)){
                    charge = 0;
                }
                if(detail){
                    $('#shipping-details').html(detail);
                }else{
                    $('#shipping-details').html('');
                }
                $('#shippingCharge').text(`{{$general->cur_sym}}` + parseFloat(charge).toFixed(2));
                $('#cartTotal').text(`{{$general->cur_sym}}` + (parseFloat(afterCouponAmount) + charge).toFixed(2));
            }).change();

        })(jQuery)
    </script>
@endpush

@push('breadcrumb-plugins')
    <li><a href="{{route('home')}}">@lang('Home')</a></li>
    <li><a href="{{route('products')}}">@lang('Products')</a></li>
    <li><a href="{{route('shopping-cart')}}">@lang('Cart')</a></li>
@endpush


@push('meta-tags')
    @include('partials.seo')
@endpush
