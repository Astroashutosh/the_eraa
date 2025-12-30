@php $data=\App\Models\General::find(1)   @endphp

<div class="user">
    <span class="side-sidebar-close-btn"><i class="las la-times"></i></span>
    <div class="thumb">
        <a href="{{ route('user.profile-setting') }}">
            <img src="{{ getAvatar(imagePath()['user_profile']['path'].'/'.auth()->user()->image) }}" alt="@lang('user')">
        </a>
    </div>
    <div class="content">
        <h6 class="title"><a href="{{ auth()->user()->fullname }}">{{ auth()->user()->fullname }}</a></h6>
        <h6 class="title" style="font-size:15px;"><a href="{{ auth()->user()->fullname }}">Username: {{ auth()->user()->username }}</a></h6>
        <h6 class="title" style="font-size: 14px;">Welcome Pack Voucher: {{ auth()->user()->welcome_pack_voucher_wallet }}</h6>
        @if(auth()->user()->is_dealer==1)
        <br>
        <h6 class="title btn btn-success btn-xs" style="font-size: 14px;"><i class="las la-check-circle"></i>Dealer Account</h6>
        @endif
    </div>
</div>
