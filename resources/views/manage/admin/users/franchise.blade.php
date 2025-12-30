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
                                <li class="breadcrumb-item active" aria-current="page">Profile</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
  <!-- Main content -->
    <section class="content">
       <div class="row">
        {{--<div class="col-12 col-lg-5 col-xl-4">
         <div class="box box-widget widget-user">
          <!-- Add the bg color to the header using any of the bg-* classes  {{userPic($user->id)}} -->
          <div class="widget-user-header bg-img bbsr-0 bber-0" style="background: url('../images/gallery/full/10.jpg') center center;" data-overlay="5">
            <h3 class="widget-user-username text-white">{{$user->first_name.' '.$user->last_name}}</h3>
            <h6 class="widget-user-desc text-white">{{$user->username}}</h6>
          </div>
          <div class="widget-user-image">
            <img class="rounded-circle" src="{{asset('public/uploads/user/'.$user->image)}}" alt="User Avatar">
          </div>
          <div class="box-footer">
            <div class="row">
            <div class="col-sm-12">
              <div class="description-block">
             
              <span class="description-text">DIRECT REFERRALS</span>
              </div>
              <!-- /.description-block -->
            </div>
            <!-- /.row -->
          </div>
          </div>
          <div class="box">
          <div class="box-body box-profile">
            <div class="row">
            <div class="col-12">
              <div>
                <p>Email :<span class="text-gray ps-10">{{$user->email}}</span> </p>
                <p>UserId :<span class="text-gray ps-10">{{$user->username}}</span> </p>
                <p>Phone No. :<span class="text-gray ps-10">{{$user->phone_no}}</span></p>
                <p>D.O.B. :<span class="text-gray ps-10">{{$user->dob}}</span></p>
                <p>Address :<span class="text-gray ps-10">{{$user->address}}</span></p>
                <p>Status :<span class="text-gray ps-10">
                  @if($user->status==1)                       
                    <span class="badge badge-pill badge-success">Active</span>
                   @elseif($user->is_block=='yes')
                            <span class="badge badge-pill badge-danger">Blocked</span>
                    @elseif($user->is_suspend=='yes')
                              <span class="badge badge-pill badge-warning">Suspended</span>
                     @else
                              <span class="badge badge-pill badge-danger">Inactive</span>
                      @endif      
                </span></p>
              </div>
            </div>
           
            <div class="col-12">
            </div>
            </div>
          </div>
          <!-- /.box-body -->
          </div>
      
       
        </div>
        </div>--}}
           <div class="col-12 col-lg-12 col-xl-12">

      <section class="invoice printableArea">
      <div class="row">
    
      <div class="col-12">
        <div class="page-header">
        <h2 class="d-inline"><span class="fs-20">User Profile</span></h2>
         
        </div>
      </div>
      <!-- /.col -->
      </div>
        @php
        $usr=\App\Models\User::where('id',$user->referral_id)->first();
        @endphp

      <div class="row">
        <div class="col-sm-12 invoice-col mb-15">
        <div class="invoice-details row no-margin">
        
          <div class="col-md-6 col-lg-6 mb-15"><b>First Name: </b>{{$user->first_name}}</div>
          <div class="col-md-6 col-lg-6 mb-15"><b>Last Name: </b>{{$user->last_name}}</div>
          <div class="col-md-6 col-lg-6 mb-15"><b>Sponsor Id: </b>{{$usr->username}}</div>
          <div class="col-md-6 col-lg-6 mb-15"><b>Phone Number: </b>{{$user->phone_no}}</div>


           {{--<div class="col-md-6 col-lg-6 mb-15">
             <b>Document : </b>
             <br>
               <a target="_blank" href="{{url('public/uploads/doc/'.$user->document)}}">
                 <img  class="img img-responsive img-thumbnail"   src="{{asset('public/uploads/doc/'.$user->document)}}" style="width: 200px;">
               </a>
             </div>--}}
        </div>
      </div>
      </div>



      <div class="row">
        <div class="col-sm-12 invoice-col mb-15">
        <div class="invoice-details row no-margin">
          
          <div class="col-lg-12 col-12">
            <div class="box">
            <div class="box-header with-border">
              <h4 class="box-title">Franchise Form</h4>
            </div>
            <!-- /.box-header -->
               <form method="post" id="managefranchiseform" enctype="multipart/form-data" class="form">
                @csrf
              <div class="box-body">
                  <div class="row">
                    <div class="alert alert-danger error-msg alert-dismissible" style="display: none" >
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        <ul></ul> 
                      </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label class="form-label">Store Address  <span class="text-danger">*</span></label>
                      <textarea type="text" name="store_address" title="Store Address rquired" required="" class="form-control " placeholder="Store Address "></textarea>
                      </div>
                    </div>

                   <div class="col-md-6">
                       <div class="form-group">
                         <label class="form-label">Notes<span class="text-danger">*</span></label>
                         <textarea type="text" name="notes" title="Notes required" required="" class="form-control " placeholder="Notes "></textarea>
                      </div>
                    </div> 
                   
                   
                  </div>
              
             
              </div>
               <input type="hidden" name="user_id" value="{{$user->id}}">
              <!-- /.box-body -->
              <div class="box-footer text-center">
             <button type="submit" class="btn btn-primary btn4" id="formvalidate" data-form="managefranchiseform">
                   Assign Franchise
                </button>
              </div>  
            </form>
            </div>
            <!-- /.box -->      
        </div> 

          
          
          
        </div>
      </div>
      </div>


 
    
    </section>
             

           </div>
       </div>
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
        var type=$(this).attr('data-type');
          $elm=$(this);
          $elm.hide();
          $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');        
           $.ajax({
            method:"POST",
            url:"{{route('admin.user.status')}}",
            data:{id:id,status:status,type:type,_token:_token},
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
  
$("#managefranchiseform").submit(function(e)
{    e.preventDefault();
        $elm=$(".btn4");
        $elm.hide();
        $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');
        $form=$(this);
        var formData = new FormData(this);
        $.ajax({
            method: 'POST',
            url: "{{route('franchise.save')}}",
            data:formData,
            cache:false,
            contentType: false,
            processData: false,
            success: function(resp) {
                resp=JSON.parse(resp);
                if(resp.valid==1){
                    redirect_notify(resp.msg,"Please wait a moment..",resp.url,"success");
                 }else{
                    notify(resp.msg,"error");
                    }
                $(".submit-loading").remove();
                $elm.show();
                return false;
            },
            error: function (xhr) {
              $(".submit-loading").remove();
              $elm.show();
              $('.error-msg').show();
              $('.error-msg ul').html('');
              $.each(xhr.responseJSON.errors, function(key,value) {
              $('.error-msg ul ').append('<li>'+value+'</li');
            }); 
           },
        });
});
</script>
@endsection

