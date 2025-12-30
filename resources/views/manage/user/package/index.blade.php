@extends('layouts.user.app')
@section('title')
| {{ $page_title }}
@endsection
@section('style')
<style>
 .purchase-card:hover {
  /* background: #5864bd!important; */
  /* border-color: #0991d5; */
  box-shadow: 0px 0px 30px -16px #ffa117;
}
.article-title {
  text-align: center;
}
.purchase-card:hover b{
  color: #186388;
  transform: scale(1.2);
}
.article-title h2 {
  font-weight: 900!important;
  text-transform: uppercase;
   font-size: 18px;
}

span.txthead {
    font-size: 14px;
    font-weight: 400;
    color: #ea5455;
}
span.txtprice {
    font-weight: 700;
    color: #fff;
    font-size: 14px;
}
</style>
@endsection
@section('content')
<section class="section">
  <input type="hidden" id="ethAccountID" value="">
  <ul class="breadcrumb breadcrumb-style ">
    <li class="breadcrumb-item">
      <h4 class="page-title m-b-0">Packages</h4>
    </li>
    <li class="breadcrumb-item">
      <a href="{{url('/dashboard')}}">
        <i data-feather="home"></i></a>
      </li>
    </ul>
    <div class="section-body">
      <div class="row">

 
    

        @if($packages->count()>0)
        @foreach($packages as $pack)


@php

    $lending= \App\Models\LendingLog::where('package_id', $pack->id)


@endphp


        <div class="col-12 col-sm-12 col-sm-6 col-lg-4 ">
          <article class="article article-style-b1 purchase-card">
            <div class="article-header">
              <div class="article-image" data-background="{{asset('public/uploads/package/'.$pack->image)}}">
              </div>
                   <!-- <div class="article-badge">
                      <div class="article-badge-item bg-primary"><i class="fas fa-fire"></i> {{$pack->title}}</div>
                    </div>-->
                  </div>
                  <div class="article-details">
                    <div class="article-title">
                      <h2><a href="{{url('pack/'.encrypt($pack->id))}}">{{$pack->title}}</a></h2>
                    </div>

                    
                <form action="{{route('lend.preview')}}" method="get">
                    @csrf   
                    <div class="package-info">
                      <div class="card">
                        <div class="card-body">
                          <div class="d-flex justify-content-between">
                            <span class="txthead"> Price</span>
                            <span class="txtprice">{{general()->symbol}}{{number_format($pack->price,2)}} </span>
                          </div> 

                            <div class="d-flex justify-content-between">
                            <span class="txthead"> ROI (Monthly)</span>
                            <span class="txtprice">  {{$pack->per_month_roi,2}}% </span>
                          </div> 


                          <div class="d-flex justify-content-between">
                            <span class="txthead"> Referral Bonus</span>
                            <span class="txtprice"> {{$pack->referral_bonus,2}}% </span>
                          </div> 

                       {{--   <div class="d-flex justify-content-between">
                            <span class="txthead">Sale Price</span>
                            <span class="txtprice">{{general()->symbol}} {{number_format($pack->price,2)}} </span>
                          </div> 

                          <div class="d-flex justify-content-between">
                            <span class="txthead">PV</span>
                            <span class="txtprice">{{number_format($pack->pv)}} </span>
                          </div>
                          --}}    
                          
                          
                          
                        
                          
                        </div>
                      </div>
                    </div>
                    
                    <div class="article-cta">
                      <input type="hidden" name="package_id" value="{{encrypt($pack->id)}}">
                        <a href="{{url('pack/'.encrypt($pack->id))}}" class="btn btn-primary">Purchase Now</a>
                        
                    </div> 
                </form> 
                  </div>
                </article>
              </div>
              @endforeach
              @else
              <div class="col-12 col-sm-12 col-md-12 col-lg-12 text-center">
                <article class="article article-style-b1 purchase-card">
                  <div class="article-header">
                    <br>
                    <br>
                    <h1>Comming Soon</h1>
                  </div>
                </article>
              </div>
              @endif   
            </div>

@if(!($lending))
<div class="d-flex justify-content-center fs-5 fw-bold"><i class="text-danger"> Note:</i>&nbsp; You can upgrade later to earn more.</div>
@endif

          </div>
        </section>
   @endsection
