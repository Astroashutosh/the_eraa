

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
                                <li class="breadcrumb-item active" aria-current="page"><?php echo e($page_title); ?></li>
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
                  <h3 class="box-title"><?php echo e($page_title); ?></h3> 
                  <h6 class="box-subtitle"></h6>

                </div>
                <!-- /.box-header -->
                <div class="box-body">
                    <div class="table-responsive">
                      <table id="dtable_1" class="table table-bordered table-hover display nowrap margin-top-10 w-p100">
                        <thead>
                            <tr>
                                <th>User  </th>
                                <th>Amount {USD}  </th> 
                                <th>Transaction Hash  </th>
                                <th>Status</th>
                                <th>Requested Date </th>
                                <th>Action </th>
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

<?php $__env->stopSection(); ?>
<?php $__env->startSection('scripts'); ?>
<script type="text/javascript">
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
          ajax: "<?php echo e(url('admin/ajax-pending-deposits')); ?>",
        columns: [
            
              { data: 'user',name:'users.username' },
              { data: 'amount',name:'deposits.amount' },
              { data: '',name:'deposits.transaction_hash' },           
              { data: 'status',name:'deposits.status' },
              { data: 'created_at',name:'deposits.created_at' },
              { data: '',name:'users.email' },
              ],
               "autoWidth": false,              
                'columnDefs': [
                    { // options
                        'targets': -4,
                        'defaultContent': '-',
                        'searchable': true,
                        'orderable': false,
                       
                        'className': 'w-60',
                        'render': function (data, type, row, meta){
                          
                          return '<a  target="_blank" href="https://tronscan.io/#/transaction/'+row.transaction_hash+'">'+row.transaction_hash+'</a>';
                                  
                        }

                    },
                     
                    { 
                        'targets': -1,
                        'defaultContent': '-',
                        'searchable': true,
                        'orderable': false,                       
                        'className': '',
                        'render': function (data, type, row, meta){

                          if(row.status=='pending')
                                      {   

                           var  actions= '<div class="list-icons d-inline-flex">'+
                                
                                 '<div class="list-icons-item dropdown">'+
                                    '<a href="#" class="list-icons-item dropdown-toggle" data-bs-toggle="dropdown">Actions </a>'+
                                    '<div class="dropdown-menu dropdown-menu-end">'+

                                                                         
                                       ' <a href="javascript:void" class="dropdown-item approveRequest" data-id="'+row.id+'" data-hash="'+row.transaction_hash+'"  data-status="approved" data-title=" approve  this request"><i class="fa  fa-check"></i>Approve </a> '+ 

                                        ' <a href="javascript:void" class="dropdown-item approveRequest" data-id="'+row.id+'" data-hash="'+row.transaction_hash+'"  data-status="rejected" data-title=" cancel this request"><i class="fa  fa-close"></i>Reject</a> '+ 
                               
                                  '</div>'+
                                 '</div>'+
                              '</div>';
                             return actions;  
                               }
                          
                          
                        }
                    },

          ]
      });
}

</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/dsvinfos/public_html/the_era/resources/views/manage/admin/deposit/index.blade.php ENDPATH**/ ?>