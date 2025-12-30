@extends('layouts.admin.app')
@section('title')
    | {{ $page_title }}
@endsection
@section('content')

        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="me-auto">
                    <h4 class="page-title">{{ $page_title }}</h4>
                    <div class="d-inline-block align-items-center">
                        <nav>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{url('admin/home')}}"><i class="mdi mdi-home-outline"></i></a></li>
                                <li class="breadcrumb-item active" aria-current="page">Smart Contract Feature</li>
                            </ol>
                        </nav>
                    </div>
                </div>
                
            </div>
        </div>

        <!-- Main content -->
        <section class="content">
          <div class="row">

            <div class="col-lg-12 col-12">
            <div class="box">
            <div class="box-header with-border">
              <h4 class="box-title">Smart Contract Feature</h4>
            </div>
            <!-- /.box-header -->
          
            </div>
            <!-- /.box -->      
        </div>  
        <form method="POST" action="{{route('smart_contract.update')}}" enctype="multipart/form-data" class="form">
                @csrf
              <div class="box-body">
                <h4 class="box-title text-info mb-0"><i class="ti-book me-15"></i>Smart Contract Feature Details</h4>
                <hr class="my-15">
                <div class="row">
                  <div class="col-md-6">
                  <div class="form-group">
                    <label class="form-label">Heading<span class="text-danger">*</span></label>
                   <input type="text" name="heading" title="heading  rquired" required="" class="form-control " placeholder="heading" value="{{$smart_contracts->heading}}"  />
                  </div>
                  </div>
                   <div class="col-md-6">
                  <div class="form-group">
                   
                 <label class="form-label"> Sub Heading <span class="text-danger">*</span></label>
                        <input type="text" name="sub_heading"  class="form-control " required title=" sub_heading required" placeholder="sub_heading" value="{{$smart_contracts->sub_heading}}"  />
                  </div>
                  </div>
                </div> 
                <div class="row">
                  <div class="col-md-6">
                  <div class="form-group">
                    <label class="form-label">Description<span class="text-danger">*</span></label>
                   <textarea type="text" name="description" title="Description  rquired" required="" class="form-control " placeholder="Description ">{{$smart_contracts->description}}</textarea> 
                  </div>
                  </div>
                  <div class="col-md-6">
                  <div class="form-group">
                    <label class="form-label">Descriptions<span class="text-danger">*</span></label>
                   <textarea type="text" name="descriptions" title="Descriptions  rquired" required="" class="form-control " placeholder="Descriptions ">{{$smart_contracts->descriptions}}</textarea> 
                  </div>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-6">
                  <div class="form-group">
                    <label class="form-label">Sub-Heading-1<span class="text-danger">*</span></label>
                   <input type="text" name="sub_heading_1" title="sub_heading_1  rquired" required="" class="form-control " placeholder="sub_heading_1" value="{{$smart_contracts->sub_heading_1}}"  />
                  </div>
                  </div>
                   <div class="col-md-6">
                  <div class="form-group">
                    <label class="form-label">Description-1<span class="text-danger">*</span></label>
                   <textarea type="text" name="description_1" title="Description  rquired" required="" class="form-control " placeholder="Description ">{{$smart_contracts->description_1}}</textarea> 
                  </div>
                  </div>
                </div> <div class="row">
                  <div class="col-md-6">
                  <div class="form-group">
                    <label class="form-label">Sub-Heading-2<span class="text-danger">*</span></label>
                   <input type="text" name="sub_heading_2" title="sub_heading_2  rquired" required="" class="form-control " placeholder="sub_heading_1" value="{{$smart_contracts->sub_heading_2}}"  />
                  </div>
                  </div>
                   <div class="col-md-6">
                  <div class="form-group">
                    <label class="form-label">Description-2<span class="text-danger">*</span></label>
                   <textarea type="text" name="description_2" title="Description  rquired" required="" class="form-control " placeholder="Description ">{{$smart_contracts->description_2}}</textarea> 
                  </div>
                  </div>
                </div>
                 <div class="row">
                  <div class="col-md-6">
                  <div class="form-group">
                    <label class="form-label">Sub-Heading-3<span class="text-danger">*</span></label>
                   <input type="text" name="sub_heading_3" title="sub_heading_1  rquired" required="" class="form-control " placeholder="sub_heading_1" value="{{$smart_contracts->sub_heading_3}}"  />
                  </div>
                  </div>
                   <div class="col-md-6">
                  <div class="form-group">
                    <label class="form-label">Description-3<span class="text-danger">*</span></label>
                   <textarea type="text" name="description_3" title="Description  rquired" required="" class="form-control " placeholder="Description ">{{$smart_contracts->description_3}}</textarea> 
                  </div>
                  </div>
                </div> 

            </div>
            <div class="box-footer text-center">
               
                <button type="updatee_submit" class="btn btn-primary btn4"  >
                  <i class="ti-save-alt"></i> update
                </button>
              </div>  
            </form>
            </div>
        </div>

            
          </div>       
           </section>
    

@endsection




