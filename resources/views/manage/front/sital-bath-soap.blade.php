@extends('layouts.front.app')
@section('title') | Contact Us @endsection
@section('content')

<div class="dashboard-menu before-login-menu d-flex flex-wrap justify-content-center">

    <span class="side-sidebar-close-btn"><i class="las la-times"></i></span>


    <div class="login-wrapper py-5 px-4">

        <h4 class="subtitle cl-white">My Account</h4>

        <form method="POST" action="/login" class="sign-in-form">

            
            <div class="form-group">

                <label for="login-username">Username</label>

                <input type="text" class="form-control" name="username" id="login-username" value=""
                    placeholder="Username">

            </div>

            <div class="form-group">

                <label for="login-pass">Password</label>

                <input type="password" class="form-control" name="password" id="login-pass" placeholder="********">

            </div>









            <div class="form-group text-right pt-2">

                <button type="submit" class="login-button">Login</button>

            </div>



            <div class="pt-2 mb-0">

                <p class="create-accounts">

                    <a href="../../../password/reset.html" class="mb-2">Forgot Password?</a>

                </p>

                <p class="create-accounts">

                    <span>Don't have an account? <a href="../../../register.html" class="link-color">Create An
                            Account</a> </span>

                </p>

            </div>

        </form>

    </div>









</div>

<div class="hero-section section-bg py-4">
    <div class="container">
        <ul class="breadcrumb">

            <li><a href="https://worldofsoftware.in/ecopark">Home</a></li>

            <li>Product Details</li>

        </ul>
    </div>
</div>
<!-- Product Single Section Starts Here -->
<div class="category-section mt-3 mb-2">
    <div class="container">
        <div class="row product-details-wrapper">
          
            <img class="zoom_img" src="{{asset('public/assets/basic/images/frontend/photogallery/649fb810a54ea1688188944.jpg')}}" alt="products-details">
                <div class="sync2 owl-carousel owl-theme mt-2">
                </div>
               
            <div class="col-lg-7">
                <div class="product-details-content product-details mt-3">
                    <h4 class="title">Sital Bath Soap</h4>
                    <div class="badge badge--success stock-status d-none">In Stock (<span class="stock-qty">947</span>)
                    </div>
                    <div class="price">
                        Rs<span class="price-data">100</span>
                    </div>
                    <p>
                    </p>
                    <div>
                        <p>
                            <b>
                                Categories:
                            </b>
                            <a href="../../../category/8/lifestyle.html">Lifestyle</a>
                            /
                            <a href="../../../category/4/fashion.html">Fashion</a>
                            /
                            <a href="../../../category/5/pulse.html">Pulse</a>
                            /
                            <a href="../../../category/6/tea-coffee.html">Tea &amp; Coffee</a>
                            /
                            <a href="../../../category/7/health-beauty.html">Health &amp; Beauty</a>
                        </p>

                        <p class="product-share">
                            <b>Share:</b>
                            <a href=""
                                title="Facebook">

                                <i class="fab fa-facebook"></i>
                            </a>

                            <a href=""
                                title="Pinterest">

                                <i class="fab fa-pinterest-p"></i>
                            </a>

                            <a href=""
                                title="Linkedin">

                                <i class="fab fa-linkedin"></i>
                            </a>

                            <a href=""
                                title="Twitter">

                                <i class="fab fa-twitter"></i>
                            </a>
                        </p>
                        <p class="product-details-wishlist">
                            <b>Add To Wishlist: </b>
                            <a href="javascript:void(0)" title="Add To Wishlist" class="add-to-wish-list "
                                data-id="6"><span class="wish-icon"></span></a>
                        </p>


                        <div class="cart-and-coupon mt-3">

                            <div class="attr-data">
                            </div>

                            <div class="cart-plus-minus quantity">
                                <div class="cart-decrease qtybutton dec">
                                    <i class="las la-minus"></i>
                                </div>
                                <input type="number" name="quantity" step="1" min="1" value="1"
                                    class="integer-validation">
                                <div class="cart-increase qtybutton inc">
                                    <i class="las la-plus"></i>
                                </div>
                            </div>

                            <div class="add-cart">
                                <button type="submit" class="cmn-btn cart-add-btn" data-id="6">Add To Cart</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Product Single Section Ends Here -->
<!-- Product Single Section Starts Here -->
<div class="products-description mb-5">
    <div class="container">

        <div class="row">
            <div class="col-md-12 bg-3 p-2">
                <h5 class="text-white">
                    Description </h5>
            </div>
            <div class="col-md-12">
                <br />
                <div class="alert cl-title alert--base" role="alert">
                    No Description For This Product </div>
            </div>
            <div class="col-md-12">
                <div class="related-products mt-5">
                    <h5 class="title bold mb-3 mb-lg-4">Related Products</h5>
                    <div class="m--15 oh">
                        <div class="related-products-slider owl-carousel owl-theme">


                            <div class="product-item-2">
                                <div class="product-item-2-inner wish-buttons-in">
                                    <ul class="wish-react">
                                        <li>
                                            <a href="javascript:void(0)" title="Add To Wishlist"
                                                class="add-to-wish-list " data-id="1"><i class="lar la-heart"></i></a>
                                        </li>
                                        <li>
                                            <a href="javascript:void(0)" class="add-to-compare " data-id="1"><i
                                                    class="las la-sync-alt"></i></a>
                                        </li>
                                    </ul>
                                    <div class="product-thumb">
                                        <a href="../1/product-1.html">
                                            <img src="{{asset('public/assets/basic/images/product/thumb_649550da41de31687507162.jpg')}}"
                                                alt="flash">
                                                
                                        </a>
                                    </div>

                                    <div class="product-content">
                                        <div class="product-before-content">
                                            <h6 class="title">
                                                <a href="../1/product-1.html">Product 1</a>
                                            </h6>
                                            <div class="ratings-area justify-content-between">
                                                <div class="price">
                                                    Rs500.00
                                                </div>
                                            </div>
                                        </div>
                                        <div class="product-after-content">
                                            <button data-product="1" class="cmn-btn btn-sm quick-view-btn">
                                                View </button>
                                            <div class="price">
                                                Rs500.00
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <div class="product-item-2">
                                <div class="product-item-2-inner wish-buttons-in">
                                    <ul class="wish-react">
                                        <li>
                                            <a href="javascript:void(0)" title="Add To Wishlist"
                                                class="add-to-wish-list " data-id="5"><i class="lar la-heart"></i></a>
                                        </li>
                                        <li>
                                            <a href="javascript:void(0)" class="add-to-compare " data-id="5"><i
                                                    class="las la-sync-alt"></i></a>
                                        </li>
                                    </ul>
                                    <div class="product-thumb">
                                        <a href="5/product-3.html">
                                            <img src="{{asset('public/assets/images/product/64958d0d557de1687522573.jpg')}}"
                                                alt="flash">
                                        </a>
                                    </div>

                                    <div class="product-content">
                                        <div class="product-before-content">
                                            <h6 class="title">
                                                <a href="../5/product-3.html">Product 3</a>
                                            </h6>
                                            <div class="ratings-area justify-content-between">
                                                <div class="price">
                                                    Rs700.00
                                                </div>
                                            </div>
                                        </div>
                                        <div class="product-after-content">
                                            <button data-product="5" class="cmn-btn btn-sm quick-view-btn">
                                                View </button>
                                            <div class="price">
                                                Rs700.00
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <div class="product-item-2">
                                <div class="product-item-2-inner wish-buttons-in">
                                    <ul class="wish-react">
                                        <li>
                                            <a href="javascript:void(0)" title="Add To Wishlist"
                                                class="add-to-wish-list " data-id="7"><i class="lar la-heart"></i></a>
                                        </li>
                                        <li>
                                            <a href="javascript:void(0)" class="add-to-compare " data-id="7"><i
                                                    class="las la-sync-alt"></i></a>
                                        </li>
                                    </ul>
                                    <div class="product-thumb">
                                        <a href="../7/product-4.html">
                                            <img src="{{asset('public/assets/basic/images/product/thumb_649a93f63336f1687852022.jpg')}}"
                                                alt="flash">
                                        </a>
                                    </div>

                                    <div class="product-content">
                                        <div class="product-before-content">
                                            <h6 class="title">
                                                <a href="../7/product-4.html">Product 4</a>
                                            </h6>
                                            <div class="ratings-area justify-content-between">
                                                <div class="price">
                                                    Rs1,000.00
                                                </div>
                                            </div>
                                        </div>
                                        <div class="product-after-content">
                                            <button data-product="7" class="cmn-btn btn-sm quick-view-btn">
                                                View </button>
                                            <div class="price">
                                                Rs1,000.00
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <div class="product-item-2">
                                <div class="product-item-2-inner wish-buttons-in">
                                    <ul class="wish-react">
                                        <li>
                                            <a href="javascript:void(0)" title="Add To Wishlist"
                                                class="add-to-wish-list " data-id="1"><i class="lar la-heart"></i></a>
                                        </li>
                                        <li>
                                            <a href="javascript:void(0)" class="add-to-compare " data-id="1"><i
                                                    class="las la-sync-alt"></i></a>
                                        </li>
                                    </ul>
                                    <div class="product-thumb">
                                        <a href="../1/product-1.html">
                                            <img src="{{asset('public/assets/basic/images/product/thumb_649550da41de31687507162.jpg')}}"
                                                alt="flash">
                                        </a>
                                    </div>

                                    <div class="product-content">
                                        <div class="product-before-content">
                                            <h6 class="title">
                                                <a href="../1/product-1.html">Product 1</a>
                                            </h6>
                                            <div class="ratings-area justify-content-between">
                                                <div class="price">
                                                    Rs500.00
                                                </div>
                                            </div>
                                        </div>
                                        <div class="product-after-content">
                                            <button data-product="1" class="cmn-btn btn-sm quick-view-btn">
                                                View </button>
                                            <div class="price">
                                                Rs500.00
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <div class="product-item-2">
                                <div class="product-item-2-inner wish-buttons-in">
                                    <ul class="wish-react">
                                        <li>
                                            <a href="javascript:void(0)" title="Add To Wishlist"
                                                class="add-to-wish-list " data-id="4"><i class="lar la-heart"></i></a>
                                        </li>
                                        <li>
                                            <a href="javascript:void(0)" class="add-to-compare " data-id="4"><i
                                                    class="las la-sync-alt"></i></a>
                                        </li>
                                    </ul>
                                    <div class="product-thumb">
                                        <a href="../4/product-2.html">
                                            <img src="{{asset('public/assets/basic/images/product/thumb_6495651f06a1d1687512351.jpg')}}"
                                                alt="flash">
                                        </a>
                                    </div>

                                    <div class="product-content">
                                        <div class="product-before-content">
                                            <h6 class="title">
                                                <a href="../4/product-2.html">Product 2</a>
                                            </h6>
                                            <div class="ratings-area justify-content-between">
                                                <div class="price">
                                                    Rs600.00
                                                </div>
                                            </div>
                                        </div>
                                        <div class="product-after-content">
                                            <button data-product="4" class="cmn-btn btn-sm quick-view-btn">
                                                View </button>
                                            <div class="price">
                                                Rs600.00
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <div class="product-item-2">
                                <div class="product-item-2-inner wish-buttons-in">
                                    <ul class="wish-react">
                                        <li>
                                            <a href="javascript:void(0)" title="Add To Wishlist"
                                                class="add-to-wish-list " data-id="5"><i class="lar la-heart"></i></a>
                                        </li>
                                        <li>
                                            <a href="javascript:void(0)" class="add-to-compare " data-id="5"><i
                                                    class="las la-sync-alt"></i></a>
                                        </li>
                                    </ul>
                                    <div class="product-thumb">
                                        <a href="../5/product-3.html">
                                            <img src="{{('public/assets/basic/images/product/thumb_6495653ea58641687512382.jpg')}}"
                                                alt="flash">
                                        </a>
                                    </div>

                                    <div class="product-content">
                                        <div class="product-before-content">
                                            <h6 class="title">
                                                <a href="../5/product-3.html">Product 3</a>
                                            </h6>
                                            <div class="ratings-area justify-content-between">
                                                <div class="price">
                                                    Rs700.00
                                                </div>
                                            </div>
                                        </div>
                                        <div class="product-after-content">
                                            <button data-product="5" class="cmn-btn btn-sm quick-view-btn">
                                                View </button>
                                            <div class="price">
                                                Rs700.00
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <div class="product-item-2">
                                <div class="product-item-2-inner wish-buttons-in">
                                    <ul class="wish-react">
                                        <li>
                                            <a href="javascript:void(0)" title="Add To Wishlist"
                                                class="add-to-wish-list " data-id="7"><i class="lar la-heart"></i></a>
                                        </li>
                                        <li>
                                            <a href="javascript:void(0)" class="add-to-compare " data-id="7"><i
                                                    class="las la-sync-alt"></i></a>
                                        </li>
                                    </ul>
                                    <div class="product-thumb">
                                        <a href="../7/product-4.html">
                                            <img src="{{asset('public/assets/basic/images/product/thumb_649a93f63336f1687852022.jpg')}}"
                                                alt="flash">
                                        </a>
                                    </div>

                                    <div class="product-content">
                                        <div class="product-before-content">
                                            <h6 class="title">
                                                <a href="../7/product-4.html">Product 4</a>
                                            </h6>
                                            <div class="ratings-area justify-content-between">
                                                <div class="price">
                                                    Rs1,000.00
                                                </div>
                                            </div>
                                        </div>
                                        <div class="product-after-content">
                                            <button data-product="7" class="cmn-btn btn-sm quick-view-btn">
                                                View </button>
                                            <div class="price">
                                                Rs1,000.00
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <div class="product-item-2">
                                <div class="product-item-2-inner wish-buttons-in">
                                    <ul class="wish-react">
                                        <li>
                                            <a href="javascript:void(0)" title="Add To Wishlist"
                                                class="add-to-wish-list " data-id="1"><i class="lar la-heart"></i></a>
                                        </li>
                                        <li>
                                            <a href="javascript:void(0)" class="add-to-compare " data-id="1"><i
                                                    class="las la-sync-alt"></i></a>
                                        </li>
                                    </ul>
                                    <div class="product-thumb">
                                        <a href="../1/product-1.html">
                                            <img src="{{asset('public/assets/basic/images/product/thumb_649550da41de31687507162.jpg')}}"
                                                alt="flash">
                                        </a>
                                    </div>

                                    <div class="product-content">
                                        <div class="product-before-content">
                                            <h6 class="title">
                                                <a href="../1/product-1.html">Product 1</a>
                                            </h6>
                                            <div class="ratings-area justify-content-between">
                                                <div class="price">
                                                    Rs500.00
                                                </div>
                                            </div>
                                        </div>
                                        <div class="product-after-content">
                                            <button data-product="1" class="cmn-btn btn-sm quick-view-btn">
                                                View </button>
                                            <div class="price">
                                                Rs500.00
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <div class="product-item-2">
                                <div class="product-item-2-inner wish-buttons-in">
                                    <ul class="wish-react">
                                        <li>
                                            <a href="javascript:void(0)" title="Add To Wishlist"
                                                class="add-to-wish-list " data-id="5"><i class="lar la-heart"></i></a>
                                        </li>
                                        <li>
                                            <a href="javascript:void(0)" class="add-to-compare " data-id="5"><i
                                                    class="las la-sync-alt"></i></a>
                                        </li>
                                    </ul>
                                    <div class="product-thumb">
                                        <a href="../5/product-3.html">
                                            <img src="{{('public/assets/basic/images/product/thumb_6495653ea58641687512382.jpg')}}"
                                                alt="flash">
                                        </a>
                                    </div>

                                    <div class="product-content">
                                        <div class="product-before-content">
                                            <h6 class="title">
                                                <a href="../5/product-3.html">Product 3</a>
                                            </h6>
                                            <div class="ratings-area justify-content-between">
                                                <div class="price">
                                                    Rs700.00
                                                </div>
                                            </div>
                                        </div>
                                        <div class="product-after-content">
                                            <button data-product="5" class="cmn-btn btn-sm quick-view-btn">
                                                View </button>
                                            <div class="price">
                                                Rs700.00
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <div class="product-item-2">
                                <div class="product-item-2-inner wish-buttons-in">
                                    <ul class="wish-react">
                                        <li>
                                            <a href="javascript:void(0)" title="Add To Wishlist"
                                                class="add-to-wish-list " data-id="7"><i class="lar la-heart"></i></a>
                                        </li>
                                        <li>
                                            <a href="javascript:void(0)" class="add-to-compare " data-id="7"><i
                                                    class="las la-sync-alt"></i></a>
                                        </li>
                                    </ul>
                                    <div class="product-thumb">
                                        <a href="../7/product-4.html">
                                            <img src="{{asset('public/assets/basic/images/product/thumb_649a93f63336f1687852022.jpg')}}"
                                                alt="flash">
                                        </a>
                                    </div>

                                    <div class="product-content">
                                        <div class="product-before-content">
                                            <h6 class="title">
                                                <a href="../7/product-4.html">Product 4</a>
                                            </h6>
                                            <div class="ratings-area justify-content-between">
                                                <div class="price">
                                                    Rs1,000.00
                                                </div>
                                            </div>
                                        </div>
                                        <div class="product-after-content">
                                            <button data-product="7" class="cmn-btn btn-sm quick-view-btn">
                                                View </button>
                                            <div class="price">
                                                Rs1,000.00
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <div class="product-item-2">
                                <div class="product-item-2-inner wish-buttons-in">
                                    <ul class="wish-react">
                                        <li>
                                            <a href="javascript:void(0)" title="Add To Wishlist"
                                                class="add-to-wish-list " data-id="1"><i class="lar la-heart"></i></a>
                                        </li>
                                        <li>
                                            <a href="javascript:void(0)" class="add-to-compare " data-id="1"><i
                                                    class="las la-sync-alt"></i></a>
                                        </li>
                                    </ul>
                                    <div class="product-thumb">
                                        <a href="../1/product-1.html">
                                            <img src="{{asset('public/assets/basic/images/product/thumb_649550da41de31687507162.jpg')}}"
                                                alt="flash">
                                        </a>
                                    </div>

                                    <div class="product-content">
                                        <div class="product-before-content">
                                            <h6 class="title">
                                                <a href="../1/product-1.html">Product 1</a>
                                            </h6>
                                            <div class="ratings-area justify-content-between">
                                                <div class="price">
                                                    Rs500.00
                                                </div>
                                            </div>
                                        </div>
                                        <div class="product-after-content">
                                            <button data-product="1" class="cmn-btn btn-sm quick-view-btn">
                                                View </button>
                                            <div class="price">
                                                Rs500.00
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <div class="product-item-2">
                                <div class="product-item-2-inner wish-buttons-in">
                                    <ul class="wish-react">
                                        <li>
                                            <a href="javascript:void(0)" title="Add To Wishlist"
                                                class="add-to-wish-list " data-id="5"><i class="lar la-heart"></i></a>
                                        </li>
                                        <li>
                                            <a href="javascript:void(0)" class="add-to-compare " data-id="5"><i
                                                    class="las la-sync-alt"></i></a>
                                        </li>
                                    </ul>
                                    <div class="product-thumb">
                                        <a href="../5/product-3.html">
                                            <img src="{{asset('public/assets/basic/images/product/thumb_6495653ea58641687512382.jpg')}}"
                                                alt="flash">
                                        </a>
                                    </div>

                                    <div class="product-content">
                                        <div class="product-before-content">
                                            <h6 class="title">
                                                <a href="../5/product-3.html">Product 3</a>
                                            </h6>
                                            <div class="ratings-area justify-content-between">
                                                <div class="price">
                                                    Rs700.00
                                                </div>
                                            </div>
                                        </div>
                                        <div class="product-after-content">
                                            <button data-product="5" class="cmn-btn btn-sm quick-view-btn">
                                                View </button>
                                            <div class="price">
                                                Rs700.00
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <div class="product-item-2">
                                <div class="product-item-2-inner wish-buttons-in">
                                    <ul class="wish-react">
                                        <li>
                                            <a href="javascript:void(0)" title="Add To Wishlist"
                                                class="add-to-wish-list " data-id="7"><i class="lar la-heart"></i></a>
                                        </li>
                                        <li>
                                            <a href="javascript:void(0)" class="add-to-compare " data-id="7"><i
                                                    class="las la-sync-alt"></i></a>
                                        </li>
                                    </ul>
                                    <div class="product-thumb">
                                        <a href="../7/product-4.html">
                                            <img src="{{asset('public/assets/basic/images/product/thumb_649a93f63336f1687852022.jpg')}}"
                                                alt="flash">
                                        </a>
                                    </div>

                                    <div class="product-content">
                                        <div class="product-before-content">
                                            <h6 class="title">
                                                <a href="../7/product-4.html">Product 4</a>
                                            </h6>
                                            <div class="ratings-area justify-content-between">
                                                <div class="price">
                                                    Rs1,000.00
                                                </div>
                                            </div>
                                        </div>
                                        <div class="product-after-content">
                                            <button data-product="7" class="cmn-btn btn-sm quick-view-btn">
                                                View </button>
                                            <div class="price">
                                                Rs1,000.00
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <div class="product-item-2">
                                <div class="product-item-2-inner wish-buttons-in">
                                    <ul class="wish-react">
                                        <li>
                                            <a href="javascript:void(0)" title="Add To Wishlist"
                                                class="add-to-wish-list " data-id="1"><i class="lar la-heart"></i></a>
                                        </li>
                                        <li>
                                            <a href="javascript:void(0)" class="add-to-compare " data-id="1"><i
                                                    class="las la-sync-alt"></i></a>
                                        </li>
                                    </ul>
                                    <div class="product-thumb">
                                        <a href="../1/product-1.html">
                                            <img src="{{asset('public/assets/basic/images/product/thumb_649550da41de31687507162.jpg')}}"
                                                alt="flash">
                                        </a>
                                    </div>

                                    <div class="product-content">
                                        <div class="product-before-content">
                                            <h6 class="title">
                                                <a href="../1/product-1.html">Product 1</a>
                                            </h6>
                                            <div class="ratings-area justify-content-between">
                                                <div class="price">
                                                    Rs500.00
                                                </div>
                                            </div>
                                        </div>
                                        <div class="product-after-content">
                                            <button data-product="1" class="cmn-btn btn-sm quick-view-btn">
                                                View </button>
                                            <div class="price">
                                                Rs500.00
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <div class="product-item-2">
                                <div class="product-item-2-inner wish-buttons-in">
                                    <ul class="wish-react">
                                        <li>
                                            <a href="javascript:void(0)" title="Add To Wishlist"
                                                class="add-to-wish-list " data-id="5"><i class="lar la-heart"></i></a>
                                        </li>
                                        <li>
                                            <a href="javascript:void(0)" class="add-to-compare " data-id="5"><i
                                                    class="las la-sync-alt"></i></a>
                                        </li>
                                    </ul>
                                    <div class="product-thumb">
                                        <a href="../5/product-3.html">
                                            <img src="{{asset('public/assets/basic/images/product/thumb_6495653ea58641687512382.jpg')}}"
                                                alt="flash">
                                        </a>
                                    </div>

                                    <div class="product-content">
                                        <div class="product-before-content">
                                            <h6 class="title">
                                                <a href="../5/product-3.html">Product 3</a>
                                            </h6>
                                            <div class="ratings-area justify-content-between">
                                                <div class="price">
                                                    Rs700.00
                                                </div>
                                            </div>
                                        </div>
                                        <div class="product-after-content">
                                            <button data-product="5" class="cmn-btn btn-sm quick-view-btn">
                                                View </button>
                                            <div class="price">
                                                Rs700.00
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <div class="product-item-2">
                                <div class="product-item-2-inner wish-buttons-in">
                                    <ul class="wish-react">
                                        <li>
                                            <a href="javascript:void(0)" title="Add To Wishlist"
                                                class="add-to-wish-list " data-id="7"><i class="lar la-heart"></i></a>
                                        </li>
                                        <li>
                                            <a href="javascript:void(0)" class="add-to-compare " data-id="7"><i
                                                    class="las la-sync-alt"></i></a>
                                        </li>
                                    </ul>
                                    <div class="product-thumb">
                                        <a href="../7/product-4.html">
                                            <img src="{{asset('public/assets/basic/images/product/thumb_649a93f63336f1687852022.jpg')}}"
                                                alt="flash">
                                        </a>
                                    </div>

                                    <div class="product-content">
                                        <div class="product-before-content">
                                            <h6 class="title">
                                                <a href="../7/product-4.html">Product 4</a>
                                            </h6>
                                            <div class="ratings-area justify-content-between">
                                                <div class="price">
                                                    Rs1,000.00
                                                </div>
                                            </div>
                                        </div>
                                        <div class="product-after-content">
                                            <button data-product="7" class="cmn-btn btn-sm quick-view-btn">
                                                View </button>
                                            <div class="price">
                                                Rs1,000.00
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <div class="product-item-2">
                                <div class="product-item-2-inner wish-buttons-in">
                                    <ul class="wish-react">
                                        <li>
                                            <a href="javascript:void(0)" title="Add To Wishlist"
                                                class="add-to-wish-list " data-id="8"><i class="lar la-heart"></i></a>
                                        </li>
                                        <li>
                                            <a href="javascript:void(0)" class="add-to-compare " data-id="8"><i
                                                    class="las la-sync-alt"></i></a>
                                        </li>
                                    </ul>
                                    <div class="product-thumb">
                                        <a href="../8/silajit.html">
                                            <img src="{{asset('public/assets/basic/images/product/thumb_649ad0ee532b31687867630.jpg')}}"
                                                alt="flash">
                                        </a>
                                    </div>

                                    <div class="product-content">
                                        <div class="product-before-content">
                                            <h6 class="title">
                                                <a href="../8/silajit.html">Silajit</a>
                                            </h6>
                                            <div class="ratings-area justify-content-between">
                                                <div class="price">
                                                    Rs50.00
                                                </div>
                                            </div>
                                        </div>
                                        <div class="product-after-content">
                                            <button data-product="8" class="cmn-btn btn-sm quick-view-btn">
                                                View </button>
                                            <div class="price">
                                                Rs50.00
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
@section('scripts')
<script>
     $(document).on('click', '.quick-view-btn', function () {
                var modal = $('#quickView');
                product_id = $(this).data('product');
                $.ajax({
                    url: "https://worldofsoftware.in/ecopark/quick-view",
                    method: "get",
                    data: {
                        id: $(this).data('product')
                    },
                    success: function (response) {
                        modal.find('.modal-body').html(response);
                        background();
                        backgroundColor();
                        triggerOwl();
                    }
                });
                modal.modal('show');
            });
</script>
@endsection