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
                                <li class="breadcrumb-item active" aria-current="page">Trading Details</li>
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
              <h4 class="box-title">Trading Details</h4>
            </div>
            <!-- /.box-header -->
          
            </div>
            <!-- /.box -->      
        </div>  
        <form method="POST" action="{{route('trading.update')}}" enctype="multipart/form-data" class="form">
                @csrf
              <div class="box-body">
                <h4 class="box-title text-info mb-0"><i class="ti-book me-15"></i>Trading Details </h4>
                <hr class="my-15">
                <div class="row">
                  <div class="col-md-6">
                  <div class="form-group">
                    <label class="form-label">Heading<span class="text-danger">*</span></label>
                   <input type="text" name="heading" title="heading  rquired" required="" class="form-control " placeholder="heading" value="{{$tradings->heading}}"  />
                  </div>
                  </div>
                   <div class="col-md-6">
                  <div class="form-group">
                    <label class="form-label">Description<span class="text-danger">*</span></label>
                   <textarea type="text" name="description" title="Description  rquired" required="" class="form-control " placeholder="Description ">{{$tradings->description}}</textarea> 
                  </div>
                  </div>
                </div> 
                <div class="row">
                  <div class="col-md-6">
                  <div class="form-group">
                    <label class="form-label">Feature 1<span class="text-danger">*</span></label>
                   <textarea type="text" name="feature_1" title="Features  rquired" required="" class="form-control " placeholder="Features ">{{$tradings->feature_1}}</textarea> 
                  </div>
                  </div>
                  <div class="col-md-6">
                  <div class="form-group">
                    <label class="form-label">Feature 2<span class="text-danger">*</span></label>
                   <textarea type="text" name="feature_2" title="Features  rquired" required="" class="form-control " placeholder="Features ">{{$tradings->feature_2}}</textarea> 
                  </div>
                  </div>
                </div>
                 <div class="row">
                  <div class="col-md-6">
                  <div class="form-group">
                    <label class="form-label">Feature 3<span class="text-danger">*</span></label>
                   <textarea type="text" name="feature_3" title="Features  rquired" required="" class="form-control " placeholder="Features ">{{$tradings->feature_3}}</textarea> 
                  </div>
                  </div>
                  <div class="col-md-6">
                  <div class="form-group">
                    <label class="form-label">Feature 4<span class="text-danger">*</span></label>
                   <textarea type="text" name="feature_4" title="Features  rquired" required="" class="form-control " placeholder="Features ">{{$tradings->feature_4}}</textarea> 
                  </div>
                  </div>
                </div>
                  <div class="row">
                  <div class="col-md-6">
                  <div class="form-group">
                    <label class="form-label">Feature 5<span class="text-danger">*</span></label>
                   <textarea type="text" name="feature_5" title="Features  rquired" required="" class="form-control " placeholder="Features ">{{$tradings->feature_5}}</textarea> 
                  </div>
                  </div>
                  <div class="col-sm-6">
                        <label>Image</label>
                        <input type="file" name="image" id="image" class="form-control " title=" image required"  accept=".png, .jpg, .jpeg" />
                        <i>(<b>Note: image dimension should be 350x250px</b>)</i>
                        <br>
                          <img id="imagePreview" class="img-thumbnail"  src="{{asset('public/uploads/trading/'.$tradings->image)}}" style="width: 100px;">
                          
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




