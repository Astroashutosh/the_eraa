<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use App\Models\Transaction;
use App\Models\EStore\Order;
use App\Models\EStore\Cart;
use App\Models\EStore\Coupon;
use App\Models\EStore\OrderDetail;
use App\Models\EStore\ProductStock;
use App\Models\EStore\ShippingMethod;
use App\Models\EStore\StockLog;
use App\Models\EStore\Product;
use App\Models\User;
use App\Models\PandingRegistration;
use App\Models\RegisterPayment;
use App\Models\UserPersonalDetail;
use App\Models\UserWallet;
use App\Models\MemberExtra;
use App\Models\Package;
use App\Models\LendingLog;
use App\Models\Gateway;
use App\Models\Guest;
use Auth;
use Session;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Carbon\Carbon;


use RazerMerchantServices\Payment;


class PaymentController extends Controller  
{
   

   public function __construct()
    {
      $gateway=Gateway::find(10);


       #for live
       $this->RMS_MERCHANT_ID=$gateway->val1;
       $this->RMS_VERIFY_KEY=$gateway->val2;
       $this->RMS_SECRET_KEY=$gateway->val3;    
       $this->RMS_ENVIRONMENT=$gateway->mode;

    
    }



 public function payment_pay(Request $request)
    {

      


        $orderid = rand(1111,9999);
        $amount = '1.10';
        $bill_name = 'Geongangmi';
        $bill_email = 'test@gmail.com';
        $bill_mobile = '0123456789';
        $bill_desc = 'order purchase ';
        $channel = '';
        $currency = '';
        $returnUrl = url('pay/notify');
        $callbackurl = url('pay/callback');
        $cancelurl = url('pay/callback');
        //echo env('RMS_MERCHANT_ID');die;
        //$rms = new Payment(env('RMS_MERCHANT_ID'), env('RMS_VERIFY_KEY'), env('RMS_SECRET_KEY'), env('RMS_ENVIRONMENT'));

        $rms = new Payment($this->RMS_MERCHANT_ID, $this->RMS_VERIFY_KEY, $this->RMS_SECRET_KEY, $this->RMS_ENVIRONMENT);
        
        // Optional variable to pass in getPaymentUrl - $bill_desc, $channel, $currency, $returnUrl, $callbackurl, $cancelurl
        $paymentUrl = $rms->getPaymentUrl($orderid, $amount, $bill_name, $bill_email, $bill_mobile,$bill_desc, $channel, $currency, $returnUrl, $callbackurl, $cancelurl);
         
       //  echo $paymentUrl;die;
        return redirect($paymentUrl);

       //  return view('payment');
    }

    public function payment_notify(Request $request)
    {
       
       echo "<pre>";
       print_r($request->all());

    }

    public function payment_callback(Request $request)
    {
       echo "<pre>";
       print_r($request->all());

    }


    //   "skey" => ""
    //   "tranID" => ""
    //   "domain" => ""
    //   "status" => ""
    //   "amount" => ""
    //   "currency" => ""
    //   "paydate" => ""
    //   "orderid" => ""
    //   "appcode" => 
    //   "error_code" => ""
    //   "error_desc" => ""
    //   "channel" => ""
    //   "extraP" => "{""}"
    
    public function notification(Request $request)
    {   

       
         

         
       

        //$rms = new Payment(env('RMS_MERCHANT_ID'), env('RMS_VERIFY_KEY'), env('RMS_SECRET_KEY'), env('RMS_ENVIRONMENT'));

         $rms = new Payment($this->RMS_MERCHANT_ID, $this->RMS_VERIFY_KEY, $this->RMS_SECRET_KEY, $this->RMS_ENVIRONMENT);

        $key = md5($request->tranID.$request->orderid.$request->status.$request->domain.$request->amount.$request->currency);
        $isPaymentValid = $rms->verifySignature($request->paydate, $request->domain, $key, $request->appcode, $request->skey);


          //echo "<pre> ";

         // echo "$isPaymentValid -";
      //  print_r(Auth()->user());die;
    
        if ($isPaymentValid) {

            $orderId=$request->orderid; 
            $pin_no=$request->tranID;            
            $payment= RegisterPayment::where('id',$orderId)->where('status',0)->first();
            if(!empty($payment))
            {
              //echo  $payment->user_id;
              if($request->status=='00')
              {
                // if success
                 
                 $payment_method=$payment->payment_method;
                 $shipping_method=$payment->shipping_method;



                 if($payment->type=='new_register')
                  {
                    /******************************start new registration**********************************/ 
                    $panding_user_data=PandingRegistration::where('id',$payment->user_id)->first(); 

                    $owner=User::find($panding_user_data->added_by); 
                    Auth()->login($owner); 
                    $address=json_decode($panding_user_data->address,true);               
                    $sms_code = substr(time(), 4);
                    $email_code = substr(rand(),0,6);
                    $ref_id=$panding_user_data->referral_id;
                    $pass=$panding_user_data->password;
                    Session::put('mpass',$pass);
                    $sponsor_id=$ref_id;
                    $poss = $panding_user_data->position;  
                    if(!empty($panding_user_data->parent_id))
                    {
                      $parent_id =$panding_user_data->parent_id;
                    }else{
                      $parent_id =  getLastChildOfLR($sponsor_id,$poss); 
                    }      
                    


                    $user_data=[
                      'username' => generate_username(),
                      'first_name' => $panding_user_data->first_name,        
                      'last_name' => $panding_user_data->last_name,        
                      'referral_id' => $ref_id,
                      'parent_id' => $parent_id,
                      'position' => $panding_user_data->position,
                      'email' => $panding_user_data->email, 
                      'phone_no' => $panding_user_data->phone_no,
                      'country' => $panding_user_data->country, 
                      'country_code' => $panding_user_data->country_code, 
                      'password' => Hash::make($pass),
                      'address'=>json_encode([
                            'address' => $address['address'],
                            'state' => $address['state'],
                            'zip' => $address['zip'],
                            'country' => isset($address['country']) ? $address['country'] : null,
                            'country_code' => isset($address['country_code']) ? $address['country_code'] : null,
                            'city' => $address['city']
                        ]),
                      'email_verified'=>0,
                      'status'=>1,
                      'smsv'=>1,
                      'email_code'=>$email_code,
                      'sms_code'=>$sms_code,
                      'email_verification_token' => Str::random(32),
                      'ip' => $panding_user_data->ip,
                       'added_by' => auth()->user()->id,       
                    ];


                     $user= User::create($user_data);

                    if($user)
                    {  

                      UserWallet::create(['user_id' => $user['id'] ]);
                      UserPersonalDetail::create(['user_id' => $user['id'],'country' => $address['country'],'pincode'=>$address['zip'],'address'=>$address['address'],'city'=>$address['city'],'state'=>$address['state']]);
                      MemberExtra::create(['user_id' => $user['id'],'parent_id' => $user['parent_id'],'position' => $user['position']]); 
                      updateMemberBelow($user['id'],'Paid'); 
                      update_team_size($user['referral_id']);
                      updatePair($user['id']);


                      $pack = Package::where(['id'=> $panding_user_data->package_id,'status'=>1])->first();             
                      $shipping_method=$panding_user_data->shipping_method;                      
                      $payment_status='completed';
                      $status=1;
                      $payment_method=$panding_user_data->payment_method;


                      /**********************store order**********************/
                        $shipping_data  = ShippingMethod::find($shipping_method);
                        $order = new Order;
                        $order->order_number        = getTrx();
                        $order->user_id             = $user->id;
                        $order->shipping_address    = $panding_user_data->shipping_address;
                        $order->billing_address     = $panding_user_data->billing_address;
                        $order->shipping_method_id  = $shipping_method;
                        $order->shipping_charge     = $shipping_data->charge;
                        $order->transaction_no      = $pin_no;
                        $order->order_type          = 1;
                        $order->type                = 'package';
                        $order->pin                 = $pin_no;
                        $order->payment_status      = $payment_status;
                        $order->payment_method      = $payment_method;
                        $order->amount              = $pack->price;        
                        $order->total_pv            = $pack->pv;
                        $order->total_amount        = $pack->price;
                        $order->payment_id          = $payment->id;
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
                          
                          $lend['user_id']= $user->id;
                          $lend['order_id']= $order1->id;
                          $lend['lend_amount']= $pack->price; 
                          $lend['package_id']= $pack->id;
                          $lend['package_name']= $pack->title;
                          $lend['pv']= $pack->pv;
                          $lend['level_per_bonus']= $pack->level_percentage;
                          $lend['referral_bonus']= $pack->referral_bonus;
                          $lend['pairing_bonus']= $pack->pairing_bonus;
                          $lend['items']= $pack->items;
                          $lend['trx_hash']= $pin_no; 
                          $lend['payment_method']= $payment_method;
                          $lend['capping']='500000';
                          $lend['status']=$status;
                          $save=LendingLog::create($lend); 

                          if($payment_method==2)
                          {    
                                                 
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
                               updateDepositPV($user1->id,$order_pv);     
                            }

                            if($status==1)
                            {
                                distributeReferralCommission($user->referral_id,$user->id,$order_pv,$save->id);  
                               
                            }
                         } 

                          $trans=rand();
                           Transaction::create([
                              'user_id' => $user->id,
                              'trans_id' => $trans,
                              'description' => 'Recruitment plan order placed with order Id#'.$order1->order_number,
                               'amount' => $pack->pv,
                               'new_balance' => $pack->price,
                              'income_id' =>$save->id,  
                              'type' =>'invest',  
                            ]);  

                      $panding_user_data->status=1;
                      $panding_user_data->save();

                      $payment->trans_id=$pin_no;
                      $payment->response=json_encode($request->all());
                      $payment->status=1;
                      $payment->save();
                    /******************************close store order**********************************/

                    $message ='<p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; Margin-bottom: 15px;color:green;">Our warmest congratulations on your new account opening! This only shows that you have grown your business well. I pray for your prosperous.</p>';
                    $message .='<p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; Margin-bottom: 15px;">You have taken this path knowing that you can do it. Good luck with your new business. I wish you all the success and fulfillment towards your goal.</p>';
                    $message .='<p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; Margin-bottom: 15px;">Your email  :'.$user['email'].' </p>';
                    $message .='<p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; Margin-bottom: 15px;">Your User Id  :'.$user['username'].' </p>';
                    $message .='<p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; Margin-bottom: 15px;">Your password  :'.$pass.' </p>';
                     $message .='<p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; Margin-bottom: 15px; color:red;">Remember, never share your password with otherone. </p>';
                   send_email($user['email'], 'Account Created Successfully', $user['first_name'].' '.$user['last_name'], $message); 
                    $mgss="<br> User Id: ".$user['username']."<br> Password: ".$pass."<br>";
                     Session::put('uid',$user['id']);
                     Session::put('buid',$user['parent_id']);
                     Session::put('upass',$pass);   
                   $success=true;
                   $url=url('/reg-success');                
                   $msg='Account created successfully';


                     return redirect($url);



                    }

                    /******************************close start new registration********************************/ 

                  }

                  elseif($payment->type=='upgrade')
                  {

                    $payment_status='completed';
                    $status=1;

                   $user_id=$payment->user_id;
                   $user=User::where('id',$user_id)->first();
                   $user_wallet=UserWallet::where('user_id',$user_id)->first();
                   $profile=UserPersonalDetail::where('user_id',$user_id)->first();

                   if(!Auth()->check())
                   {
                      Auth()->login($user);
                   }
                   


                    $pack = Package::where(['id'=>$payment->package_id])->first();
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

                  $billing_address= $payment->billing_address;
                  
                  /**********************store order**********************/
                        $shipping_data  = ShippingMethod::find($shipping_method);
                        $order = new Order;
                        $order->order_number        = getTrx();
                        $order->user_id             = $user->id;
                        $order->shipping_address    = json_encode($shipping_address);
                        $order->billing_address     = ($billing_address);
                        $order->shipping_method_id  = $shipping_method;
                        $order->shipping_charge     = $shipping_data->charge;
                        $order->transaction_no      = $pin_no;
                        $order->order_type          = 1;
                        $order->type                = 'package';
                        $order->pin                 = $pin_no;
                        $order->payment_status      = $payment_status;
                        $order->payment_method      = $payment_method;
                        $order->amount              = $pack->price;        
                        $order->total_pv            = $pack->pv;
                        $order->total_amount        = $pack->price;
                        $order->payment_id          = $payment->id;
                        $order->save();

                        $order1=Order::where('id',$order->id)->first();         
                        $od = new OrderDetail();
                        $od->order_id       = $order1->id;
                        $od->product_id     = $pack->id;
                        $od->quantity       = 1;
                        $od->base_price     = $pack->price;
                        $od->pv             = $pack->pv;
                        $od->total_pv       = $pack->pv;
                        $od->total_price    = $pack->price;
                        $od->details        = json_encode($pack);
                        $od->save();

                          
                          $lend['user_id']= $user->id;
                          $lend['order_id']= $order1->id;
                          $lend['lend_amount']= $pack->price; 
                          $lend['package_id']= $pack->id;
                          $lend['package_name']= $pack->title;
                          $lend['pv']= $pack->pv;
                          $lend['level_per_bonus']= $pack->level_percentage;
                          $lend['referral_bonus']= $pack->referral_bonus;
                          $lend['pairing_bonus']= $pack->pairing_bonus;
                          $lend['items']= $pack->items;
                          $lend['trx_hash']= $pin_no; 
                          $lend['payment_method']= $payment_method;
                          $lend['capping']='500000';
                          $lend['status']=$status;
                          $store=LendingLog::create($lend); 

      /********************** UPGRADE PACKAGE CHECK **********************/

      $total_recruitment_pv=LendingLog::where('user_id',$user->id)->where('status',1)->whereNull('description')->sum('pv');
      $check_package=Package::where('pv','<=',$total_recruitment_pv)->where('status',1)->orderBy('pv','desc')->first();
      
                            if($check_package->id>$user->package_id){
      
                              $shipping_data  = ShippingMethod::find($request->shipping_method);
                              $uorder = new Order;
                              $uorder->order_number        = getTrx();
                              $uorder->user_id             = $user->id;
                              $uorder->shipping_address    = json_encode($shipping_address);
                              $uorder->billing_address     = json_encode($billing_address);
                              $uorder->shipping_method_id  = $request->shipping_method;
                              $uorder->shipping_charge     = $shipping_data->charge;
                              $uorder->transaction_no      = rand();;
                              $uorder->order_type          = 1;
                              $uorder->type                = 'package';
                              $uorder->pin                 = $pin_no;
                              $uorder->payment_status      = $payment_status;
                              $uorder->payment_method      = $payment_method;
                              $uorder->amount              = $check_package->price;        
                              $uorder->total_pv            = $check_package->pv;
                              $uorder->total_amount        = $check_package->price;
                              $uorder->description         = 'total_recruitment_pv_is_greater_or_equal_of_this_package';
                              $uorder->save();
      
                              $uorder1=Order::where('id',$uorder->id)->first();         
                              $uod = new OrderDetail();
                              $uod->order_id       = $uorder1->id;
                              $uod->product_id     = $check_package->id;
                              $uod->quantity       = 1;
                              $uod->base_price     = $check_package->price;
                              $uod->pv             = $check_package->pv;
                              $uod->total_pv       = $check_package->pv;
                              $uod->total_price    = $check_package->price;
                              $uod->details        = json_encode($check_package);
                              $uod->save();
      
      
                              $lend['user_id']= $user->id;
                              $lend['order_id']= $uorder1->id;
                              $lend['lend_amount']= $check_package->price; 
                              $lend['package_id']= $check_package->id;
                              $lend['package_name']= $check_package->title;
                              $lend['pv']= $check_package->pv;
                              $lend['level_per_bonus']= $check_package->level_percentage;
                              $lend['referral_bonus']= $check_package->referral_bonus;
                              $lend['pairing_bonus']= $check_package->pairing_bonus;
                              $lend['items']= $check_package->items;
                              $lend['trx_hash']= $pin_no; 
                              $lend['payment_method']= $payment_method;
                              $lend['capping']='500000';
                              $lend['status']=$status;
                              $lend['description']='total_recruitment_pv_is_greater_or_equal_of_this_package';
                              $ustore=LendingLog::create($lend);
      
      
      
                            }
      
      
               /********************** UPGRADE PACKAGE CHECK END **********************/
                
                          if($store)
                           {
                              
                             $new_balance=0;    

                              if($payment_method==2)
                              {    
                                                         
                                $order_pv=$pack->pv; 
                                    
                                if(!empty($user->referral_id))
                                {    
                                 update_team_business($user->referral_id,$order_pv); 
                                }
                                $user->self_business=$user->self_business+$order_pv;


                                       /********************** UPGRADE PACKAGE CHECK **********************/

                                       if($check_package->id>$user->package_id){
                                        $user->package_id=$check_package->id;
                                      }elseif($user->package_id==0){
                                        $user->package_id=$pack->id;
                                      }else{
                                        //empty action
                                      }
                       /********************** UPGRADE PACKAGE CHECK end **********************/

                                $user->save();                         
                                if($order_pv>0)
                                {
                                   updateDepositPV($user->id,$order_pv);     
                                }

                                 if($status==1)
                                 {
                                    distributeReferralCommission($user->referral_id,$user->id,$order_pv,$store->id);
                                    distribute_user_level_income($user->referral_id,$user->id,$order_pv,$store->id,0);


                                 }

                              }

                            $payment->trans_id=$pin_no;
                            $payment->response=json_encode($request->all());
                            $payment->status=1;
                            $payment->save();
                               
                                $trans=rand();
                                Transaction::create([
                                  'user_id' => $user->id,
                                  'trans_id' => $trans,
                                  'description' => 'Recruitment plan order placed with order Id#'.$order1->order_number,
                                  'amount' => $pack->pv,
                                  'new_balance' => $pack->price,
                                  'income_id' =>$store->id,  
                                  'type' =>'invest',  
                                ]);


                                if($check_package->id>$user->package_id){
                                  $trans=rand();
                                  Transaction::create([
                                    'user_id' => $user->id,
                                    'trans_id' => $trans,
                                    'description' => 'Recruitment plan order auto placed with order Id#'.$uorder1->order_number,
                                    'amount' => $check_package->pv,
                                    'new_balance' => $check_package->price,
                                    'income_id' =>$ustore->id,  
                                    'type' =>'invest',  
                                  ]);
                  
                              }

                                $success=true;
                                $msg="Order placed successfully";
                                $url=url('/pay/resp/'.encrypt($payment->id));
                                //$url=url('recruitment/orders');

                                //$message ='Congratulations, Your purchase process complete. You invested '.general()->symbol.$pack->price.' in <b>'.$pack->title.'</b>';
                                //send_email($user['email'], 'Purchase Completed ', $user['first_name'].' '.$user['last_name'], $message); 

                                return redirect($url);
                            }

             /******************************close store order**********************************/ 

                     

                  }
                  
                  elseif($payment->type=='product')
                  {
                     
                     $payment_status='completed';
                     $status=1;
                      $user_id=$payment->user_id;
                      $user=User::where('id',$user_id)->first();
                      $user_wallet=UserWallet::where('user_id',$user_id)->first();
                      $profile=UserPersonalDetail::where('user_id',$user_id)->first();

                      if(!Auth()->check())
                       {
                          Auth()->login($user);
                       }
                      
                      $shipping_charge=$payment->shipping_charge;
                      $cart_total=$payment->cart_total;
                      $total_pv=$payment->total_pv;
                      $total_amount=$payment->pay_amount;
                      $welcome_pack_voucher_amount=0;                 
                       
                        $order_number=getTrx();
                        $order = new Order;
                        $order->order_number        = $order_number;
                        $order->user_id             = $user_id;
                        $order->shipping_address    = ($payment->shipping_address);
                        $order->billing_address     = ($payment->billing_address);
                        $order->shipping_method_id  = $shipping_method;
                        $order->shipping_charge     = $shipping_charge;
                        $order->transaction_no      = $pin_no;
                        $order->order_type          = 1;
                        $order->welcome_pack_voucher_amount  = $welcome_pack_voucher_amount;
                        $order->type                = 'product';
                        $order->pin                 = $pin_no;
                        $order->payment_status      = $payment_status;
                        $order->payment_method      = $payment_method;               
                        $order->amount              =$cart_total;        
                        $order->total_pv            =$total_pv;
                        $order->total_amount        =$total_amount;
                        $order->payment_id          = $payment->id;
                        $order->save();
                       
                       $order_id=$order->id;

                        /*$cartval=explode(',', $payment->product_id);
                        $quantity=explode(',', $payment->quantity);
                        $price=explode(',', $payment->price);
                        foreach($cartval as $key=>$cartvals)
                        {
                            $product=Product::where('id',$cartvals)->first();
                            $orderDetail=new OrderDetail;
                            $orderDetail->order_id=$order_id;
                            $orderDetail->product_id=$product->id;
                            $orderDetail->quantity=$quantity[$key];
                            $orderDetail->base_price=$price[$key];
                            $orderDetail->total_price=$price[$key]*$quantity[$key];
                            $orderDetail->gst            = $product->gst;
                            $orderDetail->pv             = $product->pv;
                            $orderDetail->total_pv       = $product->pv*$quantity[$key];
                            $orderDetail->save();
                            
                        }*/



                    $details = [];
                    $carts_data=json_decode($payment->payment_details);
                    foreach($carts_data as $cart){

                        $prod=Product::where('id',$cart->product_id)->first();
                        $od = new OrderDetail();
                        $od->order_id       = $order_id;
                        $od->product_id     = $cart->product_id;
                        $od->gst            = $prod->gst;
                        $od->quantity       = $cart->quantity;
                        $od->base_price     = $prod->base_price;
                        $od->pv             = $prod->pv;
                        $od->total_pv       = $prod->pv*$cart->quantity;
                        $od->total_price    = $cart->total_price;
                        $od->details        = json_encode($cart->details);
                        $od->save();

                        if($prod->track_inventory){
                         $pid    = $cart->product_id;
                         //$attr   = $cart->attributes;
                        //$attr   = $cart->attributes?json_encode($cd->attributes):null;  
                         //->where('attributes', $attr) 
                            $stock  = ProductStock::where('product_id', $pid)->first();
                            if($stock){
                                $stock->quantity   -= $cart->quantity;
                                $stock->save();
                                $log = new StockLog();
                                $log->order_id  = $order_id;
                                $log->stock_id  = $stock->id;
                                $log->quantity  = $cart->quantity;
                                $log->type      = 2;
                                $log->save();
                             }
                        }
                    }

                   


                     $carts_data = Cart::where('session_id', session('session_id'))->orWhere('user_id', auth()->user()->id??null)->get();

                        foreach($carts_data as $cart){
                            $cart->delete();
                        }

                      if($payment_method==2 )
                      {            
                        $order_pv=$total_pv; 
                        $user->self_bv=$user->self_bv+$order_pv;
                        $user->save(); 
                        updateDepositBV($user->id,$order_pv); 
                        if(!empty($user->referral_id))
                        {    
                         update_team_bv($user->referral_id,$order_pv); 
                         distributeReferralCommissionBV($user->referral_id,$user->id,$order_pv,$order_id);  
                         distribute_user_level_incomeBV($user->referral_id,$user->id,$order_pv,$order_id,0);
                        }
                      }

                      $trans=rand();
                    Transaction::create([
                      'user_id' => $user->id,
                      'trans_id' => $trans,
                      'description' => 'Maintenance plan order placed with order Id#'.$order_number,
                      'amount' => $total_pv,
                      'new_balance' => $total_amount,
                      'income_id' =>$order_id,  
                      'type' =>'purchase',  
                    ]);
           

               $url=url('/order-status/'.encrypt($order_id));
               $notify[] = ['success', 'Your order has been placed successfully'];
               return redirect($url)->withNotify($notify);
              

             }elseif($payment->type=='guest_product'){
              # for guest user
              $payment_status='completed';
              $status=1;
              $user_id=$payment->user_id;
              $user=Guest::where('id',$user_id)->first();

              $shipping_charge=$payment->shipping_charge;
              $cart_total=$payment->cart_total;
              $total_pv=$payment->total_pv;
              $total_amount=$payment->pay_amount;
              $welcome_pack_voucher_amount=0; 


              $order_number=getTrx();
              $order = new Order;
              $order->order_number        = $order_number;
              $order->user_id             = $user_id;
              $order->shipping_address    = ($payment->shipping_address);
              $order->billing_address     = ($payment->billing_address);
              $order->shipping_method_id  = $shipping_method;
              $order->shipping_charge     = $shipping_charge;
              $order->transaction_no      = $pin_no;
              $order->order_type          = 1;
              $order->welcome_pack_voucher_amount  = $welcome_pack_voucher_amount;
              $order->type                = 'guest_product';
              $order->pin                 = $pin_no;
              $order->payment_status      = $payment_status;
              $order->payment_method      = $payment_method;               
              $order->amount              =$cart_total;        
              $order->total_pv            =$total_pv;
              $order->total_amount        =$total_amount;
              $order->payment_id          = $payment->id;
              $order->save();

              $order_id=$order->id;


              $details = [];
              $carts_data=json_decode($payment->payment_details);

                foreach($carts_data as $cart){

                        $prod=Product::where('id',$cart->product_id)->first();
                        $od = new OrderDetail();
                        $od->order_id       = $order_id;
                        $od->product_id     = $cart->product_id;
                        $od->gst            = $prod->gst;
                        $od->quantity       = $cart->quantity;
                        $od->base_price     = $prod->base_price;
                        $od->pv             = $prod->pv;
                        $od->total_pv       = $prod->pv*$cart->quantity;
                        $od->total_price    = $cart->total_price;
                        $od->details        = json_encode($cart->details);
                        $od->save();

                        if($prod->track_inventory){
                         $pid    = $cart->product_id;
                         //$attr   = $cart->attributes;
                        //$attr   = $cart->attributes?json_encode($cd->attributes):null;  
                         //->where('attributes', $attr) 
                            $stock  = ProductStock::where('product_id', $pid)->first();
                            if($stock){
                                $stock->quantity   -= $cart->quantity;
                                $stock->save();
                                $log = new StockLog();
                                $log->order_id  = $order_id;
                                $log->stock_id  = $stock->id;
                                $log->quantity  = $cart->quantity;
                                $log->type      = 2;
                                $log->save();
                             }
                        }
                    }

                $carts_data = Cart::where('session_id', session('session_id'))->get();

                        foreach($carts_data as $cart){
                            $cart->delete();
                        }
             
              
              
           

               $url=url('/order-status/'.encrypt($order_id));
               $notify[] = ['success', 'Your order has been placed successfully'];
               return redirect($url)->withNotify($notify);

             }



        }else{
          // if failed

           $payment->trans_id=$pin_no;
           $payment->response=json_encode($request->all());
           $payment->status=3;
           $payment->save();
           $url=url('/payment-status/'.encrypt($payment->id));
           return redirect($url);
        }


      }else{

          return redirect('home');
      }

      // Payment is valid, update order status
  } else {
      // Payment is invalid, show error message
  }
    
}

    public function callback(Request $request)
    {  

     echo "<pre>";
       print_r($request->all()); 
        //$rms = new Payment(env('RMS_MERCHANT_ID'), env('RMS_VERIFY_KEY'), env('RMS_SECRET_KEY'), env('RMS_ENVIRONMENT'));

         $rms = new Payment($this->RMS_MERCHANT_ID, $this->RMS_VERIFY_KEY, $this->RMS_SECRET_KEY, $this->RMS_ENVIRONMENT);
        $key = md5($request->tranID.$request->orderid.$request->status.$request->domain.$request->amount.$request->currency);
        $isPaymentValid = $rms->verifySignature($request->paydate, $request->domain, $key, $request->appcode, $request->skey);
    
        if ($isPaymentValid) {
            // Payment is valid, update defer order status
        } else {
            // Payment is invalid, show error message
        }
    }

    public function return(Request $request)
    {   
       
         return view('payment.payment_cancel');
       /* echo "<pre>";
       print_r($request->all());
       // $rms = new Payment(env('RMS_MERCHANT_ID'), env('RMS_VERIFY_KEY'), env('RMS_SECRET_KEY'), env('RMS_ENVIRONMENT'));
        $rms = new Payment($this->RMS_MERCHANT_ID, $this->RMS_VERIFY_KEY, $this->RMS_SECRET_KEY, $this->RMS_ENVIRONMENT);
        $key = md5($request->tranID.$request->orderid.$request->status.$request->domain.$request->amount.$request->currency);
        $isPaymentValid = $rms->verifySignature($request->paydate, $request->domain, $key, $request->appcode, $request->skey);

        if ($isPaymentValid) {
            // Payment is valid, redirect to result page
        } else {
            // Payment is invalid, show error message
        }
        */


    }







    
    public function index()
    {
        return view('phonepe');
    }



    

    // 
    
    public function confirmPayment(Request $request) 
    {
        $page_title = 'Success ';  
        if($request->code == 'PAYMENT_SUCCESS')
        {
            $transactionId = $request->transactionId;
            $merchantId=$request->merchantId;
            $providerReferenceId=$request->providerReferenceId;
            $merchantOrderId=$request->merchantOrderId;
            $checksum=$request->checksum;
            $status=$request->code;
        
        //Transaction completed, You can add transaction details into database


        $data = [
        'providerReferenceId' => $providerReferenceId,
        'checksum' => $checksum,
        'payment_status' => 'Success'

        ];
        if($merchantOrderId !=''){
            $data['merchantOrderId']=$merchantOrderId;
        }
        //dd($data);
            Transaction::where('trans_id', $transactionId)->update($data);

            $order=Order::where('transaction_no',$transactionId)->first();

            $order->payment_status='completed';
            if($order->save()){
               
               $amount=$order->total_amount;
               $total_bv=$order->total_bv;
               
               $user= User::where('id',$order->user_id)->first();
               $referral_id=$user->referral_id;
               $user_id=$user->id;
                if(!empty($user->parent_id))
                {    
                 update_team_business($user->parent_id,$total_bv); 
                }
                $user->self_business=$user->self_business+$total_bv;
                $user->total_pack_pv=$user->total_pack_pv+$user->self_business+$user->team_business;
                $user->save();
                distribute_user_level_income($referral_id,$user_id,$total_bv,$order->id,0);
               
                //distribute_user_gap_income($user->parent_id,$user_id,$total_bv,$order->id,0,30);
              

            }
           



            $msg = 'Transaction completed Successfully';
            return view('manage.user.payment.confirm_payment',compact('providerReferenceId', 'transactionId', 'page_title'))->with('success', $msg);
              $user = User::where('id', $user_id)->first();
              Auth::login($user);

        }else{

            //HANDLE YOUR ERROR MESSAGE HERE
            dd('ERROR : ' .$request->code. ', Please Try Again Later.');
        }
        
    
    }


}
