@extends('layouts.front.app')

@section('title') {{$page_title}} - {{$general->web_title}} @endsection  

@section('content') 
<link rel="stylesheet" href="{{asset('public/assets/basic/css/bootstrap.min.css')}}">
<style>
    a{
        text-decoration:none;
    }
</style>
    <!-- cart-section start -->
    <div class="cart-section padding-bottom padding-top">

    <link rel="stylesheet" id="wd-page-title-css" href="{{asset('public/new_front_assets/themes/woodmart/css/parts/page-title.minc30a.css?ver=7.2.4')}}" type="text/css" media="all" />
        <div class="page-title  page-title-default title-size-small title-design-centered color-scheme-dark" style="">
            <div class="container">
                <link rel="stylesheet" id="wd-woo-mod-checkout-steps-css" href="{{asset('public/new_front_assets/themes/woodmart/css/parts/woo-mod-checkout-steps.minc30a.css?ver=7.2.4')}}" type="text/css" media="all" />
                <ul class="wd-checkout-steps">
                    <li class="step-cart step-active">
                    <a href="{{route('shopping-cart')}}">
                    <span>Shopping cart</span>
                    </a>
                    </li>
                    <li class="step-checkout step-inactive">
                    <a href="{{route('user.checkout')}}">
                    <span>Checkout</span>
                    </a>
                    </li>
                    <li class="step-complete step-inactive">
                    <span>Order complete</span>
                    </li>
                </ul>
            </div>
        </div>
        <div class="container">

            @if($data->count()>0)

            <table class="order-list-table table cart-table m-0">
                <thead>
                    <tr>
                        <th>@lang('Product')</th>
                        {{--<th>@lang('Variant')</th>--}}
                         <th>@lang('Price')</th>
                           @if(!empty(Auth::user()))
                        <th>@lang('PV')</th>
                        @endif
                        <th>@lang('Quantity')</th>
                        <th>@lang('Total Price')</th>
                       @if(!empty(Auth::user()))
                        <th>@lang('Total PV')</th>
                       @endif
                        <th>@lang('Action')</th>
                    </tr>
                </thead>
                @php
                    $sub_totalpv          = 0;
                    $sub_total          = 0;
                    $product_categories = [];
                    $coupon_products    = $data->pluck('product_id')->unique()->toArray();
                @endphp

                @foreach ($data as $item)

                    @php
                        $product_categories [] = $item->product->categories->pluck('id')->toArray();

                        $attributes = $item->attributes??null;
                        if($attributes !==null){
                            sort($attributes);
                            $attributes = json_encode($attributes);
                        }
                        $stock_qty  = showAvailableStock($item->product_id, $attributes);
                        $sub_total1=0;
                    @endphp

                    <tr class="cart-row">
                       <td data-label="@lang('Product')">
                            <a href="{{route('product.detail', ['id'=>$item->product->id, 'slug'=>slug($item->product->name)])}}" class="cart-item">
                                <div class="cart-img">
                                    <img src="{{asset('public/uploads/store/'.$item->product->main_image)}}" alt="@lang('product-image')" height="100px" width="100px">
                                </div>
                                <div class="cart-cont">
                                    <h6 class="title">{{__($item->product->name)}}</h6>
                                </div>
                            </a>
                        </td>
                        {{--<td data-name="Variant">
                            @if($item->attributes != null)
                                @php echo cartAttributesShow($item->attributes) @endphp
                            @else
                                @lang('N\A')
                            @endif
                        </td>--}}
                        <td data-label="@lang('Price')">
                            {{$general->cur_sym}} @php
                            if($item->attributes != null){
                                $s_price = priceAfterAttribute($item->product, $item->attributes);
                                echo getAmount($s_price, 2);
                            }else{
                                 if($item->product->offer && $item->product->offer->activeOffer){

                                    if(!empty(Auth::user())){
                                         $s_price = $item->product->base_price - calculateDiscount($item->product->offer->activeOffer->amount, $item->product->offer->activeOffer->discount_type, $item->product->base_price);
                                    }else{
                                         $s_price = $item->product->mrp - calculateDiscount($item->product->offer->activeOffer->amount, $item->product->offer->activeOffer->discount_type, $item->product->mrp);
                                    }
                                   


                                }else{
                                    if(!empty(Auth::user())){
                                        $s_price = $item->product->base_price;
                                    }else{
                                        $s_price = $item->product->mrp;
                                    }
                                    
                                }
                                echo getAmount($s_price, 2);
                            }
                            @endphp
                        </td>
                           @if(!empty(Auth::user()))
                        <td data-label="@lang('PV')">{{$item->product->pv}}</td>
                           @endif
                        <td data-label="@lang('Quantity')">
                            <div class="cart-plus-minus p-0 flex-nowrap justify-content-center quantity">
                                <button class="cart-decrease qtybutton dec"  style='border:none; background:none;' >
                                    <i class="las la-minus" style='font-size:2rem;'>-</i>
                        </button>
                                <input readonly type="number" data-id="{{$item->id}}" data-price="{{$s_price}}" class="qty integer-validation" type="number" min="1" step="1" value="{{$item['quantity']}}">
                                <button class="cart-increase qtybutton inc active" style='border:none; background:none;'>
                                    <i  class='fa fa-plus'  ></i>
                               </button>
                            </div>
                        </td>
                        <td data-label="@lang('Total')" class="text-right">
                            <div>{{$general->cur_sym}}<span class="total_price" bel="{{getwelcomepackamount1($item->product_id,$item['quantity'])}}"> {{ getAmount($s_price*$item['quantity'], 2) }}</span>
                            </div>
                        </td>
                         @if(!empty(Auth::user()))
                         <td data-label="@lang('Total PV')">
                         
                               <div><span class="total_pv" bel="{{getwelcomepackamount1($item->product_id,$item['quantity'])}}" pv="{{gettotalproductpv($item->product_id,$item['quantity'])}}">{{gettotalproductpv($item->product_id,$item['quantity'])}}</span>
                            </div>
                        </td>
                          @endif
                        <td data-label="@lang('Action')">
                            <a href="javascript:void(0)">
                                <span class="edit remove-cart" data-id="{{$item->id}}" style="color:red;font-weight:bold;" >
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
                                <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z"/>
                                <path d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4zM2.5 3h11V2h-11z"/>
                                </svg>
                                </span>
                            </a>
                        </td>
                    </tr>
                @php 

                $sub_total += $s_price*$item['quantity'] ;
                $sub_totalpv += $item->product->pv*$item['quantity'] ;

                @endphp
                @endforeach
            </table>
            <div class="cart-total section-bg ">
                <div class="m--15 d-flex flex-wrap align-items-center justify-content-between">
                    {{--<div class="apply-coupon-code">
                        @auth
                            <input type="text" name="coupon_code" placeholder="@lang('Enter Coupon Code')">
                            <button type="button" name="coupon_apply">@lang('Apply Coupon')</button>
                        @endauth
                    </div>--}}
                    <div class="total">
                        <div class="d-flex flex-wrap justify-content-between">
                            <div class="sub--total h5">@lang('Subtotal') </div>
                            <span class="amount"> &ensp;{{$general->cur_sym}}<span id="cartSubtotal"> {{getAmount($sub_total, 2)}}</span></span>
                        </div>
                        <div class="coupon-amount-total @if(!session()->has('coupon')) d-none @endif">
                            <div class="d-flex flex-wrap justify-content-between">
                                <div class="sub--total">
                                    <span class="mr-2 cl-theme remove-coupon"><i class="la la-times-circle"></i></span>

                                    <span>@lang('Coupon') (<b class="couponCode">{{@session('coupon')['code']}}</b>) </span>

                                </div>
                                <span class="amount">{{$general->cur_sym}}<span id="couponAmount"> {{@session('coupon')['amount']??0}}</span> </span>
                            </div>
                            <div class="d-flex flex-wrap justify-content-between">
                                <div class="sub--total"><span>@lang('Total') </span></div>
                                <span class="amount">{{$general->cur_sym}}<span id="finalTotal">{{getAmount($sub_total- @session('coupon')['amount']??0 , 0)}}</span></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="checkout mt-3 d-flex justify-content-between">
                <a href="{{route('products')}}" class="theme custom-button btn btn-dark">@lang('Continue Shopping')</a>
                <a href="{{route('user.checkout')}}" class="theme-2 custom-button btn btn-dark">@lang('Checkout')</a>
            </div>
            @else
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
                <strong>{{ __($empty_message) }}</strong>
              </div>
            @endif
        </div>
    </div>
    @php 
        $welcompackam=0;
    @endphp 
    <!-- cart-section end -->

@endsection
@push('script')
    <script>
        console.log('dddd');
    var datas=0;
    var datas1=0;
     var datas2=0;
    var datas3=0;
    $('.total_price').each(function(){
         datas=Number($(this).attr('bel'));
         datas1=datas1+datas;
    })

     $('.total_pv').each(function(){
         datas2=Number($(this).attr('pv'));
         datas3=datas3+datas2;
    })
    
    'use strict';
    (function($){
        var cartSubtotal = parseFloat('{{$sub_total??0}}');
        var welcometotal;
         if(datas1-{{$welcompackam}}>0)
        {
            welcometotal={{$welcompackam}};
        }
        else
        {
            welcometotal=datas1
        }
        sessionStorage.setItem('welcometotal', welcometotal);
        console.log(welcometotal);

        sessionStorage.setItem('totalpv', datas3);
        sessionStorage.setItem('subtotal', cartSubtotal);

        $('.quantity input[type=number]').on('keyup',function(){
            updateCart($(this), this.value)
        });

        $('.qtybutton').on('click',function(){

        console.log('tesst');
            var couponAmount = parseFloat($('#couponAmount').text()).toFixed(2);
            if(couponAmount > 0) {
                notify('error', 'You have applied a coupon on your cart. If you want to update your cart, at first remove the coupon.');
                return false;
            }

            var oldValue = $(this).parents('.cart-row').find('input[type=number]').val();

            if ($(this).hasClass('inc')) {
                var qty = parseFloat(oldValue) + 1;
            } else {
                if (oldValue > 1) {
                    var qty = parseFloat(oldValue) - 1;
                } else {
                    qty = 1;
                }
            }
            updateCart($(this), qty)
        });

        function updateCart(obj, qty) {
            var parent      = obj.parents('.cart-row');
            var sub_total   = formatNumber($('#cartSubtotal').text());

            var prev_total  = formatNumber(parent.find('.total_price').text());

            var price       = formatNumber(parent.find('input[type=number]').data('price'));

            var total       = qty*price;

            var dif         = total - parseFloat(prev_total);
            var subtotal    = (parseFloat(sub_total) + parseFloat(dif));
            var id          = $(parent).find('input[type=number]').data('id');
            var data        = {quantity:qty};

            $.ajax({
                headers: {"X-CSRF-TOKEN": "{{ csrf_token() }}"},
                url: "{{route('update-cart-item', '')}}"+"/"+id,
                method:"post",
                data: data,
                success: function(response){
                    if(response.error){
                        $('.quantity input[type=number]').val(response.qty)
                        notify('error', response.error);
                    }else{
                        // $('#cartSubtotal').text(parseFloat(subtotal).toFixed(2));
                        // sessionStorage.setItem('subtotal', subtotal.toFixed(2));
                        // parent.find('.total_price').text(parseFloat(total.toFixed(2)));
                        // getCartTotal();
                        // getCartData();
                        // $('#finalTotal').text(parseFloat((subtotal - parseFloat($('#couponAmount').text())).toFixed(2)));
                        location.reload();
                    }
                }
            });
        }

        $(document).on('click', 'button[name=coupon_apply]', function(){
            var code = $('input[name=coupon_code]').val();
            var subtotal = formatNumber($('#cartSubtotal').text());

            $.ajax({
                headers: {"X-CSRF-TOKEN": "{{ csrf_token() }}"},
                url: `{{ route('applyCoupon')}}`,
                method:"POST",
                data:{
                    code:code,
                    subtotal: subtotal,
                    categories: @json(@$product_categories),
                    products: @json(@$coupon_products)
                },
                success: function(response){
                    if(response.success) {
                        $('#couponAmount').text(response.amount);
                        $('#finalTotal').text(parseFloat((subtotal - response.amount).toFixed(2)));

                        $('.couponCode').text(response.coupon_code);

                        $('.coupon-amount-total').removeClass('d-none').hide().show('300');
                        getCartData();
                        notify('success', response.success);
                    }else if(response.error){
                        notify('error', response.error);
                    }else{
                        notify('error', response);
                    }
                }
            });
        });

        function formatNumber(number){
           // return parseFloat(number.replace(/,/g, ''));
            return parseFloat(number);
        }

    })(jQuery)
    
    </script>
@endpush

@push('breadcrumb-plugins')
<li><a href="{{route('home')}}">@lang('Home')</a></li>
<li><a href="{{route('products')}}">@lang('Products')</a></li>
@endpush

@push('meta-tags')
    @include('partials.seo')
@endpush
