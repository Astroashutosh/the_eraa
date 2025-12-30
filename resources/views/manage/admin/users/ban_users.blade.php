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
                            <!--     <li class="breadcrumb-item" aria-current="page">Tables</li> -->
                                <li class="breadcrumb-item active" aria-current="page">Banned Members List</li>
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
                  <h3 class="box-title">Banned Member List ({{$usercount}})</h3>
                  <h6 class="box-subtitle"></h6>
                </div>
                <!-- /.box-header -->
                <div class="box-body">
                      <div class="row">
                 <div class="col-md-6">
                    <div class="dt-buttons btn-group"> 
                   
                     <a href="{{url('admin/export-ban-users-excel')}}" class="btn btn-secondary buttons-excel buttons-html5" tabindex="0" aria-controls="example"><span>Export Excel</span></a>

                       <a href="{{url('admin/export-ban-users-csv')}}" class="btn btn-secondary buttons-csv buttons-html5" tabindex="0" aria-controls="example"><span>Export CSV</span></a>
                      </div>

                 </div>
                  <div class="col-md-6">
                    <div  class="dataTables_filters filter_right">
                      <form action="{{route('ban.users')}}" method="GET">
                    <div class="input-group">
                    <input type="search" class="form-control" name="search" aria-describedby="search" aria-label="Search" placeholder="Search by username, email, phone no ...">
                   <button class="btn btn-primary btn-sm" type="submit" id="search">Search</button>
                    </div>
                    </form>

                    </div>

                  </div>
                 </div>
                    <div class="table-responsive">
                      <table class="table table-bordered table-hover display nowrap margin-top-10 w-p100">
                        <thead>
                            <tr>
                                 <th>Sr. No. </th>
                                 <th>Image </th>
                                 <th>User </th>                                                               
                                <th>Phone No. </th>
                                <th>Balance </th>
                                <th>Self Business </th>
                                <th>Direct/Team </th>
                                <th>Status </th>
                                <th>Actions </th>
                            </tr>
                        </thead>
                        <tbody>
                             @if($users->count()>0)
                                 
                                @foreach($users as $key=>$user)
                            <tr>
                            <td>{{$key+1}}.</td>
                               <td class="w-60">
                                      <a class="avatar avatar-lg status-success" href="#">
                                        <img src="{{asset('public/uploads/user/'.$user->image)}}" alt="...">
                                      </a>
                                    </td>
                                    <td class="w-150">
                                        <p class="mb-0">
                                          <a href="#"><strong>{{$user->first_name.' '.$user->last_name}}</strong></a><br>
                                          <small class="sidetitle">{{$user->username}}</small><br>
                                          <small class="sidetitle">{{$user->email}}</small>
                                        </p>
                                       <!--   <p class="mb-0">{{$user->username}}</p>  -->
                                    </td>
                                   
                                     
                                     <td>{{$user->phone_no}}</td>
                                     <td><h6 class="mb-0 fw-bold"> {{priceFormat($user->balance)}} </h6></td>
                                     <td><h6 class="mb-0 fw-bold"> {{$user->self_business}} </h6></td>
                                     <td><h6 class="mb-0 fw-bold">
                                      {{getDirectActieChilds($user->id)}}/                 
                                      {{ getTeamChilds($user->id) }}
                                     
                                    </h6>

                                    </td>
                                     
                                     <td>                                           
                                        <span class="badge badge-pill badge-danger">Banned</span>
                                     </td>
                                  
                                     <td class="text-center">
                                            <div class="list-icons d-inline-flex">
                                               <!--  <a href="#" class="list-icons-item me-10"><i class="fa fa-eye-slash"></i></a> <i class="fa fa-gear"></i>-->
                                                <div class="list-icons-item dropdown">
                                                    <a href="#" class="list-icons-item dropdown-toggle" data-bs-toggle="dropdown">Actions </a>
                                                <div class="dropdown-menu dropdown-menu-end">
                                                        <a href="{{url('/admin/profile/'.$user->id)}}" class="dropdown-item"><i class="fa fa-eye"></i> View</a>
                                                       
                                                        <div class="dropdown-divider"></div>
                                                      
                                                        <a href="javascript:void" class="dropdown-item updateU" data-id="{{$user->id}}" data-status="1" data-title="active this user"><i class="fa  fa-check"></i>Mark as active </a> 
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                              
                            </tr>
                              @endforeach

                                @else

                             <tr>
                               <td colspan="9" class="text-center">
                                 No records found
                               </td>
                             </tr>
                                @endif
                            
                        </tbody>                  
                      
                    </table>
                      <div class="text-center">{{ $users->links() }}</div>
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


<script type="text/javascript">
  
$(document).on('click', '.updateU', function(e)
{
     e.preventDefault();
     var status=$(this).attr('data-status');
     var title=$(this).attr('data-title');
   
      swal({
        title: 'Would you like to '+title+' ?',
        text: " ",
        type: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: ' Yes ',
        cancelButtonText: ' No ',
        confirmButtonClass: 'btn btn-success btn-md mybtn',
        cancelButtonClass: 'btn btn-primary btn-md mybtn',
        buttonsStyling: false,
        reverseButtons: true
    }).then((result) =>
    {
        if(result.value)
        {
           

        var _token = $("meta[name='csrf-token']").attr("content");
        var id=$(this).attr('data-id');
 
          $elm=$(this);
          $elm.hide();
          $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');        
           $.ajax({
            method:"POST",
            url:"{{route('admin.user.status')}}",
            data:{id:id,status:status,_token:_token},
            success:function(data)
            {
                
            $(".submit-loading").remove();
            $elm.show();
            var data = jQuery.parseJSON(data);
            if(data.valid == 1)
            {                            
             redirect_notify(data.msg,'Please wait while we redirect',window.location.reload(),"success");
            }
            else
            { 
              notify(data.msg, "info");
              return false;                    
            }

            }
        });
     
           
        }
    })
    
});
</script>

@endsection