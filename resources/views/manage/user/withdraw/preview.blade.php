@extends('layouts.user.app')
@section('title')
    | {{ $page_title }}
@endsection
@section('content')
          <div class="page-heading">
                <h1>{{ $page_title }}</h1>
            </div>

            <div class="page-body">

            <div class="panel panel-default">
             <!--     <div class="panel-heading "><label>User List</label>
                
                </div> -->
              <div class="panel-body">
                 @if (count($errors) > 0)
                <div class="row">
                    <div class="col-md-06">
                        <div class="alert alert-danger alert-dismissible">
                            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                            <h4><i class="fa fa-exclamation-triangle" aria-hidden="true"></i> Alert!</h4>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif
            @if (Session::has('success'))
                <div class="alert alert-success">{{ Session::get('success') }}</div>
            @endif
            <div class="row">
                <div class="col-md-8 col-md-offset-2">
                  <div class="panel panel-success">
                 <div class="panel-heading "><b>Confirm Withdraw</b></div>
                  <div class="panel-body">
                                   
                                      
                                        @if (count($errors) > 0)
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="alert alert-danger alert-dismissible">
                                                        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                                                        <h12><i class="fa fa-exclamation-triangle" aria-hidden="true"></i> Alert!</h12>
                                                        @foreach ($errors->all() as $error)
                                                            <li>{{ $error }}</li>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                        <form action="{{route('confirm.withdraw.store')}}" method="post">
                                            {{csrf_field()}}
                                            <div class="panel-body table-responsive text-center">
                                                <ul class="list-group">
                                                   
                                                    <input type="hidden" name="amount" value="{{$amount}}" >
                                                    <input type="hidden" name="charge" value="{{$withdraw_charge}}" >
                                                    <input type="hidden" name="method_name" value="{{$method->name}}" >
                                                    <input type="hidden" name="processing_time" value="{{$method->processing_day}}" >
                                                    
                                                    <li class="list-group-item"> 
                                                        <div class="row">
                                                            <div class="col-md-9 text-left">Wallet Balance </div>
                                                            <div class="col-md-3 text-center"><strong>{{$general->symbol}} {{number_format(Auth::user()->balance,2)}}</strong></div>
                                                        </div>
                                                    </li>
                                                    <li class="list-group-item">
                                                        <div class="row">
                                                            <div class="col-md-9 text-left">Amount Requested For Withdraw</div>
                                                            <div class="col-md-3 text-center"><strong>{{$general->symbol}} {{number_format($amount,2)}}</strong></div>
                                                        </div>
                                                    </li>
                                                    <li class="list-group-item"> 
                                                        <div class="row">
                                                            <div class="col-md-9 text-left">Amount After Withdrawal Charge ({{$general->widthraw_fee}}%) </div>
                                                            <div class="col-md-3 text-center"><strong>{{$general->symbol}} {{number_format($total_amount,2)}}</strong></div>
                                                        </div>
                                                    </li>
                                                  
                                                                                           
                                                    <li class="list-group-item"> 
                                                        <div class="row">
                                                            <div class="col-md-9 text-left">Wallet Balance After Withdraw </div>
                                                            <div class="col-md-3 text-center"><strong>{{$general->symbol}} {{number_format($amount_after_charge,2)}}</strong></div>
                                                        </div>
                                                    </li>
                                                   
                                                                                              
                                                    
                                                    <li class="list-group-item">
                                                        <div class="row">
                                                            <div class="col-md-9 text-left">Payment Gateway </div>
                                                            <div class="col-md-3 text-center">{{$method->name}} <img style="height: 30px; width: 30px;" src="{{asset('public/uploads/payment/'.$method->image)}}"></div>
                                                        </div>
                                                    </li>
                                                </ul>
                                            </div>

                                            <div class="form-group" style="padding: 0% 2% 2% 2%;">
                                                <div class="row">
                                                    {{--
                                                    <div class="col-md-6">
                                                        <label><strong style="font-size: 15px;">Bitcoin Address</strong></label>
                                                        <input type="text" class="form-control" name="btc_address" value="" placeholder="Enter Bitcoin Address" required>
                                                    </div>
                                                    --}}
                                                    <div class="col-md-12">
                                                        <label><strong style="font-size: 15px;">Any Request to Admin</strong></label>
                                                        <textarea  class="form-control" name="detail" placeholder="Any request to admin" required></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="panel-footer">
                                                <button class="btn blue-ebonyclay btn-lg btn-block" type="submit" style=" background: #ef4816;color: white;">Confirm Withdraw</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                </div>
                            </div>
             
               </div>
             </div>
            </div>

@endsection
