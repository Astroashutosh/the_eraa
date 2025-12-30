<!-- Featured Section Starts Here -->
<style type="text/css">
    .designproduct
    {
        background:white;
        border-radius: 10px !important;
    }

    .product-item-2
    {
        margin: 8px;
    }
    .price
    {
        color: black;
    }
    .product-before-content:hover
    {
        background: none;
    }
    
</style>
<div class="featured-section padding-bottom-half padding-top-half oh">
    <div class="container">
        <div class="section-header-2">
            <h3 class="title">@lang('Read Our Blogs')</h3>
            <!-- <a href="{{ route('products') }}" class="custom-button theme btn-sm">@lang('View All Products')</a> -->
        </div>
        
       <div class="m--15">
            <div class="row">
                 <?php  $i=0?>
                @foreach ($featured_products as $key=>$item)
                 <?php $i++?>
                   
                @if($i>3)
               
                @php
                    if($item->offer && $item->offer->activeOffer){
                        $discount = calculateDiscount($item->offer->activeOffer->amount, $item->offer->activeOffer->discount_type, $item->base_price);
                    }else $discount = 0;
                    $wCk = checkWishList($item->id);
                    $cCk = checkCompareList($item->id);
                @endphp

                <div class="col-sm-4">
                    <div class="product-item-2-inner wish-buttons-in designproduct">
                        <!-- <ul class="wish-react">
                            <li>
                                <a href="javascript:void(0)" title="@lang('Add To Wishlist')" class="add-to-wish-list {{$wCk?'active':''}}" data-id="{{$item->id}}"><i class="lar la-heart"></i></a>
                            </li>
                            <li>

                                <a href="javascript:void(0)" title=" @lang('Compare')" class="add-to-compare {{$cCk?'active':''}}" data-id="{{$item->id}}"><i class="las la-sync-alt"></i></a>
                            </li>
                        </ul> -->
                        <div class="product-thumb" style="height: 200px">
                            <a href="{{route('product.detail', ['id'=>$item->id, 'slug'=>slug($item->name)])}}">
                                <img src="{{ getImage(imagePath()['product']['path'].'/thumb_'.@$item->main_image, imagePath()['product']['size']) }}" alt="@lang('flash')"  style="height: 200px">
                            </a>
                        </div>
                        <div class="product-content">
                            <div class="product-content" style="padding-top: 15px;">
                                <!-- <h6 class="title">
                                    <a href="{{route('product.detail', ['id'=>$item->id, 'slug'=>slug($item->name)])}}">{{ __($item->name) }}</a>
                                </h6> -->
                                <div class="ratings-area justify-content-between price">
                                    
                                        <p>These Super Easy Habits Prevent Eye Strain</p>
                                </div>
                                 <div class="ratings-area justify-content-between" >
                                    <div class="sortdes">
                                        <span>Do your eyes feel strained and dry after using a laptop? Does your</span>

                                    </div>
                                </div> 
                                <div class="ratings-area justify-content-between" style="margin-top: 15px;">
                                    <div class="" >
                                          <span>By Dinesh</span>
                                        
                                    </div>

                                   
                                    <div class="price" style="margin-top: 10px;">
                                       
                                         <p>April 22,2022</p> 
                                    </div>
                                </div>
                            </div>
                          
                           <!--  <div class="product-after-content">
                                <button data-product="{{$item->id}}" class="cmn-btn btn-sm quick-view-btn">
                                    @lang('View')
                                </button>
                                <div class="price">
                                    @if($discount > 0)
                                    {{ $general->cur_sym }}{{ $item->base_price - $discount }}
                                    <del>{{ getAmount($item->base_price, 2) }}</del>
                                    @else
                                    {{ $general->cur_sym }}{{ getAmount($item->base_price, 2) }}
                                    @endif
                                </div>
                            </div> -->
                        </div>
                    </div>
                </div>
                @endif
                @endforeach

            </div>
        </div>
    </div>
</div>
 
<br/>
<!-- Featured Section Ends Here -->
