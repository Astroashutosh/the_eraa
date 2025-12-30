<?php 
use App\Models\User;
?>
@if(Auth::user()->username!=$username)


<?php  
 $uparent=User::where('username',$username)->first();
 $refer=User::where('id',$uparent->parent_id)->first();

?>
<a href="javascript:void(0)"  class=""  onclick= 'return get_child("<?php echo $refer->username; ?>")'> <i class="fa fa-arrow-left fa-3x"></i> </a>

@endif
       <ul>
           <?php   
            $paid="";        
            $root = User::where(['username' =>$username ])->first();
            ?>     
                   <li id="main_id"  data-id='{{$root->id}}' style="padding-top: 0px">
                           <a href="javascript:void(0)" onclick="return false" class="admin_tree" >
                              <div class='tree-user'>
                                 <span class = "{{ isset($root) && $root->status==1? 'alert-success':'alert-danger';}}" > 
                                    <img src="{{userPic($root->id)}}" class='user-icon'>
                                 </span>                                 
                                 <h4> {{$root->username}} <br><span class="uname">{{printUser($root->id)}}</span> </h4>
                                 <div class='mypopup mypopup{{$root->id}}'>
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
                                     <li data-id='{{$user->id}}' >
                                       <a  href="javascript:void(0)" onclick="return get_child('{{$user->username}}')">
                                          <div class='tree-user'>
                                             <div   class = "{{ isset($user) && $user->status==1? 'alert-success':'alert-danger';}}">
                                                 <img src="{{userPic($user->id)}}" class='user-icon'>
                                                <h4> {{$user->username}}   <br><span class="uname">{{printUser($user->id)}} </span></h4>
                                             </div>
                                             <div class='mypopup mypopup{{$user->id}}'>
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
                                     <li data-id='{{$user1->id}}' >
                                       <a  href="javascript:void(0)" onclick="return get_child('{{$user1->username}}')" >
                                          <div class='tree-user'>
                                             <div class = "{{ isset($user1) && $user1->status==1? 'alert-success':'alert-danger';}}">
                                                 <img src="{{userPic($user1->id)}}" class='user-icon'>
                                                <h4> {{$user1->username}}  <br><span class="uname">{{printUser($user1->id)}}</span></h4>
                                             </div>
                                             <div class='mypopup mypopup{{$user1->id}}'>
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
                                          <a href="{{url('/add-user')}}?parentid={{$user->id}}&pos=L" class="newuser">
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
                                     <li data-id='{{$user1->id}}' >
                                       <a  href="javascript:void(0)" onclick="return get_child('{{$user1->username}}')"  >
                                          <div class='tree-user'>
                                             <div class = "{{ isset($user1) && $user1->status==1? 'alert-success':'alert-danger';}}">
                                                 <img src="{{userPic($user1->id)}}" class='user-icon'>
                                                <h4> {{$user1->username}} <br><span class="uname">{{printUser($user1->id)}}</span> </h4>
                                             </div>
                                             <div class='mypopup mypopup{{$user1->id}}'>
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
                                     

                                  


           @if($rank_id >5)  
             <li>
               <div class='tree-user'>
                  <a href="{{url('/add-user')}}?parentid={{$user->id}}&pos=R" class="newuser">
                          <span class="add-icon"><i class="fa fa-plus"></i></span>
                          <h4>Add </h4>
                         </a>
                       </div>
                       <div class="clearfix"></div>
                    </li>
            @else         
            
              <li> 
              <div class='tree-user '>
              <a href="javascript:void(0)"  disabled class="newuser">
                  <span class="add-icon noadd"><i class="fa fa-plus"></i></span>
                  <h4>Add </h4>
                 </a>
               </div>
               <div class="clearfix"></div>
            </li>

            @endif                       

                                  
        <?php } ?>

           </ul>
         <div class="clearfix"></div>
         
        </li>   

                    <?php }else{  ?>          
                               <li> 
                                <div class='tree-user'>
                              <a href="{{url('/add-user')}}?parentid={{$root->id}}&pos=L" class="newuser">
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
                                     <li data-id='{{$Ruser->id}}' >
                                       <a  href="javascript:void(0)" onclick="return get_child('{{$Ruser->username}}')"  >
                                          <div class='tree-user'>
                                             <div class = "{{ isset($Ruser) && $Ruser->status==1? 'alert-success':'alert-danger';}}">
                                                 <img src="{{userPic($Ruser->id)}}" class='user-icon'>
                                                <h4> {{$Ruser->username}} <br><span class="uname">{{printUser($Ruser->id)}}</span> </h4>
                                             </div>
                                             <div class='mypopup mypopup{{$Ruser->id}}'>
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
                                     <li data-id='{{$ruser1->id}}' >
                                       <a  href="javascript:void(0)" onclick="return get_child('{{$ruser1->username}}')" >
                                          <div class='tree-user'>
                                             <div class = "{{ isset($ruser1) && $ruser1->status==1? 'alert-success':'alert-danger';}}">
                                                 <img src="{{userPic($ruser1->id)}}" class='user-icon'>
                                                <h4> {{$ruser1->username}} <br><span class="uname">{{printUser($ruser1->id)}}</span> </h4>
                                             </div>
                                             <div class='mypopup mypopup{{$ruser1->id}}'>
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
                                   


                                  
                                    

                                 @if($rank_id >5)  
                                 <li>
                                   <div class='tree-user'>
                                      <a href="{{url('/add-user')}}?parentid={{$Ruser->id}}&pos=L" class="newuser">
                                              <span class="add-icon"><i class="fa fa-plus"></i></span>
                                              <h4>Add</h4>
                                             </a>
                                           </div>
                                           <div class="clearfix"></div>
                                        </li>
                                @else         
                                
                                  <li> 
                                  <div class='tree-user '>
                                  <a href="javascript:void(0)"  disabled class="newuser">
                                      <span class="add-icon noadd"><i class="fa fa-plus"></i></span>
                                      <h4>Add </h4>
                                     </a>
                                   </div>
                                   <div class="clearfix"></div>
                                </li>

                                @endif
                                  

                              <?php } 
                              ?>
                              <?php 
                           // right User
                             $ruser1 = User::where(['parent_id'=>$Ruser->id,'position'=>'R'])->first();
                             if(!empty($ruser1))
                             { ?>
                                     <li data-id='{{$ruser1->id}}' >
                                       <a  href="javascript:void(0)" onclick="return get_child('{{$ruser1->username}}')"  >
                                          <div class='tree-user'>
                                             <div class = "{{ isset($ruser1) && $ruser1->status==1? 'alert-success':'alert-danger';}}">
                                                 <img src="{{userPic($ruser1->id)}}" class='user-icon'>
                                                <h4> {{$ruser1->username}} <br><span class="uname">{{printUser($ruser1->id)}}</span> </h4>
                                             </div>
                                             <div class='mypopup mypopup{{$ruser1->id}}'>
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
                                        <a href="{{url('/add-user')}}?parentid={{$Ruser->id}}&pos=R" class="newuser">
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

               
               
            @if($rank_id >5 && $user->parent_id!=$child_id)  
             <li>
               <div class='tree-user'>
                  <a href="{{url('/add-user')}}?parentid={{$root->id}}&pos=R" class="newuser">
                          <span class="add-icon"><i class="fa fa-plus"></i></span>
                          <h4>Add </h4>
                         </a>
                       </div>
                       <div class="clearfix"></div>
                    </li>
            @else         
            
              <li> 
              <div class='tree-user '>
              <a href="javascript:void(0)"  disabled class="newuser">
                  <span class="add-icon noadd"><i class="fa fa-plus"></i></span>
                  <h4>Add </h4>
                 </a>
               </div>
               <div class="clearfix"></div>
            </li>

            @endif                       





        <?php } ?>

         </ul>
       <div class="clearfix"></div>
  </li>
        
</ul>