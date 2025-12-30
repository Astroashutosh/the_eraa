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
                                <li class="breadcrumb-item active" aria-current="page">Feature List</li>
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
                  <h3 class="box-title">Feature</h3>
                   <a href="{{route('add.feature')}}" class="btn btn-sm btn-success pull-right " >
                   	<i class="fa fa-plus"></i> Add New Feature</a>
                  <h6 class="box-subtitle"></h6>
                </div>
                <div class="box-body">
                    <div class="table-responsive">
                    	<table id="example" class="table table-bordered table-hover display nowrap margin-top-10 w-p100">
                        <thead>
                             <tr>    
                                     
                                     <th>Heading</th>
                                     <th>Descriptions</th>
                                     <th>Image</th>

                                    <th>Action</th>
                              </tr>
                        </thead>
                        <tbody>
                                    @foreach($feature as $pack)
                                     <tr>
                                     	
                                      <td>{{$pack->heading}}</td>
                                        
                                        <td>{{$pack->description}}</td>
                                        <td>
                                        <img src="{{asset('public/uploads/feature/'.$pack->image)}}" style="width: 50px;"></td></td>
                                        <td class="text-center">
                                              <a href="{{url('admin/update-feature/'.$pack->id)}}" class="btn btn-primary btn-xs ">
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

