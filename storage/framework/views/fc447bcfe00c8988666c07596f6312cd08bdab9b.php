<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<title>The Eraa – Sign Up</title>

<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?php echo e(asset('public/login_css/css/bootstrap.min.css')); ?>">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

<style>
body {
  margin: 0;
  min-height: 100vh;
  font-family: 'Roboto', sans-serif;
  color: #00e3e8;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
      background: url(<?php echo e(asset('public/uploads/banner/loginbg.jpg')); ?>);
     /*  background: radial-gradient(circle at top right, #02121b, #030b13 60%, #000 100%); */

  background-size: cover;
  background-color: #010a0c;
}


    body::before {
      content: "";
   /*   position: absolute;
      width: 100%;
      height: 100%;
      background: url('https://media.licdn.com/dms/image/v2/C4E1BAQE4_BgkTuufUA/company-background_10000/company-background_10000/0/1603353263470/cpu_24_7_gmbh_cover?e=2147483647&v=beta&t=NrtiyFxVRJV3SAyjOFb2RfPDExX6EWwq45YBXoRrtZ8');
      background-size: cover; */
      opacity: 0.5;
      z-index: 0;
    }

 .welcome-text {
      text-align: center;
         padding-top: 30px;

      margin-bottom: 25px;
      position: relative;
      z-index: 2;
    }

    .welcome-text h2 {
      font-weight: 600;
      font-size: 28px;
      color: #fff;
      margin-bottom: 8px;
    }

    .welcome-text h2 span {
      color: #00e3e8;
    }

    .welcome-text p {
      color: #cdd7e1;
      font-size: 14px;
      margin: 0;
    }


/* Container */

 /* .container {
  position: relative;
  width: 400px;
  max-width: 90%;
  padding: 2.5rem 2.2rem;
  border-radius: 14px;
  background: linear-gradient(145deg, rgba(0, 20, 25, 0.98), rgba(0, 40, 50, 0.9));
  box-shadow:
    0 0 25px rgba(0, 227, 232, 0.15),
    inset 0 0 18px rgba(0, 227, 232, 0.05);
  border: 1px solid rgba(0, 227, 232, 0.25);
  
  z-index: 2;
  backdrop-filter: blur(10px);
  transition: all 0.3s ease-in-out;
}*/

  
  .container {
  position: relative;
  width: 400px;
  max-width: 90%;
  padding: 2.5rem 2.2rem;
  border-radius: 14px;
  
  /* translucent glass effect */
  background: rgba(0, 20, 25, 0.35); /* translucent base */
  backdrop-filter: blur(18px) saturate(180%);
  -webkit-backdrop-filter: blur(18px) saturate(180%);

  border: 1px solid rgba(0, 227, 232, 0.25);
  box-shadow:
    0 0 25px rgba(0, 227, 232, 0.15),
    inset 0 0 18px rgba(0, 227, 232, 0.05);

  transition: all 0.3s ease-in-out;
  z-index: 2;
}


/* Logo */
.logo {
  display: flex;
  justify-content: center;
  align-items: center;
  margin-bottom: 25px;
}

.logo img {
  width: 130px;
  filter: drop-shadow(0 0 10px rgba(0,227,232,0.6));
}

/* Floating input */
.floating-input {
  position: relative;
  margin-bottom: 1.5rem;
}

.floating-input input {
  width: 100%;
  padding: 14px 12px 10px;
  font-size: 15px;
  color: #00e3e8;
  background: transparent;
  border: 1px solid rgba(255, 255, 255, 0.25);
  border-radius: 6px;
  outline: none;
  transition: 0.3s ease;
}

.floating-input label {
  position: absolute;
  top: 13px;
  left: 12px;
  color: #9bbcc0;
  font-size: 14px;
  pointer-events: none;
  transition: all 0.3s ease;
}

.floating-input input:focus,
.floating-input input:valid {
  border-color: #00e3e8;
  box-shadow: 0 0 10px #00e3e8;
}

.floating-input input:focus + label,
.floating-input input:valid + label {
  top: -9px;
  left: 10px;
  background: #000f12;
  padding: 0 5px;
  color: #00e3e8;
  font-size: 12px;
}

/* Radio buttons */
.position-group {
  display: flex;
  justify-content: space-between;
  margin-bottom: 1.8rem;
}

.position-group label {
  color: #00e3e8;
  font-size: 14px;
}

/* Button */
/* .btn-primary {
  background: linear-gradient(90deg, #00e3e8 0%, #007d83 100%);
  border: none;
  color: #000;
  font-weight: 500;
  letter-spacing: 0.5px;
  border-radius: 6px;
  padding: 12px 0;
  transition: all 0.3s ease;
  box-shadow: 0 0 15px rgba(0, 227, 232, 0.4);
} */



   .btn-primary {
      background: #00e3e8;
      border: none;
      color: #000;
      font-weight: 600;
      width: 100%;
      padding: 10px;
      border-radius: 6px;
      margin-top: 15px;
      transition: 0.3s;
    }

.btn-primary:hover {
  box-shadow: 0 0 25px rgba(0, 227, 232, 0.7);
  transform: translateY(-1px);
}

/* Disabled */
.disabled {
  opacity: 0.6 !important;
  pointer-events: none !important;
}

/* Login link */
a.login-link {
  display: block;
  text-align: center;
  color: #00e3e8;
  margin-top: 20px;
  text-decoration: none;
  transition: 0.3s;
}

a.login-link:hover {
  color: #00faff;
}

/* Connected Wallet text */
.subtitle {
  color: #00e3e8;
  text-align: center;
  margin-bottom: 25px;
  font-size: 15px;
}
  
  select.form-control {
    background: transparent !important;
    color: #fff; /* or your preferred text color */
    border: 1px solid rgba(255,255,255,0.3); /* optional */
    appearance: none;        /* removes browser styling */
    -webkit-appearance: none;
    -moz-appearance: none;
}
  </style>
  

<style>
#fullScreenLoader {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.75);
    display: none;
    justify-content: center;
    align-items: center;
    z-index: 999999;
}
 
/* Spinner */
.spinner {
    width: 50px;
    height: 50px;
    border: 6px solid #fff;
    border-top-color: transparent;
    border-radius: 50%;
    animation: spin 0.8s linear infinite;
}
 
@keyframes  spin {
    to { transform: rotate(360deg); }
}
 
.loader-text {
    color: #fff;
    margin-top: 15px;
    font-size: 18px;
    text-align: center;
}
 
.loader-box {
    text-align: center;
}
</style>

</head>

<body>

  <!-- <div class="page-title">Welcome to The Eraa</div> -->
    <div class="welcome-text">
    <h2>Welcome to <span>The Eraa</span></h2>
    <!-- <p>Log in and continue your journey<br>to financial freedom</p> -->
  </div>

  <div class="container">
    <div class="logo">
      <img src="<?php echo e(asset('public/uploads/logo/'.general()->logo)); ?>" alt="The Eraa Logo">
    </div>

    <p class="subtitle">Connected Wallet: <span class='header_wallet_address'>Not Connected...</span></p>

    <form id="register" method="post" class="login form-group mb-0">
      <?php echo csrf_field(); ?>

      <div class="floating-input">
        <input type="text" name="sponsor_id" id="referral_id" autocomplete="off" value="<?php echo e(@$sponsor_id ? $sponsor_id : ''); ?>" <?php echo e(@$sponsor_id?'readonly':''); ?> required>
        <label for="referral_id"   <?php if(@$sponsor_id): ?> style="top: -9px; left: 10px; background: #000f12; padding: 0 5px;color: #00e3e8;font-size: 12px;"<?php endif; ?>  >Sponsor Wallet Address</label>
        <?php if(@$sponsor_id): ?>
          <input hidden id='ref_addre' type="text" name="ref_addre" value="<?php echo e($sponsor_id); ?>">
        <?php endif; ?>
        <span id="ref" style='font-size:0.7rem;'></span>
      </div>

      <div class="floating-input">
        <input type="text" name="name" id="name" autocomplete="off" required>
        <label for="name">Name</label>
      </div>

      <div class="floating-input">
        <input type="text" name="email" id="email" autocomplete="off" required>
        <label for="email">Email</label>
      </div>

      <div class="floating-input">
        <input type="password" name="password" id="password" autocomplete="off" required>
        <label for="email">Password</label>
      </div>
      
<select class='form-control' name='position' required > 
  <option disabled selected >SELECT POSITION</option>
  <option value="L" class="bg-dark text-white" >Left</option> 
  <option value="R" class="bg-dark text-white">Right</option> 
      </select>

    
      
      
      
      

      <input id='bnb_amount' hidden name='bnb_amount'>

      <button class="btn btn-primary btn-block bigbtn btn4 disabled" style='background:linear-gradient(135deg, #328087 0%, #00393f 50%, #00444a 100%); color:white;' type="submit" value="1" name="register" id="formvalidate" data-form="register">
        Create Account
      </button>
    </form>

    <a href="<?php echo e(route('login')); ?>" class="login-link">Already have an account? Login</a>
  </div>




<div id="fullScreenLoader">
    <div class="loader-box">
        <div class="spinner"></div>
        <p class="loader-text">Processing... Please wait</p>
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
   const web3 = new Web3(window.ethereum);

   async function getAccount() {

      if (web3) {
         try {
            const chainId = await ethereum.request({
               method: 'eth_chainId'
            });
            var numericChainID = Web3.utils.hexToNumber(chainId);
            if (numericChainID!=56) {
              switchToBSC();
            }

              const accounts = await ethereum.request({
                  method: 'eth_requestAccounts'
               });
               const account = accounts[0];
               $(".header_wallet_address").html(account.substring(0, 5) + "..." + account.substring(35));
               return account;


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
 window.addEventListener('load', getAccount);



     async function switchToANGH() {
    try {
      await window.ethereum.request({
        method: 'wallet_switchEthereumChain',
        params: [{
          chainId: '0x420A8'
        }]
      });
    } catch (error) {
      if (error.code === 4902) {
        await window.ethereum.request({
          method: 'wallet_addEthereumChain',
          params: [{  
            chainId: '0x420A8',  
            chainName: 'Angh Mainnet',
            rpcUrls: ['https://rpc.anghscan.org'],
            blockExplorerUrls: ['https://anghscan.org/'],
            nativeCurrency: {
              name: 'Angh Coin',
              symbol: 'ANGH',
              decimals: 18
            }
          }]
        });
      } else {
        console.error("Error switching to Angh Smart Chain:", error);
      }
    }
  }




async function switchToBSC() {
  try {
    await window.ethereum.request({
      method: 'wallet_switchEthereumChain',
      params: [{
        chainId: '0x38'   // BSC Mainnet
      }]
    });
  } catch (error) {
    if (error.code === 4902) {
      await window.ethereum.request({
        method: 'wallet_addEthereumChain',
        params: [{
          chainId: '0x38',
          chainName: 'Binance Smart Chain Mainnet',
          rpcUrls: ['https://bsc-dataseed.binance.org/'],
          blockExplorerUrls: ['https://bscscan.com/'],
          nativeCurrency: {
            name: 'BNB',
            symbol: 'BNB',
            decimals: 18
          }
        }]
      });
    } else {
      console.error("Error switching to Binance Smart Chain:", error);
    }
  }
}






</script>




<script>

  
//   const main_contract = "0x299c1B1fa14C205875643f46fBF3E3d7F5f2E3e7"; //main net angh
 
//  const usdt_token = "0xcb567B665b2Bd3039e035E03bcd54C50b5aD446E"; //main NET angh
 
 // const main_contract = "0xA588444b2b18e04667283b4bD9A6Bf3Cc3F2EEDA"; //test net bscscan
 //const usdt_token = "0xF78A55dB9391E9B689734BA3E45c1C3A5535A857"; //TEST NET bscscan

  const main_contract="0xa2a888a68f75415fe82c2e365504ac785f41f7a7";  //main net bscscan
 const usdt_token="0x55d398326f99059fF775485246999027B3197955";  //main net  bscscan

  const web3Instance = new Web3(window.ethereum);
  const mainContract = new web3Instance.eth.Contract(abi1, main_contract);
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



//    $("#register").submit(async function(e) {
//    e.preventDefault();
//      $elm = $(".btn4");
//          $elm.hide();
//          $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');
//   // const inputField = `<input hidden type="text" name="wallet_address" value="0x00000000000" >`;
//   //              const transactionField = `<input hidden type="text" name="register_transaction_hash" value="0x00000000000" >`;

//   //              $('#register button').before(inputField);
//   //               $('#register button').before(transactionField);
           
  
//   account = await getAccount();
      
//      if (account) {

//          const inputField = `<input hidden type="text" name="wallet_address" value="${account}" >`;
//  $('#register button').before(inputField);
//                $form = $(this);
//                var formData = new FormData(this);
//                $.ajax({
//                   method: 'POST',
//                   url: "<?php echo e(route('register')); ?>",
//                   data: formData,
//                   cache: false,
//                   contentType: false,
//                   processData: false,
//                   success: function(resp) {
                      
                  
//                   // resp = JSON.parse(resp);
//                        console.log(resp.msg);
//                      $(".submit-loading").remove();
//                      $elm.show();
//                      if (resp.valid == 1) {

//                         toastr.success(resp.msg);
//                         window.location.href = resp.url;

//                      } else if (resp.valid == 2) {

//                         redirect_notify(resp.msg, "Please wait a moment..", resp.url, "success");
//                      } else {

//                         toastr.error(resp.msg);
//                         //$('#error').html(resp.msg);
//                      }

//                      return false;
//                   },
//                   error: function(xhr) {
//                      $(".submit-loading").remove();
//                      $elm.show();
                     
//                      $.each(xhr.responseJSON.errors, function(key, value) {

//                         toastr.error(value);
                       
//                      });
//                   },
//                });

//              }else{      
//  toastr.error('Wallet address not found');
//              }


//    });



  
$("#register").submit(async function (e) {
    e.preventDefault();

    let form = this;

    // STEP A: Get wallet address first
    let account = await getAccount();
    if (!account) {
        toastr.error("Wallet address not found!");
        return;
    }

    // Add wallet field only once
    if (!$("input[name='wallet_address']").length) {
        $(form).prepend(`<input type="hidden" name="wallet_address" value="${account}">`);
    }

    let formData = new FormData(form);

  
    // STEP 1: Validate first
    $.ajax({
        method: "POST",
        url: "<?php echo e(route('register.validate')); ?>",
        data: formData,
        processData: false,
        contentType: false,

        success: async function (resp) {
            $(".submit-loading").remove();
            $(".btn4").show();

            // Validation failed
            if (resp.status == 0) {
                $.each(resp.errors, function (key, val) {
                    toastr.error(val[0]);
                });
                return;
            }

            // Validation Success
            if (resp.status == 1) {
               // toastr.success(resp.msg);

                // NOW Submit Final Form
               
                const registration_amount=resp.registration_amount;
               
                const sponsor_wallet_address=resp.sponsor_address;
                const account = await getAccount();
                 if (!account) return;
                 
                if (registration_amount == "" || registration_amount == 0) {
                toastr.error('!Something went wrong registration amount is invalid');
                return;
                }
            
        const valueString = '1000000000000000000';

      //  alert(registration_amount);
        const amount = new BigNumber(valueString).times(registration_amount).toString(10);
        const direct_income = new BigNumber(valueString).times(resp.direct_income).toString(10);
        const pool_entry=resp.pool_entry;


        const gasPrice = await getGasPrice();
        console.log(amount + "amount");
        console.log(gasPrice + "gas price");
        let confirmationText;
        let stakeMethodArg;
     
        confirmationText = `You are Paying ${registration_amount} USDT.`;
        stakeMethodArg = 1;

      

if (confirm(confirmationText)) {
 
    $(".btn4").hide();
    $(".btn4").after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');
 
 $("#fullScreenLoader .loader-text").html(
    `Warning: Do NOT press back, close, or reload the page during the transaction.<br>
     Any interruption may lead to permanent loss of funds, and you will be solely<br>
     responsible for such loss.`
);

    $("#fullScreenLoader").fadeIn();
 
 
    try {
 
        await usdtContract.methods.approve(main_contract, amount).send({
            from: account,
            gasPrice
        });
 
        var transactionHash = '';
 
         await mainContract.methods.register(amount,sponsor_wallet_address,direct_income,pool_entry)
            .send({
                from: account,
                gasPrice
            })
            .on('transactionHash', function (hash) {
                transactionHash = hash;
            })
            .on('receipt', function (receipt) {
                console.log('Transaction Receipt:', receipt);
            })
            .on('error', function (error, receipt) {
                console.error('Register Error:', error);
                alert('Something went wrong during the staking process.');
            });
 
 
        if (transactionHash !== '') {
 
            const transactionField = `<input hidden type="text" name="register_transaction_hash" value="${transactionHash}" >`;
            $('#register button').before(transactionField);
 
            let submitData = new FormData(form);
 
            $.ajax({
                method: "POST",
                url: "<?php echo e(route('register')); ?>",
                data: submitData,
                processData: false,
                contentType: false,
 
                success: function (resp) {
 
                    $(".submit-loading").remove();
                    $(".btn4").show();
                    $("#fullScreenLoader").fadeOut();
 
                    if (resp.valid == 1) {
                        toastr.success(resp.msg);
                        window.location.href = resp.url;
                    }
                    else if (resp.valid == 2) {
                        redirect_notify(resp.msg, "Please wait..", resp.url, "success");
                    }
                    else {
                        toastr.error(resp.msg);
                    }
                },
 
                error: function (xhr) {
                    $(".submit-loading").remove();
                    $(".btn4").show();
                    $("#fullScreenLoader").fadeOut();
 
                    $.each(xhr.responseJSON.errors, function (key, val) {
                        toastr.error(val);
                    });
                }
            });
 
        } else {
            toastr.warning('Transaction hash was not captured.');
            $(".submit-loading").remove();
            $(".btn4").show();
            $("#fullScreenLoader").fadeOut();
            return false;
        }
 
 
    } catch (error) {
 
        $(".submit-loading").remove();
        $(".btn4").show();
        $("#fullScreenLoader").fadeOut();
 
        toastr.error("Transaction Cancelled from MetaMask!");
        console.error("MetaMask Error:", error);
    }
 
}



            }
        },

        error: function () {
            $(".submit-loading").remove();
            $(".btn4").show();
            toastr.error("Server error!");
        }
    });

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
               $('#ref').html("<i  style='color:white;font-size:16px;'>" + resp.uname + "</i>");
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
               $('#ref').html("<i  style='color:white;font-size:16px;'>" + resp.uname + "</i>");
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
       
       
   </script>


   <?php endif; ?>
 



</body>
</html>
<?php /**PATH E:\xampp\htdocs\my_projects\the_eraa\resources\views/auth/register.blade.php ENDPATH**/ ?>