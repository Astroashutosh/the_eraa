<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="<?php echo e(asset('public/login_css/fonts/icomoon/style.css')); ?>">

    <link rel="stylesheet" href="<?php echo e(asset('public/login_css/css/owl.carousel.min.css')); ?>">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="<?php echo e(asset('public/login_css/css/bootstrap.min.css')); ?>">
    
    <!-- Style -->
    <link rel="stylesheet" href="<?php echo e(asset('public/login_css/css/style.css')); ?>">

    <title>CIN</title>
<style>
  .btn-primary{
    background-color: #1458e4 !important;
    border-color:#1458e4;
  }

  .container{

  background-color: white;
   box-shadow: 4px 4px 10px rgba(0, 0, 0, 0.5);
    padding: 2rem;
    
    border-radius: 5rem;
}
  
  </style>

  </head>
  <body>
  

  
  <div class="content">
    <div class="container">
      <div class="row">
        <div class="col-md-6 order-md-2">
          <img src="<?php echo e(asset('public/login_css/images/undraw_file_sync_ot38.svg')); ?>" alt="Image" class="img-fluid">
        </div>
        <div class="col-md-6 contents">
          <div class="row justify-content-center">
            <div class="col-md-8">

              <?php if($message = Session::get('error')): ?>
                        <div class="alert alert-danger alert-block" style="color:red;">
                            <strong><?php echo e($message); ?></strong>
                        </div>
                        <?php endif; ?>
                        <?php if(session('success')): ?>
                        <div class="alert alert-success" style="color:green;">
                            <?php echo session('success'); ?>

                        </div>
                        <?php endif; ?>
              <div class="mb-4">
              <h3 align='center'>Sign In <strong></strong></h3>
              <p class="mb-4"> </p>
            </div>
             <form method="post" class="login form-group mb-0"  id='loginByWeb3' >
                  <?php echo csrf_field(); ?>
                  <p class="subtitle text-center">

                  Connected Wallet : <span class='header_wallet_address'>Not Connected...</span> </p>
            <input   type="text" name="wallet_address" value=" " >
             
<button  class="btn text-white btn-block btn-primary bigbtn btn-remove btn4"  name="login" type="submit">Connect Wallet</button>
              </form>

        <a href="<?php echo e(route('register')); ?>">   <span class="d-block text-center my-4 text-muted"> REGISTER </span></a>
                
           
            </div>
          </div>
          
        </div>
        
      </div>
    </div>
  </div>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script> 
    <!-- <script src="<?php echo e(asset('public/login_css/js/jquery-3.3.1.min.js')); ?>"></script> -->
    <script src="<?php echo e(asset('public/login_css/js/popper.min.js')); ?>"></script>
    <script src="<?php echo e(asset('public/login_css/js/bootstrap.min.js')); ?>"></script>
    <script src="<?php echo e(asset('public/login_css/js/main.js')); ?>"></script>


      <script src="https://cdnjs.cloudflare.com/ajax/libs/web3/1.5.2/web3.min.js" type="text/javascript"></script>

 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" />

<!-- Toastr JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
 <script>
const web3 = new Web3(window.ethereum);

  async function getAccount() {

    if (web3) {
      try {
        const chainId = await ethereum.request({
          method: 'eth_chainId'
        });
        var numericChainID = Web3.utils.hexToNumber(chainId);
        if (numericChainID == 56) {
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

              // $('#loginByWeb3 button').before(inputField);
          var elm = $(".btn4");
                        elm.hide();
                        elm.after('<span style="color:black; display:block; text-align:center; padding-top:10px;" class="submit-loading">Loading.....</span>');

        $form = $(this);
        var formData = new FormData(this);

                                             $.ajax({
                                                 method: 'POST',
                                                 url: "<?php echo e(route('loginByWeb3')); ?>",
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

  </body>
</html><?php /**PATH /home/dsvinfos/public_html/the_era/resources/views/auth/loginbyme.blade.php ENDPATH**/ ?>