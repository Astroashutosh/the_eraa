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
                                <li class="breadcrumb-item active" aria-current="page">Level Setting</li>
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
                  <h3 class="box-title">Level Commission</h3> 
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
                                    <th>Level </th>

                                   
                                    <th>Commission [%] </th>
                                     {{--<th>Required  Users </th>
                                     <th>Reward Name</th>
                                     <th>ROI Royalty Bonus [%] </th>
                                                            
                                        <th>Total Sales</th>                                
                                    
                                    <th>Rank </th>--}}
                                    <th>Action </th>
                                </tr>
                        </thead>
                        <tbody>
                                @if($levels->count()>0)
                                 @php
                                   $i=1;
                                 @endphp
                                @foreach($levels as $lvl)
                                 <tr>                                    
                                     <td>Level-{{$lvl->id}}</td>  
                                                                     
                                     <td>{{$lvl->commission}}</td>  
                                     {{--<td>
                                      @if($lvl->direct_referrals>0)
                                      {{$lvl->direct_referrals}}
                                      @else
                                       -
                                      @endif
                                    </td>
                                      <td>{{$lvl->roi_royalty_bonus}}</td>  
                                    
                                     <td>{{priceFormat($lvl->total_sale)}}</td>
                                     
                                       <td>{{$lvl->rank}}</td>    
                                     

                                     <td>
                                       
                                        {{($lvl->prize)}}
                                      
                                      </td>--}}
                                      <td>
                                          <a href="javascript:void(0)" class="badge badge-pill badge-success"  data-bs-toggle="modal" data-bs-target="#lvl_{{$lvl->id}}">update</a her="javascript:void(0)">
    <div id="lvl_{{$lvl->id}}" class="modal center-modals fade" tabindex="-1" role="dialog" aria-labelledby="comLabel" aria-hidden="true">
    <div class="modal-dialog">
         <form method="post" id="form"   action="{{route('update.commission', $lvl->id)}}" enctype="multipart/form-data" class="form6">     
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title" id="comLabel">Level - {{$lvl->id}} commission setting</h4>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
                @csrf
                  {{method_field('put')}}
              <div class="box-body">
                <div class="row">
                  <div class="col-md-12">
                    <label class="form-label">Commission [%]  <span class="text-danger">*</span></label>
                   <input type="text" name="commission" title="Commission" required="" class="form-control " placeholder="Commission" value="{{$lvl?$lvl->commission:''}}"  />
                  </div>

                  {{--
                  <div class="col-md-6"> 
                   <label class="form-label">Downline Members <span class="text-danger">*</span></label>
                        <input type="text" name="downline_users"  class="form-control " title="Downline Users" placeholder="Downline Users" value="{{$lvl?$lvl->direct_referrals:''}}"  />
                  </div>
                   
                  <div class="col-md-6">
                    <label class="form-label">ROI Royalty Bonus [%]  <span class="text-danger">*</span></label>
                   <input type="text" name="roi_royalty_bonus" title="ROI Royalty Bonus" required="" class="form-control " placeholder="ROI Royalty Bonus" value="{{$lvl?$lvl->roi_royalty_bonus:''}}"  />
                  </div>
                  
                </div>
                  <div class="row my-15">
                  <div class="col-md-6">
                      <div class="form-group">
                    <label class="form-label">Total Sale  <span class="text-danger">*</span></label>
                   <input type="text" name="total_sale" title="Total Sale" required="" class="form-control " placeholder="Total sale" value="{{$lvl?$lvl->total_sale:''}}"  />
                    </div>
                  </div>
                  <div class="col-md-6"> 
                    <div class="form-group">
                   <label class="form-label">Reward Amount <span class="text-danger">*</span></label>
                        <input type="text" name="reward_amount"  class="form-control "  title="Reward" placeholder="Reward" value="{{$lvl?$lvl->reward_amount:''}}"  />
                  </div>
                </div>
                </div>
                 <div class="row my-15">
                  <div class="col-md-12">
                      <div class="form-group">
                    <label class="form-label">Rank Name<span class="text-danger">*</span></label>
                   <input type="text" name="rank" title="Rank Name" required="" class="form-control " placeholder="Rank Name" value="{{$lvl?$lvl->rank:''}}"  />
                    </div>
                  </div>
                </div>
                

                 <div class="row my-15">
                  <div class="col-md-12">
                      <div class="form-group">
                    <label class="form-label">Reward Name<span class="text-danger">*</span></label>
                   <input type="text" name="prize" title="Reward Name" required="" class="form-control " placeholder="Reward Name" value="{{$lvl?$lvl->prize:''}}"  />
                    </div>
                  </div>
                </div>--}}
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