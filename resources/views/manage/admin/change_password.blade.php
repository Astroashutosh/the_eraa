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
                                <li class="breadcrumb-item active" aria-current="page">Change Password</li>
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
              <h4 class="box-title">Change Password</h4>
            </div>
            <!-- /.box-header -->
          
           
              <form method="post" action="{{route('update.password')}}" enctype="multipart/form-data">
                @csrf
              <div class="box-body">
               
                  @if (session('error')) 
                        <div class="alert alert-danger  alert-dismissible">
                          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button> 
                            {{ session('error') }}
                        </div>
                    @endif
                        @if (session('success'))
                            <div class="alert alert-success  alert-dismissible">
                          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button> 
                                {{ session('success') }}
                            </div>
                        @endif
                  <div class="form-group">
                <div class="row clearfix">
                 <div class="col-sm-6  offset-3 ">
                        <label>Old Password<span class="text-danger"></span></label>
                     
                    <div class="input-group">
                        <input type="password" name="old_password"  class="form-control"  />
                        <div class="input-group-append">
                          <div class="input-group-text">
                           <a href="javascript:void(0)" class="showpass" data-id="old_password"><i class="fa fa-eye old_password"></i></a> 
                          </div>
                        </div>
                      </div>
                         @if ($errors->has('old_password'))
                      <span class="text-danger"><small>{{ $errors->first('old_password') }}</small></span>
                        @endif
                  </div>
                </div>
            </div> 
            <div class="form-group">
                <div class="row clearfix">
                 <div class="col-sm-6 offset-3 ">
                        <label>New Password<span class="text-danger"></span></label>
                       
                    <div class="input-group">
                        <input type="password" name="password"  class="form-control"  />
                        <div class="input-group-append">
                          <div class="input-group-text">
                           <a href="javascript:void(0)" class="showpass" data-id="password"><i class="fa fa-eye password"></i></a> 
                          </div>
                        </div>
                      </div>
                    @if ($errors->has('password'))

                    <span class="text-danger">{{ $errors->first('password') }}</span>

                @endif
                  </div>
                </div>
            </div> 
            <div class="form-group">
                <div class="row clearfix">
                 <div class="col-sm-6 offset-3 ">
                        <label>Confirm New Password<span class="text-danger"></span></label>
                       
                     <div class="input-group">
                        <input type="password" name="password_confirmation"  class="form-control"  />
                        <div class="input-group-append">
                          <div class="input-group-text">
                           <a href="javascript:void(0)" class="showpass" data-id="password_confirmation"><i class="fa fa-eye password_confirmation"></i></a> 
                          </div>
                        </div>
                      </div>
                     @if ($errors->has('password_confirmation'))

                    <span class="text-danger">{{ $errors->first('password_confirmation') }}</span>

                @endif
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
 $(".showpass").on('click', function(event) {
                 event.preventDefault();
   var name=$(this).attr('data-id');
                 if($("input[name='"+name+"']").attr("type") == "text"){
                     $("input[name='"+name+"']").attr('type', 'password');                         
                     $('.'+name).addClass( "fa-eye-slash" );
                     $('.'+name).removeClass( "fa-eye" );
                 }else if($("input[name='"+name+"']").attr("type") == "password"){
                     $("input[name='"+name+"']").attr('type', 'text');                    
                     $('.'+name).removeClass( "fa-eye-slash" );
                     $('.'+name).addClass( "fa-eye" );
                 }
             });
</script>
<!-- <script type="text/javascript">
$("#managegeneralform").submit(function(e)
{    e.preventDefault();
        $elm=$(".btn4");
        $elm.hide();
        $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');
        $form=$(this);
        var formData = new FormData(this);
        $.ajax({
            method: 'POST',
            url: "{{route('update.password')}}",
            data:formData,
            cache:false,
            contentType: false,
            processData: false,
            success: function(resp) {
                resp=JSON.parse(resp);
                if(resp.valid==1){
                    redirect_notify(resp.msg,"Please wait a moment..",resp.url,"success");
                 }else{
                    notify(resp.msg,"error");
                    }
                $(".submit-loading").remove();
                $elm.show();
                return false;
            },
            error: function(data) {
            }
        });
});
</script> -->
@endsection