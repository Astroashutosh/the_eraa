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
                                <li class="breadcrumb-item active" aria-current="page">Service List</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
      <section class="content">
          <div class="row">
            <div class="col-12">
              <div class="box">
                <div class="box-header with-border">
                  <h3 class="box-title">Services</h3>
                   <a href="javascript:void(0)" class="btn btn-sm btn-success pull-right" data-bs-toggle="modal" data-bs-target="#myModal" >
                    <i class="fa fa-plus"></i> Add New Service</a>
                  <h6 class="box-subtitle"></h6>
                </div>
                <form method="post" action="{{url('admin/add/cms_details')}}"  enctype="multipart/form-data">
                    @csrf
                <div class="box-body">
                      <div class="row">             
                            <div class="form-group col-sm-6">
                                <label>Top Heading</label>
                                <input type="text" name="service_heading"  class="form-control" value="{{$cms->service_heading}}">
                            </div>
                            <div class="form-group col-sm-6">
                                <label>Short Description</label>
                                <textarea name="service_description" class="form-control" >{!!$cms->service_description!!}</textarea>
                            </div>
                    </div>
                   
                    <div class="row">
                     <div class="form-group col-sm-6">
                                <label> Banner Right</label>
                                <input type="file" name="service_banner"  required=""  class="form-control" >
                                 <i>(<b>Note: Image dimension should be 545x414px</b>)</i>
                        <br>

                                   @if($cms->service_banner)
                          <img  class="img-thumbnail"  src="{{asset('public/uploads/banner/'.$cms->service_banner)}}" style="width: 200px;">
                        @endif  
                            </div>
                          </div>
                </div>
                <div class="box-footer text-center">
               <input type="hidden" name="type" value="service">
                <button type="submit" class="btn btn-primary btn4 btn-sm"  >
                  </i> Save
                </button>
              </div> 
              </form>
            </div>
                    <div class="box">
                <div class="box-body">
                    <div class="table-responsive">
                      <table id="example" class="table table-bordered table-hover display nowrap margin-top-10 w-p100">
                        <thead>
                             <tr>                                  
                                    <th>Heading</th>
                                    <th>Description</th>
                                    <th>Image</th>
                                    <th>Action</th>
                              </tr>
                        </thead>
                        <tbody>
                                    @foreach($service as $pack)
                                     <tr>
                                      <td>{{$pack->heading}}</td>
                                        <td>{{$pack->description}}</td>
                                         <td><img src="{{asset('public/uploads/service/'.$pack->image)}}" style="width: 50px;">
                                     </td>
                                            <td>
                                              <button type="button" data-bs-toggle="modal" data-bs-target="#myModal-{{$pack->id}}" class="btn btn-primary btn-xs "><i class="fa fa-edit"></i></button>
                                               <a href="javascript:void(0)" class="btn btn-danger btn-xs delete" data-id="{{$pack->id}}" data-list="service"><i class="fa fa-trash"></i></a>
                                              <div id="myModal-{{$pack->id}}" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="comLabel" aria-hidden="true">
                                    <div class="modal-dialog">
                                     <form method="post" id="form"  action="{{route('service.update',$pack->id)}}" enctype="multipart/form-data" class="form6"> 
                                        @csrf    
                                         <input type="hidden" name="id" value="{{base64_encode($pack->id)}}">
                                      <input type="hidden" name="type" value="<?=base64_encode("update")?>">
                                        <div class="modal-content">
                                          <div class="modal-header">
                                            <h4 class="modal-title" id="comLabel">Update Service Details</h4>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                          </div>
                                          <div class="modal-body">
                                            @csrf
                                            <div class="box-body">
                                              <div class="row">
                                                <div class="col-md-12">
                                                 <div class="form-group">
                    <label class="form-label">Heading<span class="text-danger">*</span></label>
                   <input type="text" name="heading" title=" rquired" required="" class="form-control " placeholder="Heading  ." value="{{$pack->heading}}" />
                  </div>
                  <div class="form-group">
                    <label class="form-label">Description<span class="text-danger">*</span></label>
                   <textarea  type="text" name="description" title="name rquired" required="" class="form-control " placeholder="Description.">{{$pack->description}}</textarea>
                  </div>
                   <div class="form-group">
                        <label> Image</label>
                        <input type="file" name="image" id="image" class="form-control " title=" Icon required"  accept="image/*" />
                        <i>(<b>Note: image dimension should be 50x50px</b>)</i>
                        <br>
                          <img id="imagePreview" class="img-thumbnail"  src="{{asset('public/uploads/service/'.$pack->image)}}" style="width: 100px;background:none;border:none;">
                  </div>
                                                </div>
                                              </div>
                                            </div>
                                          </div>
                                          <div class="modal-footer text-center">
                                            <button type="submit" class="btn btn-sm btn-success">Update</button>
                                          </div>
                                        </div>
                                      </form>
                              </div>
                            </div>
                                         </td>
                                 </tr>
                                @endforeach
                        </tbody>                  
                    </table>
                    </div>              
                </div>
                <!-- /.box-body -->
              </div>
              <!-- /.box -->          
            </div>
            <!-- /.col -->
          </div>
          <!-- /.row -->
        </section>
        <!-- /.content -->
<div id="myModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="comLabel" aria-hidden="true">
    <div class="modal-dialog">
   <form method="POST" action="{{route('service.save')}}" enctype="multipart/form-data" class="form">
    @csrf    
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title" id="comLabel">Add Service Details</h4>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
                @csrf
              <div class="box-body">
                <div class="row">
                  <div class="col-md-12">
                   <div class="form-group">
                    <label class="form-label">Heading<span class="text-danger">*</span></label>
                   <input type="text" name="heading" title=" rquired" required="" class="form-control " placeholder="Heading  ." />
                  </div>
                   <div class="form-group">
                    <label class="form-label">Description<span class="text-danger">*</span></label>
                   <textarea  type="text" name="description" title="name rquired" required="" class="form-control " placeholder="Description."></textarea>
                  </div>
                  <div class="form-group">
                        <label> Image</label>
                        <input type="file" name="image" id="image" onchange="readURL(this)" class="form-control " title=" Icon required"  />
                        <i>(<b>Note: image dimension should be 50x50px</b>)</i>
                        <br>
                          <img id="imagePreview" class="img-thumbnail"  src="" style="width: 100px;">
                  </div>
                  </div>
                </div>
              </div>
        </div>
        <div class="modal-footer text-center">
          <button type="submit" class="btn btn-success btn-sm" >Add</button>
        </div>
      </div>
    </form>
      <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
  </div>
@endsection
@section('scripts')
<script type="text/javascript">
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
</script>
<script>
            $(document).on('click', '.delete', function(e)
{
     e.preventDefault();
      swal({
        title: 'Would you like to proceed?',
        text: "Once deleted could not be restore ",
        type: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: ' Yes ',
        cancelButtonText: ' No ',
        confirmButtonClass: 'btn btn-success btn-md mybtn',
        cancelButtonClass: 'btn btn-primary btn-md mybtn',
        buttonsStyling: false,
        reverseButtons: true
    }).then((result) =>
    {
        if(result.value)
        {
        var _token = $("meta[name='csrf-token']").attr("content");
        var id=$(this).attr('data-id');
        var list=$(this).attr('data-list');
          $elm=$(this);
          $elm.hide();
          $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');        
           $.ajax({
            method:"POST",
            url:"{{route('admin.delete')}}",
            data:{id:id,list:list,_token:_token},
            success:function(data)
            {
            $(".submit-loading").remove();
            $elm.show();
            var data = jQuery.parseJSON(data);
            if(data.valid == 1)
            {  
             redirect_notify(data.msg,'Please wait while we redirect',window.location.reload(),"success");
            }
            else
            {
                notify(data.msg, "info");
                return false;
            }
            }
        });
            return false;
        }
    })
});
</script>
@endsection