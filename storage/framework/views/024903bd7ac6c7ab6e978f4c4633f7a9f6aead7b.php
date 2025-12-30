
<?php $__env->startSection('title'); ?>
| <?php echo e($page_title); ?>

<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>

<section class="section">
  <ul class="breadcrumb breadcrumb-style ">
    <li class="breadcrumb-item">
      <h4 class="page-title m-b-0"></h4>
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
            <h4> Purchased Packages</h4>
            <div class="ms-auto adminNotAllowedinPreview">
              <a href="<?php echo e(url('minting-package')); ?>" class="btn btn-primary btn-sm">Purchase Again</a>
            </div>
            <div class="card-header-form">
            </div>
          </div>
          <div class="card-body p-2">



            <div class="table-responsive">
              <table class="table table-bordered  table-striped1" id="example">
                <thead>
                  <tr>
                    <!-- <th>Transaction Hash</th> -->
                    <th>Package Name</th>

                    <th>Total Amount</th>

                    <th>Payment Method</th>
                    <th>Status</th>
                    <th> Date</th>
                    <!-- <th>Action</th> -->
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $i=1;
                  ?>
                  <?php $__currentLoopData = $lending_log; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ll): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <tr>
                    
                    <td><?php echo e($ll->package_name); ?></td>
                    <td>
                      <?php echo e(general()->symbol); ?><?php echo e($ll->lend_amount); ?>

                    </td>


                    <td>
                      <?php echo e(ucwords($ll->payment_method)); ?>

                      

                    </td>



                    <td>

                      <span class="w-75 badge badge-capsule
                                   
                                        <?php if($ll->status == 0): ?>
                                            badge-primary
                                        <?php elseif($ll->status == 2): ?>
                                            badge-danger
                                         <?php else: ?>
                                            badge-success   
                                        <?php endif; ?>
                                  
                                    ">
                        <?php if($ll->status==1): ?>
                        <?php echo e('Purchased'); ?>

                        <?php else: ?>
                        <?php echo e('Pending'); ?>


                        <?php endif; ?>


                      </span>
                    </td>
                    <td><?php echo e($ll->created_at); ?></td>
                    <!-- <td><button disabled class='btn btn-primary claimBonus btn_action'>Claim </button></td> -->
                  </tr>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>


              </table>
              </dih>


            </div>
          </div>
        </div>
      </div>

    </div>
</section>





<?php $__env->stopSection(); ?>


<?php $__env->startSection('scripts'); ?>
<script src="<?php echo e(asset('public/front/js/web3.min.js')); ?>"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bignumber.js/9.0.2/bignumber.min.js"></script>
<script src="<?php echo e(asset('public/front/js/abi.js')); ?>"></script>


<script>
  const your_wallet_address = '<?php echo e(Auth::user()->wallet_address); ?>';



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

    const round_no = await mainContract.methods.currentSaleRound.call();

    $('#roundName').html(roundArray[round_no - 1]);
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
                  url: '<?php echo e(route("storeclaimhistory")); ?>',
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
                    console.log('Stored in DB:', response);
                  },
                  error: function(xhr) {
                    toastr.error(xhr.responseText);
                    console.error('Failed to store transaction:', xhr.responseText);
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

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.user.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/dsvinfos/public_html/the_era/resources/views/manage/user/order/pack_orders.blade.php ENDPATH**/ ?>