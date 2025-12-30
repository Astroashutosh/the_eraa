@extends('layouts.user.app')
@section('title') | {{ $page_title }}@endsection

@section('content')

     <section class="section">
          <ul class="breadcrumb breadcrumb-style ">
            <li class="breadcrumb-item">
              <h4 class="page-title m-b-0">{{ $page_title }}</h4>
            </li>
          
            <li class="breadcrumb-item">
              <a href="">
                <i data-feather="home"></i></a>
            </li>
           
          </ul>
          <div class="section-body">
            
            <div class="row">
              <div class="col-12">
                <div class="card">
                  <div class="card-header">
                    <h4>My Directs</h4>
                   {{-- <div class="card-header-form">
                         <a href="javascript:void(0)" class="btn btn-xs btn-primary pull-right tn" data-bs-toggle="modal" data-bs-target="#trModel"><i class="fa fa-plus"></i> Add New Request</a>
                   
                    </div>--}}
                  </div>
                  <div class="card-body p-2">
                    <div class="table-responsive">
                      <table class="table table-bordered  table-striped1" id="example">
                        <thead>
                         <tr>
                         <th>UserId</th>
                         <th>Wallet Address</th>
                         <th>Position</th>
                        <th>Left Business</th>
                        <th>Right Business</th>
                        <th>Register Date </th>
                       
                        </tr>
                      </thead>
                      <tbody>
                        
                          @if($users->count()>0)
                               
                                @foreach($users as $user)
                                 <tr>
                                 <td>{{$user->username}}</td>  
                                 <td>   
                                 {{-- <img alt="image" src="{{asset('public/uploads/user/'.$user->image)}}" class="rounded-circle"  style="width:30px"> --}}
                                 &nbsp; &nbsp; {{ substr($user->wallet_address, 0, 6) . '...' . substr($user->wallet_address, -4)}}
                                </td> 
                                <td> {{$user->position}}</td>
                                <td>{{general()->symbol}}{{($user->left_total_bv)}}</td>  
                                 <td> {{general()->symbol}}{{($user->right_total_bv)}}</td> 
                                 {{--<td>{{getUserName($user->referral_id)}}</td>  
                                 <td>{{getUserFullName($user->referral_id)}}</td>  --}}
                                 <td>{{$user->created_at}}</td>  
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
        </section>


@endsection
