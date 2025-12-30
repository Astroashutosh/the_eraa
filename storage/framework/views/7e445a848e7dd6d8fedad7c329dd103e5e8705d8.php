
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
                                <li class="breadcrumb-item active" aria-current="page">Setting</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
        <!-- Main content -->
        <section class="content">
          <div class="row">
            <div class="col-lg-12 col-12">
            <div class="box">
            <div class="box-header with-border">
              <h4 class="box-title">Charges & Commission Setting</h4>
            </div>
            <!-- /.box-header -->
             <form method="post" id="manageChargeform" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
              <div class="box-body">

                 
                <div class="row clearfix">

                     <div class="col-sm-4 d-none">
                        <div class="form-group">
                      <label> Admin Fee (in %)<span class="text-danger">*</span></label>
                        <input type="text" name="admin_fee"  class="form-control " required title="Fee is required" placeholder="Admin fee" value="<?php echo e($general?$general->admin_fee:''); ?>"  />
                    </div>
                  </div>
                   <div class="col-sm-4">
                    <div class="form-group">
                      <label> Withdraw Fee  (in %)<span class="text-danger">*</span></label>
                        <input type="text" name="widthraw_fee"  class="form-control " required title="Fee is required" placeholder="Fee %" value="<?php echo e($general?$general->widthraw_fee:''); ?>"  />
                    </div>
                  </div>
                  <div class="col-sm-4">
                    <div class="form-group">
                        <label>Minimum Withdraw <?php echo e($gen->earning_currency); ?><span class="text-danger">*</span></label>
                        <input type="text" name="min_withdraw"  class="form-control "  placeholder="Min Withdraw" value="<?php echo e($general?$general->min_withdraw:'0'); ?>" required="" title="Min withdraw required" />
                    </div>
                  </div>  
                 <div class="col-sm-4">
                    <div class="form-group">
                        <label>Maximum Withdraw <?php echo e($gen->earning_currency); ?><span class="text-danger">*</span></label>
                        <input type="text" name="max_withdraw"  class="form-control "  placeholder="Max Withdraw" value="<?php echo e($general?$general->max_withdraw:'0'); ?>" required="" title="Max withdraw required" />
                    </div>
                  </div>
                
            </div>

               
              </div>
              <!-- /.box-body -->
              <div class="box-footer text-center">
                <button type="submit" class="btn btn-primary btn4" id="formvalidate" data-form="manageChargeform">
                 Save
                </button>
              </div>  
            </form>
            </div>
            <!-- /.box -->      
        </div>  
            <!-- /.col -->
          </div>
          <!-- /.row -->
        </section>
        <!-- /.content -->
<?php $__env->stopSection(); ?>
<?php $__env->startSection('scripts'); ?>
<script type="text/javascript">
$("#manageChargeform").submit(function(e)
{    e.preventDefault();
        $elm=$(".btn4");
        $elm.hide();
        $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');
        $form=$(this);
        var formData = new FormData(this);
        $.ajax({
            method: 'POST',
            url: "<?php echo e(route('charge.update')); ?>", 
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
});
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/dsvinfos/public_html/the_era/resources/views/manage/admin/general/charge.blade.php ENDPATH**/ ?>