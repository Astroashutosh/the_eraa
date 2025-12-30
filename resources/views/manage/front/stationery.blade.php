@extends('layouts.front.app')
@section('title') {{$general->web_title}}@endsection
@section('content')

<div class="hero-section section-bg py-4">
    <div class="container">
        <ul class="breadcrumb">

            
    <li><a href="{{url('/')}}">Home</a></li>


            <li>Products by Category - Stationery</li>
           
        </ul>
    </div>
</div>
        
<!-- Category Section Starts Here -->

<div class="category-section padding-bottom padding-top">

    <div class="container">

        
            <div class="col-lg-12 mb-30">

                <div class="empty-message">
    <img src="{{url('public/assets/besic/images/empty.png')}}" alt="">
    <div class="message">Sorry! No Product Found.</div>

</div>

            </div>

        
    </div>

</div>

@endsection