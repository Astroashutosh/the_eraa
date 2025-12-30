<!DOCTYPE html>
<html lang="en">
<head>
    <title>{{ $order->order_number }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

<link rel='stylesheet' href='https://fonts.googleapis.com/css?family=Poppins:100,200,300,400,500,600,700,800,900' type='text/css'>
<link rel="shortcut icon" href="{{ getImage('assets/images/logoIcon/favicon.png', '128x128') }}" type="image/x-icon">

<link rel="stylesheet" href="{{ asset($activeTemplateTrue.'css/bootstrap.min.css') }}">
<link rel="stylesheet" href="{{ asset($activeTemplateTrue.'css/bootstrap.min.css') }}">
<link rel="stylesheet" href="{{ asset($activeTemplateTrue.'css/fontawesome.all.min.css') }}">
<link rel="stylesheet" href="{{ asset($activeTemplateTrue.'css/main.css') }}">
<link rel="stylesheet" href="{{ asset($activeTemplateTrue.'css/custom.css') }}">

</head>
<body onload="window.print()">
<!-- Container -->
<div class="container-fluid invoice-container">
  <!-- Header -->

  <div class="container-fluid p-0">
    <div class="card">
        <div class="card-body">
            <!-- Main content -->
            <div class="invoice">
                <!-- title row -->
                <div class="row mt-3">
                    <div class="col-lg-6">
                        <div class="logo">
                            <img  src="{{asset('public/uploads/logo/'.$general->logo)}}" alt="@lang('logo')">
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <b>@lang('Order ID'):</b> {{$order->order_number}}<br>
                        <b>@lang('Order Date'):</b> {{showDateTime($order->created_at, 'd/m/Y')}} <br>
                        <b>@lang('Total Amount'):</b> {{$general->symbol.$order->total_amount}}
                    </div>
                </div>
                <hr>
                <div class="row invoice-info">
                    <div class="col-md-4">
                        <h5 class="mb-2">@lang('User Details')</h5>
                        <address>
                            <ul>
                                <li>@lang('Name'): <strong>{{ Auth::user()->first_name ?? '' . ' ' . Auth::user()->last_name ?? '' }}</strong></li>
                                <li>@lang('Address'): {{Auth::user()->address}}</li>
                                <li>@lang('Country'): {{ Auth::user()->countryInfo->name ?? '' }}</li>
                            </ul>

                        </address>
                    </div>
                    <div class="col-md-4">
                        <h5 class="mb-2">@lang('Shipping Address')</h5>
                        <address>
                        @php
                        $shipping_address = json_decode($order->shipping_address);
                        @endphp
                            <ul>
                                <li>@lang('Name'): <strong>{{  $shipping_address->first_name ?? '' . ' ' .  $shipping_address->last_name ?? '' }}</strong></li>
                                <li>@lang('Address'): {{  $shipping_address->address}}</li>
                                <li>@lang('City'): {{  $shipping_address->city }}</li>
                                <li>@lang('Zip'): {{  $shipping_address->zip}}</li>
                                <li>@lang('State'): {{  $shipping_address->state}}</li>
                                <li>@lang('Country'): {{  $shipping_address->country}}</li>
                            </ul>

                        </address>
                    </div><!-- /.col -->
                   

                    <div class="col-md-4">
                        <b>@lang('Order ID'):</b> {{$order->order_number}}<br>
                        <b>@lang('Order Date'):</b> {{showDateTime($order->created_at, 'd/m/Y')}} <br>
                        <b>@lang('Total Amount'):</b> {{$general->symbol.$order->total_amount}}
                    </div><!-- /.col -->
                </div><!-- /.row -->
                <!-- Table row -->

                <div class="row">
                    <div class="col-12 table-responsive">
                        <table class="table table-bordered">
                            <thead>
                            <tr>
                                <th>@lang('SN.')</th>
                                <th>@lang('Product')</th>
                                <th>@lang('Quantity')</th>
                                <th>@lang('Price')</th>
                                <th>@lang('GST @ 18%')</th>
                                <th>@lang('Total Price')</th>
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
                                    <td >{{$data->quantity}}</td>
                                    <td >{{$general->symbol. ($data->base_price - getAmount($offer_price))}}</td>
                                    <td >{{ @$general->symbol . calculateGST($base_price)['gstAmount'] }}</td>
                                    <td >{{ @$general->symbol . calculateGST($base_price)['totalAmount'] }}</td>
                                    
                                    @php $subtotal += ($base_price - $offer_price) * $data->quantity @endphp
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
                                        <td width="50%">{{@$general->symbol.getAmount($subtotal, 2)}}</td>
                                    </tr>
                                    <tr>
                                        <th width="50%">@lang('GST @ 18%') </th>
                                        <td width="50%">{{ @$general->symbol . calculateGST($order->total_amount)['gstAmount'] }}</td>
                                    </tr>
                                    <tr>
                                        <th>@lang('Total')</th>
                                        <td>{{ @$general->symbol . calculateGST($order->total_amount)['totalAmount'] }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- this row will not appear when printing -->
            </div><!-- /.content -->
        </div>
    </div>
</div>

</div>
</body>
</html>
