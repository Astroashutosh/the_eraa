@extends('layouts.user.app')
@section('title')
    | {{ $page_title }}
@endsection
@section('content')

<section class="section">
          <ul class="breadcrumb breadcrumb-style ">
            <li class="breadcrumb-item">
              <h4 class="page-title m-b-0"></h4>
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
                    <h4> Purchased Packages</h4>
                    <div class="ms-auto">
                      <a href="{{url('investment_index')}}" class="btn btn-primary btn-sm">Purchase Again</a>
                    </div>
                    <div class="card-header-form">
                    </div>
                  </div>
                    <div class="card-body p-2">

               

                    <div class="table-responsive">
                      <table class="table table-bordered  table-striped1" id="example">
                        <thead>
                        <tr>
                           
                        <th>Package Name</th> 
                   
                            <th>Total Amount</th> 
                           
                            <th>Payment Method</th>
                            <th>Status</th>
                            <th> Date</th>
                            
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $i=1;
                            @endphp
                            @foreach($lending_log as $ll)
                                    <tr>
                                        
                                        <td>{{$ll->package_name}}</td>
                                        <td>
                                         {{$ll->lend_amount}}  {{general()->symbol}}  
                                        </td>
                                                                 
                                        
                                        <td>
                                             @if($ll->payment_method==1)
                                               @lang('Transaction Pin')                                               
                                                @elseif($ll->payment_method == 2)
                                                    @lang('Online')
                                                @elseif ($ll->payment_method == 3)
                                                @lang('Cash On Delivery')
                                                @elseif ($ll->payment_method == 4)
                                                @lang('Deposit Wallet')
                                                @endif
                                   
                                        </td>
                                      

                                        <td> 
                                      
                                        <span class="w-75 badge badge-capsule
                                   
                                        @if ($ll->status == 0)
                                            badge-primary
                                        @elseif($ll->status == 2)
                                            badge-danger
                                         @else
                                            badge-success   
                                        @endif
                                  
                                    ">
                                         @if($ll->status==1)
                                              {{'Purchased'}}
                                         @else
                                         {{'Pending'}}

                                         @endif
                                 

                                </span></td>
                                <td>{{$ll->created_at}}</td>
                                     </tr>
                            @endforeach
                        </tbody>
                      
                         
                      </table>
                    </dih>

                     
                  </div>
                </div>
              </div>
            </div>
           
          </div>
        </section>
   
   

@endsection