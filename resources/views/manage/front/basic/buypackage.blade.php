<?php
// use App\Models\Package;
// use App\Models\EStore\ShippingMethod;

// $package_id=22;//decrypt($id);
// $shipping_methods = ShippingMethod::where('status', 1)->get();
// $qr = DB::table('qr')->first();
// $page_title = 'Checkout';
// $sponsor_id = '';
// $pack = Package::where(['id'=> $package_id,'status'=>1])->first();            
// if(empty($pack)){
//     $notify[] = ['error', 'No product available'];
//     return redirect('/')->withNotify($notify);
// } 

?>


@extends('layouts.front.app')
@section('title') {{$page_title}} - {{$general->web_title}} @endsection 
@section('content')
@php
    $userLoggedIn = auth()->check(); // Check if the user is logged in
@endphp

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
   <div class="container">
       <div class="box-border">
                <div class="row">
                    <div class="col-sm-12">
                        <h4>@lang('Create an account')</h4>
                             <!-- &nbsp; -->
                        <div class="nav fs-sm mb-3 mb-lg-4">
            Already have an account? Click here to 
              <a class="nav-link text-decoration-underline p-0 ms-2" href="{{url('login')}}">  Sign in</a>
          </div>
                    </div>



                </div>
        </div>
      <div class="checkout-area section-bg">
         <div class="row flex-wrap-reverse">
            <div class="col-md-6 col-lg-7 col-xl-8">

               <div class="checkout-wrapper">
             <!--    <ul class="nav-tabs nav justify-content-center">
                                <li>
                                    <a href="#self" data-toggle="tab" class="active">@lang('For Yourself')</a>
                                </li>
                                <li>
                                    <a href="#guest" data-toggle="tab">@lang('Order As Gift')</a>
                                </li>
                            </ul> -->
                
                  <div class="tab-content">
                     <div class="tab-pane show fade active" id="self">
                        <form action="{{ route('user.confirm_pack') }}" method="post" class="billing-form mb--20">
                           @csrf
                           @if(!auth()->check())
                           <div class="row">
                              <div class="col-sm-6">
                                 <div class="form-group" >
                                    <label for="sponsor_id" class="txtlbl">Sponsor Id <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control " name="sponsor_id" id="referral_id"   autocomplete="off" placeholder="Sponsor Id" value="{{ Session::get('sponsor_id') ? Session::get('sponsor_id') : '' }}" {{ Session::get('sponsor_id') ? 'readonly' : '' }}  >
                                    <span id="ref"></span>
                                    @if ($errors->has('sponsor_id'))
                                    <span class="invalid-feedback">
                                    <small>{{ $errors->first('sponsor_id') }}</small>
                                    </span>
                                    @endif
                                    @if($message = Session::get('error1'))
                                    <span class="invalid-feedback">
                                    <small>{{ $message }}</small>
                                    </span>
                                    @endif
                                 </div>
                              </div>
                              <div class="col-sm-6">
                                 <div class="form-group" >
                                    <label for="position" class="txtlbl">Stream Position <span class="text-danger">*</span></label>
                                    <select class="form-control " id="position" name="position"  style="padding:0px 5px">
                                       <option value="L" >Left</option>
                                       <option value="R" >Right</option>
                                    </select>
                                    @if ($errors->has('position'))
                                    <span class="invalid-feedback">
                                    <small>{{ $errors->first('position') }}</small>
                                    </span>
                                    @endif
                                    <div id="ref_pos"></div>
                                 </div>
                              </div>
                           </div>
                           @endif
                           <div class="row">
                              <div class="col-sm-6 ">
                                  <div class="form-group" >
                                 <label for="fname" class="billing-label">@lang('First Name')</label>
                                 <input class="form-control custom--style" id="fname" type="text" name="first_name" value="{{auth()->user()->first_name?? old('first_name')}}" placeholder="First Name" required>
                                 </div>
                              </div>
                              <div class="col-sm-6 ">
                                  <div class="form-group" >
                                 <label for="lname" class="billing-label">@lang('Last Name')</label>
                                 <input class="form-control custom--style" id="lname" name="last_name" type="text" value="{{auth()->user()->last_name?? old('last_name')}}" placeholder="Last Name" required>
                             </div>
                              </div>
                           </div>
                           <div class="row">
                              <div class="col-sm-6 ">
                                  <div class="form-group" >
                                 <label for="email" class="billing-label">@lang('Email')</label>
                                 <input class="form-control custom--style" id="email" name="email" type="text" value="{{auth()->user()->email?? old('email')}}" placeholder="Email " required>
                                 </div>
                              </div>
                              <div class="col-sm-6 ">
                                  <div class="form-group" >
                                 <label for="phone" class="billing-label">@lang('Mobile')</label>
                                 <input class="form-control custom--style verifyPhoneno" id="phone" name="mobile" maxlength="10" type="text" placeholder="Mobile No." value="{{auth()->user()->phone_no?? old('mobile')}}" required>
                                 <span id="invalid_no"></span>
                                 </div>
                              </div>
                              @if(!auth()->check())
                              <div class="col-sm-6 pr-2">
                                 <div class="form-group " >
                                    <label for="password" class="txtlbl">Password <span class="text-danger">*</span></label>
                                    <div class="input-group mb-3">
                                       <input type="password" class="form-control pass"  id="password"  name="password" placeholder="Password" >
                                       <div class="input-group-append">
                                          <span class="input-group-text" id="basic-addon2"><i class=" fa fa-eye pshow"></i></span>
                                       </div>
                                    </div>
                                    @if ($errors->has('password'))
                                    <span class="invalid-feedback">
                                    <small>{{ $errors->first('password') }}</small>
                                    </span>
                                    @endif
                                 </div>
                              </div>
                              <div class="col-sm-6 pl-2">
                                 <div class="form-group " >
                                    <label for="password" class="txtlbl">Confirm Password <span class="text-danger">*</span></label>
                                    <div class="input-group mb-3">
                                       <input type="password" class="form-control cpass"  id="cpassword"  name="password_confirmation" placeholder="Confirm Password" >
                                       <div class="input-group-append">
                                          <span class="input-group-text" id="basic-addon2"><i class=" fa fa-eye pshow"></i></span>
                                       </div>
                                    </div>
                                    @if ($errors->has('password_confirmation'))
                                    <span class="invalid-feedback">
                                    <small>{{ $errors->first('password_confirmation') }}</small>
                                    </span>
                                    @endif
                                 </div>
                              </div>
                              @endif
                              <div class="col-sm-6 ">
                                  <div class="form-group" >
                                     <label for="country" class="billing-label">@lang('Country')</label>
                                     <div class="billing-select">
                                        <select name="country" id="country-dropdown" class="select-bar select2" required>
                                            <option value=""> Select country</option>
                                        @foreach(getCountry() as $country)
                                        <option value="{{$country->id}}" @if($country->iso=='IN') selected3 @endif> {{$country->name}} </option>
                                        @endforeach
                                        </select>
                                     </div>
                                 </div>
                              </div>
                              <div class="col-sm-6 ">
                                  <div class="form-group" >
                                     <label for="state" class="billing-label">@lang('State')</label>
                                     <select class="form-control select2" id="state-dropdown"  name="state">
                                        @if(!empty(auth()->user()->address->state))
                                        <option value="{{auth()->user()->address->state}}" >{{getS(auth()->user()->address->state)->name}}</option>
                                        @endif
                                     </select>
                                </div>
                              </div>
                              <div class="col-sm-6 ">
                                  <div class="form-group" >
                                 <label for="city" class="billing-label">@lang('City')</label>
                                 <input class="form-control custom--style" id="city" name="city" type="text" value="{{auth()->user()->address->city?? old('city')}}"  placeholder="City" required>
                                  </div>
                              </div>
                              <div class="col-sm-6 ">
                                  <div class="form-group" >
                                 <label for="zip" class="billing-label">@lang('Zip/Post Code')</label>
                                 <input class="form-control custom--style" id="zip" name="zip" type="text" value="{{auth()->user()->address->zip?? old('zip')}}" placeholder="Post Code" required>
                                 </div>
                              </div>
                              <div class="col-sm-12 ">
                                  <div class="form-group" >
                                 <label for="address" class="billing-label">@lang('Address')</label>
                                 <input class="form-control custom--style" name="address" id="address" value="{{auth()->user()->address->address??old('address')}}" placeholder="Address" required>
                                 </div>
                              </div>
                              
                             
                           </div>

               <div class="row">            
                <div class="col-sm-12">
                    <div class="form-group mb0">
                    <label class="custom_checkbox" for="is_same_billing"><input type="checkbox" checked="" name="is_same_billing" value="1" id="is_same_billing"> Use same address for billing address                          
                    </label>
                   </div>
                </div>
            </div>

            <div class="cart-form-billing-address" style="display: none;">
                  <div class="row"> 
                    <div class="col-sm-6 ">
                        <h4 class="title text-centerq">@lang('Billing Address')</h4>
                    </div>
                  </div>
                <div class="row">

                              <div class="col-sm-6 ">
                                  <div class="form-group" >
                                 <label for="billing_first_name" class="billing-label">@lang('First Name')</label>
                                 <input class="form-control custom--style"  type="text" name="billing_first_name"  placeholder="First Name" >
                                 </div>
                              </div>
                              <div class="col-sm-6 ">
                                  <div class="form-group" >
                                 <label for="billing_last_name" class="billing-label">@lang('Last Name')</label>
                                 <input class="form-control custom--style"  name="billing_last_name" type="text"  placeholder="Last Name" >
                             </div>
                              </div>
                           </div>
                           <div class="row">
                              <div class="col-sm-6 ">
                                  <div class="form-group" >
                                 <label for="billing_email" class="billing-label">@lang('Email')</label>
                                 <input class="form-control custom--style"  name="billing_email" type="text"  placeholder="Email " >
                                 </div>
                              </div>
                              <div class="col-sm-6 ">
                                  <div class="form-group" >
                                 <label for="billing_mobile" class="billing-label">@lang('Mobile')</label>
                                 <input class="form-control custom--style "  name="billing_mobile" maxlength="10" type="text" placeholder="Mobile No." >
                                
                                 </div>
                              </div>
                              <div class="col-sm-6 ">
                                  <div class="form-group" >
                                     <label for="billing_country" class="billing-label">@lang('Country')</label>
                                     <div class="billing-select">
                                        <select name="billing_country" id="country-dropdown2" class="select-bar select2" >
                                            <option value=""> Select country</option>
                                        @foreach(getCountry() as $country)
                                        <option value="{{$country->id}}" @if($country->iso=='IN') selected3 @endif> {{$country->name}} </option>
                                        @endforeach
                                        </select>
                                     </div>
                                 </div>
                              </div>
                              <div class="col-sm-6 ">
                                  <div class="form-group" >
                                     <label for="billing_state" class="billing-label">@lang('State')</label>
                                     <select class="form-control select2" id="state-dropdown2"  name="billing_state">
                                        @if(!empty(auth()->user()->address->state))
                                        <option value="{{auth()->user()->address->state}}" >{{getS(auth()->user()->address->state)->name}}</option>
                                        @endif
                                     </select>
                                </div>
                              </div>
                              <div class="col-sm-6 ">
                                  <div class="form-group" >
                                 <label for="billing_city" class="billing-label">@lang('City')</label>
                                 <input class="form-control custom--style" name="billing_city" type="text"  placeholder="City" >
                                  </div>
                              </div>
                              <div class="col-sm-6 ">
                                  <div class="form-group" >
                                 <label for="billing_zip" class="billing-label">@lang('Zip/Post Code')</label>
                                 <input class="form-control custom--style"  name="billing_zip" type="text" placeholder="Post Code" >
                                 </div>
                              </div>
                              <div class="col-sm-12 ">
                                <div class="form-group" >
                                 <label for="billing_address" class="billing-label">@lang('Address')</label>
                                 <input class="form-control custom--style" name="billing_address"   placeholder="Address" >
                                 </div>
                              </div>
                              
                             
                           </div>
            </div>


               

                           <div class="row">
                            <div class="col-sm-12 ">
                                <h4 class="title text-centerq">@lang('Payment Method')</h4>
                            </div>
                               
                                 
                                    <div class="col-sm-12">
                                       {{--

                                       <div class="card card-bordered shadow-none mb-2">
                                          <!-- card body -->
                                          <div class="card-body p-6">
                                             <div class="d-flex mb-4">
                                                <div class="form-check">
                                                   <!-- input -->
                                                   <input class="form-check-input" type="radio" name="flexRadioDefault" id="creditdebitcard">
                                                   <label class="form-check-label ms-2" for="creditdebitcard"></label>
                                                </div>
                                                <div>
                                                   <h5 class="mb-1 h6">Credit / Debit Card</h5>
                                                   <p class="mb-0 small">Safe money transfer using your bank accou k account. We support Mastercard tercard, Visa, Discover and Stripe.</p>
                                                </div>
                                             </div>
                                             <div class="row g-2">
                                                <div class="col-12">
                                                   <!-- input -->
                                                   <div class="mb-3">
                                                      <label for="card-mask" class="form-label">Card Number</label>
                                                      <input type="text" class="form-control" id="card-mask" placeholder="xxxx-xxxx-xxxx-xxxx" required="">
                                                   </div>
                                                </div>
                                                <div class="col-md-6 col-12">
                                                   <!-- input -->
                                                   <div class="mb-3 mb-lg-0">
                                                      <label class="form-label" for="nameoncard">Name on card</label>
                                                      <input type="text" class="form-control" placeholder="Enter name" id="nameoncard">
                                                   </div>
                                                </div>
                                                <div class="col-md-3 col-12">
                                                   <!-- input -->
                                                   <div class="mb-3 mb-lg-0 position-relative">
                                                      <label class="form-label" for="expirydate">Expiry date</label>
                                                      <input type="text" class="form-control" id="expirydate" placeholder="MM/YY">
                                                   </div>
                                                </div>
                                                <div class="col-md-3 col-12">
                                                   <!-- input -->
                                                   <div class="mb-3 mb-lg-0">
                                                      <label for="digit-mask" class="form-label">
                                                         CVV Code
                                                         <i class="fe fe-help-circle ms-1" data-bs-toggle="tooltip" data-placement="top" aria-label="A 3 - digit number, typically printed on the back of a card." data-bs-original-title="A 3 - digit number, typically printed on the back of a card."></i>
                                                      </label>
                                                      <input type="password" class="form-control" name="digit-mask" id="digit-mask" placeholder="xxx" maxlength="3" inputmode="numeric" required="">
                                                   </div>
                                                </div>
                                             </div>
                                          </div>
                                       </div>

                                       --}}
                                       <!-- card -->
                                       <div class="card card-bordered shadow-none mb-2">
                                          <!-- card body -->
                                          <div class="card-body p-6">
                                             <div class="d-flex mb-4">
                                                <div class="form-check">
                                                   <!-- input -->
                                                   <input class="form-check-input" type="radio" name="payment_method" id="creditdebitcard"  value="1">
                                                   <label class="form-check-label ms-2" for="creditdebitcard"></label>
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
                                                   <input class="form-check-input" type="radio" name="payment_method" id="payoneer"  value="2">
                                                   <label class="form-check-label ms-2" for="payoneer"></label>
                                                </div>
                                                <div>
                                                   <!-- title -->
                                                   <h5 class="mb-1 h6">Pay with Gateway</h5>
                                                   <p class="mb-0 small">You will be redirected to gateway website to complete your purchase securely.</p>
                                                </div>
                                             </div>
                                          </div>
                                       </div>
                                       <!-- card -->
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
                                       <!-- Button -->
                                       <div class="mt-5 d-flex1 justify-content-end">

                                         <input type="hidden" name="pid" value="{{encrypt($pack->id)}}">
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
                                 <button type="submit" name="payment" value="1" class="bill-button">@lang('Place Order')</button>
                              </div>
                           </div>
                        </form>
                     </div>
                  </div>
               </div>
            </div>
            <div class="col-md-6 col-lg-5 col-xl-4">
               <div class="payment-details">
                  <h4 class="title text-center">@lang('Payment Details')</h4>
                  <ul>
                     <li>
                        <span class="subtitle">@lang('Original Price')</span>
                        <span class="text-success" id="mrp_price">{{$general->cur_sym}}{{$pack->cost_price}}</span>
                     </li>
                     <li>
                        <span class="subtitle">@lang('Sale Price')</span>
                        <span class="text-success" id="sale_price">{{$general->cur_sym}}{{$pack->price}}</span>
                     </li>
                    <!--  <li>
                        <span class="subtitle">@lang('Discount')</span>
                        <span class="text-danger" id="discount">{{$general->cur_sym}}{{$pack->cost_price-$pack->price}}</span>
                     </li>
                     <li>
                        <span class="subtitle">@lang('Shipping Charge')</span>
                        <span class="text-danger" id="shipping_fee">{{$general->cur_sym}}0</span>
                     </li> -->
                     <li>
                        <span class="subtitle">@lang('Total PV')</span>
                        <span class="text-success" id="totalpv">{{$pack->pv}}</span>
                     </li>
                     
                     <li class="border-0">
                        <span class="subtitle bold">@lang('Payable Amount')</span>
                        <span class="cl-title" id="total_amount">{{$general->cur_sym}} {{$pack->price}}</span>
                     </li>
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

@push('script')
    <script>
   $(document).ready(function () {
   $("#is_same_billing").change(function () {
      if ($(this).is(":checked")) {

        $("input[name=billing_first_name").removeAttr('required');
        $("input[name=billing_email").removeAttr('required');
        $("input[name=billing_mobile").removeAttr('required');
        $("input[select=billing_country").removeAttr('required');
        $("input[select=billing_state").removeAttr('required');
        $("input[name=billing_city").removeAttr('required');
        $("input[name=billing_zip").removeAttr('required');
        $("input[name=billing_address").removeAttr('required');
        $(".cart-form-billing-address").hide();
      } else {
        $("input[name=billing_first_name").attr('required',true);
        $("input[name=billing_email").attr('required',true);
        $("input[name=billing_mobile").attr('required',true);
        $("input[select=billing_country").attr('required',true);
        $("input[select=billing_state").attr('required',true);
        $("input[name=billing_city").attr('required',true);
        $("input[name=billing_zip").attr('required',true);
        $("input[name=billing_address").attr('required',true);
         $(".cart-form-billing-address").show();
      }
   })
});


$(document).ready(function () {
 $('#country-dropdown').on('change', function () {
                var idCountry = this.value;
                $("#state-dropdown").html('');
                $.ajax({
                    url: "{{url('fetch-state')}}",
                    type: "POST",
                    data: {
                        country_id: idCountry,
                        _token: '{{csrf_token()}}'
                    },
                    dataType: 'json',
                      success: function (res) {
                        $('#state-dropdown').html('<option value="">-- Select State --</option>');
                        $.each(res.state, function (key, value) {
                            $("#state-dropdown").append('<option value="' + value
                                .id  + '">' + value.name + '</option>');
                        });
                    }
                });
            });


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



      $('#state-dropdownb').on('change', function () {
                var idState = this.value;
                $("#city-dropdown").html('');
                $.ajax({
                    url: "{{url('fetch-citys')}}",
                    type: "POST",
                    data: {
                        state_id: idState,
                        _token: '{{csrf_token()}}'
                    },
                    dataType: 'json',
                      success: function (res) {
                        $('#city-dropdown').html('<option value="">-- Select District --</option>');
                        $.each(res.cities, function (key, value) {
                            $("#city-dropdown").append('<option value="' + value
                                .id  + '">' + value.name + '</option>');
                        });
                    }
                });
            });
    });



 $(document).on('input','#epin',function() {
    var pin = $('#epin').val();
    
    var token = "{{csrf_token()}}";
    $.ajax({
      type: "POST",
      url:"{{route('check.pin')}}",
      data:{
        'pin_code': pin ,
        'type': 'package' ,
        '_token' : token
      },
      success:function(data){
        $(".upin").html(data);
      }
    });
  });

    $(document).on('change','.verifyPhoneno',function (e) {
    e.preventDefault();
    if($("input[name=phone_no]").val() !=''){
        var token = "{{csrf_token()}}";
        $.ajax({
            type: "POST",
            url:"{{route('verify.phone.no')}}",
            data:{
                'phone_no': $("input[name=phone_no]").val(),
                '_token' : token
            },
            success:function(data){
                    $("#invalid_no").html(data);
            }
        });
    }
});

 $(".pshow").on('click', function(event) {
                 event.preventDefault();
                 if($('.pass').attr("type") == "text"){
                     $('.cpass').attr('type', 'password');
                     $('.pass').attr('type', 'password');
                     $('.pshow').addClass( "fa-eye-slash" );
                     $('.pshow').removeClass( "fa-eye" );
                 }else if($('.pass').attr("type") == "password"){
                     $('.pass').attr('type', 'text');
                     $('.cpass').attr('type', 'text');
                     $('.pshow').removeClass( "fa-eye-slash" );
                     $('.pshow').addClass( "fa-eye" );
                 }
             });

 
$(document).ready(function(){
  if($("input[name=username]").val() !=''){
    var token = "{{csrf_token()}}";
    $.ajax({
        type: "POST",
        url:"{{route('verify.username')}}",
        data:{
            'username': $("input[name=username]").val(),
            '_token' : token
        },
        success:function(data){
          if(data!=''){
            toastr.error("Account Already Registered");
            return;
          }
        }
    });
  }
});

$(document).on('keyup','#referral_id',function() {
    var ref_id = $('#referral_id').val();
    var token = "{{csrf_token()}}";
     var postion = $('#position').val();
     $('input[name=sponsor_name]').val('');
    $.ajax({
        type: "POST",
        url:"{{route('get.ref.id')}}",
        data:{
            'ref_id': ref_id ,
            '_token' : token
        },
        success:function(data){
            $("#ref").html(data);
           var resp=JSON.parse(data);
          if(resp.valid==1){ 
                $('input[name=sponsor_name]').val(resp.uname);
               $('#ref').html("<span class='text-success'>"+resp.uname+"</span>");
           }else{ 
              $('#ref').html(resp.msg);
           }
            if(postion ==null || postion =='L' || postion=='R'){
                updateHand()
            }
        }
    });
});

$(document).on('change', '#position', function () {
                    updateHand();
            });
    function updateHand() {
        var pos = $('#position').val();
        var referrer_id = $('#referral_id').val();
        var token = "{{csrf_token()}}";
        $.ajax({
            type: "POST",
            url:"{{route('get.user.position')}}",
            data:{
                'pos': pos ,
                'referrer_id': referrer_id ,
                '_token' : token
            },
            success:function(data){
                $("#ref_pos").html(data);
            }
        });
    }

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
