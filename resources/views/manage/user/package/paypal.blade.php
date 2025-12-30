
<style>
    body
      {
          font-family:'Montserrat', sans-serif !important;
      }
      h1, h2, h3, h4, h5, h6, p, span, a
      {
         font-family:'Montserrat', sans-serif !important; 
      }
      button, input, optgroup, select, textarea
      {
        font-family:'Montserrat', sans-serif !important;  
      }


    .overlay{
        display: none;
        position: fixed;
        width: 100%;
        height: 100%;
        top: 0;
        left: 0;
        z-index: 999;
        background: rgba(255,255,255,0.8) url("{{ asset('public/loader.gif') }}") center no-repeat;
    }
   
    /* Turn off scrollbar when body element has the loading class */
  .loading{
       
        overflow: hidden;   
    }
    /* Make spinner image visible when body element has the loading class */
    .loading .overlay{
        display: block;
    }

 body.loader{
        background: #fff!important;
    }
.loader {
  position: fixed;
        width: 100%;
        height: 100%;
        top: 0;
        left: 0;
        z-index: 999;
        background: rgba(255,255,255,0.8) url("{{ asset('public/loader.gif') }}") center no-repeat;
}

/* Safari */
@-webkit-keyframes spin {
  0% { -webkit-transform: rotate(0deg); }
  100% { -webkit-transform: rotate(360deg); }
}

@keyframes spin {
  0% { transform: rotate(0deg); }
  100% { transform: rotate(360deg); }
}




</style>
     <body>
         <div class="loader" style="display:none"></div>
        <div class="panel panel-default">           
            <div class="panel-body">
                <div class="row">
                <div class="col-md-8 col-md-offset-2">
                   <!--     <form action="https://www.paypal.com/cgi-bin/webscr" method="post" id="myform">  -->
                        <form action="https://www.sandbox.paypal.com/cgi-bin/webscr" method="post" id="myform">
                        <input type="hidden" name="cmd" value="_xclick" />
                        <input type="hidden" name="business" value="{{$sendto}}" />
                        <input type="hidden" name="cbt" value="{{general()->web_title}}" />
                        <input type="hidden" name="currency_code" value="USD" />
                        <input type="hidden" name="quantity" value="1" />
                        <input type="hidden" name="item_name" value="{{$package_name}}" />
                        <input type="hidden" name="custom" value="{{$track_id}}" />
                        <input type="hidden" name="amount"  value="{{$amount}}" />
                        <input type="hidden" name="return" value="{{route('paypal.success')}}"/>
                        <input type="hidden" name="cancel_return" value="{{route('paypal.cancel')}}" />
                        <input type="hidden" name="notify_url" value="{{route('ipn.paypal')}}" />

                    </form>
                </div>
            </div>
         

            </div>
        </div>
    </body>



 <script src="{!! asset('public/admin_assets/assets/plugins/jquery/dist/jquery.min.js') !!}"></script>
 <script>
                document.getElementById("myform").submit();
                 $(".loader").show();
            </script>
