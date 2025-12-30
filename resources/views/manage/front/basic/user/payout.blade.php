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
                
                <a href="{{ route('user.income.history') }}" class="btn btn-primary">All Income History -></a>
                
                <table class="payment-table section-bg">
                    <thead>
                        <tr>
                            <th>@lang('S.no')</th>
                            <th>@lang('Connecting Bonus')</th>
                            <th>@lang('Binary Bonus')</th>
                            <th>@lang('Maxicart Comm')</th>
                            <th>@lang('Status')</th>
                        </tr>
                    </thead>
                    <tbody>
                         <?php
                         $a=1;
                         $users_commissions=DB::table('users_commissions')->where('uid',Auth::user()->id)->get();
                         foreach ($users_commissions as $value) {                                
                         ?> 
                          <tr>
                            <td>{{ $a++ }}</td>
                            <td>{{ $value->direct_sponsor_comm }}</td>
                            <td>{{ $value->binary_comm }}</td>
                            <td>{{ $value->maxicart_comm }}</td>
                            <td>Pending</td>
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
