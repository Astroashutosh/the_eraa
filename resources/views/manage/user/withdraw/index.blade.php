@extends('layouts.user.app')
@section('title')
    | {{ $page_title }}
@endsection
@section('content')
<style>
  .mybtn {
  margin-right: 10px;
}
</style>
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
                    <h4>Pending Requests</h4>
                    <div class="card-header-form">
                      
                      @if(general()->is_withdraw_enable=='yes')
                           <a href="javascript:void(0)" class="btn btn-xs btn-primary pull-right tn"  data-bs-toggle="modal" data-bs-target="#wdModel" ><i class="fa fa-plus"></i> Withdrawal Now</a>                          
                      @else
                        <i><b class="text-danger">Note: Stay tune withdraw will start soon</b></i>
                      @endif 
                      
                    </div> 
                  </div>
                    <div class="card-body p-2">
                    <div class="table-responsive">
                      <table class="table table-bordered  table-striped1" id="example">
                        <thead>
                         <tr>
                        <th>User ID</th>

                        <th>Transaction ID</th>
                        {{-- <th>Token ({{general()->earning_currency}})
                        </th>
                       
                        <th>Amount</th>
                        <th> Admin fee</th>
                        <th> Charge</th>
                        --}}
                        <th> Requested Amount</th>
                          <th> Wallet  </th>
                        <th> Wallet Address </th>
                        <th> Processing Time</th>    
                      <!--   <th> From Wallet</th> -->
                        <th> Status</th>
                        <th> Generated Date </th>
                        </tr>
                      </thead>
                      <tbody>
                        @if($logs->count()>0)
                                 @php
                                   $i=1;
                                 @endphp
                                @foreach($logs as $trs)
                                 <tr>
                                  <td>{{Auth::user()->username}}</td>
                                      <td>{{$trs->withdraw_id}}</td>
                                     {{-- <td>{{priceFormat($trs->amount)}}</td>
                                      <td>{{priceFormat($trs->pv)}}</td>
                                      <td>{{priceFormat($trs->admin_fee)}}</td>
                                      <td>{{priceFormat($trs->charge)}}</td>
                                      --}}
                                      <td>{{priceFormat($trs->total_amount)}}</td>

                                      <td>{{ ucwords(str_replace('_', ' ', $trs->method_name)) }}</td>
                                        <td>{{$trs->withdraw_wallet}}</td>
                                      <td>{{$trs->processing_time}}  </td>
                                      <!-- <td>{{strtoupper(str_replace('_',' ',$trs->withdraw_wallet))}}  </td> -->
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
   @if(general()->is_withdraw_enable=='yes')
        <div class="modal fade" id="wdModel" tabindex="-1" role="dialog">
          <div class="modal-dialog" role="document">
            <div class="modal-content">
              <div class="modal-header  border-bottom">
                <h5 class="modal-title">Withdrawal Now </h5>
              </div>
              <div class="modal-body">
                <form id="wdForm" method="post"   enctype="multipart/form-data">
                  @csrf

                  {{--
                   <div class="form-group text-center">
                    
                    <label class="price-heading">Current  Balance: <b>{{general()->earning_currency.$userWallet->withdrawl_wallet}}</b></label>
                  
                  </div>
                  --}}
                
                  <div class="row">


 <div class="col-sm-12">
                      <div class="form-group">                   
                           <label> Wallet : </label>
                          <select  class='form-control' name="wallet" id="" required>
                              <option value="withdrawl_wallet">Withdrawl Wallet [{{general()->earning_currency.$userWallet->withdrawl_wallet}}]</option>
                              <option value="game_wallet">Game Wallet [ERA {{$userWallet->game_wallet}}]</option>
                          </select>
                      </div>
                    </div>

                   <div class="col-sm-12">
                      <div class="form-group">                   
                           <label>  Wallet Address:</label>
                     <input type="text" readonly  class="form-control" name="withdraw_wallet"  required placeholder="Enter withdrawl wallet address" value="{{Auth::user()->wallet_address}}">   
                      </div>
                    </div>
                    <div class="col-sm-12">
                      <div class="form-group">                   
                           <label>  Amount:</label>
                    <input type="number" id="pay_amount" name="amount" class="form-control" placeholder="Enter Amount" required="" title="Amount is required" onkeyup="getGst()">
                      </div>
                    </div>

                    {{--
                    <div class="col-sm-6">
                      <div class="form-group">                   
                         <label>Admin fee:</label>
                           <input id="admin_fee" name="admin_fee" class="form-control" placeholder="Admin fee" value="0" required="" readonly="">
                      </div>
                    </div>
                    --}}


                  </div>  

                {{--
                  <div class="row">
                    <div class="col-sm-6">
                      <div class="form-group">                   
                         <label>Withdraw Fee:</label>
                           <input id="fee" name="fee" class="form-control" placeholder="Withdraw Fee" value="0" required="" readonly="">
                      </div>
                    </div>
                     <div class="col-sm-6">
                      <div class="form-group">                   
                        <label>You will received:</label>
                       <input id="final_amount" name="final_amount" class="form-control" value="0"  placeholder="Final Amount" required="" readonly="" >
                       <p class="pstatus text-info"></p>
                      </div>
                    </div>
                  </div> 
                  --}}
                  
                
                  {{--     
                  <div class="form-group">
                    <label class="text-danger">
                      <b>Note:</b><br>
           Withdraw Capping Per day {{general()->earning_currency.''.Auth::user()->capping}} <br>
       
            -> Maximum withdraw  should be     {{general()->earning_currency.' '.general()->max_withdraw }} <br>
          -> Withdrawal fee is {{general()->widthraw_fee}}% and admin fee {{general()->admin_fee}}% <br>
               ->Make sure your bank account details are verified<br>
       
                    </label>
                  </div> 
         --}}
                 
                  <div class="modal-footer">
                    <button type="submit" class="btn  btn_action" style="background: linear-gradient(135deg, #00191b 0%, #00393f 50%, #00444a 100%) !important;
color:#00e3e8; "  id="formvalidate" data-form="wdForm">Submit</button>
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
        @endif
@endsection
@section('scripts')
<script type="text/javascript">
function getGst(){
const val=parseFloat($("#pay_amount").val());
//var type=$("input[name=withdraw_wallet]:checked").val();
var admin_fee="{{general()->admin_fee}}";
 var rate="{{general()->widthraw_fee}}";
/*console.log(type);
if(type =='binary_wallet')
{
  rate="{{general()->widthraw_fee}}";
}*/
  $('#admin_fee').val(0);
  $('#fee').val(0);
  $('#final_amount').val(0);
 if(val=="")
 {
  return false;
 }
 if(val>0)
 {
 const tds=val*admin_fee/100;
 const fee=val*rate/100;
 const final=val-(fee+tds);
 $('#admin_fee').val(tds); 
 $('#fee').val(fee);
 $('#final_amount').val(final);
 // $('.pstatus').html("You will pay "+total+" with charge");
 }
}
$("#wdForm").submit(function(e)
{    e.preventDefault();
 swal({
        title: 'Are you sure?',
        text: "please confirm once",
        type: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: ' Yes ',
        cancelButtonText: ' No ',
        confirmButtonClass: 'btn btn-success btn-md mybtn',
        cancelButtonClass: 'btn btn-primary btn-md mybtn',
        buttonsStyling: false,
        reverseButtons: true
    }).then((result) =>
    {
        if(result.value)
        {
        $elm=$("#formvalidate");
        $elm.hide();
        $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');
        $form=$(this);
        var formData = new FormData(this);
        $.ajax({
            method: 'POST',
            url: "{{route('confirm.withdraw.store')}}",
            data:formData,
            cache:false,
            contentType: false,
            processData: false,
            success: function(resp) {
                resp=JSON.parse(resp);
                if(resp.valid==1){
                    redirect_notify(resp.msg,"Please wait a moment..",resp.url,"success");
                 }else{
                    notify(resp.msg,"error");
                    }
                $(".submit-loading").remove();
                $elm.show();
                return false;
            },
            error: function(data) {
            }
        });
      }
    })
});
$(document).on('click', '.cancel_request', function(e)
{
     e.preventDefault();
      swal({
        title: 'Would you like to proceed?',
        text: " ",
        type: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: ' Yes ',
        cancelButtonText: ' No ',
        confirmButtonClass: 'btn btn-success btn-md mybtn',
        cancelButtonClass: 'btn btn-primary btn-md mybtn',
        buttonsStyling: false,
        reverseButtons: true
    }).then((result) =>
    {
        if(result.value)
        {
        var _token = $("meta[name='csrf-token']").attr("content");
        var id=$(this).attr('data-id');
          $elm=$(this);
          $elm.hide();
          $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');        
           $.ajax({
            method:"POST",
            url:"{{route('withdraw.cancelled')}}",
            data:{id:id,_token:_token},
            success:function(data)
            {
            $(".submit-loading").remove();
            $elm.show();
            var data = jQuery.parseJSON(data);
            if(data.valid == 1)
            {  
             redirect_notify(data.msg,'Please wait while we redirect',window.location.reload(),"success");
            }
            else
            {
                notify(data.msg, "info");
                return false;
            }
            }
        });
            return false;
        }
    })
});
</script> 
@endsection
