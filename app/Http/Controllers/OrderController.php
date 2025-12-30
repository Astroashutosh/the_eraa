<?php

namespace App\Http\Controllers;

use App\AppliedCoupon;
use App\AssignProductAttribute;
use App\Models\EStore\Order;
use Auth;
use App\Models\EStore\Cart;
use App\Models\EStore\Coupon;
use App\Models\Deposit;
use App\Models\EStore\GeneralSetting;
use App\Models\EStore\OrderDetail;
use App\Models\EStore\ProductStock;
use App\Models\EStore\ShippingMethod;
use App\Models\EStore\StockLog;
use App\Models\Transpin;
use App\Models\Transaction;
use App\Models\LendingLog;
use App\Models\UserWallet;
use App\Models\Package;
use App\Models\Rank;
use App\Models\Guest;

use App\Models\UserPersonalDetail;
use App\Models\MemberExtra;
use App\Models\EStore\Product;

use App\Models\User;
use Illuminate\Http\Request;
use Ixudra\Curl\Facades\Curl;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Carbon\Carbon;

use App\Models\RegisterPayment;

use RazerMerchantServices\Payment;


class OrderController extends Controller
{
    public function orders($type)
    {
        $page_title = ucfirst($type).' Orders';
        $empty_message = 'No order yet';

        switch ($type) {
            case "incomplete-payment"   : $p_status = 0; break;
            case "processing"           : $status   = [1] ; break;
            case "dispatched"           : $status   = [2] ; break;
            case "completed"            : $status   = [3]; break;
            case "canceled"             : $status   = [4]; break;
            case "pending"              : $status   = [0]; break;
            case "all"                  : $orders   = Order::where('user_id', auth()->user()->id)->where('payment_status','!=' ,0)->latest()->paginate(getPaginate()); break;
            default                     : abort(403, 'Unauthorized action.');
        }


        if(isset($p_status)){
            $orders = Order::where('user_id', auth()->user()->id)->where('payment_status', 0)->latest()->paginate(getPaginate());
        }
        if(isset($status)){
            $orders = Order::where('user_id', auth()->user()->id)->whereIn('status', $status)->whereIn('payment_status', [1,2])->paginate(getPaginate());
        }

        return view(activeTemplate() . 'user.orders.index', compact('page_title', 'orders', 'empty_message', 'type'));
    }
    
    public function dealer_orders($type)
    {
        $page_title = ucfirst($type).' Dealer Orders';
        $empty_message = 'No order yet';

        switch ($type) {
            case "incomplete-payment"   : $p_status = 0; break;
            case "processing"           : $status   = [1] ; break;
            case "dispatched"           : $status   = [2] ; break;
            case "completed"            : $status   = [3]; break;
            case "canceled"             : $status   = [4]; break;
            case "pending"              : $status   = [0]; break;
            case "all"                  : $orders   = Order::where('dealer', auth()->user()->id)->where('payment_status','!=' ,0)->latest()->paginate(getPaginate()); break;
            default                     : abort(403, 'Unauthorized action.');
        }


        if(isset($p_status)){
            $orders = Order::where('dealer', auth()->user()->id)->where('payment_status', 0)->latest()->paginate(getPaginate());
        }
        if(isset($status)){
            $orders = Order::where('dealer', auth()->user()->id)->whereIn('status', $status)->whereIn('payment_status', [1,2])->paginate(getPaginate());
        }

        //dd($orders);
        return view(activeTemplate() . 'user.orders.dealer_orders', compact('page_title', 'orders', 'empty_message', 'type'));
    }

    public function dealer_orderDetails($order_number)
    {
        $page_title = 'Order Details';
        $order = Order::where('order_number', $order_number)->where('dealer', auth()->user()->id)->with('deposit', 'orderDetail', 'appliedCoupon')->first();

        return view(activeTemplate() . 'user.orders.details', compact('order','page_title'));
    }
    
    public function orderDetails($order_number)
    {
        $page_title = 'Order Details';
        $order = Order::where('order_number', $order_number)->where('user_id', auth()->user()->id)->with('deposit', 'orderDetail', 'appliedCoupon')->first();

        return view(activeTemplate() . 'user.orders.details', compact('order','page_title'));
    }

    public function confirmOrderOldd(Request $request, $type)
    {
         if(!auth()->check())
      {

         $request->validate([  
            'first_name' => 'required|max:50',           
            'sponsor_id' => 'required|max:10',
            'position' => 'required',
            'country' => 'required',
            'mobile' => 'required|numeric|min:11',  
            'email' => 'string|email|max:50',
            'password' => 'required|string|min:6|max:16|confirmed',
           // 'agree_terms'=>'required',
            'shipping_method'   => 'required|integer',
            'address'           => 'required|max:250',
            'city'              => 'required|max:50',
            'state'             => 'required|max:50',
            'zip'               => 'required|max:50',
            'country'           => 'required|max:50'
         ],[
             'sponsor_id.required'=>"Sponsor Id could not be empty",
             'sponsor_id.max'=>"Sponsor Id is not a valid format",
             'first_name.required'=>"Please enter your first name",
             'first_name.regex'=>"First Name is not a  valid format", 
             'position.required'=>"Please select your stream position",
             'country.required'=>"Please select country ",
             'mobile.required'=>"Phone no. is required",
             'mobile.numeric'=>"Phone no. is not a valid format",
             'email.required'=>"Email is required",
             'email.email'=>"Invalid Email",
            //'agree_terms.required'=>"Please accept terms and conditions",
              
          ]);




            $user0=User::where(['username'=>$request->sponsor_id])->first();
            $exitEmail=User::where(['email'=>$request->email])->count();
            $exitPhone=User::where(['phone_no'=>$request->mobile])->count();
            if(empty($user0))
              { 
                 $msg='Invalid Sponsor Id';
                 $notify[]=['error',$msg];
                 return back()->withNotify($notify);
              }
              elseif(isset($request->email) && $exitEmail>0)
              {                
                 $msg='Email Id already exist'; 
                 $notify[]=['error',$msg];
                 return back()->withNotify($notify);               
              }
              elseif($exitPhone>0)
              {                
                 $msg='Phone no. already exist'; 
                 $notify[]=['error',$msg];
                 return back()->withNotify($notify);               
              }else{

                  

                 $data=$request->all(); 
                 $sms_code = substr(time(), 4);
                 $email_code = substr(rand(),0,6);
                 $ref_id=1;
                 if(isset($data['sponsor_id']) && !empty($data['sponsor_id']))
                 {
                   $usp=User::where('username',$data['sponsor_id'])->first();
                   $ref_id=$usp->id;
                 }
        
                 $sponsor_id=$ref_id;
                 $pass=$data['password'];
                 $poss = $data['position'];
        
                /* if(isset($data['parent_id']) && !empty($data['parent_id']))
                   {
                       $parent_id = $data['parent_id'];
                    }else{
                       $parent_id =  getLastChildOfLR($sponsor_id,$poss);
                    }*/
                $parent_id =  getLastChildOfLR($sponsor_id,$poss);
                $user= User::create([
                  'username' => generate_username(),
                  'first_name' => $data['first_name'],        
                  'last_name' => $data['last_name'],        
                  'referral_id' => $ref_id,
                  'parent_id' => $parent_id,
                  'position' => $data['position'],
                  'email' => $data['email'], 
                  'phone_no' => $data['mobile'],
                  'country' => $data['country'], 
                  'password' => Hash::make($pass),
                  'address'=>json_encode([
                        'address' => $data['address'],
                        'state' => $data['state'],
                        'zip' => $data['zip'],
                        'country' => isset($data['country']) ? $data['country'] : null,
                        'country_code' =>  '',
                        'city' => $data['city']
                    ]),
                  'email_verified'=>0,
                  'status'=>1,
                  'smsv'=>1,
                  'email_code'=>$email_code,
                  'sms_code'=>$sms_code,
                  'email_verification_token' => Str::random(32),
                  'ip' => myip(),
                ]);  

                if($user) 
                { 
                UserWallet::create(['user_id' => $user['id'] ]);
                UserPersonalDetail::create(['user_id' => $user['id'],'country' => $data['country'],'pincode'=>$data['zip'],'address'=>$data['address'],'city'=>$data['city'],'state'=>$data['state']]);
                MemberExtra::create(['user_id' => $user['id'],'parent_id' => $user['parent_id'],'position' => $data['position']]); 
                updateMemberBelow($user['id'],'Paid'); 
                update_team_size($user['referral_id']);
                updatePair($user->id);
                $mypassword= $pass;

                $message ='<p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; Margin-bottom: 15px;color:green;">Our warmest congratulations on your new account opening! This only shows that you have grown your business well. I pray for your prosperous.</p>';
                    $message .='<p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; Margin-bottom: 15px;">You have taken this path knowing that you can do it. Good luck with your new business. I wish you all the success and fulfillment towards your goal.</p>';
                    $message .='<p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; Margin-bottom: 15px;">Your email  :'.$user['email'].' </p>';
                    $message .='<p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; Margin-bottom: 15px;">Your User ID  :'.$user['username'].' </p>';
                    $message .='<p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; Margin-bottom: 15px;">Your password  :'.$mypassword.' </p>';
                     $message .='<p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; Margin-bottom: 15px; color:red;">Remember, never share your password with otherone. </p>';
                   send_email($user['email'], 'Account Created Successfully', $user['first_name'].' '.$user['last_name'], $message); 
                  
                  

                    $shipping_address= [
                    'first_name' => $request->first_name,
                    'last_name'  => $request->last_name,
                    'mobile'    => $request->mobile,
                    'country'   => $request->country,
                    'city'      => $request->city,
                    'state'     => $request->state,
                    'zip'       => $request->zip,
                    'address'   => $request->address,
                  ];  

                /**********************store order**********************/
                 $carts_data = Cart::where('session_id', session('session_id'))->orWhere('user_id', auth()->user()->id??null)->with(['product' => function($q){
                            return $q->whereHas('categories')->whereHas('brand');
                        }, 'product.categories'])->get();
                    $coupon_amount  = 0;
                    $coupon_code    = null;
                    $cart_total     = 0;
                    $total_pv = 0;
                    $product_categories = [];

                    foreach ($carts_data as $cart) {
                        $product_categories[] = $cart->product->categories->pluck('id')->toArray();
                        if($cart->product->offer){
                            $offer_amount       = calculateDiscount($cart->product->offer->activeOffer->amount, $cart->product->offer->activeOffer->discount_type, $cart->product->base_price);
                        }else{
                            $offer_amount       = 0;
                        }

                        if($cart->attributes != null){
                            $attr_item                   = productAttributesDetails($cart->attributes);
                            $attr_item['offer_amount'] = $offer_amount;
                            $sub_total                   = (($cart->product->base_price + $attr_item['extra_price']) - $offer_amount) * $cart->quantity;
                            unset($attr_item['extra_price']);
                        }else{
                            $details['variants']        = null;
                            $details['offer_amount']    = $offer_amount;
                            $sub_total                  = ($cart->product->base_price  - $offer_amount) * $cart->quantity;
                        }
                        $cart_total += $sub_total;
                        $total_pv += $cart->product->pv*$cart->quantity;
                    }


         if(session('coupon')){
            $coupon = Coupon::where('coupon_code', session('coupon')['code'])->with('categories')->first();

            // Check Minimum Subtotal
            if($cart_total < $coupon->minimum_spend){
                return response()->json(['error' => "Sorry your have to order minmum amount of $coupon->minimum_spend $general->cur_text"]);
            }

            // Check Maximum Subtotal
            if($coupon->maximum_spend !=null && $cart_total > $coupon->maximum_spend){
                return response()->json(['error' => "Sorry your have to order maximum amount of $coupon->maximum_spend $general->cur_text"]);
            }

            //Check Limit Per Coupon
            if($coupon->appliedCoupons->count() >= $coupon->usage_limit_per_coupon){
                return response()->json(['error' => "Sorry your Coupon has exceeded the maximum Limit For Usage"]);
            }

            //Check Limit Per User
            if($coupon->appliedCoupons->where('user_id', auth()->id())->count() >= $coupon->usage_limit_per_user){
                return response()->json(['error' => "Sorry you have already reached the maximum usage limit for this coupon"]);
            }

            $product_categories = array_unique(array_flatten($product_categories));
            if($coupon){
                $coupon_categories = $coupon->categories->pluck('id')->toArray();
                $coupon_products = $coupon->products->pluck('id')->toArray();

                $cart_products = $carts_data->pluck('product_id')->unique()->toArray();

                if(empty(array_intersect($coupon_products, $cart_products))){
                    if(empty(array_intersect($product_categories, $coupon_categories))){
                        $notify[]=['error', 'The coupon is not available for some products on your cart.'];
                        return redirect()->back()->withNotify($notify);
                    }
                }

                if($coupon->discount_type == 1){
                    $coupon_amount = $coupon->coupon_amount;
                }else{
                    $coupon_amount = $cart_total * $coupon->coupon_amount / 100;
                }
                $coupon_code    = $coupon->coupon_code;
            }
        }





        $shipping_data  = ShippingMethod::find($request->shipping_method);
        if(isset($request->welcome_pack_voucher_amount) && $request->welcome_pack_voucher_amount>0){ 
            $welcome_pack_voucher_amount=$request->welcome_pack_voucher_amount;
         }else{
          $welcome_pack_voucher_amount=0;
         }
        $order = new Order;
        $order->order_number        = getTrx();
        $order->user_id             = $user->id;
        $order->shipping_address    = json_encode($shipping_address);
        $order->shipping_method_id  = $request->shipping_method;
      //  $order->dealer  = $request->dealer;
        $order->shipping_charge     = $shipping_data->charge;
         $order->transaction_no     = rand();;
        $order->order_type          = $type;
        //$order->pin              = $pin;
        $order->welcome_pack_voucher_amount  = $welcome_pack_voucher_amount;
        $order->payment_status      = 2;
        $order->amount              =$cart_total;        
        $order->total_pv            =$total_pv;

         //   $file = $request->hasFile('screenshot');
         // if($request->hasFile('screenshot'))
         //      {
         //        $screenshot = 'screenshot_'.time().'.'.$request->screenshot->extension();
         //        $request->screenshot->move(public_path('uploads/payment'), $screenshot);
         //        $order->screenshot =$screenshot;
         //    }

        $order->save();

        $order1=Order::where('id',$order->id)->first();

         foreach ($carts_data as $cd) {
            $pid    = $cd->product_id;
            $attr   = $cd->attributes;
            $attr   = $cd->attributes?json_encode($cd->attributes):null;

            if($cd->product->track_inventory){
                $stock  = ProductStock::where('product_id', $pid)->where('attributes', $attr)->first();
                if($stock){
                    $stock->quantity   -= $cd->quantity;
                    $stock->save();
                    $log = new StockLog();
                    $log->stock_id  = $stock->id;
                    $log->order_id  = $order1->id;
                    $log->quantity  = $cd->quantity;
                    $log->type      = 2;
                    $log->save();
                }
            }
        }

         
        
      
        $details = [];

        foreach($carts_data as $cart){

            $gstt=Product::where('id',$cart->product_id)->first();
            $od = new OrderDetail();

            $od->order_id       = $order1->id;
            $od->product_id     = $cart->product_id;
            $od->gst     =  $gstt->gst;
            $od->quantity       = $cart->quantity;
            $od->base_price     = $cart->product->base_price;
            $od->pv                  = $gstt->pv;
            $od->total_pv            = $gstt->pv*$cart->quantity;
            if($cart->product->offer){
                $offer_amount       = calculateDiscount($cart->product->offer->activeOffer->amount, $cart->product->offer->activeOffer->discount_type, $cart->product->base_price);
            }else $offer_amount = 0;


            if($cart->attributes != null){
                $attr_item                   = productAttributesDetails($cart->attributes);
                $attr_item['offer_amount'] = $offer_amount;
                $sub_total                   = (($cart->product->base_price + $attr_item['extra_price']) - $offer_amount) * $cart->quantity;
                $od->total_price             = $sub_total;
                unset($attr_item['extra_price']);
                $od->details                 = json_encode($attr_item);
            }else{
                $details['variants']        = null;
                $details['offer_amount']    = $offer_amount;
                $sub_total                  = ($cart->product->base_price  - $offer_amount) * $cart->quantity;
                $od->total_price            = $sub_total;
                $od->details                = json_encode($details);
            }

             
            $od->save();
        }

        $order1->total_amount =  getAmount($cart_total - $coupon_amount + $shipping_data->charge);
        $order1->save();

         session()->put('order_number', $order1->order_number);

        if($coupon_code != null){
            $applied_coupon = new AppliedCoupon();
            $applied_coupon->user_id    = $user->id;
            $applied_coupon->coupon_id  = $coupon->id;
            $applied_coupon->order_id   = $order->id;
            $applied_coupon->amount     = $coupon_amount;
            $applied_coupon->save();
        }

        //Remove coupon from session
        if(session('coupon')){
            session()->forget('coupon');
        }

        $carts_data = Cart::where('session_id', session('session_id'))->orWhere('user_id', auth()->user()->id??null)->get();

            foreach($carts_data as $cart){
                $cart->delete();
            }
            
            //$user = User::where('id', auth()->user()->id)->first();

            // send_email($user, 'ORDER_ON_PROCESSING_CONFIRMATION', [
            //     'site_name' => $general->sitename,
            //     'order_id' => $order->order_number
            // ]);
            $name =  $user->username;
            $amount = $request->amount;
            // if(!empty($user->parent_id))
            // {    
            //  update_team_business($user->parent_id,$amount); 
            // }
            // $user->self_business=$user->self_business+$amount;
            // $user->total_pack_pv=$user->total_pack_pv+$user->self_business+$user->team_business;
            // $user->save();  

          
             //$this->guard()->login($user,1);
             Auth()->login($user); 
             $notify[] = ['success', 'Your order has submitted successfully please wait for a confirmation email'];
             return redirect()->route('order')->withNotify($notify);

            /******************************close store order**********************************/




              }





            }








       
      }
    }



    public function confirmOrder(Request $request, $type)
    {


        $general = GeneralSetting::first();
        $shipping_methods = ShippingMethod::where('status', 1)->get();
        $shipping_charge=$shipping_methods[0]->charge;

        if(isset($request->payment)){
            if($request->payment !=1){
                abort(403, 'Unauthorized action.');
            }
        }else{
          
            //dd($request);
            if(!$general->cod){
            $notify[]=['error','Cash on delivery is not available now'];
            return back()->withNotify($notify);
            if($request->cash_on_delivery != 1){
                abort(403, 'Unauthorized action.');
            }
            }
        }
 
        /*
        type 1 (order for user)
        type 2 (order as Gift)
        */

     
         // already registered users
       
        $request->validate([
            //'dealer'   => 'required|integer',
            'payment_method'            => 'required',
            'shipping_method'           => 'required|integer',
            'billing_first_name'        => 'required|max:50',
            'billing_mobile'            => 'required|max:50',
            'billing_email'             => 'required|max:90',
            'billing_address'           => 'required|max:300',
            'billing_city'              => 'required|max:50',
            'billing_state'             => 'required|max:50',
            'billing_zip'               => 'required|max:50',
            'billing_country'           => 'required|max:50'
        ]);
       
      $payment_method=$request->payment_method; 
      
      $pin_no=$request->transaction_pin;     
      $user=User::where(['id'=>auth()->user()->id])->first();   
      $profile=UserPersonalDetail::where(['user_id'=>auth()->user()->id])->first();
      $user_wallet=UserWallet::where('user_id',auth()->user()->id)->first();

     
         $shipping_address= [
                    'first_name' => $user->first_name,
                    'last_name'  => $user->last_name,
                    'email'      => $user->email,
                    'mobile'    => $user->phone_no,
                    'country'   => $profile->country,
                    'city'      => $profile->city,
                    'state'     => $profile->state,
                    'zip'       => $profile->pincode,
                    'address'   => $profile->address,
                  ]; 

            $billing_address= [
                    'first_name' => $request->billing_first_name,
                    'last_name'  => $request->billing_last_name,
                    'email'     => $request->billing_email,
                    'mobile'    => $request->billing_mobile,
                    'country'   => $request->billing_country,
                    'city'      => $request->billing_city,
                    'state'     => $request->billing_state,
                    'zip'       => $request->billing_zip,
                    'address'   => $request->billing_address,
                  ]; 


       
        $carts_data = Cart::where('session_id', session('session_id'))->orWhere('user_id', auth()->user()->id??null)->with(['product' => function($q){
            return $q->whereHas('categories')->whereHas('brand');
        }, 'product.categories'])->get();
        

        $coupon_amount  = 0;
        $coupon_code    = null;
        $cart_total     = 0;
        $total_pv = 0;
        $product_categories = [];

        foreach ($carts_data as $cart) {
            $product_categories[] = $cart->product->categories->pluck('id')->toArray();
            if($cart->product->offer){
                $offer_amount       = calculateDiscount($cart->product->offer->activeOffer->amount, $cart->product->offer->activeOffer->discount_type, $cart->product->base_price);
            }else{
                $offer_amount       = 0;
            }

            if($cart->attributes != null){
                $attr_item                   = productAttributesDetails($cart->attributes);
                $attr_item['offer_amount'] = $offer_amount;
                $sub_total                   = (($cart->product->base_price + $attr_item['extra_price']) - $offer_amount) * $cart->quantity;
                unset($attr_item['extra_price']);
            }else{
                $details['variants']        = null;
                $details['offer_amount']    = $offer_amount;
                $sub_total                  = ($cart->product->base_price  - $offer_amount) * $cart->quantity;
            }
            $cart_total += $sub_total;
            $total_pv += $cart->product->pv*$cart->quantity;
        }

         $cart_total+=$shipping_charge;

     

       if(session('coupon')){
            $coupon = Coupon::where('coupon_code', session('coupon')['code'])->with('categories')->first();

            // Check Minimum Subtotal
            if($cart_total < $coupon->minimum_spend){
                return response()->json(['error' => "Sorry your have to order minmum amount of $coupon->minimum_spend $general->cur_text"]);
            }

            // Check Maximum Subtotal
            if($coupon->maximum_spend !=null && $cart_total > $coupon->maximum_spend){
                return response()->json(['error' => "Sorry your have to order maximum amount of $coupon->maximum_spend $general->cur_text"]);
            }

            //Check Limit Per Coupon
            if($coupon->appliedCoupons->count() >= $coupon->usage_limit_per_coupon){
                return response()->json(['error' => "Sorry your Coupon has exceeded the maximum Limit For Usage"]);
            }

            //Check Limit Per User
            if($coupon->appliedCoupons->where('user_id', auth()->id())->count() >= $coupon->usage_limit_per_user){
                return response()->json(['error' => "Sorry you have already reached the maximum usage limit for this coupon"]);
            }

            $product_categories = array_unique(array_flatten($product_categories));
            if($coupon){
                $coupon_categories = $coupon->categories->pluck('id')->toArray();
                $coupon_products = $coupon->products->pluck('id')->toArray();

                $cart_products = $carts_data->pluck('product_id')->unique()->toArray();

                if(empty(array_intersect($coupon_products, $cart_products))){
                    if(empty(array_intersect($product_categories, $coupon_categories))){
                        $notify[]=['error', 'The coupon is not available for some products on your cart.'];
                        return redirect()->back()->withNotify($notify);
                    }
                }

                if($coupon->discount_type == 1){
                    $coupon_amount = $coupon->coupon_amount;
                }else{
                    $coupon_amount = $cart_total * $coupon->coupon_amount / 100;
                }
                $coupon_code    = $coupon->coupon_code;
            }
        }

       
    /*******************************************/
    
            if($payment_method ==2) {

                
                $product_id=[];
                $quantity=[];
                $base_price=[];
                // foreach ($cart as $carts)
                // {
                //     $product=Product::where('id',$carts->product_id)->first();
                //     $productmrp=getPriceValue($state,$product->mrp,$product->mrpss)['price'];
                    
                // }
                

                $pdetails = [];

                    foreach($carts_data as $cart){

                        $gstt=Product::where('id',$cart->product_id)->first();
                        $od_data['product_id']     = $cart->product_id;
                        $od_data['gst']            =  $gstt->gst;
                        $od_data['quantity']       = $cart->quantity;
                        $od_data['base_price']     = $cart->product->base_price;
                        $od_data['pv']             = $gstt->pv;
                        $od_data['total_pv']       = $gstt->pv*$cart->quantity;

                        if($cart->product->offer){
                            $offer_amount       = calculateDiscount($cart->product->offer->activeOffer->amount, $cart->product->offer->activeOffer->discount_type, $cart->product->base_price);
                        }else $offer_amount = 0;


                        if($cart->attributes != null){
                            $attr_item                   = productAttributesDetails($cart->attributes);
                            $attr_item['offer_amount'] = $offer_amount;
                            $sub_total                   = (($cart->product->base_price + $attr_item['extra_price']) - $offer_amount) * $cart->quantity;
                            $od_data['total_price']             = $sub_total;
                            unset($attr_item['extra_price']);
                            $od_data['details']                 = ($attr_item);
                        }else{
                            $details['variants']        = null;
                            $details['offer_amount']    = $offer_amount;
                            $sub_total                  = ($cart->product->base_price  - $offer_amount) * $cart->quantity;
                            $od_data['total_price']     = $sub_total;
                            $od_data['details']         = ($details);
                        }

                        array_push($product_id, $cart->product_id);
                        array_push($base_price, $cart->product->base_price);
                        array_push($quantity, $cart->quantity);

                        $pdetails[]=$od_data;
                        
                    }

                $pquantity=implode(',',$quantity);
                $pproduct_id=implode(',',$product_id);
                $pbase_price=implode(',',$base_price);

               $shipping_method= $request->shipping_method;

               $shipping_data  = ShippingMethod::find($request->shipping_method);
               $shipping_charge=$shipping_data->charge;

               $payable_amount=getAmount($cart_total - $coupon_amount + $shipping_data->charge);
             

                $pay_data=[
                           'user_id'=>$user->id,
                           'email'=>$user->email,
                           'pay_amount'=>$payable_amount,
                           'shipping_method'=>$shipping_method,               
                           'payment_method'=>$payment_method,               
                           'product_id'=>$pproduct_id,               
                           'quantity'=>$pquantity,               
                           'price'=>$pbase_price,               
                           'total_pv'=>$total_pv,               
                           'cart_total'=>$cart_total,               
                           'shipping_charge'=>$shipping_charge,               
                           'type'=>'product',
                           'payment_details'=>json_encode($pdetails),
                           'shipping_address'=>json_encode($shipping_address),
                           'billing_address'=>json_encode($billing_address)
                          ];


                   $store= RegisterPayment::create($pay_data);


                 $orderid = $store->id;
                 $amount = $payable_amount;
                 $bill_name = $user->first_name.' '.$user->last_name;
                 $bill_email = $user->email;
                 $bill_mobile =$user->phone_no;
                 $bill_desc = 'Geongangmi  repurchase';
                 $channel = '';
                 $currency = 'MYR';
                 $returnUrl = url('pay/notify');
                 $callbackurl = url('pay/callback');
                 $cancelurl = url('pay/return');

                 $rms = new Payment(env('RMS_MERCHANT_ID'), env('RMS_VERIFY_KEY'), env('RMS_SECRET_KEY'), env('RMS_ENVIRONMENT'));
                 $paymentUrl = $rms->getPaymentUrl($orderid, $amount, $bill_name, $bill_email, $bill_mobile,$bill_desc, $channel, $currency, $returnUrl, $callbackurl, $cancelurl);
                               
                 $url=$paymentUrl;
                 $msg='Please wait sending you merchant site for complete payment.';


               
                 //$notify[]=['success',$msg];
                 //return redirect($url)->withNotify($notify);
                 return redirect($url);
              
             }
              elseif($payment_method==1 && Transpin::where(['pin_code'=>$pin_no,'type'=>'product'])->count()==0) {
               $msg='Trasaction pin is not valid';
               
               //$notify[]=['error',$msg];
                //return back()->withNotify($notify);
              return back()->with('error',$msg);
             }
             elseif ($payment_method==1 && Transpin::where(['pin_code'=>$pin_no,'type'=>'product'])->first()->status !=0) {
               $msg='Trasaction pin is already used';
             //  $notify[]=['error',$msg];
               // return back()->withNotify($notify);
                return back()->with('error',$msg);
               
             }
            
             elseif($payment_method==1 && Transpin::where(['pin_code'=>$pin_no,'type'=>'product'])->first()->pv < $total_pv)
             { 
                 $msg="Transaction pin  do not have enough PV";
                //  $notify[]=['error',$msg];
                //  return back()->withNotify($notify);
                return back()->with('error',$msg);
                 
             } 
            elseif($payment_method==4 &&  $total_pv  > $user_wallet->cash_balance) {
               $msg='You cash wallet balance is low';
            //    $notify[]=['error',$msg];
            //      return back()->withNotify($notify);
            return back()->with('error',$msg);
              
            }else{


                 $payment_status='pending';
                  if($payment_method ==1 || $payment_method ==4)
                  {                    
                     $payment_status='completed';
                  }
                foreach ($carts_data as $cd) {
                    $pid    = $cd->product_id;
                    $attr   = $cd->attributes;
                    $attr   = $cd->attributes?json_encode($cd->attributes):null;

                    if($cd->product->track_inventory){
                        $stock  = ProductStock::where('product_id', $pid)->where('attributes', $attr)->first();
                        if($stock){
                            $stock->quantity   -= $cd->quantity;
                            $stock->save();
                            $log = new StockLog();
                            $log->stock_id  = $stock->id;
                            $log->quantity  = $cd->quantity;
                            $log->type      = 2;
                            $log->save();
                        }
                    }
                }

                $shipping_data  = ShippingMethod::find($request->shipping_method);
                if(isset($request->welcome_pack_voucher_amount) && $request->welcome_pack_voucher_amount>0){ 
                    $welcome_pack_voucher_amount=$request->welcome_pack_voucher_amount;
                 }else{
                  $welcome_pack_voucher_amount=0;
                 }

                $order = new Order;
                $order->order_number        = getTrx();
                $order->user_id             = auth()->user()->id;
                $order->shipping_address    = json_encode($shipping_address);
                $order->billing_address     = json_encode($billing_address);
                $order->shipping_method_id  = $request->shipping_method;
                $order->shipping_charge     = $shipping_data->charge;
                $order->transaction_no      = rand();
                $order->order_type          = $type;
                $order->welcome_pack_voucher_amount  = $welcome_pack_voucher_amount;
                $order->type                = 'product';
                $order->pin                 = $pin_no;
                $order->payment_status      = $payment_status;
                $order->payment_method      = $payment_method;               
                $order->amount              =$cart_total;        
                $order->total_pv            =$total_pv;
                $order->save();

                $order1=Order::where('id',$order->id)->first();       
      
                    $details = [];

                    foreach($carts_data as $cart){

                        $gstt=Product::where('id',$cart->product_id)->first();
                        $od = new OrderDetail();
                        $od->order_id       = $order1->id;
                        $od->product_id     = $cart->product_id;
                        $od->gst            =  $gstt->gst;
                        $od->quantity       = $cart->quantity;
                        $od->base_price     = $cart->product->base_price;
                        $od->pv             = $gstt->pv;
                        $od->total_pv       = $gstt->pv*$cart->quantity;

                        if($cart->product->offer){
                            $offer_amount       = calculateDiscount($cart->product->offer->activeOffer->amount, $cart->product->offer->activeOffer->discount_type, $cart->product->base_price);
                        }else $offer_amount = 0;


                        if($cart->attributes != null){
                            $attr_item                   = productAttributesDetails($cart->attributes);
                            $attr_item['offer_amount'] = $offer_amount;
                            $sub_total                   = (($cart->product->base_price + $attr_item['extra_price']) - $offer_amount) * $cart->quantity;
                            $od->total_price             = $sub_total;
                            unset($attr_item['extra_price']);
                            $od->details                 = json_encode($attr_item);
                        }else{
                            $details['variants']        = null;
                            $details['offer_amount']    = $offer_amount;
                            $sub_total                  = ($cart->product->base_price  - $offer_amount) * $cart->quantity;
                            $od->total_price            = $sub_total;
                            $od->details                = json_encode($details);
                        }
                        $od->save();
                    }

                $total_amount_final=getAmount($cart_total - $coupon_amount + $shipping_data->charge);
                $order1->total_amount = $total_amount_final;
                $order1->save();

        
                session()->put('order_number', $order->order_number);

                if($coupon_code != null){
                    $applied_coupon = new AppliedCoupon();
                    $applied_coupon->user_id    = auth()->id();
                    $applied_coupon->coupon_id  = $coupon->id;
                    $applied_coupon->order_id   = $order->id;
                    $applied_coupon->amount     = $coupon_amount;
                    $applied_coupon->save();
                }

                //Remove coupon from session
                if(session('coupon')){
                    session()->forget('coupon');
                }

        
                $carts_data = Cart::where('session_id', session('session_id'))->orWhere('user_id', auth()->user()->id??null)->get();

                foreach($carts_data as $cart){
                    $cart->delete();
                }

                $new_balance=0; 
                 if($payment_method==4)
                 {
                    $new_balance=$user_wallet->cash_balance -=$total_pv;
                    $user_wallet->save();
                 }

                 

                  if($payment_method==1 || $payment_method==4)
                  {  
                    if($payment_method==1){
                         
                       updatePinStatus($pin_no,$user->id);
                       $trans_pin=Transpin::where(['pin_code'=>$pin_no,'type'=>'product'])->first();
                       if($payment_method==1 && $trans_pin->pv > $total_pv)
                         {                           
                            $left_pv=$trans_pin->pv-$total_pv;
                            $new_balance=$user_wallet->cash_balance +=$left_pv;
                            $user_wallet->save();
                         }     
                    }  
                                  
                    $order_pv=$total_pv; 
                    $user->self_bv=$user->self_bv+$order_pv;
                    $user->save();                         
                    
                    updateDepositBV($user->id,$order_pv); 
                    if(!empty($user->referral_id))
                    {    
                     update_team_bv($user->referral_id,$order_pv); 
                     $order_id=$order1->id;
                //  distributeReferralCommissionBV($user->referral_id,$user->id,$order_pv,$order_id); 
                    
                    }
                    
                            
                    

                  }

                  $trans=rand();
                    Transaction::create([
                      'user_id' => $user->id,
                      'trans_id' => $trans,
                      'description' => 'Maintenance plan order placed with order Id#'.$order1->order_number,
                      'amount' => $total_pv,
                      'new_balance' => $total_amount_final,
                      'income_id' =>$order1->id,  
                      'type' =>'purchase',  
                    ]);
            //->route('order')

             $url=url('/order-status/'.encrypt($order1->id));
            $notify[] = ['success', 'Your order has submitted successfully please wait for a confirmation email'];
            return redirect($url)->withNotify($notify);
                 

        }
       
        
    
}






public function confirmPackOrder(Request $request)
    {

       
        $general = GeneralSetting::first();

        $package_id=decrypt($request->pid);
        $pack = Package::where(['id'=> $package_id,'status'=>1])->first();      
        if(empty($pack)){
            abort(403, 'Unauthorized action.');
        }
       
 
      

      if(!auth()->check())
      {

         $request->validate([  
            'first_name' => 'required|max:50',           
            'sponsor_id' => 'required|max:10',
            'position' => 'required',
            'country' => 'required',
            'mobile' => 'required|numeric|min:11',  
            'email' => 'string|email|max:50',
            'password' => 'required|string|min:6|max:16|confirmed',
           // 'agree_terms'=>'required',
            'shipping_method'   => 'required|integer',
            'address'           => 'required|max:50',
            'city'              => 'required|max:50',
            'state'             => 'required|max:50',
            'zip'               => 'required|max:50',
            'country'           => 'required|max:50',
            'transaction_pin'   => 'required'
         ],[
             'sponsor_id.required'=>"Sponsor Id could not be empty",
             'sponsor_id.max'=>"Sponsor Id is not a valid format",
             'first_name.required'=>"Please enter your first name",
             'first_name.regex'=>"First Name is not a  valid format", 
             'position.required'=>"Please select your stream position",
             'country.required'=>"Please select country ",
             'mobile.required'=>"Phone no. is required",
             'mobile.numeric'=>"Phone no. is not a valid format",
             'email.required'=>"Email is required",
             'email.email'=>"Invalid Email",
            //'agree_terms.required'=>"Please accept terms and conditions",
              
          ]);




            $user0=User::where(['username'=>$request->sponsor_id])->first();
            $exitEmail=User::where(['email'=>$request->email])->count();
            $exitPhone=User::where(['phone_no'=>$request->mobile])->count();
              
             $pin_no=$request->transaction_pin;
             //$cpin=checkTransPin($pin_no);
              //$pin_package_id=package_pin_id($pin_no);

             $pin=Transpin::where(['pin_code'=>$pin_no,'type'=>'package'])->first();

             if (empty($pin)) {
               $msg='Trasaction pin is not valid';
               $notify[]=['error',$msg];
                return back()->withNotify($notify);
             }
             elseif ($pin->status !=0) {
               $msg='rasaction pin is already used';
               $notify[]=['error',$msg];
                return back()->withNotify($notify);
             }
             elseif($pin->package_id != $package_id)
              { 
                 $msg="This transaction pin not valid for selected package";
                 $notify[]=['error',$msg];
                 return back()->withNotify($notify);
              }
             elseif(empty($user0))
              { 
                 $msg='Invalid Sponsor Id';
                 $notify[]=['error',$msg];
                 return back()->withNotify($notify);
              }
              elseif(isset($request->email) && $exitEmail>0)
              {                
                 $msg='Email Id already exist'; 
                 $notify[]=['error',$msg];
                 return back()->withNotify($notify);               
              }
              elseif($exitPhone>0)
              {                
                 $msg='Phone no. already exist'; 
                 $notify[]=['error',$msg];
                 return back()->withNotify($notify);               
              }else{

                 $data=$request->all(); 
                 $sms_code = substr(time(), 4);
                 $email_code = substr(rand(),0,6);
                 $ref_id=1;
                 if(isset($data['sponsor_id']) && !empty($data['sponsor_id']))
                 {
                   $usp=User::where('username',$data['sponsor_id'])->first();
                   $ref_id=$usp->id;
                 }
        
                 $sponsor_id=$ref_id;
                 $pass=$data['password'];
                 $poss = $data['position'];
        
               
                $parent_id =  getLastChildOfLR($sponsor_id,$poss);
                $user= User::create([
                  'username' => generate_username(),
                  'first_name' => $data['first_name'],        
                  'last_name' => $data['last_name'],        
                  'referral_id' => $ref_id,
                  'parent_id' => $parent_id,
                  'position' => $data['position'],
                  'email' => $data['email'], 
                  'phone_no' => $data['mobile'],
                  'country' => $data['country'], 
                  'password' => Hash::make($pass),
                  'address'=>json_encode([
                        'address' => $data['address'],
                        'state' => $data['state'],
                        'zip' => $data['zip'],
                        'country' => isset($data['country']) ? $data['country'] : null,
                        'country_code' =>  '',
                        'city' => $data['city']
                    ]),
                  'email_verified'=>0,
                  'status'=>1,
                  'smsv'=>1,
                  'email_code'=>$email_code,
                  'sms_code'=>$sms_code,
                  'email_verification_token' => Str::random(32),
                  'ip' => myip(),
                ]);  

                if($user) 
                { 

                UserWallet::create(['user_id' => $user['id'] ]);
                UserPersonalDetail::create(['user_id' => $user['id'],'country' => $data['country'],'pincode'=>$data['zip'],'address'=>$data['address'],'city'=>$data['city'],'state'=>$data['state']]);
                MemberExtra::create(['user_id' => $user['id'],'parent_id' => $user['parent_id'],'position' => $data['position']]); 
                updateMemberBelow($user['id'],'Paid'); 
                update_team_size($user['referral_id']);
                updatePair($user->id);
                $mypassword= $pass;

                $message ='<p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; Margin-bottom: 15px;color:green;">Our warmest congratulations on your new account opening! This only shows that you have grown your business well. I pray for your prosperous.</p>';
                    $message .='<p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; Margin-bottom: 15px;">You have taken this path knowing that you can do it. Good luck with your new business. I wish you all the success and fulfillment towards your goal.</p>';
                    $message .='<p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; Margin-bottom: 15px;">Your email  :'.$user['email'].' </p>';
                    $message .='<p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; Margin-bottom: 15px;">Your User ID  :'.$user['username'].' </p>';
                    $message .='<p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; Margin-bottom: 15px;">Your password  :'.$mypassword.' </p>';
                     $message .='<p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; Margin-bottom: 15px; color:red;">Remember, never share your password with otherone. </p>';
                   send_email($user['email'], 'Account Created Successfully', $user['first_name'].' '.$user['last_name'], $message); 
                  
                  

                    $shipping_address= [
                    'first_name' => $request->first_name,
                    'last_name'  => $request->last_name,
                    'mobile'    => $request->mobile,
                    'country'   => $request->country,
                    'city'      => $request->city,
                    'state'     => $request->state,
                    'zip'       => $request->zip,
                    'address'   => $request->address,
                  ];  

                      /**********************store order**********************/
                        $shipping_data  = ShippingMethod::find($request->shipping_method);
                        $order = new Order;
                        $order->order_number        = getTrx();
                        $order->user_id             = $user->id;
                        $order->shipping_address    = json_encode($shipping_address);
                        $order->shipping_method_id  = $request->shipping_method;
                        $order->shipping_charge     = $shipping_data->charge;
                        $order->transaction_no      = rand();;
                        $order->order_type          = 1;
                        $order->type                = 'package';
                        $order->pin                 = $pin_no;
                        $order->payment_status      = 2;
                        $order->amount              =$pack->price;        
                        $order->total_pv            =$pack->pv;
                        $order->total_amount        =$pack->price;
                        $order->save();

                        $order1=Order::where('id',$order->id)->first();         
                        $od = new OrderDetail();
                        $od->order_id       = $order1->id;
                        $od->product_id     = $pack->id;
                        $od->quantity       = 1;
                        $od->base_price     = $pack->price;
                        $od->pv             = $pack->pv;
                        $od->total_pv       = $pack->pv*1;
                        $od->total_price    = $pack->price;
                        $od->details        = json_encode($pack);
                        $od->save();

                          $payment_method='pin';
                          $lend['user_id']= $user->id;
                          $lend['order_id']= $order1->id;
                          $lend['lend_amount']= $pack->price; 
                          $lend['package_id']= $pack->id;
                          $lend['package_name']= $pack->title;
                          $lend['pv']= $pack->pv;
                          $lend['level_per_bonus']= $pack->level_percentage;
                          $lend['referral_bonus']= $pack->referral_bonus;
                          $lend['items']= $pack->items;
                          $lend['trx_hash']= $pin_no; 
                          $lend['payment_method']= $payment_method;
                          $lend['capping']='500000';
                          $lend['status']=1;
                          $save=LendingLog::create($lend);   
                          
                          updatePinStatus($pin_no,$user->id);
                         
                        $order_pv=$pack->pv; 
                        $user1=User::find($user->id);            
                        if(!empty($user1->referral_id))
                        {    
                         update_team_business($user1->referral_id,$order_pv); 
                        }
                        $user1->self_business=$user1->self_business+$order_pv;
                        $user1->package_id=$pack->id;
                        $user1->save(); 
                         
                         if($order_pv>0)
                         {
                             updateDepositPV($user->id,$order_pv);     
                         }



                        Auth()->login($user); 
                        $notify[] = ['success', 'Order has been placed successfully.'];
                        return redirect()->route('pack.orders')->withNotify($notify);

             /******************************close store order**********************************/
        }


 }








       
      }else{
         // already registered users


        $request->validate([
            //'dealer'   => 'required|integer',
            'shipping_method'   => 'required|integer',
            'first_name'         => 'required|max:50',
            'mobile'            => 'required|max:50',
            'email'             => 'required|max:90',
            'address'           => 'required|max:50',
            'city'              => 'required|max:50',
            'state'             => 'required|max:50',
            'zip'               => 'required|max:50',
            'country'           => 'required|max:50',
            'transaction_pin'   => 'required'
        ]);

      }   

        $shipping_address= [
            'first_name' => $request->first_name,
            'last_name'  => $request->last_name,
            'mobile'    => $request->mobile,
            'country'   => $request->country,
            'city'      => $request->city,
            'state'     => $request->state,
            'zip'       => $request->zip,
            'address'   => $request->address,
        ];


       
       $user=User::find(auth()->user()->id); 

       $pin_no=$request->transaction_pin;   

      $pin=Transpin::where(['pin_code'=>$pin_no,'type'=>'package'])->first();

     if (empty($pin)) {
       $msg='Trasaction pin is not valid';
       $notify[]=['error',$msg];
        return back()->withNotify($notify);
     }
     elseif ($pin->status !=0) {
       $msg='rasaction pin is already used';
       $notify[]=['error',$msg];
        return back()->withNotify($notify);
     }
     elseif($pin->package_id != $package_id)
      { 
         $msg="This transaction pin not valid for selected package";
         $notify[]=['error',$msg];
         return back()->withNotify($notify);
      }
     else{
       
        /**********************store order**********************/
        $shipping_data  = ShippingMethod::find($request->shipping_method);
        $order = new Order;
        $order->order_number        = getTrx();
        $order->user_id             = $user->id;
        $order->shipping_address    = json_encode($shipping_address);
        $order->shipping_method_id  = $request->shipping_method;
        $order->shipping_charge     = $shipping_data->charge;
        $order->transaction_no      = rand();;
        $order->order_type          = 1;
        $order->type                = 'package';
        $order->pin                = $pin_no;
        $order->payment_status      = 2;
        $order->amount              =$pack->price;        
        $order->total_pv            =$pack->pv;
        $order->total_amount        =$pack->price;
        $order->save();

            $order1=Order::where('id',$order->id)->first();         
            $od = new OrderDetail();
            $od->order_id       = $order1->id;
            $od->product_id     = $pack->id;
            $od->quantity       = 1;
            $od->base_price     = $pack->price;
            $od->pv             = $pack->pv;
            $od->total_pv       = $pack->pv*1;
            $od->total_price    = $pack->price;
            $od->details        = json_encode($pack);
            $od->save();

              $payment_method='pin';
              $lend['user_id']= $user->id;
              $lend['order_id']= $order1->id;
              $lend['lend_amount']= $pack->price; 
              $lend['package_id']= $pack->id;
              $lend['package_name']= $pack->title;
              $lend['pv']= $pack->pv;
              $lend['level_per_bonus']= $pack->level_percentage;
              $lend['referral_bonus']= $pack->referral_bonus;
              $lend['items']= $pack->items;
              $lend['trx_hash']= $pin_no; 
              $lend['payment_method']= $payment_method;
              $lend['capping']='500000';
              $lend['status']=1;
              $save=LendingLog::create($lend);      

         
            updatePinStatus($pin_no,$user->id);
                         
                $order_pv=$pack->pv; 
                    
                if(!empty($user->referral_id))
                {    
                 update_team_business($user->referral_id,$order_pv); 
                }
                $user->self_business=$user->self_business+$order_pv;
                $user->package_id=$pack->id;
                $user->save(); 
                 
                 if($order_pv>0)
                 {
                     updateDepositPV($user->id,$order_pv);     
                 }

            $notify[] = ['success', 'Order has been placed successfully.'];
            return redirect()->route('pack.orders')->withNotify($notify);

             /******************************close store order**********************************/
       }
        
    }









public function orderStatus($order_id){
 
   $data['page_title']='Order Success';
  $bill_id=decrypt($order_id);
// echo $bill_id;die;
  $order=Order::where('id',$bill_id)->first();
 // print_r($order);die;
  $data['order']=$order;
  return view('manage.front.order_status',$data);
}


public function PaymentStatus($order_id){
 
   $data['page_title']='Payment Status';
  $bill_id=decrypt($order_id);
// echo $bill_id;die;
  $order=RegisterPayment::where('id',$bill_id)->first();
 // print_r($order);die;
  $data['order']=$order;
  return view('manage.front.payment_status',$data);
}

#guest order


    public function GuestconfirmOrder(Request $request, $type)
    {

       
        $general = GeneralSetting::first();
        $shipping_methods = ShippingMethod::where('status', 1)->get();
        $shipping_charge=$shipping_methods[0]->charge;
        if(isset($request->payment)){
            if($request->payment !=1){
                abort(403, 'Unauthorized action.');
            }
        }else{
          
            //dd($request);
            if(!$general->cod){
            $notify[]=['error','Cash on delivery is not available now'];
            return back()->withNotify($notify);
            if($request->cash_on_delivery != 1){
                abort(403, 'Unauthorized action.');
            }
            }
        }
 
        /*
        type 1 (order for user)
        type 2 (order as Gift)
        */

     
         // already registered users


        $request->validate([
            //'dealer'   => 'required|integer',
            'payment_method'            => 'required',
            'shipping_method'           => 'required|integer',
            'billing_first_name'        => 'required|max:50',
            'billing_mobile'            => 'required|max:50',
            'billing_email'             => 'required|max:90',
            'billing_address'           => 'required|max:300',
            'billing_city'              => 'required|max:50',
            'billing_state'             => 'required|max:50',
            'billing_zip'               => 'required|max:50',
            'billing_country'           => 'required|max:50'
        ]);
      
      $payment_method=$request->payment_method; 
      
      $pin_no=$request->transaction_pin;     
      //$user=User::where(['id'=>auth()->user()->id])->first();

      $guestuser=[
                    'first_name' => $request->billing_first_name,
                    'last_name'  => $request->billing_last_name,
                    'email'      => $request->billing_email,
                    'mobile'    => $request->billing_mobile,
                    'country'   => $request->billing_country,
                    'city'      => $request->billing_city,
                    'state'     => $request->billing_state,
                    'zip'       => $request->billing_zip,
                    'address'   => $request->billing_address,
               ];

             //  print_r($guestuser);
            //exit();

      $user=Guest::create($guestuser);



      //$profile=UserPersonalDetail::where(['user_id'=>auth()->user()->id])->first();
      //$user_wallet=UserWallet::where('user_id',auth()->user()->id)->first();

          


         $shipping_address= [
                    'first_name' => $request->first_name,
                    'last_name'  => $request->last_name,
                    'email'      => $request->email,
                    'mobile'    => $request->phone_no,
                    'country'   => $request->country,
                    'city'      => $request->city,
                    'state'     => $request->state,
                    'zip'       => $request->pincode,
                    'address'   => $request->address,
                  ]; 

            $billing_address= [
                    'first_name' => $request->billing_first_name,
                    'last_name'  => $request->billing_last_name,
                    'email'     => $request->billing_email,
                    'mobile'    => $request->billing_mobile,
                    'country'   => $request->billing_country,
                    'city'      => $request->billing_city,
                    'state'     => $request->billing_state,
                    'zip'       => $request->billing_zip,
                    'address'   => $request->billing_address,
                  ]; 


       //old
        // $carts_data = Cart::where('session_id', session('session_id'))->orWhere('user_id', auth()->user()->id??null)->with(['product' => function($q){
        //     return $q->whereHas('categories')->whereHas('brand');
        // }, 'product.categories'])->get();
        // old end
        
    //newbyR
        $carts_data = Cart::where('session_id', session('session_id'))->with(['product' => function($q){
            return $q->whereHas('categories')->whereHas('brand');
        }, 'product.categories'])->get();
 //newbyR end


        $coupon_amount  = 0;
        $coupon_code    = null;
        $cart_total     = 0;
        $total_pv = 0;
        $product_categories = [];

        foreach ($carts_data as $cart) {
            $product_categories[] = $cart->product->categories->pluck('id')->toArray();
            if($cart->product->offer){
                
   
                $offer_amount       = calculateDiscount($cart->product->offer->activeOffer->amount, $cart->product->offer->activeOffer->discount_type, $cart->product->mrp);
            }else{
                $offer_amount       = 0;
            }

            if($cart->attributes != null){
                $attr_item                   = productAttributesDetails($cart->attributes);
                $attr_item['offer_amount'] = $offer_amount;
                $sub_total                   = (($cart->product->mrp + $attr_item['extra_price']) - $offer_amount) * $cart->quantity;
                unset($attr_item['extra_price']);
            }else{
                $details['variants']        = null;
                $details['offer_amount']    = $offer_amount;
                $sub_total                  = ($cart->product->mrp  - $offer_amount) * $cart->quantity;
            }
            $cart_total += $sub_total;
            $total_pv += $cart->product->pv*$cart->quantity;
        }

        $cart_total += $shipping_charge;

     

       if(session('coupon')){
            $coupon = Coupon::where('coupon_code', session('coupon')['code'])->with('categories')->first();

            // Check Minimum Subtotal
            if($cart_total < $coupon->minimum_spend){
                return response()->json(['error' => "Sorry your have to order minmum amount of $coupon->minimum_spend $general->cur_text"]);
            }

            // Check Maximum Subtotal
            if($coupon->maximum_spend !=null && $cart_total > $coupon->maximum_spend){
                return response()->json(['error' => "Sorry your have to order maximum amount of $coupon->maximum_spend $general->cur_text"]);
            }

            //Check Limit Per Coupon
            if($coupon->appliedCoupons->count() >= $coupon->usage_limit_per_coupon){
                return response()->json(['error' => "Sorry your Coupon has exceeded the maximum Limit For Usage"]);
            }

            //Check Limit Per User
            if($coupon->appliedCoupons->where('user_id', auth()->id())->count() >= $coupon->usage_limit_per_user){
                return response()->json(['error' => "Sorry you have already reached the maximum usage limit for this coupon"]);
            }

            $product_categories = array_unique(array_flatten($product_categories));
            if($coupon){
                $coupon_categories = $coupon->categories->pluck('id')->toArray();
                $coupon_products = $coupon->products->pluck('id')->toArray();

                $cart_products = $carts_data->pluck('product_id')->unique()->toArray();

                if(empty(array_intersect($coupon_products, $cart_products))){
                    if(empty(array_intersect($product_categories, $coupon_categories))){
                        $notify[]=['error', 'The coupon is not available for some products on your cart.'];
                        return redirect()->back()->withNotify($notify);
                    }
                }

                if($coupon->discount_type == 1){
                    $coupon_amount = $coupon->coupon_amount;
                }else{
                    $coupon_amount = $cart_total * $coupon->coupon_amount / 100;
                }
                $coupon_code    = $coupon->coupon_code;
            }
        }

       
    /*******************************************/
    
            if($payment_method ==2) {

                
                $product_id=[];
                $quantity=[];
                $base_price=[];
                // foreach ($cart as $carts)
                // {
                //     $product=Product::where('id',$carts->product_id)->first();
                //     $productmrp=getPriceValue($state,$product->mrp,$product->mrpss)['price'];
                    
                // }
                

                $pdetails = [];

                    foreach($carts_data as $cart){

                        $gstt=Product::where('id',$cart->product_id)->first();
                        $od_data['product_id']     = $cart->product_id;
                        $od_data['gst']            =  $gstt->gst;
                        $od_data['quantity']       = $cart->quantity;
                        $od_data['base_price']     = $cart->product->mrp;
                        $od_data['pv']             = $gstt->pv;
                        $od_data['total_pv']       = $gstt->pv*$cart->quantity;

                        if($cart->product->offer){
                            $offer_amount       = calculateDiscount($cart->product->offer->activeOffer->amount, $cart->product->offer->activeOffer->discount_type, $cart->product->mrp);
                        }else $offer_amount = 0;


                        if($cart->attributes != null){
                            $attr_item                   = productAttributesDetails($cart->attributes);
                            $attr_item['offer_amount'] = $offer_amount;
                            $sub_total                   = (($cart->product->mrp + $attr_item['extra_price']) - $offer_amount) * $cart->quantity;
                            $od_data['total_price']             = $sub_total;
                            unset($attr_item['extra_price']);
                            $od_data['details']                 = ($attr_item);
                        }else{
                            $details['variants']        = null;
                            $details['offer_amount']    = $offer_amount;
                            $sub_total                  = ($cart->product->mrp  - $offer_amount) * $cart->quantity;
                            $od_data['total_price']     = $sub_total;
                            $od_data['details']         = ($details);
                        }

                        array_push($product_id, $cart->product_id);
                        array_push($base_price, $cart->product->mrp);
                        array_push($quantity, $cart->quantity);

                        $pdetails[]=$od_data;
                        
                    }

                $pquantity=implode(',',$quantity);
                $pproduct_id=implode(',',$product_id);
                $pbase_price=implode(',',$base_price);

               $shipping_method= $request->shipping_method;

               $shipping_data  = ShippingMethod::find($request->shipping_method);
               $shipping_charge=$shipping_data->charge;

               $payable_amount=getAmount($cart_total - $coupon_amount + $shipping_data->charge);
             

                $pay_data=[
                           'user_id'=>$user->id,
                           'email'=>$user->email,
                           'pay_amount'=>$payable_amount,
                           'shipping_method'=>$shipping_method,               
                           'payment_method'=>$payment_method,               
                           'product_id'=>$pproduct_id,               
                           'quantity'=>$pquantity,               
                           'price'=>$pbase_price,               
                           'total_pv'=>$total_pv,               
                           'cart_total'=>$cart_total,               
                           'shipping_charge'=>$shipping_charge,               
                           'type'=>'guest_product',
                           'payment_details'=>json_encode($pdetails),
                           'shipping_address'=>json_encode($shipping_address),
                           'billing_address'=>json_encode($billing_address)
                          ];


                   $store= RegisterPayment::create($pay_data);


                 $orderid = $store->id;
                 $amount = $payable_amount;
                 $bill_name = $user->first_name.' '.$user->last_name;
                 $bill_email = $user->email;
                 $bill_mobile =$user->phone_no;
                 $bill_desc = 'Geongangmi  repurchase';
                 $channel = '';
                 $currency = 'MYR';
                 $returnUrl = url('pay/notify');
                 $callbackurl = url('pay/callback');
                 $cancelurl = url('pay/return');

                 $rms = new Payment(env('RMS_MERCHANT_ID'), env('RMS_VERIFY_KEY'), env('RMS_SECRET_KEY'), env('RMS_ENVIRONMENT'));
                 $paymentUrl = $rms->getPaymentUrl($orderid, $amount, $bill_name, $bill_email, $bill_mobile,$bill_desc, $channel, $currency, $returnUrl, $callbackurl, $cancelurl);
                               
                 $url=$paymentUrl;
                 $msg='Please wait sending you merchant site for complete payment.';


               
                 //$notify[]=['success',$msg];
                 //return redirect($url)->withNotify($notify);
                 return redirect($url);
              
             }
              elseif($payment_method==1 && Transpin::where(['pin_code'=>$pin_no,'type'=>'product'])->count()==0) {
               $msg='Trasaction pin is not valid';
               $notify[]=['error',$msg];
                return back()->withNotify($notify);
              
             }
             elseif ($payment_method==1 && Transpin::where(['pin_code'=>$pin_no,'type'=>'product'])->first()->status !=0) {
               $msg='Trasaction pin is already used';
               $notify[]=['error',$msg];
                return back()->withNotify($notify);
               
             }
            
             elseif($payment_method==1 && Transpin::where(['pin_code'=>$pin_no,'type'=>'product'])->first()->pv < $total_pv)
             { 
                 $msg="Transaction pin  do not have enough PV";
                 $notify[]=['error',$msg];
                 return back()->withNotify($notify);
                 
             } 
            // elseif($payment_method==4 &&  $total_pv  > $user_wallet->cash_balance) {
            //    $msg='You cash wallet balance is low';
            //    $notify[]=['error',$msg];
            //      return back()->withNotify($notify);
              
            // }

            else{


                 $payment_status='pending';
                  if($payment_method ==1 || $payment_method ==4)
                  {                    
                     $payment_status='completed';
                  }
                foreach ($carts_data as $cd) {
                    $pid    = $cd->product_id;
                    $attr   = $cd->attributes;
                    $attr   = $cd->attributes?json_encode($cd->attributes):null;

                    if($cd->product->track_inventory){
                        $stock  = ProductStock::where('product_id', $pid)->where('attributes', $attr)->first();
                        if($stock){
                            $stock->quantity   -= $cd->quantity;
                            $stock->save();
                            $log = new StockLog();
                            $log->stock_id  = $stock->id;
                            $log->quantity  = $cd->quantity;
                            $log->type      = 2;
                            $log->save();
                        }
                    }
                }

                $shipping_data  = ShippingMethod::find($request->shipping_method);
                if(isset($request->welcome_pack_voucher_amount) && $request->welcome_pack_voucher_amount>0){ 
                    $welcome_pack_voucher_amount=$request->welcome_pack_voucher_amount;
                 }else{
                  $welcome_pack_voucher_amount=0;
                 }

                $order = new Order;
                $order->order_number        = getTrx();
                $order->user_id             = $user->id;
                $order->shipping_address    = json_encode($shipping_address);
                $order->billing_address     = json_encode($billing_address);
                $order->shipping_method_id  = $request->shipping_method;
                $order->shipping_charge     = $shipping_data->charge;
                $order->transaction_no      = rand();
                $order->order_type          = $type;
                $order->welcome_pack_voucher_amount  = $welcome_pack_voucher_amount;
                $order->type                = 'guest_product';
                $order->pin                 = $pin_no;
                $order->payment_status      = $payment_status;
                $order->payment_method      = $payment_method;               
                $order->amount              =$cart_total;        
                $order->total_pv            =$total_pv;
                $order->save();

                $order1=Order::where('id',$order->id)->first();       
      
                    $details = [];

                    foreach($carts_data as $cart){

                        $gstt=Product::where('id',$cart->product_id)->first();
                        $od = new OrderDetail();
                        $od->order_id       = $order1->id;
                        $od->product_id     = $cart->product_id;
                        $od->gst            =  $gstt->gst;
                        $od->quantity       = $cart->quantity;
                        $od->base_price     = $cart->product->mrp;
                        $od->pv             = $gstt->pv;
                        $od->total_pv       = $gstt->pv*$cart->quantity;

                        if($cart->product->offer){
                            $offer_amount       = calculateDiscount($cart->product->offer->activeOffer->amount, $cart->product->offer->activeOffer->discount_type, $cart->product->mrp);
                        }else $offer_amount = 0;


                        if($cart->attributes != null){
                            $attr_item                   = productAttributesDetails($cart->attributes);
                            $attr_item['offer_amount'] = $offer_amount;
                            $sub_total                   = (($cart->product->mrp + $attr_item['extra_price']) - $offer_amount) * $cart->quantity;
                            $od->total_price             = $sub_total;
                            unset($attr_item['extra_price']);
                            $od->details                 = json_encode($attr_item);
                        }else{
                            $details['variants']        = null;
                            $details['offer_amount']    = $offer_amount;
                            $sub_total                  = ($cart->product->mrp  - $offer_amount) * $cart->quantity;
                            $od->total_price            = $sub_total;
                            $od->details                = json_encode($details);
                        }
                        $od->save();
                    }

                $total_amount_final=getAmount($cart_total - $coupon_amount + $shipping_data->charge);
                $order1->total_amount = $total_amount_final;
                $order1->save();

        
                session()->put('order_number', $order->order_number);

                if($coupon_code != null){
                    $applied_coupon = new AppliedCoupon();
                    $applied_coupon->user_id    = $user->id;
                    $applied_coupon->coupon_id  = $coupon->id;
                    $applied_coupon->order_id   = $order->id;
                    $applied_coupon->amount     = $coupon_amount;
                    $applied_coupon->save();
                }

                //Remove coupon from session
                if(session('coupon')){
                    session()->forget('coupon');
                }

        
                $carts_data = Cart::where('session_id', session('session_id'))->orWhere('user_id', auth()->user()->id??null)->get();

                foreach($carts_data as $cart){
                    $cart->delete();
                }

                $new_balance=0; 
                 // if($payment_method==4)
                 // {
                 //    $new_balance=$user_wallet->cash_balance -=$total_pv;
                 //    $user_wallet->save();
                 // }

                 

                  if($payment_method==1 || $payment_method==4)
                  {  
                    if($payment_method==1){
                         
                       //updatePinStatus($pin_no,$user->id);
                       $trans_pin=Transpin::where(['pin_code'=>$pin_no,'type'=>'product'])->first();
                       if($payment_method==1 && $trans_pin->pv > $total_pv)
                         {                           
                            // $left_pv=$trans_pin->pv-$total_pv;
                            // $new_balance=$user_wallet->cash_balance +=$left_pv;
                            // $user_wallet->save();
                         }     
                    }  
                                  
                    $order_pv=$total_pv; 
                    $user->self_bv=$user->self_bv+$order_pv;
                    $user->save();                         
                    
                   // updateDepositBV($user->id,$order_pv); 
                    if(!empty($user->referral_id))
                    {    
                     //update_team_bv($user->referral_id,$order_pv); 
                     $order_id=$order1->id;
                     //distributeReferralCommissionBV($user->referral_id,$user->id,$order_pv,$order_id); 
                    
                    }
                    
                            
                    

                  }

                  $trans=rand();
                    Transaction::create([
                      'user_id' => $user->id,
                      'trans_id' => $trans,
                      'description' => 'Maintenance plan order placed with order Id#'.$order1->order_number,
                      'amount' => $total_pv,
                      'new_balance' => $total_amount_final,
                      'income_id' =>$order1->id,  
                      'type' =>'guest_purchase',  
                    ]);
            //->route('order')

             $url=url('/order-status/'.encrypt($order1->id));
            $notify[] = ['success', 'Your order has submitted successfully please wait for a confirmation email'];
            return redirect($url)->withNotify($notify);
                 

        }
       
        
    
}





    

    }