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
                                <li class="breadcrumb-item active" aria-current="page">Level Income</li>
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
                  <h3 class="box-title">Investment Report</h3> 
                  <h6 class="box-subtitle"></h6>

                </div>
                <!-- /.box-header -->
                <div class="box-body">

                  
                    <div class="table-responsive">
                      <table id="example" class="table table-bordered table-hover display nowrap margin-top-10 w-p100">
                        <thead>
                            <tr>      
                                <th>Username</th>                        
                                <th>Price </th>
                                <th>Daily Roi  </th>
                                <th>Activated On</th>
                                <th>Total Received ROI</th>      
                                <th>Total Pending ROI</th>
                            </tr>
                        </thead>
                             
                        <tbody>
                            @foreach($investment as $i)
                            <tr>
                                <td>
    <div>
        <strong class="text-dark">{{ $i->first_name }}</strong><br>
        <p class="text-muted">({{ $i->username }})</p>
    </div>
</td>

                                <td>{{general()->symbol}} {{$i->lend_amount}}</td>
                                <td>{{general()->symbol}}{{number_format($i->roi_amount,2)}}</td>
                                <td> {{$i->created_at}}</td>
                                <td>{{general()->symbol}}{{$i->received_amount}}</td>
                                <td> {{general()->symbol}}{{$i->capping - $i->received_amount}} </td>

                            </tr>
                            @endforeach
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
      


@endsection

@section('scripts')
<!-- <script type="text/javascript">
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
          ajax: "{{ url('admin/ajax-mile_stone') }}",
          columns: [
                 
             { data: 'trans_id',name:'transactions.trans_id' },
            //   { data: 'fullname',name:'users.username' },     
            //   { data: 'from_user',name:'users.username' }, 
              { data: 'amount',name:'incomes.amount' }, 
              { data: 'date',name:'created_at' },            
               
                        
          ]
      });
}

</script> -->
@endsection