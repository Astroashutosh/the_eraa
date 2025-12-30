@extends('layouts.admin.app')
@section('title')
| {{ $page_title }}
@endsection
@section('content')
<!-- Content Header (Page header) -->
<div class="content-header">
    <div class="d-flex align-items-center">
        <div class="me-auto">
            <h4 class="page-title">{{ $page_title }}</h4>
            <div class="d-inline-block align-items-center">
                <nav>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{url('admin/home')}}"><i class="mdi mdi-home-outline"></i></a></li>
                        <li class="breadcrumb-item active" aria-current="page">Withdraw </li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
<!-- Main content -->
<section class="content">
  <div class="row">
    <div class="col-12">
      <div class="box">
        <div class="box-header with-border">
          <h3 class="box-title">Payout Details</h3> 
          <h6 class="box-subtitle"></h6>
      </div>
      <!-- /.box-header -->
      <div class="box-body">
         <div class="row">
            <div class=" @if($trans['status'] == 0)  col-md-6 @else col-md-12 @endif">
                 <table class="table table-striped table-bordered table-hover">
                <tr>
                    <th>Title</th>
                    <td><b>Detail</b></td>
                </tr>
                <tr>
                    <th>Transaction:</th>
                    <td>{{$trans->withdraw_id}}</td>
                </tr>
                <tr>
                    <th>User Name:</th>
                    <td>{{getUserFullName($trans->user_id)}} [{{getUserName($trans->user_id)}}]</td>
                </tr>
             
            <tr>
                    <th>Wallet Address</th>
                    <td>
                        <div class="input-group mb-3" style="display: inline-flex;">
                            <input type="text" class="form-control" placeholder="Wallet Aaddress" id="withdraw_wallet" value="{{$trans->withdraw_wallet}}" aria-label="BTC Address" aria-describedby="basic-addon2">
                            <div class="input-group-append">
                                <button class="btn btn-outline-secondary btn-primary" type="button" onclick="myFunction('withdraw_wallet')">Copy</button>
                            </div>
                        </div>
                        <script>
                            function myFunction(elm) {
                                var copyText = document.getElementById(elm);
                                copyText.select();
                                document.execCommand("copy");
                                alert("Copied the text: " + copyText.value);
                            }
                        </script>
                    </td>
                </tr>
                <tr>
                    <th>Amount Need to Transfer</th>
                    <td> {{priceFormat($trans->amount)}}</td>
                </tr>
             {{--   <tr>
                    <th>Charge Of Withdraw</th>
                    <td>{{$general->symbol}} {{priceFormat($trans->charge)}} </td>
                </tr>

                <tr>
                    <th>TDS Of Withdraw</th>
                    <td>{{$general->symbol}} {{priceFormat($trans->tds)}} </td>
                </tr>
                <tr>
                    <th>Total Amount</th>
                    <td>{{$general->symbol}} {{priceFormat($trans->total_amount)}}</td>
                </tr>--}}
             
                <!-- <tr>
                    <th>Withdraw from Wallet</th>
                    <td> <b>{{strtoupper(str_replace('_',' ',$trans->withdraw_wallet))}}</b></td>
                </tr> -->
              
                <tr>
                    <th>Given Processing Time</th>
                    <td> {{$trans->processing_time}} </td>
                </tr>
                <tr>
                    <th>Date Of Create</th>
                    <td>  {{ date('g:ia \o\n l jS F Y', strtotime($trans->created_at)) }}</td>
                </tr>
                
                          {{--
                 @php

                   $bank=json_decode($trans->bank_info,true);
                  @endphp
                 <tr>
                  
                    <th>Account No.</th>
                    <td>  {{$bank['account_no']}}</td>
                </tr>

                <tr>
                  
                    <th>Account Holder's Name</th>
                    <td>  {{$bank['bank_username']}}</td>
                </tr>
                  <tr>
                  
                    <th>Bank Name</th>
                    <td>  {{$bank['bank_name']}}</td>
                </tr>
                <tr>
                  
                    <th>Bank IFSC</th>
                    <td>  {{$bank['ifsc']}}</td>
                </tr>
      <tr>
                  
                    <th>Bank Branch</th>
                    <td>  {{$bank['branch']}}</td>
                </tr>--}}
                <tr>
                  
                    <th>Status</th>
                    <td>  <?php
                              $approve_status = $trans['status'];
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
                </tr>
<!-- 
                                            <tr>
                                                <th>Request Text</th>
                                                <td> {!! $trans->detail !!}</td>
                                            </tr>
                                        -->
                                    </table>

                                      <p style="color: red">Charge Already taken. Send {{$general->symbol}} {{priceFormat($trans->amount)}} To The User</p>
                                </div>

                         @if($trans['status'] == 0)        
                                <div class="col-md-6">
                                    <form class="form-horizontal" method="post" action="{{route('withdraw.process', $trans->id)}}" >
                                        {{csrf_field()}}
                                        <div class="form-body">
                                           <div class="row">
                                               <div class="col-md-12">
                                                
                                                 <div class="form-group">
                                                   <strong class="col-md-12">Message</strong>
                                                   <hr>
                                                    @if ($errors->any())
                                                 @foreach ($errors->all() as $error)
                                                 <div class="invalid-feedback text-danger" style="display:block">{{$error}}</div>
                                                 @endforeach
                                                 @endif
                                                   <textarea class="form-control col-md-12" id="message" name="message" rows="5">approved</textarea>
                                                 <br>
                                                 
                                                    <input placeholder="Enter Transaction Hash" class='form-control' name='t_hash' > 
                                               </div>
                                             <button type="submit"  name="status" value="1" class="btn btn-success btn-block">Pay</button>
                                               <button type="submit" name="status" value="3" class="btn btn-danger btn-block">Reject</button>
                                           </div>
                                       </div>
                                   </div>
                               </form>
                           </div>
                           @endif
                       </div>            
                   </div>
                   <input type="hidden" id="ethAccountID" value="">
                   <!-- /.box-body -->
               </div>
               <!-- /.box -->          
           </div>
           <!-- /.col -->
       </div>
       <!-- /.row -->
   </section>
   <!-- /.content -->

@endsection
