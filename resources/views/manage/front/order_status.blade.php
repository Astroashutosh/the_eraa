@extends('layouts.front.app')
@section('title') | Order Placed
@endsection
@section('content')


<!-- Product Single Section Starts Here -->
<div class="category-section padding-bottom-half padding-top oh">
    <div class="container">
      
           
          <div class="row justify-content-center"><!-- start row -->         
               
                <div class="col-md-8"><!-- start col-6 data-wow-duration="1s" data-wow-delay=".6s" style="visibility: visible; animation-duration: 0.4s; animation-delay: 0.4s;"-->
                    <div class="acount_form_bg text-center wow fadeInRight" >
                        <div class="form-title pt-30">
                             @if($order->payment_status=='completed')
                                <h3 class="text-success">Thank You!</h3>
                             @else
                                <h3 class="text-success"> Thank You!</h3>
                             @endif  
                            <div class="share-btn social-profile"><!-- start profile btn --></div>
                          
                        </div>
                        <div class="row mt-5"><!-- start row -->
                            <div class="col-md-12">
                                <div class="account_form_area text-center">
                                  
                                  <div class="thankyou-page">

                                            
                                            @if($order->payment_status=='completed')
                                            
                                            <div class="_body">
                                                <div class="_box">
                                                    <h4>
                                                        Your order placed successfully.
                                                    </h4>
                                                    <br>
                                                    <p>
                                                        Your order reference number: <strong>#{{$order->order_number}}</strong>
                                                    </p>
                                                </div>
                                            </div>
                                           @else
                                           
                                            <div class="_body">
                                                <div class="_box">
                                                    <h4 >
                                                       Your order placed and waiting for confirmation.
                                                    </h4>
                                                    <br>
                                                    <p>
                                                        Your order reference number: <strong>#{{$order->order_number}}</strong>
                                                    </p>
                                                </div>
                                            </div>
                                           @endif 
                                           
                                        </div>


                                    
                                </div>                          
                            </div>
                            <div class="col-md-12">
                        <div class="account-alternative actions pt-100 pb-100 mt-20">
                                   
                            @if(Auth::check())
                                 <a  class="btn btn-success ms-2" href="{{url('home')}}">Go to your dashboard</a>
                            @endif

                            &nbsp;
                            <a  class=" btn btn-success ms-2" href="{{url('products')}}">Continue shopping</a>
                                    
                        </div> 

                              
                            </div>
                        </div><!-- end row -->                  
                    </div><!-- end account form bg -->
                </div><!-- end col-6 -->                
            </div><!-- start row --> 

            
       
    </div>
</div>
<!-- Product Single Section Ends Here -->



@endsection

    

