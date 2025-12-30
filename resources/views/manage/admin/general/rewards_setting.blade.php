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
                                <li class="breadcrumb-item active" aria-current="page">Leadership Reward Program</li>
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
                  <h3 class="box-title">Leadership Reward Program</h3> 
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
                                    <th>Sr.no.</th>

                                    <th>Business Volume</th>
                                   
                                    <th>LDP Reward</th>
                                     <th>Rank</th>
                                    <th>Action </th>
                                </tr>
                        </thead>
                        <tbody>
                                @if($rewards_setting->count()>0)
                                 @php
                                   $i=1;
                                 @endphp
                                @foreach($rewards_setting as $reward)
                                 <tr>                                    
                                     <td>{{$i++}}</td>  
                                                                     
                                     <td>{{general()->symbol}}{{$reward->business}}</td>  
                                    
                                     <td>{{general()->symbol}}{{$reward->one_time_royalty}}</td>
                                     <td>{{$reward->rank}}</td>
                                   
                                      <td>
                                          <a href="javascript:void(0)" class="badge badge-pill badge-success"  data-bs-toggle="modal" data-bs-target="#reward_{{$reward->id}}">Edit</a her="javascript:void(0)">
    <div id="reward_{{$reward->id}}" class="modal center-modals fade" tabindex="-1" role="dialog" aria-labelledby="comLabel" aria-hidden="true">
    <div class="modal-dialog">
         <form method="post" id="form"   action="{{route('update_rewards_setting', $reward->id)}}" enctype="multipart/form-data" class="form6">     
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title" id="comLabel">Update Reward Setting </h4>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
                @csrf
                  {{method_field('put')}}
              <div class="box-body">
                <div class="row">
                  <div class="col-md-4">
                    <label class="form-label">Business Volume<span class="text-danger">*</span></label>
                   <input type="text" name="business" title="Business Volume" required="" class="form-control " placeholder="Business Volume" value="{{$reward?$reward->business:''}}"  />
                  </div>

                
                  <div class="col-md-4"> 
                   <label class="form-label">LDP Reward<span class="text-danger">*</span></label>
                        <input type="text" name="one_time_royalty"  class="form-control " title="Profits" placeholder="0" value="{{$reward?$reward->one_time_royalty:''}}"  />
                  </div>
                           
                    <div class="col-md-4"> 
                   <label class="form-label">Rank<span class="text-danger">*</span></label>
                        <input type="text" name="rank"  class="form-control " title="Rank" placeholder="Rank" value="{{$reward?$reward->rank:''}}"  />
                  </div>

                </div>
                
              </div>
        </div>
        <div class="modal-footer text-center">
          <button type="submit" class="btn btn-success " >Update</button>
        </div>
      </div>
    </form>
      <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
  </div>
  <!-- /.modal --> 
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