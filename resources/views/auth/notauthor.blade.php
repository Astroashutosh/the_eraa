<!DOCTYPE HTML>
<html lang="zxx">
<head>
    <title>Welcome | Login</title>
     <link rel="shortcut icon" href="{{asset('public/uploads/logo/'.general()->icon)}}"> 
    <!-- Meta tag Keywords -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta charset="UTF-8" />
    <meta name="keywords" content="" />
    <script>
        addEventListener("load", function () {
            setTimeout(hideURLbar, 0);
        }, false);
        function hideURLbar() {
            window.scrollTo(0, 1);
        }
    </script>
    <!-- Meta tag Keywords -->
    <!-- css files -->
    <link rel="stylesheet" href="{!! asset('public/admin_assets/css/style.css') !!}" type="text/css" media="all" />
    <!-- Style-CSS -->
    <link href="{!! asset('public/admin_assets/css/font-awesome.min.css') !!}" rel="stylesheet">
    <!-- Font-Awesome-Icons-CSS -->
    <link rel="stylesheet" href="{!! asset('public/css/login.css') !!}" type="text/css" media="all" />
    <link href="{{ asset('public/web_assets/toastr/toastr.css') }}" rel="stylesheet" type="text/css" />
   {!! NoCaptcha::renderJs() !!}
<style>
    .text-danger{
        color: red;
    }
</style>
</head>
<body>
<div class="container">
    <div class="screen">
        <div class="screen__content">
            <div class="logo section">
                 <img alt="{{general()->web_title}}" src="{{asset('public/uploads/logo/'.general()->logo)}}" class="logo-img" />
              </div>
            @if (Session::has('alert'))
                <div class="alert alert-danger">{{ Session::get('alert') }}</div>
            @endif
            @if (Session::has('message'))
                <div class="alert alert-success">{{ Session::get('message') }}</div>
            @endif
            @if (Session::has('success'))
                <div class="alert alert-success">{{ Session::get('success') }}</div>
            @endif
            
            @if(Auth::user()->emailv != '1')
            <div class="content">
                <div class="text-center">Please verify your Email</div>
                <div class="card-body text-center">
                    <p>Your Email address:</p>
                    <h3>{{Auth::user()->email}}</h3>
                    <form action="{{route('sendemailver')}}" method="POST">
                        {{csrf_field()}}
                        <button type="submit" class="btn btn-lg btn-block btn-primary">Send Verification Code</button>
                    </form>
                </div>
            </div>

            <form class="emailverify" action="{{route('emailverify')}}" method="POST" id="loginqq">
              {{csrf_field()}}
              <div class="login__field">
                  <i class="login__icon fa fa-user"></i>
                  <input type="text" class="login__input  {{ $errors->has('code') ? ' is-invalid' : '' }}" name="code" value="{{ old('code') }}"  autofocus  autocomplete="off" placeholder="Enter Verification Code">
              </div>
                         
              <button class="button login__submit btn4" type="submit">
                  <span class="button__text ">Verify</span>
              </button> 
            </form>
            @endif

        </div>
        <div class="screen__background">
            <span class="screen__background__shape screen__background__shape4"></span>
            <span class="screen__background__shape screen__background__shape3"></span>      
            <span class="screen__background__shape screen__background__shape2"></span>
            <span class="screen__background__shape screen__background__shape1"></span>
        </div>      
    </div>
</div>
<!-- Jquery Core Js -->
<script src="{{asset('public/admin_assets/assets/plugins/jquery/dist/jquery.min.js')}}"></script>
<!-- JQuery UI Js -->
<script src="{{asset('public/admin_assets/assets/plugins/jquery-ui/jquery-ui.js')}}"></script>
<!-- Bootstrap Core Js -->
<script src="{{asset('public/admin_assets/assets/plugins/bootstrap/dist/js/bootstrap.min.js')}}"></script>
<script src="{{ asset('public/web_assets/toastr/toastr.js')}}"></script>

@if(Session::has('msg'))
<script>
 toastr.success("{{Session::get('msg')}}");
</script>
@endif
@if(Session::has('delmsg'))
<script>
 toastr.error("{{Session::get('delmsg')}}");
</script>
@endif
</body>
</html>