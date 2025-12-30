
<?php $__env->startSection('title'); ?>
| <?php echo e($page_title); ?> | <?php echo e($pack->title); ?>

<?php $__env->stopSection(); ?>
<?php $__env->startSection('style'); ?>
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
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
<section class="section">
  <!--  <ul class="breadcrumb breadcrumb-style ">
    <li class="breadcrumb-item">
      <h4 class="page-title m-b-0">Package</h4>
  </li>
  <li class="breadcrumb-item">
      <a href="<?php echo e(url('/dashboard')); ?>">
        <i data-feather="home"></i></a>
    </li>
    <li class="breadcrumb-item"><?php echo e($pack->title); ?></li>
</ul> -->
  <div class="section-body">
    <form id="buyPackageForm" method="post" enctype="multipart/form-data">
      <?php echo csrf_field(); ?>

      <input name='payment_method' value='web3_wallet' hidden>
      <div class="row  justify-content-center">


       



        <div class="col-sm-5">
          <article class="article article-style-b1 purchase-card">
            <div class="article-header">
              <div class="article-image" data-background="<?php echo e(asset('public/uploads/package/'.$pack->image)); ?>">
              </div>
              <!-- <div class="article-badge">
                      <div class="article-badge-item bg-primary"><i class="fas fa-fire"></i> <?php echo e($pack->title); ?></div>
                  </div>-->
            </div>
            <!-- id="buyPackageForm" -->
            <div class="article-details">

              <div class="article-title">
                <h2><a href="<?php echo e(url('pack/'.encrypt($pack->id))); ?>"><?php echo e($pack->title); ?></a></h2>
              </div>
              <div class="package-info">
                <div class="card">
                  <div class="card-body">
                    <div class="d-flex justify-content-between">
                      <span class="txthead">Price</span>
                      <span class="txtprice text-dark"><?php echo e(general()->symbol); ?> <?php echo e(number_format($pack->price,2)); ?> </span>
                    </div>


                      <div class="d-flex justify-content-between">
                      <span class="txthead">Unlock Level</span>
                      <span class="txtprice text-dark">  <?php echo e(Auth::user()->unlock_levels+1); ?> </span>
                    </div>


                    <!-- <div class="d-flex justify-content-between">
                      <span class="txthead">ROI (Monthly)</span>
                      <span class="txtprice"><?php echo e(number_format($pack->per_month_roi,2)); ?>% </span>
                    </div>

                     <div class="d-flex justify-content-between">
                      <span class="txthead">Referral Bonus</span>
                      <span class="txtprice"><?php echo e(number_format($pack->referral_bonus,2)); ?>% </span>
                    </div> -->






                    

                  </div>
                  <input type="hidden" id='package_id' name="package_id" value="<?php echo e(encrypt($pack->id)); ?>">
                  <input type="hidden" name="shipping_method" value="1">

                </div>

               <div class="article-cta">

                  <button type="submit" class="btn btn-primary btn-lg btn-block btn_action" id="formvalidates"
                    data-form="buyPackageForm">Upgrade Now</button>
                    

                  <!-- <a href="<?php echo e(url('minting-package')); ?>" class="btn btn-sm  btn-dark">Go Back</a> -->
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
              <a href="<?php echo e(url('minting-package')); ?>" class="btn btn-primary btn-sm">Purchase Again</a>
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
                  <?php
                  $i=1;
                  ?>
                  <?php $__currentLoopData = $lending_log; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ll): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <tr>
                    
                    <td>Eraa L- <?php echo e($ll->level); ?></td>
                    <td>
                      <?php echo e(general()->symbol); ?><?php echo e($ll->lend_amount); ?>

                    </td>
  <td>
 <?php echo e($ll->level); ?>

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
                        <?php echo e('Upgraded'); ?>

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
url: "<?php echo e(route('confirm.pack.buy')); ?>",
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




 

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.user.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/dsvinfos/public_html/the_era/resources/views/manage/user/package/overview.blade.php ENDPATH**/ ?>