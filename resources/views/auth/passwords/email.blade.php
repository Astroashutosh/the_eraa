@extends('layouts.front.auth_app')
@section('title')
   {{$general->web_title}}  | Forget Password
@endsection
@section('content')
<div class="main-page-wrapper">
<div class="page-title  page-title-default title-size-small title-design-centered color-scheme-dark" style="">
      <div class="container">
         <h1 class="entry-title title">
            Forgot Password                             
         </h1>
      </div>
   </div>

    <div class="container">
    <div class="site-content col-lg-12 col-12 col-md-12" role="main">
        <article id="post-12" class="post-12 page type-page status-publish hentry">
        <div class="entry-content">
            <div class="woocommerce">
            <link rel="stylesheet" id="wd-woo-page-login-register-css" href="{{asset('public/new_front_assets/themes/woodmart/css/parts/woo-page-login-register.minc30a.css?ver=7.2.4')}}" type="text/css" media="all" />
            <div class="woocommerce-notices-wrapper"></div>
            <div class="row">
            <div class="col-md-3"></div>
            <div class="col-md-6">
                @if ($message = Session::get('error'))
                        <div class="alert alert-danger alert-block" style="color:red;">
                            <strong>{{ $message }}</strong>
                        </div>
                        @endif
                        @if (session('success'))
                        <div class="alert alert-success" style="color:green;">
                            {!! session('success') !!}
                        </div>
                        @endif
                        <div class="alert alert-danger error-msg alert-dismissible" style="display: none">
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            <ul></ul>
                        </div>
                        <div id="error" class="text-danger"></div>
                    <form method="POST" action="{{ route('send.reset.pass.link') }}" class="login woocommerce-form woocommerce-form-login">
                    @csrf
                        <p class="woocommerce-FormRow woocommerce-FormRow--wide form-row form-row-wide form-row-username">
                            <label for="username">User Id&nbsp;<span class="required">*</span></label>
                            <input type="text" class="woocommerce-Input woocommerce-Input--text input-text" name="user_id" id="user_id" value="{{ old('user_id') }}" />
                            @if ($errors->has('user_id'))
                        <span class="invalid-feedback">
                            <small>{{ $errors->first('user_id') }}</small>
                        </span>
                        @endif              
                        </p>
                        <div class="contact-group">
                            <button type="submit" class="button woocommerce-button woocommerce-form-login__submit">
                            Send Reset Link
                            </button>
                        </div>
                        <p class="login-form-footer">
                            <a href="{{url('login')}}" class="woocommerce-LostPassword lost_password">Back to Login</a>
                        </p>
                    </form>
            </div>
            <div class="col-md-3"></div>
            </div>
        </div>
    </article>
</div>
</div>
</div>
</div>
@endsection
@section('scripts')
<script src="{{ asset('public/web_assets/toastr/toastr.js') }}"></script>

@endsection



