<!DOCTYPE html>
<html lang="en">
<?php
header('Access-Control-Allow-Origin: *');
?>
<head>
  <?php echo $__env->make('layouts.user.header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
</head>
<body style="
    background: url('<?php echo e(asset('public/uploads/banner/loginbg.jpg')); ?>') no-repeat center top fixed;
    background-size: cover;
    width: 100%;
    min-height: 100vh;
">
  <div class="loader"></div>
  <div id="app">
    <div class="main-wrapper main-wrapper-1">
      <?php echo $__env->make('layouts.user.top', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <div class="main-sidebar sidebar-style-2">
    <!-- sidebar-->
     <?php echo $__env->make('layouts.user.sidebar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>
  <!-- Content Wrapper. Contains page content -->
  <div class="main-content">
        <!-- Main content -->
        <?php echo $__env->yieldContent('content'); ?>
        <!-- /.content -->


   </div>
      <footer class="main-footer">
        <div class="footer-left">
         Copyright &copy; <?=date('Y');?>, <b>All right reserved</b>
        </div>
        <div class="footer-right">
        </div>
      </footer>
    </div>
  </div>
      
 <?php echo $__env->make('layouts.user.scripts', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
 <?php echo $__env->yieldContent('scripts'); ?>
 <script type="text/javascript">
  $("#validateForm").submit(function(e)
    {    e.preventDefault();
        $elm=$(".val_btn");
        $elm.hide();
        $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');
        $form=$(this);
        var formData = new FormData(this);
        $.ajax({
            method: 'POST',
            url: "<?php echo e(route('validate.auth')); ?>",
            data:formData,
            cache:false,
            contentType: false,
            processData: false,
            success: function(resp) {
                resp=JSON.parse(resp);
                if(resp.valid==1){
                  $("#vModel").modal('hide');
                    redirect_notify(resp.msg,"Please wait a moment..",resp.url,"success");
                 }
                 else{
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
</body>
</html>
 <?php /**PATH E:\xampp\htdocs\my_projects\the_eraa\resources\views/layouts/user/app.blade.php ENDPATH**/ ?>