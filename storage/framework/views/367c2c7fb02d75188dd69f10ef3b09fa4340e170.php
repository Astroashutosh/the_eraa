
<?php $__env->startSection('title'); ?>
    | <?php echo e($page_title); ?>

<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
<!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="me-auto">
                    <h4 class="page-title"><?php echo e($page_title); ?></h4>
                    <div class="d-inline-block align-items-center">
                        <nav>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="<?php echo e(url('admin/home')); ?>"><i class="mdi mdi-home-outline"></i></a></li>
                                <li class="breadcrumb-item active" aria-current="page">Withdraw</li>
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
                  <h3 class="box-title">Payout Logs</h3> 
                  <h6 class="box-subtitle"></h6>
                </div>
                <!-- /.box-header -->
                <div class="box-body">
                    <div class="row">
                <div class="col-md-12">                   
                <form  method="post" id="searchform">
                <div class="row">
                  <div class="col-md-3">
                     <div class="form-group ">
                      <label>UserId </label>
                      <input type="text" class="form-control" name="uname" placeholder="Enter UserId">
                     </div>
                  </div>
              <div class="col-md-2">
                     <div class="form-group ">
                      <label>No. Of Rows </label>
                      <input type="number" class="form-control" name="rows" placeholder="No. of rows">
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
                  </div>
                 </div>
                    <div class="table-responsive">
                      <table id="dtable_1" class="table table-bordered table-hover display nowrap margin-top-10 w-p100">
                          <thead>
                             <tr>
                                <th>Sr.No.</th>
                                <th>Date</th>
                                <th>User</th>
                                <!-- <th>Bank Details</th>
                                  <th>Gov Id</id>
                                  <th>Gov Front Image</id>
                                  <th>Gov Back Image</id> -->
                                <th>Amount</th>
                               
                                
                               <!--  <th>TDS</th>
                                <th>Charge</th>
                                <th>Send Amount</th> -->
                                <th>Status</th>
                                <th>View</th>
                                </tr>
                        </thead>
                        <tbody>


                             <?php $__currentLoopData = $trans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                               <tr>
                                <td> </td>
                                <td></td>
                                <td></td>
                                  <td></td>
                                    <td></td>
                                      <td></td>

                              </tr>
                              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>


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
<?php $__env->stopSection(); ?>
<?php $__env->startSection('scripts'); ?>


<script>
load_ajax_data();
$("#searchform").submit(function(e)
{    e.preventDefault();
        $elm=$(".btn4");
        $elm.hide();
        $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');
        var rows=$('input[name=rows').val();
        var uname=$('input[name=uname').val();
        load_ajax_data(uname,rows);
       $(".submit-loading").remove();
                $elm.show();  
 });
  function load_ajax_data(uname='',rows=50,status=1){
  $('#dtable_1').DataTable({
    processing: true,
          serverSide: true,
            destroy: true,
          "ordering": false,
          "pageLength": rows,
          "bFilter": false, 
          dom: 'Bfrtip',
          buttons: [
             'excel', 'pdf'
          ],
          ajax: "<?php echo e(url('admin/ajax/withdraw/requests')); ?>?uname="+uname+"&status="+status,
          columns: [
              { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },           
              { data: 'date',name:'withdraw_transactions.created_at' },  
              { data: '',name:'users.username' },  
              //{ data: 'country_name',name:'users.country' },       
              { data: 'total_amount',name:'withdraw_transactions.total_amount' },     
             // { data: 'tds',name:'withdraw_transactions.tds' },       
            //  { data: 'charge',name:'withdraw_transactions.charge' },       
            //  { data: 'amount',name:'withdraw_transactions.amount' },       
              { data: '',name:'withdraw_transactions.status' },       
              { data: '',name:'withdraw_transactions.status' },       
          ],
           "autoWidth": false,              
                'columnDefs': [

            

                     { // options
                        'targets': -4,
                        'defaultContent': '-',
                        'searchable': true,
                        'orderable': false,                       
                        'className': 'w-150',
                        'render': function (data, type, row, meta){
                           return '<p class="mb-0">'+
                                 '<a href="#"><strong>'+row.full_name+'</strong></a><br>'+
                                 '<small class="sidetitle">'+row.username+'</small><br>'+
                                  '<small class="sidetitle">'+row.email+'</small><br>'+
                                  '<small class="sidetitle">'+row.phone_no+'</small><br>'+
                              '</p>'
                        }
                    }, 
                    { 
                        'targets': -2,
                        'defaultContent': '-',
                        'searchable': true,
                        'orderable': false,                       
                        'className': '',
                        'render': function (data, type, row, meta){
                            var resp="";
                           if(row.status==1)
                           {
                             resp += '<span class="badge badge-pill badge-success">Paid</span>';
                           }
                           else if(row.status==0){
                              resp  += '<span class="badge badge-pill btn-warning">Pending</span>';
                           }else{
                             resp += '<span class="badge badge-pill badge-danger">Rejected</span>';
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
                            var resp="";
                             resp += '<a href="<?php echo e(url('admin/withdraw/details/')); ?>/'+row.id+'" class="badge badge-pill badge-info">View</a>';
                           return resp;
                        }
                    },  
                    ]
      });
}
</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\rehan\EMIRROI\resources\views/manage/admin/withdraw/view_log.blade.php ENDPATH**/ ?>