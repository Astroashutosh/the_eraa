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

    <div class="row justify-content-center">
      <div class="col-md-6">
        <div class="card">
          <div class="card-header">
            <h4>Allowance</h4>

          </div>
          <div class="card-body px-5">
            <form id="allowanceForm" method="post" enctype="multipart/form-data">
              @csrf

              <div class="row">
                <div class="col-sm-12">
                  <div class="form-group">
                    <label>To Wallet Address:</label>
                    <input id="wallet_address" name="wallet_address" class="form-control" placeholder="To wallet Address" required="" title="Wallet Address is required">
                    <p class="ustatus text-info"></p>
                  </div>

                </div>
              </div>
              <div class="row">
                <div class="col-sm-12">
                  <div class="form-group">
                    <label>Status</label>
                    <select class='form-control' name='status' id='status'>
                      <option value='allow'> Allow </option>
                      <option value='notallow'> Not Allow</option>
                    </select>

                  </div>

                </div>
              </div>








              <button disabled type="submit" class="btn btn-info btn4" id="allowance_confirm" data-form="transferForm">Submit</button>

            </form>

          </div>
        </div>
      </div>
    </div>


  <div class="row">
              <div class="col-12">
                <div class="card">
                  <div class="card-header">
                    <h4> Allowance History</h4>
                    <div class="card-header-form">
                    </div>
                  </div>
                   <div class="card-body p-2">
                    <div class="table-responsive">
                      <table class="table table-bordered  table-striped1" id="example">
                        <thead>
                        <tr>
                        <th> Id</th>
                        <th> Wallet Address</th>
                        <th> Status</th>
                         <th> Date</th>
                        </tr>
                      </thead>
                      <tbody>
                        @foreach($allowance as $a)
                                <tr>
                                      <td>{{$loop->iteration}}</td>
                                      <td>{{substr($a->wallet_address,0,4)}}...{{substr($a->wallet_address,-4)}}</td>
                                      <td>
                                      @if($a->status=='allow')
                                       Allow
                                      @else
                                       Not Allow
                                      @endif
                                      </td>
                                      <td>{{$a->created_at}}</td>
                                </tr>

                          @endforeach
                                
                           </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>




  </div>
</section>
{{--
<div class="modal fade" id="trModel" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header  border-bottom">
        <h5 class="modal-title">P2P Transfer</h5>
      </div>
      <div class="modal-body">
        <form id="allowanceForm" method="post" enctype="multipart/form-data">
          @csrf
       

          <div class="row">
            <div class="col-sm-12">
              <div class="form-group">
                <label>Wallet</label>
                <select class='form-control' name='wallet'>
                  <option value='e2r'> Earning Wallet  ({{general()->symbol.$userWallet->withdrawl_wallet}}) </option>
<option value='r2r'> Registration Wallet ({{general()->symbol.$userWallet->deposit_wallet}})</option>
</select>

</div>

</div>
</div>

<div class="row">
  <div class="col-sm-12">
    <div class="form-group">
      <label>To Wallet Address:</label>
      <input id="wallet_address" name="wallet_address" class="form-control" placeholder="To wallet Address" required="" title="Wallet Address is required">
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

<div class="modal-footer">
  <!-- <input name='wallet' value='withdrawl_wallet' hidden> -->
  <button type="submit" class="btn btn-info btn_action" id="allowance_confirm" data-form="transferForm">Submit</button>
  <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
</div>
</form>
</div>
</div>
</div>
</div>
--}}

@endsection
@section('scripts')
<script type="text/javascript">
  $(document).on('input', '#wallet_address', function() {
    var search_name = $('#wallet_address').val();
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
        if (data.status == 200) {
          $('#allowance_confirm').prop('disabled', false);

        } else {
          $('#allowance_confirm').prop('disabled', true);
        }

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

</script>



<script src="{{asset('public/contract_assets/contract_setting.js')}}"></script>
<script>
$('#allowanceForm').submit(function(e){
   e.preventDefault();
    var wallet_address= $('#wallet_address').val();
    var status = $('#status').val();
    allowanceAction(wallet_address,status);
})

  </script>



@endsection