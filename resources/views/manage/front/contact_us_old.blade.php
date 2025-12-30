@extends('layouts.front.app')

@section('title') | Contact Us @endsection

@section('content')


<div class="hero-section section-bg py-4">
    <div class="container">
        <ul class="breadcrumb">

            <li><a href="https://worldofsoftware.in/raalmo">Home</a></li>

            <li>Contact Us</li>

        </ul>
    </div>
</div>

<div class="contact-section padding-bottom padding-top oh position-relative">
    <div class="container">
        <div class="row justify-content-between align-items-center">
            <div class="col-lg-7">
                <div class="section-header mb-low left-style">
                    <h3 class="title">Contact With Us</h3>
                    <p>We appreciate feedback and interaction of any sort so please feel free to get in touch.</p>
                </div>
                <form method="post" class="contact-form contact_form" id="contactpage" novalidate="novalidate">
                  @csrf
                    <div class="contact-group">
                        <label for="name">Name</label>
                        <input type="text" name="fullname" id="name"  class="form-control h-50"  placeholder="Your name" required>
                    </div>
                    <div class="contact-group">
                        <label for="email">Email</label>
                        <input type="email" name="email" id="email" placeholder="Email address" class="form-control h-50" required>
                    </div>
                    <div class="contact-group">
                        <label for="subject">Phone No.</label>
                        <input type="tel" name="phone" id="phone"  placeholder="Phone No." required=""class="form-control h-50" required>
                    </div>
                    <div class="contact-group">
                        <label for="message">Message</label>
                        <textarea class="form-control h-120" name="message" id="message" cols="30" rows="9" placeholder=" Message" required="" required></textarea>
                    </div>
                    <div class="contact-group mb-0 justify-content-end">
                        <button type="submit" class="main_btn submitbtn cmn-btn h-50">
                            Send Message </button>
                    </div>
                </form>
            </div>
            <div class="col-lg-5 d-none d-lg-block">
                <div class="contact--thumb">
                    <img src="{{url('public/front_design/assets/images/frontend/contact_page/6016adfe7f1cb1612099070.png')}}"
                        alt="login-bg">
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')

<script type="text/javascript">
    $("#contactpage").submit(function (e) {
        e.preventDefault();

        $elm = $(".submitbtn");
        $elm.hide();
        $elm.after('<i class="fa fa-spinner fa-pulse fa-1x fa-fw submit-loading"></i>');
        $form = $(this);
        var formData = new FormData(this);
        $.ajax({
            type: 'POST',
            url: "{{route('send.enquiry')}}",
            data: formData,
            cache: false,
            contentType: false,
            processData: false,
            success: function (resp) {
                resp = JSON.parse(resp);
                if (resp.valid == 1){
                    // toastr['success'].message(resp)
                    // notify(resp.msg, "success");
                 
                    window.location.reload();
                    // redirect_notify(resp.msg, "Please wait a moment..", resp.url, "success");
                } else {
                    notify(resp.msg, "error");
                }
                $(".submit-loading").remove();
                $elm.show();
                return false;
            },
            error: function (xhr) {
                $(".submit-loading").remove();
                $elm.show();
                $.each(xhr.responseJSON.errors, function (key, value) {
                    if (key == 'message') {
                        $('#merror').after("<span class='error text-danger'>" + value + "</span>");
                    }
                    else {
                        $('input[name=' + key + ']').after("<span class='error text-danger'>" + value + "</span>");
                    }
                });
            },
        });
    });
</script>

@endsection