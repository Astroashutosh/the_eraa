<?php
use \App\Models\Pool3Team;
 ?>
@extends('layouts.user.app')
@section('title')
    | {{ $page_title }}
@endsection
@section('style')
<link href="{{ asset('public/web_assets/genealogy/treeview.css')}}" rel="stylesheet">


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
   /*display: block !important;*/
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

   .pan-wrap
   {
    white-space:nowrap;
    overflow-x:auto;
   }


#genealogy_id {
    width: 680px;
     height: 1000px; 
    margin: 0 auto;
}
 
 span.uname {
    color: green;
   }


    #treeview-pan{
    width: 600px !important;
   }
/*.pan-container 
   {
    overflow-x: scroll !important;
   }*/


/* Extra small devices (phones, 600px and down) */
@media only screen and (max-width: 600px) {

#genealogy_id {
    width: 680px;
     height: 1000px; 
    margin-left:1px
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



</style>

@endsection
@section('content')

<section class="section">
          <ul class="breadcrumb breadcrumb-style ">
            <li class="breadcrumb-item">
              <h4 class="page-title m-b-0">{{ $page_title }}</h4>
            </li>
            <li class="breadcrumb-item">
              <a href="{{url('home')}}">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-home"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg></a>
            </li>
            
          </ul>
          <div class="section-body">
            <div class="row">
              <div class="col-12 col-md-12 col-lg-12">
                <div class="card">
                  <div class="card-header">
                    <h4>{{$pack}} Tree View</h4>
                      <div class="card-header-form">
                  

            <a href="javascript:void(0)" class="zoom-in btn btn-xs btn-primary pull-right mr-10 "><i class="fa fa-plus"></i></a> &nbsp; &nbsp;
              <a href="javascript:void(0)" class="zoom-out btn btn-xs btn-primary pull-right mr-10 "><i class="fa fa-minus"></i></a> &nbsp; &nbsp;
           <a href="javascript:void(0)" class="reset btn btn-xs btn-primary pull-right mr-10 " style="height: 30px" ><i class="material-icons" style="font-size:18px;padding-top:2px; ">refresh</i></a>&nbsp; &nbsp;              
            </div>

          </div>
    <div class="card-body">

        <div class="pan-container" style="display: block">
                
        <div id='treeview-pan' class='pan-wrap' style="transform: matrix(1, 0, 0, 1, 50, 21); backface-visibility: hidden; transform-origin: 50% 50% 0px; cursor: move; transition: none 0s ease 0s;">
                  <div class="tree" id="genealogy_id">
                    <ul>
               
                        <li id="main_id"  data-id='{{$root->id}}' style="padding-top: 0px">
                           <a href="javascript:void(0)" onclick="return false" class="admin_tree" >
                              <div class='tree-user'>
                                <span class = "{{ isset($root) && $root->status==1? 'alert-success':'alert-danger';}}" >
                                    <img src="{{userPic($root->user_id)}}" class='user-icon'>
                                 </span>                                 
                                 <h4> {{$root->pool_username}} </h4>
                                 <div class='mypopup mypopup{{$root->id}}'>
                                    <div class='col-md-12 plan-info'>
                                     <?php
                                       printUserTree($root->user_id);                              
                                         ?> 
                                       <div class='clearfix'></div>
                                    </div>
                                 </div>
                              </div>
                           </a>



                           <?php 
                             $tree1 = Pool3Team::where(['cycle'=>$cycle,'team_id'=>$root->id])->get();
                             if($tree1->count() >0 )
                             {
                             
                             ?>
                                 <ul>
                                    <?php 
                                       foreach($tree1 as $user)
                                       { 
                               
                                        ?>
                                     <li data-id='{{$user->id}}' >
                                       <a  href="javascript:void(0)" >
                                          <div class='tree-user'>
                                              <div class = "{{ isset($user) && $user->status==1? 'alert-success':'alert-danger';}}" >
                                                 <img src="{{userPic($user->user_id)}}" class='user-icon'>
                                                <h4> {{$user->pool_username}} </h4>
                                             </div>
                                             <div class='mypopup mypopup{{$user->id}}'>
                                                <div class='col-md-12 plan-info'>
                                                  <?php
                                                 
                                                     printUserTree($user->user_id);
                                                     ?> 
                                                   <div class='clearfix'></div>
                                                </div>
                                                <div class = 'clearfix'></div>
                                             </div>
                                          </div>
                                       </a>


                                  <?php 
                                  $tree2 =Pool3Team::where(['cycle'=>$cycle,'team_id'=>$user->id])->get();
                                    if($tree2->count() >0 )
                                    {  
                                            
                                    ?>

                                  <ul>
                                    <?php 
                                       foreach($tree2 as $user)
                                       { ?>
                                     <li data-id='{{$user->id}}' >
                                       <a  href="javascript:void(0)" >
                                          <div class='tree-user'>
                                              <div class = "{{ isset($user) && $user->status==1? 'alert-success':'alert-danger';}}" >
                                                 <img src="{{userPic($user->user_id)}}" class='user-icon'>
                                                <h4>{{$user->pool_username}}</h4>
                                             </div>
                                             <div class='mypopup mypopup{{$user->id}}'>
                                                <div class='col-md-12 plan-info'>
                                                  <?php
                                                 
                                                     printUserTree($user->user_id);
                                                     ?> 
                                                   <div class='clearfix'></div>
                                                </div>
                                                <div class = 'clearfix'></div>
                                             </div>
                                          </div>
                                       </a>
                                    </li>
                              <?php } ?>
                                  @if($tree2->count()==1) 

                                   <li>
                                            <div class='tree-user'>
                                          <a href="{{url('/add-user')}}?ref={{encrypt($user->id)}}" class="newuser">
                                          <span class="add-icon"><i class="fa fa-plus"></i></span>
                                          <h4>Add User</h4>
                                         </a>
                                       </div> 
                                               <div class="clearfix"></div>
                                            </li>


                                      @endif

                                  
                                  </ul>
                                <?php }else{ ?>
                                            
                                       <ul>                                 
                                           <li>
                                              <div class='tree-user'>
                                          <a href="{{url('/add-user')}}?ref={{encrypt($user->id)}}" class="newuser">
                                          <span class="add-icon"><i class="fa fa-plus"></i></span>
                                          <h4>Add User</h4>
                                         </a>
                                       </div>  
                                             <div class="clearfix"></div>
                                          </li> 

                                        <li>
                                          <div class='tree-user'>
                                          <a href="{{url('/add-user')}}?ref={{encrypt($user->id)}}" class="newuser">
                                          <span class="add-icon"><i class="fa fa-plus"></i></span>
                                          <h4>Add User</h4>
                                         </a>
                                       </div>  
                                         <div class="clearfix"></div>
                                      </li>     
                                        
                                       </ul>
                                   <?php } ?> 
                                     <div class="clearfix"></div>
                                  </li>    

                                    @if($tree1->count()==1) 



                                       <li>

                                        <div class='tree-user'>
                                          <a href="{{url('/add-user')}}?ref={{encrypt($root->id)}}" class="newuser">
                                          <span class="add-icon"><i class="fa fa-plus"></i></span>
                                          <h4>Add User</h4>
                                         </a>
                                       </div>
                                       
                                       
                                       
                                         <div class="clearfix"></div>
                                      </li>

                                    @endif
                          <?php } ?>   
                       </ul>


                    <?php }else{  ?>

                   <ul>                                 
                       <li>
                        <div class='tree-user'>
                                          <a href="{{url('/add-user')}}?ref={{encrypt($root->id)}}" class="newuser">
                                          <span class="add-icon"><i class="fa fa-plus"></i></span>
                                          <h4>Add User</h4>
                                         </a>
                                       </div> 
                   
                <div class="clearfix"></div>
                </li>
                      <li>
                         <div class='tree-user'>
                                          <a href="{{url('/add-user')}}?ref={{encrypt($root->id)}}" class="newuser">
                                          <span class="add-icon"><i class="fa fa-plus"></i></span>
                                          <h4>Add User</h4>
                                         </a>
                                       </div>
                        
                 <div class="clearfix"></div>
                </li>

                    
                   </ul>

                <?php } ?>
                          
              </li>

           </ul>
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
          </div>
        </section>



        

@endsection
@section('scripts')

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.panzoom/3.2.3/jquery.panzoom.min.js"  crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<!-- <script src="{{ asset('public/web_assets/genealogy/jquery.panzoom.js')}}"></script> -->
<script src="{{ asset('public/web_assets/genealogy/jquery.mousewheel.js')}}"></script>
<script src="{{ asset('public/web_assets/genealogy/treeview.js')}}"></script>
<script>
   $(function(){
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



</script>
@endsection
