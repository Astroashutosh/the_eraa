{{-- @extends($activeTemplate .'layouts.master')

@section('content')
<!-- Category Section Starts Here -->
<div class="category-section padding-bottom padding-top">
    <div class="container">
        <div class="row">
            @forelse ($all_categories as $item)
            <div class="col-md-2 mb-4">
                <div class="cate-item">
                    <a href="{{ route('products.category', ['id'=>$item->id, 'slug'=>slug($item->name)]) }}"
                        class="cate-inner">
                        <img class="w-100" src="{{url('assets/images/category/'.$item->image)}}" alt="">
                        <span class="line-limitation-1">{{ $item->name }}</span>
                    </a>
                </div>
            </div>
            @empty
            <div class="col-md-12">
                @if($brands->count() == 0)
                <div class="col-lg-12 mb-30">
                    @include($activeTemplate.'partials.empty_message', ['message' => __($empty_message)])
                </div>
                @endif
            </div>
            @endforelse
        </div>
        {{ $all_categories->links() }}
    </div>
</div>
<!-- Category Section Ends Here -->
@endsection


@push('breadcrumb-plugins')
<li><a href="{{route('home')}}">@lang('Home')</a></li>
@endpush


@push('meta-tags')
@include('partials.seo')
@endpush
--}}


@extends('layouts.front.app')
@section('title') {{$general->web_title}}@endsection
@section('content')

<div class="dashboard-menu before-login-menu d-flex flex-wrap justify-content-center">

    <span class="side-sidebar-close-btn"><i class="las la-times"></i></span>


    <div class="login-wrapper py-5 px-4">

        <h4 class="subtitle cl-white">My Account</h4>

        <form method="POST" action="https://worldofsoftware.in/ecopark/login" class="sign-in-form">

            <input type="hidden" name="_token" value="QdmnI7PvJmY8MF8tC8tdRNNQZ2r90jGvrBePz2ps">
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

                    <a href="password/reset.html" class="mb-2">Forgot Password?</a>

                </p>

                <p class="create-accounts">

                    <span>Don't have an account? <a href="register.html" class="link-color">Create An Account</a>
                    </span>

                </p>

            </div>

        </form>

    </div>









</div>

<div class="hero-section section-bg py-4">
    <div class="container">
        <ul class="breadcrumb">

            <li><a href="{{url('/')}}">Home</a></li>

            <li>Categories</li>

        </ul>
    </div>
</div>

<div class="category-section padding-bottom padding-top">
    <div class="container">
        <div class="row">
            <div class="col-md-2 mb-4">
                <div class="cate-item">
                    <a href="category/4/fashion.html" class="cate-inner">
                        <img class="w-100" src="{{asset('public/assets/basic/images/product/thumb_649550da41de31687507162.jpg')}}" alt="">
                        <span class="line-limitation-1">Fashion</span>
                    </a>
                </div>
            </div>
            <div class="col-md-2 mb-4">
                <div class="cate-item">
                    <a href="category/5/pulse.html" class="cate-inner">
                        <img class="w-100" src="{{asset('public/assets/basic/images/category/61a75b20542961638357792.jpg')}}" alt="">
                        <span class="line-limitation-1">Pulse</span>
                    </a>
                </div>
            </div>
            <div class="col-md-2 mb-4">
                <div class="cate-item">
                    <a href="category/6/tea-coffee.html" class="cate-inner">
                        <img class="w-100" src="{{asset('public/assets/basic/images/category/649aa08f21c241687855247.jpg')}}" alt="">
                        <span class="line-limitation-1">Tea &amp; Coffee</span>
                    </a>
                </div>
            </div>
            <div class="col-md-2 mb-4">
                <div class="cate-item">
                    <a href="category/7/health-beauty.html" class="cate-inner">
                        <img class="w-100" src="{{asset('public/assets/basic/images/category/649aa062300151687855202.jpg')}}" alt="">
                        <span class="line-limitation-1">Health &amp; Beauty</span>
                    </a>
                </div>
            </div>
            <div class="col-md-2 mb-4">
                <div class="cate-item">
                    <a href="category/8/lifestyle.html" class="cate-inner">
                        <img class="w-100" src="{{asset('public/assets/basic/images/category/649aa259d07421687855705.jpg')}}" alt="">
                        <span class="line-limitation-1">Lifestyle</span>
                    </a>
                </div>
            </div>
            <div class="col-md-2 mb-4">
                <div class="cate-item">
                    <a href="category/11/stationery.html" class="cate-inner">
                        <img class="w-100" src="{{asset('public/assets/basic/images/category/649c25ac44f821687954860.jpg')}}" alt="">
                        <span class="line-limitation-1">Stationery</span>
                    </a>
                </div>
            </div>
            <div class="col-md-2 mb-4">
                <div class="cate-item">
                    <a href="category/12/demo-category.html" class="cate-inner">
                        <img class="w-100" src="{{asset('public/assets/basic/images/category/64cdf0f0f2c921691218160.jpg')}}" alt="">
                        <span class="line-limitation-1">demo category</span>
                    </a>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection