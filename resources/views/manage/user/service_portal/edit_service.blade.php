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
                    <option value="{{$ads->category_id}}" selected>{{$ads->category}}</option>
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
                       <option value="{{$ads->sub_category_id}}" selected>{{$ads->sub_category}}</option>
                    <option value="">Choose Sub  Category</option>
                                 
                   </select>
                 </div>
                  
                </div>

                 <div class="col-sm-4">
                   <div class="form-group">
                  <label>Business Name <span class="text-danger">*</span></label>
                  <input type="text" name="company_name" class="form-control" value="{{$ads->company_name}}">
                </div>
                 </div>


                

               </div>
                
                <div class="row"> 


                  
                 <div class="col-sm-4">

                  <div class="form-group">
                  <label>Email <span class="text-danger">*</span></label>
                  <input type="email" name="email" class="form-control" value="{{$ads->email}}">
                </div>
                   
                 </div>


                  <div class="col-sm-4">

                     <div class="form-group">
                     <label>Contact Number <span class="text-danger">*</span></label>
                      <input type="text" name="contact" maxlength="10" class="form-control" value="{{$ads->contact}}">
                   </div>

                  </div>
                  <div class="col-sm-4">
                     
                     <div class="form-group">
                        <label>Address <span class="text-danger">*</span></label>
                        <textarea name="address" class="form-control">{{$ads->address}}</textarea>
                      </div>

                  </div>

                   <div class="col-sm-5">
                     
                      <label>Images <span class="text-danger">*</span></label>

                    <i>(<b>Note: Thumbnail image  should be .jpg, .jpeg, .png</b>)</i>
                    

                   {{-- <div class="row form-group">

                      <div class="col-sm-11">

                   <input type="file" name="gallary[]"  class="form-control " accept="image/jpeg,image/jpg, image/png" required   />
                   </div>
                 </div>--}}

                 <div class="gallary_photos" style="margin-bottom: 5px;"></div>

                         <a class="btn btn-sm btn-primary pull-right addphotos"><i class="fa fa-plus"></i>Add more photos</a>


                   </div>
              
               <div class="col-sm-1"></div>
               <div class="col-sm-4">
                <div class="form-group">

                  <label>Uploaded Images <span class="text-danger">*</span></label>
                 @if(!empty($ads->image))
                      @php $j=0;@endphp

                          @foreach(json_decode($ads->image) as $gal)
                          <div class="row gall_list_{{$j}}" style="margin-bottom:5px">
                             <div class="col-sm-11">
                            <label>&nbsp;</label>
                            <img src="{{asset('public/uploads/ads/'.$gal)}}" style="width: 100px;">
                                 </div>
                             <div class="col-sm-1" style="padding-top:3px;">
                               <label>&nbsp;</label>
                               <a href="javascript:void(0)" data-pid="{{$ads->id}}" data-index="{{$j++}}" class="btn btn-sm btn-danger del-gallary"><i class="fa fa-trash"></i></a>
                           </div>
                       </div>
                           @endforeach
                          @else
                          
                        @endif




               
                </div>

              </div>
               </div>
                
               <div class="row"> 
                

              </div>
              <div class="card-footer text-center">
                  <input type="hidden" name="id" value="{{$ads->id}}">
               <button class="btn btn-primary submitbtn" type="submit">Edit</button>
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
      url: "{{route('update.service.data')}}",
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

  $(document).on('click', '.del-gallary', function(e)
{
     e.preventDefault();
       var _token = $("meta[name='csrf-token']").attr("content");
        var pid=$(this).attr('data-pid');
        var index=$(this).attr('data-index');
          $elm=$(this);
          $elm.hide();
          $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');
           $.ajax({
            method:"POST",
            url:"{{route('del.pack.gall')}}",
            data:{pid:pid,index:index,_token:_token},
            success:function(data)
            {

            $(".submit-loading").remove();
            $elm.show();
            var data = jQuery.parseJSON(data);
            if(data.valid == 1)
            {
              $(".gall_list_"+index).remove();
            }

            }
        });

});
  
</script>
@endsection