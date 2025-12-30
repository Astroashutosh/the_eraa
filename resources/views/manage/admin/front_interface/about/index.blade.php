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
                                <li class="breadcrumb-item active" aria-current="page">{{$page_title}}</li>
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
                <form method="POST" action="{{route('about.update')}}" enctype="multipart/form-data" class="form">
                @csrf
              <div class="box-body">
                <h4 class="box-title text-info mb-0"><i class="ti-book me-15"></i>About Us Details</h4>
                <hr class="my-15">
                <div class="row">
                  <div class="col-md-12">
                  <div class="form-group">
                    <label class="form-label">Heading Name<span class="text-danger">*</span></label>
                   <input type="text" name="heading" title="Heading name rquired" required="" class="form-control " placeholder="Heading Name" value="{{$about->heading}}"  />
                  </div>
                  </div>
                </div> 
                <div class="row">
                  <div class="col-md-12">
                  <div class="form-group">
                    <label class="form-label">Description<span class="text-danger">*</span></label>
                   <textarea type="text" name="description" title="Description  rquired" required="" class="form-control " placeholder="Description ">{{$about->description}}</textarea> 
                  </div>
                  </div>
                   <div class="col-sm-6">
                        <label>Image</label>
                        <input type="file" name="image" id="image" onchange="readURL(this)" class="form-control " title="about  image required"  accept=".png, .jpg, .jpeg" />
                        <i>(<b>Note: image dimension should be 350x250px</b>)</i>
                        <br>
                          <img id="imagePreview" class="img-thumbnail"  src="{{asset('public/uploads/about/'.$about->image)}}" style="width: 100px;">
                  </div>
                    {{--<div class="col-sm-6">
                        <label>Youtube Link</label>
                        <input type="text" name="youtube_link" class="form-control " title="Youtube Link is required" value="{{$about->youtube_link}}"/>
                  </div>--}}
                </div>
            </div>
            <div class="box-footer text-center">
                <button type="submittt" class="btn btn-primary btn4"  >
                  <i class="ti-save-alt"></i> update
                </button>
              </div>  
            </form>            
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
@endsection
