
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
                  <h3 class="box-title">{{$page_title}}</h3> 
                  <h6 class="box-subtitle"></h6>

                </div>
                <!-- /.box-header -->
                <div class="box-body">

                   <div class="row">
                 
                <div class="col-md-12">                   
                <form  method="post" id="searchform">
                
                <div class="row">
                  <!-- <div class="col-md-3">
                     <div class="form-group ">
                      <label>UserId </label>
                      <input type="text" class="form-control" name="userid" placeholder="Search by userId">
                       
                     </div>
                    
                  </div> -->

                  <div class="col-md-3">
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
                      <label>No. Of Rows </label>
                      <input type="number" class="form-control" name="rows" placeholder="No. of rows">
                      
                     </div>
                    
                  </div>

                  <div class="col-md-2">
                  <div class="form-group ">
                  <label>Order By</label>         
                     <select class="form-select form-control" name="order_by"  >
                       
                         
                         <option value="asc">Acending</option>
                         <option value="desc">Descending</option>
                        
                  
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

                   

                  </div>


                 </div>
                    <div class="table-responsive">
                      <table id="dtable_1" class="table table-bordered table-hover display nowrap margin-top-10 w-p100">
                        <thead>
                            <tr>
                              <th></th>
                              <th colspan="3">Wallet Amount</th>
                              <th colspan="3">Investments</th>
                              <th colspan="2">Withdrawals</th>
                            </tr>
                            <tr>
                                <th>Country</th>
                                <th>Referral </th>
                                <th>Binary </th>
                                <th>ROI </th>
                                <th>Total </th>
                                <th>Cash</th>
                                <th>Coin Payments</th>
                                <th>Withdrawals</th>
                                <th>Users</th>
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

         var limit=$('input[name=rows').val();
        var country=$('select[name=country').val();
      var order_by=$('select[name=order_by').val();

      load_ajax_data(country,limit,order_by);
      
       $(".submit-loading").remove();
                $elm.show();  


 });

 function load_ajax_data(country="",rows=100,order_by="asc"){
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
          ajax: "{{ url('admin/ajax-country-business-report')}}?country="+country+"&limit="+rows+"&order_by="+order_by,
          columns: [
             // { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false }, 
              { data: 'nicename',name:'nicename' },  
              { data: '',name:'nicename' },  
              { data: '',name:'nicename' },  
              { data: '',name:'nicename' },  
              { data: '',name:'nicename' },  
              { data: '',name:'nicename' },  
              { data: '',name:'nicename' },  
              { data: '',name:'nicename' },  
              { data: '',name:'nicename' },  
                   
                   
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
                          var resp="";
                            resp += '<br><span class="badge badge-pill badge-info">'+row.referral_wallet+'</span>';
                           return resp;
                        }
                    },
                    { 
                        'targets': -7,
                        'defaultContent': '-',
                        'searchable': true,
                        'orderable': false,                       
                        'className': '',
                        'render': function (data, type, row, meta){
                          var resp="";
                            resp += '<br><span class="badge badge-pill badge-primary">'+row.binary_wallet+'</span>';
                           return resp;
                        }
                    },
                    { 
                        'targets': -6,
                        'defaultContent': '-',
                        'searchable': true,
                        'orderable': false,                       
                        'className': '',
                        'render': function (data, type, row, meta){
                          var resp="";
                            resp += '<br><span class="badge badge-pill btn-warning">'+row.roi_wallet+'</span>';
                           return resp;
                        }
                    },
                    { 
                        'targets': -5,
                        'defaultContent': '-',
                        'searchable': true,
                        'orderable': false,                       
                        'className': '',
                        'render': function (data, type, row, meta){
                          var resp="";
                            resp += '<br><span class="badge badge-pill badge-success">'+row.total_payments+'</span>';
                           return resp;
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
                            resp += '<br><span class="badge badge-pill badge-primary">'+row.cash_payment+'</span>';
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
                            resp += '<br><span class="badge badge-pill badge-info">'+row.coin_payments+'</span>';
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
                            resp += '<br><span class="badge badge-pill badge-primary">'+row.withdrawals+'</span>';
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
                            resp += '<br><span class="badge badge-pill btn-warning">'+row.users+'</span>';
                           return resp;
                        }
                    },
                    
                   
                    ]
      });
}

</script>
@endsection