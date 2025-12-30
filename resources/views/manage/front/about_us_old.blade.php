@extends('layouts.front.app')
@section('title') {{$general->web_title}}@endsection
@section('content')


 <h1 class="text-center py-5">AboutUs</h1>
<div class="padding-bottom py-5">
    <div class="container">
    <div class="row">
      <div class="col-sm-6">
        @foreach($data as $about)
        <img src="{{asset('public/uploads/about/'.$about->image)}}" height="300px" width="100%">
      </div>
            <div class="col-sm-6">
              <h2>{!!$about->heading!!}</h2><br/>
              {{--<h5>{!!$about->sub_heading!!}</h5><br/>--}}
              <h5>CEO & FOUNDER</h5><br/>
              <h6 style="font-size:15px;">{!!$about->description!!}</h6><br/>
              {{--<span style="font-weight: bold;">youtube link:</span><a href="{{$about->youtube_link}}" target="_blank">{{$about->youtube_link}}</a>--}}
            </div>
             @endforeach
    </div>
      </div>
</div>

 <!-- Ayurvedic cosmetics   -->

        <div class="flash-sell-section mt-5 mb-5">
            <div class="container">
                <div class="section-header-2 left-style">
                    <h3 class="title">How we are ?</h3>
                </div>

                <div class="m--15">
                   <div class="row justify-content-between">

                    
                    <div class="col-sm-12" style="background: #fef4d7;">

                        
                        <p class="text-justify pt-5 pb-5">
                         Ayurvedic cosmetics play a significant role in promoting overall well-being by aligning with the principles of Ayurveda. These products not only enhance external beauty but also contribute to inner balance. By utilizing natural ingredients and personalized formulations, Ayurvedic cosmetics aim to harmonize individual doshas, supporting skin health and radiance while considering the unique constitution of each person. Incorporating Ayurvedic cosmetics into your routine can be a holistic approach to beauty, fostering harmony between the body, mind, and spirit.
                        </p>

                        
                    </div>
                </div> 
                
            </div>
        </div>

        <!-- end Ayurvedic cosmetics  -->
        <!-- Our vision  -->

        
        <div class="flash-sell-section mt-5 mb-5">
            <div class="container">
                <div class="section-header-2 left-style">
                    <h3 class="title">Our Vision</h3>
                </div>

                <div class="m--15">
                   <div class="row justify-content-between">

                    
                    <div class="col-sm-12" style="background: #fef4d7;">

                        
                        <p class="text-justify pt-5 pb-5">
                         Our vision is to be a guiding light on the path to holistic well-being, seamlessly blending Ayurvedic wisdom with modern lifestyles. We strive to provide a sanctuary of Ayurvedic wellness and cosmetics that empowers individuals to embrace their natural beauty and vitality. Through authentic products and personalized solutions, we aim to inspire a balanced and harmonious life, fostering a deeper connection between the ancient principles of Ayurveda and the demands of contemporary living. Our commitment is to guide you on a journey of self-discovery, where Ayurvedic wellness and cosmetics become integral elements of a radiant and fulfilling lifestyle.
                        </p>

                        
                    </div>
                </div> 
                
            </div>
        </div>
       </div>

        <!-- end Our vision -->
@endsection
 












