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

                    <a href="../../password/reset.html" class="mb-2">Forgot Password?</a>

                </p>

                <p class="create-accounts">

                    <span>Don't have an account? <a href="../../register.html" class="link-color">Create An Account</a>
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
            <li><a href="{{url('blogs')}}">Blogs</a></li>

            <li>Blog Details</li>

        </ul>
    </div>
</div>

<div class="featured-section mt-5 mb-5">
    <div class="container">
        <div class="row">
            <div class="col-md-12">

                <h3 class=" mb-3"> How Consumers Overcome the Barriers during Online Grocery Shopping? <span
                        class="text-success text-sm" style="font-size:13px;">June 23, 2023 </span></h3>

                <img src="{{asset('public/assets/basic/images/frontend/blogs/64959df2c6d331687526898.jpg')}}" class="img-responsive"
                    style="background-color:#f3f5f7;">
                   


                <p
                    style="margin:29px 0px;font-size:18px;color:rgb(102,102,102);font-family:LatoWebLight;line-height:29px;">
                    During this digital era, technology is the aspect of every day to day life activities. We find
                    technology even if we go to book tickets, communicate, travel, buy groceries, and help to purchase
                    electronic devices online. The present-day evinces automation by technologies and enables us to lead
                    life smartly. With the development of technology, the online ordering of foods and delivery has been
                    rising. One of the important factors responsible for the increasing usage of online grocery shopping
                    is the recent pandemic circumstances. However, consumers have been able to overcome a lot of
                    barriers during grocery shopping on online platforms. It is a common notion of people to visit
                    groceries once a week and stock up materials.</p>
                <p
                    style="margin:29px 0px;font-size:18px;color:rgb(102,102,102);font-family:LatoWebLight;line-height:29px;">
                    The onset of the Covid-19 pandemic has put a setback to such supermarket visits and laid people to
                    quarantine. This led to the usage of online grocery systems where people receive delivery of
                    products at doorstep. However, a major section of people still prefers to buy groceries from local
                    retail stores. In this blog, we will elaborate on the different reasons that are standing barriers
                    during online grocery shopping and the ways consumers can overcome them.</p>
                <h2
                    style="font-family:LatoWeb;line-height:1.1;color:rgb(51,51,51);margin-top:20px;margin-bottom:10px;font-size:30px;">
                    Distinct barriers to online grocery shopping</h2>
                <p
                    style="margin:29px 0px;font-size:18px;color:rgb(102,102,102);font-family:LatoWebLight;line-height:29px;">
                    <img src="{{asset('public/assets/basic/images/blog_detail/foodrunner_Distinct-barriers-to-online-grocery-shopping.jpg')}}"
                        alt="" width="657" height="215" style="border:0px;"/></p>
                <h3 style="font-family:LatoWeb;line-height:1.1;color:rgb(68,68,68);margin-bottom:12px;font-size:20px;">
                    Manual shopping benefits</h3>
                <p
                    style="margin:29px 0px;font-size:18px;color:rgb(102,102,102);font-family:LatoWebLight;line-height:29px;">
                    People like to buy fresh produce from offline retail stores. This is because when you are buying
                    fresh items from the store, you can look at the best looking ones, having no bruises and select the
                    right ones. According to a recent study, it has been seen that more than 75.5% of buyers don’t shop
                    online as they can see the products they are buying in supermarkets. The online grocery shopping
                    does not give the option to touch veggies or eliminate items having dents. At times, shoppers also
                    look for special items that they are unable to get offline.</p>
                <p
                    style="margin:29px 0px;font-size:18px;color:rgb(102,102,102);font-family:LatoWebLight;line-height:29px;">
                    Online retailers have to look for these items and maintain the supply so that they can draw
                    customer’s engagement to the online grocery stores. Our grocery platform is a top online grocery
                    ordering and delivery platform serving many customers across Canada. With a view to eliminating
                    these barriers, Foodrunner gives quality assurance to customers. The products have complete details
                    written with it, date of produce to how many days it can be kept. The products customers receive are
                    of premium quality, and customers get the option to choose among a range of category items. Thus,
                    they have the flexibility to look at the pictures of the product too.</p>
                <h3 style="font-family:LatoWeb;line-height:1.1;color:rgb(68,68,68);margin-bottom:12px;font-size:20px;">
                    Delivery related issues</h3>
                <p
                    style="margin:29px 0px;font-size:18px;color:rgb(102,102,102);font-family:LatoWebLight;line-height:29px;">
                    "The hassle of travelling to the supermarket grocery stores can be avoided by getting the grocery
                    products delivered to your doorstep. But there are many online grocery stores that charge costly
                    delivery charges for delivering only a few groceries at your doorstep. This is the reason why many
                    shoppers consider buying grocery products from nearby local stores. Keeping this in view, we have
                    created a unique online grocery shopping platform that enables smooth and efficient delivery of
                    groceries at a cost-effective rate. You can find all products and order them. The delivery system is
                    effective, and you can receive groceries at home under your budget.</p>
                <h3 style="font-family:LatoWeb;line-height:1.1;color:rgb(68,68,68);margin-bottom:12px;font-size:20px;">
                    Poor quality products</h3>
                <p
                    style="margin:29px 0px;font-size:18px;color:rgb(102,102,102);font-family:LatoWebLight;line-height:29px;">
                    As you visit a store, you get the option to touch the grocery items, check freshness by squeezing
                    it. Thus, customers get the option to check for any defects. One can easily check the expiry dates
                    and freshness of produce. However, this is not the same as the online grocery buying experience. As
                    you order products online, the store employees select items of their choice and deliver it. However,
                    this is not the same scenario with our online grocery platform. The online grocery store is one of
                    the best online grocery shopping platforms that offer personalized products and is delivered to
                    customers after checking superior quality products.</p>
                <h3 style="font-family:LatoWeb;line-height:1.1;color:rgb(68,68,68);margin-bottom:12px;font-size:20px;">
                    Offline support while selecting items</h3>
                <p
                    style="margin:29px 0px;font-size:18px;color:rgb(102,102,102);font-family:LatoWebLight;line-height:29px;">
                    In the offline retail stores, while selecting items, customers can get the support of the store
                    employees such as cashier, workers, and so on. In case of any product related queries, customers can
                    instantly seek help from the store people and ask them. There are chances that the workers have good
                    ideas about good quality products and recommend you about it. Contrary to that, while buying online
                    groceries, you do not have any assistance and find difficulty when you see some new products.</p>
                <p
                    style="margin:29px 0px;font-size:18px;color:rgb(102,102,102);font-family:LatoWebLight;line-height:29px;">
                    But for all online grocery stores, this is not the same as our online grocery shopping platform
                    offers instant customer care assistance where you can ask and relate to the items that you have
                    added to cart. Customers have the flexibility to connect with the support team and get solutions to
                    the queries.</p>
                <h3 style="font-family:LatoWeb;line-height:1.1;color:rgb(68,68,68);margin-bottom:12px;font-size:20px;">
                    Faulty selection</h3>
                <p
                    style="margin:29px 0px;font-size:18px;color:rgb(102,102,102);font-family:LatoWebLight;line-height:29px;">
                    There are times when customers end up selecting the poor colour quality, or they select a colour
                    looking at the item’s images but receive a different colour. This situation is quite common when it
                    comes to online shopping. You select a specific colour from the category list and end up receiving a
                    completely different colour. This happens due to low product photography. In order to eradicate such
                    confusions, Foodrunner is implemented with high quality photography of grocery items. Customers are
                    able to check the real-like images and place the online order without any difficulty.</p>
                <h3 style="font-family:LatoWeb;line-height:1.1;color:rgb(68,68,68);margin-bottom:12px;font-size:20px;">
                    Varying prices'</h3>
                <p
                    style="margin:29px 0px;font-size:18px;color:rgb(102,102,102);font-family:LatoWebLight;line-height:29px;">
                    While going to shop from online groceries, you may find different pricing for different products.
                    This might not match with the supermarket grocery stores. Customers may find online groceries a bit
                    more costly than supermarket stores. This is one of the many reasons that lead most sections of
                    people to opt for local grocery retail stores. But these issues can be eliminated with the help of
                    promotional discounts and offers. The best online grocery shopping platform offers special discounts
                    and offers to customers. The offers may also include seasonal and festive discounts. Customers are
                    able to avail discounts and save a few costs of purchasing grocery items from online grocery stores.
                </p>

            </div>
        </div>
    </div>
</div>
@endsection