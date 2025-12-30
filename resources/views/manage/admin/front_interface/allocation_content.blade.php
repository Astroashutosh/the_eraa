@extends('layouts.admin.app')
@section('title')
    | {{ $page_title }}
@endsection
@section('content')


<style>
#chartdiv {
  width   : 100%;
  height    : 500px;
  font-size : 11px;
} 
#chartdiv2 {
  width   : 100%;
  height    : 500px;
  font-size : 11px;
}  
.amcharts-chart-div a {
    display: none !important;
}.amcharts-export-menu.amcharts-export-menu-top-right.amExportButton {
    display: none;
}
tspan {
    font-size: 12px;
}             
</style>

<!-- Resources -->
<script src="https://www.amcharts.com/lib/3/amcharts.js"></script>
<script src="https://www.amcharts.com/lib/3/pie.js"></script>
<script src="https://www.amcharts.com/lib/3/plugins/export/export.min.js"></script>
<link rel="stylesheet" href="https://www.amcharts.com/lib/3/plugins/export/export.css" type="text/css" media="all" />

@php $chart_data=''; @endphp
 @if(!empty($general->allocations))
    @php $j=0;
       $plist=json_decode($general->allocations,true);
    @endphp
      @foreach($plist['key'] as $key=>$val)
       <?php
       
        $chart_data .='{"title" :"'.$val.'","value":"'.$plist['value'][$j++].'","color": "'.$plist['color'][$key].'"},';
       ?>  
      @endforeach

   @endif 

   @php $chart_data2=''; @endphp
 @if(!empty($token_dist->allocations))
    @php $j=0;
       $plist1=json_decode($token_dist->allocations,true);
    @endphp
      @foreach($plist1['key'] as $key=>$val)
       <?php
       
        $chart_data2 .='{"title" :"'.$val.'","value":"'.$plist['value'][$j++].'","color": "'.$plist1['color'][$key].'"},';
       ?>  
      @endforeach

   @endif    
             
<!-- Chart code -->
<?php  //echo stripslashes($chart_data);die;     ?>
<script>
var chart = AmCharts.makeChart( "chartdiv", {
  "type": "pie",
  "theme": "none",
  "dataProvider": [<?=stripslashes($chart_data);?>],
  "titleField": "title",
  "valueField": "value",
  "labelRadius": 5,

  "radius": "42%",
  "innerRadius": "60%",
  "labelText": "[[title]]",
  "colorField": "color",
  "export": {
    "enabled": false
  }
} );
var chart = AmCharts.makeChart( "chartdiv2", {
  "type": "pie",
  "theme": "none",
  "dataProvider": [<?=stripslashes($chart_data2);?>],
  "titleField": "title",
  "valueField": "value",
  "labelRadius": 5,

  "radius": "42%",
  "innerRadius": "60%",
  "labelText": "[[title]]",
  "colorField": "color",
  "export": {
    "enabled": false
  }
} );
</script>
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
            <div class="col-lg-6 col-12">
            <div class="box">
            <div class="box-header with-border">
              <h4 class="box-title">Token Sale Proceeds</h4>
            </div>
            <!-- /.box-header -->
             <form method="post" action="{{route('update.allocationc', $general->id)}}"  enctype="multipart/form-data">
                 @csrf
                  {{method_field('put')}}
              <div class="box-body">
              
               
              <div class="form-group">
                <div class="row clearfix">
                    <div class="col-md-10">
                      @if(!empty($general->allocations))
                          @php $i=0;
                             $plist=json_decode($general->allocations,true);
                          @endphp
                           
                          @foreach($plist['key'] as $val)
                            
                                  <div class="row features_list_{{$i}} mt-2">
                                    <div class="col-md-4">
                                       <label><b>Property</b></label>
                                       <input type="text" name="property[key][]" required=""  class="form-control " placeholder="Property" value="{{$val}}"  />
                                    </div>
                                    <div class="col-md-4">
                                       <label><b>Value</b></label>
                                       <input type="text" name="property[value][]" required=""  class="form-control " placeholder="Value" value="{{$plist['value'][$i]}}" />
                                    </div>
                                    <div class="col-md-3">
                                       <label><b>Color</b></label>
                                       <input type="text" name="property[color][]" required=""  class="form-control " placeholder="Colour" value="{{$plist['color'][$i]}}" />
                                    </div>
                                

                                   <div class="col-md-1" style="padding-top:3px;">

                                     <label>&nbsp;</label>
                                     <br>
                                    <a  href="javascript:void(0)" data-pid="{{$general->id}}" data-index="{{$i++}}"  class="btn btn-xs btn-danger del-feature"><i class="fa fa-trash"></i></a>
                                    
                                    </div>
                            </div>
                        
                           @endforeach
                          @endif
                             <div class=" more_features" style="margin-bottom: 5px;"></div>
                        </div>  
                               <div class="col-md-2">
                                <br>
                                 <a class="btn btn-xs btn-primary pull-right addfeature"><i class="fa fa-plus"></i>Add </a>
                               </div>
                
                </div>
            </div>

          
             

           


              </div>
              <!-- /.box-body -->
              <div class="box-footer text-center">
                <button type="submit" class="btn btn-primary btn4" id="formvalidate" data-form="managegeneralform">
                  Update
                </button>
              </div>  
            </form>

         

                   
            </div>
            <!-- /.box -->      
        </div>  

        <div class="col-lg-6 col-12">
            <div class="box">
            <div class="box-header with-border">
              <h4 class="box-title">Token Sale Proceeds</h4>
            </div>
            <!-- /.box-header -->
           

            <div class="box-body">
              
                <div class="form-group">
                <div class="row clearfix">
                 <div class="col-sm-12">
                         <div id="chartdiv"></div>      
                   </div>
                  </div>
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


        <section class="content">
          <div class="row">
            <div class="col-lg-6 col-12">
            <div class="box">
            <div class="box-header with-border">
              <h4 class="box-title">Token Distribution</h4>
            </div>
            <!-- /.box-header -->
             <form method="post" action="{{route('update.allocationc', $token_dist->id)}}"  enctype="multipart/form-data">
                 @csrf
                  {{method_field('put')}}
              <div class="box-body">
              
               
              <div class="form-group">
                <div class="row clearfix">
                    <div class="col-md-10">
                      @if(!empty($token_dist->allocations))
                          @php $i=0;
                             $plist=json_decode($token_dist->allocations,true);
                          @endphp
                           
                          @foreach($plist['key'] as $val)
                            
                                  <div class="row features_list_{{$i}} mt-2">
                                    <div class="col-md-4">
                                       <label><b>Property</b></label>
                                       <input type="text" name="property[key][]" required=""  class="form-control " placeholder="Property" value="{{$val}}"  />
                                    </div>
                                    <div class="col-md-4">
                                       <label><b>Value</b></label>
                                       <input type="text" name="property[value][]" required=""  class="form-control " placeholder="Value" value="{{$plist['value'][$i]}}" />
                                    </div>
                                    <div class="col-md-3">
                                       <label><b>Color</b></label>
                                       <input type="text" name="property[color][]" required=""  class="form-control " placeholder="Colour" value="{{$plist['color'][$i]}}" />
                                    </div>
                                

                                   <div class="col-md-1" style="padding-top:3px;">

                                     <label>&nbsp;</label>
                                     <br>
                                    <a  href="javascript:void(0)" data-pid="{{$token_dist->id}}" data-index="{{$i++}}"  class="btn btn-xs btn-danger del-feature"><i class="fa fa-trash"></i></a>
                                    
                                    </div>
                            </div>
                        
                           @endforeach
                          @endif
                             <div class=" more_features" style="margin-bottom: 5px;"></div>
                        </div>  
                               <div class="col-md-2">
                                <br>
                                 <a class="btn btn-xs btn-primary pull-right addfeature"><i class="fa fa-plus"></i>Add </a>
                               </div>
                
                </div>
            </div>

          
             

           


              </div>
              <!-- /.box-body -->
              <div class="box-footer text-center">
                <button type="submit" class="btn btn-primary btn4" id="formvalidate" data-form="managegeneralform">
                  Update
                </button>
              </div>  
            </form>

         

                   
            </div>
            <!-- /.box -->      
        </div>  

        <div class="col-lg-6 col-12">
            <div class="box">
            <div class="box-header with-border">
              <h4 class="box-title">Token Distribution</h4>
            </div>
            <!-- /.box-header -->
           

            <div class="box-body">
              
                <div class="form-group">
                <div class="row clearfix">
                 <div class="col-sm-12">
                         <div id="chartdiv2"></div>      
                   </div>
                  </div>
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
@endsection



@section('scripts')
<script type="text/javascript">

  $(document).on('click','.remove_feature',function () {
    $(this).closest(".removeFea").remove();
});

 $(".addfeature").click(function () {
   $(".more_features").append('<div class="row removeFea" style="padding:0px;">'+
      
        '<div class="col-sm-4">'+
        '<label>&nbsp;</label>'+
        '<input type="text" name="property[key][]" required=""  class="form-control " placeholder="Property" >'+
        '</div>'+
          '<div class="col-sm-4">'+
        '<label>&nbsp;</label>'+
        '<input type="text" name="property[value][]" required=""  class="form-control " placeholder="Value" >'+
        '</div>'+  
        '<div class="col-sm-3">'+
        '<label>&nbsp;</label>'+
        '<input type="text" name="property[color][]" required=""  class="form-control " placeholder="Color" >'+
        '</div>'+
        '<div class="col-sm-1" style="padding-top:3px;">'+
        '<label>&nbsp;</label><br>'+
        '<span class="btn btn-xs btn-danger remove_feature"><i class="fa fa-minus"></i></span>'+
        '</div>'+
      
        '</div>');

});

$(document).on('click', '.del-feature', function(e)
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
            url:"{{route('del.nft.feature')}}",
            data:{pid:pid,index:index,_token:_token},
            success:function(data)
            {

            $(".submit-loading").remove();
            $elm.show();
            var data = jQuery.parseJSON(data);
            if(data.valid == 1)
            {
              $(".features_list_"+index).remove();
            }

            }
        });

});
</script>

@endsection