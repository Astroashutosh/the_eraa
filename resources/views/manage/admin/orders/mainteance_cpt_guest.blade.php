@extends('layouts.admin.app')
@section('title')
    | {{ $page_title }}
@endsection
@section('content')
<!-- Content Header (Page header) -->
       
        <!-- Main content -->
        <section class="content">
          <div class="row">
            <div class="col-12">
              <div class="box">
                <div class="box-header with-border">
                  <h3 class="box-title">Guest Completed Orders ({{$orderCount}})</h3>
                  <h6 class="box-subtitle"></h6>
                </div>
                <!-- /.box-header -->
                <div class="box-body">
                   <div class="row">
                 
                  <div class="col-md-12">
                   
                  <form  method="post" id="searchform">
                
                <div class="row">
                    {{----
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

               <!-- <div class="col-md-3">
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
              </div>  -->
              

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

                   

                  </div>


                 </div>
                
                    <div class="table-responsive">
                      <table id="dtable_1" class="table table-bordered table-hover display nowrap margin-top-10 w-p100">
                        <thead>
                            <tr>
                                <th>Order Id </th>
                                <th>Gateway Order Id </th>
                                <th>User  </th>   
                                <th>Total Amount </th>                               
                                <!-- <th>Total PV </th>                                -->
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
          ajax: "{{ url('admin/ajax-complete-maintenance-guest')}}?uname="+uname+"&order_id="+order_id,
          columns: [
              //{ data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },           
              { data: 'order_number',name:'orders.order_number' },  
              { data: '',name:'orders.payment_id' },  
              { data: '',name:'users.username' },  
              { data: 'total_amount' ,name:'orders.total_amount'},       
              //{ data: 'total_pv' ,name:'orders.total_pv'}, 
              { data: 'payment_method' ,name:'orders.payment_method'},
              { data: '' ,name:'users.last_name'},
              { data: '' ,name:'users.first_name'},
              { data: 'date',name:'users.username' },                                 
              { data: '',name:'users.email' },       
          ],
           "autoWidth": false,              
                'columnDefs': [

                    { 
                        'targets': -8,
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
                        'targets': -7,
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

</script>

@endsection