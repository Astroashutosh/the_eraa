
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
                    <h4> Deposit History</h4>
                    <div class="card-header-form">
                         <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#depositModel" class="btn btn-xs btn-primary pull-right tn" ><i class="fa fa-plus"></i> Deposit Fund</a>
                   
                    </div>
                  </div>
                    <div class="card-body p-2">
                    <div class="table-responsive">
                      <table class="table table-bordered  table-striped1" id="dtable_1">
                        <thead>
                      <tr>
                        <th> Transaction Id </th>
                        <th> Amount </th>
                        <th> Currency </th>
                       
                        <th> Status </th>
                        <th> Date</th>
                        </tr>
                      </thead>
                      <tbody>
                       
                      </tbody>
                         
                      </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>
           
          </div>
        </section>


<div class="modal fade" id="depositModel" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header border-bottom">
        <h5 class="modal-title">{{trans('Deposit Fund ')}}</h5>
      </div>
      <div class="modal-body">
       
               <form id="depositForm" method="post"   enctype="multipart/form-data">
                  @csrf
                
                <div class="row">
                  <div class="col-sm-12">   
                  <div class="form-group text-center">
                    <label class="price-heading">Current  Wallet Balance: <b>{{ $userWallet->deposit_wallet ?? 'N/A' }} {{ general()->symbol }}</b></label>
                  </div>
                </div>
              </div>
                  <div class="row">
                    <div class="col-sm-12">
                      <div class="form-group">
                        <label>Enter Amount:</label>
                        <input  name="amount" type="number" class="form-control" placeholder="Amount" required="" title="Amount is required">                   
                      </div>
                    </div>
                  </div> 
{{--
                  <div class="row">
                    <div class="col-sm-12">
                      <div class="form-group">
                        <label>Choose Currency</label>
                        <select name="deposit_currency" class="form-control">
                          <option value="BTC">Bitcoin (BTC)</option>
                          <option value="BCH">Bitcoin Cash (BCH)</option>
                          <option value="DOGE">Dogecoin(DOGE)</option>
                          <option value="ETH">Ether (ETH)</option>
                          <option value="USDT.TRC20">USDT (TRC20)</option>
                          <option value="LTC">Litecoin (LTC)</option> 
                          <option value="TRX">TRON (TRX)</option>
                        </select>           
                      </div>
                    </div>
                  </div>  

                  --}}
                   
                  <div class="modal-footer">
                    <button type="submit" class="btn btn-info btn_action"  id="formvalidate" data-form="depositForm">{{trans('Submit')}}</button>
                    <button type="button" class="btn btn-danger" data-dismiss="modal">{{trans('Close')}}</button>
                  </div>
                </form>
      </div>
    </div>
  </div>
</div>


  
@endsection

@section('scripts')

<script type="text/javascript">





$("#depositForm").submit(function(e)
{    e.preventDefault();
        $elm=$(".btn_action");
        $elm.hide();
        $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');
        $form=$(this);
        var formData = new FormData(this);
      //  var formData = new FormData(document.getElementById('#depositForm'));
        $.ajax({
            method: 'POST',
            url: "{{route('deposit.fund')}}",
            data:formData,
            cache:false,
            contentType: false,
            processData: false,
            success: function(resp) {
                resp=JSON.parse(resp);
                if(resp.valid==1){
                  $("#depositModel").modal('hide');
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
});
</script> 

<script type="text/javascript">
   load_ajax_data();
 function load_ajax_data(){

 $('#dtable_1').DataTable({
          processing: true,
          serverSide: true,
          "ordering": false,
          "pageLength": 50,
          dom: 'Bfrtip',
          buttons: [
            'csv', 'excel', 'pdf'
          ],
          ajax: "{{ url('/ajax-pending-deposits') }}",
            columns: [
            
                { data: '',name:'deposits.transaction_hash' },
              { data: 'amount',name:'deposits.amount' },
              { data: 'currency',name:'deposits.currency' },                     
              { data: '',name:'deposits.status' },
              { data: 'date',name:'deposits.created_at' },
            
              ],
               "autoWidth": false,              
                'columnDefs': [

                      { // options
                        'targets': -2,
                        'defaultContent': '-',
                        'searchable': true,
                        'orderable': false,
                       
                        'className': 'w-60',
                        'render': function (data, type, row, meta){
                         
                          return '<span>'+row.status+'</span>';
                                  
                        }

                    },
                    { 
                        'targets': -5,
                        'defaultContent': '-',
                        'searchable': true,
                        'orderable': false,
                       
                        'className': 'w-60',
                        'render': function (data, type, row, meta){
                          
                          return '<a  target="_blank" href="https://tronscan.io/#/transaction/'+row.transaction_hash+'">'+row.transaction_hash+'</a>';
                                  
                        }

                    },
                     
                    

          ]
      });
}

</script>
@endsection
