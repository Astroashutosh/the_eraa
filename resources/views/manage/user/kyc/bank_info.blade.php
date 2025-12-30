@extends('layouts.user.app')
@section('title')
    | {{ $page_title }}
@endsection
@section('content')
<style>
  .invalid-feedback{
    display: block;
  }
</style>
   <section class="section">
   <ul class="breadcrumb breadcrumb-style ">
      <li class="breadcrumb-item">
         <h4 class="page-title m-b-0">Profile</h4>
      </li>
   </ul>
   <div class="section-body">
   <div class="row justify-content-center mt-sm-4 ">
      <div class="col-12 col-md-12 col-lg-8">
         <div class="card">
            <div class="padding-20">
               <form method="post" id="kycForm" class="needs-validation1" enctype="multipart/form-data">
                  @csrf
                  <div class="card-header">
                     <h4>Your Bank Information    @if($profile->bank_status=='verified') <b style='color:green;' >[ <i class='fa fa-check-circle'></i>Verified ]</b> @endif </h4>
                  </div>
                  <div class="card-body">
                     <div class="row ">

                      <div class="col-sm-6">
                           <div class="form-group " >
                              <label for="account_no" class="txtlbl">Account Number <span class="text-danger"></span></label>
                              <input type="text" class="form-control " name="account_no"  value="{{$profile?$profile->account_no:''}}" placeholder="A/C no."  @if($profile->bank_status=='verified') readonly @endif>
                              @if ($errors->has('account_no'))
                              <span class="invalid-feedback">
                              <small>{{ $errors->first('account_no') }}</small>
                              </span>
                              @endif
                           </div>
                        </div>
                        <div class="col-sm-6">
                           <div class="form-group " >
                              <label for="account_holder_name" class="txtlbl">Account Holder's Name <span class="text-danger"></span></label>
                              <input type="text" class="form-control " name="account_holder_name"   value="{{$profile?$profile->account_holder_name:''}}"     @if($profile->bank_status=='verified') readonly @endif placeholder="Account Holder Name" >
                              @if ($errors->has('account_holder_name'))
                              <span class="invalid-feedback">
                              <small>{{ $errors->first('account_holder_name') }}</small>
                              </span>
                              @endif
                           </div>
                        </div>

                          

                        
                     </div>
                     <div class="row">

                      <div class="col-sm-6">
                           <div class="form-group " >
                              <label for="bank_name" class="txtlbl">Bank Name <span class="text-danger"></span></label>
                              <input type="text" class="form-control " name="bank_name"   value="{{$profile?$profile->bank_name:''}}"     @if($profile->bank_status=='verified') readonly @endif placeholder="Bank Name" >
                              @if ($errors->has('bank_name'))
                              <span class="invalid-feedback">
                              <small>{{ $errors->first('bank_name') }}</small>
                              </span>
                              @endif
                           </div>
                        </div>
                       <div class="col-sm-6">
                           <div class="form-group " >
                              <label for="ifsc" class="txtlbl">IFSC Code <span class="text-danger"></span></label>
                              <input type="text" class="form-control " name="ifsc"   value="{{$profile?$profile->ifsc:''}}"      placeholder="IFSC" @if($profile->bank_status=='verified') readonly @endif>
                              @if ($errors->has('ifsc'))
                              <span class="invalid-feedback">
                              <small>{{ $errors->first('ifsc') }}</small>
                              </span>
                              @endif
                           </div>
                        </div>
                        
                      
                     </div>
                     <div class="row">
                      <div class="col-sm-6">
                           <div class="form-group " >
                              <label for="bank_branch" class="txtlbl">Bank Branch <span class="text-danger"></span></label>
                              <input type="text" class="form-control " name="bank_branch"   value="{{$profile?$profile->bank_branch:''}}"  placeholder="Bank Branch Name" @if($profile->bank_status=='verified') readonly @endif >
                              @if ($errors->has('bank_branch'))
                              <span class="invalid-feedback">
                              <small>{{ $errors->first('bank_branch') }}</small>
                              </span>
                              @endif
                           </div>
                        </div>
                        <div class="col-sm-6">
                           <div class="form-group " >
                            @if($profile->bank_status!='verified')
                              <label for="passbook" class="txtlbl">Upload Bank Passbook <span class="text-danger"></span></label>
                              <input type="file" class="form-control " name="passbook" accept=".png, .jpg, .jpeg" @if($profile->bank_status=='verified') readonly @endif>
                              <i class="text-danger">(Passbook photo should be jpg,jpeg,png)</i>
                              {{-- format less than 500KB --}}
                              @if ($errors->has('passbook'))
                              <span class="invalid-feedback">
                              <small>{{ $errors->first('passbook') }}</small>
                              </span>
                              @endif
                            @endif
                              @if(!empty($profile->passbook))
                              <br>
                              <a target="_blank" href="{{url('public/uploads/doc/'.$profile->passbook)}}">
                              <img  class="img img-responsive img-thumbnail"   src="{{asset('public/uploads/doc/'.$profile->passbook)}}" style="width: 200px;">
                              </a>
                              @endif
                           </div>
                        </div>
                        <div class="col-sm-6">
                        </div>
                     </div>
                     <div class="card-footer text-center">
                        @if($profile->bank_status!='verified')
                        <input type="hidden" name="type" value="bank">
                        <button class="btn btn-primary btn2 btn_action"  id="formvalidate" data-form="kycForm" >Update Now</button>
                        @endif
                     </div>
               </form>
               </div>
            </div>
         </div>
      </div>
   </div>
</section>
@endsection
@section('scripts')


<script type="text/javascript">
  
   $("#kycForm").submit(function(e)
    {    e.preventDefault();
        $elm=$(".btn_action");
        $elm.hide();
        $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');
        $form=$(this);
        var formData = new FormData(this);
      
        $.ajax({
            method: 'POST',
            url: "{{route('submit.bank.kyc')}}",
            data:formData,
            cache:false,
            contentType: false,
            processData: false,
            success: function(resp) {
                resp=JSON.parse(resp);
                if(resp.valid==1){
                    redirect_notify(resp.msg,"Please wait a moment..",resp.url,"success");
                 }
                  
                 else{
                    notify(resp.msg,"error");
                    }
                $(".submit-loading").remove();
                $elm.show();
                return false;
            },
          error: function (xhr) {
               $(".submit-loading").remove();
               $elm.show();
              
               $.each(xhr.responseJSON.errors, function(key,value) {
                
               $('input[name='+key+']').after("<span class='error text-danger'>"+value+"</span>");
                 
             });
            },
        });
});
</script>

@endsection