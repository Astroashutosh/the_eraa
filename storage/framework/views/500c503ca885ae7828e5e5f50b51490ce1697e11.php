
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
                                <li class="breadcrumb-item active" aria-current="page">Packages List</li>
                            </ol>
                        </nav>
                    </div>
                </div>
                
            </div>
        </div>

        <!-- Main content -->
        <section class="content">
          <div class="row">
              
            

          

            <div class="col-12">

            
              <div class="box">
                <div class="box-header with-border">
                  <div class='row'>

                  <div class='col-md-10'>
                  <h3 class="box-title"> Packages  </h3>
                  </div>
                  
                  </div>

                   
                  <h6 class="box-subtitle"> </h6>

                </div>
                <!-- /.box-header -->
                <div class="box-body">
                    <div class="table-responsive">

                      
                    
                      <table id="example" class="table table-bordered table-hover display nowrap margin-top-10 w-p100">
                        <thead>
                             <tr>                                  
                                     <th>Packages </th>
                                     
                                     <th>Price (<?php echo e(general()->symbol); ?>)</th>  
                                       <th> Capping</th> 
                                    <th>Referral bonus</th> 
                                    <th>Level bonus</th>   
                                     <!-- <th>Pairing Bonus PV</th>   -->
                                     <!-- <th> Level gap bonus</th>  
                                     <th> Matching bonus</th>   -->
                                  
                                    <th>Status</th>                                
                                    <th>Actions </th>
                              </tr>
                        </thead>
                        <tbody>
                              <?php if($packages->count()>0): ?>
                                 <?php
                                   $i=1;
                                 ?>
                                <?php $__currentLoopData = $packages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pack): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                              
                                 <tr>
                                     
                                     <td class="w-150">
                                        <img src="<?php echo e(asset('public/uploads/package/'.$pack->image)); ?>" style="width: 50px;">
                                        <br>
                                        <?php echo e($pack->title); ?></td>    
                                        <td><?php echo e(general()->symbol); ?><?php echo e(($pack->price)); ?> </td>                              
                                   <td>
                                  <?php echo e(general()->symbol); ?><?php echo e($pack->capping); ?>

                                      </td>
                                    
                                     <td><?php echo e(general()->symbol); ?><?php echo e($pack->referral_bonus); ?></td>
                                      <td><?php echo e(general()->symbol); ?><?php echo e($pack->level_bonus); ?></td>
      
                                      <td>
                                          <?php if($pack->status==1): ?>
                                          <span class="badge badge-pill badge-success">Enabled</span>
                                          <?php else: ?>
                                            <span class="badge badge-pill badge-danger">Disabled</span>
                                          <?php endif; ?>
                                      </td>
                                      <td class="text-center">
                                              <a href="<?php echo e(url('admin/edit-package/'.$pack->id)); ?>" class="btn btn-primary btn-xs ">
                                             edit
                                         </a>
                                       
                                       
                                        </td>
                                     
                                 </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                <?php endif; ?>
                                     
                              
                           
                            
                        </tbody>                  
                      
                    </table>
                 
                    </div>              
                </div>
                <!-- /.box-body -->
              </div>
              <!-- /.box -->          
            </div>
            <!-- /.col -->
          </div>
          <!-- /.row -->
        </section>
        <!-- /.content -->
      


<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.admin.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/dsvinfos/public_html/the_era/resources/views/manage/admin/package/index.blade.php ENDPATH**/ ?>