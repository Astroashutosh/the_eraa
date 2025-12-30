
<?php $__env->startSection('title'); ?>
    | <?php echo e($page_title); ?>

<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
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
                    <h4> Withdrawal History</h4>
                    <div class="card-header-form">
                    </div>
                  </div>
                    <div class="card-body p-2">
                    <div class="table-responsive">
                         <table class="table table-bordered  table-striped1" id="example">
                        <thead>
                         <tr>
                        <th>Transaction ID</th>
                       
                        <th> Requested Amount</th>
                        <th> Processing Time</th>    
                        <th>Transaction hash</th>
                       <!--  <th> From Wallet</th>   -->                   
                        <th> Status</th>
                        <th>  Date </th>
                        <th>  Comment </th>
                        <th> Response Date</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php if($whistory->count()>0): ?>
                                 <?php
                                   $i=1;
                                 ?>
                                <?php $__currentLoopData = $whistory; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $trs): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                 <tr>
                                      <td><?php echo e($trs->withdraw_id); ?></td>
                                      
                                      <td><?php echo e(priceFormat($trs->total_amount)); ?></td>
                                            <td><?php echo e($trs->processing_time); ?>  </td>
                                               <td><?php echo e($trs->transaction_response); ?>  </td>
                                          <!--   <td><?php echo e(strtoupper(str_replace('_',' ',$trs->withdraw_wallet))); ?>  </td> -->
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
                                              <td>  <?php echo e($trs->detail); ?></td> 
                                            <td><?php echo e($approve_status != 0 ? new_date($trs->updated_at):''); ?></td>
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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.user.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\xampp\htdocs\my_projects\the_eraa\resources\views/manage/user/withdraw/history.blade.php ENDPATH**/ ?>