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
          
           
              <form method="get" action="{{route('level.testing')}}" enctype="multipart/form-data">
             
              <div class="box-body">
               
               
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
          {{--
           <a href="{{ url('admin/level-wise-users/'.$user->id) }}" class="btn btn-warning"><i class="fa fa-eye"></i> Level wise users</a>
                --}}
         
        <!--   <hr> -->
             <div class="form-group">
                <div class="row clearfix">
                 <div class="col-sm-6 ">
                  <div class="text-center"><h4>User Details</h4></div>
                     
                    <table class="table table-bordered">                   
                    
                      <tbody>
                        <tr>
                          <th>Fullname</th>
                          <td>{{$user->first_name.' '.$user->last_name}} ({{$user->id}})</td>
                        </tr>
                        <tr>
                          <th>Email</th>
                          <td>{{$user->email}}</td>
                        </tr>
                        <tr>
                          <th>Account Status</th>
                          <td>@if($user->self_business>0) active @else not active @endif</td>
                        </tr>
                        <tr>
                          <th>Team Business</th>
                          <td>{{$user->team_business}}</td>
                        </tr>
                         <tr>
                          <th>Self Business</th>
                          <td>{{$user->self_business}}</td>
                        </tr>
                         <tr>
                          <th>Restaked Coin</th>
                          <td>{{$restaked_coin}}</td>
                        </tr>
                        <tr>
                          <th>Direct Active Users</th>
                          <td> {{@getDirectActieChilds($user->id)}}</td>
                        </tr>
                      </tbody>
                    </table>
                       
                  </div>

                  <div class="col-sm-6 ">
               <div class="text-center">   <h4>Balance Details</h4></div>
                     
                    <table class="table table-bordered">                   
                    
                      <tbody>
                        
                         <tr>
                          <th>Available Balance</th>
                          <td><b>{{$user->balance}}</b></td>
                        </tr>
                        <tr>
                          <th>Signup Earning</th>
                          <td>{{$signupb}}</td>
                        </tr>
                        <tr>
                          <th>Level Earning</th>
                          <td>{{$levelb}}</td> 
                        </tr>
                         <tr>
                          <th>Daily CC Earning</th>
                          <td>{{$roib}}</td>
                        </tr> <tr>
                          <th>Monthly CC Earning</th>
                          <td>{{$monthly_coin}}</td>
                        </tr>
                        <tr>
                          <th>Restake Earning</th>
                          <td>{{$restaked_earning}}</td>
                        </tr>
                         <tr>
                          <th>Withdraw Amount</th>
                          <td><span class="btn btn-xs btn-danger">{{$withdrawb}}</span></td>
                        </tr>
                      </tbody>
                    </table>
                       
                  </div>
                </div>
            </div> 



              <div class="form-group">
                <div class="row clearfix">
                 <div class="col-sm-12 ">
                  <div class="text-center"> <h4>Self Purchase Packages</h4> </div>

                     <table  class="table table-bordered">
                        <thead>
                             <tr>
                                     <th>User </th>
                                   <th> Package Name</th>
                                  <th> Price </th>
                                  <th> Staking Coin </th>
                                  <th> Invest Date </th>
                                  
                                </tr>
                        </thead>
                        <tbody>                         
                                @if($self_purchase->count()>0)
                                 
                                @foreach($self_purchase as $trs)
                                 <tr>
                                     <td>{{getUserFullName($trs->user_id)}}</td>
                                    <td>{{$trs->package_name}}</td>
                                    <td><b>{{$trs->lend_amount}}</b></td>
                                    <td><b>{{$trs->staking_coin}}</b></td>
                                      <td>{{ ($trs->created_at) }}</td>
                                 </tr>
                                @endforeach

                                @endif

                        </tbody>                  
                      
                    </table>
                 </div>

                 
               </div>
             </div> 


              <div class="form-group">
                <div class="row clearfix">
                

                  <div class="col-sm-12 ">
                     <div class="text-center"><h4>Direct Members Packages</h2></h4>
                       <table  class="table table-bordered">
                        <thead>
                             <tr>
                                     <th>User </th>
                                   <th> Package Name</th>
                                  <th> Price </th>
                                  <th> Staking Coin </th>
                                  <th> Invest Date </th>
                                  
                                </tr>
                        </thead>
                        <tbody>                         
                                @if($directs->count()>0)
                                
                                @foreach($directs as $user)
                                
                                @php

                                $packs=\App\Models\LendingLog::where('user_id',$user->id)->get();
                                @endphp
                               @foreach($packs as $trs1)
                                 <tr>
                                     <td>{{getUserFullName($trs1->user_id)}}</td>
                                    <td>{{$trs1->package_name}}</td>
                                    <td><b>{{$trs1->lend_amount}}</b></td>
                                    <td><b>{{$trs1->staking_coin}}</b></td>
                                      <td>{{ ($trs1->created_at) }}</td>
                                 </tr>
                                 @endforeach

                                @endforeach

                                @endif

                        </tbody>                  
                      
                    </table>
                   
                 </div>
               </div>
             </div> 



            <div class="form-group">
                <div class="row clearfix">
                 <div class="col-sm-12 ">
                  <div class="text-center"> <h4>Signup Income</h4> </div>

                     <table  class="table table-bordered">
                        <thead>
                             <tr>
                                    <th>Amount  </th>
                                    <th>From User  </th>
                                     <th>Description </th> 
                                    <th>Created At </th>
                                  
                                </tr>
                        </thead>
                        <tbody>                         
                                @if($signups->count()>0)
                                 @php
                                   $i=1;
                                 @endphp
                                @foreach($signups as $trs)
                                 <tr>
                                    
                                     <td>{{($trs->amount)}}</td>
                                     <td>{{getUserFullName($trs->from_id)}}</td>
                                    <td>{!!$trs->description!!}</td> 
                                     <td>{{($trs->created_at)}}</td>

                                 </tr>
                                @endforeach

                                @endif

                        </tbody>                  
                      
                    </table>
                 </div>

                  
               </div>
             </div>
             

            <div class="form-group">
                <div class="row clearfix">
                

                  <div class="col-sm-12 ">
                    <div class="text-center"> <h4>Level Income</h4></div>
                     <table  class="table table-bordered">
                        <thead>
                             <tr>
                                    <th>Amount  </th>
                                    <th>From User  </th>
                                    <th>Description </th>
                                    <th>Created At </th>
                                  
                                </tr>
                        </thead>
                        <tbody>                         
                                @if($levels->count()>0)
                                 @php
                                   $i=1;
                                 @endphp
                                @foreach($levels as $trs)
                                 <tr>
                                    
                                     <td>{{($trs->amount)}}</td>
                                     <td>{{getUserFullName($trs->from_id)}}</td>
                                     <td>{!!$trs->description!!}</td>
                                     <td>{{($trs->created_at)}}</td>

                                 </tr>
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
            <!-- /.box -->      
        </div>  




            
            <!-- /.col -->
          </div>
          <!-- /.row -->
        </section>
        <!-- /.content -->
      
  

@endsection



@section('scripts')


@endsection