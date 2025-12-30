

<?php $__env->startSection('title'); ?>
    | <?php echo e($page_title); ?>

<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>


   
        <section class="section">
          <ul class="breadcrumb breadcrumb-style ">
            <li class="breadcrumb-item">
              <h4 class="page-title m-b-0"><?php echo e($page_title); ?></h4>
            </li>
         
            <li class="breadcrumb-item">
              <a href="">
                <i data-feather="home"></i></a>
            </li>
            
          </ul>
          <div class="section-body">
            
            <div class="row">
              <div class="col-12">
                <div class="card">
                  <div class="card-header">
                    <h4> Tickets</h4>
                    <div class="card-header-form">
                         <a href="<?php echo e(route('add.new.ticket')); ?>" class="btn btn-xs btn-primary pull-right tn" ><i class="fa fa-plus"></i> Add New Ticket</a>
                     <!--  <form>
                        <div class="input-group">
                          <input type="text" class="form-control" placeholder="Search">
                          <div class="input-group-btn">
                            <button class="btn btn-primary"><i class="fas fa-search"></i></button>
                          </div>
                        </div>
                      </form> -->
                    </div>
                  </div>
                   <div class="card-body p-2">
                    <div class="table-responsive">
                      <table class="table table-bordered  table-striped1" id="example">
                        <thead>
                        <tr>
                        <th> Ticket Id </th>
                        <th> Subject </th>
                        <th> Raised Time </th>
                        <th> Status </th>
                        <th> Action </th>
                        </tr>
                        </thead>
                        <tbody class="package_list">
                        <?php if($tickets->count()>0): ?>
                                 <?php
                                   $i=1;
                                 ?>
                                <?php $__currentLoopData = $tickets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td><?php echo e($data->ticket); ?></td>
                                    <td><b><?php echo e($data->subject); ?></b></td>
                                    <td><?php echo e(new_date($data->created_at)); ?></td>
                                    <td>
                                       
                                        <?php if($data->status == 1): ?>
                                        <div class="badge btn-warning"> Opened</div>
                                        <?php elseif($data->status == 2): ?>
                                        <span class="badge badge-success">  Answered </span>
                                        <?php elseif($data->status == 3): ?>
                                        <span class="badge badge-info"> Customer Reply </span>
                                        <?php elseif($data->status == 9): ?>
                                        <span class="badge badge-danger ">  Closed </span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a class="btn btn-primary btn-sm" href="<?php echo e(route('ticket.customer.reply', $data->ticket )); ?>"><b>View</b></a>
                                    </td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                <?php endif; ?>
                        </tbody>
                         
                      </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>
           
          </div>
        </section>
       

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.user.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/dsvinfos/public_html/the_era/resources/views/manage/user/support/index.blade.php ENDPATH**/ ?>