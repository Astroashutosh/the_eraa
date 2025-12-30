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
                                <li class="breadcrumb-item active" aria-current="page">Setting</li>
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
              <h4 class="box-title">PV Setting</h4>
            </div>
            <!-- /.box-header -->
          
             <form method="post" id="manageTokenform" enctype="multipart/form-data">
                @csrf
              <div class="box-body">
             <div class="form-group">
                <div class="row clearfix">
                   
                    <div class="col-sm-4">
                        <label>Point Value (PV) <span class="text-danger"></span></label>
                        <input type="text" name="value"  class="form-control "  placeholder="Asha Token Value" value="{{$token_val?$token_val->value:'0'}}" required="" title="Asha Token required" />
                         <i class="text-danger">( 1 {{$gen->currency}}  = {{$token_val?$token_val->value:'0'}} PV)</i>  
                  </div>
                  <div class="col-sm-3 mt-4">                        
               <button type="submit" class="btn btn-primary btn4" id="formvalidate" data-form="manageChargeform">
                  Update
                </button>               
              </div>
                  
                    
                 
                 
                </div>
            </div>

            
           
          

                
               
              </div>

             
              <!-- /.box-body -->
           
            </form>
            </div>
            <!-- /.box -->      
        </div>  




            
            <!-- /.col -->
          </div>
          <!-- /.row -->
        </section>
        <!-- /.content -->
        <section class="content">
            <div class="row">
                <div class="col-lg-12 col-12">
                    <div class="box">
                        <div class="box-header with-border">
                            <h4 class="box-title">PV Update Log</h4>
                        </div>
                        <div class="box-body">
                            <table id="example" class="table table-bordered table-hover display nowrap margin-top-10 w-p100">
                        <thead>
                             <tr>                                  
                                    <th># </th>
                                    <th>Current Value</th>
                                    <th>Old Value </th>
                                    <th>Date</th>
                              </tr>
                        </thead>
                        <tbody>
                              @if($token_log->count()>0)
                                 @php
                                   $i=1;
                                 @endphp
                                @foreach($token_log as $key=>$log)

                              
                                 <tr>
                                     
                                     <td>{{$key+1}}</td>                                  
                                     <td>{{$log->current_value}} </td>
                                     <td>{{$log->old_value}} </td>
                                      <td>{{dateFormat($log->created_at)}}</td>
                                      
                                    
                                     
                                 </tr>
                                @endforeach

                                @endif
                                     
                              
                           
                            
                        </tbody>                  
                      
                    </table>
                        </div>
                    </div>
                </div>
            </div>
        </section>
@endsection




@section('scripts')
<script type="text/javascript">

$("#manageTokenform").submit(function(e)
{    e.preventDefault();

        $elm=$(".btn4");
        $elm.hide();
        $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');
        $form=$(this);
        var formData = new FormData(this);
        $.ajax({
            method: 'POST',
            url: "{{route('update.token.value')}}",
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