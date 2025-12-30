@extends('layouts.admin.app')
@section('title')
    | {{ $page_title }}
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
                              <!--   <li class="breadcrumb-item active" aria-current="page">Change Password</li> -->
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
              <h4 class="box-title">Testing</h4>
            </div>
            <!-- /.box-header -->
          
           
              <form method="get" action="{{route('level.wise.testing')}}" enctype="multipart/form-data">
             
              <div class="box-body">
               
               
                  @if (session('error')) 
                        <div class="alert alert-danger  alert-dismissible">
                          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button> 
                            {{ session('error') }}
                        </div>
                    @endif
              <div class="form-group">
                <div class="row clearfix">
                 <div class="col-sm-4">
                        <label>Username<span class="text-danger"></span></label>
                     
                    <div class="input-group">
                        <input type="text" name="username" required="" class="form-control" placeholder="Enter Username"  value="{{$username}}" />
                     {{--   <div class="input-group-append">
                          <div class="input-group-text">
                           <a href="javascript:void(0)" ><i class="fa fa-user "></i></a> 
                          </div>
                        </div>--}}
                      </div>
                        
                  </div>
                  <div class="col-sm-8 ">
                    <br>
                      <button type="submit" class="btn btn-primary btn-sm btn4">
                   Search
                </button>
                        
                  </div>
                </div>
            </div> 
          
            
          @if(!empty($user))
          
          <hr>
         <div class="form-group">
                <div class="row clearfix">
                 <div class="col-sm-12 ">
                  <div class="text-center"><h4>User Details</h4></div>
                     
                    <table class="table table-bordered">                   
                    
                      <tbody>
                        <tr>
                          <th>Full Name</th>
                          <td>{{$user->first_name.' '.$user->last_name}} ({{$user->id}})</td>
                      
                          <th>Level Earning</th>
                          <td><b>{{$levelb}}</b></td> 
                       
                          <th>Direct Active Users</th>
                          <td> {{@getDirectActieChilds($user->id)}}</td>
                        </tr>
                        
                      </tbody>
                    </table>
                       
                  </div>
                 {{--
                  <div class="col-sm-6 ">
               <div class="text-center">   <h4>Balance Details</h4></div>
                     
                    <table class="table table-bordered">                   
                    
                      <tbody>
                        
                        
                        <tr>
                          <th>Level Earning</th>
                          <td><b>{{$levelb}}</b></td> 
                        </tr>
                       <!--  <tr>
                          <th>Direct Active Users</th>
                          <td> {{@getDirectActieChilds($user->id)}}</td>
                        </tr> -->
                        
                      </tbody>
                    </table>
                       
                  </div>
                  --}}
                </div>
            </div> 


            <div class="form-group">
                <div class="row clearfix">
                 <div class="col-sm-12 ">
                  <div class="text-center"> <h4>Level Report</h4> </div>

                     <table  class="table table-bordered">
                        <thead>
                             <tr>
                                <th>Level  </th>
                                <th> Commission % </th>
                                 <th> Required Direct Users </th>
                                 <th> Active Users </th>
                                <th>Staked Coin (CC) </th>
                               
                                <th>Earning (CC) </th>
                                <th>Actions </th>
                              </tr>
                        </thead>
                        <tbody>                         
                        @if($levels->count()>0)
                        
                          @foreach($levels as $trs)   
  
                          <?php   
                              
                              $earned=earningByLevel($user->id,$trs->id);

                             if($trs->id==1)
                              {                              
                                $list=getLevelWiseActiveReferrals($user->id);
                                $total_staking=getLevelWiseStaking($list);

                              }
                              elseif ($trs->id==2) {
                                  $list1=getLevelWiseActiveReferrals($user->id);
                                  $list= getAllReferrals($list1);                             
                                  $total_staking=getLevelWiseStaking($list);
                              }
                               elseif ($trs->id==3) {
                                  $list1=getLevelWiseActiveReferrals($user->id);
                                  $list2= getAllReferrals($list1);                             
                                  $list= getAllReferrals($list2);                             
                                  $total_staking=getLevelWiseStaking($list);
                              }
                               elseif ($trs->id==4) {
                                  $list1=getLevelWiseActiveReferrals($user->id);
                                  $list2= getAllReferrals($list1);                             
                                  $list3= getAllReferrals($list2);                             
                                  $list= getAllReferrals($list3);                               
                                  $total_staking=getLevelWiseStaking($list);
                              }
                               elseif ($trs->id==5) {
                                  $list1=getLevelWiseActiveReferrals($user->id);
                                  $list2= getAllReferrals($list1);                             
                                  $list3= getAllReferrals($list2);                             
                                  $list4= getAllReferrals($list3);                     
                                  $list= getAllReferrals($list4);                     
                                  $total_staking=getLevelWiseStaking($list);
                              }
                               elseif ($trs->id==6) {
                                  $list1=getLevelWiseActiveReferrals($user->id);
                                  $list2= getAllReferrals($list1);                             
                                  $list3= getAllReferrals($list2);                             
                                  $list4= getAllReferrals($list3);                     
                                  $list5= getAllReferrals($list4);                     
                                  $list= getAllReferrals($list5);                     
                                  $total_staking=getLevelWiseStaking($list);
                              }
                               elseif ($trs->id==7) {
                                  $list1=getLevelWiseActiveReferrals($user->id);
                                  $list2= getAllReferrals($list1);                             
                                  $list3= getAllReferrals($list2);                             
                                  $list4= getAllReferrals($list3);                     
                                  $list5= getAllReferrals($list4);                     
                                  $list6= getAllReferrals($list5);                     
                                  $list= getAllReferrals($list6);                     
                                  $total_staking=getLevelWiseStaking($list);
                              }
                               elseif ($trs->id==8) {
                                  $list1=getLevelWiseActiveReferrals($user->id);
                                  $list2= getAllReferrals($list1);                             
                                  $list3= getAllReferrals($list2);                             
                                  $list4= getAllReferrals($list3);                     
                                  $list5= getAllReferrals($list4);                     
                                  $list6= getAllReferrals($list5);                     
                                  $list7= getAllReferrals($list6);                     
                                  $list= getAllReferrals($list7);                   
                                                    
                                  $total_staking=getLevelWiseStaking($list);
                              }
                                elseif ($trs->id==9) {
                                  $list1=getLevelWiseActiveReferrals($user->id);
                                  $list2= getAllReferrals($list1);                             
                                  $list3= getAllReferrals($list2);                             
                                  $list4= getAllReferrals($list3);                     
                                  $list5= getAllReferrals($list4);                     
                                  $list6= getAllReferrals($list5);                     
                                  $list7= getAllReferrals($list6);                     
                                  $list8= getAllReferrals($list7);                   
                                  $list= getAllReferrals($list8);                   
                                  $total_staking=getLevelWiseStaking($list);
                              }
                              elseif ($trs->id==10) {
                                  $list1=getLevelWiseActiveReferrals($user->id);
                                  $list2= getAllReferrals($list1);                             
                                  $list3= getAllReferrals($list2);                             
                                  $list4= getAllReferrals($list3);                     
                                  $list5= getAllReferrals($list4);                     
                                  $list6= getAllReferrals($list5);                     
                                  $list7= getAllReferrals($list6);                     
                                  $list8= getAllReferrals($list7);                   
                                  $list9= getAllReferrals($list8);                     
                                  $list= getAllReferrals($list9);                     
                                  $total_staking=getLevelWiseStaking($list);
                              }
                               elseif ($trs->id==11) {
                                  $list1=getLevelWiseActiveReferrals($user->id);
                                  $list2= getAllReferrals($list1);                             
                                  $list3= getAllReferrals($list2);                             
                                  $list4= getAllReferrals($list3);                     
                                  $list5= getAllReferrals($list4);                     
                                  $list6= getAllReferrals($list5);                     
                                  $list7= getAllReferrals($list6);                     
                                  $list8= getAllReferrals($list7);                   
                                  $list9= getAllReferrals($list8);                     
                                  $list10= getAllReferrals($list9);                  
                                  $list= getAllReferrals($list10);                  
                                  $total_staking=getLevelWiseStaking($list);
                              }
                              elseif ($trs->id==12) {
                                  $list1=getLevelWiseActiveReferrals($user->id);
                                  $list2= getAllReferrals($list1);                             
                                  $list3= getAllReferrals($list2);                             
                                  $list4= getAllReferrals($list3);                     
                                  $list5= getAllReferrals($list4);                     
                                  $list6= getAllReferrals($list5);                     
                                  $list7= getAllReferrals($list6);                     
                                  $list8= getAllReferrals($list7);                   
                                  $list9= getAllReferrals($list8);                     
                                  $list10= getAllReferrals($list9);                  
                                  $list11= getAllReferrals($list10);                    
                                  $list= getAllReferrals($list11);                    
                                  $total_staking=getLevelWiseStaking($list);
                              }
                              elseif ($trs->id==13) {
                                  $list1=getLevelWiseActiveReferrals($user->id);
                                  $list2= getAllReferrals($list1);                             
                                  $list3= getAllReferrals($list2);                             
                                  $list4= getAllReferrals($list3);                     
                                  $list5= getAllReferrals($list4);                     
                                  $list6= getAllReferrals($list5);                     
                                  $list7= getAllReferrals($list6);                     
                                  $list8= getAllReferrals($list7);                   
                                  $list9= getAllReferrals($list8);                     
                                  $list10= getAllReferrals($list9);                  
                                  $list11= getAllReferrals($list10);                    
                                  $list12= getAllReferrals($list11);                  
                                  $list= getAllReferrals($list12);                  
                                  $total_staking=getLevelWiseStaking($list);
                              }
                              elseif ($trs->id==14) {
                                  $list1=getLevelWiseActiveReferrals($user->id);
                                  $list2= getAllReferrals($list1);                             
                                  $list3= getAllReferrals($list2);                             
                                  $list4= getAllReferrals($list3);                     
                                  $list5= getAllReferrals($list4);                     
                                  $list6= getAllReferrals($list5);                     
                                  $list7= getAllReferrals($list6);                     
                                  $list8= getAllReferrals($list7);                   
                                  $list9= getAllReferrals($list8);                     
                                  $list10= getAllReferrals($list9);                  
                                  $list11= getAllReferrals($list10);                    
                                  $list12= getAllReferrals($list11);                  
                                  $list13= getAllReferrals($list12);                     
                                  $list= getAllReferrals($list13);                     
                                  $total_staking=getLevelWiseStaking($list);
                              }
                              elseif ($trs->id==15) {
                                  $list1=getLevelWiseActiveReferrals($user->id);
                                  $list2= getAllReferrals($list1);                             
                                  $list3= getAllReferrals($list2);                             
                                  $list4= getAllReferrals($list3);                     
                                  $list5= getAllReferrals($list4);                     
                                  $list6= getAllReferrals($list5);                     
                                  $list7= getAllReferrals($list6);                     
                                  $list8= getAllReferrals($list7);                   
                                  $list9= getAllReferrals($list8);                     
                                  $list10= getAllReferrals($list9);                  
                                  $list11= getAllReferrals($list10);                    
                                  $list12= getAllReferrals($list11);                  
                                  $list13= getAllReferrals($list12);                     
                                  $list14= getAllReferrals($list13);                 
                                  $list= getAllReferrals($list14);                 
                                  $total_staking=getLevelWiseStaking($list);
                              }
                           ?>
                           @if(count($list)>0)
                                 <tr>                                    
                                     <td>Level-{{$trs->id}}</td>                                     
                                     <td>{{$trs->commission}}</td>
                                     <td>{{$trs->direct_referrals}}</td>
                                     <td>{{@count($list)}}   </td>
                                     <td>{{$total_staking}}</td>                                     
                                     <td>{{$earned}}</td>
                                     <td>
                                        <button data-level="{{$trs->id}}" data-users="{{json_encode($list)}}" class="btn btn-primary btn-xs view_users">
                                             view users
                                         </button>
                                         @if($earned>0)
                                        <button data-level="{{$trs->id}}"  data-uid="{{$user->id}}" class="btn btn-info btn-xs view_earning">
                                             view earning
                                         </button>
                                         @endif
                                       
                                     </td>

                                 </tr> 
                            @endif 
                            @endforeach 

                          @endif

                        </tbody>                  
                      
                    </table>
                 </div>

                  
               </div>
             </div>
             
   
            
        @endif      

                
               
              </div>

             
              <!-- /.box-body -->
            <!--   <div class="box-footer text-center">
               
               
              </div>  --> 
           
            </div>
            <!-- /.box    -->      
        </div>  




            
            <!-- /.col -->
          </div>
          <!-- /.row -->
        </section>
        <!-- /.content      tabindex="-1" role="dialog" aria-labelledby="comLabel" aria-hidden="true"-->
                                   

  <div id="userDataModal" class="modal center-modals fade"  role="dialog" aria-labelledby="comLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
            
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title" id="user_title"> </h4>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        
        <div class="modal-body">               
              <div class="box-body">

                 <div class="row my-15">
                     
                  <div class="col-md-12">
                      <div  id="user_data_list">
                 
                         </div>
                  </div>
                
                </div>
              </div>
        </div>
        <div class="modal-footer text-center">
       
        </div>
      </div>
    </div>
  </div>

<div id="earningDataModal" class="modal center-modals fade"  role="dialog" aria-labelledby="comLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" >
            
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title" id="earning_title"> </h4>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        
        <div class="modal-body">               
              <div class="box-body">

                 <div class="row my-15">
                     
                  <div class="col-md-12">
                      <div id="earning_data_list">
                 
                         </div>
                  </div>
                
                </div>
              </div>
        </div>
        <div class="modal-footer text-center">
       
        </div>
      </div>
    </div>
  </div>
@endsection



@section('scripts')

<script type="text/javascript">
  



$(document).on('click', '.view_users', function(e)
{
     e.preventDefault();
        var _token = $("meta[name='csrf-token']").attr("content");
        var level=$(this).attr('data-level');
        var users=$(this).attr('data-users');
        $("#user_data_list").html('');
         // $elm=$(this);
         // $elm.hide();
         // $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');        
           $.ajax({
            method:"POST",
            url:"{{route('view_users')}}",
            data:{level:level,users:users,_token:_token},
            success:function(data)
            {
               var data = jQuery.parseJSON(data);
                $("#user_data_list").html(data.html);
                $("#user_title").html(data.title);
                 $("#userDataModal").modal('show');
           // $(".submit-loading").remove();
           // $elm.show();
          // 
            
            }
        });
     
          
    
});

  
$(document).on('click', '.view_earning', function(e)
{
     e.preventDefault();
        var _token = $("meta[name='csrf-token']").attr("content");
        var uid=$(this).attr('data-uid');       
        var level=$(this).attr('data-level');       
        $("#earning_data_list").html('');
         // $elm=$(this);
         // $elm.hide();
         // $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');        
           $.ajax({
            method:"POST",
            url:"{{route('view_earning')}}",
            data:{uid:uid,level:level,_token:_token},
            success:function(data)
            {
               var data = jQuery.parseJSON(data);
                $("#earning_data_list").html(data.html);
                $("#earning_title").html(data.title);
                 $("#earningDataModal").modal('show');
           // $(".submit-loading").remove();
           // $elm.show();
          // 
            
            }
        });
     
          
    
});


</script>
@endsection