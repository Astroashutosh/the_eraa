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
         <!--  <div class="card-header">
            <h4>Wallet Transfer Log</h4>
            <div class="card-header-form">
              <a href="javascript:void(0)" class="btn btn-xs btn-primary pull-right tn" data-bs-toggle="modal" data-bs-target="#trModel"><i class="fa fa-plus"></i> Earning To Withdrawl</a>

            </div>
&nbsp;&nbsp;
             <div class="card-header-form">
              <a href="javascript:void(0)" class="btn btn-xs btn-primary pull-right tn" data-bs-toggle="modal" data-bs-target="#trModel2"><i class="fa fa-plus"></i>Withdrawl To Registration</a>

            </div>
          </div> -->








<div class="card-header">
  <h4>Wallet Transfer Log</h4>

  @if(Route::currentRouteName() != 'withdrawltoRegistration')
  <div class="card-header-form me-2">
    <a href="javascript:void(0)" class="btn btn-xs btn-primary pull-right tn" data-bs-toggle="modal" data-bs-target="#trModel">
      <i class="fa fa-plus"></i> Earning To Withdrawal
    </a>
  </div>
  @endif

  @if(Route::currentRouteName() != 'earningtoWithdral')
  <div class="card-header-form me-2">
    <a href="javascript:void(0)" class="btn btn-xs btn-primary pull-right tn" data-bs-toggle="modal" data-bs-target="#trModel2">
      <i class="fa fa-plus"></i> Withdrawal To Registration
    </a>
  </div>
  @endif

</div>





          
          <div class="card-body p-2">
            <div class="table-responsive1">
              <table class="table table-bordered  table-striped1" id="dtable_1">
                <thead>
                  <tr>
                    <th>Transaction ID</th>
                    <th>Description</th>
                    <th>Transfer Amount({{general()->symbol}})</th>
                   
                    <th> Charge({{general()->symbol}})</th>
                    <th>Final Amount({{general()->symbol}})</th>
                  

                    <th> Status </th>
                    <th> Date </th>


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

<div class="modal fade" id="trModel" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header  border-bottom">
        <h5 class="modal-title">Earning wallet to Withdrawl wallet</h5>
      </div>
      <div class="modal-body">
        <form id="transferForm" method="post" enctype="multipart/form-data">
          @csrf
          <div class="form-group text-center">
            <label>Earning Wallet Balance: <b>{{general()->symbol.$userWallet->withdrawl_wallet}}</b></label><br>

          </div>

        


          <div class="row">
            <div class="col-sm-12">
              <div class="form-group">
                <label>Enter Amount:</label>
                <input id="pay_amount" name="amount"   class="form-control" placeholder="Enter Amount" required="" title="Amount is required">

              </div>

            </div>
          </div>
{{--
          <div class="row">
            <div class="col-sm-6">
              <div class="form-group">
                <label>Transferred Fee:</label>
                <input id="fee" name="fee" class="form-control" placeholder="Transfer Fee" value="0" required="" readonly="">
              </div>

            </div>

            <div class="col-sm-6">
              <div class="form-group">
                <label>Final Amount:</label>
                <input id="final_amount" name="final_amount" class="form-control" value="0" placeholder="Final Amount" required="" readonly="">

              </div>

            </div>
            <p class="pstatus text-info"></p>
          </div>






          <div class="form-group">

            <label class="text-danger">
              <b>Note:</b>
              Minimum transfer amount should be {{general()->min_transfer.''.general()->symbol}} and max {{general()->max_transfer.''.general()->symbol}}<br>
              Transfer charge should be {{general()->usdt_transfer_fee}}%

            </label>
          </div>

--}}
          <div class="modal-footer">
            <input name='wallet' value='withdrawl_wallet' hidden>
            <button type="submit" class="btn btn-info btn_action" id="formvalidate" data-form="transferForm">Transfer</button>
            <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>




<div class="modal fade" id="trModel2" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header  border-bottom">
        <h5 class="modal-title">Withdrawl wallet to Registration wallet</h5>
      </div>
      <div class="modal-body">
        <form id="transferFormw2r" method="post" enctype="multipart/form-data">
          @csrf
          <div class="form-group text-center">
            <label>Withdrawl Wallet Balance: <b>{{general()->symbol.$userWallet->main_withdrawl_wallet}}</b></label><br>

          </div>

          <div class="row">
            <div class="col-sm-12">
              <div class="form-group">
                <label>Enter Amount:</label>
                <input id="pay_amount" name="amount" type="text" class="form-control" placeholder="Enter Amount" required="" title="Amount is required">

              </div>

            </div>
          </div>
 
          <div class="modal-footer">
            <input name='wallet' value='withdrawl_wallet' hidden>
            <button type="submit" class="btn btn-info btn_action" id="formvalidate" data-form="transferForm">Transfer</button>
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
  $(document).on('input', '#username', function() {
    var search_name = $('#username').val();
    var token = "{{csrf_token()}}";
    $.ajax({
      type: "POST",
      url: "{{route('get_user_id_for_fund_transfer')}}",
      data: {
        'user_id': search_name,
        '_token': token
      },
      success: function(data) {
        data = JSON.parse(data);
        console.log(data.msg);
        $(".ustatus").html(data.msg);
      }
    });
  });


  // $(document).on('keyup', '#pay_amount', function() {
  //   var inputAmount = parseFloat($('#pay_amount').val());
  //   var token = "{{csrf_token()}}";

  //   $.ajax({
  //     type: "POST",
  //     url: " ",
  //     data: {
  //       'inputAmount': inputAmount,
  //       '_token': token
  //     },
  //     success: function(data) {
  //       resp = JSON.parse(data);
  //       $(".pstatus").html(resp.html);
  //       $("#final_amount").val(resp.final_amount);
  //       $("#fee").val(resp.charge);

  //     }
  //   });


  // });

  $('#pay_amount').keyup(function(event) {
    var regex = /[0-9]|\./;
    var text = $('#pay_amount').val();

    if (!(regex.test(text))) {
      $(".pstatus").html("<span style='color: red'>Invalid Amount</span>");
    }
  });





  $("#transferForm").submit(function(e) {
    e.preventDefault();
    $elm = $(".btn_action");
    $elm.hide();
    $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');
    $form = $(this);
    var formData = new FormData(this);

    $.ajax({
      method: 'POST',
      url: "{{route('wallet_transfer_confirm')}}",
      data: formData,
      cache: false,
      contentType: false,
      processData: false,
      success: function(resp) {
        resp = JSON.parse(resp);
        if (resp.valid == 1) {
          redirect_notify(resp.msg, "Please wait a moment..", resp.url, "success");
         
        } else {
          notify(resp.msg, "error");
        }
        $(".submit-loading").remove();
        $elm.show();
        return false;
      },
      error: function(data) {}
    });
  });



  $("#transferFormw2r").submit(function(e) {
    e.preventDefault();
    $elm = $(".btn_action");
    $elm.hide();
    $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');
    $form = $(this);
    var formData = new FormData(this);

    $.ajax({
      method: 'POST',
      url: "{{route('wallet_transfer_confirm_w2r')}}",
      data: formData,
      cache: false,
      contentType: false,
      processData: false,
      success: function(resp) {
        resp = JSON.parse(resp);
        if (resp.valid == 1) {
          redirect_notify(resp.msg, "Please wait a moment..", resp.url, "success");
         
        } else {
          notify(resp.msg, "error");
        }
        $(".submit-loading").remove();
        $elm.show();
        return false;
      },
      error: function(data) {}
    });
  });


</script>

 @if(Route::currentRouteName() != 'withdrawltoRegistration')
   <script>
var type='/e2r';
  </script>

@else
   <script>
  var type='/w2r';
  </script>
@endif

<script type="text/javascript">
  load_ajax_data();

  function load_ajax_data() {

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
      ajax: "{{ url('ajax-wallet-transfer-log') }}"+type,
      columns: [{
          data: 'trans_id',
          name: 'transfer_records.trans_id'
        },
        {
          data: 'description',
          name: 'transfer_records.description'
        },
          {
          data: 'amount',
          name: 'transfer_records.amount'
        },
       
        {
          data: 'charge',
          name: 'transfer_records.charge'
        },
       {
          data: 'total_amount',
          name: 'transfer_records.total_amount'
        },
        {
          data: '',
          name: 'transfer_records.charge'
        },
        {
          data: 'created_at',
          name: 'transfer_records.created_at'
        },
      ],
      "autoWidth": false,
      'columnDefs': [{
        'targets': -2,
        'defaultContent': '-',
        'searchable': true,
        'orderable': false,
        'className': 'w-60',
        'render': function(data, type, row, meta) {
          return '<span class="badge badge-success">  Success </span>';
        }
      }]
    });
  }
</script>

@endsection