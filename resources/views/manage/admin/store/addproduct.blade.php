@extends('layouts.admin.app')
@section('content')

<div class="content-header">
            <div class="d-flex align-items-center">
                <div class="me-auto">
                    <h4 class="page-title"></h4>
                    <div class="d-inline-block align-items-center">
                        <nav>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{url('admin/home')}}"><i class="mdi mdi-home-outline"></i></a></li>
                                <li class="breadcrumb-item active" aria-current="page">Products</li>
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
              <h4 class="box-title">Product Details</h4>
            </div>
            <!-- /.box-header -->
               <form method="post" id="manageproductform" enctype="multipart/form-data" class="form">
                @csrf
              <div class="box-body">
                <div class="row">
                   <div class="alert alert-danger error-msg alert-dismissible" style="display: none" >
                      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                      <ul></ul> 
                    </div>
                    <div class="col-md-8">
                        <div class="form-group">
                            <label class="form-label">Product Name  <span class="text-danger">*</span></label>
                            <input type="text" name="name" title="Product name required" required="" class="form-control " placeholder="Product Name" value="{{$product?$product->name:''}}"  />
                        </div>
                    </div> 

                     <div class="col-md-4">
                      
                        <div class="form-group">
                            <label class="form-label">SKU  <span class="text-danger">*</span></label>
                            <input type="text" name="sku" title="SKU required" required="" class="form-control " placeholder="SKU" value="{{$product?$product->sku:''}}"  />
                        </div>
                    </div>
                    
                    
                                  
              </div>
              <div class="row">

                 <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">MRP Price   <span class="text-danger">*</span></label>
                            <input type="text" name="mrp" title="Original price required" required="" class="form-control " placeholder="Original Price" value="{{$product?$product->mrp:''}}"  />
                        </div>
                    </div>

                 <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Sale Price  <span class="text-danger">*</span></label>
                            <input type="text" name="base_price" title="Sale price required" required="" class="form-control " placeholder="Sale Price" value="{{$product?$product->base_price:''}}"  />
                        </div>
                    </div> 

                 
                {{--<div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">PV  <span class="text-danger">*</span></label>
                            <input type="text" name="pv" title="PV required" required="" class="form-control " placeholder="PV" value="{{$product?$product->pv:''}}"  />
                        </div>
                    </div>     --}}



              </div>
              <div class="row">

              <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Select Category <span class="text-danger">*</span></label>
                            <select name="category_id" class="form-control select2" >
                                <option value=""> Select</option>
                                @foreach($category as $cat)
                                <option value="{{$cat->id}} "{{ $cat->id ==@$product->category_id ? 'selected' : '' }}>{{$cat->name}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div> 
                    <div class="col-md-12">
                                <div class="form-group">
                                    <label class="form-label">Description  <span class="text-danger">*</span></label>
                                    <textarea rows="6" type="text" name="meta_description" class="form-control ckeditor" required title="Description required"
                                             placeholder="Description">{{$product?$product->meta_description:''}}</textarea>
                                </div>
                    </div>   
                    
                </div>
              
             <div class="form-group">
                <div class="row clearfix">
                <div class="col-sm-6">
                        <label>Product Image</label>
                        <input type="file" name="main_image" id="main_image" class="form-control " title="Product image required"  aept=".png, .jpg, .jpeg" />
                        <!-- <i>(<b>Note: image dimension should be 350x250px</b>)</i> -->
                        <br>
                              @if(!empty($product))
                        <img id="imagePreview" class="img-thumbnail" src="{{asset('public/uploads/store/'.$product->main_image)}}"
                          style="width: 100px;">
                        @else
                        <img id="imagePreview" src="" class="img-thumbnail" style="width: 100px;">
                        @endif
                      
                    </div>
                  
                     <div class="col-sm-4">
                        <label>Status<span class="text-danger"></span></label>
                        <div class="form-group ichack-input">
                        <label>
                          <input type="radio" name="status" class="minimal-red"  value="1" {{!empty($product) && $product->status==1?'checked':'checked' }}>
                          Enabled
                        </label>
                        <label>
                          <input type="radio" name="status" class="minimal-red" value="0" {{!empty($product) && $product->status==0?'checked':'' }} >
                          Disabled
                        </label>
                        </div>
                  </div> 

                  {{--
                    <div class="col-sm-6">
                        <label>DP <span class="text-danger">*</span></label>
                        <input type="text" name="dp" class="form-control " title="Discounted Price required" value="{{$product?$product->dp:''}}" />
                    </div>
                     <div class="col-sm-6">
                        <label>BV <span class="text-danger">*</span></label>
                        <input type="text" name="bv" class="form-control " title="Business Volume required"  value="{{$product?$product->bv:''}}" />
                    </div>
                    <div class="col-sm-6">
                        <label>Product Code <span class="text-danger">*</span></label>
                        <input type="text" name="product_code" class="form-control " title="Product Code required" value="{{$product?$product->product_code:''}}" />
                    </div>
                     <div class="col-sm-6">
                        <label>Sku <span class="text-danger">*</span></label>
                        <input type="text" name="sku" class="form-control " title="SKU" value="{{$product?$product->sku:''}}" />
                    </div> 
                    --}} 
                </div>
            </div>

          <div class="row clearfix  physical_div ">
          <div class="col-sm-6" >
            <div class="form-group">
                <label>Gallary Photos</label>
                      @if(!empty($product)  && !empty($product->gallary))
                      @php $j=0;@endphp
                          @foreach(json_decode($product->gallary) as $gal)
                          <div class="row gall_list_{{$j}} mb10 mb-10">
                             <div class="col-sm-11">
                            <label>&nbsp;</label>
                                 <img src="{{asset('public/uploads/store/'.$gal)}}" style="width: 60px;">
                                 </div>
                             <div class="col-sm-1" style="padding-top:3px;">
                               <label>&nbsp;</label>
                               <a href="javascript:void(0)" data-pid="{{$product->id}}" data-index="{{$j++}}" class="btn btn-xs btn-danger del-gallary"><i class="fa fa-trash"></i></a>
                           </div>
                       </div>
                           @endforeach
                          @else
                            <input type="file" name="gallary[]"  class="form-control "  accept=".png, .jpg, .jpeg, .gif" required   />
                        @endif

                        <!-- <i>(<b>Note: image dimension should be 600x340px</b>)</i> -->
                        <div class="gallary_photos" style="margin-bottom: 5px;"></div>

                         <a class="btn btn-xs btn-success pull-right addphotos"><i class="fa fa-plus"></i>Add more photos</a>                
              </div>
            </div>
        </div>


              </div>
               <input type="hidden" name="id" value="{{$product?$product->id:''}}">
              <!-- /.box-body -->
              <div class="box-footer text-center">
             <button type="submit" class="btn btn-primary btn4" id="formvalidate" data-form="manageproductform">
                   Save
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
<script type="text/javascript">

$(document).on('click','.remove_gallary_img',function () {
    $(this).closest(".removeGal").remove();
});
var i=1;
$(".addphotos").click(function () {
   $(".gallary_photos").append('<div class=" removeGal" style="padding:0px;">'+
       '<div class="row form-group">'+
        '<div class="col-sm-11">'+
        '<label>&nbsp;</label>'+
        '<input type="file" class="form-control" required name="gallary[]" accept=".png, .jpg, .jpeg, .gif">'+
        '</div>'+
        '<div class="col-sm-1" style="padding-top:0px;">'+
        '<label>&nbsp;</label>'+
        '<span class="btn btn-xs btn-danger remove_gallary_img"><i class="fa fa-minus"></i></span>'+
        '</div>'+
        '</div>'+
        '</div>');
   i++;
})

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
            url:"{{route('del.gal')}}",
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

    $("#manageproductform").submit(function(e)
   {    e.preventDefault();
        $elm=$(".btn4");
        $elm.hide();
        $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');
        $form=$(this);

        for (var i in CKEDITOR.instances) {
        CKEDITOR.instances[i].updateElement();
       }
        var formData = new FormData(this);
        $.ajax({
            method: 'POST',
            url: "{{route('product.save')}}",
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
              $('.error-msg').show();
              $('.error-msg ul').html('');
              $.each(xhr.responseJSON.errors, function(key,value) {
              $('.error-msg ul ').append('<li>'+value+'</li');
            }); 
           },
        });
});
</script>
@endsection