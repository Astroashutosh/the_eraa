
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
                  <h3 class="box-title">Add/Remove Fund History</h3> 
                  
                  <h6 class="box-subtitle"></h6>

                </div>
                <!-- /.box-header -->
                <div class="box-body">
                    <div class="table-responsive">
                      <table id="dtable_1" class="table table-bordered table-hover display nowrap margin-top-10 w-p100">
                        <thead>
                            <tr>
                                <th>TransactionId  </th>
                                <th>User  </th>
                                <th>Amount {$}  </th> 
                                <th>Wallet</th>
                                <th>Action</th>
                                <th>Datetime </th>
                              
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
 function load_ajax_data(){

 $('#dtable_1').DataTable({
          processing: true,
          serverSide: true,
          "ordering": false,
          "pageLength": 50,
          dom: 'Bfrtip',
          buttons: [
            'excel', 'pdf'
          ],
          ajax: "{{ url('admin/ajax-admin-deposits') }}",
        columns: [
            
              { data: 'transaction_hash',name:'deposits.transaction_hash' }, 
              { data: 'user',name:'users.username' },
              { data: 'amount',name:'deposits.amount' },
              { data: 'wallet',name:'deposits.wallet' },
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