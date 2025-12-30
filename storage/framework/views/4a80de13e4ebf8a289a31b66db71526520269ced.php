
<?php $__env->startSection('title'); ?>
| <?php echo e($page_title); ?>

<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
<!-- Content Header (Page header) -->
<div class="content-header">
    <div class="d-flex align-items-center">
        <div class="me-auto">
            <h4 class="page-title"><?php echo e($page_title); ?></h4>
            <div class="d-inline-block align-items-center">
                <nav>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo e(url('admin/home')); ?>"><i class="mdi mdi-home-outline"></i></a></li>
                        <li class="breadcrumb-item active" aria-current="page">Withdraw </li>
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
          <h3 class="box-title">Payout Details</h3> 
          <h6 class="box-subtitle"></h6>
      </div>
      <!-- /.box-header -->
      <div class="box-body">
         <div class="row">
            <div class=" <?php if($trans['status'] == 0): ?>  col-md-6 <?php else: ?> col-md-12 <?php endif; ?>">
                 <table class="table table-striped table-bordered table-hover">
                <tr>
                    <th>Title</th>
                    <td><b>Detail</b></td>
                </tr>
                <tr>
                    <th>Transaction:</th>
                    <td><?php echo e($trans->withdraw_id); ?></td>
                </tr>
                <tr>
                    <th>User Name:</th>
                    <td><?php echo e(getUserFullName($trans->user_id)); ?> [<?php echo e(getUserName($trans->user_id)); ?>]</td>
                </tr>
             
            <tr>
                    <th>Wallet Address</th>
                    <td>
                        <div class="input-group mb-3" style="display: inline-flex;">
                            <input type="text" class="form-control" placeholder="Wallet Aaddress" id="withdraw_wallet" value="<?php echo e($trans->withdraw_wallet); ?>" aria-label="BTC Address" aria-describedby="basic-addon2">
                            <div class="input-group-append">
                                <button class="btn btn-outline-secondary btn-primary" type="button" onclick="myFunction('withdraw_wallet')">Copy</button>
                            </div>
                        </div>
                        <script>
                            function myFunction(elm) {
                                var copyText = document.getElementById(elm);
                                copyText.select();
                                document.execCommand("copy");
                                alert("Copied the text: " + copyText.value);
                            }
                        </script>
                    </td>
                </tr>
                <tr>
                    <th>Amount Need to Transfer</th>
                    <td> <?php echo e(priceFormat($trans->amount)); ?></td>
                </tr>
             
             
                <!-- <tr>
                    <th>Withdraw from Wallet</th>
                    <td> <b><?php echo e(strtoupper(str_replace('_',' ',$trans->withdraw_wallet))); ?></b></td>
                </tr> -->
              
                <tr>
                    <th>Given Processing Time</th>
                    <td> <?php echo e($trans->processing_time); ?> </td>
                </tr>
                <tr>
                    <th>Date Of Create</th>
                    <td>  <?php echo e(date('g:ia \o\n l jS F Y', strtotime($trans->created_at))); ?></td>
                </tr>
                
                          
                <tr>
                  
                    <th>Status</th>
                    <td>  <?php
                              $approve_status = $trans['status'];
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
                </tr>
<!-- 
                                            <tr>
                                                <th>Request Text</th>
                                                <td> <?php echo $trans->detail; ?></td>
                                            </tr>
                                        -->
                                    </table>

                                      <p style="color: red">Charge Already taken. Send <?php echo e($general->symbol); ?> <?php echo e(priceFormat($trans->amount)); ?> To The User</p>
                                </div>

                         <?php if($trans['status'] == 0): ?>        
                                <div class="col-md-6">
                                    <form class="form-horizontal" method="post" action="<?php echo e(route('withdraw.process', $trans->id)); ?>" >
                                        <?php echo e(csrf_field()); ?>

                                        <div class="form-body">
                                           <div class="row">
                                               <div class="col-md-12">
                                                
                                                 <div class="form-group">
                                                   <strong class="col-md-12">Message</strong>
                                                   <hr>
                                                    <?php if($errors->any()): ?>
                                                 <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                 <div class="invalid-feedback text-danger" style="display:block"><?php echo e($error); ?></div>
                                                 <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                 <?php endif; ?>
                                                   <textarea class="form-control col-md-12" id="message" name="message" rows="5">approved</textarea>
                                                 <br>
                                                 
                                                    <input placeholder="Enter Transaction Hash" class='form-control' name='t_hash' > 
                                               </div>
                                             <button type="submit"  name="status" value="1" class="btn btn-success btn-block">Pay</button>
                                               <button type="submit" name="status" value="3" class="btn btn-danger btn-block">Reject</button>
                                           </div>
                                       </div>
                                   </div>
                               </form>
                           </div>
                           <?php endif; ?>
                       </div>            
                   </div>
                   <input type="hidden" id="ethAccountID" value="">
                   <!-- /.box-body -->
               </div>
               <!-- /.box -->          
           </div>
           <!-- /.col -->
       </div>
       <!-- /.row -->
   </section>
   <!-- /.content -->

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\rehan\EMIRROI\resources\views/manage/admin/withdraw/withdraw_detail.blade.php ENDPATH**/ ?>