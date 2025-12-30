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
                                <li class="breadcrumb-item active" aria-current="page">Jobs</li>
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
              <h4 class="box-title">Jobs</h4>
            </div>
            <!-- /.box-header -->
              <div class="box-body">
                  <div class="form-group">
                <div class="row clearfix">



                <div class="col-sm-4 my-3">
                        <a  class="btn btn-primary btn-block rankjob" data-type='matching' href="javascript:void(0)">
                         Pairing Bonus
                         </a>
                  </div>

                    <div class="col-sm-4 my-3">
                        <a  class="btn btn-primary btn-block rankjob" data-type='roi' href="javascript:void(0)">
                       Daily Roi Job
                         </a>
                  </div>

                    

{{--

       <div class="col-sm-4 my-3">
                        <a  class="btn btn-primary btn-block rankjob" data-type='leadership_reward_generation'  href="javascript:void(0)">
                          Generate Leadership Reward  Jobs
                         </a>
                  </div>

                   <div class="col-sm-4 my-3">
                        <a  class="btn btn-primary btn-block rankjob" data-type='milestone' href="javascript:void(0)">
                         Milestone Bonus
                         </a>
                      </div>
                 

                        <div class="col-sm-4 my-3">
                        <a  class="btn btn-primary btn-block rankjob" data-type='roi' href="javascript:void(0)">
                       Daily Roi Job
                         </a>
                  </div>


                   <div class="col-sm-4 my-3">
                        <a  class="btn btn-primary btn-block rankjob" data-type='passive' href="javascript:void(0)">
                       Daily Passive Job
                         </a>
                  </div>

                  


                   <div class="col-sm-4 my-3">
                        <a  class="btn btn-primary btn-block rankjob" data-type='roi' href="javascript:void(0)">
                         Generate Daily ROI
                         </a>
                  </div>

                  <div class="col-sm-4 my-3">
                        <a  class="btn btn-primary btn-block rankjob" data-type='award' href="javascript:void(0)">
                        Award Generate
                         </a>
                  </div>


                   <div class="col-sm-4 my-3">
                        <a  class="btn btn-primary btn-block rankjob" data-type='rank'  href="javascript:void(0)">
                          Generate Rank  Jobs
                         </a>
                  </div>

                  <div class="col-sm-4 my-3">
                        <a  class="btn btn-primary btn-block rankjob" data-type='leadership_reward'  href="javascript:void(0)">
                          Generate Leadership Reward  Jobs
                         </a>
                  </div>



                  <div class="col-sm-4 my-3">
                        <a  class="btn btn-primary btn-block rankjob" data-type='referal_level'  href="javascript:void(0)"  >
                          Generate Referal and Matching Bonus
                         </a>
                  </div>
                  --}}
                    
                </div>
            </div> 
              </div>
              <!-- /.box-body -->
              <div class="box-footer text-center">
              </div>  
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
$(document).on('click', '.rankjob', function(e)
{
     e.preventDefault();
      swal({
        title: 'Would you like to run this jobs',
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
        var type=$(this).attr('data-type');
          $elm=$(this);
          $elm.hide();
          $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');        
           $.ajax({
            method:"POST",
            url:"{{route('admin.run.jobs')}}",
            data:{type:type,_token:_token},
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