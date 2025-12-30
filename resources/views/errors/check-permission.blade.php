@extends('layouts.front.auth_app')

@section('title')

    | Unauthorize Access

@endsection

@section('content')

<style>
  .section_breadcrumb {
    padding: 0px 0 88px!important;
  }

.banner_text{

  display: none!important;

}
.bg_navy_blue_dark1{
  height: 100px;
  padding: 0px 0px;
}
.contact_box {
    padding: 65px 50px !important;
}
.input-group-append{
  border-bottom: 1px solid #bdbcfb;
}
</style>

    <div id="banner_bg_effect" class="banner_effect"></div>


<!-- START SECTION CONTACT -->

<section id="contact" class="section_bg" style="height: 100%">

    <div class="container">

        <div class="row justify-content-center">

            

            <div class="col-lg-8 col-md-12 pl-0 res_md_pl_15">

                <div class="bg_navy_blue_dark contact_box animation" data-animation="fadeInRight" data-animation-delay="0.1s">

                    {{--<div class="title_default_light ">

                        <h4 class="animation" data-animation="fadeInUp" data-animation-delay="0.2s">You do not have permission to access for this page</h4>

                    </div>--}}
                    <div>
                        

                        <div class="alert alert-warning" role="alert">

                          You do not have permission to access for this page

                        </div> 

                   
                      
                    </div>

                 

                         

                            

                            <div class="form-group col-md-12 text-center animation" data-animation="fadeInUp" data-animation-delay="0.8s">
                               @if(Auth::check())

                                 @if(Auth::user()->type=='admin')

                                   
                                    <a href="{{url('admin/home')}}" class="btn cmn-btn btn-sm  btn-radius" style="color:#00e3e8">Go to Dashboard</a>

                                 @elseif(Auth::user()->type=='user')

                                  <a href="{{url('/home')}}" class="btn cmn-btn btn-sm   btn-radius" style="color:#00e3e8">Go to Dashboard</a> 

                                 @endif

                          
                              @endif
                            </div>

                            <div class="form-group col-md-12 text-center animation" data-animation="fadeInUp" data-animation-delay="0.9s">

                            <!--   <a class="forgot_pass" href="{{url('password/reset')}}">Forgot Password?</a> -->

                            </div>

                     
                </div>

            </div>



        </div>
        <div class="text-center mt-2">

                </div>

    </div>

</section>

<!-- END SECTION CONTACT --> 


@endsection
