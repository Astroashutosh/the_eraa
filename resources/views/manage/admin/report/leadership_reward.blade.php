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
                                <li class="breadcrumb-item active" aria-current="page">Leadership Reward Program</li>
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
                  <h3 class="box-title">Leadership Reward Program</h3>
                  <h6 class="box-subtitle"></h6>
                </div>
                <!-- /.box-header -->
                <div class="box-body">
                   <div class="row">
                  <div class="col-md-12">
                 <form method="get" action="{{ route('leadership_reward') }}">
    @csrf
    <div class="row">
        <div class="col-md-3">
            <div class="form-group">
                <label>Username</label>
                <select class="form-select form-control select2" name="userid">
                    <option value="">Select Username</option>
                    @foreach($user_data as $d)
                        <option value="{{ $d->id }}" {{ ($user_id == $d->id) ? 'selected' : '' }}>{{ $d->username }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-md-2">
            <div class="form-group">
                <label>&nbsp;</label>
                <div class="input-group">
                    <button class="btn btn-primary btn-sm btn4" type="submit">Search</button>
                </div>
            </div>
        </div>
    </div>
</form>

                  </div>
                 </div>
                    <!-- <div class="table-responsive"> -->
                        @if(!empty($user_id))
<div class="table-responsive">
@else
<div class="table-responsive" style="display:none;">
@endif

                     <table class="table table-bordered  table-striped1" >
                <thead>
                  <tr>
                    <th>Id </th>
                    <th> Leg A </th>
                    <th> Leg B</th>
                    <th> Leg C + Others</th>
                    <th> Rank</th>
                    <th>Reward </th>
                    <th>Status</th>
                  </tr>
                </thead>
                <tbody class="package_list text-white">
                  @if($rank_reward->count()>0)
                  @php
                  $i=1;
                  @endphp
                {{--  @foreach($rank_reward as $rr)

                  <tr @if(royalty_achieved_status($user_id,$rr->id)) style="background:green;" @else style="background:#541414;" @endif>--}}
                
                @php
    $show_next_pending = true;
@endphp

@foreach($rank_reward as $rr)

@php
    $achieved = royalty_achieved_status($user_id, $rr->id);
@endphp

@if(!$achieved && !$show_next_pending)
    @php continue; @endphp
@endif

@if(!$achieved)
    @php $show_next_pending = false; @endphp
@endif

<tr @if($achieved) style="background:green;" @else style="background:#541414;" @endif>
                
                
                  <td>{{$i++}}</td>

                    @php
                    $leg_power = \App\Models\User::where('referral_id', $user_id)->orderBy('self_team_total_business','desc')->first();
                  
                    $power_leg_business=0;
                    $middle_leg_business=0;
                    $other_leg_business=0;
                    if($leg_power){
                      $power_leg_business=$leg_power->self_team_total_business;
                       $leg_middle = \App\Models\User::where('id','<>',$leg_power->id)->where('referral_id', $user_id)->orderBy('self_team_total_business','desc')->first();
                      if($leg_middle){
                        $middle_leg_business=$leg_middle->self_team_total_business;
                        $other_leg_business=\App\Models\User::where('id', '<>', $leg_power->id)->where('id','<>',$leg_middle->id)->where('referral_id', $user_id)->sum('self_team_total_business');
                          }
                    }

                      @endphp

                      <td>{{general()->symbol}}{{$rr->leg_1_show}} / <b> @if(royalty_achieved_status($user_id,$rr->id)) {{$rr->leg_1_show}} @else
                          {{($power_leg_business-($previous_iteration_business*0.4))>0 ? ($power_leg_business-($previous_iteration_business*0.4)>($rr->leg_1_show))?$rr->leg_1_show:$power_leg_business-($previous_iteration_business*0.4) : 0}}
                          @endif </b></td>

                      <td>{{general()->symbol}}{{$rr->leg_2_show}} / <b> @if(royalty_achieved_status($user_id,$rr->id)) {{$rr->leg_2_show}} @else
                          {{($middle_leg_business-($previous_iteration_business*0.3))>0 ? ($middle_leg_business-($previous_iteration_business*0.3)>($rr->leg_2_show))?$rr->leg_2_show:$middle_leg_business-($previous_iteration_business*0.3) : 0}}
                          @endif </b></td>


                      <td> {{general()->symbol}} {{$rr->leg_other_show}} / <b> @if(royalty_achieved_status($user_id,$rr->id)) {{$rr->leg_other_show}} @else
                          {{($other_leg_business-($previous_iteration_business*0.3))>0 ? ($other_leg_business-($previous_iteration_business*0.3)>($rr->leg_other_show))?$rr->leg_other_show:$other_leg_business-($previous_iteration_business*0.3)  : 0 }}
                          @endif </b> </td>

 <td> {{$rr->rank}}</td>
                      <td>{{general()->symbol}} {{$rr->one_time_royalty}}</td>
                 
                      <!-- Withdraw Button -->
                      <td>
                        @if(royalty_achieved_status($user_id,$rr->id))
                           <i class="fa fa-check-circle" style='color:green'></i>  
                        {{--
                        @if(royalty_achieved_withdraw_status($user_id,$rr->id))
                      
                      <span class="badge bg-success">Withdrawn</span>

                    
                        @else
                            <button type="button" value='{{$rr->id}}' class="btn btn-primary btn-sm px-3 rounded-pill withdrawBtn">
                          <i class="bi bi-wallet2 me-2"></i> Withdraw
                        </button>
                        @endif

                        --}}
                        @else
                        <i class="fas fa-clock"></i> Pending
                        @endif
                      </td>

                  </tr>

                  @php
                  $previous_iteration_business=$rr->business;
                  @endphp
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
     
@endsection
@section('scripts')

@endsection