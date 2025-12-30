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
                    <label class="form-label">Rank Name<span class="text-danger">*</span></label>
                   <input type="text" name="rank_name" title="Rank Name" required="" class="form-control " placeholder="Rank Name" value="{{$rank?$rank->rank_name:''}}"  />
                    </div>
                  </div>

                  <div class="col-md-4">
                 
                    <label class="form-label">Personal PV<span class="text-danger">*</span></label>
                   <input type="text" name="personal_pv" title="Personal PV" required="" class="form-control " placeholder="Personal PV" value="{{$rank?$rank->personal_pv:''}}"  />
                 
                  </div>
                  <div class="col-md-4">
                 
                    <label class="form-label">Level Gap Bonus %  <span class="text-danger">*</span></label>
                   <input type="text" name="direct_bonus" title="Level Gap Bonus  " required="" class="form-control " placeholder="Level Gap Bonus % " value="{{$rank?$rank->direct_bonus:''}}"  />
                 
                  </div>
                
                </div>
                
                
                <div class="row my-15">
                
                  <div class="col-sm-4">
                       <div class="form-group">
                         <label class="form-label">Matching Bonus %<span class="text-danger"></span></label>
                        <input type="text" name="level_bonus"  class="form-control "  placeholder="Matching bonus %" value="{{$rank?$rank->level_bonus:''}}" />
                      </div>
                    </div>  


                @if($rank->id>1)

                 <div class="col-sm-5">
                       <div class="form-group">
                         <label class="form-label">Required Pre Rank<span class="text-danger"></span></label>
                        <select  name="pre_rank_id"  class="form-control " >
                            <option value="">Select Rank</option>
                            @foreach($pre_ranks as $pre_rank)
                              <option value="{{$pre_rank->id}}" {{ $rank->pre_rank_id== $pre_rank->id ?'selected':''}}>{{$pre_rank->rank_name}}</option>
                            @endforeach
                        </select>
                      </div>
                </div> 

                <div class="col-sm-3">
                       <div class="form-group">
                         <label class="form-label">No. Of Pre Rank Members<span class="text-danger"></span></label>
                        <input type="text" name="pre_rank_no"  class="form-control "  placeholder="No. Of rankers" value="{{$rank?$rank->pre_rank_no:''}}" />
                      </div>
                </div> 

               



                @endif



                </div>

                <div class="row my-15">
               
                 <div class="col-md-12">

                  <div class="row level_items">  
                    @php
                     $levels=0;
                    @endphp 
                    @foreach(json_decode($rank->level_per) as $k=>$per)
                     <div class="col-sm-4  level_list_{{$k}}">
                         <div class="form-group">
                                <label class="form-label">Level - {{$k+1}}  <span class="text-danger"></span></label> @if($k !=0)
                             
                                <a class="btn btn-sm btn-danger pull-right del-level" data-pid="{{$rank->id}}" data-index="{{$k}}"><i class="fa fa-trash"></i></a>
                               @endif
                            <input type="text" name="level_per[]"  class="form-control "  placeholder="Bonus (%)" value="{{$per}}" required="" title="Bonus required"  />
                        </div>  
                     </div>
                       @php
                     $levels=$k+2;
                    @endphp
                    @endforeach
                 </div>
                  <a class="btn btn-sm btn-success pull-right addmorelevel"><i class="fa fa-plus"></i>Add more level</a>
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
            url: "{{route('update.rank', $rank->id)}}",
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


    
var m="{{$levels}}";
$(".addmorelevel").click(function () {
   $(".level_items").append('<div class="col-sm-4 removeLevel" >'+
             '<div class="form-group">'+
                '<label>Level - '+m+'   <span class="text-danger"></span></label> <a class="btn btn-sm btn-danger pull-right remove_level"><i class="fa fa-minus"></i></a>'+
                '<input type="text" name="level_per[]"  class="form-control "  placeholder="Bonus (%)" value="0" required="" title="Bonus required"  />'+
            '</div>'+ 

        '</div>');
   
     m++;
});

$(document).on('click','.remove_level',function () {
    $(this).closest(".removeLevel").remove();
});

$(document).on('click', '.del-level', function(e)
{
     e.preventDefault();
       var _token = $("meta[name='csrf-token']").attr("content");
        var pid=$(this).attr('data-pid');
        var index=$(this).attr('data-index');
          $elm=$(this);
          $elm.hide();
          $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');
           $.ajax({
            method:"POST",
            url:"{{route('del.rank.level')}}",
            data:{pid:pid,index:index,_token:_token},
            success:function(data)
            {
            $(".submit-loading").remove();
            $elm.show();
            var data = jQuery.parseJSON(data);
            if(data.valid == 1)
            {
              $(".level_list_"+index).remove();
            }
            }
        });
});
</script>

@endsection