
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
                                <li class="breadcrumb-item active" aria-current="page">{{$page_title}}</li>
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
                  <h3 class="box-title">Reward Settings</h3> 
                  <h6 class="box-subtitle"></h6>

                </div>
                <!-- /.box-header -->
                <div class="box-body">
                  <div class="row">
                    <div class="col-12">
                       @if (session('error')) 
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif
                        @if (session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif

                       @if($errors->any())
                               
                        <div class="alert alert-danger alert-dismissible">
                          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button> 
                          <ul>
                          @foreach ($errors->all() as $err)
                                  
                             <li>{{$err}}.</li>
                          @endforeach
                         </ul>

                        </div>               
                          @endif
                                               
                    </div>
                  </div>
                    <div class="table-responsive">
                      <table id="example_no" class="table table-bordered table-hover display nowrap margin-top-10 w-p100">
                        <thead>
                             <tr>                                  
                                 
                                    <th>Sn.</th>
                                    <th>Master</th>
                                    <th>Personal PV</th>
                                    <th>Requirement on <br>Each Leg</th>
                                    <th>Group
									Maintenance/<br>
									Repurchase
									</th> 
                                    <th>Maintenance(Monthly) <br> of Own
									Account
									</th> 
									<th>Reward/Gift Name</th> 
									<th>Cash Incentive</th> 
                                    <th>Action </th>
                                </tr>
                        </thead>
                        <tbody>
                                @if($ranks->count()>0)
                                 @php
                                   $i=1;
                                 @endphp
                                @foreach($ranks as $key=>$lvl)
                                 <tr>                                    
                                          
                                    <td>{{$key+1}}.</td> 
                                    <td>{{$lvl->rank_name}}</td> 
                                    <td>{{number_format($lvl->personal_pv)}}</td>
                                      <td>
                                      	@if($lvl->id>1)
                                         {{$lvl->pre_rank}} - {{getRank($lvl->rank_id-1)}} 
                                        @else
                                         {{$lvl->pre_rank}}
                                        @endif
                                      	</td>  

                                    <td>{{$lvl->group_bv}}</td> 
                                    <td>{{$lvl->self_bv}}</td> 
                                    <td>{{$lvl->prize}}</td> 
                                    <td>{{$lvl->cash_incentive}}</td> 
                                    
                                  
                                      <td>

                                           <a href="{{url('admin/reward-update/'.$lvl->id)}}" class="badge badge-pill badge-success" >edit</a>
                                       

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







@section('scripts')

@include('manage.admin.scripts')

@endsection