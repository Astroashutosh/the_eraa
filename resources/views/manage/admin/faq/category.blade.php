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

                                <li class="breadcrumb-item active" aria-current="page">{{ $page_title }}</li>

                            </ol>

                        </nav>

                    </div>

                </div>

                

            </div>

        </div>


        <!-- Main content -->

        <section class="content">

          <div class="row">

            <div class="col-12">

              <div class="box">

                <div class="box-header with-border">

                  <h3 class="box-title"></h3>

                  <a href="javascript:void(0)" class="btn btn-sm btn-success pull-right" data-bs-toggle="modal" data-bs-target="#myModal">

                    <i class="fa fa-plus"></i> Add New FAQ Category</a>

                  <h6 class="box-subtitle"></h6>

                </div>

                <!-- /.box-header -->

                <div class="box-body">

                 <div class="row">

               
                    <div class="table-responsive">

                       <table id="example" class="table table-bordered table-hover display nowrap margin-top-10 w-p100">

                        <thead>

                            <tr>

                                 <th>Sr. No. </th>

                                 <th>Category </th>

                                 <!-- <th>Image </th> -->

                                <th>Actions </th>

                            </tr>

                        </thead>

                        <tbody>

                          @if(!empty($faq_ctg))
                          @foreach($faq_ctg as $key=>$ctg)
                            <tr>
                              <td>{{$key+1}}</td>
                              <td>{{$ctg->category}}</td>
                              {{--<td><img src="{{asset('public/uploads/faq/'.$ctg->image)}}" style="width: 100px;height: 100px"></td>--}}
                              <td>
                                <div class="row">
                                  <div class="col-md-2">
                                    <button type="button" data-bs-toggle="modal" data-bs-target="#myModal-{{$ctg->id}}" class="btn btn-sm btn-success"><i class="fa fa-edit"></i></button>
                                  </div>&nbsp;
                                  <div class="col-md-2">
                                    <button type="submit" data-id="{{base64_encode($ctg->id)}}" data-type="<?=base64_encode("delete")?>" class="btn btn-sm btn-danger submit"><i class="fa fa-trash"></i></button>
                                  </div>
                                </div>
                                   <div id="myModal-{{$ctg->id}}" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="comLabel" aria-hidden="true">
                                    <div class="modal-dialog">
                                     <form method="post" id="form"  action="{{url('admin/update-faq-ctg')}}" enctype="multipart/form-data" class="form6"> 

                                        @csrf    
                                         <input type="hidden" name="id" value="{{base64_encode($ctg->id)}}">
                                      <input type="hidden" name="type" value="<?=base64_encode("update")?>">
                                        <div class="modal-content">
                                          <div class="modal-header">
                                            <h4 class="modal-title" id="comLabel">Update faq category</h4>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                          </div>
                                          <div class="modal-body">
                                            @csrf
                                            <div class="box-body">
                                              <div class="row">
                                                <div class="col-md-12">
                                                  <label class="form-label">Category <span class="text-danger">*</span></label>
                                                  <input type="text" name="ctg" title="FAQ category" value="{{$ctg->category}}" class="form-control" placeholder="Enter category name"/>
                                                   {{--<label class="form-label">Image <span class="text-danger">*</span></label>
                                                  <input type="file" name="image" class="form-control"/>--}}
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
                            @else



                             <tr>

                               <td colspan="9" class="text-center">

                                 No records found

                               </td>

                             </tr>

                            @endif

                            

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

    <form method="post" id="form"  action="{{url('admin/add_faq_ctg')}}" enctype="multipart/form-data" class="form6"> 
    @csrf    

      <div class="modal-content">

        <div class="modal-header">

          <h4 class="modal-title" id="comLabel">Add faq category</h4>

          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>

        </div>

        

        <div class="modal-body">

                @csrf


              <div class="box-body">

                

                <div class="row">

                  <div class="col-md-12">

                 

                    <label class="form-label">Category <span class="text-danger">*</span></label>

                   <input type="text" name="ctg" title="FAQ category" class="form-control" placeholder="Enter category name"/>

                 
                    {{--<label class="form-label">Image <span class="text-danger">*</span></label>
                    <input type="file" name="image" class="form-control"/>--}}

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

  

$(document).on('click', '.submit', function(e)

{
     e.preventDefault();

      swal({

        title: 'Are you sure ?',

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

            url:"{{url('admin/update-faq-ctg')}}",

            data:{id:id,_token:_token,type:type},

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