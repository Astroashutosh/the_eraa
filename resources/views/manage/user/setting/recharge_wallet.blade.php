@extends('layouts.user.app')
@section('title')
    | {{ $page_title }}
@endsection
@section('content')
        <section class="section">
          
          <div class="section-body">
           <div class="row clearfix">
              <div class="col-12 col-md-12 col-lg-12 ">
                <div class="card">
                  <div class="card-header">
                    <h4>Topup Cash Wallet</h4>
                  </div>
                  <div class="card-body">
                      <div class="form-group">
                    <div class="panel-body text-center8">

                      
                     <div class="row justify-content-center">
                    <div class="col-xs-12 col-sm-12 col-lg-4">
                    
             
                      <form method="post" action="{{route('topup.cash.wallet')}}" enctype="multipart/form-data">
                       @csrf
                          

                        <div class="form-group">
                         <label> Transaction Pin <span class="text-danger">*</span></label>
                            <input type="text" name="transaction_pin" id="coupon"  class="form-control" value="{{ old('transaction_pin')}}" placeholder="Transaction Pin" />
                            <p class="upin text-info"></p>
                              @if($errors->has('transaction_pin'))
                                  <span class="text-danger">{{ $errors->first('transaction_pin') }}</span>
                              @endif
                        </div>  
                            <div class="form-group text-center">
                                <button type="submit" class="btn btn-primary btn-lg "> Topup Now</button>
                            </div>
                      </form> 

                      </div>


                   </div>
                  
                   <div class="row justify-content-center">
                   <div class="col-xs-12 col-sm-12 col-lg-6">

                        <ul class="list-group">                             
                               <li class="list-group-item" style="color:red"><strong> You can user unused product pin for topup your cash wallet.</strong></li>
                            </ul>
                       </div>
                     </div>
                            
                        </div>
                    </div>
                   
                  </div>
                  <div class="card-footer text-center4">

                 
                      
                  </div>
                </div>
              </div>
          </div>
      </div>
    </section>
@endsection
@section('scripts')')

<script type="text/javascript">
    $(document).on('input','#coupon',function() {
    var pin = $('#coupon').val();
    var token = "{{csrf_token()}}";
    $.ajax({
      type: "POST",
      url:"{{route('check.unused.pin')}}",
      data:{
        'pin_code': pin ,
        '_token' : token
      },
      success:function(data){
        $(".upin").html(data);
      }
    });
  });
</script>

@endsection