
 @php
        if($item->offer && $item->offer->activeOffer){
            $discount = calculateDiscount($item->offer->activeOffer->amount, $item->offer->activeOffer->discount_type, $item->base_price);
        }else $discount = 0;

        $discount = ($item->mrp - $item->base_price);
        $wCk = checkWishList($item->id);
        $cCk = checkCompareList($item->id);
    @endphp
<div class="product-item-2 m-0">
                                    <div class="product-item-2-inner wish-buttons-in">
                                        <div class="product-thumb">
                                            <ul class="wish-react">
                                                <li>
                                                    <a href="javascript:void(0)" title="@lang('Add To Wishlist')" class="add-to-wish-list {{$wCk?'active':''}}" data-id="{{$item->id}}"><i class="lar la-heart"></i></a>
                                                </li>
                                                <li>
                                                    <a href="javascript:void(0)" title="@lang('Compare')" class="add-to-compare {{$cCk?'active':''}}" data-id="{{$item->id}}"><i class="las la-sync-alt"></i></a>
                                                </li>
                                            </ul>

                                            <a href="{{route('product.detail', ['id'=>$item->id, 'slug'=>slug($item->name)])}}">
                                                <img src="{{asset('public/uploads/store/'.$item->main_image)}}" alt="@lang('flash')">
                                            </a>
                                        </div>

                                        <div class="product-content">
                                            <div class="product-before-content">
                                                <h6 class="title">                         
                                                    <a href="{{route('product.detail', ['id'=>$item->id, 'slug'=>slug($item->name)])}}">{{ __($item->name) }}</a>
                                                </h6>
                                                <p class="title mt-1">                                                  
                                                    @php
                                                        $categoryNames = collect($item->categories)->pluck('name')->implode(' / ');
                                                    @endphp
                                                    <a href="{{ route('products.category', ['id' => $item->categories->first()->id, 'slug' => slug($item->categories->first()->name)]) }}">
                                                    @lang('Categories'):  {{ __($categoryNames) }}
                                                    </a>
                                                   {{-- <br>
                                                    <span class="title">@lang('PV'): {{ $item->pv }}</span>
                                                    --}}
                                                </p>
                                                
                                               
                                                <div class="single_content">
                                                    <p>@php echo __($item->summary) @endphp</p>
                                                </div>
                                                
                                                <div class="ratings-area justify-content-between">
                                                    <div class="ratings">
                                                        @php echo __(display_avg_rating($item->reviews)) @endphp
                                                    </div>
                                                    <span class="ml-2 mr-auto">({{ __($item->reviews->count()) }})</span>
                                                    <div class="price">
                                                        @if($discount > 0)

                                                            @if(!empty(Auth::user()))
                                                             {{ $general->symbol }} {{ getAmount($item->base_price, 2) }}
                                                            <del>{{ getAmount($item->mrp, 2) }}</del>
                                                            @else
                                                             {{ $general->symbol }} {{ getAmount($item->mrp, 2) }}
                                                          

                                                            @endif
                                                           



                                                        @else
                                                            {{ $general->symbol }} {{ getAmount($item->base_price, 2) }}
                                                        @endif

                                                       
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="product-after-content">
                                                <button data-product="{{$item->id}}" class="cmn-btn btn-sm quick-view-btn">
                                                    @lang('View')
                                                </button>
                                                <div class="price">
                                                    @if($discount > 0)

                                                    @if(!empty(Auth::user()))
                                                     {{ $general->symbol }} {{ getAmount($item->base_price, 2) }}
                                                    <del>{{ getAmount($item->mrp, 2) }}</del>

                                                    @else
                                                        {{ $general->symbol }} {{ getAmount($item->mrp, 2) }} 
                                                    @endif


                                                   


                                                    @else
                                                    {{ $general->symbol }} {{ getAmount($item->sale_price, 2) }}
                                                    @endif
                                                </div>
                                            </div>
                                            
                                        </div>
                                    </div>
                                </div>