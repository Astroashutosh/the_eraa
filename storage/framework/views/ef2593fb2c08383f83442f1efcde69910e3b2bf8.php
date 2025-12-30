
<?php $__env->startSection('title'); ?>
    | <?php echo e($page_title); ?>

<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>

<section class="section">
          <ul class="breadcrumb breadcrumb-style ">
            <li class="breadcrumb-item">
              <h4 class="page-title m-b-0">Tickets</h4>
            </li>
            
          </ul>
          <div class="section-body">
            <div class="row">
              <div class="col-12 col-md-12 col-lg-12">
                <div class="card">
                  <div class="card-header">
                    <h4>Add New Ticket</h4>
                  </div>
                  <div class="card-body">
            <form class="form-horizontal" method="POST" action="<?php echo e(route('ticket.store')); ?>" enctype="multipart/form-data" >
        <?php echo e(csrf_field()); ?>

                    <div class="form-group">
                      <label>Subject Name<span class="text-danger">*</span>:</label>
                    <input type="text"  value="<?php echo e(old('subject')); ?>"  class="form-control " required name="subject" placeholder="Subject" >
                    <?php if($errors->has('subject')): ?>
                        <span class="help-block text-danger">
                                <strong><?php echo e($errors->first('subject')); ?></strong>
                            </span>
                    <?php endif; ?>
                    </div>  
                     <div class="form-group">
                      <label>Message<span class="text-danger">*</span>:</label>
                        <textarea class="form-control" name="message" rows="10"></textarea>
                        <i>Message should be max 200 characters</i>
                        <?php if($errors->has('message')): ?>
                        <br>
                            <span class="help-block text-danger">
                                <strong><?php echo e($errors->first('message')); ?></strong>
                            </span>
                        <?php endif; ?>
                    </div>
                      <div class="form-group">
                <div class="row clearfix">
                   <div class="col-sm-6">
                        <label>Attachment</label>                     
                          <input type="file" name="gallary[]"  class="form-control " accept="image/*"    />
                        <div class="gallary_photos" style="margin-bottom: 5px;"></div>
                         
                  </div>
                   <div class="col-sm-6">

                    <br>
                    <a class="btn btn-xs btn-primary pull-left addphotos"><i class="fa fa-plus"></i>Add more attachments</a>
                  </div>
             </div>
         </div>
                        <div class="form-group text-center">
                     <button type="submit" class="btn btn-primary btn-lg "> Post</button>
                      </div>
                    
                  </form>   
                  </div>
                </div>
               
                
              </div>
              
            </div>
          </div>
        </section>



<?php $__env->stopSection(); ?>
<?php $__env->startSection('scripts'); ?>


<script type="text/javascript">
$(document).on('click','.remove_gallary_img',function () {
    $(this).closest(".removeGal").remove();
});

var i=1;
$(".addphotos").click(function () {
   $(".gallary_photos").append('<div class=" removeGal" style="padding:0px;">'+
       '<div class="row">'+
        '<div class="col-sm-10">'+
        '<label>&nbsp;</label>'+
        '<input type="file" class="form-control" required name="gallary[]" accept="image/*">'+
        '</div>'+
        '<div class="col-sm-2" style="padding-top:23px;">'+
        '<label>&nbsp;</label>'+
        '<span class="btn btn-xs btn-danger remove_gallary_img"><i class="fa fa-minus"></i></span>'+
        '</div>'+
        '</div>'+
        '</div>');
   i++;
});
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.user.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/dsvinfos/public_html/the_era/resources/views/manage/user/support/add_ticket.blade.php ENDPATH**/ ?>