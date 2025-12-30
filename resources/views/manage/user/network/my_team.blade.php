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
    width: 15000px;
     height: 1000px; 
    margin: 0 auto;
}
 
 span.uname {
    color: green;
   }


    #treeview-pan{
    width: 15000px !important;
   }
.pan-container 
   {
    overflow-x: scroll !important;
   }


/* Extra small devices (phones, 600px and down) */
@media only screen and (max-width: 600px) {

#genealogy_id {
    width: 15000px;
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
                    <h4>My Unilevel Tree</h4>

                      <div class="card-header-form">
                    @if($back=='yes')
                    
                         <a href="{{url('my-tree')}}" class="btn btn-xs btn-primary pull-right tn" ><i class="fa fa-home"></i> Back</a>
                     
                   
                    @endif

                     <a href="javascript:void(0)" class="zoom-in btn btn-xs btn-primary pull-right mr-10 "><i class="fa fa-plus"></i></a> &nbsp; &nbsp;
      <a href="javascript:void(0)" class="zoom-out btn btn-xs btn-primary pull-right mr-10 "><i class="fa fa-minus"></i></a> &nbsp; &nbsp;
   <a href="javascript:void(0)" class="reset btn btn-xs btn-primary pull-right mr-10 " style="height: 30px" ><i class="material-icons" style="font-size:18px;padding-top:2px; ">refresh</i></a>&nbsp; &nbsp;              
    </div>

                  </div>
                  <div class="card-body">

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

        <div class="pan-container" style="display: block">
                  <div id='treeview-pan' class='pan-wrap' style="transform: matrix(1, 0, 0, 1, 10, 21); backface-visibility: hidden; transform-origin: 50% 50% 0px; cursor: move; transition: none 0s ease 0s;">
                
          <div class="tree" id="genealogy_id">
             <ul>
           <?php   
            $paid="";        
            $root = \App\Models\User::where(['username' =>$username])->first();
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
                                     
                                     
                                     
                                        <li data-id='' >
                                       <a  target="_blank"  href="{{url('register/'.Auth::user()->username)}}"    >
                                          <div class='tree-user'>
                                             <div class ='alert-danger'">
                                                <img src="" class='user-icon'>
                                                <h4> Add<br><span class="uname">+</h4>
                                             </div>
                                             <div class='mypopup'>
                                                <div class='col-md-12 plan-info'>
                                                  <?php
                                               
                                                     
                                                     ?> 
                                                   <div class='clearfix'></div>
                                                </div>
                                                <div class = 'clearfix'></div>
                                             </div>
                                          </div>
                                       </a>
                                       
                                  </li>
                                     
                                     
                                     
                                     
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

                    




                   <div class='clearfix'></div>
                    <div id='tree-loading' >
                      <h2 style="text-align: center;padding-top: 40px;display: none">
                      LOADING YOUR TEAM NETWORK</h2>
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



function get_child(id)
{
//  alert(111);
// alert(id);
  $("<p class='loadingtext'>Loading Data.. Please wait...</p>").insertAfter("[data-id="+id+"] a");
  var msg = "";
  $.ajax({
    type: "POST",
    url: "{{url('get-my-tree')}}",
    data: {
         '_token' : "{{csrf_token()}}",   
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

$(document).on('click','.searchbtn',function(){
   $elm=$(this);
          $elm.hide();
          $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');   
  var userid=$('input[name=userid]').val();
  get_child(userid);

   $(".submit-loading").remove();
            $elm.show();
});
</script>
@endsection
