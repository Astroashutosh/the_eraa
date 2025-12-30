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
                <form method="post" action="{{url('admin/add/cms_details')}}" enctype="multipart/form-data">
                    @csrf
                <div class="box-body">


           <h4 class="box-title text-info mb-0"><i class="ti-book me-15"></i>Top Section</h4>
                <hr class="my-15">
                    <div class="row">
                            <div class="form-group col-sm-12">
                                <label>Heading</label>
                                <input type="text" name="home_heading"  class="form-control" value="{{$cms->home_heading}}">
                            </div>
                            <div class="form-group col-sm-12">
                                <label>Short Description</label>
                                <textarea name="home_description" class="form-control" >{!!$cms->home_description!!}</textarea>
                            </div>
                            
                    </div>

                     <div class="row">
                            <div class="form-group col-sm-6">
                                <label>Small Banner Left</label>
                                <input type="file" name="home_left_banner"   class="form-control">

                                   @if($cms->home_left_banner)
                          <img  class="img-thumbnail"  src="{{asset('public/uploads/banner/'.$cms->home_left_banner)}}" style="width: 200px;">
                        @endif  
                            </div>

                            <div class="form-group col-sm-6">
                                <label> Banner Right</label>
                                <input type="file" name="home_right_banner"   class="form-control" >

                                   @if($cms->home_right_banner)
                          <img  class="img-thumbnail"  src="{{asset('public/uploads/banner/'.$cms->home_right_banner)}}" style="width: 200px;">
                        @endif  
                            </div>
                            
                    </div>







             <h4 class="box-title text-info mb-0"><i class="ti-book me-15"></i>Empower Section</h4>
                <hr class="my-15">
                    <div class="row">
                            <div class="form-group col-sm-12">
                                <label>Heading</label>
                                <input type="text" name="emp_heading"  class="form-control" value="{{$cms->emp_heading}}">
                            </div>
                          
                    </div>


                     <div class="row">
                        
                        <div class="col-sm-4">
                            <div class="form-group ">
                                <label>Box 1 Heading</label>
                                <input type="text" name="box1_heading"  class="form-control" value="{{$cms->box1_heading}}">
                           
                                <label>Box Sub 1 Heading</label>
                                <input type="text" name="box1_sub_heading"  class="form-control" value="{{$cms->box1_sub_heading}}">

                                  <label>Box  1 Short Desc</label>
                                <input type="text" name="box1_sdesc"  class="form-control" value="{{$cms->box1_sdesc}}">
                            </div>
                        </div>

                        <div class="col-sm-4">
                                <div class="form-group ">
                                <label>Box 2 Heading</label>
                                <input type="text" name="box2_heading"  class="form-control" value="{{$cms->box2_heading}}">
                                <label>Box Sub 2 Heading</label>
                                <input type="text" name="box2_sub_heading"  class="form-control" value="{{$cms->box2_sub_heading}}">

                                  <label>Box  2 Short Desc</label>
                                <input type="text" name="box2_sdesc"  class="form-control" value="{{$cms->box2_sdesc}}">
                            </div>
                        </div>
                        <div class="col-sm-4">
                                <div class="form-group ">
                                <label>Box 3 Heading</label>
                                <input type="text" name="box3_heading"  class="form-control" value="{{$cms->box3_heading}}">

                                <label>Box Sub 3 Heading</label>
                                <input type="text" name="box3_sub_heading"  class="form-control" value="{{$cms->box3_sub_heading}}">

                                  <label>Box  3 Short Desc</label>
                                <input type="text" name="box3_sdesc"  class="form-control" value="{{$cms->box3_sdesc}}">
                            </div>
                        </div>
                          
                    </div>


<h4 class="box-title text-info mb-0"><i class="ti-book me-15"></i>About Us Section</h4>
                <hr class="my-15">
                    <div class="row">
                        
                        <div class="col-sm-6">
                           
                             
                            <div class="form-group ">
                                <label>About Us Image</label>
                                <input type="file" name="about_image"   class="form-control">

                                   @if($cms->about_image)
                          <img  class="img-thumbnail"  src="{{asset('public/uploads/banner/'.$cms->about_image)}}" style="width: 100px;">
                        @endif  
                            </div>

                            <div class="form-group ">
                                <label> About box Image</label>
                                <input type="file" name="about_box_image"    class="form-control" >

                                   @if($cms->about_box_image)
                          <img  class="img-thumbnail"  src="{{asset('public/uploads/banner/'.$cms->about_box_image)}}" style="width: 100px;">
                        @endif  
                            </div>

                        
                        <div class="form-group ">
                                <label> Year Of Experience</label>
                                <input type="text" name="abt_experience"  class="form-control" value="{{$cms->abt_experience}}">
                        </div>
                            
                   

                        </div>

                          <div class="col-sm-6">
                            <div class="form-group">
                                <label>About Heading</label>
                                <input type="text" name="abt_heading"  class="form-control" value="{{$cms->abt_heading}}">
                                    
                                <label>About Description</label>
                                <textarea name="abt_description" class="form-control" >{!!$cms->abt_description!!}</textarea>

                                <label>Feature 1</label>
                                <input type="text" name="abt_feature1"  class="form-control" value="{{$cms->abt_feature1}}">


                                <label>Feature 2</label>
                                <input type="text" name="abt_feature2"  class="form-control" value="{{$cms->abt_feature2}}">
                                   <label>Feature 3</label>
                                <input type="text" name="abt_feature3"  class="form-control" value="{{$cms->abt_feature3}}">
                          



                            </div>
                        </div>
                          
                    </div>


<h4 class="box-title text-info mb-0"><i class="ti-book me-15"></i>Who We Are ? Section</h4>
                <hr class="my-15">
                    <div class="row">



                         <div class="col-sm-6">
                            <div class="form-group">
                                <label> Heading</label>
                                <input type="text" name="abt_wheading"  class="form-control" value="{{$cms->abt_wheading}}">
                                    
                                <label>Short Description</label>
                                <textarea name="abt_wdescription" class="form-control" >{!!$cms->abt_wdescription!!}</textarea>


                                <label> Vimeo Video Link</label>
                                <input type="text" name="abt_vdo_link"  class="form-control" value="{{$cms->abt_vdo_link}}">
                        </div>

                              
                        </div>
                        
                        <div class="col-sm-6">
                           
                             
                            <div class="form-group ">
                                <label> Image</label>
                                <input type="file" name="who_image"   class="form-control">

                                @if($cms->who_image)
                          <img  class="img-thumbnail"  src="{{asset('public/uploads/banner/'.$cms->who_image)}}" style="width: 100px;">
                        @endif  
                            </div>


                        
                        <div class="form-group ">
                                <label> Google Reviews Desc</label>
                                <input type="text" name="abt_greview"  class="form-control" value="{{$cms->abt_greview}}">
                        </div>

                          <div class="form-group ">
                                <label> Clutch  Reviews Desc</label>
                                <input type="text" name="abt_ctreview"  class="form-control" value="{{$cms->abt_ctreview}}">
                        </div>
                            
                   

                        </div>

                         
                          
                    </div>


                    






                </div>
                <div class="box-footer text-center">
               <input type="hidden" name="type" value="home">
                <button type="submit" class="btn btn-primary btn4 btn-sm"  >
                   Save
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