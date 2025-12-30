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
                <table class="payment-table section-bg">
                    <thead>
                        <tr>
                            <th>@lang('S.no')</th>
                            <th>@lang('Description')</th>
                            <th>@lang('Datetime')</th>
                        </tr>
                    </thead>
                    <tbody>
                         <?php
                         $a=1;
                         $users_commissions=DB::table('income_history')->where('user_id',Auth::user()->id)->get();
                         foreach ($users_commissions as $value) {                                
                         ?> 
                          <tr>
                            <td>{{ $a++ }}</td>
                            <td>{{ $value->description }}</td>
                            <td>{{ $value->created_at }}</td>
                          </tr>
                        <?php
                         }
                        ?>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
@push('breadcrumb-plugins')
    <li><a href="{{route('user.home')}}">@lang('Dashboard')</a></li>
@endpush
