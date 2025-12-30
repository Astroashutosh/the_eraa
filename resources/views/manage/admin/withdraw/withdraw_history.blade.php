@extends('layouts.admin.app')
@section('title')
    | {{ $page_title }}
@endsection
@section('content')
          <div class="page-heading">
                <h1>{{ $page_title }}</h1>
            </div>

            <div class="page-body">

            <div class="panel panel-default">
             <!--     <div class="panel-heading "><label>User List</label>
                
                </div> -->
              <div class="panel-body">
                  <div class="table-responsive">
                        <table class="table table-bordered table-hover js-exportable dataTable" >
                            <thead>
                                <tr>
                                 
                                <th>#</th>
                                <th>User</th>
                                <th>Amount</th>
                                <th>Comment</th>
                                <th>Requested Date</th>  
                                <th>Action</th>
                                   
                                </tr>
                            </thead>
                            <tbody class="package_list">
                                @if($trans->count()>0)
                                 @php
                                   $i=1;
                                 @endphp
                                @foreach($trans as $trs)
                                 <tr>
                                     <td>{{$trs->withdraw_id}}</td>
                                     <td>{{getUserFullName($trs->user_id)}} [{{getUserName($trs->user_id)}}]</td>
                                     <td>{{$trs->amount}}</td>
                                     <td>{{$trs->created_at}}</td>
                                    
                                    <td>
                                                 
                                        @if($trs->status == 3)
                                               <span class="btn btn-xs btn-danger">REJECTED</span>
                                        @elseif($trs->status == 1)
                                                 <span class="btn btn-xs btn-success" > PAID</span>
                                           
                                            @endif
                                   
                                 </tr>
                                @endforeach

                                @endif


                            </tbody>
                        </table>
                    </div>
               </div>
             </div>
            </div>

@endsection
