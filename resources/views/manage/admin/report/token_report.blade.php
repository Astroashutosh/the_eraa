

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
                                <li class="breadcrumb-item active" aria-current="page">Coins</li>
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
                  <h3 class="box-title">Coins</h3> 
                  <h6 class="box-subtitle"></h6>

                </div>
                <!-- /.box-header -->
                <div class="box-body">
                    <div class="col-md-12">
                         <div  class="dataTables_filters filter_right">
                          <form action="{{url('admin/token-report')}}" method="GET">
                           <div class="input-group">
                             <input type="search" class="form-control" name="search" aria-describedby="search" aria-label="Search" placeholder="Search by username...">
                             <button class="btn btn-primary btn-sm" type="submit" id="search">Search</button>
                            </div>
                          </form>
                         </div> 
                        </div>
                    <div class="table-responsive">
                      <table id="example211" class="table table-bordered table-hover display nowrap margin-top-10 w-p100">
                        <thead>
                             <tr>
                                    <th>Transaction Id  </th>
                                    <th>Name  </th>
                                    <th>Coins  </th>                                  
                                    <th>Package Name  </th>                                  
                                    <th>Description </th>
                                    <th>Month </th>
                                    <th>Created At </th>
                                  
                                </tr>
                        </thead>
                        <tbody>
                          @if($incomes->count()>0)
                                 @php
                                   $i=1;
                                 @endphp
                                @foreach($incomes as $trs)
                                 <tr>

                                     <td>{{$trs->trans_id}}</td>
                                     <td>{{getUserFullName($trs->user_id)}} [ {{ getUserName($trs->user_id) }} ]</td>
                                     <td>{{$trs->amount}}</td>
                                     <td>{{$trs->package_name}}</td>
                                     <td>{{$trs->description}}</td>
                                  
                                     <td>{{date('F , Y',strtotime($trs->created_at))}}</td>
                                  
                                     <td>{{$trs->created_at}}</td>


                                 </tr>
                                @endforeach

                                @endif


                                    
                              
                           
                            
                        </tbody>                  
                      
                    </table>
                     <div class="text-center">{{ $incomes->links() }}</div>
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



