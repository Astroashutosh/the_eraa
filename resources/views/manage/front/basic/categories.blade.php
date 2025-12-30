{{-- @extends($activeTemplate .'layouts.master')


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
            @forelse ($all_categories as $item)
            <div class="col-md-2 mb-4">
                <div class="cate-item">
                    <a href="{{ route('products.category', ['id'=>$item->id, 'slug'=>slug($item->name)]) }}"
                        class="cate-inner">
                        <img class="w-100" src="{{asset('public/uploads/store/'.$item->image)}}" alt="">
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


@endsection