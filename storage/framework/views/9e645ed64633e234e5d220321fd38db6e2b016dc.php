
<?php $__env->startSection('title'); ?>
| <?php echo e($page_title); ?>

<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
<style type="text/css">
  h3.card-title {
    font-size: 20px;
}
.border-bottom {
    border-bottom: 1px solid #dee2e6 !important;
    margin-bottom: 25px;
}
 .authorize_box {
    background-color: #fff;
    border-radius: 10px;
    box-shadow: 0 5px 30px rgba(0, 0, 0, 0.1);
    margin: 0 auto;
    max-width: 100%;
    padding: 45px 50px;
}
.select2-container .select2-selection--single {
    box-sizing: border-box;
    cursor: pointer;
    display: block;
    height: 37px!important;
    user-select: none;
    -webkit-user-select: none;
}
  .section_breadcrumb {
    padding: 0px 0 88px!important;
}
.banner_text{
  display: none!important;
}
.blue_light_bg{
  height: 120px;
  padding: 5px 0px;
}
.border-bottom{
  border-bottom: 1px solid #ddd;
}
.card-title {
    font-size: 1.25rem;
    font-weight: 400;
    margin: 0;
}
.border-bottom {
    border-bottom: 1px solid #dee2e6!important;
    margin-bottom: 20px;
    margin-top: 10px;
}
.form-control {
    border-radius: 0px;
}
label.txtlbl {
    margin-bottom: 0px;
    font-size: 15px;
}

span.select2-selection.select2-selection--single {
    height: 40px;
}
input#is_same_billing {
    width: 20px;
    height: 16px;
}

.select2-container {
    box-sizing: border-box;
    display: inline-block;
    margin: 0;
    position: relative;
    vertical-align: middle;
    width: 100%!important;
}

.pr-2 {
    padding-right: 2px;
   
}
.pl-2 {
    padding-left: 2px;
    
}
</style>
 <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" >
<section class="section">
  <ul class="breadcrumb breadcrumb-style ">
    <li class="breadcrumb-item">
      <h4 class="page-title m-b-0"><?php echo e($page_title); ?></h4>
    </li>
  </ul>
  <div class="section-body">
    <div class="row mt-sm-4 justify-content-center">
      <div class="col-12 col-md-12 col-lg-12">
        <div class="card">
          <div class="card-header">
            <h4>New Registration</h4>
          </div>
          <div class="card-body">
            <?php if(general()->is_registration_enable=='yes'): ?>
                    <form class="login"  method="POST" id="register" autocomplete="off">
                        <?php echo csrf_field(); ?>
                      <div class="row">
                      <div class="col-sm-12">
                        <h3 class="card-title">Sponsor Information</h3>
                        <div class="border-bottom"></div>
                      </div>
                    </div>
                    <div class="row">
                      <div class="col-sm-4">
                      <div class="form-group" >
                        <label for="sponsor_id" class="txtlbl">Sponsor Id <span class="text-danger">*</span></label>
                         <input type="text" class="form-control " name="sponsor_id" id="referral_id"   autocomplete="off" placeholder="Sponsor Id" value="<?php echo e(isset($sponsor_id)?$sponsor_id:old('sponsor_id')); ?>" <?php echo e(isset($sponsor_id)?'':''); ?>  readonly>
                              <span id="ref"></span>
                               <?php if($errors->has('sponsor_id')): ?>
                              <span class="invalid-feedback">
                                  <small><?php echo e($errors->first('sponsor_id')); ?></small>
                              </span>
                         <?php endif; ?>
                        </div>
                      </div>
                      <div class="col-sm-4">
                            <label for="sponsor_name" class="txtlbl">Sponsor Name <span class="text-danger"></span></label>
                          <div class="form-group " >
                                <input type="text" class="form-control" name="sponsor_name" value="<?php echo e($sponsor_name); ?>"  placeholder="Sponsor Name" readonly="">
                            </div>
                          </div>
                       <div class="col-sm-4">      
                        <div class="form-group" >
                          <label for="position" class="txtlbl">Stream Position <span class="text-danger">*</span></label>
                            <select class="form-control " id="position" name="position"  style="padding:0px 5px">
                              <option value="L" <?php echo e(isset($pos) && ($pos=='L')?'selected':''); ?>>Left</option>
                              <option value="R" <?php echo e(isset($pos) && ($pos=='R')?'selected':''); ?>>Right</option>
                            </select>  
                            <?php if($errors->has('position')): ?>
                                  <span class="invalid-feedback">
                                      <small><?php echo e($errors->first('position')); ?></small>
                                  </span>
                             <?php endif; ?> 
                         <div id="ref_pos"></div>                         
                      </div>
                      </div>   
                </div>
                  <div class="row">
                      <div class="col-sm-12">
                        <h3 class="card-title">Basic Information</h3>
                        <div class="border-bottom"></div>
                      </div>
                    </div>
                       <div class="row"> 
                         <div class="col-sm-6">
                            <div class="form-group" >
                              <label for="first_name" class="txtlbl">First Name <span class="text-danger">*</span></label>
                               <input type="text" class="form-control" autofocus name="first_name" value="<?php echo e(old('first_name')); ?>"  placeholder="First Name" title="First name is required" required>
                          <?php if($errors->has('first_name')): ?>
                                <span class="invalid-feedback">
                                    <small><?php echo e($errors->first('first_name')); ?></small>
                                </span>
                           <?php endif; ?>
                            </div>
                        </div>
                          <div class="col-sm-6">
                          <div class="form-group" >
                            <label for="last_name" class="txtlbl">Last Name <span class="text-danger"></span></label>
                               <input type="text" class="form-control" name="last_name" value="<?php echo e(old('last_name')); ?>"  placeholder="Last Name" >
                          <?php if($errors->has('last_name')): ?>
                                <span class="invalid-feedback">
                                    <small><?php echo e($errors->first('last_name')); ?></small>
                                </span>
                           <?php endif; ?>
                               </div>
                          </div>
                    </div>
        <div class="row">

          <!-- <div class="col-sm-6">  
          <div class="form-group " >
            <label for="username" class="txtlbl">User Id <span class="text-danger">*</span></label>
                <input type="text" class="form-control   <?php echo e($errors->has('username') ? ' is-invalid' : ''); ?>" name="username" value="<?php echo e(old('username')); ?>"  autofocus  autocomplete="off" placeholder="User Id" >
                
                 <?php if($errors->has('username')): ?>
                    <span class="invalid-feedback">
                        <small><?php echo e($errors->first('username')); ?></small>
                    </span>
               <?php endif; ?>
           </div>
        </div> -->

        
          
        </div>
       
   
    <div class="row">
        <div class="col-sm-4 ">
              <div class="form-group" >
                 <label for="country-dropdown" class="billing-label"><?php echo app('translator')->get('Country'); ?></label>
                 <div class="billing-select">
                    <select name="country" id="country-dropdown" class="select-bar select2" title="Country name is required" required>
                        <option value=""> Select country</option>
                    <?php $__currentLoopData = getCountry(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $country): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($country->id); ?>" <?php if($country->iso=='IN'): ?> selected3 <?php endif; ?>> <?php echo e($country->name); ?> </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                     <label for="country-dropdown" generated="true" class="error"></label>
                 </div>
             </div>
          </div>
          <div class="col-sm-4 ">
              <div class="form-group" >
                 <label for="state-dropdown" class="billing-label"><?php echo app('translator')->get('State'); ?></label>
                 <select class="form-control select2" id="state-dropdown"  name="state" title="State name is required" required>
                  
                 </select>
                 <label for="state-dropdown" generated="true" class="error"></label>
            </div>
          </div>
    </div>
    <div class="row">
         <div class="col-sm-6 ">
          <div class="form-group" >
         <label for="city" class="billing-label"><?php echo app('translator')->get('City'); ?></label>
         <input class="form-control custom--style" id="city" name="city" type="text" value="<?php echo e(old('city')); ?>"  placeholder="City" title="City name is required" required>
          </div>
      </div>
      <div class="col-sm-6 ">
          <div class="form-group" >
         <label for="zip" class="billing-label"><?php echo app('translator')->get('Zip/Post Code'); ?></label>
         <input class="form-control custom--style" id="zip" name="zip" type="text" value="<?php echo e(old('zip')); ?>" placeholder="Post Code" title="Post code is required" required>
         </div>
      </div>
              <div class="col-sm-12 ">
                                  <div class="form-group" >
                                 <label for="address" class="billing-label"><?php echo app('translator')->get('Address'); ?></label>
                                 <input class="form-control custom--style" name="address" id="address"  placeholder="Address" title="Address is required" required>
                                 </div>
                              </div>
                                              
    </div>
     <div class="row">            
                <div class="col-sm-12">
                    <div class="form-group mb0">
                    <label class="custom_checkbox" for="is_same_billing"><input type="checkbox" checked="" name="is_same_billing" value="1" id="is_same_billing"> Use same address for shipping address                          
                    </label>
                   </div>
                </div>
     </div>
     <div class="cart-form-billing-address" style="display: none;">
                
           <div class="row">
      <div class="col-sm-12">
        <h3 class="card-title"><?php echo app('translator')->get('Shipping Address'); ?></h3>
        <div class="border-bottom"></div>
      </div>
</div>       
                <div class="row">

                              <div class="col-sm-6 ">
                                  <div class="form-group" >
                                 <label for="billing_first_name" class="billing-label"><?php echo app('translator')->get('First Name'); ?></label>
                                 <input class="form-control custom--style"  type="text" name="billing_first_name"  placeholder="First Name" title="First name is required" >
                                 </div>
                              </div>
                              <div class="col-sm-6 ">
                                  <div class="form-group" >
                                 <label for="billing_last_name" class="billing-label"><?php echo app('translator')->get('Last Name'); ?></label>
                                 <input class="form-control custom--style"  name="billing_last_name" type="text"  placeholder="Last Name" >
                             </div>
                              </div>
                           </div>
                           <div class="row">
                              <div class="col-sm-6 ">
                                  <div class="form-group" >
                                 <label for="billing_email" class="billing-label"><?php echo app('translator')->get('Email'); ?></label>
                                 <input class="form-control custom--style"  name="billing_email" type="text"  placeholder="Email " title="Email is required" >
                                 </div>
                              </div>
                              <div class="col-sm-6 ">
                                  <div class="form-group" >
                                 <label for="billing_mobile" class="billing-label"><?php echo app('translator')->get('Mobile'); ?></label>
                                 <input class="form-control custom--style "  name="billing_mobile" maxlength="10" type="text" placeholder="Mobile No." title="Mobile no. is required" >
                                
                                 </div>
                              </div>
                              <div class="col-sm-6 ">
                                  <div class="form-group" >
                                     <label for="country-dropdown2" class="billing-label"><?php echo app('translator')->get('Country'); ?></label>
                                     <div class="billing-select">
                                        <select name="billing_country" id="country-dropdown2" class="select-bar select2"  title="Country is required">
                                            <option value=""> Select country</option>
                                        <?php $__currentLoopData = getCountry(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $country): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($country->id); ?>" <?php if($country->iso=='IN'): ?> selected3 <?php endif; ?>> <?php echo e($country->name); ?> </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </select>
                                        <label for="country-dropdown2" generated="true" class="error"></label>
                                     </div>
                                 </div>
                              </div>
                              <div class="col-sm-6 ">
                                  <div class="form-group" >
                                     <label for="billing_state" class="billing-label"><?php echo app('translator')->get('State'); ?></label>
                                     <select class="form-control select2" id="state-dropdown2"  name="billing_state"  title="State is required">
                                        <?php if(!empty(auth()->user()->address->state)): ?>
                                        <option value="<?php echo e(auth()->user()->address->state); ?>" ><?php echo e(getS(auth()->user()->address->state)->name); ?></option>
                                        <?php endif; ?>
                                     </select>
                                      <label for="state-dropdown2" generated="true" class="error"></label>
                                </div>
                              </div>
                              <div class="col-sm-6 ">
                                  <div class="form-group" >
                                 <label for="billing_city" class="billing-label"><?php echo app('translator')->get('City'); ?></label>
                                 <input class="form-control custom--style" name="billing_city" type="text"  placeholder="City" title="City is required">
                                  </div>
                              </div>
                              <div class="col-sm-6 ">
                                  <div class="form-group" >
                                 <label for="billing_zip" class="billing-label"><?php echo app('translator')->get('Zip/Post Code'); ?></label>
                                 <input class="form-control custom--style"  name="billing_zip" type="text" placeholder="Post Code" title="Post code is required" >
                                 </div>
                              </div>
                              <div class="col-sm-12 ">
                                <div class="form-group" >
                                 <label for="billing_address" class="billing-label"><?php echo app('translator')->get('Address'); ?></label>
                                 <input class="form-control custom--style" name="billing_address"   placeholder="Address" title="Shipping address is required">
                                 </div>
                              </div>
                              
                             
                           </div>
            </div>



  <div class="row m-t-20">
    
      <div class="col-sm-6">  
          <div class="form-group " >
            <label for="password" class="txtlbl">Email <span class="text-danger">*</span></label>
                <input type="email" class="form-control   <?php echo e($errors->has('email') ? ' is-invalid' : ''); ?>" name="email" value="<?php echo e(old('email')); ?>"    autocomplete="off" placeholder="Email"  title="Email is required" required>
                <span id="res_otp"></span>
                 <?php if($errors->has('email')): ?>
                    <span class="invalid-feedback">
                        <small><?php echo e($errors->first('email')); ?></small>
                    </span>
               <?php endif; ?>
           </div>
        </div>
        <div class="col-sm-6">
           <div class="row">
                   <div class="col-sm-3 pr-2">
                      <label for="country_code" class="txtlbl">&nbsp;
<span class="text-danger"></span></label>
                      <select name="country_code"  class="form-control country select2"  >
                         <option value="">Select Code</option>
                      <?php $__currentLoopData = getCountry(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $country): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                      <option value="<?php echo e($country->phonecode); ?>"  <?php if($country->iso=='IN'): ?> selected <?php endif; ?>>+ <?php echo e($country->phonecode); ?> </option>
                      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                      </select>  
                      <?php if($errors->has('country')): ?>
                      <span class="invalid-feedback">
                      <small><?php echo e($errors->first('country')); ?></small>
                      </span>
                      <?php endif; ?>
                   </div>
                   <div class="col-sm-9 pl-2">
                      <label for="phone_no" class="txtlbl">Mobile <span class="text-danger">*</span></label>
                     <input type="text" class="form-control  <?php echo e($errors->has('phone_no') ? ' is-invalid' : ''); ?> verifyPhoneno" name="phone_no" maxlength="10" value="<?php echo e(old('phone_no')); ?>"  autofocus  autocomplete="off" placeholder="Mobile No"  title="Mobile no. is required" required>
                  <span id="invalid_no"></span>
                    <?php if($errors->has('phone_no')): ?>
                          <span class="invalid-feedback">
                              <small><?php echo e($errors->first('phone_no')); ?></small>
                          </span>
                     <?php endif; ?>
                   </div>
                </div>
           
            </div>


        <div class="col-sm-6">  
          <div class="form-group " >
            <label for="password" class="txtlbl">Password <span class="text-danger">*</span></label>
              <div class="input-group mb-3">
                <div class="input-group-append">
                                <span class="input-group-text" id="basic-addon2"><i class=" fa fa-eye pshow"></i></span>
                              </div>
                              <input type="password" class="form-control pass"  id="password"  name="password" placeholder="Password" required title="Password is required">
                            </div>
                            <label for="password" generated="true" class="error"></label>
                               <?php if($errors->has('password')): ?>
                                    <span class="invalid-feedback">
                                        <small><?php echo e($errors->first('password')); ?></small>
                                    </span>
                                <?php endif; ?>
              <span id="password" class="text-danger"></span>
           </div>
        </div> 
         <div class="col-sm-6">  
          <div class="form-group " >
            <label for="password" class="txtlbl">Confirm Password <span class="text-danger">*</span></label>
               <div class="input-group mb-3">
                <div class="input-group-append">
                                <span class="input-group-text" id="basic-addon2"><i class=" fa fa-eye pshow"></i></span>
                              </div>
                              <input type="password" class="form-control cpass"  id="cpassword"  name="password_confirmation" placeholder="Confirm Password"  required title="Confirm password is required">
                  </div>
                    <label for="cpassword" generated="true" class="error"></label>
                               <?php if($errors->has('password_confirmation')): ?>
                                    <span class="invalid-feedback">
                                        <small><?php echo e($errors->first('password_confirmation')); ?></small>
                                    </span>
                                <?php endif; ?>
           </div>
        </div>
    </div>           

    
 <div class="row">
      <div class="col-sm-12">
        <h3 class="card-title">Package Details</h3>
        <div class="border-bottom"></div>
      </div>
</div>
 <div class="row">
                      <div class="col-sm-4">
                      <div class="form-group" >
                        <label for="investment_amount" class="txtlbl">Package <span class="text-danger">*</span></label>
                          <select name="package_id" class="form-control" required title="Please select package">
                                            <option value=""> Select Package</option>
                                        <?php $__currentLoopData = $packs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pack): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($pack->id); ?>" > <?php echo e($pack->title); ?>  (PV-<?php echo e($pack->pv); ?>) </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </select>
                               <?php if($errors->has('package_id')): ?>
                              <span class="invalid-feedback">
                                  <small><?php echo e($errors->first('package_id')); ?></small>
                              </span>
                         <?php endif; ?>
                        </div>
                         <p class="p1status text-danger"></p> 
                      </div>
                      
                      
                        
                       <div class="col-sm-4">  
                       <div class="form-group">
                      <label>Payment Method</label>
                      <select class="form-control form-select gateChange" required="" name="payment_method" title="Payment method required">
                        <option value="">Select Method</option>
                         <option value="1">Transaction Pin</option>
                           <option value="2">Pay Online</option> 
                         <!-- <option value="3">Cash On Delivery</option> -->
                         <option value="4">Cash Wallet</option>
                        
                      </select>
                      <p class="pay_hint text-info"></p>

                        <?php if($errors->has('payment_method')): ?>
                                  <span class="invalid-feedback">
                                      <small><?php echo e($errors->first('payment_method')); ?></small>
                                  </span>
                             <?php endif; ?>

                       </div>    
                       
                      </div>  
                    <div class="col-sm-4">  
                      <div class="form-group pin_div" style="display:none">
                      <label>Transaction Pin</label>
                       <input type="text" name="transaction_pin" class="form-control" placeholder="Transaction Pin" value="" title="Transaction pin required">
                       <br>
                       <i class="text-danger"><b>Note:</b> Please enter selected package unused pin only</i>
                    </div> 
                    </div> 
   
 </div> 
                   
   <div class="row">
        <div class="col-sm-12">  
              
              <div class="form-group text-center">               
              <input type="hidden" name="parent_id" value="<?php echo e($parent_id); ?>">
                <input type="hidden" name="shipping_method" value="1">
              <button type="submit" class="btn btn-primary btn-lg btn4 " id="formvalidate" data-form="register"> Register Now</button>
              </div>
           <div id="error" class="text-danger"></div>
        </div>
   </div>
  </form>
<?php else: ?>
            <br>
               <div class="text-danger">
                    <?php echo general()->registration_message; ?>

                </div>
<?php endif; ?>
       </div>
     </div>
   </div>
 </div>
</section>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('scripts'); ?>
    
<script>


$(document).on('change','.gateChange',function(){
      var pay_id=$(this).val();
      if(pay_id==1)
      {
        $('.pay_hint').html("<span class='small'>By using selected package unused pin you can complete your purchase securely.</span>");
         $("input[name=transaction_pin").attr('required',true);
        $('.pin_div').show();

      }
      else if(pay_id==2){
        $('.pay_hint').html("<span class='small'>You will be redirected to  website  complete your purchase securely.</span>");
         $("input[name=transaction_pin").removeAttr('required');
        $('.pin_div').hide();
      }
       else if(pay_id==3){
        $('.pay_hint').html("<span class='small'>Pay with cash when your order is delivered.</span>");
         $("input[name=transaction_pin").removeAttr('required');
        $('.pin_div').hide();
      }
       else if(pay_id==4){
        $('.pay_hint').html("<span class='small'>By using cash wallet pv balance you can complete your purchase securely.</span>");
         $("input[name=transaction_pin").removeAttr('required');
        $('.pin_div').hide();
      }else{
         $('.pay_hint').html('');
          $("input[name=transaction_pin").removeAttr('required');
        $('.pin_div').hide();
      }



});  
   $(document).ready(function () {
   $("#is_same_billing").change(function () {
      if ($(this).is(":checked")) {

        $("input[name=billing_first_name").removeAttr('required');
        $("input[name=billing_email").removeAttr('required');
        $("input[name=billing_mobile").removeAttr('required');
        $("input[select=billing_country").removeAttr('required');
        $("input[select=billing_state").removeAttr('required');
        $("input[name=billing_city").removeAttr('required');
        $("input[name=billing_zip").removeAttr('required');
        $("input[name=billing_address").removeAttr('required');
        $(".cart-form-billing-address").hide();
      } else {
        $("input[name=billing_first_name").attr('required',true);
        $("input[name=billing_email").attr('required',true);
        $("input[name=billing_mobile").attr('required',true);
        $("input[select=billing_country").attr('required',true);
        $("input[select=billing_state").attr('required',true);
        $("input[name=billing_city").attr('required',true);
        $("input[name=billing_zip").attr('required',true);
        $("input[name=billing_address").attr('required',true);
         $(".cart-form-billing-address").show();
      }
   })
});


$(document).ready(function () {
 $('#country-dropdown').on('change', function () {
                var idCountry = this.value;
                $("#state-dropdown").html('');
                $.ajax({
                    url: "<?php echo e(url('fetch-state')); ?>",
                    type: "POST",
                    data: {
                        country_id: idCountry,
                        _token: '<?php echo e(csrf_token()); ?>'
                    },
                    dataType: 'json',
                      success: function (res) {
                        $('#state-dropdown').html('<option value="">-- Select State --</option>');
                        $.each(res.state, function (key, value) {
                            $("#state-dropdown").append('<option value="' + value
                                .id  + '">' + value.name + '</option>');
                        });
                    }
                });
            });


 $('#country-dropdown2').on('change', function () {
                var idCountry = this.value;
                $("#state-dropdown2").html('');
                $.ajax({
                    url: "<?php echo e(url('fetch-state')); ?>",
                    type: "POST",
                    data: {
                        country_id: idCountry,
                        _token: '<?php echo e(csrf_token()); ?>'
                    },
                    dataType: 'json',
                      success: function (res) {
                        $('#state-dropdown2').html('<option value="">-- Select State --</option>');
                        $.each(res.state, function (key, value) {
                            $("#state-dropdown2").append('<option value="' + value
                                .id  + '">' + value.name + '</option>');
                        });
                    }
                });
            });



      $('#state-dropdownb').on('change', function () {
                var idState = this.value;
                $("#city-dropdown").html('');
                $.ajax({
                    url: "<?php echo e(url('fetch-citys')); ?>",
                    type: "POST",
                    data: {
                        state_id: idState,
                        _token: '<?php echo e(csrf_token()); ?>'
                    },
                    dataType: 'json',
                      success: function (res) {
                        $('#city-dropdown').html('<option value="">-- Select District --</option>');
                        $.each(res.cities, function (key, value) {
                            $("#city-dropdown").append('<option value="' + value
                                .id  + '">' + value.name + '</option>');
                        });
                    }
                });
            });
    });



 $(document).on('input','#epin',function() {
    var pin = $('#epin').val();
    
    var token = "<?php echo e(csrf_token()); ?>";
    $.ajax({
      type: "POST",
      url:"<?php echo e(route('check.pin')); ?>",
      data:{
        'pin_code': pin ,
        'type': 'package' ,
        '_token' : token
      },
      success:function(data){
        $(".upin").html(data);
      }
    });
  });

    $(document).on('change','.verifyPhoneno44',function (e) {
    e.preventDefault();
    if($("input[name=phone_no]").val() !=''){
        var token = "<?php echo e(csrf_token()); ?>";
        $.ajax({
            type: "POST",
            url:"<?php echo e(route('verify.phone.no')); ?>",
            data:{
                'phone_no': $("input[name=phone_no]").val(),
                '_token' : token
            },
            success:function(data){
                    $("#invalid_no").html(data);
            }
        });
    }
});

 $(".pshow").on('click', function(event) {
                 event.preventDefault();
                 if($('.pass').attr("type") == "text"){
                     $('.cpass').attr('type', 'password');
                     $('.pass').attr('type', 'password');
                     $('.pshow').addClass( "fa-eye-slash" );
                     $('.pshow').removeClass( "fa-eye" );
                 }else if($('.pass').attr("type") == "password"){
                     $('.pass').attr('type', 'text');
                     $('.cpass').attr('type', 'text');
                     $('.pshow').removeClass( "fa-eye-slash" );
                     $('.pshow').addClass( "fa-eye" );
                 }
             });

 
// $(document).ready(function(){
//   if($("input[name=username]").val() !=''){
//     var token = "<?php echo e(csrf_token()); ?>";
//     $.ajax({
//         type: "POST",
//         url:"<?php echo e(route('verify.username')); ?>",
//         data:{
//             'username': $("input[name=username]").val(),
//             '_token' : token
//         },
//         success:function(data){
//           if(data!=''){
//             toastr.error("Account Already Registered");
//             return;
//           }
//         }
//     });
//   }
// });

$(document).on('keyup','#referral_id',function() {
    var ref_id = $('#referral_id').val();
    var token = "<?php echo e(csrf_token()); ?>";
     var postion = $('#position').val();
     $('input[name=sponsor_name]').val('');
    $.ajax({
        type: "POST",
        url:"<?php echo e(route('get.user.ref.id')); ?>",
        data:{
            'ref_id': ref_id ,
            '_token' : token
        },
        success:function(data){
            $("#ref").html(data);
           var resp=JSON.parse(data);
          if(resp.valid==1){ 
                $('input[name=sponsor_name]').val(resp.uname);
               $('#ref').html("<span class='text-success'>"+resp.uname+"</span>");
           }else{ 
              $('#ref').html(resp.msg);
           }
            
        }
    });
});


    function updateHand() {
        var pos = $('#position').val();
        var referrer_id = $('#referral_id').val();
        var token = "<?php echo e(csrf_token()); ?>";
        $.ajax({
            type: "POST",
            url:"<?php echo e(route('get.user.position')); ?>",
            data:{
                'pos': pos ,
                'referrer_id': referrer_id ,
                '_token' : token
            },
            success:function(data){
                $("#ref_pos").html(data);
            }
        });
    }

         
 
$("#register").submit(function(e){    
    e.preventDefault();  
    $elm=$(".btn4");
    $elm.hide();
    $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');
    $form=$(this);
    var formData = new FormData(this);
    $.ajax({
      type: 'POST',
      url: "<?php echo e(route('create.new.account')); ?>",
      data:formData,
      cache:false,
      contentType: false,
      processData: false,
      success: function(resp) {
        resp=JSON.parse(resp);
        if(resp.valid==1){
          redirect_notify(resp.msg,"Please wait a moment..",resp.url,"success");
        }

        else{
            $('#error').html(resp.msg);
          notify(resp.msg,"error");
        }
        $(".submit-loading").remove();
        $elm.show();
        return false;
      },
       error: function (xhr) {
              $(".submit-loading").remove();
              $elm.show();
              // $('.error-msg').show();
               $('#error').html('');
               $('#password').html('');
               $('.error').html('');
              $.each(xhr.responseJSON.errors, function(key,value) {
                if(key=='password2')
                {
                 $('#password').html("<br><span class='error text-danger'>"+value+"</span>");
                }
                else if(key=='country' || key=='state')
                {
                 $('select[name='+key+']').after("<span class='error text-danger'>"+value+"</span>");
                }
                else{
              $('input[name='+key+']').after("<span class='error text-danger'>"+value+"</span>");
                }
            });
           },
    });
  });
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.user.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/dsvinfos/public_html/the_era/resources/views/manage/user/network/add_user.blade.php ENDPATH**/ ?>