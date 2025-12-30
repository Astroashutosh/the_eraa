@extends('layouts.front.app')
@section('title') | Contact Us @endsection
@section('content')
{{--<div class="dashboard-menu before-login-menu d-flex flex-wrap justify-content-center">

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
</div>--}}

<div class="hero-section section-bg py-4">
    <div class="container">
        <ul class="breadcrumb">

            <li><a href="{{url('/')}}">Home</a></li>

            <li>Blogs</li>

        </ul>
    </div>
</div>
<!-------------- Blogs ----------------------->
<div class="featured-section mt-5 oh mb-5">
    <div class="container">


        <div class="mb-5">
            <div class="row">
              
            @php
            $blogs=\App\Models\Blog::get();
            @endphp
              @foreach($blogs as $blog)
                            <div class="col-sm-4">

                                <div class="product-item-2-inner wish-buttons-in designproduct mb-3">

                                    <div class="product-thumb">

                                        <img src="{{asset('public/uploads/blog/'.$blog->image)}}"
                                            alt="{{$blog->heading}}"
                                            class="img-responsive w-100">
                                    </div>
                                    <div class="product-content">
                                        <!--  -->
                                        <div class="ratings-area justify-content-between price mt-5">
                                            <p>{{$blog->heading}} </p>
                                        </div>
                                        <div class="ratings-area justify-content-between mb-4">
                                            <div class="sortdes">
                                                <p
                                                    style="margin:29px 0px;font-size:18px;color:rgb(102,102,102);font-family:LatoWebLight;line-height:29px;">
                                                    {{substr($blog->description,0,100)}}
                                            </div>
                                        </div>
                                        <div class="ratings-area justify-content-between">
                                            <div class="">
                                                <a href="{{('blog_details')}}"
                                                    class="btn btn-sm btn-success">Read More</a>
                                            </div>
                                            <div class="price">
                                                <span>{{$blog->created_at->format('F j, Y')}}
                                                </span>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                            @endforeach


                {{--<div class="col-sm-4">
                    <div class="product-item-2-inner wish-buttons-in designproduct">
                        <div class="product-thumb">
                            <img src="{{asset('public/assets/basic/images/frontend/blogs/64959df2c6d331687526898.jpg')}}"
                                alt="How Consumers Overcome the Barriers during Online Grocery Shopping?"
                                class="img-responsive w-100">
                        </div>
                        <div class="product-content">
                            <!--  -->
                            <div class="ratings-area justify-content-between price">

                                <p>How Consumers Overcome the Barriers during Online .. </p>
                            </div>
                            <div class="ratings-area justify-content-between mb-4">
                                <div class="sortdes">
                                    <p
                                        style="margin:29px 0px;font-size:18px;color:rgb(102,102,102);font-family:LatoWebLight;line-height:29px;">
                                        During this digital era, technology is the aspect of every day to day life
                                        activities. We fi

                                </div>
                            </div>
                            <div class="ratings-area justify-content-between">
                                <div class="">

                                    <a href="blogs-details/55/how-consumers-overcome-the-barriers-during-online-grocery-shopping.html"
                                        class="btn btn-sm btn-success">Read More</a>

                                </div>
                                <div class="price">
                                    <span>June 23, 2023 </span>
                                </div>

                                <!--  -->

                            </div>

                        </div>
                    </div>
                    <br />
                </div>--}}

                {{--<div class="col-sm-4">
                    <div class="product-item-2-inner wish-buttons-in designproduct">
                        <div class="product-thumb">
                            <img src="{{asset('public/assets/basic/images/frontend/blogs/64959dd1a9b631687526865.jpg')}}"
                                alt="8 Must Have Tips for Online Grocery Shopping Right Now"
                                class="img-responsive w-100">
                        </div>
                        <div class="product-content">
                            <!--  -->
                            <div class="ratings-area justify-content-between price">

                                <p>8 Must Have Tips for Online Grocery Shopping Right..</p>
                            </div>
                            <div class="ratings-area justify-content-between mb-4">
                                <div class="sortdes">
                                    <p
                                        style="margin:29px 0px;font-size:18px;color:rgb(102,102,102);font-family:LatoWebLight;line-height:29px;">
                                        Online grocery shopping benefits a lot in the present lifestyle as you can save
                                        time in your

                                </div>
                            </div>
                            <div class="ratings-area justify-content-between">
                                <div class="">

                                    <a href="blogs-details/54/8-must-have-tips-for-online-grocery-shopping-right-now.html"
                                        class="btn btn-sm btn-success">Read More</a>

                                </div>
                                <div class="price">
                                    <span>June 23, 2023 </span>
                                </div>

                                <!--  -->

                            </div>

                        </div>
                    </div>
                    <br />
                </div>

                <div class="col-sm-4">
                    <div class="product-item-2-inner wish-buttons-in designproduct">
                        <div class="product-thumb">
                            <img src="{{asset('public/assets/basic/images/frontend/blogs/64959d9cdfdab1687526812.jpg')}}"
                                alt="Effectual Ways to Save Money &amp;amp; Time through Online Grocery Shopping"
                                class="img-responsive w-100">
                        </div>
                        <div class="product-content">
                            <!--  -->
                            <div class="ratings-area justify-content-between price">

                                <p>Effectual Ways to Save Money &amp;amp; Time through On..</p>
                            </div>
                            <div class="ratings-area justify-content-between mb-4">
                                <div class="sortdes">
                                    <p
                                        style="margin:29px 0px;font-size:18px;color:rgb(102,102,102);font-family:LatoWebLight;line-height:29px;">
                                        Finding the right veggies at the right corner of the supermarket and long
                                        searching for the

                                </div>
                            </div>
                            <div class="ratings-area justify-content-between">
                                <div class="">

                                    <a href="blogs-details/53/effectual-ways-to-save-money-amp-time-through-online-grocery-shopping.html"
                                        class="btn btn-sm btn-success">Read More</a>

                                </div>
                                <div class="price">
                                    <span>June 23, 2023 </span>
                                </div>

                                <!--  -->

                            </div>

                        </div>
                    </div>
                    <br />
                </div>

                <div class="col-sm-4">
                    <div class="product-item-2-inner wish-buttons-in designproduct">
                        <div class="product-thumb">
                            <img src="{{asset('public/assets/basic/images/frontend/blogs/64959d755edb01687526773.jpg')}}"
                                alt="8 Major Advantages of Online Grocery Shopping" class="img-responsive w-100">
                        </div>
                        <div class="product-content">
                            <!--  -->
                            <div class="ratings-area justify-content-between price">

                                <p>8 Major Advantages of Online Grocery Shopping..</p>
                            </div>
                            <div class="ratings-area justify-content-between mb-4">
                                <div class="sortdes">
                                    <p
                                        style="margin:29px 0px;font-size:18px;color:rgb(102,102,102);font-family:LatoWebLight;line-height:29px;">
                                        Today a lot of online grocery shopping stores are emerging and much more are
                                        coming in the m

                                </div>
                            </div>
                            <div class="ratings-area justify-content-between">
                                <div class="">

                                    <a href="blogs-details/52/8-major-advantages-of-online-grocery-shopping.html"
                                        class="btn btn-sm btn-success">Read More</a>

                                </div>
                                <div class="price">
                                    <span>June 23, 2023 </span>
                                </div>

                                <!--  -->

                            </div>

                        </div>
                    </div>
                    <br />
                </div>

                <div class="col-sm-4">
                    <div class="product-item-2-inner wish-buttons-in designproduct">
                        <div class="product-thumb">
                            <img src="{{asset('public/assets/basic/images/frontend/blogs/6493eaafa99f11687415471.png')}}"
                                alt="Why Online Grocery Shopping is Preferable than Traditional Shopping?"
                                class="img-responsive w-100">
                        </div>
                        <div class="product-content">
                            <!--  -->
                            <div class="ratings-area justify-content-between price">
                                <p>Why Online Grocery Shopping is Preferable than Tra..</p>
                            </div>
                            <div class="ratings-area justify-content-between mb-4">
                                <div class="sortdes">
                                    <p
                                        style="margin:29px 0px;font-size:18px;color:rgb(102,102,102);font-family:LatoWebLight;line-height:29px;">
                                        Online grocery shopping is beneficial than the traditional shopping as you can
                                        buy the groce
                                </div>
                            </div>
                            <div class="ratings-area justify-content-between">
                                <div class="">
                                    <a href="blogs-details/45/why-online-grocery-shopping-is-preferable-than-traditional-shopping.html"
                                        class="btn btn-sm btn-success">Read More</a>
                                </div>
                                <div class="price">
                                    <span>June 22, 2023 </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <br />
                </div>--}}
            </div>
        </div>
    </div>
</div>

<!-------------- End Blogs ------------------->
@endsection