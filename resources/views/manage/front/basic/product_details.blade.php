@extends('layouts.front.app')

@section('title') {{$product->name}} - {{$general->web_title}} @endsection  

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
        <div class="row product-details-wrapper">
            <div class="col-lg-6 variant-images">
              <div class="container-fluid">
         
                
                    @if($images->count() == 0)
                        <div class="thumbs">
                            <img class="zoom_img"
                                src="{{asset('public/uploads/store/'.$product->main_image)}}" alt="@lang('products-details')"  style='height:400px; width:100%;'>
                        </div>
                    @else
                     @if(!empty($product)  && !empty($product->gallary))
                        @foreach(json_decode($product->gallary) as $gal)

                        <div class="thumbs">
                            <img class="zoom_img" src="{{asset('public/uploads/store/'.$gal)}}" alt="@lang('products-details')">
                        </div>
                        @endforeach
                      @endif
                    @endif
              </div>
          
                <br>
                <div id="carousel-574"
                                    class="wd-carousel-container  slider-type-product products wd-carousel-spacing-20" data-owl-carousel data-speed="3000" data-wrap="no" data-hide_pagination_control="yes" data-hide_prev_next_buttons="no" data-desktop="3" data-tablet_landscape="3" data-tablet="1" data-mobile="1">
                                    <div class="owl-carousel wd-owl owl-items-lg-3 owl-items-md-3 owl-items-sm-1 owl-items-xs-1">
                                  
              
                    @if(!empty($product)  && !empty($product->gallary))
                        @foreach(json_decode($product->gallary) as $gal)
                            
                        <div class="slide-product owl-carousel-item">
                                            <div class="product-grid-item product wd-hover-quick type-product post-9466 status-publish instock product_cat-health product_tag-antioxidant product_tag-antioxidant-supplement product_tag-broccoli-sprout product_tag-healthifact product_tag-immune-boosting product_tag-moringa product_tag-sulforaphane product_tag-vitamin-c has-post-thumbnail shipping-taxable purchasable product-type-simple" data-loop="1" data-id="9466">
                                                <div class="product-wrapper">
                                                <div class="product-element-top wd-quick-shop">
                        <div class="thumbs">
                            <img  src="{{asset('public/uploads/store/'.$gal)}}" alt="@lang('products-details')" height="80px">
                        </div>
                        </div>
</div>
</div>
</div>
                        @endforeach
                      @endif


                </div>
</div>
            </div>


            <div class="col-lg-6">
                <div class="product-details-content product-details">
                    <h4 class="pt-2 mb-0 title">{{__($product->name)}}</h4>
                    {{--
                    <div class="ratings-area justify-content-between">
                        <div class="ratings">
                          
                            @php echo __(display_avg_rating($product->reviews)) @endphp
                        </div>
                        <span class="ml-2 mr-auto">({{__($product->reviews->count())}})</span>
                    </div>
                    --}}
                    @if($product->show_in_frontend && $product->track_inventory)
                    @php $quantity = $product->stocks->sum('quantity'); @endphp
                    <div class="badge badge--{{$quantity>0?'success':'danger'}} stock-status">@lang('In Stock') (<span class="stock-qty">{{$quantity}}</span>)</div>
                    @endif

                    <div class="price">
                        @if($discount > 0)
                           <h5 class='py-1'><b> {{ $general->symbol }}<span class="special_price">{{ getAmount($product->base_price) }}</span></b>
                            <del>{{ $general->symbol }}</del><del class="price-data">{{ getAmount($product->mrp) }}</del><h5>
                        @else
                            {{ $general->symbol }}<span class="price-data">{{ getAmount($product->base_price) }}</span>
                        @endif
                    </div>

                    <p>
                        @php echo __($product->summary) @endphp
                    </p>

                    @forelse ($attributes as $attr)

                    @php $attr_data = getProuductAttributes($product->id, $attr->product_attribute_id); @endphp
                    @if($attr->productAttribute->type==1)
                    <div class="product-size-area attr-area">
                        <span class="caption">{{ __($attr->productAttribute->name_for_user) }}</span>
                        @foreach ($attr_data as $data)
                        <div class="product-single-size attribute-btn" data-type="1" data-discount={{$discount}} data-ti="{{$product->track_inventory}}" data-attr_count="{{$attributes->count()}}" data-id="{{$data->id}}" data-product_id="{{$product->id}}"  data-price="{{$data->extra_price}}" data-base_price="{{ $product->base_price }}" >{{$data->value}}</div>
                        @endforeach
                    </div>
                    @endif
                    @if($attr->productAttribute->type==2)
                    <div class="product-color-area attr-area">
                        <span class="caption">{{__($attr->productAttribute->name_for_user)}}</span>
                        @foreach ($attr_data as $data)
                        <div class="product-single-color attribute-btn" data-type="2" data-ti="{{$product->track_inventory}}" data-discount={{$discount}} data-attr_count="{{$attributes->count()}}" data-id="{{$data->id}}" data-product_id="{{$product->id}}" data-bg="{{$data->value}}" data-price="{{$data->extra_price}}" data-base_price="{{ $product->base_price }}"></div>
                        @endforeach
                    </div>

                    @endif
                    @if($attr->productAttribute->type==3)
                    <div class="product-color-area attr-area">
                        <span class="caption">{{__($attr->productAttribute->name_for_user)}}</span>
                        @foreach ($attr_data as $data)
                        <div class="product-single-color attribute-btn bg_img" data-type="3" data-ti="{{$product->track_inventory}}" data-discount={{$discount}} data-attr_count="{{$attributes->count()}}" data-id="{{$data->id}}" data-product_id="{{$product->id}}" data-price="{{$data->extra_price}}" data-base_price="{{ $product->base_price }}" data-background="{{ getImage(imagePath()['attribute']['path'].'/'. @$data->value) }}">
                        </div>
                        @endforeach
                    </div>
                    @endif
                    @endforeach

                    <div class="cart-and-coupon mt-3 form-cart">

                        <div class="attr-data">
                        </div>

                        <div class="cart-plus-minus quantity">
                            <div class="cart-decrease qtybutton dec">
                                <i class="las la-minus"></i>
                            </div>
                            <input style='width:50px;' type="number" name="quantity" step="1" min="1" value="1" class="integer-validation">
                            <div class="cart-increase qtybutton inc">
                                <i class="las la-plus"></i>
                            </div>
                        </div>
                         
                    
                        <div class="add-cart">
                          <button type="submit" class="cmn-btn cart-add-btn single_add_to_cart_button button alt" data-id="{{ $product->id }}">@lang('Add To Cart')</button>
                        </div>
                    </div>

                    <div>
                        <p class='my-2'>
                            <b>
                                @lang('Categories'):
                            </b>
                            @foreach ($product->categories as $category)
                                <a href="{{ route('products.category', ['id'=>$category->id, 'slug'=>slug($category->name)]) }}" style="color:black;">{{ __($category->name) }}</a>
                                @if(!$loop->last)
                                /
                                @endif
                            @endforeach
                        </p>
                        {{--<p>
                            <b>@lang('Model'):</b> {{ __($product->model) }}
                        </p>--}}
                        

                        <p>
                            <b>@lang('SKU'):</b> <span class="product-sku">{{$product->sku??__('Not Available')}}</span>
                        </p>

                        <p class="product-share">
                            <b>@lang('Share'):</b>
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" title="@lang('Facebook')" style="color:black; padding:5px;">

                                <i class="fab fa-facebook"></i>
                            </a>

                            <a href="https://wa.me/?text={{ __($product->name) }}%0A{{urlencode(url()->current())}}" style="color:black;  padding:5px;" title="@lang('Whatsapp')">

                            <i class="fab fa-whatsapp"></i>
                            </a>

                            <a href="https://www.instagram.com/" style="color:black;   padding:5px; " title="@lang('Instagram')">

                            <i class="fab fa-instagram"></i>
                           </a>

                      {{--      <a href="http://www.linkedin.com/shareArticle?mini=true&amp;url={{urlencode(url()->current()) }}&amp;title=my share text&amp;summary=dit is de linkedin summary" title="@lang('Linkedin')" style="color:black;">

                                <i class="fab fa-linkedin"></i>
                            </a>

                            <a href="https://twitter.com/intent/tweet?text={{ __($product->name) }}%0A{{ url()->current() }}" title="@lang('Twitter')" style="color:black;">

                                <i class="fab fa-twitter"></i>
                            </a>
                            --}}
                        </p>
                        @php
                            $wCk = checkWishList($product->id);
                        @endphp
                        {{--
                        <p class="product-details-wishlist">
                            <b>@lang('Add To Wishlist'): </b>
                            <a href="javascript:void(0)" title="@lang('Add To Wishlist')" class="add-to-wish-list {{$wCk?'active':''}}" data-id="{{$product->id}}" style="color:black;"><i class="fa fa-heart"></i></a>
                        </p>--}}

                        @if($product->meta_keywords)
                        <p>
                            <b>
                                @lang('Tags'):
                            </b>
                            @foreach ($product->meta_keywords as $tag)
                                <a href="">{{ __($tag) }}</a>@if(!$loop->last),@endif
                            @endforeach
                        </p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Product Single Section Ends Here -->

<!-- Product Single Section Starts Here -->
<div class="products-description padding-bottom padding-top-half mt-3">
    <div class="container">

        <ul class="nav nav-tabs wd-nav-tabs">
            <li>
                <a href="#description" class="active" data-toggle="tab" style="color:black; font-weight:600;">@lang('Description')</a>
            </li>

            {{--<li>
                <a href="#specification"  data-toggle="tab">@lang('Specification') </a>
            </li>

            <li>
                <a href="#video" data-toggle="tab">@lang('Video')</a>
            </li>
         
      
            <li>
                <a href="#reviews" data-toggle="tab" style="color:black;">@lang('Reviews')({{__($product->reviews->count())}})</a>
            </li>
            --}}

        </ul>
        <div class="tab-content">
            <div class="tab-pane fade show active" id="description">
                <div class="description-item">
                    @if($product->description)
                    <p>
                        @lang($product->description)
                    </p>

                    @else
                    <div class="alert cl-title alert--base" role="alert">
                        @lang('No Description For This Product')
                    </div>
                    @endif
                </div>

                @if($product->extra_descriptions)
                <div class="description-item">
                    @foreach ($product->extra_descriptions as $item)
                        <h5>{{ __($item['key']) }}</h5>
                        <p>
                            @php
                                echo __($item['value']);
                            @endphp
                        </p>
                    @endforeach
                </div>

                @endif
            </div>
            <div class="tab-pane fade " id="specification">
                <div class="specification-wrapper">
                    @if($product->specification)
                        <h5 class="title">@lang('Specification')</h5>
                        <div class="table-wrapper">
                            <table class="specification-table">
                                @foreach ($product->specification as $item)
                                <tr>
                                    <th>{{ __($item['name']) }}</th>
                                    <td>{{ __($item['value']) }}</td>
                                </tr>
                                @endforeach
                            </table>
                        </div>
                    @else
                    <div class="alert cl-title alert--base" role="alert">
                        @lang('No Specification For This Product')
                    </div>
                    @endif
                </div>
            </div>

            <div class="tab-pane fade" id="video">
                @if($product->video_link && $product->video_link != '')
                <iframe width="560" height="315" src="{{$product->video_link}}" allow="autoplay; encrypted-media"
                    allowfullscreen></iframe>
                @else
                <div class="alert cl-title alert--base" role="alert">
                    @lang('No Video For This Product')
                </div>
                @endif
            </div>

            <div class="tab-pane fade" id="reviews">
                <div class="review-area">

                </div>
            </div>
        </div>

      {{-- 
        @if($related_products)
            <div class="related-products mt-5">
                <h5 class="title bold mb-3 mb-lg-4">@lang('Related Products')</h5>
                <div class="m--15 oh">
                    <div class="related-products-slider owl-carousel owl-theme">
                        @foreach($related_products as $item)

              
              @include('manage.front.product_item',['item' => $item])  
                    @endforeach
                    </div>
                </div>
            </div>
        @endif
--}}
<h4 class='my-3'> Related Products : </h4>        

<div id="carousel-573"
                                    class="wd-carousel-container  slider-type-product products wd-carousel-spacing-20" data-owl-carousel data-speed="3000" data-wrap="no" data-hide_pagination_control="yes" data-hide_prev_next_buttons="no" data-desktop="3" data-tablet_landscape="3" data-tablet="1" data-mobile="1">
                                    <div class="owl-carousel wd-owl owl-items-lg-3 owl-items-md-3 owl-items-sm-1 owl-items-xs-1">
                                       
                                    @foreach ($related_products as $item)
                                        <div class="slide-product owl-carousel-item">
                                            <div class="product-grid-item product wd-hover-quick type-product post-9466 status-publish instock product_cat-health product_tag-antioxidant product_tag-antioxidant-supplement product_tag-broccoli-sprout product_tag-healthifact product_tag-immune-boosting product_tag-moringa product_tag-sulforaphane product_tag-vitamin-c has-post-thumbnail shipping-taxable purchasable product-type-simple" data-loop="1" data-id="9466">
                                                <div class="product-wrapper">
                                                <div class="product-element-top wd-quick-shop">
                                                    <a href="{{route('product.detail', ['id'=>$item->id, 'slug'=>slug($item->name)])}}" class="product-image-link">
                                                       {{-- <div class="product-labels labels-rounded"><span class="new product-label">New</span></div>--}}
                                                        <img style="height:300px; width:355px;"  loading="lazy" decoding="async" width="300" height="300" src="{{asset('public/uploads/store/'.$item->main_image)}}" class="attachment-woocommerce_thumbnail size-woocommerce_thumbnail" alt="" srcset="{{asset('public/uploads/store/'.$item->main_image)}} 300w, {{asset('public/uploads/store/'.$item->main_image)}} 1024w, {{asset('public/uploads/store/'.$item->main_image)}} 150w, {{asset('public/uploads/store/'.$item->main_image)}} 768w, {{asset('public/uploads/store/'.$item->main_image)}} 1536w, {{asset('public/uploads/store/'.$item->main_image)}} 600w, {{asset('public/uploads/store/'.$item->main_image)}} 1600w" sizes="(max-width: 300px) 100vw, 300px" />      
                                                    </a>
                                                    {{---
                                                    <div class="wd-buttons wd-pos-r-t">
                                                        <div class="wd-compare-btn product-compare-button wd-action-btn wd-style-icon wd-compare-icon">
                                                            <a href="javascript:void(0)"  class="add-to-compare" data-id="{{$item->id}}" rel="nofollow" data-added-text="Compare products">
                                                            <span>Compare</span>
                                                            </a>
                                                        </div>
                                                        <div class="quick-view wd-action-btn wd-style-icon wd-quick-view-icon">
                                                            <a
                                                            href="{{route('product.detail', ['id'=>$item->id, 'slug'=>slug($item->name)])}}"
                                                            class="open-quick-view quick-view-button"
                                                            rel="nofollow"
                                                            data-id="9466"
                                                            >Quick view</a>
                                                        </div>
                                                        <div class="wd-wishlist-btn wd-action-btn wd-style-icon wd-wishlist-icon">
                                                            <a class="add-to-wish-list" href="javascript:void(0)" data-key="" data-id="{{$item->id}}" rel="nofollow" data-added-text="Browse Wishlist">
                                                            <span>Add to wishlist</span>
                                                            </a>
                                                        </div>
                                                    </div>
                                                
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
                                                    <a type="button" class="button product_type_simple add_to_cart_button ajax_add_to_cart add-to-cart-loop cart-add-btn" data-id="{{ $item->id }}" data-product_sku="" aria-label="" rel="nofollow" ><span>Add to cart</span></a>           
                                                    </div>

                                                    --}}


                                                </div>
                                                @php
                        if($item->offer && $item->offer->activeOffer){
                              $discount = calculateDiscount($item->offer->activeOffer->amount, $item->offer->activeOffer->discount_type, $item->base_price);
                        }else $discount = 0;

                        $discount = ($item->mrp - $item->base_price);
                        $wCk = checkWishList($item->id);
                        $cCk = checkCompareList($item->id);
                     @endphp
                                                <h3 class="wd-entities-title"><a href="{{route('product.detail', ['id'=>$item->id, 'slug'=>slug($item->name)])}}">{{ $item->name }}</a></h3>
                                                @php
                                                    $categoryNames = collect($item->categories)->pluck('name')->implode(' / ');
                                                @endphp
                                                <div class="wd-product-cats">
                                                    <a href="{{ route('products.category', ['id' => $item->categories->first()->id, 'slug' => slug($item->categories->first()->name)]) }}" rel="tag">{{ __($categoryNames) }}</a>       
                                                </div>
                                                {{--
                                                <div class="wd-star-rating">
                                                    <div class="star-rating" role="img" aria-label="Rated 4.42 out of 5">
                                                        <span style="width:88.4%">
                                                        Rated <strong class="rating">4.42</strong> out of 5     </span>
                                                    </div>
                                                </div>--}}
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
                                        </div>   
                            @endforeach
                                    
                                    </div>
                                    <!-- end product-items -->
                                    </div>
                                    <!-- end #carousel-573 -->
 


    </div>
</div>
@endsection

@push('script')
<script src="{{asset('public/assets/basic/js/bootstrap.min.js')}}"></script>
<script src="{{asset('public/assets/basic/ajax/libs/jquery/3.6.0/jquery.min.js')}}"></script>
<script src="{{asset('public/assets/basic/js/jquery-ui.min.js')}}"></script>
<script src="{{asset('public/assets/basic/js/owl.min.js')}}"></script>
<script>
    'use strict';
    (function($){
        var pid = '{{ $product->id }}';
        load_data(pid);
        function load_data(pid, url="{{ route('product_review.load_more') }}") {
            $.ajax({
                url: url,
                method: "GET",
                data: { pid: pid },
                success: function (data) {
                    $('#load_more_button').remove();
                    $('.review-area').append(data);
                }
            });
        }
        $(document).on('click', '#load_more_button', function () {
            var id  = $(this).data('id');
            var url = $(this).data('url');
            $('#load_more_button').html(`<b>{{ __('Loading') }} <i class="fa fa-spinner fa-spin"></i> </b>`);
            load_data(pid, url);
        });

    })(jQuery)

</script>
@endpush

@push('breadcrumb-plugins')
    <li><a href="{{route('home')}}">@lang('Home')</a></li>
@endpush


@push('meta-tags')
    @include('partials.seo', ['seo_contents'=>@$seo_contents])
@endpush
