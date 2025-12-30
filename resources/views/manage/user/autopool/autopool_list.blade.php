@extends('layouts.user.app')
@section('title')
    | {{ $page_title }}
@endsection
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
            {{--<div class="col-xl-4 col-lg-6">
               <div class="card">
                  <div class="card-body card-type-3">
                     <div class="row">
                        <div class="col">
                           <h6 class="text-muted mb-0"><a href="{{url('global-structure/1/0')}}">View <i class="fa fa-eye"></i></a> </small></span></h6>
                           <span class="font-weight-bold mb-0">My autopool tree view </span>
                        </div>
                        <div class="col-auto">
                           <div class="card-circle l-bg-orange text-white">
                              <i class="fas fa-book-open"></i>
                           </div>
                        </div>
                     </div>
                     
                  </div>
               </div>
            </div>
            <div class="col-xl-6 col-lg-6">
               <div class="card">
                  <div class="card-body card-type-3">
                     <div class="row">
                        <div class="col">
                           <h6 class="text-muted mb-0">{{ $optional_club }} <h6>
                           <span class="font-weight-bold mb-0">Total Club IDs </span>
                        </div>
                        <div class="col-auto">
                           <div class="card-circle l-bg-cyan text-white">
                              <i class="fas fa-briefcase"></i>
                           </div>
                        </div>
                     </div>
                    <!--  <p class="mt-3 mb-0 text-muted text-sm">
                        <span class="text-success mr-2"><i class="fa fa-arrow-up"></i> 7.8%</span>
                        <span class="text-nowrap">Since last month</span>
                     </p>--->
                  </div>
               </div>
            </div>--}}
            <div class="col-xl-4 col-lg-6">
               <div class="card">
                  <div class="card-body card-type-3">
                     <div class="row">
                        <div class="col">
                           <h6 class="text-muted mb-0">{{$bonus_ids}}</h6>
                           <span class="font-weight-bold mb-0">Total Bonus IDs </span>
                        </div>
                        <div class="col-auto">
                           <div class="card-circle l-bg-green text-white">
                              <i class="fas fa-briefcase"></i>
                           </div>
                        </div>
                     </div>
                    <!--  <p class="mt-3 mb-0 text-muted text-sm">
                        <span class="text-success mr-2"><i class="fa fa-arrow-up"></i> 15%</span>
                        <span class="text-nowrap">Since last month</span>
                     </p> -->
                  </div>
               </div>
            </div>
         
         </div>
            <div class="row">
              <div class="col-12">
                <div class="card">
                  <div class="card-header">
                    <h4> {{ $page_title }}</h4>
                    <div class="card-header-form">
                        
                    </div>
                  </div>
                    <div class="card-body p-2">
                    <div class="table-responsive">
                      <table id="dtable_1" class="table table-bordered table-hover display nowrap margin-top-10 w-p100">
                        <thead>
                         <tr>
                                <th> Autopool </th>
                                <th> Total ID </th>
                                <th> Max ID </th>
                                <th> Users </th>                              
                                <th> Income </th>
                            </tr>
                        </thead>
                        <tbody>
                           
                            @foreach($position as $key=> $value)
                            <tr>
                                <td>{{$value->pool}}</td>
                                <td>{{$value->id_count}}</td>
                                <td>{{$value->reqired_id_count}}</td>
                                <td>
                                 @php
                                  for($i=0; $i < $value->reqired_id_count ; $i++) { 
                                    $ids = json_decode($value->ids,true);      
                                    $inc = $i+1; 
                                    $checkID = $ids[$i]['id_'.$inc];
                                    if($checkID!=0){
                                       $user = getUserInfo($checkID);  
                                 @endphp
                                   <span class="badge badge-info">User {{ $inc }}: {{ $user->username?? 'null' }}</span>
                                 @php      
                                    }
                                  }
                                 @endphp  
                                </td>
                                <td>{{$general->symbol}} {{$value->income}}</td>
                                

                               
                            </tr>
                            @endforeach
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



