

@extends('layouts.admin.app')
@section('title')
    | {{ $page_title }}
@endsection
@section('content')

<!-- Content Header (Page header) -->
      

        <!-- Main content -->
        <section class="content">
          <div class="row">

            <div class="col-lg-12 col-12">
            <div class="box">
            <div class="box-header with-border">
              <h4 class="box-title">Enquiry Details</h4>
            </div>
            <!-- /.box-header -->
          
            
              <div class="box-body">
                <h4 class="box-title text-info mb-0"><i class="ti-book me-15"></i> #{{$info->id}}   </h4>
                <div class="the-btn pull-right">
                    @if($info->status == 1)
                       <!--  <button class="btn btn-warning btn-sm"> Opened</button> -->
                   
                   
                    @endif
                  
              
                    <button type="button" class="btn btn-danger btn-sm " style="background-color:red !important;"><a href="{{route('enquiry.list')}}" style="color:white;">Back</a></button>
                   
                </div>
                <hr class="my-15">

                 <div class="box">
          <div class="box-body box-profile">
            <div class="row">
            <div class="col-12">
              <div>
                <p><span class="fw-bold"> Email</span> :<span class="text-gray ps-10">{{$info->email}}</span> </p>
                <p><span class="fw-bold"> Phone No.</span> :<span class="text-gray ps-10">{{$info->phone}}</span></p>
                <p><span class="fw-bold"> Created Date </span>:<span class="text-gray ps-10">{{ \Carbon\Carbon::parse($info->updated_at)->format('F dS, Y - h:i A') }}</span></p>

                 <p><span class="fw-bold">Enquiry Message</span></p>

              <p class="text-info"> {!! $info->message !!}</p>
              </div>
            </div>
           
            </div>
          </div>
          <!-- /.box-body -->
          </div>
                  
                          
                                    
                             

                              
                           

                
               
              </div>

             
              <!-- /.box-body -->
              <div class="box-footer text-center">
                  
               <!--  <button type="submit" class="btn btn-primary btn4" id="formvalidate" data-form="managegeneralform">
                  <i class="fa fa-check"></i> Post
                </button> -->
               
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

@endsection


























