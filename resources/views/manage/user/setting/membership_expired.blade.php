<!DOCTYPE html>
<html lang="en">

<?php
header('Access-Control-Allow-Origin: *');
?>
<head>

  @include('layouts.user.header')
</head>



<body>
  <div class="loader"></div>
  

  <div id="app">
    <div class="main-wrapper main-wrapper-1">

      @include('layouts.user.top')


      <div class="main-sidebar sidebar-style-2">

        <!-- sidebar-->
        @include('layouts.user.sidebar')
      </div>

      <!-- Content Wrapper. Contains page content -->
      <div class="main-content">
        <section class="section">
          <ul class="breadcrumb breadcrumb-style ">
            <li class="breadcrumb-item">
              <h4 class="page-title m-b-0">Membership</h4>
            </li>

          </ul>
          <div class="section-body">
           <div class="row clearfix">

            <div class="col-12 col-md-12 col-lg-12 ">
              <div class="card">
                <div class="card-header">
                  <h4>Activate Membership</h4>
                </div>
                <div class="card-body">
                  <div class="form-group">
                    <div class="panel-body text-center">
                      <ul class="list-group">
                        <li class="list-group-item" style="color:red"><strong>Currently you do not have an active membership.</strong></li>
                        <li class="list-group-item" style="color:red"><strong>Please activate your account by purchasing {{general()->membership_fee}} BUSD membership fee in order to gain access to your dashboard. </strong></li>
                        {{--<li class="list-group-item" style="color:red"><strong>Membership fee is <h4>{{general()->membership_fee}}{{general()->symbol}}</h4> for {{general()->membership_days}} days</strong></li>--}}
                      </ul>
                    </div>

                  </div>


                </div>
                <div class="card-footer text-center">



                 <div class="text-center">

                 @if(general()->membership_fee>0)
                  <form id="membershipForm" method="post"   enctype="multipart/form-data">
                   @csrf
                   <input type="hidden" id="ethAccountID" value="">
                   <input type="hidden" name="membership_fee" id="membership_fee" value="{{general()->membership_fee}}">
                   <button type="submit" class="btn btn-info btn-lg  mr-1 btn_action"  id="formvalidate" data-form="membershipForm"> Activate Now</button>
                   <p class="waiting" style="display: none">processing.... please wait  do not press back button or refresh</p>
                 </form>
                 @endif
               </div>
             </div>
           </div>

         </div>



       </div>

     </div>
   </section>



   <div class="settingSidebar">
    <a href="javascript:void(0)" class="settingPanelToggle"> <i class="fa fa-spin fa-cog"></i>
    </a>
    <div class="settingSidebar-body ps-container ps-theme-default">
      <div class=" fade show active">
        <div class="setting-panel-header">Setting Panel
        </div>
        <div class="p-15 border-bottom">
          <h6 class="font-medium m-b-10">Select Layout</h6>
          <div class="selectgroup layout-color w-50">
            <label class="selectgroup-item">
              <input type="radio" name="value" value="1" class="selectgroup-input-radio select-layout" checked>
              <span class="selectgroup-button">Light</span>
            </label>
            <label class="selectgroup-item">
              <input type="radio" name="value" value="2" class="selectgroup-input-radio select-layout">
              <span class="selectgroup-button">Dark</span>
            </label>
          </div>
        </div>
        <div class="p-15 border-bottom">
          <h6 class="font-medium m-b-10">Sidebar Color</h6>
          <div class="selectgroup selectgroup-pills sidebar-color">
            <label class="selectgroup-item">
              <input type="radio" name="icon-input" value="1" class="selectgroup-input select-sidebar">
              <span class="selectgroup-button selectgroup-button-icon" data-bs-toggle="tooltip"
              data-original-title="Light Sidebar"><i class="fas fa-sun"></i></span>
            </label>
            <label class="selectgroup-item">
              <input type="radio" name="icon-input" value="2" class="selectgroup-input select-sidebar" checked>
              <span class="selectgroup-button selectgroup-button-icon" data-bs-toggle="tooltip"
              data-original-title="Dark Sidebar"><i class="fas fa-moon"></i></span>
            </label>
          </div>
        </div>
        <div class="p-15 border-bottom">
          <h6 class="font-medium m-b-10">Color Theme</h6>
          <div class="theme-setting-options">
            <ul class="choose-theme list-unstyled mb-0">
              <li title="white" class="active">
                <div class="white"></div>
              </li>
              <li title="cyan">
                <div class="cyan"></div>
              </li>
              <li title="black">
                <div class="black"></div>
              </li>
              <li title="purple">
                <div class="purple"></div>
              </li>
              <li title="orange">
                <div class="orange"></div>
              </li>
              <li title="green">
                <div class="green"></div>
              </li>
              <li title="red">
                <div class="red"></div>
              </li>
            </ul>
          </div>
        </div>
        <div class="p-15 border-bottom">
          <div class="theme-setting-options">
            <label class="m-b-0">
              <input type="checkbox" name="custom-switch-checkbox" class="custom-switch-input"
              id="mini_sidebar_setting">
              <span class="custom-switch-indicator"></span>
              <span class="control-label p-l-10">Mini Sidebar</span>
            </label>
          </div>
        </div>
        <div class="p-15 border-bottom">
          <div class="theme-setting-options">
            <label class="m-b-0">
              <input type="checkbox" name="custom-switch-checkbox" class="custom-switch-input"
              id="sticky_header_setting">
              <span class="custom-switch-indicator"></span>
              <span class="control-label p-l-10">Sticky Header</span>
            </label>
          </div>
        </div>
        <div class="mt-4 mb-4 p-3 align-center rt-sidebar-last-ele">
          <a href="#" class="btn btn-icon icon-left btn-primary btn-restore-theme">
            <i class="fas fa-undo"></i> Restore Default
          </a>
        </div>
      </div>
    </div>
  </div>

</div>
<footer class="main-footer">
  <div class="footer-left">
   Copyright &copy; <?=date('Y');?>, <b>All right reserved</b>
 </div>
 <div class="footer-right">
 </div>
</footer>
</div>
</div>


@include('layouts.user.scripts')
@yield('scripts')

@if(general()->membership_fee > 0)
<script type="text/javascript">


  let contractAddress = '0xAF92f9Fe6f11579986c9d6dD20ae672eaA1ede69';

  let minABI = [{"inputs":[],"stateMutability":"nonpayable","type":"constructor"},{"anonymous":false,"inputs":[{"indexed":true,"internalType":"address","name":"owner","type":"address"},{"indexed":true,"internalType":"address","name":"spender","type":"address"},{"indexed":false,"internalType":"uint256","name":"value","type":"uint256"}],"name":"Approval","type":"event"},{"anonymous":false,"inputs":[{"indexed":false,"internalType":"address","name":"owner","type":"address"}],"name":"OwnershipTransferred","type":"event"},{"anonymous":false,"inputs":[{"indexed":true,"internalType":"address","name":"from","type":"address"},{"indexed":true,"internalType":"address","name":"to","type":"address"},{"indexed":false,"internalType":"uint256","name":"value","type":"uint256"}],"name":"Transfer","type":"event"},{"inputs":[],"name":"_buySlowdownEnabled","outputs":[{"internalType":"bool","name":"","type":"bool"}],"stateMutability":"view","type":"function"},{"inputs":[],"name":"_maxTransferUnit","outputs":[{"internalType":"uint256","name":"","type":"uint256"}],"stateMutability":"view","type":"function"},{"inputs":[],"name":"_maxWalletToken","outputs":[{"internalType":"uint256","name":"","type":"uint256"}],"stateMutability":"view","type":"function"},{"inputs":[],"name":"_slowdownTimerInterval","outputs":[{"internalType":"uint8","name":"","type":"uint8"}],"stateMutability":"view","type":"function"},{"inputs":[{"internalType":"address","name":"owner","type":"address"},{"internalType":"address","name":"spender","type":"address"}],"name":"allowance","outputs":[{"internalType":"uint256","name":"","type":"uint256"}],"stateMutability":"view","type":"function"},{"inputs":[{"internalType":"address","name":"spender","type":"address"},{"internalType":"uint256","name":"amount","type":"uint256"}],"name":"approve","outputs":[{"internalType":"bool","name":"","type":"bool"}],"stateMutability":"nonpayable","type":"function"},{"inputs":[{"internalType":"address","name":"adr","type":"address"}],"name":"authorize","outputs":[],"stateMutability":"nonpayable","type":"function"},{"inputs":[{"internalType":"address","name":"account","type":"address"}],"name":"balanceOf","outputs":[{"internalType":"uint256","name":"","type":"uint256"}],"stateMutability":"view","type":"function"},{"inputs":[{"internalType":"address","name":"","type":"address"}],"name":"blacklisted","outputs":[{"internalType":"bool","name":"","type":"bool"}],"stateMutability":"view","type":"function"},{"inputs":[],"name":"decimals","outputs":[{"internalType":"uint8","name":"","type":"uint8"}],"stateMutability":"view","type":"function"},{"inputs":[{"internalType":"address","name":"spender","type":"address"},{"internalType":"uint256","name":"subtractedValue","type":"uint256"}],"name":"decreaseAllowance","outputs":[{"internalType":"bool","name":"","type":"bool"}],"stateMutability":"nonpayable","type":"function"},{"inputs":[{"internalType":"address","name":"","type":"address"}],"name":"deposites","outputs":[{"internalType":"uint256","name":"","type":"uint256"}],"stateMutability":"view","type":"function"},{"inputs":[{"internalType":"address","name":"","type":"address"}],"name":"excludedFromTax","outputs":[{"internalType":"bool","name":"","type":"bool"}],"stateMutability":"view","type":"function"},{"inputs":[],"name":"getOwner","outputs":[{"internalType":"address","name":"","type":"address"}],"stateMutability":"view","type":"function"},{"inputs":[{"internalType":"address","name":"spender","type":"address"},{"internalType":"uint256","name":"addedValue","type":"uint256"}],"name":"increaseAllowance","outputs":[{"internalType":"bool","name":"","type":"bool"}],"stateMutability":"nonpayable","type":"function"},{"inputs":[{"internalType":"address","name":"adr","type":"address"}],"name":"isAuthorized","outputs":[{"internalType":"bool","name":"","type":"bool"}],"stateMutability":"view","type":"function"},{"inputs":[{"internalType":"address","name":"account","type":"address"}],"name":"isOwner","outputs":[{"internalType":"bool","name":"","type":"bool"}],"stateMutability":"view","type":"function"},{"inputs":[],"name":"name","outputs":[{"internalType":"string","name":"","type":"string"}],"stateMutability":"view","type":"function"},{"inputs":[{"internalType":"address","name":"holder","type":"address"}],"name":"setBlackList","outputs":[],"stateMutability":"nonpayable","type":"function"},{"inputs":[{"internalType":"bool","name":"enabled","type":"bool"}],"name":"setBuySlowDownEnabled","outputs":[],"stateMutability":"nonpayable","type":"function"},{"inputs":[{"internalType":"address","name":"holder","type":"address"},{"internalType":"bool","name":"exempt","type":"bool"}],"name":"setIsTimelockExempt","outputs":[],"stateMutability":"nonpayable","type":"function"},{"inputs":[{"internalType":"address","name":"holder","type":"address"},{"internalType":"bool","name":"exempt","type":"bool"}],"name":"setIsTxLimitExempt","outputs":[],"stateMutability":"nonpayable","type":"function"},{"inputs":[{"internalType":"uint256","name":"maxWallPercent","type":"uint256"}],"name":"setMaxWalletPercent","outputs":[],"stateMutability":"nonpayable","type":"function"},{"inputs":[{"internalType":"uint8","name":"timeInterval","type":"uint8"}],"name":"setSlowDownInterval","outputs":[],"stateMutability":"nonpayable","type":"function"},{"inputs":[{"internalType":"uint256","name":"maxTransferUnit","type":"uint256"}],"name":"setTransferUnit","outputs":[],"stateMutability":"nonpayable","type":"function"},{"inputs":[{"internalType":"address","name":"holder","type":"address"}],"name":"setWhiteList","outputs":[],"stateMutability":"nonpayable","type":"function"},{"inputs":[],"name":"symbol","outputs":[{"internalType":"string","name":"","type":"string"}],"stateMutability":"view","type":"function"},{"inputs":[],"name":"taxFee","outputs":[{"internalType":"uint256","name":"","type":"uint256"}],"stateMutability":"view","type":"function"},{"inputs":[],"name":"totalClaims","outputs":[{"internalType":"uint256","name":"","type":"uint256"}],"stateMutability":"view","type":"function"},{"inputs":[],"name":"totalSupply","outputs":[{"internalType":"uint256","name":"","type":"uint256"}],"stateMutability":"view","type":"function"},{"inputs":[],"name":"tradingOpen","outputs":[{"internalType":"bool","name":"","type":"bool"}],"stateMutability":"view","type":"function"},{"inputs":[{"internalType":"address","name":"recipient","type":"address"},{"internalType":"uint256","name":"amount","type":"uint256"}],"name":"transfer","outputs":[{"internalType":"bool","name":"","type":"bool"}],"stateMutability":"nonpayable","type":"function"},{"inputs":[{"internalType":"address","name":"sender","type":"address"},{"internalType":"address","name":"recipient","type":"address"},{"internalType":"uint256","name":"amount","type":"uint256"}],"name":"transferFrom","outputs":[{"internalType":"bool","name":"","type":"bool"}],"stateMutability":"nonpayable","type":"function"},{"inputs":[{"internalType":"address payable","name":"adr","type":"address"}],"name":"transferOwnership","outputs":[],"stateMutability":"nonpayable","type":"function"},{"inputs":[{"internalType":"address","name":"adr","type":"address"}],"name":"unauthorize","outputs":[],"stateMutability":"nonpayable","type":"function"},{"inputs":[{"internalType":"address","name":"","type":"address"}],"name":"userClaims","outputs":[{"internalType":"uint256","name":"","type":"uint256"}],"stateMutability":"view","type":"function"}];

  async function getAccount() {

   try {

     const accounts = await ethereum.request({ method: 'eth_requestAccounts' });
     const account = accounts[0];

     $('#ethAccountID').val(account);

   }catch (err) {

    if(err.message){

      toastr.error(err.message);
      return false; 

    }else{

      toastr.error("Something is wrong.Please try again later.");
      return false;
    }
    return false;
  }

}

async function getchainId() 
{
  selectDifferentNetwork = "0";
  const chainId = await ethereum.request({ method: 'eth_chainId' });
  var numericChainID = Web3.utils.hexToNumber(chainId);

  if(numericChainID != 56)
  {
    selectDifferentNetwork = "1";
  }
  return Promise.resolve(selectDifferentNetwork);
}

$(document).ready(function(){
  getAccount();
});

$("#membershipForm").submit(function(e)
{    
  e.preventDefault();
  $elm=$(".btn_action");
  $form=$(this);
  var formData = new FormData(this);
  
  if($('#ethAccountID').val().trim() == "")
  {
    getAccount();
    toastr.error("Please install / login metamask.");
    return false;

  }

  getchainId().then(function(response){
    if(response == 1)
    {
      toastr.error("Please change network on metamask.");
      return;
    }else{



      if (typeof window.ethereum !== 'undefined'){

        $elm.hide();
        $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');

        $('.waiting').show();



        // const web3 = new Web3(window.web3.currentProvider);
        const web3 = new Web3(window.ethereum);

        const contractInstanceMainBusd =  new web3.eth.Contract(minABIBUSDMainContract, contractBUSDMainContractAddress);

        const contractInstanceOurBusd =  new web3.eth.Contract(minABIBUSDOurContract, contractBUSDOurContractAddress);

        //var amt = 0.1;
        var amt = {{general()->membership_fee}};
        //var amt = 0.001;

        total_amount = amt*1e18;

        const amount = ""+total_amount+"";

        const txMainContract = {

          from: $('#ethAccountID').val(),

          to: contractInstanceMainBusd._address,

          data: contractInstanceMainBusd.methods.approve(contractBUSDOurContractAddress, web3.utils.toWei( amt.toString() ) ).encodeABI()

        }

        const txOurContract = {

          from: $('#ethAccountID').val(),

          to: contractInstanceOurBusd._address,

          data: contractInstanceOurBusd.methods.deposit(amount).encodeABI()

        }

        web3.eth.sendTransaction(txMainContract).then(res => {

          web3.eth.sendTransaction(txOurContract).then(res => {

            $.ajax({
              method: 'POST',
              url: "{{route('membership.confirm')}}",
              data:formData,
              cache:false,
              contentType: false,
              processData: false,
              success: function(resp) {
                resp=JSON.parse(resp);
                $('.waiting').hide();
                if(resp.valid==1){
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


          }).catch(err => {
           $('.waiting').hide();
           if(err.message){

            toastr.error(err.message);
            return false; 

          }else{

            toastr.error("Something is wrong.Please try again later.");
            return false;
          }

          return false;

        });

        }).catch(err => {
         $('.waiting').hide();
         if(err.message){

          toastr.error(err.message);
          return false; 

        }else{

          toastr.error("Something is wrong.Please try again later.");
          return false;
        }

        return false;


      });

      }

      else

      {

       toastr.error('MetaMask is not installed!');

       return;

     }
   }
 });


});
</script> 

@else
<script> 

  $("#membershipForm_no_test").submit(function(e)
  {    
    e.preventDefault();
    $elm=$(".btn_action");
    $form=$(this);
    var formData = new FormData(this);

    $.ajax({
      method: 'POST',
      url: "{{route('membership.confirm')}}",
      data:formData,
      cache:false,
      contentType: false,
      processData: false,
      success: function(resp) {
        resp=JSON.parse(resp);
        $('.waiting').hide();
        if(resp.valid==1){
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
</script> 

@endif


</body>

</html>


