@extends($activeTemplate.'layouts.master')

@section('content')

<!-- Cart Section Starts Here -->
<style>
    .breadcrumb-plugins li
    {
        color: black !important;

    }
    body {
    //color: #FFF !important;
      //font-size: 62.5%;
    font-family: 'Roboto', Arial, Helvetica, Sans-serif, Verdana;
    }
    .section-bg {
     background: #ffffff; 
    }


</style>

<link rel="stylesheet" href="{{ asset($activeTemplateTrue.'css/package.css') }}">
<div class="user-profile-section padding-top padding-bottom">
    <div class="container">
        <div class="row">
            <div class="col-xl-3">
                <div class="dashboard-menu">
                    @include($activeTemplate.'user.partials.dp')
                    <ul>
                        @include($activeTemplate.'user.partials.sidebar')
                    </ul>
                </div>
            </div>
            <div class="col-xl-9">                
                <div class="checkout-area section-bg" style="padding-left:0px">
                 <div class="pricing-wrapper clearfix"style="margin-top:-40px">

                  <div class="pricing-table recommended" style="margin-top:15px">
                    <h3 class="pricing-title">My Total Fapcoin</h3>
                    <div class="price">{{ Auth::user()->fap_coin }}</div>                    
                    <br>
                    <h6 style="font-size:15px;">
                        CONVERSION<br>
                        1 FPC = ₦5<br>
                        N1 = 0.2FPC <br>
                        <span style="color:red;">1% conversion charge</span>
                    </h6>

                    <form method="post" action="{{ route('user.fap_coin_convert') }}" style="margin: 10px;">
                     @csrf   
                     <input type="number" name="fap_coin" class="form-control" style="margin-top: 10px;" placeholder="Enter Fapcoin ">   
                      <br>
                     <input type="submit" class="btn btn-outline" value="Submit">
                    </form>
                   
                    
                  </div>

                 </div>
                </div>
            </div>
            </div>
        </div>
    </div>
<!-- Cart Section Ends Here -->

@endsection


@push('script')
    <script>
        'use strict';
        (function($){
            $('select[name=country]').val("{{  @$user->address->country }}");

            $("#file-input").on('change',function() {
                readURL(this);
            });

            function readURL(input) {
                if (input.files && input.files[0]) {
                    var reader = new FileReader();
                    reader.onload = function(e) {
                        $('#imagePreview').attr('src', e.target.result);
                        $('#imagePreview').hide();
                        $('#imagePreview').fadeIn(650);
                    }
                    reader.readAsDataURL(input.files[0]);
                }
            }
        })(jQuery)

    </script>
@endpush


@push('breadcrumb-plugins')
    <li ><a href="{{route('user.package')}}">@lang('Dashboard')</a></li>
@endpush
