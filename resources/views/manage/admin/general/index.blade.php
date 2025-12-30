@extends('layouts.admin.app')
@section('title')
    | {{ $page_title }}
@endsection
@section('content')

<!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="me-auto">
                    <h4 class="page-title">{{ $page_title }}</h4>
                    <div class="d-inline-block align-items-center">
                        <nav>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{url('admin/home')}}"><i class="mdi mdi-home-outline"></i></a></li>
                                <li class="breadcrumb-item active" aria-current="page">General</li>
                            </ol>
                        </nav>
                    </div>
                </div>
                
            </div>
        </div>

        <!-- Main content -->
        <section class="content">
          <div class="row">

            <div class="col-lg-12 col-12">
            <div class="box">
            <div class="box-header with-border">
              <h4 class="box-title">General Setting</h4>
            </div>
            <!-- /.box-header -->
          
             <form method="post" id="managegeneralform" enctype="multipart/form-data">
                @csrf
              <div class="box-body">
                <h4 class="box-title text-info mb-0"><i class="ti-book me-15"></i>General Information</h4>
                <hr class="my-15">
                  <div class="form-group">
                <div class="row clearfix">
                 <div class="col-sm-4">
                        <label>Website Name <span class="text-danger">*</span></label>
                        <input type="text" name="web_title" title="Website name rquired" required="" class="form-control " placeholder="Website Name" value="{{$general?$general->web_title:''}}"  />
                  </div>
                  
                  
                   
                 <div class="col-sm-4">
                        <label>Currency<span class="text-danger">*</span></label>
                        <input type="text" name="currency"  class="form-control " required title="Currency is required" placeholder="Currency" value="{{$general?$general->currency:''}}"  />
                  </div>
                  <div class="col-sm-4">
                         <label>Currency Symbol(like-$) <span class="text-danger">*</span></label>
                        <input type="text" name="symbol"  class="form-control " required title="Currency symbol required" placeholder="Symbol" value="{{$general?$general->symbol:''}}"  />

                  </div>
                 
                    
                 
                </div>
            </div>

               <div class="form-group">
                <div class="row clearfix">
             
                  <div class="col-sm-12">

                        <label>Private Encrypted Key<span class="text-danger">*</span></label>
    
                        <input type="text" name="enc_private_key" title="Private Encrypted Key required"  class="form-control " placeholder="Private Encrypted Key" value="{{$general?$general->enc_private_key:''}}" />
                  </div>
                
             {{-- 
             <div class="col-sm-4">
                        <br>
                        <label style="font-size: 16px">Registration Status<span class="text-danger"></span></label>
                        <br>
                        <div class="form-group ichack-input">
                        <label>
                          <input type="radio" name="is_registration_enable" class="minimal-red"  value="yes" {{!empty($general) && $general->is_registration_enable=='yes'?'checked':'checked' }}>
                          Enable
                        </label>
                        <label>
                          <input type="radio" name="is_registration_enable" class="minimal-red" value="no" {{!empty($general) && $general->is_registration_enable=='no'?'checked':'' }} >
                          Disable
                        </label>
                        
                        </div>
                    </div>
            

                    <div class="col-sm-6">
                         <label>Registration Stop Message <span class="text-danger">*</span></label>
                        <textarea name="registration_message"  class="form-control " required title="Message required" placeholder="Message" >{!! $general?$general->registration_message:'' !!}</textarea>

                  </div>
                  --}}
                  {{--
                    <div class="col-sm-3">
                        <label>Profile Password <span class="text-danger">*</span></label>
                        <input type="password" name="package_password" id="package_password" title="Package Password name required" required="" class="form-control pass" placeholder="Profile Password" value="{{$general?$general->package_password:''}}"  />
                      <i class="login__icon-right fa fa-eye pshow pull-right"></i>
                  
                  </div>
                  --}}

                </div>
              </div>



          
          

            <div class="form-group">
                <div class="row clearfix">
                     <div class="col-sm-6">
                        <label>Website Logo Image</label>
                        <input type="file" name="logo" id="image"  class="form-control " {{$general?'':'required'}} title="Logo required"  accept="image/jpeg, image/png" />
                       <i class="text-danger"><b>Note:</b>Logo size should be 225x45px with png or jpg format</i>
                        @if(!empty($general))
                       <br>
                          <img  id="imagePreview"  src="{{asset('public/uploads/logo/'.$general->logo)}}" style="width: 100px;">
                        @endif
                  </div>
                 
                   <div class="col-sm-6">
                        <label>Website Favicon Image</label>
                        <input type="file" name="favicon" id="image2"  class="form-control "
                         {{$general?'':'required'}} title="Image required"  accept="image/jpeg, image/png" />
                        @if(!empty($general))
                          <img  id="imagePreview2"  src="{{asset('public/uploads/logo/'.$general->icon)}}" style="width: 40px;">
                        @endif
                  </div>
                </div>
            </div>
             
    <div class="form-group">
                <div class="row clearfix">
             <h4 class="box-title">ROI Setting</h4>
       <div class="col-sm-6">
                         <label>Investment Amount <span class="text-danger">*</span></label>
                        <input type="text" name="investment_amount"  class="form-control " required title="Investment amount required" placeholder="Investment amount" value="{{$general?$general->investment_amount:''}}"  />

                  </div>
                 
                  
                  
                      <div class="col-sm-6">
                         <label>ROI Percent <span class="text-danger">*</span></label>
                     <input type="number" name="roi_percentage" class="form-control" required placeholder="ROI Percent (%)" max="100" step="0.01" oninput="limitDecimal(this)"
       value="{{ $general ? number_format($general->roi_percentage, 2) : '' }}"/>

                  </div>
                
                  </div>
            </div>
                
                
                <div class="form-group">
                <div class="row clearfix">
             <h4 class="box-title">Binary Setting</h4>
       <div class="col-sm-6">
                         <label>Binary Capping(Per day in $)<span class="text-danger">*</span></label>
                        <input type="text" name="per_day_binary_capping"  class="form-control " required title="Binary capping required" placeholder="Binary capping" value="{{$general?$general->per_day_binary_capping:''}}"  />

                  </div>
                 
                  
                  
                      <div class="col-sm-6">
                         <label>Binary Pair Commission(in $)<span class="text-danger">*</span></label>
                     <input type="number" name="binary_pair_commission" class="form-control" required placeholder="Binary pair commission(%)" max="100" step="0.01" oninput="limitDecimal(this)"
       value="{{ $general ? number_format($general->binary_pair_commission, 2) : '' }}"/>

                  </div>
                
                  </div>
            </div>
               
              </div>

             
              <!-- /.box-body -->
              <div class="box-footer text-center">
               
                <button type="submit" class="btn btn-primary btn4" id="formvalidate" data-form="managegeneralform">
                  <i class="ti-save-alt"></i> Save
                </button>
              </div>  
            </form>
            </div>
            <!-- /.box -->      
        </div>  




            
            <!-- /.col -->
          </div>
          <!-- /.row -->
        </section>
        <!-- /.content -->
      
  

@endsection




@section('scripts')

<script>
function limitDecimal(el) {
    // 100 se jyada enter na ho
    if (parseFloat(el.value) > 100) {
        el.value = 100;
    }

    // decimal ke baad sirf 2 digits
    let val = el.value;
    if (val.includes('.')) {
        let parts = val.split('.');
        if (parts[1].length > 2) {
            el.value = parts[0] + '.' + parts[1].slice(0, 2);
        }
    }
}
</script>

<script>
  $(".pshow").on('click', function(event) {
                 event.preventDefault();
                 if($('.pass').attr("type") == "text"){
                     
                     $('.pass').attr('type', 'password');         
                     $('.pshow').addClass( "fa-eye-slash" );
                     $('.pshow').removeClass( "fa-eye" );
                 }else if($('.pass').attr("type") == "password"){
                     $('.pass').attr('type', 'text');
                   
                     $('.pshow').removeClass( "fa-eye-slash" );
                     $('.pshow').addClass( "fa-eye" );
                 }
             });
  </script>
<script type="text/javascript">

$("#managegeneralform").submit(function(e)
{    e.preventDefault();

        $elm=$(".btn4");
        $elm.hide();
        $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');
        $form=$(this);
        var formData = new FormData(this);
        $.ajax({
            method: 'POST',
            url: "{{route('general.update')}}",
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
            error: function(data) {
            }
        });
});


  $("#image").on('change',function() {
                readURL(this);
            }); 
  $("#image2").on('change',function() {
                readURL2(this);
            }); 
 function readURL(input) {
                if (input.files && input.files[0]) {
                    var reader = new FileReader();
                    reader.onload = function(e) {
                        $('#imagePreview').attr('src', e.target.result);
                        $('#imagePreview').hide();
                        $('#imagePreview').fadeIn(650);
                    }
                    reader.readAsDataURL(input.files[0]);
                }
            }

    function readURL2(input) {
                if (input.files && input.files[0]) {
                    var reader = new FileReader();
                    reader.onload = function(e) {
                        $('#imagePreview2').attr('src', e.target.result);
                        $('#imagePreview2').hide();
                        $('#imagePreview2').fadeIn(650);
                    }
                    reader.readAsDataURL(input.files[0]);
                }
            }  
            function readURL3(input) {
                if (input.files && input.files[0]) {
                    var reader = new FileReader();
                    reader.onload = function(e) {
                        $('#imagePreview3').attr('src', e.target.result);
                        $('#imagePreview3').hide();
                        $('#imagePreview3').fadeIn(650);
                    }
                    reader.readAsDataURL(input.files[0]);
                }
            }        

</script>
@endsection