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
                    <h4> Leadership Bonus</h4>
                    <div class="card-header-form">
                    </div>
                  </div>
                    <div class="card-body p-2">
                      <table id="dtable_1" class="table table-bordered table-hover display nowrap margin-top-10 w-p100">
                        <thead>
                            <tr>
                                 <th>Date </th>
                                <th>Reward Rank </th>
                                <th>Leadership Reward</th>
                                <th>Description </th>
                                
                               
                            </tr>
                        </thead>     
                        @foreach ($report as $r)
                        <tr>

                         <td> {{$r->created_at}}</td>
                         <td> {{\App\Models\RoyaltyPlan::find($r->level)->rank}}</td>
                         <td> {{general()->symbol}}{{$r->amount}}</td>
                         <td> {{$r->description}}</td>
                        </tr>      
                        @endforeach      
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>
@endsection
@section('scripts')
<script type="text/javascript">
  //  load_ajax_data();
//  function load_ajax_data(){
//  $('#dtable_1').DataTable({
//           processing: false,
//           serverSide: true,
//           "ordering": false,
//           "pageLength": 50,
//           dom: 'Bfrtip',
//           buttons: [
//              'excel', 'pdf'
//           ],
//           ajax: "{{ url('/ajax-reward-report') }}",
//           columns: [
//               //{ data: 'DT_RowIndex',name:'id' },         
//               { data: 'trans_id',name:'transactions.trans_id' },         
//               { data: 'reward_name',name:'leadership_rewards.reward_name' },  
//               { data: 'reward_title',name:'leadership_rewards.reward_title' },         
//               { data: 'cash_incentive',name:'leadership_rewards.cash_incentive' },         
//               { data: 'created_at',name:'leadership_rewards.created_at' },              
//           ],
//       });
// }
</script>
@endsection
