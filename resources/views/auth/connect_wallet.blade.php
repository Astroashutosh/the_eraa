@extends('layouts.front.app')
@section('title')
    | Verify OTP
@endsection
@section('content')
<style>
  .section_breadcrumb {
    padding: 0px 0 88px!important;
}
.banner_text{
  display: none!important;
}
</style>
<!-- START SECTION BANNER -->
<section class="blue_light_bg" style="height: 100px;padding: 5px 0px;">
</section>
<!-- END SECTION BANNER --> 
<!-- START SECTION LOGIN --> 
<section>
  <div class="container">
      <div class="row">
          <div class="col-lg-12">
              <div class="authorize_box">
                  <div class="title_default_dark title_border text-center">
                      <h4 class="animation" data-animation="fadeInUp" data-animation-delay="0.2s">Connect Tron Wallet
</h4>
                       <!--  <p class="animation" data-animation="fadeInUp" data-animation-delay="0.4s">Verify OTP</p> -->
                    </div>
                    <div class="field_form authorize_form">
                            @if ($message = Session::get('error'))
               <div class="alert alert-danger alert-block">            
                <strong>{{ $message }}</strong>
               </div>
               @endif
               @if (session('success'))
                            <div class="alert alert-danger">
                                {{ session('success') }}
                            </div>
                        @endif
                  <div id="error" class="text-danger"></div>
     <form class="login" method="POST" action="{{route('confirm.wallet.login')}}" autocomplete="off" >
         @csrf
                       
                            <div class="form-group col-md-12 text-center animation" data-animation="fadeInUp" data-animation-delay="0.8s">
                              <button class="btn btn-default btn-radius" type="submit">Continue with tron wallet </button>
                            </div>
                            <div class="form-group col-md-12 text-center animation" data-animation="fadeInUp" data-animation-delay="0.9s">
                              <input type="hidden" name="wallet_address" id="wallet_address">
                              <!-- <a class="forgot_pass" href="{{url('password/reset')}}">Forgot Password?</a> -->
                            </div>
                        </form>
                           
                    </div>
                </div>
                <div class="divider small_divider"></div>
                <div class="text-center">
                    <span class="animation" data-animation="fadeInUp" data-animation-delay="1s">Don't have an account?<a href="{{url('register')}}"> Register</a></span>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- END SECTION LOGIN --> 
@endsection
@section('scripts')
@include('../manage/smart_contract/common')
<script>

</script>
@endsection
    