@extends('layouts.user.app')
@section('title')
    | {{ $page_title }}
@endsection
@section('content')
        <section class="section">
          <ul class="breadcrumb breadcrumb-style ">
            <li class="breadcrumb-item">
              <h4 class="page-title m-b-0">{{ $page_title }}</h4>
            </li>
            <li class="breadcrumb-item">
              <a href="">
                <i data-feather="home"></i></a>
            </li>
          </ul>
          <div class="section-body">
            <div class="row">
              <div class="col-12">
                <div class="card">
                  <div class="card-header">
                    <h4>Global Pool Income</h4>
                    <div class="card-header-form">
                    </div>
                  </div>
                    <div class="card-body p-2">
                    <div class="table-responsive">
                      <table class="table table-bordered  table-striped1" id="dtable_1">
                       <thead>
                                <tr>
                                   {{-- <th>Transaction Id  </th>--}}
                                  <th>Pool </th>                             
                                    <th>Activated On </th>

                                    <th>Paid  </th>                                  
                                    <th>Status </th>
                                    <th>View Tree </th>

                                </tr>
                            </thead>
                            <tbody class="package_list">
                            </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>
@endsection
@section('scripts')
<script type="text/javascript">
load_ajax_data();

function load_ajax_data() {
    $('#dtable_1').DataTable({
        processing: true,
        serverSide: true,
        ordering: false,
        pageLength: 50,
        lengthChange: false,

        ajax: "{{ url('/ajax-roi-report') }}",

        columns: [
            { data: 'pool', name: 'pool' },
            { data: 'date', name: 'created_at' },
            { data: 'amount', name: 'amount' },
            { data: 'status', name: 'status' },
            { data: 'view_tree', name: 'view_tree' },

        ],
    });
}
</script>


@endsection
