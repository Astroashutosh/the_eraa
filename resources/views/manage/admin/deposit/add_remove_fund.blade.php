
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
        <div class="col-lg-6 col-12">
            <div class="box">
            <div class="box-header with-border">
              <h4 class="box-title">Add Funds</h4>
            </div>
            <!-- /.box-header -->
            <form method="post" id="form"  enctype="multipart/form-data"  class="form">
              <div class="box-body">
              @csrf
                <div class="row">
                  <div class="col-md-12">
                  <div class="form-group">
                    <label class="form-label">Wallet</label>
                    <select class="form-select" name="wallet" required="Wallet selection required">
                    <option value="">Choose Wallet</option>
                    <option value="referral_wallet">Referral Wallet</option>
                    <option value="binary_wallet">Binary Wallet</option>
                    <option value="roi_wallet">ROI Wallet</option>
                    
                    </select>
                  </div>
                  </div>
                 
                </div>
                <div class="row">
                  <div class="col-md-12">
                  <div class="form-group">
                    <label class="form-label">UserId</label>
                    <input type="text" name="userid" id="userid"  class="form-control" required="UserId required" placeholder="Enter UserId">
                     <p class="ustatus" ></p>
                  </div>
                  </div>
                  
                </div>
                <div class="row">
                  <div class="col-md-12">
                  <div class="form-group">
                    <label class="form-label">Amount</label>
                    <input type="number" name="amount" required="Amount required" class="form-control" placeholder="Enter amount">
                     <input type="hidden" name="action" value="added"  >
                  </div>
                  </div>
                  
                </div>
                
                
               
              </div>
              <!-- /.box-body -->
              <div class="box-footer">
             <!--    <button type="button" class="btn btn-warning me-1">
                  <i class="ti-trash"></i> Cancel
                </button> -->
                <button type="submit" class="btn btn-primary btn4" id="formvalidate" data-form="form">
                  Submit
                </button>
              </div>  
            </form>
            </div>
            <!-- /.box -->      
        </div>  

        <div class="col-lg-6 col-12">
            <div class="box">
            <div class="box-header with-border">
              <h4 class="box-title">Remove Funds</h4>
            </div>
            <!-- /.box-header -->
            <form  method="post" id="form1"  enctype="multipart/form-data" class="form">
              <div class="box-body">
                  @csrf
                <div class="row">
                  <div class="col-md-12">
                  <div class="form-group">
                    <label class="form-label">Wallet</label>
                    <select class="form-select" name="wallet" required="Wallet selection required">
                    <option value="">Choose Wallet</option>
                    <option value="referral_wallet">Referral Wallet</option>
                    <option value="binary_wallet">Binary Wallet</option>
                    <option value="roi_wallet">ROI Wallet</option>
                    
                    </select>
                  </div>
                  </div>
                 
                </div>
                <div class="row">
                  <div class="col-md-12">
                  <div class="form-group">
                    <label class="form-label">UserId</label>
                    <input type="text" name="userid" id="userid1" class="form-control" required="UserId required" placeholder="Enter UserId">
                     <p class="ustatus1" ></p>
                  </div>
                  </div>
                  
                </div>
                <div class="row">
                  <div class="col-md-12">
                  <div class="form-group">
                    <label class="form-label">Amount</label>
                    <input type="number" name="amount" required="Amount required" class="form-control" placeholder="Enter amount">
                  </div>
                  </div>
                    <input type="hidden" name="action" value="substracted"  >
                </div>
               
              </div>
              <!-- /.box-body -->
              <div class="box-footer text-end">
                <!-- <button type="button" class="btn btn-warning me-1">
                  <i class="ti-trash"></i> Cancel
                </button> -->
                <button type="submit" class="btn btn-primary btn1" id="formvalidate" data-form="form1">
                 Submit
                </button>
              </div>  
            </form>
            </div>
            <!-- /.box -->      
        </div>

     
        

        
        </div>






         
        </section>
        <!-- /.content -->


      <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
  </div>
  <!-- /.modal --> 




@endsection
@section('scripts')
<script type="text/javascript">


  $(document).on('input','#userid',function() {
                var search_name = $('#userid').val();
                var token = $("meta[name='csrf-token']").attr("content");
                $.ajax({
                    type: "POST",
                    url:"{{route('get.user')}}",
                    data:{
                        'username': search_name ,
                        '_token' : token
                    },
                    success:function(data){
                        //console.log(data);
                        $(".ustatus").html(data);
                    }
                });
            });


  $(document).on('input','#userid1',function() {
                var search_name = $('#userid1').val();
                var token = $("meta[name='csrf-token']").attr("content");
                $.ajax({
                    type: "POST",
                    url:"{{route('get.user')}}",
                    data:{
                        'username': search_name ,
                        '_token' : token
                    },
                    success:function(data){
                        //console.log(data);
                        $(".ustatus1").html(data);
                    }
                });
            });



$("#form").submit(function(e)
    {    
      e.preventDefault();
        $elm=$(".btn4");
        $elm.hide();
        $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');
        $form=$(this);
        var formData = new FormData(this);
      
        $.ajax({
            method: 'POST',
            url: "{{route('transfer.fund')}}",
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



$("#form1").submit(function(e)
    {    
      e.preventDefault();
        $elm=$(".btn1");
        $elm.hide();
        $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');
        $form=$(this);
        var formData = new FormData(this);
      
        $.ajax({
            method: 'POST',
            url: "{{route('transfer.fund')}}",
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


  load_ajax_data();

 function load_ajax_data(){

 $('#dtable_1').DataTable({
          processing: true,
          serverSide: true,
          "ordering": false,
          "pageLength": 50,
          dom: 'Bfrtip',
          buttons: [
            'csv', 'excel', 'pdf'
          ],
          ajax: "{{ url('admin/ajax-admin-deposits') }}",
        columns: [
            
              { data: 'transaction_hash',name:'deposits.transaction_hash' }, 
              { data: 'user',name:'users.username' },
              { data: 'amount',name:'deposits.amount' },
                      
              { data: 'action',name:'deposits.action' },
              { data: 'created_at',name:'deposits.created_at' },
            
              ],
               "autoWidth": false,              
                'columnDefs': [
                    
                     
                    { 
                        'targets': -2,
                        'defaultContent': '-',
                        'searchable': true,
                        'orderable': false,                       
                        'className': '',
                        'render': function (data, type, row, meta){

                          if(row.action=='added')
                           {
                             return '<span class="badge badge-pill badge-success">Added</span>';
                           }
                           else{
                             return '<span class="badge badge-pill badge-danger">Substracted</span>';
                           }
                          
                          
                        }
                    },

          ]
      });
}

</script>
@endsection