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
                        @foreach($package as $packages) 
                            <div class="pricing-table recommended" style="margin-top:15px">
                                <h3 class="pricing-title">{{$packages->name}}</h3>
                                <div class="price">₦{{$packages->amount}}</div>
                                  <!-- Lista de Caracteristicas / Propiedades -->
                              <!--  <ul class="table-list">
                                    <li>Discounted food items</li>
                                    <li>Convenience</li>
                                    <li>Food Savings</span></li>
                                </ul> -->
                                <a href="javascript:void(0)" data class="btn btn-outline" data-toggle="modal" data-target="#quickView{{$packages->id}}">Purchase</a>
                                <!--<a href="{{url('user/package_upgrade')}}/{{$packages->id}}" class="btn btn-outline">Purchase</a>-->
                            </div>
                            
                         <div class="modal fade" id="quickView{{$packages->id}}">
                            <div class="modal-dialog modal-dialog-centered modal-md" role="document">
                                <div class="modal-content">
                                    <button type="button" class="close modal-close-btn" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                    <div class="modal-body">
                                      <h5>Package Name: {{$packages->name}}</h5>
                                      <br>
                                      <h5>Package Amount: ₦{{$packages->amount}}</h5>
                                      <hr>
                                      <div class="add-cart">
                                           <a href="{{url('user/package_upgrade')}}/{{$packages->id}}" class="cmn-btn">@lang('Confirm')</a>
                                           <a href="javascript:void(0)"  class="cmn-btn" data-dismiss="modal" aria-label="Close">@lang('Close')</a>
                                      </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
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
