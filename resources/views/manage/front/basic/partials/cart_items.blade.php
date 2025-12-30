<div class="widget_shopping_cart_content">
@forelse ($data as $item)
   <div class="shopping-cart-widget-body wd-scroll">
      <div class="wd-scroll-content">
         <ul class="cart_list product_list_widget woocommerce-mini-cart ">
            <li class="woocommerce-mini-cart-item mini_cart_item" >
               <a href="{{route('product.detail', ['id'=>$item->product->id, 'slug'=>slug($item->product->name)])}}" class="cart-item-link wd-fill">Show</a>
               <a href="javascript:void(0)" class="remove remove_from_cart_button remove-cart" aria-label="Remove this item" data-id="{{$item->id}}" data-pid="{{$item->product->id}}" data-product_sku="">×</a>																	
               <a href="{{route('product.detail', ['id'=>$item->product->id, 'slug'=>slug($item->product->name)])}}" class="cart-item-image">
               <img width="300" height="300" src="{{asset('public/uploads/store/'.$item->product->main_image)}}" class="attachment-woocommerce_thumbnail size-woocommerce_thumbnail" alt="" decoding="async" loading="lazy" srcset="{{asset('public/uploads/store/'.$item->product->main_image)}} 300w, {{asset('public/uploads/store/'.$item->product->main_image)}}" sizes="(max-width: 300px) 100vw, 300px">									
            </a>
               <div class="cart-info">
                  <span class="wd-entities-title">
                  {{ __($item->product->name) }}	</span>
                  <span class="quantity">1 × <span class="woocommerce-Price-amount amount">

                     <bdi>
                        <span class="woocommerce-Price-currencySymbol"></span>
                
                  {{$general->cur_sym}}@php
                    if($item->attributes != null){
                        $s_price = priceAfterAttribute($item->product, $item->attributes);
                        echo getAmount($s_price, 2);
                    }else{
                        if($item->product->offer){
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
                x {{ $item->quantity }}
                     </bdi>
                  </span></span>								
               </div>
            </li>
         </ul>
         <!-- end product list -->
      </div>
   </div>
   @empty
        <p style="text-align:center;">No items in your cart.</p>
@endforelse
@if($data->count()>0)
   <div class="shopping-cart-widget-footer">
      <p class="woocommerce-mini-cart__total total">
         <strong>Subtotal:</strong> <span class="woocommerce-Price-amount amount"><bdi><span class="woocommerce-Price-currencySymbol"></span>{{ $general->cur_sym }} {{ getAmount($subtotal, 2) }}</bdi></span>			
      </p>
      @if($coupon)
      <p class="woocommerce-mini-cart__total total">
         <strong>Total Amount:</strong> <span class="woocommerce-Price-amount amount"><bdi><span class="woocommerce-Price-currencySymbol"></span>{{ $general->cur_sym }}{{ getAmount($subtotal - $coupon['amount'], 2) }}</bdi></span>			
      </p>
      @endif
 
   
      <p class="woocommerce-mini-cart__buttons buttons">
         <a href="{{route('shopping-cart')}}" class="button btn-cart wc-forward">View cart</a>
         <a href="{{route('user.checkout')}}" class="button checkout wc-forward">Checkout</a></p>

   
   </div>
   @endif
</div>