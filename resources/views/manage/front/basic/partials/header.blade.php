    <!-- Header Section Starts Here -->
    <style>
        .userdefind-ml-auto {
    margin-left: auto!important;
    float: left;
    left: 200px;
    position: absolute;
}
.textdcolor
{
    color: #ff8f01 !important;
}
.container1
{
    margin-left: 20px !important;
    margin-right: 20px !important;
}
.btn--style1 {
    font-size: 1em;
    line-height: 1.25;
    font-weight: 500;
    text-transform: none;
    //padding: 0.625em 1.5625em;
    border: 1px solid #ff8f01;
    background: transparent;
    border-radius: 100px;
    letter-spacing: .02em;
    transition: all .3s ease-in;
    color: #ff8f01 !important;
}
.btn--style1:hover{
    
    color: #ffffff !important;
    background: none;
}
.data--style1 :hover {
    background: black;
    color: #ffffff;
    /*/border: 1px solid #ff8f01;*/
}
.site-header
{
    box-shadow: 0 2px 2px 0 rgb(0 0 0 / 14%), 0 3px 1px -2px rgb(0 0 0 / 12%), 0 1px 5px 0 rgb(0 0 0 / 20%);

}
@media screen and (min-width: 480px) {
  .header-bottom {
    display:none;
  }
}
    </style>
    <header class="site-header">
       
        
        <div class="header-middle bg-white py-3">
            <div class="container1">
                <div class="header-wrapper justify-content-between align-items-center">
                    <div class="logo">
                        <a href="{{route('home')}}">
                            <img src="{{asset('public/uploads/logo/'.$general->logo)}}" alt="@lang('logo')" style="height: 50px;  background: repeating-linear-gradient(45deg, black, transparent 100px);">

                        </a>

                    </div>
                    <ul class="menu ml-auto userdefind-ml-auto d-none d-lg-flex ">
                        <li>
                            <a href="{{route('about-us')}}" class="textdcolor">@lang('About Us')</a>
                        </li>

                        <li>
                            <a href="{{ route('product_details') }}" class="textdcolor">@lang('Products')</a>
                        </li>

                       <li>
                           <a href="{{url('contact-us')}}" class="textdcolor">Contact</a>
                       </li>


                        <li>
                            <a href="{{ route('service-portal') }}" class="textdcolor">@lang('Service Portal')</a>
                        </li>
                        <li>
                           <a href="{{url('product')}}" class="textdcolor">E Commerce</a>
                       </li>
                       <!--  <li>
                            <a href="{{ route('contact') }}">@lang('Contact')</a>
                        </li> -->
                    </ul>
                    <ul class="menu  d-none d-lg-flex">
                        <li style="width:400px">
                            <form action="{{route('product.search')}}" method="GET" class="header-search-form mr-auto @if(!request()->routeIs('home')) w-100 @endif" >
                        <div class="header-form-group" style="border:1px solid #ff8f01;border-radius: 50px;padding:0 20px">
                            <input type="text" name="search_key" id="search_key" value="{{request()->search_key}}" placeholder="@lang('Search')..." >
                            <button type="submit"><i class="las la-search textdcolor" style="font-weight:bold"></i></button>
                        </div>
                        <div class="select-item" style="display: none;">
                            <select class="select-bar" name="category_id" id="category_id">
                                <option selected value="0">@lang('All Categories')</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">@lang($category->name)</option>
                                    @php
                                        $prefix = '--'
                                    @endphp
                                    @foreach ($category->allSubcategories as $subcategory)
                                        @include($activeTemplate.'partials.subcategories', ['subcategory' => $subcategory, 'prefix'=>$prefix])
                                        <option value="{{ $subcategory->id }}">
                                            {{ $prefix }}@lang($subcategory->name)
                                        </option>
                                    @endforeach
                                @endforeach
                            </select>
                        </div>
                    </form>
                        </li>

                        <li class="textdcolor" style="margin-right: 20px;">
                             <a href="javascript:void(0)" id="cart-button">
                                 <i class="fa fa-shopping-cart textdcolor" style="font-size:20px;color:#ff8f01;"></i><sup class="cart-count amount textdcolor">0</sup> <span class="textdcolor">Cart</span>
                                
                            </a>
                         
                        </li>
                        @if(empty(Auth::user()))
                        <!-- <li class="textdcolor data--style1">
                             
                               <a href="{{url('/')}}/login" class="btn--style1 site-header__icon site-header__account small--hide">
                     
                                    <span class="icon-text">Log in</span>
                                </a>
                               
                        </li> -->
                         @else
                            @if(Auth::user()->user_role=='2')
                            
                                 <li class="textdcolor data--style1">
                             
                                   <a href="{{url('/')}}/login" class="btn--style1 site-header__icon site-header__account small--hide">
                         
                                        <span class="icon-text">Dashboard</span>
                                    </a>
                                   
                                </li>
                            
                            @elseif(Auth::user()->user_role=='0')

                            <li class="textdcolor data--style1">
                             
                               <a href="{{url('/')}}/login" class="btn--style1 site-header__icon site-header__account small--hide">
                     
                                    <span class="icon-text">Dashboard</span>
                                </a>
                               
                            </li>
                             <!-- <li class="textdcolor data--style1">
                             
                               <a href="{{url('/')}}/" class="btn--style1 site-header__icon site-header__account small--hide">
                     
                                    <span class="icon-text">Become A Distributor</span>
                                </a>
                               
                            </li> -->
                            @else
                            <li class="textdcolor data--style1">
                            </li>

                               
                         @endif
                         @endif

                       <!--  <li>
                            <a href="{{ route('contact') }}">@lang('Contact')</a>
                        </li> -->
                    </ul>
                    <div class="header-bar d-lg-none">
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- <div class="header-bottom bg-3 py-3">
            <div class="container">
                <div class="header-bottom-wrapper d-flex flex-wrap justify-content-between align-items-center">
                    <div class="view-category d-none d-lg-block  @if(request()->routeIs('home')) d-xl-none @endif">
                        <a href="javascript:void(0)">@lang('Categories')<i class="las la-angle-down"></i></a>
                    </div>
                   
                    @if(request()->routeIs('home'))
                        <div class="right-toggle text-right d-xl-none">
                            <i class="las la-ellipsis-v"></i>
                        </div>
                    @endif
                    <ul class="shortcut-icons">
                        <li>
                            <a href="javascript:void(0)" class="dashboard-menu-bar">
                                <i class="las la-user"></i>
                            </a>
                        </li>
                        <li>
                            <a href="{{route('compare')}}">
                                <i class="las la-sync-alt"></i>
                                <span class="compare-count amount">0</span>
                            </a>
                        </li>
                        <li>
                            <a href="javascript:void(0)" id="wish-button">
                                <i class="lar la-heart"></i>
                                <span class="wishlist-count amount">0</span>
                            </a>
                        </li>
                        <li>
                            <a href="javascript:void(0)" id="cart-button">
                                <i class="las la-shopping-bag"></i>
                                <span class="cart-count amount">0</span>
                            </a>
                        </li>
                    </ul>
                </div>
                <div class="pos-rel d-none d-lg-block @if(request()->routeIs('home')) d-xl-none @endif">
                    <div class="left-category single-style">
                        <ul class="categories">
                            @foreach ($categories as $category)
                            <li>
                                <a href="{{ route('products.category', ['id'=>$category->id, 'slug'=>slug($category->name)]) }}">
                                    @php echo $category->icon @endphp {{ $category->name }}
                                </a>

                                <div class="cate-icon">
                                    <i class="las la-angle-down"></i>
                                </div>
                                @if($category->allSubcategories->count() > 0)
                                <ul class="sub-category">
                                    @foreach ($category->allSubcategories as $subcategory)
                                        @include($activeTemplate.'partials.menu_subcategories', ['subcategory' => $subcategory])
                                    @endforeach
                                </ul>
                                @endif
                            </li>
                            @endforeach
                        </ul>
                    </div>
                </div>

            </div>
        </div> -->
        <div class="header-bottom bg-3 py-3" >
            <div class="container">
                <div class="header-bottom-wrapper d-flex flex-wrap justify-content-between align-items-center">
                    
                    <form action="{{route('product.search')}}" method="GET" class="header-search-form mr-auto @if(!request()->routeIs('home')) w-100 @endif" >
                        <div class="header-form-group">
                            <input type="text" name="search_key" id="search_key" value="{{request()->search_key}}" placeholder="@lang('Search')...">
                            <button type="submit"><i class="las la-search"></i></button>
                        </div>
                        <div class="select-item" style="display:none;">
                            <select class="select-bar" name="category_id" id="category_id">
                                <option selected value="0">@lang('All Categories')</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">@lang($category->name)</option>
                                    @php
                                        $prefix = '--'
                                    @endphp
                                    @foreach ($category->allSubcategories as $subcategory)
                                        @include($activeTemplate.'partials.subcategories', ['subcategory' => $subcategory, 'prefix'=>$prefix])
                                        <option value="{{ $subcategory->id }}">
                                            {{ $prefix }}@lang($subcategory->name)
                                        </option>
                                    @endforeach
                                @endforeach
                            </select>
                        </div>
                    </form>
                    @if(request()->routeIs('home'))
                        <div class="right-toggle text-right d-xl-none">
                            <i class="las la-ellipsis-v"></i>
                        </div>
                    @endif
                   
                </div>
               

            </div>
        </div>
    </header>

    <div class="mobile-menu d-lg-none">
        <div class="mobile-menu-header">
            <div class="mobile-menu-close">
                <i class="las la-times"></i>
            </div>
            <div class="logo">
                <a href="{{ route('home') }}">
                    <img src="{{ getImage('assets/images/logoIcon/logo_2.png', '183x54') }}" alt="@lang('logo')">
                </a>
            </div>
            <div class="language_setting">
               
                <ul class="language_setting_list">
                    @foreach ($language as $lang)
                    @if ($lang->code == request()->session()->get('lang'))
                    @continue
                    @endif

                    <li>
                        <a href="{{ route('lang', $lang->code) }}">
                            <div class="img">
                                <img src="{{ getImage('assets/images/lang' .'/'. $lang['icon'],'64x64')}}" alt="@lang('country')">
                            </div>
                            <span class="text-capitalize">{{__($lang->name)}}</span>
                        </a>
                    </li>

                    @endforeach
                </ul>
            </div>
        </div>
        <ul class="nav-tabs nav border-0">
            <li>
                <a href="#menu" class="active" data-toggle="tab">@lang('Menu')</a>
            </li>
            <li>
                <a href="#cate" data-toggle="tab">@lang('Category')</a>
            </li>
        </ul>
        <div class="tab-content">
            <div class="tab-pane fade show active" id="menu">
                <div class="mobile-menu-body">
                    <ul class="menu mt-4">
                        <li>
                            <a href="{{route('about-us')}}" >@lang('About')</a>
                        </li>

                        <li>
                            <a href="{{ route('products') }}" >@lang('Products')</a>
                        </li>

                         <li>
                           <a href="{{url('contact-us')}}" class="textdcolor">Contact</a>
                       </li>


                        <li>
                            <a href="{{ route('service-portal') }}" class="textdcolor">@lang('Service Portal')</a>
                        </li>
                        <li>
                           <a href="{{url('product')}}" class="textdcolor">E Commerce</a>
                       </li>
                        <!-- <li>
                            <a href="{{ route('contact') }}">@lang('Contact')</a>
                        </li> -->
                    </ul>
                </div>
                <div class="quick-links mt-4">
                    <ul>
                        @if($pages->count() > 0)
                            @foreach ($pages as $item)
                                <li><a href="{{route('pages', ['id' => $item->id, 'slug'=> slug($item->data_values->page_title) ])}}">@php echo __($item->data_values->page_title) @endphp</a></li>
                            @endforeach
                        @endif
                    </ul>
                </div>
            </div>
            <div class="tab-pane fade" id="cate">
                <div class="left-category single-style">
                    <ul class="categories">
                        @foreach ($categories as $category)
                        <li>
                            <a href="{{ route('products.category', ['id'=>$category->id, 'slug'=>slug($category->name)]) }}">
                                @php echo $category->icon @endphp {{ $category->name }}
                            </a>
                            <div class="cate-icon">
                                <i class="las la-angle-down"></i>
                            </div>

                            @if($category->allSubcategories->count()>0)
                            <ul class="sub-category">
                                @foreach ($category->allSubcategories as $subcategory)
                                    @include($activeTemplate.'partials.menu_subcategories', ['subcategory' => $subcategory])
                                @endforeach
                            </ul>
                            @endif
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- ===========Cart=========== -->
    <div id="body-overlay" class="body-overlay"></div>
    <div class="cart-sidebar-area" id="cart-sidebar-area">
        <div class="top-content">
            <a href="{{ route('home') }}" class="logo">
                <img src="{{asset('public/uploads/logo/'.$general->logo)}}" alt="@lang('logo')">
            </a>
            <span class="side-sidebar-close-btn"><i class="las la-times"></i></span>
        </div>
        <div class="bottom-content">
            <div class="cart-products cart--products">


            </div>
        </div>
    </div>
    <!-- ===========Cart End=========== -->

    <!-- ===========Wishlist=========== -->
    <div class="cart-sidebar-area" id="wish-sidebar-area">
        <div class="top-content">
            <a href="{{ route('home') }}" class="logo">
                <img src="{{asset('public/uploads/logo/'.$general->logo)}}" alt="@lang('logo')">
            </a>
            <span class="side-sidebar-close-btn"><i class="las la-times"></i></span>
        </div>
        <div class="bottom-content">
            <div class="cart-products wish-products">

            </div>
        </div>
    </div>
    <!-- ===========Wishlist End=========== -->

    <!-- Header Section Ends Here -->
    <div class="dashboard-menu before-login-menu d-flex flex-wrap justify-content-center flex-column">
        <span class="side-sidebar-close-btn"><i class="las la-times"></i></span>
        @guest
        <div class="login-wrapper py-5 px-4">
            <h4 class="subtitle cl-white">@lang('My Account')</h4>
            <form method="POST" action="{{ route('user.login')}}" class="sign-in-form">
                @csrf
                <div class="form-group">
                    <label for="login-username">@lang('Username')</label>
                    <input type="text" class="form-control" name="username" id="login-username" value="{{ old('email') }}" placeholder="@lang('Username')">
                </div>
                <div class="form-group">
                    <label for="login-pass">@lang('Password')</label>
                    <input type="password" class="form-control" name="password" id="login-pass" placeholder="********">
                </div>

                @php $captcha =   getCustomCaptcha('login captcha') @endphp

                @if($captcha)
                <div class="form-group">
                    <label for="password">@lang('Captcha')</label>
                    <input type="text" class="mb-4" name="captcha" autocomplete="off" placeholder="@lang('Enter The Code Below')">
                    @lang($captcha)
                </div>
                @endif

                <div class="form-group text-right pt-2">
                    <button type="submit" class="login-button">@lang('Login')</button>
                </div>

                <div class="pt-2 mb-0">
                    <p class="create-accounts">
                        <a href="{{route('user.password.request')}}" class="mb-2">@lang('Forgot Password')?</a>
                    </p>
                    <p class="create-accounts">
                        <span>@lang('Don\'t have an account')? <a href="{{url('/register')}}" class="link-color">@lang('Create An Account')</a> </span>
                    </p>
                </div>
            </form>
        </div>
        @endguest

        @auth
        @include($activeTemplate.'user.partials.dp')
        <ul class="cl-white">
            @include($activeTemplate.'user.partials.sidebar')
        </ul>
        @endauth


    </div>
