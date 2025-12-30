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
                        <li class="breadcrumb-item active" aria-current="page">{{ $page_title }}</li>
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
          <h4 class="box-title">{{ $page_title }}</h4>
           <a href="" class="btn btn-sm btn-success pull-right " data-bs-toggle="modal" data-bs-target="#myModal"><i class="fa fa-plus"></i> Add new sub category</a>
        </div>
        <div class="box-body">

          <div class="row">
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
          <div class="table-responsive">
            <table id="example" class="table table-bordered table-hover display nowrap margin-top-10 w-p100">
              <thead>
                <tr>
                  <th>Sub Category</th>
                  <th>Service Category</th>
                  <th>Status</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                 @if(!empty($list))
                @foreach($list as $row) 
                <tr>
                  <td>{{$row->name}}</td>
                  <td>{{$row->service_category}}</td>
                  <td>
                    @if($row->status==0)
                    <span class="badge badge-danger">Inactive</span>
                    @else
                    <span class="badge badge-success">Active</span>
                    @endif
                  </td>
                  <td>
                    <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#editModal{{$row->id}}" class="btn-sm btn-primary"><i class="fa fa-edit"></i></a>
                    <a href="javascript:void(0)" data-id="{{$row->id}}" data-list="service_sub_categories" class="btn-sm btn-danger delete"><i class="fa fa-trash"></i></a>
                  </td>
                </tr>
                <!-- The Modal -->
                <div class="modal" id="editModal{{$row->id}}">
                  <div class="modal-dialog">
                    <form method="post" action="{{route('update.sub.category',$row->id)}}">
                      @csrf
                       {{method_field('put')}}
                    <div class="modal-content">

                      <!-- Modal Header -->
                      <div class="modal-header">
                        <h4 class="modal-title">Edit  category</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                      </div>
                      <input type="hidden" name="id" value="{{$row->id}}">
                      
                        <!-- Modal body -->
                        <div class="modal-body">

                           <div class="form-group">
                            <label>Service Category</label>
                             <select class="form-control" name="category_id">
                              <option value="">Choose Service Category</option>
                              @if($cates->count()>0)

                                 @foreach($cates as $cate)
                                 <option  value="{{$cate->id}}" @if($cate->id==$row->category_id) selected @endif >{{$cate->name}}</option>

                                 @endforeach

                              @endif
                              
                            </select>
                          </div>
                          <div class="form-group">
                            <label>Sub Category</label>
                            <input type="text" class="form-control" name="name" placeholder="Enter category name" value="{{$row->name}}">
                          </div>
                          <div class="form-group">
                            <label>Status</label>
                            <select class="form-control" name="status">
                              <option value="1" @if($row->status==1){{"selected"}}@endif>Active</option>
                              <option value="0" @if($row->status==0){{"selected"}}@endif>Inactive</option>
                            </select>

                          </div>
                        </div>

                        <!-- Modal footer -->
                        <div class="modal-footer">
                          <button type="submit" class="btn btn-sm btn-primary">Update</button>
                          <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Close</button>
                        </div>
                      
                    </div>
                    </form>
                  </div>
                </div>
                @endforeach
                @endif
              </tbody>
            </table>
          </div>
        </div>
      </div>
      <!-- /.box -->   
    </div>  
    <!-- /.col -->
  </div>
  <!-- /.row -->
</section>
<!-- /.content -->

<!-- The Modal -->
<div class="modal" id="myModal">
  <div class="modal-dialog">
    <form method="post" action="{{route('save.sub.category')}}">
      @csrf
    <div class="modal-content">

      <!-- Modal Header -->
      <div class="modal-header">
        <h4 class="modal-title">Add sub category</h4>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      
        <!-- Modal body -->
        <div class="modal-body">


           <div class="form-group">
            <label>Service Category</label>
             <select class="form-control" name="category_id">
              <option value="">Choose Service Category</option>
              @if($cates->count()>0)

                 @foreach($cates as $cate)
                 <option  value="{{$cate->id}}">{{$cate->name}}</option>

                 @endforeach

              @endif
              
            </select>
          </div>


          <div class="form-group">
            <label>Sub Category Name</label>
          
            <input type="text" class="form-control" name="name" placeholder="Enter category name">
          </div>
          <div class="form-group">
            <label>Status</label>
            <select class="form-control" name="status">
              <option value="1">Active</option>
              <option value="0">Inactive</option>
            </select>

          </div>
        </div>

        <!-- Modal footer -->
        <div class="modal-footer">
          <button type="submit" class="btn btn-sm btn-success">Add</button>
          <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
      
    </div>
    </form>
  </div>
</div>
@endsection

@section('scripts')
@include('manage.admin.scripts')
@endsection