@extends('layouts.front.app')
@section('title') | Contact Us @endsection
@section('content')

<div class="dashboard-menu before-login-menu d-flex flex-wrap justify-content-center">

    <span class="side-sidebar-close-btn"><i class="las la-times"></i></span>


    <div class="login-wrapper py-5 px-4">

        <h4 class="subtitle cl-white">My Account</h4>

        <form method="POST" class="sign-in-form">
                <label for="login-username">Username</label>

                <input type="text" class="form-control" name="username" id="login-username" value=""
                    placeholder="Username">
            </div>
            <div class="form-group">

                <label for="login-pass">Password</label>

                <input type="password" class="form-control" name="password" id="login-pass" placeholder="********">

            </div>









            <div class="form-group text-right pt-2">

                <button type="submit" class="login-button">Login</button>

            </div>



            <div class="pt-2 mb-0">

                <p class="create-accounts">

                    <a href="" class="mb-2">Forgot Password?</a>

                </p>

                <p class="create-accounts">
                    <span>Don't have an account? <a href="" class="link-color">Create An Account</a>
                    </span>

                </p>

            </div>

        </form>

    </div>
</div>

<div class="hero-section section-bg py-4">
    <div class="container">
        <ul class="breadcrumb">

            <li><a href="{{url('/')}}">Home</a></li>

            <li>Shipping and Delivery</li>

        </ul>
    </div>
</div>

<div class="padding-bottom padding-top">
    <div class="container">
        <p class="MsoNormal" style="margin-bottom:0.0001pt;"><span
                style="font-family:'Times New Roman', serif;"> </span><span
                style="font-family:'Times New Roman', serif;font-size:0.875rem;">After purchasing the item and
                making the payment, you can take it to the nearest depot yourself or the
                company will deliver it within 1 week.</span></p>
        <p></p>
    </div>
</div>

@endsection