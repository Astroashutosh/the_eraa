@extends('layouts.front.auth_app')
@section('title')
| Reset Password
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
                <div id="error" class="text-danger"></div>
                    <form method="POST" action="{{ route('reset.password.post') }}" class="login contact-form mb-30-none">
                    @csrf
                        <div class="contact-group">
                            <input type="hidden" name="token" value="{{ $token }}">
                            <input id="email" type="hidden" name="email" value="{{ $email ?? old('email') }}">
                            <input type="password" class="form-control pass  {{ $errors->has('password') ? ' is-invalid' : '' }}" id="password" name="password" placeholder="New Password">

                                @if ($errors->has('password'))
                                <span class="invalid-feedback">
                                    <small>{{ $errors->first('password') }}</small>
                                </span>
                                @endif
                        </div>
                        <div class="contact-group">
                        <input type="password"
                                    class="form-control cpass {{ $errors->has('password_confirmation') ? ' is-invalid' : '' }}"
                                    id="cpassword" name="password_confirmation" placeholder="Confirm Password">
                                @if ($errors->has('password_confirmation'))
                                <span class="invalid-feedback">
                                    <small>{{ $errors->first('password_confirmation') }}</small>
                                </span>
                                @endif
                        </div>
                        <div class="contact-group">
                            <button type="submit" class="custom-button m-0 ml-auto">
                            Reset Password
                            </button>
                        </div>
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
                            <div class="text-center">
                            <span class="animation" data-animation="fadeInUp" data-animation-delay="1s">Back to Login<a href="{{url('login')}}"> Login</a></span>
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