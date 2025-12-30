<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{asset('public/login_css/fonts/icomoon/style.css')}}">

    <link rel="stylesheet" href="{{asset('public/login_css/css/owl.carousel.min.css')}}">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{asset('public/login_css/css/bootstrap.min.css')}}">
    
    <!-- Style -->
    <link rel="stylesheet" href="{{asset('public/login_css/css/style.css')}}">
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
  

  
  <div class="content">
    <div class="container">
      <div class="row">
        <div class="col-md-6 order-md-2">
          <img src="{{asset('public/login_css/images/undraw_file_sync_ot38.svg')}}" alt="Image" class="img-fluid">
        </div>
        <div class="col-md-6 contents">
          <div class="row justify-content-center">
            <div class="col-md-8">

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
              <div class="mb-4">
              <h3 align='center'>Sign Up ......<strong></strong></h3>
              <p class="mb-4"> </p>
            </div>
            
              <form id="register" method="post" class="login form-group mb-0">
                 
                  @csrf

                     <p class="subtitle text-center" style='color:black;'  >

                  Registraion Fees  : <span class=''>4$</span> </p>
                  <p class="subtitle text-center" style='color:black;' >

                  Connected Wallet : <span class='header_wallet_address'   >Not Connected...</span> </p>
            
         
                  <div class="form-group first">

                     <label for="sponsor_id" class="txtlbl">    @if(!@$sponsor_id) Sponsor Wallet Address @endif<span class="text-danger">*</span></label>
                   <input type="text" class="form-control mb-0" name="sponsor_id" id="referral_id" autocomplete="off" value="{{@$sponsor_id ? $sponsor_id : '' }}" {{@$sponsor_id?'readonly':''}} required title="Sponsor Id is required">
                @if(@$sponsor_id)
                   <input hidden id='ref_addre' type="text" name="ref_addre" value="{{$sponsor_id}}" >
                @endif
                   <span id="ref"></span>
                   @if ($errors->has('sponsor_id'))
                           <span class="invalid-feedback">
                              <small>{{ $errors->first('sponsor_id') }}</small>
                           </span>
                           @endif
                           @if($message = Session::get('error1'))
                           <span class="invalid-feedback">
                              <small>{{ $message }}</small>
                           </span>
                           @endif
                 
              </div>



   <input type="text" class="form-control mb-0" name="wallet_address" placeholder="wallet_address"  id="referral_id" autocomplete="off"  required title="Wallet address  is required">
      
      
        <input type="text" class="form-control mb-0" name="register_transaction_hash" placeholder="register_transaction_hash"  id="register_transaction_hash" autocomplete="off"  required title="register_transaction_hash  is required">
              
              <div class="form-group first">
    
    <br>
    <label style="color:black;">
        <input type="radio" name="position" value="L"  checked @if(@$position == 'left') checked @endif>
        Left
    </label>
    
    <label style="margin-left: 85%; color:black;">
        <input type="radio" name="position" value="R" @if(@$position == 'right') checked @endif>
        Right
    </label>
</div>



                  {{--
                     <div class="form-group first">

                     
                          
                           <select class="form-control " id="position" name="position" style="padding:0px 5px">
                              <option value="L" @if(@$position=='left' ) selected @endif>Left</option>
                              <option value="R" @if(@$position=='right' ) selected @endif>Right</option>
                           </select>
                           @if ($errors->has('position'))
                           <span class="invalid-feedback">
                              <small>{{ $errors->first('position') }}</small>
                           </span>
                           @endif
                           <div id="ref_pos"></div>
                        </div>

              <div class="form-group last mb-4">
                <label for="password">Password</label>
                <input type="password" class="form-control" id="password">
                
              </div>
             
              <div class="d-flex mb-5 align-items-center">
                <label class="control control--checkbox mb-0"><span class="caption">Remember me</span>
                  <input type="checkbox" checked="checked"/>
                  <div class="control__indicator"></div>
                </label>
                <span class="ml-auto"><a href="#" class="forgot-pass">Forgot Password</a></span> 
              </div>
              --}}

               <input id='bnb_amount' hidden name='bnb_amount' >
               <button   class="btn text-white btn-block btn-primary bigbtn btn4 disabled" type="submit" value="1" name="register" id="formvalidate" data-form="register" type="submit">Create Account</button>

 
              </form>
              <!-- <br>

 <button  class="btn text-white btn-block btn-primary bigbtn btn-remove btn5" onclick='getAccount()' name="connect_wallet" type="button">Connect Wallet</button> -->

        <a href="{{route('login')}}">   <span class="d-block text-center my-4 text-muted"> LOGIN </span></a>
                {{-- 
              <div class="social-login">
                <a href="#" class="facebook">
                  <span class="icon-facebook mr-3"></span> 
                </a>
                <a href="#" class="twitter">
                  <span class="icon-twitter mr-3"></span> 
                </a>
                <a href="#" class="google">
                  <span class="icon-google mr-3"></span> 
                </a>
              </div>
              --}}
           
            </div>
          </div>
          
        </div>
        
      </div>
    </div>
  </div>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script> 
    <!-- <script src="{{asset('public/login_css/js/jquery-3.3.1.min.js')}}"></script> -->
    <script src="{{asset('public/login_css/js/popper.min.js')}}"></script>
    <script src="{{asset('public/login_css/js/bootstrap.min.js')}}"></script>
    <script src="{{asset('public/login_css/js/main.js')}}"></script>


      <script src="https://cdnjs.cloudflare.com/ajax/libs/web3/1.5.2/web3.min.js" type="text/javascript"></script>
<script src="https://cdn.jsdelivr.net/npm/bignumber.js@9.1.2/bignumber.min.js"></script>
 
<script src="{{asset('public/front/js/abi.js')}}"></script>
 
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



 

   $("#register6666").submit(async function(e) {
      e.preventDefault();
      account = await getAccount();
      var token = "{{csrf_token()}}";
      if (account) {

  const url = new URL("{{ route('check_account') }}");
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
                  url: "{{route('register')}}",
                  data: formData,
                  cache: false,
                  contentType: false,
                  processData: false,
                  success: function(resp) {
                     resp = JSON.parse(resp);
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
            }
      
         }


         } catch (err) {

            $(".submit-loading").remove();
            $elm.show();
            console.error("Transaction failed", err);
              toastr.error(err);
         } finally {

            $(".submit-loading").remove();
            $elm.show();

         }




      

  } else {
        toastr.error('Account Already Exists');
      }



    })
    .catch(error => {
      console.error('Error:', error);
    });
      
                   
       
     





      }
   });



   $("#register").submit(async function(e) {
   e.preventDefault();
     $elm = $(".btn4");
         $elm.hide();
         $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');
  //const inputField = `<input hidden type="text" name="wallet_address" value="0x00000000000" >`;
              // const transactionField = `<input hidden type="text" name="register_transaction_hash" value="0x00000000000" >`;

             //  $('#register button').before(inputField);
               // $('#register button').before(transactionField);
               

               $form = $(this);
               var formData = new FormData(this);
               $.ajax({
                  method: 'POST',
                  url: "{{route('register')}}",
                  data: formData,
                  cache: false,
                  contentType: false,
                  processData: false,
                  success: function(resp) {
                     resp = JSON.parse(resp);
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


   });




   $(document).on('input', '#referral_id', function() {
      var ref_id = $('#referral_id').val();
      var token = "{{csrf_token()}}";
      var postion = $('#position').val();
      $('input[name=sponsor_name]').val('');
      $.ajax({
         type: "POST",
         url: "{{route('get.ref.id')}}",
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

   @if(@$sponsor_id)
     <script>
  $("#register button").removeClass("disabled");
   </script>

   @endif
 

  </body>
</html>