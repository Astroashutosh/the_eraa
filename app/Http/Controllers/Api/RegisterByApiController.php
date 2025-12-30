<?php

namespace App\Http\Controllers\Api;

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





class RegisterByApiController extends Controller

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

    $this->middleware('guest');
  }



  protected function validator(array $data)
  {   //'regex:/^[a-zA-ZÃƒÂ±\s]+$/',
    return Validator::make($data, [
      // 'first_name' => ['required','max:50'],           
      'sponsor_id' => ['required', 'max:15'],
      // 'username' => ['required', 'unique:users'],
      //'username' => ['required', 'max:12'],           
      //  'position' => ['required'],
      // 'country' => ['required'],
      //  'country_code' => ['required'],
      // 'mobile' => ['required', 'numeric','min:11'], 
      'email' => ['string', 'email', 'max:50'],
      //'password' => ['required', 'string', 'min:6','max:16','confirmed'],
      //  "wallet_address"=>["required","unique:users,wallet_address"],
      // 'address'           => ['required'],
      // 'city'              => ['required','max:50'],
      // 'state'             => ['required','max:50'],
      // 'zip'               => ['required','max:50'],
    ], [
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
    $email_code = substr(rand(), 0, 6);
    $ref_id = 1;
    if (isset($data['sponsor_id']) && !empty($data['sponsor_id'])) {
      $usp = User::where('username', $data['sponsor_id'])->first();
      $ref_id = $usp->id;
    }
    $parent = User::where('username', $data['parent_id'])->first();
    $pass = rand(1000000, 9999999);
    $sponsor_id = $ref_id;
    $parent_id = $parent->id;
    //for autoplacement
    //    $poss='L';
    //       $forAutoPositioning=User::where('referral_id',$ref_id)->orderBy('id','desc')->first();
    //        if($forAutoPositioning){
    //            if($forAutoPositioning->position=='L'){
    //              $poss='R';
    //            }
    //        }
    //for autoplacement end
    $poss = 'L';
    $poss = $data['position'];
    //$parent_id =  getLastChildOfLR($sponsor_id, $poss);
    $user = User::create([
      'username' => generate_username(),
      'first_name' => $data['name'],
      'referral_id' => $ref_id,
      'parent_id' => $parent_id,
      'position' => $poss,
      'phone_no' => $data['phone_no'],
      'country_code' => $data['country_code'],
      'email' => $data['email'],
      'password' => Hash::make($pass),
      'show_password' => $pass,
      'email_verified' => 0,
      'status' => 0,
      'smsv' => 1,
      'email_code' => $email_code,
      'sms_code' => $sms_code,
      'email_verification_token' => Str::random(32),
      'ip' => myip(),
      'user_register_from' => 'tree'
    ]);
    UserWallet::create(['user_id' => $user['id']]);
    MemberExtra::create(['user_id' => $user['id'], 'parent_id' => $user['parent_id'], 'position' => $poss]);
    update_team_size($user['referral_id']);
    updateBinaryTeam($user['id']);
    return $user;
  }

  public function registration(Request $request)
  {
    $validator = Validator::make($request->all(), [
      'name' => ['required'],
      'sponsor_id' => ['required', 'max:15'],
      'position' => 'required|in:L,R',
      'email' => ['string', 'email', 'max:50'],
      'parent_id' => ['required', 'max:15'],
      'phone_no' => ['required', 'regex:/^[0-9]{10}$/'],
      'country_code' => ['required', 'regex:/^\+[1-9]{1}[0-9]{0,3}$/'],
    ], [
      // ðŸ‘‡ Custom error messages
      'sponsor_id.required'     => 'sponsor id is required.',
      'position.in' => 'Position must be either L or R.',
    ]);

    if ($validator->fails()) {
      return response()->json([
        'status' => '422',
        'msg' => $validator->errors()->first(),
      ], 422);
    }
    $user = NULL;
    $status = 201;
    $msg = 'Failed';
    $error = '';
    $user0 = User::where(['username' => $request->sponsor_id])->first();
    $parent = User::where(['username' => $request->parent_id])->first();
    if (empty($user0)) {
      $msg = 'Invalid Sponsor Id';
    } elseif (empty($parent)) {
      $msg = 'Invalid Parent Id';
    } elseif (User::where('parent_id', $parent->id)->where('position', $request->position)->exists()) {

      $msg = 'Parent id already have ' . $request->position . '  user';
    } elseif (User::where('parent_id', $parent->id)->count() >= 2) {

      $msg = 'Parent Id already Filled';
    } else {
      event(new Registered($user = $this->create($request->all())));
      $status = 200;
      $url = route('user.home');
      $msg = 'Registration done successfully';

      $message = '<p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; Margin-bottom: 15px;">  Welcome to ' . general()->web_title . '! Your account has been successfully created.
      Start exploring your dashboard and invite others using your referral link. </p>';
      $message .= '<p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; Margin-bottom: 15px;">Thanks for joining us!</p>';
      send_email($user->email, 'Welcome to EmirROI – Your Journey Begins', $user->first_name, $message);
    }

    return response()->json(
      array(
        'status' => $status,
        'msg' => $msg,
        'user' => $user
      )
    );
  }




  //simple registration***********************


  protected function create_simple(array $data)
  {
    $sms_code = substr(time(), 4);
    $email_code = substr(rand(), 0, 6);
    $ref_id = 1;
    if (isset($data['sponsor_id']) && !empty($data['sponsor_id'])) {
      $usp = User::where('username', $data['sponsor_id'])->first();
      $ref_id = $usp->id;
    }
    $pass = rand(1000000, 9999999);
    $sponsor_id = $ref_id;
    //for autoplacement
    //    $poss='L';
    //       $forAutoPositioning=User::where('referral_id',$ref_id)->orderBy('id','desc')->first();
    //        if($forAutoPositioning){
    //            if($forAutoPositioning->position=='L'){
    //              $poss='R';
    //            }
    //        }
    //for autoplacement end
    $poss = 'L';
    $poss = $data['position'];
    $parent_id =  getLastChildOfLR($sponsor_id, $poss);
    $user = User::create([
      'username' => generate_username(),
      'first_name' => $data['name'],
      'referral_id' => $ref_id,
      'parent_id' => $parent_id,
      'position' => $poss,
      'phone_no' => $data['phone_no'],
      'country_code' => $data['country_code'],
      'email' => $data['email'],
      'password' => Hash::make($pass),
      'show_password' => $pass,
      'email_verified' => 0,
      'status' => 0,
      'smsv' => 1,
      'email_code' => $email_code,
      'sms_code' => $sms_code,
      'email_verification_token' => Str::random(32),
      'ip' => myip(),
    ]);
    UserWallet::create(['user_id' => $user['id']]);
    MemberExtra::create(['user_id' => $user['id'], 'parent_id' => $user['parent_id'], 'position' => $poss]);
    update_team_size($user['referral_id']);
    updateBinaryTeam($user['id']);
    return $user;
  }

  public function registration_simple(Request $request)
  {
    $validator = Validator::make($request->all(), [
      'name' => ['required'],
      'sponsor_id' => ['required', 'max:15'],
      'position' => 'required|in:L,R',
      'email' => ['string', 'email', 'max:50'],
      'phone_no' => ['required', 'regex:/^[0-9]{10}$/'],
      'country_code' => ['required', 'regex:/^\+[1-9]{1}[0-9]{0,3}$/'],
    ], [
      // 👇 Custom error messages
      'sponsor_id.required'     => 'sponsor id is required.',
      'position.in' => 'Position must be either L or R.',
    ]);

    if ($validator->fails()) {
      return response()->json([
        'status' => '422',
        'msg' => $validator->errors()->first(),
      ], 422);
    }
    $status = 201;
    $msg = 'Failed';
    $error = '';
    $user0 = User::where(['username' => $request->sponsor_id])->first();
    if (empty($user0)) {
      $msg = 'Invalid Sponsor Id';
    } else {
      event(new Registered($user = $this->create_simple($request->all())));
      $status = 200;
      $url = route('user.home');
      $msg = 'Registration done successfully';

      $message = '<p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; Margin-bottom: 15px;">  Welcome to ' . general()->web_title . '! Your account has been successfully created.
      Start exploring your dashboard and invite others using your referral link. </p>';
      $message .= '<p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; Margin-bottom: 15px;">Thanks for joining us!</p>';
      send_email($user->email, 'Welcome to EmirROI – Your Journey Begins', $user->first_name, $message);
    }

    return response()->json(
      array(
        'status' => $status,
        'msg' => $msg,
        'user' => $user
      )
    );
  }



  //simple registration end



  public function login(Request $request)
  {
    $validator = Validator::make($request->all(), [
      'username' => ['required', 'max:15'],
      'password' => ['required'],

    ], [
      // Ã°Å¸â€˜â€¡ Custom error messages
      'username.required'     => 'username is required.',
      'password.required' => 'password is required',
    ]);
    if ($validator->fails()) {
      return response()->json([
        'status' => '422',
        'msg' => $validator->errors()->first(),
      ], 422);
    }
    $status = 201;
    $msg = 'Failed';
    $action = 'login';
    $user = User::where('username', $request->username);
    if ($user->exists()) {
      if (Hash::check($request->password, $user->first()->password)) {
        $status = 200;
        $user = $user->first();
        if ($user->two_factor_authentication == 'enable') {
          $otp = rand(100000, 999999);


          $message = '<div style="width: 100%; text-align: center; margin: 20px 0;">
    <b style="font-family: sans-serif; font-size: 14px; font-weight: bold; ">Your One-Time Password (OTP) is</b>
</div>';

          $message .= '<div style="width: 100%; text-align: center; margin-bottom: 15px;">
  <b style="font-family: sans-serif; font-size: 20px; font-weight: normal; margin: 0; margin-bottom: 15px; color:#fff;">' . $otp . '</b>
</div>';
          $message .= '<p style="font-family: sans-serif; font-size: 14px; margin: 0; margin-bottom: 15px;">
    Please enter this code for two factor authentication. The OTP is valid for the next 10 minutes.
</p>';
          $message .= '<p style="font-family: sans-serif; font-size: 14px; color: red; margin: 0;">
         For your security, never share your OTP with anyone.
       </p>';

          // send email
          send_email($user->email, 'Your OTP for Two Factor Authentication', $user->first_name, $message);
          $user->otp = $otp;
          $user->save();
          $msg = 'OTP sent successfully.';
          return response()->json([
            'status' => $status,
            'msg' => $msg,
            'action' => 'otp-verification',
            'otp' => $otp
          ]);
        } else {

          $msg = 'Login Successfully';
          $referral = User::find($user->referral_id);
          $user['sponsor_id'] = $referral->username;
          $user['sponsor_name'] = $referral->first_name;
          return response()->json([
            'status' => $status,
            'msg' => $msg,
            'action' => $action,
            'user' => $user
          ]);
        }
      } else {
        $status = 201;
        $msg = 'Invalid Username/Password';
        return response()->json([
          'status' => $status,
          'msg' => $msg,
        ]);
      }
    } else {
      $status = 201;
      $msg = 'Invalid Username/Password';
      return response()->json([
        'status' => $status,
        'msg' => $msg,
      ]);
    }
  }


  // Check username 

  public function checkUsername(Request $request)
  {
    $validator = Validator::make($request->all(), [
      'username' => ['required'],
    ]);
    // Ã°Å¸â€ºâ€˜ If validation fails, return JSON with error
    if ($validator->fails()) {
      return response()->json([
        'status' => '422',
        'msg' => $validator->errors()->first(),
      ], 422);
    }
    $status = 201;
    $msg = 'Failed';
    $error = '';
    $user0 = User::where(['username' => $request->username])->exists();

    if (empty($user0)) {
      $status = 201;
      $msg = 'User not found';
    } else {
      $status = 200;
      // $url = route('user.home');
      $msg = 'Username found';
    }
    return response()->json(
      array(
        'status' => $status,
        'msg' => $msg,
        'user' => User::where(['username' => $request->username])->first(),
      )
    );
  }

  public function login_with_otp(Request $request)
  {
    $validator = Validator::make($request->all(), [
      'username' => ['required', 'max:15'],
      'otp' => ['required'],
    ], [
      // Ã°Å¸â€˜â€¡ Custom error messages
      'username.required'     => 'username is required.',
    ]);
    if ($validator->fails()) {
      return response()->json([
        'status' => '422',
        'msg' => $validator->errors()->first(),
      ], 422);
    }
    $status = 201;
    $msg = 'Failed';
    $action = 'login';
    $user = User::where('username', $request->username);
    if ($user->exists()) {
      if ($request->otp == $user->first()->otp) {
        $status = 200;

        $msg = 'Login Successfully';
        $user = $user->first();

        $referral = User::find($user->referral_id);
        $user['sponsor_id'] = $referral->username;
        $user['sponsor_name'] = $referral->first_name;
        return response()->json([
          'status' => $status,
          'msg' => $msg,
          'action' => $action,
          'user' => $user
        ]);
      } else {
        $status = 201;
        $msg = 'Invalid OTP';
        return response()->json([
          'status' => $status,
          'msg' => $msg,
        ]);
      }
    } else {
      $status = 201;
      $msg = 'Invalid Username';
      return response()->json([
        'status' => $status,
        'msg' => $msg,
      ]);
    }
  }
}
