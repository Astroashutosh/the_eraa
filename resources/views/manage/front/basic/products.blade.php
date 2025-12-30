@extends('layouts.front.app')
@section('title') {{$general->web_title}}@endsection  
@section('content')

<style>
 nav ul{
    display: inline-flex;
    flex-wrap: wrap;
    justify-content: center;
    align-items: center;
    gap: 2px;
}
nav .active {
    color: #fff;
    background-color: var(--wd-primary-color);
}
nav li .page-link {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding-right: 5px;
    padding-left: 5px;
    min-width: 34px;
    height: 34px;
    /* color: var(--color-gray-900); */
    font-weight: 600;
    font-size: 14px;
    border-radius: calc(var(--wd-brd-radius) / 1.5);
    transition: all .2s ease;
}

a.active{

   text-decoration:underline !important;
   font-weight:800 !important;
}
</style>

<div class="main-page-wrapper">
   <div class="page-title  page-title-default title-size-small title-design-centered color-scheme-dark wd-nav-accordion-mb-on title-shop" style="">
      <div class="container">
         <h1 class="entry-title title">
            Shop                           
         </h1>
         <div class="wd-btn-show-cat wd-action-btn wd-style-text">
            <a href="#" rel="nofollow">
            Categories              </a>
         </div>
         <ul class="wd-nav-product-cat wd-nav wd-gap-m wd-style-underline has-product-count wd-mobile-accordion">
            <li class="cat-link shop-all-link">
               <a class="category-nav-link" href="{{url('/')}}">
               <span class="nav-link-summary">
               <span class="nav-link-text">
               All                      </span>
               <span class="nav-link-count">
               products                     </span>
               </span>
               </a>
            </li>
          {{--  
            @foreach($categories as $category)
            <li class="cat-item cat-item-15 ">
                <a class="category-nav-link" href="javascript:void(0)" >
                    <span class="nav-link-summary">
                        <span class="nav-link-text">{{$category->name}}</span>
                        <span class="nav-link-count"></span>
                    </span>
                </a>
            </li>
            @endforeach
            --}}
         </ul>
      </div>
   </div>
   <!-- MAIN CONTENT AREA -->
   <div class="container">
      <div class="row content-layout-wrapper align-items-start" style="padding:10px;">
         <aside class="sidebar-container col-lg-3 col-md-3 col-12 order-last order-md-first sidebar-left area-sidebar-shop">
            <div class="wd-heading">
               <div class="close-side-widget wd-action-btn wd-style-text wd-cross-icon">
                  <a href="#" rel="nofollow noopener">Close</a>
               </div>
            </div>
            <div class="widget-area">
               <div id="woocommerce_product_categories-2" class="wd-widget widget sidebar-widget woocommerce widget_product_categories">
                  <h5 class="widget-title">Product categories</h5>
                  <ul class="product-categories filter-category">
                  <li class="cat-item cat-item-65"><a href="" data-id="0" class="{{ $category_id == 0 ? 'active' : '' }}">
                      {{ __('All Category') }}
                     </a>
                    
                  </li>
                  @foreach($categories as $category)
                     <li class="cat-item cat-item-65"><a href="{{ route('products.category', ['id' => $category->id, 'slug' => slug($category->name)]) }}" data-id="{{ $category->id }}">{{$category->name}} </a></li>
                     @endforeach
                  </ul>
               </div>
               <div id="woocommerce_price_filter-2" class="wd-widget widget sidebar-widget woocommerce widget_price_filter">
                  <h5 class="widget-title">Filter by price</h5>
                      <form method="get" action="{{ url()->current() }}">
                     <div class="price_slider_wrapper">
                        <div id="slider-range"></div>
                        <div class="price_slider" style="display:none;"></div>
                        <div class="price_slider_amount" data-step="10">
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
               {{--<div id="woocommerce_top_rated_products-2" class="wd-widget widget sidebar-widget woocommerce widget_top_rated_products">
                  <h5 class="widget-title">Top rated products</h5>
                  <ul class="product_list_widget">
                     <li>
                        <span class="widget-product-wrap">
                           <a href="../product/skinerapy/index.html" title="Skinerapy" class="widget-product-img">
                           <img width="300" height="300" src="../wp-content/uploads/2023/11/Skinerapy-Image-for-Website-300x300.jpg" class="attachment-woocommerce_thumbnail size-woocommerce_thumbnail" alt="" decoding="async" srcset="https://geongangmi.com/wp-content/uploads/2023/11/Skinerapy-Image-for-Website-300x300.jpg 300w, https://geongangmi.com/wp-content/uploads/2023/11/Skinerapy-Image-for-Website-1024x1024.jpg 1024w, https://geongangmi.com/wp-content/uploads/2023/11/Skinerapy-Image-for-Website-150x150.jpg 150w, https://geongangmi.com/wp-content/uploads/2023/11/Skinerapy-Image-for-Website-768x768.jpg 768w, https://geongangmi.com/wp-content/uploads/2023/11/Skinerapy-Image-for-Website-1536x1536.jpg 1536w, https://geongangmi.com/wp-content/uploads/2023/11/Skinerapy-Image-for-Website-600x600.jpg 600w, https://geongangmi.com/wp-content/uploads/2023/11/Skinerapy-Image-for-Website.jpg 1600w" sizes="(max-width: 300px) 100vw, 300px" />      </a>
                           <span class="widget-product-info">
                              <a href="../product/skinerapy/index.html" title="Skinerapy" class="wd-entities-title">
                              Skinerapy         </a>
                              <div class="star-rating" role="img" aria-label="Rated 4.43 out of 5"><span style="width:88.6%">Rated <strong class="rating">4.43</strong> out of 5</span></div>
                              <span class="price"><span class="woocommerce-Price-amount amount"><bdi><span class="woocommerce-Price-currencySymbol">&#82;&#77;</span>219.00</bdi></span></span>
                           </span>
                        </span>
                     </li>

                  </ul>
               </div>--}}
            </div>
            <!-- .widget-area -->
         </aside>
         <!-- .sidebar-container -->
         <div class="site-content shop-content-area col-lg-9 col-12 col-md-9 description-area-before content-with-products wd-builder-off" role="main">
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
                  <p class="woocommerce-result-count">
                     Showing 1&ndash;12 of 26 results
                  </p>
               </div>
               <div class="wd-shop-tools">
                  <div class="wd-show-sidebar-btn wd-action-btn wd-style-text wd-burger-icon">
                     <a href="#" rel="nofollow">Show sidebar</a>
                  </div>

                  @php
                        $currentPerPage = request()->get('perpage', 3); // Default to 9
                     @endphp
              {{--    <div class="wd-products-per-page">
                     <span class="per-page-title">
                     Show           </span>
                      
                    @foreach([3,9, 12, 18, 24] as $perPageOption)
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
                      <a href="{{ url()->current() }}?shop_view=grid&per_row=2&perpage={{$currentPerPage}}" 
                        class="shop-view per-row-2 {{ session('per_row') == 2 ? 'current-variation' : '' }}" 
                        aria-label="Grid view 2">
                     </a>

                     <a href="{{ url()->current() }}?shop_view=grid&per_row=3&perpage={{$currentPerPage}}" 
                        class="shop-view per-row-3 {{ session('per_row') == 3 ? 'current-variation' : '' }}" 
                        aria-label="Grid view 3">
                     </a>

                     <a href="{{ url()->current() }}?shop_view=grid&per_row=4&perpage={{$currentPerPage}}" 
                        class="shop-view per-row-4 {{ session('per_row') == 4 ? 'current-variation' : '' }}" 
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
             @php
             if($per_row==2){
            $col=6;

             }elseif($per_row==3){
               $col=4;

             }else{
               $col=3;

             }




             @endphp

            <div class="products elements-grid wd-products-holder  wd-spacing-20 grid-columns-3 pagination-pagination align-items-start row" data-source="main_loop" data-min_price="" data-max_price="" data-columns="{{ $per_row }}">
            @if(!empty($products) && count($products)>0)
            @foreach ($products as $item)
               <div class="product-grid-item product wd-hover-quick  col-lg-{{$col}} col-md-{{$col}} col-6 first  type-product post-9984 status-publish onbackorder product_cat-beauty product_cat-health has-post-thumbnail shipping-taxable purchasable product-type-simple" data-loop="1" data-id="9984">
                  <div class="product-wrapper">
                     <div class="product-element-top wd-quick-shop">
                        <a href="{{route('product.detail', ['id'=>$item->id, 'slug'=>slug($item->name)])}}" class="product-image-link">
                        <img  style="height:300px; width:300px;" width="300" height="300" src="{{asset('public/uploads/store/'.$item->main_image)}}" class="attachment-woocommerce_thumbnail size-woocommerce_thumbnail" alt="" decoding="async" loading="lazy" srcset="{{asset('public/uploads/store/'.$item->main_image)}} 300w, {{asset('public/uploads/store/'.$item->main_image)}} 150w" sizes="(max-width: 300px) 100vw, 300px" />        </a>
                        {{---
                        <div class="wd-buttons wd-pos-r-t">
                           <div class="wd-compare-btn product-compare-button wd-action-btn wd-style-icon wd-compare-icon">
                              <a href="javascript:void(0)" class="add-to-compare" data-id="{{$item->id}}" rel="nofollow" data-added-text="Compare products">
                              <span>Compare</span>
                              </a>
                           </div>
                           <div class="quick-view wd-action-btn wd-style-icon wd-quick-view-icon">
                              <a
                                 href="{{route('product.detail', ['id'=>$item->id, 'slug'=>slug($item->name)])}}"
                                 class="open-quick-view quick-view-button"
                                 rel="nofollow"
                                 data-id="9984"
                                 >Quick view</a>
                           </div>
                           <div class="wd-wishlist-btn wd-action-btn wd-style-icon wd-wishlist-icon">
                              <a class="add-to-wish-list" href="javascript:void(0)" data-key="7285aa149a" data-id="{{$item->id}}" rel="nofollow" data-added-text="Browse Wishlist">
                              <span>Add to wishlist</span>
                              </a>
                           </div>
                        </div>
                        ----}}
                       
                        <div class="wd-add-btn wd-add-btn-replace">
                        <div class="cart-plus-minus quantity" style="color:black;background-color:white;">
                           <div class="cart-decrease qtybutton dec">
                                 <i class="las la-minus"></i>
                           </div>
                           <input type="number" name="quantity" step="1" min="1" value="1" class="integer-validation">
                           <div class="cart-increase qtybutton inc">
                                 <i class="las la-plus"></i>
                           </div>
                        </div>
                           <a type="button" class="button product_type_simple add_to_cart_button ajax_add_to_cart add-to-cart-loop cart-add-btn" data-id="{{ $item->id }}" data-product_sku=""  rel="nofollow"><span>Add to cart</span></a>         
                        </div>
                     </div>
                      @php
                        if($item->offer && $item->offer->activeOffer){
                              $discount = calculateDiscount($item->offer->activeOffer->amount, $item->offer->activeOffer->discount_type, $item->base_price);
                        }else $discount = 0;

                        $discount = ($item->mrp - $item->base_price);
                        $wCk = checkWishList($item->id);
                        $cCk = checkCompareList($item->id);
                     @endphp
                     <h3 class="wd-entities-title"><a href="{{route('product.detail', ['id'=>$item->id, 'slug'=>slug($item->name)])}}">{{$item->name}}</a></h3>
                     <div class="wd-product-cats">
                     @php
                        $categoryNames = collect($item->categories)->pluck('name')->implode(' / ');
                    @endphp
                        <a href="{{ route('products.category', ['id' => $item->categories->first()->id, 'slug' => slug($item->categories->first()->name)]) }}" rel="tag">{{ __($categoryNames) }}</a>
                     </div>
                     <span class="price"><span class="woocommerce-Price-amount amount"><bdi><span class="woocommerce-Price-currencySymbol"></span>
                    @if($discount > 0)

                    @if(!empty(Auth::user()))
                     {{ $general->symbol }} {{ getAmount($item->base_price, 2) }}
                    <del>{{ getAmount($item->mrp, 2) }}</del>

                    @else
                      {{ $general->symbol }} {{ getAmount($item->mrp, 2) }} 
                    @endif
                    @else
                  {{ $general->symbol }} {{ getAmount($item->mrp, 2) }}
                    @endif
                  </bdi></span></span>
                  </div>
               </div>
               @endforeach
            @endif
            </div>
            <div class="wd-loop-footer products-footer">
               <nav class="woocommerce-pagination wd-pagination">
               {{$products->appends(['perpage'=>@$perpage, 'brand'=>@$brand, 'category_id'=>$category_id, 'min'=>@$min, 'max'=>@$max])->links()}}
               </nav>
            </div>
         </div>

     
      </div>
      <!-- .main-page-wrapper --> 
   </div>
   <!-- end row -->
</div>
<!-- end container -->


@endsection

@push('script')
<script src="{{asset('public/assets/basic/ajax/libs/jquery/3.6.0/jquery.min.js')}}"></script>
    <script>
        (function($){

            $("input[type='checkbox'][name='brand']").on('click', function(){
                var brand = [];
                var min = $('input[name="min_price"]').val();
                var max = $('input[name="max_price"]').val();

                if($('#all-brand').is(':checked')){
                    $("input[type='checkbox'][name='brand']").not(this).prop('checked', false);
                }
                $('.brand-filter input:checked').each(function() {
                    brand.push(parseInt($(this).attr('value')));
                });

                var category_id = $(document).find('.filter-category li a.active').data('id');
                getFilteredData(brand, min, max, category_id);

            });

            function getFilteredData(brand, min=null, max=null, category_id=null, perpage=`{{ $perpage }}`){
                $("#overlay, #overlay2").fadeIn(300);
                $.ajax({
                    url: "{{ route('products.filter') }}",
                    method: "get",
                    data: {'brand':brand, 'perpage':perpage, 'min':min,  'max':max, 'category_id': category_id},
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
                var brand = [];

                var min = $('input[name="min_price"]').val();
                var max = $('input[name="max_price"]').val();

                $('.brand-filter input:checked').each(function() {
                    brand.push(parseInt($(this).attr('value')));
                });
                var category_id = $(document).find('.filter-category li a.active').data('id');
                getFilteredData(brand, min, max, category_id, perpage);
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
                    var brand = [];
                    var min = $('input[name="min_price"]').val();
                    var max = $('input[name="max_price"]').val();
                    $('.brand-filter input:checked').each(function() {
                        brand.push(parseInt($(this).attr('value')));
                    });

                    var category_id = $(document).find('.filter-category li a.active').data('id');
                    getFilteredData(brand, min, max, category_id)
                }
            });


            $( "#amount" ).val( "{{$general->symbol}}" + $( "#slider-range" ).slider( "values", 0 ) + " - {{$general->symbol}}" + $( "#slider-range" ).slider( "values", 1 ) );

            $('.filter-category li a').on('click', function(){

                $(document).find('.filter-category li a').removeClass('active');
                $(this).addClass('active');
                var category_id = $(this).data('id');
                var brand = [];
                var min = $('input[name="min_price"]').val();
                var max = $('input[name="max_price"]').val();

                $('.brand-filter input:checked').each(function() {
                    brand.push(parseInt($(this).attr('value')));
                });

                getFilteredData(brand, min, max, category_id);

            });

    })(jQuery)
    </script>
@endpush