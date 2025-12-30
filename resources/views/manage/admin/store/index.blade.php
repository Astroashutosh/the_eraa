@extends('layouts.admin.app')
@section('content')

<!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="me-auto">
                    <h4 class="page-title"></h4>
                    <div class="d-inline-block align-items-center">
                        <nav>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{url('admin/home')}}"><i class="mdi mdi-home-outline"></i></a></li>
                                <li class="breadcrumb-item active" aria-current="page">Categories List</li>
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
                  <h3 class="box-title">Categories</h3>
                   <a href="{{route('add.category')}}" class="btn btn-sm btn-success pull-right " ><i class="fa fa-plus"></i> Add New Category</a>
                  <h6 class="box-subtitle"></h6>

                </div>
                <!-- /.box-header -->
                <div class="box-body">
                    <div class="table-responsive">

                      
                    
                      <table id="example" class="table table-bordered table-hover display nowrap margin-top-10 w-p100">
                        <thead>
                             <tr>    
                                    <th>S. No.</th>                              
                                    <th>Category Name </th>
                                    <th>Image </th>  
                                   {{-- <th>Description </th>--}}                                                                    
                                    <th>Actions </th>
                              </tr>
                        </thead>
                        <tbody>
                          @if($category->count()>0)
                          @php
                          $i=1;
                          @endphp
                          @foreach($category as $cat)
                          <tr>
                            <td>{{$i++}}</td>
                            <td>{{$cat->name}}</td>
                            <td>
                               <img src="{{asset('public/uploads/store/'.$cat->image)}}" style="width: 100px;">
                            </td>
                            {{--<td>{{$cat->meta_description}}</td>--}}
                            <td> 
                                <a href="{{url('admin/edit-category/'.$cat->id)}}" class="btn btn-primary btn-xs ">
                                             Edit</a>

                                 <a href="javascript:void(0)" data-id="{{$cat->id}}" data-list="categories" class="btn btn-danger btn-xs  delete">
                                             Delete</a>  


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

