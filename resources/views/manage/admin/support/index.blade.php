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
                  <li class="breadcrumb-item active" aria-current="page">Tickets</li>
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
            <h3 class="box-title">Tickets 
               @if($status == 1)
               <span class="badge badge-pill badge-warning"> Opened</span>
               @elseif($status == 2)
               <span  class="badge badge-pill badge-success">  Answered </span>
               @elseif($status == 3)
               <span  class="badge badge-pill badge-info"> Customer Reply </span>
               @elseif($status == 9)
               <span  class="badge badge-pill badge-danger">  Closed </span>
               @endif
            </h3>
            <h6 class="box-subtitle">                
            </h6>
         </div>
         <!-- /.box-header -->
         <div class="box-body">
            <div class="row">
               <div class="col-md-12">
                  <div  class="dataTables_filters filter_right">
                     <form class="form-inline" action="{{url('admin/supports/'.$status)}}?">
                        <div class="form-inline">
                           <label for="email"></label>
                           <input type="text" name="ticket_no" placeholder="Ticket No" class="form-control">
                           <input type="text" name="user_name" placeholder="User Name " class="form-control" size="30">
                           <input type="text" name="subject" placeholder="Subject" class="form-control" size="40">
                           <input type="date" name="date" placeholder="Date"  class="form-control">
                           <button type="submit" class="btn btn-primary btn-sm">Search</button>
                        </div>
                     </form>
                  </div>
               </div>
            </div>
            <div class="table-responsive">
               <table id="example22" class="table table-bordered table-hover display nowrap margin-top-10 w-p100">
                  <thead>
                     <tr>
                        <th> Ticket Id </th>
                        <th> Customer Name </th>
                        <th>Username</th>
                        <!--  <th>Email </th> -->
                        <th> Subject </th>
                        <th> Raised Time </th>
                        <th> Status </th>
                        <th> Action </th>
                     </tr>
                  </thead>
                  <tbody>
                     @if($tickets->count()>0)
                     @php
                     $i=1;
                     @endphp
                     @foreach($tickets as $data)
                     <tr>
                        <td>{{$data->ticket}}</td>
                        <td><b>{{$data->user_member->first_name}} {{$data->user_member->last_name}}</b></td>
                        <td><b>{{$data->user_member->username}} </b></td>
                        <!--    <td><b>{{$data->user_member->email}} </b></td> -->
                        <td><b>{{substr($data->subject,0,20)}}...</b></td>
                        <td>{{ \Carbon\Carbon::parse($data->created_at)->format('M dS, Y - h:i A') }}</td>
                        <td>
                           @if($data->status == 1)
                           <span class="badge badge-pill badge-warning"> Opened</span>
                           @elseif($data->status == 2)
                           <span  class="badge badge-pill badge-success">  Answered </span>
                           @elseif($data->status == 3)
                           <span  class="badge badge-pill badge-info"> Customer Reply </span>
                           @elseif($data->status == 9)
                           <span  class="badge badge-pill badge-danger">  Closed </span>
                           @endif
                        </td>
                        <td>
                           <!-- <a class="btn btn-primary btn-sm" href="{{route('ticket.admin.reply', $data->ticket )}}">View</a> -->
                           <a class="btn btn-primary btn-sm" href="javascript:void(0)"  data-bs-toggle="modal" data-bs-target="#ups_{{$data->id}}">View</a>
                        </td>
                     </tr>
                     @php
                     $ticket_object = \App\Models\Ticket::where('ticket', $data->ticket)->first();
                     $ticket_data = \App\Models\TicketComment::where('ticket_id', $data->ticket)->get();
                     @endphp    
                     <div id="ups_{{$data->id}}" class="modal fade" role="dialog" data-backdrop="static" data-keyboard="false">
                        <div class="modal-dialog modal-lg">
                           <div class="modal-content">
                              <div class="modal-header">
                                 <h4 class="modal-title" id="comLabel">#{{$ticket_object->ticket}} - {{$ticket_object->subject}}</h4>
                                 <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                              </div>
                              <div class="modal-body">
                                 <div class="box-body">
                                    <div class="the-btn pull-left">
                                       <p><b>Username: </b>{{$data->user_member->username}}, <b>Email: </b> {{$data->user_member->email}} </p>
                                    </div>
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
                                    <br>
                                    <hr class="my-15">


                                    <form method="POST" accept-charset="UTF-8" class="form ticket_reply" enctype="multipart/form-data"  >
                                       {{csrf_field()}}  
                                       <input type="hidden" name="ticket_id" value="{{$ticket_object->ticket}}">
                                       @foreach($ticket_data as $data)
                                       <div class="col-md-12">
                                          @if($data->type == 1)
                                          <div class="alert alert-success ">
                                             <h4><i class="icon fa fa-user"></i> <span style="color: #fff">{{$ticket_object->user_member->first_name}}</span> , <small>{{ \Carbon\Carbon::parse($data->updated_at)->format('F dS, Y - h:i A') }}</small>
                                             </h4>
                                             {!! $data->comment !!}
                                             @if(!empty($data->files))
                                             <p> 
                                             <h4  style="color: red"> Attachments </h4>
                                             @foreach(json_decode($data->files) as $gal)
                                             <a href="{{asset('public/uploads/support/'.$gal)}}" target="_blank">
                                             <img src="{{asset('public/uploads/support/'.$gal)}}" class="img img-thumbnail" style="width: 100px;height: 100px">
                                             </a>     
                                             @endforeach
                                             </p> 
                                             @endif
                                          </div>
                                          @else
                                          <div class="alert alert-info ">
                                             <h4><i class="icon fa fa-user"></i> <span style="color: #fff">Admin</span> , <small>{{ \Carbon\Carbon::parse($data->updated_at)->format('F dS, Y - h:i A') }}</small>
                                             </h4>
                                             {!! $data->comment !!}
                                             @if(!empty($data->files))
                                             <p> 
                                             <h4  style="color: red"> Attachments </h4>
                                             @foreach(json_decode($data->files) as $gal)
                                             <a href="{{asset('public/uploads/support/'.$gal)}}" target="_blank">
                                             <img src="{{asset('public/uploads/support/'.$gal)}}" class="img img-thumbnail" style="width: 100px;height: 100px">
                                             </a>     
                                             @endforeach
                                             </p> 
                                             @endif
                                          </div>
                                          @endif
                                          <div class="clearfix"></div>
                                       </div>
                                       @endforeach
                                       
                                       <!------>
                                       <div class="col-md-12" id="{{$ticket_object->ticket}}">
                                       </div>
                                       <!------>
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
                                       <div class="form-group">
                                          <div class="row clearfix">
                                             <div class="col-sm-6">
                                                <label>Attachment</label>                     
                                                <input type="file" name="gallary[]"  class="form-control " accept="image/*"    />
                                                <div class="gallary_photos" style="margin-bottom: 5px;"></div>
                                             </div>
                                             <div class="col-sm-6">
                                                <br>
                                                <a class="btn btn-xs btn-primary pull-left addphotos"><i class="fa fa-plus"></i>Add more attachments</a>
                                             </div>
                                          </div>
                                       </div>
                                       @endif
                                 </div>
                              </div>
                              <div class="modal-footer text-center">
                              @if($ticket_object->status != 9)    
                              <button type="submit" class="btn btn-primary btn4" id="formvalidate" data-form="managegeneralform">
                              <i class="fa fa-check"></i> Post
                              </button>
                              @endif
                              </div> 
                              </form>


                           </div>
                        </div>
                        @endforeach
                        @endif
                  </tbody>
               </table>
               <div class="text-center">{{ $tickets->links() }}</div>
               </div>              
            </div>
            <!-- /.box-body -->
         </div>
         <!-- /.box -->          
      </div>
      <!-- /.col -->
   </div>
   <!-- /.row -->
   <input type="hidden" id="useriddata" value="{{Auth::user()->username}}"/>
</section>
<!-- /.content -->
@endsection
@section('scripts')
@include('manage.admin.scripts')
<script>
   $(document).on('click','.remove_gallary_img',function () {
     $(this).closest(".removeGal").remove();
   });
   
   var i=1;
   $(".addphotos").click(function () {
    $(".gallary_photos").append('<div class=" removeGal" style="padding:0px;">'+
        '<div class="row">'+
         '<div class="col-sm-10">'+
         '<label>&nbsp;</label>'+
         '<input type="file" class="form-control" required name="gallary[]" accept="image/*">'+
         '</div>'+
         '<div class="col-sm-2" style="padding-top:23px;">'+
         '<label>&nbsp;</label>'+
         '<span class="btn btn-xs btn-danger remove_gallary_img"><i class="fa fa-minus"></i></span>'+
         '</div>'+
         '</div>'+ 
         '</div>');
    i++;
   });
   
   $(".ticket_reply").submit(function(e)
   {    e.preventDefault();
        $elm=$(".btn4");
         $elm.hide();
         $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');
       $form=$(this);
       var formData = new FormData(this);
         $.ajax({
             method: 'POST',
             url: "{{route('admin.reply')}}",
             data:formData,
             cache:false,
             contentType: false,
             processData: false,
             success: function(resp) {
                $(".submit-loading").remove();
                 $elm.show();
               resp=JSON.parse(resp);
                $(".gallary_photos").empty();
             $("#"+resp.ticket_id).append(resp.comment);
             },
             error: function(data) {
             }
         });
   });
</script>
@endsection