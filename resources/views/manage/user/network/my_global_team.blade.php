
@extends('layouts.user.app')
@section('title')
    | {{ $page_title }}
@endsection
@section('content')

<style type="text/css" media="screen">
 .table:not(.table-sm):not(.table-md):not(.dataTable) td, .table:not(.table-sm):not(.table-md):not(.dataTable) th {
    padding: 0 10px;
    height: 42px;
    vertical-align: middle;
} 
</style>
   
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
                    <h4> My Global Team</h4>
                    <div class="card-header-form">
                       
                   
                    </div>
                  </div>
                   <div class="card-body p-2">
                    <div class="table-responsive">
                      <table class="table table-bordered  table-striped1" id="example0">
                        <thead>
                        <tr>
                          <th> SL# </th>
                          <th> Global Id </th>
                          <th> Username </th>
                          <th> Registered Date </th>
                        </tr>
                      </thead>
                      <tbody>
            
               @if($users->count() > 0) 

                    @if($uplines->count() >= 20)  
                            @php
                              $upline=$uplines->count()
                            @endphp
                          @foreach($uplines as $key => $data)
                               @php
                              $upline=$upline-1 
                            @endphp
                                    <tr >
                                        <td>{{ $upline+1 }}. </td>
                                        <td>{{ $data->global_id}}</td>
                                        <td>{{ getUserName($data->user_id)}}</td>
                                        <td>{{ $data->created_at }}</td>

                                    </tr>

                                @endforeach
                    

                                @foreach($users as $key => $data)

                                    <tr style="background-color: #2498d2;">
                                        <td>-</td>
                                        <td>{{ $data->global_id}}</td>      
                                        <td>{{ getUserName($data->user_id)}}</td>      
                                        <td>{{ $data->created_at }}</td>

                                    </tr>

                                @endforeach
                                 
                          
                          @if($downlines->count() > 0)

                                 @foreach($downlines as $key => $data)

                                    <tr>
                                        <td>{{ $key+1 }}.</td>
                                        <td>{{ $data->global_id}}</td>
                                        <td>{{ getUserName($data->user_id)}}</td>
                                        <td>{{ $data->created_at }}</td>

                                    </tr>

                                @endforeach
                          @endif  
                    @else

                   <tr>
                         <td colspan="4" class="text-center"> Team Not Found</td>
                       </tr>

                    @endif          
             @else

                       <tr>
                         <td colspan="4" class="text-center"> Team Not Found</td>
                       </tr>
                       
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

