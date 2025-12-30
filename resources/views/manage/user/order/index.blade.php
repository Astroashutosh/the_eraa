@extends('layouts.user.app')
@section('title')
    | {{ $page_title }}
@endsection
@section('content')

<section class="section">
          <ul class="breadcrumb breadcrumb-style ">
            <li class="breadcrumb-item">
              <h4 class="page-title m-b-0"></h4>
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
                    <h4> Maitenance Orders</h4>
                    <div class="ms-auto">
                      <a href="{{route('products')}}" class="btn btn-primary btn-sm">Shop</a>
                    </div>
                    <div class="card-header-form">
                    </div>
                  </div>
                    <div class="card-body p-2">

               

                    <div class="table-responsive">
                      <table class="table table-bordered  table-striped1" id="example">
                        <thead>
                        <tr>
                          
                           <th>Order ID</th>
                           <th>Gateway Order ID</th>
                           <th>Products</th> 
                            <th>Total Amount</th> 
                            <th>Total PV</th>
                            <th>Payment Method</th>
                            <th>Status</th>
                            <th>Order Date</th>
                            <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $i=1;
                            @endphp
                            @foreach($orders as $key=>$order)
                                    <tr>
                                       
                                        <td>{{$order->order_number}}</td>
                                        <td>
                                            @if($order->payment_id==0)
                                                 -
                                            @else
                                                {{$order->payment_id}}
                                            @endif
                                        </td>
                                        <td>{{$order->orderDetail->sum('quantity')}}</td>                                   
                                        <td>{{@$general->symbol.' '.$order->total_amount}}</td>
                                        
                                        <td>{{ $order->total_pv }}</td>
                                         <td>
                                             @if($order->payment_method==1)
                                               @lang('Transaction Pin')                                               
                                                @elseif($order->payment_method == 2)
                                                    @lang('Online')
                                                @elseif ($order->payment_method == 3)
                                                @lang('Cash On Delivery')
                                                @elseif ($order->payment_method == 4)
                                                @lang('Cash Wallet')
                                                @endif
                                   
                                        </td>
                                      

                                        <td> 
                                      
                                        <span class="w-75 badge badge-capsule                                   
                                        @if ($order->status == 'pending')
                                            badge-primary
                                        @elseif($order->status == 'canceled')
                                            badge-danger
                                         @else
                                            badge-success   
                                        @endif">
                                   
                                       {{$order->status}}
                                      </span>
                                  </td>
                                <td>{{$order->created_at}}</td>
                                <td> <a href="{{route('user.order', $order->order_number)}}" class="btn-normal-2 btn-sm"> <i class="fas fa-desktop"></i></a></td>
                                    </tr>
                            @endforeach
                        </tbody>
                      
                         
                      </table>
                    </dih>

                     
                  </div>
                </div>
              </div>
            </div>
           
          </div>
        </section>
   
   

@endsection