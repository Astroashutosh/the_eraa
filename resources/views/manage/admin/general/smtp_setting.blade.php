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
                                <li class="breadcrumb-item active" aria-current="page">General</li>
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
              <h4 class="box-title">SMTP Setting</h4>
            </div>
            <!-- /.box-header -->
          
             
              <div class="box-body">
               
            <div class="row clearfix">
                 <div class="col-sm-6">
               <form method="post" id="updatesmrp" enctype="multipart/form-data">
                @csrf 


               
                  <div class="form-group">
                <div class="row clearfix">
                 <div class="col-sm-12">
                      <div class="form-group">
                        <label class="form-label">SMTP ENCRYPTION</label>
                        <br>
                        @php
                         $enc=$general->smtp_enctype;
                        @endphp
                  

                         <div class="form-group ichack-input">
                        <label>
                          <input type="radio" name="smtp_enctype" class="minimal-red"  value="tls" {{isset($enc) && $enc=='tls'?'checked':''}} > TLS
                        </label>
                        <label>
                          <input type="radio" name="smtp_enctype" class="minimal-red" value="ssl" {{isset($enc) && $enc=='ssl'?'checked':''}}> SSL
                        </label>
                        
                        </div>
                      </div>
                  </div>
                
                 
                </div>
            </div>
 


           <div class="form-group">
                <div class="row clearfix">
                  <div class="col-sm-12">
                        <label>SMTP PORT<span class="text-danger">*</span></label>
                      <input type="text" name="smtp_port" class="form-control"  value="{{ $general->smtp_port}}" required="">
                  </div>
                
               </div>
             </div>


             <div class="form-group">
                <div class="row clearfix">
                  <div class="col-sm-12">
                        <label>SMTP DRIVER <span class="text-danger">*</span></label>
                      <input type="text" name="smtp_driver" class="form-control" value="{{ $general->smtp_driver}}" required="">
                  </div>
                
               </div>
             </div>

             <div class="form-group">
                <div class="row clearfix">
                  <div class="col-sm-12">
                        <label>SMTP HOST<span class="text-danger">*</span></label>
                      <input type="text" name="smtp_host" class="form-control" value="{{ $general->smtp_host}}" required="">
                  </div>
                
               </div>
             </div>

                <div class="form-group">
                <div class="row clearfix">
                  <div class="col-sm-12">
                        <label>SMTP USERNAME<span class="text-danger">*</span></label>
                      <input type="text" name="smtp_username" class="form-control"  value="{{ $general->smtp_username}}" required="">
                  </div>
                
               </div>
             </div>

          <div class="form-group">
                <div class="row clearfix">
                  <div class="col-sm-12">
                        <label>SMTP PASSWORD<span class="text-danger">*</span></label>
                      <input type="password" name="smtp_password" class="form-control" value="{{ $general->smtp_password}}" required="">
                  </div>
                
               </div>
             </div>


             <button type="submit" class="btn btn-primary btn4" id="formvalidate" data-form="updatesmrp">
                  Update 
                </button>
           
          
 </form>
</div>

  <div class="col-sm-6">
      <form method="post" id="sendTestMail" enctype="multipart/form-data">
                @csrf 
<br>
<br>
<br>
<br>

                  <div class="form-group">
                <div class="row clearfix">
                  <div class="col-sm-12">
                        <label>Enter Your Email<span class="text-danger">*</span></label>
                      <input type="text" name="email" class="form-control"  placeholder="Enter email" required="">
                  </div>
                
               </div>
             </div>
       <button type="submit" class="btn btn-success btn5" id="formvalidate" data-form="sendTestMail">
                  Test  Email  Send
                </button>

      </form>          
           
  </div>


</div>
          
                

             

                
               
              </div>

             
              <!-- /.box-body -->
              <div class="box-footer text-center">
               
               
              </div>  
           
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

$("#updatesmrp").submit(function(e)
{    e.preventDefault();

        $elm=$(".btn4");
        $elm.hide();
        $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');
        $form=$(this);
        var formData = new FormData(this);
        $.ajax({
            method: 'POST',
            url: "{{route('smtp.update')}}",
            data:formData,
            cache:false,
            contentType: false,
            processData: false,
            success: function(resp) {
                resp=JSON.parse(resp);
                if(resp.valid==1){
                    redirect_notify(resp.msg,"Please wait a moment..","","success");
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


$("#sendTestMail").submit(function(e)
{    e.preventDefault();

        $elm=$(".btn51");
        $elm.hide();
        $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');
        $form=$(this);
        var formData = new FormData(this);
        $.ajax({
            method: 'POST',
            url: "{{route('send.test.email')}}",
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


</script>
@endsection