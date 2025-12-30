
<?php $__env->startSection('title'); ?> | <?php echo e($page_title); ?>

<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
<style>
  .form-group .control-label, .form-group>label {
    font-weight: 600;
    color: #34395e;
    font-size: 14px;
    letter-spacing: .5px;
}
</style>
  <section class="section">
         
    <div class="section-body">

    <div class="card">
                <div class="card-body">
                    <div class="basic-form">
                        <form method="get">
                            <div class="d-flex align-items-center">
                                <div class="mb-3 mb-2">
                                    <label class="form-control-plaintext text-white">Select Level</label>
                                </div>
                                <div class="mb-2 mx-sm-3">
                                    <select name="level" id="" class="form-control">
                                        <?php for($i = 1; $i <= 18; $i++): ?>
                                            <option class="bg-dark" value="<?php echo e($i); ?>" <?php echo e($level && $level == $i ? "selected" : ""); ?>>Level <?php echo e($i); ?></
                                            option>
                                        <?php endfor; ?>
                                    </select>
                                </div>
                                <input type="submit" name="" value="Filter" id="" class="btn btn-primary mb-2">
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        <div class="card">
              <div class="card-header">
                <h4><?php echo e($page_title); ?></h4>
              </div>

              <div class="card-body">
              
                   <div class="table-responsive">
                      <table id="example" class="table table-bordered table-hover display nowrap margin-top-10 w-p100">
                        <thead>
                            <tr>
                                  
                                <th>Sr. No </th>
                            
                                <th>Level </th>
                               
                                <th>UserId</th>
                                <th>Wallet Address</th>
                                 
                                <th>Date Of Activation </th>
                            </tr>
                        </thead> 
                        <tbody>

                        	<?php if(!empty($userList)): ?>

                        	<?php $__currentLoopData = $userList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$user_id): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                          <?php
                                            $user = getUserInfo($user_id);
                                             
                                        ?>
                        	<tr>
                            <td><?php echo e($key+1); ?>.</td>
                            <td>Level <?php echo e($level); ?></td>

                        		<td><?php echo e($user->username); ?></td>
                            <td><?php echo e(substr($user->wallet_address,0,4).'...'.substr($user->wallet_address,-5)); ?></td>
                                <td> <?php echo e($user->created_at); ?></td>
                            
                        		 
                        		
                        	</tr>
                        	<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        	
                        	<?php else: ?>
                        	<tr>
                        		<td colspan="6" class="text-center"> No record found.</td>
                        	</tr>
                        	<?php endif; ?>
                        </tbody>                 
                    </table>
                    </div>



              </div>



              <div class="card-footer text-end">
              </div>
        </div>
  
      </div>
  </section>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('scripts'); ?>
<script type="text/javascript">



</script>
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.user.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\xampp\htdocs\my_projects\the_eraa\resources\views/manage/user/network/my_level_team.blade.php ENDPATH**/ ?>