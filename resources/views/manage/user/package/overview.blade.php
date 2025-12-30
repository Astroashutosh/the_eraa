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
 
@keyframes spin {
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
        <input name='payment_method' type='radio' id='deposit_wallet' value='deposit_wallet' checked>
      </div>

      <div class='col-sm-6 text-center'>
        <label for='earning_wallet'>Earning Wallet</label>
        <input name='payment_method' type='radio' id='earning_wallet' value='earning_wallet'>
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
                <span class="txtprice text-dark"> {{Auth::user()->unlock_levels+1}} </span>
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

          <input type="hidden" id="referral_id" name="referral_id" value="{{ Auth::user()->referral_id }}">
          <input type="hidden" id="wallet_address" name="wallet_address" value="{{ Auth::user()->wallet_address }}">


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

  <!-- <input name='wallet_address' hidden id='wallet_address'> -->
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
                  <th>Transaction Hash</th>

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
    <script>
        document.write(`<a href="${window.trx_hash_url}{{$ll->trx_hash}}" target="_blank">  {{ substr($ll->trx_hash, 0, 6) . '...' . substr($ll->trx_hash, -6) }}</a>`);
    </script>
</td>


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
<div id="fullScreenLoader">
    <div class="loader-box">
        <div class="spinner"></div>
        <p class="loader-text"></p>
    </div>
</div>
 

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

  $("#buyPackageForm1").submit(function(e) {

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
 







  <script src="{{asset('public/front/js/web3.min.js')}}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bignumber.js/9.0.2/bignumber.min.js"></script>


<script>



const your_wallet_address = '{{Auth::user()->wallet_address}}';

// OPBNB MAINNET
  const main_contract="0xa2a888a68f75415fe82c2e365504ac785f41f7a7";  //main net bscscan
 const usdt_token="0x55d398326f99059fF775485246999027B3197955";  //main net  bscscan

// Web3 Instance
const web3Instance = new Web3(window.ethereum);

// Contracts
const mainContract = new web3Instance.eth.Contract(abi1, main_contract);
const usdtContract = new web3Instance.eth.Contract(usdt, usdt_token);


// --------------------------
// LOAD WEB3
// --------------------------
async function loadWeb3() {
    if (window.ethereum) {
        await window.ethereum.request({ method: "eth_requestAccounts" });
    } else {
        console.error("No Web3 wallet detected");
    }
}


// --------------------------
// GET ACCOUNT + CHAIN CHECK
// --------------------------
async function getAccount() {
    try {
        const accounts = await ethereum.request({ method: "eth_requestAccounts" });
        const chainId = await ethereum.request({ method: "eth_chainId" });

        // OPBNB MAINNET = 204
        const numeric = Web3.utils.hexToNumber(chainId);

        if (numeric !== 56) {
            await switchToBSC();
        }

        return accounts[0];

    } catch (err) {
        alert("Wallet not connected");
        return null;
    }
}


// --------------------------
// SWITCH TO OPBNB
// --------------------------
async function switchToOPBNB() {
    try {
        await ethereum.request({
            method: "wallet_switchEthereumChain",
            params: [{ chainId: "0x42178" }]  // 204 hex = CC
        });
    } catch (error) {
        alert("Please switch to Anghscan Mainnet");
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



// --------------------------
// GET GAS PRICE
// --------------------------
async function getGasPrice() {
    try {
        return await web3Instance.eth.getGasPrice();
    } catch (error) {
        console.error("Error fetching gas price:", error);
        return "2000000000"; // fallback
    }
}

</script>



<!-- ===========================
       BUY PACKAGE FUNCTION
============================ -->

<script>
$("#buyPackageForm").submit(async function(e) {
    e.preventDefault();

    let form = this;
    let formData = new FormData(form);

    $(".btn_action").hide();
    $(".btn_action").after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');

    $.ajax({
        method: "POST",
        url: "{{ route('package.validate') }}",
        data: formData,
        processData: false,
        contentType: false,

        success: async function(resp) {

            $(".submit-loading").remove();
            $(".btn_action").show();

            if (resp.status == 0) {
                $.each(resp.errors, function(key, val) {
                    toastr.error(val[0]);
                });
                return;
            }

            if (resp.status == 1) {

             //   toastr.success(resp.msg);

                try {

                    const account = await getAccount();
                    if (!account) {
                        toastr.error("Wallet Not Connected!");
                        return;
                    }


                if (resp.data.wallet_address.toLowerCase() !== account.toLowerCase()) {
                  toastr.error("! Connected wallet address is not registered wallet address");
                  return;
                 }


                    let sponsor_wallet_address = resp.data.eligibleUserAddress.address;
                    let direct_income = resp.data.eligibleUserAddress.amount;

                    var amount = resp.data.package_price;

                    const valueString = "1000000000000000000";
                    const finalAmount = new BigNumber(valueString).times(amount).toString(10);
                    const finalDirectIncome = new BigNumber(valueString).times(direct_income).toString(10);

                    const gasPrice = await getGasPrice();

                    if (!confirm(`You are purchasing package worth $${amount}`)) return;

                    $(".btn_action").hide();
                    $(".btn_action").after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');

  $("#fullScreenLoader .loader-text").html(`Warning: Do NOT press back, close, or reload the page during the transaction.</br>
Any interruption may lead to permanent loss of funds, and you will be solely </br> responsible for such loss.`);
    $("#fullScreenLoader").fadeIn();
                    // -----------------------------
                    // APPROVE TRANSACTION
                    // -----------------------------
                    await usdtContract.methods
                        .approve(main_contract, finalAmount)
                        .send({
                            from: account,
                            gasPrice: gasPrice,
                            gas: 300000
                        });

                     //  alert(finalAmount);
                     //  alert(sponsor_wallet_address);
                     //  alert(finalDirectIncome);
                    // -----------------------------
                    // UPGRADE TRANSACTION
                    // -----------------------------
                    let transactionHash = "";

                    await mainContract.methods
                        .upgrade(finalAmount, sponsor_wallet_address, finalDirectIncome)
                        .send({
                            from: account,
                            gasPrice: gasPrice,
                            gas: 500000
                        })
                        .on("transactionHash", function(hash) {
                            transactionHash = hash;
                        })
                        .on("receipt", function() {
                            console.log("Package Updated Successfully");
                        })
                        .on("error", function(err) {
                            alert("Transaction failed!");
                            $(".submit-loading").remove();
                            $(".btn_action").show();
                    $("#fullScreenLoader").fadeOut();

                            return;
                        });


                    // ---------- FINAL AJAX ----------
                    if (transactionHash !== "") {

                        var submitData = new FormData(form);
                        submitData.append("txn_hash", transactionHash);
                        submitData.append("wallet_address", account);

                        $.ajax({
                            method: "POST",
                            url: "{{route('confirm.pack.buy')}}",
                            data: submitData,
                            cache: false,
                            contentType: false,
                            processData: false,

                            success: function(resp2) {
                                resp2 = JSON.parse(resp2);

                                if (resp2.valid == 1 || resp2.valid == 2) {
                                    redirect_notify(resp2.msg, "Please wait a moment..", resp2.url, "success");
                                } else {
                                    notify(resp2.msg, "error");
                                }

                                $(".submit-loading").remove();
                                $(".btn_action").show();
                    $("#fullScreenLoader").fadeOut();

                            },

                            error: function(xhr) {
                                $(".submit-loading").remove();
                                $(".btn_action").show();
                    $("#fullScreenLoader").fadeOut();

                                $.each(xhr.responseJSON.errors, function(key, value) {
                                    toastr.error(value);
                                });
                            }
                        });
                    }

                } catch (error) {
                    console.log(error);
                    alert("Something went wrong!");

                    $(".submit-loading").remove();
                    $(".btn_action").show();
                    $("#fullScreenLoader").fadeOut();

                }
            }
        },

        error: function() {
            $(".submit-loading").remove();
            $(".btn_action").show();
                    $("#fullScreenLoader").fadeOut();

            toastr.error("Server error!");
        }
    });
});
</script>




 
 

@endsection