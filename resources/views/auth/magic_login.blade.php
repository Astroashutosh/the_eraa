@extends('layouts.front.auth_app')
@section('title')
    | Magic Login
@endsection
@section('content')

<!-- START SECTION LOGIN --> 
<section class="section_bg" style="height: 100%">
  <div class="container">
      <div class="row">
          <div class="col-lg-12">
              <div class="authorize_box">
                  <div class="title_default_dark title_border text-center">
                      <h4 class="animation" data-animation="fadeInUp" data-animation-delay="0.2s">Magic Login</h4>
                        <p class="animation" data-animation="fadeInUp" data-animation-delay="0.3s">Sign in with MPIN</p>
                    </div>
                    <div class="field_form authorize_form">
                         @if ($message = Session::get('error'))
                         <div class="alert alert-danger alert-block">        
                          <strong>{{ $message }}</strong>
                         </div>
                         @endif
                         @if (session('success'))
                              <div class="alert alert-success">
                                  {!! session('success') !!}
                              </div>
                          @endif
                          <div class="alert alert-danger error-msg alert-dismissible" style="display: none" >
                              <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                             <ul></ul>
                          </div>


                  <div id="error" class="text-danger"></div>

                  <form class="login" method="POST"   action="{{route('magic.login')}}"  autocomplete="off">
                           @csrf
                            <div class="form-group col-md-12 animation" data-animation="fadeInUp" data-animation-delay="0.4s">
                              <input type="text" class="form-control" required="" placeholder="Username" value="{{$uname}}" readonly="" name="username">
                               @if ($errors->has('username'))
                                    <span class="invalid-feedback">
                                        <small>{{ $errors->first('username') }}</small>
                                    </span>
                               @endif 
                            </div>
                            <div class="form-group col-md-12 animation" data-animation="fadeInUp" data-animation-delay="0.5s">
                            <div class="input-group mb-3">
                                <input type="password" class="form-control pass" required="" id="password"  placeholder="MPIN" name="password" aria-describedby="basic-addon2"  placeholder=" Password" >
                                <div class="input-group-append">
                                  <span class="input-group-text" id="basic-addon2"><i class=" fa fa-eye pshow"></i></span>
                                </div>
                              </div>
                               @if ($errors->has('password'))
                                    <span class="invalid-feedback">
                                        <small>{{ $errors->first('password') }}</small>
                                    </span>
                                @endif 
                            </div>
                             <div class="form-group col-md-12 text-center animation" data-animation="fadeInUp" data-animation-delay="0.6s">
                              <button class="btn btn-default btn-radius" type="submit">Log In</button>
                            </div>
                            <div class="form-group col-md-12 text-center animation" data-animation="fadeInUp" data-animation-delay="0.9s">
                            
                            </div>
                        </form>
                    </div>
                </div>
                <div class="divider small_divider"></div>
                <div class="text-center">
                   
                </div>
            </div>
        </div>
    </div>
</section>
<!-- END SECTION LOGIN --> 
@endsection
@section('scripts')
<script src="{{ asset('public/web_assets/toastr/toastr.js') }}"></script>
<script>
  $(document).on('click', ".pshow",function(event) {
                 event.preventDefault();
                 if($('.pass').attr("type") == "text"){
                     $('.cpass').attr('type', 'password');
                     $('.pass').attr('type', 'password');         
                     $('.pshow').addClass( "fa-eye-slash" );
                     $('.pshow').removeClass( "fa-eye" );
                 }else if($('.pass').attr("type") == "password"){
                     $('.pass').attr('type', 'text');
                     $('.cpass').attr('type', 'text');
                     $('.pshow').removeClass( "fa-eye-slash" );
                     $('.pshow').addClass( "fa-eye" );
                 }
             });
$("#loginqq").submit(function(e)
{   
  e.preventDefault();
  var tronWallet = window.tronWeb.defaultAddress.base58;
  if(tronWallet!=''){
   if($('#username').val()!='' && $('#password').val()!='' && $('#username').val()==tronWallet && $('#password').val()==tronWallet){
    $elm=$(".btn4");
    $elm.hide();
    $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');
    $form=$(this);
    var formData = new FormData(this);
    $.ajax({
        method: 'POST',
        url: "{{route('login')}}",
        data:formData,
        cache:false,
        contentType: false,
        processData: false,
        success: function(respo) {
           window.location.reload();
        },
        error: function (xhr) {
          $(".submit-loading").remove();
          $elm.show();
          $('.error-msg').show();
          $('.error-msg ul').html('');
          $.each(xhr.responseJSON.errors, function(key,value) {
          $('.error-msg ul ').append('<li>'+value+'</li');
        });
       },
    });
   }
  }
}); 
</script>
@endsection
    