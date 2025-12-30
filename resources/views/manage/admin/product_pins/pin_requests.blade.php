@extends('layouts.admin.app')
@section('title')
    | {{ $page_title }}
@endsection
@section('content')
<!-- Content Header (Page header) -->
<style type="text/css" media="screen">
  .per_check,.grant_all {
    position: absolute;
    left: 63%!important;
    opacity: none!important;
}
/* The container */
.lbldiv {
  display: block;
  position: relative;
  padding-left: 35px;
  margin-bottom: 15px;
  cursor: pointer;
  font-size: 22px;
  -webkit-user-select: none;
  -moz-user-select: none;
  -ms-user-select: none;
  user-select: none;
}
/* Hide the browser's default checkbox */
.lbldiv input {
  position: absolute;
  opacity: 0;
  cursor: pointer;
  height: 0;
  width: 0;
}
/* Create a custom checkbox */
.checkmark {
  position: absolute;
  top: 0;
  left: 0;
  height: 20px;
  width: 20px;
  background-color: #eee;
}
/* On mouse-over, add a grey background color */
.lbldiv:hover input ~ .checkmark {
  background-color: #ccc;
}
/* When the checkbox is checked, add a blue background */
.lbldiv input:checked ~ .checkmark {
  background-color: #2196F3;
}
/* Create the checkmark/indicator (hidden when not checked) */
.checkmark:after {
  content: "";
  position: absolute;
  display: none;
}
/* Show the checkmark when checked */
.lbldiv input:checked ~ .checkmark:after {
  display: block;
}
/* Style the checkmark/indicator */
.lbldiv .checkmark:after {
  left: 9px;
  top: 5px;
  width: 5px;
  height: 10px;
  border: solid white;
  border-width: 0 3px 3px 0;
  -webkit-transform: rotate(45deg);
  -ms-transform: rotate(45deg);
  transform: rotate(45deg);
}
label.lbldiv.texttop {
    font-size: 16px!important;
    margin-bottom: -25px!important;
}
.table > tbody > tr > td, .table > tbody > tr > th {
    padding: 7px;
    vertical-align: middle;
}
</style>
  <!-- Main content -->
        <section class="content">
          <div class="row">
            <div class="col-12">
              <div class="box">
                  <div class="box-header with-border">
                  <h3 class="box-title">Pin Requests</h3>  <button class="btn btn-success btn-sm pull-right ApprovePINReq" ><i class = "fa fa-check"></i> Approve Request</button>
                  <h6 class="box-subtitle"></h6>
                </div>
                <!-- /.box-header -->
                <div class="box-body">
                       @if (count($errors) > 0)
                <div class="row">
                    <div class="col-md-010">
                        <div class="alert alert-danger alert-dismissible">
                            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                            <h4><i class="fa fa-exclamation-triangle" aria-hidden="true"></i> Alert!</h4>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif
                    <div class="table-responsive">
                      <table id="example" class="table table-bordered table-hover display nowrap margin-top-10 w-p100">
                         <thead>
                                <tr>
                                <td align="center"> Sr. No.</td>
                                <td align="center"> 
                                   <label class="lbldiv">
                                             <input type="checkbox" name="checkedall" id = "bump-offer" class="per_check checkbox" />
                                              <span class="checkmark"></span>
                                        </label>
                                </td>
                                   <th  class="">UserId</th>
                                   <th  class="">Number Of Pin</th>
                                   <th  class="">Price </th>
                                   <th  class="">PV </th>
                                   <th  class="">Total Price </th>
                                   <th  class="">Total PV </th>
                                   <th  class="">Requested Date</th>
                                   <th  class="">Status</th>
                                   <th  class="">Action</th>
                               </tr>
                             </thead>
                        <tbody>
                                    @php
                                    $i=1;
                                     $style='';
                                    @endphp
                                @foreach($pins as $pin)
                                    @if($pin->status == 1)
                                         @php
                                         $style= '';
                                         @endphp
                                     @elseif($pin->status  == 2)
                                         @php
                                          $style= '';
                                         @endphp
                                     @endif
                                <tr class="odd gradeX" {{$style}} >
                                <td align="center">
                                 {{ $i++}}.
                                </td>
                                <td align="center">
                               @if($pin->status == 1)
                                    <i class = "fa fa-check-circle" style="color: green;"></i>
                                @elseif($pin->status == 2)
                                  <i class = "fa fa-times-circle" style="color: red;"></i>
                                @else
                                 <label class="lbldiv">
                                             <input type="checkbox" name="checked_id[]" class="per_check checkbox" value="{{$pin->id}}"/>
                                              <span class="checkmark"></span>
                                        </label>
                               @endif
                                </td>
                                <td>{{ getUserName($pin->uid) ?? '' }}</td>
                               
                                <td>{{$pin->no_of_pin}}</td>
                            
                                  <td>{{$gen->symbol.' '.$pin->amount}}</td>
                                <td>{{$pin->pv}}</td>
                                   <td>{{$gen->symbol.' '.$pin->total_amount}}</td>
                                <td>{{$pin->total_pv}}</td>
                               
                              
                              <td>{{dateFormat($pin->created_at)}}</td>
                                <td>
                                 @if($pin->status == 1)
                                        <i class = "fa fa-check-circle" style="color: green;"></i>
                                    @elseif($pin->status==2)
                                        <i class = "fa fa-times-circle" style="color: red;"></i>
                                    @else
                                     pending
                                    @endif
                                </td>
                                <td  class="">
                                   @if($pin->status == 1)
                                    --
                                     @elseif($pin->status==2)
                                       <a href="javascript:void(0);" title="Delete Request" class="delete3 btn btn-danger btn-xs" data-id="{{$pin->id}}"><i class="fa fa-times"></i> Delete</a>
                                    @else
                                      <a href="javascript:void(0);" title="Reject Request" class="RejectRequest btn btn-danger btn-xs" data-id="{{$pin->id}}"><i class="fa fa-times"></i> Reject</a>
                                    @endif
                                </td>
                            </tr><!--#31708F-->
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
        <!-- /.content -->
@endsection
@section('scripts')
    <script>
        $(document).ready(function() {
            function disableBack() { window.history.forward() }
            window.onload = disableBack();
            window.onpageshow = function(evt) { if (evt.persisted) disableBack() }
        });
    </script>
    <script type="text/javascript">
       /* $(function(){
            $('#datatable').DataTable({'ordering':false})
        })*/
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
$(document).on('click', '.RejectRequest', function(e)
{
     e.preventDefault();
      swal({
        title: 'Warning',
        text: " Are You Sure to Reject?",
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
            var id = $(this).attr("data-id");
            $elm.hide();
            $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');
                $.ajax({
                    type : 'POST',
                    url : "{{route('pin.reject')}}",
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
                           redirect_notify(data.message," ",data.url,"success");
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
$(document).on('click', '.delete3', function(e)
{
     e.preventDefault();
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
            var id = $(this).attr("data-id");
            $elm.hide();
            $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');
                $.ajax({
                    type : 'POST',
                    url : "{{route('pin.reject.delete')}}",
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
                           redirect_notify(data.message," ",data.url,"success");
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
//approve pin req
$(document).on('click','.ApprovePINReq',function () {
    $elm=$(this);
    var request = [];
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
                        url : "{{route('product.pin.approve')}}",
                        data :  {
                              ids : request,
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
         notify("Select Atleast One Request To Approve! ","info");
         return false;
    }
});
    </script>
@endsection