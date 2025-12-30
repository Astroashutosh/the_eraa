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
            <h4>Fund Transfer Log</h4>
            <div class="card-header-form">
              <a href="javascript:void(0)" class="btn btn-xs btn-primary pull-right tn" data-bs-toggle="modal" data-bs-target="#trModel"><i class="fa fa-plus"></i> Add New Request</a>

            </div>
          </div>
          <div class="card-body p-2">
           <div class="table-responsive">
  <table class="table table-bordered table-striped table-hover text-nowrap" id="dtable_1">
    <thead class="table-dark">
      <tr>
        <th>Transaction ID</th>
        <th>From User</th>
        <th>To User</th>
           <th>Type</th>
        <th>Transfer Amount ({{ general()->symbol }})</th>
        {{-- 
        <th>Charge ({{ general()->symbol }})</th>
        <th>Final Amount ({{ general()->symbol }})</th>
        --}}
        <th>Status</th>
        <th>Date</th>
      </tr>
    </thead>
    <tbody>
      <!-- Your dynamic rows will go here -->
    </tbody>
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
        <h5 class="modal-title">P2P Transfer</h5>
      </div>
      <div class="modal-body">
        <form id="transferForm" method="post" enctype="multipart/form-data">
          @csrf
       

          <div class="row">
            <div class="col-sm-12">
              <div class="form-group">
                <label>Wallet</label>
                <select class='form-control' name='wallet'>
                  <option value='e2r'> Earning Wallet  ({{general()->symbol.$userWallet->withdrawl_wallet}}) </option>
                   <option value='r2r'> Registration Wallet  ({{general()->symbol.$userWallet->deposit_wallet}})</option>
                </select>
                
              </div>

            </div>
          </div>

          <div class="row">
            <div class="col-sm-12">
              <div class="form-group">
                <label>To Wallet Address:</label>
                <input id="username" name="username" class="form-control" placeholder="To wallet Address" required="" title="Wallet Address is required">
                <p class="ustatus text-info"></p>
              </div>

            </div>
          </div>



          <div class="row">
            <div class="col-sm-12">
              <div class="form-group">
                <label>Enter Amount:</label>
                <input id="pay_amount" name="amount" type="number" class="form-control" placeholder="Enter Amount" required="" title="Amount is required">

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
            <!-- <input name='wallet' value='withdrawl_wallet' hidden> -->
            <button type="submit" class="btn btn-info btn_action" id="formvalidate" data-form="transferForm">Submit</button>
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
      url: "{{route('transfer.confirm')}}",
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
      ajax: "{{ url('ajax-p2p-transfer-log') }}",
      columns: [{
          data: 'trans_id',
          name: 'transfer_records.trans_id'
        },
           {
          data: 'from_user_name',
          name: 'users.username'
        },
        {
          data: 'to_user_name',
          name: 'users.username'
        },
         {
          data: 'type',
          name: 'transfer_records.type'
        },
        {
          data: 'total_amount',
          name: 'transfer_records.total_amount'
        },
        // {
        //   data: 'charge',
        //   name: 'transfer_records.charge'
        // },
        // {
        //   data: 'amount',
        //   name: 'transfer_records.amount'
        // },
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