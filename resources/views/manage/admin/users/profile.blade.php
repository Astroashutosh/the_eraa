@extends('layouts.admin.app')
@section('title')
    | {{ $page_title }}
@endsection
@section('content')


<style>
  b,p,.col-md-6{
    font-size:1.2rem;
  }
  </style>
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
        <div class="col-12 col-lg-5 col-xl-4">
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
             
              <!-- <span class="description-text">DIRECT REFERRALS</span> -->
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
        </div>
           <div class="col-12 col-lg-7 col-xl-8">

      <section class="invoice printableArea">
      <div class="row">
    
      <div class="col-12">
        <div class="page-header">
        <h4 class="d-inline"><span class="fs-18">User Profile</span></h4>
        <div class="pull-right text-end">
          <h6 class="fs-14">{{dateFormat($user->created_at)}}</h6>
        </div>  
        </div>
      </div>
      <!-- /.col -->
      </div>
      {{--
      <div class="row invoice-info">
      <div class="col-md-6 invoice-col">
        <strong>From</strong> 
        <address>
        <strong class="text-blue fs-24">Crypto Admin</strong><br>
        <strong class="d-inline">124 Lorem Ipsum, Suite 478,  Dummuy, USA 123456</strong><br>
        <strong>Phone: (00) 123-456-7890 &nbsp;&nbsp;&nbsp;&nbsp; Email: info@example.com</strong>  
        </address>
      </div>
      <!-- /.col -->
      <div class="col-md-6 invoice-col text-end">
        <strong>To</strong>
        <address>
        <strong class="text-blue fs-24">Doe Shina</strong><br>
        124 Lorem Ipsum, Suite 478, Dummuy, USA 123456<br>
        <strong>Phone: (00) 789-456-1230 &nbsp;&nbsp;&nbsp;&nbsp; Email: conatct@example.com</strong>
        </address>
      </div>
      <!-- /.col -->
      
      <!-- /.col -->
      </div>

     
      <div class="row">
        <div class="col-sm-12 invoice-col mb-15">
        <div class="invoice-details row no-margin">
          <div class="col-md-6 col-lg-6 mb-15"><b>Father's Name: </b>{{$user->father_name}}</div>
          <div class="col-md-6 col-lg-6 mb-15"><b>D.O.B: </b>{{$user->dob}}</div>
        
          <div class="col-md-6 col-lg-6 mb-15"><b>Nominee Name: </b>{{$user->nominee}}</div>
          <div class="col-md-6 col-lg-6 mb-15"><b>Nominee Relation: </b>{{$user->relation}}</div>
        
          
          
         
          
        </div>
      </div>
      </div>
 --}}

      <div class="row">
        <div class="col-sm-12 invoice-col mb-15">
        <div class="invoice-details row no-margin">
        
          <div class="col-md-6 col-lg-6 mb-15"><b>Zip : </b>{{$user->pincode}}</div>
          <!-- <div class="col-md-6 col-lg-6 mb-15"><b>Area Locality: </b>{{$user->area_locality}}</div> -->
          <div class="col-md-6 col-lg-6 mb-15"><b>Address: </b>{{$user->address}}</div>
         
          <div class="col-md-6 col-lg-6 mb-15"><b>City: </b>{{$user->city}}</div>
           <div class="col-md-6 col-lg-6 mb-15"><b>State: </b>{{$user->state}}</div>

           {{--
            <div class="col-md-6 col-lg-6 mb-15"><b>Country: </b>{{$country}}</div>
            --}}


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

{{--
        <div class="row">
        <div class="col-sm-12 invoice-col mb-15">
        <div class="invoice-details row no-margin">
        
          <div class="col-md-6 col-lg-6 mb-15"><b>Pan No: </b>{{strtoupper($user->pan_no)}}</div>

          <div class="col-md-6 col-lg-6 mb-15"><b>Verification Status: </b> @if($user->pan_status=='pending')
            <span class="badge badge-pill badge-warning">Pending</span>
            @elseif($user->pan_status==='verified')
            <span class="badge badge-pill badge-sucess">Verified</span>
            @elseif($user->pan_status==='rejected')
              <span class="badge badge-pill badge-danger">Rejected</span>
            @endif
          </div>

        @if($user->pan_status=='pending')
          <div class="col-md-6 col-lg-6 mb-15">
          <a href="javascript:void(0)"  data-type="pan"  data-id="{{$user->id}}" data-status="verified"  data-title="  verify PAN"  class="btn btn-xs btn-info updateU">Mark as Verify PAN</a>
          <a href="javascript:void(0)"  data-type="pan"  data-id="{{$user->id}}" data-status="rejected" data-title="  reject PAN verification" class="btn btn-xs btn-danger updateU">Reject PAN Verification</a>

          </div>
        @endif  
        
          
          
          
        </div>
      </div>
      </div>
--}}

      <div class="row">
        <div class="col-sm-12 invoice-col mb-15">
        <div class="invoice-details row no-margin">
          
          <div class="col-md-6 col-lg-6 mb-15"><b>Bank Name: </b>{{$user->bank_name}}</div>
          <div class="col-md-6 col-lg-6 mb-15"><b>IFSC: </b>{{$user->ifsc}}</div>
          <div class="col-md-6 col-lg-6 mb-15"><b>Bank Branch: </b>{{$user->bank_branch}}</div>
          <div class="col-md-6 col-lg-6 mb-15"><b>Account No. : </b>{{$user->account_no}}</div>

           <div class="col-md-6 col-lg-6 mb-15"><b>Verification Status: </b> 

            @if($user->bank_status=='pending')
            <span class="badge badge-pill badge-warning">Pending</span>
            @elseif($user->bank_status==='verified')
            <span class="badge badge-pill badge-success">Verified</span>
            @elseif($user->bank_status==='rejected')
              <span class="badge badge-pill badge-danger">Rejected</span>
            @endif

          </div>
             <div class="col-md-6 col-lg-6 mb-15">
             <b>Passbook Photo : </b>
               <a target="_blank" href="{{url('public/uploads/doc/'.$user->passbook)}}">
                 <img  class="img img-responsive img-thumbnail"   src="{{asset('public/uploads/doc/'.$user->passbook)}}" style="width: 200px;">
               </a>
             </div>

             @if($user->bank_status=='pending') 
              <div class="col-md-6 col-lg-6 mb-15">
             <a href="javascript:void(0)"  data-type="bank" data-id="{{$user->id}}" data-title="  verify bank account" data-status="verified" class="btn btn-xs btn-info updateU">Mark as Verify Bank Account</a><br>
       

           </div>
           <div class="col-md-6 col-lg-6 mb-15">
           <a href="javascript:void(0)" data-type="bank" data-id="{{$user->id}}" data-status="rejected" data-title="  reject bank account verification" class="btn btn-xs btn-danger updateU">Reject Bank Account Verification</a>
</div>
           @endif
          
        </div>
      </div>
      </div>


      {{--
      <div class="row">
      <div class="col-12 table-responsive">
        <table class="table table-bordered">
        <tbody>
        <tr>
          <th>#</th>
          <th>Description</th>
          <th>Serial #</th>
          <th class="text-end">Quantity</th>
          <th class="text-end">Unit Cost</th>
          <th class="text-end">Subtotal</th>
        </tr>
        <tr>
          <td>1</td>
          <td>Milk Powder</td>
          <td>12345678912514</td>
          <td class="text-end">2</td>
          <td class="text-end">$26.00</td>
          <td class="text-end">$52.00</td>
        </tr>
        
        </tbody>
        </table>
      </div>
      <!-- /.col -->
      </div>
      --}}
    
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
</script>
@endsection