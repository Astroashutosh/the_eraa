<div class="row mb-30-none page-main-content" id="grid-view">
    @foreach ($products as $item)
    
    <div class="col-lg-3 col-sm-6 grid-control mb-30">
        @include('manage.front.product_item',['item' => $item])
    </div>
    @endforeach

    @if($products->count() == 0)
    <div class="col-lg-12 mb-30">
        @include($activeTemplate.'partials.empty_message', ['message' => __($empty_message)])
    </div>
    @endif
</div>

{{$products->appends(['perpage'=>@$perpage])->links()}}
