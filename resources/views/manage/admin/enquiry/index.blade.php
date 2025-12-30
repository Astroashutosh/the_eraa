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
                                <li class="breadcrumb-item active" aria-current="page">Report</li>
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
                  <h3 class="box-title">Enquiry List</h3> 
                  <h6 class="box-subtitle"></h6>
                </div>
                <!-- /.box-header -->
                <div class="box-body">
                    <div class="table-responsive">
                      <table id="dtable_1" class="table table-bordered table-hover display nowrap margin-top-10 w-p100">
                        <thead>
                             <tr>
                                   
                                    <th># </th>
                                    <th>Name </th>
                                    <th>Phone  </th>
                                    <th>Email </th>
                                    <th>Created date </th>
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
        ajax: "{{ url('admin/get-enquiry-list') }}",
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex'},
            { data: 'name',name:'name' },
            { data: 'phone',name:'phone' },            
            { data: 'email',name:'email' },         
            { data: 'created_at',name:'created_at' },         
            { data: '',name:'created_at' },         
        ],
        "autoWidth": false,              
                'columnDefs': [
                    { // options
                        'targets': -1,
                        'defaultContent': '-',
                        'searchable': true,
                        'orderable': false,
                        'className': 'w-60',
                        'render': function (data, type, row, meta){
                          return '<a class="btn btn-xs btn-info" href="{{url('admin/view-message/')}}/'+row.id+'"> view message</a>';
                        }
                    },

                    ]
      });
}
</script>
@endsection
