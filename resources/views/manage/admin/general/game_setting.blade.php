@extends('layouts.admin.app')
@section('title')
    | {{ $page_title }}
@endsection
@section('content')

                 <style>
.slider-row {
    display: flex;
    align-items: center;
    gap: 10px;
    width: 100%;
}

.slider-num {
    color: #ffa800;
    font-weight: 600;
    min-width: 25px;
    text-align: center;
    font-size: 16px;
}

/* Default track (empty part) */
.slider {
    -webkit-appearance: none;
    width: 100%;
    height: 6px;
    border-radius: 10px;
    background: #ffa800;
    outline: none;
}

/* handle */
.slider::-webkit-slider-thumb {
    -webkit-appearance: none;
    height: 20px;
    width: 12px;
    border-radius: 6px;
    background: #ffa800;
    cursor: pointer;
}
</style>
<!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="me-auto">
                    <h4 class="page-title">{{ $page_title }}</h4>
                    <div class="d-inline-block align-items-center">
                        <nav>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{url('admin/home')}}"><i class="mdi mdi-home-outline"></i></a></li>
                                <li class="breadcrumb-item active" aria-current="page">Game Setting</li>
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
                  <h3 class="box-title">Minimum Profit Margin </h3> 
                  <h6 class="box-subtitle"></h6>
                </div>
                <!-- /.box-header -->
                <div class="box-body">
          <form action="update_game_profit_margin" method="post">

@csrf


<div class="slider-row">
  
  
    <span id="minVal" class="slider-num">0</span>

    <input type="range" name="minimum_game_profit_margin" min="0" max="100" value="{{$general->minimum_game_profit_margin}}" id="range4" class="slider">

    <span class="slider-num">100%</span>
</div>


            <div class="d-flex justify-content-center my-4">
              
             <button type="submit" class="btn btn-success " >Update</button>
            </div>
                  </form>
   

             </div>
                  </div>
               </div>
                  </div>
                  

          
          <div class="row">
            <div class="col-12">
              <div class="box">
                <div class="box-header with-border">
                  <h3 class="box-title"> Multiplier Setting</h3> 
                  <h6 class="box-subtitle"></h6>
                </div>
                <!-- /.box-header -->
                <div class="box-body">
                  <div class="row">
                    <div class="col-12">
                       @if (session('error')) 
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif
                        @if (session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif
                       @if($errors->any())
                        <div class="alert alert-danger alert-dismissible">
                          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button> 
                          <ul>
                          @foreach ($errors->all() as $err)
                             <li>{{$err}}.</li>
                          @endforeach
                         </ul>
                        </div>               
                          @endif
                    </div>
                  </div>
                    <div class="table-responsive">
                      <table id="example_no" class="table table-bordered table-hover display nowrap margin-top-10 w-p100">
                        <thead>
                             <tr>                                  
                                    <th>Sr.no.</th>

                                    <th>Mines</th>
                                   
                                    <th>Profit (multiplier) </th>
                     
                                    <th>Action </th>
                                </tr>
                        </thead>
                        <tbody>
                                @if($game_setting->count()>0)
                                 @php
                                   $i=1;
                                 @endphp
                                @foreach($game_setting as $game)
                                 <tr>                                    
                                     <td>{{$i++}}</td>  
                                                                     
                                     <td>{{$game->mines}}</td>  
                                    
                                     <td>{{$game->profit}}</td>
                                   
                                      <td>
                                          <a href="javascript:void(0)" class="badge badge-pill badge-success"  data-bs-toggle="modal" data-bs-target="#game_{{$game->id}}">Edit</a her="javascript:void(0)">
    <div id="game_{{$game->id}}" class="modal center-modals fade" tabindex="-1" role="dialog" aria-labelledby="comLabel" aria-hidden="true">
    <div class="modal-dialog">
         <form method="post" id="form"   action="{{route('update_game_setting', $game->id)}}" enctype="multipart/form-data" class="form6">     
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title" id="comLabel">Update Game Setiing </h4>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
                @csrf
                  {{method_field('put')}}
              <div class="box-body">
                <div class="row">
                  <div class="col-md-6">
                    <label class="form-label">Mines<span class="text-danger">*</span></label>
                   <input type="text" name="mines" title="Mines" required="" class="form-control " placeholder="Mines" value="{{$game?$game->mines:''}}"  />
                  </div>

                
                  <div class="col-md-6"> 
                   <label class="form-label">Profits<span class="text-danger">*</span></label>
                        <input type="text" name="profit"  class="form-control " title="Profits" placeholder="0" value="{{$game?$game->profit:''}}"  />
                  </div>
                             
                </div>
                
              </div>
        </div>
        <div class="modal-footer text-center">
          <button type="submit" class="btn btn-success " >Update</button>
        </div>
      </div>
    </form>
      <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
  </div>
  <!-- /.modal --> 
                                      </td>
                                 </tr>
                                @endforeach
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
@endsection
@section('scripts')
@include('manage.admin.scripts')

<script>
const slider = document.getElementById("range4");
const minVal = document.getElementById("minVal");

// update color-filling
function updateSliderColor() {
    let val = (slider.value / slider.max) * 100;
    slider.style.background = `linear-gradient(to right, #ffa800 ${val}%, #0a2a1a ${val}%)`;
    minVal.textContent = slider.value +'%';
}

// initialize
updateSliderColor();

// live update
slider.oninput = updateSliderColor;
</script>



@endsection