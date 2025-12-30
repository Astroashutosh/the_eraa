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
                                <li class="breadcrumb-item active" aria-current="page">FAQ List</li>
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
                  <h3 class="box-title">FAQs</h3>
                   <a href="{{route('add.faq')}}" class="btn btn-sm btn-success pull-right " >
                    <i class="fa fa-plus"></i> Add New FAQ</a>
                  <h6 class="box-subtitle"></h6>
                </div>
                 <form method="post" action="{{url('admin/add/cms_details')}}" enctype="multipart/form-data">
                    @csrf
                <div class="box-body">
                    <div class="row">
                            <div class="form-group col-sm-6">
                                <label>Page Heading</label>
                                <input type="text" name="faq_heading"  class="form-control" value="{{$cms->faq_heading}}">
                            </div>
                            <div class="form-group col-sm-6">
                                <label>Short Description</label>
                                <textarea name="faq_description" class="form-control" >{!!$cms->faq_description!!}</textarea>
                            </div>
                    </div>

                    {{--<div class="row">
                       <div class="col-sm-6">
                     
                            <div class="form-group">
                               
                        <label> Right Banner</label>
                        <input type="file" name="faq_banner" class="form-control " title=" image required"  accept=".png, .jpg, .jpeg" />
                        <i>(<b>Note: Image dimension should be 545x414px</b>)</i>
                        <br>
                        @if($cms->faq_banner)
                          <img  class="img-thumbnail"  src="{{asset('public/uploads/banner/'.$cms->faq_banner)}}" style="width: 100px;">
                        @endif  
                  </div>
                           
                        </div>

                        <div class="col-sm-6">
                      
                          
                      </div>
                    </div>--}}
                </div>
                <div class="box-footer text-center">
               <input type="hidden" name="type" value="faqteam">
                <button type="submit" class="btn btn-primary btn4 btn-sm"  >
                 Save
                </button>
              </div> 
              </form>
            </div>
                <div class="box-body">
                    <div class="table-responsive">
                      <table id="example" class="table table-bordered table-hover display nowrap margin-top-10 w-p100">
                        <thead>
                             <tr>                                  
                                    <th>Placement Side</th>
                                    <th>Question</th>
                                    <th>Answer</th>
                                    <th>Action</th>
                              </tr>
                        </thead>
                        <tbody>
                                    @foreach($faq as $pack)
                                     <tr>
                                      <td>{{$pack->position}}</td>
                                      <td>{{$pack->question}}</td>
                                        <td>{!! Str::limit($pack->answare, 50, ' ...') !!}</td>
                                            <td class="text-center">
                                              <a href="{{url('admin/update_faqs/'.$pack->id)}}" class="btn btn-primary btn-xs ">
                                             edit </a></td>
                                 </tr>  
                                @endforeach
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
