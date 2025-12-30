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
                  <h3 class="box-title">Video Slider</h3>
                 
                  <h6 class="box-subtitle"></h6>
                </div>
              <form method="POST" action="{{route('upload.video.slider')}}" enctype="multipart/form-data" class="form">
            @csrf
                <div class="box-body">
                    <div class="row">
                      @if (count($errors) > 0)
               <div class="alert alert-danger">
                  <strong>Whoops!</strong> There were some problems with your input.
                  <ul>
                     @foreach ($errors->all() as $error)
                     <li>{{ $error }}</li>
                     @endforeach
                  </ul>
               </div>
               @endif
                    </div>


                <div class="row">

                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label>Heading</label>

                                    <input type="text" name="heading"  class="form-control " title="Heading  required"  value="{{$vdo?$vdo->heading:''}}" />
                                </div>
                            </div>



                             <div class="col-sm-6">
                                <div class="form-group">
                                    <label>Description</label>
                                    <textarea name="description" class="form-control">{{$vdo?$vdo->description:''}}</textarea>
                                </div>
                            </div>
                </div>



                    <div class="row">
                            <div class="form-group col-sm-6">
                              <label>Upload Video</label>

                        <input type="file" name="video" id="image" class="form-control " title="Banner video required"  accept="video/mp4"  />

                        <i>(<b>Note:Video should be .mp4  </b>)</i>

                        
                            </div>
                            <div class="form-group  col-sm-6">
                              

                              @if(!empty($vdo) )
                              
                                <video controls id="videoblah" style="height: 150px;width:450px">
                            
                            <source src="{{asset('public/uploads/video/'.$vdo->video)}}" type="video/mp4" id="blah">
                        </video>

                        @endif
                            </div>

                              <input type="hidden" name="id" value="{{$vdo?$vdo->id:''}}">
                    </div>
                </div>
                <div class="box-footer text-center">
                @if(!empty($vdo) )
                <button type="submit" class="btn btn-info btn4 btn-sm"  >
                  Update Video Slider
                </button>
                @else
                   <button type="submit" class="btn btn-primary btn4 btn-sm"  >
                  Add Video Slider
                </button>
                @endif
              </div> 
              </form>
            </div>
                    <div class="box">
                <div class="box-body">
                    <div class="table-responsive">
                      <table id="example" class="table table-bordered table-hover display nowrap margin-top-10 w-p100">
                        <thead>
                             <tr>                                  
                                    <th>Sr.no.</th>
                                    <th>Video</th>
                                    <th>Heading</th>
                                    <th>Description</th>
                                    
                                    <th>Action</th>
                              </tr>
                        </thead>
                        <tbody>
                                    @foreach($sliders as $key=>$pack)
                                     <tr>
                                      <td>{{$key+1}}.</td>
                                        <td> <video controls id="videoblah" style="height: 100px;width:350px">
                            <source src="{{asset('public/uploads/video/'.$pack->video)}}" type="video/mp4" id="blah">
                        </video></td>


                                          <td>{{$pack->heading}}</td>
                                          <td>{{$pack->description}}</td>
<td>
                                           <a href="{{url('admin/video-sliders/'.$pack->id)}}" class="btn btn-success btn-xs " >Edit</a>
                                          
                                           <a href="javascript:void(0)" class="btn btn-danger btn-xs delete" data-id="{{$pack->id}}" data-list="video_sliders">Delete</a>
                                        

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