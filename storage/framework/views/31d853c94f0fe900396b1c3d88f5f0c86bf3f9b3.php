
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
                    <h4> Leadership Bonus</h4>
                    <div class="card-header-form">
                    </div>
                  </div>
                    <div class="card-body p-2">
                      <table id="dtable_1" class="table table-bordered table-hover display nowrap margin-top-10 w-p100">
                        <thead>
                            <tr>
                                 <th>Date </th>
                                <th>Reward Rank </th>
                                <th>Leadership Reward</th>
                                <th>Description </th>
                                
                               
                            </tr>
                        </thead>     
                        <?php $__currentLoopData = $report; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>

                         <td> <?php echo e($r->created_at); ?></td>
                         <td> <?php echo e(\App\Models\RoyaltyPlan::find($r->level)->rank); ?></td>
                         <td> <?php echo e(general()->symbol); ?><?php echo e($r->amount); ?></td>
                         <td> <?php echo e($r->description); ?></td>
                        </tr>      
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>      
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('scripts'); ?>
<script type="text/javascript">
  //  load_ajax_data();
//  function load_ajax_data(){
//  $('#dtable_1').DataTable({
//           processing: false,
//           serverSide: true,
//           "ordering": false,
//           "pageLength": 50,
//           dom: 'Bfrtip',
//           buttons: [
//              'excel', 'pdf'
//           ],
//           ajax: "<?php echo e(url('/ajax-reward-report')); ?>",
//           columns: [
//               //{ data: 'DT_RowIndex',name:'id' },         
//               { data: 'trans_id',name:'transactions.trans_id' },         
//               { data: 'reward_name',name:'leadership_rewards.reward_name' },  
//               { data: 'reward_title',name:'leadership_rewards.reward_title' },         
//               { data: 'cash_incentive',name:'leadership_rewards.cash_incentive' },         
//               { data: 'created_at',name:'leadership_rewards.created_at' },              
//           ],
//       });
// }
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.user.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\rehan\THE_ERA\resources\views/manage/user/report/reward_report.blade.php ENDPATH**/ ?>