@extends('layouts.admin.app')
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
   background: #ff7300;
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
  
    border: 1px solid transparent;
    background: transparent;
    border-radius: 10px;
  }

</style>

@endsection
@section('content')

<!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="me-auto">
                    <h4 class="page-title">{{ $page_title }}</h4>
                    <div class="d-inline-block align-items-center">
                        <nav>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{url('admin/home')}}"><i class="mdi mdi-home-outline"></i></a></li>
                                <li class="breadcrumb-item active" aria-current="page">User Tree</li>
                            </ol>
                        </nav>
                    </div>
                </div>
                
            </div>
        </div>

        <!-- Main content -->
        <section class="content">
          <div class="row">

            <div class="col-lg-12 col-12">
            <div class="box">
            <div class="box-header with-border">
              <h4 class="box-title">Network</h4><a href="javascript:window.history.go(-1);" class="btn btn-sm btn-success pull-right " ><i class="fa fa-reply"></i> Back </a>
            </div>
            <!-- /.box-header -->
          
          
              <div class="box-body">
               
              <div class="pan-container" style="display: block">
                  <div id='treeview-pan' class='pan-wrap' style="transform: matrix(1, 0, 0, 1, 319, 21); backface-visibility: hidden; transform-origin: 50% 50% 0px; cursor: move; transition: none 0s ease 0s;">
                
                     <div class="tree" id="genealogy_id">
             <ul>
           <?php   
            $paid="";        
            $root = \App\Models\User::where(['username' =>$username ])->first();
            ?>     
                        <li id="main_id"  data-id='{{$root->id}}' style="padding-top: 0px">
                           <a href="{{url('admin/user/tree/'.$root->username)}}" class="admin_tree" class = ' alert-success'>
                              <div class='tree-user'>
                                
                                 @if($root->self_business>0)
                                   <span class = 'alert-success' > 
                                      <img src="{{asset('public/web_assets/user/user.png')}}" class='user-icon'>
                                      
                                   </span>  
                                   @else
                                    <div class = 'alert-danger'>
                                           <img src="{{asset('public/web_assets/user/unpaid.png')}}" class='user-icon'>      
                                                                        
                                      </div>
                                   @endif 


                                 <h4> {{$root->username}} </h4>
                                 <div class='mypopup mypopup{{$root->id}}'>
                                    <div class='col-md-12 plan-info'>
                                     <?php
                                 echo "<h5>".strtoupper("$root->first_name $root->last_name")." </h5> $paid";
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
                             ?>
                                 <ul>
                                    <?php 
                                       foreach($tree1 as $user)
                                       { ?>
                                     <li data-id='{{$user->id}}' >
                                       <a  href="{{url('admin/user/tree/'.$user->username)}}"   class = 'alert-success'>
                                          <div class='tree-user'>
                                              @if($user->self_business>0)
                                             <span class = 'alert-success' > 
                                                <img src="{{asset('public/web_assets/user/user.png')}}" class='user-icon'>
                                                 <h4> {{$user->username}} </h4>
                                             </span>  
                                             @else
                                              <div class = 'alert-danger'>
                                                     <img src="{{asset('public/web_assets/user/unpaid.png')}}" class='user-icon'>      
                                                      <h4> {{$user->username}} </h4>                             
                                                </div>
                                             @endif 
                                             <div class='mypopup mypopup{{$user->id}}'>
                                                <div class='col-md-12 plan-info'>
                                                  <?php
                                                  echo  "<h5>".strtoupper("$user->first_name $user->last_name")." </h5> $paid";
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
                                          { ?>

                                            <ul>
                                               <?php 
                                       foreach($tree2 as $user)
                                       { ?>
                                     <li data-id='{{$user->id}}' >
                                       <a  href="{{url('admin/user/tree/'.$user->username)}}"   class = 'alert-success'>
                                          <div class='tree-user'>
                                              @if($user->self_business>0)
                                             <span class = 'alert-success' > 
                                                <img src="{{asset('public/web_assets/user/user.png')}}" class='user-icon'>
                                                 <h4> {{$user->username}} </h4>
                                             </span>  
                                             @else
                                              <div class = 'alert-danger'>
                                                     <img src="{{asset('public/web_assets/user/unpaid.png')}}" class='user-icon'>      
                                                      <h4> {{$user->username}} </h4>                             
                                                </div>
                                             @endif 
                                             <div class='mypopup mypopup{{$user->id}}'>
                                                <div class='col-md-12 plan-info'>
                                                  <?php
                                                  echo  "<h5>".strtoupper("$user->first_name $user->last_name")." </h5> $paid";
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
                       <div class='clearfix'></div>
                        </div>
                     <div class='clearfix'></div>
                  </div>
                  <div class='clearfix'></div>
               </div>
                
               
              </div>

             
              <!-- /.box-body -->
              <div class="box-footer text-center">
               
               
              </div>  
            
            </div>
            <!-- /.box -->      
        </div>  




            
            <!-- /.col -->
          </div>
          <!-- /.row -->
        </section>
        <!-- /.content -->
      
  

@endsection


@section('scripts')

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.panzoom/3.2.3/jquery.panzoom.min.js" integrity="sha512-Qa/wLxf5ZtzGUcPBlaRGJhvXe2vDq2LwnXMVdyFdETpI7RnPT6du7XEP2qA4/ZOPywzUdF6eBoq7A7wz9X+5jg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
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