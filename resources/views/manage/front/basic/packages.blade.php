{{--@extends($activeTemplate .'layouts.master')--}}
@extends('layouts.front.app')

@section('title') {{$page_title}} @endsection  

@section('content') 
<link rel="stylesheet" href="{{asset('public/assets/basic/css/bootstrap.min.css')}}">
<link rel="stylesheet" href="{{asset('public/assets/basic/css/fontawesome.all.min.css')}}">
<link rel="stylesheet" href="{{asset('public/assets/basic/css/line-awesome.min.css')}}">
<style>
     .filter-category-header {
    justify-content: space-between;
    margin: 0 -15px 30px;
    display: flex;
    flex-wrap: wrap;
}
.filter-category-header .fileter-select-item {
    padding: 0 15px 15px;
}

ul li {
    list-style: none;
    padding: 5px 0;
}
.view-number {
    margin: -3px;
    display: flex;
}
.view-number li {
    padding: 5px;
    cursor: pointer;
    display: flex;
    justify-content: center;
    margin: 3px;
    border: 1px solid #e5e5e5;
    -webkit-border-radius: 5px;
    -moz-border-radius: 5px;
    border-radius: 5px;
}
.view-number li .bar {
    display: inline-block;
    margin: 3px;
    width: 5px;
    height: 20px;
    background: rgba(0, 104, 225, 0.3);
}
.view-style {
    border: none !important;
    margin: -5px !important;
}
.view-style li {
    padding: 5px !important;
    background: transparent !important;
}
.view-style li a {
    color: #000;
    font-size: 24px;
    width: 38px;
    height: 38px;
    line-height: 40px;
    padding: 0 !important;
    background: rgba(0, 0, 0, 0.1);
    text-align: center;
    -webkit-border-radius: 5px;
    -moz-border-radius: 5px;
    border-radius: 5px;
}
.filter-in {
    font-size: 24px;
    width: 40px;
    text-align: center;
    line-height: 40px;
    height: 40px;
    color: #ffffff;
    background: #ff0000;
    -webkit-border-radius: 5px;
    -moz-border-radius: 5px;
    border-radius: 5px;
    margin: 1px;
    cursor: pointer;
}
.product-item-2-inner {
    padding: 15px;
    position: relative;
    overflow: hidden;
    border: 1px solid #e5e5e5;
    -webkit-border-radius: 6px;
    -moz-border-radius: 6px;
    border-radius: 6px;
    -webkit-transition: all ease 0.3s;
    -moz-transition: all ease 0.3s;
    transition: all ease 0.3s;
}
.product-item-2-inner {
    padding: 15px;
    position: relative;
    overflow: hidden;
    border: 1px solid #e5e5e5;
    -webkit-border-radius: 6px;
    -moz-border-radius: 6px;
    border-radius: 6px;
    -webkit-transition: all ease 0.3s;
    -moz-transition: all ease 0.3s;
    transition: all ease 0.3s;
}
.product-item-2-inner .product-thumb a {
    display: block;
}
a {
    background-color: transparent;
}
.product-item-2-inner .product-thumb img {
    width: 100%;
    height: 200px;
}
.product-item-2-inner .product-content {
    position: relative;
}
.product-item-2-inner .product-content .product-before-content {
    background: #ffffff;
    padding-top: 15px;
    -webkit-transition: all ease 0.3s;
    -moz-transition: all ease 0.3s;
    transition: all ease 0.3s;
}
.product-item-2-inner .product-content .title {
    font-size: 16px;
    line-height: 26px;
}
.product-item-2-inner .product-content .title a {
    display: -webkit-box;
    -webkit-box-orient: vertical;
    -webkit-line-clamp: 1;
    overflow: hidden;
    text-overflow: ellipsis;
}
  .mb-30-none {
    margin-bottom: -30px !important;
}
  .mb-30 {
    margin-bottom: 95px;
}
.ratings-area{
    display: flex;
    flex-wrap: wrap;
}

.product-item-2-inner .product-content .title {
    font-size: 16px;
    line-height: 26px;
}
.product-item-2-inner .product-content .price {
    font-weight: 700;
    color: #ff0000;
}
.product-item-2-inner .product-content .price del {
    color: #555555;
    font-size: 80%;
}
.product-item-2-inner .product-content .product-after-content {
    text-align: center;
    position: absolute;
    right: 0;
    bottom: 0;
    left: 0;
    background: #ffffff;
    z-index: 1;
    padding-top: 10px;
    opacity: 0;
    -webkit-transform: scale(0.8);
    -ms-transform: scale(0.8);
    transform: scale(0.8);
    -webkit-transition: all ease 0.3s;
    -moz-transition: all ease 0.3s;
    transition: all ease 0.3s;
}
.product-item-2-inner .product-content .product-after-content .price {
    margin-top: 5px;
}


@media (max-width: 600px) {
    .products-view-grid{
    display:none;
    }
}

</style>

<!-- Category Section Starts Here -->
<div class="category-section padding-bottom padding-top">
    <div class="container">

        @if($products->count() == 0)
        <div class="col-lg-12 mb-30">
            @include($activeTemplate.'partials.empty_message', ['message' => __($empty_message)])
        </div>
        @else
        <div class="row"> 
            <div class="col-xl-3">
                <aside class="category-sidebar">  
                    <div class="widget d-xl-none">
                        <div class="d-flex justify-content-between">
                            <h5 class="title border-0 pb-0 mb-0">@lang('Filter')</h5>
                            <div class="close-sidebar"><i class="las la-times"></i></div>
                        </div>
                    </div>

                     <div id="woocommerce_price_filter-2" class="wd-widget widget sidebar-widget woocommerce widget_price_filter">
                        <h5 class="title">@lang('Filter by Price ')</h5>
                        <form method="get" action="{{ route('pack.filter') }}">
                      
                         <div class="price_slider_wrapper"> 
                            <div class="price_slider" style="display:none;"></div>
                            <div class="price_slider_amount" data-step="">
                               <label class="screen-reader-text" for="min_price">Min price</label>
                               <input type="text" id="min_price" name="min_price" value="{{$min_price}}" data-min="{{$min_price}}" placeholder="Min price" />
                               <label class="screen-reader-text" for="max_price">Max price</label>
                               <input type="text" id="max_price" name="max_price" value="{{$max_price}}" data-max="{{$max_price}}" placeholder="Max price" />
                                  <button type="submit" class="button">Filter</button>
                               <div class="price_label" style="display:none;">
                                  Price: <span class="from"></span> &mdash; <span class="to"></span>
                               </div>
                                        <div class="clear"></div>
                            </div>
                         </div>
                      </form>
                    </div>

                 
                    
                </aside>
            </div>
            <div class="col-xl-9">
                
                 <div class="woocommerce-notices-wrapper"></div>
                <div class="shop-loop-head">
               <div class="wd-shop-tools">
                  <div class="wd-breadcrumbs">
                     <nav class="woocommerce-breadcrumb" aria-label="Breadcrumb">           
                        <a href="{{url('/')}}" class="breadcrumb-link breadcrumb-link-last">
                        Home                </a>
                        <span class="breadcrumb-last">
                        Shop                </span>
                     </nav>
                  </div>
                 <!--  <p class="woocommerce-result-count">
                     Showing 1&ndash;12 of 26 results
                  </p> -->
               </div>
               <div class="wd-shop-tools">
                  <div class="wd-show-sidebar-btn wd-action-btn wd-style-text wd-burger-icon">
                     <a href="#" rel="nofollow">Show sidebar</a>
                  </div>
                  @php
                        $currentPerPage = request()->get('perpage', 5); // Default to 9
                     @endphp
                  {{--
                  <div class="wd-products-per-page">
                     <span class="per-page-title">
                     Show           </span>
                      
                    @foreach([5,10, 15, 20, 50] as $perPageOption)
                        <a rel="nofollow noopener" 
                           href="{{ request()->fullUrlWithQuery(['perpage' => $perPageOption]) }}" 
                           class="per-page-variation {{ $currentPerPage == $perPageOption ? 'current-variation' : '' }}">
                              <span>{{ $perPageOption }}</span>
                        </a>
                        <span class="per-page-border"></span>
                     @endforeach
                  </div>
                  --}}
                  <div class="wd-products-shop-view products-view-grid">
                                    <a  @if($per_row!=2) style='color:#bbb' @endif href="{{ url()->current() }}?per_row=2" 
                                        class="shop-view per-row-2 {{ $per_row == 2 ? 'current-variation' : '' }}" 
                                        aria-label="Grid view 2">
                                    </a>

                                    <a @if($per_row!=3) style='color:#bbb' @endif  href="{{ url()->current() }}?per_row=3" 
                                        class="shop-view per-row-3 {{ $per_row == 3 ? 'current-variation' : '' }}" 
                                        aria-label="Grid view 3">
                                    </a>

                                    <a  @if($per_row!=4) style='color:#bbb' @endif   href="{{ url()->current() }}?per_row=4" 
                                        class="shop-view per-row-4 {{ $per_row == 4 ? 'current-variation' : '' }}" 
                                        aria-label="Grid view 4">
                                    </a>
                                </div>
                  <div class="wd-filter-buttons wd-action-btn wd-style-text">
                     <a href="#" rel="nofollow" class="open-filters">Filters</a>
                  </div>
               </div>
            </div>

            @if(!empty(request()->min_price) and !empty(request()->max_price))
            <h6> <b>Price Range :</b> {{ $general->symbol }} {{request()->min_price}}  - {{ $general->symbol }} {{request()->max_price}} </h6>

            @endif
             <div class="filters-area">
               <div class="filters-inner-area align-items-start row">
                 <div id="WOODMART_Widget_Sorting" class="wd-widget widget filter-widget widget-count-2 col-lg-6 col-md-6 col-sm-6 col-12 woodmart-woocommerce-sort-by">
                     <h5 class="widget-title">Sort by</h5>
                     <form class="woocommerce-ordering-list wd-style-underline wd-ordering-mb-icon" method="get">
                        <ul>
                           <!-- <li>
                              <a href="index5156.html?orderby=popularity" data-order="popularity" class="">Popularity</a>
                           </li> -->
                           <!-- <li>
                              <a href="indexa0bc.html?orderby=rating" data-order="rating" class="">Average rating</a>
                           </li> -->
                           @foreach([ 'date' => 'Newness', 'price' => 'Price: low to high', 'price-desc' => 'Price: high to low'] as $key => $value)
                           <li>
                                 <a href="{{ request()->fullUrlWithQuery(['orderby' => $key]) }}" class="{{ request('orderby') == $key ? 'current-state' : '' }}">
                                    {{ $value }}
                                 </a>
                           </li>
                        @endforeach
                        </ul>
                     </form>
                  </div>
                 <div id="WOODMART_Widget_Price_Filter" class="wd-widget widget filter-widget widget-count-2 col-lg-6 col-md-6 col-sm-6 col-12 woodmart-price-filter">
                     <h5 class="widget-title">Price filter</h5>
                     <div class="woodmart-price-filter">
                        <ul>
                        <li><a href="{{ request()->fullUrlWithQuery(['min' => 0, 'max' => 10000]) }}" class="{{ request('min') == 0 && request('max') == 10000 ? 'current-state' : '' }}">All</a></li>
                        <li><a href="{{ request()->fullUrlWithQuery(['min' => $min_price, 'max' => $max_price]) }}" class="{{ request('min') == $min_price && request('max') == $max_price ? 'current-state' : '' }}">
                           &#082;&#077;{{ $min_price }} - &#082;&#077;{{ $max_price }}</a></li>
                        </ul>
                     </div>
                  </div>
               </div>
            </div>
                <div class="position-relative">
                    <div id="overlay">
                        <div class="cv-spinner">
                            <span class="spinner"></span>
                        </div>
                    </div>
                    <div class="overlay-2" id="overlay2"></div>
                    <div class="page-main-content">
                        <div class="row mb-30-none page-main-content" id="grid-view">

                        @php
             if($per_row==2){
            $col=6;

             }elseif($per_row==3){
               $col=4;

             }else{
               $col=3;

             }




             @endphp
                            @foreach ($products as $item)
                           
                            <div class="col-lg-{{$col}} col-sm-6 grid-control mb-30">
                                @include('manage.front.package_item',['item' => $item])
                            </div>
                            @endforeach
                        </div>


                        {{$products->appends(['perpage'=>@$perpage,'min'=>@$min, 'max'=>@$max])->links()}}
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
<!-- Category Section Ends Here -->
@endsection

@push('breadcrumb-plugins')
    <li><a href="{{route('home')}}">@lang('Home')</a></li>
@endpush

@push('meta-tags')
    @include('partials.seo')
@endpush

@push('script')
<script src="{{asset('public/assets/basic/js/bootstrap.min.js')}}"></script>
<script src="{{asset('public/assets/basic/ajax/libs/jquery/3.6.0/jquery.min.js')}}"></script>
<script src="{{asset('public/assets/basic/js/jquery-ui.min.js')}}"></script>
    <script>
        (function($){


            function getFilteredData(min=null, max=null, perpage=`{{ $perpage }}`){
                $("#overlay, #overlay2").fadeIn(300);
                $.ajax({
                    url: "{{ route('pack.filter') }}",
                    method: "get",
                    data: {'perpage':perpage, 'min':min,  'max':max},
                    success: function(result){
                        $('.ajax-preloader').addClass('d-none');
                        $('.page-main-content').html(result);
                    }
                }).done(function() {
                    setTimeout(function(){
                        $("#overlay, #overlay2").fadeOut(300);
                    },500);
                });
            }

            $(document).on('change', '.product-page-per-view select', function(){
                var perpage = $(this).val();
                var min = $('input[name="min_price"]').val();
                var max = $('input[name="max_price"]').val();
                getFilteredData(min, max, perpage);
            });

            $("#slider-range").slider({
                range: true,
                min: {{$min_price}},
                max: {{$max_price}},
                values: [ {{$min_price}}, {{$max_price}} ],
                slide: function( event, ui ) {
                    $( "#amount" ).val( "{{$general->symbol}}" + ui.values[ 0 ] + " - {{$general->symbol}}" + ui.values[ 1 ] );
                    $('input[name=min_price]').val(ui.values[ 0 ]);
                    $('input[name=max_price]').val(ui.values[ 1 ]);
                },
                change: function(){
                  
                    var min = $('input[name="min_price"]').val();
                    var max = $('input[name="max_price"]').val();
                   

                    var category_id = $(document).find('.filter-category li a.active').data('id');
                    getFilteredData( min, max)
                }
            });


            $( "#amount" ).val( "{{$general->symbol}}" + $( "#slider-range" ).slider( "values", 0 ) + " - {{$general->symbol}}" + $( "#slider-range" ).slider( "values", 1 ) );

            $('.filter-category li a').on('click', function(){

                $(document).find('.filter-category li a').removeClass('active');
                $(this).addClass('active');
              
                var min = $('input[name="min_price"]').val();
                var max = $('input[name="max_price"]').val();


                getFilteredData(min, max);

            });

    })(jQuery)
    </script>
@endpush
