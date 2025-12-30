
<?php $__env->startSection('title'); ?>
    | <?php echo e($page_title); ?>

<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
<style>
  .mybtn {
  margin-right: 10px;
}
</style>
             <section class="section">
          <ul class="breadcrumb breadcrumb-style ">
            <li class="breadcrumb-item">
              <h4 class="page-title m-b-0"><?php echo e($page_title); ?></h4>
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
                    <h4>Pending Requests</h4>
                    <div class="card-header-form">
                      
                      <?php if(general()->is_withdraw_enable=='yes'): ?>
                           <a href="javascript:void(0)" class="btn btn-xs btn-primary pull-right tn"  data-bs-toggle="modal" data-bs-target="#wdModel" ><i class="fa fa-plus"></i> Withdrawal Now</a>                          
                      <?php else: ?>
                        <i><b class="text-danger">Note: Stay tune withdraw will start soon</b></i>
                      <?php endif; ?> 
                      
                    </div> 
                  </div>
                    <div class="card-body p-2">
                    <div class="table-responsive">
                      <table class="table table-bordered  table-striped1" id="example">
                        <thead>
                         <tr>
                        <th>User ID</th>

                        <th>Transaction ID</th>
                        
                        <th> Requested Amount</th>
                          <th> Wallet  </th>
                        <th> Wallet Address </th>
                        <th> Processing Time</th>    
                      <!--   <th> From Wallet</th> -->
                        <th> Status</th>
                        <th> Generated Date </th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php if($logs->count()>0): ?>
                                 <?php
                                   $i=1;
                                 ?>
                                <?php $__currentLoopData = $logs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $trs): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                 <tr>
                                  <td><?php echo e(Auth::user()->username); ?></td>
                                      <td><?php echo e($trs->withdraw_id); ?></td>
                                     
                                      <td><?php echo e(priceFormat($trs->total_amount)); ?></td>

                                      <td><?php echo e(ucwords(str_replace('_', ' ', $trs->method_name))); ?></td>
                                        <td><?php echo e($trs->withdraw_wallet); ?></td>
                                      <td><?php echo e($trs->processing_time); ?>  </td>
                                      <!-- <td><?php echo e(strtoupper(str_replace('_',' ',$trs->withdraw_wallet))); ?>  </td> -->
                                      <td>
                                          <?php
                                              $approve_status = $trs['status'];
                                              if($approve_status == 0){
                                                  echo '<span class="badge btn-warning"> Pending</span>';
                                              }
                                              if($approve_status == 1){
                                                  echo '<span class="badge badge-success">Approved</span>';
                                              }
                                              if($approve_status == 3){
                                                  echo '<span class="badge badge-danger">Cancelled</span>';
                                              }
                                          ?>
                                      </td>
                                      <td><?php echo e(date('d-m-Y H:i A',strtotime($trs->created_at))); ?></td>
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
        </section>
   <?php if(general()->is_withdraw_enable=='yes'): ?>
        <div class="modal fade" id="wdModel" tabindex="-1" role="dialog">
          <div class="modal-dialog" role="document">
            <div class="modal-content">
              <div class="modal-header  border-bottom">
                <h5 class="modal-title">Withdrawal Now </h5>
              </div>
              <div class="modal-body">
                <form id="wdForm" method="post"   enctype="multipart/form-data">
                  <?php echo csrf_field(); ?>

                  
                
                  <div class="row">


 <div class="col-sm-12">
                      <div class="form-group">                   
                           <label> Wallet : </label>
                          <select  class='form-control' name="wallet" id="" required>
                              <option value="withdrawl_wallet">Withdrawl Wallet [<?php echo e(general()->earning_currency.$userWallet->withdrawl_wallet); ?>]</option>
                              <option value="game_wallet">Game Wallet [ERA <?php echo e($userWallet->game_wallet); ?>]</option>
                          </select>
                      </div>
                    </div>

                   <div class="col-sm-12">
                      <div class="form-group">                   
                           <label>  Wallet Address:</label>
                     <input type="text" readonly  class="form-control" name="withdraw_wallet"  required placeholder="Enter withdrawl wallet address" value="<?php echo e(Auth::user()->wallet_address); ?>">   
                      </div>
                    </div>
                    <div class="col-sm-12">
                      <div class="form-group">                   
                           <label>  Amount:</label>
                    <input type="number" id="pay_amount" name="amount" class="form-control" placeholder="Enter Amount" required="" title="Amount is required" onkeyup="getGst()">
                      </div>
                    </div>

                    


                  </div>  

                
                  
                
                  
                 
                  <div class="modal-footer">
                    <button type="submit" class="btn  btn_action" style="background: linear-gradient(135deg, #00191b 0%, #00393f 50%, #00444a 100%) !important;
color:#00e3e8; "  id="formvalidate" data-form="wdForm">Submit</button>
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
        <?php endif; ?>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('scripts'); ?>
<script type="text/javascript">
function getGst(){
const val=parseFloat($("#pay_amount").val());
//var type=$("input[name=withdraw_wallet]:checked").val();
var admin_fee="<?php echo e(general()->admin_fee); ?>";
 var rate="<?php echo e(general()->widthraw_fee); ?>";
/*console.log(type);
if(type =='binary_wallet')
{
  rate="<?php echo e(general()->widthraw_fee); ?>";
}*/
  $('#admin_fee').val(0);
  $('#fee').val(0);
  $('#final_amount').val(0);
 if(val=="")
 {
  return false;
 }
 if(val>0)
 {
 const tds=val*admin_fee/100;
 const fee=val*rate/100;
 const final=val-(fee+tds);
 $('#admin_fee').val(tds); 
 $('#fee').val(fee);
 $('#final_amount').val(final);
 // $('.pstatus').html("You will pay "+total+" with charge");
 }
}
$("#wdForm").submit(function(e)
{    e.preventDefault();
 swal({
        title: 'Are you sure?',
        text: "please confirm once",
        type: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: ' Yes ',
        cancelButtonText: ' No ',
        confirmButtonClass: 'btn btn-success btn-md mybtn',
        cancelButtonClass: 'btn btn-primary btn-md mybtn',
        buttonsStyling: false,
        reverseButtons: true
    }).then((result) =>
    {
        if(result.value)
        {
        $elm=$("#formvalidate");
        $elm.hide();
        $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');
        $form=$(this);
        var formData = new FormData(this);
        $.ajax({
            method: 'POST',
            url: "<?php echo e(route('confirm.withdraw.store')); ?>",
            data:formData,
            cache:false,
            contentType: false,
            processData: false,
            success: function(resp) {
                resp=JSON.parse(resp);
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
      }
    })
});
$(document).on('click', '.cancel_request', function(e)
{
     e.preventDefault();
      swal({
        title: 'Would you like to proceed?',
        text: " ",
        type: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: ' Yes ',
        cancelButtonText: ' No ',
        confirmButtonClass: 'btn btn-success btn-md mybtn',
        cancelButtonClass: 'btn btn-primary btn-md mybtn',
        buttonsStyling: false,
        reverseButtons: true
    }).then((result) =>
    {
        if(result.value)
        {
        var _token = $("meta[name='csrf-token']").attr("content");
        var id=$(this).attr('data-id');
          $elm=$(this);
          $elm.hide();
          $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');        
           $.ajax({
            method:"POST",
            url:"<?php echo e(route('withdraw.cancelled')); ?>",
            data:{id:id,_token:_token},
            success:function(data)
            {
            $(".submit-loading").remove();
            $elm.show();
            var data = jQuery.parseJSON(data);
            if(data.valid == 1)
            {  
             redirect_notify(data.msg,'Please wait while we redirect',window.location.reload(),"success");
            }
            else
            {
                notify(data.msg, "info");
                return false;
            }
            }
        });
            return false;
        }
    })
});
</script> 
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.user.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\xampp\htdocs\my_projects\the_eraa\resources\views/manage/user/withdraw/index.blade.php ENDPATH**/ ?>