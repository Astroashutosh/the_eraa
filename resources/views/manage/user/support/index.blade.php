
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
                    <h4> Tickets</h4>
                    <div class="card-header-form">
                         <a href="{{route('add.new.ticket')}}" class="btn btn-xs btn-primary pull-right tn" ><i class="fa fa-plus"></i> Add New Ticket</a>
                     <!--  <form>
                        <div class="input-group">
                          <input type="text" class="form-control" placeholder="Search">
                          <div class="input-group-btn">
                            <button class="btn btn-primary"><i class="fas fa-search"></i></button>
                          </div>
                        </div>
                      </form> -->
                    </div>
                  </div>
                   <div class="card-body p-2">
                    <div class="table-responsive">
                      <table class="table table-bordered  table-striped1" id="example">
                        <thead>
                        <tr>
                        <th> Ticket Id </th>
                        <th> Subject </th>
                        <th> Raised Time </th>
                        <th> Status </th>
                        <th> Action </th>
                        </tr>
                        </thead>
                        <tbody class="package_list">
                        @if($tickets->count()>0)
                                 @php
                                   $i=1;
                                 @endphp
                                @foreach($tickets as $data)
                                <tr>
                                    <td>{{$data->ticket}}</td>
                                    <td><b>{{$data->subject}}</b></td>
                                    <td>{{ new_date($data->created_at) }}</td>
                                    <td>
                                       
                                        @if($data->status == 1)
                                        <div class="badge btn-warning"> Opened</div>
                                        @elseif($data->status == 2)
                                        <span class="badge badge-success">  Answered </span>
                                        @elseif($data->status == 3)
                                        <span class="badge badge-info"> Customer Reply </span>
                                        @elseif($data->status == 9)
                                        <span class="badge badge-danger ">  Closed </span>
                                        @endif
                                    </td>
                                    <td>
                                        <a class="btn btn-primary btn-sm" href="{{route('ticket.customer.reply', $data->ticket )}}"><b>View</b></a>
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
