@extends('layouts.admin.app')
@section('title')
  | {{ $page_title }}
@endsection
@section('content')


  <style>
    input[type="checkbox"] {
    position: relative !important;
    left: 0 !important;
    opacity: 1 !important;
    }
  </style>
  <!-- Content Header (Page header) -->
  <div class="content-header">
    <div class="d-flex align-items-center">
    <div class="me-auto">
      <h4 class="page-title">{{ $page_title }}</h4>
      <div class="d-inline-block align-items-center">
      <nav>
        <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{url('admin/home')}}"><i class="mdi mdi-home-outline"></i></a></li>
        <li class="breadcrumb-item active" aria-current="page">Withdraw</li>
        </ol>
      </nav>
      </div>
    </div>

    </div>
  </div>

  <!-- Main content -->
  <section class="content">
    <div class="row">





    <div class="col-12">


      <div class="box">
      <div class="box-header with-border">
        <h3 class="box-title">{{$page_title}}</h3>
        <h6 class="box-subtitle"></h6>

      </div>
      <!-- /.box-header -->
      <div class="box-body">
        <div class="row">

        <div class="col-md-12">
          <form method="post" id="searchform">

          <div class="row">
            <div class="col-md-3">
            <div class="form-group ">
              <label>UserId </label>
              <input type="text" class="form-control" name="uname" placeholder="Enter UserId">

            </div>

            </div>



            <div class="col-md-2">
            <div class="form-group ">
              <label>No. Of Rows </label>
              <input type="number" class="form-control" name="rows" placeholder="No. of rows">

            </div>

            </div>


            <div class="col-md-2">
            <div class="form-group ">
              <label> &nbsp; </label>
              <div class="input-group">
              <button class="btn btn-primary btn-sm  btn4" type="submit">Search</button>
              </div>

            </div>
            </div>

          </div>
          </form>



        </div>


        </div>

        <div class="table-responsive">
        <table id="dtable_1" class="table table-bordered table-hover display nowrap margin-top-10 w-p100">
          <thead>
          <tr>
            <th> Select</th>
            <th>Date</th>
         
            <th>User</th>
            <th>Wallet Address</th>
            <th>Wallet </th>

            <th> Amount</th>
            <th>Charge</th>

            <th>Net Amount</th>
            <!-- <th>Bank Detail</th> -->
            <th>Status</th>

          </tr>
          </thead>

        </table>
        </div>
        <div class='row justify-content-center'>
        <div class='col-md-3'>
          <button type="button" id='get-values' class="btn btn-primary" data-bs-toggle="modal"
          data-bs-target="#exampleModal">
          Confirm
          </button>
        </div>
        </div>

      </div>
      <!-- /.box-body -->
      </div>
      <!-- /.box -->
    </div>
    <!-- /.col -->
    </div>
    <!-- /.row -->
  </section>
  <!-- /.content -->

  <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
      <h5 class="modal-title" id="exampleModalLabel">Process Withdrawl</h5>
      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
      <div id="confirmation-table-container"></div>
      <div id="showProcessBtn"></div>.
      </div>
      <div class="modal-footer">
      <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>

      </div>
    </div>
    </div>
  </div>

@endsection




@section('scripts')
 

<script>
  load_ajax_data();

  $("#searchform").submit(function (e) {
    e.preventDefault();
    $elm = $(".btn4");
    $elm.hide();
    $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');

    var rows = $('input[name=rows]').val();
    var uname = $('input[name=uname]').val();

    load_ajax_data(uname, rows);

    $(".submit-loading").remove();
    $elm.show();
  });

  function load_ajax_data(uname = '', rows = 50, status = 0) {
    $('#dtable_1').DataTable({
      processing: true,
      serverSide: true,
      destroy: true,
      ordering: false,
      pageLength: rows,
      bFilter: false,
      dom: 'Bfrtip',
      buttons: ['excel', 'pdf'],
    //   ajax: "{{ url('admin/ajax-pending-usdt-withdraw')}}?uname=" + uname + "&status=" + status,
      ajax: "{{ url('admin/ajax/withdraw/requests') }}?uname=" + uname + "&status=" + status,
      columns: [
        { data: null, name: null }, // Checkbox
        { data: 'date', name: 'withdraw_transactions.created_at' },
        { data: 'username', name: 'users.username' },
        // { data: 'wallet_address', name: 'withdraw_transactions.wallet_address' },
         { data: 'withdraw_wallet', name: 'withdraw_transactions.withdraw_wallet' },
  {
    data: 'wallet',
    name: 'transactions.method_name',
    render: d => d == 'withdrawl_wallet' ? 'Withdrawal Wallet' :
                 d == 'game_wallet' ? 'Game Wallet' : d
},
        { data: 'total_amount', name: 'withdraw_transactions.total_amount' },

        { data: 'charge', name: 'withdraw_transactions.charge' },
        { data: 'amount', name: 'withdraw_transactions.amount' },

        { data: 'status', name: 'withdraw_transactions.status' }
      ],
      autoWidth: false,
      columnDefs: [
        {
          targets: 0, 
          defaultContent: '-',
          searchable: false,
          orderable: false,
          className: 'w-150',
          render: function (data, type, row, meta) {
            return '<input type="checkbox" class="wallet-checkbox" data-wid="' + row.id + '" data-wallet="' + row.withdraw_wallet + '" data-amount="' + row.amount + '">';
          }
        },
        {
          targets: 8, 
          defaultContent: '-',
          searchable: true,
          orderable: false,
          className: '',
          render: function (data, type, row, meta) {
            var resp = "";
            if (row.status == 1) {
              resp += '<span class="badge badge-pill badge-success">Paid</span>';
            } else if (row.status == 0) {
              resp += '<span class="badge badge-pill btn-warning">Pending</span>';
            } else {
              resp += '<span class="badge badge-pill badge-danger">Rejected</span>';
            }
            return resp;
          }
        }
      ]
    });
  }
</script>

  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="{{asset('public/front/js/web3.min.js')}}"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/bignumber.js/9.0.2/bignumber.min.js"></script>

  {{--
  <script>
    $('#get-values').on('click', async function () {
    let walletAddresses = [];
    let amounts = [];
    let wid = [];

    $('.wallet-checkbox:checked').each(function () {
      walletAddresses.push($(this).data('wallet'));
      amounts.push($(this).data('amount'));
      wid.push($(this).data('wid'));
    });


    console.log(wid);
    let tableHTML = `<h6 align="center">Confirm Wallet Address and Amount</h6>
          <table class="table table-bordered" border="1" style="width: 100%; text-align: left; border-collapse: collapse;">
            <thead>
            <tr>
              <th>Wallet Address</th>
              <th>Amount</th>
            </tr>
            </thead>
            <tbody>
          `;
    for (let i = 0; i < walletAddresses.length; i++) {
      tableHTML += `
            <tr>
            <td>${walletAddresses[i]}</td>
            <td>${amounts[i]} USDT</td>
            </tr>
          `;
    }
    tableHTML += `
            </tbody>
          </table><br>
          `;
    $('#confirmation-table-container').html(tableHTML);
    $('#showProcessBtn').html('<button  class="btn btn-primary btn_action1" id="process-withdraw">Process Withdraw</button>');
    $('#process-withdraw').on('click', async function () {
      $elm = $(".btn_action1");
      $elm.hide();
      $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i> <i class="submit-loading" >please wait...</i>');
      $.ajax({
      method: 'POST',
      url: "{{route('withdraw.process.web3')}}",
      data: {
        wid: wid,
      },
      headers: {
        'X-CSRF-TOKEN': "{{csrf_token()}}"
      },
      cache: false,
      success: function (resp) {
        if (resp.status == 200) {
        redirect_notify(resp.msg, "Please wait a moment..", resp.url, "success");
        } else {
        $(".submit-loading").remove();
        $elm.show();
        notify(resp.msg, "error");
        return false;
        }
      },
      error: function (xhr) {
        $(".submit-loading").remove();
        $elm.show();
        $.each(xhr.responseJSON.errors, function (key, value) {
        toastr.error(value);
        });
      },
      });
    });
    });
  </script>
  --}}
  <!-- for binance withdraw -->
  <script>
    $(document).ready(async function () {

    //OUR

    // const contractAddress = "0x19e3d431E6231400c61088b1A74775D3958586A5";    //main net

    //const contractAddress = "0x7C9C7697a6d3F91C8d409eEd79C71026F44A32d2";  //unverified testnet

    // const contractAddress = "0xA1080cf07c2F5aa391CB551040e9C4CC2d3755c6";  //verified testnet

 const contractAddress="0xa2a888a68f75415fe82c2e365504ac785f41f7a7";  //main net bscscan

    //OUR END

    const contractABI = [ 	{ 		"inputs": [ 			{ 				"internalType": "contract IERC20", 				"name": "tokenAddress", 				"type": "address" 			}, 			{ 				"internalType": "address", 				"name": "poolContract", 				"type": "address" 			} 		], 		"stateMutability": "nonpayable", 		"type": "constructor" 	}, 	{ 		"anonymous": false, 		"inputs": [ 			{ 				"indexed": true, 				"internalType": "address", 				"name": "account", 				"type": "address" 			}, 			{ 				"indexed": false, 				"internalType": "uint256", 				"name": "value", 				"type": "uint256" 			} 		], 		"name": "Deposit", 		"type": "event" 	}, 	{ 		"anonymous": false, 		"inputs": [ 			{ 				"indexed": true, 				"internalType": "address", 				"name": "user", 				"type": "address" 			}, 			{ 				"indexed": true, 				"internalType": "address", 				"name": "referral", 				"type": "address" 			}, 			{ 				"indexed": false, 				"internalType": "uint256", 				"name": "amount", 				"type": "uint256" 			} 		], 		"name": "LevelPaid", 		"type": "event" 	}, 	{ 		"anonymous": false, 		"inputs": [ 			{ 				"indexed": true, 				"internalType": "address", 				"name": "user", 				"type": "address" 			}, 			{ 				"indexed": true, 				"internalType": "address", 				"name": "referral", 				"type": "address" 			}, 			{ 				"indexed": false, 				"internalType": "uint256", 				"name": "amount", 				"type": "uint256" 			} 		], 		"name": "ReferralPaid", 		"type": "event" 	}, 	{ 		"anonymous": false, 		"inputs": [ 			{ 				"indexed": true, 				"internalType": "address", 				"name": "account", 				"type": "address" 			}, 			{ 				"indexed": false, 				"internalType": "uint256", 				"name": "value", 				"type": "uint256" 			} 		], 		"name": "Register", 		"type": "event" 	}, 	{ 		"anonymous": false, 		"inputs": [ 			{ 				"indexed": false, 				"internalType": "address[]", 				"name": "recipients", 				"type": "address[]" 			}, 			{ 				"indexed": false, 				"internalType": "uint256[]", 				"name": "amounts", 				"type": "uint256[]" 			} 		], 		"name": "TokensWithdrawn", 		"type": "event" 	}, 	{ 		"anonymous": false, 		"inputs": [ 			{ 				"indexed": true, 				"internalType": "address", 				"name": "account", 				"type": "address" 			}, 			{ 				"indexed": false, 				"internalType": "uint256", 				"name": "value", 				"type": "uint256" 			} 		], 		"name": "Upgrade", 		"type": "event" 	}, 	{ 		"anonymous": false, 		"inputs": [ 			{ 				"indexed": true, 				"internalType": "address", 				"name": "account", 				"type": "address" 			}, 			{ 				"indexed": false, 				"internalType": "uint256", 				"name": "value", 				"type": "uint256" 			} 		], 		"name": "Withdraw", 		"type": "event" 	}, 	{ 		"inputs": [ 			{ 				"internalType": "address", 				"name": "admin", 				"type": "address" 			} 		], 		"name": "changeAdmin", 		"outputs": [], 		"stateMutability": "nonpayable", 		"type": "function" 	}, 	{ 		"inputs": [ 			{ 				"internalType": "uint256", 				"name": "amount", 				"type": "uint256" 			} 		], 		"name": "deposit", 		"outputs": [], 		"stateMutability": "nonpayable", 		"type": "function" 	}, 	{ 		"inputs": [ 			{ 				"internalType": "address", 				"name": "tokenAddress", 				"type": "address" 			}, 			{ 				"internalType": "address", 				"name": "account", 				"type": "address" 			}, 			{ 				"internalType": "uint256", 				"name": "amount", 				"type": "uint256" 			} 		], 		"name": "ownerWithdraw", 		"outputs": [], 		"stateMutability": "nonpayable", 		"type": "function" 	}, 	{ 		"inputs": [], 		"name": "poolIncome", 		"outputs": [ 			{ 				"internalType": "uint256", 				"name": "", 				"type": "uint256" 			} 		], 		"stateMutability": "view", 		"type": "function" 	}, 	{ 		"inputs": [ 			{ 				"internalType": "uint256", 				"name": "amount", 				"type": "uint256" 			}, 			{ 				"internalType": "address", 				"name": "referral", 				"type": "address" 			}, 			{ 				"internalType": "uint256", 				"name": "direct_income", 				"type": "uint256" 			}, 			{ 				"internalType": "bool", 				"name": "poolEntry", 				"type": "bool" 			} 		], 		"name": "register", 		"outputs": [], 		"stateMutability": "nonpayable", 		"type": "function" 	}, 	{ 		"inputs": [ 			{ 				"internalType": "address", 				"name": "", 				"type": "address" 			} 		], 		"name": "registered", 		"outputs": [ 			{ 				"internalType": "bool", 				"name": "", 				"type": "bool" 			} 		], 		"stateMutability": "view", 		"type": "function" 	}, 	{ 		"inputs": [], 		"name": "tokenContract", 		"outputs": [ 			{ 				"internalType": "contract IERC20", 				"name": "", 				"type": "address" 			} 		], 		"stateMutability": "view", 		"type": "function" 	}, 	{ 		"inputs": [ 			{ 				"internalType": "address", 				"name": "account", 				"type": "address" 			}, 			{ 				"internalType": "uint256", 				"name": "amount", 				"type": "uint256" 			} 		], 		"name": "transferAmount", 		"outputs": [], 		"stateMutability": "nonpayable", 		"type": "function" 	}, 	{ 		"inputs": [ 			{ 				"internalType": "uint256", 				"name": "amount", 				"type": "uint256" 			}, 			{ 				"internalType": "address", 				"name": "levelUser", 				"type": "address" 			}, 			{ 				"internalType": "uint256", 				"name": "level_income", 				"type": "uint256" 			}, 			{ 				"internalType": "bool", 				"name": "poolEntry", 				"type": "bool" 			} 		], 		"name": "upgrade", 		"outputs": [], 		"stateMutability": "nonpayable", 		"type": "function" 	}, 	{ 		"inputs": [ 			{ 				"internalType": "uint256", 				"name": "amount", 				"type": "uint256" 			} 		], 		"name": "withdrawNative", 		"outputs": [], 		"stateMutability": "nonpayable", 		"type": "function" 	}, 	{ 		"inputs": [ 			{ 				"internalType": "address[]", 				"name": "recipients", 				"type": "address[]" 			}, 			{ 				"internalType": "uint256[]", 				"name": "amounts", 				"type": "uint256[]" 			} 		], 		"name": "withdrawTokens", 		"outputs": [], 		"stateMutability": "nonpayable", 		"type": "function" 	}, 	{ 		"stateMutability": "payable", 		"type": "receive" 	} ];
   if (typeof window.ethereum !== 'undefined') {
      const web3 = new Web3(window.ethereum);
      const chainId = await web3.eth.getChainId();
      if (chainId !== 56) {
      alert("Please connect to BSC Mainnet!");
     // return;
      }

      try {
      await window.ethereum.request({ method: "eth_requestAccounts" });
      const contract = new web3.eth.Contract(contractABI, contractAddress);
      const account = (await web3.eth.getAccounts())[0];

      //   our

      // const owner = '0x0D82d788BFbD41177e36462c803375EF48ADbc9b';
      //   our end  

      const owner = '0xb279bd03ac57f5bb4b91b9f4d7792ef793a99f82'; 

      $('#get-values').on('click', async function () {

         await switchToBNB();
       
      
        let walletAddresses = [];
        let amounts = [];
        let wid = [];
        $('.wallet-checkbox:checked').each(function () {
        walletAddresses.push($(this).data('wallet'));
        amounts.push($(this).data('amount'));
        wid.push($(this).data('wid'));
        });


        console.log(wid);
        let tableHTML = `<h6 align="center">Confirm Wallet Address and Amount</h6>
          <table class="table table-bordered" border="1" style="width: 100%; text-align: left; border-collapse: collapse;">
            <thead>
            <tr>
              <th>Wallet Address</th>
              <th>Amount</th>
            </tr>
            </thead>
            <tbody>
          `;
        for (let i = 0; i < walletAddresses.length; i++) {
        tableHTML += `
            <tr>
            <td>${walletAddresses[i]}</td>
            <td>${amounts[i]} USDT</td>
            </tr>
          `;
        }
        tableHTML += `
            </tbody>
          </table><br>
          `;
        $('#confirmation-table-container').html(tableHTML);
        $('#showProcessBtn').html('<button  class="btn btn-primary btn_action1" id="process-withdraw">Process Withdraw</button>');

        $('#process-withdraw').on('click', async function () {
     
        if (owner.toLowerCase() !== account.toLowerCase()) {
          alert("Only the contract owner can perform this action.");
          $(".submit-loading").remove();
          $elm.show();
          return;
        }
        if (!confirm("Are you sure you want to process the withdrawal?")) {
          return;
        }
           $elm = $(".btn_action1");
        $elm.hide();
        $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i> <i class="submit-loading" >please wait...</i>');

        let selectedWallets = [];
        let selectedAmounts = [];
        $('.wallet-checkbox:checked').each(function () {
          const valueString = '1000000000000000000';
          const amts = new BigNumber(valueString).times($(this).data('amount'));
          const amount__ = amts.toString(10);
          selectedWallets.push($(this).data('wallet'));
          selectedAmounts.push(amount__);
        });

        if (selectedWallets.length > 0) {
          try {
          const tx = await contract.methods.withdrawTokens(selectedWallets, selectedAmounts).send({ from: account });
          alert(`Tokens transferred successfully! Transaction Hash: ${tx.transactionHash}`);
          $.ajax({
            method: 'POST',
            url: "{{route('withdraw.process.web3')}}",
            data: {
            wid: wid,
            txn_hash: tx.transactionHash,
            },
            headers: {
            'X-CSRF-TOKEN': "{{csrf_token()}}"
            },
            cache: false,
            success: function (resp) {
            if (resp.status == 200) {
              redirect_notify(resp.msg, "Please wait a moment..", resp.url, "success");
            } else {
              $(".submit-loading").remove();
              $elm.show();
              notify(resp.msg, "error");
              return false;
            }
            },
            error: function (xhr) {
            $(".submit-loading").remove();
            $elm.show();
            $.each(xhr.responseJSON.errors, function (key, value) {
              toastr.error(value);
            });
            },
          });

          } catch (error) {
          alert(`Transaction failed: ${error.message}`);
          $(".submit-loading").remove();
          $elm.show();

          }
        } else {
          alert("No wallets selected.");
          $(".submit-loading").remove();
          $elm.show();

        }
        });
      });
      } catch (error) {
      alert("Failed to connect wallet. Please try again.");
      }
    } else {
      alert("Wallet not detected!");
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
            rpcUrls: ['https://bsc-mainnet.infura.io'],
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
</script>





@endsection