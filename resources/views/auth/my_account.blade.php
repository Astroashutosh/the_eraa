@extends('layouts.front.app')
@section('title') {{$page_title}} - {{$general->web_title}} @endsection 
@section('content')

<!-- <link rel="stylesheet" href="{{asset('public/assets/basic/css/bootstrap.min.css')}}"> -->
<link rel="stylesheet" href="{{asset('public/assets/basic/css/fontawesome.all.min.css')}}">
<style >
   .registerbtn {
    border-radius: var(--btn-default-brd-radius);
    color: #333;
    box-shadow: var(--btn-default-box-shadow);
    background-color: var(--btn-default-bgcolor);
    text-transform: var(--btn-default-transform, var(--btn-transform));
    font-weight: var(--btn-default-font-weight, var(--btn-font-weight));
    font-family: var(--btn-default-font-family, var(--btn-font-family));
    font-style: var(--btn-default-font-style, var(--btn-font-style));
}
</style>
@php
    $userLoggedIn = auth()->check(); // Check if the user is logged in
@endphp


<div class="main-page-wrapper">
   <div class="page-title  page-title-default title-size-small title-design-centered color-scheme-dark" style="text-align:center;">
      <div class="container">
         <h1 class="entry-title title">
            My account								
         </h1>
      </div>
   </div>
   <!-- MAIN CONTENT AREA -->
   <div class="container">
      <div class="row content-layout-wrapper align-items-start">
         <div class="site-content col-lg-12 col-12 col-md-12" role="main">
            <article id="post-12" class="post-12 page type-page status-publish hentry">
               <div class="entry-content">
                  <div class="woocommerce">
                     <link rel="stylesheet" id="wd-woo-page-login-register-css" href="{{asset('public/new_front_assets/themes/woodmart/css/parts/woo-page-login-register.minc30a.css?ver=7.2.4')}}" type="text/css" media="all" />
                     <div class="woocommerce-notices-wrapper"></div>
                     <div class="wd-registration-page wd-register-tabs">
                        <div class="row" id="customer_login">
                           <div class="col-12 col-md-6 col-login">
                              <h2 class="wd-login-title">Login</h2>
                              <form method="post" class="login woocommerce-form woocommerce-form-login
                                 " action="{{route('login')}}" 			>
                                 @csrf
                                 <p class="woocommerce-FormRow woocommerce-FormRow--wide form-row form-row-wide form-row-username">
                                    <label for="username">Username or email address&nbsp;<span class="required">*</span></label>
                                    <input type="text" class="woocommerce-Input woocommerce-Input--text input-text" name="username" id="username" value="" />				
                                 </p>
                                 <p class="woocommerce-FormRow woocommerce-FormRow--wide form-row form-row-wide form-row-password">
                                    <label for="password">Password&nbsp;<span class="required">*</span></label>
                                    <input class="woocommerce-Input woocommerce-Input--text input-text" type="password" name="password" id="password" autocomplete="current-password" />
                                 </p>
                                 <p class="form-row">
                                    <input type="hidden" id="woocommerce-login-nonce" name="woocommerce-login-nonce" value="e30725f970" /><input type="hidden" name="_wp_http_referer" value="/my-account/" />										<button type="submit" class="button woocommerce-button woocommerce-form-login__submit" name="login" value="Log in">Log in</button>
                                 </p>
                                 <p class="login-form-footer">
                                    <a href="{{url('password/reset')}}" class="woocommerce-LostPassword lost_password">Lost your password?</a>
                                    <label class="woocommerce-form__label woocommerce-form__label-for-checkbox woocommerce-form-login__rememberme">
                                    <input class="woocommerce-form__input woocommerce-form__input-checkbox" name="rememberme" type="checkbox" value="forever" title="Remember me" aria-label="Remember me" /> <span>Remember me</span>
                                    </label>
                                 </p>
                              </form>
                           </div>
                           <div class="col-12 col-md-6 col-register">
                              <h2 class="wd-login-title">Register</h2>
                              <form method="post" action="" class="woocommerce-form woocommerce-form-register register"  >
                                 <input type="hidden" id="afreg_nonce_field" name="afreg_nonce_field" value="" /><input type="hidden" name="_wp_http_referer" value="/my-account/" />
                                 <p class="woocommerce-FormRow woocommerce-FormRow--wide form-row form-row-wide">
                                    <label for="reg_email">Email address&nbsp;<span class="required">*</span></label>
                                    <input type="email" class="woocommerce-Input woocommerce-Input--text input-text" name="email" id="reg_email" autocomplete="email" value="" />
                                 </p>
                                 <p class="woocommerce-FormRow woocommerce-FormRow--wide form-row form-row-wide">
                                    <label for="reg_password">Password&nbsp;<span class="required">*</span></label>
                                    <input type="password" class="woocommerce-Input woocommerce-Input--text input-text" name="password" id="reg_password" autocomplete="new-password" />
                                 </p>
                                 <!-- Spam Trap -->
                                 <div style="left: -999em; position: absolute;"><label for="trap">Anti-spam</label><input type="text" name="email_2" id="trap" tabindex="-1" /></div>
                                 <div class="afreg_extra_fields">
                                    <h3></h3>
                                    <input type="hidden" id="afreg_nonce_field" name="afreg_nonce_field" value="cb0200eeda" /><input type="hidden" name="_wp_http_referer" value="/my-account/" />
                                    <p class="af-dependable-field form-row form-row-wide newr" id="afreg_additionalshowhide_9893">
                                       <label for="afreg_additional_9893">
                                       Name									<span class="required">
                                       *									</span>
                                       </label>
                                       <input type="text" class=" afreg_additional_9893 input-text 
                                          " name="afreg_additional_9893" id="afreg_additional_9893" value="" placeholder="" />
                                    </p>
                                    <!-- Dependable -->
                                    <p class="af-dependable-field form-row form-row-wide newr" id="afreg_additionalshowhide_9892">
                                       <label for="afreg_additional_9892">
                                       Sponsor ID									<span class="required">
                                       *									</span>
                                       </label>
                                       <input type="text" class=" afreg_additional_9892 input-text 
                                          " name="afreg_additional_9892" id="afreg_additional_9892" value="" placeholder="" />
                                       <span class="afreg_field_message">Referral Code</span>
                                    </p>
                                    <!-- Dependable -->
                                    <p class="af-dependable-field form-row form-row-wide newr" id="afreg_additionalshowhide_9806">
                                       <label for="afreg_additional_9806">
                                       Billing Address									<span class="required">
                                       *									</span>
                                       </label>
                                       <input type="text" class=" afreg_additional_9806 input-text 
                                          " name="afreg_additional_9806" id="afreg_additional_9806" value="" placeholder="" />
                                    </p>
                                    <!-- Dependable -->
                                    <p class="af-dependable-field form-row form-row-wide newr" id="afreg_additionalshowhide_9807">
                                       <label for="afreg_additional_9807">
                                       Shipping Address									<span class="required">
                                       *									</span>
                                       </label>
                                       <input type="text" class=" afreg_additional_9807 input-text 
                                          " name="afreg_additional_9807" id="afreg_additional_9807" value="" placeholder="" />
                                    </p>
                                    <!-- Dependable -->
                                    <p class="af-dependable-field form-row form-row-wide newr" id="afreg_additionalshowhide_9808">
                                       <label for="afreg_additional_9808">
                                       Identification Card Number (IC No.)									<span class="required">
                                       *									</span>
                                       </label>
                                       <input type="text" class=" afreg_additional_9808 input-text 
                                          " name="afreg_additional_9808" id="afreg_additional_9808" value="" placeholder="" />
                                    </p>
                                    <!-- Dependable -->
                                    <p class="af-dependable-field form-row form-row-wide newr" id="afreg_additionalshowhide_9809" data-current_post_id="9809">
                                       <label for="afreg_additional_9809">
                                       Upload IC Copy									<span class="required">
                                       * 
                                       </span>
                                       </label>
                                       <input type="file" class="input-text afreg_additional_9809 
                                          " 
                                          name="afreg_additional_9809" id="afreg_additional_9809" value="" placeholder="" />
                                    </p>
                                    <!-- Dependable -->
                                    <p class="af-dependable-field form-row form-row-wide newr" id="afreg_additionalshowhide_9838" data-current_post_id="9838">
                                       <label for="afreg_additional_9838">
                                       ***Please select the from Product and make payment. </label>
                                       <span class=""></span>
                                    </p>
                                    <!-- Dependable -->
                                 </div>
                                 <wc-order-attribution-inputs></wc-order-attribution-inputs>
                                 <div class="woocommerce-privacy-policy-text">
                                    <p>Your personal data will be used to support your experience throughout this website, to manage access to your account, and for other purposes described in our <a href="{{url('privacy-policy')}}" class="woocommerce-privacy-policy-link" target="_blank">privacy policy</a>.</p>
                                 </div>
                                 <p class="woocommerce-form-row form-row">
                                    <input type="hidden" id="_wpnonce" name="_wpnonce" value="" /><input type="hidden" name="_wp_http_referer" value="/my-account/" />				<button type="submit" class="woocommerce-Button button" name="register" value="Register">Register</button>
                                 </p>
                              </form>
                           </div>
                           <div class="col-12 col-md-6 col-register-text">
                              <p class="title wd-login-divider "><span>Or</span></p>
                              <h2 class="wd-login-title">Register</h2>
                              <div class="registration-info">Registering for this site allows you to access your order status and history. Just fill in the fields below, and we'll get a new account set up for you in no time. We will only ask you for information necessary to make the purchase process faster and easier.</div>
                              {{--
                              <a href="#" rel="nofollow noopener" class="btn wd-switch-to-register" data-login="Login" data-login-title="Login" data-reg-title="Register" data-register="Register">Register</a>
                              --}}
                              <a href="{{route('register')}}" style="color:#333;" class="btn registerbtn">Register</a>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </article>
            <!-- #post -->
         </div>
         <!-- .site-content -->
      </div>
      <!-- .main-page-wrapper --> 
   </div>
   <!-- end row -->
</div>
<!-- end container -->


@endsection