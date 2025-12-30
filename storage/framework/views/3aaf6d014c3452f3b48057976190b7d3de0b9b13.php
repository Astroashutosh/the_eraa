


<script src="<?php echo asset('public/admin_assets/assets/plugins/jquery2/jquery.min.js'); ?>"></script> 
<!-- General JS Scripts -->
<script src="<?php echo asset('public/assets/js/app.min.js'); ?>"></script>
<!-- JS Libraies -->
<script src="<?php echo asset('public/assets/bundles/jquery-ui/jquery-ui.min.js'); ?>"></script>
<!--  <script src="https://ajax.aspnetcdn.com/ajax/jquery.validate/1.11.1/jquery.validate.min.js" defer></script> -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js" ></script>
<!-- JS Libraies -->
<?php if( request()->path() == 'home8' ): ?>
<script src="<?php echo asset('public/assets/bundles/apexcharts/apexcharts.min.js'); ?>"></script>
<script src="<?php echo asset('public/assets/bundles/amcharts4/core.js'); ?>"></script>
<script src="<?php echo asset('public/assets/bundles/amcharts4/charts.js'); ?>"></script>
<script src="<?php echo asset('public/assets/bundles/amcharts4/animated.js'); ?>"></script>
<!-- Page Specific JS File -->
<!-- <script src="<?php echo asset('public/assets/js/page/index2.js'); ?>"></script> -->
<?php endif; ?>
 <!-- <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.css" rel="stylesheet" type="text/css" />
  <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js" type="text/javascript"></script>    --> 
  <script src="<?php echo asset('public/assets/bundles/prism/prism.js'); ?>"></script>
  <script src="<?php echo asset('public/assets/bundles/cleave-js/dist/cleave.min.js'); ?>"></script>
  <script src="<?php echo asset('public/assets/bundles/cleave-js/dist/addons/cleave-phone.us.js'); ?>"></script>
  <script src="<?php echo asset('public/assets/bundles/jquery-pwstrength/jquery.pwstrength.min.js'); ?>"></script>
  <script src="<?php echo asset('public/assets/bundles/bootstrap-daterangepicker/daterangepicker.js'); ?>"></script>
  <script src="<?php echo asset('public/assets/bundles/bootstrap-colorpicker/dist/js/bootstrap-colorpicker.min.js'); ?>"></script>
  <script src="<?php echo asset('public/assets/bundles/bootstrap-timepicker/js/bootstrap-timepicker.min.js'); ?>"></script>
  <script src="<?php echo asset('public/assets/bundles/bootstrap-tagsinput/dist/bootstrap-tagsinput.min.js'); ?>"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

   
  <!--
 <script src="<?php echo asset('public/assets/bundles/select2/dist/js/select2.full.min.js'); ?>"></script>
  <script src="<?php echo asset('public/assets/bundles/jquery-selectric/jquery.selectric.min.js'); ?>"></script>-->
  <!--    <script src="<?php echo asset('public/assets/js/page/advance-table.js'); ?>"></script> -->
  <!-- Page Specific JS File -->
<!-------
  <script src="<?php echo asset('public/assets/bundles/datatables/datatables.min.js'); ?>"></script>
  <script src="<?php echo asset('public/assets/bundles/datatables/DataTables-1.10.16/js/dataTables.bootstrap4.min.js'); ?>"></script>
  <script src="<?php echo asset('public/assets/bundles/datatables/export-tables/dataTables.buttons.min.js'); ?>"></script>
  <script src="<?php echo asset('public/assets/bundles/datatables/export-tables/buttons.flash.min.js'); ?>"></script>
  <script src="<?php echo asset('public/assets/bundles/datatables/export-tables/jszip.min.js'); ?>"></script>
  <script src="<?php echo asset('public/assets/bundles/datatables/export-tables/pdfmake.min.js'); ?>"></script>
  <script src="<?php echo asset('public/assets/bundles/datatables/export-tables/vfs_fonts.js'); ?>"></script>
  <script src="<?php echo asset('public/assets/bundles/datatables/export-tables/buttons.print.min.js'); ?>"></script>
  <script src="<?php echo asset('public/assets/js/page/datatables.js'); ?>"></script>
  ------->
  <script src="<?php echo asset('public/assets/vendor_components/datatable/datatables.min.js'); ?>"></script> 
  <script src="<?php echo asset('public/js/pages/data-table.js'); ?>"></script>
  <script src="<?php echo asset('public/assets/js/scripts.js'); ?>"></script>
  <!-- Custom JS File -->
  <script src="<?php echo asset('public/assets/js/custom.js'); ?>"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/clipboard.js/2.0.10/clipboard.min.js"></script>
  <script src="<?php echo e(asset('public/web_assets/sweetalert2/sweetalert2.all.min.js')); ?>" ></script>
  <script src="<?php echo e(asset('public/web_assets/toastr/toastr.js')); ?>" ></script>
  <script  src="<?php echo e(asset('public/includes/common.js')); ?>" ></script>

  <script type="text/javascript">
    var clipboard = new ClipboardJS('.copyclipboard');
    clipboard.on('success', function(e) {
      $('.copyclipboard').attr('data-bs-original-title', 'Copied!');
      $('.copyclipboard').tooltip('show');
      e.clearSelection();
    });
    clipboard.on('error', function(e) {
   // console.error('Action:', e.action);
   // console.error('Trigger:', e.trigger);
    });
    
    function getClipboard(copyclipboard) {
      var clipboard = new ClipboardJS('.'+copyclipboard);
      clipboard.on('success', function(e) {
        $('.'+copyclipboard).attr('data-bs-original-title', 'Copied!');
        $('.'+copyclipboard).tooltip('show');
        e.clearSelection();
      });
      clipboard.on('error', function(e) {
     // console.error('Action:', e.action);
     // console.error('Trigger:', e.trigger);
      });
    }

   $('.select2').select2();
  </script>
  <?php if(Session::has('msg')): ?>
  <script>
   toastr.success("<?php echo e(Session::get('msg')); ?>");
 </script>
 <?php endif; ?>
 <?php if(Session::has('delmsg')): ?>
 <script>
   toastr.error("<?php echo e(Session::get('delmsg')); ?>");
 </script>
 <?php endif; ?>

  <script>
  $(document).ready(function(){
 

    $("body").removeClass();
    $("body").addClass("light");
    $("body").addClass("dark-sidebar");
    $("body").addClass("theme-orange");
    
    w = $(window);
    if (w.outerWidth() <= 1024) {
      $("body").addClass("sidebar-gone");
    }


    
  })
 </script>


 
<script src="<?php echo e(asset('public/front/js/web3.min.js')); ?>"></script>
<script>
 const web3Instance1 = new Web3(window.ethereum);
    async function loadWeb3() {
    if (window.ethereum) {
      window.web3 = web3Instance1;
      await window.ethereum.enable();
    } else {
      console.error("No Web3 wallet detected");
    }
  }
  async function getAccount() {
    try {
      const accounts = await ethereum.request({
        method: 'eth_requestAccounts'
      });
      const chainId = await ethereum.request({
        method: 'eth_chainId'
      });
      const numericChainID = Web3.utils.hexToNumber(chainId);
      if (numericChainID !== 56) {
        await switchToBNB();
      }
    let address=accounts[0];
      $('.header_wallet_address').text(address.slice(0, 6) + '...' + address.slice(-4));
      return accounts[0];
    } catch (err) {
      console.error(err);
      //  toastr.error("Wallet not connected");
      alert('Wallet not connected');
      return null;
    }
  }

 /// loadWeb3()
  //getAccount();
</script>

<script src="<?php echo e(asset('public/front/js/web3.min.js')); ?>"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bignumber.js/9.0.2/bignumber.min.js"></script>
<script src="<?php echo e(asset('public/front/js/abi.js')); ?>"></script>


  <?php if(Session::has('isAdminPreview')): ?> 
<script>
    $(document).ready(function(){
      $('.adminNotAllowedinPreview').hide();
    });
  </script>
    
  <?php endif; ?>
<?php /**PATH E:\xampp\htdocs\my_projects\the_eraa\resources\views/layouts/user/scripts.blade.php ENDPATH**/ ?>