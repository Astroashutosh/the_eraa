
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
                                <li class="breadcrumb-item active" aria-current="page">Footer-content</li>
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
              <h4 class="box-title">Footer-content</h4>
            </div>
            <!-- /.box-header -->
          
             <form method="post"  action="{{route('update.footer.content', $general->id)}}"  enctype="multipart/form-data">
                 @csrf
                  {{method_field('put')}}
              <div class="box-body">
              
                        @if (count($errors) > 0)
                <div class="alert alert-danger">
                 <ul>
                 @foreach($errors->all() as $error)
                  <li>{{ $error }}</li>
                 @endforeach
                 </ul>
                </div>
               @endif



                  {{--<div class="row">
                            <div class="form-group col-sm-6">
                                <label>Help Banner Left</label>
                                <input type="file" name="help_banner"   class="form-control">

                                   @if($general->help_banner)
                          <img  class="img-thumbnail"  src="{{asset('public/uploads/banner/'.$general->help_banner)}}" style="width: 200px;">
                        @endif  
                            </div>

                            <div class="form-group col-sm-6">
                                <label> Get Started Text</label>
                               
                                  <input  name="get_started_text" required="" class="form-control" placeholder="Get started text" value="{{$general?$general->get_started_text:''}}" >

                            </div>
                            
                    </div>--}}
               
                <div class="row clearfix">
                 <div class="col-sm-12">
                      <div class="form-group">
                        <label>Footer Content<span class="text-danger">*</span></label>
                        <textarea id="privacy_policy"  name="footer_content" required="" class="form-control" placeholder="Privacy Policy"  >{{$general?$general->footer_content:''}}</textarea>
                      </div>
                  </div>
               </div>

                  <div class="row clearfix">
                 <div class="col-sm-12">
                      <div class="form-group">
                        <label>Copy Right Text<span class="text-danger">*</span></label>
                        <input  name="copy_right_text" required="" class="form-control" placeholder="Copy right text" value="{{$general?$general->copy_right_text:''}}" >
                      </div>
                  </div>
               </div>
            </div>
               
              </div>

             
              <!-- /.box-body -->
              <div class="box-footer text-center">
               
                <button type="submit" class="btn btn-primary btn4" id="formvalidate" data-form="managegeneralform">
                  <i class="ti-save-alt"></i> Update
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


<script>

 
  

 // CKEDITOR.replace('privacy_policy')
 
  

</script>
@endsection