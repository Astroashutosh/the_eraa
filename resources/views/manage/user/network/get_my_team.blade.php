
@if(Auth::user()->username!=$username)

<a href="javascript:void(0)"  class=""  onclick= 'return get_child("<?php echo Auth::user()->username; ?>")'> <i class="fa fa-arrow-left fa-3x"></i> </a>

@endif
 <ul>
           <?php   
            $paid="";        
            $root = \App\Models\User::where(['username' =>$username ])->first();
            ?>     
                        <li id="main_id"  data-id='{{$root->id}}' style="padding-top: 0px">
                           <a href="javascript:void(0)" onclick="return false" class="admin_tree">
                              <div class='tree-user'>
                                 <span class = "{{ isset($root) && $root->status==1? 'alert-success':'alert-danger';}}" > 
                                   <img src="{{userPic($root->id)}}" class='user-icon'>
                                 </span>                                 
                                 <h4> {{$root->username}} <br><span class="uname">{{printLevelUser($root->id)}}</h4>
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
                           <?php 
                             $tree1 = \App\Models\User::where(['referral_id'=>$root->id])->get();
                             if($tree1->count() >0 )
                             {
                              $back_id1=$root->username;
                             ?>
                                 <ul>
                                    <?php 
                                       foreach($tree1 as $user)
                                       { 
                               
                                        ?>
                                     <li data-id='{{$user->id}}' >
                                       <a  href="javascript:void(0)" onclick="return get_child('{{$user->username}}')"  >
                                          <div class='tree-user'>
                                             <div class = "{{ isset($user) && $user->status==1? 'alert-success':'alert-danger';}}">
                                                <img src="{{userPic($user->id)}}" class='user-icon'>
                                                <h4> {{$user->username}} <br><span class="uname">{{printLevelUser($user->id)}}</h4>
                                             </div>
                                             <div class='mypopup mypopup{{$user->id}}'>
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
                                       <?php 
                                        $tree2 = \App\Models\User::where(['referral_id'=>$user->id])->get();
                                         if($tree2->count() >0 )
                                          {  
                                             $back_id2=$user->username; 
                                           ?>

                                      <ul>
                                    <?php 
                                       foreach($tree2 as $user)
                                       { ?>
                                     <li data-id='{{$user->id}}' >
                                       <a  href="javascript:void(0)" onclick="return get_child('{{$user->username}}')"   >
                                          <div class='tree-user'>
                                             <div class = "{{ isset($user) && $user->status==1? 'alert-success':'alert-danger';}}">
                                                  <img src="{{userPic($user->id)}}" class='user-icon'>
                                                <h4> {{$user->username}}  <br><span class="uname">{{printLevelUser($user->id)}}</h4>
                                             </div>
                                             <div class='mypopup mypopup{{$user->id}}'>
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
                                     </li>
                                   <?php } ?>

                                            </ul>
                                          
                                        <?php }else{ ?>
                                            
                                           {{--   <ul>                                 
                                               <li data-id='' >
                                                 <a href="javascript:void(0)"  class = 'alert-danger'>
                                                    <div class='tree-user'>
                                                       <div class = 'alert-danger'>
                                                           <img src="{{asset('public/web_assets/user/no_user.png')}}" class='user-icon'>
                                                          <h4> No User </h4>
                                                       </div>
                                                   
                                                    </div>
                                                 </a>  
                                                 <div class="clearfix"></div>
                                              </li> 
                                           </ul>--}}

                                        <?php }

                                        ?>
                                       <div class="clearfix"></div>
                                    </li>     
                                    <?php } ?>   
                                 </ul>


                              <?php }else{  ?>

                                 <ul>                                 
                                     <li data-id='' >
                                       <a href="javascript:void(0)"  class = 'alert-danger'>
                                          <div class='tree-user'>
                                             <div class = 'alert-danger'>
                                                 <img src="{{asset('public/web_assets/user/no_user.png')}}" class='user-icon'>
                                                <h4> No User </h4>
                                             </div>
                                         
                                          </div>
                                       </a>  
                                       <div class="clearfix"></div>
                                    </li>     
                                  
                                 </ul>
                              <?php } ?>
                          
                        </li>
        
                     </ul>