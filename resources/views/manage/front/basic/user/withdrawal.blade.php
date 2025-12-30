@extends($activeTemplate.'layouts.master')
@section('content')
<div class="payment-history-section padding-bottom padding-top">
    <div class="container">
        <div class="row">
            <div class="col-xl-3">
                <div class="dashboard-menu">
                    @include($activeTemplate.'user.partials.dp')
                    <ul>
                        @include($activeTemplate.'user.partials.sidebar')
                    </ul>
                </div>
            </div>
            <div class="col-xl-9">
                
                <!-- <div class="row"> -->
                    <button class="btn btn-success" style="float:right;" type="button" data-toggle="modal" data-target="#exampleModal"><i class="fa fa-plus"></i> Add Request </button>
                <!-- </div> -->
                
                <table class="payment-table section-bg">
                    <thead>
                        <tr>
                            <th>@lang('Transaction ID')</th>
                            <th>@lang('Withdraw Amount')</th>
                            <th>@lang('Withdraw Date')</th>
                            <th>@lang('Status')</th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach($withdrawal_request as $request)
                      <tr>
                       <td>TXN{{ $request->id }}{{ $request->uid }}</td>
                       <td>₦ {{ $request->amount }}</td>
                       <td>{{ $request->datetime }}</td>
                       <td>{{ $request->status($request->status) }}</td>
                      </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>



<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Add Withdraw Request</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
    <form method="post" action="{{ route('user.withdraw.request') }}" id="submit_form">
      {{ csrf_field() }}
      <div class="modal-body">
       <p>Payment can only be recieved via Bank</p>
       <p>When withdrawal is initiated, it takes 1 to 7 days</p>
       <p>Minimum withdrawal is <strong>₦5,000</strong></p>
       <p>Maximum withdrawal  is the package worth of the member</p>
       <hr>
       <h5 style="text-align: center; border: 1px solid #0017a4; padding: 10px; border-radius: 40px;">Wallet Balance : ₦ {{ isset(Auth::user()->wallet)?Auth::user()->wallet:0  }}</h5>
       <hr>

       <input type="number" name="amount" class="form-control" placeholder="Enter Amount || eg: ₦5,000" id="amount">

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary btn-submit">Submit</button>
      </div>
    </form>
    </div>
  </div>
</div>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

<script type="text/javascript">
$(document).ready(function(){
  $('#submit_form').submit(function(e){
    e.preventDefault();
    $btn=$('.btn-submit');
    $btn.hide();
    $btn.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');
    var balance='{{ isset(Auth::user()->wallet)?Auth::user()->wallet:0 }}';
    var amount=$('#amount').val();
    if(amount==''){
        notify('error', 'Please Enter Amount');
        $('#amount').focus();
        $('#amount').css('border','2px solid red');
        $('.submit-loading').remove();
        $btn.show();
        return false;
    }
    else if(amount<5000){
        notify('error', 'Please Enter Correct Amount Minimum Amount is ₦5000.');
        $('#amount').focus();
        $('#amount').css('border','2px solid red');
        $('.submit-loading').remove();
        $btn.show();
        return false;
    }
    // else if(amount>balance){
    //     notify('error', 'Your wallet balance amount is low please enter correct amount.');
    //     $('#amount').focus();
    //     $('#amount').css('border','2px solid red');
    //     $('.submit-loading').remove();
    //     $btn.show();
    //     return false;
    // }

    $form=$(this);
    var formData= new FormData(this);
    $.ajax({
      type:'POST',
      url:'{{ route("user.withdraw.request") }}',
      data:formData,
      cache:false,
      contentType: false,
      processData: false,
      success: function(res){       
        var resp=jQuery.parseJSON(res);
        if(resp.valid==0 && resp.success=='error'){
          notify(resp.success, resp.msg);  
        }
        else if(resp.valid==1 && resp.success=='success'){
          notify(resp.success, resp.msg);  
          setTimeout(function(){
           $('.submit-loading').remove();
           $btn.show();
          window.location.reload();
        }, 2000);
        }
      },
    });

  });
});
</script>

@endsection
@push('breadcrumb-plugins')
    <li><a href="{{route('user.home')}}">@lang('Dashboard')</a></li>
@endpush
