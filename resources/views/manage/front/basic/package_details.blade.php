@extends('layouts.front.app')

@section('title') {{$product->title}} - {{$general->web_title}} @endsection  

@section('content') 

<!-- Product Single Section Starts Here -->
<div class="category-section padding-bottom-half padding-top oh">
    <div class="container">
        <div class="row product-details-wrapper">
            <div class="col-lg-5 variant-images">
              <div class="container-fluid">
                      <div class="thumbs">
                            <img class="zoom_img"
                                src="{{asset('public/uploads/package/'.$product->image)}}" alt="@lang('products-details')" width="100%">
                        </div>
              </div>

                
            </div>


            <div class="col-lg-7">
                <div class="product-details-content product-details">
                    <h4 class="title">{{__($product->title)}}</h4>

                   
                   
                    <div class="badge badge--success stock-status">@lang('In Stock')</div>
                    

                    <div class="price">
                        @if($discount > 0)
                            {{ $general->symbol }}<span class="special_price">{{ getAmount($product->price) }}</span>
                            <del>{{ $general->symbol }}</del><del class="price-data">{{ getAmount($product->cost_price) }}</del>
                        @else
                            {{ $general->symbol }}<span class="price-data">{{ getAmount($product->price) }}</span>
                        @endif
                    </div>

                     <p>
                       PV : {{ __($product->pv) }}
                    </p>

                   

                    <div class="cart-and-coupon mt-3">
                        <div class="cart-plus-minus quantity">
                              <input type="hidden" name="quantity" step="1" min="1" value="1" class="integer-validation">
                        </div>
                         
                    
                        <div class="add-cart">
                          @if(auth()->check()) 
                           <a href="{{url('pack/'.encrypt($product->id))}}" class="cmn-btn btn btn-dark text-light" data-id="{{ $product->id }}" style="background-color:black;color:white;">@lang('Buy Now')</a>
                          @else 
                          <a href="{{url('register?p='.encrypt($product->id))}}" class="cmn-btn text-light btn btn-dark" data-id="{{ $product->id }}" style="background-color:black; color:white;">@lang('Buy Now')</a>
                         @endif
                         
                        </div>
                    </div>

                    <div>
                        
                       
                        <p class="product-share">
                            <b>@lang('Share'):</b>
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" title="@lang('Facebook')">

                                <i class="fab fa-facebook"></i>
                            </a>

                            <a href="http://pinterest.com/pin/create/button/?url={{urlencode(url()->current()) }}&description={{ __($product->title) }}&media={{ asset('public/uploads/package/'.$product->image) }}" title="@lang('Pinterest')">

                                <i class="fab fa-pinterest-p"></i>
                            </a>

                            <a href="http://www.linkedin.com/shareArticle?mini=true&amp;url={{urlencode(url()->current()) }}&amp;title={{ __($product->title) }}&amp;summary=dit is de linkedin summary" title="@lang('Linkedin')">

                                <i class="fab fa-linkedin"></i>
                            </a>

                            <a href="https://twitter.com/intent/tweet?text={{ __($product->title) }}%0A{{ url()->current() }}" title="@lang('Twitter')">

                                <i class="fab fa-twitter"></i>
                            </a>
                        </p>
                       
                      

                       
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Product Single Section Ends Here -->

<!-- Product Single Section Starts Here -->
<div class="products-description padding-bottom padding-top-half">
    <div class="container">

        <ul class="nav nav-tabs">
            <li>
                <a href="#description"  data-toggle="tab">@lang('Description')</a>
            </li>

            <li>
                <a href="#specification" class="active" data-toggle="tab">@lang('Products Included') </a>
            </li>
      
           <!--   <li>
                <a href="#reviews" data-toggle="tab">@lang('Benefits')</a>
            </li>  -->

        </ul>
        <div class="tab-content">
           <div class="tab-pane fade " id="description">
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

               
            </div>
            <div class="tab-pane fade show active" id="specification">
                <div class="specification-wrapper">
                    @if($product->items)
                        <!-- <h5 class="title">@lang('Products')</h5> -->
                        <div class="table-wrapper">
                            <table class="specification-table">
                                <tr>
                                    <th >Product Image</th>
                                    <th>Product Name</th>
                                    <th>Quantity</th>
                                </tr>
                               @foreach(json_decode($product->items)->qty as $key=>$qty)
                                @php
                                   $pid=(json_decode($product->items)->pid)[$key];

                                   $prod=product($pid);
                                  @endphp
                                <tr>
                                    <td style="width:20%"> 
                                        <img class="img-thumbnail"
                                        src="{{asset('public/uploads/store/'.$prod->main_image)}}" alt="@lang('products-details')" style="width:100px;height:80px" >
                                    </td>
                                    <td>{{ __($prod->name) }}</td>
                                    <td>{{ __($qty) }}</td>
                                </tr>
                                @endforeach
                            </table>
                        </div>
                    @else
                    <div class="alert cl-title alert--base" role="alert">
                        @lang('No items added')
                    </div>
                    @endif
                </div>
            </div>

            <div class="tab-pane fade" id="reviews">
                <div class="review-area2">
                    <p class="title"><b>@lang('Direct Sponsor Bonus ') - {{$product->referral_bonus}}%</b></p> 



                    
                        <div class="table-wrapper">
                            <table class="specification-table">
                                <tr>
                                    <th >Matching Bonus</th>
                                    <th>Bonus</th>
                                  
                                </tr>
                                @foreach(json_decode($product->level_percentage) as $k=>$per)
                                
                                <tr>
                                    
                                    <td>Level {{ __($k+1) }}</td>
                                    <td>{{ __($per) }}%</td>
                                </tr>
                                @endforeach
                            </table>
                        </div>
                </div>
            </div>
          

           

            
        </div>
      

    </div>
</div>
@endsection

@push('script')
<script>
   

</script>
@endpush

@push('breadcrumb-plugins')
    <li><a href="{{route('home')}}">@lang('Home')</a></li>
@endpush

