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
                                <li class="breadcrumb-item active" aria-current="page">Members List</li>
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
                  <h3 class="box-title">Members ({{$usercount}})</h3>
                  <h6 class="box-subtitle"></h6>
                </div>
                <!-- /.box-header -->
                <div class="box-body">
                   <div class="row">
                  <div class="col-md-12">
                  <form  method="post" id="searchform">
                <div class="row">
                     {{--
                  <div class="col-md-3">
                     <div class="form-group ">
                      <label>By name, email,phone </label>
                      <input type="text" class="form-control" name="uname" placeholder="Search by userId, email, phone no ...">
                     </div>
                  </div>
               
                  <div class="col-md-3">
                  <div class="form-group ">
                  <label>Country</label>         
                     <select class="form-select form-control select2" name="country"  >
                      <option value="">Select Country</option>
                       @foreach(getCountry() as $country)
                         <option value="{{$country->id}}"  @if($country->iso=='IN') selected @endif>{{$country->name}}</option>
                       @endforeach
                     </select>
                </div>  
              </div>
              --}}
              <div class="col-md-3">
                  <div class="form-group ">
                  <label>Status</label>         
                     <select class="form-select form-control" name="status"  >
                         <option value="">All</option>
                         <option value="1">Active</option>
                         <option value="0">Inactive</option>
                         <option value="2">Blocked</option>
                         {{--<option value="3">Suspended</option>--}}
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
                      <table id="dtable_1" class="table table-bordered table-hover display nowrap margin-top-10 w-p100">
                        <thead>
                            <tr>
                                 <th>Sr. No. </th>
                                  <!-- <th>Image </th> -->
                                 <th>User  </th>                                   
                               <!--   <th>Position </th>  -->
                                <!-- <th>Phone No. </th>                                -->
                               <!--  <th>Pan No. </th>  -->
                                <th>Sponsor Info </th>
                                <th>Status</th>
                                <th>Registion Date </th>
                                <th>Actions </th>
                            </tr>
                        </thead>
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
    <div id="update_pass_model" class="modal center-modals fade" tabindex="-1" role="dialog" aria-labelledby="comLabel" aria-hidden="true">
    <div class="modal-dialog">
         <form method="post" id="updatePassForm"    enctype="multipart/form-data" class="form6">     
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title" id="comLabel">Update Password</h4>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
                @csrf
              <div class="box-body">
                <div class="row">
                  <div class="col-md-12">                 
                    <label class="form-label">New Password <span class="text-danger">*</span></label>
                   <input type="text" id="new_pass" name="new_pass" title="Password Required" required="" class="form-control " placeholder="Enter new password" value=""  />
                   <input type="hidden" id="usernewid" name="user_id"   />
                  </div>
                </div>
              </div>
        </div>
        <div class="modal-footer text-center">
          <button type="submit" class="btn btn-success btn5" >Update Password</button>
        </div>
      </div>
    </form>
      <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
  </div>
  <!-- /.modal --> 
@endsection
@section('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/clipboard.js/2.0.10/clipboard.min.js"></script>
<script>

const csrf_token="{{csrf_token()}}";
const view_account_route="{{route('view_account')}}";
load_ajax_data('','91','');
$("#searchform").submit(function(e)
{    e.preventDefault();
        $elm=$(".btn4");
        $elm.hide();
        $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');
        var uname=$('input[name=uname').val();
        var country=$('select[name=country').val();
        var status=$('select[name=status').val();
        load_ajax_data(uname,country,status);
       $(".submit-loading").remove();
                $elm.show();  
 });
  function load_ajax_data(uname='',country='',status=''){
  $('#dtable_1').DataTable({
         processing: true,
          serverSide: true,
            destroy: true,
          "ordering": false,
          "pageLength": 100,
          "bFilter": false, 
          dom: 'Bfrtip',
          buttons: [
             'excel', 'pdf'
          ],
          ajax: "{{ url('admin/get-members')}}?uname="+uname+"&country="+country+"&status="+status,
          columns: [
              { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },           
              // { data: '',name:'users.username' },  
              { data: '',name:'users.username' },  
            //  { data: 'position',name:'users.position' },
             // { data: 'phone_no' ,name:'users.phone_no'},               
              //{ data: 'pan_no' ,name:'user_personal_details.pan_no'},
              { data: ' ' ,name:'users.username'},             
              { data: ' ' ,name:'status'},       
              { data: 'date',name:'date' },                               
              { data: '',name:'users.email' },       
          ],
           "autoWidth": false,              
                'columnDefs': [
                    // { // options
                    //     'targets': -7,
                    //     'defaultContent': '-',
                    //     'searchable': true,
                    //     'orderable': false,
                    //     'className': 'w-60',
                    //     'render': function (data, type, row, meta){
                    //       return '<a class="avatar avatar-lg status-success" href="#">'+
                    //           '<img src="{{asset('public/uploads/user/')}}/'+row.image+'" alt="...">'+
                    //           '</a>';
                    //     }
                    // },
                     { // options
                        'targets': -5,
                        'defaultContent': '-',
                        'searchable': true,
                        'orderable': false,                       
                        'className': 'w-150',
                        'render': function (data, type, row, meta){
                           return '<p class="mb-0">'+
                                 
                                 '<small class="sidetitle">'+row.username+'</small><br>'+
                                  //  '<small class="sidetitle">'+row.wallet_address+'</small><br>'+
                              '</p>'
                        }
                    },
                    // {
                    //     'targets': -7,
                    //     'defaultContent': '-',
                    //     'searchable': true,
                    //     'orderable': false,
                    //     'className': '',
                    //     'render': function (data, type, row, meta){
                    //        if(row.position=='L')
                    //        {
                    //          return '<span class="badge badge-pill badge-info">Left</span>';
                    //        }
                    //        else if(row.position=='R'){
                    //          return '<span class="badge badge-pill badge-primary">Right</span>';
                    //        }
                    //     }
                    // },
                    // { // options
                    //     'targets': -5,
                    //     'defaultContent': '-',
                    //     'searchable': true,
                    //     'orderable': false,                       
                    //     'className': 'w-150',
                    //     'render': function (data, type, row, meta){
                    //        return '<span>'+row.phone_no+'</span>'
                    //     }
                    // },
                     { // options
                        'targets': -4,
                        'defaultContent': '-',
                        'searchable': true,
                        'orderable': false,                       
                        'className': 'w-150',
                        'render': function (data, type, row, meta){
                           return '<p class="mb-0">'+
                                  
                                 '<small class="sidetitle">'+row.sponsor_username+'</small><br>'+
                                //  '<small class="sidetitle">'+row.wallet_address+'</small><br>'+
                                
                              '</p>'
                        }
                    },
                    //  { // options
                    //     'targets': -4,
                    //     'defaultContent': '-',
                    //     'searchable': true,
                    //     'orderable': false,                       
                    //     'className': 'w-150',
                    //     'render': function (data, type, row, meta){
                    //        return '<p class="mb-0">'+
                    //             +row.balance+
                    //           '</p>'
                    //     }
                    // },
                    { 
                        'targets': -3,
                        'defaultContent': '-',
                        'searchable': true,
                        'orderable': false,                       
                        'className': '',
                        'render': function (data, type, row, meta){
                            var resp="";
                           if(row.status==1)
                           {
                             resp += '<br><span class="badge badge-pill badge-success">Active</span>';
                           }
                           else{
                              resp  += '<br><span class="badge badge-pill badge-danger">Inactive</span>';
                           }
                            if(row.is_block=='yes'){
                             resp += '<br><br><span class="badge badge-pill badge-danger">Blocked</span>';
                           }
                            if(row.is_suspend=='yes'){
                              resp += '<br><br><span class="badge badge-pill badge-warning">Suspended</span>';
                           }
                           if(row.email_verified==0)
                           {
                            //resp += '<br> <span class="badge badge-pill badge-warning btn-xs">Email Not  Verified</span>';
                          //  resp +='<br><br> <a class="btn btn-xs badge-pill btn-danger resendVemail" href="javascript:void(0)" data-uid="'+row.id+'" >Resend Verification </a>';
                           }
                           if(row.email_verified==1)
                           {
                            //resp += '<br><br> <span class="badge badge-pill badge-success btn-xs">Email Verified</span>';
                           }
                           return resp;
                        }
                    },
                    { 
                        'targets': -1,
                        'defaultContent': '-',
                        'searchable': true,
                        'orderable': false,                       
                        'className': '',
                        'render': function (data, type, row, meta){
                           var  actions= '<div class="list-icons d-inline-flex">'+
                                 '<div class="list-icons-item dropdown">'+
                                    '<a href="#" class="list-icons-item dropdown-toggle" data-bs-toggle="dropdown">Actions </a>'+
                                    '<div class="dropdown-menu dropdown-menu-end">'+
                                       //'<a href="{{url('admin/profile/')}}/'+row.id+'" class="dropdown-item">  Profile</a>'+
                                       '<a href="{{url('admin/update-profile/')}}/'+row.id+'" class="dropdown-item"> Update Profile</a>' ; 
                                       actions += '<a href="javascript:void(0)" class="dropdown-item updatePass"  data-title=" update password"  data-id="'+row.id+'"> Change Password </a>';
                                      // actions += '<form method="post" action='+view_account_route+'> <input name="_token" hidden value='+csrf_token+'> <input  hidden name="user_id" value='+row.id+'> <button class="dropdown-item"> View Account</button> </form>';
                                       if(row.email_verified==0)
                                       {
                                       // actions +='<a href="javascript:void(0)" class="dropdown-item resendVemail" data-uid="'+row.id+'"> Resend Verification</a>';
                                       }
                                       if(row.is_suspend !='yes')
                                       {
                                        //actions +='<a href="javascript:void(0)" class="dropdown-item updateU" data-status="3" data-title=" suspend this account" data-id="'+row.id+'"> Suspend Account</a>';
                                       }
                                        if(row.is_block !='yes')
                                       {
                                        actions += '<a href="javascript:void(0)" class="dropdown-item updateUt" data-status="4" data-title=" block this account"  data-id="'+row.id+'"> Block Account </a>';
                                       }
                                        if(row.status ==0)
                                       {
                                      // actions +=' <a href="javascript:void" class="dropdown-item updateUt" data-id="'+row.id+'" data-status="1" data-title="active this user">Mark as active </a> ';
                                       }
                                       if(row.is_suspend =='yesn')
                                       {
                                        actions +='<a href="javascript:void(0)" class="dropdown-item updateUt" data-status="3" data-title=" unsuspend this account" data-id="'+row.id+'"> Unsuspend Account</a>';
                                       }
                                        if(row.is_block =='yes')
                                       {
                                        actions += '<a href="javascript:void(0)" class="dropdown-item updateUt" data-status="2" data-title=" unblock this account"  data-id="'+row.id+'"> Unblock Account </a>';
                                       }
                                        // actions +='<a href="javascript:void(0)" class="dropdown-item"  data-id="'+row.id+'"> Promote Account </a>';
                                       //actions +='<div class="dropdown-divider"></div>';
                                     //   actions +='<a href="{{url('/admin/user/tree/')}}/'+row.username+'" class="dropdown-item">Unilevel Tree</a>';
                                         actions +='<a href="{{url('/admin/user/binary_tree/')}}/'+row.username+'" class="dropdown-item">Binary Tree</a>';
                                       // actions +='<a href="{{url('/admin/user/franchise/')}}/'+row.id+'" class="dropdown-item"> Make Franchise </a>';
                                       actions +='';
                                  actions +='</div>'+
                                 '</div>'+
                              '</div>';
                             return actions;  
                        }
                    },
                    ]
      });
}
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
$(document).on('click', '.updatePass', function(e){
    e.preventDefault();
     var uid=$(this).attr('data-id');
        $("#usernewid").val(uid);
     $("#update_pass_model").modal('show');
});
$(document).on('click', '.updateUt', function(e)
{
     e.preventDefault();
     var status=$(this).attr('data-status');
     var title=$(this).attr('data-title');
     //alert('hello');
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
            url:"{{route('admin.user.ublockstatus')}}",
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
$(document).on('click', '.resendVemail', function(e)
{
     e.preventDefault();
        var _token = $("meta[name='csrf-token']").attr("content");
        var uid=$(this).attr('data-uid');
          $elm=$(this);
          $elm.hide();
          $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');        
           $.ajax({
            method:"POST",
            url:"{{route('admin.resend.veremail')}}",
            data:{uid:uid,_token:_token},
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
});
  function getLoginUrl(id){
  var clipboard = new ClipboardJS('.cpl'+id);
  clipboard.on('success', function(e) {
      $('.cpl'+id).attr('data-bs-original-title', 'Link Copied!');
      $('.cpl'+id).tooltip('show');
      e.clearSelection();
  });
  clipboard.on('error', function(e) {
     // console.error('Action:', e.action);
     // console.error('Trigger:', e.trigger);
  });
}


 $("#updatePassForm").submit(function(e)
{    e.preventDefault();
        $elm=$(".btn5");
        $elm.hide();
        $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');
        $form=$(this);
        var formData = new FormData(this);
        $.ajax({
            method: 'POST',
            url: "{{route('update.password.user')}}",
            data:formData,
            cache:false,
            contentType: false,
            processData: false,
            success: function(resp) {
                resp=JSON.parse(resp);
                if(resp.valid==1){
                 notify(resp.msg,"success");
                  load_ajax_data();
                  window.location.reload();
                   // redirect_notify(resp.msg,"Please wait a moment..",resp.url,"success");
                 }else{
                    notify(resp.msg,"error");
                    }
                $(".submit-loading").remove();
                $elm.show();
                return false;
            },
            error: function(data) {
            }
        });
});
</script>
@endsection