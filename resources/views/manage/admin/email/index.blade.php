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
                                <li class="breadcrumb-item active" aria-current="page">Report</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
        <!-- Main content -->
        <section class="content">
          

               

                  
 <div class="row">
            

                <!-- /.col -->
                <div class="col-xl-8 col-lg-8 col-12">
                  <div class="box">
                    <div class="box-header with-border">
                      <h4 class="box-title">Send Emails </h4>
                        <div class="box-controls pull-right">
                             <button class="btn btn-danger w-p100a mb-30 btn btn-sm btn-success pull-right" type="button" alt="default" data-bs-toggle="modal" data-bs-target=".bs-example-modal-lg">Compose</button>
                      </div>
                    </div>
                    <!-- /.box-header -->
                    <div class="box-body">
                      
                      <div class="mailbox-messages inbox-bx">
                           

                    <div class="table-responsive">
                      <table id="dtable_1" class="table table-bordered1 table-hover table-striped">
                        <thead>
                             <tr>
                                   
                                   <!--  <th># </th> -->
                                    <th>User </th>
                                    <th>Message  </th>                                    
                                    <th>Send Datetime </th>
                                   
                                </tr>
                        </thead>
                    </table>
                    </div>               
                        <!-- /.table -->
                      </div>
                      <!-- /.mail-box-messages -->
                    </div>
                    <!-- /.box-body -->
                    <div class="box-footer">
                      
                    </div>
                  </div>
                  <!-- /. box -->
                </div>
                <!-- /.col -->
                <div class="col-xl-4 col-12">
                  <div class="box">
                    <div class="box-body pt-10">
                       @if($info)  
                      <div class="mailbox-read-info">
                        <h4>{!! $info->subject !!}</h4>
                      </div>

                     

                      <div class="mailbox-read-info clearfix mb-20">
                        <div class="float-start me-10"><a href="#"><img src="{{userPic($info->to_user_id)}}" alt="user" width="40" class="rounded-circle"></a></div>
                        <h5 class="no-margin"> {{ $info->to_name }}<br>
                             <small>Email: {{ $info->to_email}}</small>
                          <span class="mailbox-read-time pull-right">{{ \Carbon\Carbon::parse($info->created_at)->format('F dS, Y - h:i A') }}</span></h5>
                      </div>
                      <!-- /.mailbox-read-info -->
                     
                      <!-- /.mailbox-controls -->
                      <div class="mailbox-read-message read-mail-bx">
                        {!! $info->message !!}
                      </div>
                      <!-- /.mailbox-read-message -->
                    </div>
                    <!-- /.box-body -->

                    @endif
                   
                    <!-- /.box-footer -->
                    <div class="box-footer">
                     
                    </div>
                    <!-- /.box-footer -->
                  </div>
                  <!-- /. box -->
                </div>
                <!-- /.col -->
              </div>
        </section>
        <!-- /.content -->


   <div class="modal fade bs-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" style="display: none;">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h4 class="modal-title" id="myLargeModalLabel">Compose New Message</h4>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>

             <form method="post" id="emailform" enctype="multipart/form-data" class="form">
                @csrf
                            <div class="modal-body">
                                <div class="form-group">
                                    <select name="to" class="form-control select12" style="width: 100%;">
                                        <option> Choose Email</option>
                                        @foreach($users as $user)
                                           <option value="{{$user->id}}"> {{$user->first_name}} {{$user->last_name}} ({{$user->email}})</option>
                                        @endforeach
                                    </select>
                                   
                                    <!-- <input class="form-control" name="to" placeholder="To:"> -->
                                  </div>
                                  <div class="form-group">
                                    <input class="form-control" name="subject" placeholder="Subject:">
                                  </div>
                                  <div class="form-group">
                                        <textarea id="compose-textarea" name="message" class="form-control" placeholder="Your Message Here...." style="height: 300px">
                                          
                                        </textarea>
                                        <span id="merror"></span>
                                  </div>
                                  {{--
                                  <div class="form-group">
                                    <div class="btn btn-info btn-file">
                                      <i class="fa fa-paperclip"></i> Attachment
                                      <input type="file" name="attachment">
                                    </div>
                                    <p class="help-block">Max. 32MB</p>
                                  </div>--}}
                            </div>

                            <div class="modal-footer" style="width: 100%">
                                <div class="pull-right">
                                 <!--    <button type="button" class="btn btn-default"><i class="fa fa-pencil"></i> Draft</button> -->
                                    <button type="submit" class="btn btn-success btn4" id="formvalidate" data-form="emailform"><i class="fa fa-envelope-o"></i> Send</button>
                                </div>
                                <!-- <button type="reset" class="btn btn-danger"><i class="fa fa-times"></i> Discard</button> -->
                                <button type="button" class="btn btn-danger text-start" data-bs-dismiss="modal">Close</button>
                            </div>

                            </form>  
                             
                        </div>
                        <!-- /.modal-content -->
                    </div>
                    <!-- /.modal-dialog -->
                </div>
                <!-- /.modal -->


@endsection
@section('scripts')

    <script src="{!!asset('public/assets/vendor_plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.min.js') !!}"></script>
<script type="text/javascript">



$(function () {
    "use strict";   

        //Add text editor
        $("#compose-textarea").wysihtml5();
    
  }); // End of use strict






$("#emailform").submit(function(e)
{    e.preventDefault();

        $elm=$(".btn4");
        $elm.hide();
        $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');
        $form=$(this);
        var formData = new FormData(this);
        $.ajax({
            method: 'POST',
            url: "{{route('compose.email')}}",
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
            error: function (xhr) {
              $(".submit-loading").remove();
              $elm.show();
            
              $.each(xhr.responseJSON.errors, function(key,value) {
               if(key=='message')
                {
                   $('#merror').after("<span class='error text-danger'>"+value+"</span>");
                }
                else if(key=='to'){
                 $('select[name='+key+']').after("<span class='error text-danger'>"+value+"</span>");
                }
                else{
                 $('input[name='+key+']').after("<span class='error text-danger'>"+value+"</span>");
                }
            }); 
           },
        });
});





 load_ajax_data();
 function load_ajax_data(){
    $('#dtable_1').DataTable({
        processing: true,
        serverSide: true,
        "ordering": false,
        "pageLength": 50,
        dom: 'Bfrtip',
        buttons: [
           // 'csv', 'excel', 'pdf'
        ],
        ajax: "{{ url('admin/get-email-list') }}",
        columns: [
          //  { data: 'DT_RowIndex', name: 'DT_RowIndex'},
            { data: 'to_name',name:'to_name' },
            { data: '',name:'message' }, 
            { data: 'created_at',name:'created_at' },         
                
        ],
        "autoWidth": false,              
                'columnDefs': [
                    { // options
                        'targets': -1,
                        'defaultContent': '-',
                        'searchable': true,
                        'orderable': false,
                        'className': 'mailbox-date',
                        'render': function (data, type, row, meta){
                          return row.created_at;
                        }
                    },
                    { // options
                        'targets': -2,
                        'defaultContent': '-',
                        'searchable': true,
                        'orderable': false,
                        'className': 'w-300',
                        'render': function (data, type, row, meta){
                          return '<p class="mailbox-name mb-0 fs-16 fw-600">'+row.to_name+'</p>'+
                                 '<a class="mailbox-subject" href="?mid='+row.mid+'"><b>'+row.subject+'</b>'+
                                 ' - '+row.short_message+'</a>';
                        }
                    },

                    ]
      });
}
</script>
@endsection
