@extends('layouts.admin.app')
@section('title')
    | {{ $page_title }}
@endsection
@section('content')

<!-- Content Header (Page header) -->
  
        <!-- Main content -->
        <section class="content">
          <div class="row">
            <div class="col-lg-12 col-12">
                
            <div class="box">
            <div class="box-header with-border">
              <h4 class="box-title">{{$rank->rank_name}} Setting Update</h4>
            </div>

             <form method="post" id="form1"  enctype="multipart/form-data" >  
            <!-- /.box-header -->
              <div class="box-body">
                 @csrf
                  {{method_field('put')}}
               
                   <div class="row my-15">
                     
                  <div class="col-md-4">
                      <div class="form-group">
                    <label class="form-label">Rank Name<span class="text-danger"></span></label>
                   <input type="text" name="rank_name" title="Rank Name" readonly class="form-control " placeholder="Rank Name" value="{{$rank?$rank->rank_name:''}}"  />
                    </div>
                  </div>

                  
                  <div class="col-md-4">
                 
                    <label class="form-label">Requirement on Each Leg  <span class="text-danger">*</span></label>
                   <input type="text" name="pre_rank" title="" required="" class="form-control " placeholder=" " value="{{$rank?$rank->pre_rank:''}}"  />
                   @if($rank->id>1)
                    <p><b>{{$pre_rank->rank_name}}</b></p>
                   @endif
                 
                  </div>

                  <div class="col-md-4">
                 
                    <label class="form-label">Personal PV<span class="text-danger">*</span></label>
                   <input type="text" name="personal_pv" title="Personal PV" required="" class="form-control " placeholder="Personal PV" value="{{$rank?$rank->personal_pv:''}}"  />
                 
                  </div>
                
                </div>
                
                
                <div class="row my-15">
                
                  <div class="col-sm-4">
                       <div class="form-group">
                         <label class="form-label">Group
                                    Maintenance/
                                    Repurchase<span class="text-danger"></span></label>
                        <input type="text" name="group_bv"  class="form-control "  placeholder="Group
                                    Maintenance" value="{{$rank?$rank->group_bv:''}}" />
                      </div>
                    </div>

                    <div class="col-sm-4">
                       <div class="form-group">
                         <label class="form-label">Maintenance(Monthly) of Own
                                    Account<span class="text-danger"></span></label>
                        <input type="text" name="self_bv"  class="form-control "  placeholder=" Own PV" value="{{$rank?$rank->self_bv:''}}" />
                      </div>
                    </div>  

                    <div class="col-sm-4">
                       <div class="form-group">
                         <label class="form-label">Cash Incentive<span class="text-danger"></span></label>
                        <input type="text" name="cash_incentive"  class="form-control "  placeholder="Cash Incentive" value="{{$rank?$rank->cash_incentive:''}}" />
                      </div>
                    </div>  


               



                </div>

            <div class="row my-15">
                
                  <div class="col-sm-12">
                       <div class="form-group">
                         <label class="form-label">Reward/Gift Name<span class="text-danger"></span></label>
                        <input type="text" name="prize"  class="form-control "  placeholder="Reward/Gift Name" value="{{$rank?$rank->prize:''}}" />
                      </div>
                    </div> 
            </div>    

               
        </div>  
             
              <!-- /.box-body -->
              <div class="box-footer text-center">
                 <button type="submit" class="btn btn-primary btn4" id="formvalidate" data-form="form1">
                  Update 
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


$("#form1").submit(function(e)
{    e.preventDefault();
        $elm=$(".btn4");
        $elm.hide();
        $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');
        $form=$(this);

         for (var i in CKEDITOR.instances) {
        CKEDITOR.instances[i].updateElement();
        }

        var formData = new FormData(this);
        $.ajax({
            method: 'POST',
            url: "{{route('update.reward', $rank->id)}}",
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
            error: function (xhr) {
              $(".submit-loading").remove();
              $elm.show();
             
              $.each(xhr.responseJSON.errors, function(key,value) {
               $('input[name='+key+']').after("<span class='error text-danger'>"+value+"</span>");
            }); 
           },
        });
});


    
</script>

@endsection