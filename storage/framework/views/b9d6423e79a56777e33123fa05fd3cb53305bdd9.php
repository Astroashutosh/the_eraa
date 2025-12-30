
<?php $__env->startSection('title'); ?>
    | <?php echo e($page_title); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('style'); ?>
<link href="<?php echo e(asset('public/web_assets/genealogy/treeview.css')); ?>" rel="stylesheet">
<style>

  ol, ul {
   padding-left: 0;
}
  
  #genealogy_id {
    display: flex;
    justify-content: center;
    flex-wrap: nowrap;
    min-width: max-content;
    height: auto;
    margin: 0 auto;
}
  
  

.alert-success{
   color:#00e3e8 !important;
}
   
   .pan-container < .alert-info, .Legends {
   background-color: #fff;
   }
   .pan-container   .alert-info-box
   {
   background-color: #0000FF;
   width:35px;
   border :1px;
   }
   .pan-container   .alert-warning, .Legends {
   background-color: #fff;
   }
   .pan-container   .alert-warning-box
   {
   background-color: #ffe34c;
   width:35px;
   border :1px;
   }
   .pan-container   .alert-success-box
   {
   background-color: #41a941;
   width:35px;
   border :1px;
   }
   .pan-container   .alert-danger-box
   {
   background-color: #ff7300;
   width:35px;
   border :1px;
   }
   .pan-container   .alert-primary-box
   {
   background: black;
   width:35px;
   color : #FFF;
   border :1px;
   }
   .pan-container   .alert-info .user-icon {
   background: #0000FF;
   border-radius: 50%;
   width:   41px;
   }
   .pan-container   .alert-warning .user-icon {
   background: #ffe34c;
   border-radius: 50%;
   width:   41px;
   }
   .pan-container   .alert-danger .user-icon {
   background: #ff0000;
   border-radius: 50%;
   width:   41px;
   }
   .pan-container   .alert-success .user-icon {
   background: #41a941;
   border-radius: 50%;
   width:   41px;
   }
   .pan-container   .alert-primary .user-icon {
   background: black;
   border-radius: 50%;
   color: #fff;
   width:   41px;
   }
   .pan-container   .mypopup{
   display: none;
   position: absolute;
   top: 60px;
   left: 50px;
   width: 225px;
   z-index: 999;
   border-radius: 15px;
   }
   .pan-container   .tree-user:hover .mypopup, .admin_tree:hover .mypopup{
   display: block !important;
   }
   .pan-container   .admin_tree{
   position: relative;
   min-height: 90px;
   }
   .pan-container   .tree li a, .tree li a:hover, .tree-user .alert-danger, .tree-user .alert-success{
   border-color: transparent !important;
   background: transparent !important;
   }
   .pan-container   .add-icon{
   border-radius: 50%;
   background: #ff7300;
   font-size: 20px;
   width: 41px;
   height: 41px;
   display: block;
   padding: 7px 14px;
   }
    .pan-container  .alert-warning
   {
   color:#ffe34c;
   }
   .pan-container   .plan-info,.nodes-info,.invest-info
   {
background-color: #232525c4;
color: #fff;
padding: 10px;
   }
   .pan-container   .fa-dollar
   {
   font-weight: bolder;
   }

 .pan-container {
    width: 100% !important;
   /* height: 260px;  */
    margin-top: 0px;
    border: 1px solid transparent;
    background: none;
    border-radius: 0px;
    overflow: auto;
    scrollbar-width: none;
}
</style>

<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
<style type="text/css" media="screen">
  .pool-table td, .pool-table th {
    padding: 0 10px;
    height: 40px!important;
    vertical-align: middle;
}
</style>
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
                    <h4> My Pool Team</h4>
                    
                  </div>
                  <div class="card-body p-2">
                 <div class="row justify-content-center">
                  <?php if($pool_team_members->count()>0): ?>
                     <?php $__currentLoopData = $pool_team_members; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $team): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    
            <div class="col-lg-6">
           <div class="card">
              <div class="card-header">
                <h4> Pool - <?php echo e($team->cycle); ?> </h4>
                <div class="card-header-form"></div>
              </div>
              <div class="card-body">
             
            <div class="pan-container" >
                  <div id='treeview-pan' class='pan-wrap' >
                
                     <div class="tree" id="genealogy_id">
                        
                           <ul>
                           <li id="main_id"  data-id='<?php echo e($team->id); ?>' style="padding-top: 0px">
                           <a href="javascript:void(0)" onclick="return false" class="admin_tree" class = ' alert-success'>
                              <div class='tree-user'>
                                 <span class = 'alert-success' > 
                                    <img src="<?php echo e(asset('public/web_assets/user/user.png')); ?>" class='user-icon'>
                                 </span>              
                                 <h4>  <?php echo e(getUserFullName(Auth::user()->id)); ?> </h4>
                                  <h4> <?php echo e(getUserName(Auth::user()->id)); ?> </h4>
                                    <h4> <?php echo e(getUserWalletAddress(Auth::user()->id)); ?> </h4>
                                      <span class='badge bg-primary'>Era L-<?php echo e(current_era_level(Auth::user()->id)); ?></span>
                                   
                              </div>
                           </a>

                            <ul>
                                        <?php 
                                        
                                        if(!empty($team->member1) || $team->member1!=0){
                                         ?>
                                       <li data-id='<?php echo e($team->id); ?>' >
                                          <a href="javascript::void(0)" >
                                             <div class='tree-user'>
                                                <div class = 'alert-success'>
                                                   <img src="<?php echo e(asset('public/web_assets/user/user.png')); ?>" class='user-icon'>
                                                   <h4> <?php echo e(getUserFullName($team->member1)); ?> </h4>
                                           <h4> <?php echo e(getUserName($team->member1)); ?> </h4>
                                  <h4> <?php echo e(getUserWalletAddress($team->member1)); ?> </h4>
                               <span class='badge bg-primary'>Era L-<?php echo e(current_era_level($team->member1)); ?></span>
                                   
                                                   
                                                </div>

                                               
                                                
                                             </div>
                                          </a>
                                          </li>
                                          <?php
                                          }else{
                                          ?>
                                          <li data-id='<?php echo e($team->id); ?>' >
                                          <a href="javascript:void(0)"  class = 'alert-danger'>
                                             <div class='tree-user'>
                                                <div class = 'alert-danger'>
                                                   <img src="<?php echo e(asset('public/web_assets/user/no_user.png')); ?>" class='user-icon' style="border: 2px solid;">
                                                   <h4> &nbsp;</h4>

                                                     
                                           <h4> &nbsp;</h4>
                                             <h4> &nbsp;</h4>
                                              <span >&nbsp;</span>
                                   
                                
                                                </div>
                                               
                                             </div>
                                          </a>
                                          </li>
                                          <?php
                                        } ?>


                                            <?php 
                                        
                                        if(!empty($team->member2) || $team->member2!=0){
                                         ?>
                                       <li data-id='<?php echo e($team->id); ?>' >
                                          <a href="javascript::void(0)" >
                                             <div class='tree-user'>
                                                <div class = 'alert-success'>
                                                   <img src="<?php echo e(asset('public/web_assets/user/user.png')); ?>" class='user-icon'>
                                                   <h4> <?php echo e(getUserFullName($team->member2)); ?> </h4>
   
                                           <h4> <?php echo e(getUserName($team->member2)); ?> </h4>
                                  <h4> <?php echo e(getUserWalletAddress($team->member2)); ?> </h4>
                                              <span class='badge bg-primary'>Era L-<?php echo e(current_era_level($team->member2)); ?></span>
                                   
                                                </div>

                                               
                                                
                                             </div>
                                          </a>
                                          </li>
                                          <?php
                                          }else{
                                          ?>
                                          <li data-id='<?php echo e($team->id); ?>' >
                                          <a href="javascript:void(0)"  class = 'alert-danger'>
                                             <div class='tree-user'>
                                                <div class = 'alert-danger'>
                                                   <img src="<?php echo e(asset('public/web_assets/user/no_user.png')); ?>" class='user-icon' style="border: 2px solid;">
                                               <h4> &nbsp;</h4>
                                                </div>
                                               
                                             </div>
                                          </a>
                                          </li>
                                          <?php
                                        } ?>

                                           <?php 
                                        
                                        if(!empty($team->member3) || $team->member3!=0){
                                         ?>
                                       <li data-id='<?php echo e($team->id); ?>' >
                                          <a href="javascript::void(0)" >
                                             <div class='tree-user'>
                                                <div class = 'alert-success'>
                                                   <img src="<?php echo e(asset('public/web_assets/user/user.png')); ?>" class='user-icon'>
                                                   <h4> <?php echo e(getUserFullName($team->member3)); ?> </h4>
 
                                           <h4> <?php echo e(getUserName($team->member3)); ?> </h4>
                                  <h4> <?php echo e(getUserWalletAddress($team->member3)); ?> </h4>
                                                   <span class='badge bg-primary'>Era L-<?php echo e(current_era_level($team->member3)); ?></span>
                                   
                                                </div>

                                               
                                                
                                             </div>
                                          </a>
                                          </li>
                                          <?php
                                          }else{
                                          ?>
                                          <li data-id='<?php echo e($team->id); ?>' >
                                          <a href="javascript:void(0)"  class = 'alert-danger'>
                                             <div class='tree-user'>
                                                <div class = 'alert-danger'>
                                                   <img src="<?php echo e(asset('public/web_assets/user/no_user.png')); ?>" class='user-icon' style="border: 2px solid;">
                                                 <h4> &nbsp;</h4>
                                                </div>
                                               
                                             </div>
                                          </a>
                                          </li>
                                          <?php
                                        } ?>

                                       

                                       



                                    </ul>
                                </li>
                           </ul>
                           <div class='clearfix'></div>
                   
                     <div class='clearfix'></div>
                  </div>
              </div>
          </div>
        </div>     
             
          
    </div>    





                    </div>
                     <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php else: ?>
                        <div class="col-lg-6">
                            <div class="card">
                                      <div class="card-body">
                                           <h6 align='center'>
                                             !Sorry you have not enter in pool 
                                        </h6>
                                     </div>
                          </div>
                       </div>
             
             <?php endif; ?>
                   </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>
<?php $__env->stopSection(); ?>

 

<?php echo $__env->make('layouts.user.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/dsvinfos/public_html/the_era/resources/views/manage/user/network/my_pool_team.blade.php ENDPATH**/ ?>