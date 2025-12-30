@extends('layouts.front.app')
@section('title') | Contact Us @endsection
@section('content')

<div class="dashboard-menu before-login-menu d-flex flex-wrap justify-content-center">

    <span class="side-sidebar-close-btn"><i class="las la-times"></i></span>


    <div class="login-wrapper py-5 px-4">

        <h4 class="subtitle cl-white">My Account</h4>

        <form method="POST" action="https:/login" class="sign-in-form">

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

            <li>Download</li>

        </ul>
    </div>
</div>
<div class="featured-section mt-5 oh mb-5">
    <div class="container">

        <div class="mb-5">
            <div class="row">
                <div class="col-sm-12">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-condensed">
                            <thead>
                                <tr>
                                    <th>Sr.</th>
                                    <th>Type</th>
                                    <th>Title</th>
                                    <th>Download</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>1</td>
                                    <td>Other Document</td>
                                    <td>Business PLane</td>
                                    <td><a href="assets/images/frontend/download/1688465508.pdf"
                                            class="btn btn-sm btn-success" , download><i class="las la-download"></i>
                                        </a></td>
                                </tr>
                                <tr>
                                    <td>2</td>
                                    <td>Other Document</td>
                                    <td>testing</td>
                                    <td><a href="assets/images/frontend/download/1688360398.pdf"
                                            class="btn btn-sm btn-success" , download><i class="las la-download"></i>
                                        </a></td>
                                </tr>
                            </tbody>
                        </table>
                        <br/>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection