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
    <div class="row mt-sm-4 justify-content-center1">
     
      <div class="col-12 col-md-12 col-lg-12">
        <div class="card">
          <div class="card-header">
            <h4>{{$page_title}}</h4>
          </div>
          <div class="card-body">

            <form method="post" id="submitForm" enctype="multipart/form-data">
              @csrf

              <div class="row">

                <div class="col-sm-4">
                   <div class="form-group">
                  <label>Service Category <span class="text-danger">*</span></label>
                    <select class="form-control" name="category_id"  onchange="getSubCates(this.value)">
                    <option value="">Choose Service Category</option>
                    @if($services->count()>0)
                      @foreach($services as $cate)
                         <option  value="{{$cate->id}}">{{$cate->name}}</option>
                      @endforeach
                    @endif                    
                   </select>
                 </div>
                  
                </div>

                <div class="col-sm-4">
                   <div class="form-group">
                  <label>Service Sub Category <span class="text-danger">*</span></label>
                    <select class="form-control" id="sub_category_id" name="sub_category_id">
                    <option value="">Choose Sub  Category</option>
                                 
                   </select>
                 </div>
                  
                </div>

                 <div class="col-sm-4">
                   <div class="form-group">
                  <label>Business Name <span class="text-danger">*</span></label>
                  <input type="text" name="company_name" class="form-control">
                </div>
                 </div>


                

               </div>
                
                <div class="row"> 


                  
                 <div class="col-sm-4">

                  <div class="form-group">
                  <label>Email <span class="text-danger">*</span></label>
                  <input type="email" name="email" class="form-control" >
                </div>
                   
                 </div>


                  <div class="col-sm-4">

                     <div class="form-group">
                     <label>Contact Number <span class="text-danger">*</span></label>
                      <input type="text" name="contact" maxlength="10" class="form-control">
                   </div>

                  </div>
                  <div class="col-sm-4">
                     
                     <div class="form-group">
                        <label>Address <span class="text-danger">*</span></label>
                        <textarea name="address" class="form-control"></textarea>
                      </div>

                  </div>

                <div class="col-sm-6">
                

                  <label>Images <span class="text-danger">*</span></label>
                    <i>(<b>Note: Thumbnail image  should be .jpg, .jpeg, .png</b>)</i>
                    

                    <div class="row form-group">

                      <div class="col-sm-11">

                   <input type="file" name="gallary[]"  class="form-control " accept="image/jpeg,image/jpg, image/png" required   />
                   </div>
                 </div>

                   <div class="row form-group">
                    <div class="col-sm-11">
                   <input type="file" name="gallary[]"  class="form-control " accept="image/jpeg,image/jpg, image/png" required   />
                 </div>
                 </div>
                  
                   <div class="row form-group"> 
                    <div class="col-sm-11">
                   <input type="file" name="gallary[]"  class="form-control " accept="image/jpeg,image/jpg, image/png" required   />
                   </div>
                 </div>

                 {{--<input type="file" name="image"  class="form-control "  title="Image required"  accept="image/jpeg, image/png" onchange="showImage(this)" />
                  <img src="" id="image" style="width:100px;margin-top: 3%;">--}}


                 <div class="gallary_photos" style="margin-bottom: 5px;"></div>

                         <a class="btn btn-sm btn-primary pull-right addphotos"><i class="fa fa-plus"></i>Add more photos</a>


                </div>

              
               </div>
                
               <div class="row"> 
                

              </div>
              <div class="card-footer text-center">

               <button class="btn btn-primary submitbtn" type="submit">Submit</button>
             </div>
           </form>

         </div>
       </div>
      

    </div>
  </div>
</section>
@endsection
@section('scripts')
<script>



$(document).on('click','.remove_gallary_img',function () {
    $(this).closest(".removeGal").remove();
});

var i=1;
$(".addphotos").click(function () {
   $(".gallary_photos").append('<div class=" removeGal" style="padding:0px;">'+
       '<div class="row form-group">'+
        '<div class="col-sm-11">'+
        '<label>&nbsp;</label>'+
        '<input type="file" class="form-control" required name="gallary[]" accept="image/jpeg, image/png">'+
        '</div>'+
        '<div class="col-sm-1" style="padding-top:3px;">'+
        '<label>&nbsp;</label>'+
        '<span class="btn btn-xs btn-danger remove_gallary_img"><i class="fa fa-minus"></i></span>'+
        '</div>'+
        '</div>'+
        '</div>');
   i++;
});





function getSubCates(cat_id){


      var token = "{{csrf_token()}}";
      $.ajax({
          type: "POST",
          url:"{{route('get.sub.cates')}}",
          data:{
              'cat_id': cat_id ,
              '_token' : token
          },
          success:function(data){
              $("#sub_category_id").html(data);
          }
      });

}
  function showImage(input) {
    if (input.files && input.files[0]) {
      var reader = new FileReader();
      reader.onload = function(e) {
        $('#image').attr('src', e.target.result);
        $('#image').hide();
        $('#image').fadeIn(650);
      }
      reader.readAsDataURL(input.files[0]);
    }
  }

  $("#submitForm").submit(function(e){    
    e.preventDefault();  
    $('.error-msg').hide();
    $elm=$(".submitbtn");
    $elm.hide();
    $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');
    $form=$(this);
    var formData = new FormData(this);
    $.ajax({
      type: 'POST',
      url: "{{route('submit.service.data')}}",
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
              // $('.error-msg').show();
              
              $.each(xhr.responseJSON.errors, function(key,value) {
                if(key=='sub_category_id' || key=='category_id')
                {
                 $('select[name='+key+']').after("<span class='error text-danger'>"+value+"</span>");
                }else{
              $('input[name='+key+']').after("<span class='error text-danger'>"+value+"</span>");
                }
            });
           },
    });
  });

  
  
</script>
@endsection