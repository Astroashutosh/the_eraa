<!-- Footer Section Starts Here -->

<footer class="" style="background-color:#086E3A;border:1px solid #086E3A">
    <div class="container">

        <div class="footer-bottom">
            <div class="footer-widget widget-about">
                <div class="logo">
                    <a href="">
                        <img class="w-50" src="{{asset('public/uploads/logo/'.$general->logo)}}" alt="logo">
                    </a>
                </div>
                <ul class="social-icons">
                    <li>
                        <a href="{{general()->telegram_link}}" class="bg-dark">
                            <i class="fab fa-telegram-plane"></i> </a>
                    </li>
                    <li>
                        <a href="{{general()->linkedin_link}}" class="bg-dark">
                            <i class="fab fa-linkedin-in"></i> </a>
                    </li>
                    <li>
                        <a href="{{general()->instagram_link}}" class="bg-dark">
                            <i class="fab fa-instagram"></i> </a>
                    </li>
                    <li>
                        <a href="{{general()->twitter_link}}" class="bg-dark">
                            <i class="fab fa-twitter"></i> </a>
                    </li>
                    <li>
                        <a href="{{general()->facebook_link}}" class="bg-dark">
                            <i class="fab fa-facebook-f"></i> </a>
                    </li>
                </ul>

            </div>
            <div class="footer-widget widget-link">
                <h5 class="title">Pages</h5>
                <ul>
                    <li><a href="{{url('return_exchange')}}">Returns and Exchanges</a></li>
                    <li><a href="{{url('shipping_delivery')}}">Shipping and Delivery</a></li>
                    <li><a href="{{url('terms-and-conditions')}}">Terms and Conditions</a></li>
                    <li><a href="{{url('privacy-policy')}}">Privacy and Policies</a></li>
                </ul>
            </div>
            <div class="footer-widget widget-link">
                <h5 class="title">Useful link</h5>
                <ul>
                    <li><a href="{{route('about-us')}}">About Us</a></li>
                    <li><a href="{{url('product_details')}}">Products</a></li>
                    <li><a href="{{url('contact-us')}}">Contact Us</a></li>
                    <li><a href="{{route('faqs')}}">FAQ</a></li>
                </ul>
            </div>

            <div class="footer-widget widget-link widget-contact">
                <h5 class="title">Contact Us</h5> 
                <ul>
                    <li>
                        <i class="las la-map-marker"></i>
                       {!!cms()->address!!}
                    </li>
                    <li>
                        <a href="Tel:+ (001) 001 001"><i class="las la-phone"></i>{!!cms()->mobile_no!!}</a>
                    </li>
                    <li>
                        <a href="mailto:info@.com"><i class="las la-envelope"></i>{!!cms()->email!!}</a>
                    </li>


                </ul>
            </div>

        </div>
        <div class="footer-copyright">
            <div class="copyright-area  flex-wrap align-items-center justify-content-between">
                <p style="text-align:center;">Copyright © - {!!general()->web_title!!} - All rights reserved.</p>

            </div>
        </div>
    </div>
</footer>
<!-- Footer Section Ends Here -->


<div class="modal fade" id="quickView">
    <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
        <div class="modal-content">
            <button type="button" class="close modal-close-btn" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            <div class="modal-body">
                <div class="ajax-loader-wrapper d-flex align-items-center justify-content-center">
                    <div class="spinner-border" role="status">
                        <span class="sr-only">Loading...</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{--
<!-- front design js  -->
<script src="{{asset('public/front_design/assets/basic/js/jquery-3.3.1.min.js')}}"></script>
<script src="{{asset('public/front_design/assets/basic/js/modernizr-3.6.0.min.js')}}"></script>
<script src="{{asset('public/front_design/assets/basic/js/jquery-ui.min.js')}}"></script>
<script src="{{asset('public/front_design/assets/basic/js/bootstrap.min.js')}}"></script>
<script src="{{asset('public/front_design/assets/basic/js/isotope.pkgd.min.js')}}"></script>
<script src="{{asset('public/front_design/assets/basic/js/magnific-popup.min.js')}}"></script>
<script src="{{asset('public/front_design/assets/basic/js/owl.min.js')}}"></script>
<script src="{{asset('public/front_design/assets/basic/js/countdown.min.js')}}"></script>
<script src="{{asset('public/front_design/assets/basic/js/wow.min.js')}}"></script>
<script src="{{asset('public/front_design/assets/basic/js/viewport.jquery.js')}}"></script>
<script src="{{asset('public/front_design/assets/basic/js/zoomsl.min.js')}}"></script>
<script src="{{asset('public/front_design/assets/basic/js/nice-select.js')}}"></script>
<script src="{{asset('public/front_design/assets/basic/js/main.js')}}"></script>
<script src="{{asset('public/front_design/assets/basic/js/dev.js')}}"></script>
--}}

<!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
   -->
<!-- end front design js  -->

<!-- start here eco park design js -->
<script src="{{asset('public/assets/basic/ajax/libs/jquery/3.6.0/jquery.min.js')}}"></script>
<script src="{{asset('public/assets/basic/ajax/libs/jquery/3.6.0/jquery.panzoom.min.js')}}"
    integrity="sha512-Qa/wLxf5ZtzGUcPBlaRGJhvXe2vDq2LwnXMVdyFdETpI7RnPT6du7XEP2qA4/ZOPywzUdF6eBoq7A7wz9X+5jg=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>


<script src="{{asset('public/assets/basic/admin/tree/treeview.js')}}"></script>
<script src="{{asset('public/assets/basic/js/modernizr-3.6.0.min.js')}}"></script>
<script src="{{asset('public/assets/basic/js/jquery-ui.min.js')}}"></script>
<script src="{{asset('public/assets/basic/js/bootstrap.min.js')}}"></script>
<script src="{{asset('public/assets/basic/js/isotope.pkgd.min.js')}}"></script>
<script src="{{asset('public/assets/basic/js/magnific-popup.min.js')}}"></script>
<script src="{{asset('public/assets/basic/js/owl.min.js')}}"></script>
<script src="{{asset('public/assets/basic/js/countdown.min.js')}}"></script>
<script src="{{asset('public/assets/basic/js/wow.min.js')}}"></script>
<script src="{{asset('public/assets/basic/js/viewport.jquery.js')}}"></script>
<script src="{{asset('public/assets/basic/js/zoomsl.min.js')}}"></script>
<script src="{{asset('public/assets/basic/js/nice-select.js')}}"></script>
<script src="{{asset('public/assets/basic/js/main.js')}}"></script>
<script src="{{asset('public/assets/basic/js/dev.js')}}"></script> 

<!-- end eco park design js-->
<script>
     $(document).on('click', '.quick-view-btn', function () {
                var modal = $('#quickView');
                product_id = $(this).data('product');
                $.ajax({
                    url: "{{ url('/') }}/quick-view",
                    method: "get",
                    data: {
                        id: $(this).data('product')
                    },
                    success: function (response) {
                        modal.find('.modal-body').html(response);
                        background();
                        backgroundColor();
                        triggerOwl();
                    }
                });
                modal.modal('show');
            });
</script>
@yield('scripts')
</body>

</html>