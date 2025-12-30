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
                                <li class="breadcrumb-item active" aria-current="page">Setting</li>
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
              <h4 class="box-title">Charges & Commission Setting</h4>
            </div>
            <!-- /.box-header -->
             <form method="post" id="manageChargeform" enctype="multipart/form-data">
                @csrf
              <div class="box-body">

                 
                <div class="row clearfix">

                     <div class="col-sm-4 d-none">
                        <div class="form-group">
                      <label> Admin Fee (in %)<span class="text-danger">*</span></label>
                        <input type="text" name="admin_fee"  class="form-control " required title="Fee is required" placeholder="Admin fee" value="{{$general?$general->admin_fee:''}}"  />
                    </div>
                  </div>
                   <div class="col-sm-4">
                    <div class="form-group">
                      <label> Withdraw Fee  (in %)<span class="text-danger">*</span></label>
                        <input type="text" name="widthraw_fee"  class="form-control " required title="Fee is required" placeholder="Fee %" value="{{$general?$general->widthraw_fee:''}}"  />
                    </div>
                  </div>
                  <div class="col-sm-4">
                    <div class="form-group">
                        <label>Minimum Withdraw {{$gen->earning_currency}}<span class="text-danger">*</span></label>
                        <input type="text" name="min_withdraw"  class="form-control "  placeholder="Min Withdraw" value="{{$general?$general->min_withdraw:'0'}}" required="" title="Min withdraw required" />
                    </div>
                  </div>  
                 <div class="col-sm-4">
                    <div class="form-group">
                        <label>Maximum Withdraw {{$gen->earning_currency}}<span class="text-danger">*</span></label>
                        <input type="text" name="max_withdraw"  class="form-control "  placeholder="Max Withdraw" value="{{$general?$general->max_withdraw:'0'}}" required="" title="Max withdraw required" />
                    </div>
                  </div>
                
            </div>

               {{--

                <div class="col-sm-4">
                        <label>Is Withdraw Enabled ? <span class="text-danger">*</span></label>
                        <select name="is_withdraw_enable"  class="form-control" >
                          <option value="yes" @if($general->is_withdraw_enable=='yes') selected @endif>Yes</option>
                          <option value="no" @if($general->is_withdraw_enable=='no') selected @endif>No</option>
                          option
                        </select>
                   </div>
                </div>

            --}}
              </div>
              <!-- /.box-body -->
              <div class="box-footer text-center">
                <button type="submit" class="btn btn-primary btn4" id="formvalidate" data-form="manageChargeform">
                 Save
                </button>
              </div>  
            </form>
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
$("#manageChargeform").submit(function(e)
{    e.preventDefault();
        $elm=$(".btn4");
        $elm.hide();
        $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');
        $form=$(this);
        var formData = new FormData(this);
        $.ajax({
            method: 'POST',
            url: "{{route('charge.update')}}", 
            data:formData,
            cache:false,
            contentType: false,
            processData: false,
            success: function(resp) {
                resp=JSON.parse(resp);
                if(resp.valid==1){
                    redirect_notify(resp.msg,"Please wait a moment..",resp.url,"success");
                 }else{
                    notify(resp.msg,"error");
                    }
                $(".submit-loading").remove();
                $elm.show();
                return false;
            },
            error: function(data) {
            }
        });
});
</script>
@endsection