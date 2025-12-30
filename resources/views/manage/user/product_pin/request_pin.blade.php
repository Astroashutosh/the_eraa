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
                    <h4>Generate Product Pin </h4>
                    <div class="card-header-form">
                     {{-- @if(!$logs)--}}
                         <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#pinModel" class="btn btn-xs btn-primary pull-right tn" ><i class="fa fa-plus"></i> Generate Pin</a>
                    {{--  @else
                          <p>You have already purchased the package.</p>
                      @endif --}}
                    </div>
                  </div>
                    <div class="card-body p-2">
                    <div class="table-responsive">
                      <table class="table table-bordered  table-striped1" id="example">
                        <thead>
                               <tr>
                               <th  align="center">Sr. No.</th>
                                <th  class="">Number Of Pin</th>
                            
                                <th  class="">Price</th>
                                <th  class="">PV</th>
                                <th  class="">Total Price</th>
                                <th  class="">Total PV</th>
                                <th  class=""> Date</th>
                               <!--  <th  class="">Status</th>
                                <th  class="">Action</th> -->
                            </tr>
                            </thead>
                      <tbody>
                        @if($pins->count()>0)
                            @php
                            $i=1;
                             $style='';
                            @endphp
                            @foreach($pins as $pin)
                        @if($pin->status == 1)
                            @php
                            $style= 'style="background-color:rgba(94, 199, 94, 0.59);"';
                            @endphp
                      @elseif($pin->status == 2)
                            $style= 'style="background-color:rgba(236, 121, 40, 0.33);"';
                       @endif
                               <tr class="odd gradeX" >
                                <td align="center">
                                       {{$i++}}.
                                </td>
                                <td>{{$pin->no_of_pin}}</td>
                             
                                <td>{{ $gen->symbol.' '.$pin->amount}}</td>
                                <td>{{ $pin->pv}}</td>
                                 <td>{{ $gen->symbol.' '.$pin->total_amount}}</td>
                                <td>{{ $pin->total_pv}}</td>
                                 
                                    <td>{{dateFormat($pin->created_at)}}</td>
                                 {{--  <td>
                                     @if($pin->status == 1)
                                       <span class="badge badge-success"><i class = "fa fa-check-circle" ></i> </span>
                                        @elseif($pin->status == 2)
                                        <span class="badge badge-danger ">  rejected </span>
                                        @else
                                         <span class="badge badge-warning btn-warning ">  pending </span>
                                        @endif
                                </td>
                                 <td>
                                    @if($pin->status == 1)
                                       --
                                        @else
                                         <a href="javascript:void(0);" title="Delete Request" class="deleteRequest  badge btn-danger btn-xs" data-id="{{$pin->id}}" style="color: #fff"> Delete</a>
                                        @endif
                                      </td>--}}
                                </tr>
                             @endforeach
                                @endif
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>
 
<div class="modal fade" id="pinModel" tabindex="-1" role="dialog">
          <div class="modal-dialog" role="document">
            <div class="modal-content">
              <div class="modal-header border-bottom">
                <h5 class="modal-title">Generate Pin</h5>
              </div>
              <div class="modal-body">
                <form id="ManageRequestPin"method="post" enctype="multipart/form-data">
                  @csrf

                  <div class="form-group text-center">
                    
                    <label class="price-heading">Wallet Bonus : <b>{{$userWallet->balance.' '.general()->earning_currency}}</b></label>
                  
                  </div>
                  <div class="form-group"><label>No Of Pin<span class="text-danger">*</span></label>
                      <div class="input-group " >
                      <input type="number"  placeholder = "Enter No. of Pin" class = "form-control" name = "no_of_pin" id = "no_of_pin" onkeyup="sumAmount()" title = "Enter No. of Pin!" value="1" required>
                        <div class="input-group-append">
                          <div class="input-group-text">
                            <i class="fas fa-fill-drip"></i>
                          </div>
                        </div>
                      </div>
                  </div>

                <div class="row"> 
                <div class="col-sm-6"> 
                 <div class="form-group"><label>   Price ({{$gen->symbol}})<span class="text-danger">*</span></label>
                    <input type="text"  placeholder = "Enter amount" class = "form-control" name = "amount"  title = "Pin price is required" onkeyup="sumAmount()"  required>
                      <i class="text-danger"><b>Note: 1 {{$gen->symbol}}  = {{$point?$point->value:'0'}} PV</b></i>   
                  </div>
              </div>
              <div class="col-sm-6">
                  <div class="form-group"><label>  PV<span class="text-danger">*</span></label>
                    <input type="text"  placeholder = "Enter pv" class = "form-control" name = "pv"  title = "PV is required"  value="0" readonly required>
                  </div>
              </div>
                </div>
                <div class="row"> 
                <div class="col-sm-6"> 
                 <div class="form-group"><label>Total Price ( {{$gen->symbol}})<span class="text-danger">*</span></label>
                    <input type="text"  placeholder = "amount" class = "form-control" name = "total_amount" value="0"  readonly>
                       
                  </div>
              </div>
              <div class="col-sm-6">
                  <div class="form-group"><label>Total PV<span class="text-danger">*</span></label>
                    <input type="text"  placeholder = "pv" class = "form-control" name = "total_pv"    value="0" readonly >
                  </div>
              </div>
                </div>


                <div class="form-group">
                    <label class="text-danger">
                      <b>Note:</b><br>
          -> You can generate  transaction pin by using wallet bonus <br>
          
                    </label>
                  </div>

                  <div class="modal-footer">
                    <button type="submit" class="btn btn-info dark"  id="formvalidate" data-form="ManageRequestPin">Generate</button>
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
@endsection
@section('scripts')
<script type="text/javascript">


 function sumAmount(){   

  var rate= "{{$point->value}}"; 
  var amount=($("input[name='amount']").val() !="")?parseFloat($("input[name='amount']").val()):0;       
  var qty=($("input[name='no_of_pin']").val() !="")?parseFloat($("input[name='no_of_pin']").val()):0;       
  var total_pv=amount*rate;   
  $("input[name='pv']").val(total_pv);
  $("input[name='total_amount']").val(amount*qty);
  $("input[name='total_pv']").val(total_pv*qty);
}

//Request Pin
$("#ManageRequestPin").submit(function(e)
{
    e.preventDefault();
    $elm=$(".dark");
    $elm.hide();
    $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');
    $form=$(this);
    var formData = new FormData(this);
    $.ajax({
        type: 'POST',
        url: "{{route('user.submit.pin.product.request')}}",
        data:formData,
        cache:false,
        contentType: false,
        processData: false,
        success: function(resp) {
            resp=JSON.parse(resp);
            if(resp.success){
                redirect_notify(resp.message," ","","success");
            }else{
                 notify(resp.message,"info");
            }
            $(".submit-loading").remove();
            $elm.show();
        },
        error: function(data) {
        }
    });
});
//approve pin req
$(document).on('click','.deleteRequest',function () {
    $elm=$(this);
     swal({
        title: 'Warning',
        text: " Are You Sure to Delete?",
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
            var id=$(this).attr('data-id');
            $elm.hide();
            $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');
             $.ajax({
                        type : 'POST',
                        url : "{{route('user.pin.request.delete')}}",
                        data :  {
                              id : id,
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
});
</script>
@endsection
