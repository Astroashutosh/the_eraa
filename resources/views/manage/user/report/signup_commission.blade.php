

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
                    <h4> Signup Commission</h4>
                    <div class="card-header-form">
                        
                    </div>
                  </div>
                    <div class="card-body p-2">
                    <div class="table-responsive">
                      <table class="table table-bordered  table-striped1" id="example">
                       <thead>
                                <tr>


                                    <th>Name  </th>
                                    <th>Amount  </th>
                                    <th>From User  </th>
                                    <th>Description </th>
                                    <th>Created At </th>


                                </tr>
                            </thead>
                            <tbody class="package_list">
                                @if($logs->count()>0)
                                 @php
                                   $i=1;
                                 @endphp
                                @foreach($logs as $trs)
                                 <tr>

                                     <td>{{getUserFullName($trs->user_id)}}</td>
                                     <td>{{$trs->amount}}</td>
                                     <td>{{getUserFullName($trs->from_id)}}</td>
                                     <td>{!!$trs->description!!}</td>
                                     <td>{{$trs->created_at}}</td>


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


