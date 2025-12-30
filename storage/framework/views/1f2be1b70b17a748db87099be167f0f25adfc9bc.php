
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
                    <h4> Level Bonus</h4>
                    <div class="card-header-form">
                        
                    </div>
                  </div>
                    <div class="card-body p-2">
                    <div class="table-responsive">
                      <table class="table table-bordered  table-striped1" id="dtable_1">
                       <thead>
                                <tr>


                                    <th>Transaction Id </th>
                                    <th>From User Id  </th>
                                    <!--<th>Staked Package  </th> -->
                                    <th>Amount</th>                             
                                    <th>From Level  </th>                                  
                                    <th>Date</th>


                                </tr>
                            </thead>
                            <tbody class="package_list">
                              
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
  load_ajax_data();
 function load_ajax_data(){
 $('#dtable_1').DataTable({
          processing: true,
          serverSide: true,
          "ordering": false,
          "pageLength": 50,
          "lengthChange": false,
          // dom: 'Bfrtip',
          // buttons: [
          //    'excel', 'pdf'
          // ],
          ajax: "<?php echo e(url('/ajax-level-income')); ?>",
          columns: [
              
              { data: 'trans_id',name:'transactions.trans_id' }, 
              { data: 'from_name',name:'users.username' }, 
           //   { data: 'package_name',name:'lending_logs.package_name' }, 
              //{ data: 'package_name',name:'lending_logs.package_name' }, 
              { data: 'amount',name:'incomes.amount' }, 
       
              { data: ' ',name:'incomes.level' },
              { data: 'date',name:'incomes.created_at' },              
          ],
           "autoWidth": false,
           'columnDefs': [
                    { // options
                        'targets': -2,
                        'defaultContent': '-',
                        'searchable': true,
                        'orderable': false,
                        'className': 'w-60',
                        'render': function (data, type, row, meta){
                          return 'Level -' +row.level;
                        }
                    }]
      });
}
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.user.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/dsvinfos/public_html/the_era/resources/views/manage/user/report/level_income.blade.php ENDPATH**/ ?>