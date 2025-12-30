@extends('layouts.admin.app')
@section('title')
    | {{ $page_title }}
@endsection
@section('content')
<!-- Content Header (Page header) -->
       
        <!-- Main content -->
        <section class="content">
          <div class="row">
            <div class="col-12">
              <div class="box">
                <div class="box-header with-border">
                  <h3 class="box-title">Payment Gateway</h3> 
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
                      <table id="example_no" class="table table-bordered table-hover3 display nowrap margin-top-10 w-p100">
                        <thead>
                             <tr>                                  
                                    <th>Gateway</th>
                                    <th>Mode</th> 
                                    <th>Merchant Id </th>
                                     <th>Verify Key</th>
                                     <th>Secret Key </th>
                                    <th>Action </th>
                                </tr>
                        </thead>
                        <tbody>
                                @if($gateways->count()>0)
                                 @php
                                   $i=1;
                                 @endphp
                                @foreach($gateways as $gate)
                                 <tr>                                    
                                     
                                                                     
                                     <td>{{$gate->name}}</td>  
                                     <td>{{$gate->mode}}</td>  
                                     <td>{{$gate->val1}}</td>  
                                     <td>{{$gate->val2}}</td>  
                                     <td>{{$gate->val3}}</td>  
                                    
                                    
                                       
                                      
                                      <td>
                                          <a href="javascript:void(0)" class="badge badge-pill badge-success"  data-bs-toggle="modal" data-bs-target="#lvl_{{$gate->id}}">edit</a her="javascript:void(0)">
    <div id="lvl_{{$gate->id}}" class="modal center-modals fade" tabindex="-1" role="dialog" aria-labelledby="comLabel" aria-hidden="true">
    <div class="modal-dialog">
         <form method="post" id="form"   action="{{route('update.gateway', $gate->id)}}" enctype="multipart/form-data" class="form6">     
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title" id="comLabel">Update setting</h4>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
                @csrf
                  {{method_field('put')}}
              <div class="box-body">
                <div class="row">
                  <div class="col-md-6">
                     <div class="form-group">
                        <label class="form-label">Gateway <span class="text-danger"></span></label>
                        <input type="text" name="name" title="Gateway Name" required="" class="form-control " placeholder="Gateway Name" value="{{$gate?$gate->name:''}}"  readonly />
                     </div>
                  </div>

                  <div class="col-md-6">
                     <div class="form-group">
                        <label class="form-label">Payment Mode <span class="text-danger">*</span></label>
                        <input type="text" name="mode" title="Mode" required="" class="form-control " placeholder="Mode" value="{{$gate?$gate->mode:''}}"  />
                     </div>
                  </div>

                  
                 
                  
                </div>
                  <div class="row my-15">
                  <div class="col-md-12">
                      <div class="form-group">
                    <label class="form-label">Merchant Id  <span class="text-danger">*</span></label>
                   <input type="text" name="val1" title="Merchant Id" required="" class="form-control " placeholder="Merchant Id" value="{{$gate?$gate->val1:''}}"  />
                    </div>
                  </div>
                  <div class="col-md-12"> 
                    <div class="form-group">
                   <label class="form-label">Verify Key <span class="text-danger">*</span></label>
                        <input type="text" name="val2"  class="form-control "  title="Verify Key" placeholder="Verify Key" value="{{$gate?$gate->val2:''}}"  />
                  </div>
                </div>

                <div class="col-md-12"> 
                    <div class="form-group">
                   <label class="form-label">Secret Key  <span class="text-danger">*</span></label>
                        <input type="text" name="val3"  class="form-control "  title="Secret Key" placeholder="Secret Key" value="{{$gate?$gate->val3:''}}"  />
                  </div>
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