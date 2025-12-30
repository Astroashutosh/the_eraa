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
                  <h3 class="box-title">KYC Log</h3>
                  <h6 class="box-subtitle"></h6>
                </div>
                <!-- /.box-header -->
                <div class="box-body">
                    <div class="table-responsive">
                      <table id="example" class="table table-bordered table-hover display nowrap margin-top-10 w-p100">
                        <thead>
                            <tr>
                                 <th>User</th>
                                <th>DOB </th>
                                <th> Id No.</th>
                                <th>Id Document</th>
                                <!-- <th>Pan No.</th>
                                <th>Pan Photos</th> -->
                             
                                <th>Comment </th>
                                <th>Status </th>
                                <th>Date</th>
                               
                              
                            </tr>
                        </thead>
                        <tbody>
                             @if($users->count()>0)
                                 @php
                                   $i=1;
                                 @endphp
                                @foreach($users as $user)


                            <tr>
                               <td class="w-150">
                                        <p class="mb-0">
                                          <a href="#"><strong>{{$user->first_name.' '.$user->last_name}}</strong></a><br>
                                          <small class="sidetitle">{{$user->username}}</small><br>
                                          <small class="sidetitle">{{$user->email}}</small><br>
                                          
                                        </p>
                                       <!--   <p class="mb-0">{{$user->username}}</p>  -->
                                    </td>
                           
                                <td>{{$user->dob}}</td>

                                  <td>{{$user->adhaar_number}}</td>
                                
                                <td class="w-150">
                                  <a href="{{asset('public/uploads/doc/'.$user->adhaar_front)}}" target="_blank"><img src="{{asset('public/uploads/doc/'.$user->adhaar_front)}}" class="img-thumbnail" alt="..." style="width: 50px;margin-right: 5px;">

                                  </a> 
                                
                                {{--  <a href="{{asset('public/uploads/kyc_doc/'.$user->adhaar_back)}}" target="_blank"><img src="{{asset('public/uploads/kyc_doc/'.$user->adhaar_back)}}" class="img-thumbnail" alt="..." style="width: 50px;">

                                  </a> --}}
                                </td>


                                {{--
                                 <td>{{$user->pancard_number}}</td>

                                   <td >
                                  <a href="{{asset('public/uploads/kyc_doc/'.$user->pan_front)}}" target="_blank"><img src="{{asset('public/uploads/kyc_doc/'.$user->pan_front)}}" class="img-thumbnail" alt="..." style="width: 50px;margin-right: 5px;">

                                  </a> 
                                
                                  <a href="{{asset('public/uploads/kyc_doc/'.$user->pan_back)}}" target="_blank"><img src="{{asset('public/uploads/kyc_doc/'.$user->pan_back)}}" class="img-thumbnail" alt="..." style="width: 50px;">

                                  </a> 
                                </td>

                                --}}
                                <td class="w-150">{{$user->description}}</td>
                                <td>
                                    @if($user->status=='approve')
                                    <span class="badge badge-pill badge-success">Approved</span>
                                    @elseif($user->status=='reject')
                                    <span class="badge badge-pill badge-danger">Rejected</span>
                                    @else
                                    <span class="badge badge-pill badge-warning">Pending</span>
                                    @endif
                                </td>
                                <td>{{dateFormat($user->created_at)}}</td>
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

@endsection