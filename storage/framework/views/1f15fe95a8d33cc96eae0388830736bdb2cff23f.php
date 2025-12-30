<?php
use App\Models\Rank;
?>

<?php $__env->startSection('title'); ?>
| <?php echo e($page_title); ?>

<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
<style>
  
  
  
  .card .card-header{
    
    display:block !important;
  }
  
  .modal-body1 {
    padding: 0px;
  }

  .modal-footer1 {
    padding: 0px;
  }

  td,th,h4{
    text-align:center;
  }
  
  
 /* @media (min-width: 1025px) and (max-width: 1255px) {
    .card .income h4 {
        font-size: 10px !important;
        padding-right: 0 !important;
    }
}
  */


@media(max-width: 776px){
    .invest-box {
        font-size: 12px !important;   /* Mobile font-size */
        padding: 8px !important;
    }
    .invest-box a {
        font-size: 12px !important;   /* Button small */
        padding: 3px 6px !important;
    }
}




  
</style>


     <style>
          .input-icon-btn {
            background: transparent;
            border: none;
            padding: 0 6px;
            display: flex;
            align-items: center;
            cursor: pointer;
          }

          .input-icon-btn svg {
            width: 24px;
            height: 24px;
          }


          @media(max-width: 576px) {
            .input-group-text svg {
              width: 20px;
              height: 20px;
            }
          }
        </style>

<section class="section">
  <!--  <ul class="breadcrumb breadcrumb-style ">
            <li class="breadcrumb-item">
              <h4 class="page-title m-b-0">Dashboard</h4>
            </li>           
            <li class="breadcrumb-item active">Dashboard </li>
          </ul> -->


  <?php if(Auth::user()->is_franchise==1): ?>
  <div class="row">
    <div class="col-6 col-md-6 col-lg-3">
      <div class="card card-danger">
        <div class="card-header">
          <h4>Store Balance</h4>
        </div>
        <div class="card-body">
          <div class="article-image" data-background="">
            <h2 class="mb-3 font-16 text-uppercase">
              <b><?php echo e(general()->symbol); ?> <?php echo e($franchise->balance ?? 'N/A'); ?></b>


            </h2>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="row">
    <div class="col-6 col-md-6 col-lg-6">
      <div class="card card-danger">
        <div class="card-header">
          <h4> Store Address</h4>
        </div>
        <div class="card-body">
          <h2 class="mb-3 font-16 text-uppercase">
            <?php echo e($franchise->store_address); ?>

          </h2>
        </div>
      </div>
    </div>
    <div class="col-6 col-md-6 col-lg-6">
      <div class="card card-danger">
        <div class="card-header">
          <h4> Notes</h4>
        </div>
        <div class="card-body">
          <h2 class="mb-3 font-16 text-uppercase">
            <?php echo e($franchise->notes); ?>

          </h2>
        </div>
      </div>
    </div>


    <div class="col-6 col-md-12 col-lg-12">
      <div class="card card-danger">
        <div class="card-header">
          <h4> Sale Now</h4>
        </div>
        <div class="card-body">
          <h2 class="mb-3 font-16 text-uppercase">

            <form id="calcAmt">
              <?php echo csrf_field(); ?>
              <!-- <span id="count">1</span> -->

              <div class="row">
                <div class="col-sm-6">
                  <label>User Id</label>
                  <input type="text" name="user_id" id="user_id" placeholder="Enter user id" class="form-control">
                  <span id="ref"></span>
                </div>
              </div>
              <div class="appending_div pt-2">
                <div class="row">
                  <div class="col-sm-4">
                    <label>Product : </label>
                    <select name="blog_linku_one[]" class="form-control" id="product-select_1">
                      <option value="">Select Product</option>
                      <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                      <option value="[<?php echo e($product->id); ?>][<?php echo e($product->base_price); ?>]" data-val="<?php echo e($product->base_price); ?>" class="price-input"><?php echo e($product->name); ?> &nbsp;<?php echo e(general()->symbol); ?><?php echo e($product->base_price); ?></option>
                      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    </select>

                    
                  </div>

                  <div class="col-sm-4">
                    <label> Quantity:</label>
                    
                    <input type="text" name="quantity_linkn_one[]" class="form-control " id="quantity-input_1" value="1" onkeyup="totalPrice()">

                  </div>
                  <div class="col-sm-4 pt-4">
                    <span class="fa fa-plus add" id="add"></span>

                  </div>
                </div>
              </div>
              <div id="totalAmount">
                Total Amount: <span id="total">0</span>
              </div>
              <div class="box-footer pt-2 text-center">
                <button type="submit" class="btn btn-info btn4" id="calc">Calculate Amount</button>
                <button type="submit" class="btn btn-primary btn4" id="saleProd">
                  Submit
                </button>
              </div>

            </form>
          </h2>
        </div>
      </div>
    </div>




  </div>

  <?php else: ?>

 

  <!-- new layout -->
  
  
  <div class="row mb-3">
    <div style="
    width: 100%;
    background: rgba(0, 0, 0, 0.35);
    border: 1px solid rgba(0, 255, 255, 0.15);
    border-radius: 6px;
    padding: 6px 0;
    text-align: center;
    box-shadow: 0 0 8px rgba(0,255,255,0.2);
">
    <marquee behavior="scroll" direction="left" scrollamount="4" style="color:#d7faff; font-size:13px;">
        Welcome to The Eraa - Your Smart Dashboard Experience.
    </marquee>
</div>

  </div>
  

<div class="row">

    <div class="col-md-6">

<div class="card shadow-lg border-0"
     style="
        /* background: rgba(255, 255, 255, 0.06); */
           background: rgba(0,0,0,0.65);
        backdrop-filter: blur(0.5px);
        border-radius:8px;
        padding:15px;
        color:white;
        border:1px solid rgba(255,255,255,0.1);
     ">

    <!-- TOP CENTER ICON (Same as your screenshot) -->
    <div class="text-center mt-2 mb-2">
        <i class="fas fa-users"
           style="font-size:50px; color:#00e3e8;"></i>
    </div>

    <!-- YOUR ORIGINAL CONTENT BELOW -->

    <div class="row " style="background:none !important">
        <div class="col-12 col-md-12 col-lg-12 " align='center'>
            <div class="card-body1 d-flex align-items-center justify-content-center" style="color:#00e3e8;">

                <div class="article-image" style="padding-top:15px;padding-bottom:15px;">
                    <!-- <span><strong>Wallet:</strong> <?php echo e(Auth::user()->wallet_address); ?></span><br> -->
                    <span><strong>Name:</strong> <?php echo e(Auth::user()->first_name); ?></span><br>
                    <span><strong>UserId:</strong> <?php echo e(Auth::user()->username); ?></span><br>
                    <span><strong>Email:</strong> <?php echo e(Auth::user()->email); ?></span><br>
                    <span><strong>Active on:</strong> <?php echo e(Auth::user()->created_at->format('d-m-Y H:i:s')); ?></span><br>
                </div>

            </div>
        </div>
    </div>

   <div class="row mt-2 mb-2">
          <span class="span mb-1"> My Referral Links </span>

          <div class="col-12">
            <div class="input-group">


              <input type="text" class="form-control"
                value="<?php echo e(my_referral_link()); ?>">


              <span class="input-group-text">


                <a href="javascript:void(0)" class="copyclipboard0"
                  onclick="getClipboard('copyclipboard0')" data-bs-toggle="tooltip" data-placement="top"
                  title="Copy referral link" data-clipboard-text="<?php echo e(my_referral_link()); ?>"
                  style="display: inherit;font-size: 10px">
                  <i data-feather="copy"></i></a>


              </span>


              <span class="input-group-text">
                <a href="https://wa.me/1234567890" target="_blank" class="input-icon-btn">
                  <svg viewBox="0 0 32 32">
                    <path fill="#25D366"
                      d="M16.027 3C9.39 3 4 8.37 4 15c0 2.64.86 5.09 2.32 7.08L4 29l7.17-2.29A12.02 12.02 0 0 0 16.03 27C22.66 27 28 21.63 28 15S22.66 3 16.027 3zm0 22c-1.83 0-3.56-.5-5.06-1.38l-.36-.22-4.26 1.36 1.4-4.12-.24-.42A9.88 9.88 0 0 1 6 15c0-5.51 4.49-10 10.03-10C21.53 5 26 9.49 26 15s-4.47 10-9.973 10z" />
                    <path fill="#fff"
                      d="M22.17 18.37c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.27-.47-2.43-1.5-.9-.8-1.51-1.78-1.69-2.08-.17-.3-.02-.46.13-.61.14-.14.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.07-.15-.67-1.61-.92-2.21-.24-.57-.48-.5-.67-.5h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48 0 1.46 1.06 2.87 1.21 3.07.15.2 2.08 3.17 5.03 4.44.7.3 1.24.47 1.66.6.7.23 1.34.2 1.85.12.57-.08 1.76-.72 2.01-1.42.25-.7.25-1.3.17-1.42-.08-.12-.27-.2-.57-.35z" />
                  </svg>
                </a>
              </span>

              <span class="input-group-text">
                <a href="https://t.me/yourUsername" target="_blank" class="input-icon-btn">
                  <svg viewBox="0 0 240 240">
                    <circle cx="120" cy="120" r="120" fill="#0088CC" />
                    <path fill="#fff"
                      d="M179 70L52 119c-9 3-9 14-1 17l29 9 11 36c2 6 10 8 15 4l21-17 30 22c7 5 16 1 18-7l26-113c2-9-6-16-14-13z" />
                  </svg>
                </a>
              </span>

            </div>
          </div>
        </div>
    <!-- deposit wallet balance  -->

<!-- Balance Boxes Row -->
<div class="row mt-3">

    <!-- Deposit Wallet -->
    <div class="col-6">
        <div style="
            background: linear-gradient(180deg, #0b4f71, #083b57);
            border: 1px solid #0e6fa1;
            color: #d7faff;
            border-radius: 10px;
            text-align: center;
            padding: 10px 5px;
            font-size: 13px;
            box-shadow: 0 0 6px rgba(0,255,255,0.2);
        ">
            <strong>Deposit Wallet Balance</strong><br>
            <span style="font-size:15px; color:#00e3e8;">
               <?php echo e(general()->earning_currency); ?> <?php echo e(number_format($user_wallet->deposit_wallet,2)); ?>

            </span>
        </div>
    </div>

    <!-- Earning Wallet -->
    <div class="col-6">
        <div style="
            background: linear-gradient(180deg, #0b4f71, #083b57);
            border: 1px solid #0e6fa1;
            color: #d7faff;
            border-radius: 10px;
            text-align: center;
            padding: 10px 5px;
            font-size: 13px;
            box-shadow: 0 0 6px rgba(0,255,255,0.2);
        ">
            <strong>Earning Wallet Balance</strong><br>
            <span style="font-size:15px; color:#00e3e8;">
               <?php echo e(general()->earning_currency); ?> <?php echo e(number_format($user_wallet->withdrawl_wallet,2)); ?>

            </span>
        </div>
    </div>

</div>


     <!-- end -->

    <div class="col-12 mt-3 mb-2" >
        <span class="span">Connected Wallet Address</span>

        <div class="input-group ">
            <input type="text" class="form-control bg-dark text-white border-secondary"
                   value="<?php echo e(Auth::user()->wallet_address); ?>">
            <span class="input-group-text bg-secondary text-white">
                <a href="javascript:void(0)" class="copyclipboard1"
          onclick="getClipboard('copyclipboard1')" data-bs-toggle="tooltip" data-placement="top"
          title="Copy referral link" data-clipboard-text="<?php echo e(Auth::user()->wallet_address); ?>"
          style="display: inherit;font-size: 10px">
          <i data-feather="copy"></i></a>
            </span>
        </div>
    </div>


    <div class="col-12 my-3 text-center"   <?php if($referrals_count<3): ?>   style='opacity:0.5; pointer-events:none;'  <?php endif; ?> >
        <span class="input-group-text bg-dark text-white border-secondary d-block invest-box" >
            Invest on <?php echo e(general()->symbol); ?> <?php echo e(number_format(general()->investment_amount,2)); ?> package to get <?php echo e(number_format(general()->roi_percentage,0)); ?>% daily ROI upto 2x
            <a href="<?php echo e(route('investment_package_details')); ?>" class="badge bg-primary">Invest</a>
        </span>
    </div>



</div>

<!-- fdfd -->


    </div>
    <!-- right part -->
    <div class="col-md-6">


  <div class="row ">

   
<div class="col-12 mb-3 col-md-8 col-lg-8">
    <div style="
        background: rgba(0,0,0,0.65);
        /* border: 2px solid #7A2BF4; */
        border-radius: 6px;
        padding: 14px 14px;
        color: #fff;
        text-align: left;
        /* box-shadow: 0 0 12px rgba(122, 43, 244, 0.4); */
    ">
        
        <!-- Top Text -->
        <div style="font-size: 14px; text-align:center; margin-bottom: 8px;">
            Unlock Next Eraa Level<br>
            <span style="color:#94f0ff;">Only <?php echo e($unlock_next_eraa); ?> more to go!</span>
        </div>

        <div class="d-flex justify-content-between align-items-center mt-2">
            
            <!-- Level Text -->
            <div style="font-size: 16px; font-weight:700; color:#ffb84d;">
                Eraa L-<?php echo e($this_user->unlock_levels +1); ?>

            </div>

            <!-- Activate Button -->
          <a href="<?php echo e(route('pack.preview', encrypt(1))); ?>" class="badge bg-primary" style='color:white !important;'>Activate Now</a>

        </div>
    </div>
</div>



 <div class="col-6 col-md-4 col-lg-4">
      <div class="card card-danger">
        <div class="card-header income">
          <h4 >My Level</h4>
        </div>
        <div class="card-body " >
          <div class="article-image" data-background="">
            <h2 class="mb-3 font-16 text-uppercase ">
              <!-- <b><?php echo e(general()->earning_currency); ?> <?php echo e($binary->left_total_bv ?? 0); ?></b> -->
        <span class="fs-5 me-2">💪</span><b> Eraa L-<?php echo e($this_user->unlock_levels); ?></b>


            </h2>
          </div>
        </div>
      </div>
    </div>




    
 <div class="col-6 col-md-4 col-lg-4">
      <div class="card card-danger">
        <div class="card-header income">
          <h4 >My Rank</h4>
        </div>
        <div class="card-body ">
          <div class="article-image" data-background="">
             <span class="fs-5 me-2">💎</span>
        <a  href="<?php echo e(route('rankand_reward')); ?>"   style='color:white;font-size:9px !important;margin-bottom:11px;' class="badge bg-primary text-uppercase">
          <b><?php echo e(\App\Models\RoyaltyPlan::find($this_user->rank_id)->rank??'Diamond'); ?></b>
        </a>
           
          </div>
        </div>
      </div>
    </div>




     <div class="col-6 col-md-4 col-lg-4">
      <div class="card card-danger">
        <div class="card-header income">
          <h4>Total Business</h4>
        </div>
         <div class="card-body ">
          <div class="article-image" data-background="">
            <h2 class="mb-3 font-16 text-uppercase">
              <!-- <b><?php echo e(general()->earning_currency); ?> <?php echo e($binary->left_total_bv ?? 0); ?></b> -->
         <span class="fs-5 me-2">💰</span>  <b><?php echo e(general()->symbol); ?><?php echo e(number_format($this_user->self_team_total_business, 2)); ?>

</b>


            </h2>
          </div>
        </div>
      </div>
    </div>

  <!-- Capping start-->
  <div class="col-6 col-md-4 col-lg-4">
    <div class="card card-info">
      <div class="card-header income">
        <h4>Total Income </h4>
      </div>
      <div class="card-body">
        <div class="article-image" data-background="">
          <h2 class="mb-3 font-16 text-uppercase ">
     <span class="fs-5 me-2">💰</span><b><?php echo e(general()->symbol); ?>   <?php echo e(number_format($user_wallet->total_earning,2)); ?></b>
      
          </h2>
        </div>
      </div>
    </div>
  </div>


     <div class="col-6 col-md-4 col-lg-4">
      <div class="card card-info">
        <div class="card-header income">
          <h4>Binary Income </h4>
        </div>
        <div class="card-body">
          <div class="article-image" data-background="">
            <h2 class="mb-3 font-16 text-uppercase">
        <span class="fs-5 me-2">💰</span><b><?php echo e(general()->earning_currency); ?> <?php echo e(number_format($user_wallet->matching_wallet ,2) ?? 0); ?></b>
            </h2>
          </div>
        </div>
      </div>
    </div>


       <div class="col-6 col-md-4 col-lg-4">
      <div class="card card-danger">
        <div class="card-header income">
          <h4>Level Income</h4>
        </div>
        <div class="card-body">
          <div class="article-image" data-background="">
            <h2 class="mb-3 font-16 text-uppercase">
        <span class="fs-5 me-2">💰</span><b><?php echo e(general()->earning_currency); ?> <?php echo e(number_format($user_wallet->level_wallet ,2) ?? 0); ?></b>

            </h2>
          </div>
        </div>
      </div>
    </div>


    
  <div class="col-6 col-md-4 col-lg-4">
    <div class="card card-info">
      <div class="card-header income">
        <h4>Global Pool Income </h4>
      </div>
      <div class="card-body">
        <div class="article-image" data-background="">
          <h2 class="mb-3 font-16 text-uppercase ">
     <span class="fs-5 me-2">💰</span><b><?php echo e(general()->symbol); ?>   <?php echo e(number_format($autopool_income,2)); ?></b>
           
          </h2>
        </div>
      </div>
    </div>
  </div>
 

    
    
          <div class="col-6 col-md-4 col-lg-4">
      <div class="card card-danger">
        <div class="card-header income">
          <h4>Direct Income</h4>
        </div>
        <div class="card-body">
          <div class="article-image" data-background="">
            <h2 class="mb-3 font-16 text-uppercase">
       <span class="fs-5 me-2">💰</span> <b><?php echo e(general()->earning_currency); ?> <?php echo e(number_format($user_wallet->referral_wallet,2)  ?? 0); ?></b>

            </h2>
          </div>
        </div>
      </div>
    </div>
    
  
 
 

 

 <div class="col-6 col-md-4 col-lg-4">
    <div class="card card-info">
      <div class="card-header income">
        <h4>ROI Income</h4>
      </div>
      <div class="card-body">
        <div class="article-image" data-background="">
          <h2 class="mb-3 font-16 text-uppercase">
   <span class="fs-5 me-2">💰</span>      <b> <?php echo e(general()->earning_currency); ?> <?php echo e(number_format($user_wallet->roi_wallet,2)); ?></b>
          </h2>
        </div>
      </div>
    </div>
  </div>


  <div class="col-6 col-md-4 col-lg-4">
    <div class="card card-info">
      <div class="card-header income">
        <h4>Current Global Pool </h4>
      </div>
      <div class="card-body">
        <div class="article-image" data-background="">
          <h2 class="mb-3 font-16 text-uppercase">
            <a href="<?php echo e(route('my_pool_team')); ?>" >  <b> Pool- <?php echo e(($this_user->current_pool)); ?></b></a>
          </h2>
        </div>
      </div>
    </div>
  </div>
 


  </div>


    </div>

</div>

<!-- new layout end  -->



<div class='row'>
  <?php for($i=1; $i<=81; $i++): ?>
    <div class="col-12 col-md-4 col-lg-4">
    <div class="card card-info">
      <div class="card-body">
   
        <table class='table table-striped fs-5'>
          <tr><th>Eraa L-<?php echo e($i); ?></th></tr>
           <tr><td><?php echo e(general()->symbol); ?><?php echo e($package->price); ?></td></tr>

            <tr><td>Eraa L-<?php echo e($i); ?> Earnings  <?php echo e($this_user->unlock_levels>=$i?'Unlocked':'Locked'); ?></td></tr>
            <tr>
    <td>

    <?php if($this_user->unlock_levels >= $i): ?>
      <span class='badge bg-success'>Activated</span>
    <?php elseif(($this_user->unlock_levels+1) == $i): ?>
<a href="<?php echo e(route('pack.preview', encrypt(1))); ?>" class="badge bg-primary" style='color:white !important;'>Activate Now</a>
 <?php elseif(($this_user->unlock_levels+1) < $i): ?>
  <span class='badge bg-danger'>Not Activated</span>
    <?php endif; ?>
        
    </td>
</tr>
        </table>
         
        
     </div>
    </div>
  </div>
<?php endfor; ?>

</div>


  <div class="row">
    <div class="col-md-12 col-lg-12 col-xl-12">
      <div class="card">
        <div class="card-header">
          <h4>Latest Transactions</h4>
        </div>
        <div class="card-body">
          <div class="tableBody" id="client-details">
            <div class="table-responsive">
              <table class="table table-hover dashboard-task-infos">
                <thead>
                  <tr>
                    <th>Transaction Id</th>
                    <th>Amount</th>
                    <th>Description</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if($trans->count()>0): ?>
                  <?php $__currentLoopData = $trans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $trs): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <tr>
                    <td>
                      <a href="" class="hover-primary " style="color: orange;">
                        <?php echo e($trs->trans_id); ?>

                      </a>
                    </td>
                    <td> <?php if($trs->amount>0): ?> <?php echo e(priceFormat($trs->amount)); ?> <?php else: ?> - <?php endif; ?></td>
                    <td><span class="label label-success"> <?php echo e($trs->description); ?></span></td>
                  </tr>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
    

  </div>
  <?php endif; ?>
</section>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>

<script type="text/javascript">
  // function getPRICE(tt,amt){
  //  // var startIndex = tt.indexOf("[") + 2;
  //  // var endIndex = tt.indexOf("]");
  //  // var value = tt.substring(startIndex, endIndex);
  //  // alert(value);
  //  // var price_input = $('option:selected',this).attr('data-val');
  //  // var price_input = $(this).val();
  //  // alert(price_input);
  //   var str = tt;
  //   var value = str.split('][')[1]; 
  //   value = value.substring(0, value.length - 1);
  //   alert(value);
  //   var total = $('#total').text();

  //   totAMT = parseFloat(total) + parseFloat(value);       
  //   $('#total').text(totAMT);

  // }


  function totalPrice() {


    // $('[id^="product_price_"]').each(function () {
    //     var price = parseFloat($(this).val());
    //     var quantity = parseFloat($('#quantity-input_' + $(this).attr('id').split('_')[1]).val());
    //     totalAmount = price * quantity;
    //     totAMT = parseFloat(total) + parseFloat(totalAmount); 

    //     $('#total').text(totAMT);
    // });     

    var count = $('#count').text();
    for (var i = 1; i <= count; i++) {

      $(document).on('change', '#product-select_' + i, function() {
        var price_input = $('option:selected', this).attr('data-val');
        $('#product_price').val(price_input);
        totalPrice();
      });


      var price_input = $('#product_price_' + i).val();
      var qty = $('#quantity-input_' + i).val();
      totalAmount = price_input * qty;
      var total = $('#total').text();
      totAMT = parseFloat(total) + parseFloat(totalAmount);

      //$('#total').text(totAMT);
    }

  }

  $(document).ready(function() {

    var i = 2;

    totalPrice();

    //  $('.appending_div').on('change','#product-select1',function() {
    //      $('#product-select1').each(function(){
    //       var price_input1 = $('option:selected',this).attr('data-val');
    //     $('#product_price1').val(price_input1);
    //   });


    //    totalPrice();         
    // });
    $('.appending_div').on('change', '[id^="product-select1_"]', function() {
      var currentId = $(this).attr('id');
      var price_input1 = $('option:selected', this).attr('data-val');
      $('#product_price1_' + currentId.split('_')[1]).val(price_input1);
      totalPrice();
    });





    $(document).on('keyup', '#user_id', function() {
      var user_id = $('#user_id').val();
      var token = "<?php echo e(csrf_token()); ?>";
      // var postion = $('#position').val();
      //$('input[name=user_id]').val('');
      $.ajax({
        type: "POST",
        url: "<?php echo e(route('get.user.id')); ?>",
        data: {
          'user_id': user_id,
          '_token': token
        },
        success: function(data) {
          $("#ref").html(data);
          var resp = JSON.parse(data);
          if (resp.valid == 1) {
            //$('input[name=user_id]').val(resp.usrname);
            $('#ref').html('<div>' + resp.msg + '</div><div class="text-success">Name: ' + resp.uname + '<br>Email: ' + resp.email + '<br>Phone No: ' + resp.phone_no + '</div>');
          } else {
            $('#ref').html(resp.msg);
          }

        }
      });
    });
    $("#calcAmt").submit(function(e) {
      e.preventDefault();

      $elm = $(".btn4");
      $elm.hide();
      $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');
      $form = $(this).serialize();
      var formData = new FormData(this);
      if ($(document.activeElement).attr('id') === 'calc') {
        $.ajax({
          method: 'POST',
          url: "<?php echo e(route('get.product.price')); ?>",
          data: formData,
          cache: false,
          contentType: false,
          processData: false,
          success: function(resp) {
            resp = JSON.parse(resp);
            if (resp.valid == 1) {
              $('#total').text(resp.price);
              //$('input[name=total_amount]').val(resp.price);
            } else {
              $('#error').html(resp.msg);
            }
            $(".submit-loading").remove();
            $elm.show();
            return false;
          },
          error: function(xhr) {
            $(".submit-loading").remove();
            $elm.show();
            // $('.error-msg').show();
            $('#error').html('');
            $('.error').html('');
            $.each(xhr.responseJSON.errors, function(key, value) {

              if (key == 'agree_terms') {
                $('#error_terms').html("<br><span class='error text-danger'>" + value + "</span>");
              } else {
                $('input[name=' + key + ']').after("<span class='error text-danger'>" + value + "</span>");
              }
            });
          },
        });
      } else if ($(document.activeElement).attr('id') === 'saleProd') {

        $.ajax({
          type: "POST",
          url: "<?php echo e(route('sale.product')); ?>",
          data: formData,
          cache: false,
          contentType: false,
          processData: false,
          success: function(resp) {
            resp = JSON.parse(resp);
            if (resp.valid == 1) {
              //window.location.href=resp.url;
              //console.log(resp);
              redirect_notify(resp.msg, "Please wait a moment..", resp.url, "success");
            } else {
              //$('#error').html(resp.msg);
              notify(resp.msg, "error");
            }

          },
          error: function(xhr, status, error) {
            $(".submit-loading").remove();
            $elm.show();
            // $('.error-msg').show();
            $('#error').html('');
            $('.error').html('');
            $.each(xhr.responseJSON.errors, function(key, value) {

              if (key == 'agree_terms') {
                $('#error_terms').html("<br><span class='error text-danger'>" + value + "</span>");
              } else {
                $('input[name=' + key + ']').after("<span class='error text-danger'>" + value + "</span>");
              }
            });
          }
        });
      }


    });

  });
</script>


 

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.user.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\xampp\htdocs\my_projects\the_eraa\resources\views/manage/user/dashboard/index.blade.php ENDPATH**/ ?>