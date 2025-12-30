<!DOCTYPE HTML>
<html lang="zxx">
<head>
    <title>Welcome | Admin Login</title>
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
                 <img height='100' width="100" alt="{{general()->web_title}}" src="{{asset('public/uploads/logo/'.general()->logo)}}" class="logo-img" />
              </div>
            <form class="login" action="{{route('admin.login')}}" method="POST"   id="loginqq" autocomplete="off">
                 @csrf
                 
                <p style="font-size: 14px;color: #00ad45;margin-left: 14px;font-weight: 700;"><span>Admin Login</span></p>
                <div class="login__field">
                    <i class="login__icon fa fa-user"></i>
                    <input type="text" class="login__input  {{ $errors->has('username') ? ' is-invalid' : '' }}" name="username" value="{{ old('username') }}"  autofocus  autocomplete="off" placeholder="UserId">
                </div>
                  @if ($errors->has('username'))
                        <span class="invalid-feedback">
                            <small>{{ $errors->first('username') }}</small>
                        </span>
                   @endif 
                <div class="login__field">
                    <i class="login__icon fa fa-lock"></i> <i class="login__icon-right fa fa-eye pshow"></i>
                    <input type="password" name="password" id="password"  class="login__input pass" placeholder="Password"  autocomplete="off">
                    <a href="{{url('password/reset')}}" class="flink">Forget Password</a>
                </div>
                 @if ($errors->has('password'))
                                    <span class="invalid-feedback">
                                        <small>{{ $errors->first('password') }}</small>
                                    </span>
                                @endif 
                   
                 <button class="button login__submit btn4">
                    <span class="button__text ">Log In Now</span>
                </button> 
                <br>

                  @if ($message = Session::get('error'))
               <div class="alert alert-danger alert-block">            
                <strong>{!! $message !!}</strong>
               </div>
               @endif
               @if (session('success'))
                            <div class="alert alert-success">
                                {!! session('success') !!}
                            </div>
                        @endif
                    <div class="alert alert-danger error-msg alert-dismissible" style="display: none" >
                      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                     <ul>
                     </ul>
                    </div>
                  <div id="error" class="text-danger"></div>
                {{-- <span style="color:red;">Site is maintainence mode please wait sometime..</span> --}}
            </form>
            <div class="social-login">
                {{--
                 <h4>Don’t have an account !  </h4>
                <div class="social-icons">
                    <a href="{{ url('register') }}"  class="social-login__icon">Register Now</a>
                    <!-- <a href="#" class="social-login__icon fa fa-facebook"></a>
                    <a href="#" class="social-login__icon fa fa-twitter"></a> -->
                </div>
                 --}}
            </div>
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
        <script src="{{ asset('public/web_assets/toastr/toastr.js')  }}" ></script>
<script>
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
  </script>
<script>
$("#login").submit(function(e)
{    e.preventDefault();
        $elm=$(".btn4");
        $elm.hide();
        $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');
        $form=$(this);
        var formData = new FormData(this);
        $.ajax({
            method: 'POST',
            url: "{{route('admin.login')}}",
            data:formData,
            cache:false,
            contentType: false,
            processData: false,
            success: function(respo) {
                resp=JSON.parse(respo);
               //alert(resp.url);
                if(resp.valid==1){
                  //  window.location.href=;
                    window.location.href=resp.url;
                 }else{
                    $('#error').html(resp.msg);
                    }
                $(".submit-loading").remove();
                $elm.show();
                return false;
            },
            error: function (xhr) {
              $(".submit-loading").remove();
              $elm.show();
              $('.error-msg').show();
              $('.error-msg ul').html('');
              $.each(xhr.responseJSON.errors, function(key,value) {
              $('.error-msg ul ').append('<li>'+value+'</li');
            });
           },
        });
});
</script>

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