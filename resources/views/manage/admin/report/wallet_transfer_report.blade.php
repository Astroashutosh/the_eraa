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

                      <table id="dtable_1" class="table table-bordered table-hover display nowrap margin-top-10 w-p100">

                        <thead>

                            <tr>

                                <th>Transaction Id </th>

                                <th>Name </th>

                                <th>Amount  </th>
                                <th>Fee  </th>
                                <th>Total Amount  </th>

                                <th>Description </th>

                                <th>Created At </th>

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

          ajax: "{{ url('admin/ajax-wallet-transfer-report') }}",

          columns: [

              { data: 'trans_id',name:'wallet_transfer_log.trans_id' },

              { data: 'name',name:'users.username' },         

              { data: 'amount',name:'wallet_transfer_log.amount' },         

              { data: 'fee',name:'wallet_transfer_log.fee' },   

              { data: 'total_amount',name:'wallet_transfer_log.total_amount' },         

              { data: 'description',name:'wallet_transfer_log.description' },         

              { data: 'created_at',name:'created_at' },              

          ],

      });

}



</script>

@endsection