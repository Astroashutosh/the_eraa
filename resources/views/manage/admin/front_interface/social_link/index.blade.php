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
                                <li class="breadcrumb-item active" aria-current="page">Social Link</li>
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
              <h4 class="box-title">Social Link</h4>
            </div>
            <!-- /.box-header -->
          
             <form method="post"  action="{{route('update.social_link', $general->id)}}"  enctype="multipart/form-data">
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
              
            <div class="form-group">
                <div class="row clearfix">
                 <div class="col-sm-6">
                        <label>Facebook Link<span class="text-danger">*</span></label>
                        <textarea id="privacy_policy"  name="facebook_link" required="" class="form-control " placeholder="Link"  >{{$general?$general->facebook_link:''}}</textarea><br>
                  </div>
                 <!--  <div class="col-sm-6">
                        <label>G-mail Link<span class="text-danger">*</span></label>
                        <textarea  id="privacy_policy"  name="gmail_link" required="" class="form-control " placeholder="Link"  >{{$general?$general->gmail_link:''}}</textarea>
                  </div> -->
                  <div class="col-sm-6">
                        <label>LinkedIn Link<span class="text-danger">*</span></label>
                        <textarea id="privacy_policy"  name="linkedin_link" required="" class="form-control " placeholder="Link"  >{{$general?$general->linkedin_link:''}}</textarea>
                  </div>
              </div>
            </div>
             <div class="form-group">
                <div class="row clearfix">
                 <div class="col-sm-6">
                        <label>Twitter Link<span class="text-danger">*</span></label>
                        <textarea  id="privacy_policy"  name="twitter_link" required="" class="form-control " placeholder="Link"  >{{$general?$general->twitter_link:''}}</textarea><br>
                  </div>
                  <div class="col-sm-6">
                        <label>Instagram Link<span class="text-danger">*</span></label>
                        <textarea id="privacy_policy"  name="instagram_link" required="" class="form-control " placeholder="Link"  >{{$general?$general->instagram_link:''}}</textarea>
                  </div>
                  <div class="col-sm-6">
                        <label>Telegram Link<span class="text-danger">*</span></label>
                        <textarea id="privacy_policy"  name="telegram_link" required="" class="form-control " placeholder="Link"  >{{$general?$general->telegram_link:''}}</textarea>
                  </div>
              </div>
            </div>
            <div class="form-group">
                <div class="row clearfix">
                 
              </div>
            </div>
               
              </div>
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