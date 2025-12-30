<?php
namespace App\Http\Controllers\Auth;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use App\Models\User;
use App\Models\Gateway; 
use App\Models\Transaction;

use App\Models\MemberExtra; 
use App\Models\UserWallet; 
use App\Models\Package;

use App\Models\PoolTeam;
use App\Models\Pool2Team;
use App\Models\Pool3Team;
use App\Models\LendingLog;
use App\Models\PandingRegistration;
use App\Models\RegisterPayment;

use App\Models\Transpin;
use App\Models\EStore\Order;
use App\Models\EStore\GeneralSetting;
use App\Models\EStore\OrderDetail;
use App\Models\EStore\ProductStock;
use App\Models\EStore\ShippingMethod;



use App\Models\UserPersonalDetail; 
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Auth\Events\Registered;
use Session;
use Illuminate\Support\Str;
use Carbon\Carbon;

use RazerMerchantServices\Payment;
use Illuminate\Support\Facades\Http;


class RegisterController extends Controller
{

   
     
       

      
   
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */
    use RegistersUsers;
    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
      //  $this->middleware('guest');
    }
    public function VerifyEmail($token = null)
    {
        if($token == null) {
        return redirect('/login')->with('error', 'Invalid Login attempt');  
        }
       $user = User::where('email_verification_token',$token)->first();
       if($user == null ){
        return redirect('/login')->with('error', 'Invalid Login attempt');
       }
       $user->update([        
        'email_verified' => 1,
        //'status' => 0,
        'email_verified_at' => Carbon::now(),
        'email_verification_token' => ''
       ]);
       send_welcome_email($user['email'], 'Account Verified', $user['first_name'],$user);
      return redirect('/login')->with('success', 'Account verified successfully');  
    }
    public function showRegistrationWithReferralLink($sponsor_id){
        if(User::where('wallet_address',$sponsor_id)->exists()){
        $data['sponsor_id']=$sponsor_id;
        // $data['position']=$position;
        return view('auth.register',$data);
        }else{
        abort(404);
        }
    }
    //   public function showRegistrationWithReferralLink($sponsor_id){
      
    //     $data['sponsor_id']=$sponsor_id;           
    //     Session::put('sponsor_id',$sponsor_id); 
    //     //return redirect('/');
    //     $notify[]=['error','Please select any recruitment plan'];
    //     return redirect('packages')->withNotify($notify);
    //     return view('auth.register',$data);
    // }
 
  
    public function sendRegitrationOtp(Request $request){
        $success=false;
        $url='';
        $msg='';
       //  print_r($request->all());  die;
        $email=$request->email;
       
        $username=$request->username;

        if(empty($email)){
            $msg="<i class='text-danger'>Email required</i>";
        }elseif (!filter_var($email, FILTER_VALIDATE_EMAIL ) ) {
            $msg="<i class='text-danger'>Email Id is Invalid</i>";
        }
        else{
            $email_exist=User::where(['email'=>$request->email])->first();
            if(!empty($email_exist)){
                $msg="<i class='text-danger'>Email already registered.</i>";
            }else{  
                $sms_code =  rand(111111,999999);
              //  $message="Your one time  password for registration  is : ". $sms_code;
                $message="Registration Code : ". $sms_code;
                // echo $message;die;
                $user_name=$request->first_name.' '.$request->last_name;           
                 send_email($email, 'Registration OTP Received', $user_name, $message); 
                Session::put('reg_email',$request->email);
                Session::put('reg_otp',$sms_code);
                $success=true;
                //$msg="<i class='text-success'>One Time Password has been send on your email </i>";
                $msg=$message;
            }
        }
        echo json_encode(
            array(
                'valid'=>$success,
                'msg'=>$message,
                'url'=>$url,
            )
        );
    }


      public function getRefId(Request $request)
    {
       // print_r($request->all());die;
       $success=false;
       $uname='';
       $msg='';
       $referral_wallet_address='';
        //->where('id','!=',1)
       // $id = User::where('username', $request->ref_id)->first();
       $id = User::where('type','user')->where('wallet_address', $request->ref_id)->first();

        if(empty($id))
        {
            $msg= "<i style='color: #f90808'>Invalid Sponsor Wallet Address</i>";
        }else{
             $uname=getUserFullName($id->id);
             $success=true;
             $uname=$uname;
             $referral_wallet_address=$id->wallet_address;
            $msg= "<input type='hidden' id='referral_id' value='".$id->id."' name='referral_id'>";
        }

       echo json_encode(
            array(
                'valid'=>$success,
                'msg'=>$msg,
                'uname'=>$uname,
                'referral_wallet_address'=>$referral_wallet_address
                )
             );



    }
    public function getPosition(Request $request)
    {
        if ($request->referrer_id == ''){
            return "<span class='help-block'><strong style='color: #f90808'>Please enter your Sponsor ID</strong></span>";
        }else{
            $referrer_id = $request->referrer_id;
            $poss = $request->pos;
            $willPosition = getLastChildOfLR($referrer_id,$poss);
            $pos = User::where('id', $willPosition)->first();
            // return "<span class='help-block'><strong style='color: #1ed81e'>You Will Join Under - $pos->username </strong></span>";
            return "<span class='help-block'><strong style='color: #1ed81e'></strong></span>";
        }
    }
    public function check_phone_no(Request $request)
    {
        $query = User::where('phone_no', $request->phone_no)->first();
        if (!empty($query))
        {
            return "<i style='color: #f90808'>Phone Number already registered.</i>";
        }
    }
    public function check_username(Request $request)
    {
        $query = User::where('username', $request->username)->first();
        if (!empty($query))
        {
            return "<i style='color: #f90808'>Username already registered.</i>";
        }
    }



    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
 

public function validateBeforeRegister(Request $request)
  {



    $validator = Validator::make($request->all(), [
      'sponsor_id'      => [
        'required',
        'regex:/^0x[a-fA-F0-9]{40}$/',
        'exists:users,wallet_address',
      ],
      'name'            => 'required|string|max:255',
      'email'           => 'required|email|unique:users,email',
      'wallet_address'  => [
        'required',
        'regex:/^0x[a-fA-F0-9]{40}$/',
        'unique:users,wallet_address',
      ],
      'password'        => 'required|min:6',
      'position'        => 'required',
    ]);



   $key = env('CUSTOM_ENCRYPTION_KEY');
    $client_private_key = '0x'.myDecrypt(general()->enc_private_key);


       $url=get_node_api_url()."get-address";
      $response = Http::post($url, [
        'privateKey' => $client_private_key,
    ]);


     if ($response->failed()) {
             return response()->json([
        'status' => 0,
        'errors' => [['Admin Key wrong or not found']],
      ], 201);
    }
    $address = $response->json()['address'];

    

    $pool_wallet_address = general()->pool_wallet_address;


    if (strtolower($pool_wallet_address) != strtolower($address)) {
      return response()->json([
        'status' => 0,
        'errors' => [['Admin Key is wrong.']],
      ], 201);
    }



    if ($validator->fails()) {
      return response()->json([
        'status' => 0,
        'errors' => $validator->errors(),
      ], 201);
    }


    $package = Package::first();
    $registration_amount = $package->price;
    $amount = $package->referral_bonus;
    $referral = User::where('wallet_address', $request->sponsor_id)->first();
    $userWallet = UserWallet::where('user_id', $referral->id)->first();


    //AUTOPOOL ENTRY START
    $pool_entry = false;
    $referral_count = User::where('referral_id', $referral->id)->count();
    $referral_count += 1;  //for current referral
    if (
      $referral->unlock_levels >= 2 &&
      $referral_count >= $package->autopool_referral_count &&
      !(PoolTeam::where('user_id', $referral->id)->exists())
    ) {
      $pool_entry = true;
    }
    //AUTOPOOL ENTRY END  




    if (($userWallet->total_earning + $amount) > $userWallet->capping) {
      $amount = $userWallet->capping - $userWallet->total_earning;
    }


    return response()->json([
      'status' => 1,
      'msg' => 'Validation OK',
      'registration_amount' => $registration_amount,
      'sponsor_address' => $request->sponsor_id,
      'direct_income' => $amount,
      'pool_entry' => $pool_entry
    ], 200);
  }





    protected function validator(array $data)
    {   //'regex:/^[a-zA-Zñ\s]+$/',
        return Validator::make($data,  [
    'sponsor_id'      => [
        'required',
        'regex:/^0x[a-fA-F0-9]{40}$/',
        'exists:users,wallet_address',
    ],
    'name'            => 'required|string|max:255',
    'email'           => 'required|email|unique:users,email',
    'wallet_address'  => [
        'required',
        'regex:/^0x[a-fA-F0-9]{40}$/',
        'unique:users,wallet_address',
    ],
    'password'        => 'required|min:6',
    'position'        => 'required',
],[
           //  'sponsor_id.required'=>"Sponsor Id could not be empty",
           //  'sponsor_id.max'=>"Sponsor Id is not a valid format",
           //  'first_name.required'=>"Please enter your name",
           //  'first_name.regex'=>"First Name is not a  valid format",            
             //'username.required'=>"Please enter your username",
            // 'position.required'=>"Please select your stream position",
             //'country.required'=>"Please select country code",
          //   'phone_no.required'=>"Phone no. is required",
            // 'phone_no.numeric'=>"Phone no. is not a valid format",
            // 'email.required'=>"Email is required",
            // 'email.email'=>"Invalid Email",
            // 'otp.required'=>"Please enter registration code",             
            //  'activation_pin.required'=>"Activation pin required",
             //'agree_terms.required'=>"Please accept terms and conditions",
              
          ]);
    }
   
    
    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\Models\User
     */
    protected function create(array $data)
    {
         $sms_code = substr(time(), 4);
         $email_code = substr(rand(),0,6);
         $ref_id=1;
         if(isset($data['sponsor_id']) && !empty($data['sponsor_id']))
         {
           $usp=User::where('wallet_address',$data['sponsor_id'])->first();
           $ref_id=$usp->id;
         }
         // $pass=Str::random(6);
         $pass=$data['password'];
        // $pass=123456;

         //Session::put('mpass',$pass);
        
          //for autoplacement
        $sponsor_id=$ref_id;
        //    $poss='L';

        //       $forAutoPositioning=User::where('referral_id',$ref_id)->orderBy('id','desc')->first();
        //        if($forAutoPositioning){
        //            if($forAutoPositioning->position=='L'){
        //              $poss='R';
        //            }
        //        }
          //for autoplacement end

      $poss='L';
       $poss = $data['position'];
        //$parent_id =  getLastChildOfLR($sponsor_id,$poss);

        // $getReferralsCount = User::where('parent_id',$ref_id)->count();
        // if($getReferralsCount >= 2){
        //   $parent_id=findSpaceParent($ref_id);
        // }
        // else{
        //   $parent_id=$ref_id;
        // }
       
        //$child_id=getLastPairId();
        $parent_id =  getLastChildOfLR($sponsor_id,$poss);
                $user= User::create([
                 'username' => generate_username(),
                //'username' => $data['username'],
                 'first_name' => $data['name'],  
                'wallet_address'=>$data['wallet_address'],
                 'register_transaction_hash'=>$data['register_transaction_hash'],      
                  //'last_name' => $data['last_name'],        
                  'referral_id' => $ref_id,
                  'parent_id' => $parent_id,
                  'position' => $poss,
                 'email' => $data['email'], 
                  //'phone_no' => $data['mobile'],
                  //'country' => $data['country'], 
                 // 'country_code' => $data['country_code'], 
                'password' => Hash::make($pass),
                'show_password'=>$pass,
                  // 'address'=>json_encode([
                  //       'address' => $data['address'],
                  //       'state' => $data['state'],
                  //       'zip' => $data['zip'],
                  //       'country' => isset($data['country']) ? $data['country'] : null,
                  //       'country_code' => isset($data['country_code']) ? $data['country_code'] : null,
                  //       'city' => $data['city']
                  //   ]),
                  'email_verified'=>0,
                  'status'=>1,
                  'smsv'=>1,
                  'email_code'=>$email_code,
                  'sms_code'=>$sms_code,
                  'email_verification_token' => Str::random(32),
                  'ip' => myip(),
                ]);




        
        UserWallet::create(['user_id' => $user['id'] ]);
       // UserPersonalDetail::create(['user_id' => $user['id'],'country' => $data['country'],'pincode'=>$data['zip'],'address'=>$data['address'],'city'=>$data['city'],'state'=>$data['state']]);
        MemberExtra::create(['user_id' => $user['id'],'parent_id' => $user['parent_id'],'position' => $poss]); 
     // updateMemberBelow($user['id'],'Paid'); 
        update_team_size($user['referral_id']);
        updateBinaryTeam($user['id']);
         updateDepositBV($user['id'],1);
        //  updatePair($user['id']);

        return $user;
    }

  public function register(Request $request){  

          set_time_limit(0);
          $success=false;
          $url='';
          $msg='';

          // echo "<pre>";print_r($request->all());die;
               $this->validator($request->all())->validate();       
              $user0=User::where(['wallet_address'=>$request->sponsor_id])->first();
            
               //$exitEmail=User::where(['email'=>$request->email])->count();
               // $exitPhone=User::where(['phone_no'=>$request->mobile])->count();
               //$exitUsername=User::where(['username'=>$request->username])->count();
               //$reg_email= Session::get('reg_email');
               //$reg_otp=Session::get('reg_otp');
              // echo "$reg_email - $reg_otp";die;
              // $pin_no=$request->transaction_pin;  
              //  $payment_method=$request->payment_method;
             if(empty($user0))
             { 
                // return redirect()->back()->with('error', 'Invalid Sponsor Id');
                 $msg='Invalid Sponsor wallet address';
                }
                else
                {
                 event(new Registered($user = $this->create($request->all()))); 
    //              $referral_id=$user0->id;
    //              $amount=20;
    //              $i=0;
    //              $purchase_id=NULL;
        $registration_fee=general()->registration_fee;
        $package=Package::first();
        //$referral_bonus=$registration_fee*general()->referral_commission/100;
         $referral_bonus=$package->referral_bonus; 
        distributeReferralCommission($user->referral_id, $user->id,$registration_fee, $referral_bonus,$user->register_transaction_hash);
      

      //  add_user_into_pool_one($user->id, 1);
   //AUTOPOOL ENTRY
        $referral=User::find($user->referral_id);
        $referral_count=User::where('referral_id',$referral->id)->count();
        if (
              $referral->unlock_levels >= 2 &&
              $referral_count >= $package->autopool_referral_count &&
              !(PoolTeam::where('user_id', $referral->id)->exists())
          ) {
              add_user_into_pool_one($referral->id, 1);
         }
  //AUTOPOOL ENTRY END         
                  
                  
        
        if (!empty($user->referral_id)) {
          update_team_business($user->referral_id,$registration_fee);
        }
        $user->self_business = $user->self_business + $registration_fee;
        $user->self_team_total_business = $user->self_team_total_business + $registration_fee;
        $user->save();

    // distribute_user_level_income($referral_id,$user->id,$amount,$purchase_id,$i);

        //  distributeReferralCommission($user->referral_id,$user->id,$user->id);

                  //   Session::forget('sponsor_id');
                  //    $mypassword= Session::get('mpass');
                   
                  //   Session::forget('mpass');

                  //   $message ='<p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; Margin-bottom: 15px;color:green;">Our warmest congratulations on your new account opening! This only shows that you have grown your business well. I pray for your prosperous.</p>';
                  //   $message .='<p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; Margin-bottom: 15px;">You have taken this path knowing that you can do it. Good luck with your new business. I wish you all the success and fulfillment towards your goal.</p>';
                  //   $message .='<p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; Margin-bottom: 15px;">Your email  :'.$user['email'].' </p>';
                  //   $message .='<p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; Margin-bottom: 15px;">Your UserID  :'.$user['username'].' </p>';
                  //   $message .='<p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; Margin-bottom: 15px;">Your password  :'.$mypassword.' </p>';
                  //    $message .='<p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; Margin-bottom: 15px; color:red;">Remember, never share your password with otherone. </p>';
                  //  send_email($user['email'], 'Account Created Successfully', $user['first_name'].' '.$user['last_name'], $message); 
                       
                  //   $mgss="<br> UserId: ".$user['username']."<br> Password: ".$mypassword."<br>";

                      //send_account_verify_email($user['email'],'Account Verification Required',$user['first_name'],$user);
                   Auth()->login($user); 
                  // Session::flash('success','Registration done successfully <br>'.$mgss);
                   $success=true;
                   //$url=url('/login');
                   //$url=url('my-referrals');
                  $url=route('user.home');
                   $msg='Registration done successfully';
                }
                
                return response()->json(array(
                    'valid'=>$success,
                    'msg'=>$msg,
                    'url'=>$url,
                    )
                    );
          
    }




    protected function pandingRegistrations(array $data)
    {
        $referral_id=$data['sponsor_id'];   
        $ref_user=User::where(['username'=>$referral_id])->first();
        $ref_id=$ref_user->id;
        $sponsor_id=$ref_id;
        $poss = $data['position'];
        $parent_id ='';//  getLastChildOfLR($sponsor_id,$poss);
        $package_id=decrypt($data['pid']);
        $pack = Package::where(['id'=> $package_id,'status'=>1])->first();

         $shipping_address= [
                    'first_name' => $data['first_name'],
                    'last_name'  => $data['last_name'],
                    'email'      => $data['email'],
                    'mobile'    => $data['mobile'],
                    'country'   => $data['country'],
                    'city'      => $data['city'],
                    'state'     => $data['state'],
                    'zip'       => $data['zip'],
                    'address'   => $data['address'],
                  ]; 
               
                if(empty($data['is_same_billing']))
                { 
                  $billing_address= [
                    'first_name' => $data['billing_first_name'],
                    'last_name'  => $data['billing_last_name'],
                    'email'      => $data['billing_email'],
                    'mobile'    => $data['billing_mobile'],
                    'country'   => $data['billing_country'],
                    'city'      => $data['billing_city'],
                    'state'     => $data['billing_state'],
                    'zip'       => $data['billing_zip'],
                    'address'   => $data['billing_address'],
                  ];  
              }else{
                 $billing_address=$shipping_address;
              }




         $user= PandingRegistration::create([
            //'username' => generate_username(),
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'referral_id' => $ref_id,
           // 'parent_id' => $parent_id,
            'position' => $data['position'],
            'country' => $data['country'],
            'country_code' => $data['country_code'],
            'email' => $data['email'],       
            'phone_no' => $data['mobile'],
            'password' => $data['password'],
            'package_id' => $package_id,
            'address'=>json_encode([
                        'address' => $data['address'],
                        'state' => $data['state'],
                        'zip' => $data['zip'],
                        'country' => isset($data['country']) ? $data['country'] : null,
                        'country_code' => isset($data['country_code']) ? $data['country_code'] : null,
                        'city' => $data['city']
                    ]),
            'shipping_address'  => json_encode($shipping_address),
            'billing_address'  => json_encode($billing_address),
            'payment_method' => $data['payment_method'],
            'shipping_method' => $data['shipping_method'],
            'price' => $pack->price,
            'ip' => myip(),
        ]);        
        return $user;
    }
   
    public function pay_success(Request $request){


        //$rms = new Payment(env('RMS_MERCHANT_ID'), env('RMS_VERIFY_KEY'), env('RMS_SECRET_KEY'), env('RMS_ENVIRONMENT'));
        $gateway=Gateway::find(10);
        $this_RMS_MERCHANT_ID=$gateway->val1;
       $this_RMS_VERIFY_KEY=$gateway->val2;
       $this_RMS_SECRET_KEY=$gateway->val3;    
       $this_RMS_ENVIRONMENT=$gateway->mode;

         $rms = new Payment($this_RMS_MERCHANT_ID, $this_RMS_VERIFY_KEY, $this_RMS_SECRET_KEY, $this_RMS_ENVIRONMENT);
        $key = md5($request->tranID.$request->orderid.$request->status.$request->domain.$request->amount.$request->currency);
        $isPaymentValid = $rms->verifySignature($request->paydate, $request->domain, $key, $request->appcode, $request->skey);
    
        if ($isPaymentValid) {

            $orderId=$request->orderid;
            $pin_no=$request->tranID;
            $payment= RegisterPayment::where('payment_id',$orderId)->where('status',0)->first();
            if(!empty($payment))
            {
             
               $panding_user_data=PandingRegistration::where('id',$payment->user_id)->first();   
              if($request->status=='00')
              {

                             
                $address=json_decode($panding_user_data->address,true);               
                $sms_code = substr(time(), 4);
                $email_code = substr(rand(),0,6);
                $ref_id=$panding_user_data->referral_id;
                $pass=$panding_user_data->password;
                Session::put('mpass',$pass);
                $sponsor_id=$ref_id;
                $poss = $panding_user_data->position;       
                $parent_id =  getLastChildOfLR($sponsor_id,$poss);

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
                 
                    //Session::forget('reg_email');
                    //Session::forget('reg_otp');
                     Session::forget('sponsor_id');
                     $mypassword= Session::get('mpass');
                    // $mypassword= $request->password;
                     Session::forget('mpass');
                    $message ='<p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; Margin-bottom: 15px;color:green;">Our warmest congratulations on your new account opening! This only shows that you have grown your business well. I pray for your prosperous.</p>';
                    $message .='<p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; Margin-bottom: 15px;">You have taken this path knowing that you can do it. Good luck with your new business. I wish you all the success and fulfillment towards your goal.</p>';
                    $message .='<p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; Margin-bottom: 15px;">Your email  :'.$user['email'].' </p>';
                    $message .='<p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; Margin-bottom: 15px;">Your UserID  :'.$user['username'].' </p>';
                    $message .='<p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; Margin-bottom: 15px;">Your password  :'.$mypassword.' </p>';
                     $message .='<p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; Margin-bottom: 15px; color:red;">Remember, never share your password with otherone. </p>';
                   send_email($user['email'], 'Account Created Successfully', $user['first_name'].' '.$user['last_name'], $message); 
                    $mgss="<br> User Id: ".$user['username']."<br> Password: ".$mypassword."<br>";
                      //send_account_verify_email($user['email'],'Account Verification Required',$user['first_name'],$user);
                   Auth()->login($user); 
                   Session::flash('success','Registration done successfully <br>'.$mgss);
                   $success=true;
                   //$url=url('/login');
                   $url=url('/order-status/'.encrypt($order1->id));
                   //$msg='Registration done successfully';                  
                   return redirect($url);
           
             } // store user

          }else{

            // payment failed

              $panding_user_data->status=3;
              $panding_user_data->save();

              $payment->trans_id=$pin_no;
              $payment->response=json_encode($request->all());
              $payment->status=3;
              $payment->save();

               $cancelurl = url('payment/cancel');
               return redirect($cancelurl);

          }
        }else{
            return redirect('/');
        }

            // Payment is valid, update order status
        
        } else {
            // Payment is invalid, show error message
        }

       
    }
    public function cancel_pending_registration($user_name){
        $pending=PandingRegistration::where('id',$user_name)->first();
         $pending->status='cancelled';
        $pending->save();
     }
    public function payment_cancel(Request $request){


         //echo "<pre>";
     //  print_r($request->all());


       
        // $track = Session::get('Track');
        // if(!empty($track ))
        // {
        //   $deposit= RegisterPayment::where(['id'=>$track,'status'=>0])->first();
        //   $username=$deposit->user_id; 
        //   $reg_panding_id=Session::get('reg_panding_id');
        //  $uid=$this->cancel_pending_registration($reg_panding_id);
        //   $deposit->status=3;
        //   $deposit->save();
        //   Session::forget('Track');
        //   Session::forget('reg_panding_id');
        //   return view('payment/paypal_cancel');
        // }else{
        //     $reg_panding_id=Session::get('reg_panding_id');
        //     $uid=$this->cancel_pending_registration($reg_panding_id);
        //     Session::forget('Track');
        //     Session::forget('reg_panding_id');
            
        // }
        return view('payment.payment_cancel');
    }



       public function check_account(Request $request)
    {
        
       $success=false;
       $msg='';

        $account = User::where('wallet_address', $request->account)->first();
        if(empty($account))
        {
            $success=true;
            $msg= "Not Exists";
        }else{
             $success=false;
             $msg= "User Already Exists";
        }

       echo json_encode(
            array(
                'valid'=>$success,
                'msg'=>$msg,
              
                )
             );



    }
}
