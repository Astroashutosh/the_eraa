
@extends('layouts.user.app')
@section('title')
    | {{ $page_title }}
@endsection
@section('content')


 <section class="section">
          <ul class="breadcrumb breadcrumb-style ">
            <li class="breadcrumb-item">
              <h4 class="page-title m-b-0">{{ $page_title }}</h4>
            </li>
          
            <li class="breadcrumb-item">
              <a href="">
                <i data-feather="home"></i></a>
            </li>
           
          </ul>
          <div class="section-body">
            
            <div class="row">
             
              <div class="col-12">
                <div class="card">
                  <div class="card-header">
                    <h4> Transfer Pin</h4>
                    <div class="card-header-form">
                         
                   
                    </div>
                  </div>
                    <div class="card-body p-2">

                    <div class="row">
                        <div class="col-sm-4 "></div>
                        <div class="col-sm-4 ">
                                <label for="username">Enter User Id <span class="text-danger">*</span></label>
                               <input type="text" name="user_id" id="username1" class="form-control" placeholder="UserId">
                                 <p class="ustatus text-info"></p>
                        </div>
                    </div>

                    <div class="table-responsive">
                      <table class="table table-bordered  table-striped1" id="example">
                        <thead>
                               <tr>
                                <th  width="10px"> <input type="checkbox" name="checkedall" id = "bump-offer"
                                  /></th>
                                <th>Pin</th>
                                  <th  class="">Package</th>
                                <th> Price</th>
                                <th> PV</th>
                               <!--  <th  class="">User</th> -->
                                <th>Transferred By</th>
                                <th>Transfer Date </th>
                                <th>Used </th>
                                <!-- <th  class="">Action</th> -->


                            </tr>

                            </thead>
                      <tbody>
                        @if($pins->count()>0)
                              @php
                            $i=1
                            @endphp
                            @foreach($pins as $pin)
                               <tr class="@if($pin->status == 1) bg-success @endif" >
                                    <td width="10px">
                                       @if($pin->status == 1)
                                        X
                                        @else
                                            <input type="checkbox" id="checked_id[{{$i++}}]" name="checked_id[]" class="checkbox" value="{{$pin->id}}"/>
                                      @endif

                                     
                                    </td>
                                    <td>{{$pin->pin_code}}</td>
                                    <td>{{$pin->title}}</td>
                                    <td>{{ $gen->symbol.' '.$pin->price}}</td>
                                    <td>{{ $pin->pv}}</td>
                                    <td>
                                    @if($pin->allot_by !='')
                                      {{getUserName($pin->allot_by)}}
                                    @endif
                                    </td>

                                   <td>{{dateFormat($pin->updated_at)}}</td>
                                   <td>
                                 @if($pin->status == 1)
                                        <i class = "fa fa-check-circle" style="color: green;"></i>
                                    @else
                                        <i class = "fa fa-times-circle" style="color: red;"></i>
                                    @endif
                                </td>
                                </tr>

                             @endforeach

                                @endif
                        </tbody>
                         
                      </table>
                    </div>
                   
                      <button type="button" class="btn btn-danger btn-submit TransferPinToUser" >Transfer Pin</button>
                     
                  </div>
                </div>
              </div>
            </div>
           
          </div>
        </section>
   
   

@endsection

@section('scripts')


<script type="text/javascript">

 
//approve pin req
$(document).on('click','.TransferPinToUser',function () {
    $elm=$(this);
    var request = [];
    var user_id=$("#username1").val();
    if(user_id == "" )
    {
          notify("Please enter user id first","warning");

    }
    else
    {
    $.each($("input[name='checked_id[]']:checked"), function(){
        request.push($(this).val());
    });
    if(request.length > 0)
    {
          swal({
        title: 'Warning',
        text: " Are You Sure to Approve?",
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
            $elm=$(this);
            var _token = $("meta[name='csrf-token']").attr("content");
            $elm.hide();
            $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');
             $.ajax({
                        type : 'POST',
                        url : "{{route('user.pin.transfer')}}",
                        data :  {
                              ids : request,
                              user_id : user_id,
                             _token : _token,
                        },
                        success : function(data)
                        {
                            $(".submit-loading").remove();
                            $elm.show();
                            var data = jQuery.parseJSON(data);
                            if(data.success)
                            {
                                redirect_notify(data.message," ","","success");
                            }
                            else
                            {
                                notify(data.message,"info");
                                return false;
                            }

                            return false;
                        }
                    });


        }
    })

    }
    else
    {
         notify("Select Atleast One User To Tranfer Coupon! ","info");
         return false;
    }
   }

});

  $(document).on('click','#bump-offer',function ()
    {
        var check = $(this).is(":checked");
        if(check)
        {
            $(".checkbox").prop("checked", true);
        }
        else
        {
            $(".checkbox").prop("checked", false);
        }
    });

 $(document).on('input','#username1',function() {
                var search_name = $('#username1').val();
                var token = "{{csrf_token()}}";
                $.ajax({
                    type: "POST",
                    url:"{{route('get.ajax_user')}}",
                    data:{
                        'name': search_name ,
                        '_token' : token
                    },
                    success:function(data){
                        //console.log(data);
                        $(".ustatus").html(data);
                    }
                });
            });
 
</script>
@endsection