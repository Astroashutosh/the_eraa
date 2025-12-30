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
                                <li class="breadcrumb-item active" aria-current="page">Categories</li>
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
              <h4 class="box-title">Categories</h4>
            </div>
            <!-- /.box-header -->
               <form method="post" id="managecategoryform" enctype="multipart/form-data" class="form">
                @csrf
              <div class="box-body">
                <div class="row">
                   <div class="alert alert-danger error-msg alert-dismissible" style="display: none" >
                      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                      <ul></ul> 
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="form-label">Category Name  <span class="text-danger">*</span></label>
                            <input type="text" name="name" title="Category name required" required="" class="form-control " placeholder="Category Name" value="{{$category?$category->name:''}}"  />
                        </div>
                    </div>  
                    {{--<div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Description  <span class="text-danger">*</span></label>
                            <textarea type="text" name="meta_description" class="form-control " required title="Description required"
                      placeholder="Description">{{$category?$category->meta_description:''}}</textarea>
                        </div>
                    </div>--}}                   
              </div>
              
             <div class="form-group">
                <div class="row clearfix">
                  
                    <!-- <div class="col-sm-4">
                        <label>Status<span class="text-danger"></span></label>
                        <div class="form-group ichack-input">
                        <label>
                          <input type="radio" name="status" class="minimal-red"  value="1" {{!empty($pack) && $pack->status==1?'checked':'checked' }}>
                          Active
                        </label>
                        <label>
                          <input type="radio" name="status" class="minimal-red" value="0" {{!empty($pack) && $pack->status==0?'checked':'' }} >
                          Deactive
                        </label>
                        </div>
                  </div> -->
                    <div class="col-sm-12">
                        <label>Category Image</label>
                        <input type="file" name="image" id="image" class="form-control " {{$category?'':'required'}} title="Category image required"  aept=".png, .jpg, .jpeg" />
                        <i>(<b>Note: image dimension should be 350x250px</b>)</i>
                        <br>
                        @if(!empty($category))
                  <img id="imagePreview" class="img-thumbnail" src="{{asset('public/uploads/store/'.$category->image)}}"
                    style="width: 100px;">
                  @else
                  <img id="imagePreview" src="" class="img-thumbnail" style="width: 100px;">
                  @endif
                  </div>
                </div>
            </div>
              </div>
               <input type="hidden" name="id" value="{{$category?$category->id:''}}">
              <!-- /.box-body -->
              <div class="box-footer text-center">
             <button type="submit" class="btn btn-primary btn4" id="formvalidate" data-form="managecategoryform">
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
    $("#managecategoryform").submit(function(e)
{    e.preventDefault();
        $elm=$(".btn4");
        $elm.hide();
        $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');
        $form=$(this);
        var formData = new FormData(this);
        $.ajax({
            method: 'POST',
            url: "{{route('category.save')}}",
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