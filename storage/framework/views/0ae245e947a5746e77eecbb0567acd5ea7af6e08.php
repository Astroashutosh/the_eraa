

<?php $__env->startSection('title'); ?>
| PACKAGE | UPGRADE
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
    color: #ea5455;
  }

  span.txtprice {
    font-weight: 700;
    color: #831e1e;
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

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
<section class="section">

  <div class="section-body">
    <form id="buyPackageForm" method="post" enctype="multipart/form-data">
      <?php echo csrf_field(); ?>
      <input type="hidden" name="shipping_method" value="1">
      <div class="row  justify-content-center11">
        <div class="col-sm-12">

          <div class="card">
            <div class="card-header">
              <h4>Activate User Package</h4>
            </div>
            <div class="card-body">
              <div class="row">


              <div class="col-sm-12">
                  <div class="form-group">
                    <label>Username</label>
                    <input name='userid' id='userid' class='form-control'>
                    <!-- <p class="pay_hint text-dark"></p> -->

                  </div>
                </div>


                <!-- <div class="col-sm-12 ">
                  <div class="form-group">
                    <label>Type</label>
                    <select  class="form-control form-select" required="" id='type' name="type" title="Type Required">
                      <option value='' disabled>--Select--</option>
                      <option value='real'>Real</option>
                      <option value='network'>Network</option>
                    </select>
                  </div>
                </div> -->


                <div class="col-sm-12 ">
                  <div class="form-group">
                    <label>Package <b style='color:green;' id='current_package' ></b> </label>
                    <select class="form-control form-select gateChange" required=""  id="package_id" name="package_id" title="Package Id Required">
                      

                    </select>
                   

                  </div>
                </div>




                <div class="col-sm-12 d-none" >
                  <div class="form-group">
                    <label>Payment Method</label>
                    <select class="form-control form-select gateChange" required="" name="payment_method" title="Payment method required">
                      <option value="5" selected >By Admin</option>
                    </select>
                    <p class="pay_hint text-dark"></p>

                  </div>
                </div>


              </div>
            <div id='selected_user_detail'>
               
            </div>

              <div class="row article-cta justify-content-center">
                <div class='col-md-4 '>

                 <input name='description' data-previouspv='0' id='description' hidden >
                  <button type="submit" class="btn btn-primary btn-lg btn-block btn4 btn_action" id="formvalidate"
                    data-form="buyPackageForm">UPGRADE</button>
                  <!-- <a href="<?php echo e(url('minting-package')); ?>" class="btn btn-sm  btn-dark">Go Back</a> -->
                  <p class="waiting" style="display: none">processing.... please wait do not press back button or refresh
                  </p>
                </div>
              </div>


            </div>
          </div>
        </div>




      </div>
  <input name='transaction_id' hidden id='txn_hash' value='0x0000000'>
    </form>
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

  $('#selected_user_detail').on('change','#country-dropdown2', function() {
    console.log('iiiio');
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
    console.log('test');
    e.preventDefault();
  

    $elm = $(".btn_action");
    $elm.hide();
    $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');

    $form = $(this);
    var formData = new FormData(this);
    $.ajax({
      method: 'POST',
      url: "<?php echo e(route('upgarde_user_package_confirm')); ?>",
      data: formData,
      cache: false,
      contentType: false,
      processData: false,
      success: function(resp) {
       // resp = JSON.parse(resp);
        // $('.waiting').hide();
        if (resp.status == 200) {
          // window.location.href = resp.url;
          // notify(resp.msg, "success");
         //  window.location.reload();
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


  $('#userid').on('input',function(e) {

    e.preventDefault();

    var userid = $(this).val();
    //console.log(user_id);
    $.ajax({
      method: 'GET',
      url: "<?php echo e(route('get_user_for_upgrade_package')); ?>",
      data: {
        userid: userid
      },
      cache: false,
      success: function(resp) {
        //$('#selected_user_detail').html(resp.html);
      //  $('#current_package').html('(Current Package : '+resp.package+')');
       // $('#description').data('previouspv', resp.pv);
      if(resp.status==200){
      $('#package_id').html(resp.html);
       }else{

           $('#package_id').html('');
       }
        console.log(resp);
      },
      error: function(xhr) {
        console.log(xhr.responseJSON.errors);

      },
    });



  });



  $('#package_id').change(function(e) {
   var previous_pv=$('#description').data('previouspv');
    var selected_pv=$('#package_id option:selected').attr('data-selectedpv');
    if(parseInt(previous_pv)>parseInt(selected_pv)){
     $('#description').val('Downgraded');

    }else if(parseInt(selected_pv)==parseInt(previous_pv)){

      $('#description').val('Same');

    }else{

      $('#description').val('Upgraded');
    }
    console.log(previous_pv);
    console.log(selected_pv);

  });
</script>


<script>
  $(document).ready(function() {
    // Initialize Select2
    $('#user_id').select2({
      placeholder: "Select User",  
      allowClear: true                 
    });
  });
</script>


<script src="<?php echo e(asset('public/contract_assets/contract_setting.js')); ?>"></script>

<script>
   
$('#buyPackageForm666').submit(function(e){
     e.preventDefault();
    var wallet_address= $('#wallet_address').val();
    var package_id = $('#package_id').val();
      var type = $('#type').val();
    activatePackageByadmin(wallet_address,package_id,type);
})

  </script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/dsvinfos/public_html/the_era/resources/views/manage/admin/package/upgrade_user_package.blade.php ENDPATH**/ ?>