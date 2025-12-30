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
                                <li class="breadcrumb-item active" aria-current="page">FAQs</li>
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
              <h4 class="box-title">FAQs</h4>
            </div>
            <!-- /.box-header -->
        
        <form method="POST" action="{{route('faq.update',$faq->id)}}" enctype="multipart/form-data" class="form">
                @csrf
              <div class="box-body">
                <h4 class="box-title text-info mb-0"><i class="ti-book me-15"></i>FAQs Details</h4>
                <hr class="my-15">
                <div class="row">
                   {{--<div class="col-md-6">
                  <div class="form-group">
                    <label class="form-label">Placement Side<span class="text-danger">*</span></label>
                   <select name="position" class="form-control">
                     <option value="Left" @if($faq->position=='Left') selected @endif>Left</option>
                     <option value="Right"  @if($faq->position=='Right') selected @endif>Right</option>
                   </select>
                  </div>
                  </div>--}}
                  <div class="col-md-6">
                  <div class="form-group">
                    <label class="form-label">Question<span class="text-danger">*</span></label>
                   <input type="text" name="question" title=" rquired" required="" class="form-control " placeholder="question" value="{{$faq->question}}"  />
                  </div>
                  </div><div class="col-md-12">
                  <div class="form-group">
                    <label class="form-label">Answer<span class="text-danger">*</span></label>
                  
                    <textarea  type="text" name="answare" title="name rquired" required="" class="form-control " placeholder="answar.">{{$faq->answare}}</textarea>
                  </div>
                  </div>
            </div>

            
            <div class="box-footer text-center">
               
                <button type="faq-submit" class="btn btn-primary btn4"  >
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