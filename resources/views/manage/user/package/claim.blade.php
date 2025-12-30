@extends('layouts.user.app')
@section('title')
| {{ $page_title }}
@endsection
@section('style')
<style>
 .purchase-card:hover {
  /* background: #5864bd!important; */
  /* border-color: #0991d5; */
  box-shadow: 0px 0px 30px -16px #ffa117;
}
.article-title {
  text-align: center;
}
.purchase-card:hover b{
  color: #186388;
  transform: scale(1.2);
}
.article-title h2 {
  font-weight: 900!important;
  text-transform: uppercase;
   font-size: 18px;
}

span.txthead {
    font-size: 14px;
    font-weight: 400;
    color: #ea5455;
}
span.txtprice {
    font-weight: 700;
    color: #fff;
    font-size: 14px;
}
</style>
@endsection
@section('content')
<section class="section">
  <input type="hidden" id="ethAccountID" value="">
  <ul class="breadcrumb breadcrumb-style ">
    <li class="breadcrumb-item">
      <h4 class="page-title m-b-0">Packages</h4>
    </li>
    <li class="breadcrumb-item">
      <a href="{{url('/dashboard')}}">
        <i data-feather="home"></i></a>
      </li>
    </ul>
    <div class="section-body">
      <div class="row">


@if($rounds->count())
        <div class="col-12 text-center mb-4">
            @foreach($rounds as $r)
                <div class="d-inline-block mx-2 fs-4" style="color: orange;"><span class="text-white fs-4">Round:</span> <span id='roundName'></span> </div>
            @endforeach
        </div>
    @endif

    

        @if($packages->count()>0)
        @foreach($packages as $pack)
        <div class="col-12 col-sm-12 col-sm-6 col-lg-4 ">
          <article class="article article-style-b1 purchase-card">
            <div class="article-header">
              <div class="article-image" data-background="{{asset('public/uploads/package/'.$pack->image)}}">
              </div>
                   <!-- <div class="article-badge">
                      <div class="article-badge-item bg-primary"><i class="fas fa-fire"></i> {{$pack->title}}</div>
                    </div>-->
                  </div>
                  <div class="article-details">
                    <div class="article-title">
                      <h2><a href="{{url('pack/'.encrypt($pack->id))}}">{{$pack->title}}</a></h2>
                    </div>

                    
                <form action="{{route('lend.preview')}}" method="get">
                    @csrf   
                    <div class="package-info">
                      <div class="card">
                        <div class="card-body">
                          <div class="d-flex justify-content-between">
                            <span class="txthead"> Price</span>
                            <span class="txtprice">{{general()->symbol}} {{number_format($pack->price,2)}} </span>
                          </div> 
  {{-- 
                            <div class="d-flex justify-content-between">
                            <span class="txthead"> Capping (Per day)</span>
                          <span class="txtprice">{{general()->symbol}} {{number_format($pack->capping,2)}} </span>
                          </div> 

                       <div class="d-flex justify-content-between">
                            <span class="txthead">Sale Price</span>
                            <span class="txtprice">{{general()->symbol}} {{number_format($pack->price,2)}} </span>
                          </div> 

                          <div class="d-flex justify-content-between">
                            <span class="txthead">PV</span>
                            <span class="txtprice">{{number_format($pack->pv)}} </span>
                          </div>
                          --}}    
                          
                          
                          
                        
                          
                        </div>
                      </div>
                    </div>
                    
                    <div class="article-cta">
                        <input type="hidden" name="package_id" value="{{$pack->id}}">
                        <button   type='button' class="btn btn-primary claimBonus">Claim</button>
                    </div> 
                </form> 
                  </div>
                </article>
              </div>
              @endforeach
              @else
              <div class="col-12 col-sm-12 col-md-12 col-lg-12 text-center">
                <article class="article article-style-b1 purchase-card">
                  <div class="article-header">
                    <br>
                    <br>
                    <h1>Comming Soon</h1>
                  </div>
                </article>
              </div>
              @endif   








      <div class="col-12">
        <div class="card">
          <div class="card-header">
            <h4> Claim History</h4>
             
            <div class="card-header-form">
            </div>
          </div>
          <div class="card-body p-2">



            <div class="table-responsive">
              <table class="table table-bordered  table-striped1" id="example">
                <thead>
                  <tr>
                    <th>id</th>
                    <th>Amount</th>
                     <th>Claim At</th>
                       
                   
                  </tr>
                </thead>
                 <tbody>
                  @foreach($claim_history as $ch)
                  <tr>
                    <td>{{$loop->id}}</td>
                    <td></td>
                    <td>{{$ch->created_at}}</td>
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
          </div>
        </section>
   @endsection

   

@section('scripts')
<script src="{{asset('public/front/js/web3.min.js')}}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bignumber.js/9.0.2/bignumber.min.js"></script>
<script src="{{asset('public/front/js/abi.js')}}"></script>


<script>
  const your_wallet_address = '{{Auth::user()->wallet_address}}';



  //  const main_contract = "0x15be2A2882aC8D982E9C4b1f255fFE683524772f"; //test net
  //const usdt_token = "0xF78A55dB9391E9B689734BA3E45c1C3A5535A857"; //TEST NET


  //const main_contract="0x83d450a0EDbc2cD42E9D1158Ef376849Ba932594";  //main net
  const main_contract = "0x3AEf45F9847461C0BEEC97dC502e0E7372e09D33"; //main net 
  const usdt_token = "0x55d398326f99059fF775485246999027B3197955"; //main net  

  const web3Instance = new Web3(window.ethereum);
  const mainContract = new web3Instance.eth.Contract(e, main_contract);
  const usdtContract = new web3Instance.eth.Contract(usdt, usdt_token);

  const roundArray = ['Orange', 'Banana', 'Mango', 'Pineapple', 'Papaya', 'Guava', 'Apple', 'Strawberry', 'Kiwi', 'Cherry'];

  async function setRound() {
    const round_no = await mainContract.methods.currentSaleRound().call();
    $('#roundName').html(roundArray[round_no - 1]);
    console.log(round_no);
  }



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



  async function checkClaimButtonEnableDisable() {
    const THIRTY_DAYS = 30 * 24 * 60 * 60;
    const account = await getAccount();
    const lastClaimTime = await mainContract.methods.lastCliamTime(account).call();
    console.log('lastclaiom', lastClaimTime);

    const enableAfter = parseInt(lastClaimTime) + THIRTY_DAYS;
    const currentTime = Math.floor(Date.now() / 1000);
    if (enableAfter > currentTime) {
      $('.claimBonus').prop('disabled', true);
    } else {
      $('.claimBonus').prop('disabled', false);
    }

  }






  checkClaimButtonEnableDisable();
  setRound();

  $(".claimBonus").click(async function(e) {

    e.preventDefault();

    $elm = $(this);



    try {

      const account = await getAccount();
      if (!account) return;



      // alert('accoutn: '+account  +"<br>: "+your_wallet_address);
      if (account.toLowerCase() == your_wallet_address.toLowerCase()) {


        try {


          confirmationText = `Are you sure to claim.`;
          stakeMethodArg = 1;

          if (confirm(confirmationText)) {
            $elm.hide();
            $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');


            var transactionHash = '';
            const gasPrice = await getGasPrice();
            await mainContract.methods.withdrawDailyROI()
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
                $.ajax({
                  url: '{{route("storeclaimhistory")}}',
                  method: 'GET',
                  contentType: 'application/json',
                  data: JSON.stringify({
                    receipt: receipt
                  }),
                  success: function(response) {
                    if (response.status == 200) {

                      toastr.success(response.msg);
                    } else {

                      toastr.error(response.msg);
                    }
                    window.location.reload();
                    console.log('Stored in DB:', response);
                  },
                  error: function(xhr) {
                    toastr.error(xhr.responseText);
                    console.error('Failed to store transaction:', xhr.responseText);
                      $(".submit-loading").remove();
                   $elm.show();
                  }
                });
                // toastr.success('Transaction was successfully completed.');
              })
              .on('error', function(error, receipt) {

                console.error('Error:', error);
                if (receipt) {
                  console.error('Error Receipt:', receipt);
                }
                toastr.error('Something went wrong during claiming.');
  $(".submit-loading").remove();
          $elm.show();

              });


          }


        } catch (error) {

          console.log(error.message);
          toastr.error('Something went wrong.');
          $(".submit-loading").remove();
          $elm.show();
        }


      } else {

        alert('! Please connect to your registered wallet address');
      }

    } catch (error) {

      console.log(error.message);
      toastr.error('Something went wrong during the staking process.');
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

@endsection
