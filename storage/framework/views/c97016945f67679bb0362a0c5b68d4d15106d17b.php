
<?php $__env->startSection('title'); ?>
| <?php echo e($page_title); ?> | Investment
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
    color: #00e3e8;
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
</style>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
<section class="section">
 
  <div class="section-body">


<?php if($investment): ?>


   

<div class="row  justify-content-center align-items-center">

<div class="col-md-5">
       <article class="article article-style-b1 purchase-card">
     
            <div class="article-details">

              <div class="article-title">
                <h2><a href="<?php echo e(url('investment_pack')); ?>">Investment</a></h2>
              </div>
              <div class="package-info">
                <div class="card">
                  <div class="card-body">
                    <div class="d-flex justify-content-between">
                      <span class="txthead">Price</span>
                      <span ><?php echo e(general()->symbol); ?> <?php echo e(number_format(general()->investment_amount,2)); ?> </span>
                    </div>

                     <div class="d-flex justify-content-between">
                      <span class="txthead">Daily Roi</span>
                      <span class="txtprice"><?php echo e(general()->symbol); ?> <?php echo e(number_format($investment->roi_amount,2)); ?> </span>
                    </div>

                    <div class="d-flex justify-content-between">
                      <span class="txthead">Activated On</span>
                      <span > <?php echo e($investment->created_at); ?> </span>
                    </div>

                </div>
            
                
              </div>

              <div class="article-cta">

                <button type="button" class="btn btn-success btn-lg btn-block btn_action"  
                   ><i class='fa fa-check-circle'>&nbsp;
                   </i>Package Activated</button>

                <!-- <a href="<?php echo e(url('minting-package')); ?>" class="btn btn-sm  btn-dark">Go Back</a> -->
                <p class="waiting" style="display: none">processing.... please wait do not press back button or refresh
                </p>
              </div>
            </div>

          </article>
</div>
</div>

<?php else: ?>


 <form id="buyPackageForm" method="post" enctype="multipart/form-data">
      <?php echo csrf_field(); ?>
      <div class="row  justify-content-center">
        <div class="col-sm-7">
          <div class="card">
            <div class="card-header">
              <h4>Method</h4>
            </div>
            <div class="card-body">
              <div class="row">
                <div class="col-sm-12 ">
                  <div class="form-group">
                    <label>Payment Method</label>
                    <select class="form-control form-select gateChange" required="" name="payment_method" title="Payment method required">
                      <option disabled>Select Method</option>
                      <option value="deposit_wallet" selected>Deposit Wallet [<?php echo e(general()->symbol); ?><?php echo e($user_wallet->deposit_wallet); ?>]</option>
                      <!-- <option value="1">Transaction Pin</option> -->
                      <!-- <option value="2">Pay Online</option>
                      <option value="3">Cash On Delivery</option>
                      <option value="4">Cash Wallet</option> -->

                    </select>
                    <p class="pay_hint text-dark"></p>
                  </div>
                  <div class="form-group pin_div" style="display:none">
                    <label>Transaction Pin</label>
                    <input type="text" name="transaction_pin" class="form-control" placeholder="Transaction Pin" value="" title="Transaction pin required">
                    <br>
                    <i class="text-danger"><b>Note:</b> Please enter selected package unused pin only</i>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>


        <div class="col-sm-5 ">
          <article class="article article-style-b1 purchase-card">
            <div class="article-header">
              <div class="article-image" data-background="<?php echo e(asset('public/uploads/package/'.$package->image)); ?>">
              </div>
           
            </div>
            <!-- id="buyPackageForm" -->
            <div class="article-details">

              <div class="article-title">
                <h2><a href="<?php echo e(url('investment_pack')); ?>">Investment</a></h2>
              </div>
              <div class="package-info">
                <div class="card">
                  <div class="card-body">
                    <div class="d-flex justify-content-between">
                      <span class="txthead">Price </span>
                      <span class="txtprice"><?php echo e(general()->symbol); ?> <?php echo e(number_format(general()->investment_amount,2)); ?> </span>
                    </div>


                </div>
            
                <input type="hidden" name="shipping_method" value="1">

              </div>

              <div class="article-cta">

                <button type="submit" class="btn btn-primary btn-lg btn-block btn_action" id="formvalidate"
                  data-form="buyPackageForm">Invest Now</button>

                <!-- <a href="<?php echo e(url('minting-package')); ?>" class="btn btn-sm  btn-dark">Go Back</a> -->
                <p class="waiting" style="display: none">processing.... please wait do not press back button or refresh
                </p>
              </div>
            </div>

          </article>
        </div>
      </div>
    </form>














<?php endif; ?>


    
  </div>
</section>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('scripts'); ?>
<script type="text/javascript">
  $(document).on('change', '.gateChange', function() {
    var pay_id = $(this).val();
    if (pay_id == 1) {
      $('.pay_hint').html("<span class='small'>By using selected package unused pin you can complete your purchase securely.</span>");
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

  $('#country-dropdown2').on('change', function() {
    var idCountry = this.value;
    $("#state-dropdown2").html('');
    $.ajax({
      url: "<?php echo e(url('fetch-state')); ?>",
      type: "POST",
      data: {
        country_id: idCountry,
        _token: '<?php echo e(csrf_token()); ?>'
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





  $("#buyPackageForm").submit(function(e) {

    e.preventDefault();
    // $elm = $("body");
    // $elm.hide();
    // $elm.after('<div class="loader1"><i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i><p class="waiting" >Your transaction is in process. Please do not refresh or press back button</p></div>');
    // $('.waiting').show();

    $elm = $(".btn_action");
    $elm.hide();
    $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');

    $form = $(this);
    var formData = new FormData(this);
    $.ajax({
      method: 'POST',
      url: "<?php echo e(route('investment_package_confirm')); ?>",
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
<?php echo $__env->make('layouts.user.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/dsvinfos/public_html/the_era/resources/views/manage/user/package/overview_investment.blade.php ENDPATH**/ ?>