@extends('layouts.front.app')
@section('title') {{$general->web_title}}@endsection
@section('content')

<div class="hero-section section-bg py-4">
    <div class="container">
        <ul class="breadcrumb">


            <li><a href="{{url('/')}}">Home</a></li>


            <li>Products by Category - Lifestyle</li>

        </ul>
    </div>
</div>


<div class="category-section padding-bottom padding-top">

    <div class="container">


        <div class="row">

            <div class="col-xl-3">

                <aside class="category-sidebar position-relative">

                    <div class="widget d-xl-none">

                        <div class="d-flex justify-content-between">

                            <h5 class="title border-0 pb-0 mb-0">Filter</h5>

                            <div class="close-sidebar"><i class="las la-times"></i></div>

                        </div>

                    </div>



                    <div class="widget">

                        <h5 class="title">Filter by Price</h5>

                        <div class="widget-body">

                            <div id="slider-range"></div>

                            <div class="price-range">

                                <label for="amount">Price :</label>

                                <input type="text" id="amount" readonly>

                                <input type="hidden" name="min_price" value="100.00">

                                <input type="hidden" name="max_price" value="1000.00">

                            </div>

                        </div>

                    </div>









                </aside>

            </div>

            <div class="col-xl-9">



                <div class="filter-category-header">



                    <div class="fileter-select-item">

                        <div class="select-item product-page-per-view">

                            <select class="select-bar bg-3" name="per_page">

                                <option value="">Products Per Page</option>

                                <option value="5">5 Items Per Page </option>

                                <option value="15" selected>15 Items Per Page </option>

                                <option value="30">30 Items Per Page </option>

                                <option value="50">50 Items Per Page </option>

                                <option value="100">100 Items Per Page </option>

                                <option value="200">200 Items Per Page </option>

                            </select>

                        </div>

                    </div>



                    <div class="fileter-select-item d-none d-lg-block ml-auto align-self-end">



                        <ul class="view-number">

                            <li class="change-grid-to-6">

                                <span class="bar"></span>

                                <span class="bar"></span>

                            </li>

                            <li class="change-grid-to-4 active">

                                <span class="bar"></span>

                                <span class="bar"></span>

                                <span class="bar"></span>

                            </li>

                            <li class="change-grid-to-3">

                                <span class="bar"></span>

                                <span class="bar"></span>

                                <span class="bar"></span>

                                <span class="bar"></span>

                            </li>

                        </ul>

                    </div>

                    <div class="fileter-select-item ml-auto ml-lg-0 align-self-end">

                        <ul class="view-style d-flex">

                            <li>

                                <a href="javascript:void(0)" class="active view-grid-style"><i
                                        class="las la-border-all"></i></a>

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



                <div class="position-relative">

                    <div id="overlay">

                        <div class="cv-spinner">

                            <span class="spinner"></span>

                        </div>

                    </div>

                    <div class="overlay-2" id="overlay2"></div>

                    <div class="page-main-content">

                        <div class="row mb-30-none page-main-content" id="grid-view">







                            <div class="col-lg-4 col-sm-6 grid-control mb-30">

                                <div class="product-item-2 m-0">

                                    <div class="product-item-2-inner wish-buttons-in">

                                        <div class="product-thumb">

                                            <ul class="wish-react">

                                                <li>

                                                    <a href="javascript:void(0)" title="Add To Wishlist"
                                                        class="add-to-wish-list " data-id="6"><i
                                                            class="lar la-heart"></i></a>

                                                </li>

                                                <li>



                                                    <a href="javascript:void(0)" title="Compare" class="add-to-compare "
                                                        data-id="6"><i class="las la-sync-alt"></i></a>

                                                </li>

                                                <li>

                                                    <a href="javascript:void(0)" title="Add To Cart"
                                                        class="cart-add-btn " data-id="6">
                                                        <input type="hidden" name="quantity" step="1" min="1" value="1"
                                                            class="integer-validation">
                                                        <i class="la la-shopping-cart"></i></a>

                                                </li>
                                            </ul>

                                            <a href="{{url('bath_soap')}}">

                                                <img src="{{asset('public/assets/basic/images/product/thumb_64958d0d557de1687522573.jpg')}}"
                                                    alt="flash">
                                                    

                                            </a>

                                        </div>

                                        <div class="product-content">

                                            <div class="product-before-content">

                                                <h6 class="title">

                                                    <a href="{{url('bath_soap')}}">Sital Bath
                                                        Soap</a>

                                                </h6>



                                                <div class="single_content">

                                                    <p></p>

                                                </div>

                                                <div class="ratings-area justify-content-between">

                                                    <div class="ratings">

                                                        <i class="lar la-star"></i><i class="lar la-star"></i><i
                                                            class="lar la-star"></i><i class="lar la-star"></i><i
                                                            class="lar la-star"></i>
                                                    </div>

                                                    <span class="ml-2 mr-auto">(0)</span>

                                                    <div class="price">


                                                        Rs100.00


                                                    </div>

                                                </div>

                                            </div>

                                            <div class="product-after-content">

                                                <button data-product="6" class="cmn-btn btn-sm quick-view-btn">

                                                    View
                                                </button>

                                                <div class="price">


                                                    Rs100.00


                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </div>





                            <div class="col-lg-4 col-sm-6 grid-control mb-30">

                                <div class="product-item-2 m-0">

                                    <div class="product-item-2-inner wish-buttons-in">

                                        <div class="product-thumb">

                                            <ul class="wish-react">

                                                <li>

                                                    <a href="javascript:void(0)" title="Add To Wishlist"
                                                        class="add-to-wish-list " data-id="5"><i
                                                            class="lar la-heart"></i></a>

                                                </li>

                                                <li>



                                                    <a href="javascript:void(0)" title="Compare" class="add-to-compare "
                                                        data-id="5"><i class="las la-sync-alt"></i></a>

                                                </li>

                                                <li>

                                                    <a href="javascript:void(0)" title="Add To Cart"
                                                        class="cart-add-btn " data-id="5">
                                                        <input type="hidden" name="quantity" step="1" min="1" value="1"
                                                            class="integer-validation">
                                                        <i class="la la-shopping-cart"></i></a>

                                                </li>
                                            </ul>

                                            <a href="{{url('bath_soap')}}">

                                                <img src="{{asset('public/assets/basic/images/product/thumb_6495653ea58641687512382.jpg')}}"
                                                    alt="flash">

                                            </a>

                                        </div>

                                        <div class="product-content">

                                            <div class="product-before-content">

                                                <h6 class="title">

                                                    <a href="{{url('bath_soap')}}">Product 3</a>

                                                </h6>



                                                <div class="single_content">

                                                    <p>Contrary to popular belief, Lorem Ipsum is not simply random
                                                        text. It has roots in a piece of classical Latin literature from
                                                        45 BC, making it over 2000 years old. Richard McClintock, a
                                                        Latin professor at Hampden-Sydney College in Virginia, looked up
                                                        one of t</p>

                                                </div>

                                                <div class="ratings-area justify-content-between">

                                                    <div class="ratings">

                                                        <i class="lar la-star"></i><i class="lar la-star"></i><i
                                                            class="lar la-star"></i><i class="lar la-star"></i><i
                                                            class="lar la-star"></i>
                                                    </div>

                                                    <span class="ml-2 mr-auto">(0)</span>

                                                    <div class="price">


                                                        Rs700.00


                                                    </div>

                                                </div>

                                            </div>

                                            <div class="product-after-content">

                                                <button data-product="5" class="cmn-btn btn-sm quick-view-btn">

                                                    View
                                                </button>

                                                <div class="price">


                                                    Rs700.00


                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </div>





                            <div class="col-lg-4 col-sm-6 grid-control mb-30">

                                <div class="product-item-2 m-0">

                                    <div class="product-item-2-inner wish-buttons-in">

                                        <div class="product-thumb">

                                            <ul class="wish-react">

                                                <li>

                                                    <a href="javascript:void(0)" title="Add To Wishlist"
                                                        class="add-to-wish-list " data-id="1"><i
                                                            class="lar la-heart"></i></a>

                                                </li>

                                                <li>



                                                    <a href="javascript:void(0)" title="Compare" class="add-to-compare "
                                                        data-id="1"><i class="las la-sync-alt"></i></a>

                                                </li>

                                                <li>

                                                    <a href="javascript:void(0)" title="Add To Cart"
                                                        class="cart-add-btn " data-id="1">
                                                        <input type="hidden" name="quantity" step="1" min="1" value="1"
                                                            class="integer-validation">
                                                        <i class="la la-shopping-cart"></i></a>

                                                </li>
                                            </ul>

                                            <a href="{{url('bath_soap')}}">

                                                <img src="{{asset('public/assets/basic/images/product/thumb_649550da41de31687507162.jpg')}}"
                                                    alt="flash">

                                            </a>

                                        </div>

                                        <div class="product-content">

                                            <div class="product-before-content">

                                                <h6 class="title">

                                                    <a href="{{url('bath_soap')}}">Product 1</a>

                                                </h6>



                                                <div class="single_content">

                                                    <p>Product 1</p>

                                                </div>

                                                <div class="ratings-area justify-content-between">

                                                    <div class="ratings">

                                                        <i class="lar la-star"></i><i class="lar la-star"></i><i
                                                            class="lar la-star"></i><i class="lar la-star"></i><i
                                                            class="lar la-star"></i>
                                                    </div>

                                                    <span class="ml-2 mr-auto">(0)</span>

                                                    <div class="price">


                                                        Rs500.00


                                                    </div>

                                                </div>

                                            </div>

                                            <div class="product-after-content">

                                                <button data-product="1" class="cmn-btn btn-sm quick-view-btn">

                                                    View
                                                </button>

                                                <div class="price">


                                                    Rs500.00


                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </div>





                            <div class="col-lg-4 col-sm-6 grid-control mb-30">

                                <div class="product-item-2 m-0">

                                    <div class="product-item-2-inner wish-buttons-in">

                                        <div class="product-thumb">

                                            <ul class="wish-react">

                                                <li>

                                                    <a href="javascript:void(0)" title="Add To Wishlist"
                                                        class="add-to-wish-list " data-id="7"><i
                                                            class="lar la-heart"></i></a>

                                                </li>

                                                <li>



                                                    <a href="javascript:void(0)" title="Compare" class="add-to-compare "
                                                        data-id="7"><i class="las la-sync-alt"></i></a>

                                                </li>

                                                <li>

                                                    <a href="javascript:void(0)" title="Add To Cart"
                                                        class="cart-add-btn " data-id="7">
                                                        <input type="hidden" name="quantity" step="1" min="1" value="1"
                                                            class="integer-validation">
                                                        <i class="la la-shopping-cart"></i></a>

                                                </li>
                                            </ul>

                                            <a href="{{url('bath_soap')}}">

                                                <img src="{{asset('public/assets/basic/images/product/thumb_649a93f63336f1687852022.jpg')}}"
                                                    alt="flash">

                                            </a>

                                        </div>

                                        <div class="product-content">

                                            <div class="product-before-content">

                                                <h6 class="title">

                                                    <a href="{{url('bath_soap')}}">Product 4</a>

                                                </h6>



                                                <div class="single_content">

                                                    <p>power of choice is untrammelled and when nothing prevents our
                                                        being able to do what we like best, every pleasure is to be
                                                        welcomed and every pain avoided. But in certain circumstances
                                                        and owing to the claims of duty or the obligations of business
                                                        it will frequently occur that pleasures have to be repudiated
                                                        and annoyances accepted.</p>

                                                </div>

                                                <div class="ratings-area justify-content-between">

                                                    <div class="ratings">

                                                        <i class="lar la-star"></i><i class="lar la-star"></i><i
                                                            class="lar la-star"></i><i class="lar la-star"></i><i
                                                            class="lar la-star"></i>
                                                    </div>

                                                    <span class="ml-2 mr-auto">(0)</span>

                                                    <div class="price">


                                                        Rs1,000.00


                                                    </div>

                                                </div>

                                            </div>

                                            <div class="product-after-content">

                                                <button data-product="7" class="cmn-btn btn-sm quick-view-btn">

                                                    View
                                                </button>

                                                <div class="price">


                                                    Rs1,000.00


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

</div>
@endsection