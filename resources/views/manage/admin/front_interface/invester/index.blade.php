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

                                <li class="breadcrumb-item active" aria-current="page">{{$page_title}}</li>

                            </ol>

                        </nav>

                    </div>

                </div>

                

            </div>

        </div>

      <section class="content">

          <div class="row">

           

            <div class="col-12">

                <div class="box">

                
                <div class="box-header with-border">

                  <h3 class="box-title">{{$page_title}}</h3>

                  <a href="javascript:void(0)" class="btn btn-sm btn-success pull-right" data-bs-toggle="modal" data-bs-target="#myModal" >
                    <i class="fa fa-plus"></i> Add New Invester</a>

                  <h6 class="box-subtitle"></h6>

                </div>
       


                <div class="box-body">

                    <div class="table-responsive">

                    	<table id="example" class="table table-bordered table-hover display nowrap margin-top-10 w-p100">

                        <thead>

                             <tr>                                  

                                    <th>Name</th>

                                    <th>Designation</th>
                                    <th>Description</th>

                                    <th>Image</th>

                                    <th>Action</th>

                              </tr>

                        </thead>

                        <tbody>

                                    @foreach($team as $pack)

                                     <tr>

                                      <td>{{$pack->name}}</td>

                                        <td>{{$pack->designation}}</td>
                                        <td >{{substr($pack->description,0,100)}}...</td>

                                         <td><img src="{{asset('public/uploads/invester/'.$pack->image)}}" style="width: 50px;">

                                     </td>

                                    

                                            <td>

                                                <button type="button" data-bs-toggle="modal" data-bs-target="#myModal-{{$pack->id}}" class="btn btn-primary btn-xs "><i class="fa fa-edit"></i></button>
                                                  <a href="javascript:void(0)" class="btn btn-danger btn-xs delete" data-id="{{$pack->id}}" data-list="investor_board"><i class="fa fa-trash"></i></a>
                                                  <div id="myModal-{{$pack->id}}" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="comLabel" aria-hidden="true">
                                    <div class="modal-dialog">
                                    <form method="POST" action="{{route('invester.update',$pack->id)}}" enctype="multipart/form-data" class="form">

                                        @csrf    
                                       
                                        <div class="modal-content">
                                          <div class="modal-header">
                                            <h4 class="modal-title" id="comLabel">Update Invester Details</h4>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                          </div>
                                          <div class="modal-body">
                                            @csrf
                                            <div class="box-body">
                                              <div class="row">
                                                <div class="col-md-12">
                                                 <div class="form-group">

                    <label class="form-label">Name<span class="text-danger">*</span></label>

                   <input type="text" name="name" title="name rquired" required="" class="form-control " placeholder="Name" value="{{$pack->name}}"  />

                  </div>

                 
                   <div class="form-group">

                    <label class="form-label">Designation<span class="text-danger">*</span></label>

                   <input type="text" name="designation" title="name rquired" required="" class="form-control " placeholder="Name" value="{{$pack->designation}}"  />

                  </div>
                   <div class="form-group">

                    <label class="form-label">About   <span class="text-danger">*</span></label>

                    <textarea class="form-control" name="description" rows="5">{!!$pack->description!!}</textarea>

                  </div>

                 
                   <div class="form-group">

                        <label> Image</label>

                        <input type="file" name="image" id="image" class="form-control " onchange="readURL(this)" title=" image required"  accept=".png, .jpg, .jpeg" />

                        <i>(<b>Note: image dimension should be 172x166px</b>)</i>

                        <br>

                          <img id="imagePreview" class="img-thumbnail"  src="{{asset('public/uploads/invester/'.$pack->image)}}" style="width: 100px;">

                          

                  </div>
                                                  
                                                </div>
                                              </div>
                                            </div>
                                          </div>
                                          <div class="modal-footer text-center">
                                            <button type="submit" class="btn btn-sm btn-success">Update</button>
                                          </div>
                                        </div>
                                      </form>
                              </div>
                            </div>
                                            </td>

                                     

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

        <!-- /.content -->

      





<div id="myModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="comLabel" aria-hidden="true">

    <div class="modal-dialog">

   <form method="POST" action="{{route('invester.save')}}" enctype="multipart/form-data" class="form">

    @csrf    

      <div class="modal-content">

        <div class="modal-header">

          <h4 class="modal-title" id="comLabel">Invester Details</h4>

          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>

        </div>

        

        <div class="modal-body">

                @csrf


              <div class="box-body">

                

                <div class="row">

                  <div class="col-md-12">

                 

                      <div class="form-group">

                    <label class="form-label">Name<span class="text-danger">*</span></label>

                   <input type="text" name="name" title="name rquired" required="" class="form-control " placeholder="Name." />

                  </div>
                     <div class="form-group">

                    <label class="form-label">Designation   <span class="text-danger">*</span></label>

                   <input type="text" name="designation" title="name rquired" required="" class="form-control " placeholder="designation    ." />

                  </div>

                   <div class="form-group">

                    <label class="form-label">About   <span class="text-danger">*</span></label>

                    <textarea class="form-control" name="description" rows="5"></textarea>

                  </div>

                 

                     <div class="form-group">

                    <label> Image</label>

                        <input type="file" name="image" id="imagePreview" onchange="readURL(this)" class="form-control " title="Rating image required"  accept=".png, .jpg, .jpeg" />

                        <i>(<b>Note: image dimension should be 350x250px</b>)</i>

                        <br>

                          <img id="imagePreview" class="img-thumbnail"  src="" style="width: 100px;">

                  </div>

                  </div>
                 

                </div>

              </div>

        </div>

        <div class="modal-footer text-center">

          <button type="submit" class="btn btn-success btn-sm" >Add</button>

        </div>

 

      </div>

    </form>

      <!-- /.modal-content -->

    </div>

    <!-- /.modal-dialog -->

  </div>


@endsection





@section('scripts')

<script type="text/javascript">



 function readURL(input) {

                if (input.files && input.files[0]) {

                    var reader = new FileReader();

                    reader.onload = function(e) {

                        $(this).find('#imagePreview').attr('src', e.target.result);

                        $('#imagePreview').hide();

                        $('#imagePreview').fadeIn(650);

                    }

                    reader.readAsDataURL(input.files[0]);

                }

            }

</script>
<script>
  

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