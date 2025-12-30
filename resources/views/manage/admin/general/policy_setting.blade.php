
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
                                <li class="breadcrumb-item active" aria-current="page">Privacy Policy</li>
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
              <h4 class="box-title">Privacy Policy</h4>
            </div>
            <!-- /.box-header -->
          
             <form method="post"  action="{{route('update.privacy_policy', $general->id)}}"  enctype="multipart/form-data">
                 @csrf
                  {{method_field('put')}}
              <div class="box-body">
              
            <div class="form-group">
                <div class="row clearfix">
                 <div class="col-sm-12">
                        <label>Privacy Policy<span class="text-danger">*</span></label>
                        <textarea rows="20" id="privacy_policy"  name="privacy_policy" required="" class="form-control ckeditor" placeholder="Privacy Policy"  >{{$general?$general->privacy_policy:''}}</textarea>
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