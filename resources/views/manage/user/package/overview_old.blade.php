@extends('layouts.user.app')
@section('title')
| {{ $page_title }} | {{$pack->title}}
@endsection
@section('style')
<style>
  .purchase-card:hover {
    /* background: #5864bd!important; */
    /* border-color: #0991d5; */
    box-shadow: 0px 0px 30px -16px #ffa117;
  }

  .article .article-header {
    height: 250px;
    position: relative;
    overflow: hidden;
  }

  .article-title {
    text-align: center;
  }

  .purchase-card:hover b {
    color: #186388;
    transform: scale(1.2);
  }

  .article-title h2 {
    font-weight: 900 !important;
    text-transform: uppercase;
    font-size: 20px;
  }

  span.txthead {
    font-size: 14px;
    font-weight: 400;
    color: #00e3e8;
  }

  span.txtprice {
    font-weight: 700;
    color: #fff;
    font-size: 14px;
  }

  .loader177 {
    position: fixed;
    left: 0px;
    width: 100%;
    height: 100%;
    z-index: 9999;
    opacity: 1;
    text-align: center;
    top: 50%;
    font-size: 70px;
    color: #ffa117;
  }

  p.waiting {
    font-size: 15px !important;
  }

  select#country-dropdown2 {
    height: 40px;
  }
  
    label {
    font-size: 15px;
  }
</style>
@endsection
@section('content')
<section class="section">
  <!--  <ul class="breadcrumb breadcrumb-style ">
    <li class="breadcrumb-item">
      <h4 class="page-title m-b-0">Package</h4>
  </li>
  <li class="breadcrumb-item">
      <a href="{{url('/dashboard')}}">
        <i data-feather="home"></i></a>
    </li>
    <li class="breadcrumb-item">{{$pack->title}}</li>
</ul> -->
  <div class="section-body">
    <form id="buyPackageForm" method="post" enctype="multipart/form-data">
      @csrf

      <input name='payment_method' value='web3_wallet' hidden>
      <div class="row  justify-content-center">


       {{-- <div class="col-sm-7">

          <div class="card">
            <div class="card-header">
              <h4>Method</h4>
            </div>
            <div class="card-body">





              <div class="row">
                <div class="col-sm-12 ">
                  <div class="form-group">
                  
                    <div class='row justify-content-center'>
                        
                    <div class='col-sm-6 text-center'>
                        <h6>Web3 Wallet : {{$userWallet->deposit_wallet}}</h6>
                         
                      </div>

                       <div class='col-sm-6 text-center'>
                        <h6>Earning Wallet Balance : {{$userWallet->withdrawl_wallet}}</h6>
                      </div>


                           <div class='col-sm-6 text-center'>
                        <label for='deposit_wallet'>Web3 Wallet</label>
                        <input name='payment_method' type='radio' id='deposit_wallet' value='deposit_wallet' checked >
                      </div>

                       <div class='col-sm-6 text-center'>
                        <label for='earning_wallet'>Earning Wallet</label>
                        <input name='payment_method' type='radio' id='earning_wallet' value='earning_wallet' >
                      </div>

                   
                 

                   

                       <!-- <div class='col-sm-4 text-center'>
                        <label for='transaction_pin'> Pin</label>
                        <input name='payment_method' type='radio' id='transaction_pin' value='transaction_pin'>
                      </div>
                     -->

                      
                  <div class="form-group col-sm-12 pin_div my-3" style="display:none">
                    <label>Transaction Pin</label>
                    <input type="text" name="transaction_pin" id='transaction_pin_value' class="form-control" placeholder="Transaction Pin" value="" title="Transaction pin required">
                  
                    <!-- <i class="text-danger"><b>Note:</b> Please enter selected package unused pin only</i> -->
                  </div>

 
                    </div>

                     <select class="form-control form-select" required="" name="payment_method" title="Payment method required">
                      <option value="" disabled>Select Method</option>
                      <option value="deposit_wallet" selected>Deposit Wallet ( {{general()->symbol}}{{$userWallet->deposit_wallet}} )</option>
                    </select>
                    
                    <!-- <p class="pay_hint text-dark"></p> -->

                  </div>





                </div>


              </div>


            </div>
          </div>
        </div>
--}}



        <div class="col-sm-5">
          <article class="article article-style-b1 purchase-card">
            <div class="article-header">
              <div class="article-image" data-background="{{asset('public/uploads/package/'.$pack->image)}}">
              </div>
              <!-- <div class="article-badge">
                      <div class="article-badge-item bg-primary"><i class="fas fa-fire"></i> {{$pack->title}}</div>
                  </div>-->
            </div>
            <!-- id="buyPackageForm" -->
            <div class="article-details">

              <div class="article-title">
                <h2><a href="{{url('pack/'.encrypt($pack->id))}}">{{$pack->title}}</a></h2>
              </div>
              <div class="package-info">
                <div class="card">
                  <div class="card-body">
                    <div class="d-flex justify-content-between">
                      <span class="txthead">Price</span>
                      <span class="txtprice text-dark">{{general()->symbol}} {{number_format($pack->price,2)}} </span>
                    </div>


                      <div class="d-flex justify-content-between">
                      <span class="txthead">Unlock Level</span>
                      <span class="txtprice text-dark">  {{Auth::user()->unlock_levels+1}} </span>
                    </div>
{{--
                   <div class="d-flex justify-content-between">
                      <span class="txthead">Earning </span>
                      <span class="txtprice text-dark">{{general()->symbol}} {{number_format($pack->capping,2)}} </span>
                    </div>
                    --}}

                    <!-- <div class="d-flex justify-content-between">
                      <span class="txthead">ROI (Monthly)</span>
                      <span class="txtprice">{{number_format($pack->per_month_roi,2)}}% </span>
                    </div>

                     <div class="d-flex justify-content-between">
                      <span class="txthead">Referral Bonus</span>
                      <span class="txtprice">{{number_format($pack->referral_bonus,2)}}% </span>
                    </div> -->






                    {{--

                                <img class="img-thumbnail"
                                        src="{{asset('public/uploads/store/'.$prod->main_image)}}" alt="@lang('products-details')" style="width:100px;height:80px" >
                    --}}

                  </div>
                  <input type="hidden" id='package_id' name="package_id" value="{{encrypt($pack->id)}}">
                  <input type="hidden" name="shipping_method" value="1">

                </div>

               <div class="article-cta">

                  <button type="submit" class="btn btn-primary btn-lg btn-block btn_action" id="formvalidates"
                    data-form="buyPackageForm">Upgrade Now</button>
                    

                  <!-- <a href="{{url('minting-package')}}" class="btn btn-sm  btn-dark">Go Back</a> -->
                  <p class="waiting" style="display: none">processing.... please wait do not press back button or refresh
                  </p>
                </div>
              </div>

          </article>
        </div>




      </div>
      <input name='transaction_id' hidden id='txn_hash'>

      <input name='wallet_address' hidden id='wallet_address'>
    </form>
  </div>



 <div class="row">


      

      <div class="col-12">
        <div class="card">
          <div class="card-header">
            <h4>Upgrade History</h4>
            <!-- <div class="ms-auto adminNotAllowedinPreview">
              <a href="{{url('minting-package')}}" class="btn btn-primary btn-sm">Purchase Again</a>
            </div> -->
            <div class="card-header-form">
            </div>
          </div>
          <div class="card-body p-2">



            <div class="table-responsive">
              <table class="table table-bordered  table-striped1" id="example">
                <thead>
                  <tr>
                    <!-- <th>Transaction Hash</th> -->
                    <th>Description</th>

                    <th>Total Amount</th>
                    <th>Opened Levels</th>
                    <th>Payment Method</th>
                    <th>Status</th>
                    <th> Date</th>
                    <!-- <th>Action</th> -->
                  </tr>
                </thead>
                <tbody>
                  @php
                  $i=1;
                  @endphp
                  @foreach($lending_log as $ll)
                  <tr>
                    
                    <td>Eraa L- {{$ll->level}}</td>
                    <td>
                      {{general()->symbol}}{{$ll->lend_amount}}
                    </td>
  <td>
 {{$ll->level}}
                    </td>

                    <td>
                      {{ucwords($ll->payment_method)}}
                      

                    </td>



                    <td>

                      <span class="w-75 badge badge-capsule
                                   
                                        @if ($ll->status == 0)
                                            badge-primary
                                        @elseif($ll->status == 2)
                                            badge-danger
                                         @else
                                            badge-success   
                                        @endif
                                  
                                    ">
                        @if($ll->status==1)
                        {{'Upgraded'}}
                        @else
                        {{'Pending'}}

                        @endif


                      </span>
                    </td>
                    <td>{{$ll->created_at}}</td>
                    <!-- <td><button disabled class='btn btn-primary claimBonus btn_action'>Claim </button></td> -->
                  </tr>
                  @endforeach
                </tbody>


              </table>
              </dih>


            </div>
          </div>
        </div>
      </div>

    </div>

</section>
@endsection
@section('scripts')

{{--
<script type="text/javascript">


  $('#country-dropdown2').on('change', function() {
    var idCountry = this.value;
    $("#state-dropdown2").html('');
    $.ajax({
      url: "{{url('fetch-state')}}",
type: "POST",
data: {
country_id: idCountry,
_token: '{{csrf_token()}}'
},
dataType: 'json',
success: function(res) {
$('#state-dropdown2').html('<option value="">-- Select State --</option>');
$.each(res.state, function(key, value) {
$("#state-dropdown2").append('<option value="' + value
            .id + '">' + value.name + '</option>');
});
}
});
});


</script>

--}}


<script>





  $(document).on('change', 'input[name="payment_method"]', function() {

    
    var pay_id = $(this).val();
    console.log(pay_id);
    if (pay_id == 'transaction_pin') {
      console.log(pay_id);
    //  $('.pay_hint').html("<span class='small'>By using selected package unused pin you can complete your purchase securely.</span>");
      $("input[name=transaction_pin").attr('required', true);
      $('.pin_div').show();

    } else if (pay_id == 2) {
      $('.pay_hint').html("<span class='small'>You will be redirected to razer website to complete your purchase securely.</span>");
      $("input[name=transaction_pin").removeAttr('required');
      $('.pin_div').hide();
    } else if (pay_id == 3) {
      $('.pay_hint').html("<span class='small'>Pay with cash when your order is delivered.</span>");
      $("input[name=transaction_pin").removeAttr('required');
      $('.pin_div').hide();
    } else if (pay_id == 4) {
      $('.pay_hint').html("<span class='small'>By using cash wallet pv balance you can complete your purchase securely.</span>");
      $("input[name=transaction_pin").removeAttr('required');
      $('.pin_div').hide();
    } else {
      $('.pay_hint').html('');
      $("input[name=transaction_pin").removeAttr('required');
      $('.pin_div').hide();
    }



  });

$("#buyPackageForm").submit(function(e) {

e.preventDefault();


$elm = $(".btn_action");
$elm.hide();
$elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');

$form = $(this);
var formData = new FormData(this);
$.ajax({
method: 'POST',
url: "{{route('confirm.pack.buy')}}",
data: formData,
cache: false,
contentType: false,
processData: false,
success: function(resp) {
resp = JSON.parse(resp);
// $('.waiting').hide();
if (resp.valid == 1) {
// window.location.href = resp.url;
redirect_notify(resp.msg, "Please wait a moment..", resp.url, "success");
} else if (resp.valid == 2) {

redirect_notify(resp.msg, "Please wait a moment..", resp.url, "success");
} else {
notify(resp.msg, "error");
}
$(".submit-loading").remove();
$elm.show();
return false;
},
error: function(xhr) {
// $('.waiting').hide();
$(".submit-loading").remove();
$elm.show();

$.each(xhr.responseJSON.errors, function(key, value) {
toastr.error(value);
// $('input[name='+key+']').after("<span class='error text-danger'>"+value+"</span>");

});
},
});
});
</script>




 {{--
<script src="{{asset('public/front/js/web3.min.js')}}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bignumber.js/9.0.2/bignumber.min.js"></script>
<script src="{{asset('public/front/js/abi.js')}}"></script>
 



<script>
  const your_wallet_address = '{{Auth::user()->wallet_address}}';
  const pack_price=parseFloat('{{$pack->price}}');
  const package_id=parseFloat('{{$pack->id}}');
  
  const registration_wallet_balance=parseFloat('{{$userWallet->deposit_wallet}}');
//  const main_contract = "0x15be2A2882aC8D982E9C4b1f255fFE683524772f"; //test net
  //const usdt_token = "0xF78A55dB9391E9B689734BA3E45c1C3A5535A857"; //TEST NET


  //const main_contract="0x83d450a0EDbc2cD42E9D1158Ef376849Ba932594";  //main net
   const main_contract = "0x3AEf45F9847461C0BEEC97dC502e0E7372e09D33"; //main net 
  const usdt_token="0x55d398326f99059fF775485246999027B3197955";  //main net  

  const web3Instance = new Web3(window.ethereum);
  const mainContract = new web3Instance.eth.Contract(e, main_contract);
  const usdtContract = new web3Instance.eth.Contract(usdt, usdt_token);
  async function loadWeb3() {
    if (window.ethereum) {
      window.web3 = web3Instance;
      await window.ethereum.enable();
    } else {
      console.error("No Web3 wallet detected");
    }
  }
  async function getAccount() {
    try {
      const accounts = await ethereum.request({
        method: 'eth_requestAccounts'
      });
      const chainId = await ethereum.request({
        method: 'eth_chainId'
      });
      const numericChainID = Web3.utils.hexToNumber(chainId);
      if (numericChainID !== 56) {
        await switchToBNB();
      }
    let address=accounts[0];
      $('.header_wallet_address').text(address.slice(0, 6) + '...' + address.slice(-4));
      return accounts[0];
    } catch (err) {
      console.error(err);
      //  toastr.error("Wallet not connected");
      alert('Wallet not connected');
      return null;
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



  $("#buyPackageForm666").submit(async function(e) {

    e.preventDefault();

    $elm = $(".btn_action");



    try {
      if (pack_price == "" || pack_price == 0) {
        //toastr.error('Please enter Deposit amount');

        alert('Package is Invalid');
        return;
      }
      const account = await getAccount();
      if (!account) return;



      // alert('accoutn: '+account  +"<br>: "+your_wallet_address);
      //if (account.toLowerCase() == your_wallet_address.toLowerCase()) {
        var transaction_pin_status = 1;
        var min_price = 12;
        var max_price = 10000;
        var stakeAmount = pack_price;
        var selectedPaymentType = $("input[name='payment_method']:checked").val();
        if (selectedPaymentType == 'transaction_pin') {
          var transaction_pin_value = $('#transaction_pin_value').val();
          transaction_pin_status = 0;

          $.ajax({
            method: 'GET',
            url: "{{route('check_transaction_pin')}}",
            data: {
              package_id: package_id,
              transaction_pin: transaction_pin_value
            },
            success: async function(resp) {
              console.log(resp);
              if (resp.status == 200) {

                try {
                  stakeAmount = pack_price * 60 / 100;
                  const valueString = '1000000000000000000';
                  const amount = new BigNumber(valueString).times(stakeAmount).toString(10);
                  const gasPrice = await getGasPrice();
                  console.log(amount + "amount");
                  console.log(gasPrice + "gas price");
                  let confirmationText;
                  let stakeMethodArg;
                  if ((stakeAmount < min_price) || (stakeAmount > max_price)) {
                    toastr.error('Minimum stake amount should be ' + min_price + ' $' + ' Maximum stake amount should be' + ' $ ' + max_price);
                    return;
                  }
                  confirmationText = `You are paying ${stakeAmount} USDT.`;
                  stakeMethodArg = 1;

                  if (confirm(confirmationText)) {
                    $elm.hide();
                    $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i> <i class="submit-loading" >please wait...</i>');

                    showLoader();
                    await usdtContract.methods.approve(main_contract, amount).send({
                      from: account,
                      gasPrice
                    });
                    var transactionHash = '';

                    await mainContract.methods.buyWithPartialPayment(package_id - 1)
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
                        // toastr.error('Something went wrong during the staking process.');

                        alert('Something went wrong during the staking process.');
                      });
                    if (transactionHash !== '') {
                      $('#txn_hash').val(transactionHash);
                      $('#wallet_address').val(account);
                      //  console.log('opopp');
                     
                      var form =  document.querySelector('#buyPackageForm');
                      var formData = new FormData(form);

                      $.ajax({
                        method: 'POST',
                        url: "{{route('confirm.pack.buy')}}",
                        data: formData,
                        cache: false,
                        contentType: false,
                        processData: false,
                        success: function(resp) {
                          resp = JSON.parse(resp);
                          // $('.waiting').hide();
                          if (resp.valid == 1) {
                            // window.location.href = resp.url;
                            redirect_notify(resp.msg, "Please wait a moment..", resp.url, "success");
                          } else if (resp.valid == 2) {

                            redirect_notify(resp.msg, "Please wait a moment..", resp.url, "success");
                          } else {
                            notify(resp.msg, "error");
                          }
                          $(".submit-loading").remove();
                          $elm.show();
                          return false;
                        },
                        error: function(xhr) {
                          // $('.waiting').hide();
                          $(".submit-loading").remove();
                          $elm.show();

                          $.each(xhr.responseJSON.errors, function(key, value) {
                            toastr.error(value);
                            // $('input[name='+key+']').after("<span class='error text-danger'>"+value+"</span>");

                          });
                        },
                      });

                    } else {
                      console.log('Transaction hash is not available.');
                      toastr.warning('Transaction hash was not captured.');
                      $(".submit-loading").remove();
                      $elm.show();
                      return false;
                    }
                  }


                } catch (error) {

                  console.log(error.message);
                  toastr.error('Something went wrong.');
                  $(".submit-loading").remove();
                  $elm.show();
                }

              } else {
                toastr.error('! Invalid Pin');

              }
            }
          });



        } 
        else
        {



          if (selectedPaymentType == 'registration40') {
            if (registration_wallet_balance >= pack_price * 40 / 100) {
              stakeAmount = pack_price * 60 / 100;
            } else {
              toastr.error('! Registration wallet balance is low please select different payment method.');
              return;
            }
          }

          console.log('tps', transaction_pin_status);


          // const stakeCurrency = $('#stake_currency').val();
          const valueString = '1000000000000000000';
          const amount = new BigNumber(valueString).times(stakeAmount).toString(10);
          const gasPrice = await getGasPrice();
          console.log(amount + "amount");
          console.log(gasPrice + "gas price");
          let confirmationText;
          let stakeMethodArg;
          if ((stakeAmount < min_price) || (stakeAmount > max_price)) {
            toastr.error('Minimum stake amount should be ' + min_price + ' $' + ' Maximum stake amount should be' + ' $ ' + max_price);
            return;
          }
          confirmationText = `You are paying ${stakeAmount} USDT.`;
          stakeMethodArg = 1;

          if (confirm(confirmationText)) {
            $elm.hide();
            $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i> <i class="submit-loading" >please wait...</i>');

            showLoader();
            await usdtContract.methods.approve(main_contract, amount).send({
              from: account,
              gasPrice
            });
            var transactionHash = '';


            if (selectedPaymentType == 'registration40') {


              await mainContract.methods.buyWithPartialPayment(package_id - 1)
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
                  // toastr.error('Something went wrong during the staking process.');

                  alert('Something went wrong.');
                });

            } else {

              await mainContract.methods.buyPackage(package_id - 1)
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
                  // toastr.error('Something went wrong during the staking process.');

                  alert('Something went wrong.');
                });


            }


            if (transactionHash !== '') {
              $('#txn_hash').val(transactionHash);
              $('#wallet_address').val(account);

              //  console.log('opopp');



                 var form =  document.querySelector('#buyPackageForm');
                  var formData = new FormData(form);


              $.ajax({
                method: 'POST',
                url: "{{route('confirm.pack.buy')}}",
                data: formData,
                cache: false,
                contentType: false,
                processData: false,
                success: function(resp) {
                  resp = JSON.parse(resp);
                  // $('.waiting').hide();
                  if (resp.valid == 1) {
                    // window.location.href = resp.url;
                    redirect_notify(resp.msg, "Please wait a moment..", resp.url, "success");
                  } else if (resp.valid == 2) {

                    redirect_notify(resp.msg, "Please wait a moment..", resp.url, "success");
                  } else {
                    notify(resp.msg, "error");
                  }
                  $(".submit-loading").remove();
                  $elm.show();
                  return false;
                },
                error: function(xhr) {
                  // $('.waiting').hide();
                  $(".submit-loading").remove();
                  $elm.show();

                  $.each(xhr.responseJSON.errors, function(key, value) {
                    toastr.error(value);
                    // $('input[name='+key+']').after("<span class='error text-danger'>"+value+"</span>");

                  });
                },
              });

            } else {
              console.log('Transaction hash is not available.');
              toastr.warning('Transaction hash was not captured.');
              $(".submit-loading").remove();
              $elm.show();
              return false;
            }
          }



        }



     // } else {

     //   alert('! Please connect to your registered wallet address');
   //   }

    } catch (error) {

      console.log(error.message);
      toastr.error('Something went wrong during the staking process.');

      //    alert('Something went wrong during the staking process.');
      $(".submit-loading").remove();
      $elm.show();
      return false;

    } finally {
      hideLoader();
    }
  });


  async function switchToBNB() {
    try {
      await window.ethereum.request({
        method: 'wallet_switchEthereumChain',
        params: [{
          chainId: '0x38'
        }]
      });
    } catch (error) {
      if (error.code === 4902) {
        await window.ethereum.request({
          method: 'wallet_addEthereumChain',
          params: [{
            chainId: '0x38',
            chainName: 'BNB Testnet',
            rpcUrls: ['https://bsc-dataseed.binance.org/'],
            blockExplorerUrls: ['https://bscscan.com'],
            nativeCurrency: {
              name: 'Binance Coin',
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

  function showLoader() {
    $(".main_loader").css('display', 'flex').addClass('content');
  }

  function hideLoader() {
    $(".main_loader").css('display', 'none').removeClass('content');
  }
  loadWeb3();
  getAccount();
</script>

--}}

@endsection