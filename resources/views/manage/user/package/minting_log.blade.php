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
              <div class="col-12">
                <div class="card">
                  <div class="card-header">
                    <h4> Staking History</h4>
                    <div class="card-header-form">
                    </div>
                  </div>
                   <div class="card-body p-2">
                    <div class="table-responsive">
                      <table class="table table-bordered  table-striped1" id="example">
                        <thead>
                        <tr>
                        <th> Package Name</th>
                        <th> Invested Amount </th>                      
                        <th> Daily ROI Amount</th> 
                        <th> Total Return Amount</th> 
                        <th>Received Till Now</th>                    
                        <th>Remaining Returns</th>
                        <th>Remaining Days </th>
                        <th>Daily Capping </th>      
                        <th> Status </th>
                        <th> Purchase Date</th>
                        </tr>
                      </thead>
                      <tbody>
                        @if($logs->count()>0)
                                 @php
                                   $i=1;
                                 @endphp
                                @foreach($logs as $data)
                                @php
                                 $remaining_amount=$data->total_return_amount-$data->received_amount;
                                $remaining_days= \Carbon\Carbon::now()->diffInDays($data->cleared_date, false);
                                @endphp
                                <tr>
                                    <td>{{$data->package_name}}</td>
                                    <td><b>{{priceFormat($data->lend_amount)}}</b></td>
                                    <td><b>{{priceFormat($data->roi_amount)}}</b></td>
                                    <td><b>{{priceFormat($data->total_return_amount)}}</b></td>
                                     <td><b>{{priceFormat($data->received_amount)}}</b></td>
                                     <td><b>{{priceFormat($remaining_amount)}}</b></td>
                                     <td>{{$remaining_days}}</td>
                                      <td>{{$data->capping}}</td>
                                    <td>
                                        @if($data->status == 1)
                                       <span class="badge badge-success">  Active </span>
                                        @elseif($data->status == 2)                                        
                                        <span class="badge badge-info ">  Completed </span>
                                        @elseif($data->status == 3)                                        
                                        <span class="badge badge-danger ">  Payment Failed </span>
                                        @elseif($data->status == 0)                                        
                                        <span class="badge btn-warning ">  Waiting for payment </span>
                                        @endif
                                    </td>
                                   <td>{{ dateFormat($data->created_at) }}</td>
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
