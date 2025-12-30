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
   <link rel='stylesheet' href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css">
    <title>CIN</title>
<style>
  .btn-primary{
    background-color: #1458e4 !important;
    border-color:#1458e4;
  }

   .disabled{
      opacity:0.6 !important;
      pointer-events: none !important;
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
  <style>
  #loading-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.7);
    z-index: 9999;
    display: none;
    align-items: center;
    justify-content: center;
    flex-direction: column;
    color: white;
    text-align: center;
    padding: 20px;
  }

  .spinner {
    border: 4px solid #f3f3f3;
    border-top: 4px solid #1458e4;
    border-radius: 50%;
    width: 60px;
    height: 60px;
    animation: spin 1s linear infinite;
    margin-bottom: 20px;
  }

  @keyframes  spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
  }
</style>

<div id="loading-overlay">
  <div class="spinner"></div>
  <div>
    <strong>Note:</strong> After successful payment,<br>
    please stay on the page for <strong>60 seconds</strong><br>
    to ensure your transaction is fully processed.
  </div>
</div>


  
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
              <h3 align='center'>Sign Up <strong></strong></h3>
              <p class="mb-4"> </p>
            </div>
            
              <form id="register" method="post" class="login form-group mb-0">
                 
                  <?php echo csrf_field(); ?>

               
                  <p class="subtitle text-center d-none" style='color:black;' >

                  Connected Wallet : <span class='header_wallet_address'   >Not Connected...</span> </p>
            
         
                  <div class="form-group first my-3 py-3">
                     <label for="sponsor_id" class="txtlbl">    <?php if(!@$sponsor_id): ?> Sponsor Id* <?php endif; ?><span class="text-danger"></span></label>
                     <input type="text" class="form-control mb-0" name="sponsor_id" id="referral_id" autocomplete="off" value="<?php echo e(@$sponsor_id ? $sponsor_id : ''); ?>" <?php echo e(@$sponsor_id?'readonly':''); ?> required title="Sponsor Id is required">
                <?php if(@$sponsor_id): ?>
                   <input hidden id='ref_addre' type="text" name="ref_addre" value="<?php echo e($sponsor_id); ?>" >
                <?php endif; ?>
                   <span id="ref" style='font-size:0.7rem; margin-bottom:5px;'></span>
                   <?php if($errors->has('sponsor_id')): ?>
                           <span class="invalid-feedback">
                              <small><?php echo e($errors->first('sponsor_id')); ?></small>
                           </span>
                           <?php endif; ?>
                           <?php if($message = Session::get('error1')): ?>
                           <span class="invalid-feedback">
                              <small><?php echo e($message); ?></small>
                           </span>
                           <?php endif; ?>
                 
              </div>

                <div class="form-group first mb-5">

                     <label for="name" class="txtlbl"> Name<span class="text-danger">*</span></label>
                   <input type="text" class="form-control mb-0" name="name" id="name" autocomplete="off"   required title="Name is required">  
              </div>
              <div class="form-group first mb-5">

                     <label for="email" class="txtlbl"> Email<span class="text-danger">*</span></label>
                   <input type="text" class="form-control mb-0" name="email" id="email" autocomplete="off"   required title="Email is required">  
              </div>

               <div class="form-group first mb-5">

                     <label for="email" class="txtlbl"> Password<span class="text-danger">*</span></label>
                   <input type="password" class="form-control mb-0" name="password" id="password" autocomplete="off"   required title="Password is required">  
              </div>


              <div class="form-group first">
    
    <br>
    <label style="color:black;">
        <input type="radio" name="position" value="L"  checked <?php if(@$position == 'left'): ?> checked <?php endif; ?>>
        Left
    </label>
    
    <label style="margin-left: 85%; color:black;">
        <input type="radio" name="position" value="R" <?php if(@$position == 'right'): ?> checked <?php endif; ?>>
        Right
    </label>
</div>



                  

               <input id='bnb_amount' hidden name='bnb_amount' >
               <button   class="btn text-white btn-block btn-primary bigbtn btn4 disabled" type="submit" value="1" name="register" id="formvalidate" data-form="register" type="submit">Create Account</button>

 
              </form>
              <!-- <br>

 <button  class="btn text-white btn-block btn-primary bigbtn btn-remove btn5" onclick='getAccount()' name="connect_wallet" type="button">Connect Wallet</button> -->

        <a href="<?php echo e(route('login')); ?>">   <span class="d-block text-center my-4 text-muted"> LOGIN </span></a>
                
           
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
<script src="https://cdn.jsdelivr.net/npm/bignumber.js@9.1.2/bignumber.min.js"></script>
 
<script src="<?php echo e(asset('public/front/js/abi.js')); ?>"></script>
 
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" />

<!-- Toastr JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
  



<script>
  async function setBNB() {
    const url = 'https://rest.coinapi.io/v1/exchangerate/USD/BNB';
    const apiKey = '244aaf18-8857-4052-8089-2a794d1ec9d3';

    try {
      const response = await fetch(url, {
        method: 'GET',
        headers: {
          'Accept': 'text/plain',
          'X-CoinAPI-Key': apiKey
        }
      });

      const data = await response.json();
      const eth_rate = data.rate;
      const eth_amount = 4 * eth_rate;

      console.log(eth_amount);
      $("#bnb_amount").val(eth_amount.toFixed(5));
      console.log(data);

      return eth_amount;  // Return value to be used after function finishes
    } catch (error) {
      console.error('Error:', error);
      throw error;  // Rethrow error if you want to handle it outside
    }
  }
</script>


<script>
   const web3 = new Web3(window.ethereum);

   async function getAccount() {

      if (web3) {
         try {
            const chainId = await ethereum.request({
               method: 'eth_chainId'
            });
            var numericChainID = Web3.utils.hexToNumber(chainId);
            if (numericChainID==56) {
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


    async function getGasPrice() {
    try {
      return await web3.eth.getGasPrice();
    } catch (error) {
      console.error("Error fetching gas price:", error);
      return null;
    }
  }
 //  getAccount();
</script>




<script>

//     const main_contract = "0x15be2A2882aC8D982E9C4b1f255fFE683524772f"; //test net
//   const usdt_token = "0xF78A55dB9391E9B689734BA3E45c1C3A5535A857"; //TEST NET


  //const main_contract="0x83d450a0EDbc2cD42E9D1158Ef376849Ba932594";  //main net
   const main_contract="0x3AEf45F9847461C0BEEC97dC502e0E7372e09D33";  //main net
  const usdt_token="0x55d398326f99059fF775485246999027B3197955";  //main net  

  const web3Instance = new Web3(window.ethereum);
  const mainContract = new web3Instance.eth.Contract(e, main_contract);
  const usdtContract = new web3Instance.eth.Contract(usdt, usdt_token);



 

   $("#register666").submit(async function(e) {
      e.preventDefault();
      account = await getAccount();
      var token = "<?php echo e(csrf_token()); ?>";
      if (account) {

  const url = new URL("<?php echo e(route('check_account')); ?>");
  url.searchParams.append("account", account);

             
fetch(url)
    .then(response => response.json())
    .then(async data => {
      console.log(data.valid);
      if (data.valid === true) {
        // Account exists
    

  try {
           
        const stakeAmount = 4;
          $elm = $(".btn4");
        // const stakeCurrency = $('#stake_currency').val();
        const valueString = '1000000000000000000';
        const amount = new BigNumber(valueString).times(stakeAmount).toString(10);
        const gasPrice = await getGasPrice();
        console.log(amount + "amount");
        console.log(gasPrice + "gas price");
        let confirmationText;
        let stakeMethodArg;
        if (stakeAmount!==4) {
          toastr.error('Registration amount should be ' + stakeAmount + ' $' );
          return;
        }
        confirmationText = `You are paying ${stakeAmount} USDT.`;
        stakeMethodArg = 1;

        if (confirm(confirmationText)) {

        
         $elm.hide();
         $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');
       $("#loading-overlay").fadeIn();
         
          await usdtContract.methods.approve(main_contract, amount).send({
            from: account,
            gasPrice
          });
          var transactionHash = '';
          const referdata = $('#ref_addre').val();
           console.log(referdata);
          await mainContract.methods.register(referdata)
            .send({
              from: account,
              gasPrice
            })
            .on('transactionHash', function(hash) {
              console.log('Transaction Hash:', hash);
              transactionHash = hash;
            })
            .on('receipt', function(receipt) {
              console.log('Transaction Receipt:', receipt);
              // toastr.success('Transaction was successfully completed.');
            })
            .on('error', function(error, receipt) {
              console.error('Error:', error);
              if (receipt) {
                console.error('Error Receipt:', receipt);
              }
          
              alert('Something went wrong during the Registration process.');
                $("#loading-overlay").fadeOut();
            });

            if (transactionHash !== '') {
               const inputField = `<input hidden type="text" name="wallet_address" value="${account}" >`;
               const transactionField = `<input hidden type="text" name="register_transaction_hash" value="${transactionHash}" >`;

               $('#register button').before(inputField);
                $('#register button').before(transactionField);
               console.log(account);

               $form = $(this);
               var formData = new FormData(this);
               $.ajax({
                  method: 'POST',
                  url: "<?php echo e(route('register')); ?>",
                  data: formData,
                  cache: false,
                  contentType: false,
                  processData: false,
                  success: function(resp) {
                     resp = JSON.parse(resp);
                     $(".submit-loading").remove();
                     $elm.show();
                       $("#loading-overlay").fadeOut();
                     if (resp.valid == 1) {

                        toastr.success(resp.msg);
                        window.location.href = resp.url;

                     } else if (resp.valid == 2) {

                        redirect_notify(resp.msg, "Please wait a moment..", resp.url, "success");
                     } else {

                        toastr.error(resp.msg);
                        //$('#error').html(resp.msg);
                     }

                     return false;
                  },
                  error: function(xhr) {
                     $(".submit-loading").remove();
                     $elm.show();
                       $("#loading-overlay").fadeOut();
                     // $('.error-msg').show();
                     $('#error').html('');
                     $('.error').html('');
                     $.each(xhr.responseJSON.errors, function(key, value) {
                        toastr.error(value);
                        // if (key == 'agree_terms') {
                        //    $('#error_terms').html("<br><span class='error text-danger'>" + value + "</span>");
                        // } else if (key == 'country' || key == 'state' || key == 'billing_country' || key == 'billing_state') {
                        //    $('select[name=' + key + ']').after("<span class='error text-danger'>" + value + "</span>");
                        // } else {
                        //    $('input[name=' + key + ']').after("<span class='error text-danger'>" + value + "</span>");
                        // }
                     });
                  },
               });



            } else {

               alert('!!Transaction Unsuccessful');
                 $("#loading-overlay").fadeOut();
            }
      
         }


         } catch (err) {

            $(".submit-loading").remove();
            $elm.show();
              $("#loading-overlay").fadeOut();
            console.error("Transaction failed", err);
              toastr.error(err);
         } finally {

            $(".submit-loading").remove();
            $elm.show();
              $("#loading-overlay").fadeOut();

         }




      

  } else {
        toastr.error('Account Already Exists');
      }



    })
    .catch(error => {
      console.error('Error:', error);
        $("#loading-overlay").fadeOut();
    });
      
                   
       
     





      }
   });



   $("#register").submit(async function(e) {
   e.preventDefault();
     $elm = $(".btn4");
         $elm.hide();
         $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');
  // const inputField = `<input hidden type="text" name="wallet_address" value="0x00000000000" >`;
  //              const transactionField = `<input hidden type="text" name="register_transaction_hash" value="0x00000000000" >`;

  //              $('#register button').before(inputField);
  //               $('#register button').before(transactionField);
           
  
  //account = await getAccount();
      
     // if (account) {

        //  const inputField = `<input hidden type="text" name="wallet_address" value="${account}" >`;
 //$('#register button').before(inputField);
               $form = $(this);
               var formData = new FormData(this);
               $.ajax({
                  method: 'POST',
                  url: "<?php echo e(route('register')); ?>",
                  data: formData,
                  cache: false,
                  contentType: false,
                  processData: false,
                  success: function(resp) {
                      
                  
                  // resp = JSON.parse(resp);
                       console.log(resp.msg);
                     $(".submit-loading").remove();
                     $elm.show();
                     if (resp.valid == 1) {

                        toastr.success(resp.msg);
                        window.location.href = resp.url;

                     } else if (resp.valid == 2) {

                        redirect_notify(resp.msg, "Please wait a moment..", resp.url, "success");
                     } else {

                        toastr.error(resp.msg);
                        //$('#error').html(resp.msg);
                     }

                     return false;
                  },
                  error: function(xhr) {
                     $(".submit-loading").remove();
                     $elm.show();
                     
                     $.each(xhr.responseJSON.errors, function(key, value) {

                        toastr.error(value);
                       
                     });
                  },
               });

          //    }else{      
 //toastr.error('Wallet address not found');
           //   }


   });




   $(document).on('input', '#referral_id', function() {
      var ref_id = $('#referral_id').val();
      var token = "<?php echo e(csrf_token()); ?>";
      var postion = $('#position').val();
      $('input[name=sponsor_name]').val('');
      $.ajax({
         type: "POST",
         url: "<?php echo e(route('get.ref.id')); ?>",
         data: {
            'ref_id': ref_id,
            '_token': token
         },
         success: function(data) {
            $("#ref").html(data);
            var resp = JSON.parse(data);
            if (resp.valid == 1) {
               $('input[name=sponsor_name]').val(resp.uname);
               $('#ref').html("<span class='text-success'>" + resp.uname + "</span>");
               var reffield = `<input hidden id='ref_addre' type="text" name="ref_addre" value="${resp.referral_wallet_address}" >`;
               $('#register button').before(reffield);
               // console.log( $('#register button'));
               $("#register button").removeClass("disabled");
             
            } else {
                 $("#register button").addClass("disabled");
               $('#ref').html(resp.msg);
            }
            // if (postion == null || postion == 'L' || postion == 'R') {
            //    updateHand()
            // }
         }
      });
   });


    



   </script>

   <?php if(@$sponsor_id): ?>
     <script>
  $("#register button").removeClass("disabled");
   </script>

   <?php endif; ?>
 

  </body>
</html><?php /**PATH C:\xampp\htdocs\rehan\EMIRROI\resources\views/auth/register.blade.php ENDPATH**/ ?>