@extends('layouts.front.app')

@section('title') {{$page_title}}  @endsection  

@section('content') 

   <link rel="stylesheet" href="{{asset('public/assets/basic/css/bootstrap.min.css')}}">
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


a.active{

text-decoration:underline !important;
font-weight:600 !important;
}
</style>
<!-- Category Section Starts Here -->


<div class="category-section padding-bottom padding-top">
    <div class="container">
         
            <div class="row">
                <div class="col-xl-3">
                    <aside class="category-sidebar position-relative">
                        <div class="widget d-xl-none">
                            <div class="d-flex justify-content-between">
                                <h5 class="title border-0 pb-0 mb-0">@lang('Filter')</h5>
                                <div class="close-sidebar"><i class="las la-times"></i></div>
                            </div>
                        </div>
                           <div id="woocommerce_product_categories-2" class="wd-widget widget sidebar-widget woocommerce widget_product_categories">
                  <h5 class="widget-title">Product categories</h5>
                  <ul class="product-categories filter-category">
                  <li class="cat-item cat-item-65"><a href="{{route('products')}}" data-id="0" class="{{ $category_id == 0 ? 'active' : '' }}" style="color:#000;">
                      {{ __('All Category') }}
                     </a>
                    
                  </li>

                  
                  @foreach($categories as $category)
                     <li class="cat-item cat-item-65"><a    class="{{ $category_id == $category->id ? 'active' : '' }}"    href="{{ route('products.category', ['id' => $category->id, 'slug' => slug($category->name)]) }}" data-id="{{ $category->id }}" style="color:#000;">{{$category->name}}</a></li>
                     @endforeach
                  </ul>
               </div>


                         <div id="woocommerce_price_filter-2" class="wd-widget widget sidebar-widget woocommerce widget_price_filter">
                            <h5 class="title">@lang('Filter by Price')</h5>
                            <form method="get" action="{{url()->current()}}">
                             <div class="price_slider_wrapper">
                                <div id="slider-range"></div>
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

                    {{--  
                        @if(isset($brands) && $brands->count()>0)

                        <div class="widget">
                            <h5 class="title">@lang('Filter by Brand')</h5>

                            <div class="widget-body">
                                <div class="widget-check-group">
                                    <input type="checkbox" value="0" name="brand" id="all-brand" @if (in_array(0, $brand)) checked @endif>
                                    <label for="all-brand">@lang('All Brand')</label>
                                </div>

                                @foreach ($brands as $key=>$item)
                                    <div class="widget-check-group brand-filter">
                                        <input type="checkbox" value="{{$item->id}}" name="brand" id="brand-{{$loop->iteration}}" @if (in_array($item->id, $brand)) checked @endif>
                                        <label for="brand-{{$loop->iteration}}" >{{__($item->name)}}</label>
                                    </div>
                                @endforeach

                            </div>
                        </div>
                        @endif

                    --}}

                    </aside>
                </div>
                <div class="col-xl-9">

                    <div class="filter-category-header">

                        <div class="fileter-select-item">
                            <div class="select-item product-page-per-view">
                                <form action='' method='get'>
                                <select class="select-bar bg-3" name="per_page"  onchange='this.form.submit()'>
                                    <option value="">@lang('Products Per Page')</option>
                                    <option value="5" {{@$perpage == 5?'selected':''}}>@lang('5 Items Per Page') </option>
                                    <option value="15" {{@$perpage == 15?'selected':''}}>@lang('15 Items Per Page') </option>
                                    <option value="30" {{@$perpage == 30?'selected':''}}>@lang('30 Items Per Page') </option>
                                    <option value="50" {{@$perpage == 50?'selected':''}}>@lang('50 Items Per Page') </option>
                                    <option value="100" {{@$perpage == 100?'selected':''}}>@lang('100 Items Per Page') </option>
                                    <option value="200" {{@$perpage == 200?'selected':''}}>@lang('200 Items Per Page') </option>
                                </select>
                                </form>
                            </div>
                        </div>

                        <div class="fileter-select-item d-none d-lg-block ml-auto align-self-end">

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

                        </div>
                        <div class="fileter-select-item ml-auto ml-lg-0 align-self-end">
                            <ul class="view-style d-flex">
                                <li>
                                    <a href="javascript:void(0)" class="active view-grid-style"><i class="las la-border-all"></i></a>
                                </li>
                                <li>
                                    <a href="javascript:void(0)" class="view-list-style"><i class="las la-list-ul"></i></a>
                                </li>
                            </ul>
                        </div>
                        <div class="fileter-select-item align-self-end d-xl-none pl-0">
                            <div class="filter-in">
                                <i class="las la-filter"></i>
                            </div>
                        </div>
                    </div>
                    @if(!empty(request()->min_price) and !empty(request()->max_price))
            <h6> <b>Price Range :</b> {{ $general->symbol }} {{request()->min_price}}  - {{ $general->symbol }} {{request()->max_price}} </h6>

            @endif
                    <div class="position-relative">
                        <div id="overlay" >
                            <div class="cv-spinner">
                                <span class="spinner"></span>
                            </div>
                        </div>
                        <div class="overlay-2" id="overlay2"></div>
                        <div class="page-main-content">
                            <div class="row mb-30-none page-main-content" id="grid-view">
                            @php if($per_row==2){ $col=6;
             }elseif($per_row==3){
               $col=4;
             }else{
               $col=3;
             }
             @endphp
             @if($products->count() == 0)
         
<div class='col-sm-12'>
    <h2  class="my-5"  align='center'> !Sorry no products found in this category.</h2>

            </div>
                             

            @else
                              @foreach ($products as $item)
                               

                               <div class="col-lg-{{$col}} col-sm-{{$col}} grid-control mb-30">
                                   @include('manage.front.product_item',['item' => $item])
                               </div>
                               @endforeach
            @endif
                            </div>
                            {{$products->appends(['perpage'=>@$perpage, 'brand'=>@$brand, 'min'=>@$min, 'max'=>@$max])->links()}}
                        </div>
                    </div>

                </div>
            </div>
        
    </div>
</div>
<!-- Category Section Ends Here -->

@endsection

@push('meta-tags')
    @include('partials.seo', ['seo_contents'=>@$seo_contents])
@endpush

@push('breadcrumb-plugins')
    <li><a href="{{route('home')}}">@lang('Home')</a></li>
@endpush


@push('script')
<script src="{{asset('public/assets/basic/js/jquery-ui.min.js')}}"></script>
    <script>
        (function($){

            $('select[name=per_page]').val(`{{ $perpage }}`);

            $("input[type='checkbox'][name='brand']").on('click',function(){
                var brand = [];
                var min = $('input[name="min_price"]').val();
                var max = $('input[name="max_price"]').val();

                if($('#all-brand').is(':checked')){
                    $("input[type='checkbox'][name='brand']").not(this).prop('checked', false);
                }
                $('.brand-filter input:checked').each(function() {
                    brand.push(parseInt($(this).attr('value')));
                });

                var perpage = $('select[name=per_page]').val();
                var category_id = `{{ $category->id }}`;

                getFilteredData(brand, min, max, category_id, perpage);

            });



            function getFilteredData(brand, min=null, max=null, category_id=`{{ $category->id }}`, perpage=`{{ $perpage }}`){
                $("#overlay, #overlay2").fadeIn(300);
                $.ajax({
                    url: "{{ route('category.filter', [$category->id, slug($category->name)]) }}",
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
                var category_id = `{{ $category->id }}`;

                getFilteredData(brand, min, max, category_id, perpage);
            });

            $( "#slider-range" ).slider({
                range: true,
                min: {{$min_price}},
                max: {{$max_price}},
                values: [ {{$min_price}}, {{$max_price}} ],
                slide: function( event, ui ) {
                    $( "#amount" ).val( "{{$general->cur_sym}}" + ui.values[ 0 ] + " - $" + ui.values[ 1 ] );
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

                    var perpage = $('select[name=per_page]').val();
                    var category_id = `{{ $category->id }}`;
                    getFilteredData(brand, min, max, category_id);
                }

            });

            $( "#amount" ).val( "{{$general->cur_sym}}" + $( "#slider-range" ).slider( "values", 0 ) + " - {{$general->cur_sym}}" + $( "#slider-range" ).slider( "values", 1 ) );

    })(jQuery)
    </script>
@endpush
