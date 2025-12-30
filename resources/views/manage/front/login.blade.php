@extends('layouts.front.app')
@section('title') |  Login @endsection
@section('content')
 

<!-- Breadcrumb Area Start -->
<section class="breadcrumb-area">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <h4 class="title">
                    Login
                </h4>
                <ul class="breadcrumb-list">
                    <li>
                        <a href="#">
                            <i class="fas fa-home"></i>
                            Home
                        </a>
                    </li>
                    <li>
                        <span><i class="fas fa-chevron-right"></i> </span>
                    </li>
                    <li>
                        <a href="#">Login</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>
<!-- Breadcrumb Area End -->


	<!-- Signin Area Start -->
	<section class="auth">
		<div class="container">
		      
			<div class="row justify-content-center">
				<div class="col-lg-6 col-md-10">
				                                 					<div class="sign-form">
						<div class="heading">
							<h4 class="title">
									Login
							</h4>
							<p class="subtitle">
									Sign in to your account to continue.
							</p>
						</div>
						<form class="form-group mb-0" action="#" method="post">
						    
						  <input class="form-control " type="text" name="username" placeholder="User Name" value='' >
						   <div class="error-massage-id">
                                                        </div>
						  <input class="form-control" type="password" name="password" placeholder="Password" value='' >
						   <div class="error-massage-id">
                                                        </div>
						  <div class="custom-control custom-checkbox  d-flex">
							<input type="checkbox" class="custom-control-input" id="remember">
							<label class="custom-control-label ml-2" for="remember">Remember Me</label>
							<span class="ml-auto"><a href="forgot.html">Forgot Password ?</a></span>
						  </div>
						  <button class="bigbtn btn-remove"  name="login" type="submit">Log In</button>
						  <p class="reg-text text-center mb-0">Don't have an account? <a href="register.html">Register Now</a></p>
						</form>
					  </div>
				</div>
			</div>
		</div>
	</section>
	<!-- Signin Area End -->
	
	   <script>
    ( function($) {
  $(".btn-remove").click(function() {  
    $(this).css("display", "none");      
  });
} ) ( jQuery );
 
</script>
    
    
<style>
    .footer_pages {
    text-align: center;
}

.footer_pages a {
    margin-right: 10px;
}
</style>
@endsection