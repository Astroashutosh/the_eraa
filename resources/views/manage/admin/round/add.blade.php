@extends('layouts.admin.app')
@section('title')
    | {{ $page_title }}
@endsection
@section('content')
<style type="text/css" media="screen">
 .dnone{display: none} 
</style>
<!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="me-auto">
                    <h4 class="page-title">{{ $page_title }}</h4>
                    <div class="d-inline-block align-items-center">
                        <nav>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{url('admin/home')}}"><i class="mdi mdi-home-outline"></i></a></li>
                                <li class="breadcrumb-item active" aria-current="page"> Round</li>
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
              <h4 class="box-title">Round</h4>
            </div>
            <!-- /.box-header -->
               <form method="post" id="managepackageform" enctype="multipart/form-data" class="form">
                @csrf
              <div class="box-body">
                  <div class="row">
                    <div class="alert alert-danger error-msg alert-dismissible" style="display: none" >
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        <ul></ul> 
                      </div>
                    <div class="col-md-4">
                      <div class="form-group">
                        <label class="form-label"> Name  <span class="text-danger">*</span></label>
                      <input type="text" name="name" title="Round name required" required="" class="form-control " placeholder="Round Name" value="{{$round?$round->name:''}}"  />
                      </div>
                    </div>

                   <div class="col-sm-4">
                       <div class="form-group">
                         <label class="form-label">Token Price({{general()->symbol}})<span class="text-danger">*</span></label>
                        <input type="text" name="token_price"  class="form-control "  placeholder="Token Price" value="{{$round?$round->token_price:''}}" />
                      </div>
                    </div> 

                    
                   <div class="col-sm-4">
                       <div class="form-group">
                         <label class="form-label"> Token Supply<span class="text-danger">*</span></label>
                        <input type="text" name="token_supply"  class="form-control "  placeholder="Token Supply" value="{{$round?$round->token_supply:''}}" />
                      </div>
                    </div> 

                    
                   
                   
                  </div>

         
         
            
            
                <div class="row clearfix">
                  
                    <div class="col-sm-6">
                        <label>Status<span class="text-danger"></span></label>
                        <div class="form-group ichack-input">
                        <label>
                          <input type="radio" name="status" class="minimal-red"  value="1" {{!empty($round) && $round->status==1?'checked':'checked' }}>
                          Enabled
                        </label>
                        <label>
                          <input type="radio" name="status" class="minimal-red" value="0" {{!empty($round) && $round->status==0?'checked':'' }} >
                          Disabled
                        </label>
                        </div>
                  </div>
                    <div class="col-sm-6">
                        <label>Round Icon</label>
                         <input type="text" name="icon"  class="form-control "  placeholder="Put Icon" value="{{$round?$round->icon:''}}" />
                        
                      </div>
                      
                </div>
          
              </div>
               <input type="hidden" name="id" value="{{$round?$round->id:''}}">
              <!-- /.box-body -->
              <div class="box-footer text-center">
             <button type="submit" class="btn btn-primary btn4" id="formvalidate" data-form="managepackageform">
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

$("#managepackageform").submit(function(e)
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
            url: "{{route('round_save')}}",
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


var l=1;
 

$(document).on('click','.remove_item',function () {
    $(this).closest(".removeItem").remove();
});




$(document).on('click', '.del-item', function(e)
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
            url:"{{route('del.pack.feature')}}",
            data:{pid:pid,index:index,_token:_token},
            success:function(data)
            {
            $(".submit-loading").remove();
            $elm.show();
            var data = jQuery.parseJSON(data);
            if(data.valid == 1)
            {
              $(".item_list_"+index).remove();
            }
            }
        });
});
  $("#image").on('change',function() {
                readURL(this);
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


{{--
var m="{{$levels}}";
$(".addmorelevel").click(function () {
   $(".level_items").append('<div class="col-sm-4 removeLevel" >'+
             '<div class="form-group">'+
                '<label>Level - '+m+'   <span class="text-danger"></span></label> <a class="btn btn-sm btn-danger pull-right remove_level"><i class="fa fa-minus"></i></a>'+
                '<input type="text" name="level_percentage[]"  class="form-control "  placeholder="Bonus (%)" value="0" required="" title="Bonus required"  />'+
            '</div>'+ 

        '</div>');
   
     m++;
});

--}}

$(document).on('click','.remove_level',function () {
    $(this).closest(".removeLevel").remove();
});

$(document).on('click', '.del-level', function(e)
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
            url:"{{route('del.pack.level')}}",
            data:{pid:pid,index:index,_token:_token},
            success:function(data)
            {
            $(".submit-loading").remove();
            $elm.show();
            var data = jQuery.parseJSON(data);
            if(data.valid == 1)
            {
              $(".level_list_"+index).remove();
            }
            }
        });
});
</script>
@endsection