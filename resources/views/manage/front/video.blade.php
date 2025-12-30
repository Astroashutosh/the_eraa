@extends('layouts.front.app')
@section('title') | Contact Us @endsection
@section('content')

<div class="dashboard-menu before-login-menu d-flex flex-wrap justify-content-center">

    <span class="side-sidebar-close-btn"><i class="las la-times"></i></span>


    <div class="login-wrapper py-5 px-4">

        <h4 class="subtitle cl-white">My Account</h4>

        <form method="POST" action="https:///login" class="sign-in-form">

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

            <li><a href="{{('/')}}">Video</a></li>

            <li>Download</li>

        </ul>
    </div>
</div>

<div class="featured-section mt-5 oh mb-5">
    <div class="container">


        <div class="mb-5">

            <div class="row">


                <div class="col-sm-4">
                    <div class="product-item-2-inner wish-buttons-in designproduct">
                        <div class="product-thumb">


                            <iframe src='https://www.youtube.com/embed/xmvD_EjNE-4' title="title"></iframe>


                        </div>
                        <div class="product-content">
                            <!--  -->
                            <div class="ratings-area justify-content-between price">

                                <p class="mt-2">title</p>
                            </div>

                            <div class="ratings-area justify-content-between mt-2">
                                <div class="">

                                    <a href="https://youtu.be/xmvD_EjNE-4" class="btn btn-sm btn-success"
                                        target="_blank">Show</a>

                                </div>
                                <div class="price">
                                    <span>July 03, 2023 </span>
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


                            <iframe src="{{asset('public/assets/basic/images/frontend/video/1688385691_video.mp4')}}" title="title test"
                                width="100%" height="100%"></iframe>


                        </div>
                        <div class="product-content">
                            <!--  -->
                            <div class="ratings-area justify-content-between price">

                                <p class="mt-2">title test</p>
                            </div>

                            <div class="ratings-area justify-content-between mt-2">
                                <div class="">

                                    <a href="{{asset('public/assets/basic/images/frontend/video/1688385691_video.mp4')}}"
                                        class="btn btn-sm btn-success" target="_blank">Show</a>

                                </div>
                                <div class="price">
                                    <span>July 03, 2023 </span>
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


                            <iframe src="{{asset('public/assets/basic/images/frontend/video/1688385869_video.mp4')}}" title="sadfsad" width="100%"
                                height="100%"></iframe>


                        </div>
                        <div class="product-content">
                            <!--  -->
                            <div class="ratings-area justify-content-between price">

                                <p class="mt-2">sadfsad</p>
                            </div>

                            <div class="ratings-area justify-content-between mt-2">
                                <div class="">

                                    <a href="{{asset('public/assets/basic/images/frontend/video/1688385869_video.mp4')}}"
                                        class="btn btn-sm btn-success" target="_blank">Show</a>

                                </div>
                                <div class="price">
                                    <span>July 03, 2023 </span>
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


                            <iframe src='https://www.youtube.com/embed/127ng7botO4' title="titlee"></iframe>


                        </div>
                        <div class="product-content">
                            <!--  -->
                            <div class="ratings-area justify-content-between price">

                                <p class="mt-2">titlee</p>
                            </div>

                            <div class="ratings-area justify-content-between mt-2">
                                <div class="">

                                    <a href="https://youtu.be/127ng7botO4" class="btn btn-sm btn-success"
                                        target="_blank">Show</a>

                                </div>
                                <div class="price">
                                    <span>July 03, 2023 </span>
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


                            <iframe src='https://www.youtube.com/embed/xmvD_EjNE-4' title="titleie"></iframe>


                        </div>
                        <div class="product-content">
                            <!--  -->
                            <div class="ratings-area justify-content-between price">

                                <p class="mt-2">titleie</p>
                            </div>

                            <div class="ratings-area justify-content-between mt-2">
                                <div class="">

                                    <a href="https://youtu.be/xmvD_EjNE-4" class="btn btn-sm btn-success"
                                        target="_blank">Show</a>

                                </div>
                                <div class="price">
                                    <span>July 03, 2023 </span>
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


                            <iframe src='https://www.youtube.com/embed/127ng7botO4' title="tileieoe"></iframe>

                        </div>
                        <div class="product-content">
                            <!--  -->
                            <div class="ratings-area justify-content-between price">

                                <p class="mt-2">tileieoe</p>
                            </div>
                            <div class="ratings-area justify-content-between mt-2">
                                <div class="">
                                    <a href="https://youtu.be/127ng7botO4" class="btn btn-sm btn-success"
                                        target="_blank">Show</a>
                                </div>
                                <div class="price">
                                    <span>July 03, 2023 </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <br />
                </div>
            </div>
        </div>
    </div>
</div>

@endsection