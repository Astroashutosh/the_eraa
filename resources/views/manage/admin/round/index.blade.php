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
                                <li class="breadcrumb-item active" aria-current="page">Round List</li>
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
                  <div class='row'>

                  <div class='col-md-10'>
                  <h3 class="box-title"> Rounds  </h3>
                  </div>
                  
                  <div class='col-md-2'>
                <a  class='btn btn-primary' href='{{route("add_round")}}'>Add Rounds</a>
                  </div>
                  
                  </div>

                   {{--<a href="{{route('add.package')}}" class="btn btn-sm btn-success pull-right " ><i class="fa fa-plus"></i> Add New Packages</a>--}}
                  <h6 class="box-subtitle"> </h6>

                </div>
                <!-- /.box-header -->
                <div class="box-body">
                    <div class="table-responsive">

                      
                    
                      <table id="example" class="table table-bordered table-hover display nowrap margin-top-10 w-p100">
                        <thead>
                             <tr>                                  
                                     <th>Name </th>
                                     
                                     <th>Token Price</th>  
                                       <th>Token Supply </th> 
                                     <!-- <th>Original Price ({{general()->symbol}})</th>   -->
                                     <!-- <th>PV</th>   -->
                                     <!-- <th>Pairing Bonus PV</th>   -->
                                     <!-- <th> Level gap bonus</th>  
                                     <th> Matching bonus</th>   -->
                                  
                                    <th>Status</th>                                
                                    <th>Actions </th>
                              </tr>
                        </thead>
                        <tbody>
                              @if($round->count()>0)
                                 @php
                                   $i=1;
                                 @endphp
                                @foreach($round as $r)

                              
                                 <tr>
                                     
                                     <td class="w-150">
                                        {{$r->icon}}
                                        <br>
                                        {{$r->name}}</td>    
                                        <td>{{(priceFormat($r->token_price))}} </td>                              
                                   <td>
                                  {{priceFormat($r->token_supply)}}
                                      </td>
                                    
                                     

      
                                      <td>
                                          @if($r->status==1)
                                          <span class="badge badge-pill badge-success">Enabled</span>
                                          @else
                                            <span class="badge badge-pill badge-danger">Disabled</span>
                                          @endif
                                      </td>
                                      <td class="text-center">
                                              <a href="{{url('admin/edit_round/'.$r->id)}}" class="btn btn-primary btn-xs ">
                                             edit
                                         </a>
                                       
                                       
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

