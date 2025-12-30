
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
                                <li class="breadcrumb-item active" aria-current="page">Exchange</li>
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
                  <h3 class="box-title">Exchange Requests</h3> 
                  <h6 class="box-subtitle"></h6>

                </div>
                <!-- /.box-header -->
                <div class="box-body">
                    <div class="table-responsive">
                      <table id="example" class="table table-bordered table-hover display nowrap margin-top-10 w-p100">
                        <thead>
                             <tr>
                                   <th>Transaction ID</th>
                                <th>Name</th>
                                <th>Amount</th>
                                <th>Charge</th>
                                <th>Status</th>
                                <th>Requested Date</th>
                                <th>Action</th>
                                </tr>
                        </thead>
                        <tbody>
                                 @if($trans->count()>0)
                                 @php
                                   $i=1;
                                 @endphp
                                @foreach($trans as $trs)
                                 <tr>
                                     <td>{{$trs->trx}}</td>
                                     <td>{{getUserFullName($trs->user_id)}}</td>
                                     <td>{{priceFormat($trs->amount)}}</td>
                                     <td>{{priceFormat($trs->charge)}}</td>
                                   
                                    <td>
                                        @if($trs->status == 0)
                                            <span class="badge badge-pill badge-warning">Pending</span>
                                        @elseif($trs->status == 1)
                                            <span class="badge badge-pill badge-success" >Paid</span>
                                        @else
                                            <span class="badge badge-pill badge-danger">Refunded</span>
                                        @endif
                                    </td>
                                      <td>{{dateFormat($trs->created_at)}}</td>
                                    <td>
                                                 
                                        <a class="btn btn-sm btn-info" href="{{route('withdraw.detail.user', $trs->id)}}">Response </a>
                                         </td>
                                   
                                 </tr>
                                @endforeach

                                @endif

                                    
                              
                           
                            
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



