@extends('layouts.front.auth_app')
@section('title')
   {{$general->web_title}}  | Forget Password
@endsection
@section('content')
<div class="hero-section section-bg py-4">
        <div class="container">
            <ul class="breadcrumb">
                <li>Forgot Password</li>
            </ul>
        </div>
    </div>

<div class="account-section padding-bottom padding-top">
    <div class="contact-thumb d-none d-lg-block">
       <img src="{{asset('public/assets/basic/images/frontend/login_page/login.png')}}" alt="login-bg">
    </div>
    <div class="container">
        <div class="row">
            <div class="col-md-7">
                <div class="section-header left-style">
                    <h3 class="title">Don&#039;t Worry</h3>
                    <p> Reset your password.</p>
                </div>
                <div class="field_form authorize_form">
                @if ($message = Session::get('error'))
                        <div class="alert alert-danger alert-block">
                            <strong>{{ $message }}</strong>
                        </div>
                        @endif
                        @if (session('success'))
                        <div class="alert alert-success">
                            {!! session('success') !!}
                        </div>
                        @endif
                        <div class="alert alert-danger error-msg alert-dismissible" style="display: none">
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            <ul></ul>
                        </div>
                        <div id="error" class="text-danger"></div>
                    <form method="POST" action="{{ route('send.reset.pass.link') }}" class="login contact-form mb-30-none">
                    @csrf
                        <div class="contact-group">
                            <label for="email">User Id</label>
                            <input id="text" type="user_id" name="user_id" value="{{ old('user_id') }}" placeholder="Enter Your UserId" required autocomplete="off" autofocus>

                            @if ($errors->has('user_id'))
                        <span class="invalid-feedback">
                            <small>{{ $errors->first('user_id') }}</small>
                        </span>
                        @endif 
                        </div>
                        <div class="contact-group">
                            <button type="submit" class="custom-button m-0 ml-auto">
                            Send Reset Link
                            </button>
                        </div>
                        <div class="text-center">
                                <span class="animation" data-animation="fadeInUp" data-animation-delay="1s">Back to
                                    Login<a href="{{url('login')}}"> Login</a></span>
                            </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('scripts')
<script src="{{ asset('public/web_assets/toastr/toastr.js') }}"></script>