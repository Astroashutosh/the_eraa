
<?php $__env->startSection('title'); ?>
| <?php echo e($page_title); ?>

<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>


<style>
  th,
  td {
    text-align: center;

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
            <h4>Leadership Reward Program</h4>
            <div class="card-header-form">

            </div>
          </div>
          <div class="card-body p-2">
            <div class="table-responsive">
              <table class="table table-bordered  table-striped1" >
                <thead>
                  <tr>
                    <th>Id </th>
                    <th> Leg A </th>
                    <th> Leg B</th>
                    <th> Leg C + Others</th>
                    <th> Rank</th>
                    <th>Reward </th>
                    <th>Status</th>
                  </tr>
                </thead>
                <tbody class="package_list">
                  <?php if($rank_reward->count()>0): ?>
                  <?php
                  $i=1;
                  ?>
               
                   
                   
                         
                 <?php
    $show_next_pending = true;
?>

<?php $__currentLoopData = $rank_reward; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rr): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

<?php
    $achieved = royalty_achieved_status(Auth::user()->id, $rr->id);
?>


<?php if(!$achieved && !$show_next_pending): ?>
    <?php continue; ?>
<?php endif; ?>

<?php if(!$achieved): ?>
    <?php $show_next_pending = false; ?>
<?php endif; ?>

<tr <?php if($achieved): ?> style="background:green;" <?php else: ?> style="background:#541414;" <?php endif; ?>>
                 
                   
                   
                    <td><?php echo e($i++); ?></td>

                    <?php
                    $leg_power = \App\Models\User::where('referral_id', Auth::user()->id)->orderBy('self_team_total_business','desc')->first();
                  
                    $power_leg_business=0;
                    $middle_leg_business=0;
                    $other_leg_business=0;
                    if($leg_power){
                      $power_leg_business=$leg_power->self_team_total_business;
                       $leg_middle = \App\Models\User::where('id','<>',$leg_power->id)->where('referral_id', Auth::user()->id)->orderBy('self_team_total_business','desc')->first();
                      if($leg_middle){
                        $middle_leg_business=$leg_middle->self_team_total_business;
                        $other_leg_business=\App\Models\User::where('id', '<>', $leg_power->id)->where('id','<>',$leg_middle->id)->where('referral_id', Auth::user()->id)->sum('self_team_total_business');
                          }
                    }

                      ?>

                      <td><?php echo e(general()->symbol); ?><?php echo e($rr->leg_1_show); ?> / <b> <?php if(royalty_achieved_status(Auth::user()->id,$rr->id)): ?> <?php echo e($rr->leg_1_show); ?> <?php else: ?>
                          <?php echo e(($power_leg_business-($previous_iteration_business*0.4))>0 ? ($power_leg_business-($previous_iteration_business*0.4)>($rr->leg_1_show))?$rr->leg_1_show:$power_leg_business-($previous_iteration_business*0.4) : 0); ?>

                          <?php endif; ?> </b></td>

                      <td><?php echo e(general()->symbol); ?><?php echo e($rr->leg_2_show); ?> / <b> <?php if(royalty_achieved_status(Auth::user()->id,$rr->id)): ?> <?php echo e($rr->leg_2_show); ?> <?php else: ?>
                          <?php echo e(($middle_leg_business-($previous_iteration_business*0.3))>0 ? ($middle_leg_business-($previous_iteration_business*0.3)>($rr->leg_2_show))?$rr->leg_2_show:$middle_leg_business-($previous_iteration_business*0.3) : 0); ?>

                          <?php endif; ?> </b></td>


                      <td> <?php echo e(general()->symbol); ?> <?php echo e($rr->leg_other_show); ?> / <b> <?php if(royalty_achieved_status(Auth::user()->id,$rr->id)): ?> <?php echo e($rr->leg_other_show); ?> <?php else: ?>
                          <?php echo e(($other_leg_business-($previous_iteration_business*0.3))>0 ? ($other_leg_business-($previous_iteration_business*0.3)>($rr->leg_other_show))?$rr->leg_other_show:$other_leg_business-($previous_iteration_business*0.3)  : 0); ?>

                          <?php endif; ?> </b> </td>

 <td> <?php echo e($rr->rank); ?></td>
                      <td><?php echo e(general()->symbol); ?> <?php echo e($rr->one_time_royalty); ?></td>
                 
                      <!-- Withdraw Button -->
                      <td>
                        <?php if(royalty_achieved_status(Auth::user()->id,$rr->id)): ?>
                           <i class="fa fa-check-circle" style='color:green'></i>  
                        
                        <?php else: ?>
                        <i class="fas fa-clock"></i> Pending
                        <?php endif; ?>
                      </td>




                  </tr>

                  <?php
                  $previous_iteration_business=$rr->business;
                  ?>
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
<?php echo $__env->make('layouts.user.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/html/resources/views/manage/user/report/rankand_reward.blade.php ENDPATH**/ ?>