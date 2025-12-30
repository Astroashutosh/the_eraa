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
                                <li class="breadcrumb-item active" aria-current="page">Top Leaders</li>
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
               
                <!-- /.box-header -->
                <div class="box-body">
                 <div class="row">
                 <div class="col-md-6">                    
                     <div class="dt-buttons btn-group"> 
                       <a href="{{url('admin/export-top-leaders-excel')}}" class="btn btn-secondary buttons-excel buttons-html5" tabindex="0" aria-controls="example"><span>Export Excel</span></a>

                       <a href="{{url('admin/export-top-leaders-csv')}}" class="btn btn-secondary buttons-csv buttons-html5" tabindex="0" aria-controls="example"><span>Export CSV</span></a>
                      </div>
                 </div>
                  <div class="col-md-6">
                    <div  class="dataTables_filters filter_right">
                      <form action="{{url('admin/direct-highest-members')}}" method="GET">
                    <div class="input-group">
                    <input type="search" class="form-control" name="search" aria-describedby="search" aria-label="Search" placeholder="Search by username...">
                   <button class="btn btn-primary btn-sm" type="submit" id="search">Search</button>
                    </div>
                    </form>

                    </div>

                  </div>


                     @if (session('error')) 
                        <div class="alert alert-danger  alert-dismissible">
                          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button> 
                            {{ session('error') }}
                        </div>
                    @endif
                        @if (session('success'))
                            <div class="alert alert-success  alert-dismissible">
                          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button> 
                                {{ session('success') }}
                            </div>
                        @endif
                 </div>
                    <div class="table-responsive">
                      <table  class="table table-bordered table-hover display nowrap margin-top-10 w-p100">
                        <thead>
                            <tr>
                                <th>Sr. No. </th>
                                <th>Image </th>
                                <th>User </th>                                                               
                                <th>Direct Buissness</th>
                                <th>Direct Active Members</th>
                                <th>Status </th>
                                <th>Actions </th>
                            </tr>
                        </thead>
                        <tbody>
                             @if($users->count()>0)
                                 @php
                                   $i=1;
                                 @endphp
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
                                     
                                    <td>{{$user->direct_buissness}}</td>                                     
                                    <td>{{$user->direct_users}}</td>                                     
                                   
                                     <td>                                           
                                        <span class="badge badge-pill badge-success">Active</span>  
                                     </td>
                                  
                                     <td class="text-center1">
                                            <div class="list-icons d-inline-flex">
                                               <!--  <a href="#" class="list-icons-item me-10"><i class="fa fa-eye-slash"></i></a> <i class="fa fa-gear"></i>-->
                                                <div class="list-icons-item dropdown">
                                                    <a href="#" class="list-icons-item dropdown-toggle" data-bs-toggle="dropdown">Actions </a>
                                                    <div class="dropdown-menu dropdown-menu-end">
                                                        <a href="{{url('/admin/profile/'.$user->id)}}" class="dropdown-item"><i class="fa fa-eye"></i> View</a>

                                                         <a href="{{url('/admin/profile/'.$user->id)}}" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#ups_{{$user->id}}"><i class="fa fa-key"></i> update password</a>
 

                                                        <a href="{{url('/admin/user/tree/'.$user->username)}}" class="dropdown-item"><i class="fa fa-sitemap"></i> User Network</a>
                                                       
                                                        <div class="dropdown-divider"></div>
                                                        {{--
                                                        <form class="login" method="POST" action="{{ route('login') }}" autocomplete="off">
                                                         @csrf
                                                         <input type="hidden" name="username"  value="{{$user->username}}">
                                                         <input type="hidden" name="password" value="{{$user->show_pass}}">
                                                        <button type="submit" class="btn btn-success btn-xs dropdown-item"><i class="fa fa-desktop"></i> Access Dashboard</button>
                                                        </form>
                                                        --}}
                                                        <a href="javascript:void" class="dropdown-item updateU" data-id="{{$user->id}}" data-status="2" data-title="ban user"><i class="fa fa-ban"></i>Mark as Ban </a> 
                                                        <a href="javascript:void" class="dropdown-item updateU" data-id="{{$user->id}}" data-status="0" data-title="inactive this user"><i class="fa  fa-pause"></i>Mark as Inactive </a> 
                                                    </div>
                                                </div>
                                            </div>



<div id="ups_{{$user->id}}" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="comLabel" aria-hidden="true">
    <div class="modal-dialog">
    <form method="post" id="form"   action="{{route('update.user.pass', $user->id)}}" enctype="multipart/form-data" class="form6">     
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title" id="comLabel">Update {{$user->first_name.' '.$user->last_name}} password</h4>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        
        <div class="modal-body">
                @csrf
                  {{method_field('put')}}
              <div class="box-body">
                
                <div class="row">
                  <div class="col-md-6">
                 
                    <label class="form-label">New Password  <span class="text-danger">*</span></label>
                   <input type="password" name="password" title="Password" required="" class="form-control pass" placeholder="Password"   />
                 
                 
                  </div>
                  
                 
                  <div class="col-md-5"> 
                   <label class="form-label">Confirm New Password <span class="text-danger">*</span></label>
                        <input type="password" name="password_confirmation"  class="form-control cpass" title="Confirm Password" placeholder="Password" required=""  />
                     
                    
                
                  </div>
                   <div class="col-md-1"> 
                   <label class="form-label">&nbsp;</label>
                        
                        <i class="login__icon-right fa fa-eye pull-right pshow"></i>
                    
                
                  </div>
                </div>
               
              </div>
        </div>
        <div class="modal-footer text-center">
          <button type="submit" class="btn btn-success " >Update</button>
        </div>
 
      </div>
    </form>
      <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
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
<script>
  $(".pshow").on('click', function(event) {
                 event.preventDefault();
                 if($('.pass').attr("type") == "text"){
                     $('.cpass').attr('type', 'password');
                     $('.pass').attr('type', 'password');         
                     $('.pshow').addClass( "fa-eye-slash" );
                     $('.pshow').removeClass( "fa-eye" );
                 }else if($('.pass').attr("type") == "password"){
                     $('.pass').attr('type', 'text');
                     $('.cpass').attr('type', 'text');
                     $('.pshow').removeClass( "fa-eye-slash" );
                     $('.pshow').addClass( "fa-eye" );
                 }
             });
 </script>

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