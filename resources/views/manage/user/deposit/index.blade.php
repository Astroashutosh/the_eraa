
@extends('layouts.user.app')
@section('title')
    | {{ $page_title }}
@endsection
@section('content')


   
        <section class="section">


<div class="d-flex justify-content-center mb-4">
    <div class="d-flex align-items-center text-white fw-semibold rounded-3 overflow-hidden" style="background-color:#0f2232; color:white;">
      
      <div class="d-flex align-items-center px-3 fs-6 fw-semibold" style="letter-spacing:0.3px;">
        {{general()->symbol}}{{$userWallet->deposit_wallet}}
        <svg data-ds-icon="USDT" width="20" height="20" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" fill="none" class="ms-1">
          <path fill="#26A17B" d="M23 12c0 6.075-4.925 11-11 11S1 18.075 1 12 5.925 1 12 1s11 4.925 11 11"></path>
          <path fill="#fff" d="M13.322 12.95c-.076.005-.466.028-1.336.028-.694 0-1.183-.02-1.355-.029v.002c-2.673-.117-4.668-.583-4.668-1.14s1.995-1.021 4.668-1.14v1.817c.175.013.675.042 1.367.042.83 0 1.246-.034 1.324-.041v-1.817c2.667.119 4.657.584 4.657 1.14s-1.99 1.02-4.657 1.139m0-2.467V8.856h3.722v-2.48H6.909v2.48h3.722v1.626c-3.025.139-5.3.738-5.3 1.456s2.275 1.317 5.3 1.456v5.213h2.69v-5.214c3.02-.139 5.29-.738 5.29-1.455s-2.27-1.316-5.29-1.455"></path>
        </svg>
      </div>
      
      <a href="{{ route('deposit') }}" class="btn text-white fw-semibold border-0 rounded-0 px-4 py-2" 
              style="background: linear-gradient(135deg, #00191b 0%, #00393f 50%, #00444a 100%) !important; color:white; border-top-right-radius:0.5rem; border-bottom-right-radius:0.5rem;">
        Wallet
      </a>
    </div>
  </div>

          <ul class="breadcrumb breadcrumb-style ">
            <li class="breadcrumb-item">
              <h4 class="page-title m-b-0">{{ $page_title }}</h4>
            </li>
          
            <li class="breadcrumb-item">
              <a href="">
                <i data-feather="home"></i></a>
            </li>
           
          </ul>
          <div class="section-body">
            
            <div class="row">
             
              <div class="col-12">
                <div class="card">
                  <div class="card-header">
                    <h4> Deposit History</h4>
                    <div class="card-header-form">
                         <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#depositModel" class="btn btn-xs btn-primary pull-right tn" ><i class="fa fa-plus"></i> Deposit Fund</a>
                   
                    </div>
                  </div>
                    <div class="card-body p-2">
                    <div class="table-responsive">
                      <table class="table table-bordered  table-striped1" id="dtable_1">
                        <thead>
                      <tr>
                        <th> Transaction Id </th>
                        <th> Amount </th>
                        <th> Currency </th>
                       
                        <th> Status </th>
                        <th> Date</th>
                        </tr>
                      </thead>
                      <tbody>
                       
                      </tbody>
                         
                      </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>
           
          </div>
        </section>


<div class="modal fade" id="depositModel" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header border-bottom">
        <h5 class="modal-title">{{trans('Deposit Fund ')}}</h5>
      </div>
      <div class="modal-body">
       
               <form id="depositForm" method="post"   enctype="multipart/form-data">
                  @csrf
                
                <div class="row">
                  <div class="col-sm-12">   
                  <div class="form-group text-center">
                    <label class="price-heading">Current  Wallet Balance: <b>{{ $userWallet->deposit_wallet ?? 'N/A' }} {{ general()->symbol }}</b></label>
                  </div>
                </div>
              </div>
                  <div class="row">
                    <div class="col-sm-12">
                      <div class="form-group">
                        <label>Enter Amount:</label>
                        <input  name="amount" class="form-control stakeAmount" type="number" class="form-control" placeholder="Amount" required="" title="Amount is required">                   
                      </div>
                    </div>
                  </div> 
{{--
                  <div class="row">
                    <div class="col-sm-12">
                      <div class="form-group">
                        <label>Choose Currency</label>
                        <select name="deposit_currency" class="form-control">
                          <option value="BTC">Bitcoin (BTC)</option>
                          <option value="BCH">Bitcoin Cash (BCH)</option>
                          <option value="DOGE">Dogecoin(DOGE)</option>
                          <option value="ETH">Ether (ETH)</option>
                          <option value="USDT.TRC20">USDT (TRC20)</option>
                          <option value="LTC">Litecoin (LTC)</option> 
                          <option value="TRX">TRON (TRX)</option>
                        </select>           
                      </div>
                    </div>
                  </div>  

                  --}}
                   
                  <div class="modal-footer">
                    <!-- <button type="submit" class="btn btn-info btn_action"  id="formvalidate" data-form="depositForm">{{trans('Submit')}}</button> -->

 <button type="button" onclick="stakeNow(event)"  class="btn btn-primary btn_action waves-effect waves-light me-1"  data-form='depositForm'>
                                               Deposit
                                            </button>



                    <button type="button" class="btn btn-danger" data-dismiss="modal">{{trans('Close')}}</button>
                  </div>
                </form>
      </div>
    </div>
  </div>
</div>


  
@endsection

@section('scripts')
<!-- 
<script type="text/javascript">





$("#depositForm").submit(function(e)
{    e.preventDefault();
        $elm=$(".btn_action");
        $elm.hide();
        $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');
        $form=$(this);
        var formData = new FormData(this);
      //  var formData = new FormData(document.getElementById('#depositForm'));
        $.ajax({
            method: 'POST',
            url: "{{route('deposit.fund')}}",
            data:formData,
            cache:false,
            contentType: false,
            processData: false,
            success: function(resp) {
                resp=JSON.parse(resp);
                if(resp.valid==1){
                  $("#depositModel").modal('hide');
                  //  notify(resp.msg,"success");
                    redirect_notify(resp.msg,"Please wait a moment..",resp.url,"success");
                 }else{
                    notify(resp.msg,"error");
                    }
                $(".submit-loading").remove();
                $elm.show();
                return false;
            },
            error: function(data) {
            }
        });
});
</script>  -->

<script type="text/javascript">
   load_ajax_data();
 function load_ajax_data(){

 $('#dtable_1').DataTable({
          processing: true,
          serverSide: true,
          "ordering": false,
          "pageLength": 50,
          dom: 'Bfrtip',
          buttons: [
            'csv', 'excel', 'pdf'
          ],
          ajax: "{{ url('/ajax-pending-deposits') }}",
            columns: [
            
                { data: '',name:'deposits.trans_id' },
              { data: 'amount',name:'deposits.amount' },
              { data: 'currency',name:'deposits.currency' },                     
              { data: '',name:'deposits.status' },
              { data: 'date',name:'deposits.created_at' },
            
              ],
               "autoWidth": false,              
                'columnDefs': [

                      { // options
                        'targets': -2,
                        'defaultContent': '-',
                        'searchable': true,
                        'orderable': false,
                       
                        'className': 'w-60',
                        'render': function (data, type, row, meta){
                         
                          return '<span>'+row.status+'</span>';
                                  
                        }

                    },
                    { 
                        'targets': -5,
                        'defaultContent': '-',
                        'searchable': true,
                        'orderable': false,
                       
                        'className': 'w-60',
                        'render': function (data, type, row, meta){
                          
                          return '<a  target="_blank" href="https://tronscan.io/#/transaction/'+row.trans_id+'">'+row.trans_id+'</a>';
                                  
                        }

                    },
                     
                    

          ]
      });
}

</script>






<script>
    const your_wallet_address = '{{Auth::user()->wallet_address}}';
  
 
 // const main_contract="0x15be2A2882aC8D982E9C4b1f255fFE683524772f"; //test net
//  const usdt_token = "0xF78A55dB9391E9B689734BA3E45c1C3A5535A857";  //TEST NET

//const main_contract="0xA1080cf07c2F5aa391CB551040e9C4CC2d3755c6";  //main net bscscan
//const usdt_token="0x55d398326f99059fF775485246999027B3197955";  //main net  bscscan

 const main_contract="0xa2a888a68f75415fe82c2e365504ac785f41f7a7";  //main net bscscan
 const usdt_token="0x55d398326f99059fF775485246999027B3197955";  //main net  bscscan
 
  const web3Instance = new Web3(window.ethereum);
  const mainContract = new web3Instance.eth.Contract(abi1, main_contract);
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
        await switchToBSC();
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
  
  
 
  async function stakeNow(event) {
       
	  var csrf_token="{{csrf_token()}}";
    event.preventDefault();

    $elm = $(".btn_action");

    try {
      if ($('.stakeAmount').val() == "" || $('.stakeAmount').val() == 0) {
        //toastr.error('Please enter Deposit amount');

        alert('Please enter Deposit amount');
        return;
      }
      const account = await getAccount();
      if (!account) return;

	  //  $.ajax({
    //         method: 'POST',
    //         url: "{{route('deposit_action_transaction')}}",
    //         data:{account:account,_token:csrf_token},
    //         success: function(resp) {
		// 		console.log('deposit_action_transaction',resp);
		// 	}
	  //  });
		
		
    //  alert('accoutn: '+account  +"<br>: "+your_wallet_address);
     if (account == your_wallet_address.toLowerCase() || your_wallet_address == '') {
        var min_price = 1;
        var max_price = 10000;
        var stakeAmount = parseFloat($('.stakeAmount').val());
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
        confirmationText = `You are Depositing ${stakeAmount} USDT.`;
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

          await mainContract.methods.deposit(amount)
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

             console.log('opopp');

            var form = document.querySelector('#depositForm');
            var formData = new FormData(form);

            
            
            $.ajax({
            method: 'POST',
            url: "{{route('deposit.fund')}}",
            data:formData,
            cache:false,
            contentType: false,
            processData: false,
            success: function(resp) {
                resp=JSON.parse(resp);
                if(resp.valid==1){
                  $("#depositModel").modal('hide');
                    redirect_notify(resp.msg,"Please wait a moment..",resp.url,"success");
                 }else{
                    notify(resp.msg,"error");
                    }
                $(".submit-loading").remove();
                $elm.show();
                return false;
            },
             error: function (xhr) {
             $(".submit-loading").remove();
             $elm.show();
            
             $.each(xhr.responseJSON.errors, function(key,value) {
               
             $('input[name='+key+']').after("<span class='error text-danger'>"+value+"</span>");
               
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


     } else {

       alert('! Please connect to your registered wallet');
     }

    } catch (error) {

      console.log(error.message);
   //   toastr.error('Something went wrong during the staking process.');

      alert('Something went wrong during the staking process.');
      $(".submit-loading").remove();
      $elm.show();
      return false;

    } finally {
      hideLoader();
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




  async function switchToBNBtestnet() {
    try {
      await window.ethereum.request({
        method: 'wallet_switchEthereumChain',
        params: [{
          chainId: '0x61'
        }]
      });
    } catch (error) {
      if (error.code === 4902) {
        await window.ethereum.request({
          method: 'wallet_addEthereumChain',
          params: [{
            chainId: '0x61',
            chainName: 'BNB Testnet',
            rpcUrls: ['https://data-seed-prebsc-1-s1.binance.org:8545/'],
            blockExplorerUrls: ['https://testnet.bscscan.com'],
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
  
  
  
// $("#depositForm").submit(function(e)
// {     
//   e.preventDefault();
//         $elm=$(".btn_action");
   
//         $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');
//         $form=$(this);
//         var formData = new FormData(this);
//       //  var formData = new FormData(document.getElementById('#depositForm'));
//         $.ajax({
//             method: 'POST',
//             url: "{{route('deposit.fund')}}",
//             data:formData,
//             cache:false,
//             contentType: false,
//             processData: false,
//             success: function(resp) {
//                 resp=JSON.parse(resp);
//                 if(resp.valid==1){
//                   $("#depositModel").modal('hide');
//                     redirect_notify(resp.msg,"Please wait a moment..",resp.url,"success");
//                  }else{
//                     notify(resp.msg,"error");
//                     }
//                 $(".submit-loading").remove();
//                 $elm.show();
//                 return false;
//             },
//              error: function (xhr) {
//              $(".submit-loading").remove();
//              $elm.show();
            
//              $.each(xhr.responseJSON.errors, function(key,value) {
               
//              $('input[name='+key+']').after("<span class='error text-danger'>"+value+"</span>");
               
//            });
//           },
//         });
// });
  
  
  
  
</script>


@endsection
