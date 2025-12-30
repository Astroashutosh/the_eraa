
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
                    <h4> Direct Income</h4>
                    <div class="card-header-form">
                        
                    </div>
                  </div>
                    <div class="card-body p-2">
                    <div class="table-responsive">
                      <table class="table table-bordered  table-striped1" id="dtable_1">
                       <thead>
                                <tr>


                                    <th>Transaction ID </th>
                                    <th>Transaction Hash </th>

                                    <th>Amount</th>
                                    <th>From UserId  </th>
                                    <!--<th>From Address  </th>-->
                               
                                    <th>Date</th>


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
 function load_ajax_data(){
 $('#dtable_1').DataTable({
          processing: true,
          serverSide: true,
          "ordering": false,
          "pageLength": 50,
           "lengthChange": false,
          // dom: 'Bfrtip',
          // buttons: [
          //    'excel', 'pdf'
          // ],
          ajax: "{{ url('/ajax-referral-income') }}",
          columns: [
              //{ data: 'DT_RowIndex', name: 'DT_RowIndex'},
             { data: 'transaction_id',name:'transaction_id' }, 
{
    data: 'transaction_hash',
    name: 'transaction_hash',
    render: function(data, type, row) {

        // If hash missing or null
        if (!data) {
            return `<span class="text-muted">N/A</span>`;
        }

        // Safe short version
        let shortHash = data.substring(0, 6) + '...' + data.substring(data.length - 6);

        // Full link + short text
        return `<a href="${window.trx_hash_url}${data}" target="_blank">${shortHash}</a>`;
    }
},


              { data: 'amount',name:'incomes.amount' },         
              { data: 'from_username',name:'users.username' },         
            //  { data: 'from_name',name:'users.username' },         
              { data: 'date',name:'incomes.created_at' },              
          ],
      });
}
</script>
@endsection



