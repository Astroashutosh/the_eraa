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
                    <h4> Binary Income</h4>
                    <div class="card-header-form">
                        
                    </div>
                  </div>
                    <div class="card-body p-2">
                    <div class="table-responsive">
                      <table id="dtable_1" class="table table-bordered table-hover display nowrap margin-top-10 w-p100">
                        <thead>
                            <tr>
                                
                                <th>Transaction Id  </th>
                                <th> Amount  </th>
                                 <th> Matching Business  </th>
                                <!--   <th>Left PV  </th>
                                <th>Right PV  </th>
                                <th>Matched PV  </th>
                                <th>Left Carryover  </th>
                                <th>Right Carryover  </th> -->
                                 <th>Description </th> 
                                <th>Date </th>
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
       "lengthChange": false,
          
          // dom: 'Bfrtip',
          // buttons: [
          //    'excel', 'pdf'
          // ],
          ajax: "{{ url('/ajax-binary-income-report') }}",
          columns: [
              { data: 'trans_id',name:'incomes.id' },              
              { data: 'amount',name:'incomes.amount' },         
              // { data: 'left_business',name:'incomes.left_business' },         
              // { data: 'right_business',name:'incomes.right_business' },
               { data: 'matched_bv',name:'incomes.matched_bv' },
              // { data: 'left_carry',name:'incomes.left_carry' },         
                        
              // { data: 'right_carry',name:'incomes.right_carry' },         
              { data: 'description',name:'incomes.description' },         
              { data: 'date',name:'incomes.created_at' },              
          ],
      });
}
</script>
@endsection

