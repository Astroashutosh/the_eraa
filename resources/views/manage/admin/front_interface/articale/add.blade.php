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
                  <form method="POST" action="{{route('articales.save')}}" enctype="multipart/form-data" class="form">
                @csrf
              <div class="box-body">
                <h4 class="box-title text-info mb-0"><i class="ti-book me-15"></i>Team Details</h4>
                <hr class="my-15">
                <div class="row">
                  <div class="col-md-6">
                  <div class="form-group">
                    <label class="form-label">Title<span class="text-danger">*</span></label>
                   <input type="text" name="title" title=" rquired" required="" class="form-control " placeholder="title heading ." />
                  </div>
                  </div>
                   <div class="col-md-6">
                  <div class="form-group">
                    <label class="form-label">Categoary<span class="text-danger">*</span></label>
                   <input type="text" name="categoary" title=" rquired" required="" class="form-control " placeholder="Categoary heading ." />
                  </div>
                  </div>  
                </div> 
                <div class="row">
                    
                  <div class="col-md-12">
                  <div class="form-group">
                    <label class="form-label">Description   <span class="text-danger">*</span></label>
             

                   <textarea name="description" title="name rquired" required="" class="form-control " placeholder="description    ."></textarea>
                  </div>
                  </div>
                </div>
                <div class="row">
                   <div class="col-sm-6">
                        <label> Image</label>
                        <input type="file" name="image" id="image" class="form-control " title="Rating image required"  accept=".png, .jpg, .jpeg" />
                        <i>(<b>Note: image dimension should be 350x250px</b>)</i>
                        
                         
                          
                  </div>
                </div>

            </div>
            <div class="box-footer text-center">
               
                <button type="blog_submit" class="btn btn-primary btn4"  >
                  <i class="ti-save-alt"></i> Save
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