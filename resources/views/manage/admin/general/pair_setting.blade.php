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
                  <h3 class="box-title">Pair Bonus Setting</h3> 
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
                             <th>SN. </th>    
                             <th>Group PV/Ranking </th>    
                              @foreach($pairs as $key=>$lvl)  
                                    <th>{{$lvl->matching_pv}} PV</th>
                              @endforeach
                             
                             <th>
                              <a href="javascript:void(0)" class="badge badge-pill badge-success"  data-bs-toggle="modal" data-bs-target="#pv_update">update</a>

                             </th> 
                             </tr>

                        </thead>
                        <tbody>
                                @if($packs->count()>0)
                                 @php
                                   $i=1;
                                 @endphp
                                @foreach($packs as $key=>$pack)
                                @php
                                   $bonuss=json_encode(["0","0","0","0","0","0","0","0"]);
                                   $pair=\DB::table('pairing_bonus')->where('package_id',$pack->id)->first();

                                   if(!empty($pair))
                                   {
                                    $bonuss=$pair->reward_bonus;
                                   }
                                @endphp
                                 <tr>  
                                     <td>{{$key+1}}.</td>  
                                     <td>{{$pack->title}}
                                      <br>
                                      <b>RM {{$pack->price}}</b>
                                     </td>  
                                      @foreach(json_decode($bonuss) as $k=>$per)
                                       <td> {{$per}}</td>
                                      @endforeach
                                     <td>                                          
                                      <a href="javascript:void(0)" class="badge badge-pill badge-success"  data-bs-toggle="modal" data-bs-target="#lvl_{{$pack->id}}">update</a>

     <div id="lvl_{{$pack->id}}" class="modal center-modals fade" tabindex="-1" role="dialog" aria-labelledby="comLabel" aria-hidden="true">
    <div class="modal-dialog">
         <form method="post" id="form"   action="{{route('update.pair.bonus', $pack->id)}}" enctype="multipart/form-data" class="form6">     
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title" id="comLabel">{{$pack->title}}  </h4>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        
        <div class="modal-body">
                @csrf
                  {{method_field('put')}}
              <div class="box-body">
                
                <div class="row">
                   @foreach(json_decode($bonuss) as $k=>$bonus)
                   
                   <div class="col-md-6"> 
                   <div class="form-group">
                   <label class="form-label">For {{$pairs[$k]->matching_pv}} PV<span class="text-danger">*</span></label>
                     <input type="text" name="bonus[]"  class="form-control "  placeholder="Bonus" value="{{$bonus}}" required="" title="Bonus required"  />
                      </div>  
                  </div>
                  @endforeach
                </div>  
            </div>

           

        </div>
        <div class="modal-footerd text-center mt-10 mb-10">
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


 <div id="pv_update" class="modal center-modals fade" tabindex="-1" role="dialog" aria-labelledby="comLabel" aria-hidden="true">
    <div class="modal-dialog">
         <form method="post" id="form"   action="{{route('update.pair.pvs',1)}}" enctype="multipart/form-data" class="form6">     
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title" id="comLabel">PV Update  </h4>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        
        <div class="modal-body">
                @csrf
                  {{method_field('put')}}
              <div class="box-body">
                
                <div class="row">
                   @foreach($pairs as $k=>$mp)
                   
                   <div class="col-md-6"> 
                   <div class="form-group">
                   <label class="form-label"> {{$mp->matching_pv}} PV<span class="text-danger">*</span></label>
                     <input type="text" name="pv_data[]"  class="form-control "  placeholder="PV" value="{{$mp->matching_pv}}" required="" title="PV required"  />
                      </div>  
                  </div>
                  @endforeach
                </div>  
            </div>

           

        </div>
        <div class="modal-footerd text-center mt-10 mb-10">
          <button type="submit" class="btn btn-success " >Update</button>
        </div>
 
      </div>
    </form>
      <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
  </div>
  <!-- /.modal --> 

@endsection
@section('scripts')
@include('manage.admin.scripts')
@endsection