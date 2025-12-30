@extends('layouts.admin.app')
@section('title')
    | {{ $page_title }}
@endsection
@section('content')


        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="me-auto">
                    <h4 class="page-title">{{ $page_title }}</h4>
                    <div class="d-inline-block align-items-center">
                        <nav>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{url('admin/home')}}"><i class="mdi mdi-home-outline"></i></a></li>
                                <li class="breadcrumb-item active" aria-current="page">
                                {{ $page_title }}</li>
                            </ol>
                        </nav>
                    </div>
                </div>
                
            </div>
        </div>
   
        <section class="content">
          <div class="section-body">
            
            <div class="row">
              <div class="col-12">
                <div class="box">
                  <div class="box-header with-border">
                    <h3 class="box-title"> {{ $page_title }}</h3>
                     <h6 class="box-subtitle"></h6>
                  </div>
                    <div class="box-body p-2">
                    <div class="table-responsive">
                      <table id="dtable_1" class="table table-bordered table-hover display nowrap margin-top-10 w-p100">
                        <thead>
                            <tr>
                                <th>Transaction Id  </th>
                                <th>User  </th>
                                <th>Reward Rank </th>
                                <th>Rewards </th>
                                <th>Cash Incentive </th>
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
          dom: 'Bfrtip',
          buttons: [
             'excel', 'pdf'
          ],
          ajax: "{{ url('admin/ajax-mastership-bonus-bonus') }}",
          columns: [
                    
              { data: 'trans_id',name:'transactions.trans_id' },
              { data: 'full_name',name:'users.username' },           
              { data: 'reward_name',name:'leadership_rewards.reward_name' },  
              { data: 'reward_title',name:'leadership_rewards.reward_title' },         
              { data: 'cash_incentive',name:'leadership_rewards.cash_incentive' },         
              { data: 'created_at',name:'leadership_rewards.created_at' },               
          ],
      });
}
</script>
@endsection
