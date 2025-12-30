@extends($activeTemplate.'layouts.master')
@section('content')
<div class="payment-history-section padding-bottom padding-top">
    <div class="container">
        <div class="row">
            <div class="col-xl-3">
                <div class="dashboard-menu">
                    @include($activeTemplate.'user.partials.dp')
                    <ul>
                        @include($activeTemplate.'user.partials.sidebar')
                    </ul>
                </div>
            </div>
            <div class="col-xl-9">
                
                <table class="cart-table section-bg  mb-0">
            <thead>
            <tr class="table-head">
                <th scope="col">@lang('Nr')</th>
                <th scope="col">@lang('No of Month')</th>
                <th scope="col">@lang('Invested Coins')</th>
                <th scope="col">@lang('Invested Date')</th>
                <th scope="col">@lang('Complete Date')</th>
            </tr>
            </thead>

            <tbody class="cart-table-body">
                <?php $i=1?>
                @foreach($faptransections as $faptransection)
                <tr>
                    <td>{{$i++}}</td>
                    <td>{{$faptransection->invested_coin}}</td>
                    <td>{{$faptransection->month}}</td>
                    <td>
                        <?php
                        $str = $faptransection->created_at;
                        $dates = explode(' ', $str);
                        $dat = $dates[0];
                        $time = $dates[1];
                        ?>
                        {{$dat}}
                    </td>
                    <td>
                        <?php 
                        
                        $date = $faptransection->created_at;
                        $date1=date('Y-m-d', strtotime($date. ' + '. $faptransection->month.' months')); 
                          
                        ?> 
                        {{$date1}}
                    </td>
                    
                </tr>
               @endforeach
            </tbody>
           
        </table>
            </div>
        </div>
    </div>
</div>
@endsection
@push('breadcrumb-plugins')
    <li><a href="{{route('user.home')}}">@lang('Dashboard')</a></li>
@endpush
