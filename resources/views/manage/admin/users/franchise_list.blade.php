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
                            <!--     <li class="breadcrumb-item" aria-current="page">Tables</li> -->
                                <li class="breadcrumb-item active" aria-current="page">Franchise List</li>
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
                  <h3 class="box-title">Franchise List</h3>
                  <h6 class="box-subtitle"></h6>
                </div>
                <!-- /.box-header -->
                <div class="box-body">
                   
                    <div class="table-responsive">
                       <table id="dtable_1" class="table table-bordered table-hover display nowrap margin-top-10 w-p100">
                        <thead>
                            <tr>
                                 <th>Sr. No. </th>
                                 <th>User  </th> 
                                 <th>Phone No. </th>
                                 <th>Store Address </th>  
                                 <th>Note </th>
                                 <th>Balance </th>
                                 <th>Status</th>
                                 <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                          
                          @foreach($franchi as $i=>$franch)
                          @php
                          $user=\App\Models\User::where('id',$franch->user_id)->first();
                          @endphp
                          <tr>
                         <td>{{$i+1}}</td>
                          <td>{{$user->first_name}} {{$user->last_name}}</td>
                          <td>{{$user->phone_no}}</td>
                          <td>{{$franch->store_address}}</td>
                          <td>{{$franch->notes}}</td>
                          <td>{{$franch->balance}}</td>
                          <td>
                            @if($franch->status=1)
                              Active
                            @else
                              Inactive
                            @endif
                           </td>
                            
                            <td><a href="{{url('admin/user/franchise-wallet/'.$franch->id)}}" class="btn btn-md btn-info">Action</a></td>
                          </tr>
                          @endforeach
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