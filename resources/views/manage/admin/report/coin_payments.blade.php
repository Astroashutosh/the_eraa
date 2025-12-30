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
                                <li class="breadcrumb-item active" aria-current="page">Investment</li>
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
                  <h3 class="box-title">Coin Payments</h3> 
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
                      <input type="text" class="form-control" name="userid" placeholder="Search by userId">
                       
                     </div>
                    
                  </div>

                 {{-- <div class="col-md-3">
                  <div class="form-group ">
                  <label>Country</label>         
                     <select class="form-select form-control select2" name="country"  >
                      <option value="">Select Country</option>
                       @foreach(getCountry() as $country)
                         <option value="{{$country->phonecode}}">{{$country->nicename}}</option>
                       @endforeach
                     </select>
                </div>  
              </div>
                

              <div class="col-md-2">
                  <div class="form-group ">
                  <label>User Status</label>         
                     <select class="form-select form-control" name="status"  >
                       
                         <option value="">All</option>
                         <option value="1">Active</option>
                         <option value="0">Inactive</option>
                         <option value="2">Blocked</option>
                         <option value="3">Suspended</option>
                  
                     </select>
                </div>  
              </div>--}}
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
                                  
                                  <th>Sr.No. </th>

                                  <th>User </th>
                                  <th>Country</th>
                                  <th> Package </th>
                                  <th> Txn_id</th>                      
                                  <th> Crypto </th>                                      
                                  <th> Need to Received </th>                                      
                                  <th> Status </th>
                                  <th> Status Url </th>
                                  <th> Date </th>
                                  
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

        var rows=$('input[name=rows').val();
        var uname=$('input[name=userid').val();
       // var package_id=$('select[name=package_id').val();
        //var status=$('select[name=status').val();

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
          ajax: "{{ url('admin/ajax-coin-payments')}}?uname="+uname,
          columns: [
              { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false }, 
              { data: '',name:'users.username' },  
              { data: 'country_name',name:'country_name' },
              { data: 'package_name',name:'lending_logs.package_name' },       
                     
              { data: 'txn_id',name:'cp_transactions.txn_id' },       
              { data: 'currency2',name:'cp_transactions.currency2' },
              { data: '',name:'cp_transactions.received_amount' },  
                { data: 'status_text',name:'cp_transactions.status_text' },          
              { data: '',name:'cp_transactions.status_url' },
              { data: 'date',name:'cp_transactions.created_at' },         
          ],
           "autoWidth": false,              
                'columnDefs': [
                   
                     { // options
                        'targets': -9,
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
                        'targets': -4,
                        'defaultContent': '-',
                        'searchable': true,
                        'orderable': false,                       
                        'className': '',
                        'render': function (data, type, row, meta){
                          var resp="";
                           
                             resp += row.received_amount;
                          
                              resp  += '<br>'+row.currency2;
                           
                           return resp;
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
                           
                            resp += '<br><a href="'+row.status_url+'" target="_blank" class="badge badge-pill badge-info">view url</a>';
                           
                           return resp;
                        }
                    },
                    
                   
                    ]
      });
}
</script>
@endsection