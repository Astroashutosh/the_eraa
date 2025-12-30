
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
                                <li class="breadcrumb-item active" aria-current="page">General</li>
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
              <h4 class="box-title">SMTP Setting</h4>
            </div>
            <!-- /.box-header -->
          
             
              <div class="box-body">
               
            <div class="row clearfix">
                 <div class="col-sm-6">
               <form method="post" id="updatesmrp" enctype="multipart/form-data">
                <?php echo csrf_field(); ?> 


               
                  <div class="form-group">
                <div class="row clearfix">
                 <div class="col-sm-12">
                      <div class="form-group">
                        <label class="form-label">SMTP ENCRYPTION</label>
                        <br>
                        <?php
                         $enc=$general->smtp_enctype;
                        ?>
                  

                         <div class="form-group ichack-input">
                        <label>
                          <input type="radio" name="smtp_enctype" class="minimal-red"  value="tls" <?php echo e(isset($enc) && $enc=='tls'?'checked':''); ?> > TLS
                        </label>
                        <label>
                          <input type="radio" name="smtp_enctype" class="minimal-red" value="ssl" <?php echo e(isset($enc) && $enc=='ssl'?'checked':''); ?>> SSL
                        </label>
                        
                        </div>
                      </div>
                  </div>
                
                 
                </div>
            </div>
 


           <div class="form-group">
                <div class="row clearfix">
                  <div class="col-sm-12">
                        <label>SMTP PORT<span class="text-danger">*</span></label>
                      <input type="text" name="smtp_port" class="form-control"  value="<?php echo e($general->smtp_port); ?>" required="">
                  </div>
                
               </div>
             </div>


             <div class="form-group">
                <div class="row clearfix">
                  <div class="col-sm-12">
                        <label>SMTP DRIVER <span class="text-danger">*</span></label>
                      <input type="text" name="smtp_driver" class="form-control" value="<?php echo e($general->smtp_driver); ?>" required="">
                  </div>
                
               </div>
             </div>

             <div class="form-group">
                <div class="row clearfix">
                  <div class="col-sm-12">
                        <label>SMTP HOST<span class="text-danger">*</span></label>
                      <input type="text" name="smtp_host" class="form-control" value="<?php echo e($general->smtp_host); ?>" required="">
                  </div>
                
               </div>
             </div>

                <div class="form-group">
                <div class="row clearfix">
                  <div class="col-sm-12">
                        <label>SMTP USERNAME<span class="text-danger">*</span></label>
                      <input type="text" name="smtp_username" class="form-control"  value="<?php echo e($general->smtp_username); ?>" required="">
                  </div>
                
               </div>
             </div>

          <div class="form-group">
                <div class="row clearfix">
                  <div class="col-sm-12">
                        <label>SMTP PASSWORD<span class="text-danger">*</span></label>
                      <input type="password" name="smtp_password" class="form-control" value="<?php echo e($general->smtp_password); ?>" required="">
                  </div>
                
               </div>
             </div>


             <button type="submit" class="btn btn-primary btn4" id="formvalidate" data-form="updatesmrp">
                  Update 
                </button>
           
          
 </form>
</div>

  <div class="col-sm-6">
      <form method="post" id="sendTestMail" enctype="multipart/form-data">
                <?php echo csrf_field(); ?> 
<br>
<br>
<br>
<br>

                  <div class="form-group">
                <div class="row clearfix">
                  <div class="col-sm-12">
                        <label>Enter Your Email<span class="text-danger">*</span></label>
                      <input type="text" name="email" class="form-control"  placeholder="Enter email" required="">
                  </div>
                
               </div>
             </div>
       <button type="submit" class="btn btn-success btn5" id="formvalidate" data-form="sendTestMail">
                  Test  Email  Send
                </button>

      </form>          
           
  </div>


</div>
          
                

             

                
               
              </div>

             
              <!-- /.box-body -->
              <div class="box-footer text-center">
               
               
              </div>  
           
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

$("#updatesmrp").submit(function(e)
{    e.preventDefault();

        $elm=$(".btn4");
        $elm.hide();
        $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');
        $form=$(this);
        var formData = new FormData(this);
        $.ajax({
            method: 'POST',
            url: "<?php echo e(route('smtp.update')); ?>",
            data:formData,
            cache:false,
            contentType: false,
            processData: false,
            success: function(resp) {
                resp=JSON.parse(resp);
                if(resp.valid==1){
                    redirect_notify(resp.msg,"Please wait a moment..","","success");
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


$("#sendTestMail").submit(function(e)
{    e.preventDefault();

        $elm=$(".btn51");
        $elm.hide();
        $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');
        $form=$(this);
        var formData = new FormData(this);
        $.ajax({
            method: 'POST',
            url: "<?php echo e(route('send.test.email')); ?>",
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
<?php echo $__env->make('layouts.admin.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/dsvinfos/public_html/the_era/resources/views/manage/admin/general/smtp_setting.blade.php ENDPATH**/ ?>