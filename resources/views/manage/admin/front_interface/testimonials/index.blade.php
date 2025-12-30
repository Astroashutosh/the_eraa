@extends('layouts.admin.app')

@section('title')

    | {{ $page_title }}

@endsection

@section('content')

<!-- Content Header (Page header) -->

       

      <section class="content">

          <div class="row">

            <div class="col-12">

              <div class="box">

                <div class="box-header with-border">

                  <h3 class="box-title">Sliders</h3>

                 

                  <h6 class="box-subtitle"></h6>

                </div>

              <form method="POST" action="{{route('save.testimonials')}}" enctype="multipart/form-data" class="form">

            @csrf

                <div class="box-body">

                    <div class="row">

                      @if (count($errors) > 0)

               <div class="alert alert-danger">

                  <strong>Whoops!</strong> There were some problems with your input.

                  <ul>

                     @foreach ($errors->all() as $error)

                     <li>{{ $error }}</li>

                     @endforeach

                  </ul>

               </div>

               @endif

                    </div>





               <!--  <div class="row">



                            <div class="col-sm-6">

                                <div class="form-group">

                                    <label>Username</label>

                                    <input type="text" name="name"  class="form-control " title="Name  required"  value="{{$vdo?$vdo->name:''}}" />

                                </div>

                            </div>







                             <div class="col-sm-6">

                                <div class="form-group">

                                    <label>Address</label>

                                    <input name="address" class="form-control" value="{{$vdo?$vdo->address:''}}">

                                </div>

                            </div>

                </div> -->







                    <div class="row">



                     

                    <div class="form-group col-sm-6">

                              <label>Image</label>



                      <input type="file" name="image" class="form-control " title="Image required"  accept=".png, .jpg, .jpeg" />



                      <!--   <i>(<b>Note: Image dimension should be 545x414px</b>)</i> -->

                        <br>

                        @if(!empty($vdo) && $vdo->image)

                          <img  class="img-thumbnail"  src="{{asset('public/uploads/testi/'.$vdo->image)}}" style="width: 100px;">

                        @endif 

                            </div>

                            

                             <!-- <div class="col-sm-6">

                                <div class="form-group">

                                    <label>Message</label>

                                    <textarea name="message" class="form-control">{{$vdo?$vdo->message:''}}</textarea>

                                </div>

                            </div> -->



                              <input type="hidden" name="id" value="{{$vdo?$vdo->id:''}}">

                    </div>

                </div>

                <div class="box-footer text-center">

                @if(!empty($vdo) )

                <button type="submit" class="btn btn-info btn4 btn-sm"  >

                  Update 

                </button>

                @else

                   <button type="submit" class="btn btn-primary btn4 btn-sm"  >

                   Submit

                </button>

                @endif

              </div> 

              </form>

            </div>

                    <div class="box">

                <div class="box-body">

                    <div class="table-responsive">

                      <table id="example" class="table table-bordered table-hover display nowrap margin-top-10 w-p100">

                        <thead>

                             <tr>                                  

                                    <th>Sr.no.</th>

                                    <th>Image</th>

                                    <!-- <th>User</th>

                                    <th>Address</th>

                                    <th>Message</th> -->

                                    

                                    <th>Action</th>

                              </tr>

                        </thead>

                        <tbody>

                                    @foreach($sliders as $key=>$pack)

                                     <tr>

                                      <td>{{$key+1}}.</td>

                                        <td>  <img  class="img-thumbnail"  src="{{asset('public/uploads/testi/'.$pack->image)}}" style="width: 100px;"></td>





                                          <!-- <td>{{$pack->name}}</td>

                                          <td>{{$pack->address}}</td>

                                          <td>{!! Str::limit($pack->message, 50, ' ...') !!}</td> -->

                                           <td>

                                           <a href="{{url('admin/testimonials/'.$pack->id)}}" class="btn btn-success btn-xs " >Edit</a>

                                          

                                           <a href="javascript:void(0)" class="btn btn-danger btn-xs delete" data-id="{{$pack->id}}" data-list="testimonials">Delete</a>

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



@endsection

@section('scripts')

<script type="text/javascript">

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