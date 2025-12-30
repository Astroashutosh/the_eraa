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
                                <li class="breadcrumb-item active" aria-current="page">Inactive List</li>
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
                  <h3 class="box-title">Inactive Member List</h3>
                  <h6 class="box-subtitle"></h6>
                </div>
                <!-- /.box-header -->
                <div class="box-body">
                   <div class="row">
                 
                  <div class="col-md-12">
                   
                  <form  method="post" id="searchform">
                
                <div class="row">
                  <div class="col-md-3">
                     <div class="form-group ">
                      <label>By name, email,phone </label>
                      <input type="text" class="form-control" name="uname" placeholder="Search by username, email, phone no ...">
                       
                     </div>
                    
                  </div>
                  <div class="col-md-3">
                  <div class="form-group ">
                  <label>Country</label>         
                     <select class="form-select form-control select2" name="country"  >
                      <option value="">Select Country</option>
                       @foreach(getCountry() as $country)
                         <option value="{{$country->phonecode}}">{{$country->nicename}}</option>
                       @endforeach
                     </select>
                </div>  
              </div>

              <div class="col-md-3">
                  <div class="form-group ">
                  <label>Status</label>         
                     <select class="form-select form-control" name="status"  >
                       
                         <option value="">Select</option>
                      
                         <option value="0">Inactive</option>
                         <option value="2">Blocked</option>
                         <option value="3">Suspended</option>
                  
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
                                <!--  <th>Image </th> -->
                                 <th>User  </th>                                   
                                 <th>Position </th>                              
                                <th>Country/Phone No. </th>                               
                                <th>Sponsor Info </th>
                                <th>Packages </th>
                                <th>Status</th>
                                <th>Registion Date </th>
                                <th>MPIN  </th>
                                <th>Actions  </th>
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
      


@endsection


@section('scripts')

<script src="https://cdnjs.cloudflare.com/ajax/libs/clipboard.js/2.0.10/clipboard.min.js"></script>


<script type="text/javascript">



load_ajax_data();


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
          ajax: "{{ url('admin/get-inactive-members')}}?uname="+uname+"&country="+country+"&status="+status,
          columns: [
             
              { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },           
              { data: '',name:'users.username' },  
              { data: 'position',name:'users.position' },
              { data: 'phone_no' ,name:'users.phone_no'},               
              { data: ' ' ,name:'users.username'},
              { data: '',name:'users.position' },
              { data: ' ' ,name:'status'},       
              { data: 'date',name:'date' },
              { data: 'mpin',name:'mpin' },     
              { data: '',name:'users.email' },    
               
             
          ],
          
           "autoWidth": false,              
                'columnDefs': [
                   { // options
                        'targets': -9,
                        'defaultContent': '-',
                        'searchable': true,
                        'orderable': false,                       
                        'className': 'w-150',
                        'render': function (data, type, row, meta){
                           return '<p class="mb-0">'+
                                 '<a href="#"><strong>'+row.full_name+'</strong></a><br>'+
                                 '<small class="sidetitle">'+row.username+'</small><br>'+
                                  '<small class="sidetitle">'+row.email+'</small><br>'+
                              '</p><p class="mb-0"><a href="javascript:void(0)" class="btn btn-xs btn-primary cpl'+row.id+'" onclick="getLoginUrl('+row.id+')" data-bs-toggle="tooltip" data-placement="top"  title="Copy Login Link" data-clipboard-text="'+row.magicloginlink+'" > Login </a> </p>'
                        }
                    },
                    { 
                        'targets': -8,
                        'defaultContent': '-',
                        'searchable': true,
                        'orderable': false,                       
                        'className': '',
                        'render': function (data, type, row, meta){
                           if(row.position=='L')
                           {
                             return '<span class="badge badge-pill badge-info">Left</span>';
                           }
                           else if(row.position=='R'){
                             return '<span class="badge badge-pill badge-primary">Right</span>';
                           }
                           
                        }
                    },
                    { // options
                        'targets': -7,
                        'defaultContent': '-',
                        'searchable': true,
                        'orderable': false,                       
                        'className': 'w-150',
                        'render': function (data, type, row, meta){
                           return '<strong>'+row.country_name+'</strong><br>'+
                                 '<span>'+row.phone_no+'</span>'
                                
                            
                        }
                    },
                     { // options
                        'targets': -6,
                        'defaultContent': '-',
                        'searchable': true,
                        'orderable': false,                       
                        'className': 'w-150',
                        'render': function (data, type, row, meta){
                           return '<p class="mb-0">'+
                                 '<a href="#"><strong>'+row.sponsor_name+'</strong></a><br>'+
                                 '<small class="sidetitle">'+row.sponsor_username+'</small><br>'+
                                  '<small class="sidetitle">'+row.sponsor_email+'</small><br>'+
                              '</p>'
                        }
                    },
                     { // options
                        'targets': -5,
                        'defaultContent': '-',
                        'searchable': true,
                        'orderable': false,                       
                        'className': '',
                        'render': function (data, type, row, meta){
                           return '<p class="mb-0">'+row.packages+'</p>'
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
                        'targets': -4,
                        'defaultContent': '-',
                        'searchable': true,
                        'orderable': false,                       
                        'className': '',
                        'render': function (data, type, row, meta){

                          var resp="";
                           if(row.status==1)
                           {
                             resp += '<span class="badge badge-pill badge-success">Active</span>';
                           }
                           else{
                              resp  += '<span class="badge badge-pill badge-danger">Inactive</span>';
                           }
                            if(row.is_block=='yes'){
                             resp = '<span class="badge badge-pill badge-danger">Blocked</span>';
                           }
                            if(row.is_suspend=='yes'){
                              resp += '<span class="badge badge-pill badge-warning">Suspended</span>';
                           }
                           

                           if(row.email_verified==0)
                           {
                            resp +=  '<br> <span class="badge badge-pill badge-warning btn-xs">Email Not  Verified</span>';
                            resp += '<br><br> <a class="btn btn-xs badge-pill btn-danger resendVemail" href="javascript:void(0)" data-uid="'+row.id+'" >Resend Verification </a>';
                           }

                           if(row.email_verified==1)
                           {
                            resp +=  '<br><br> <span class="badge badge-pill badge-success btn-xs">Email Verified</span>';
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
                                      '<a href="{{url('admin/profile/')}}/'+row.id+'" class="dropdown-item"> Edit Profile</a>';

                                      if(row.status ==0)
                                       {
                                       actions +=' <a href="javascript:void" class="dropdown-item updateUt" data-id="'+row.id+'" data-status="1" data-title="active this user">Mark as active </a> ';
                                       }

                                       if(row.is_suspend =='yes')
                                       {
                                        actions +='<a href="javascript:void(0)" class="dropdown-item updateUt" data-status="3" data-title=" unsuspend this account" data-id="'+row.id+'"> Unsuspend Account</a>';
                                       }
                                        if(row.is_block =='yes')
                                       {
                                        actions += '<a href="javascript:void(0)" class="dropdown-item updateUt" data-status="2" data-title=" unblock this account"  data-id="'+row.id+'"> Unblock Account </a>';
                                       }
                                       actions +='<a href="{{url('/admin/user/tree/')}}/'+row.username+'" class="dropdown-item">Genealogy</a>';

                                     
                                       

                                 


                               
                                  actions +='</div>'+
                                 '</div>'+
                              '</div>';
                             return actions;  
                          
                          
                        }
                    },

                    
                    ]
      });
}
  
$(document).on('click', '.updateUt', function(e)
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




</script>

@endsection