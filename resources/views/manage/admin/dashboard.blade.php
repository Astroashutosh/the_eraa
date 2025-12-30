@extends('layouts.admin.app')
@section('content')
<style type="text/css">
.cdr {
    margin: 0px!important;
}
</style>
 <section class="content">           
            <div class="row">
               
             

             
                            
<div class="col-md-4 col-xl-4">
                    <div class="box pull-up">
                        <div class="box-body">
                          <div class="row">
                                <div class="col-3 text-left">
                                   <!--  <i class="cc BTC fs-30" title="BTC"></i> -->
                                   <i class="cc  fs-30 cdr" >
                                       <img class="ccsymb" src="{!! asset('public/images/icon/USD_50.svg')!!}"   alt="asha">
                                    </i>
                                </div>
                                 <div class="col-9 text-right"> 
                                  <small class="text-danger t psr-10">Direct Income</small>
                                  <br>
                                   <h5 class="counter  mb-0">{{number_format($direct_income ?? 0 )}} </h5>
                                 </div>
                                <!-- <div class="col-3">
                                    <a href="#" class="btn btn-success btn-sm float-end">view</a>
                                </div> -->
                                <div class="col-12">
                                    <div id="sparkline0s" class="mt-10"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
             
                  <div class="col-md-4 col-xl-4">
                    <div class="box pull-up">
                        <div class="box-body">
                            <div class="row">
                                <div class="col-3 text-left">
                                   <!--  <i class="cc BTC fs-30" title="BTC"></i> -->
                                   <i class="cc  fs-30 cdr" >
                                       <img class="ccsymb" src="{!! asset('public/images/icon/USD_50.svg')!!}"   alt="AAP">
                                    </i>
                                </div>
                                 <div class="col-9 text-right">
                                  <small class="text-danger t psr-10">Level Income</small>
                                  <br>
                                   <h5 class="counter  mb-0"> {{number_format($level_commission)}} </h5>
                                 </div>
                                <!-- <div class="col-3">
                                    <a href="#" class="btn btn-success btn-sm float-end">view</a>
                                </div> -->
                                <div class="col-12">
                                    <div id="sparkline0s" class="mt-10"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                

                
                <div class="col-md-4 col-xl-4">
                    <div class="box pull-up">
                        <div class="box-body">
                            <div class="row">
                                 <div class="col-3 text-left">
                                   <!--  <i class="cc BTC fs-30" title="BTC"></i> -->
                                   <i class="cc  fs-30 cdr" >
                                       <img class="ccsymb" src="{!! asset('public/images/icon/USD_50.svg')!!}"   alt="asha">
                                    </i>
                                </div>
                                 <div class="col-9 text-right">
                                  <small class="text-danger t ps1-10">Binary Income</small>
                                  <br>
                                   <h5 class="counter  mb-0">  {{number_format( $binary_income ?? 0)}} </h5>
                                 </div>
                                <!-- <div class="col-3">
                                    <a href="#" class="btn btn-success btn-sm float-end">view</a>
                                </div> -->
                                <div class="col-12">
                                    <div id="sparkline01s" class="mt-10"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
              

                <div class="col-md-4 col-xl-4">
                    <div class="box pull-up">
                        <div class="box-body">
                            <div class="row align-items-center">
                                 <div class="col-3 text-left">
                                   <!--  <i class="cc BTC fs-30" title="BTC"></i> -->
                                   <i class="cc  fs-30 cdr" >
                                       <img class="ccsymb" src="{!! asset('public/images/icon/USD_50.svg')!!}"   alt="asha">
                                    </i>
                                </div>
                                  <div class="col-9 text-right">
                                  <small class="text-danger t ps1-10">Globalpool Income</small>
                                  <br>
                                   <h5 class="counter  mb-0">{{number_format( $autopool_income ?? 0)}}</h5>
                                 </div>
                                <div class="col-12">
                                    <div id="sparkline2s" class="mt-10"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                 <div class="col-md-4 col-xl-4">
                    <div class="box pull-up">
                        <div class="box-body">
                            <div class="row align-items-center">
                                 <div class="col-3 text-left">
                                   <!--  <i class="cc BTC fs-30" title="BTC"></i> -->
                                   <i class="cc  fs-30 cdr" >
                                       <img class="ccsymb" src="{!! asset('public/images/icon/User_50.svg')!!}"   alt="asha">
                                    </i>
                                </div>
                                  <div class="col-9 text-right">
                                  <small class="text-danger t ps1-10">Registered Users</small>
                                  <br>
                                   <h5 class="counter  mb-0"> {{$total_users}} </h5>
                                 </div>
                                <div class="col-12">
                                    <div id="sparkline31s" class="mt-10"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                

                
  <div class="col-md-4 col-xl-4">
                    <div class="box pull-up">
                        <div class="box-body">
                            <div class="row align-items-center">
                                 <div class="col-3 text-left">
                                   <!--  <i class="cc BTC fs-30" title="BTC"></i> -->
                                   <i class="cc  fs-30 cdr" >
                                       <img class="ccsymb" src="{!! asset('public/images/icon/AAP_30.svg')!!}"   alt="asha">
                                    </i>
                                </div>
                                  <div class="col-9 text-right">
                                  <small class="text-danger t ps1-10">Active Users</small>
                                  <br>
                                   <h5 class="counter  mb-0"> {{$active_users}} </h5>
                                 </div>
                                <div class="col-12">
                                    <div id="sparkline31s" class="mt-10"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

               
               <div class="col-md-4 col-xl-4">
                    <div class="box pull-up">
                        <div class="box-body">
                            <div class="row align-items-center">
                                 <div class="col-3 text-left">
                                   <!--  <i class="cc BTC fs-30" title="BTC"></i> -->
                                   <i class="cc  fs-30 cdr" >
                                       <img class="ccsymb" src="{!! asset('public/images/icon/USD_50.svg')!!}"   alt="asha">
                                    </i>
                                </div>
                                  <div class="col-9 text-right">
                                  <small class="text-danger t ps1-10">ROI Income</small>
                                  <br>
                                   <h5 class="counter  mb-0">{{number_format( $roi_tokens ?? 0)}}</h5>
                                 </div>
                                <div class="col-12">
                                    <div id="sparkline2s" class="mt-10"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
              
               <div class="col-md-4 col-xl-4">
                    <div class="box pull-up">
                        <div class="box-body">
                            <div class="row align-items-center">
                                 <div class="col-3 text-left">
                                   <!--  <i class="cc BTC fs-30" title="BTC"></i> -->
                                   <i class="cc  fs-30 cdr" >
                                       <img class="ccsymb" src="{!! asset('public/images/icon/USD_50.svg')!!}"   alt="asha">
                                    </i>
                                </div>
                                  <div class="col-9 text-right">
                                  <small class="text-danger t ps1-10">Total Bets</small>
                                  <br>
                                   <h5 class="counter  mb-0">{{number_format( $total_bets ?? 0)}}</h5>
                                 </div>
                                <div class="col-12">
                                    <div id="sparkline2s" class="mt-10"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
              
               <div class="col-md-4 col-xl-4">
                    <div class="box pull-up">
                        <div class="box-body">
                            <div class="row align-items-center">
                                 <div class="col-3 text-left">
                                   <!--  <i class="cc BTC fs-30" title="BTC"></i> -->
                                   <i class="cc  fs-30 cdr" >
                                       <img class="ccsymb" src="{!! asset('public/images/icon/USD_50.svg')!!}"   alt="asha">
                                    </i>
                                </div>
                                  <div class="col-9 text-right">
                                  <small class="text-danger t ps1-10">Total Lapse</small>
                                  <br>
                                   <h5 class="counter  mb-0">{{number_format( $total_lapse ?? 0)}}</h5>
                                 </div>
                                <div class="col-12">
                                    <div id="sparkline2s" class="mt-10"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
              
                {{--
                <div class="col-md-6 col-xl-3">
                    <div class="box pull-up">
                        <div class="box-body">
                            <div class="row">
                                 <div class="col-3 text-left">
                                   <!--  <i class="cc BTC fs-30" title="BTC"></i> -->
                                   <i class="cc  fs-30 cdr" >
                                       <img class="ccsymb" src="{!! asset('public/images/icon/USD_50.svg')!!}"   alt="asha">
                                    </i>
                                </div>
                                 <div class="col-9 text-right">
                                  <small class="text-danger t ps1-10">Total Autopool Income</small>
                                  <br>
                                   <h5 class="counter  mb-0">  {{priceFormat($user_wallet)}} </h5>
                                 </div>
                                <!-- <div class="col-3">
                                    <a href="#" class="btn btn-success btn-sm float-end">view</a>
                                </div> -->
                                <div class="col-12">
                                    <div id="sparkline01s" class="mt-10"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                --}}
               
                   {{--<div class="col-md-6 col-xl-3">
                    <div class="box pull-up">
                        <div class="box-body">
                            <div class="row align-items-center">
                              <div class="col-3 text-left">
                                   <!--  <i class="cc BTC fs-30" title="BTC"></i> -->
                                   <i class="cc  fs-30 cdr" >
                                       <img class="ccsymb" src="{!! asset('public/images/icon/USD_50.svg')!!}"   alt="asha">
                                    </i>
                                </div>
                                  <div class="col-9 text-right">
                                  <small class="text-danger t ps1-10">Withdrawal Amount</small>
                                  <br>
                                   <h5 class="counter  mb-0"> {{priceFormat($withdraw_amount)}} </h5>
                                 </div>
                                <div class="col-12">
                                    <div id="sparkline21s" class="mt-10"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>--}}
                  
                  
                 
                {{--
                <div class="col-xl-12 col-12">
                    <div class="box">
                        <div class="box-header with-border">
                          <h4 class="box-title">Investment</h4>
                            <ul class="box-controls pull-right">
                            <!--   <li><a class="box-btn-fullscreen" href="#"></a></li> -->
                            </ul>
                        </div>
                        <div class="box-body">
                            <div class="chart">
                                <div id="chartdiv1" class="h-500"></div>
                            </div>
                        </div>
                      </div>
                </div>
--}}
              <div class="col-xl-12 col-12">
                <div class="box">
                    <div class="box-header with-border">
                      <h4 class="box-title">Recent Transactions</h4>
                        <ul class="box-controls pull-right">
                        <!--   <li><a class="box-btn-fullscreen" href="#"></a></li> -->
                        </ul>
                    </div>
                    <div class="box-body">
                        <div class="table-responsive">
                            <table class="table table-bordered no-margin">
                              <thead>                   
                                <tr class="bg-pale-dark">
                                  <th>Transaction ID</th>
                                   <th>Username</th>
                                  <th>Amount </th>
                                  <th>Description</th>
                                  
                                  <th>Datetime</th>
                                </tr>
                              </thead>
                              <tbody>
                          @if($trans->count()>0)
                          @foreach($trans as $trs)
                                <tr>
                                  <td>
                                    <a href="#" class="hover-primary ">
                                    {{$trs->trans_id}}
                                    </a>
                                  </td>
                                  <td> {{getUserName($trs->user_id)}}</td>
                                  <td> @if($trs->amount>0){{priceFormat($trs->amount)}} @else - @endif</td>
                                  <td> {{($trs->description)}}</td>
                               
                                  <td>
                                    <time class="timeago" datetime="{{date('Y-m-d T H:i:s Z',strtotime($trs->created_at))}}" title="{{date('Y-m-d  H:i',strtotime($trs->created_at))}} GMT">{{date('Y-m-d  H:i',strtotime($trs->created_at))}}</time>
                                  </td>
                                  {{--
                                  <td>medium</td>
                                  <td><span class="label label-success">Confirmed</span></td>
                                  --}}
                                </tr>
                                @endforeach   
                         @endif        
                                </tr>
                              </tbody>
                            </table>
                        </div>
                    </div>
                  </div>
              </div> 
            </div>
        </section>
@endsection

{{--
@section('scripts')
@include('manage.admin.dschart')
@endsection
--}}
