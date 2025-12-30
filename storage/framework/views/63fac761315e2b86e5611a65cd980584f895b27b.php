
<?php $__env->startSection('title'); ?>
    | <?php echo e($page_title); ?>

<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>

                 <style>
.slider-row {
    display: flex;
    align-items: center;
    gap: 10px;
    width: 100%;
}

.slider-num {
    color: #ffa800;
    font-weight: 600;
    min-width: 25px;
    text-align: center;
    font-size: 16px;
}

/* Default track (empty part) */
.slider {
    -webkit-appearance: none;
    width: 100%;
    height: 6px;
    border-radius: 10px;
    background: #ffa800;
    outline: none;
}

/* handle */
.slider::-webkit-slider-thumb {
    -webkit-appearance: none;
    height: 20px;
    width: 12px;
    border-radius: 6px;
    background: #ffa800;
    cursor: pointer;
}
</style>
<!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="me-auto">
                    <h4 class="page-title"><?php echo e($page_title); ?></h4>
                    <div class="d-inline-block align-items-center">
                        <nav>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="<?php echo e(url('admin/home')); ?>"><i class="mdi mdi-home-outline"></i></a></li>
                                <li class="breadcrumb-item active" aria-current="page">Game Setting</li>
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
                  <h3 class="box-title">Minimum Profit Margin </h3> 
                  <h6 class="box-subtitle"></h6>
                </div>
                <!-- /.box-header -->
                <div class="box-body">
          <form action="update_game_profit_margin" method="post">

<?php echo csrf_field(); ?>


<div class="slider-row">
  
  
    <span id="minVal" class="slider-num">0</span>

    <input type="range" name="minimum_game_profit_margin" min="0" max="100" value="<?php echo e($general->minimum_game_profit_margin); ?>" id="range4" class="slider">

    <span class="slider-num">100%</span>
</div>


            <div class="d-flex justify-content-center my-4">
              
             <button type="submit" class="btn btn-success " >Update</button>
            </div>
                  </form>
   

             </div>
                  </div>
               </div>
                  </div>
                  

          
          <div class="row">
            <div class="col-12">
              <div class="box">
                <div class="box-header with-border">
                  <h3 class="box-title"> Multiplier Setting</h3> 
                  <h6 class="box-subtitle"></h6>
                </div>
                <!-- /.box-header -->
                <div class="box-body">
                  <div class="row">
                    <div class="col-12">
                       <?php if(session('error')): ?> 
                        <div class="alert alert-danger">
                            <?php echo e(session('error')); ?>

                        </div>
                    <?php endif; ?>
                        <?php if(session('success')): ?>
                            <div class="alert alert-success">
                                <?php echo e(session('success')); ?>

                            </div>
                        <?php endif; ?>
                       <?php if($errors->any()): ?>
                        <div class="alert alert-danger alert-dismissible">
                          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button> 
                          <ul>
                          <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $err): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                             <li><?php echo e($err); ?>.</li>
                          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                         </ul>
                        </div>               
                          <?php endif; ?>
                    </div>
                  </div>
                    <div class="table-responsive">
                      <table id="example_no" class="table table-bordered table-hover display nowrap margin-top-10 w-p100">
                        <thead>
                             <tr>                                  
                                    <th>Sr.no.</th>

                                    <th>Mines</th>
                                   
                                    <th>Profit (multiplier) </th>
                     
                                    <th>Action </th>
                                </tr>
                        </thead>
                        <tbody>
                                <?php if($game_setting->count()>0): ?>
                                 <?php
                                   $i=1;
                                 ?>
                                <?php $__currentLoopData = $game_setting; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $game): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                 <tr>                                    
                                     <td><?php echo e($i++); ?></td>  
                                                                     
                                     <td><?php echo e($game->mines); ?></td>  
                                    
                                     <td><?php echo e($game->profit); ?></td>
                                   
                                      <td>
                                          <a href="javascript:void(0)" class="badge badge-pill badge-success"  data-bs-toggle="modal" data-bs-target="#game_<?php echo e($game->id); ?>">Edit</a her="javascript:void(0)">
    <div id="game_<?php echo e($game->id); ?>" class="modal center-modals fade" tabindex="-1" role="dialog" aria-labelledby="comLabel" aria-hidden="true">
    <div class="modal-dialog">
         <form method="post" id="form"   action="<?php echo e(route('update_game_setting', $game->id)); ?>" enctype="multipart/form-data" class="form6">     
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title" id="comLabel">Update Game Setiing </h4>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
                <?php echo csrf_field(); ?>
                  <?php echo e(method_field('put')); ?>

              <div class="box-body">
                <div class="row">
                  <div class="col-md-6">
                    <label class="form-label">Mines<span class="text-danger">*</span></label>
                   <input type="text" name="mines" title="Mines" required="" class="form-control " placeholder="Mines" value="<?php echo e($game?$game->mines:''); ?>"  />
                  </div>

                
                  <div class="col-md-6"> 
                   <label class="form-label">Profits<span class="text-danger">*</span></label>
                        <input type="text" name="profit"  class="form-control " title="Profits" placeholder="0" value="<?php echo e($game?$game->profit:''); ?>"  />
                  </div>
                             
                </div>
                
              </div>
        </div>
        <div class="modal-footer text-center">
          <button type="submit" class="btn btn-success " >Update</button>
        </div>
      </div>
    </form>
      <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
  </div>
  <!-- /.modal --> 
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
<?php $__env->startSection('scripts'); ?>
<?php echo $__env->make('manage.admin.scripts', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

<script>
const slider = document.getElementById("range4");
const minVal = document.getElementById("minVal");

// update color-filling
function updateSliderColor() {
    let val = (slider.value / slider.max) * 100;
    slider.style.background = `linear-gradient(to right, #ffa800 ${val}%, #0a2a1a ${val}%)`;
    minVal.textContent = slider.value +'%';
}

// initialize
updateSliderColor();

// live update
slider.oninput = updateSliderColor;
</script>



<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/dsvinfos/public_html/the_era/resources/views/manage/admin/general/game_setting.blade.php ENDPATH**/ ?>