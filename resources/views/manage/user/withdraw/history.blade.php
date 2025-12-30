@extends('layouts.user.app')
@section('title')
    | {{ $page_title }}
@endsection
@section('content')
        <section class="section">
          <ul class="breadcrumb breadcrumb-style ">
            <li class="breadcrumb-item">
              <h4 class="page-title m-b-0">{{ $page_title }}</h4>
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
                    <h4> Withdrawal History</h4>
                    <div class="card-header-form">
                    </div>
                  </div>
                    <div class="card-body p-2">
                    <div class="table-responsive">
                         <table class="table table-bordered  table-striped1" id="example">
                        <thead>
                         <tr>
                        <th>Transaction ID</th>
                       {{--   <th>Amount</th>
                      <th> Admin fee</th>
                        <th> Charge</th>
                        --}}
                        <th> Requested Amount</th>
                        <th> Processing Time</th>    
                        <th>Transaction hash</th>
                       <!--  <th> From Wallet</th>   -->                   
                        <th> Status</th>
                        <th>  Date </th>
                        <th>  Comment </th>
                        <th> Response Date</th>
                        </tr>
                      </thead>
                      <tbody>
                        @if($whistory->count()>0)
                                 @php
                                   $i=1;
                                 @endphp
                                @foreach($whistory as $trs)
                                 <tr>
                                      <td>{{$trs->withdraw_id}}</td>
                                      {{--    
                                      <td>{{priceFormat($trs->amount)}}</td>
                                    <td>{{priceFormat($trs->admin_fee)}}</td>
                                      <td>{{priceFormat($trs->charge)}}</td>
                                      --}}
                                      <td>{{priceFormat($trs->total_amount)}}</td>
                                            <td>{{$trs->processing_time}}  </td>
                                               <td>{{$trs->transaction_response}}  </td>
                                          <!--   <td>{{strtoupper(str_replace('_',' ',$trs->withdraw_wallet))}}  </td> -->
                                            <td>
                                                <?php
                                                    $approve_status = $trs['status'];
                                                    if($approve_status == 0){
                                                        echo '<span class="badge btn-warning"> Pending</span>';
                                                    }
                                                    if($approve_status == 1){
                                                        echo '<span class="badge badge-success">Approved</span>';
                                                    }
                                                    if($approve_status == 3){
                                                        echo '<span class="badge badge-danger">Cancelled</span>';
                                                    }
                                                ?>
                                            </td>
                                            <td>{{date('d-m-Y H:i A',strtotime($trs->created_at))}}</td>
                                              <td>  {{$trs->detail}}</td> 
                                            <td>{{$approve_status != 0 ? new_date($trs->updated_at):''}}</td>
                                 </tr>
                                @endforeach
                                @endif
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>
@endsection
