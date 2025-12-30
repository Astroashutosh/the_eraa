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
                                <li class="breadcrumb-item active" aria-current="page">FAQ List</li>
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
                  <h3 class="box-title">FAQs</h3>
                   <a href="{{route('add.faq')}}" class="btn btn-sm btn-success pull-right " >
                   	<i class="fa fa-plus"></i> Add New FAQ</a>
                  <h6 class="box-subtitle"></h6>
                </div>
                 <form method="post" action="{{url('admin/add/cms_details')}}">
                    @csrf

                <div class="box-body">
                    <div class="row">
                        
                            <div class="form-group">
                                <label>Title</label>
                                <input type="text" name="faq_heading"  class="form-control" value="{{$cms->faq_heading}}">
                                
                            </div>
                            <div class="form-group">
                                <label>Description</label>
                                <textarea name="faq_description" class="form-control" >{!!$cms->faq_description!!}</textarea>
                                
                            </div>

                        
                    </div>
                </div>
                <div class="box-footer text-center">

               <input type="hidden" name="type" value="faq">

                <button type="submit" class="btn btn-primary btn4 btn-sm"  >

                 Save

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
                            <th>Sr. No.</th>
                            <th>Category</th>
                            <th>Question</th>
                            <th>Answer</th>
                            <th>Action</th>
                          </tr>
                        </thead>
                        <tbody>
                          @foreach($faq as $i=>$faq)
                          <tr>
                            <td>{{$i+1}}</td>
                            <td>{{!empty($faq->ctg)?getFaqCtg($faq->ctg)->category:""}}</td>
                            <td>{{substr($faq->question,0,20)}}...</td>
                            <td><?=substr($faq->answare,0,50)?>...</td>
                            <td class="text-center">
                              <a href="{{url('admin/update_faqs/'.$faq->id)}}" class="btn btn-primary"><i class="fa fa-edit"></i></a>
                              <button type="button" class="btn btn-danger submit" data-id="{{$faq->id}}"><i class="fa fa-trash"></i></button>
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

 

          $elm=$(this);

          $elm.hide();

          $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');        

           $.ajax({

            method:"POST",

            url:"{{url('admin/delete-faq')}}",

            data:{id:id,_token:_token},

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