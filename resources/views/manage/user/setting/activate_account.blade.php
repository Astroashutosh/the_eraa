@extends('layouts.user.app')
@section('title')
    | {{ $page_title }}
@endsection
@section('content')
        <section class="section">
          <ul class="breadcrumb breadcrumb-style ">
            <li class="breadcrumb-item">
              <h4 class="page-title m-b-0">Activate Your Account</h4>
            </li>
          </ul>
          <div class="section-body">
           <div class="row clearfix">
              <div class="col-12 col-md-12 col-lg-12 ">
                <div class="card">
                  <div class="card-header">
                    <h4>Account Activation</h4>
                  </div>
                  <div class="card-body">
                      <div class="form-group">
                    <div class="panel-body text-center">
                            <ul class="list-group">
                              @if(auth()->user()->status==0)
                                <li class="list-group-item" style="color:red"><strong>Your account is not active yet.</strong></li>
                                <li class="list-group-item" style="color:red"><strong> Please activate your account by using valid pin to earn money.</strong></li>
                               @else
                               <li class="list-group-item" style="color:red"><strong> You can activate other account by using valid pin and UserId.</strong></li>

                               @endif 
                            </ul>
                        </div>
                    </div>
                   
                  </div>
                  <div class="card-footer text-center4">

                  <div class="row justify-content-center">
                    <div class="col-xs-12 col-sm-12 col-lg-4">
                    <div class="card">
                      <!-- <div class="card-header">
                        <h4>  Account Activation</h4>
                      </div> -->
                      <div class="card-body">
                       
                    <form method="post" action="{{route('activate.account')}}" enctype="multipart/form-data">
                       @csrf
                        <div class="form-group">
                         <label> UserId <span class="text-danger">*</span></label>
                            <input type="text" name="userid" id="userid" class="form-control" value="{{ old('userid')}}" placeholder="Enter userId" />
                            
                              @if($errors->has('userid'))
                                  <span class="text-danger">{{ $errors->first('userid') }}</span>
                              @endif
                        </div>  

                        <div class="form-group">
                         <label> Pin <span class="text-danger">*</span></label>
                            <input type="text" name="coupon" id="coupon" class="form-control" value="{{ old('coupon')}}" placeholder="Enter  valid Pin" />
                            <p class="upin text-info"></p>
                              @if($errors->has('coupon'))
                                  <span class="text-danger">{{ $errors->first('coupon') }}</span>
                              @endif
                        </div>  
                            <div class="form-group text-center">
                                <button type="submit" class="btn btn-primary btn-lg "> Activate Now</button>
                            </div>
                      </form>   
                      </div>
                    </div>
              </div>
            </div>
                      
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
      url:"{{route('get.unused.pin')}}",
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