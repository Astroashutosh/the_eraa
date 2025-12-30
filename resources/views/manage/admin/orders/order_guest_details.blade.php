@extends('layouts.admin.app')
@section('title')
    | {{ $page_title }}
@endsection
@section('content')


<style type="text/css">
    ul {
    list-style: none;
}
</style>

 <section class="invoice printableArea">
          <div class="row">
         
            <div class="col-12">
              <div class="page-header">
                <h2 class="d-inline"><span class="fs-30">Invoice </span></h2>
                <div class="pull-right text-end">
                    <h3>{{date('d  F  Y',strtotime($order->created_at))}}</h3>
                </div>  
              </div>
            </div>
            <!-- /.col -->
          </div>

          <div class="row mt-3">
                        <div class="col-lg-6">
                            <div class="logo">
                                <img src="{{asset('public/uploads/logo/'.$general->logo)}}" alt="@lang('logo')" style="width: 200px;">
                            </div>
                        </div>
                        <div class="col-lg-2"></div>
                        <div class="col-lg-4">
                            <b>@lang('Order ID'):</b> {{$order->order_number}}<br>
                            <b>@lang('Order Date'):</b> {{showDateTime($order->created_at, 'd/m/Y')}} <br>
                            <b>@lang('Total Amount'):</b> {{$general->cur_sym.' '.$order->total_amount}}
                        </div>
                    </div>
                    <hr>
                    <div class="row invoice-info">
                           <div class="col-md-4">
                            <h5 class="mb-2">@lang('User Details')</h5>
                            <address>
                                <ul>
                                    {{---
                                <li>@lang('Name'): <strong>{{@$order->guest->first_name }}</strong></li>
                                 <li>@lang('Email'): {{@$order->user->email }}</li>
                                 <li>@lang('Phone '): {{@$order->user->phone_no }}</li>
                                    <li>@lang('Address'): {{@$order->user->address->address}}</li>
                                    
                                    <li>@lang('City'): {{@$order->user->address->city}}</li>
                                    <li>@lang('Zip'): {{@$order->user->address->zip}}</li>
                                     <li>@lang('State'): {{@getS($order->user->address->state)->name}}</li>
                                    <li>@lang('Country'): {{@getCon($order->user->address->country)->name}}</li>
                                    ---}}
                                       @php
                                $billing_address = json_decode($order->billing_address);
                                @endphp

                                    <li>@lang('Name'): <strong>{{ $billing_address->first_name ?? '' . ' ' .
                                            $billing_address->last_name ?? '' }}</strong></li>
                                    <li>@lang('Email'): {{ $billing_address->email}}</li>
                                    <li>@lang('Phone'): {{ $billing_address->mobile}}</li>
                                    <li>@lang('Address'): {{ $billing_address->address}}</li>
                                    <li>@lang('City'): {{ $billing_address->city }}</li>
                                    <li>@lang('Zip'): {{ $billing_address->zip}}</li>
                                    <li>@lang('State'): {{ getS($billing_address->state)->name}}</li>
                                    <li>@lang('Country'): {{ getCon($billing_address->country)->name}}</li>
                                </ul>

                            </address>
                        </div>
                        <div class="col-md-4">
                            <h5 class="mb-2">@lang('Shipping Address')</h5>
                            <address>
                                @php
                                $billing_address = json_decode($order->billing_address);
                                @endphp
                                <ul>
                                    <li>@lang('Name'): <strong>{{ $billing_address->first_name ?? '' . ' ' .
                                            $billing_address->last_name ?? '' }}</strong></li>
                                    <li>@lang('Email'): {{ $billing_address->email}}</li>
                                    <li>@lang('Phone'): {{ $billing_address->mobile}}</li>
                                    <li>@lang('Address'): {{ $billing_address->address}}</li>
                                    <li>@lang('City'): {{ $billing_address->city }}</li>
                                    <li>@lang('Zip'): {{ $billing_address->zip}}</li>
                                    <li>@lang('State'): {{ getS($billing_address->state)->name}}</li>
                                    <li>@lang('Country'): {{ getCon($billing_address->country)->name}}</li>
                                </ul>

                            </address>
                        </div><!-- /.col -->


                        <div class="col-md-4">
                            <h5 class="mb-2">@lang('Order Details')</h5>
                            <b>@lang('Order ID'):</b> {{$order->order_number}}<br>
                            <b>@lang('Order Date'):</b> {{showDateTime($order->created_at, 'd/m/Y')}} <br>
                            <b>@lang('Total Amount'):</b> {{$general->cur_sym.' '.$order->total_amount}}<br>
                            <!-- <b>@lang('Total PV'):</b> {{$order->total_pv}}<br> -->
                             @if($order->payment_method==2)
                              <b>@lang('Transaction Id'):</b> {{$order->transaction_no}}<br>
                             <b>@lang('Gateway Order Id'):</b> {{$order->payment_id}}<br>
                            @endif 
                             <b>@lang('Payment Method'):</b> @if($order->payment_method==1)
                                                               @lang('Transaction Pin')
                                                               
                                                                @elseif($order->payment_method == 2)
                                                                   @lang('Online')
                                                                @elseif ($order->payment_method == 3)
                                                                    @lang('Cash On Delivery')
                                                                @elseif ($order->payment_method == 4)
                                                                    @lang('Cash Wallet')    
                                                                @endif
                        </div><!-- /.col -->
                    </div>

                    {{--
          <div class="row invoice-info">
            <div class="col-md-6 invoice-col">
              <strong>From</strong> 
              <address>
                <strong class="text-blue fs-24">{{$shipping->fname.' '.$shipping->lname}}</strong><br>
                <strong class="d-inline">{{$shipping->address}} ,{{$shipping->city}}, {{state($shipping->state)}}, {{country($shipping->country)}} {{$shipping->post_code}}</strong><br>
                <strong>Phone: {{$shipping->mobile}} &nbsp;&nbsp;&nbsp;&nbsp; Email: {{$shipping->email}}</strong>  
              </address>
            </div>
            <!-- /.col -->
            <div class="col-md-6 invoice-col text-end">
              <strong>To</strong>
              <address>
                <strong class="text-blue fs-24">{{$gen->web_title}}</strong><br>
                {{$gen->address}}<br>
                <strong>Phone: {{$gen->mobile_number}} &nbsp;&nbsp;&nbsp;&nbsp; Email: {{$gen->contact_email}}</strong>
              </address>
            </div>
            <!-- /.col -->
            <div class="col-sm-12 invoice-col mb-15">
                <div class="invoice-details row no-margin">
                  <!-- <div class="col-md-6 col-lg-3"><b>Invoice </b>#{{$order->id}}</div> -->
                  <div class="col-md-6 col-lg-3"><b>Order ID:</b> {{$order->order_number}}</div>
                  <div class="col-md-6 col-lg-3"><b>Order Status:</b>  {{strtoupper(str_replace('_',' ',$order->status))}}</div>
                  <div class="col-md-6 col-lg-3"><b>Payment Status:</b> {{strtoupper(str_replace('_',' ',$order->payment_status))}}</div>
                  <div class="col-md-6 col-lg-3"><b>Order Date:</b> {{date('d/m/Y',strtotime($order->created_at))}}</div>
                  
                </div>
            </div>

          --}}
          <!-- /.col -->
          </div>
          <div class="row">
            <div class="@if($order->status !='completed') col-8 @else col-12 @endif">

            <div class="table-responsive">
              <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>@lang('SN.')</th>
                                        <th>@lang('Product')</th>
                                        <th>@lang('Quantity')</th>
                                        <th>@lang('Price')</th>
                                        <th>@lang('Total Price')</th>
                                        <!-- <th>@lang('Total PV')</th> -->
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                    $subtotal = 0;
                                    @endphp
                                    @foreach($order->orderDetail as $data)

                                    @php
                                    $details = json_decode($data->details);
                                    $offer_price = $details->offer_amount;
                                    $extra_price = 0;
                                    @endphp
                                    <tr>
                                        <td>{{$loop->iteration}}</td>
                                        <td>{{$data->product->name}}</td>
                                        @php $base_price = $data->base_price + $extra_price @endphp
                                        <td class="text-center">{{$data->quantity}}</td>
                                        <td class="text-center">{{$general->cur_sym.' '. ($data->base_price -
                                            getAmount($offer_price))}}</td>

                                        <td class="text-center"><!-- {{$general->cur_sym.' '.getAmount(($base_price -
                                            $offer_price)*$data->quantity)}} -->
                                        {{ @$general->cur_sym.' ' . $data->base_price*$data->quantity }}</td>

                                        <!-- <td class="text-right">{{($data->total_pv)}}</td> -->
                                        @php $subtotal += $data->total_price @endphp
                                    </tr>
                                    @endforeach

                                </tbody>
                            </table>


            </div>
            <div class="row">
            <div class="col-12 text-end">
                <!-- <p class="lead"><b>Payment Due</b><span class="text-danger"> 14/08/2018 </span></p> -->

                <div>
                    <p>Sub - Total amount  :  {{$gen->symbol.' '.priceFormat($subtotal)}}</p>
                    <!-- <p>Sub - Total pv  :  {{$order->total_pv}}</p> -->
                    
                    <!-- <p>Shipping  :  $110.44</p> -->
                </div>
                <div class="total-payment">
                    <h3><b>Total :</b> {{$gen->symbol.' '.priceFormat($order->total_amount)}}</h3>
                </div>

            </div>
            <!-- /.col -->




          </div>
         
        </div>
      
      @if($order->status !='completed')     
        <div class="col-4 summary">
          <div class="box bg-success">
            
              <div class="box-header with-border">
              <h4 class="box-title">Order Status  </h4>
            </div>

            <div class="box-body">
             <form method="post" action="{{route('update.guest.order', $order->id)}}">
                 @csrf
                  {{method_field('put')}}
               
               <div class="form-group">
                    <label class="form-label">Date  <span class="text-danger">*</span></label>
                   <input type="date" name="date" id="datepicker7" title="Date required" required="" class="form-control datepicker " placeholder="Date" value="{{$order->status_date}}"  />
                  </div>
                <div class="form-group">
                         <label class="form-label"> Order Status<span class="text-danger">*</span></label>
                         <select class="form-control" name="status" required>
                             <option class="text-muted" value="">Select</option>
                             <option class="text-muted" value="pending" {{$order->status && $order->status=='pending'?'selected':'' }}>Pending</option>
                             <option class="text-muted" value="packaging" {{$order->status && $order->status=='packaging'?'selected':'' }}>Packaging</option>
                              <option class="text-muted" value="on_the_way" {{$order->status && $order->status=='on_the_way'?'selected':'' }}>On the way</option>
                              <option class="text-muted" value="processing" {{$order->status && $order->status=='processing'?'selected':'' }}>Processing</option>
                              <option class="text-muted" value="dispatched" {{$order->status && $order->status=='dispatched'?'selected':'' }}>Dispatched</option>
                              <option class="text-muted" value="delivered" {{$order->status && $order->status=='delivered'?'selected':'' }}>Delivered</option>
                              <option class="text-muted" value="canceled" {{$order->status && $order->status=='canceled'?'selected':'' }}>Canceled</option>
                              <option class="text-muted" value="completed" {{$order->status && $order->status=='completed'?'selected':'' }}>Completed</option>
                         </select>
                      </div>
               
                
                 <div class="box-footer text-center">
               
                <button type="submit" class="btn btn-primary btn4" id="formvalidate" >
                   Save
                </button>
              </div>  
            </form>
          </div>
          </div>

        </div>

        @endif


{{--

 @if($order)
        <a href="{{ route('print.invoice', $order->id) }}" target="_blank" class="btn btn-dark m-1"><i
                class="fa fa-print"></i>@lang('Print')</a>
        @else
        <p>@lang('Order not found.')</p>
        @endif

--}}

      </div>
          
</section>






@endsection