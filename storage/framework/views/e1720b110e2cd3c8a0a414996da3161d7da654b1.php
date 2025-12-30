
<?php $__env->startSection('title'); ?>
    | <?php echo e($page_title); ?>

<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>


        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="me-auto">
                    <h4 class="page-title"><?php echo e($page_title); ?></h4>
                    <div class="d-inline-block align-items-center">
                        <nav>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="<?php echo e(url('admin/home')); ?>"><i class="mdi mdi-home-outline"></i></a></li>
                                <li class="breadcrumb-item active" aria-current="page">
                                <?php echo e($page_title); ?></li>
                            </ol>
                        </nav>
                    </div>
                </div>
                
            </div>
        </div>
   
        <section class="content">
          <div class="section-body">
            
            <div class="row">
              <div class="col-12">
                <div class="box">
                  <div class="box-header with-border">
                    <h3 class="box-title"> <?php echo e($page_title); ?></h3>
                     <h6 class="box-subtitle"></h6>
                  </div>
                    <div class="box-body p-2">
                    <div class="table-responsive">
                      <table id="dtable_1" class="table table-bordered table-hover display nowrap margin-top-10 w-p100">
                        <thead>
                            <tr>
                                <th>Name  </th>
                                <th>Amount (<?php echo e(general()->symbol); ?>) </th>
                                <!-- <th>Pool Type</th> -->
                                <th>Description </th>
                                <th>Created At </th>
                            </tr>
                        </thead>          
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
          dom: 'Bfrtip',
          buttons: [
             'excel', 'pdf'
          ],
          ajax: "<?php echo e(url('admin/ajax-mataching-bonus-bonus')); ?>",
          columns: [
              { data: 'full_name',name:'users.username' },         
              { data: 'amount',name:'transactions.amount' },
              // { data: 'pool',name:'global_position.pool' },                       
              { data: 'description',name:'transactions.description' },         
              { data: 'created_at',name:'transactions.created_at' },              
          ],
      });
}
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/dsvinfos/public_html/the_era/resources/views/manage/admin/report/mataching_bonus.blade.php ENDPATH**/ ?>