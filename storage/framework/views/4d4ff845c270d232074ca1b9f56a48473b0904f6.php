<?php 
use App\Models\User;
?>
<?php if(Auth::user()->username!=$username): ?>


<?php  
 $uparent=User::where('username',$username)->first();
 $refer=User::where('id',$uparent->parent_id)->first();

?>
<a href="javascript:void(0)"  class=""  onclick= 'return get_child("<?php echo $refer->username; ?>")'> <i class="fa fa-arrow-left fa-3x"></i> </a>

<?php endif; ?>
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
                                                <h4> <?php echo e($user->username); ?>   <br><span class="uname"><?php echo e(printUser($user->id)); ?> </span></h4>
                                             </div>
                                             <div class='mypopup mypopup<?php echo e($user->id); ?>'>
                                                <div class='col-md-12 plan-info'>
                                                  <?php
                                                  echo  "<h5>".strtoupper("$user->first_name $user->last_name")." </h5>";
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
                                                <h4> <?php echo e($user1->username); ?>  <br><span class="uname"><?php echo e(printUser($user1->id)); ?></span></h4>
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
                                          <a href="<?php echo e(url('/add-user')); ?>?parentid=<?php echo e($user->id); ?>&pos=L" class="newuser">
                                          <span class="add-icon"><i class="fa fa-plus"></i></span>
                                          <h4>Add </h4>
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
                  <a href="<?php echo e(url('/add-user')); ?>?parentid=<?php echo e($user->id); ?>&pos=R" class="newuser">
                          <span class="add-icon"><i class="fa fa-plus"></i></span>
                          <h4>Add </h4>
                         </a>
                       </div>
                       <div class="clearfix"></div>
                    </li>
            <?php else: ?>         
            
              <li> 
              <div class='tree-user '>
              <a href="javascript:void(0)"  disabled class="newuser">
                  <span class="add-icon noadd"><i class="fa fa-plus"></i></span>
                  <h4>Add </h4>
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
                              <a href="<?php echo e(url('/add-user')); ?>?parentid=<?php echo e($root->id); ?>&pos=L" class="newuser">
                                <span class="add-icon"><i class="fa fa-plus"></i></span>
                                <h4>Add </h4>
                               </a>
                             </div>
                             <div class="clearfix"></div>
                          </li>   
                    <?php } ?>

    <?php 
     // right User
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
                                      <a href="<?php echo e(url('/add-user')); ?>?parentid=<?php echo e($Ruser->id); ?>&pos=L" class="newuser">
                                              <span class="add-icon"><i class="fa fa-plus"></i></span>
                                              <h4>Add</h4>
                                             </a>
                                           </div>
                                           <div class="clearfix"></div>
                                        </li>
                                <?php else: ?>         
                                
                                  <li> 
                                  <div class='tree-user '>
                                  <a href="javascript:void(0)"  disabled class="newuser">
                                      <span class="add-icon noadd"><i class="fa fa-plus"></i></span>
                                      <h4>Add </h4>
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
                                        <a href="<?php echo e(url('/add-user')); ?>?parentid=<?php echo e($Ruser->id); ?>&pos=R" class="newuser">
                                          <span class="add-icon"><i class="fa fa-plus"></i></span>
                                          <h4>Add</h4>
                                         </a>
                                       </div>
                                       <div class="clearfix"></div>
                                    </li> 

                                  


                              <?php } ?>

                               </ul>
                        <div class="clearfix"></div>                               
                                     
              </li>   
        <?php }else{  ?> 

               
               
            <?php if($rank_id >5 && $user->parent_id!=$child_id): ?>  
             <li>
               <div class='tree-user'>
                  <a href="<?php echo e(url('/add-user')); ?>?parentid=<?php echo e($root->id); ?>&pos=R" class="newuser">
                          <span class="add-icon"><i class="fa fa-plus"></i></span>
                          <h4>Add </h4>
                         </a>
                       </div>
                       <div class="clearfix"></div>
                    </li>
            <?php else: ?>         
            
              <li> 
              <div class='tree-user '>
              <a href="javascript:void(0)"  disabled class="newuser">
                  <span class="add-icon noadd"><i class="fa fa-plus"></i></span>
                  <h4>Add </h4>
                 </a>
               </div>
               <div class="clearfix"></div>
            </li>

            <?php endif; ?>                       





        <?php } ?>

         </ul>
       <div class="clearfix"></div>
  </li>
        
</ul><?php /**PATH /home/dsvinfos/public_html/the_era/resources/views/manage/user/network/get_my_binary_team.blade.php ENDPATH**/ ?>