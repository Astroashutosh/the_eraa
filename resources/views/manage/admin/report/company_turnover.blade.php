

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
                                <li class="breadcrumb-item active" aria-current="page">Level Income</li>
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
                  <h3 class="box-title">{{ $page_title }}</h3> 
                  <h6 class="box-subtitle"></h6>

                </div>
                <!-- /.box-header -->
                <div class="box-body">

                  
                    <div class="table-responsive">
                      <table id="dtable_1" class="table table-bordered table-hover display nowrap margin-top-10 w-p100">
                        <thead>
                            <tr>
                                <th>Username  </th>
                                <th>Transaction Id  </th>
                                <th>Amount  ({{general()->symbol}})</th>
                                <th>New Balance  </th>
                                <th>Description </th>
                                <th>Created At </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($com_turns as $com_turn)
                            <tr>
                                <td> {{getUserName($com_turn->user_id)}} </td>
                                <td>{{$com_turn->trans_id}}  </td>
                                <td>{{$com_turn->amount}} </td>
                                <td>{{$com_turn->new_balance}}  </td>
                                <td>{{$com_turn->description}} </td>
                                <td>{{$com_turn->created_at}} </td>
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

@section('scripts')

@endsection



