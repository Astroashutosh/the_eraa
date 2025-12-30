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
                    <h4>{{$page_title}}</h4>
                    <div class="card-header-form">
                        <a href="javascript:void(0)" class="btn btn-xs btn-primary pull-right tn"  data-bs-toggle="modal" data-bs-target="#luckyModel" >Main Wallet To Luckydraw Wallet </a>     
                    </div> 
                  </div>
                    <div class="card-body p-2">
                    <div class="table-responsive">
                       <table class="table table-bordered  table-striped1" id="dtable_1">
                        <thead>
                         <tr>
                         <th>Transaction ID</th>
                         <th>Amount</th>
                         {{-- <th> Transfer Fee</th> 
                          <th> Total Amount</th> --}}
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
      
 <div class="modal fade" id="luckyModel" tabindex="-1" role="dialog">
          <div class="modal-dialog" role="document">
            <div class="modal-content">
              <div class="modal-header border-bottom">
                <h5 class="modal-title">Main Wallet To Luckydraw Wallet Transfer</h5>
              </div>
              <div class="modal-body">
                <form id="luckyForm" method="post"   enctype="multipart/form-data">
                  @csrf
                   <div class="form-group text-center"><label class="price-heading">Main Wallet Balance: <b>{{$userWallet->balance.' '.general()->symbol}}</b></label></div>
                  <div class="row">
                    <div class="col-sm-12">
                      <div class="form-group">                   
                        <label>Enter Amount:</label>
                        <input id="lucky_amount" name="amount" class="form-control" placeholder="Enter Amount" required="" title="Amount is required" onkeyup="getLuckydrawAmount()">
                      </div>
                    </div>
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
          ajax: "{{ url('ajax-luckydraw-wallet-transfers') }}",
          columns: [
              { data: 'trans_id',name:'trans_id' },
              { data: 'amount',name:'amount' },         
              // { data: 'fee',name:'fee' },         
              // { data: 'total_amount',name:'total_amount' },         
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
$("#luckyForm").submit(function(e)
{    e.preventDefault();
        $elm=$(".lucky_action");
        $elm.hide();
        $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');
        $form=$(this);
        var formData = new FormData(this);
        $.ajax({
            method: 'POST',
            url: "{{route('confirm.main.wallet.transfer')}}",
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
