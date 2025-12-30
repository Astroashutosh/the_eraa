 <!-- Footer Section Start -->
 <footer class="footer" id="footer">


   <div class="container">
     <div class="row justify-content-center">
       <div class="col-md-6">
         <div class="footer-info-area">
           <div class="footer-logo">
             <a href="#" class="logo-link">
               <img class="" src="<?php echo e(asset('public/uploads/logo/'.general()->icon)); ?>" style="width:100px;">
             </a>
           </div>
           <div class="text">
             <!--<p>Conveying or northward offending admitting perfectly my. Colonel gravity get thought fat smiling add-->
             <!--  but. -->
             <!--</p>-->
           </div>
         </div>
         


       </div>
     </div>
     
   </div>
   <div class="copy-bg text-center">
     <p>Copyright @2025. All rights reserved by
       <a href="#"><?php echo e($general->web_title); ?></a>
     </p>
   </div>
 </footer>
 <!-- Footer Section End -->

 <!--<a href="https:" target="_blank" id="whtsapp">-->
 <!--    <img src="https://mrkwellness.net/images/logo/whatsapp.png" class="img-fluid" width="60">-->
 <!--</a>-->

 <!-- Back to Top Start -->
 
 <!-- Back to Top End -->


 <!-- jquery -->
 <script src="<?php echo e(asset('public/front_end_alicama/Main/m142/assets/js/jquery.js')); ?>"></script>
 <!-- popper -->
 <script src="<?php echo e(asset('public/front_end_alicama/Main/m142/assets/js/popper.min.js')); ?>"></script>
 <!-- bootstrap -->
 <script src="<?php echo e(asset('public/front_end_alicama/Main/m142/assets/js/bootstrap.min.js')); ?>"></script>
 <!-- way poin js-->
 <script src="<?php echo e(asset('public/front_end_alicama/Main/m142/assets/js/waypoints.min.js')); ?>"></script>
 <!-- owl carousel -->
 <script src="<?php echo e(asset('public/front_end_alicama/Main/m142/assets/js/owl.carousel.min.js')); ?>"></script>
 <!-- magnific popup -->
 <script src="<?php echo e(asset('public/front_end_alicama/Main/m142/assets/js/jquery.magnific-popup.js')); ?>"></script>
 <!-- aos js-->
 <script src="<?php echo e(asset('public/front_end_alicama/Main/m142/assets/js/aos.js')); ?>"></script>
 <!-- counterup js-->
 <script src="<?php echo e(asset('public/front_end_alicama/Main/m142/assets/js/jquery.countdown.min.js')); ?>"></script>
 <!-- easing js-->
 <script src="<?php echo e(asset('public/front_end_alicama/Main/m142/assets/js/jquery.easing.1.3.js')); ?>"></script>
 <!-- Map js -->
 <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyC7eALQrRUekFNQX71IBNkxUXcz-ALS-MY&amp;sensor=false"></script>
 <script src="<?php echo e(asset('public/front_end_alicama/Main/m142/assets/js/gmap.js')); ?>"></script>
 <!-- main -->
 <script src="<?php echo e(asset('public/front_end_alicama/Main/m142/assets/js/contact.js')); ?>"></script>
 <!-- main -->
 <script src="<?php echo e(asset('public/front_end_alicama/Main/m142/assets/js/main.js')); ?>"></script>

 <!-- Javascript end-->
 <script>
   $('.check_sponsor_exist').change(function(e) {
     var ths = $(this);
     var res_area = $(ths).attr('data-response');
     var sponsor = $(this).val();
     $.ajax({
       type: "post",
       url: "https://mrkwellness.net/register/check_sponsor_exist",
       data: {
         u_sponsor: sponsor
       },
       success: function(response) {
         var res = JSON.parse(response);
         if (res.error == true) {
           $('#' + res_area).html(res.msg).css('color', 'red');
         } else {
           $('#' + res_area).html(res.msg).css('color', 'green');
         }
       }
     });
   });


   $('.check_parent_exist').change(function(e) {

     var ths = $(this);
     var res_area = $(ths).attr('data-response');

     var parent = $(this).val();
     // alert(res_area);
     $.ajax({
       type: "post",
       url: "https://mrkwellness.net/register/check_parent_exist",
       data: {
         Parentid: parent
       },
       success: function(response) {
         //  console.log(response);
         var res = JSON.parse(response);
         //   alert(res);
         if (res.error == true) {
           $('#' + res_area).html(res.msg).css('color', 'red');
         } else {

           $('#' + res_area).html(res.msg).css('color', 'green');

         }
       }
     });
   });




   $('.check_username_exist').change(function(e) {
     var ths = $(this);
     var res_area = $(ths).attr('data-response');
     var username = $(this).val();
     $.ajax({
       type: "post",
       url: "https://mrkwellness.net/register/check_username_exist",
       data: {
         username: username
       },
       success: function(response) {
         // alert(response);
         var res = JSON.parse(response);
         if (res.error == true) {
           // alert(res.msg);

           $('#' + res_area).html(res.msg).css('color', 'red');
         } else {
           $('#' + res_area).html(res.msg).css('color', 'green');
         }
       }
     });
   });

   $('.check_mobile_valid').change(function(e) {

     var ths = $(this);
     var res_area = $(ths).attr('data-response');
     var mobile = $(this).val();
     $.ajax({
       type: "post",
       url: "https://mrkwellness.net/register/check_mobile_valid",
       data: {
         mobile: mobile
       },
       success: function(response) {
         //alert(response);
         var res = JSON.parse(response);
         if (res.error == true) {
           $('#' + res_area).html(res.msg).css('color', 'red');
         } else {
           $('#' + res_area).html(res.msg).css('color', 'green');
         }
       }
     });
   });

   $('.check_email_valid').change(function(e) {

     var ths = $(this);
     var res_area = $(ths).attr('data-response');
     var email = $(this).val();
     $.ajax({
       type: "post",
       url: "https://mrkwellness.net/register/check_email_valid",
       data: {
         email: email
       },
       success: function(response) {
         //alert(response);
         var res = JSON.parse(response);
         if (res.error == true) {
           $('#' + res_area).html(res.msg).css('color', 'red');
         } else {
           $('#' + res_area).html(res.msg).css('color', 'green');
         }
       }
     });
   });

   $('.country').change(function(e) {
     var rr = $(this).find(':selected').attr('data-phonecode');
     var mobile_code_sec = $(this).attr('data-response');
     $('.' + mobile_code_sec).html(rr);
   });

   $('.no_space').keyup(function(e) {
     var TCode = $(this).val();
     var res_area = $(this).attr('data-response');
     if (/[^a-zA-Z0-9@!#$%&?|_\-\/]/.test(TCode)) {
       $(this).val('');

       $('#' + res_area).html('Space Not Allowed.').css('color', 'red');
       return false;
     }
   });
   $(document).on('click', '.add_to_cart', function() {

     var ths = $(this);
     $(ths).html('<i class="fa fa-spinner fa-spin"></i>');

     var productid = $(ths).data('productid');
     var qty_id = $(ths).data('qty');
     var productQty = $('#' + qty_id).val();

     var size = $('#size').children("option:selected").val();
     //alert(size);

     $.ajax({
       url: "https://mrkwellness.net//cart/add_to_cart",
       method: "POST",
       data: {
         productId: productid,
         productQty: productQty,
         Size: size
       },
       success: function(responce) {
         // alert(responce);
         var res = JSON.parse(responce);
         //alert(res.msg);
         if (res.error == false) {
           $(ths).html('<i class="fa fa-check "></i>');
           window.location.href = "cart.html";
         } else {
           $('#cart_res').html(res.msg).css('color', 'red');
           $(ths).html('<span>Select Size</span>');
         }

       }
     });
     return false;
   });

   $(document).on('click', '.remove_from_cart', function() {
     var ths = $(this);
     $(ths).html('<i class="fa fa-refresh fa spin"></i>');
     var pr_id = $(ths).attr('data-rwId');
     $.ajax({
       url: "https://mrkwellness.net/cart/remove",
       method: 'POST',
       data: {
         rowid: pr_id
       },
       success: function(res) {
         $(ths).html('<i class="fa fa-check"></i>');
         location.reload();
       }
     });
   });

   $(document).on('click', '.update_cart', function() {
     var ths = $(this);
     $(ths).html('<i class="fa fa-refresh fa spin"></i>');
     var pr_id = $(ths).attr('data-rwId');
     var val = $('#' + pr_id).val();
     $.ajax({
       url: "https://mrkwellness.net/cart/update",
       method: 'POST',
       data: {
         rowid: pr_id,
         qty: val
       },
       success: function(res) {
         $(ths).html('<i class="fa fa-check"></i>');
         location.reload();
       }
     });
   });

   $('#country_codes').change(function() {
     var s = $(this).children('option:selected').attr('data-phonecode');
     //alert(s);
     document.getElementById('mob_code').value = s;
     document.getElementById('countryCode').innerHTML = s;
   });
 </script>


 <?php echo $__env->yieldContent('scripts'); ?>
 </body>


 </html><?php /**PATH /home/qpt05qhmbnic/public_html/backend/resources/views/layouts/front/footer.blade.php ENDPATH**/ ?>