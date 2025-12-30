@extends('layouts.user.app')
@section('title')
    | {{ $page_title }}
@endsection
@section('content')
   <section class="section">
          <ul class="breadcrumb breadcrumb-style ">
            <li class="breadcrumb-item">
              <h4 class="page-title m-b-0">Income Summary</h4>
            </li>
            
          </ul>
          <div class="section-body">
            <div class="row mt-sm-4">
              <div class="col-12 col-md-12 col-lg-6">
                
                <div class="card">
                  <div class="card-header">
                    <h4>Personal Details</h4>
                  </div>
                  <div class="card-body">
                    <div class="py-4">
                      <p class="clearfix">
                        <span class="float-left">
                          Full Name
                        </span>
                        <span class="float-right text-muted">
                           {{$user->first_name.' '.$user->last_name}} ({{$user->id}})
                        </span>
                      </p>
                      <p class="clearfix">
                        <span class="float-left">
                          Email
                        </span>
                        <span class="float-right text-muted">
                          {{$user->email}}
                        </span>
                      </p>
                      <p class="clearfix">
                        <span class="float-left">
                         Account Status
                        </span>
                        <span class="float-right text-muted">
                            @if($user->self_business>0) active @else not active @endif
                        </span>
                      </p> 
                      <p class="clearfix">
                        <span class="float-left">
                        Team Business
                        </span>
                        <span class="float-right text-muted">
                           {{$user->team_business}} (in USD)
                        </span>
                      </p> 

                       <p class="clearfix">
                        <span class="float-left">
                        Self Business
                        </span>
                        <span class="float-right text-muted">
                           {{$user->self_business}} (in USD)
                        </span>
                      </p> 

                     

                       <p class="clearfix">
                        <span class="float-left">
                       Direct Active Users
                        </span>
                        <span class="float-right text-muted">
                          {{@getDirectActieChilds($user->id)}}
                        </span>
                      </p> 
                     
                      
                    </div>
                  </div>
                </div>
                
              </div>
              <div class="col-12 col-md-12 col-lg-6">
                 <div class="card">
                  <div class="card-header">
                    <h4>Income Details</h4>
                  </div>
                  <div class="card-body">
                    <div class="py-4">
                      <p class="clearfix">
                        <span class="float-left">
                         Available Balance
                        </span>
                        <span class="float-right text-muted">
                           <b>{{$user->balance}}</b>
                        </span>
                      </p>
                      <p class="clearfix">
                        <span class="float-left">
                          Referral Earning
                        </span>
                        <span class="float-right text-muted">
                           {{$signupb}}
                        </span>
                      </p>
                      <p class="clearfix">
                        <span class="float-left">
                        Level Earning
                        </span>
                        <span class="float-right text-muted">
                            {{$levelb}}
                        </span>
                      </p> 
                      <p class="clearfix">
                        <span class="float-left">
                        Daily Token Earning
                        </span>
                        <span class="float-right text-muted">
                           {{$roib}}
                        </span>
                      </p> 
                       
                      
                     <p class="clearfix">
                        <span class="float-left">
                      Withdraw Amount
                        </span>
                        <span class="float-right text-muted">
                          <span class="btn btn-xs btn-danger">{{$withdrawb}}</span>
                        </span>
                      </p>   

                       
                     
                      
                    </div>
                  </div>
                </div>
                
              </div>
            </div>
          </div>


       
          @if(!empty($user))
        
          <div class="section-body">
            
            <div class="row">
              <div class="col-12">
                <div class="card">
                  <div class="card-header">
                    <h4> Self Purchase Packages</h4>
                    <div class="card-header-form">
                        
                    </div>
                  </div>
                    <div class="card-body p-2">
                    <div class="table-responsive">
                      <table class="table table-bordered  table-striped1" id="example44">
                       <thead>
                                <tr>
                                 <th>User </th>
                                   <th> Package Name</th>
                                  <th> Price </th>
                                  <th> Staking Token </th>
                                  <th> Invest Date </th>


                                </tr>
                            </thead>
                            <tbody class="package_list">
                               @if($self_purchase->count()>0)
                                 
                                @foreach($self_purchase as $trs)
                                 <tr>
                                     <td>{{getUserFullName($trs->user_id)}}</td>
                                    <td>{{$trs->package_name}}</td>
                                    <td><b>{{$trs->lend_amount}}</b></td>
                                    <td><b>{{$trs->staking_token}}</b></td>
                                      <td>{{ ($trs->created_at) }}</td>
                                 </tr>
                                @endforeach

                                @endif



                            </tbody>
                      
                         
                      </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>
           
          </div>


            <div class="section-body">
            
            <div class="row">
              <div class="col-12">
                <div class="card">
                  <div class="card-header">
                    <h4> Direct Members Packages</h4>
                    <div class="card-header-form">
                        
                    </div>
                  </div>
                    <div class="card-body p-2">
                    <div class="table-responsive">
                      <table class="table table-bordered  table-striped1" id="example44">
                       <thead>
                                <tr>
                                    <th>User </th>
                                   <th> Package Name</th>
                                  <th> Price </th>
                                  <th> Staking Token </th>
                                  <th> Invest Date </th>

                                </tr>
                            </thead>
                            <tbody class="package_list">
                                @if($directs->count()>0)
                                
                                @foreach($directs as $user)
                                
                                @php

                                $packs=\App\Models\LendingLog::where('user_id',$user->id)->get();
                                @endphp
                               @foreach($packs as $trs1)
                                 <tr>
                                     <td>
                                      {{getUserFullName($trs1->user_id)}}
                                      [{{getUserName($trs1->user_id)}}]
                                    </td>
                                    <td>{{$trs1->package_name}}</td>
                                    <td><b>{{$trs1->lend_amount}}</b></td>
                                    <td><b>{{$trs1->staking_token}}</b></td>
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
              </div>
            </div>
           
          </div>



            <div class="section-body">
            
            <div class="row">
              <div class="col-12">
                <div class="card">
                  <div class="card-header">
                    <h4> Referral Income</h4>
                    <div class="card-header-form">
                        
                    </div>
                  </div>
                    <div class="card-body p-2">
                    <div class="table-responsive">
                      <table class="table table-bordered  table-striped1" id="example44">
                       <thead>
                                <tr>
                                      <th>Amount  </th>
                                    <th>From User  </th>
                                     <th>Description </th> 
                                    <th>Created At </th>

                                </tr>
                            </thead>
                            <tbody class="package_list">
                                @if($signups->count()>0)
                                 @php
                                   $i=1;
                                 @endphp
                                @foreach($signups as $trs)
                                 <tr>
                                    
                                     <td>{{($trs->amount)}}</td>
                                     <td>
                                      {{getUserFullName($trs->from_id)}}
                                        [{{getUserName($trs->from_id)}}]
                                    </td>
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
              </div>
            </div>
           
          </div>



            <div class="section-body">
            
            <div class="row">
              <div class="col-12">
                <div class="card">
                  <div class="card-header">
                    <h4> Level Income</h4>
                    <div class="card-header-form">
                        
                    </div>
                  </div>
                    <div class="card-body p-2">
                    <div class="table-responsive">
                      <table class="table table-bordered  table-striped1" id="example44">
                       <thead>
                                <tr>
                                      <th>Amount  </th>
                                    <th>From User  </th>
                                     <th>Description </th> 
                                    <th>Created At </th>

                                </tr>
                            </thead>
                            <tbody class="package_list">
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
              </div>
            </div>
           
          </div>

          @endif

        </section>


@endsection
