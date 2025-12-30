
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
span.uname i {
    font-size: 11px;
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

/* Small devices (portrait tablets and large phones, 600px and up) */
@media only screen and (min-width: 600px) {



}

/* Medium devices (landscape tablets, 768px and up) */
@media only screen and (min-width: 768px) {

  



}

/* Large devices (laptops/desktops, 992px and up) */
@media only screen and (min-width: 992px) {

}

/* Extra large devices (large laptops and desktops, 1200px and up) */
@media only screen and (min-width: 1200px) {

}

h4{

   color:black !important;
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
              <h4 class="box-title">Binary Genealogy</h4><a href="javascript:window.history.go(-1);" class="btn btn-sm btn-success pull-right " ><i class="fa fa-reply"></i> Back </a>
            </div>
            <!-- /.box-header -->
              <div class="box-body">
                 <div class="row">
                 <div class="col-md-4">
                 </div>
                  <div class="col-md-4">
                    <div  class="dataTables_filters filter_right">
                    <form action="" method="GET">
                    <div class="input-group">
                    <input type="text" class="form-control" name="userid" placeholder="Enter userid">
                   <button class="btn btn-primary btn-sm searchbtn" type="button" >Search</button>
                    </div>
                    </form>
                    </div>
                  </div>
                   <div class="col-md-4">
                 </div>
                 <hr>
                 </div>
              <div class="pan-container" style="display: block">
           <div id='treeview-pan' class='pan-wrap' >
                <!-- style="transform: matrix(1, 0, 0, 1, 319, 21); backface-visibility: hidden; transform-origin: 50% 50% 0px; cursor: move; transition: none 0s ease 0s;" -->
        <div class="tree" id="genealogy_id">
<?php 
use App\Models\User;
?>

@if(empty($username))

<a href="javascript:void(0)"  class=""  onclick= 'return get_child("<?php echo Auth::user()->username; ?>")'> <i class="fa fa-arrow-left fa-3x"></i> </a>

  <ul>
   <li style="padding-top: 0px">
     <p>
       No user available
     </p>
   </li> 

  </ul>

@else

@if('company' !=$username)


<?php  
 $uparent=User::where('username',$username)->first();

 $refer=User::where('id',$uparent->parent_id)->first();

?>
<a href="javascript:void(0)"  class=""  onclick="return get_child('<?php echo $refer->username; ?>')"> <i class="fa fa-arrow-left fa-3x"></i> </a>

@endif
    <ul>
           <?php   
            $paid="";        
            $root = User::where(['username' =>$username ])->where('id','>',1)->first();
            ?>     
                   <li id="main_id"  data-id='{{$root->id}}' style="padding-top: 0px">
                           <a href="javascript:void(0)" onclick="return false" class="admin_tree" >
                              <div class='tree-user'>
                                 <span class = "{{ isset($root) && $root->status==1? 'alert-success':'alert-danger'}}" > 
                                    <img src="{{userPic($root->id)}}" class='user-icon'>
                                 </span>                                 
                                 <h4> {{$root->username}} <br><span class="uname">{{printUser($root->id)}}</span> </h4>
                                 <div class='mypopup mypopup{{$root->id}}'>
                                    <div class='col-md-12 plan-info'>
                                     <?php
                                 echo "<h5>".strtoupper("$root->first_name $root->last_name")." </h5>";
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
                                             <div   class = "{{ isset($user) && $user->status==1? 'alert-success':'alert-danger'}}">
                                                 <img src="{{userPic($user->id)}}" class='user-icon'>
                                                <h4> {{$user->username}}    <br><span class="uname">{{printUser($user->id)}}</span></h4>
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
                                             <div class = "{{ isset($user1) && $user1->status==1? 'alert-success':'alert-danger'}}">
                                                 <img src="{{userPic($user1->id)}}" class='user-icon'>
                                                <h4 style='color:black;'> {{$user1->username}}  <br><span class="uname">{{printUser($user1->id)}}</span></h4>
                                             </div>
                                             <div class='mypopup mypopup{{$user1->id}}'>
                                                <div class='col-md-12 plan-info'>
                                                  <?php
                                                  echo  "<h5>".strtoupper("$user1->first_name $user1->last_name")." </h5> ";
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

                                      {{--       
                                       <li>
                                         <div class='tree-user'>
                                          <a href="{{url('/add-user')}}?parentid={{$user->id}}&pos=L" class="newuser">
                                          <span class="add-icon"><i class="fa fa-plus"></i></span>
                                          <h4>Add</h4>
                                         </a>
                                       </div>
                                       <div class="clearfix"></div>
                                    </li>   --}}
                              <?php } ?>

                          <?php 
                           // right User
                             $user1 = User::where(['parent_id'=>$user->id,'position'=>'R'])->first();
                             if(!empty($user1))
                             { ?>
                                     <li data-id='{{$user1->id}}' >
                                       <a  href="javascript:void(0)" onclick="return get_child('{{$user1->username}}')"  >
                                          <div class='tree-user'>
                                             <div class = "{{ isset($user1) && $user1->status==1? 'alert-success':'alert-danger'}}">
                                                 <img src="{{userPic($user1->id)}}" class='user-icon'>
                                                <h4 > {{$user1->username}} <br><span class="uname">{{printUser($user1->id)}}</span> </h4>
                                             </div>
                                             <div class='mypopup mypopup{{$user1->id}}'>
                                                <div class='col-md-12 plan-info'>
                                                  <?php
                                                  echo  "<h5>".strtoupper("$user1->first_name $user1->last_name")." </h5> ";
                                                     printUserTreeAdmin($user1->id);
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

                              {{--           
                                     <li> 
                                      <div class='tree-user'>
                                      <a href="{{url('/add-user')}}?parentid={{$user->id}}&pos=R" class="newuser">
                                          <span class="add-icon"><i class="fa fa-plus"></i></span>
                                          <h4>Add </h4>
                                         </a>
                                       </div>
                                       <div class="clearfix"></div>
                                    </li>   --}}  
                              <?php } ?>

                               </ul>
                             <div class="clearfix"></div>
                             
                            </li>   

                    <?php }else{  ?>  

                      <li>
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
                            {{-- <li> 
                                <div class='tree-user'>
                              <a href="{{url('/add-user')}}?parentid={{$root->id}}&pos=L" class="newuser">
                                <span class="add-icon"><i class="fa fa-plus"></i></span>
                                <h4>Add </h4>
                               </a>
                             </div>
                             <div class="clearfix"></div>
                          </li>  --}}  
                    <?php } ?>

               <?php 
             // right User
               $Ruser = User::where(['parent_id'=>$root->id,'position'=>'R'])->first();
               if(!empty($Ruser))
               { ?>
                                     <li data-id='{{$Ruser->id}}' >
                                       <a  href="javascript:void(0)" onclick="return get_child('{{$Ruser->username}}')"  >
                                          <div class='tree-user'>
                                             <div class = "{{ isset($Ruser) && $Ruser->status==1? 'alert-success':'alert-danger'}}">
                                                 <img src="{{userPic($Ruser->id)}}" class='user-icon'>
                                                <h4> {{$Ruser->username}} <br><span class="uname">{{printUser($Ruser->id)}}</span> </h4>
                                             </div>
                                             <div class='mypopup mypopup{{$Ruser->id}}'>
                                                <div class='col-md-12 plan-info'>
                                                  <?php
                                                  echo  "<h5>".strtoupper("$Ruser->first_name $Ruser->last_name")." </h5> ";
                                                     printUserTreeAdmin($Ruser->id);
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
                                             <div class = "{{ isset($ruser1) && $ruser1->status==1? 'alert-success':'alert-danger'}}">
                                                 <img src="{{asset('public/web_assets/user/user.png')}}" class='user-icon'>
                                                <h4> {{$ruser1->username}} <br><span class="uname">{{printUser($ruser1->id)}}</span> </h4>
                                             </div>
                                             <div class='mypopup mypopup{{$ruser1->id}}'>
                                                <div class='col-md-12 plan-info'>
                                                  <?php
                                                  echo  "<h5>".strtoupper("$ruser1->first_name $ruser1->last_name")." </h5> ";
                                                     printUserTreeAdmin($ruser1->id);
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
                                     {{-- <li> 
                                        <div class='tree-user'>
                                      <a href="{{url('/add-user')}}?parentid={{$Ruser->id}}&pos=L" class="newuser">
                                          <span class="add-icon"><i class="fa fa-plus"></i></span>
                                          <h4>Add</h4>
                                         </a>
                                       </div>
                                       <div class="clearfix"></div>
                                    </li> --}}  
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
                                             <div class = "{{ isset($ruser1) && $ruser1->status==1? 'alert-success':'alert-danger'}}">
                                                 <img src="{{userPic($ruser1->id)}}" class='user-icon'>
                                                <h4> {{$ruser1->username}} <br><span class="uname">{{printUser($ruser1->id)}}</span> </h4>
                                             </div>
                                             <div class='mypopup mypopup{{$ruser1->id}}'>
                                                <div class='col-md-12 plan-info'>
                                                  <?php
                                                  echo  "<h5>".strtoupper("$ruser1->first_name $ruser1->last_name")." </h5> ";
                                                     printUserTreeAdmin($ruser1->id);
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
                                       {{--<li>
                                         <div class='tree-user'>
                                        <a href="{{url('/add-user')}}?parentid={{$Ruser->id}}&pos=R" class="newuser">
                                          <span class="add-icon"><i class="fa fa-plus"></i></span>
                                          <h4>Add</h4>
                                         </a>
                                       </div>
                                       <div class="clearfix"></div>
                                    </li>--}}  
                              <?php } ?>

                               </ul>
                        <div class="clearfix"></div>                               
                                     
              </li>   
        <?php }else{  ?> 

            <li>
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

        {{--          
                 <li> 
               <div class='tree-user'>
                  <a href="{{url('/add-user')}}?parentid={{$root->id}}&pos=R" class="newuser">
                          <span class="add-icon"><i class="fa fa-plus"></i></span>
                          <h4>Add</h4>
                         </a>
                       </div>
                       <div class="clearfix"></div>
                    </li> --}}  
        <?php } ?>

         </ul>
       <div class="clearfix"></div>
  </li>
        
                     </ul>
 @endif     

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
  window.location.href = '{{ url("/admin/") }}/user/binary_tree/'+id;
  // $("<p class='loadingtext'>Loading Data.. Please wait...</p>").insertAfter("[data-id="+id+"] a");
  // var msg = "";
  // $.ajax({
  //   type: "POST",
  //   url: "{{route('get.user.binary.tree')}}",
  //   data: {
  //        '_token' : "{{csrf_token()}}",   
  //        'username' : id,   
  //   },
  //   cache: false,
  //   beforeSend: function(){ $("#loading").show();},
  //   success: function(msg)
  //   {
  //     $('p.loadingtext').remove();
  //     $('#genealogy_id').empty().append(msg);
  //     return false;
  //   }
  // });
  // return false;
}


</script>
@endsection               