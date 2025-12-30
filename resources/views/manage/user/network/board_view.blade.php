@extends('layouts.user.app')
@section('title')
    | {{ $page_title }}
@endsection
@section('style')
<style type="text/css" media="screen">


.mybox{
    padding-top: 25px;
    padding-bottom: 5px;
    margin-bottom: 15px;
}
.board-div {
    clear: both;
    margin-top: -32px;
}
.board-div a{ color: #fff; }

</style>
@endsection
@section('content')
        <section class="section">
          <ul class="breadcrumb breadcrumb-style "   style="display: block">
            <li class="breadcrumb-item">
              <h4 class="page-title m-b-0">{{ $page_title }}</h4>
            </li>


          </ul>
             <div class="card-header-form">
                   
                       
               

                     
   

          <div class="section-body">



            <div class="row">
                          
                        
                         <div class="col-lg-4 col-sm-12 col-xs-12">
                                    <a id="element_1" href="{{url('tree-view/1')}}"  data-bs-toggle="tooltip" data-placement="top" title="" data-bs-original-title="Show Tree" >
                                       <div class="panel panel-default mybox <?=isset($pack_id) && $pack_id==1?'bg-info':'bg-dark';?>">
                                          <div class="panel-body">
                                             <div class="clearfix text-center">
                                                <div class="inline">
                                                   <div class="thumb-xl">
                                                      <button class="btn-link h2 has-tooltip text-white" id="board-icon-4"><i class="fa fa-user"></i></button>
                                                   </div>
                                                   <hr>
                                                </div>
                                                <div class="h3 m-b-xs text-light">1k Tree </div>
                                             </div>
                                          </div>
                                       </div>
                                    </a>
                              </div>

                         <div class="col-lg-4 col-sm-12 col-xs-12">
                                    <a id="element_2" href="{{url('tree-view/2')}}"  data-bs-toggle="tooltip" data-placement="top" title="" data-bs-original-title="Show Tree" >
                                       <div class="panel panel-default mybox <?=isset($pack_id) && $pack_id==2?'bg-info':'bg-dark';?>">
                                          <div class="panel-body">
                                             <div class="clearfix text-center">
                                                <div class="inline">
                                                   <div class="thumb-xl">
                                                      <button class="btn-link h2 has-tooltip text-white" id="board-icon-4"><i class="fa fa-user"></i></button>
                                                   </div>
                                                   <hr>
                                                </div>
                                                <div class="h3 m-b-xs text-light">2k Tree</div>
                                             </div>
                                          </div>
                                       </div>
                                    </a>
                              </div>


                            <div class="col-lg-4 col-sm-12 col-xs-12">
                                    <a id="element_3" href="{{url('tree-view/3')}}"  data-bs-toggle="tooltip" data-placement="top" title="" data-bs-original-title="Show Tree" >
                                       <div class="panel panel-default mybox <?=isset($pack_id) && $pack_id==3?'bg-info':'bg-dark';?>">
                                          <div class="panel-body">
                                             <div class="clearfix text-center">
                                                <div class="inline">
                                                   <div class="thumb-xl">
                                                      <button class="btn-link h2 has-tooltip text-white" id="board-icon-4"><i class="fa fa-user"></i></button>
                                                   </div>
                                                   <hr>
                                                </div>
                                                <div class="h3 m-b-xs text-light">4k Tree</div>
                                             </div>
                                          </div>
                                       </div>
                                    </a>
                              </div>

                    
                                  
                               
                        </div>
            </div>

           
    <div class="row">


        <div class="table-responsive">
                      <table class="table table-bordered  table-striped1" >
                       <thead>
                                <tr>
                                    <th>{{trans('#')}}  </th>
                                    <th>{{trans('Date Of Joining')}}  </th>
                                    <th>{{trans('Team ID')}}  </th>
                                 <!--    <th>{{trans('Board Username')}}  </th> -->
                                    <th>{{trans('Is Completed ?')}} </th>
                                    <th>{{trans('View Team')}} </th>
                                      
                                </tr>
                            </thead>
                            <tbody class="package_list">
                                
                              @if($pools->count()>0)  

                                @foreach($pools as $key=>$pl)
                                 <tr>
                                     <td>{{$key+1}}</td>
                                     <td>{{$pl->created_at}}</td>
                                     <td>#{{$pl->id}}</td>
                                    <!--  <td>{{$pl->pool_username}}</td> -->
                                     <td>
                                      @if($pl->status==2)
                                        Yes
                                       @else
                                        No  
                                       @endif

                                     </td>
                                     <td>
                                       <a href="{{url('board-tree-view')}}/{{$pack_id}}/{{encrypt($pl->id)}}" class="btn-link" ><i class="fa fa-user"></i></a>
                                     </td>
                                 </tr>
                                 @endforeach

                              @else   

                                <tr>
                                  <td class="text-center" colspan="6">No users found in the view!</td>
                                  
                                </tr>

                              @endif   
                              

                            </tbody>
                      
                         
                      </table>
                    </div>
       

    </div>        
                            
</section>
@endsection
