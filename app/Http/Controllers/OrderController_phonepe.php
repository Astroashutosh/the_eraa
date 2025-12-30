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
use App\Models\EStore\Product;

use App\Models\User;
use Illuminate\Http\Request;
use Ixudra\Curl\Facades\Curl;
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

    public function confirmOrder(Request $request, $type)
    {
         dd($request->all());
       
        $general = GeneralSetting::first();

        if(isset($request->payment)){
            if($request->payment !=1){
                abort(403, 'Unauthorized action.');
            }
        }else{
            $payment_status = 2;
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
        $request->validate([
            //'dealer'   => 'required|integer',
            'shipping_method'   => 'required|integer',
            'pin' => 'required|max:50',
            'first_name'         => 'required|max:50',
            'last_name'          => 'required|max:50',
            'mobile'            => 'required|max:50',
            'email'             => 'required|max:90',
            'address'           => 'required|max:50',
            'city'              => 'required|max:50',
            'state'             => 'required|max:50',
            'zip'               => 'required|max:50',
            'country'           => 'required|max:50'
        ]);

        $shipping_address= [
            'pin' => $request->pin,
            'first_name' => $request->first_name,
            'last_name'  => $request->last_name,
            'mobile'    => $request->mobile,
            'country'   => $request->country,
            'city'      => $request->city,
            'state'     => $request->state,
            'zip'       => $request->zip,
            'address'   => $request->address,
        ];


       
        $carts_data = Cart::where('session_id', session('session_id'))->orWhere('user_id', auth()->user()->id??null)->with(['product' => function($q){
            return $q->whereHas('categories')->whereHas('brand');
        }, 'product.categories'])->get();
        

        $coupon_amount  = 0;
        $coupon_code    = null;
        $cart_total     = 0;
        $total_bv = 0;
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
            $total_bv += $cart->product->bv*$cart->quantity;
        }

        $pin = $request->pin;
        // $pinInfo =Transpin::where('pin_code',$pin)->first();
        
        // if (empty($pinInfo)) {
          
        //    $notify[]=['error',"Not A Valid Pin"];
        //    return back()->withNotify($notify);
        // }
        // elseif ($pinInfo ->status != 0) {
           
        //     $notify[]=['error',"PIN is Already Used"];
        //     return back()->withNotify($notify);
        
        // }elseif($pinInfo ->amount !=$cart_total) 
        // {
            
        //     $notify[]=['error','PIN is not valid for this amount'];
        //     return back()->withNotify($notify);
        // }else{

     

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
        $order->shipping_method_id  = $request->shipping_method;
        $order->dealer  = $request->dealer;
        $order->shipping_charge     = $shipping_data->charge;
        // $order->transaction_no     = $request->transaction_no;
        $order->order_type          = $type;
        $order->pin              = $pin;
        $order->welcome_pack_voucher_amount  = $welcome_pack_voucher_amount;
        $order->payment_status      = 0;
        $order->amount=$request->amount;
        $order->total_bv=$total_bv;

         //   $file = $request->hasFile('screenshot');
         // if($request->hasFile('screenshot'))
         //      {
         //        $screenshot = 'screenshot_'.time().'.'.$request->screenshot->extension();
         //        $request->screenshot->move(public_path('uploads/payment'), $screenshot);
         //        $order->screenshot =$screenshot;
         //    }

        $order->save();


         

        //updatePinStatus($pin,auth()->user()->id);
        $usersession = User::where('id', auth()->user()->id)->first();
        if($usersession->user_role=='1')
        {
            $usersession->first_name=$request->first_name;
            $usersession->last_name =$request->last_name;
            $usersession->email    =$request->email;
            $usersession->phone_no   =$request->phone_no;
            $usersession->address = [
                'address' => $request->address,
                'state'   => $request->state,
                'zip'     => $request->zip,
                'country' => $request->country,
                'city'    => $request->city,
            ];
            $usersession->save();
        }
        
      
        $details = [];

        foreach($carts_data as $cart){

            $gstt=Product::where('id',$cart->product_id)->first();
            $od = new OrderDetail();

            $od->order_id       = $order->id;
            $od->product_id     = $cart->product_id;
            $od->gst     =  $gstt->gst;
            $od->quantity       = $cart->quantity;
            $od->base_price     = $cart->product->base_price;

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

        $order->total_amount =  getAmount($cart_total - $coupon_amount + $shipping_data->charge);
        $order->save();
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

        // if(isset($request->payment)){
        //     return redirect()->route('user.deposit');
        // }else{

        //     $depo['user_id']            = auth()->id();
        //     $depo['method_code']        = 1;
        //     $depo['order_id']           = $order->id;
        //     $depo['method_currency']    = $general->cur_text;
        //     $depo['amount']             = $order->total_amount;
        //     $depo['charge']             = 0;
        //     $depo['rate']               = 0;
        //     $depo['final_amo']          = getAmount($order->total_amount);
        //     $depo['btc_amo']            = 0;
        //     $depo['btc_wallet']         = "";
        //     $depo['trx']                = getTrx();
        //     $depo['try']                = 0;
        //     $depo['status']             = 2;
        //     $deposit                    = Deposit::where('order_id', $order->id)->first();

        //     if($deposit){
        //         $deposit->update($depo);
        //         $data = $deposit;
        //     }
        //     else{
        //         $data = Deposit::create($depo);
        //     }
        // }
            $carts_data = Cart::where('session_id', session('session_id'))->orWhere('user_id', auth()->user()->id??null)->get();

            foreach($carts_data as $cart){
                $cart->delete();
            }
            
            $user = User::where('id', auth()->user()->id)->first();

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

           // strat phonepe.

            

            if($name !='' && $amount !=''){
                
                $merchantId = 'PGTESTPAYUAT86';  // PGTESTPAYUAT

                $apiKey = '96434309-7796-489d-8924-ab56988a6076';
                $redirectUrl = route('confirmphonepe');
                $order_id = uniqid(); 
                

     
                $transaction_data = array(
                    'merchantId' => "$merchantId",
                    'merchantTransactionId' => "$order_id",
                    "merchantUserId"=>$order_id,
                    'amount' => $amount*100,
                    'redirectUrl'=>"$redirectUrl",
                    'redirectMode'=>"POST",
                    'callbackUrl'=>"$redirectUrl",
                    "paymentInstrument"=> array(    
                        "type"=> "PAY_PAGE",
                    )
                );
                // dd($transaction_data);

                    $encode = json_encode($transaction_data);
                    $payloadMain = base64_encode($encode);
                    $salt_index = 1; //key index 1
                    $payload = $payloadMain . "/pg/v1/pay" . $apiKey;
                    $sha256 = hash("sha256", $payload);
                    $final_x_header = $sha256 . '###' . $salt_index;
                    $request = json_encode(array('request'=>$payloadMain));
                    
                    $curl = curl_init();
                    // url: 'https://api-preprod.phonepe.com/apis/pg-sandbox/pg/v1/pay',

                    curl_setopt_array($curl, [
                    CURLOPT_URL => "https://api-preprod.phonepe.com/apis/pg-sandbox/pg/v1/pay",
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_ENCODING => "",
                    CURLOPT_MAXREDIRS => 10,
                    CURLOPT_TIMEOUT => 30,
                    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                    CURLOPT_CUSTOMREQUEST => "POST",
                    CURLOPT_POSTFIELDS => $request,
                    CURLOPT_HTTPHEADER => [
                        "Content-Type: application/json",
                        "X-VERIFY: " . $final_x_header,
                        "accept: application/json"
                    ],
                    ]);

                $response = curl_exec($curl);
                $err = curl_error($curl);

                curl_close($curl);

                if ($err) {
                echo "cURL Error #:" . $err;
                } else {
                $res = json_decode($response);

                // Store information into database
                // Package 3 package purchased with Id#ML1893166673
                $data = [
                    'user_id' =>Auth::user()->id,
                    'amount' => $amount,
                    'description' => 'Product purchased from phonepe amount '.$amount,
                    'trans_id' => $order_id,
                    'type' => 'phonepe',
                    'payment_status' => 'PAYMENT_PENDING',
                    'response_msg'=>$response,
                    'providerReferenceId'=>'',
                    'merchantOrderId'=>'',
                    'checksum'=>''
                ];

                Transaction::create($data);

                // start level income.

                $lend['user_id']= Auth::user()->id;
                $lend['lend_amount']= $amount; 
                $lend['package_id']=  $order->id;
                $lend['package_name']= '';
                $lend['trx_hash']= $pin;  
                $lend['transaction_pin']= $order_id;
                $lend['payment_method']= 'online';
                $lend['status']=1;
                $save=LendingLog::create($lend);


                $referral_id = Auth::user()->referral_id;
                $user_id = Auth::user()->id;
                //distribute_user_level_income($referral_id,$user_id,$amount,$save->id,0);
                //distribute_user_gap_income($user->parent_id,$user_id,$amount,$save->id,0,30);


                // end level income.
                $order_update = Order::where('id', $order->id)
                                ->update([
                                    'transaction_no' => $order_id
                            ]);    
                // print_r($data);

            // end database insert
       
                    if(isset($res->code) && ($res->code=='PAYMENT_INITIATED')){
                    
                        $payUrl=$res->data->instrumentResponse->redirectInfo->url;
                            
                        return redirect()->away($payUrl);
                    }else{
                    
                        // dd('ERROR : ' . $res);
                        dd('payment failed');
                    }
                }
            } 
            // end phonepe
    
            // $notify[] = ['success', 'Your order has submitted successfully please wait for a confirmation email'];
            // return redirect()->route('order')->withNotify($notify);
        //}
        
    }

    // phone pe.
 
    

    // 
    
    

    }