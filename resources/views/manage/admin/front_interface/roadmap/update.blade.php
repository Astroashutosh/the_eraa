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
                                <li class="breadcrumb-item active" aria-current="page">Roadmap</li>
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
              <h4 class="box-title">Roadmap</h4>
            </div>
            <!-- /.box-header -->
          
            </div>
            <!-- /.box -->      
        </div>  
        <form method="POST" action="{{route('roadmap.update',$roadmap->id)}}" enctype="multipart/form-data" class="form">
                @csrf
              <div class="box-body">
                <h4 class="box-title text-info mb-0"><i class="ti-book me-15"></i>Roadmap Details</h4>
                <hr class="my-15">
                <div class="row">
                  <div class="col-md-6">
                  <div class="form-group">
                    <label class="form-label">Heading<span class="text-danger">*</span></label>
                   <input type="text" name="heading" title=" rquired" required="" class="form-control " placeholder="Heading  ." value="{{$roadmap->heading}}" />
                  </div>
                  </div>
                  <div class="col-md-6">
                  <div class="form-group">
                    <label class="form-label">Description<span class="text-danger">*</span></label>
                   <textarea  type="text" name="description" title="name rquired" required="" class="form-control " placeholder="Description.">{{$roadmap->description}}</textarea>
                  </div>
                  </div>
                   
                </div> 
                <div class="row">
                  <div class="col-md-6">
                  <div class="form-group">
                    <label class="form-label">Date/Month<span class="text-danger">*</span></label>
                   <input type="text" name="date_month" title=" rquired" required="" class="form-control " placeholder="27 Aug ." value="{{$roadmap->date_month}}"/>
                  </div>
                  </div>
                  <div class="col-md-6">
                  <div class="form-group">
                    <label class="form-label">Year<span class="text-danger">*</span></label>
                   <input  type="text" name="year" title="name rquired" required="" class="form-control " placeholder="Year." value="{{$roadmap->year}}">
                  </div>
                  </div>
                   
                </div> 

            
            <div class="box-footer text-center">
               
                <button type="roadmap-submit" class="btn btn-primary btn4"  >
                  <i class="ti-save-alt"></i> update
                </button>
              </div>  
            </form>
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
