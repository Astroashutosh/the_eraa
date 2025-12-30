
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
                    <h4> #<?php echo e($ticket_object->ticket); ?> - <?php echo e($ticket_object->subject); ?>   </h4>

                    <div class="card-header-form">
                        
                     <div class="pull-right">
                                <?php if($ticket_object->status == 1): ?>
                                    <button class="btn btn-warning btn-sm"> Opened</button>
                                <?php elseif($ticket_object->status == 2): ?>
                                    <button type="button" class="btn btn-success btn-sm ">  Answered </button>
                                <?php elseif($ticket_object->status == 3): ?>
                                    <button type="button" class="btn btn-info btn-sm "> Customer Reply </button>
                                <?php elseif($ticket_object->status == 9): ?>
                                    <button type="button" class="btn btn-danger btn-sm ">  Closed </button>
                                <?php endif; ?>
                                <?php if($ticket_object->status != 9): ?>
                                <a href="<?php echo e(route('ticket.close', $ticket_object->ticket)); ?>" class="btn btn-danger  make-close-support btn-sm" >Click To Make Close</a>
                                 <?php endif; ?>
                            </div>
                    </div>
                  </div>
                  <div class="card-body">
                    <div class="row">
              <div class="col-12">
                <div class="activities">
                 
                 
                     <?php $__currentLoopData = $ticket_data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                        <?php if($data->type == 1): ?>
                     <div class="activity">
                    <div class="activity-icon bg-primary text-white">
                      <i class="fas fa-user"></i>
                    </div>
                    <div class="activity-detail">
                      <div class="mb-2">
                        <span class="text-job"><span style="color: #0e76a8"><?php echo e(Auth::user()->first_name); ?></span> , <small><?php echo e(\Carbon\Carbon::parse($data->updated_at)->format('F dS, Y - h:i A')); ?></small></span>
                       <!--  <span class="bullet"></span> -->
                        <!-- <a class="text-job" href="#">View</a> -->
                        
                      </div>
                      <p><?php echo $data->comment; ?></p>
                       <?php if(!empty($data->files)): ?>
                   
                          <?php $__currentLoopData = json_decode($data->files); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $gal): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                         
                                 <img src="<?php echo e(asset('public/uploads/support/'.$gal)); ?>" class="img img-thumbnail" style="width: 100px;height: 100px">
                            
                           <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        
                        <?php endif; ?>
                    </div>
                  </div>

                  <?php else: ?>
                    <div class="activity">
                    <div class="activity-icon bg-success text-white">
                      <i class="fas fa-sign-out-alt"></i>
                    </div>
                    <div class="activity-detail">
                      <div class="mb-2">
                        <span class="text-job"><span style="color: #0e76a8"><?php echo e($general->web_title); ?></span> , <small><?php echo e(\Carbon\Carbon::parse($data->updated_at)->format('F dS, Y - h:i A')); ?></small></span>
                       <!--  <span class="bullet"></span> -->
                        <!-- <a class="text-job" href="#">View</a> -->
                        
                      </div>
                      <p><?php echo $data->comment; ?></p>
                       <?php if(!empty($data->files)): ?>
                   
                          <?php $__currentLoopData = json_decode($data->files); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $gal): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                         
                                 <img src="<?php echo e(asset('public/uploads/support/'.$gal)); ?>" class="img img-thumbnail" style="width: 100px;height: 100px">
                            
                           <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        
                        <?php endif; ?>
                    </div>
                  </div>

                  <?php endif; ?>
                   <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                  
                 
                </div>
              </div>
            </div>
             <form method="POST" class="form-horizontal" action="<?php echo e(route('store.customer.reply', $ticket_object->ticket)); ?>" accept-charset="UTF-8" enctype="multipart/form-data"    >
                  <?php echo e(csrf_field()); ?>

                <?php if($ticket_object->status != 9): ?>
                  <div class="form-group <?php echo e($errors->has('comment') ? ' has-error' : ''); ?>">
                                      

                       
                     <div class="form-group">
                      <label>Reply<span class="text-danger">*</span>:</label>
                        <textarea class="form-control" name="comment" rows="10"></textarea>
                        <?php if($errors->has('comment')): ?>
                            <span class="help-block">
                                <strong><?php echo e($errors->first('comment')); ?></strong>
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
                    <?php endif; ?>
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
<?php echo $__env->make('layouts.user.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/dsvinfos/public_html/the_era/resources/views/manage/user/support/view_reply.blade.php ENDPATH**/ ?>