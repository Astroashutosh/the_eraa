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
                                <li class="breadcrumb-item active" aria-current="page">Packages List</li>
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
                  <div class='row'>

                  <div class='col-md-10'>
                  <h3 class="box-title"> Packages  </h3>
                  </div>
                  {{--
                  <div class='col-md-2'>
                <a  class='btn btn-primary' href='{{route("add.package")}}'>Add Package</a>
                  </div>
                  --}}
                  </div>

                   {{--<a href="{{route('add.package')}}" class="btn btn-sm btn-success pull-right " ><i class="fa fa-plus"></i> Add New Packages</a>--}}
                  <h6 class="box-subtitle"> </h6>

                </div>
                <!-- /.box-header -->
                <div class="box-body">
                    <div class="table-responsive">

                      
                    
                      <table id="example" class="table table-bordered table-hover display nowrap margin-top-10 w-p100">
                        <thead>
                             <tr>                                  
                                     <th>Packages </th>
                                     
                                     <th>Price ({{general()->symbol}})</th>  
                                       <th> Capping</th> 
                                    <th>Referral bonus</th> 
                                    <th>Level bonus</th>   
                                     <!-- <th>Pairing Bonus PV</th>   -->
                                     <!-- <th> Level gap bonus</th>  
                                     <th> Matching bonus</th>   -->
                                  
                                    <th>Status</th>                                
                                    <th>Actions </th>
                              </tr>
                        </thead>
                        <tbody>
                              @if($packages->count()>0)
                                 @php
                                   $i=1;
                                 @endphp
                                @foreach($packages as $pack)

                              
                                 <tr>
                                     
                                     <td class="w-150">
                                        <img src="{{asset('public/uploads/package/'.$pack->image)}}" style="width: 50px;">
                                        <br>
                                        {{$pack->title}}</td>    
                                        <td>{{general()->symbol}}{{($pack->price)}} </td>                              
                                   <td>
                                  {{general()->symbol}}{{$pack->capping}}
                                      </td>
                                    
                                     <td>{{general()->symbol}}{{$pack->referral_bonus}}</td>
                                      <td>{{general()->symbol}}{{$pack->level_bonus}}</td>
      
                                      <td>
                                          @if($pack->status==1)
                                          <span class="badge badge-pill badge-success">Enabled</span>
                                          @else
                                            <span class="badge badge-pill badge-danger">Disabled</span>
                                          @endif
                                      </td>
                                      <td class="text-center">
                                              <a href="{{url('admin/edit-package/'.$pack->id)}}" class="btn btn-primary btn-xs ">
                                             edit
                                         </a>
                                       
                                       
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

