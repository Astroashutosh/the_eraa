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

                    <div class="table-responsive">

                     <table class="table table-bordered  table-striped1" id="dtable_1">
                        <thead>
                         <tr>
                         <th>Transaction ID</th>
                         <th>To User</th>
                        <th>Transfer Amount({{general()->symbol}})</th>
                        <th> Charge({{general()->symbol}})</th>
                        <th>Final Amount({{general()->symbol}})</th>
                       
                         <th> Status </th>
                        <th>  Date </th>
                       
                       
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

            'csv', 'excel', 'pdf'

          ],

          ajax: "{{ url('admin/ajax-usdt-transfer-log') }}",

          columns: [
              { data: 'trans_id',name:'transfer_records.trans_id' },            

              { data: 'to_user_name',name:'users.username' },            

              { data: 'total_amount',name:'transfer_records.total_amount' },         

              { data: 'charge',name:'transfer_records.charge' },         

              { data: 'amount',name:'transfer_records.amount' },         

              { data: '',name:'transfer_records.charge' },         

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