@extends('layouts.admin.app')
@section('title')
    | {{ $page_title }}
@endsection
@section('content')
<style type="text/css" media="screen">
  .per_check,.grant_all {
    position: absolute;
    left: 63%!important;
    opacity: none!important;
}
/* The container */
.lbldiv {
  display: block;
  position: relative;
  padding-left: 35px;
  margin-bottom: 15px;
  cursor: pointer;
  font-size: 22px;
  -webkit-user-select: none;
  -moz-user-select: none;
  -ms-user-select: none;
  user-select: none;
}
/* Hide the browser's default checkbox */
.lbldiv input {
  position: absolute;
  opacity: 0;
  cursor: pointer;
  height: 0;
  width: 0;
}
/* Create a custom checkbox */
.checkmark {
  position: absolute;
  top: 0;
  left: 0;
  height: 20px;
  width: 20px;
  background-color: #eee;
}
/* On mouse-over, add a grey background color */
.lbldiv:hover input ~ .checkmark {
  background-color: #ccc;
}
/* When the checkbox is checked, add a blue background */
.lbldiv input:checked ~ .checkmark {
  background-color: #2196F3;
}
/* Create the checkmark/indicator (hidden when not checked) */
.checkmark:after {
  content: "";
  position: absolute;
  display: none;
}
/* Show the checkmark when checked */
.lbldiv input:checked ~ .checkmark:after {
  display: block;
}
/* Style the checkmark/indicator */
.lbldiv .checkmark:after {
  left: 9px;
  top: 5px;
  width: 5px;
  height: 10px;
  border: solid white;
  border-width: 0 3px 3px 0;
  -webkit-transform: rotate(45deg);
  -ms-transform: rotate(45deg);
  transform: rotate(45deg);
}
label.lbldiv.texttop {
    font-size: 16px!important;
    margin-bottom: -25px!important;
}
.table > tbody > tr > td, .table > tbody > tr > th {
    padding: 7px;
    vertical-align: middle;
}
</style>
<!-- Content Header (Page header) -->
       
        <!-- Main content -->
        <section class="content">
          <div class="row">
            <div class="col-12">
              <div class="box">
                <div class="box-header with-border"> 
                  <h3 class="box-title">Guest  Orders ({{$orderCount}})</h3>
                  <h6 class="box-subtitle"></h6>
                </div>
                <!-- /.box-header -->
                <div class="box-body">
                   <div class="row">
                 
                  <div class="col-md-12">
                   
                  <form  method="post" id="searchform">
                  

                
                <div class="row">
                    {{---
                  <div class="col-md-3">
                     <div class="form-group ">
                      <label>By userId </label>
                      <input type="text" class="form-control" name="uname" placeholder="Search by userId...">
                       
                     </div>
                    
                  </div>
                  ---}}
                  <div class="col-md-3">
                  <div class="form-group ">
                  <label>Order Id</label>         
                    <input type="text" class="form-control" name="order_id" placeholder="Search by Order Id"> 
                </div>  
              </div>

                <div class="col-md-3">
                  <div class="form-group ">
                  <label>Order Status</label>         
                     <select class="form-select form-control" name="status"  >
                       
                    <option class="text-muted" value="pending">Pending</option>
                    <option class="text-muted" value="packaging">Packaging</option>
                    <option class="text-muted" value="processing">Processing</option>
                    <option class="text-muted" value="on_the_way">On the Way</option>
                    <option class="text-muted" value="dispatched">Dispatched</option>
                    <option class="text-muted" value="delivered">Delivered</option>
                    <option class="text-muted" value="canceled">Canceled</option>
                       
                  
                     </select>
                </div>  
              </div> 
              

                <div class="col-md-2">
                  <div class="form-group ">
                       <label> &nbsp; </label>     
                    <div class="input-group">  
                   <button class="btn btn-primary btn-sm  btn4" type="submit" >Search</button>
                    </div>

                  </div>
                </div>

                </div> 
                    </form>

                    <!-- for check box -->
                   <div class="">
                        <h3 class="mt-3">Update Bulk Order</h3>
                        <form method="post" id="statusupdate" class="mt-3">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group ">
                                    <label>Order Status</label>         
                                    <select class="form-select form-control" id="status" name="status"  required>
                                    
                                    <option class="text-muted" value="pending">Pending</option>
                                    <option class="text-muted" value="packaging">Packaging</option>
                                    <option class="text-muted" value="processing">Processing</option>
                                    <option class="text-muted" value="on_the_way">On the Way</option>
                                    <option class="text-muted" value="dispatched">Dispatched</option>
                                    <option class="text-muted" value="delivered">Delivered</option>
                                    <option class="text-muted" value="completed">Completed</option>
                                    <option class="text-muted" value="canceled">Canceled</option>
                                    </select>
                                </div>  
                            </div>
                            <div class="col-md-3 " >
                                <label> Date </label>
                                <input type="date"  class="form-control" id="date" name="date" required>

                            </div> 
                            <div class="col-md-3 " style="margin-top:28px;">
                                <label> &nbsp;&nbsp; </label>
                                <button type="submit" class="btn btn-primary statusupdatebtn"  data-form="statusupdate">update</button>

                            </div>
                        </div>
                    </form>
                   </div>
                    <!--  -->

                   

                  </div>


                 </div>
                
                    <div class="table-responsive">
                      <table id="dtable_1" class="table table-bordered table-hover display nowrap margin-top-10 w-p100">
                        <thead>
                            <tr>
                                
                                <td align="center"> 
                                    <label class="lbldiv">
                                        <input type="checkbox" name="checkedall" id = "bump-offer" class="per_check checkbox" />
                                        <span class="checkmark"></span>
                                    </label>
                                </td>
                                <th>Order Id </th>
                                
                                <th>Gateway Order Id </th>
                                <th>User  </th>   
                                <th>Total Amount </th>                               
                                <th></th>
                                <th>Payment Method </th>  
                                <th>Payment Status</th>
                                <th>Order Status</th>
                                <th>Order Date   </th>
                                <th>Actions </th>
                            </tr>
                        </thead>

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


<script>
load_ajax_data();

$("#searchform").submit(function(e)
{    e.preventDefault();
        $elm=$(".btn4");
        $elm.hide();
        $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');

        var uname=$('input[name=uname').val();
        var order_id=$('input[name=order_id').val();
        var status=$('select[name=status').val();

        load_ajax_data(uname,order_id,status);
      
       $(".submit-loading").remove();
                $elm.show();  


 });
        
function load_ajax_data(uname='',order_id='',status=''){
  $('#dtable_1').DataTable({
         processing: true,
          serverSide: true,
            destroy: true,
          "ordering": false,
          "pageLength": 100,
          "bFilter": false, 
          dom: 'Bfrtip',
          buttons: [
             'excel', 'pdf'
          ],
          ajax: "{{ url('admin/ajax-guest-orders')}}?uname="+uname+"&order_id="+order_id+"&status="+status,
          columns: [
              //{ data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },           
              { data: '',name:'orders.order_number' },  
              { data: 'order_number',name:'orders.order_number' },  
              { data: '',name:'orders.payment_id' },  
              { data: '',name:'users.username' },  
              { data: 'total_amount' ,name:'orders.total_amount'},       
              { data: 'total_pv' ,name:'orders.total_pv'}, 
              { data: 'payment_method' ,name:'orders.payment_method'},
              { data: '' ,name:'users.last_name'},
              { data: '' ,name:'users.first_name'},
              { data: 'date',name:'users.username' },                                 
              { data: '',name:'users.email' },       
          ],
           "autoWidth": false,              
                'columnDefs': [

                    { 
                        'targets': -9,
                        'defaultContent': '-',
                        'searchable': true,
                        'orderable': false,                       
                        'className': '',
                        'render': function (data, type, row, meta){
                          
                        if(row.payment_id=='0')
                           {
                              return '-';
                           }else{
                              return row.payment_id;
                           }

                        }
                    },
                    
                     { // options
                        'targets': -8,
                        'defaultContent': '-',
                        'searchable': true,
                        'orderable': false,                       
                        'className': 'w-150',
                        'render': function (data, type, row, meta){
                           return '<p class="mb-0">'+
                                 '<a href="#"><strong>'+row.full_name+'</strong></a><br>'+
                                 '<small class="sidetitle">'+row.username+'</small><br>'+
                                 
                              '</p>'
                        }
                    },
                    
                    { 
                        'targets': -4,
                        'defaultContent': '-',
                        'searchable': true,
                        'orderable': false,                       
                        'className': '',
                        'render': function (data, type, row, meta){

                        var resp="";
                            var resp="";
                           if(row.payment_status=='pending')
                           {
                             resp += '<span class="badge badge-pill btn-warning">Pending</span>';
                           }
                           else if(row.payment_status=='completed'){
                            resp += '<span class="badge badge-pill badge-success">Success</span>';
                           }
                           else{
                             resp  += '<span class="badge badge-pill badge-danger">Failed</span>';
                           }
                            
                           return resp;
                        }
                    },
                   
                    { 
                        'targets': -3,
                        'defaultContent': '-',
                        'searchable': true,
                        'orderable': false,                       
                        'className': '',
                        'render': function (data, type, row, meta){
                           var resp="";
                        if(row.status=='pending')
                           {
                             resp += '<span class="badge badge-pill badge-warning">pending</span>';
                           }
                           else if(row.status=='canceled'){
                            resp += '<span class="badge badge-pill badge-danger">canceled</span>';
                           }
                           else{
                             resp  += '<span class="badge badge-pill badge-success">'+row.status+'</span>';
                           }
                            
                           return resp;
                        }
                    },
                    { 
                        'targets': -1,
                        'defaultContent': '-',
                        'searchable': true,
                        'orderable': false,                       
                        'className': '',
                        'render': function (data, type, row, meta){
                          
                        if(row.payment_status=='pending')
                           {
                        return '<a href="{{url('admin/order/guest-details')}}/'+row.id+'" class="btn btn-sm  btn-info">view </a>'+

                          '  <button type="button" class="approveBtn btn btn-sm btn-success" data-toggle="tooltip" data-status="completed" data-id="'+row.id+'" title="Mark as Paid"><i class="fa fa-check"></i></button>';
                           }else{
                              return '<a href="{{url('admin/order/guest-details')}}/'+row.id+'" class="btn btn-sm btn-info">view </a>';
                           }

                        }
                    },
                    //
                    // <label class="lbldiv">
                    //      <input type="checkbox" name="checked_id[]" class="per_check checkbox" value="{{--$pin->id--}}"/>
                    //       <span class="checkmark"></span>
                    // </label>
                    { // options
                        'targets': -11,
                        'defaultContent': '-',
                        'searchable': true,
                        'orderable': false,                       
                        'className': 'w-150',
                        'render': function (data, type, row, meta){
                           return '<label class="lbldiv">'+
                                 '<input type="checkbox" name="checked_id[]" value="'+row.id+'" class="per_check checkbox" >'+
                                 '<span class="checkmark"></span>'+
                              '</label>'
                        }
                    },


                    

                    
                    ]
      });
}




$(document).on('click', '.approveBtn', function(e)
{
     e.preventDefault();
     var status=$(this).attr('data-status');
     
      swal({
        title: 'Would you like to mark as paid this order ?',
        text: " ",
        type: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: ' Yes ',
        cancelButtonText: ' No ',
        confirmButtonClass: 'btn btn-success btn-md mybtn',
        cancelButtonClass: 'btn btn-primary btn-md mybtn',
        buttonsStyling: false,
        reverseButtons: true
    }).then((result) =>
    {
        if(result.value)
        {
        var _token = $("meta[name='csrf-token']").attr("content");
        var id=$(this).attr('data-id');
          $elm=$(this);
          $elm.hide();
          $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');        
           $.ajax({
            method:"POST",
            url:"{{route('order.mark.paid.guest')}}",
            data:{id:id,status:status,_token:_token},
            success:function(data)
            {
            $(".submit-loading").remove();
            $elm.show();
            var data = jQuery.parseJSON(data);
            if(data.valid == 1)
            {                            
             redirect_notify(data.msg,'Please wait while we redirect',window.location.reload(),"success");
            }
            else
            { 
              notify(data.msg, "info");
              return false;                    
            }
            }
        });
        }
    })
});

//checked btn start.
    $(document).on('click','#bump-offer',function ()
    {
        var check = $(this).is(":checked");
        if(check)
        {
            $(".checkbox").prop("checked", true);
        }
        else
        {
            $(".checkbox").prop("checked", false);
        }
    });

    


    //approve pin req
// $(document).on('click','.statusupdatebtn',function () {
    $("#statusupdate").submit(function(e)
    {    e.preventDefault();
            $elm=$(".statusupdatebtn");
            $elm.hide();
            $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');
            $form=$(this);
         
            var request = [];
            var status = $('#status').val();
            var date = $('#date').val();
            //alert(status)
    
            $.each($("input[name='checked_id[]']:checked"), function(){
                request.push($(this).val());
            });
            //alert(request.length);
        if(request.length > 0)
        {
              swal({
                title: 'Warning',
                text: " Are You Sure to Approve?",
                type: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: ' Yes ',
                cancelButtonText: ' No ',
                confirmButtonClass: 'btn btn-success btn-md mybtn',
                cancelButtonClass: 'btn btn-primary btn-md mybtn',
                buttonsStyling: false,
                reverseButtons: true
                }).then((result) => 
                {
                    if(result.value)
                    {
                        $elm=$(this);
                        var _token = $("meta[name='csrf-token']").attr("content");
                        $elm.hide();
                        $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');
                         $.ajax({
                                    type : 'POST',
                                    url : "{{route('order.status')}}", 
                                    data :  {
                                          ids : request,
                                          status : status,
                                          date : date,
                                         _token : _token,
                                    },
                                    success : function(data)
                                    {
                                        $(".submit-loading").remove();
                                        $elm.show();
                                        var data = jQuery.parseJSON(data);
                                        if(data.success)
                                        {
                                            redirect_notify(data.message," ","","success");
                                        }
                                        else
                                        {
                                            notify(data.message,"info");
                                            return false;
                                        }
                                        return false;
                                    }
                                });
                    }
                })
        }
        else
        {
           $(".submit-loading").remove();
           $elm.show();
            notify('Select Atleast One Request To Approve!',"error");                                
            return false;


        }
    });

//

</script>

@endsection