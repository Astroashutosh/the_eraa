@extends('layouts.user.app')
@section('title') | {{ $page_title }} @endsection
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
                    <h4> Activation History</h4>
                    <div class="card-header-form">
                    </div>
                  </div>
                   <div class="card-body p-2">
                    <div class="table-responsive">
                      <table class="table table-bordered  table-striped1" id="example">
                        <thead>
                        <tr>
                        <th>Sr.No.</th>
                        <th>Package Name</th>
                        <th>Package Price</th>
                        {{--<th>Commission Amount</th>--}}
                        <th>Purchase Date</th>    
                         <th>Status</th>
                        </tr>
                      </thead>
                      <tbody>
                        @if($logs->count()>0)
                                @foreach($logs as $key=>$data)
                                <tr>
                                    <td>{{$key+1}}.</td>
                                    <td>{{$data->package_name}}</td>
                                      <td><b>{{priceFormat($data->lend_amount)}}</b></td>
                                      {{--<td><b>{{priceFormat($data->shared_profit)}}</b></td>--}}
                                     <td>{{ date("d-m-Y H:i:s", strtotime($data->created_at)) }}</td>
                                  
                                     <td >
                                       
                                       @if($data->status == 1)
                                       <span class="badge badge-success">  Success </span>
                                        @elseif($data->status == 2)                                        
                                        <span class="badge badge-info ">  Completed </span>
                                        @elseif($data->status == 3)                                        
                                        <span class="badge badge-danger ">  Payment Failed </span>
                                        @elseif($data->status == 0)                                        
                                        <span class="badge btn-warning ">  Waiting for payment </span>
                                        @endif
                                     </td>
                                     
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
