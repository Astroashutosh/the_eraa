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
                                <li class="breadcrumb-item active" aria-current="page">CMS</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
        <!-- Main content -->
        <section class="content">
          <div class="row">
            <div class="col-lg-12 col-12">
            <div class="box">
            <div class="box-header with-border">
              <h4 class="box-title">Our Clients</h4><a  data-bs-toggle="modal" href="javascript:void(0)"  data-bs-target="#roadMapModel" class="btn btn-sm btn-success pull-right " ><i class="fa fa-plus"></i> Add New Client</a>
            </div>


                <div class="box-body">


                 <div class="table-responsive">
                      <table id="example" class="table table-bordered table-hover display nowrap margin-top-10 w-p100">
                        <thead>
                             <tr>

                                    <th class="text-center">Sr. </th>
                                     <th>Name </th>

                                    <th class="text-center">Logo</th>

                                    <th class="text-center">Actions </th>
                                </tr>
                        </thead>
                        <tbody>
                              @if($maps->count()>0)
                                 @php
                                   $i=1;
                                 @endphp
                                @foreach($maps as $key=>$pack)
                                 <tr>

                                     <td  class="text-center">

                                        {{$key+1}}.</td>

                                   <td>{{$pack->brand}}</td>
                                      <td class="text-center">
                                        <img src="{{asset('public/uploads/clients/'.$pack->brand_logo)}}" style="width: 50px;"></td>

                                      <td class="text-center">



                                        <a href="javascript:void(0)" class="btn btn-danger btn-xs delete" data-id="{{$pack->id}}" data-list="our_clients"><i class="fa fa-trash"></i></a>



                                        </td>

                                 </tr>
                                @endforeach

                                @endif




                        </tbody>

                    </table>
                    </div>
                </div>

            </div>
            <!-- /.box -->
        </div>
            <!-- /.col -->
          </div>
          <!-- /.row -->
        </section>
        <!-- /.content -->


         <div id="roadMapModel" class="modal center-modals fade" tabindex="-1" role="dialog" aria-labelledby="comLabel" aria-hidden="true">
    <div class="modal-dialog">
         <form method="post" id="form"   action="{{route('add.clients')}}" enctype="multipart/form-data" class="form6">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title" id="comLabel">Add Client Logo</h4>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
                @csrf

              <div class="box-body">
                <div class="form-group">
                    <div class="row clearfix">
                        <div class="col-md-12">
                            <label>Client Name <span class="text-danger">*</span></label>
                        <input type="text" name="brand"  required="" class="form-control " placeholder="Name" />
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <div class="row clearfix">
                        <div class="col-md-12">
                            <label> Logo <span class="text-danger">*</span></label>
                        <input type="file" name="logo"  required="" class="form-control" onchange="readURL(this)" placeholder="Name" />
                         <!-- <i>(<b>Note: image dimension should be 350x250px</b>)</i> -->

                        <br>

                         <img id="imagePreview" class="img-thumbnail"  src="" style="width: 100px;">
                        </div>
                    </div>
                </div>
              </div>

        </div>
        <div class="modal-footer text-center">
          <button type="submit" class="btn btn-success " >Save</button>
        </div>
      </div>
    </form>
      <!-- /.modal-content -->
    </div>

    <!-- /.modal-dialog -->

  </div>
@endsection
@section('scripts')
<script>
    function readURL(input) {

                if (input.files && input.files[0]) {

                    var reader = new FileReader();

                    reader.onload = function(e) {

                        $('#imagePreview').attr('src', e.target.result);

                        $('#imagePreview').hide();

                        $('#imagePreview').fadeIn(650);

                    }

                    reader.readAsDataURL(input.files[0]);

                }

            }

            $(document).on('click', '.delete', function(e)
{
     e.preventDefault();
     
      swal({
        title: 'Would you like to proceed?',
        text: "Once deleted could not be restore ",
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
        var list=$(this).attr('data-list');
          $elm=$(this);
          $elm.hide();
          $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');        
           $.ajax({
            method:"POST",
            url:"{{route('admin.delete')}}",
            data:{id:id,list:list,_token:_token},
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
     
            return false;
        }
    })
    
});

</script>

@endsection