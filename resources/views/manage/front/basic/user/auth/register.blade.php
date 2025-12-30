@extends($activeTemplate.'layouts.master')
@section('content')
@php
    $register_content        = getContent('register_page.content', true);
@endphp
<style>
    .input-group-text
    {text-align: left;}
    .captcha
    {
        width: 100% !important;
    }
</style>
    <div class="account-section padding-bottom padding-top">

        <div class="contact-thumb rev-side d-none d-lg-block">
            <img src="{{ getImage('assets/images/frontend/register_page/'. @$register_content->data_values->image, '600x840') }}" alt="register-bg">
        </div>

        <div class="container">
            <div class="row">
                <div class="col-lg-7 offset-lg-5">
                   <!--  <div class="section-header left-style">
                        <h3 class="title">{{ __($register_content->data_values->title) }}</h3>
                        <p>{{ __($register_content->data_values->description) }}</p>
                    </div> -->
                    <form action="{{ route('user.register') }}" method="POST" class="contact-form mb-30-none">
                        @csrf

                         <!-- <div class="contact-group">
                            <label for="sponsor">@lang('Sponsor ID')</label>
                            
                             <div class="input-group">                                
                               <input id="sponsor" class="col-sm-12" type="text" name="sponsor_name" value="{{ isset($_REQUEST['parentid'])?$_REQUEST['parentid']:old('sponsor_name') }}" required>
                               <div class="input-group-prepend sponsor_lock" style="display: none;">
                                    <span class="input-group-text">
                                       <i class="las la-lock" style="font-size: 45px;"></i>
                                    </span>
                                </div>
                            </div>

                            <input type="hidden" name="sponsor" id="sponsor_id">
                            <div class="col-sm-3"></div>
                            <div class="col-sm-9" style="padding-top: 10px;">
                              <p class="form-control-static getusername"></p>
                            </div>

                            <input type="hidden" class="form-control" name="parent_id" id="parent_id" value="" >
                        </div> -->
                        <!-- <div class="contact-group position">
                            <label>@lang('Position')</label>
                            <div class="input-group">
                                <select name="position" class="input-group-text" id="getParentId">
                                    <option value="">Select Position</option>
                                    <option value="L" @php if(isset($_REQUEST['pos'])){ if($_REQUEST['pos']=='L'){ echo'selected'; } } @endphp>Left</option>
                                    <option value="R" @php if(isset($_REQUEST['pos'])){ if($_REQUEST['pos']=='R'){ echo'selected'; } } @endphp>Right</option>
                                </select>
                            </div>
                        </div> -->
                       
                        <div class="row">
                            <div class="col-lg-6">
                                 <label for="firstname" class="row">@lang('First Name')</label>
                                    <input id="firstname" type="text" name="firstname" value="{{ old('firstname') }}" class="row" required>
                            </div>
                            <div class="col-lg-6">
                                <label for="lastname" class="row">@lang('Last Name')</label>
                                <input id="lastname" type="text" name="lastname" value="{{ old('lastname') }}" class="row" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-6">
                                 <label for="firstname" class="row">@lang('Username')</label>
                                    <input id="username" type="text" name="username" value="{{ old('username') }}" class="row" required>
                            </div>
                            <div class="col-lg-6">
                                <label for="lastname" class="row">@lang('Mobile')</label>
                                <input type="text" name="mobile" value="{{ old('mobile') }}" class="row">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-6">
                                <label for="firstname" class="row">@lang('Email')</label>
                                <input id="email" type="email" name="email" value="{{ old('email') }}" class="row" required>
                            </div>
                            <div class="col-lg-6">
                                <label for="lastname" class="row">@lang('Country')</label>
                                <?php 
                                    $countres=DB::table('countries')->get();
                                   // dd($countres);
                                ?>
                                <select class="form-select form-select-sm" aria-label=".form-select-sm" name="country" id="country" onchange="selectstate(this.value)">
                                    @foreach($countres as $country)
                                        <option value="{{$country->name}}" @if($country->id=='101') selected @endif>{{$country->name}}</option>
                                    @endforeach   
                                </select> 
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-6">
                                <label for="firstname" class="row">@lang('Password')</label>
                                <input id="password" type="password" class="row" name="password" required autocomplete="new-password">
                            </div>
                            <div class="col-lg-6">
                                <label for="lastname" class="row">@lang('Confirm Password')</label>
                                 <input id="password-confirm" type="password" name="password_confirmation" required autocomplete="new-password" class="row">
                            </div>
                        </div>
                        @php $captcha =   getCustomCaptcha('register captcha') @endphp
                        @if($captcha)
                        <div class="row">
                            <div class="col-lg-6">
                                <label for="firstname" class="row">@lang('Captcha')</label>
                                <input type="text" name="captcha" autocomplete="off" placeholder="@lang('Enter The Code Below')"  class="row">
                            </div>
                            <div class="col-lg-6">
                                 <label for="firstname" class="row">@lang('')</label>
                                <div class="d-flex mt-12 justify-content-end w-100 row" style="padding-top:20px">
                                @php echo  getCustomCaptcha('register captcha') @endphp
                                </div>
                            </div>
                        </div>
                        @endif
                        <!-- <div class="contact-group country-code">
                            <label>@lang('Mobile')</label>

                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">
                                        <select name="country_code">
                                            @include('partials.country_code')
                                        </select>
                                    </span>
                                </div>
                                <input type="text" name="mobile" class="form-control" value="{{ old('mobile') }}" placeholder="@lang('Your Phone Number')">
                            </div>
                        </div> -->
                       
                     <!--  <div class="contact-group Package">
                            <label>@lang('Package')</label>
                            <div class="input-group">
                                <select name="package" class="input-group-text" id="Package">
                                    @foreach($packages as $package)
                                        <option value="{{ $package->id }}" >{{ $package->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div> -->

                        <div class="contact-group loginbutton" style="margin-top: 10px;">
                            <div class="w-100 ">
                                <div class="m--10 d-flex flex-wrap align-items-center justify-content-between">
                                    <span class="account-alt">@lang('Already have an account?') <a href="{{ route('user.login') }}">@lang('Login')</a></span>

                                    <button type="submit" id="recaptcha" class="custom-button d-sm-block">@lang('Sign Up')</button>
                                </div>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection


@push('script')
@php 
   if(isset($_REQUEST['pos']) && isset($_REQUEST['parentid'])){ 
  @endphp
  <script>
   var sponsor=$('#sponsor').val();
        var token="{{csrf_token()}}";
        $.ajax({
          "type":"post",
          "url":"{{url('/')}}/getsponsor",
          "data":{"sponsor":sponsor,"_token":token},
          success:function(result){
            var result1=JSON.parse(result);
            if(result1.name=="")
            {
                $('.getusername').text("Sponsor ID is wrong");
                $('.getusername').css("color","red");
                $('#sponsor').focus();
                $('.loginbutton').css("display","none");
            }
            else
            {
                $('#sponsor_id').val(result1.sid);
                $('.getusername').text(result1.name);
                $('.getusername').css("color","green");
                $('.loginbutton').css("display","block");
            }
        }
    })
  
      $("#sponsor").attr("readonly","readonly");
        $(".sponsor_lock").css("display","block");

        var position=$('#getParentId').val();
        var sponser=$('#sponsor').val();        
        var sponsor_id=$('#sponsor_id').val();
        var token="{{csrf_token()}}";
        if(sponser=="")
        {
            iziToast['info']({
                  message:'sponsor fild is required',
                  position: "topRight"
               });
        }
        $.ajax({
          "type":"post",
          "url":"{{url('/')}}/getposition",
          "data":{"position":position,"sponsor":sponser,"_token":token},
          success:function(result){   
            $('#parent_id').val(result);
            $('.loginbutton').css("display","block");
        }
    })
  </script>
  @php
   }
  @endphp
<script>
    'use strict';

    (function($){
        @if($country_code)
        var t = $(`option[data-code={{ $country_code }}]`).attr('selected','');
        @endif

        var country = $('select[name=country_code] :selected').data('country');
        if(country){
            $('input[name=country]').val(country);
        }

        $('select[name=country_code]').on('change', function(){
            $('input[name=country]').val($('select[name=country_code] :selected').data('country'));
        });

    })(jQuery)

    $('#sponsor').change(function(){
        var sponsor=$(this).val();
        var token="{{csrf_token()}}";
        $.ajax({
          "type":"post",
          "url":"{{url('/')}}/getsponsor",
          "data":{"sponsor":sponsor,"_token":token},
          success:function(result){
            var result1=JSON.parse(result);
            if(result1.name=="")
            {
                $('.getusername').text("Sponsor ID is wrong");
                $('.getusername').css("color","red");
                $('#sponsor').focus();
                $('.loginbutton').css("display","none");
                return false;
            }
            else
            {
                $('#sponsor_id').val(result1.sid);
                $('.getusername').text(result1.name);
                $('.getusername').css("color","green");
                $('.loginbutton').css("display","block");
            }
        }
    })
    })

    $('#getParentId').change(function(){

        $("#sponsor").attr("readonly","readonly");
        $(".sponsor_lock").css("display","block");

        var position=$(this).val();
        var sponser=$('#sponsor').val();        
        var sponsor_id=$('#sponsor_id').val();
        var token="{{csrf_token()}}";
        if(sponser=="")
        {
            iziToast['info']({
                  message:'sponsor fild is required',
                  position: "topRight"
               });
            return false
        }
        $.ajax({
          "type":"post",
          "url":"{{url('/')}}/getposition",
          "data":{"position":position,"sponsor":sponser,"_token":token},
          success:function(result){           
            $('#parent_id').val(result);
            $('.loginbutton').css("display","block");
        }
    })
    })

  </script>
  
  
@endpush