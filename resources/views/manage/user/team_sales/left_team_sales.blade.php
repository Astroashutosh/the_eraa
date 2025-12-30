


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
                    <h4> {{ $page_title }}</h4>
                    <div class="card-header-form">
                        
                    </div>
                  </div>
                    <div class="card-body p-2">
                    <div class="table-responsive">
                       <table id="example" class="table table-bordered table-hover display nowrap margin-top-10 w-p100">
                        <thead>
                            <tr>
                                
                                <th>UserId  </th>
                                 <th>Full Name  </th>
                                <th>Amount </th>
                                <th>Self PV </th>                                
                                <th>Left Team PV </th>                                
                                <th>Right Team PV </th>                                
                                <th>Activation Date </th>
                            </tr>
                        </thead> 

                        <tbody class="package_list">
                              @if(!empty($uids[0]))
                               
                                @foreach($uids[0] as $uid)

                                 @php
                                  $invest=getInvestData($uid);
                                 @endphp
                                 <tr>

                                     <td>{{getUserName($uid)}}</td>
                                     <td>{{getUserFullName($uid)}}</td>
                                     
                                     <td>{{!empty($invest)?$invest->lend_amount:'0'}}</td>
                                     <td><b>{{!empty($invest)?$invest->pv:'0'}}</b></td>
                                     <td>{{getBinaryData($uid)->left_total_pv}}</td>
                                     <td>{{getBinaryData($uid)->right_total_pv}}</td>
                                     <td>{{!empty($invest)?$invest->created_at:'-'}}</td>


                                 </tr>
                                @endforeach

                                @endif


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
          dom: 'Bfrtip',
          buttons: [
             'excel', 'pdf'
          ],
          ajax: "{{ url('/ajax-binary-income-report') }}",
          columns: [
                            
              { data: 'amount',name:'incomes.amount' },         
              { data: 'left_business',name:'incomes.left_business' },         
              { data: 'right_business',name:'incomes.right_business' },
              { data: 'left_carry',name:'incomes.left_carry' },         
              { data: 'right_carry',name:'incomes.right_carry' },         
              { data: 'description',name:'incomes.description' },         
              { data: 'date',name:'incomes.created_at' },              
          ],
      });
}
</script>
@endsection
