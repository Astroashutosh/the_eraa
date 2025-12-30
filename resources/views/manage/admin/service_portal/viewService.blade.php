@extends('layouts.admin.app')
@section('content')

<!-- Main content -->
<section class="content">
    <div class="row">
        <div class="col-12">
            <div class="box">
                <div class="box-header with-border">
                    <h3 class="box-title">Service Details</h3>
                    <h6 class="box-subtitle"></h6>
                </div>
                <!-- /.box-header -->
                <div class="box-body">
                    <div class="row">

                        <table class="table table-striped table-bordered table-hover">
                            <tr>
                                <th>Title</th>
                                <td><b>Detail</b></td>
                            </tr>
                            <tr>
                                <th>Category:</th>
                                <td>{{$ads->category}}</td>
                            </tr>
                            <tr>
                                <th>Sub category:</th>
                                <td>{{$ads->sub_category}}</td>
                            </tr>
                            <tr>
                                <th>Company Name</th>
                                <td>{{$ads->company_name}}</td>
                            </tr>




                            <tr>
                                <th>Email</th>
                                <td>{{$ads->email}} </td>
                            </tr>

                            <tr>

                                <th>Contact</th>
                                <td> {{$ads->contact}} </td>
                            </tr>

                            <tr>

                                <th>Address</th>
                                <td>{{$ads->address}} </td>
                            </tr>
                            <tr>

                                <th>Image</th>
                                <td>@if(!empty($ads->image))
                                    @php $j=0;@endphp

                                    @foreach(json_decode($ads->image) as $gal)
                                    <div class="row gall_list_{{$j}}" style="margin-bottom:5px">
                                        <div class="col-sm-11">
                                            <label>&nbsp;</label>
                                            <img src="{{asset('public/uploads/ads/'.$gal)}}" style="width: 100px;">
                                        </div>
                                    </div>
                                    @endforeach
                                    @else

                                    @endif
                                </td>
                            </tr>

                            <tr>

                                <th>Status</th>
                                <td>{{$ads->status}}
                                </td>
                            </tr>
                            <tr>
                                <th>Description</th>
                                <td>
                                    {{$ads->description}}
                                </td>
                            </tr>
                        <tr>
                            <td></td>
                        @if($ads->status == 'pending')
                                <td>

                                    <a href="javascript:void(0)" class="btn btn-success   service-action"
                                        data-id="{{$ads->id}}" data-status="approve"
                                        data-title="approve this request">Approve</a>

                                    <a href="javascript:void(0)" class="btn btn-danger  service-action"
                                        data-id="{{$ads->id}}" data-status="reject"
                                        data-title="reject this request">Reject</a>
                                    </td>
                                @endif
                        </tr>
                    </div>
                    <!-- /.box -->
                </div>
                <!-- /.col -->
            </div>
            <!-- /.row -->
</table>
</div>
</div>
</section>
<!-- /.content -->



@endsection
@section('scripts')


<script>
$(document).on('click', '.service-action', function(e)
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
            url:"{{route('service_status')}}",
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


@include('manage.admin.scripts')
@endsection