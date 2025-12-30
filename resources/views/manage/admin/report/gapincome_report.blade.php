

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
            <div class="col-12">

            
              <div class="box">
                <div class="box-header with-border">
                  <h3 class="box-title">Binary Report</h3> 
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
                      <table id="dtable_13" class="table table-bordered table-hover display nowrap margin-top-10 w-p100">
                        <thead>
                             <tr>
                                    <th>Date  </th>
                                    <th>User  </th>
                                    <th>Left PV  </th>      
                                    <th>Right PV </th>
                                    <th>Left Carryover </th>
                                    <th>Right Carryover </th>
                                    <th>Amount ({{general()->symbol}})</th>
                                   
                                  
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
    //console.log(uname);
 $('#dtable_13').DataTable({
          processing: true,
          serverSide: true,
          "ordering": false,
          "pageLength": rows,
          dom: 'Bfrtip',
          buttons: [
            'excel', 'pdf'
          ],
          ajax: "{{ url('admin/ajax-binary-bonus') }}?uname="+uname,
          columns: [
              { data: 'created_at',name:'incomes.created_at' },            
              { data: '',name:'users.username' },         
              { data: 'left_business',name:'incomes.left_business' }, 
              { data: 'right_business',name:'incomes.right_business' }, 
              { data: 'left_carry',name:'incomes.left_carry' }, 
              { data: 'right_carry',name:'incomes.right_carry' }, 
             // { data: 'matched_bv',name:'incomes.matched_bv' }, 
              { data: 'amount',name:'incomes.amount' }, 
              
            
                          
          ],
           "autoWidth": false,              
                'columnDefs': [
                   
                     { // options
                        'targets': -6,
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
                    ]

      });
}

</script>
@endsection

