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
                                <li class="breadcrumb-item active" aria-current="page">Franchise Wallet</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
  <!-- Main content -->
    <section class="content">
       <div class="row">
    
           <div class="col-12 col-lg-12 col-xl-12">

      <section class="invoice printableArea">
      <div class="row">
    
      <div class="col-12">
        <div class="page-header">
        <h2 class="d-inline"><span class="fs-20">Franchise Wallet</span></h2>
         
        </div>
      </div>
      <!-- /.col -->
      </div>
        @php
        $usr=\App\Models\User::where('id',$franchise->user_id)->first();
        @endphp

      <div class="row">
        <div class="col-sm-12 invoice-col mb-15">
        <div class="invoice-details row no-margin">
        
          <div class="col-md-6 col-lg-6 mb-15"><b>Franchise Id: </b>{{$usr->username}}</div>
          <div class="col-md-6 col-lg-6 mb-15"><b>Franchise Balance: </b>{{$franchise->balance}}</div>
          {{--<div class="col-md-6 col-lg-6 mb-15"><b>Sponsor Id: </b>{{$usr->username}}</div>
          <div class="col-md-6 col-lg-6 mb-15"><b>Phone Number: </b>{{$user->phone_no}}</div>--}}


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
              <h4 class="box-title">Franchise Wallet Form</h4>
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
                        <label class="form-label">Transaction Type  <span class="text-danger">*</span></label>
                        <div class="input-group-prepend">
                                    <select class="btn form-control group-select-left" name="type">
                                    <option value="add">Add</option>
                                    <option value="sub">Subtract</option>
                                    </select>
                                </div>
                      </div>
                    </div>

                   <div class="col-md-6">
                       <div class="form-group">
                         <label class="form-label">Amount<span class="text-danger">*</span></label>
                          <input type="text" name="amount" title="Amount required" required class="form-control " placeholder="Amount required" />
                      </div>
                    </div> 
                    
                    <div class="col-md-6">
                      <div class="form-group">
                        <label class="form-label">Transaction Id  <span class="text-danger">*</span></label>
                         <input type="text" name="txn_id" title="Transaction required" required class="form-control " placeholder="Transaction id required" />
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label class="form-label">Upload Screenshot  <span class="text-danger">*</span></label>
                        <input type="file" name="image" id="image" class="form-control " title="Screenshot required"  accept=".png, .jpg, .jpeg"  required>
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
               <input type="hidden" name="user_id" value="{{$usr->id}}">
               <input type="hidden" name="franchise_id" value="{{$franchise->id}}">
              <!-- /.box-body -->
              <div class="box-footer text-center">
             <button type="submit" class="btn btn-primary btn4" id="formvalidate" data-form="managefranchiseform">
                   Save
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
<!--Wallet list-->

<section class="content">
          <div class="row">
              
            

          

            <div class="col-12">

            
              <div class="box">
                <div class="box-header with-border">
                  <h3 class="box-title">Franchise Wallet List</h3>
                  <h6 class="box-subtitle"></h6>
                </div>
                <!-- /.box-header -->
                <div class="box-body">
                   
                    <div class="table-responsive">
                       <table id="dtable_1" class="table table-bordered table-hover display nowrap margin-top-10 w-p100">
                        <thead>
                            <tr>
                                 <th>Sr. No. </th>
                                 <th>User  </th> 
                                 {{--<th>Phone No. </th>--}}
                                 <th>Transaction Id </th>  
                                 <th>Note </th>
                                 <th>Amount </th>
                                 <th>Screenshot </th>
                                 <th>Type </th>
                                 <th>Date</th>
                                  {{--<th>Status</th>
                                <th>Actions</th>--}}
                            </tr>
                        </thead>
                        <tbody>
                          
                          @foreach($franchi as $i=>$franch)
                          @php
                          $user=\App\Models\User::where('id',$franch->user_id)->first();
                          @endphp
                          <tr>
                         <td>{{$i+1}}</td>
                          <td>{{$user->first_name}} {{$user->last_name}}</td>
                          <td>{{$franch->transaction_id}}</td>
                          <td>{{$franch->notes}}</td>
                          <td>{{$franch->amount}}</td>
                          <td>
                            <img src="{{asset('public/uploads/franch_images/'.$franch->image)}}" class="img-responsive w-25">
                          </td>
                          <td class="@if($franch->type='add') text-success @else text-danger @endif">{{$franch->type}}</td>
                            
                          <td>{{ $franch->created_at->format('Y-m-d') }}</td>

                          {{--<td>
                            @if($franch->status=1)
                              Active
                            @else
                              Inactive
                            @endif
                           </td>
                            
                            <td><a href="{{url('admin/user/franchise-wallet/'.$franch->id)}}" class="btn btn-md btn-info">Action</a></td>--}}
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
<!--wallet list end-->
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
            url: "{{route('franchise.wallet.save')}}",
            data:formData,
            cache:false,
            contentType: false,
            processData: false,
            success: function(resp) {
                resp=JSON.parse(resp);
                if(resp.valid==1){
                    redirect_notify(resp.msg,"Please wait a moment..",window.location.reload(),"success");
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

