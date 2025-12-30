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
                                <li class="breadcrumb-item active" aria-current="page">{{$page_title}}</li>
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
                  <h3 class="box-title">Users Verification</h3>
                  <h6 class="box-subtitle"></h6>
                </div>
                <!-- /.box-header -->
                <div class="box-body">
                  <div class="row">
                 
                <div class="col-md-12">                   
                <form  method="get" id="searchform">
                
                <div class="row">
                  <div class="col-md-3">
                     <div class="form-group ">
                      <label>By name, email,phone </label>
                      <input type="text" class="form-control" name="uname" placeholder="Search by username, email, phone no ...">
                       
                     </div>
                    
                  </div>
                 

              <div class="col-md-2">
                  <div class="form-group ">
                  <label> Status</label>         
                     <select class="form-select form-control" name="status"  >
                       
                         <option value="">All</option>
                         <option value="approved">Approved</option>
                         <option value="reject">Rejected</option>
                         <option value="pending">Pending</option>
                        
                  
                     </select>
                </div>  
              </div>
              

                <div class="col-md-2">
                  <div class="form-group ">
                       <label> &nbsp; </label>     
                    <div class="input-group">  
                   <button class="btn btn-primary btn-sm  btn4" type="submit" >Search</button>
                    </div>

                  </div>
                </div>

                </div> 
                    </form>

                   

                  </div>


                 </div>



                    <div class="table-responsive">
                      <table id="example" class="table table-bordered table-hover display nowrap margin-top-10 w-p100">
                        <thead>
                            <tr>
                                <th>User</th>
                                <th>DOB</th>
                                <th>Id No.</th>
                                <th>Id Document</th>
                                <!-- <th>Pan No.</th>
                                <th>Pan Photos</th>
                              -->
                                <th>Status </th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                             @if($users->count()>0)
                                 @php
                                   $i=1;
                                 @endphp
                                @foreach($users as $user)

                                @php
                                 $co= DB::table('country')->where('phonecode',$user->country)->first();
             
                                @endphp
                            <tr>
                                
                                    <td class="w-150">
                                        <p class="mb-0">
                                          <a href="#"><strong>{{$user->first_name.' '.$user->last_name}}</strong></a><br>
                                          <small class="sidetitle">{{$user->username}}</small><br>
                                          <small class="sidetitle">{{$user->email}}</small><br>
                                          
                                        </p>
                                       <!--   <p class="mb-0">{{$user->username}}</p>  -->
                                    </td>
                           
                                <td>{{$user->dob}}</td>

                                  <td>{{$user->adhaar_number}}</td>
                                
                                <td class="w-150">
                                  <a href="{{asset('public/uploads/doc/'.$user->adhaar_front)}}" target="_blank"><img src="{{asset('public/uploads/doc/'.$user->adhaar_front)}}" class="img-thumbnail" alt="..." style="width: 50px;margin-right: 5px;">

                                  </a> 
                                
                            {{--<a href="{{asset('public/uploads/kyc_doc/'.$user->adhaar_back)}}" target="_blank"><img src="{{asset('public/uploads/kyc_doc/'.$user->adhaar_back)}}" class="img-thumbnail" alt="..." style="width: 50px;">

                                  </a>--}}
                                </td>

                                {{--
                                 <td>{{$user->pancard_number}}</td>

                                   <td >
                                  <a href="{{asset('public/uploads/kyc_doc/'.$user->pan_front)}}" target="_blank"><img src="{{asset('public/uploads/kyc_doc/'.$user->pan_front)}}" class="img-thumbnail" alt="..." style="width: 50px;margin-right: 5px;">

                                  </a> 
                                
                             <a href="{{asset('public/uploads/kyc_doc/'.$user->pan_back)}}" target="_blank"><img src="{{asset('public/uploads/kyc_doc/'.$user->pan_back)}}" class="img-thumbnail" alt="..." style="width: 50px;">

                                  </a> 
                                </td>
                                --}}
                                <td> @if($user->status=='approve')
                                    <span class="badge badge-pill badge-success">Approved</span>
                                    @elseif($user->status=='reject')
                                    <span class="badge badge-pill badge-danger">Rejected</span>
                                    @else
                                    <span class="badge badge-pill badge-warning">Pending</span>
                                    @endif
                                  </td>
                                <td>{{dateFormat($user->created_at)}}</td>
                               

                                 <td class="text-center">
                                            <div class="list-icons d-inline-flex">
                                             
                                                <div class="list-icons-item dropdown">
                                                    <a href="#" class="list-icons-item dropdown-toggle" data-bs-toggle="dropdown">Actions </a>
                                                    <div class="dropdown-menu dropdown-menu-end">
                                                       

                                                        <div class="dropdown-divider"></div>

                                                        <a title="Approve" class="dropdown-item" href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#approveModel{{$user->id}}"> <i class="text-success fa fa-check"></i> Approve</a>

                                                        <a title="Reject" class="dropdown-item" href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#rejectModel{{$user->id}}"> <i class="text-danger fa fa-close"></i> Reject</a>

                                                     
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                <div class="modal fade" id="rejectModel{{$user->id}}" tabindex="-1" role="dialog">
                                <div class="modal-dialog" role="document">
                                  <div class="modal-content">
                                    <div class="modal-header">
                                      <h5 class="modal-title">Reject KYC Request</h5>
                                      <button class="btn btn-sm btn-light"  data-bs-dismiss="modal"><i class='fa fa-close'></i></button>
                                    </div>
                                    <form action="{{route('kyc.request.reject')}}" method="post"   enctype="multipart/form-data">
                                        @csrf
                                    <div class="modal-body">
                                        <input type="hidden" name="id" value="{{$user->id}}">
                                        <div class="form-group">
                                          <label>Description</label>
                                          <textarea name="description" class="form-control" rows="3"></textarea>
                                        </div>
                                        </div>
                                        <div class="modal-footer">
                                          <button type="submit" class="btn btn-info btn_action">Reject</button>
                                        </div>
                                      </form>
                                  </div>
                                </div>
                              </div>
                                <div class="modal fade" id="approveModel{{$user->id}}" tabindex="-1" role="dialog">
                                  <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                      <div class="modal-header">
                                        <h5 class="modal-title">Accept KYC Request</h5>
                                        <button class="btn btn-sm btn-light"  data-bs-dismiss="modal"><i class='fa fa-close'></i></button>
                                      </div>
                                      <form action="{{route('kyc.request.accept')}}" method="post"   enctype="multipart/form-data">
                                        @csrf
                                      <div class="modal-body">
                                        <input type="hidden" name="id" value="{{$user->id}}">
                                   
                                        <div class="form-group">
                                          <label>Description</label>
                                          <textarea name="description" class="form-control" rows="3"  required=""></textarea>
                                        </div>
                                        </div>
                                        <div class="modal-footer">
                                          <button type="submit" class="btn btn-info btn_action">Approve</button>
                                        </div>
                                        </form>
                                    </div>
                                  </div>
                                </div>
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