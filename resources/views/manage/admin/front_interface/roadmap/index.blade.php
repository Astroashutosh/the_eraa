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

                                <li class="breadcrumb-item active" aria-current="page">Raodmap List</li>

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

                  <h3 class="box-title">Roadmap</h3>

                    <a href="javascript:void(0)" class="btn btn-sm btn-success pull-right" data-bs-toggle="modal" data-bs-target="#myModal" >

                    <i class="fa fa-plus"></i> Add New Roadmap </a>

                  <h6 class="box-subtitle"></h6>

                </div>
                <form method="post" action="{{url('admin/add/cms_details')}}">
                    @csrf

                <div class="box-body">
                    <div class="row">
                        
                            <div class="form-group">
                                <label>Title</label>
                                <input type="text" name="roadmap_heading"  class="form-control" value="{{$cms->roadmap_heading}}">
                                
                            </div>
                            <div class="form-group">
                                <label>Description</label>
                                <textarea name="roadmap_description" class="form-control" >{!!$cms->roadmap_description!!}</textarea>
                                
                            </div>
                        
                    </div>
                </div>
                <div class="box-footer text-center">

               <input type="hidden" name="type" value="roadmap">

                <button type="submit" class="btn btn-primary btn4 btn-sm"  >

                  </i> Save

                </button>

              </div> 
              </form>
            </div>

                <div class="box">

             

                <div class="box-body">

                    <div class="table-responsive">

                        <table id="example" class="table table-bordered table-hover display nowrap margin-top-10 w-p100">

                        <thead>

                             <tr>                                  

                                    <th>Month/Year</th>

                                    <th>Description</th>

                                    <th>Action</th>

                              </tr>

                        </thead>

                        <tbody>

                                    @foreach($roadmap as $pack)

                                     <tr>

                                      <td>{{date('F Y',strtotime($pack->year))}}</td>

                                        <td>{{$pack->description}}</td> 

                                     
                                    

                                            <td>
                                                <button type="button" data-bs-toggle="modal" data-bs-target="#myModal-{{$pack->id}}" class="btn btn-primary btn-xs "><i class="fa fa-edit"></i></button>
                                                <a href="javascript:void(0)" class="btn btn-danger btn-xs delete" data-id="{{$pack->id}}" data-list="roadmap"><i class="fa fa-trash"></i></a>
                                              <div id="myModal-{{$pack->id}}" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="comLabel" aria-hidden="true">
                                    <div class="modal-dialog">
                                      <form method="POST" action="{{route('roadmap.update',$pack->id)}}" enctype="multipart/form-data" class="form"> 

                                        @csrf    
                                       
                                     
                                        <div class="modal-content">
                                          <div class="modal-header">
                                            <h4 class="modal-title" id="comLabel">Update Roadmap Details</h4>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                          </div>
                                          <div class="modal-body">
                                            @csrf
                                            <div class="box-body">
                                              <div class="row">
                                                <div class="col-md-12">
                                                     <div class="form-group">

                    <label class="form-label">Year<span class="text-danger">*</span></label>

                   <input  type="month" name="year" title="Month/year required" required="" class="form-control " placeholder="Year." value="{{ date('Y-m', strtotime($pack->year)) }}">


                  </div>
                                                  
                  <div class="form-group">

                    <label class="form-label">Description<span class="text-danger">*</span></label>

                   <textarea  type="text" name="description" title="name rquired" required="" class="form-control " placeholder="Description.">{{$pack->description}}</textarea>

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

   <form method="POST" action="{{route('roadmap.save')}}" enctype="multipart/form-data" class="form">

    @csrf    

      <div class="modal-content">

        <div class="modal-header">

          <h4 class="modal-title" id="comLabel">Add Roadmap Details</h4>

          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>

        </div>

        

        <div class="modal-body">

                @csrf


              <div class="box-body">

                

                <div class="row">

                  <div class="col-md-12">
                

                  <div class="form-group">

                    <label class="form-label">Year<span class="text-danger">*</span></label>

                   <input  type="month" name="year" title="Month Year required" required="" class="form-control " placeholder="Year.">

                  </div>


                
                   <div class="form-group">

                    <label class="form-label">Description<span class="text-danger">*</span></label>

                   <textarea  type="text" name="description" title="name rquired" required="" class="form-control " placeholder="Description."></textarea>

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


