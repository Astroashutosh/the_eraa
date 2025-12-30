@extends('layouts.user.app')
@section('title')
    | {{ $page_title }}
@endsection
@section('content')
        <section class="section">
          <ul class="breadcrumb breadcrumb-style ">
            <li class="breadcrumb-item">
              <h4 class="page-title m-b-0">{{ $page_title }}</h4>
            </li>
            <li class="breadcrumb-item">
              <a href="">
                <i data-feather="home"></i></a>
            </li>
          </ul>
          <div class="section-body">
            <div class="row">
              <div class="col-12">
                <div class="card">
                  <div class="card-header">
                    <h4> My Services</h4>
                    <div class="card-header-form">
                    </div>
                  </div>
                    <div class="card-body p-2">
                    <div class="table-responsive">
                      <table class="table table-bordered  table-striped1" id="example">
                       <thead>
                                <tr>
                                    <th>Sr.No.  </th>
                                    <th>Category  </th>
                                    <th>Sub Category  </th>
                                    <th>Business Name  </th>
                                    <th>Email  </th>
                                    <th>Contact No. </th>
                                    <th>Address</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody class="package_list">
                              @if($ads->count()>0)
                            
                            @foreach($ads as $key=>$ad)
                              <tr>
                                 <td>{{$key+1}}</td>
                                 <td>{{$ad->category}}</td>
                                 <td>{{$ad->sub_category}}</td>
                                 <td>{{$ad->company_name}}</td>
                                 <td>{{$ad->email}}</td>
                                 <td>{{$ad->contact}}</td>
                                 <td>{{$ad->address}}</td>
                                 <td>{{$ad->created_at}}</td>
                                  <td>
                                       
                                        @if($ad->status == 'approve')
                                       <span class="badge badge-success">  Active </span>
                                        @elseif($ad->status == 'reject')
                                        <span class="badge badge-danger ">  Rejected </span>
                                         @elseif($ad->status == 'pending')
                                        <span class="badge btn-warning ">  Pending </span>
                                        @endif
                                    </td>
                                  <td>
                                    @if($ad->status == 'pending')
                                        <a href="{{url('edit-service/'.encrypt($ad->id))}}" class="btn btn-sm btn-primary ">  Edit </a>
                                       @elseif($ad->status == 'approve')
                                       <a href="#" class="btn btn-sm btn-danger text-white">  Delete </a>
                                        @endif
                                  </td>

                              </tr>

                            @endforeach   
                              
                              @endif
                            </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>
@endsection
@section('scripts')
@endsection
