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
                
                
                <div class="section-header mb-low left-style col-auto">
                    <h6 class="title">FAPLOCK</h6>
                    <p>FPC COINS: {{Auth::User()->fap_coin}}</p>
                </div>
               <form method="post" class="contact-form" action="{{url('/user')}}/addfaptransfer">
                    @csrf
                    <div class="col-auto">
                          <label for="investedcoin">@lang('Enter coin to invest')</label>
                          <div class="input-group mb-2">
                            <div class="input-group-prepend">
                              <div class="input-group-text"></div>
                            </div>
                            <input type="number" name="investedcoin" id="investedcoin" value="{{ old('investedcoin') }}" class="form-control h-50" required>
                          </div>
                    </div>
                    <div class="col-auto row">
                          <label for="month" class="col-sm-12">@lang('select Month')</label>
                           <div class="input-group col-sm-2 mb-2">
                           <select name="month">
                                <option value="3">3 Months</option>
                                <option value="6">6 Months</option>
                                <option value="9">9 Months</option>
                                <option value="12">12 Months</option>
                            </select>
                          </div>
                    </div>
                    <div class="col-auto row">
                    
                    <div class="contact-group col-sm-2 mb-2">
                        <button type="submit" class="cmn-btn h-50">
                            @lang('Transfer')
                        </button>
                    </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
@push('breadcrumb-plugins')
    <li><a href="{{route('user.home')}}">@lang('Dashboard')</a></li>
@endpush
