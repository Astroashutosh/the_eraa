
    
    <!-- Vendor JS -->
    <script src="<?php echo asset('public/js/vendors.min.js'); ?>"></script>
   <!--  <script src="<?php echo asset('public/admin_assets/assets/plugins/jquery/dist/jquery.min.js'); ?>"></script> -->
       <script src="https://ajax.aspnetcdn.com/ajax/jquery.validate/1.11.1/jquery.validate.min.js" defer></script>
    <script src="<?php echo asset('public/js/pages/chat-popup.js'); ?>"></script>
    <script src="<?php echo asset('public/assets/icons/feather-icons/feather.min.js'); ?>"></script>

    


    <script src="<?php echo asset('public/assets/vendor_components/bootstrap-select/dist/js/bootstrap-select.js'); ?>"></script>
    <script src="<?php echo asset('public/assets/vendor_components/bootstrap-tagsinput/dist/bootstrap-tagsinput.js'); ?>"></script>
    <script src="<?php echo asset('public/assets/vendor_components/bootstrap-touchspin/dist/jquery.bootstrap-touchspin.min.js'); ?>"></script>
    <script src="<?php echo asset('public/assets/vendor_components/select2/dist/js/select2.full.js'); ?>"></script>
    <script src="<?php echo asset('public/assets/vendor_plugins/input-mask/jquery.inputmask.js'); ?>"></script>
    <script src="<?php echo asset('public/assets/vendor_plugins/input-mask/jquery.inputmask.date.extensions.js'); ?>"></script>
    <script src="<?php echo asset('public/assets/vendor_plugins/input-mask/jquery.inputmask.extensions.js'); ?>"></script>
    <script src="<?php echo asset('public/assets/vendor_components/moment/min/moment.min.js'); ?>"></script>
    <script src="<?php echo asset('public/assets/vendor_components/bootstrap-daterangepicker/daterangepicker.js'); ?>"></script>
    <script src="<?php echo asset('public/assets/vendor_components/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js'); ?>"></script>
    <script src="<?php echo asset('public/assets/vendor_components/bootstrap-colorpicker/dist/js/bootstrap-colorpicker.min.js'); ?>"></script>
    <script src="<?php echo asset('public/assets/vendor_plugins/timepicker/bootstrap-timepicker.min.js'); ?>"></script>
    <script src="<?php echo asset('public/assets/vendor_plugins/iCheck/icheck.min.js'); ?>"></script>
       <?php if( request()->path() == 'admin/home' ): ?>
    <!-- <script src="<?php echo asset('public/amcharts/lib/3/amcharts.js'); ?>" type="text/javascript"></script>
    <script src="<?php echo asset('public/amcharts/lib/3/gauge.js'); ?>" type="text/javascript"></script>
    <script src="<?php echo asset('public/amcharts/lib/3/serial.js'); ?>" type="text/javascript"></script>
    <script src="<?php echo asset('public/amcharts/lib/3/amstock.js'); ?>" type="text/javascript"></script>
    <script src="<?php echo asset('public/amcharts/lib/3/pie.js'); ?>" type="text/javascript"></script>
    <script src="<?php echo asset('public/amcharts/lib/3/plugins/animate/animate.min.js'); ?>" type="text/javascript"></script>
 -->

 

    <script src="https://www.amcharts.com/lib/3/amcharts.js"></script>
    <script src="https://www.amcharts.com/lib/3/serial.js"></script>
    <script src="https://www.amcharts.com/lib/3/amstock.js"></script>
    <script src="https://www.amcharts.com/lib/3/plugins/export/export.min.js"></script>
    <script src="https://www.amcharts.com/lib/3/themes/light.js"></script>
    <script src="https://www.amcharts.com/lib/3/gauge.js" type="text/javascript"></script>
    <script src="https://www.amcharts.com/lib/3/pie.js" type="text/javascript"></script>
    <script src="https://www.amcharts.com/lib/3/plugins/animate/animate.min.js" type="text/javascript"></script>
  <script src="<?php echo asset('public/amcharts/lib/3/plugins/export/export.min.js'); ?>" type="text/javascript"></script>
  <script src="<?php echo asset('public/js/pages/dashboard16.js'); ?>"></script>
<!--     <script src="<?php echo asset('public/js/pages/dashboard16-chart.js'); ?>"></script>
 -->
    <?php endif; ?>
    
  
   <!--  <script src="<?php echo asset('public/amcharts/lib/3/themes/patterns.js'); ?>" type="text/javascript"></script>
    <script src="<?php echo asset('public/amcharts/lib/3/themes/light.js'); ?>" type="text/javascript"></script> -->
    <script src="<?php echo asset('public/assets/vendor_components/Web-Ticker-master/jquery.webticker.min.js'); ?>"></script>
    
    <script src="<?php echo asset('public/assets/vendor_components/datatable/datatables.min.js'); ?>"></script> 
     <script src="<?php echo asset('public/assets/vendor_components/ckeditor/ckeditor.js'); ?>"></script>  
    <!-- <script src="<?php echo asset('public/assets/vendor_components/jquery-toast-plugin-master/src/jquery.toast.js'); ?>"></script>  -->
   <!--  <script src="https://cdn.ckeditor.com/ckeditor5/34.2.0/classic/ckeditor.js"></script>
 -->
    <!-- Crypto Admin App -->
    <script src="<?php echo asset('public/js/template.js'); ?>"></script>
    <script src="<?php echo asset('public/js/pages/data-table.js'); ?>"></script>
   <!--  <script src="<?php echo asset('public/js/pages/toastr.js'); ?>"></script>
    <script src="<?php echo asset('public/js/pages/notification.js'); ?>"></script> -->

    <script src="<?php echo asset('public/js/pages/advanced-form-element.js'); ?>"></script>
  
  
    <script src="<?php echo e(asset('public/web_assets/sweetalert2/sweetalert2.all.min.js')); ?>" defer></script>
<script src="<?php echo e(asset('public/web_assets/toastr/toastr.js')); ?>" defer></script>
<script type="text/javascript" src="<?php echo e(asset('public/includes/common.js')); ?>" defer></script>
<script type="text/javascript">
  
 /** add active class and stay opened when selected **/
var url = window.location;

// for sidebar menu entirely but not cover treeview
$('ul.metismenu a').filter(function() {
    $('ul.metismenu li').removeClass('active');
     return this.href == url;
}).parent().addClass('active');

// for treeview

 
$('ul.collapse  li').filter(function() {
     return this.href == url;
}).closest('ul.collapse  li').addClass('active');

</script>



<?php if(Session::has('msg')): ?>
    <script>
        $(document).ready(function(){
          
           notify("<?php echo e(Session::get('msg')); ?>", "success");

        });
    </script>
<?php endif; ?>
<?php if(Session::has('delmsg')): ?>
    <script>
        $(document).ready(function(){
          
           
            notify("<?php echo e(Session::get('delmsg')); ?>", "warning");
        });

    </script>
<?php endif; ?>
 <script src="<?php echo e(asset('public/front/js/web3.min.js')); ?>"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bignumber.js/9.0.2/bignumber.min.js"></script>
<script src="<?php echo e(asset('public/front/js/abi.js')); ?>"></script><?php /**PATH /home/qpt05qhmbnic/public_html/backend/resources/views/layouts/admin/scripts.blade.php ENDPATH**/ ?>