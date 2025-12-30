<?php 
use App\Models\User;
?>


<?php $__env->startSection('title'); ?>
    | <?php echo e($page_title); ?>

<?php $__env->stopSection(); ?>
<?php $__env->startSection('style'); ?>
<link href="<?php echo e(asset('public/web_assets/genealogy/treeview.css')); ?>" rel="stylesheet">
<style>
   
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
   display: none !important;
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
   background: red;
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

   .pan-wrap
   {
    white-space:nowrap;
    overflow-x:auto;
   }


/*#genealogy_id {
   display:flex;
   justify-content:center;
     width: 15000px; 
    width: auto;
      height: 1000px;  
     height: auto; 
    margin: 0 auto;
}    */                    
 

.scroll-wrapper {
  width: 100%;
  overflow-x: auto;
  overflow-y: hidden;
  -webkit-overflow-scrolling: touch; /* Smooth scrolling for iOS */
}

#genealogy_id {
  display: flex;
  justify-content: center;
  flex-wrap: nowrap; /* Prevent wrapping so horizontal scroll works */
  min-width: max-content; /* Ensures content width doesn't collapse */
  height: auto;
  margin: 0 auto;
}
 
 span.uname {
    color: #00e3e8;
   }
span.uname i {
    font-size: 11px;
}

    #treeview-pan{
    /* width: 15000px !important; */
    width: auto !important;

   }
.pan-container 
   {
    overflow-x: scroll !important;
   }


/* Extra small devices (phones, 600px and down) */
@media  only screen and (max-width: 600px) {

/*#genealogy_id {
     width: 15000px; 
    width: auto;

      height: 1000px; 
     height: auto; 
   display:flex;
   justify-content:center;
    margin-left:1px
}*/

.scroll-wrapper {
  width: 100%;
  overflow-x: auto;
  overflow-y: hidden;
  -webkit-overflow-scrolling: touch; /* Smooth scrolling for iOS */
}

#genealogy_id {
  display: flex;
  justify-content: center;
  flex-wrap: nowrap; /* Prevent wrapping so horizontal scroll works */
  min-width: max-content; /* Ensures content width doesn't collapse */
  height: auto;
  margin: 0 auto;
}


.main-content {
    padding-left: 2% !important;
    padding-right: 2% !important;
    width: 100% !important;
}
.pan-container .tree ul {
    padding-top: 20px;
    position: relative;
    transition: all 0.5s;
    -webkit-transition: all 0.5s;
    -moz-transition: all 0.5s;
    padding-left: 0px!important;
}

}

/* Small devices (portrait tablets and large phones, 600px and up) */
@media  only screen and (min-width: 600px) {



}

/* Medium devices (landscape tablets, 768px and up) */
@media  only screen and (min-width: 768px) {

  



}

/* Large devices (laptops/desktops, 992px and up) */
@media  only screen and (min-width: 992px) {

}

/* Extra large devices (large laptops and desktops, 1200px and up) */
@media  only screen and (min-width: 1200px) {

}


.noadd {
/*    background: red!important;*/
    cursor: no-drop;
}
</style>

<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>

<section class="section">
          <ul class="breadcrumb breadcrumb-style ">
            <li class="breadcrumb-item">
              <h4 class="page-title m-b-0"><?php echo e($page_title); ?></h4>
            </li>
            <li class="breadcrumb-item">
              <a href="<?php echo e(url('home')); ?>">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-home"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg></a>
            </li>
            
          </ul>
          <div class="section-body">
            <div class="row">
              <div class="col-12 col-md-12 col-lg-12">
                <div class="card">
                  <div class="card-header">
                    <h4>My Tree</h4>

                      <div class="card-header-form" >
                    <?php if($back=='yes'): ?>
                    
                         <a href="<?php echo e(url('my-binary-tree')); ?>" class="btn btn-xs btn-primary pull-right tn" ><i class="fa fa-home"></i> Home</a>
                     
                   
                    <?php endif; ?>

                             
    </div>

                  </div>
                  <div class="card-body" style="padding: 20px 1px">




      <div class="row">
                 <div class="col-md-4"> </div>
                   

                
                  <div class="col-md-4">
                    <div  class="dataTables_filters filter_right">
                    <form  method="GET">
                    <div class="input-group">
                    <input type="text" class="form-control" name="userid" placeholder="Enter UserId">
                      <button class="btn btn-primary btn-sm searchbtn" type="button" >Search</button>
                    </div>
                    </form>

                    </div>

                  </div>

                   <div class="col-md-4"> </div>
                   
                 </div>
        <div class="pan-container" style="display: block;border-radius: 0px">

          <!-- style="transform: matrix(1, 0, 0, 1, 50, 21); backface-visibility: hidden; transform-origin: 50% 50% 0px; cursor: move; transition: none 0s ease 0s;" -->
      <div id='treeview-pan' class='pan-wrap scroll-wrapper' >
                
        <div class="tree" id="genealogy_id">
        <ul>
           <?php   
            $paid="";        
            $root = User::where(['username' =>$username ])->first();
            ?>     
                   <li id="main_id"  data-id='<?php echo e($root->id); ?>' style="padding-top: 0px">
                           <a href="javascript:void(0)" onclick="return false" class="admin_tree" >
                              <div class='tree-user'>
                                 <span class = "<?php echo e(isset($root) && $root->status==1? 'alert-success':'alert-danger'); ?>" > 
                                    <img src="<?php echo e(userPic($root->id)); ?>" class='user-icon'>
                                 </span>                                 
                                 <h4> <?php echo e($root->username); ?> <br><span class="uname"><?php echo e(printUser($root->id)); ?></span> </h4>
                                 <div class='mypopup mypopup<?php echo e($root->id); ?>'>
                                    <div class='col-md-12 plan-info'>
                                     <?php
                            
                                 printUserTree($root->id);                              
                                 ?> 
                                       <div class='clearfix'></div>
                                    </div>
                                 </div>
                              </div>
                           </a>

                           <ul>
                           <?php 
                           // Left User                           
                             $user = User::where(['parent_id'=>$root->id,'position'=>'L'])->first();
                            if(!empty($user))
                             { ?>
                                     <li data-id='<?php echo e($user->id); ?>' >
                                       <a  href="javascript:void(0)" onclick="return get_child('<?php echo e($user->username); ?>')">
                                          <div class='tree-user'>
                                             <div   class = "<?php echo e(isset($user) && $user->status==1? 'alert-success':'alert-danger'); ?>">
                                                 <img src="<?php echo e(userPic($user->id)); ?>" class='user-icon'>
                                                <h4> <?php echo e($user->username); ?>  <br><span class="uname"><?php echo e(printUser($user->id)); ?></span></h4>
                                             </div>
                                             <div class='mypopup mypopup<?php echo e($user->id); ?>'>
                                                <div class='col-md-12 plan-info'>
                                                  <?php
                                                 
                                                     printUserTree($user->id);
                                                     ?> 
                                                   <div class='clearfix'></div>
                                                </div>
                                                <div class = 'clearfix'></div>
                                             </div>
                                          </div>
                                       </a>


                           <ul>
                           <?php 
                           // Left User                           
                             $user1 = User::where(['parent_id'=>$user->id,'position'=>'L'])->first();
                            if(!empty($user1))
                             { ?>
                                     <li data-id='<?php echo e($user1->id); ?>' >
                                       <a  href="javascript:void(0)" onclick="return get_child('<?php echo e($user1->username); ?>')" >
                                          <div class='tree-user'>
                                             <div class = "<?php echo e(isset($user1) && $user1->status==1? 'alert-success':'alert-danger'); ?>">
                                                 <img src="<?php echo e(userPic($user1->id)); ?>" class='user-icon'>
                                                <h4> <?php echo e($user1->username); ?>  a<br><span class="uname"><?php echo e(printUser($user1->id)); ?></span></h4>
                                             </div>
                                             <div class='mypopup mypopup<?php echo e($user1->id); ?>'>
                                                <div class='col-md-12 plan-info'>
                                                  <?php
                                                
                                                     printUserTree($user1->id);
                                                     ?> 
                                                   <div class='clearfix'></div>
                                                </div>
                                                <div class = 'clearfix'></div>
                                             </div>
                                          </div>
                                       </a>
                                      
                                       <div class="clearfix"></div>
                                    </li>   

                              <?php }else{  ?>          
                                        <li>
                                         <div class='tree-user'>
                                          <a href="javascript:void(0)" class="newuser">
                                          <span class="add-icon"><i class="fa fa-times"></i></span>
                                          <h4>---</h4>
                                         </a>
                                       </div>
                                       <div class="clearfix"></div>
                                    </li>  
                              <?php } ?>

                          <?php 
                           // right User
                             $user1 = User::where(['parent_id'=>$user->id,'position'=>'R'])->first();
                             if(!empty($user1))
                             { ?>
                                     <li data-id='<?php echo e($user1->id); ?>' >
                                       <a  href="javascript:void(0)" onclick="return get_child('<?php echo e($user1->username); ?>')"  >
                                          <div class='tree-user'>
                                             <div class = "<?php echo e(isset($user1) && $user1->status==1? 'alert-success':'alert-danger'); ?>">
                                                 <img src="<?php echo e(userPic($user1->id)); ?>" class='user-icon'>
                                                <h4> <?php echo e($user1->username); ?> <br><span class="uname"><?php echo e(printUser($user1->id)); ?></span> </h4>
                                             </div>
                                             <div class='mypopup mypopup<?php echo e($user1->id); ?>'>
                                                <div class='col-md-12 plan-info'>
                                                  <?php
                                                
                                                     printUserTree($user1->id);
                                                     ?> 
                                                   <div class='clearfix'></div>
                                                </div>
                                                <div class = 'clearfix'></div>
                                             </div>
                                          </div>
                                       </a>                                      
                                       <div class="clearfix"></div>
                                    </li>   

                              <?php }else{  ?>       

                                <?php if($rank_id >5): ?>
                                     <li> 
                                      <div class='tree-user'>
                                      <a href="javascript:void(0)" class="newuser">
                                          <span class="add-icon"><i class="fa fa-times"></i></span>
                                          <h4>--- </h4>
                                         </a>
                                       </div>
                                       <div class="clearfix"></div>
                                    </li> 
                                    <?php else: ?>

                                      <li> 
                                      <div class='tree-user '>
                                      <a href="javascript:void(0)"  disabled class="newuser">
                                          <span class="add-icon noadd"><i class="fa fa-times"></i></span>
                                          <h4>--- </h4>
                                         </a>
                                       </div>
                                       <div class="clearfix"></div>
                                    </li> 

                               

                                    <?php endif; ?>


                              <?php } ?>

                               </ul>
                             <div class="clearfix"></div>
                             
                            </li>   

                    <?php }else{  ?>          
                               <li> 
                                <div class='tree-user'>
                              <a href="javascript:void(0)" class="newuser">
                                <span class="add-icon"><i class="fa fa-times"></i></span>
                                <h4>--- </h4>
                               </a>
                             </div>
                             <div class="clearfix"></div>
                          </li>   
                    <?php } ?>

               <?php 
             // right User  && $user->parent_id!=$child_id
               $Ruser = User::where(['parent_id'=>$root->id,'position'=>'R'])->first();
               if(!empty($Ruser))
               { ?>
                                     <li data-id='<?php echo e($Ruser->id); ?>' >
                                       <a  href="javascript:void(0)" onclick="return get_child('<?php echo e($Ruser->username); ?>')"  >
                                          <div class='tree-user'>
                                             <div class = "<?php echo e(isset($Ruser) && $Ruser->status==1? 'alert-success':'alert-danger'); ?>">
                                                 <img src="<?php echo e(userPic($Ruser->id)); ?>" class='user-icon'>
                                                <h4> <?php echo e($Ruser->username); ?> <br><span class="uname"><?php echo e(printUser($Ruser->id)); ?></span> </h4>
                                             </div>
                                             <div class='mypopup mypopup<?php echo e($Ruser->id); ?>'>
                                                <div class='col-md-12 plan-info'>
                                                  <?php
                                                
                                                     printUserTree($Ruser->id);
                                                     ?> 
                                                   <div class='clearfix'></div>
                                                </div>
                                                <div class = 'clearfix'></div>
                                             </div>
                                          </div>
                                       </a>       

                           <ul>
                           <?php 
                           // Left User                           
                             $ruser1 = User::where(['parent_id'=>$Ruser->id,'position'=>'L'])->first();
                            if(!empty($ruser1))
                             { ?>
                                     <li data-id='<?php echo e($ruser1->id); ?>' >
                                       <a  href="javascript:void(0)" onclick="return get_child('<?php echo e($ruser1->username); ?>')" >
                                          <div class='tree-user'>
                                             <div class = "<?php echo e(isset($ruser1) && $ruser1->status==1? 'alert-success':'alert-danger'); ?>">
                                                 <img src="<?php echo e(userPic($ruser1->id)); ?>" class='user-icon'>
                                                <h4> <?php echo e($ruser1->username); ?> <br><span class="uname"><?php echo e(printUser($ruser1->id)); ?></span> </h4>
                                             </div>
                                             <div class='mypopup mypopup<?php echo e($ruser1->id); ?>'>
                                                <div class='col-md-12 plan-info'>
                                                  <?php
                                                  echo  "<h5>".strtoupper("$ruser1->first_name $ruser1->last_name")." </h5> ";
                                                     printUserTree($ruser1->id);
                                                     ?> 
                                                   <div class='clearfix'></div>
                                                </div>
                                                <div class = 'clearfix'></div>
                                             </div>
                                          </div>
                                       </a>
                                      
                                       <div class="clearfix"></div>
                                    </li>   

                              <?php }else{  ?>          
                                   

                                     <?php if($rank_id >5): ?>
                                      <li> 
                                        <div class='tree-user'>
                                      <a href="javascript:void(0)" class="newuser">
                                          <span class="add-icon"><i class="fa fa-times"></i></span>
                                          <h4>---</h4>
                                         </a>
                                       </div>
                                       <div class="clearfix"></div>
                                    </li> 
                                    <?php else: ?>

                                      <li> 
                                      <div class='tree-user '>
                                      <a href="javascript:void(0)"  disabled class="newuser">
                                          <span class="add-icon noadd"><i class="fa fa-times"></i></span>
                                          <h4>--- </h4>
                                         </a>
                                       </div>
                                       <div class="clearfix"></div>
                                    </li> 

                               

                                    <?php endif; ?>   
                              <?php } 
                              ?>
                              <?php 
                           // right User
                             $ruser1 = User::where(['parent_id'=>$Ruser->id,'position'=>'R'])->first();
                             if(!empty($ruser1))
                             { ?>
                                     <li data-id='<?php echo e($ruser1->id); ?>' >
                                       <a  href="javascript:void(0)" onclick="return get_child('<?php echo e($ruser1->username); ?>')"  >
                                          <div class='tree-user'>
                                             <div class = "<?php echo e(isset($ruser1) && $ruser1->status==1? 'alert-success':'alert-danger'); ?>">
                                                 <img src="<?php echo e(userPic($ruser1->id)); ?>" class='user-icon'>
                                                <h4> <?php echo e($ruser1->username); ?> <br><span class="uname"><?php echo e(printUser($ruser1->id)); ?></span> </h4>
                                             </div>
                                             <div class='mypopup mypopup<?php echo e($ruser1->id); ?>'>
                                                <div class='col-md-12 plan-info'>
                                                  <?php
                                                  echo  "<h5>".strtoupper("$ruser1->first_name $ruser1->last_name")." </h5> ";
                                                     printUserTree($ruser1->id);
                                                     ?> 
                                                   <div class='clearfix'></div>
                                                </div>
                                                <div class = 'clearfix'></div>
                                             </div>
                                          </div>
                                       </a>                                      
                                       <div class="clearfix"></div>
                                    </li>   
                              <?php }else{  ?>           
                                        <li>
                                         <div class='tree-user'>
                                        <a href="javascript:void(0)" class="newuser">
                                          <span class="add-icon"><i class="fa fa-times"></i></span>
                                          <h4>---</h4>
                                         </a>
                                       </div>
                                       <div class="clearfix"></div>
                                    </li>   
                              <?php } ?>

                               </ul>
                        <div class="clearfix"></div>                               
                                     
              </li>   
        <?php }else{  ?> 

           <li>
               <div class='tree-user'>
                  <a href="#" class="newuser">
                          <span class="add-icon"><i class="fa fa-times"></i></span>
                          <h4>---</h4>
                         </a>
                       </div>
                       <div class="clearfix"></div>
                    </li>    
        <?php } ?>

         </ul>
       <div class="clearfix"></div>
  </li>
        
                     </ul>
                       <div class='clearfix'></div>
                   </div>
                     <div class='clearfix'></div>
                  </div>
                  <div class='clearfix'></div>
               </div>

                    




                   <div class='clearfix'></div>
                              
                  </div>
                </div>
               
                
              </div>
              
            </div>
          </div>
        </section>



        

<?php $__env->stopSection(); ?>
<?php $__env->startSection('scripts'); ?>


<script>


//const sidebar = document.querySelector('.sidebar-wrapper');

   $(document).on('click','.newuser',function(e){
    var url=$(this).attr('href');

   // alert(url);

   });

   $(function(){
       if (window.screen.width <= 768)
       {
        $('body').addClass("sidebar-gone");
       }
     $('.user').each(function() {
         var $this = $(this);
         var html_string = $(this).find('.userInfo').html();
         if(html_string !== undefined){
           $this.popover({
               trigger: 'click , hover',
               placement: 'bottom',
               html: true,
               content: html_string
           });
         }
     });
   })


$(document).on('click','.searchbtn',function(){
   $elm=$(this);
          $elm.hide();
          $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');   
  var userid=$('input[name=userid]').val();
  get_child(userid);

   $(".submit-loading").remove();
            $elm.show();
});


function get_child(id)
{
//  alert(111);
// alert(id);
  $("<p class='loadingtext'>Loading Data.. Please wait...</p>").insertAfter("[data-id="+id+"] a");
  var msg = "";
  $.ajax({
    type: "POST",
    url: "<?php echo e(route('get.binary.team')); ?>",
    data: {
         '_token' : "<?php echo e(csrf_token()); ?>",   
         'username' : id,   
    },
    cache: false,
    beforeSend: function(){ $("#loading").show();},
    success: function(msg)
    {
      $('p.loadingtext').remove();
      $('#genealogy_id').empty().append(msg);
      return false;
      
    }
  });
  return false;
}
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.user.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\xampp\htdocs\my_projects\the_eraa\resources\views/manage/user/network/my_binary_team.blade.php ENDPATH**/ ?>