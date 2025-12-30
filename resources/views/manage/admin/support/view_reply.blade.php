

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
                                <li class="breadcrumb-item active" aria-current="page">Ticket</li>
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
              <h4 class="box-title">Ticket</h4>
            </div>
            <!-- /.box-header -->
          
            
              <div class="box-body">
                <h4 class="box-title text-info mb-0"><i class="ti-book me-15"></i> #{{$ticket_object->ticket}} - {{$ticket_object->subject}}   </h4>
                <div class="the-btn pull-right">
                    @if($ticket_object->status == 1)
                        <button class="btn btn-warning btn-sm"> Opened</button>
                    @elseif($ticket_object->status == 2)
                        <button type="button" class="btn btn-success btn-sm ">  Answered </button>
                    @elseif($ticket_object->status == 3)
                        <button type="button" class="btn btn-info btn-sm "> Customer Reply </button>
                    @elseif($ticket_object->status == 9)
                        <button type="button" class="btn btn-danger btn-sm ">  Closed </button>
                    @endif
                    @if($ticket_object->status != 9)
              
                    <button type="button" class="btn btn-danger btn-sm " style="background-color:red !important;"><a href="{{route('ticket.admin.close', $ticket_object->id )}}" style="color:white;">Click To Close Ticket</a></button>
                     @endif
                </div>
                <hr class="my-15">
                   <form method="POST" action="{{route('store.admin.reply', $ticket_object->ticket)}}" accept-charset="UTF-8" class="form">
                                {{csrf_field()}}
                       
                          @foreach($ticket_data as $data)
                          <div class="col-md-12">
                            @if($data->type == 1)
                            <div class="alert alert-success ">                           

                            <h4><i class="icon fa fa-user"></i> <span style="color: #fff">{{$ticket_object->user_member->first_name}}</span> , <small>{{ \Carbon\Carbon::parse($data->updated_at)->format('F dS, Y - h:i A') }}</small>
                            </h4>
                            {!! $data->comment !!}
                          </div>
                                     
                          @else

                            <div class="alert alert-info ">                           

                            <h4><i class="icon fa fa-user"></i> <span style="color: #fff">Admin</span> , <small>{{ \Carbon\Carbon::parse($data->updated_at)->format('F dS, Y - h:i A') }}</small>
                            </h4>
                            {!! $data->comment !!}
                          </div>                                 
                             
                         @endif
                                              

                                <div class="clearfix"></div>
                            </div>
                            @endforeach
                                    
                             

                            @if($ticket_object->status != 9)    
                             <div class="form-group">
                                 
                                    <div class="col-md-12">
                                     <div class="form-group">
                                        <label class="col-md-12 bold">Reply: </label>
                                        <div class="col-md-12">
                                            <textarea class="form-control" name="comment" rows="10"></textarea>
                                        </div>
                                    </div>
                                    </div>
                                 
                                   
                                     
                            </div>
                            @endif
                              
                           

                
               
              </div>

             
              <!-- /.box-body -->
              <div class="box-footer text-center">
                    @if($ticket_object->status != 9)    
                <button type="submit" class="btn btn-primary btn4" id="formvalidate" data-form="managegeneralform">
                  <i class="fa fa-check"></i> Post
                </button>
                @endif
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

@endsection


























