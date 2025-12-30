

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
                    <h4>Rank Reward</h4>
                    <div class="card-header-form">
                        
                    </div>
                  </div>
                     <div class="card-body p-2">
                    <div class="table-responsive">
                      <table class="table table-bordered  table-striped1" id="dtable_1">
                       <thead>
                                <tr>
                                    <th>Transaction Id  </th>
                                    <th>Amount($)  </th>
                                                               
                                    <th>Description </th>
                                 
                                    <th>Created At </th>


                                </tr>
                            </thead>
                         
                      
                         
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
          dom: 'Bfrtip',
          buttons: [
            'csv', 'excel', 'pdf'
          ],
          ajax: "{{ url('/ajax-rank-reward') }}",
          columns: [
              { data: 'trans_id',name:'transactions.trans_id' },
                 
              { data: 'amount',name:'transactions.amount' },         
              { data: 'description',name:'transactions.description' },         
              { data: 'date',name:'transactions.created_at' },              
          ],
      });
}
</script>
@endsection


