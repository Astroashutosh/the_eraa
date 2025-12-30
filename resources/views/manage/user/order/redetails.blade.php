@extends('layouts.user.app')
@section('title')
    | {{ $page_title }}
@endsection
@section('content')

<style type="text/css">
    ul {
    list-style: none;
}
.table:not(.table-sm):not(.table-md):not(.dataTable) td, .table:not(.table-sm):not(.table-md):not(.dataTable) th {
    padding: 0 10px;
    height: 40px;
    vertical-align: middle;
}
</style>
<div class="invoice-history-section padding-bottom padding-top">
    <div class="container border">
        <!-- Main content -->
        <div class="invoice">

                    <!-- title row -->
                    <div class="row mt-3">
                        <div class="col-lg-6">
                            <div class="logo">
                                <img src="{{asset('public/uploads/logo/'.$general->logo)}}" style="width:160px" alt="@lang('logo')">
                            </div>
                        </div>
                       <div class="col-lg-2"></div>
                        <div class="col-lg-4 justify-content-end">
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
                                    <li>@lang('Name'): <strong>{{@$order->user->first_name .' ' .$order->user->last_name }}</strong></li>
                                    <li>@lang('Email'): {{@$order->user->email }}></li>
                                    <li>@lang('Phone'): {{@$order->user->phone_no }}</li>
                                    <li>@lang('Address'): {{@$order->user->address->address}}</li>
                                    
                                    <li>@lang('City'): {{@$order->user->address->city}}</li>
                                    <li>@lang('Zip'): {{@$order->user->address->zip}}</li>
                                    <li>@lang('State'): {{@getS($order->user->address->state)->name}}</li>
                                    <li>@lang('Country'): {{@getCon($order->user->address->country)->name}}</li>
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
                            <b>@lang('Total PV'):</b> {{$order->total_pv}}<br>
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
                    </div><!-- /.row -->
                    <!-- Table row -->

                    <div class="row">
                        <div class="col-12 table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>@lang('Sr. No.')</th>
                                        <th>@lang('Package')</th>
                                        <th>@lang('Quantity')</th>
                                        <th>@lang('Price')</th>
                                        <th>@lang('Total Price')</th>
                                        <th>@lang('Total PV')</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                    $subtotal = 0;
                                    @endphp
                                    @foreach($order->orderDetail as $data)

                                    @php
                                    $details = json_decode($data->details);
                                    $offer_price = 0;
                                    $extra_price = 0;
                                    @endphp
                                    <tr>
                                        <td>{{$loop->iteration}}</td>
                                        <td>{{$details->title}}


                                         @if(!empty($details)  && !empty($details->items)) 
                                         <br>                    
                                          @foreach(json_decode($details->items)->qty as $key=>$qty)
                                          @php
                                           $pid=(json_decode($details->items)->pid)[$key];
                                          @endphp
                                             {{$qty}} - {{ProdcutNAme($pid)}} <br>
                                          @endforeach
                                     @endif 
    

                                        </td>
                                        @php $base_price = $data->base_price + $extra_price @endphp
                                        <td class="text-center">{{$data->quantity}}</td>
                                        <td class="text-center">{{$general->cur_sym.' '. ($data->base_price -
                                            getAmount($offer_price))}}</td>

                                        <td class="text-center">
                                        {{ @$general->symbol.' ' . $data->base_price }}</td>

                                        <td class="text-right">{{($data->total_pv)}}</td>
                                        @php $subtotal += $data->total_price @endphp
                                    </tr>
                                    @endforeach

                                </tbody>
                            </table>
                        </div><!-- /.col -->
                    </div><!-- /.row -->
                    <div class="row mt-4">
                        <div class="col-lg-6"></div>
                        <div class="col-lg-6">
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <tbody>
                                        <tr>
                                            <th width="50%">@lang('Subtotal')</th>
                                            <td width="50%">{{@$general->cur_sym.' '.getAmount($subtotal, 2)}}</td>
                                        </tr>
                                       
                                        <tr>
                                            <th>@lang('Total Price')</th>
                                            <td>{{@$general->cur_sym.' '.($order->total_amount)}} 
                                        </td>

                                         <tr>
                                            <th>@lang('Total PV')</th>
                                            <td>{{@($order->total_pv)}} 
                                        </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- this row will not appear when printing -->
                </div><!-- /.content -->
        <!-- <div class="float-right">
            <a href="{{ route('print.invoice', $order->id) }}" target=blank class="btn btn-dark mt-3"><i class="fa fa-print"></i>@lang('Print')</a>
        </div> -->
    </div>
</div>

@endsection