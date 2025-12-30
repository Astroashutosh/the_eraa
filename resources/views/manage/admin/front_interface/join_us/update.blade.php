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
                                <li class="breadcrumb-item active" aria-current="page">Join Us</li>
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
              <h4 class="box-title">Join Us</h4>
            </div>
            <!-- /.box-header -->
          
            </div>
            <!-- /.box -->      
        </div>  
        <form method="POST" action="{{route('join.update',$joins->id)}}" enctype="multipart/form-data" class="form">
                @csrf
              <div class="box-body">
                <h4 class="box-title text-info mb-0"><i class="ti-book me-15"></i>Join Us Details</h4>
                <hr class="my-15">
                <div class="row">
                  <div class="col-md-6">
                  <div class="form-group">
                    <label class="form-label">Join No. <span class="text-danger">*</span></label>
                   <input type="text" name="nmber" title="Number  rquired" required="" class="form-control " placeholder="Number" value="{{$joins->nmber}}"  />
                  </div>
                  </div>
                   <div class="col-md-6">
                  <div class="form-group">
                   
                 <label class="form-label"> Heading <span class="text-danger">*</span></label>
                        <input type="text" name="heading"  class="form-control " required title=" Heading required" placeholder="Heading" value="{{$joins->heading}}"  />
                  </div>
                  </div>
                </div> 
                <div class="row">
                  <div class="col-md-6">
                  <div class="form-group">
                    <label class="form-label">Description <span class="text-danger">*</span></label>
                   <textarea type="text" name="description" title="Description  rquired" required="" class="form-control " placeholder="Description ">{{$joins->description}}</textarea> 
                  </div>
                  </div>
                   
                </div>

            </div>
            <div class="box-footer text-center">
               
                <button type="update_submit" class="btn btn-primary btn4"  >
                  <i class="ti-save-alt"></i> update
                </button>
              </div>  
            </form>
            </div>
        </div>

            
          </div>       
           </section>
    

@endsection




