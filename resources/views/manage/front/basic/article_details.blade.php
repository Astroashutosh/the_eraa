@extends('layouts.front.app')

@section('title') {{$page_title}} - {{$general->web_title}} @endsection  

@section('content') 
 
<link rel="stylesheet" href="{{asset('public/assets/basic/css/fontawesome.all.min.css')}}">
<link rel="stylesheet" href="{{asset('public/assets/basic/css/line-awesome.min.css')}}">
<link rel="stylesheet" href="{{asset('public/assets/basic/css/owl.min.css')}}">
<style>

 


    s{
        color:white;
    }
      div.quantity {
    display: inline-flex;
    vertical-align: top;
    white-space: nowrap;
    font-size: 0;
}
.form-cart {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    justify-content: var(--content-align);
}
  .wd-nav-tabs {
    align-items: center;
    --nav-gap: .001px;
}
</style>

<!-- Product Single Section Starts Here -->
<div class="category-section padding-bottom-half padding-top oh">
    <div class="container">
<h1 align="center">OUR ARTCLES</h1>
@foreach($articles as $article)

        <div class="row product-details-wrapper" style='margin:20px auto;'>
            <div class="col-lg-6 variant-images" style='padding:10px;' >
                            <div class="container-fluid">
                            
                                
                                    @if($article->image)
                                        <div class="thumbs">
                                            <img class="zoom_img"
                                                src="{{asset('public/uploads/blog/'.$article->image)}}" alt="@lang('products-details')"  style='height:400px; width:100%;'>
                                        </div>
                                
                                    
                                    @endif
                            </div>

            
            </div>
            <div class="col-lg-6">
                <div class="product-details-content product-details">
                    <h4 class="title" style='margin-top:5px;'>{{($article->title)}}</h4>         
                        <i style='font-style:italic;'>{{$article->categoary}}</i>
                                      <p>
                    {{($article->description)}}
                    </p> 
                    </div>
            </div>      
            
            


        </div>

        <hr>
    @endforeach



    </div>
</div>
 
 
 
@endsection

@push('script')
<script src="{{asset('public/assets/basic/js/bootstrap.min.js')}}"></script>
<script src="{{asset('public/assets/basic/ajax/libs/jquery/3.6.0/jquery.min.js')}}"></script>
<script src="{{asset('public/assets/basic/js/jquery-ui.min.js')}}"></script>
<script src="{{asset('public/assets/basic/js/owl.min.js')}}"></script>
 
@endpush

@push('breadcrumb-plugins')
    <li><a href="{{route('home')}}">@lang('Home')</a></li>
@endpush


@push('meta-tags')
    @include('partials.seo', ['seo_contents'=>@$seo_contents])
@endpush
