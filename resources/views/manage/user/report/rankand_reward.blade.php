@extends('layouts.user.app')
@section('title')
| {{ $page_title }}
@endsection
@section('content')


<style>
  th,
  td {
    text-align: center;

  }
</style>
<section class="section">
  <ul class="breadcrumb breadcrumb-style ">
    <li class="breadcrumb-item">
      <h4 class="page-title m-b-0">{{ $page_title }}</h4>
    </li>

    <li class="breadcrumb-item">
      <a href="">
        <i data-feather="home"></i></a>
    </li>

  </ul>
  <div class="section-body">

    <div class="row">
      <div class="col-12">
        <div class="card">
          <div class="card-header">
            <h4>Leadership Reward Program</h4>
            <div class="card-header-form">

            </div>
          </div>
          <div class="card-body p-2">
            <div class="table-responsive">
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
                <tbody class="package_list">
                  @if($rank_reward->count()>0)
                  @php
                  $i=1;
                  @endphp
               {{--   @foreach($rank_reward as $rr)

                  <tr @if(royalty_achieved_status(Auth::user()->id,$rr->id)) style="background:green;" @else style="background:#541414;" @endif>--}}
                   
                   
                         
                 @php
    $show_next_pending = true;
@endphp

@foreach($rank_reward as $rr)

@php
    $achieved = royalty_achieved_status(Auth::user()->id, $rr->id);
@endphp

{{-- SHOW LOGIC --}}
@if(!$achieved && !$show_next_pending)
    @php continue; @endphp
@endif

@if(!$achieved)
    @php $show_next_pending = false; @endphp
@endif

<tr @if($achieved) style="background:green;" @else style="background:#541414;" @endif>
                 
                   
                   
                    <td>{{$i++}}</td>

                    @php
                    $leg_power = \App\Models\User::where('referral_id', Auth::user()->id)->orderBy('self_team_total_business','desc')->first();
                  
                    $power_leg_business=0;
                    $middle_leg_business=0;
                    $other_leg_business=0;
                    if($leg_power){
                      $power_leg_business=$leg_power->self_team_total_business;
                       $leg_middle = \App\Models\User::where('id','<>',$leg_power->id)->where('referral_id', Auth::user()->id)->orderBy('self_team_total_business','desc')->first();
                      if($leg_middle){
                        $middle_leg_business=$leg_middle->self_team_total_business;
                        $other_leg_business=\App\Models\User::where('id', '<>', $leg_power->id)->where('id','<>',$leg_middle->id)->where('referral_id', Auth::user()->id)->sum('self_team_total_business');
                          }
                    }

                      @endphp

                      <td>{{general()->symbol}}{{$rr->leg_1_show}} / <b> @if(royalty_achieved_status(Auth::user()->id,$rr->id)) {{$rr->leg_1_show}} @else
                          {{($power_leg_business-($previous_iteration_business*0.4))>0 ? ($power_leg_business-($previous_iteration_business*0.4)>($rr->leg_1_show))?$rr->leg_1_show:$power_leg_business-($previous_iteration_business*0.4) : 0}}
                          @endif </b></td>

                      <td>{{general()->symbol}}{{$rr->leg_2_show}} / <b> @if(royalty_achieved_status(Auth::user()->id,$rr->id)) {{$rr->leg_2_show}} @else
                          {{($middle_leg_business-($previous_iteration_business*0.3))>0 ? ($middle_leg_business-($previous_iteration_business*0.3)>($rr->leg_2_show))?$rr->leg_2_show:$middle_leg_business-($previous_iteration_business*0.3) : 0}}
                          @endif </b></td>


                      <td> {{general()->symbol}} {{$rr->leg_other_show}} / <b> @if(royalty_achieved_status(Auth::user()->id,$rr->id)) {{$rr->leg_other_show}} @else
                          {{($other_leg_business-($previous_iteration_business*0.3))>0 ? ($other_leg_business-($previous_iteration_business*0.3)>($rr->leg_other_show))?$rr->leg_other_show:$other_leg_business-($previous_iteration_business*0.3)  : 0 }}
                          @endif </b> </td>

 <td> {{$rr->rank}}</td>
                      <td>{{general()->symbol}} {{$rr->one_time_royalty}}</td>
                 
                      <!-- Withdraw Button -->
                      <td>
                        @if(royalty_achieved_status(Auth::user()->id,$rr->id))
                           <i class="fa fa-check-circle" style='color:green'></i>  
                        {{--
                        @if(royalty_achieved_withdraw_status(Auth::user()->id,$rr->id))
                      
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
        </div>
      </div>
    </div>

  </div>
</section>

{{--
<script>
  document.addEventListener("DOMContentLoaded", function() {
    const buttons = document.querySelectorAll(".withdrawBtn");

    buttons.forEach(button => {
      button.addEventListener("click", function() {
        swal({
          title: 'Are you sure?',
          text: "Do you really want to withdraw?",
          type: 'warning', // 'type' is outdated; use 'icon'
          buttons: {
            cancel: {
              text: "Cancel",
              visible: true,
              className: "btn btn-danger"
            },
            confirm: {
              text: "Yes, Withdraw",
              className: "btn btn-primary"
            }
          },
          dangerMode: true
        }).then((willWithdraw) => {

          if (willWithdraw.value) {
            const rank_id = this.value;
            var $elm = $(this);
            $elm.hide();
            $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i> <i class="submit-loading" >please wait...</i>');

            const csrf_token = "{{ csrf_token() }}";
            $.ajax({
              method: 'POST',
              url: "{{ route('confirm.withdraw.store_rank') }}",
              data: {
                rank_id: rank_id,
                _token: csrf_token,
              },
              success: function(resp) {
                // If response is JSON (proper headers), no need to parse manually

                resp = JSON.parse(resp);
                if (resp.valid == 1) {
                  redirect_notify(resp.msg, "Please wait a moment..", resp.url, "success");
                } else {
                  notify(resp.msg, "error");
                }

                $(".submit-loading").remove();

                // If you had a reference to a hidden element, define $elm before using
                // $elm.show(); <-- commented out or define it properly
              },
              error: function(err) {
                notify("An error occurred. Please try again.", "error");
                $(".submit-loading").remove();
                $elm.show();
              }
            });
          }
        });
      });
    });
  });
</script>
--}}


@endsection