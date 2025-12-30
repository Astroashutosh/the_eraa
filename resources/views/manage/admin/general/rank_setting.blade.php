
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
                  <h3 class="box-title">Maintenance Ranks Settings</h3> 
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
                                 
                                    <th>Sr. No.</th>
                                    <th>Rank Name</th>
                                    <th>Personal PV</th>
                                    <th>Required Rank</th>
                                    <th>Level Gap Bonus</th> 
                                    <th>Matching Bonus</th> 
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
                                        @if($lvl->pre_rank_id>0)
                                         {{$lvl->pre_rank_no}} - {{getRank($lvl->pre_rank_id)}} 
                                        @else
                                          -
                                        @endif
                                       
                                    </td>

                                    <td>{{$lvl->direct_bonus}}%</td> 
                                    <td>{{$lvl->level_bonus}}%</td> 
                                    
                                  
                                      <td>

                                           <a href="{{url('admin/rank-update/'.$lvl->id)}}" class="badge badge-pill badge-success" >edit</a>
                                       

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