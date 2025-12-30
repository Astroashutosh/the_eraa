@extends('layouts.admin.app')
@section('title')
    | {{ $page_title }}
@endsection
@section('content')

        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="me-auto">
                    <h4 class="page-title">{{ $page_title }}</h4>
                    <div class="d-inline-block align-items-center">
                        <nav>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{url('admin/home')}}"><i class="mdi mdi-home-outline"></i></a></li>
                                <li class="breadcrumb-item active" aria-current="page">Articales</li>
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
              <h4 class="box-title">Articales</h4>
            </div>
            <!-- /.box-header -->
           <form method="POST" action="{{route('articales.update',$blog->id)}}" enctype="multipart/form-data" class="form">
                @csrf
              <div class="box-body">
                <h4 class="box-title text-info mb-0"><i class="ti-book me-15"></i>Articales Details</h4>
                <hr class="my-15">
                <div class="row">
                  <div class="col-md-6">
                  <div class="form-group">
                    <label class="form-label">Heading<span class="text-danger">*</span></label>
                   <input type="text" name="title" title="title rquired" required="" class="form-control " placeholder="Name" value="{{$blog->title}}"  />
                  </div>
                  </div><div class="col-md-6">
                  <div class="form-group">
                    <label class="form-label">Categoary<span class="text-danger">*</span></label>
                    <input type="text" name="categoary" title="categoary rquired" required="" class="form-control " placeholder="categoary" value="{{$blog->categoary}}"  />
                  </div>
                  </div>
            </div>

                   <div class="row">
                
                  <div class="col-md-12">
                  <div class="form-group">
                    <label class="form-label">Description<span class="text-danger">*</span></label>
                       <textarea name="description" title="name rquired" required="" class="form-control " placeholder="description    .">{{$blog->description}}</textarea>
                  
                  </div>
                  </div>
            </div>

            <div class="row">
                   <div class="col-sm-6">
                        <label> Image</label>
                        <input type="file" name="image" id="image" class="form-control " title=" image required"  accept=".png, .jpg, .jpeg" />
                        <i>(<b>Note: image dimension should be 350x250px</b>)</i>
                        <br>
                          <img id="imagePreview" class="img-thumbnail"  src="{{asset('public/uploads/blog/'.$blog->image)}}" style="width: 100px;">
                          
                  </div>
               
            </div>
            <div class="box-footer text-center">
               
                <button type="blog-submit" class="btn btn-primary btn4"  >
                  <i class="ti-save-alt"></i> update
                </button>
              </div>  
            </form>
            </div>
            <!-- /.box -->      
        </div>  

            </div>
        </div>

            
          </div>       
           </section>
    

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