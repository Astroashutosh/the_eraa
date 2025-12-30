

<?php $__env->startSection('title'); ?>

    | Unauthorize Access

<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

<style>
  .section_breadcrumb {
    padding: 0px 0 88px!important;
  }

.banner_text{

  display: none!important;

}
.bg_navy_blue_dark1{
  height: 100px;
  padding: 0px 0px;
}
.contact_box {
    padding: 65px 50px !important;
}
.input-group-append{
  border-bottom: 1px solid #bdbcfb;
}
</style>

    <div id="banner_bg_effect" class="banner_effect"></div>


<!-- START SECTION CONTACT -->

<section id="contact" class="section_bg" style="height: 100%">

    <div class="container">

        <div class="row justify-content-center">

            

            <div class="col-lg-8 col-md-12 pl-0 res_md_pl_15">

                <div class="bg_navy_blue_dark contact_box animation" data-animation="fadeInRight" data-animation-delay="0.1s">

                    
                    <div>
                        

                        <div class="alert alert-warning" role="alert">

                          You do not have permission to access for this page

                        </div> 

                   
                      
                    </div>

                 

                         

                            

                            <div class="form-group col-md-12 text-center animation" data-animation="fadeInUp" data-animation-delay="0.8s">
                               <?php if(Auth::check()): ?>

                                 <?php if(Auth::user()->type=='admin'): ?>

                                   
                                    <a href="<?php echo e(url('admin/home')); ?>" class="btn cmn-btn btn-sm  btn-radius" style="color:#00e3e8">Go to Dashboard</a>

                                 <?php elseif(Auth::user()->type=='user'): ?>

                                  <a href="<?php echo e(url('/home')); ?>" class="btn cmn-btn btn-sm   btn-radius" style="color:#00e3e8">Go to Dashboard</a> 

                                 <?php endif; ?>

                          
                              <?php endif; ?>
                            </div>

                            <div class="form-group col-md-12 text-center animation" data-animation="fadeInUp" data-animation-delay="0.9s">

                            <!--   <a class="forgot_pass" href="<?php echo e(url('password/reset')); ?>">Forgot Password?</a> -->

                            </div>

                     
                </div>

            </div>



        </div>
        <div class="text-center mt-2">

                </div>

    </div>

</section>

<!-- END SECTION CONTACT --> 


<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.front.auth_app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/dsvinfos/public_html/the_era/resources/views/errors/check-permission.blade.php ENDPATH**/ ?>