
<?php $__env->startSection('title'); ?>
    | <?php echo e($page_title); ?>

<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
<style type="text/css">
 .text-bold {
    font-weight: 700;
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
                    <h4> <?php echo e($page_title); ?></h4>
                    <div class="card-header-form">
                    </div>
                  </div>
                    <div class="card-body p-2">
                     <div class="table-responsive">
                        <table id="example55" class="table table-bordered table-hover display nowrap margin-top-10 w-p100">
                        <thead>
                            <tr>
                                <th width="20%">Reward</th>
                                <th>Required Business</th>
                              
                            <!--   <th>Sales Ratio</th> -->
                                <th>Current Business</th>
                                <th  width="20%">Reward Achieved </th>
                            </tr>
                        </thead>    
                        <tbody>
                            <?php
                             $e_sales=0;
                            ?>
                          <?php $__currentLoopData = $ranks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key=>$value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                          <?php
                             $mem=\App\Models\MemberExtra::where('user_id',Auth::user()->id)->first();
                             $reward_id=0;
                             $rank_id=Auth::user()->rank_id;
                             $rewarded= \DB::table('user_rewards')->where(['user_id'=>Auth::user()->id])->orderBy('id','desc')->first();
                          ?>
                                <?php if(!empty($rewarded)): ?>
                                <?php
                                $reward_id=$rewarded->reward_id
                                ?>
                                <?php endif; ?>
                                <?php
                                $new_reward_id=$reward_id+1
                                ?>
                          <tr>
                            <th class="text-bold"><?php echo e($value->reward_gift_name); ?></th>
                            <td class="text-info text-bold"><?php echo e($value->team_sales_text); ?> </td>
                           
                             <!-- <td class="text-danger text-bold">50:50 or <br> 40:60 or <br>60:40</td> -->
                            <td class="text-bold">
                              <?php if($reward_id == 0 && $key==0): ?>
                               <span class="text-primary"> L-<?php echo e($gen->symbol.number_format($mem->left_bv)); ?> <br> R-<?php echo e($gen->symbol.number_format($mem->right_bv)); ?></span>
                              <?php elseif($new_reward_id == $value->id): ?>
                               <span class="text-primary"> L-<?php echo e($gen->symbol.number_format($mem->left_bv)); ?> <br> R-<?php echo e($gen->symbol.number_format($mem->right_bv)); ?></span>
                              <?php elseif($reward_id >= $value->id): ?>
                               <span class="badge badge-success">  Completed </span>
                              <?php else: ?>
                                -
                              <?php endif; ?>                            
                            </td>
                            <td>
                               <?php if($reward_id >= $value->id ): ?>
                                <?php if($reward_id == $value->id && !empty($rewarded) && $rewarded->status=='pending'): ?>
                                 <a href="javascript:void(0)" data-reward_id="<?php echo e($rewarded->id); ?>" data-status="claimed"  data-bv="<?php echo e($rewarded->matched_bv); ?>" data-title="claim this reward" class="btn btn-sm btn-primary claim_reward">  Claim </a>
                                <a href="javascript:void(0)" data-reward_id="<?php echo e($rewarded->id); ?>" data-status="skipped" data-bv="<?php echo e($rewarded->matched_bv); ?>" data-title="skip this reward" style="color:#fff" class="btn btn-sm btn-info claim_reward">  Skip </a>
                                <?php else: ?>
                                <?php
                                $reward= \DB::table('user_rewards')->where(['reward_id'=>$value->id,'user_id'=>Auth::user()->id])->first();
                                ?>
                                <?php if($reward->status=='skipped'): ?>
                                <span style="color:#fff" class="btn btn-sm btn-danger "> <?php echo e($reward->status); ?> </span>
                                <?php else: ?>
                                 <span style="color:#fff" class="btn btn-sm btn-success "> <?php echo e($reward->status); ?> </span>
                                <?php endif; ?>
                                <?php endif; ?>
                                <?php else: ?>
                                -
                              <?php endif; ?> 
                            </td>
                          </tr>
                           <?php
                             $e_sales +=$value->team_sales;
                            ?>
                          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
<?php $__env->startSection('scripts'); ?>
<script type="text/javascript">
$(document).on('click', '.claim_reward', function(e)
{
     e.preventDefault();
     var title=$(this).attr('data-title');
      swal({
        title: 'Would you like to '+title+'?',
        text: "Once done could not be restore ",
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
        var reward_id=$(this).attr('data-reward_id');
        var bv=$(this).attr('data-bv');
        var status=$(this).attr('data-status');
          $elm=$(this);
          $elm.hide();
          $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');        
           $.ajax({
            method:"POST",
            url:"<?php echo e(route('confirm.reward.action')); ?>",
            data:{reward_id:reward_id,bv:bv,status:status,_token:_token},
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

<?php echo $__env->make('layouts.user.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\rehan\THE_ERA\resources\views/manage/user/reward/rank_reward.blade.php ENDPATH**/ ?>