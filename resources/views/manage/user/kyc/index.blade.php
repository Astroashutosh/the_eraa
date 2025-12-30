@extends('layouts.user.app')
@section('title')
| {{ $page_title }}
@endsection
@section('content')
<section class="section">
  <ul class="breadcrumb breadcrumb-style ">
    <li class="breadcrumb-item">
      <h4 class="page-title m-b-0">{{$page_title}}</h4>
    </li>
  </ul>
  <div class="section-body">
    <div class="row mt-sm-4 justify-content-center">
      <div class="col-12 col-md-12 col-lg-7">
        <div class="card">
          <div class="card-header">
            <h4>{{$page_title}}</h4>
          </div>
          <div class="card-body">
           @if(!empty($status) && $status->status=="pending")
           <h5 class='text-warning'>Your request is in process...</h5>
           @elseif(!empty($status) && Auth::user()->is_kyc=="yes")
           <h6 class='text-success'> <i class='fa fa-check-circle' ></i> KYC Verified</h6>
           <form method="post"  enctype="multipart/form-data">
            @csrf
            <div class="row">
              <div class="form-group">
                <label>Gov Id Number</label>
                <input type="text" class="form-control" name="adhaar_number" value="{{$status->adhaar_number}}" readonly>
              <div class="row pt-2">
              <div class="form-group col-sm-6">
                <label>Gov Id Front Image</label><br>
                <a href="{{asset('public/uploads/kyc_doc/'.$status->adhaar_front)}}" target="_blank">
                <img src="{{asset('public/uploads/kyc_doc/'.$status->adhaar_front)}}" id="front_image" style="width:100px;margin-top: 3%;">
              </a>
              </div>
              <div class="form-group col-sm-6">
                <label>Gov Id Back Image</label><br>
                 <a href="{{asset('public/uploads/kyc_doc/'.$status->adhaar_front)}}" target="_blank">
                <img src="{{asset('public/uploads/kyc_doc/'.$status->adhaar_back)}}" id="back_image" style="width:100px;margin-top: 3%;">
              </a>
              </div>
            </div>
               {{--  <select class="form-control " name="document_type" onchange="changeDocument(this.value)" readonly>
                  <option value="pan" {{($status->document_type=="pan")?'selected':''}}>Pancard</option>
                </select>
                ---------}}
              </div>

              {{--
              <div class="form-group">
                <label id="document_label">Pancard Number</label>
                <input type="text" name="pancard_number" id="number" title="Pancard number is rquired"  class="form-control " placeholder="Enter Pancard Number" value="{{$status->pancard_number}}"  readonly />
              </div>
              <div class="form-group col-sm-6">
                <label>Pancard Front Image</label><br>
                <a href="{{asset('public/uploads/kyc_doc/'.$status->pan_front)}}" target="_blank">
                <img src="{{asset('public/uploads/kyc_doc/'.$status->pan_front)}}" id="pan_front" style="width:100px;margin-top: 3%;">
              </a>
              </div>
              <div class="form-group col-sm-6">
                <label>Pancard Back Image</label><br>
                 <a href="{{asset('public/uploads/kyc_doc/'.$status->pan_front)}}" target="_blank">
                <img src="{{asset('public/uploads/kyc_doc/'.$status->pan_back)}}" id="pan_back" style="width:100px;margin-top: 3%;">
              </a>
              </div>

--}}
            </div>
         </form>
         @elseif((!empty($status) && $status->status=="reject") || empty($status))
         @if((!empty($status) && $status->status=="reject") || (Auth::user()->is_kyc=="yes"))
         <h5 class='text-danger'>{{ $status->description }}</h5>
         <span>You can request again.</span>
         @endif
         <form method="post" id="submitKycForm" enctype="multipart/form-data">
          @csrf
          <div class="row">
            <div class="form-group">
              <label>Gov Id Number</label>
              <input type="text" name="adhaar_number" id="number" title="Adhaar is rquired"  class="form-control " placeholder="Enter Adhaar Number"  />
              <!-- <select class="form-control" name="document_type" onchange="changeDocument(this.value)">
                {{--------------<option value="aadhar" >Aadhar</option> ------------}}
                <option value="pan" >Pancard</option>
                {{-------------- <option value="driving-license" >Driving License</option> ----------}}
              </select> -->
              </div>
              <div class="form-group col-sm-6">
                <label>Gov Id Front Image</label>
                <input type="file" name="adhaar_front"  class="form-control "  title="Image required"  accept="image/jpeg, image/png" onchange="showFrontImage(this)" />
                <img src="" id="front_image" style="width:100px;margin-top: 3%;">
              </div>
              <div class="form-group col-sm-6">
                <label>Gov Id Back Image</label>
                <input type="file" name="adhaar_back"  class="form-control "  title="Image required"  accept="image/jpeg, image/png" onchange="showBackImage(this)" />
                <img src="" id="back_image" style="width:100px;margin-top: 3%;">
              </div>

{{--
              <div class="form-group">
                <label id="document_label">Pancard Number</label>
                <input type="text" name="pancard_number" maxlength="10" id="number" title="Pancard is rquired"  class="form-control " placeholder="Enter Pancard Number"  />
              </div>
              <div class="form-group col-sm-6">
                <label>Pancard Front Image</label>
                <input type="file" name="pan_front"  class="form-control "  title="Image required"  accept="image/jpeg, image/png" onchange="showFrontPan(this)" />
                <img src="" id="pan_front" style="width:100px;margin-top: 3%;">
              </div>
              <div class="form-group col-sm-6">
                <label>Pancard Back Image</label>
                <input type="file" name="pan_back"  class="form-control "  title="Image required"  accept="image/jpeg, image/png" onchange="showBackPan(this)" />
                <img src="" id="pan_back" style="width:100px;margin-top: 3%;">
              </div>
              --}}



            </div>

            
            <div class="card-footer text-center">
             <button class="btn btn-primary submitbtn" type="submit">Submit</button>
           </div>
         </form>
         @endif
       </div>
     </div>
   </div>
 </div>
</section>
@endsection
@section('scripts')
<script>
  function showFrontImage(input) {
    if (input.files && input.files[0]) {
      var reader = new FileReader();
      reader.onload = function(e) {
        $('#front_image').attr('src', e.target.result);
        $('#front_image').hide();
        $('#front_image').fadeIn(650);
      }
      reader.readAsDataURL(input.files[0]);
    }
  }
   function showFrontPan(input) {
    if (input.files && input.files[0]) {
      var reader = new FileReader();
      reader.onload = function(e) {
        $('#pan_front').attr('src', e.target.result);
        $('#pan_front').hide();
        $('#pan_front').fadeIn(650);
      }
      reader.readAsDataURL(input.files[0]);
    }
  }
  function showBackImage(input) {
    if (input.files && input.files[0]) {
      var reader = new FileReader();
      reader.onload = function(e) {
        $('#back_image').attr('src', e.target.result);
        $('#back_image').hide();
        $('#back_image').fadeIn(650);
      }
      reader.readAsDataURL(input.files[0]);
    }
  }
  function showBackPan(input) {
    if (input.files && input.files[0]) {
      var reader = new FileReader();
      reader.onload = function(e) {
        $('#pan_back').attr('src', e.target.result);
        $('#pan_back').hide();
        $('#pan_back').fadeIn(650);
      }
      reader.readAsDataURL(input.files[0]);
    }
  }
 function changeDocument_(value){
        if(value=="aadhar"){
          $("#document_label").text("Aadhar Number");
          $("#upload_document_label").text("Upload Aadhar");
          $("#number").attr("placeholder","Enter Aadhar Number");
          $("#number").attr("title","Aadhar is required");
        }
        if(value=="pan"){
          $("#document_label").text("Pan Number");
          $("#upload_document_label").text("Upload Pan");
          $("#number").attr("placeholder","Enter Pan Number");
          $("#number").attr("title","Pan is required");
        }
        if(value=="driving-license"){
          $("#document_label").text("Driving License Number");
          $("#upload_document_label").text("Upload Driving License");
          $("#number").attr("placeholder","Enter Driving License number");
          $("#number").attr("title","Driving License is required");
        }
      } 
  $("#submitKycForm").submit(function(e){    
    e.preventDefault();  
    $('.error-msg').hide();
    $elm=$(".submitbtn");
    $elm.hide();
    $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');
    $form=$(this);
    var formData = new FormData(this);
    $.ajax({
      type: 'POST',
      url: "{{route('update.kyc')}}",
      data:formData,
      cache:false,
      contentType: false,
      processData: false,
      success: function(resp) {
        resp=JSON.parse(resp);
        if(resp.valid==1){
          redirect_notify(resp.msg,"Please wait a moment..",resp.url,"success");
        }else{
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
         toastr.error(value);
       });
      },
    });
  });
</script>
@endsection