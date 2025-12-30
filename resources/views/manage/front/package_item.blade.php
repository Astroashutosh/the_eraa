 @php
        $discount = ($item->cost_price - $item->price);
    @endphp
<div class="product-item-2 m-0">
    <div class="product-item-2-inner wish-buttons-in">
        <div class="product-thumb">
            <a href="{{route('pack.detail', ['id'=>$item->id, 'slug'=>($item->slug)])}}">
                <img src="{{asset('public/uploads/package/'.$item->image)}}" alt="@lang('flash')">
            </a>
        </div>
        <div class="product-content">
            <div class="product-before-content">
                <h6 class="title">                         
                    <a href="{{route('pack.detail', ['id'=>$item->id, 'slug'=>($item->slug)])}}">{{ __($item->title) }}</a>
                </h6>
                
                <div class="ratings-area justify-content-between">
                    <div class="ratings2">
                        <h6 class="title">  PV {{ $item->pv }}</h6>
                     </div>
                      
                    <div class="price">
                        @if($discount > 0)
                            {{ $general->symbol }} {{ getAmount($item->price, 2) }}
                            <del>{{ getAmount($item->cost_price, 2) }}</del>
                        @else
                            {{ $general->symbol }} {{ getAmount($item->price, 2) }}
                        @endif
                    </div>
                </div>
            </div>
            <div class="product-after-content">
                <a href="{{route('pack.detail', ['id'=>$item->id, 'slug'=>($item->slug)])}}" class="cmn-btn btn-sm text-light">
                    @lang('View')
                </a>
                <div class="price">
                    @if($discount > 0)
                    {{ $general->symbol }} {{ getAmount($item->price, 2) }}
                    <del>{{ getAmount($item->cost_price, 2) }}</del>
                    @else
                    {{ $general->symbol }} {{ getAmount($item->price, 2) }}
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>