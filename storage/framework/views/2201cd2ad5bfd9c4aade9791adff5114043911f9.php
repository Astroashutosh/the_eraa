
<?php $__env->startSection('title'); ?> | <?php echo e($page_title); ?><?php $__env->stopSection(); ?>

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
                    <h4>My Directs</h4>
                   
                  </div>
                  <div class="card-body p-2">
                    <div class="table-responsive">
                      <table class="table table-bordered  table-striped1" id="example">
                        <thead>
                         <tr>
                         <th>UserId</th>
                         <th>Wallet Address</th>
                         <th>Position</th>
                        <th>Left Business</th>
                        <th>Right Business</th>
                        <th>Register Date </th>
                       
                        </tr>
                      </thead>
                      <tbody>
                        
                          <?php if($users->count()>0): ?>
                               
                                <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                 <tr>
                                 <td><?php echo e($user->username); ?></td>  
                                 <td>   
                                 
                                 &nbsp; &nbsp; <?php echo e(substr($user->wallet_address, 0, 6) . '...' . substr($user->wallet_address, -4)); ?>

                                </td> 
                                <td> <?php echo e($user->position); ?></td>
                                <td><?php echo e(general()->symbol); ?><?php echo e(($user->left_total_bv)); ?></td>  
                                 <td> <?php echo e(general()->symbol); ?><?php echo e(($user->right_total_bv)); ?></td> 
                                 
                                 <td><?php echo e($user->created_at); ?></td>  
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

<?php echo $__env->make('layouts.user.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\xampp\htdocs\my_projects\the_eraa\resources\views/manage/user/network/my_referrals.blade.php ENDPATH**/ ?>