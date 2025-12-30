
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
                                <li class="breadcrumb-item active" aria-current="page">{{$page_title}}</li>
                            </ol>
                        </nav>
                    </div>
                </div>
                
            </div>
        </div>

        <!-- Main content -->
        <section class="content">
          <div class="row">
        
            <div class="col-12">

            
              <div class="box">
                <div class="box-header with-border">
                  <h3 class="box-title">{{$page_title}}</h3> 
                  <h6 class="box-subtitle"></h6>

                </div>
                <!-- /.box-header -->
                <div class="box-body">

                   <div class="row">
                 
                <div class="col-md-12">                   
                <form  method="post" id="searchform">
                  @csrf
                
                <div class="row">
                  

                
              <div class="col-md-3"></div>
              <div class="col-md-6">
                     <div class="form-group ">
                      <label>Select date </label>
                 <!--    <div class="input-group">
            <div class="input-group-addon">
            <i class="fa fa-calendar"></i>
            </div>
            <input type="text" class="form-control pull-right"  data-date-format="YYYY-MM-DD" name="datetimes" id="reservation">
          </div>  -->
           <div class="input-group">
            <button type="button" class="btn btn-default pull-right" id="daterange-btn">
            <span >
              <i class="fa fa-calendar"></i> Select date range
            </span>
            <i class="fa fa-caret-down"></i>
            </button>
          </div> 
                       
                     <input type="hidden" name="start_date" class="startDate">
                     <input type="hidden" name="end_date" class="endDate">


                     </div>

                     <div class="form-group ">
                    
                   
                   <button class="btn btn-primary btn-sm  btn4" type="submit" >Search</button>
                   
                  </div>
                    
                  </div>
              

                <div class="col-md-3">
                  
                </div>

                </div> 
                    </form>

                   

                  </div>


                 </div>
                    <div class="table-responsive">
                      <table id="dtable_10" class="table table-bordered table-hover display nowrap margin-top-10 w-p100">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Signups </th>
                                <th>Total <br>Investments  </th>
                                <th>Cash <br>Investments </th>
                                <th>Bonus <br>Investments </th>
                                <th>PowerLeg/Free Account <br>Investments </th>
                            </tr>
                        </thead>  
                        <tbody id="display_data">
                          
                        </tbody>                
                    </table>
                    </div>              
                </div>
                <!-- /.box-body -->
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


//load_ajax_data();

$("#searchform").submit(function(e)
{    e.preventDefault();
        $elm=$(".btn4");
        $elm.hide();
        $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');

       // var start_date=$('input[name=start_date').val();
       // var end_date=$('input[name=end_date').val();
       // var package_id=$('select[name=package_id').val();
        //var status=$('select[name=status').val();

       $form=$(this);
        var formData = new FormData(this);
        $.ajax({
            method: 'POST',
            url: "{{url('admin/ajax-daily-business-report')}}",
            data:formData,
            cache:false,
            contentType: false,
            processData: false,
            success: function(resp) {
                resp=JSON.parse(resp);               
                $("#display_data").html(resp.html);
                $(".submit-loading").remove();
                $elm.show();
                return false;
            },
            error: function (xhr) {
              $(".submit-loading").remove();
              $elm.show();
               
           },
        });
      
      


 });
        
 

</script>
@endsection