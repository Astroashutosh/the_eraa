@extends('layouts.front.auth_app')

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


<!-- END SECTION BANNER --> 

<!-- START SECTION LOGIN --> 

<section class="section_bg">

  <div class="container">

      <div class="row">

          <div class="col-lg-12">

              <div class="authorize_box">

                  <div class="title_default_dark title_border text-center">

                      <h4 class="animation" data-animation="fadeInUp" data-animation-delay="0.2s">Verify OTP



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

                            <div class="alert alert-success">

                                {{ session('success') }}

                            </div>

                        @endif

                  <div id="error" class="text-danger"></div>

     <form class="login" method="POST" action="{{ route('verify.otp') }}" autocomplete="off" >

         @csrf

                          <div class="form-group col-md-12 animation" data-animation="fadeInUp" data-animation-delay="0.6s">

                           

                             <input type="text" class="form-control  {{ $errors->has('otp') ? ' is-invalid' : '' }}" name="otp" value="{{ old('otp') }}" maxlength="6"  autofocus  autocomplete="off" placeholder="One Time Password">

                              @if ($errors->has('otp'))

                        <span class="invalid-feedback">

                            <small>{{ $errors->first('otp') }}</small>

                        </span>

                   @endif 

                

                            </div>

                            

                            <div class="form-group col-md-12 text-center animation" data-animation="fadeInUp" data-animation-delay="0.8s">

                              <button class="btn btn-default btn-radius" type="submit">Verify OTP</button>

                            </div>

                            <div class="form-group col-md-12 text-center animation" data-animation="fadeInUp" data-animation-delay="0.9s">

                            <!--   <a class="forgot_pass" href="{{url('password/reset')}}">Forgot Password?</a> -->

                            </div>

                        </form>



                         <form class="d-inline" method="POST" action="{{ route('otp.resend') }}">

                        @csrf

                         <div class="form-group col-md-12 text-center animation" data-animation="fadeInUp" data-animation-delay="0.8s">

                              <button class="btn btn-primary btn-xs btn-radius" type="submit">Resend OTP</button>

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



<script>





</script>



@endsection





    