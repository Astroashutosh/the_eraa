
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
                                <li class="breadcrumb-item active" aria-current="page">Email Template</li>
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
              <h4 class="box-title">Email Template</h4>
            </div>
            <!-- /.box-header -->
          
             <form method="post"  action="{{route('update.template', $general->id)}}"  enctype="multipart/form-data">
                 @csrf
                  {{method_field('put')}}
              <div class="box-body">
              
                  <div class="form-group">
                <div class="row clearfix">
                 <div class="col-sm-12">
                        <label>From Email <span class="text-danger">*</span></label>
                        <input type="text" name="from_email" title="Email required" required="" class="form-control " placeholder="Email" value="{{$general?$general->from_email:''}}"  />
                  </div>
               
                  
                 
                </div>
            </div>
            <div class="form-group">
                <div class="row clearfix">
                 <div class="col-sm-12">
                        <label>Email Content <span class="text-danger">*</span></label>
                        <textarea rows="20" id="email_template" name="email_template" required="" class="form-control " placeholder="Email Content"  >{{$general?$general->email_template:''}}</textarea>
                  </div>
              
                  
                 
                </div>
            </div>

            <div class="form-group">
                <div class="row clearfix">
                 <div class="col-sm-12">
                  <h4 class="text-danger page-title"> Email  shortcodes</h4>
                   <table class="table table-bordered borderless">
                        <tbody><tr>
                          <th>{name}</th>
                          <td>Full Name </td>
                        </tr>
                        <tr>
                          <th>{message}</th>
                          <td> Message </td>
                        </tr>
                        
                        <tr>
                          <th>{website_link}</th>
                          <td>Website Link</td>
                        </tr>
                        
                      </tbody></table>

                      <i><b>Note:</b> Please use above shortcodes during email template creation.</i>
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
   $(function () {
    "use strict";

  CKEDITOR.replace('email_template')
 
  
  });
</script>
@endsection