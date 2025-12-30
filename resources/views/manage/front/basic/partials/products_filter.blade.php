<div class="row mb-30-none page-main-content" id="grid-view">
    @foreach ($products as $item)
    @php
        if($item->offer && $item->offer->activeOffer){
            $discount = calculateDiscount($item->offer->activeOffer->amount, $item->offer->activeOffer->discount_type, $item->base_price);
        }else $discount = 0;
        $wCk = checkWishList($item->id);
        $cCk = checkCompareList($item->id);
    @endphp
    <div class="col-lg-4 col-sm-6 grid-control mb-30">
        @include('manage.front.product_item',['item' => $item])
    </div>
    @endforeach

    @if($products->count() == 0)
    <div class="col-lg-12 mb-30">
        @include($activeTemplate.'partials.empty_message', ['message' => __($empty_message)])
    </div>
    @endif
</div>

{{$products->appends(['perpage'=>@$perpage, 'brand'=>@$brand, 'category_id'=>@$category_id, 'min'=>@$min, 'max'=>@$max])->links()}}
