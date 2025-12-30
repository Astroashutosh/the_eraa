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
                   
                     <li>
                         <a href="{{url('/packages')}}">Recruitment Plan</a>
                    </li>
                     <li>
                        <a href="{{url('/products')}}">Maintenance Plan</a>
                    </li>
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
                        <a href="Tel:+ {!!cms()->mobile_no!!}"><i class="las la-phone"></i>{!!cms()->mobile_no!!}</a>
                    </li>
                    <li>
                        <a href="mailto:{!!cms()->email!!}"><i class="las la-envelope"></i>{!!cms()->email!!}</a>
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
<script src="{{asset('public/assets/basic/js/jquery-ui.min.js')}}"></script>
<script src="{{asset('public/assets/basic/js/bootstrap.min.js')}}"></script>
<script src="{{asset('public/assets/basic/ajax/libs/jquery/3.6.0/jquery.panzoom.min.js')}}"
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js" ></script>

<script src="{{asset('public/assets/basic/js/modernizr-3.6.0.min.js')}}"></script>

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
 <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>


  <script src="{{ asset('public/web_assets/sweetalert2/sweetalert2.all.min.js')  }}" ></script>
  <script src="{{ asset('public/web_assets/toastr/toastr.js')  }}" ></script>
  <script  src="{{ asset('public/includes/common.js') }}" ></script>

<!-- end eco park design js-->
<script>

     $('.select2').select2();

        'use strict';
        (function($){
            var product_id = 0;
            /*
            ==========TRIGGER NECESSARY FUNCTIONS==========
             */
            background();
            backgroundColor();
            triggerOwl();
            getCompareData();
            getCartData();
            getCartTotal();
            getWishlistData();
            getWishlistTotal();

            /* COUNTDOWN FUNCTION FOR OFFERS */
            var countDown = $(".countdown");
            $.each(countDown, function (i, v) {
                $(v).countdown({
                    date: $(v).data('countdown'),
                    offset: +6,
                    day: 'Day',
                    days: 'Days'
                })
            });


            /*
            ==========PRODUCT QUICK VIEW ON MODAL==========
             */
            $(document).on('click', '.quick-view-btn', function(){
                var modal = $('#quickView');
                 
                product_id = $(this).data('product');
                $.ajax({
                    url: "{{ route('quick-view') }}", 
                    method: "get",
                    data: {
                        id: $(this).data('product')
                        
                    },
                    success: function(response){
                        modal.find('.modal-body').html(response);
                        background();
                        backgroundColor();
                        triggerOwl();
                    }
                });
                modal.modal('show');
            });

            /*
            ==========QUANTITY BUTTONS FUNCTIONALITIES==========
            */
            $(document).on("click", ".qtybutton", function() {
                var $button = $(this);
                $button.parent().find('.qtybutton').removeClass('active')
                $button.addClass('active');
                    var oldValue = $button.parent().find("input").val();
                    if ($button.hasClass('inc')) {
                        var newVal = parseFloat(oldValue) + 1;
                    } else {
                        if (oldValue > 1) {
                            var newVal = parseFloat(oldValue) - 1;
                        } else {
                            newVal = 1;
                        }
                    }
                $button.parent().find("input").val(newVal);
            });

            /*
            ==========FUNCTIONALITIES BEFORE ADD TO CART==========
            */

            /*------VARIANT FUNCTIONALITIES-----*/
            $(document).on('click', '.attribute-btn', function(){
                var btn             = $(this);
                var ti              = btn.data('ti');
                var count_total     = btn.data('attr_count');
                var discount        = btn.data('discount');
                product_id          = btn.data('product_id');
                var attr_data_size  = btn.data('size');
                var attr_data_color = btn.data('bg');
                var attr_arr        = [];
                var base_price      = parseFloat(btn.data('base_price'));
                var extra_price     = 0;
                btn.parents('.attr-area:first').find('.attribute-btn').removeClass('active');
                btn.addClass('active');

                if(btn.data('type') == 2 || btn.data('type') == 3){
                    $.ajax({
                        url:"{{ route('product.get-image-by-variant') }}",
                        method:"GET",
                        data:{
                            'id': btn.data('id')
                        },
                        success:function(data)
                        {
                            if(!data.error){
                                btn.parents('.product-details-wrapper').find('.variant-images').html(data);
                                triggerOwl();
                            }
                        }
                    });
                }

                if($(document).find('.attribute-btn.active').length == count_total){
                    var activeAttributes = $(document).find('attribute-btn.active');
                    $(document).find('.attribute-btn.active').each(function(key, attr) {
                        extra_price += parseFloat($(attr).data('price'));
                        var id = $(attr).data('id');
                            attr_arr.push(id.toString());
                        });
                        var attr_id = JSON.stringify(attr_arr.sort());
                        var data = {
                            attr_id:attr_id,
                            product_id: product_id
                        }
                        if(ti==1){
                            $.ajax({
                                url:"{{ route('product.get-stock-by-variant') }}",
                                method:"GET",
                                data:data,
                                success:function(data)
                                {
                                    $('.stock-qty').text(`${data.quantity}`);
                                    $('.product-sku').text(`${data.sku}`);
                                    if(data.quantity>1){
                                        $('.stock-status').addClass('badge--success').removeClass('badge--danger');
                                    }else{
                                        $('.stock-status').removeClass('badge--success').addClass('badge--danger');
                                        notify('error', 'Sorry! Your requested amount of quantity isn\'t available in our stock');
                                    }
                                }
                            });
                        }
                }

                if(extra_price > 0) {
                    base_price += extra_price;
                    $('.price-data').text(base_price.toFixed(2));
                    $('.special_price').text(base_price.toFixed(2) - discount);

                }else{
                    $('.price-data').text(base_price.toFixed(2));
                    $('.special_price').text(base_price.toFixed(2) - discount);
                }

            });


            /*
            ==========FUNCTIONALITIES AFTER ADD TO CART==========
            */

            /*------ADD TO CART----- */
            $(document).on('click','.cart-add-btn',function(e){
                // alert('run');
                // var auth=$('#Auth').val();
                // alert(auth);
                // console.log(auth);
                var product_id = $(this).data('id');
                var attributes = $('.attribute-btn.active');
                var output = '';
                attributes.each(function(key, attr) {
                    output += `<input type="hidden" name="selected_attributes[]" value="${$(attr).data('id')}">`
                });
                $('.attr-data').html(output);

                var quantity   = $('input[name="quantity"]').val();
                var attributes = $("input[name='selected_attributes[]']").map(function(){return $(this).val();}).get();

                $.ajax({
                    headers: {"X-CSRF-TOKEN": "{{ csrf_token() }}",},
                    url:"{{route('add-to-cart')}}",
                    method:"POST",
                    data:{product_id:product_id, quantity:quantity,attributes:attributes },
                    success:function(response)
                    {
                        if(response.Auth==0){
                            window.location.href="{{route('login')}}";
                        }
                        if(response.success) {
                            getCartData();
                            getCartTotal();
                            notify('success', response.success);
                        }else{
                            notify('error', response);
                        }
                    }
                });

            });
            
            /*------REMOVE PRODUCTS FROM CART-----*/
            $(document).on('click', '.remove-cart' ,function (e) {
                var btn = $(this);
                var id  = btn.data('id');

                var parent      = btn.parents('.cart-row');
                var subTotal    = parseFloat($('#cartSubtotal').text());
                var thisPrice   = parseFloat(parent.find('.total_price').text());


                var url = '{{route('remove-cart-item', '')}}'+'/'+id;
                $.ajax({
                    headers: {"X-CSRF-TOKEN": "{{ csrf_token() }}"},
                    url: url,
                    method:"POST",
                    success: function(response){
                        if(response.success) {
                            notify('success', response.success);
                            parent.hide(300);

                            if(thisPrice){
                                $('#cartSubtotal').text((subTotal - thisPrice).toFixed(2));
                            }
                            getCartData();
                            getCartTotal();
                        }else{
                            notify('error', response.error);
                        }
                    }
                });
            });


            /*------REMOVE APPLIED COUPON FROM CART-----*/
            $(document).on('click', '.remove-coupon' ,function (e) {
                var btn = $(this);
                var url = '{{route('removeCoupon', '')}}';
                $.ajax({
                    headers: {"X-CSRF-TOKEN": "{{ csrf_token() }}"},
                    url: url,
                    method:"POST",
                    success: function(response){
                        if(response.success) {
                            notify('success', response.success);
                            getCartData();

                            $('.coupon-amount-total').hide('slow');
                            $('input[name=coupon_code]').val('')
                        }
                    }
                });
            });

            /*
            ==========WISHLIST FUNCTIONALITIES==========
            */

            /* ADD TO WISHLIST */
            $(document).on('click','.add-to-wish-list', function(){
                var product_id = $(this).data('id');
                var products = $(`.add-to-wish-list[data-id="${product_id}"]`);
                var data = {
                    product_id: product_id
                }
                if($(this).hasClass('active')){
                    notify('error', 'Already in the wishlist');
                }else{
                    $.ajax({
                        url: "{{ route('add-to-wishlist') }}",
                        method: "get",
                        data: data,
                        success: function(response){
                            if(response.success) {
                                getWishlistData();
                                getWishlistTotal();

                                $.each(products, function (i, v) {
                                    if(!$(v).hasClass('active')){
                                        $(v).addClass('active');
                                    }
                                });
                                notify('success', response.success);

                            }else if(response.error) {
                                notify('error', response.error);
                            }else{
                                notify('error', response);
                            }
                        }
                    });
                }
            });

            /* REMOVE FROM WISHLIST */
            $(document).on('click', '.remove-wishlist' ,function (e) {
                var id  = $(this).data('id');
                var pid = $(this).data('pid');
                var url = '{{route("removeFromWishlist", '')}}'+'/'+id;
                var page= $(this).data('page');
                var parent = $(this).parent().parent();
                $.ajax({
                    url: url,
                    method: "get",
                    success: function(response){
                        if(response.success) {
                            getWishlistData();
                            getWishlistTotal();
                            notify('success', response.success);
                        }else{
                            notify('error', response.error);
                        }
                    }
                }).done(function(){
                    if(pid){
                        var products = $(`.add-to-wish-list[data-id="${pid}"]`);
                        $.each(products, function (i, v) {
                            if($(v).hasClass('active')){
                                $(v).removeClass('active');
                            }
                        });
                    }
                    if(page == 1){

                        if(id ==0){
                            $('.cart-table-body').html(`
                                <tr>
                                    <td colspan="100%">
                                        @lang('Your wishlist is empty')
                                    </td>
                                </tr>
                            `);
                            $('.remove-all-btn').hide(300);
                        }else{
                            parent.hide(300);
                        }
                    }
                });

            });

            //ADD TO Compare
            $(document).on('click','.add-to-compare', function(){
                var product_id = $(this).data('id');
                var products = $(`.add-to-compare[data-id="${product_id}"]`);

                var data = {
                    product_id: product_id
                }

                if($(this).hasClass('active')){
                    notify('error', 'Already in the comparison list');
                }else{
                    $.ajax({
                        url: "{{ route('addToCompare') }}",
                        method: "get",
                        data: data,
                        success: function(response){
                            if(response.success) {
                                getCompareData();
                                $.each(products, function (i, v) {
                                    if(!$(v).hasClass('active')){
                                        $(v).addClass('active');
                                    }
                                });
                                notify('success', response.success);
                            }else{
                                notify('error', response.error);
                            }
                        }
                    });
                }
            });


        })(jQuery)
        function getCompareData() {
            $.ajax({
            url: "{{ route('get-compare-data') }}",
                method: "get",
                success: function(response){
                    $('.compare-count').text(response.total);
                }
            });
        }

        function getWishlistData(){
            $.ajax({
                url: "{{ route('get-wishlist-data') }}",
                method: "get",
                success: function(response){
                    $('.wish-products').html(response);
                }
            });
        }

        function getWishlistTotal(){
            $.ajax({
                url: "{{ route('get-wishlist-total') }}",
                method: "get",
                success: function(response){
                    $('.wishlist-count').text(response);
                }
            });
        }

        function getCartTotal(){
            $.ajax({
                url: "{{ route('get-cart-total') }}",
                method: "get",
                success: function(response){
                    $('.cart-count').text(response);
                }
            });
        }

        function getCartData(){
            $.ajax({
                url: "{{ route('get-cart-data') }}",
                method: "get",
                success: function(response){
                    $('.cart--products').html(response);
                }
            });
        }

        function backgroundColor() {
            var customBg2=$('.product-single-color');
            customBg2.css('background', function () {
                var bg = ('#'+$(this).data('bg'));
                return bg;
            });
        }

        function background() {
            var img=$('.bg_img');
            img.css('background-image', function () {
            var bg = ('url(' + $(this).data('background') + ')');
            return bg;
            });
        };


        function submitUserForm() {
            var response = grecaptcha.getResponse();
            if (response.length == 0) {
                document.getElementById('g-recaptcha-error').innerHTML = '<span style="color:red;">@lang("Captcha field is required.")</span>';
                return false;
            }
            return true;
        }
        function verifyCaptcha() {
            document.getElementById('g-recaptcha-error').innerHTML = '';
        }
        
        /*
            ==========PRODUCT SEARCH FILTER==========
        */
        $(document).on('keyup', '#search_key', function(){
            var search_val = $(this).val();
            var category_val = $('#category_id').val();
            //alert(category_val);
            $.ajax({
                headers: {"X-CSRF-TOKEN": "{{ csrf_token() }}"},
                url: "{{route('product.search.ajax')}}",
                method: "POST",
                data: {
                    search_key: search_val, category_id : category_val
                },
                success: function(result){
                        $('.ajax-preloader').addClass('d-none');
                        $('.page-main-content').html(result);

                    }
                }).done(function() {
                    setTimeout(function(){
                        $("#overlay, #overlay2").fadeOut(300);
                    },500);
                });
        });

    </script>
     @stack('script-lib')
        @include($activeTemplate.'partials.notify')
    @stack('script')
@yield('scripts')
</body>

</html>