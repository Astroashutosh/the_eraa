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
                                <li class="breadcrumb-item active" aria-current="page">Teams List</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
      <section class="content">
          <div class="row">
            <div class="col-12">
                <div class="box">
                <div class="box-header with-border">
                  <h3 class="box-title">{{ $page_title }}</h3>
                  <h6 class="box-subtitle"></h6>
                </div>
                <form method="post" action="{{url('admin/add/cms_details')}}">
                    @csrf
                <div class="box-body">


           <h4 class="box-title text-info mb-0"><i class="ti-book me-15"></i>Calculator Section</h4>
                <hr class="my-15">
                    <div class="row">
                            <div class="form-group col-sm-12">
                                <label>Heading</label>
                                <input type="text" name="calc_heading"  class="form-control" value="{{$cms->calc_heading}}">
                            </div>
                            <div class="form-group col-sm-12">
                                <label>Description</label>
                                <textarea name="calc_description" class="form-control" >{!!$cms->calc_description!!}</textarea>
                            </div>
                            
                    </div>


 <h4 class="box-title text-info mb-0"><i class="ti-book me-15"></i>Pricing Section</h4>
                <hr class="my-15">
                    <div class="row">
                            <div class="form-group col-sm-12">
                                <label>Heading</label>
                                <input type="text" name="price_heading"  class="form-control" value="{{$cms->price_heading}}">
                            </div>
                            <div class="form-group col-sm-12">
                                <label>Description</label>
                                <textarea name="price_description" class="form-control" >{!!$cms->price_description!!}</textarea>
                            </div>
                            
                    </div>



 <h4 class="box-title text-info mb-0"><i class="ti-book me-15"></i>Spin & Win Section</h4>
                <hr class="my-15">
                    <div class="row">
                            <div class="form-group col-sm-12">
                                <label>Heading</label>
                                <input type="text" name="spin_heading"  class="form-control" value="{{$cms->spin_heading}}">
                            </div>
                            <div class="form-group col-sm-12">
                                <label>Description</label>
                                <textarea name="spin_description" class="form-control" >{!!$cms->spin_description!!}</textarea>
                            </div>
                            
                    </div>




             <h4 class="box-title text-info mb-0"><i class="ti-book me-15"></i>Contact Section</h4>
                <hr class="my-15">
                    <div class="row">
                            {{--<div class="form-group col-sm-6">
                                <label>Title</label>
                                <input type="text" name="contact_heading"  class="form-control" value="{{$cms->contact_heading}}">
                            </div>
                            <div class="form-group col-sm-6">
                                <label>Description</label>
                                <textarea name="contact_description" class="form-control" >{!!$cms->contact_description!!}</textarea>
                            </div>--}}
                            <div class="form-group col-sm-6">
                                <label>Address</label>
                                <input type="text" name="address"  class="form-control" value="{{$cms->address}}">
                            </div>
                            <div class="form-group col-sm-6">
                                <label>Phone Number</label>
                                <input type="text" name="mobile_no"  class="form-control" value="{{$cms->mobile_no}}">
                            </div>
                             <div class="form-group col-sm-6">
                                <label>Email</label>
                                <input type="text" name="email"  class="form-control" value="{{$cms->email}}">
                            </div>
                    </div>
                </div>
                <div class="box-footer text-center">
               <input type="hidden" name="type" value="contact">
                <button type="submit" class="btn btn-primary btn4 btn-sm"  >
                  </i> Save
                </button>
              </div> 
              </form>
            </div>
            </div>
            <!-- /.col -->
          </div>
          <!-- /.row -->
        </section>
        <!-- /.content -->
@endsection
@section('scripts')
@endsection