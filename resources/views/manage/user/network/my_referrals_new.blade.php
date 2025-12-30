@extends('layouts.user.app')
@section('title')
    | {{ $page_title }}
@endsection
@section('style')
<style type="text/css" media="screen">
  ul.ulist {
    list-style: none;
}
.badge-xs {
    vertical-align: middle;
    padding: 4px 9px;
    font-weight: 600;
    letter-spacing: .3px;
    border-radius: 30px;
    font-size: 11px;
}
</style>
@endsection
@section('content')
@php use App\Models\User; @endphp
   
        <section class="section">
         {{-- <ul class="breadcrumb breadcrumb-style ">
            <li class="breadcrumb-item">
              <h4 class="page-title m-b-0">{{ $page_title }}</h4>
            </li>
          
          </ul>
          --}}
          <div class="section-body">
          
          <!-- My Sponsor -->
            @if($mysponsor->count()>0)
              <br/>
            <div class="row">
                      <div class="col-md-12">
                            <h5> My  Sponsor's Chat </h5>
                      </div>
                       
                                 @php
                                   $i=1;

                                 @endphp
                                @foreach($mysponsor as $user1)
                                   <div class="col-12 col-sm-12 col-lg-4" >
                                      <div class="card profile-widget">
                                        <div class="profile-widget-header">
                                          <img alt="image" src="{{asset('public/uploads/user/'.$user1->image)}}" class="rounded-circle profile-widget-picture">
                                          <div class="profile-widget-items">
                                            <div class="profile-widget-item">

                                              <div class="profile-widget-item-value text-sm" style="font-size:13px;"> {{$user1->first_name}} {{$user1->last_name}}</div>
                                              <div class="profile-widget-item-value text-sm" style="font-size:12px;">Username:  {{$user1->username}}</div>


                                               <div class="profile-widget-item-value">
                                                   <a href="{{url('chat?chatid='.$user1->id)}}"class=" btn-xs btn-light btn text-sm text-xs text-dark"> Chat 
                                                     <span class="badge badge-danger text-white  badge-xs"> 
                                                       @php echo \App\Models\Chat::where('to_user_id',Auth::user()->id)->where('status','=','0')->count(); @endphp
                                                     </span>
                                                 </a>
                                               </div>
                                            </div>
                                           
                                        </div>
                                  
                                      </div>
                                     
                                    </div>
                                     </div>
                                @endforeach
                            
                             
                
              
          </div>
          <!-- End Sponsor -->
            @endif
                  <br/>
                    <div class="row">
                      <div class="col-md-12">
                            <h5> My Referrals </h5>
                      </div>
                         @if($users->count()>0)
                                 @php
                                   $i=1;
                                 @endphp
                                @foreach($users as $user)
                                   <div class="col-12 col-sm-12 col-lg-4" >
                                      <div class="card profile-widget">
                                        <div class="profile-widget-header">
                                          <img alt="image" src="{{asset('public/uploads/user/'.$user->image)}}" class="rounded-circle profile-widget-picture">
                                          <div class="profile-widget-items">
                                            <div class="profile-widget-item">
                                              <div class="profile-widget-item-label">Username</div>
                                              <div class="profile-widget-item-value">{{$user->username}}</div>
                                               <div class="profile-widget-item-value">
                                                  
                                                   <a href="{{url('chat?chatid='.$user->id)}}" class=" btn-xs btn-light btn text-sm text-xs text-dark"> Chat 
                                                     <span class="badge badge-danger text-white badge-xs">
                                                          @php echo \App\Models\Chat::where('to_user_id',Auth::user()->id)->where('from_user_id',$user->id)->where('status','=','0')->count(); @endphp
                                                     </span>
                                                 </a>
                                               </div>
                                            </div>
                                           
                                        </div>
                                        <div class="profile-widget-description pb-0">
                                          <div class="profile-widget-name">{{$user->first_name.' '.$user->last_name}}<div class="text-muted d-inline font-weight-normal">
                                              
                                            </div>
                                          </div>
                                          <ul class="ulist">
                                            <li><strong>Total Investment : </strong>{{priceFormat($user->self_business)}}</li>
                                           
                                            <li><strong>Status : </strong>
                                                @if($user->self_business>0)
                                                <span class="badge badge-success badge-xs">Active</span>
                                                @else
                                                  <span class="badge badge-danger badge-xs">Not Active</span>
                                                @endif
                                              </li>
                                          </ul>
                                        </div>
                                        {{--
                                        <div class="card-footer text-center pt-0">
                                          <div class="font-weight-bold mb-2 text-small">Follow Hasan On</div>
                                          <a href="#" class="btn btn-social-icon mr-1 btn-facebook">
                                            <i class="fab fa-facebook-f"></i>
                                          </a>
                                          <a href="#" class="btn btn-social-icon mr-1 btn-twitter">
                                            <i class="fab fa-twitter"></i>
                                          </a>
                                          <a href="#" class="btn btn-social-icon mr-1 btn-github">
                                            <i class="fab fa-github"></i>
                                          </a>
                                          <a href="#" class="btn btn-social-icon mr-1 btn-instagram">
                                            <i class="fab fa-instagram"></i>
                                          </a>
                                        </div>--}}
                                      </div>
                                     
                                    </div>
                                     </div>
                                @endforeach
                              @endif
                             
                
              
          </div>
        </div>
      </section>

@endsection
