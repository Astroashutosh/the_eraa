@extends('layouts.user.app')
@section('title')
    | {{ $page_title }}
@endsection
@section('content')
             <section class="section">
          <ul class="breadcrumb breadcrumb-style ">
            <li class="breadcrumb-item">
              <h4 class="page-title m-b-0">{{ $page_title }}</h4>
            </li>
          
            <li class="breadcrumb-item">
              <a href="">
                <i data-feather="home"></i></a>
            </li>
           
          </ul>
          <div class="section-body">
            
            <div class="row">
              <div class="col-12">
                <div class="card">
                  <div class="card-header">
                    <h4>Tokens Transfer Log</h4>
                    <div class="card-header-form">
                         <a href="javascript:void(0)" class="btn btn-xs btn-primary pull-right tn" data-bs-toggle="modal" data-bs-target="#trModel"><i class="fa fa-plus"></i> Add New Request</a>
                   
                    </div>
                  </div>
                  <div class="card-body p-2">
                    <div class="table-responsive1">
                      <table class="table table-bordered  table-striped1" id="dtable_1">
                        <thead>
                         <tr>
                         <th>Transaction ID</th>
                         <th>To User</th>
                        <th>Transferred Tokens</th>
                        <th>Received  Tokens</th>
                         <th> Status </th>
                        <th>  Date </th>
                       
                       
                        </tr>
                      </thead>
                     
                         
                      </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>
           
          </div>
        </section>

          <div class="modal fade" id="trModel" tabindex="-1" role="dialog">
          <div class="modal-dialog" role="document">
            <div class="modal-content">
              <div class="modal-header  border-bottom">
                <h5 class="modal-title">Asha Token Transfer</h5>
              </div>
              <div class="modal-body">
                <form id="transferForm" method="post"   enctype="multipart/form-data">
                  @csrf
                  <div class="form-group text-center">
                    <label>Current Token  Balance: <b>{{$userWallet->tokens}}</b></label><br>
                   
                   </div>

                    <div class="row">
                    <div class="col-sm-12">
                      <div class="form-group">                   
                         <label>To Username:</label>
                       <input id="username" name="username" class="form-control" placeholder="To username" required="" title="Username is required" >
                    <p class="ustatus text-info"></p>
                      </div>
                      
                    </div>
                  </div>  

                  <div class="row">
                    <div class="col-sm-12">
                      <div class="form-group">                   
                           <label>Token:</label>
                     <input id="pay_amount" name="amount" type="number" class="form-control" placeholder="Enter Token" required="" title="Token is required" >
                 
                      </div>
                      
                    </div>
                  </div>
                   
               
                    <div class="row">
                    <div class="col-sm-6">
                      <div class="form-group">                   
                         <label>Transferred Fee:</label>
                           <input id="fee" name="fee" class="form-control" placeholder="Transfer Fee" value="0" required="" readonly="">
                      </div>
                      
                    </div>

                     <div class="col-sm-6">
                      <div class="form-group">                   
                        <label>Final Token:</label>
                       <input id="final_amount" name="final_amount" class="form-control" value="0"  placeholder="Final Token" required="" readonly="" >
                      
                      </div>
                      
                    </div>
                          <p class="pstatus text-info"></p>
                  </div> 

                    <div class="form-group">
                   
                    <label class="text-danger">                    
                      <b>Note:</b>
          Minimum transfer token should be {{general()->min_token_transfer}} and max    {{general()->max_token_transfer}}<br>
                Transfer charge should be {{general()->token_transfer_fee}}% 
           
                    </label>
                  </div>
                
                 
                 
                  <div class="modal-footer">
                    <button type="submit" class="btn btn-info btn_action"  id="formvalidate" data-form="transferForm">Submit</button>
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
@endsection
@section('scripts')
<script type="text/javascript">
   

         
            $(document).on('input','#username',function() {
                var search_name = $('#username').val();
                var token = "{{csrf_token()}}";
                $.ajax({
                    type: "POST",
                    url:"{{route('get.user')}}",
                    data:{
                        'name': search_name ,
                        '_token' : token
                    },
                    success:function(data){
                        //console.log(data);
                        $(".ustatus").html(data);
                    }
                });
            });


            $(document).on('keyup','#pay_amount',function() {
                var inputAmount = parseFloat($('#pay_amount').val());
                var token = "{{csrf_token()}}";

                $.ajax({
                    type: "POST",
                    url:"{{route('get.token.charge')}}",
                    data:{
                        'inputAmount': inputAmount ,
                        '_token' : token
                    },
                    success:function(data){
                          resp=JSON.parse(data);
                        $(".pstatus").html(resp.html);
                        $("#final_amount").val(resp.final_amount);
                        $("#fee").val(resp.charge);

                    }
                });

               
            });

              $('#pay_amount').keyup(function(event){
                    var regex = /[0-9]|\./;
                    var text = $('#pay_amount').val();

                    if( !(regex.test(text))) {
                        $(".pstatus").html("<span style='color: red'>Invalid Amount</span>");
                    }
                });

     



   $("#transferForm").submit(function(e)
    {    e.preventDefault();
        $elm=$(".btn_action");
        $elm.hide();
        $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');
        $form=$(this);
        var formData = new FormData(this);
      
        $.ajax({
            method: 'POST',
            url: "{{route('transfer.token')}}",
            data:formData,
            cache:false,
            contentType: false,
            processData: false,
            success: function(resp) {
                resp=JSON.parse(resp);
                if(resp.valid==1){
                    redirect_notify(resp.msg,"Please wait a moment..",resp.url,"success");
                 }
                  else if(resp.valid=='auth'){
                    $("#trModel").modal('hide');
                    $("#vModel").modal('show');
                      //window.location.href=resp.url;
                 }
                 else{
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



<script type="text/javascript">
  load_ajax_data();
 function load_ajax_data(){

 $('#dtable_1').DataTable({
          processing: true,
          serverSide: true,
          "ordering": false,
          "pageLength": 50,
       "lengthChange": false,
          
          // dom: 'Bfrtip',
          // buttons: [
          //   'csv', 'excel', 'pdf'
          // ],
          ajax: "{{ url('ajax-token-transfer-log') }}",
          columns: [
              { data: 'trans_id',name:'transfer_records.trans_id' },            
              { data: 'to_user_name',name:'users.username' }, 
              { data: 'total_amount',name:'transfer_records.total_amount' },         
              { data: 'amount',name:'transfer_records.amount' },         
              { data: '',name:'transfer_records.amount' },         
              { data: 'created_at',name:'transfer_records.created_at' },              
          ],
           "autoWidth": false,              
                'columnDefs': [
                    { 
                        'targets': -2,
                        'defaultContent': '-',
                        'searchable': true,
                        'orderable': false,
                        'className': 'w-60',
                        'render': function (data, type, row, meta){
                          return '<span class="badge badge-success">  Success </span>';
                        }
                    }]
      });
}

</script>

@endsection
