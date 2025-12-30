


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

                   <div class="row">
                 
                <div class="col-md-12">                   
                <form  method="post" id="searchform">
                
                <div class="row">
                  <div class="col-md-3">
                     <div class="form-group ">
                      <label>User Id </label>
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
                                    <th>Transaction Id </th>
                                    <th>UserId </th>

                                   <th>Amount  </th>                                  
                                  <!-- <th>Pool </th>                              -->
                                    <th>Description </th> 
                                    <th>Date </th>
                                  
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

 function load_ajax_data(uname='',rows=50){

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
          ajax: "<?php echo e(url('admin/ajax-roi-bonus')); ?>?uname="+uname,
          columns: [
            
              { data: 'trans_id',name:'roi_transactions.trans_id' },
              { data: '',name:'users.username' },  
              { data: 'amount',name:'roi_transactions.amount' },   
              // { data: 'pool',name:'incomes.level' },   
              { data: 'description',name:'roi_transactions.description' },   

              { data: 'date',name:'roi_transactions.created_at' },             
          ],
          "autoWidth": false,              
                'columnDefs': [    
                     { 
                        'targets': -4,
                        'defaultContent': '-',
                        'searchable': true,
                        'orderable': false,                       
                        'className': 'w-150',
                        'render': function (data, type, row, meta){
                             return row.username +' (' +row.full_name+')';
                         
                        }
                    }, 
                    ]
      });
}

</script>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.admin.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/dsvinfos/public_html/the_era/resources/views/manage/admin/report/roi_report.blade.php ENDPATH**/ ?>