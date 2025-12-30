@extends('layouts.user.app')
@section('title')
    | {{ $page_title }}
@endsection
@section('content')
<style>
  .mybtn {
  margin-right: 10px;
}
.tn{margin-right: 10px}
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
                    <h4>Main Wallet Transfer</h4>
                    <div class="card-header-form">
                      @if(general()->is_pool_transfer=='yes')
                         <a href="javascript:void(0)" class="btn btn-xs btn-primary pull-right tn"  data-bs-toggle="modal" data-bs-target="#poolModel" >Pool To Main Wallet</a> 
                      @endif   
                      <a href="javascript:void(0)" class="btn btn-xs btn-primary pull-right tn"  data-bs-toggle="modal" data-bs-target="#globalModel" > Global To Main Wallet</a>  
                        <a href="javascript:void(0)" class="btn btn-xs btn-primary pull-right tn"  data-bs-toggle="modal" data-bs-target="#luckyModel" > Luckydraw To Main Wallet</a> 
                        <a href="javascript:void(0)" class="btn btn-xs btn-primary pull-right tn"  data-bs-toggle="modal" data-bs-target="#rewardModel" > Reward To Main Wallet</a>     
                    </div> 
                  </div>
                    <div class="card-body p-2">
                    <div class="table-responsive">
                       <table class="table table-bordered  table-striped1" id="dtable_1">
                        <thead>
                         <tr>
                         <th>Transaction ID</th>
                         <th>Amount</th>
                         <th> Transfer Fee</th>
                         <th> Total Amount</th>
                         <th> From Wallet</th>
                         <th> Status </th>
                        <th> Transfer Date </th>
                        </tr>
                      </thead>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>


  @if(general()->is_pool_transfer=='yes')

        <div class="modal fade" id="poolModel" tabindex="-1" role="dialog">
          <div class="modal-dialog" role="document">
            <div class="modal-content">
              <div class="modal-header border-bottom">
                <h5 class="modal-title">Pool Wallet To Main Wallet Transfer</h5>
              </div>
              <div class="modal-body">
                <form id="poolForm" method="post"   enctype="multipart/form-data">
                  @csrf
                   <div class="form-group text-center"><label class="price-heading">Pool Wallet Balance: <b>{{$userWallet->pool_wallet.' '.general()->symbol}}</b></label></div>
                  <div class="row">
                    <div class="col-sm-12">
                      <div class="form-group">                   
                        <label>Enter Amount:</label>
                        <input id="pool_amount" name="amount" class="form-control" placeholder="Enter Amount" required="" value="{{$userWallet->pool_wallet}}"  title="Amount is required" readonly="">
                      </div>
                    </div>
                  </div>  
                   <div class="row">
                    <div class="col-sm-6">
                      <div class="form-group">                   
                         <label>Transfer Fee:</label>
                           <input id="pool_fee" name="fee" class="form-control" placeholder="Transfer Fee" value="{{$pool_fee}}" required="" readonly="">
                      </div>
                    </div>
                     <div class="col-sm-6">
                      <div class="form-group">                   
                        <label>Final Amount:</label>
                       <input id="pool_final_amount" name="final_amount" class="form-control" value="{{$pool_final_amount}}"  placeholder="Final Amount" required="" readonly="" >
                       <p class="pool_status text-info"></p>
                      </div>
                    </div>
                  </div>   
                  <div class="form-group">
                    <label class="text-danger">
                       <b>Note:</b>
                      Pool wallet to main wallet transfer fee is {{$pool_fee}} $
                    </label>
                  </div>  
                  <div class="modal-footer">
                    <button type="submit" class="btn btn-info pool_action"  id="formvalidate" data-form="poolForm">Transfer Now</button>
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>

@endif


      <div class="modal fade" id="globalModel" tabindex="-1" role="dialog">
          <div class="modal-dialog" role="document">
            <div class="modal-content">
              <div class="modal-header border-bottom">
                <h5 class="modal-title">Global Wallet To Main Wallet Transfer</h5>
              </div>
              <div class="modal-body">
                <form id="globalForm" method="post"   enctype="multipart/form-data">
                  @csrf
                   <div class="form-group text-center"><label class="price-heading">Global Wallet Balance: <b>{{$userWallet->global_wallet.' '.general()->symbol}}</b></label></div>
                  <div class="row">
                    <div class="col-sm-12">
                      <div class="form-group">                   
                        <label>Enter Amount:</label>
                        <input id="pay_amount" name="amount" class="form-control" placeholder="Enter Amount" required="" title="Amount is required" onkeyup="getGlobalAmount()">
                      </div>
                    </div>
                  </div>  
                   <div class="row">
                    <div class="col-sm-6">
                      <div class="form-group">                   
                         <label>Transfer Fee:</label>
                           <input id="fee" name="fee" class="form-control" placeholder="Transfer Fee" value="0" required="" readonly="">
                      </div>
                    </div>
                     <div class="col-sm-6">
                      <div class="form-group">                   
                        <label>Final Amount:</label>
                       <input id="final_amount" name="final_amount" class="form-control" value="0"  placeholder="Final Amount" required="" readonly="" >
                       <p class="pstatus text-info"></p>
                      </div>
                    </div>
                  </div>   
                  <div class="form-group">
                    <label class="text-danger">
                       <b>Note:</b>
                      Global wallet to main wallet transfer fee is {{general()->global_withdraw_charge}} % 
                    </label>
                  </div>  
                  <div class="modal-footer">
                    <button type="submit" class="btn btn-info global_action"  id="formvalidate2" data-form="globalForm">Transfer Now</button>
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
 <div class="modal fade" id="luckyModel" tabindex="-1" role="dialog">
          <div class="modal-dialog" role="document">
            <div class="modal-content">
              <div class="modal-header border-bottom">
                <h5 class="modal-title">Luckydraw Wallet To Main Wallet Transfer</h5>
              </div>
              <div class="modal-body">
                <form id="luckyForm" method="post"   enctype="multipart/form-data">
                  @csrf
                   <div class="form-group text-center"><label class="price-heading">Luckydraw Wallet Balance: <b>{{$userWallet->luckydraw_wallet.' '.general()->symbol}}</b></label></div>
                  <div class="row">
                    <div class="col-sm-12">
                      <div class="form-group">                   
                        <label>Enter Amount:</label>
                        <input id="lucky_amount" name="amount" class="form-control" placeholder="Enter Amount" required="" title="Amount is required" onkeyup="getLuckydrawAmount()">
                      </div>
                    </div>
                  </div>  
                   <div class="row">
                    <div class="col-sm-6">
                      <div class="form-group">                   
                         <label>Transfer Fee:</label>
                           <input id="lucky_fee" name="fee" class="form-control" placeholder="Transfer Fee" value="0" required="" readonly="">
                      </div>
                    </div>
                     <div class="col-sm-6">
                      <div class="form-group">                   
                        <label>Final Amount:</label>
                       <input id="lucky_final_amount" name="final_amount" class="form-control" value="0"  placeholder="Final Amount" required="" readonly="" >
                       <p class="lucky_status text-info"></p>
                      </div>
                    </div>
                  </div>   
                  <div class="form-group">
                    <label class="text-danger">
                       <b>Note:</b>
                      Luckydraw wallet to main wallet transfer fee is {{general()->luckydraw_withdraw_charge}} % 
                    </label>
                  </div>  
                  <div class="modal-footer">
                    <button type="submit" class="btn btn-info lucky_action"  id="formvalidate2" data-form="luckyForm">Transfer Now</button>
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
        <div class="modal fade" id="rewardModel" tabindex="-1" role="dialog">
          <div class="modal-dialog" role="document">
            <div class="modal-content">
              <div class="modal-header border-bottom">
                <h5 class="modal-title">Reward Wallet To Main Wallet Transfer</h5>
              </div>
              <div class="modal-body">
                <form id="rewardForm" method="post"   enctype="multipart/form-data">
                  @csrf
                   <div class="form-group text-center"><label class="price-heading">Reward Wallet Balance: <b>{{$userWallet->reward_wallet.' '.general()->symbol}}</b></label></div>
                  <div class="row">
                    <div class="col-sm-12">
                      <div class="form-group">                   
                        <label>Enter Amount:</label>
                        <input id="lucky_amount" name="amount" class="form-control" placeholder="Enter Amount" required="" title="Amount is required" onkeyup="getLuckydrawAmount()">
                      </div>
                    </div>
                  </div>  
                  <div class="modal-footer">
                    <button type="submit" class="btn btn-info reward_action"  id="formvalidate2" data-form="rewardForm">Transfer Now</button>
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
@endsection
@section('scripts')
<script type="text/javascript">
  load_ajax_data();
 function load_ajax_data(){
 $('#dtable_1').DataTable({
          processing: true,
          serverSide: true,
          "ordering": false,
          "pageLength": 50,
       "lengthChange": false,
          
          // dom: 'Bfrtip',
          // buttons: [
          //   'csv', 'excel', 'pdf'
          // ],
          ajax: "{{ url('ajax-wallet-transfers') }}",
          columns: [
              { data: 'trans_id',name:'trans_id' },
              { data: 'amount',name:'amount' },         
              { data: 'fee',name:'fee' },         
              { data: 'total_amount',name:'total_amount' },         
              { data: 'wallet_type',name:'wallet_type' },         
              { data: '',name:'wallet_type' },         
              { data: 'created_at',name:'created_at' },              
          ],
          "autoWidth": false,              
                'columnDefs': [
                    { 
                        'targets': -2,
                        'defaultContent': '-',
                        'searchable': true,
                        'orderable': false,
                        'className': 'w-60',
                        'render': function (data, type, row, meta){
                          return '<span class="badge badge-success">  Success </span>';
                        }
                    }]
      });
}
</script>
<script type="text/javascript">
function getGlobalAmount(){
const val=parseFloat($("#pay_amount").val());
 const rate="{{general()->global_withdraw_charge}}";
  $('#fee').val(0);
  $('#final_amount').val(0);
 if(val=="")
 {
  return false;
 }
 if(val>0)
 {
 const fee=val*rate/100;
 const final=val-fee;
 $('#fee').val(fee);
 $('#final_amount').val(final);
  $('.pstatus').html("You will pay "+total+" with charge");
 }
}
function getPoolAmount(){
const val=parseFloat($("#pool_amount").val());
 const rate="{{general()->pool_withdraw_charge}}";
  $('#pool_fee').val(0);
  $('#pool_final_amount').val(0);
 if(val=="")
 {
  return false;
 }
 if(val>0)
 {
 const fee=val*rate/100;
 const final=val-fee;
 $('#pool_fee').val(fee);
 $('#pool_final_amount').val(final);
  $('.pool_status').html("You will pay "+total+" with charge");
 }
}
function getLuckydrawAmount(){
const val=parseFloat($("#lucky_amount").val());
 const rate="{{general()->luckydraw_withdraw_charge}}";
  $('#lucky_fee').val(0);
  $('#lucky_final_amount').val(0);
 if(val=="")
 {
  return false;
 }
 if(val>0)
 {
 const fee=val*rate/100;
 const final=val-fee;
 $('#lucky_fee').val(fee);
 $('#lucky_final_amount').val(final);
  $('.lucky_status').html("You will pay "+total+" with charge");
 }
}
$("#poolForm").submit(function(e)
{    e.preventDefault();
        $elm=$(".pool_action");
        $elm.hide();
        $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');
        $form=$(this);
        var formData = new FormData(this);
        $.ajax({
            method: 'POST',
            url: "{{route('confirm.pool.transfer')}}",
            data:formData,
            cache:false,
            contentType: false,
            processData: false,
            success: function(resp) {
                resp=JSON.parse(resp);
                $("#poolModel").modal('hide');
                if(resp.valid==1){
                    redirect_notify(resp.msg,"Please wait a moment..",resp.url,"success");
                 }else{
                    notify(resp.msg,"warning");
                    }
                $(".submit-loading").remove();
                $elm.show();
                return false;
            },
            error: function(data) {
            }
        });
});
$("#rewardForm").submit(function(e)
{    e.preventDefault();
        $elm=$(".reward_action");
        $elm.hide();
        $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');
        $form=$(this);
        var formData = new FormData(this);
        $.ajax({
            method: 'POST',
            url: "{{route('confirm.reward.transfer')}}",
            data:formData,
            cache:false,
            contentType: false,
            processData: false,
            success: function(resp) {
                resp=JSON.parse(resp);
                $("#poolModel").modal('hide');
                if(resp.valid==1){
                    redirect_notify(resp.msg,"Please wait a moment..",resp.url,"success");
                 }else{
                    notify(resp.msg,"warning");
                    }
                $(".submit-loading").remove();
                $elm.show();
                return false;
            },
            error: function(data) {
            }
        });
});
$("#globalForm").submit(function(e)
{    e.preventDefault();
        $elm=$(".global_action");
        $elm.hide();
        $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');
        $form=$(this);
        var formData = new FormData(this);
        $.ajax({
            method: 'POST',
            url: "{{route('confirm.global.transfer')}}",
            data:formData,
            cache:false,
            contentType: false,
            processData: false,
            success: function(resp) {
                resp=JSON.parse(resp);
                  $("#globalModel").modal('hide');
                if(resp.valid==1){
                    redirect_notify(resp.msg,"Please wait a moment..",resp.url,"success");
                 }else{
                    notify(resp.msg,"warning");
                    }
                $(".submit-loading").remove();
                $elm.show();
                return false;
            },
            error: function(data) {
            }
        });
});
$("#luckyForm").submit(function(e)
{    e.preventDefault();
        $elm=$(".lucky_action");
        $elm.hide();
        $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');
        $form=$(this);
        var formData = new FormData(this);
        $.ajax({
            method: 'POST',
            url: "{{route('confirm.luckydraw.transfer')}}",
            data:formData,
            cache:false,
            contentType: false,
            processData: false,
            success: function(resp) {
                resp=JSON.parse(resp);
                  $("#luckyModel").modal('hide');
                if(resp.valid==1){
                    redirect_notify(resp.msg,"Please wait a moment..",resp.url,"success");
                 }else{
                    notify(resp.msg,"warning");
                    }
                $(".submit-loading").remove();
                $elm.show();
                return false;
            },
            error: function(data) {
            }
        });
});
</script> 
@endsection
