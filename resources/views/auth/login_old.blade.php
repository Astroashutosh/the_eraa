@extends('layouts.front.auth_app')

@section('title')

 
    {{$general->web_title}} | Login
@endsection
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


				                                 					<div class="sign-form">
						<div class="heading">
							<h4 class="title">
									Login
							</h4>
							<p class="subtitle">
									Sign in to your account to continue.
							</p>

               <p class="subtitle">

                  Connected Wallet : <span class='header_wallet_address'>Not Connected...</span> </p>
						</div>
					 

                        <form method="post" class="login form-group mb-0"  id='loginByWeb3' >
						    @csrf
                          
                                                         
                                                       
						  <button class="bigbtn btn-remove btn4"  name="login" type="submit">Connect Wallet</button>
                          
						  <p class="reg-text text-center mb-0">Don't have an account? <a href="{{route('register')}}">Register Now</a></p>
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


<!-- General JS Scripts -->


 
@endsection
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script> 
      <script src="https://cdnjs.cloudflare.com/ajax/libs/web3/1.5.2/web3.min.js" type="text/javascript"></script>


 @section('scripts')


 <script>
const web3 = new Web3(window.ethereum);

  async function getAccount() {

    if (web3) {
      try {
        const chainId = await ethereum.request({
          method: 'eth_chainId'
        });
        var numericChainID = Web3.utils.hexToNumber(chainId);
        if (numericChainID == 97) {
          const accounts = await ethereum.request({
            method: 'eth_requestAccounts'
          });
          const account = accounts[0];
         $(".header_wallet_address").html(account.substring(0, 5) + "..." + account.substring(35));
          return account;

        } else {
          toastr.error("Please select binance mainnet network on Wallet.");
          return Promise.reject("! Sorry something went wrong");
        }
      } catch (err) {
        toastr.error("Wallet not connected");
        return;
      }
    } else {
      alert("Wallet Not Detected.");
    }

  }

  getAccount();
  </script>



<script>
    




    $(document).ready(function() {  
        

     $("#loginByWeb3").submit(async function(e) {
        e.preventDefault();
            account = await getAccount();
            if(account){
             console.log(account);

              const inputField = `<input hidden type="text" name="wallet_address" value="${account}" >`;

               $('#loginByWeb3 button').before(inputField);
          var elm = $(".btn4");
                        elm.hide();
                        elm.after('<span style="color:black; display:block; text-align:center; padding-top:10px;" class="submit-loading">Loading.....</span>');

        $form = $(this);
        var formData = new FormData(this);

                                             $.ajax({
                                                 method: 'POST',
                                                 url: "{{route('loginByWeb3')}}",
                                                 data: formData,
                                                 cache: false,
                                                 contentType: false,
                                                 processData: false,
                                                 success: function(resp) {
                                                   //  resp = JSON.parse(resp);
                                                     if (resp.status == 200) {
                                                         window.location.href = resp.url;
                                                     } else {
                                                         toastr.error(resp.msg);
                                                     }
                                                     $(".submit-loading").remove();
                                                     elm.show();
                                                     return false;
                                                 },
                                                 error: function(xhr) {
                                              
                                                     $(".submit-loading").remove();
                                                     elm.show();
                                                     $('.error-msg').show();
                                                     $('.error-msg').html('');
                                                     $.each(xhr.responseJSON.errors, function(key, value) {
                                                         $('.error-msg').append('<li>' + value[0] + '</li');
                                                          toastr.error(value[0]);
                                                         console.log(value[0]);
                                                     });
                                                 },
                                             });

                                }
                });

        });



            </script>

            @endsection