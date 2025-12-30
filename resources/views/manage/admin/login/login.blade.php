
<!DOCTYPE HTML>
<html lang="zxx">

<head>
	<title>{{ config('app.name', 'Laravel') }} | Login</title>
	<!-- Meta tag Keywords -->
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta charset="UTF-8" />
	<meta name="keywords" content="Triple Forms Responsive Widget,Login form widgets, Sign up Web forms , Login signup Responsive web form,Flat Pricing table,Flat Drop downs,Registration Forms,News letter Forms,Elements" />
	<script>
		addEventListener("load", function () {
			setTimeout(hideURLbar, 0);
		}, false);

		function hideURLbar() {
			window.scrollTo(0, 1);
		}
	</script>
	<!-- Meta tag Keywords --> 
  <link rel="shortcut icon" href="{{asset('public/uploads/logo/'.general()->icon)}}"> 
	<!-- css files -->
	<link rel="stylesheet" href="{!! asset('public/admin_assets/css/style.css') !!}" type="text/css" media="all" />
	<!-- Style-CSS -->
	<link href="{!! asset('public/admin_assets/css/font-awesome.min.css') !!}" rel="stylesheet">
	<!-- Font-Awesome-Icons-CSS -->
	<!-- //css files -->

	<!-- web-fonts -->
	<link href="//fonts.googleapis.com/css?family=Roboto:100,100i,300,300i,400,400i,500,500i,700,700i,900,900i&amp;subset=cyrillic,cyrillic-ext,greek,greek-ext"
	 rel="stylesheet">
	<!-- //web-fonts -->
</head>
<style type="text/css">
	.alert-danger{
		color:red;
	}
</style>
<body>
	<div class="main-bg">
		<!-- title -->
		<h1>Welcome Login</h1>
		<!-- //title -->
		<div class="sub-main-w3">
			<div class="image-style2" style="min-height: 371px;float: left;
    width: 25%;">

			</div>
			<!-- vertical tabs -->
			<div class="vertical-tab">
			
				<div id="section1" class="section-w3ls">
					<input type="radio" name="sections" id="option1" checked>
					
					<article style="left: 0px;">
						
			
						
				 <form method="POST" action="{{ route('login') }}">
                     @csrf
				<h3 class="legend">Login Here</h3>	
			   @if ($message = Session::get('error'))
			   <div class="alert alert-danger alert-block">
			    <button type="button" class="close" data-dismiss="alert">×</button>
			    <strong>{{ $message }}</strong>
			   </div>
			   @endif

			   @if (count($errors) > 0)
			    <div class="alert alert-danger">
			     <ul>
			     @foreach($errors->all() as $error)
			      <li>{{ $error }}</li>
			     @endforeach
			     </ul>
			    </div>
			   @endif

							
							
							<div class="input">
								<span class="fa fa-envelope-o" aria-hidden="true"></span>
								<input type="text"  placeholder="Email Address" class="form-control{{ $errors->has('email') ? ' is-invalid' : '' }}" name="email" value="{{ old('email') }}" required autofocus>



                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
							</div>
							<div class="input">
								<span class="fa fa-key" aria-hidden="true"></span>
								<input type="password" placeholder="Password" name="password" id="password" required class="form-control{{ $errors->has('password') ? ' is-invalid' : '' }}" />
								<!--  @if ($errors->has('password'))
                                    <span class="invalid-feedback">
                                        <strong>{{ $errors->first('password') }}</strong>
                                    </span>
                                @endif -->
                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
							</div>
							 <!-- <div class="checkbox">
                                    <label>
                                        <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}> {{ __('Remember Me') }}
                                    </label>
                                </div> -->
                               <!--  <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>

                                    <label class="form-check-label" for="remember">
                                        {{ __('Remember Me') }}
                                    </label>
                                </div> -->
							 
							<input type="submit" class="btn  submit btn-submit1" value="Login" />

							@if (Route::has('password.request'))
                                   <!--  <a class="bottom-text-w3ls" href="{{ route('password.request') }}">
                                        {{ __('Forgot Your Password?') }}
                                    </a> -->
                                @endif
						</form>
					</article>
				</div>
				
				
			</div>
			<!-- //vertical tabs -->
			<div class="clear"></div>
		</div>
		<!-- copyright -->
		<div class="copyright">
			<h2>&copy; <?=date('Y');?> DSV Infosolutions. All rights reserved 
				
			</h2>
		</div>
		<!-- //copyright -->
	</div>

    <!-- Jquery Core Js -->
    <script src="{{asset('public/admin_assets/assets/plugins/jquery/dist/jquery.min.js')}}"></script>

    <!-- JQuery UI Js -->
    <script src="{{asset('public/admin_assets/assets/plugins/jquery-ui/jquery-ui.js')}}"></script>

    <!-- Bootstrap Core Js -->
    <script src="{{asset('public/admin_assets/assets/plugins/bootstrap/dist/js/bootstrap.min.js')}}"></script>
	
		
</body>

</html>